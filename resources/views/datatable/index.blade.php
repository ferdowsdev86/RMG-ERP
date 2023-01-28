@extends('machine_inventory.layout')
@section('title', 'Datatable')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">

            <datatable
                :departments="{{ $departments }}"
                :designations="{{ $designations }}"
                :sections="{{ $sections }}"
                :lines="{{ $lines }}"
            />

{{--            <right-button-menu/>--}}

        </div>
    </div>
@endsection
