@extends('hr.layout')
@section('title', 'Add Permission')
@section('main-content')
@push('css')
<style type="text/css">
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
<div class="main-content">
  <div class="main-content-inner">
    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
      <ul class="breadcrumb">
        <li>
          <i class="ace-icon fa fa-home home-icon"></i>
          <a href="#">Human Resource</a>
        </li>
        <li>
          <a href="#">Administrator</a>
        </li>
        <li class="active">Add Permission</li>
      </ul><!-- /.breadcrumb -->
    </div>

    <div class="page-content">
      <div class="row">
        <div class="col">
          <add-permission :attributes="{{ json_encode($data) }}"></add-permission>  
        </div>
      </div>
    </div>
  </div>
</div>

@push('js')
  <script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>
@endpush
@endsection