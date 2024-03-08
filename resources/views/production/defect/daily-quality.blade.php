@extends('production.layout')
@section('title', 'Daily Quality Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <daily-quality-report :attributes="{{ json_encode($data) }}"></daily-quality-report>
        </div>
    </div>
@endsection

