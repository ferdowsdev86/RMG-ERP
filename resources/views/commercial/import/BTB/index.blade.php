@extends('commercial.layout')
@section('title', 'BTB')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active"> BTB Entry List</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')
        <commercial-import-btb  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
@push('js')
<script type="text/javascript">

</script>
@endpush