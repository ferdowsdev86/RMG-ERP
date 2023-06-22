@extends('production.layout')
@section('title', 'Hourly Production Output')
@push('css')
    <style>
        @media (max-width: 991px){
            .content-page, body.sidebar-main .content-page {
              padding: 80px 0 0 !important;
            }
            .container-fluid .row {
                display: initial;
            }
        }
            
    </style>    
@endpush
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <hourly-production-manage :attributes="{{ json_encode($data) }}"></hourly-production-manage>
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
