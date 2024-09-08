@extends('store_inventory.layout')
@section('title', 'Four Point Inspection List')
@section('main-content')
    <div class="main-content mt-3">
        <div class="main-content-inner">
            @include('inc/message')
            <four-point-inspection  />
        </div>
    </div><!--main-content-->
@endsection
