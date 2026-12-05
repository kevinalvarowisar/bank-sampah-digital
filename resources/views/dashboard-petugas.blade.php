@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
    <h1>Dashboard Petugas</h1>

    <nav class="dashboard-actions" aria-label="Aksi utama petugas">
        <a class="dashboard-action" href="{{ route('deposits.create') }}">
            <span class="dashboard-action-title">Catat Setoran</span>
            <span>Timbang sampah dan tambahkan poin ke saldo nasabah.</span>
        </a>

        <a class="dashboard-action" href="{{ route('redemptions.create') }}">
            <span class="dashboard-action-title">Buat Penukaran</span>
            <span>Tukarkan saldo poin nasabah dengan sembako.</span>
        </a>
    </nav>
@endsection