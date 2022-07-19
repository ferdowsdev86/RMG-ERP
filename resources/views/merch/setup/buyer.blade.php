@extends('merch.layout')
@section('title', 'Buyer')
@push('css')

<link rel="stylesheet" href="{{ asset('assets/css/recruitment.css')}}">
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
<style type="text/css">
    /* @media only screen and (max-width: 767px) {
        #tableDiv{padding-right: 10px !important; padding-left: 0px;}
        .dataTables_wrapper .col-sm-12{width: 100%;}
    } */
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }
</style>

<link rel="stylesheet" href="{{ asset('assets/js/summernote/summernote.min.css') }}">

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner"> 
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li> 
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active"> Buyer </li>
            </ul>
        </div>
        <merch-buyer :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection
@push('js')
<script src="{{ asset('assets/js/chart-custom.js') }}"></script>
<script src="{{ asset('assets/js/summernote/summernote.min.js') }}"></script>
<script>

$('.summernote').summernote({
   height: 400
});


</script>
@endpush