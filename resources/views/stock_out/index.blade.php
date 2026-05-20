@extends('layouts.sms')

@section('title', 'Stock_Out')

@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
        <h1 style="margin:0;">Stock_Out</h1>
        <a href="{{ route('stock-out.create') }}" class="btn">New stock-out</a>
    </div>
    <p class="muted">List, update, and delete stock issues. Insert new records from “New stock-out”.</p>

    <div style="overflow-x:auto;">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Trainer</th>
                <th>Trade</th>
                <th>Out date</th>
                <th>Storekeeper</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($stockOuts as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->productIn?->name ?? '—' }} <span class="muted">(#{{ $row->product_id }})</span></td>
                    <td>{{ $row->quantity }}</td>
                    <td>{{ $row->trainer?->fullName() ?? '—' }}</td>
                    <td>{{ $row->trainer?->trainer_trade ?? '—' }}</td>
                    <td>{{ $row->out_date?->format('Y-m-d') }}</td>
                    <td>{{ $row->storekeeper?->name ?? '—' }}</td>
                    <td class="actions">
                        <a href="{{ route('stock-out.edit', $row) }}" class="btn secondary" style="font-size:0.85rem;padding:0.35rem 0.65rem;">Edit</a>
                        <form action="{{ route('stock-out.destroy', $row) }}" method="post" onsubmit="return confirm('Delete this stock-out?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger" style="font-size:0.85rem;padding:0.35rem 0.65rem;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No stock-out records yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
