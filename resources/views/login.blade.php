<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SampahKu</title>

    <style>
        :root {
            --sage: #537157;
            --sage-dark: #4f6b52;
            --ink: #26352c;
            --muted: #5d6e62;
            --cream: #f7f8f3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px 18px;
            color: var(--ink);
            background: var(--cream);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .layout {
            width: min(100%, 1000px);
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid #e8ebe4;
            border-radius: 26px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(48, 69, 51, .10);
        }

        .welcome {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 40px;
            overflow: hidden;
            padding: 42px;
            color: #fff;
            background: var(--sage);
        }

        .welcome::before,
        .welcome::after {
            position: absolute;
            content: "";
            border: 1px solid rgba(255, 255, 255, .17);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome::before {
            width: 360px;
            height: 360px;
            right: -150px;
            top: 125px;
        }

        .welcome::after {
            width: 260px;
            height: 260px;
            right: -100px;
            top: 175px;
        }

        .brand,
        .welcome-copy {
            position: relative;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 750;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .32);
            border-radius: 14px;
            background: rgba(255, 255, 255, .14);
            font-size: 24px;
            line-height: 1;
        }

        .eyebrow {
            margin: 0 0 12px;
            color: #e4eddf;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .welcome h1 {
            max-width: 390px;
            margin: 0;
            font-size: clamp(34px, 5vw, 52px);
            line-height: 1.08;
            letter-spacing: -.04em;
        }

        .welcome-description {
            max-width: 360px;
            margin: 18px 0 0;
            color: #eef4eb;
            font-size: 15px;
            line-height: 1.7;
        }

        .form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .form-wrap {
            width: 100%;
            max-width: 350px;
        }

        .form-wrap h2 {
            margin: 0 0 8px;
            font-size: 29px;
            letter-spacing: -.8px;
        }

        .subtitle {
            margin: 0 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .field {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 650;
        }

        .field input {
            width: 100%;
            min-height: 49px;
            padding: 0 14px;
            border: 1px solid #849588;
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            font-size: 16px;
        }

        .field input::placeholder {
            color: var(--muted);
        }

        .field input:focus,
        .submit:focus-visible,
        .remember input:focus-visible {
            outline: 2px solid var(--sage);
            outline-offset: 2px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 22px;
            color: var(--muted);
        }

        .remember input {
            margin: 0;
            accent-color: var(--sage-dark);
        }

        .submit {
            width: 100%;
            min-height: 49px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: var(--sage-dark);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .submit:hover {
            background: #405943;
        }

        .account-help {
            margin: 22px 0 0;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
            line-height: 1.5;
        }

        .error {
            margin: 0 0 18px;
            padding: 11px 13px;
            border-radius: 9px;
            color: #8c3737;
            background: #fff0ef;
            font-size: 13px;
        }

        @media (max-width: 720px) {
            .layout {
                max-width: 470px;
                min-height: 0;
                grid-template-columns: 1fr;
            }

            .welcome {
                gap: 26px;
                padding: 28px;
            }

            .form-side {
                padding: 32px 28px;
            }
        }

        @media (max-width: 380px) {
            .welcome,
            .form-side {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
    <main class="layout">
        <section class="welcome" aria-label="Tentang SampahKu">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">♻</span>
                <span>SampahKu</span>
            </div>

            <div class="welcome-copy">
                <p class="eyebrow">Bank Sampah Digital</p>
                <h1>Setor sampah, kumpulkan poin.</h1>
                <p class="welcome-description">
                    Tukar poin dengan sembako dan lihat saldo serta riwayat transaksi di SampahKu.
                </p>
            </div>
        </section>

        <section class="form-side" aria-labelledby="login-title">
            <div class="form-wrap">
                <h2 id="login-title">Masuk ke SampahKu</h2>
                <p class="subtitle">Gunakan nomor telepon atau kode nasabah Anda.</p>

                @if ($errors->any())
                    <p class="error" role="alert">{{ $errors->first() }}</p>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <div class="field">
                        <label for="login">Nomor telepon atau kode nasabah</label>
                        <input
                            id="login"
                            name="login"
                            type="text"
                            value="{{ old('login') }}"
                            placeholder="081234567890 atau SK-DEMO"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <label class="remember" for="remember">
                        <input id="remember" name="remember" type="checkbox" value="1">
                        Ingat saya
                    </label>

                    <button class="submit" type="submit">Masuk</button>
                </form>

                <p class="account-help">Belum punya akun? Hubungi petugas bank sampah.</p>
            </div>
        </section>
    </main>
</body>
</html>