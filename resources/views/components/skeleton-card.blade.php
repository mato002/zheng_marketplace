@props([
    'count' => 1,
])

<div class="space-y-3 sm:space-y-6">
    @for($i = 0; $i < $count; $i++)
        <div class="bg-white rounded-xl border border-border p-3 sm:p-5 animate-pulse">
            {{-- Image skeleton --}}
            <div class="aspect-[4/3] bg-gray-200 rounded-t-xl mb-3 sm:mb-4"></div>
            
            {{-- Content skeleton --}}
            <div class="space-y-2 sm:space-y-3">
                <div class="flex items-center gap-2">
                    <div class="h-3 w-3 bg-gray-200 rounded-full"></div>
                    <div class="h-3 w-20 bg-gray-200 rounded"></div>
                </div>
                <div class="h-4 sm:h-5 bg-gray-200 rounded w-3/4"></div>
                <div class="h-3 sm:h-4 bg-gray-200 rounded w-full"></div>
                <div class="h-3 sm:h-4 bg-gray-200 rounded w-1/2"></div>
            </div>
            
            {{-- Button skeleton --}}
            <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-border">
                <div class="h-8 sm:h-10 bg-gray-200 rounded-lg"></div>
            </div>
        </div>
    @endfor
</div>
