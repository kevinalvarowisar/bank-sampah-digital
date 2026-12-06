@extends('layouts.petugas')

@section('title', 'Riwayat Penukaran')

@section('content')
    <style>
        .redemptions-table {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
        }

        .redemptions-table table { width: 100%; border-collapse: collapse; }
        .redemptions-table th,
        .redemptions-table td { padding: 12px 14px; text-align: left; }
        .redemptions-table thead { background: var(--sage-dark); color: var(--white); }
        .redemptions-table tbody tr + tr { border-top: 1px solid var(--border); }

        .redemptions-table button {
            padding: 6px 10px;
            border: 1px solid var(--sage);
            border-radius: 6px;
            background: var(--white);
            color: var(--sage-dark);
            font: inherit;
            cursor: pointer;
        }

        .redemption-link,
        .redemptions-pages a { color: var(--sage-dark); font-weight: 600; }
        .redemptions-pages { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 16px; }
        .redemption-error { color: #8c3737; }
    </style>

    <h1 id="redemptions-title">Riwayat Penukaran</h1>
    <p><a class="redemption-link" href="{{ route('redemptions.create') }}">+ Tukar Poin</a></p>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @error('redemption')
        <p class="redemption-error" role="alert">{{ $message }}</p>
    @enderror

    <div class="redemptions-table">
        <table aria-labelledby="redemptions-title">
            <thead>
                <tr>
                    <th scope="col">Waktu</th>
                    <th scope="col">Nasabah</th>
                    <th scope="col">Produk</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Total poin</th>
                    <th scope="col">Status</th>
                    <th scope="col">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($redemptions as $redemption)
                    <tr>
                        <td>{{ $redemption->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $redemption->user->name }}</td>
                        <th scope="row">{{ $redemption->reward_item_name }}</th>
                        <td>{{ $redemption->quantity }} unit</td>
                        <td>{{ number_format($redemption->total_points, 0, ',', '.') }} poin</td>
                        <td>
                            @if ($redemption->cancelled_at)
                                Dibatalkan
                                <br><small>{{ $redemption->cancelled_at->format('d/m/Y H:i') }}</small>
                            @else
                                Selesai
                            @endif
                        </td>
                        <td>
                            @if ($redemption->cancelled_at === null)
                                <form method="POST" action="{{ route('redemptions.cancel', $redemption) }}"
                                    onsubmit="return confirm('Batalkan penukaran dan kembalikan poin serta stok?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" aria-label="Batalkan penukaran nomor {{ $redemption->id }}">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada transaksi penukaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($redemptions->hasPages())
        <nav class="redemptions-pages" aria-label="Halaman riwayat penukaran">
            @if ($redemptions->previousPageUrl())
                <a href="{{ $redemptions->previousPageUrl() }}">Sebelumnya</a>
            @endif

            <span>Halaman {{ $redemptions->currentPage() }} dari {{ $redemptions->lastPage() }}</span>

            @if ($redemptions->nextPageUrl())
                <a href="{{ $redemptions->nextPageUrl() }}">Selanjutnya</a>
            @endif
        </nav>
    @endif
@endsection