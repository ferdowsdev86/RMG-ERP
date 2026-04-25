@extends('merch.layout')
@section('title', 'Sample')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="col-sm-12">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Sample</a>
                    </li>
                    <li class="active">Home</li>
                </ul>
            </div>

            <div class="panel panel-success">
                <div class="panel-body">
                    <div class="row" style="margin-top: 40px; margin-bottom: 40px; justify-content: center; display: flex; gap: 30px;">

                        <a href="{{ url('merch/sample/dash-view') }}" class="text-center" style="text-decoration: none;">
                            <div style="width: 200px; padding: 40px 20px; background: #1e88e5; border-radius: 10px; color: #fff; cursor: pointer; box-shadow: 0 4px 12px rgba(30,136,229,0.3); transition: transform 0.15s;">
                                <i class="las la-tachometer-alt" style="font-size: 48px;"></i>
                                <div style="font-size: 20px; font-weight: 600; margin-top: 12px;">Dashboard</div>
                            </div>
                        </a>

                        <a href="{{ url('merch/sample/production-view') }}" class="text-center" style="text-decoration: none;">
                            <div style="width: 200px; padding: 40px 20px; background: #43a047; border-radius: 10px; color: #fff; cursor: pointer; box-shadow: 0 4px 12px rgba(67,160,71,0.3); transition: transform 0.15s;">
                                <i class="las la-industry" style="font-size: 48px;"></i>
                                <div style="font-size: 20px; font-weight: 600; margin-top: 12px;">Production</div>
                            </div>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
