@extends('machine_inventory.layout')
@section('title', 'NPT Process Library')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <npt-process-library />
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
