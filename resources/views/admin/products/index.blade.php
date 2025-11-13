<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Produk</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f8f9fa; color: #333; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 20px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; border-bottom: 3px solid #ff6a00; padding-bottom: 10px; margin-bottom: 20px; display: inline-block; }
        
        .header-controls { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }

        .btn-primary { background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; transition: background-color 0.3s; }
        .btn-primary:hover { background-color: #218838; }

        .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }

        .product-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .product-table th, .product-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .product-table th { background-color: #333; color: white; text-transform: uppercase; font-size: 0.9rem; }
        
        .product-table tr:hover { background-color: #f1f1f1; }
        
        .img-thumb { width: 60px; height: 60px; object-fit: contain; border-radius: 4px; border: 1px solid #eee; }
        
        .actions a, .actions button { margin-right: 5px; padding: 6px 10px; text-decoration: none; border-radius: 6px; font-size: 0.85rem; transition: opacity 0.3s; }

        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-edit:hover { opacity: 0.8; }
        
        .btn-delete { background-color: #dc3545; color: white; border: none; cursor: pointer; }
        .btn-delete:hover { background-color: #c82333; }
                .quick-links h2 {
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-controls">
            <h1>Kelola Produk</h1>
            <a href="{{ route('admin.products.create') }}" class="btn-primary">Tambah Produk Baru</a>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="product-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Deskripsi Singkat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumb">
                            @else
                                <!-- Placeholder jika tidak ada gambar -->
                                <img src="https://placehold.co/60x60/cccccc/333333?text=N/A" alt="No Image" class="img-thumb">
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ Str::limit($product->description, 50) }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn-edit">Edit</a>
                            
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}?');">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px;">
                            Belum ada produk yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
         <!-- Bagian Tautan Cepat -->
        <div class="quick-links">

        <p style="text-align: center; margin-top: 50px;">
            <a href="{{ route('admin.dashboard') }}" style="color: #ff6a00; text-decoration: none; font-weight: bold;">← Kembali ke Panel Admin</a>
        </p>
        
    </div>
</body>
</html>