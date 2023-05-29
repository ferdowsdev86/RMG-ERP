@extends('production.layout')
@section('title', 'Cutting Production Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <cutting-production-report :attributes="{{ json_encode($data) }}"></cutting-production-report>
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
