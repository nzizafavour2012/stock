<?php

namespace App\Http\Controllers;

use App\Models\ProductIn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductInController extends Controller
{
    public function create(): View
    {
        return view('product_in.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specification' => ['nullable', 'string', 'max:2000'],
            'unit_of_measurement' => ['required', 'string', 'max:64'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'in_date' => ['required', 'date'],
        ]);

        $qty = (float) $validated['quantity'];
        $unit = (float) $validated['unit_price'];
        $total = round($qty * $unit, 2);

        ProductIn::query()->create([
            ...$validated,
            'total_price' => $total,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('product-in.create')
            ->with('status', __('Product stock-in recorded.'));
    }
}
