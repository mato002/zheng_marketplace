@extends('layouts.public')

@section('title', $page->title)
@section('meta_description', Str::limit(strip_tags($page->content), 160))

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $page->title,
    'description' => Str::limit(strip_tags($page->content), 160),
    'url' => route('pages.show', $page->slug),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<div class="bg-white border-b border-border py-8 sm:py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-heading font-bold text-dark mb-4">{{ $page->title }}</h1>
        <div class="flex items-center text-sm text-secondary-text">
            <span>Last updated: {{ $page->updated_at->format('F j, Y') }}</span>
        </div>
    </div>
</div>

<div class="py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1024px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-border p-8 sm:p-12 prose prose-lg prose-blue max-w-none">
            {!! Str::markdown($page->content) !!}
        </div>
    </div>
</div>
@endsection
