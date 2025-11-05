@extends('production.layout')
@section('title', 'Challan List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            @include('inc/message')
            <newchallan-list :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
@push('js')
<script src="{{ asset('assets/js/qz-tray.js') }}"></script>
@endpush
