@extends('production_tracking.layout')
@section('title', 'Daily Line Target Setup')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <daily-line-target-setup :data="{{ json_encode($data) }}"></daily-line-target-setup>

        </div>
    </div>
@endsection
