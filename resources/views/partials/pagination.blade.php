@if ($paginator->total() > 0)
    <div class="table-footer">
        <div>
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </div>

        @if ($paginator->hasPages())
            <ul class="pagination-list">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li><span class="page-link disabled">Previous</span></li>
                @else
                    <li><a href="{{ $paginator->previousPageUrl() }}" class="page-link">Previous</a></li>
                @endif

                {{-- Page Numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li><span class="page-link disabled">{{ $element }}</span></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li><span class="page-link active">{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $url }}" class="page-link">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li><a href="{{ $paginator->nextPageUrl() }}" class="page-link">Next</a></li>
                @else
                    <li><span class="page-link disabled">Next</span></li>
                @endif
            </ul>
        @endif
    </div>
@endif