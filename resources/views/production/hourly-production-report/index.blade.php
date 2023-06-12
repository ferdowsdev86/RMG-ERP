@extends('production.layout')
@section('title', 'Hourly Production Status')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <hourly-production-status :attributes="{{ json_encode($data) }}"></hourly-production-status>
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
