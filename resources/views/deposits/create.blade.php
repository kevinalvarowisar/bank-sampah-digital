@extends('layouts.petugas')

@section('title', 'Catat Setoran Sampah')

@section('content')
    <h1>Catat Setoran Sampah</h1>

    <p><a href="{{ route('deposits.index') }}">Lihat riwayat setoran</a></p>

    <form class="deposit-form" method="POST" action="{{ route('deposits.store') }}">
        @csrf

        <div class="deposit-field">
            <label for="user_id">Nasabah</label>
            <select id="user_id" name="user_id" required
                @error('user_id') aria-invalid="true" aria-describedby="user-id-error" @enderror>
                <option value="">Pilih nasabah</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>
                        {{ $customer->name }} ({{ $customer->customer_code }})
                    </option>
                @endforeach
            </select>

            @error('user_id')
                <small id="user-id-error" class="deposit-error" role="alert">{{ $message }}</small>
            @enderror
        </div>

        <div class="deposit-field">
            <label for="waste_category_id">Kategori sampah</label>
            <select id="waste_category_id" name="waste_category_id" required
                @error('waste_category_id') aria-invalid="true" aria-describedby="category-error" @enderror>
                <option value="">Pilih kategori sampah</option>
                @foreach ($wasteCategories as $category)
                    <option value="{{ $category->id }}" @selected(old('waste_category_id') == $category->id)>
                        {{ $category->name }} — {{ $category->points_per_unit }} poin per {{ $category->unit }}
                    </option>
                @endforeach
            </select>

            @error('waste_category_id')
                <small id="category-error" class="deposit-error" role="alert">{{ $message }}</small>
            @enderror
        </div>

        <div class="deposit-field">
            <label for="quantity">Jumlah setoran</label>
            <input id="quantity" name="quantity" type="number"
                min="0.001" max="999999999.999" step="0.001"
                value="{{ old('quantity') }}" required
                aria-describedby="quantity-help{{ $errors->has('quantity') ? ' quantity-error' : '' }}"
                @error('quantity') aria-invalid="true" @enderror>

            <small id="quantity-help">Gunakan bilangan bulat untuk kategori bersatuan pcs.</small>

            @error('quantity')
                <small id="quantity-error" class="deposit-error" role="alert">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Simpan setoran</button>
    </form>
@endsection