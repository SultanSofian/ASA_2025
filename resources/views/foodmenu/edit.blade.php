@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 30px;
        margin-top: 30px;
        max-width: 700px;
    }

    h2 {
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
    }

    table.form-table {
        width: 100%;
    }

    table.form-table td {
        padding: 10px 5px;
        vertical-align: middle;
    }

    label {
        font-weight: 500;
    }

    input.form-control, textarea.form-control {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 8px 10px;
        transition: 0.3s;
    }

    input.form-control:focus, textarea.form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 4px rgba(40,167,69,0.4);
        outline: none;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        border-radius: 6px;
        padding: 10px 18px;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        border-radius: 6px;
        padding: 10px 18px;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .preview-img {
        margin-top: 8px;
        border-radius: 8px;
        box-shadow: 0 1px 5px rgba(0,0,0,0.1);
    }
</style>

<div class="container">
    <h2>Edit Menu: {{ $foodMenu->name }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foodmenu.update', $foodMenu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <table class="form-table">
            <tr>
                <td><label for="name">Nama Menu</label></td>
                <td><input type="text" name="name" id="name" class="form-control" value="{{ $foodMenu->name }}" required></td>
            </tr>
            <tr>
                <td><label for="description">Deskripsi</label></td>
                <td><textarea name="description" id="description" class="form-control">{{ $foodMenu->description }}</textarea></td>
            </tr>
            <tr>
                <td><label for="price">Harga</label></td>
                <td><input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ $foodMenu->price }}" required></td>
            </tr>
            <tr>
                <td><label for="image">Gambar</label></td>
                <td>
                    <input type="file" name="image" id="image" class="form-control">
                    @if($foodMenu->image)
                        <img src="{{ asset('storage/food_images/' . $foodMenu->image) }}" width="100" class="preview-img mt-2">
                    @endif
                </td>
            </tr>
        </table>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Update Menu</button>
            <a href="{{ route('foodmenu.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
