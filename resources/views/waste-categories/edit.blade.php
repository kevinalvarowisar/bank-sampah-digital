<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kategori Sampah | SampahKu</title>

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

        input, select {
            width: 100%;
            min-height: 44px;
            padding: 8px 12px;
            border: 1px solid #849588;
            border-radius: 8px;
            background: #fff;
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
        <a href="{{ route('waste-categories.index') }}">Kembali ke katalog</a>
        <h1>Ubah Kategori Sampah</h1>

        <form method="POST" action="{{ route('waste-categories.update', $category) }}">
            @csrf
            @method('PATCH')

            <div class="field">
                <label for="name">Nama jenis sampah</label>
                <input id="name" name="name" type="text"
                    value="{{ old('name', $category->name) }}" maxlength="255" required>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="material_group">Kelompok</label>
                <select id="material_group" name="material_group" required>
                    @foreach (['Plastik', 'Kertas', 'Logam', 'Kaca'] as $group)
                        <option value="{{ $group }}"
                            @selected(old('material_group', $category->material_group) === $group)>
                            {{ $group }}
                        </option>
                    @endforeach
                </select>
                @error('material_group')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="unit">Satuan</label>
                <select id="unit" name="unit" required>
                    <option value="kg" @selected(old('unit', $category->unit) === 'kg')>Kilogram (kg)</option>
                    <option value="pcs" @selected(old('unit', $category->unit) === 'pcs')>Buah (pcs)</option>
                </select>
                @error('unit')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="points_per_unit">Poin per satuan</label>
                <input id="points_per_unit" name="points_per_unit" type="number"
                    min="1" max="4294967295" step="1"
                    value="{{ old('points_per_unit', $category->points_per_unit) }}" required>
                @error('points_per_unit')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan perubahan</button>
        </form>
    </main>
</body>
</html>