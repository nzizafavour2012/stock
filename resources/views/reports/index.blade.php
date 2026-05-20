@extends('layouts.sms')

@section('title', 'Report')

@section('content')
<div class="card">
    <h1>Trainer requests & stock balance</h1>
    <p class="muted">Filter by trainer trade to list products requested by trainers in that trade. Stock balance is computed per Product_In line (quantity in minus total quantity out).</p>

    <form method="get" action="{{ route('reports.index') }}" class="row" style="margin-bottom:1rem;">
        <div class="field">
            <label for="trainer_trade">Trainer trade</label>
            <select id="trainer_trade" name="trainer_trade" onchange="this.form.submit()">
                <option value="">All trades</option>
                @foreach($trades as $t)
                    <option value="{{ $t }}" @selected($trainerTrade === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="align-self:flex-end;">
            <button type="submit" class="secondary">Apply filter</button>
        </div>
    </form>

    <h2 style="font-size:1.05rem;margin-top:0;">Requested lines</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
            <tr>
                <th>Out date</th>
                <th>Product</th>
                <th>Spec</th>
                <th>Unit</th>
                <th>Qty out</th>
                <th>Trainer</th>
                <th>Trade</th>
                <th>Recorded by</th>
            </tr>
            </thead>
            <tbody>
            @forelse($lines as $line)
                <tr>
                    <td>{{ $line->out_date?->format('Y-m-d') }}</td>
                    <td>{{ $line->productIn?->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($line->productIn?->specification ?? '', 40) }}</td>
                    <td>{{ $line->productIn?->unit_of_measurement }}</td>
                    <td>{{ $line->quantity }}</td>
                    <td>{{ $line->trainer?->fullName() }}</td>
                    <td>{{ $line->trainer?->trainer_trade }}</td>
                    <td>{{ $line->storekeeper?->name }}</td>
                </tr>
            @empty
                <tr><td colspan="8">No matching stock-out lines.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 style="font-size:1.05rem;margin-top:0;">Stock balance by product line</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
            <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Total in (line)</th>
                <th>Total out</th>
                <th>Balance</th>
            </tr>
            </thead>
            <tbody>
            @foreach($balances as $pid => $b)
                <tr>
                    <td>{{ $pid }}</td>
                    <td>{{ $b['product']->name }}</td>
                    <td>{{ number_format($b['total_in'], 2) }}</td>
                    <td>{{ number_format($b['total_out'], 2) }}</td>
                    <td>{{ number_format($b['balance'], 2) }}</td>
                </tr>
            @endforeach
            @if(count($balances) === 0)
                <tr><td colspan="5">No product_in records.</td></tr>
            @endif
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top:2rem;">
    <h2 style="font-size:1rem;margin-top:0;">Approval & signatures</h2>
    <p><strong>Storekeeper approval:</strong> {{ auth()->user()->name }}</p>
    <p class="muted" style="margin-bottom:1.5rem;">Upon final approval, replace signature placeholders with printed names or wet signatures.</p>

    <div class="row" style="align-items:flex-start;max-width:720px;">
        <div class="field">
            <p style="margin:0 0 0.25rem;font-size:0.9rem;color:var(--muted);">Requester (Trainer)</p>
            <div class="sig-line"></div>
            <p class="muted" style="margin:0.35rem 0 0;font-size:0.8rem;">Signature / name placeholder</p>
        </div>
        <div class="field">
            <p style="margin:0 0 0.25rem;font-size:0.9rem;color:var(--muted);">Storekeeper</p>
            <div class="sig-line"></div>
            <p class="muted" style="margin:0.35rem 0 0;font-size:0.8rem;">Signature / name: {{ auth()->user()->name }}</p>
        </div>
    </div>
</div>
@endsection
