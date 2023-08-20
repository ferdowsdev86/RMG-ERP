@extends('production.layout')
@section('title', 'Wash Send Receive Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <wash-send-receive-report :attributes="{{ json_encode($data) }}"></wash-send-receive-report>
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
