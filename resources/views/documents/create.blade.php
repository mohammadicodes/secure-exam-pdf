@extends('layouts.app')
@section('title', 'تولید امن آزمون')
@section('content')
<div class="card"><h1>تولید امن فایل آزمون</h1><p class="muted">فایل JSON را بارگذاری کنید. هر صفحه ابتدا به تصویر تبدیل و سپس داخل یک PDF محافظت‌شده قرار می‌گیرد.</p><form method="post" action="{{ route('documents.store') }}" enctype="multipart/form-data">@csrf<div class="field"><input type="file" name="document" accept="application/json,.json" required>@error('document')<div class="error">{{ $message }}</div>@enderror</div><button type="submit">شروع پردازش</button></form></div>
@endsection
