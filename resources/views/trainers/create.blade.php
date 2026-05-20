@extends('layouts.sms')

@section('title', 'Trainer')

@section('content')
<div class="card">
    <h1>Trainer (insert only)</h1>
    <p class="muted">Register a trainer who may request stock.</p>
    <form method="post" action="{{ route('trainers.store') }}">
        @csrf
        <div class="row">
            <div class="field">
                <label for="trainer_first_name">First name</label>
                <input id="trainer_first_name" name="trainer_first_name" value="{{ old('trainer_first_name') }}" required>
                @error('trainer_first_name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="trainer_last_name">Last name</label>
                <input id="trainer_last_name" name="trainer_last_name" value="{{ old('trainer_last_name') }}" required>
                @error('trainer_last_name')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <label for="trainer_telephone">Telephone</label>
        <input id="trainer_telephone" name="trainer_telephone" value="{{ old('trainer_telephone') }}" required>
        @error('trainer_telephone')<div class="error">{{ $message }}</div>@enderror

        <label for="trainer_trade">Trade / department</label>
        <input id="trainer_trade" name="trainer_trade" value="{{ old('trainer_trade') }}" required>
        @error('trainer_trade')<div class="error">{{ $message }}</div>@enderror

        <button type="submit">Save trainer</button>
    </form>
</div>
@endsection
