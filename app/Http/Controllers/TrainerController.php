<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function create(): View
    {
        return view('trainers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'trainer_first_name' => ['required', 'string', 'max:120'],
            'trainer_last_name' => ['required', 'string', 'max:120'],
            'trainer_telephone' => ['required', 'string', 'max:32'],
            'trainer_trade' => ['required', 'string', 'max:120'],
        ]);

        Trainer::query()->create($validated);

        return redirect()->route('trainers.create')
            ->with('status', __('Trainer registered.'));
    }
}
