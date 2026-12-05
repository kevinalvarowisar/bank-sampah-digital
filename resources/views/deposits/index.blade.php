@extends('layouts.petugas')

@section('title', 'Riwayat Setoran Sampah')

@section('content')
    <h1>Riwayat Setoran Sampah</h1>

    <p><a href="{{ route('deposits.create') }}">Catat setoran baru</a></p>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @error('deposit')
        <p role="alert">{{ $message }}</p>
    @enderror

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
                    <td>{{ $deposit->cancelled_at ? 'Dibatalkan' : 'Aktif' }}</td>
                    <td>
                        @if ($deposit->cancelled_at === null)
                            <form method="POST" action="{{ route('deposits.cancel', $deposit) }}"
                                onsubmit="return confirm('Batalkan setoran ini? Poin dari setoran akan dikurangi dari saldo nasabah.');">
                                @csrf
                                @method('PATCH')

                                <button type="submit">Batalkan setoran</button>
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

    {{ $deposits->links() }}
@endsection