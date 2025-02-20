@extends('merch.layout')
@section('title', 'Colors')

@push('css')
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <articles />
    </div>
</div>
@endsection
