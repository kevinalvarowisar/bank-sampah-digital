<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Nasabah | SampahKu</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f7f8f3;
            color: #26352c;
            font-family: system-ui, sans-serif;
        }

        header {
            background: #537157;
            color: #fff;
        }

        .header-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            max-width: 960px;
            margin: 0 auto;
            padding: 14px 20px;
        }

        .brand { font-size: 1.25rem; font-weight: 700; }

        .logout {
            padding: 7px 12px;
            border: 1px solid #fff;
            border-radius: 8px;
            background: transparent;
            color: inherit;
            font: inherit;
            cursor: pointer;
        }

        .logout:hover,
        .logout:focus-visible {
            background: #fff;
            color: #405943;
        }

        main {
            max-width: 960px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        h1 { margin: 0 0 8px; }
        .customer-code { margin: 0 0 24px; color: #5d6e62; }

        .balance-card {
            max-width: 420px;
            padding: 24px;
            border: 1px solid #dce4dc;
            border-radius: 12px;
            background: #e7eee4;
        }

        .balance-card h2 { margin: 0 0 8px; font-size: 1rem; }
        .balance { margin: 0; font-size: 2rem; font-weight: 750; }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <span class="brand">SampahKu</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main>
        <h1>Halo, {{ $customer->name }}!</h1>
        <p class="customer-code">Kode nasabah {{ $customer->customer_code ?? 'belum tersedia' }}</p>

        <section class="balance-card" aria-labelledby="balance-title">
            <h2 id="balance-title">Saldo poin</h2>
            <p class="balance">{{ number_format($customer->points_balance, 0, ',', '.') }} poin</p>
        </section>
    </main>
</body>
</html>