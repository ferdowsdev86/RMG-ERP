@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <monthly-budget-report :units="{{ json_encode($units) }}" :from_date="{{ json_encode($from_date) }}" :to_date="{{ json_encode($to_date) }}"  />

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
