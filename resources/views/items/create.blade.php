@extends('layouts.app', ['title' => 'Tambah Barang Baru'])

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('items.index') }}" class="btn btn-secondary">&larr; Batal</a>
</div>

<div class="card">
    <h2>Tambah Barang Baru</h2>
    <p class="text-muted">Isi data di bawah ini untuk menambahkan barang baru.</p>

    <form action="{{ route('items.store') }}" method="POST" style="margin-top: 1.5rem;">
        @csrf
        <div class="form-group">
            <label for="title">Nama / Judul Barang</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Barang</label>
            <textarea name="description" id="description" rows="6" class="form-control" required>{{ old('description') }}</textarea>
        </div>

        <div class="flex-actions" style="margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Simpan Barang</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
