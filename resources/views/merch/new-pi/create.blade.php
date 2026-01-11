@extends('merch.layout')
@section('title', 'PI Create')
@section('main-content')
@push('css')

@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content">
            <div class="row">
                <div class="col">
                  <new-pi-create :booking_no="{{ json_encode($booking_no) }}" >
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
@push('js')
<script>
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
