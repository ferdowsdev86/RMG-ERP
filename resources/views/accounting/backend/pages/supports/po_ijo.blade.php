@extends('accounting.backend.layouts.master-layout')
@section('title', 'PO / IJO Support')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Accounting</a>
                    </li>
                    <li class="">Support</li>
                    <li class="active">PO / IJO</li>
                </ul><!-- /.breadcrumb -->
            </div>
            <po-ijo-support :attributes="{{ json_encode($data) }}"></po-ijo-support>
        </div>
    </div><!--main-content-->
@endsection
@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush