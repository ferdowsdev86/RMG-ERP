@extends('store_inventory.layout')
@section('title', 'Direct Material Stocks')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-material-inventory-stock :data="{{ json_encode($data) }}"></direct-material-inventory-stock>

        </div>
    </div>
@endsection
