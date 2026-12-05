@extends('layout')
@section('title', 'المستخدمون')
@section('content')
<h4>المستخدمون</h4>
<p class="text-muted">حوّل أي حساب إلى مسوّق ليرى سعر الجملة ويشتري به.</p>
<table class="table bg-white align-middle">
    <thead><tr><th>الاسم</th><th>البريد</th><th>نوع الحساب</th></tr></thead>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-flex gap-2" style="max-width:250px">
                    @csrf @method('PUT')
                    <select name="role" class="form-select form-select-sm">
                        <option value="customer" @selected($user->role == 'customer')>زبون</option>
                        <option value="marketer" @selected($user->role == 'marketer')>مسوّق</option>
                    </select>
                    <button class="btn btn-sm btn-primary">حفظ</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
