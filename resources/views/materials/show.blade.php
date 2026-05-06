@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold">{{ $material->name }}</h2>
        <p class="text-sm text-gray-600">Type: <span class="font-semibold">{{ $material->type }}</span></p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('materials.index') }}" class="text-sm text-gray-700 hover:underline">← Back to materials</a>
        <a href="{{ route('stocks.create', ['material_id' => $material->id]) }}" class="bg-green-600 text-white px-4 py-2 rounded text-sm">Restock</a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="col-span-2 bg-white rounded p-4 shadow-sm">
        <h3 class="font-bold mb-2">Stock In</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700 font-bold uppercase text-xs">
                    <tr>
                        <th class="p-3 border-b">Batch</th>
                        <th class="p-3 border-b">Supplier</th>
                        <th class="p-3 border-b text-center">Stock Added</th>
                        <th class="p-3 border-b text-center">Remaining</th>
                        <th class="p-3 border-b text-center">Unit Cost</th>
                        <th class="p-3 border-b text-center">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($material->stocks as $stock)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 font-mono">{{ $stock->batch_number }}</td>
                            <td class="p-3">{{ $stock->supplier->supplier_name ?? '—' }}</td>
                            <td class="p-3 text-center">{{ $stock->stock_in }} units</td>
                            <td class="p-3 text-center">{{ $stock->quantity }} units</td>
                            <td class="p-3 text-center">₱ {{ number_format($stock->unit_cost, 2) }}</td>
                            <td class="p-3 text-center">{{ $stock->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500 italic">No stock-in records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded p-4 shadow-sm">
        <h3 class="font-bold mb-2">Summary</h3>
        <p class="text-sm">Total Available: <span class="font-semibold">{{ $material->stocks->sum('quantity') }} units</span></p>
        <p class="text-sm">Current Unit Cost: <span class="font-semibold">₱ {{ number_format($material->price, 2) }}</span></p>
        @if(!empty($first_batch))
            <div class="mt-3 border-t pt-3">
                <p class="text-sm">First Batch: <span class="font-semibold">{{ $first_batch->batch_number }}</span></p>
                <p class="text-sm">Remaining (first batch): <span class="font-semibold">{{ $first_batch->quantity }} units</span></p>
                <p class="text-sm">Unit Cost (first batch): <span class="font-semibold">₱ {{ number_format($first_batch->unit_cost, 2) }}</span></p>
            </div>
        @endif
    </div>
</div>

<div class="bg-white rounded p-4 shadow-sm">
    <h3 class="font-bold mb-2">Stock Out (Deductions)</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 font-bold uppercase text-xs">
                <tr>
                    <th class="p-3 border-b">Batch</th>
                    <th class="p-3 border-b">Supplier</th>
                    <th class="p-3 border-b text-center">Stock Deducted</th>
                    <th class="p-3 border-b text-center">Remaining</th>
                    <th class="p-3 border-b text-center">Last Updated</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $outs = $material->stocks->filter(function($s) { return (int) $s->stock_out > 0; });
                @endphp

                @forelse($outs as $stock)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 font-mono">{{ $stock->batch_number }}</td>
                        <td class="p-3">{{ $stock->supplier->supplier_name ?? '—' }}</td>
                        <td class="p-3 text-center">{{ $stock->stock_out }} units</td>
                        <td class="p-3 text-center">{{ $stock->quantity }} units</td>
                        <td class="p-3 text-center">{{ $stock->updated_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500 italic">No stock-out records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
