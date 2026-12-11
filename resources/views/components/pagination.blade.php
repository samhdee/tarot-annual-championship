@if ($paginator->hasPages())
    <nav class="text-center">
        <div class="d-inline-block">
            <ul class="pagination">
                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}" data-page="{{ $page }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>
@endif

<div class="small text-muted">
    {!! __('Results') !!}
    <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
    {!! __('to') !!}
    <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
    {!! __('of') !!}
    <span class="fw-semibold">{{ $paginator->total() }}</span>
</div>
