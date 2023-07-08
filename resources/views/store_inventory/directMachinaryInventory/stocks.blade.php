@extends('store_inventory.layout')
@section('title', 'Direct Machinary Stocks')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-machinary-inventory-stock :data="{{ json_encode($data) }}"></direct-machinary-inventory-stock>

        </div>
    </div>
@endsection
