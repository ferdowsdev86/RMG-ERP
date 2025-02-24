@extends('general_setting.layout')
@section('title', 'PO Size Breakdown Reconciliation Report')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <po-size-breakdown-reconciliation-report />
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
