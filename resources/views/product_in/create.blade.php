@extends('layouts.sms')

@section('title', 'Product_In')

@section('content')
<div class="card">
    <h1>Product_In (insert only)</h1>
    <p class="muted">Record goods received. Total price is calculated from quantity × unit price.</p>
    <form method="post" action="{{ route('product-in.store') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name') }}" required>
        @error('name')<div class="error">{{ $message }}</div>@enderror

        <label for="specification">Specification</label>
        <textarea id="specification" name="specification">{{ old('specification') }}</textarea>
        @error('specification')<div class="error">{{ $message }}</div>@enderror

        <label for="unit_of_measurement">Unit of measurement</label>
        <input id="unit_of_measurement" name="unit_of_measurement" value="{{ old('unit_of_measurement') }}" required>
        @error('unit_of_measurement')<div class="error">{{ $message }}</div>@enderror

        <div class="row">
            <div class="field">
                <label for="quantity">Quantity</label>
                <input id="quantity" type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity') }}" required>
                @error('quantity')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="unit_price">Unit price</label>
                <input id="unit_price" type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price') }}" required>
                @error('unit_price')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <label for="in_date">In date</label>
        <input id="in_date" type="date" name="in_date" value="{{ old('in_date', now()->toDateString()) }}" required>
        @error('in_date')<div class="error">{{ $message }}</div>@enderror

        <button type="submit">Save stock-in</button>
    </form>
</div>
@endsection
