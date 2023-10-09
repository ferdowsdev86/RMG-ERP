@extends('commercial.layout')
@section('title', 'Provision Charges COA')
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
                    <a href="#"> Setup </a>
                </li>
                <li class="active">Provision Charges COA</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <provision-charges-coa  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
