@extends('pms.backend.layouts.master-layout')
@section('title', 'Machinery PI Create')

@section('main-content')
@push('css')
    {{-- <link href="{{ asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet"> --}}
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">PMS</a>
              </li>
              <li>
                  <a href="#">Machinery PI</a>
              </li>
              <li class="active">Create</li>

              <li class="top-nav-btn">
                @if (!isset(request()->query()['referrer']))
                <a href="{{ url('/pms/machineries-pi')}}" class="btn btn-outline-primary btn-sm pull-right"> <i class="fa fa-list"></i> PI List </a> &nbsp;
                @endif
              </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-12">

                    <machinary-pi-create :attributes="{{ json_encode($data)}}" />
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection

@push('js')
<script type="text/javascript">
    $('body').addClass('sidebar-main');
</script>

@endpush

