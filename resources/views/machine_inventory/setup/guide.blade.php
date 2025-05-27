@extends('machine_inventory.layout')
@section('title', 'Guide')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <guide />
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
