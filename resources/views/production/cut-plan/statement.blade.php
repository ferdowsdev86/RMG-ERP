@extends('production.layout')
@section('title', 'Cut Plan Statement')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <cut-plan-statement :attributes="{{ json_encode($data) }}"></cut-plan-statement>
        </div>
    </div>
@endsection
@push('js')
<script src="{{ mix('/js/socket.js') }}"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endpush