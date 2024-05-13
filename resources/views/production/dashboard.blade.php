@extends('production.layout')
@section('title', 'Production Dashboard')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <production-dashboard-main
                :daily_block="{{ json_encode($dailyBlock) }}"
                :weekly_data="{{ json_encode($weeklyData) }}"
                :monthly_effi_data="{{ json_encode($monthlyEffiData) }}"
                :cunit="{{ json_encode($unitPermission) }}"
                :unit_wise_daily_production_target="{{ json_encode($unitWiseDailyProductionTarget) }}"
                :unit_wise_daily_production_achieved="{{ json_encode($unitWiseDailyProductionAchieved) }}"
                :units_shipment="{{ json_encode($unitsShipment) }}"
                :date_wise_prod="{{ json_encode($oprWiseData) }}"
            /> 
        </div>
    </div>
   @push('js')
      
   @endpush 
@endsection