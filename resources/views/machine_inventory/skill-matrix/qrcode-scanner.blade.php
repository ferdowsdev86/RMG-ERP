@extends('machine_inventory.layout')
@section('title', 'Employee QR Code Sacn')
@push('css')
<style type="text/css">
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner"> 
        <employee-qrcode-scan  />
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
    // $(document).ready(function(){
    //     $('body').addClass('sidebar-main');
    // });

    // $(document).click('.showmenu',function(){
    //     alert('Hello');
    //     $('body').toggleClass('sidebar-main');
    // });
</script>
@endpush