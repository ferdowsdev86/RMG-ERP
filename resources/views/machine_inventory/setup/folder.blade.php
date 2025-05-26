@extends('machine_inventory.layout')
@section('title', 'Folder')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <folder />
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
