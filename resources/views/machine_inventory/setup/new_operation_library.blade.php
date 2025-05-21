@extends('machine_inventory.layout')
@section('title', 'New Operation Library')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <new-operation-library />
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
