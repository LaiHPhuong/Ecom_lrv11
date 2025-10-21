<li class="level_{{ $level }}">
    <div class="rp_name">
        <span>{{ $val->fullname }}</span>
        <i>{{ demthoigian($val->created_at) }}</i>
    </div>
    <div class="rp_description">
        {{ strip_tags(html_entity_decode($val['description'])) }}
    </div>

    <div class="btn_repply" data-idRepply="{{ $val->id }}">
        <img src="{{ asset('frontend/img/icon-repply.svg') }}"> Trả lời
    </div>

    @if (isset($val->replies) && count($val->replies) > 0)
        <ul class="replies">
            @foreach ($val->replies as $sub)
                @include('frontend.product.review.reply', ['val' => $sub, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li>
