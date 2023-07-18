@extends('production.layout')
@section('title', 'Wash Production Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <wash-production-report :attributes="{{ json_encode($data) }}"></wash-production-report>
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
