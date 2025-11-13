<x-app-layout>
    <h1>Detail Barang</h1>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Kode:</strong> {{ $barang->kode_barang }}</p>
            <p><strong>Nama:</strong> {{ $barang->nama_barang }}</p>
            <p><strong>Stok:</strong> {{ $barang->stok }}</p>
            <p><strong>Satuan:</strong> {{ $barang->satuan }}</p>
            <p><strong>Harga:</strong> Rp {{ number_format($barang->harga, 2) }}</p>
        </div>
    </div>

    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning">Edit</a>
</x-app-layout>
