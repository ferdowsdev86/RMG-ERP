@extends('production.layout')
@section('title', 'Finishing Production Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            {{-- <wash-send-receive-report :attributes="{{ json_encode($data) }}"></wash-send-receive-report> --}}
            <finishing-production-report :attributes="{{ json_encode($data) }}"></finishing-production-report>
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

