@extends('production.layout')
@section('title', 'Production Dashboard')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <production-dashboard-main
                :plan="{{ json_encode($plan) }}"
                :target="{{ json_encode($target) }}"
                :achieved="{{ json_encode($achieved) }}"
                :weekly_data="{{ json_encode($weeklyData) }}"
                :monthly_effi_data="{{ json_encode($monthlyEffiData) }}"
                :cunit="{{ json_encode($unit) }}"
            /> 
        </div>
    </div>
   @push('js')
      
   @endpush 
@endsection