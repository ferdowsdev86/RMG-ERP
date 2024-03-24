@extends('store_inventory.layout')
@section('title', 'Shrinkage Group')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            @include('inc/message')
            <store-inventory-shrinkage-group-setup :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection
