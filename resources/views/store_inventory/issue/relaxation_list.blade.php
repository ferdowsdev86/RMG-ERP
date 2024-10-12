@extends('store_inventory.layout')
@section('title', 'Issued Relaxation')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production</a>
                </li>
                <li>
                    <a href="#">Issue</a>
                </li>
                <li class="active"> Relaxation</li>
                
            </ul>
        </div>
        <div class="page-content"> 
            <issue-relaxation-list :attributes="{{ json_encode($data)}}"></issue-relaxation-list>
        </div><!-- /.page-content -->
    </div>
</div>

@push('js')
    
@endpush
@endsection
@section('nav-content')
<div class="ml-5 nav-item">
    <roll-details></roll-details>
 </div>
@endsection