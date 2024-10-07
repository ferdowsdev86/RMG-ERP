@extends('commercial.layout')
@section('title', 'Cash Incentive List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')

        <cash-incentive :attributes="{{ json_encode($data) }}" />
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
