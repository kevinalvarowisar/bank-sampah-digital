<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
        WasteCategory::create($this->validateCategory($request));

        return redirect()
            ->route('waste-categories.index')
            ->with('status', 'Kategori sampah berhasil ditambahkan.');
    }

    public function edit(WasteCategory $wasteCategory): View
    {
        return view('waste-categories.edit', [
            'category' => $wasteCategory,
        ]);
    }

    public function update(Request $request, WasteCategory $wasteCategory): RedirectResponse
    {
        $wasteCategory->update($this->validateCategory($request, $wasteCategory));

        return redirect()
            ->route('waste-categories.index')
            ->with('status', 'Kategori sampah berhasil diperbarui.');
    }
        public function archive(WasteCategory $wasteCategory): RedirectResponse
    {
        $wasteCategory->update(['is_active' => false]);

        return redirect()
            ->route('waste-categories.index')
            ->with('status', 'Kategori sampah berhasil diarsipkan.');
    }

    private function validateCategory(Request $request, ?WasteCategory $category = null): array
    {
        $uniqueName = Rule::unique('waste_categories', 'name');

        if ($category !== null) {
            $uniqueName->ignore($category);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'material_group' => ['required', 'in:Plastik,Kertas,Logam,Kaca'],
            'unit' => ['required', 'in:kg,pcs'],
            'points_per_unit' => ['required', 'integer', 'min:1', 'max:4294967295'],
        ], [], [
            'name' => 'nama jenis sampah',
            'material_group' => 'kelompok',
            'unit' => 'satuan',
            'points_per_unit' => 'poin per satuan',
        ]);
    }
}