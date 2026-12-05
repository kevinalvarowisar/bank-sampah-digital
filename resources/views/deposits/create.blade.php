@extends('layouts.petugas')

@section('title', 'Catat Setoran Sampah')

@section('content')
    <h1>Catat Setoran Sampah</h1>

    <p><a href="{{ route('deposits.index') }}">Lihat riwayat setoran</a></p>

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('deposits.store') }}">
        @csrf

        <p>
            <label for="user_id">Nasabah</label>
            <select id="user_id" name="user_id" required>
                <option value="">Pilih nasabah</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>
                        {{ $customer->name }} ({{ $customer->customer_code }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="waste_category_id">Kategori sampah</label>
            <select id="waste_category_id" name="waste_category_id" required>
                <option value="">Pilih kategori sampah</option>
                @foreach ($wasteCategories as $category)
                    <option value="{{ $category->id }}" @selected(old('waste_category_id') == $category->id)>
                        {{ $category->name }} — {{ $category->points_per_unit }} poin per {{ $category->unit }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="quantity">Jumlah setoran</label>
            <input id="quantity" name="quantity" type="number" min="0.001"
                step="0.001" value="{{ old('quantity') }}" aria-describedby="quantity-help" required>
            <small id="quantity-help">Gunakan bilangan bulat untuk kategori bersatuan pcs.</small>
        </p>

        <button type="submit">Simpan setoran</button>
    </form>
@endsection
