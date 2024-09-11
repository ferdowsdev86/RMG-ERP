@extends('store_inventory.layout')
@section('title', 'CAD Bulk Consumption Assign')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            @include('inc/message')
            <cad-bulk-consumption  :unit_list="{{ json_encode($units) }}"
            :prod_unit_list="{{ json_encode($units) }}"
            :buyer_list="{{ json_encode($buyers) }}"
            :season_list="{{ json_encode($seasons) }}"
            :brand_list="{{ json_encode($brands) }}"/>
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
