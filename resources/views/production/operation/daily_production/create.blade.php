@extends('production.layout')
@section('title', 'Daily Production')
@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Production </a>
                </li> 
                <li>
                    <a href="#"> Operation </a>
                </li>
                <li class="active">Daily Production</li>
            </ul><!-- /.breadcrumb --> 
        </div>

        <div class="page-content"> 
            <daily-production-create :attributes="{{ json_encode($data) }}"></daily-production-create>
        </div> 
    </div> 
</div> 

@endsection