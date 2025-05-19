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
                <li>
                    <a href="#">Gate In</a>
                </li>
                <li class="active">Gate In Entry</li>
                <li class="top-nav-btn">
                    
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        
        <mcontrading-gate-in-entry>
    </div>
</div>
@endsection