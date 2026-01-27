@extends('accounting.backend.layouts.master-layout')
@section('title', 'Cost Of Material Report New')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <cost-of-material-report-new  />

    </div>
</div>
@endsection


@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
