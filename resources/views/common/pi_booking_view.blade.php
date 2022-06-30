
@extends( request()->segment(1) == 'merch' ? 'merch.layout' : 'commercial.layout')


@section('title', 'Performa Invoice View')

@push('css')
<style type="text/css">
td input[type=text], input[type=number], .text-custom-style {
    color: #000;
    font-weight: bold;
    text-align: center;
    border: navajowhite;
    cursor: default;
}
select.input-sm {
    border-radius: 0;
    font-weight: 400;
    margin:0 !important;
    height: 25px!important;
}
input.ship-date {
    border-radius: 0;
    font-weight: 400 !important;
    margin:0 !important;
    height: 25px!important;
    border: 1px solid #d1d1d1 !important;
}
.ship-date{width: 120px!important;}
input[type=number]{border:1px solid #d1d1d1;}
.sum-tfoot{
	text-align: center;
}
.sum-tfoot td{
	font-size: 12px!important;
	font-weight: bold;
}


.border-right-none{
    border-right-style: hidden !important;
}

.border-left-none{
    border-right-style: hidden !important;
}

.border-bottom-none{
    border-bottom-style: hidden !important;
}
td.vertical-align-center,th.vertical-align-center{
    padding: 1px 1px!important;
    font-size: 10px!important;
    text-align: center;
}
</style>
@endpush
@section('main-content')


<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Proforma Invoice </a>
                </li>
                <li class="top-nav-btn">
                    {{-- <button class="btn btn-xs btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                        style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                        Print
                    </button> --}}
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <!-- Display Erro/Success Message -->
            @include('inc/message')

            <proforma-invoice :pi_data="{{ json_encode($pi_data) }}" />
        </div><!-- /.page-content -->
    </div>
</div>


@endsection
@push('js')
<script type="text/javascript">

</script>
@endpush