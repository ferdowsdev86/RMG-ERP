@extends('production.layout')
@section('title', 'Hourly Production Output')
@push('css')
    <style>
        @media (max-width: 991px){
            .content-page, body.sidebar-main .content-page {
              padding: 50px 0 0 !important;
            }
            .container-fluid .row {
                display: initial;
            }
            
        }
        .iq-icons-list i {
          width: 100%;
          height: 100%;
          line-height: normal;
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
<script src="{{ mix('/js/socket.js') }}"></script>
<!-- <script src="{{ asset('assets/js/terminal.js') }}"></script> -->
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
/*$(".main-content-inner").dblclick(function(){
   alert("The paragraph was double-clicked.");
});*/
</script>
@endpush
