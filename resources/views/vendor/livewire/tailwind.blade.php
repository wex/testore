@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-4 py-4 h-8">
            {{-- Previous Page Arrow --}}
            @if ($paginator->onFirstPage())
                <span class="w-8 h-8 flex items-center justify-center text-gray-300 cursor-default select-none" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">&lsaquo;</span>
            @else
                <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}" class="w-8 h-8 flex items-center justify-center text-gray-800 hover:text-black transition cursor-pointer" aria-label="{{ __('pagination.previous') }}">&lsaquo;</button>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="text-gray-500">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                            @if ($page == $paginator->currentPage())
                                <span class="w-8 h-8 flex items-center justify-center border-b border-gray-800 pb-1 text-gray-800" aria-current="page">{{ $page }}</span>
                            @else
                                <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-800 transition cursor-pointer" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </button>
                            @endif
                        </span>
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Arrow --}}
            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}" class="w-8 h-8 flex items-center justify-center text-gray-800 hover:text-black transition cursor-pointer" aria-label="{{ __('pagination.next') }}">&rsaquo;</button>
            @else
                <span class="w-8 h-8 flex items-center justify-center text-gray-300 cursor-default select-none" aria-disabled="true" aria-label="{{ __('pagination.next') }}">&rsaquo;</span>
            @endif
        </nav>
    @endif
</div>
