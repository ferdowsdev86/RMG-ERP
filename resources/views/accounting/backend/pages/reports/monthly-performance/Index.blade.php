@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <monthly-performance-report :units="{{ json_encode($units) }}" :exchange_rate_view="{{ json_encode($exchange_rate_view) }}"  />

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
