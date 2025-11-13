<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Produk</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f8f9fa; color: #333; }
        .container { max-width: 800px; margin: 2rem auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; border-bottom: 3px solid #ff6a00; padding-bottom: 10px; margin-bottom: 30px; display: inline-block; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #555; }
        
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 1rem; transition: border-color 0.3s; }
        .form-control:focus { border-color: #ff6a00; outline: none; box-shadow: 0 0 5px rgba(255, 106, 0, 0.3); }

        .current-image { margin-top: 10px; margin-bottom: 15px; border: 1px solid #ddd; padding: 5px; border-radius: 8px; }
        .current-image img { max-width: 150px; height: auto; display: block; border-radius: 4px; }

        .btn-submit { background-color: #ff6a00; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 1.1rem; transition: background-color 0.3s; }
        .btn-submit:hover { background-color: #e65c00; }
        
        .btn-back { display: inline-block; margin-right: 15px; color: #333; text-decoration: none; padding: 12px 0; font-weight: bold; }
        .btn-back:hover { color: #ff6a00; }

        .error-message { color: #dc3545; font-size: 0.9rem; margin-top: 5px; }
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
        <h1>Edit Produk: {{ $product->name }}</h1>
        
        <!-- Form mengirimkan data ke AdminProductController@update (method PUT) -->
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Nama Produk:</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Harga (Rp):</label>
                <input type="number" id="price" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" required>
                @error('price')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Deskripsi Produk:</label>
                <textarea id="description" name="description" class="form-control" rows="5">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini:</label>
                <div class="current-image">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <p>Tidak ada gambar saat ini.</p>
                    @endif
                </div>

                <label for="image">Ganti Gambar Produk (Max 2MB, JPG/PNG/WEBP):</label>
                <input type="file" id="image" name="image" class="form-control">
                @error('image')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group" style="margin-top: 30px;">
                <a href="{{ route('admin.products.index') }}" class="btn-back">← Batal Edit</a>
                <button type="submit" class="btn-submit">Perbarui Produk</button>
            </div>
        </form>
    </div>
         <!-- Bagian Tautan Cepat -->
        <div class="quick-links">

        <p style="text-align: center; margin-top: 50px;">
            <a href="{{ route('admin.products.index') }}" style="color: #ff6a00; text-decoration: none; font-weight: bold;">← Kembali ke Halaman Tambah Produk</a>
        </p>
        
    </div>
</body>
</html>