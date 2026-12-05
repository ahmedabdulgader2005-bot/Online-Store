@extends('layout')
@section('title', 'طلباتي')
@section('content')
<h4>طلباتي</h4>
@forelse($orders as $order)
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>طلب رقم #{{ $order->id }} - {{ $order->created_at->format('Y-m-d H:i') }}</span>
            <span class="badge bg-info text-dark">{{ $order->status }}</span>
        </div>
        <ul class="list-group list-group-flush">
            @foreach($order->items as $item)
                <li class="list-group-item">{{ $item->name }} × {{ $item->quantity }} — {{ number_format($item->price * $item->quantity, 2) }} د.ل</li>
            @endforeach
        </ul>
        <div class="card-footer fw-bold">الإجمالي: {{ number_format($order->total, 2) }} د.ل</div>
    </div>
@empty
    <p class="text-muted">ما عندكش طلبات بعد.</p>
@endforelse
@endsection
