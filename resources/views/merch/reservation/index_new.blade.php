@extends('merch.layout')
@section('title', 'Style BOM')

@section('main-content')
@push('css')
    <style>
        .margin-5{margin:0 5px;}
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li>
                <li class="active">Reservation</li>
                <li class="style-notice-main active text-center" style="flex-grow: 1; text-align: center;">
                    <strong class="style-notice text-danger">
                    <i class="las la-quote-left"></i> New version released of style list. If you get any issue on this version <a class="text-primary" style="text-decoration: underline;" href="{{ url('merch/reservation-old') }}">click here</a>
                    to show previous version <i class="las la-quote-right"></i>
                    </strong>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <reservation-list
                        :unit_list="{{ json_encode($unitList) }}"
                        :prdtyp_list="{{ json_encode($prdtypList) }}"
                        :buyer_list="{{ json_encode($buyerList) }}"
                        :dates= "{{ json_encode($date) }}"

                      />

    </div>
</div>

@endsection
