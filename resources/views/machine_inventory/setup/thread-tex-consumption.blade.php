@extends('machine_inventory.layout')
@section('title', 'Thread Tex Consumption')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <thread-tex-consumption :attributes="{{ json_encode($data) }}" />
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
