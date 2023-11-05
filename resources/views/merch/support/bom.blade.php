@extends('merch.layout')
@section('title', 'Support')
@section('main-content')
    @push('css')
    @endpush
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Merchandising</a>
                    </li>
                    <li>
                        <a href="#">Support</a>
                    </li>
                    <li class="active">BOM</li>
                    <li class="top-nav-btn">
                    </li>
                </ul>

            </div>

            <div class="page-content">
                <div class="row">
                    <div class="col">
                        <support_bom :attributes="{{ json_encode($data) }}"></support_bom>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
