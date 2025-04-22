@extends('general_setting.layout')
@section('title', 'PO Short Cutting Monitoring Report')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <po-short-cutting-monitoring  :units="{{ json_encode($units) }}"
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
