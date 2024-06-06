@extends('accounting.backend.layouts.master-layout')
@section('title', 'Service Bill Adjustment')

@push('css')
<style type="text/css">
.form-card-details {
    max-height: calc(100vh - 30px); overflow-y: auto;
}
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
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
                    <a href="#">Service Bill Adjustment</a>
                </li>

            </ul>
        </div>
        <service-bill-adjustment  :attributes="{{ json_encode($data) }}" />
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