@extends('transport.layout')
@section('title', 'Supplier')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Transport </a>
                </li>
                <li>
                    <a href="#"> Setting </a>
                </li>
                <li class="active"> Supplier</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')
        <transport-supplier :attributes="{{ json_encode($data) }}"  />
    </div>
</div>



@endsection
@push('js')
<script type="text/javascript">

</script>
@endpush
