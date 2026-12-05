@extends('layouts.petugas')

@section('title', 'Tukar Poin')

@section('content')
    <style>
        .redemption-form {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .redemption-panel,
        .product-option {
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
        }

        .redemption-panel h2 { margin-top: 0; }

        .product-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            padding: 0;
            border: 0;
            margin: 20px 0 0;
        }

        .product-options legend { margin-bottom: 10px; font-weight: 700; }
        .product-option { display: flex; align-items: start; gap: 8px; cursor: pointer; }
        .product-option:focus-within { outline: 2px solid var(--sage); }
        .product-option small { display: block; margin-top: 4px; color: var(--muted); }

        .redemption-panel label[for] { display: block; margin-bottom: 6px; font-weight: 600; }

        .redemption-panel select,
        .redemption-panel input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--sage);
            border-radius: 8px;
            font: inherit;
        }

        .redemption-panel button {
            margin-top: 16px;
            padding: 10px 14px;
            border: 0;
            border-radius: 8px;
            background: var(--sage-dark);
            color: var(--white);
            font: inherit;
            cursor: pointer;
        }

        .redemption-errors { color: #8c3737; }

        @media (max-width: 720px) {
            .redemption-form { grid-template-columns: 1fr; }
        }
    </style>

    <h1>Tukar Poin</h1>
    <p><a href="{{ route('redemptions.index') }}">Lihat riwayat penukaran</a></p>

    @if ($errors->any())
        <ul class="redemption-errors" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if ($customers->isEmpty() || $rewardItems->isEmpty())
        <p>Penukaran membutuhkan akun nasabah dan produk aktif yang masih tersedia.</p>
    @else
        <form class="redemption-form" method="POST" action="{{ route('redemptions.store') }}">
            @csrf

            <section class="redemption-panel" aria-labelledby="customer-heading">
                <h2 id="customer-heading">Nasabah dan produk</h2>

                <label for="user_id">Pilih nasabah</label>
                <select id="user_id" name="user_id" required>
                    <option value="">Pilih nasabah</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>
                            {{ $customer->name }}
                            @if ($customer->customer_code)
                                ({{ $customer->customer_code }})
                            @endif
                            · {{ $customer->points_balance }} poin
                        </option>
                    @endforeach
                </select>

                <fieldset class="product-options">
                    <legend>Pilih satu produk</legend>

                    @foreach ($rewardItems as $item)
                        <label class="product-option">
                            <input type="radio" name="reward_item_id" value="{{ $item->id }}"
                                @checked(old('reward_item_id') == $item->id) required>
                            <span>
                                <strong>{{ $item->name }}</strong>
                                <small>{{ $item->points_cost }} poin per unit · Stok {{ $item->stock }}</small>
                            </span>
                        </label>
                    @endforeach
                </fieldset>
            </section>

            <section class="redemption-panel" aria-labelledby="confirmation-heading">
                <h2 id="confirmation-heading">Konfirmasi penukaran</h2>

                <label for="quantity">Jumlah unit</label>
                <input id="quantity" name="quantity" type="number" min="1" max="2147483647"
                    step="1" value="{{ old('quantity', 1) }}" required>

                <button type="submit">Simpan penukaran</button>
            </section>
        </form>
    @endif
@endsection