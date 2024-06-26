@extends('accounting.backend.layouts.master-layout')
@section('title', 'Vat & Tax Payment')

@push('css')

@endpush

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Finance</a>
                </li>
                <li>
                    <a href="#">Vat & Tax Payment</a>
                </li>

            </ul>
        </div>
        <vat-tax-payment  :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
