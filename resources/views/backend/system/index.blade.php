@include(
'backend.home.components.breadcrumb', 
[
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb']
]
)

<!-- hiện tất cả lỗi validation trả về -->
@if ($errors->any())
    <ul style="list-style: none;padding: 0;">
        @foreach ($errors->all() as $error)
            <li class="alert alert-danger" role="alert">
                {{ $error }}
            </li>
        @endforeach
    </ul>
@endif

<form action="{{ route('system.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-xl-12">
            <div class="card">

                <div class="card-body">

                    <ul class="nav nav-pills arrow-navtabs nav-success bg-light mb-3" role="tablist">
                        @php
                            $i = 0;
                        @endphp
                        @foreach ($system as $key => $val)
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ $i++ == 0 ? 'active' : '' }}" data-bs-toggle="tab"
                                    href="#tab_{{ $key }}" role="tab" aria-selected="true">
                                    <span class="d-block d-sm-none"><i class="mdi mdi-home-variant"></i></span>
                                    <span class="d-none d-sm-block">
                                        {{ $val['label'] }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        @php
                            $j = 0;
                        @endphp
                        @foreach ($system as $key => $val)
                            <div id="tab_{{ $key }}" class="tab-pane {{ $j++ == 0 ? 'active show' : '' }}">
                                <div class="panel-body">
                                    <div class="alert alert-info">
                                        {{ $val['description'] }}
                                    </div>
                                    @if (isset($val['value']))
                                        <div class="row">
                                            @foreach ($val['value'] as $keyItem => $item)
                                                @php $name = $key.'_'.$keyItem @endphp

                                                <div class="col-md-{{ $item['col'] }}">
                                                    <div class="mb-3">
                                                        <label>{{ $item['label'] }}</label>

                                                        @if ($item['type'] == 'image')
                                                            <span class="image image-target image_system">
                                                                @if (isset($data[$name]))
                                                                    <img src="{{ $data[$name] }}"
                                                                        style="width: 200px;">
                                                                @else
                                                                    <img src="build\img\no_image.jpg"
                                                                        style="width: 200px;">
                                                                @endif
                                                            </span>
                                                            <input class="form-control" type="hidden"
                                                                name="config[{{ $name }}]"
                                                                value="{{ old($name, $data[$name] ?? '') }}">
                                                        @elseif($item['type'] == 'textarea')
                                                            <textarea name="config[{{ $name }}]" rows="4" class="form-control">{{ old($name, $data[$name] ?? '') }}</textarea>
                                                        @elseif($item['type'] == 'select')
                                                            <select class="form-control setupSelect2"
                                                                name="config[{{ $name }}]">
                                                                @foreach ($item['option'] as $keyOption => $option)
                                                                    <option value="{{ $keyOption }}"
                                                                        {{ isset($data[$name]) && $data[$name] == $keyOption ? 'selected' : '' }}>
                                                                        {{ $option }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <input type="text" name="config[{{ $name }}]"
                                                                placeholder="{{ $item['placeholder'] }}"
                                                                value="{{ old($name, $data[$name] ?? '') }}"
                                                                class="form-control">
                                                        @endif

                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <button class="btn btn-success" name="send">
                        <i class="fa fa-plus"></i> Cập nhật
                    </button>

                </div>

            </div>
        </div>
    </div>
</form>
