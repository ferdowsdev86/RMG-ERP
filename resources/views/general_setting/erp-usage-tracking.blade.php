@extends('general_setting.layout')
@section('title', 'ERP Usage Tracking')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <erp-usage-tracking :departments="{{json_encode($departments)}}"
        :designations="{{json_encode($designations)}}"
        :units="{{json_encode($units)}}"
         />
    </div>
</div>

@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');
    });
</script>
@endpush
