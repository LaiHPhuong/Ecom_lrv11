@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

@foreach ($widgetsByZoneFE['homepage'] as $widget)
    {!! $widget->render() !!}
@endforeach

<div class="row">
    <div class="col-xl-3">
        <div class="card mb-3">
            <div class="card-body">

                <div class="th_widget">
                    <h4>
                        📦 Widget có sẵn
                    </h4>
                </div>

                <ul class="available_widgets" id="available_widgets">
                    @foreach ($widgets as $widget)
                        <li class="widget_template" data-widget="{{ get_class($widget) }}">
                            <div>🔹 <strong>{{ $widget->title }}</strong></div>
                            <span>{{ $widget->description() }}</span>
                        </li>
                    @endforeach
                </ul>

            </div>
        </div>
    </div>

    <div class="col-xl-9">

        <div class="row">

            <div class="col-xl-6">
                <div class="card mb-3">
                    <div class="card-body">

                        <div class="th_widget">
                            <h4>
                                🏠 Vùng: HomePage
                            </h4>
                        </div>

                        <ul class="widget_zone" data-region="homepage">
                            {{-- {{ dd($widgetsByZone['homepage']) }} --}}
                            @if (!empty($widgetsByZone['homepage']))
                                @foreach ($widgetsByZone['homepage'] as $widget)
                                    {!! $widget->adminRender() !!}
                                @endforeach
                            @endif
                        </ul>

                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-3">
                    <div class="card-body">

                        <div class="th_widget">
                            <h4>
                                📰 Vùng: Sidebar Tin tức
                            </h4>
                        </div>

                        <ul class="widget_zone" data-region="sidebar_news">
                            @if (!empty($widgetsByZone['sidebar_news']))
                                @foreach ($widgetsByZone['sidebar_news'] as $widget)
                                    {!! $widget->adminRender() !!}
                                @endforeach
                            @endif
                        </ul>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<div id="editModal"
    style="display:none; position:fixed; top:20%; left:50%; transform:translateX(-50%);
    background:white; border:1px solid #ccc; padding:20px; width:400px; z-index:999;">
    <h3>Chỉnh sửa Widget</h3>
    <form id="editForm">
        <div style="margin-bottom: 10px;">
            <label>Tiêu đề:</label>
            <input type="text" name="title" id="widgetTitle" style="width:100%;">
        </div>
        <div style="margin-bottom: 10px;" id="categorySelect" style="display: none;">
            <label>Chọn danh mục:</label>
            <select style="width: 100%;">
                <option>Điện thoại</option>
                <option>Máy tính</option>
            </select>
        </div>
        <button type="submit">Lưu</button>
        <button type="button" onclick="closeModal()">Hủy</button>
    </form>
</div>
<div id="modalBackdrop" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.3); z-index:998;"></div>
