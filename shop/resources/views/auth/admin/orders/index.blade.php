@extends('layout')
@section('title', 'الطلبات')
@section('content')
<h4>كل الطلبات</h4>
@forelse($orders as $order)
    <div class="card mb-3">
        <div class="card-header">
            #{{ $order->id }} — {{ $order->user->name }}
            @if($order->user->isMarketer()) <span class="badge bg-success">مسوّق</span> @endif
            — {{ $order->phone }} — {{ $order->address }}
            <span class="float-start">{{ $order->created_at->format('Y-m-d H:i') }}</span>
        </div>
        <ul class="list-group list-group-flush">
            @foreach($order->items as $item)
                <li class="list-group-item">{{ $item->name }} × {{ $item->quantity }} — {{ number_format($item->price * $item->quantity, 2) }}</li>
            @endforeach
        </ul>
        <div class="card-footer fw-bold">الإجمالي: {{ number_format($order->total, 2) }} د.ل</div>
    </div>
@empty
    <p class="text-muted">لا توجد طلبات.</p>
@endforelse
@endsection
