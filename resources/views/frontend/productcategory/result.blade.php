<div class="gridListProduct">
    @foreach ($data_products as $item)
        @include('frontend.components.productItem', ['product' => $item])
    @endforeach
</div>

<div class="wrapper_pagination paginationProductCategory">
    @if ($data_products->hasPages())
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @php
                $prevPage = $data_products->currentPage() - 1;
            @endphp
            @if ($data_products->onFirstPage())
                <li class="page-item disabled"><span class="page-link">«</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" data-page="{{ $prevPage }}">
                        «
                    </a>
                </li>
            @endif

            {{-- Pagination Links --}}
            @foreach ($data_products->getUrlRange(max(1, $data_products->currentPage() - 2), min($data_products->lastPage(), $data_products->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $page == $data_products->currentPage() ? 'active' : '' }}">
                    <a class="page-link" data-page="{{ $page }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach

            {{-- Next Page Link --}}
            @php
                $nextPage = $data_products->currentPage() + 1;
            @endphp
            @if ($data_products->hasMorePages())
                <li class="page-item">
                    <a class="page-link" data-page="{{ $nextPage }}">
                        »
                    </a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">»</span></li>
            @endif
        </ul>
    @endif

</div>
