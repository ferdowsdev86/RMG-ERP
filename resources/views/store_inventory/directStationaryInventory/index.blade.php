@extends('store_inventory.layout')
@section('title', 'Direct Stationary Inventory')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-stationary-inventory :data="{{ json_encode($data) }}"></direct-stationary-inventory>

        </div>
    </div>
@endsection
