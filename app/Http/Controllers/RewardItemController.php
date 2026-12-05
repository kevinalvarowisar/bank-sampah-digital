<?php

namespace App\Http\Controllers;

use App\Models\RewardItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RewardItemController extends Controller
{
    public function index(): View
    {
        $rewardItems = RewardItem::query()
            ->orderBy('name')
            ->get();

        return view('reward-items.index', [
            'rewardItems' => $rewardItems,
        ]);
    }

    public function create(): View
    {
        return view('reward-items.create');
    }

    public function store(Request $request): RedirectResponse
    {
        RewardItem::create($this->validateProduct($request));

        return redirect()
            ->route('reward-items.index')
            ->with('status', 'Produk sembako berhasil ditambahkan.');
    }

    public function edit(RewardItem $rewardItem): View
    {
        return view('reward-items.edit', [
            'item' => $rewardItem,
        ]);
    }

    public function update(Request $request, RewardItem $rewardItem): RedirectResponse
    {
        $validated = $this->validateProduct($request, $rewardItem);
        $originalStock = (int) $validated['original_stock'];
        unset($validated['original_stock']);

        if ((int) $validated['stock'] === $originalStock) {
            unset($validated['stock']);
            $rewardItem->update($validated);
        } else {
            $updated = RewardItem::query()
                ->whereKey($rewardItem->getKey())
                ->where('stock', $originalStock)
                ->update($validated);

            if ($updated === 0) {
                throw ValidationException::withMessages([
                    'stock' => 'Stok sudah berubah. Muat ulang form dan periksa stok terbaru sebelum menyimpan.',
                ]);
            }
        }

        return redirect()
            ->route('reward-items.index')
            ->with('status', 'Produk sembako berhasil diperbarui.');
    }

    public function archive(RewardItem $rewardItem): RedirectResponse
    {
        $rewardItem->update(['is_active' => false]);

        return redirect()
            ->route('reward-items.index')
            ->with('status', 'Produk sembako berhasil diarsipkan.');
    }

    private function validateProduct(Request $request, ?RewardItem $item = null): array
    {
        $uniqueName = Rule::unique('reward_items', 'name');

        if ($item !== null) {
            $uniqueName->ignore($item);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'points_cost' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'original_stock' => $item === null
                ? ['exclude']
                : ['required', 'integer', 'min:0', 'max:4294967295'],
        ], [], [
            'name' => 'nama produk',
            'points_cost' => 'biaya poin',
            'stock' => 'stok',
        ]);
    }
}