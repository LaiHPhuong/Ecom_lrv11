@if ($banner)

    <section class="banner">
        <div class="boxbanner">
            <div class="slick_banner">
                @foreach ($banner->album as $album)
                    <div class="item_banner">
                        <img src="{{$album['image']}}" alt="">
                    </div>
                @endforeach
            </div>

            <div class="arrow_banner">
                <span class="banner_prev" style="">
                    <i class="fa fa-angle-left"></i>
                </span>
                <span class="banner_next" style="">
                    <i class="fa fa-angle-right"></i>
                </span>
            </div>
            
        </div>
    </section>

@endif