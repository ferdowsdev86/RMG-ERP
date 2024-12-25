@extends('accounting.backend.layouts.master-layout')
@section('title', 'Monthly Dollar Rate')
@section('page-css')

@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <monthly-dollar-rate  />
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
