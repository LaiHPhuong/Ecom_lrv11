<div class="widget">
    <h3>{{ $config['title'] ?? '' }}</h3>
    <div>
        {!! nl2br(e($config['description'] ?? 'Mô tả')) !!}
    </div>
    <div>
        {!! nl2br(e($config['content'] ?? 'Nội dung')) !!}
    </div>
    @if (!empty($config['image']))
        <div>
            <img src="{{ $config['image'] }}" alt="Image" style="max-width: 100%;">
        </div>
    @endif
</div>
