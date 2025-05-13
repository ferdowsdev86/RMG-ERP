@extends('machine_inventory.layout')
@section('title', 'NPT Process')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <npt-process-list :units="{{json_encode($units)}}"
        :npt_process_library="{{json_encode($npt_process_library)}}"
         />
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
