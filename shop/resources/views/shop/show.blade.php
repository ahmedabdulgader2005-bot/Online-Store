@extends('layout')
@section('title', $product->name)
@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <img src="{{ $product->image ?: 'https://placehold.co/400x300?text=No+Image' }}" class="img-fluid rounded" alt="{{ $product->name }}">
    </div>
    <div class="col-md-7">
        <span class="badge bg-secondary">{{ $product->category->name }}</span>
        <h3 class="mt-2">{{ $product->name }}</h3>
        <p>{{ $product->description }}</p>
        <div class="fs-5 mb-3">@include('partials.price')</div>

        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2" style="max-width:250px">
            @csrf
            <input type="number" name="qty" value="1" min="1" class="form-control">
            <button class="btn btn-primary text-nowrap">أضف للسلة</button>
        </form>
    </div>
</div>
@endsection
