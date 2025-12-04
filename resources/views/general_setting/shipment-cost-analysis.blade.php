@extends('general_setting.layout')
@section('title', 'Shipment Cost Analysis Report')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <shipment-cost-analysis  :units="{{ json_encode($units) }}"
        :default_unit="{{json_encode($default_unit_id)}}"
        :buyers="{{json_encode($buyers)}}"
         />
    </div>
</div>
@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');
    });
</script>
@endpush
@endsection
