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
                    <li class="active">Merch PO Check</li>
                    <li class="top-nav-btn">
                    </li>
                </ul>

            </div>

            <div class="page-content">
                <div class="row">
                    <div class="col">
                        <merch_po_check></merch_po_check>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
