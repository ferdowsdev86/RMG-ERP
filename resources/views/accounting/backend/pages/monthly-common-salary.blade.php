@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Monthly Common Salary')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <finance-monthly-common-salary  />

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
