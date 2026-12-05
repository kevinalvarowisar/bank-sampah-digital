<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Sampah | SampahKu</title>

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

        caption {
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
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
        <h1>Kategori Sampah</h1>

        @can('manage-waste-categories')
            <p><a href="{{ route('waste-categories.create') }}">+ Tambah Kategori</a></p>
        @endcan

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <div class="table-wrap">
            <table>
                <caption>Katalog SampahKu</caption>
                <thead>
                    <tr>
                        <th scope="col">Jenis sampah</th>
                        <th scope="col">Kelompok</th>
                        <th scope="col">Tarif poin</th>
                        <th scope="col">Status</th>
                        @can('manage-waste-categories')
                            <th scope="col">Tindakan</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <th scope="row">{{ $category->name }}</th>
                            <td>{{ $category->material_group }}</td>
                            <td class="nowrap">
                                {{ $category->points_per_unit }} poin/{{ $category->unit }}
                            </td>
                            <td>{{ $category->is_active ? 'Aktif' : 'Diarsipkan' }}</td>

                            @can('manage-waste-categories')
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('waste-categories.edit', $category) }}"
                                            aria-label="Ubah {{ $category->name }}">Ubah</a>

                                        @if ($category->is_active)
                                            <form method="POST"
                                                action="{{ route('waste-categories.archive', $category) }}"
                                                onsubmit="return confirm('Arsipkan kategori ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="archive-button"
                                                    aria-label="Arsipkan {{ $category->name }}">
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
                            <td colspan="{{ Gate::allows('manage-waste-categories') ? 5 : 4 }}">
                                Belum ada kategori sampah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>