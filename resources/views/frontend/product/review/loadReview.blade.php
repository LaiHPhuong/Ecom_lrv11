<ul class="review_list">
    @foreach ($reviewList as $item)
        @include('frontend.product.review.detail', ['item' => $item, 'level' => 0])
    @endforeach
</ul>

@include('frontend.product.review.pagination', ['reviewList' => $reviewList])
