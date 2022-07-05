@extends('compliance.layout')
@section('title', 'Compliance')
@push('css')
   <style>
   </style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Document Management</a>
                </li>
                <li>
                    <a href="#">dashboard</a>
                </li>

            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        {{-- <compliance-dashboard :itemlist="{{ json_encode($item) }}" :unit="{{ json_encode($unit) }}" :allunit="{{ json_encode($unitList) }}"/> --}}

    </div>
</div>

@push('js')

    <script>
    </script>
@endpush
@endsection
