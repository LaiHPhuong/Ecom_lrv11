@if ($model->hasPages())
    <div class="wrapper_pagination">
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($model->onFirstPage())
                <li class="page-item disabled"><span class="page-link">«</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $model->appends(request()->query())->previousPageUrl() }}">
                        «
                    </a>
                </li>
            @endif

            {{-- Pagination Links --}}
            @foreach ($model->getUrlRange(max(1, $model->currentPage() - 2), min($model->lastPage(), $model->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $page == $model->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $model->appends(request()->query())->url($page) }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach

            {{-- Next Page Link --}}
            @if ($model->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $model->appends(request()->query())->nextPageUrl() }}">
                        »
                    </a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">»</span></li>
            @endif
        </ul>
    </div>
@endif
