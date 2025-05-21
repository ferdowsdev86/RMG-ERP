@extends('commercial.layout')
@section('title', 'Apparel Payment Release')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <apparel-payment-release  />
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
