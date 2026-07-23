@extends('layouts.app')
@section('title', $document->title)
@section('content')
<div class="card"><h1>{{ $document->title }}</h1><div class="status">وضعیت: {{ match($document->status) { \App\Enums\DocumentStatus::Pending => 'در صف', \App\Enums\DocumentStatus::Processing => 'در حال پردازش', \App\Enums\DocumentStatus::Ready => 'آماده دانلود', \App\Enums\DocumentStatus::Failed => 'ناموفق' } }}</div>@if($downloadUrl)<p><a class="button" href="{{ $downloadUrl }}">دانلود PDF</a></p><p class="muted">این لینک {{ config('exams.download_ttl') }} دقیقه اعتبار دارد.</p>@elseif($document->status === \App\Enums\DocumentStatus::Failed)<p class="error">پردازش فایل با خطا مواجه شد.</p>@else<meta http-equiv="refresh" content="4"><p class="muted">این صفحه به‌صورت خودکار به‌روزرسانی می‌شود.</p>@endif<p class="meta">{{ $document->id }}</p></div>
@endsection
