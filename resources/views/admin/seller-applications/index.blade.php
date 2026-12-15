<x-app-layout>
    <x-slot name="header"><h2 class="font-heading font-semibold text-2xl text-primary-text">Seller applications</h2></x-slot>
    <div class="space-y-5">
        @if(session('success'))<div class="rounded-lg border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">{{ session('success') }}</div>@endif
        @forelse($applications as $application)
            <article class="rounded-xl border border-border bg-white p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div><h3 class="font-semibold text-primary-text">{{ $application->user->name }} <span class="text-xs font-normal text-secondary-text">· {{ $application->user->email }}</span></h3><p class="mt-1 text-sm text-secondary-text">{{ $application->business_name ?: 'Individual seller' }} · {{ $application->contact_phone ?: 'No phone supplied' }}</p></div>
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold capitalize">{{ $application->status }}</span>
                </div>
                <p class="mt-4 whitespace-pre-wrap text-sm text-primary-text">{{ $application->about }}</p>
                @if($application->status !== 'approved')
                    <form method="POST" action="{{ route('admin.seller-applications.review', $application) }}" class="mt-5 grid gap-3 sm:grid-cols-[1fr_auto_auto]">
                        @csrf @method('PATCH')
                        <input name="review_note" value="{{ old('review_note') }}" placeholder="Optional note for the applicant" maxlength="1000" class="form-input w-full">
                        <button name="decision" value="reject" class="rounded-lg border border-danger/30 px-4 py-2 text-sm font-semibold text-danger">Reject</button>
                        <button name="decision" value="approve" class="btn-primary">Approve seller</button>
                    </form>
                    @error('review_note')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                @else
                    <p class="mt-4 text-xs text-secondary-text">Reviewed {{ $application->reviewed_at?->diffForHumans() }}{{ $application->reviewer ? ' by '.$application->reviewer->name : '' }}</p>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-border bg-white p-10 text-center text-sm text-secondary-text">No seller applications yet.</div>
        @endforelse
        {{ $applications->links() }}
    </div>
</x-app-layout>
