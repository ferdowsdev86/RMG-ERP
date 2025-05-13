@extends('commercial.layout')
@section('title', 'Factoring & Discounting')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <factoring-discounting  :attributes="{{ json_encode($data) }}" />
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
