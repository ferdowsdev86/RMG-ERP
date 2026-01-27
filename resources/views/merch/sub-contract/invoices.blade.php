@extends('merch.layout')
@section('title', 'Sub Contract')
@section('main-content')
@push('css')
<style>
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightblue{
    background: lightblue;
}
</style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li class="active">Sub Contract > Invoice List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <invoice-list :attributes="{{ json_encode($data) }}"></invoice-list>
    </div>
</div>

@endsection
@push('js')
<script>
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush