@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-slate-300 bg-white rounded-lg shadow cursor-default">
                    {{ __('pagination.previous') }}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-black bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                    {{ __('pagination.previous') }}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-black bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                    {{ __('pagination.next') }}
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-slate-300 bg-white rounded-lg shadow cursor-default">
                    {{ __('pagination.next') }}
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:items-center sm:justify-between sm:flex-1">
            <div>
                <p class="text-sm text-clinic-text">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-medium text-black">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-medium text-black">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="font-medium text-black">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-1">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center text-sm font-medium text-slate-300 bg-white rounded-lg shadow cursor-default select-none" aria-hidden="true">
                            &lsaquo;
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center text-sm font-medium text-black bg-white rounded-lg shadow hover:shadow-md hover:bg-slate-50 transition" aria-label="{{ __('pagination.previous') }}">
                            &lsaquo;
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="w-9 h-9 flex items-center justify-center text-sm font-medium text-slate-400 bg-white rounded-lg shadow select-none">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="w-9 h-9 flex items-center justify-center text-sm font-bold text-white bg-clinic-accent rounded-lg shadow-md select-none" aria-current="page">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-9 h-9 flex items-center justify-center text-sm font-medium text-black bg-white rounded-lg shadow hover:shadow-md hover:bg-slate-50 transition" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center text-sm font-medium text-black bg-white rounded-lg shadow hover:shadow-md hover:bg-slate-50 transition" aria-label="{{ __('pagination.next') }}">
                            &rsaquo;
                        </a>
                    @else
                        <span class="w-9 h-9 flex items-center justify-center text-sm font-medium text-slate-300 bg-white rounded-lg shadow cursor-default select-none" aria-hidden="true">
                            &rsaquo;
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
