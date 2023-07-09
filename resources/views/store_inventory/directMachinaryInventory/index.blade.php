@extends('store_inventory.layout')
@section('title', 'Direct Machinary Inventory')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-machinary-inventory :data="{{ json_encode($data) }}"></direct-machinary-inventory>

        </div>
    </div>
@endsection
