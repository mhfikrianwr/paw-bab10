@extends('layouts.app', ['title' => $item->title])

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('items.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Barang</a>
</div>

<div class="card">
    <h1 style="margin-bottom: 0.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        {{ $item->title }}
    </h1>
    
    <div style="font-size: 1.1rem; color: var(--text-color); margin: 1.5rem 0; white-space: pre-line;">
        {{ $item->description }}
    </div>

    <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.875rem; margin-top: 2rem;">
        <span class="text-muted">Ditambahkan pada: {{ $item->created_at->format('d M Y, H:i') }}</span>
        
        @auth
            <div class="flex-actions">
                <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary">Edit</a>
                <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        @endauth
    </div>
</div>
@endsection
