@extends('mcontrading.layout')
@section('title', 'MCON Trading')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">MCON Trading</a>
                </li>
                <li class="active">PO Approval Pending List</li>
                
            </ul>
        </div>
    
        
        <mcontrading-approval-pending-list :attributes ="{{ json_encode($data) }}"  />
    </div>
</div>
@endsection