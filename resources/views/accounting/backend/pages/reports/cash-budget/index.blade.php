@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <cash-budget-report :units="{{ json_encode($units) }}" :cost_centers="{{ json_encode($cost_centers) }}" />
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
