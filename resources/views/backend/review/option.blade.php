<option @if (old('parent_id', $data->parent_id ?? '') == $review->id) selected @endif @if ($data->id == $review->id) disabled @endif
    @if ($data->parent_id == 0) disabled @endif value="{{ $review->id }}">
    {{ $prefix }}{{ $review->fullname }}
</option>

@if ($review->parent->count())
    @foreach ($review->parent as $child)
        @include('backend.review.option', [
            'review' => $child,
            'prefix' => $prefix . '--- ', // Mỗi cấp thì thụt thêm
        ])
    @endforeach
@endif
