<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Redemption;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'petugas', 403);

        $activeDeposits = Deposit::query()->whereNull('cancelled_at');

        $wasteTotals = (clone $activeDeposits)
            ->select('waste_category_name', 'unit')
            ->selectRaw('SUM(quantity) AS total_quantity')
            ->groupBy('waste_category_name', 'unit')
            ->orderBy('waste_category_name')
            ->orderBy('unit')
            ->get();

        return view('laporan-petugas', [
            'wasteTotals' => $wasteTotals,
            'depositPoints' => $activeDeposits->sum('total_points'),
            'redeemedPoints' => Redemption::query()
                ->whereNull('cancelled_at')
                ->sum('total_points'),
        ]);
    }
}