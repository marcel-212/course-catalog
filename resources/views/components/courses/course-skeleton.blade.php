@props(['count' => 6])

<div
    id="course-loading-skeleton"
    class="col-span-full hidden grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
    aria-hidden="true"
>
    @for ($card = 0; $card < $count; $card++)
        <div class="animate-pulse rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-3 h-7 w-3/4 rounded bg-gray-200"></div>

            <div class="mb-4 flex gap-2">
                <div class="h-7 w-24 rounded-full bg-gray-100"></div>
                <div class="h-7 w-20 rounded-full bg-gray-100"></div>
            </div>

            <div class="mb-6 flex gap-4 border-t border-gray-100 pt-4">
                <div class="h-5 w-12 rounded bg-gray-100"></div>
                <div class="h-5 w-20 rounded bg-gray-100"></div>
                <div class="h-5 w-24 rounded bg-gray-100"></div>
            </div>

            <div class="mb-2 h-4 w-full rounded bg-gray-100"></div>
            <div class="mb-6 h-4 w-2/3 rounded bg-gray-100"></div>

            <div class="h-11 w-full rounded-lg bg-gray-100"></div>
        </div>
    @endfor
</div>
