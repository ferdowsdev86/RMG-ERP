@extends('store_inventory.layout')
@section('title', 'Inventory Transaction')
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
             <inventory-transaction :attributes="{{ json_encode($data) }}"></inventory-transaction>
        </div>
    </div>
@endsection
