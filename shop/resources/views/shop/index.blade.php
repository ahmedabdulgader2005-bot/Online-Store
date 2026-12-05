@extends('layout')
@section('content')
<form class="row g-2 mb-4" method="GET">
    <div class="col-md-6">
        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="ابحث عن منتج...">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">كل الأقسام</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">بحث</button></div>
</form>

<div class="row g-3">
    @forelse($products as $product)
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <img src="{{ $product->image ?: 'https://placehold.co/400x300?text=No+Image' }}" class="card-img-top" alt="{{ $product->name }}">
                <div class="card-body">
                    <small class="text-muted">{{ $product->category->name }}</small>
                    <h6><a class="text-decoration-none text-dark" href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h6>
                    @include('partials.price')
                </div>
                <div class="card-footer bg-white">
                    <form method="POST" action="{{ route('cart.add', $product) }}">@csrf
                        <button class="btn btn-sm btn-primary w-100">أضف للسلة</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">لا توجد منتجات.</p>
    @endforelse
</div>

<div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection
