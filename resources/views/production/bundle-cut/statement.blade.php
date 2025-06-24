@extends('production.layout')
@section('title', 'Bundle Statement')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Production</a>
                    </li>
                    <li class="active">Bundle Statement</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <bundle-statement :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection
