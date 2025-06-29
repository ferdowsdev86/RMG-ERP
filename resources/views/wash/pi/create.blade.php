@extends('wash.layout')
@section('title', 'Wash PI Create')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-bars"></i>
                    <a href="#">Wash</a>
                </li>
                <li><a href="#">PI</a></li>
                <li class="active">Create</li>
            </ul>
        </div>
    </div>
    <pi-create :attrs='@json($data)'></pi-create>
</div>
@endsection