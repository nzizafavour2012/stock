@extends('layouts.sms')

@section('title', 'New Stock_Out')

@section('content')
<div class="card">
    <h1>New Stock_Out (insert)</h1>
    <p class="muted"><a href="{{ route('stock-out.index') }}">← Back to list</a></p>
    <form method="post" action="{{ route('stock-out.store') }}">
        @csrf
        <label for="product_id">Product (from Product_In)</label>
        <select id="product_id" name="product_id" required>
            <option value="">— Select —</option>
            @foreach($products as $p)
                <option value="{{ $p->product_id }}" @selected(old('product_id') == $p->product_id)>
                    {{ $p->name }} ({{ $p->unit_of_measurement }}, balance context #{{ $p->product_id }})
                </option>
            @endforeach
        </select>
        @error('product_id')<div class="error">{{ $message }}</div>@enderror

        <label for="trainer_id">Trainer</label>
        <select id="trainer_id" name="trainer_id" required>
            <option value="">— Select —</option>
            @foreach($trainers as $t)
                <option value="{{ $t->trainer_id }}" @selected(old('trainer_id') == $t->trainer_id)>
                    {{ $t->fullName() }} — {{ $t->trainer_trade }}
                </option>
            @endforeach
        </select>
        @error('trainer_id')<div class="error">{{ $message }}</div>@enderror

        <div class="row">
            <div class="field">
                <label for="out_date">Out date</label>
                <input id="out_date" type="date" name="out_date" value="{{ old('out_date', now()->toDateString()) }}" required>
                @error('out_date')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="quantity">Quantity out</label>
                <input id="quantity" type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity', '1') }}" required>
                @error('quantity')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <button type="submit">Save stock-out</button>
    </form>
</div>
@endsection
