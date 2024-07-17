@extends('production.layout')
@section('title', 'Daily Wash Send & Receive Report')

@section('main-content')
    <div class="main-content">
        <div class="main-content-inner mt-2">
            <daily-wash-send-receive-report :attributes="{{ json_encode($data) }}"/>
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

