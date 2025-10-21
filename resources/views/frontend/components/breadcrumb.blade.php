<div class="boxBreadcrumb_main">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="breadcrumb_main" itemscope="" itemtype="https://schema.org/BreadcrumbList">
                    <div class="breadcrumb" itemscope="" itemprop="itemListElement"
                        itemtype="https://schema.org/ListItem">
                        <a href="." itemprop="item">
                            <span itemprop="name">
                                Trang chủ
                            </span>
                        </a>
                        <meta itemprop="position" content="1">
                    </div>

                    @if (!is_null($breadcrumb))
                        @foreach ($breadcrumb as $key => $val)
                            @php
                                $name = $val->name;
                                $canonical = $val->canonical;
                                $link = write_url($canonical, $modelLink, true);
                            @endphp

                            <div class="breadcrumb" itemscope="" itemprop="itemListElement"
                                itemtype="https://schema.org/ListItem">
                                <span class="dautron"></span>
                                <a href="{{ $link }}" itemprop="item">
                                    <span itemprop="name">
                                        {{ $name }}
                                    </span>
                                </a>
                                <meta itemprop="position" content="2">
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
