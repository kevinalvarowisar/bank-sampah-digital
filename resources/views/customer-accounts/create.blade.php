<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nasabah | SampahKu</title>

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
        .hint { margin: 6px 0 0; color: #5d6e62; font-size: 14px; }
        .error { margin: 6px 0 0; color: #8c3737; }
    </style>
</head>
<body>
    <main>
        <a href="{{ route('customer-accounts.index') }}">Kembali ke daftar nasabah</a>
        <h1>Tambah Nasabah</h1>
        <p>Kode nasabah dibuat otomatis setelah akun disimpan.</p>

        <form method="POST" action="{{ route('customer-accounts.store') }}">
            @csrf

            <div class="field">
                <label for="name">Nama nasabah</label>
                <input id="name" name="name" type="text"
                    value="{{ old('name') }}" maxlength="255" required>

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="email">Alamat email</label>
                <input id="email" name="email" type="email"
                    value="{{ old('email') }}" maxlength="255" required>

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="phone">Nomor telepon</label>
                <input id="phone" name="phone" type="tel" inputmode="numeric"
                    value="{{ old('phone') }}" pattern="[0-9]{8,20}" maxlength="20"
                    aria-describedby="phone-hint" required>
                <p class="hint" id="phone-hint">Masukkan 8–20 angka tanpa spasi atau tanda hubung.</p>

                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password"
                    autocomplete="new-password" minlength="8" maxlength="72" required>
                <p class="hint">Gunakan minimal 8 karakter.</p>

                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    autocomplete="new-password" minlength="8" maxlength="72" required>
            </div>

            <button type="submit">Simpan nasabah</button>
        </form>
    </main>
</body>
</html>