@extends('layouts.sms')

@section('title', 'Edit Stock_Out')

@section('content')
<div class="card">
    <h1>Edit Stock_Out</h1>
    <p class="muted"><a href="{{ route('stock-out.index') }}">← Back to list</a></p>
    <form method="post" action="{{ route('stock-out.update', $stockOut) }}">
        @csrf
        @method('PUT')
        <label for="product_id">Product</label>
        <select id="product_id" name="product_id" required>
            @foreach($products as $p)
                <option value="{{ $p->product_id }}" @selected(old('product_id', $stockOut->product_id) == $p->product_id)>
                    {{ $p->name }} (#{{ $p->product_id }})
                </option>
            @endforeach
        </select>
        @error('product_id')<div class="error">{{ $message }}</div>@enderror

        <label for="trainer_id">Trainer</label>
        <select id="trainer_id" name="trainer_id" required>
            @foreach($trainers as $t)
                <option value="{{ $t->trainer_id }}" @selected(old('trainer_id', $stockOut->trainer_id) == $t->trainer_id)>
                    {{ $t->fullName() }} — {{ $t->trainer_trade }}
                </option>
            @endforeach
        </select>
        @error('trainer_id')<div class="error">{{ $message }}</div>@enderror

        <div class="row">
            <div class="field">
                <label for="out_date">Out date</label>
                <input id="out_date" type="date" name="out_date" value="{{ old('out_date', $stockOut->out_date?->format('Y-m-d')) }}" required>
                @error('out_date')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="quantity">Quantity</label>
                <input id="quantity" type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity', $stockOut->quantity) }}" required>
                @error('quantity')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <button type="submit">Update</button>
    </form>
</div>
@endsection
