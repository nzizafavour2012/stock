<?php

namespace App\Http\Controllers;

use App\Models\ProductIn;
use App\Models\StockOut;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Trainer requests by trade, line detail, and stock balance per product.
     */
    public function index(Request $request): View
    {
        $trade = $request->string('trainer_trade')->trim()->toString();

        $linesQuery = StockOut::query()
            ->with(['productIn', 'trainer', 'storekeeper'])
            ->when($trade !== '', function ($q) use ($trade) {
                $q->whereHas('trainer', fn ($t) => $t->where('trainer_trade', $trade));
            })
            ->orderBy('out_date', 'desc')
            ->orderBy('id', 'desc');

        $lines = $linesQuery->get();

        $trades = Trainer::query()
            ->orderBy('trainer_trade')
            ->pluck('trainer_trade')
            ->unique()
            ->values();

        $balances = [];
        foreach (ProductIn::query()->orderBy('name')->get() as $product) {
            $outSum = (float) StockOut::query()
                ->where('product_id', $product->product_id)
                ->sum('quantity');
            $balances[$product->product_id] = [
                'product' => $product,
                'total_in' => (float) $product->quantity,
                'total_out' => $outSum,
                'balance' => (float) $product->quantity - $outSum,
            ];
        }

        return view('reports.index', [
            'lines' => $lines,
            'balances' => $balances,
            'trainerTrade' => $trade,
            'trades' => $trades,
        ]);
    }
}
