@extends('mcontrading.layout')
@section('title', 'MCON Trading-Gate IN')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">MCON Trading</a>
                </li>
                <li class="active">Gate In List</li>
                
            </ul>
        </div>
    
        
        <mcontrading-gate-in-challan :attributes ="{{ json_encode($data) }}"  />
    </div>
</div>
@endsection