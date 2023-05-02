@extends('hr.layout')
@section('title', 'Salary Re-init')
@section('main-content')
@push('css')
<style>
   .modal-h3{
    margin:5px 0;
   }
   strong{
    font-size: 14px;
   }
   .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .iq-card {
        border: 1px solid #ccc;
    }
</style>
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
          <a href="#">Operation</a>
        </li>
        <li class="active"> Salary re-initialization</li>
        <li class="top-nav-btn">
            <a class="btn btn-primary btn-sm pull-right" href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
        </li>
      </ul><!-- /.breadcrumb -->
    </div>
    <div class="iq-accordion career-style mat-style  ">
        <div class="iq-card iq-accordion-block mb-3 accordion-active">
            <div class="active-mat clearfix">
              <div class="container-fluid">
                 <div class="row">
                    <div class="col-sm-12"><a class="accordion-title"><span class="header-title" style="line-height:1.8;border-radius: 50%;"> Filter </span> </a></div>
                 </div>
              </div>
            </div>
            <div class="accordion-details">
                <div class="row">
                    <div class="col">
                      {{ Form::open(['url'=>'hr/operation/salary-re-init-process', 'files' => true,  'class'=>'form-horizontal needs-validation form' , "novalidate" => "novalidate"]) }}
                        @csrf
                        <div class="panel" style="margin-bottom: 0;">
                            <div class="panel-body" style="padding-bottom: 5px;">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            {{ Form::select('unit', $unitList, null, ['placeholder'=>'Select Unit Name', 'id'=>'unit', 'class'=> 'form-control', 'required'=>'required']) }} 
                                            <label  for="unit"> Unit </label>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <input type="month" class="form-control" id="month" name="month_year" placeholder="Month-Year"required="required" value="{{ date('Y-m', strtotime('-1 day')) }}"autocomplete="off" max="{{ date('Y-m') }}" />
                                            <label for="month">Month Year </label>
                                        </div>
                                    </div>
                                    <input type="hidden" name="employee_status" value="1">
                                    <div class="col-2">
                                        <button type="submit" class="btn btn-primary btn-sm activityReportBtn" ><i class="fa fa-save"></i> Generate</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    {{ Form::close() }}
                  </div>
              </div>
           </div>
        </div>
        
    </div>
    <div class="page-content">
        <div id="result-process-bar" style="display: none;">
            <div class="" id="result-data"></div>
        </div>
        
    </div><!-- /.page-content -->
  </div>
</div>
@push('js')
<script>
     function generate() {
        $("#result-process-bar").show();
        $('#result-data').html('<div class="panel"><div class="panel-body"><p style="text-align:center;margin:100px;"><i class="ace-icon fa fa-spinner fa-spin orange bigger-30" style="font-size:60px;"></i></p></div></div>');
        var form = $("#unitWiseSalary");
        var unit = $("#unit").val();
        var month = $("#month").val();
        if(unit !== '' && month !== ''){
            
            $.ajax({
                type: "get",
                url: '{{ url("hr/operation/salary-re-init-process")}}',
                // headers: {
                //     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                // },
                data: form.serialize(), // serializes the form's elements.
                success: function(response)
                {
                    console.log(response)
                    if(response !== 'error'){
                        $("#result-data").html(response);
                    }
                },
                error: function (reject) {
                    console.log(reject);
                }
            });
        }else{
            $("#result-process-bar").hide();
            if(unit !== ''){
                $.notify("Please Select Unit", 'error');
            }
            if(month !== ''){
                $.notify("Please Select Month", 'error');
            }
        }
    }
</script>
@endpush
@endsection