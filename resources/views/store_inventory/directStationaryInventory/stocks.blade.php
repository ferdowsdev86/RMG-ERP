@extends('store_inventory.layout')
@section('title', 'Direct Stationary Stocks')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-stationary-inventory-stock :data="{{ json_encode($data) }}"></direct-stationary-inventory-stock>

        </div>
    </div>
@endsection
