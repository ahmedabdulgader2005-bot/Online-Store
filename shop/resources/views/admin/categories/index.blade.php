@extends('layout')
@section('title', 'الأقسام')
@section('content')
<h4>الأقسام</h4>
<form method="POST" action="{{ route('admin.categories.store') }}" class="d-flex gap-2 mb-3" style="max-width:450px">
    @csrf
    <input name="name" class="form-control" placeholder="اسم القسم الجديد">
    <button class="btn btn-success text-nowrap">إضافة</button>
</form>

<table class="table bg-white">
    <thead><tr><th>القسم</th><th>عدد المنتجات</th><th></th></tr></thead>
    @foreach($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->products_count }}</td>
            <td>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('متأكد من الحذف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
