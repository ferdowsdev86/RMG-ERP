@extends('commercial.layout')
@section('title', 'Commercial Dashboard')
@section('main-content')
<div class="row">
    <div class="col-lg-12">
        <div class="panel iq-card-block iq-card-stretch iq-card-height">
          <div class="panel-heading d-flex justify-content-between">
            
            <h4 class="card-title text-primary ">Commercial Dashboard </h4>
      
          </div>
          <div class="panel-body">
            
            <div id="order-chart" style="width: 600px; height: 700px;"></div>
            
          </div>
        </div>
        
    </div>
</div>

@endsection