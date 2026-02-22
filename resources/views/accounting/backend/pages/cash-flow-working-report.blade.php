@extends('accounting.backend.layouts.master-layout')
@section('title', 'Cash Flow Items')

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
                <li><a href="#">Cash Flow Working Report</a></li>
            </ul>
        </div>
        <cash-flow-working-report :attrs="{{ json_encode($data) }}"></cash-flow-working-report>
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
    
</script>
@endpush
