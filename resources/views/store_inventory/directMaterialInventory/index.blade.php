@extends('store_inventory.layout')
@section('title', 'Direct Material Inventory')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-material-inventory :data="{{ json_encode($data) }}"></direct-material-inventory>

        </div>
    </div>
@endsection
