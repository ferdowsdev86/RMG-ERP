@extends('general_setting.layout')
@section('title', 'Cutting Reconciliation Report')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <cutting-reconciliation-report  :units="{{ json_encode($units) }}"
        :default_unit="{{json_encode($default_unit_id)}}"
        :buyers="{{json_encode($buyers)}}"
        :cutting_permission="{{json_encode($cutting_permission)}}"
        :input="{{ json_encode($input) }}"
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
