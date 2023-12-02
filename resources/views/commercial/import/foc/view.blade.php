@extends('commercial.layout')
@section('title', 'Foc Details')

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
                    <li>
                        <a href="#">Foc</a>
                    </li>
                    <li class="active">Details</li>
                    <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="FOC Data List" data-original-title="FOC Data List" href="{{ url('commercial/import/foc') }}">
                            <i class="las la-list"></i>
                        </a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <foc-details :data="{{ json_encode($data) }}" />
        </div>
    </div>
    <!--main-content-->
@endsection
@push('js')
<script>
</script>
@endpush
