<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\FoodMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create(){
        $foodItems = FoodMenu::all(); //Ambil semua item menu
        return view('orders.menu', compact('foodItems'));
    }

    public function store(Request $request){
        //Validasi inputan
        $request->validate([
            'address' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.food_menu_id' => 'required|exists:food_menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Simpan pesanan
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $request->total_price,
            'status' => 'pending',
            'address' => $request->address
        ]);

        // Simpan item pesanan
        foreach ($request->items as $item) {
            $order->orderItems()->create([
                'food_menu_id' => $item['food_menu_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Redirect ke halaman detail pesanan
        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order){
        if ($order->user_id != Auth::id()) {
            abort(403);
        }
        
        return view('orders.show', compact('order'));
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'merchant') {
            $orders = Order::with('user', 'orderItems.foodMenu')->orderBy('created_at', 'desc')->paginate(20);
        } else {
            $orders = Order::with('orderItems.foodMenu')
                           ->where('user_id', $user->id)
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);
        }

        return view('orders.index', compact('orders', 'user'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        if ($user->role !== 'merchant') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'status' => 'required|in:onprogress,done'
        ]);

        $order->status = $request->input('status');
        $order->save();

        return redirect()->route('orders.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
