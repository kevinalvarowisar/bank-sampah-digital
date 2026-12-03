<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Sembako | SampahKu</title>

    <style>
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

        h1 { margin: 0 0 20px; }
        a { color: #405943; font-weight: 600; }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #dce4dc;
            border-radius: 12px;
            background: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
        }

        thead {
            background: #4f6b52;
            color: #fff;
        }

        tbody tr + tr { border-top: 1px solid #e8ebe4; }
        .nowrap { white-space: nowrap; }

        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .archive-button {
            padding: 5px 9px;
            border: 1px solid #849588;
            border-radius: 6px;
            background: #fff;
            color: #405943;
            font: inherit;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main>
        <h1 id="catalog-title">Katalog Sembako</h1>

        @can('manage-reward-items')
            <p><a href="{{ route('reward-items.create') }}">+ Tambah Produk</a></p>
        @endcan

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <div class="table-wrap">
            <table aria-labelledby="catalog-title">
                <thead>
                    <tr>
                        <th scope="col">Nama produk</th>
                        <th scope="col">Biaya poin</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Status</th>
                        @can('manage-reward-items')
                            <th scope="col">Tindakan</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rewardItems as $item)
                        <tr>
                            <th scope="row">{{ $item->name }}</th>
                            <td class="nowrap">{{ $item->points_cost }} poin</td>
                            <td class="nowrap">{{ $item->stock }} unit</td>
                            <td>{{ $item->is_active ? 'Aktif' : 'Diarsipkan' }}</td>

                            @can('manage-reward-items')
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('reward-items.edit', $item) }}"
                                            aria-label="Ubah {{ $item->name }}">Ubah</a>

                                        @if ($item->is_active)
                                            <form method="POST"
                                                action="{{ route('reward-items.archive', $item) }}"
                                                onsubmit="return confirm('Arsipkan produk ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="archive-button"
                                                    aria-label="Arsipkan {{ $item->name }}">
                                                    Arsipkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Gate::allows('manage-reward-items') ? 5 : 4 }}">
                                Belum ada produk sembako.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>