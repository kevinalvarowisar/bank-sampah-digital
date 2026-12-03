@extends('layouts.petugas')

@section('title', 'Laporan Petugas')

@section('content')
    <h1>Laporan Petugas</h1>

    <section aria-labelledby="waste-summary">
        <h2 id="waste-summary">Sampah terkumpul per jenis</h2>
        <p>Ringkasan setoran akan tersedia setelah modul setoran terhubung. Kilogram dan pcs akan dihitung terpisah.</p>
    </section>

    <section aria-labelledby="points-summary">
        <h2 id="points-summary">Ringkasan poin</h2>
        <dl>
            <dt>Poin dari setoran</dt>
            <dd>Belum tersedia</dd>

            <dt>Poin yang ditukar</dt>
            <dd>Belum tersedia</dd>
        </dl>
    </section>
@endsection