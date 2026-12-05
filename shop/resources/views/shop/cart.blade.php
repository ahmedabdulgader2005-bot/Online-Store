@extends('layout')
@section('title', 'السلة')
@section('content')
<h4>🛒 السلة</h4>

@if(count($items) === 0)
    <p class="text-muted">السلة فارغة. <a href="{{ route('home') }}">تصفح المنتجات</a></p>
@else
    <table class="table bg-white align-middle">
        <thead><tr><th>المنتج</th><th>السعر</th><th style="width:150px">الكمية</th><th>المجموع</th><th></th></tr></thead>
        <tbody>
        @foreach($items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ number_format($item->price, 2) }}</td>
                <td>
                    <form method="POST" action="{{ route('cart.update', $item->product) }}" class="d-flex gap-1">
                        @csrf @method('PATCH')
                        <input type="number" name="qty" value="{{ $item->qty }}" min="0" class="form-control form-control-sm">
                        <button class="btn btn-sm btn-outline-secondary">تحديث</button>
                    </form>
                </td>
                <td>{{ number_format($item->price * $item->qty, 2) }}</td>
                <td>
                    <form method="POST" action="{{ route('cart.remove', $item->product) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot><tr><th colspan="3">الإجمالي</th><th colspan="2">{{ number_format($total, 2) }} د.ل</th></tr></tfoot>
    </table>

    @auth
        <div class="card card-body" style="max-width:500px">
            <h6>بيانات التوصيل (الدفع عند الاستلام)</h6>
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf
                <input name="phone" value="{{ old('phone') }}" class="form-control mb-2" placeholder="رقم الهاتف">
                <input name="address" value="{{ old('address') }}" class="form-control mb-2" placeholder="العنوان">
                <button class="btn btn-success w-100">إتمام الطلب</button>
            </form>
        </div>
    @else
        <div class="alert alert-warning">لإتمام الطلب <a href="{{ route('login') }}">سجّل دخولك</a> أو <a href="{{ route('register') }}">أنشئ حساب</a>.</div>
    @endauth
@endif
@endsection
