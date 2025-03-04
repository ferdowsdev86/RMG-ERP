@extends('general_setting.layout')
@section('title', 'Export Challan & Invoice Tracking')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <export-challan-invoice-tracking-report :units="{{ json_encode($units) }}" :default_unit="{{json_encode($default_unit_id)}}" :buyers="{{json_encode($buyers)}}" />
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
