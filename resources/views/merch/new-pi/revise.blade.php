@extends('merch.layout')
@section('title', 'PI Revise')
@section('main-content')
@push('css')

@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content">
            <div class="row">
                <div class="col">
                  <new-pi-revise :pi_master="{{ json_encode($pi_master) }}" >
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
