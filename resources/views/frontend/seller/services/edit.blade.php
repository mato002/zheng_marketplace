@extends('layouts.public')

@section('title', 'Edit listing')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-secondary-bg py-8 sm:py-12 flex-grow">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 lg:flex-row">
            @include('frontend.seller.partials.sidebar')
            <main class="min-w-0 flex-1">
                <div class="mb-5">
                    <a href="{{ route('seller.services.index') }}" class="text-sm text-primary hover:underline">← My listings</a>
                    <h1 class="mt-2 text-2xl font-bold text-dark">Edit listing</h1>
                    <p class="mt-1 text-sm text-secondary-text">Saving changes sends this listing back for admin review.</p>
                </div>
                <form method="POST" action="{{ route('seller.services.update', $service) }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-border bg-white p-5 sm:p-8">
                    @csrf @method('PUT')
                    @include('frontend.seller.services._form', ['editing' => true])
                    <div class="flex flex-wrap justify-end gap-3 border-t border-border pt-5">
                        <a href="{{ route('seller.services.index') }}" class="rounded-lg border border-border px-5 py-2.5 text-sm">Cancel</a>
                        <button class="btn-primary">Save and submit for review</button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection
