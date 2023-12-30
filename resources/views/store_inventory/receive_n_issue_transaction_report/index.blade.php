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
             <receive-n-issue-transaction-report :attributes="{{ json_encode($data) }}"></receive-n-issue-transaction-report>
        </div>
    </div>
@endsection
