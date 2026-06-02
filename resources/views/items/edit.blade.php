@extends('layouts.app', ['title' => 'Edit Barang - ' . $item->title])

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('items.index') }}" class="btn btn-secondary">&larr; Batal</a>
</div>

<div class="card">
    <h2>Edit Barang</h2>
    <p class="text-muted">Ubah data barang di bawah ini.</p>

    <form action="{{ route('items.update', $item) }}" method="POST" style="margin-top: 1.5rem;">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title">Nama / Judul Barang</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $item->title) }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Barang</label>
            <textarea name="description" id="description" rows="6" class="form-control" required>{{ old('description', $item->description) }}</textarea>
        </div>

        <div class="flex-actions" style="margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Perbarui Barang</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
