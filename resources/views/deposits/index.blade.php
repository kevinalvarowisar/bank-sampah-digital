@extends('layouts.petugas')

@section('title', 'Riwayat Setoran Sampah')

@section('content')
    <div class="deposit-history-heading">
        <h1>Riwayat Setoran Sampah</h1>
        <a class="deposit-history-action" href="{{ route('deposits.create') }}">Catat setoran baru</a>
    </div>

    @if (session('status'))
        <p class="deposit-history-notice" role="status">{{ session('status') }}</p>
    @endif

    @error('deposit')
        <p class="deposit-history-notice deposit-history-notice-error" role="alert">{{ $message }}</p>
    @enderror

    <div class="deposit-history-table" role="region" aria-label="Tabel riwayat setoran sampah" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Nasabah</th>
                    <th scope="col">Kategori sampah</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Poin</th>
                    <th scope="col">Status</th>
                    <th scope="col">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deposits as $deposit)
                    <tr>
                        <td>{{ $deposit->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $deposit->user->name }}</td>
                        <td>{{ $deposit->waste_category_name }}</td>
                        <td>{{ number_format((float) $deposit->quantity, $deposit->unit === 'pcs' ? 0 : 3, ',', '.') }} {{ $deposit->unit }}</td>
                        <td>{{ number_format($deposit->total_points, 0, ',', '.') }}</td>
                        <td>
                            @if ($deposit->cancelled_at === null)
                                <span class="deposit-status deposit-status-active">Aktif</span>
                            @else
                                <span class="deposit-status">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            @if ($deposit->cancelled_at === null)
                                <form method="POST" action="{{ route('deposits.cancel', $deposit) }}"
                                    onsubmit="return confirm('Batalkan setoran ini? Poin dari setoran akan dikurangi dari saldo nasabah.');">
                                    @csrf
                                    @method('PATCH')

                                    <button class="deposit-cancel" type="submit">Batalkan setoran</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada setoran sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $deposits->links() }}
@endsection