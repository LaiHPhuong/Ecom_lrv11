<tr>
    <td style="width:50px;text-align:center;">
        <input type="checkbox" name="checkAll" value="{{ $review->id }}" class="input-checkbox checkBoxItem">
    </td>
    <td style="text-align:center;">
        {{ $review->id }}
    </td>
    <td>
        <div class="name_title">
            <a href="{{ route('review.edit', $review->id) }}" class="text-info">
                {{-- Thụt lề theo cấp --}}
                {!! str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level) !!}

                {{-- Nếu là reply thì thêm mũi tên --}}
                @if ($level > 0)
                    ↳
                @endif
                {{ $review->fullname }}
            </a>
        </div>
    </td>

    <td>
        {{ $review->description }}
    </td>

    <td>
        @if ($review->score)
            ⭐ {{ $review->score }}/5
        @else
            -
        @endif
    </td>

    <td>
        <a href="{{ route('product.edit', $review->M_products->id) }}" class="text-info">
            {{ $review->M_products->name }}
        </a>
    </td>

    <td>
        {{ convertDateTime($review->created_at) }}
    </td>
    <td>
        {{ convertDateTime($review->updated_at) }}
    </td>

    <td class="w100center js-switch-{{ $review->id }}">
        <input type="checkbox" class="js-switch status" value="{{ $review->publish }}"
            {{ $review->publish == 1 ? 'checked' : '' }} data-field="publish" data-model="Review"
            data-modelId="{{ $review->id }}">
    </td>
    <td class="w100center">

        {{-- @if (Auth::user()->hasPermission('review.edit')) --}}
        <a href="{{ route('review.edit', $review->id) }}" class="btn btn-info">
            <i class="ri-edit-2-line"></i>
        </a>
        {{-- @endif --}}

        {{-- @if (Auth::user()->hasPermission('review.del')) --}}
        <a href="{{ route('review.destroy', $review->id) }}" class="btn btn-danger confirmationDelete">
            <i class="ri-delete-bin-line"></i>
        </a>
        {{-- @endif --}}

    </td>
</tr>

{{-- Duyệt replies nếu có --}}
@if ($review->parent->count())
    @foreach ($review->parent as $child)
        @include('backend.review.row', ['review' => $child, 'level' => $level + 1])
    @endforeach
@endif
