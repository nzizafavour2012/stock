<?php

namespace App\Http\Controllers;

use App\Models\ProductIn;
use App\Models\StockOut;
use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function index(): View
    {
        $stockOuts = StockOut::query()
            ->with(['productIn', 'trainer', 'storekeeper'])
            ->orderByDesc('out_date')
            ->orderByDesc('id')
            ->limit(200)
            ->get();

        return view('stock_out.index', compact('stockOuts'));
    }

    public function create(): View
    {
        $products = ProductIn::query()->orderBy('name')->get();
        $trainers = Trainer::query()->orderBy('trainer_last_name')->get();

        return view('stock_out.create', compact('products', 'trainers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:product_in,product_id'],
            'trainer_id' => ['required', 'exists:trainers,trainer_id'],
            'out_date' => ['required', 'date'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        StockOut::query()->create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('stock-out.index')
            ->with('status', __('Stock-out recorded.'));
    }

    public function edit(StockOut $stockOut): View
    {
        $products = ProductIn::query()->orderBy('name')->get();
        $trainers = Trainer::query()->orderBy('trainer_last_name')->get();

        return view('stock_out.edit', compact('stockOut', 'products', 'trainers'));
    }

    public function update(Request $request, StockOut $stockOut): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:product_in,product_id'],
            'trainer_id' => ['required', 'exists:trainers,trainer_id'],
            'out_date' => ['required', 'date'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        $stockOut->update($validated);

        return redirect()->route('stock-out.index')
            ->with('status', __('Stock-out updated.'));
    }

    public function destroy(StockOut $stockOut): RedirectResponse
    {
        $stockOut->delete();

        return redirect()->route('stock-out.index')
            ->with('status', __('Stock-out deleted.'));
    }
}
