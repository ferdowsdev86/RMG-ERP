@extends('store_inventory.layout')
@section('title', 'Direct Machinary Inventory')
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
        
            <direct-machinary-inventory :data="{{ json_encode($data) }}"></direct-machinary-inventory>

        </div>
    </div>
@endsection
