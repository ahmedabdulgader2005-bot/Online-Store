<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'متجر الكل')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🛒 متجر الكل</a>
        <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
            <a class="btn btn-sm btn-outline-light" href="{{ route('cart.index') }}">
                السلة <span class="badge bg-warning text-dark">{{ array_sum(session('cart', [])) }}</span>
            </a>

            @auth
                @if(auth()->user()->isAdmin())
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.products.index') }}">المنتجات</a>
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.categories.index') }}">الأقسام</a>
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.orders.index') }}">الطلبات</a>
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.users.index') }}">المستخدمون</a>
                @endif
                <a class="btn btn-sm btn-outline-light" href="{{ route('orders.index') }}">طلباتي</a>
                <span class="text-white small">
                    {{ auth()->user()->name }}
                    @if(auth()->user()->isMarketer()) <span class="badge bg-success">مسوّق</span> @endif
                </span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn btn-sm btn-danger">خروج</button>
                </form>
            @else
                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">دخول</a>
                <a class="btn btn-sm btn-primary" href="{{ route('register') }}">حساب جديد</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul></div>
    @endif

    @yield('content')
</div>
</body>
</html>
