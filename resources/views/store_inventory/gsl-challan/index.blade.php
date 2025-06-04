@extends('store_inventory.layout')
@section('title', 'GSL Challan')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            @include('inc/message')
            <gsl-challan />
        </div>
    </div><!--main-content-->
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
