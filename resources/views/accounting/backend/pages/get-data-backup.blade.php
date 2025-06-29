@extends('accounting.backend.layouts.master-layout')
@section('title', 'Get Data Backup')

@push('css')
<style>
.bg-aliceblue{
    background: aliceblue;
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
                    <a href="#">Finance</a>
                </li>
                <li><a href="#">Get Data backup</a></li>
            </ul>
        </div>
        <get-data-backup>
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
    // $(document).ready(function(){
    //     $('body').addClass('sidebar-main');
    // });
</script>
@endpush
