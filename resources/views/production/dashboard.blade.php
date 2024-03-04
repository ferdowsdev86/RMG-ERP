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
                :unit_wise_daily_production_target="{{ json_encode($unitWiseDailyProductionTarget) }}"
                :unit_wise_daily_production_achieved="{{ json_encode($unitWiseDailyProductionAchieved) }}"
                :units_shipment="{{ json_encode($unitsShipment) }}"
            /> 
        </div>
    </div>
   @push('js')
      
   @endpush 
@endsection