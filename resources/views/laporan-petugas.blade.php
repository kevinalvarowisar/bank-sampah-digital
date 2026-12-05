@extends('layouts.petugas')

@section('title', 'Laporan Petugas')

@section('content')
    <h1>Laporan Petugas</h1>

    <section aria-labelledby="waste-totals-heading">
        <h2 id="waste-totals-heading">Sampah terkumpul per jenis</h2>

        <table>
            <thead>
                <tr>
                    <th scope="col">Jenis sampah</th>
                    <th scope="col">Jumlah terkumpul</th>
                    <th scope="col">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($wasteTotals as $total)
                    <tr>
                        <th scope="row">{{ $total->waste_category_name }}</th>
                        <td>{{ rtrim(rtrim(number_format((float) $total->total_quantity, 3, ',', '.'), '0'), ',') }}</td>
                        <td>{{ $total->unit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Belum ada setoran aktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section aria-labelledby="points-summary-heading">
        <h2 id="points-summary-heading">Ringkasan poin</h2>

        <dl>
            <dt>Poin dari setoran</dt>
            <dd>{{ number_format($depositPoints, 0, ',', '.') }} poin</dd>

            <dt>Poin yang ditukar</dt>
            <dd>{{ number_format($redeemedPoints, 0, ',', '.') }} poin</dd>
        </dl>
    </section>
@endsection