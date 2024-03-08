@extends('production.layout')
@section('title', 'Quality Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <production-quality-report :attributes="{{ json_encode($data) }}" />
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
