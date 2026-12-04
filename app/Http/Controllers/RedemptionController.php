<?php

namespace App\Http\Controllers;

use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RedemptionController extends Controller
{
    public function index(): View
    {
        $redemptions = Redemption::with('user')
            ->latest('id')
            ->paginate(15);

        return view('redemptions.index', compact('redemptions'));
    }

    public function create(): View
    {
        $customers = User::where('role', 'nasabah')->orderBy('name')->get();
        $rewardItems = RewardItem::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('redemptions.create', compact('customers', 'rewardItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'reward_item_id' => ['required', 'integer', 'exists:reward_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        DB::transaction(function () use ($validated) {
            $customer = User::query()->lockForUpdate()->findOrFail($validated['user_id']);
            $item = RewardItem::query()->lockForUpdate()->findOrFail($validated['reward_item_id']);
            $quantity = (int) $validated['quantity'];

            if ($customer->role !== 'nasabah') {
                throw ValidationException::withMessages([
                    'user_id' => 'Pilih akun nasabah.',
                ]);
            }

            if (! $item->is_active || $item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'reward_item_id' => 'Produk sedang tidak aktif atau stoknya tidak cukup.',
                ]);
            }

            $totalPoints = $item->points_cost * $quantity;

            if ($customer->points_balance < $totalPoints) {
                throw ValidationException::withMessages([
                    'user_id' => 'Saldo poin nasabah tidak cukup.',
                ]);
            }

            Redemption::create([
                'user_id' => $customer->id,
                'reward_item_id' => $item->id,
                'reward_item_name' => $item->name,
                'points_cost' => $item->points_cost,
                'quantity' => $quantity,
                'total_points' => $totalPoints,
            ]);

            $customer->decrement('points_balance', $totalPoints);
            $item->decrement('stock', $quantity);
        }, 3);

        return redirect()->route('redemptions.index')
            ->with('status', 'Penukaran poin berhasil dicatat.');
    }

    public function cancel(Redemption $redemption): RedirectResponse
    {
        DB::transaction(function () use ($redemption) {
            $transaction = Redemption::query()->lockForUpdate()->findOrFail($redemption->id);

            if ($transaction->cancelled_at !== null) {
                throw ValidationException::withMessages([
                    'redemption' => 'Penukaran ini sudah dibatalkan.',
                ]);
            }

            $customer = User::query()->lockForUpdate()->findOrFail($transaction->user_id);
            $item = RewardItem::query()->lockForUpdate()->findOrFail($transaction->reward_item_id);

            if ($item->stock > 4294967295 - $transaction->quantity) {
                throw ValidationException::withMessages([
                    'redemption' => 'Stok setelah pembatalan akan melebihi batas penyimpanan.',
                ]);
            }

            $customer->increment('points_balance', $transaction->total_points);
            $item->increment('stock', $transaction->quantity);

            $transaction->cancelled_at = now();
            $transaction->save();
        }, 3);

        return redirect()->route('redemptions.index')
            ->with('status', 'Penukaran dibatalkan. Saldo poin dan stok sudah dikembalikan.');
    }
}