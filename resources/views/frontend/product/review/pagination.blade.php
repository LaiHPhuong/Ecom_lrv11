<!-- Phân trang đánh giá -->

@if ($reviewList->hasPages())
    <div class="paginationReview">
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @php
                $prevPage = $reviewList->currentPage() - 1;
            @endphp
            @if ($reviewList->onFirstPage())
                <li class="page-item disabled"><span class="page-link">«</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" data-page="{{ $prevPage }}">
                        «
                    </a>
                </li>
            @endif

            {{-- Pagination Links --}}
            @foreach ($reviewList->getUrlRange(max(1, $reviewList->currentPage() - 2), min($reviewList->lastPage(), $reviewList->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $page == $reviewList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" data-page="{{ $page }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach

            {{-- Next Page Link --}}
            @php
                $nextPage = $reviewList->currentPage() + 1;
            @endphp
            @if ($reviewList->hasMorePages())
                <li class="page-item">
                    <a class="page-link" data-page="{{ $nextPage }}">
                        »
                    </a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">»</span></li>
            @endif
        </ul>
    </div>
@endif

<!-- Phân trang đánh giá -->
