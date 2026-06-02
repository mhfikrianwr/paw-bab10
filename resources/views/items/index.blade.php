@extends('layouts.app', ['title' => 'Daftar Barang'])

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2>Daftar Barang</h2>
    @auth
        <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Barang Baru</a>
    @else
        <span class="text-muted">Silakan <a href="{{ route('login') }}">Login</a> untuk mengelola barang.</span>
    @endauth
</div>

@if($items->isEmpty())
    <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
        <p class="text-muted" style="font-size: 1.1rem; margin: 0;">Belum ada data barang.</p>
    </div>
@else
    @foreach($items as $item)
        <div class="card">
            <h3 style="margin-bottom: 0.5rem;">
                <a href="{{ route('items.show', $item) }}">{{ $item->title }}</a>
            </h3>
            <p style="margin-top: 0; margin-bottom: 1rem; color: #475569;">
                {{ Str::limit($item->description, 150) }}
            </p>
            
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.875rem;">
                <span class="text-muted">Dibuat: {{ $item->created_at->diffForHumans() }}</span>
                
                @auth
                    <div class="flex-actions">
                        <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Edit</a>
                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Hapus</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    @endforeach
@endif
@endsection
