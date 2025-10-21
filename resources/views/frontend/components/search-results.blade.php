@if (count($results))
@foreach ($results as $key => $item)
    

<a class="itemresult" href="{{ route($routeName, $item->canonical) }}">
    <div class="info_itemresult">
        <h3 class="">
            {{ $item->name }}
        </h3>

        <div class="date_itemresult">{{ convertDateTime($item->updated_at,'d/m/Y') }}</div>
    </div>

    <div class="img_itemresult">
        <img src="{{ asset($item->image) }}">
    </div>
</a>

@endforeach

<a class="allresult" href="{{ $routeAll }}">
    Xem tất cả <span>{{ count($results) }}</span> kết quả với từ khóa <span> "{{ $request['keyword'] }}"</span>
</a>
@endif