<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function index(): View
    {
        $deposits = Deposit::with('user')
            ->latest('id')
            ->paginate(15);

        return view('deposits.index', [
            'deposits' => $deposits,
        ]);
    }

    public function create(): View
    {
        $customers = User::query()
            ->where('role', 'nasabah')
            ->orderBy('name')
            ->get();

        $wasteCategories = WasteCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('deposits.create', [
            'customers' => $customers,
            'wasteCategories' => $wasteCategories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'waste_category_id' => ['required', 'integer', 'exists:waste_categories,id'],
            'quantity' => ['required', 'numeric', 'decimal:0,3', 'min:0.001', 'max:999999999.999'],
        ], [], [
            'user_id' => 'nasabah',
            'waste_category_id' => 'kategori sampah',
            'quantity' => 'jumlah setoran',
        ]);

        DB::transaction(function () use ($validated) {
            $customer = User::query()->lockForUpdate()->findOrFail($validated['user_id']);
            $category = WasteCategory::query()->lockForUpdate()->findOrFail($validated['waste_category_id']);

            if ($customer->role !== 'nasabah') {
                throw ValidationException::withMessages([
                    'user_id' => 'Pilih akun nasabah.',
                ]);
            }

            if (! $category->is_active) {
                throw ValidationException::withMessages([
                    'waste_category_id' => 'Pilih kategori sampah yang masih aktif.',
                ]);
            }

            [$wholeUnits, $fraction] = array_pad(explode('.', (string) $validated['quantity'], 2), 2, '');
            $thousandths = (int) str_pad($fraction, 3, '0');

            if ($category->unit === 'pcs' && $thousandths !== 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah setoran dalam satuan pcs harus berupa bilangan bulat.',
                ]);
            }

            $pointsPerUnit = (int) $category->points_per_unit;
            $totalPoints = (int) $wholeUnits * $pointsPerUnit
                + intdiv($thousandths * $pointsPerUnit + 500, 1000);

            Deposit::create([
                'user_id' => $customer->id,
                'waste_category_id' => $category->id,
                'waste_category_name' => $category->name,
                'unit' => $category->unit,
                'quantity' => $validated['quantity'],
                'points_per_unit' => $pointsPerUnit,
                'total_points' => $totalPoints,
            ]);

            $customer->increment('points_balance', $totalPoints);
        }, 3);

        return redirect()
            ->route('deposits.index')
            ->with('status', 'Setoran sampah berhasil dicatat.');
    }

    public function cancel(Deposit $deposit): RedirectResponse
    {
        DB::transaction(function () use ($deposit) {
            $record = Deposit::query()->lockForUpdate()->findOrFail($deposit->id);

            if ($record->cancelled_at !== null) {
                throw ValidationException::withMessages([
                    'deposit' => 'Setoran ini sudah dibatalkan.',
                ]);
            }

            $customer = User::query()->lockForUpdate()->findOrFail($record->user_id);

            if ($customer->points_balance < $record->total_points) {
                throw ValidationException::withMessages([
                    'deposit' => 'Setoran tidak bisa dibatalkan karena saldo poin nasabah tidak cukup.',
                ]);
            }

            $customer->decrement('points_balance', $record->total_points);

            $record->cancelled_at = now();
            $record->save();
        }, 3);

        return redirect()
            ->route('deposits.index')
            ->with('status', 'Setoran berhasil dibatalkan dan saldo poin sudah disesuaikan.');
    }
}