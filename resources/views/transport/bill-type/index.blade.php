@extends('transport.layout')
@section('title', 'Bill Type')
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
                <li class="active"> Bill Type</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')
        <transport-bill-type :attributes="{{ json_encode($data) }}"  />
    </div>
</div>



@endsection
@push('js')
<script type="text/javascript">

</script>
@endpush
