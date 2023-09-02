@extends('store_inventory.layout')
@section('title', 'Direct Stationary Inventory')
@push('css')
    <style>
        .vs__dropdown-toggle{
            height: 35px !important;
        }
        #autosuggest__input {
            height: 35px !important;
            border-radius: 5px !important;
        }
    </style>
@endpush
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
        
            <direct-stationary-inventory :data="{{ json_encode($data) }}"></direct-stationary-inventory>

        </div>
    </div>
@endsection
