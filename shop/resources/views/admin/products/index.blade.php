@extends('layout')
@section('title', 'المنتجات')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>المنتجات</h4>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ منتج جديد</a>
</div>
<table class="table bg-white align-middle">
    <thead><tr><th>الاسم</th><th>القسم</th><th>سعر الزبون</th><th>سعر الجملة</th><th></th></tr></thead>
    @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name }}</td>
            <td>{{ number_format($product->price, 2) }}</td>
            <td>{{ number_format($product->wholesale_price, 2) }}</td>
            <td class="d-flex gap-1">
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">تعديل</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('متأكد من الحذف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
