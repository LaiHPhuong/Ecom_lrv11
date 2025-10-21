@extends('frontend.layout')

@section('content')
    @foreach ($data as $key => $val)
        {{ $val->name }} <br>
    @endforeach

    <div class="wrapper_pagination">
        @include('frontend.components.pagination', ['model' => $data])
    </div>
@endsection
