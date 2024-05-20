@extends('layouts.app')

@section('content')
    <div id="app">
        <strategic-plan :data="{{ json_encode($data) }}"></strategic-plan>
    </div>
@endsection
