@extends('layout')
@section('title', 'منتج')
@section('content')
<h4>{{ $product->exists ? 'تعديل منتج' : 'منتج جديد' }}</h4>

@if($categories->isEmpty())
    <div class="alert alert-warning">أنشئ قسم أولاً من <a href="{{ route('admin.categories.index') }}">صفحة الأقسام</a>.</div>
@endif

<form method="POST" class="card card-body" style="max-width:600px"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <label>القسم</label>
    <select name="category_id" class="form-select mb-2">
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>

    <label>اسم المنتج</label>
    <input name="name" value="{{ old('name', $product->name) }}" class="form-control mb-2">

    <label>الوصف</label>
    <textarea name="description" rows="3" class="form-control mb-2">{{ old('description', $product->description) }}</textarea>

    <div class="row">
        <div class="col"><label>سعر الزبون</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control mb-2"></div>
        <div class="col"><label>سعر الجملة (للمسوّق)</label>
            <input type="number" step="0.01" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}" class="form-control mb-2"></div>
    </div>

    <label>رابط الصورة</label>
    <input name="image" value="{{ old('image', $product->image) }}" class="form-control mb-3" placeholder="https://...">

    <button class="btn btn-success">حفظ</button>
</form>
@endsection
