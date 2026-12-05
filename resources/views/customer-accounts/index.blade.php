<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Nasabah | SampahKu</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f7f8f3;
            color: #26352c;
            font-family: system-ui, sans-serif;
        }

        main {
            max-width: 960px;
            margin: 0 auto;
            padding: 32px 16px;
        }

        h1 { margin: 0 0 18px; }
        a { color: #405943; font-weight: 600; }

        .search {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin: 20px 0;
        }

        .search label { flex-basis: 100%; font-weight: 600; }

        .search input {
            flex: 1 1 220px;
            min-width: 0;
            padding: 10px 12px;
            border: 1px solid #849588;
            border-radius: 8px;
            font: inherit;
        }

        .search button {
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            background: #4f6b52;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #dce4dc;
            border-radius: 12px;
            background: #fff;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; text-align: left; }
        thead { background: #4f6b52; color: #fff; }
        tbody tr + tr { border-top: 1px solid #e8ebe4; }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            margin-top: 18px;
        }

        .error { color: #8c3737; }
    </style>
</head>
<body>
    <main>
        <h1 id="customer-title">Kelola Nasabah</h1>

        <p><a href="{{ route('customer-accounts.create') }}">+ Tambah Nasabah</a></p>

        <form class="search" method="GET" action="{{ route('customer-accounts.index') }}">
            <label for="q">Cari nasabah</label>
            <input id="q" name="q" type="search" value="{{ $search }}" maxlength="100"
                placeholder="Nama, nomor telepon, atau kode nasabah">
            <button type="submit">Cari</button>

            @if ($search !== '')
                <a href="{{ route('customer-accounts.index') }}">Hapus pencarian</a>
            @endif
        </form>

        @error('q')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <div class="table-wrap">
            <table aria-labelledby="customer-title">
                <thead>
                    <tr>
                        <th scope="col">Nama nasabah</th>
                        <th scope="col">Nomor telepon</th>
                        <th scope="col">Kode nasabah</th>
                        <th scope="col">Saldo poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <th scope="row">{{ $customer->name }}</th>
                            <td>{{ $customer->phone ?? 'Belum diisi' }}</td>
                            <td>{{ $customer->customer_code ?? 'Belum ada' }}</td>
                            <td>{{ $customer->points_balance }} poin</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                {{ $search === '' ? 'Belum ada nasabah.' : 'Tidak ada nasabah yang cocok dengan pencarian.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <nav class="pagination" aria-label="Halaman daftar nasabah">
                @if ($customers->previousPageUrl())
                    <a href="{{ $customers->previousPageUrl() }}">Sebelumnya</a>
                @endif

                <span>Halaman {{ $customers->currentPage() }} dari {{ $customers->lastPage() }}</span>

                @if ($customers->nextPageUrl())
                    <a href="{{ $customers->nextPageUrl() }}">Selanjutnya</a>
                @endif
            </nav>
        @endif
    </main>
</body>
</html>