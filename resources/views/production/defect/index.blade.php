@extends('production.layout')
@section('title', 'Cutting Production Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <defect-production-report :attributes="{{ json_encode($data) }}"></defect-production-report>
        </div>
    </div>
@endsection

