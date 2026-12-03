<?php

namespace App\Http\Controllers;

use App\Models\RewardItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:reward_items,name'],
            'points_cost' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ], [], [
            'name' => 'nama produk',
            'points_cost' => 'biaya poin',
            'stock' => 'stok',
        ]);

        RewardItem::create($validated);

        return redirect()
            ->route('reward-items.index')
            ->with('status', 'Produk sembako berhasil ditambahkan.');
    }
}