<div class="widget">
    <h3>
        {{ $config['title'] }}
    </h3>
    <ul>
        @foreach ($posts as $item)
            <li>
                <a href="">
                    {{ $item->name }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
