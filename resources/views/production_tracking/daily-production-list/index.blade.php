@extends('production_tracking.layout')
@section('title', 'Daily Production List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <daily-production-list :attributes="{{ json_encode($data) }}"></daily-production-list>
        </div>
    </div>
@endsection
