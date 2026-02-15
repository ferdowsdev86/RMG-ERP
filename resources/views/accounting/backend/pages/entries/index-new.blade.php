@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$data['title'])

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">Home</a>
                </li>
                <li class="active">Accounts</li>
                <li class="active">{{ $data['title'] }}</li>
                <li class="top-nav-btn">
                    {{-- @can('entry-create')
                        @if(isset($data['entryTypes'][0]))
                        @foreach($data['entryTypes'] as $key => $entryType)
                            <a class="btn btn-sm btn-success pull-right ml-2" style="float: right" data-toggle="modal" data-target="#companyModal" onclick="$('#type').val('{{ $entryType->label }}')"><i class="las la-plus-circle"></i>&nbsp;{{ $entryType->name }}</a>
                        @endforeach
                        @endif
                    @endcan --}}
                </li>
            </ul>
        </div>
        <entry-list :attributes="{{ json_encode($data) }}">
    </div>
</div>

<div class="modal fade" id="companyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <input type="hidden" name="type" id="type" value="">
                <div class="form-group">
                    <label for="unit_id"><strong>Choose Unit</strong></label>
                    <select id="entry_form_unit_id" class="form-control">
                        @if(!$data['units']->isEmpty())
                        @foreach($data['units'] as $key => $unit)
                            <option value="{{ $unit->hr_unit_id }}" data-company_id="{{$unit->company_id}}">{{ $unit->hr_unit_name }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group text-right">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="la la-times"></i>&nbsp;Close</button>
                    <button type="button" class="btn btn-success" onclick="windowOpen()">Proceed&nbsp;<i class="las la-arrow-alt-circle-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});

function windowOpen(){
    var entry_form_type = $('#type').val();
    var entry_form_unit_id = $('#entry_form_unit_id :selected').val();
    var entry_form_company_id = $('#entry_form_unit_id :selected').data('company_id');
    window.location = "{{ url('accounting/entries/create') }}?type="+entry_form_type+"&unit="+entry_form_unit_id+"&company="+entry_form_company_id;
}
</script>
@endsection
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .show-print{display: none;}
</style>
@endsection