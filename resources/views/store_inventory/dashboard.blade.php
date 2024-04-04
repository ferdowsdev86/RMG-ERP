@extends('store_inventory.layout')
@section('title', 'Store Dashboard')
@section('main-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="panel iq-card-block iq-card-stretch iq-card-height">
                <div class="panel-heading d-flex justify-content-between">
                    <h4 class="card-title text-primary ">Store Dashboard</h4>
                </div>

                <div class="panel panel-success h-min-400">
                    <div class="panel-body">
                        <div class="">
                            <store-dashboard :attributes="{{ json_encode($data) }}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
