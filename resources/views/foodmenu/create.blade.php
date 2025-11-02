@extends('layouts.app')

@section('content')
<style>
    /* ====== FoodMenu - Tambah Menu Baru ====== */

.container {
    max-width: 700px;
    background: #ffffff;
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    margin-top: 40px;
}

/* Heading */
h2 {
    text-align: center;
    font-weight: 600;
    color: #333;
    margin-bottom: 25px;
}

/* Form control style */
.form-label {
    font-weight: 600;
    color: #444;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #ccc;
    transition: all 0.2s ease-in-out;
}

.form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 5px rgba(25, 135, 84, 0.3);
}

/* Alert style */
.alert {
    border-radius: 10px;
}

.alert ul {
    margin-bottom: 0;
}

/* Button style */
.btn {
    border-radius: 8px;
    padding: 8px 18px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-success {
    background-color: #198754;
    border: none;
}

.btn-success:hover {
    background-color: #157347;
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

/* File input styling */
input[type="file"] {
    cursor: pointer;
}

/* Responsive */
@media (max-width: 576px) {
    .container {
        padding: 25px;
    }
}

</style>
<div class="container">
    <h2 class="mb-4">Tambah Menu Baru</h2>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foodmenu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

            <table class="table table-borderless" style="width: 100%; max-width: 600px;">
                <tr>
                    <th style="width: 150px;">Nama Menu</th>
                    <td>
                        <input type="text" name="name" id="name" 
                            class="form-control" 
                            value="{{ old('name') }}" required>
                    </td>
                </tr>

                <tr>
                    <th>Deskripsi</th>
                    <td>
                        <textarea name="description" id="description" 
                                class="form-control">{{ old('description') }}</textarea>
                    </td>
                </tr>

                <tr>
                    <th>Harga</th>
                    <td>
                        <input type="number" name="price" id="price" 
                            class="form-control" 
                            step="0.01" value="{{ old('price') }}" required>
                    </td>
                </tr>

                <tr>
                    <th>Gambar</th>
                    <td>
                        <input type="file" name="image" id="image" class="form-control">
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>
                        <button type="submit" class="btn btn-success">Tambah Menu</button>
                        <a href="{{ route('foodmenu.index') }}" class="btn btn-secondary">Kembali</a>
                    </td>
                </tr>
            </table>
    </form>
</div>
@endsection
