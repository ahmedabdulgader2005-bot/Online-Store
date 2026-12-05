<div>السعر: <strong>{{ number_format($product->price, 2) }}</strong> د.ل</div>
@if(auth()->user()?->isMarketer())
    <div class="text-success fw-bold">سعر الجملة: {{ number_format($product->wholesale_price, 2) }} د.ل</div>
@endif
