@extends('production.layout')
@section('title', 'Hourly Production Output')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <hourly-production-manage :attributes="{{ json_encode($data) }}"></hourly-production-manage>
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
