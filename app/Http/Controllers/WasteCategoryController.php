<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteCategoryController extends Controller
{
    public function index(): View
    {
        $categories = WasteCategory::query()
            ->orderBy('material_group')
            ->orderBy('name')
            ->get();

        return view('waste-categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('waste-categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:waste_categories,name'],
            'material_group' => ['required', 'in:Plastik,Kertas,Logam,Kaca'],
            'unit' => ['required', 'in:kg,pcs'],
            'points_per_unit' => ['required', 'integer', 'min:1', 'max:4294967295'],
        ], [], [
            'name' => 'nama jenis sampah',
            'material_group' => 'kelompok',
            'unit' => 'satuan',
            'points_per_unit' => 'poin per satuan',
        ]);

        WasteCategory::create($validated);

        return redirect()
            ->route('waste-categories.index')
            ->with('status', 'Kategori sampah berhasil ditambahkan.');
    }
}