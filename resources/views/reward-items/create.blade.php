<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Sembako | SampahKu</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f7f8f3;
            color: #26352c;
            font-family: system-ui, sans-serif;
        }

        main {
            max-width: 600px;
            margin: 0 auto;
            padding: 32px 16px;
        }

        form {
            padding: 24px;
            border: 1px solid #dce4dc;
            border-radius: 12px;
            background: #fff;
        }

        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }

        input {
            width: 100%;
            min-height: 44px;
            padding: 8px 12px;
            border: 1px solid #849588;
            border-radius: 8px;
            color: inherit;
            font: inherit;
        }

        button {
            padding: 10px 18px;
            border: 0;
            border-radius: 8px;
            background: #4f6b52;
            color: #fff;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        a { color: #405943; }
        .error { margin: 6px 0 0; color: #8c3737; }
    </style>
</head>
<body>
    <main>
        <a href="{{ route('reward-items.index') }}">Kembali ke katalog</a>
        <h1>Tambah Produk Sembako</h1>

        <form method="POST" action="{{ route('reward-items.store') }}">
            @csrf

            <div class="field">
                <label for="name">Nama produk</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                    placeholder="Contoh: Minyak Goreng 1 L" maxlength="255" required>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="points_cost">Biaya poin per unit</label>
                <input id="points_cost" name="points_cost" type="number"
                    min="1" max="4294967295" step="1" value="{{ old('points_cost') }}" required>
                @error('points_cost')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="stock">Stok awal (unit)</label>
                <input id="stock" name="stock" type="number"
                    min="0" max="4294967295" step="1" value="{{ old('stock', 0) }}" required>
                @error('stock')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan produk</button>
        </form>
    </main>
</body>
</html>