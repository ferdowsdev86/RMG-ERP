@extends('hr.layout')
@section('title', 'Employee file')

@section('main-content')
@push('js')
    <style>
        table tr p span{
            font-size: 10px !important;
        }
        table td, table th{
            vertical-align: top !important;
        }
        .table td {
            padding: 5px;
        }
        .panel-body {
            padding: 10px 8px;
        }
        h3 {
            font-size: 1rem;
        }
        h2, h2 b {
            font-size: 1.5rem;
        }
        #top-tab-list li a {
            border: 1px solid;
        }
        .iq-accordion.career-style .iq-accordion-block {
            margin-bottom: 15px;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            margin-top: 10px;
        }
        p span, p span font{
            font-size: 10px;
        }
        .iq-accordion-block{
            padding: 10px 0;
        }
        #result-show{
            display: none;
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
                    <a href="#">Employee</a>
                </li>
                <li class="active"> Files</li>
            </ul>
        </div>

        <div class="page-content"> 
            <div class="iq-accordion career-style mat-style  ">
                <div class="iq-card iq-accordion-block">
                   <div class="active-mat clearfix">
                      <div class="container-fluid">
                         <div class="row">
                            <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Employee Wise </span> </a></div>
                         </div>
                      </div>
                   </div>
                   <div class="accordion-details">
                      <div class="row1">
                          <div class="col-12">
                              <form class="" role="form" id="employeeWiseSalary">
                                  <div class="panel">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        {{ Form::select('as_id[]', [],'', ['id'=>'as_id', 'class'=> 'allassociates form-control select-search no-select', 'multiple'=>"multiple",'style', 'data-validation'=>'required']) }}
                                                        <label for="as_id">Employees</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="row">
                                                        <div class="col-sm-4 pr-0">
                                                            <div class="form-group has-float-label has-required select-search-group">
                                                            
                                                            {{ Form::select('files', $singleFiles, 1, ['placeholder'=>'Select File', 'class'=>'form-control capitalize select-search ind_file', 'id'=>'files1', 'required']) }}
                                                              <label for="files1">File</label>
                                                            </div>
                                                            <div id="inc_month_ind" class="form-group has-float-label has-required hide">
                                                                <input type="month" id="inc_month_indi" name="year_month" placeholder=" Month-Year" required="required" value="{{ date('Y-m', strtotime('-1 month')) }}" max="{{ date('Y-m') }}" autocomplete="off" class="report_date form-control month-report"> 
                                                                <label for="inc_month_indi">Month</label>
                                                            </div>
                                                            
                                                        </div> 
                                                        
                                                        <div class="col-sm-4 pr-0">
                                                            <div id="print_date_ind" class="form-group has-float-label hide">
                                                                <input type="date" class=" form-control" id="print_date_indi" name="report_print_date"  value="{{date('Y-m-d')}}" autocomplete="off" />
                                                                <label for="print_date_indi">Report Print Date</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <button onclick="individual()" type="button" class="btn btn-primary btn-sm" id="individualBtn"><i class="fa fa-search"></i> Generate</button>
                                                            
                                                        </div>
                                                        <div class="col-sm-9 hide" id="authorizer_ind">
                                                            <div class="form-group has-float-label has-required select-search-group">
                                                                {{ Form::select('authorize_id', [],'', ['id'=>'authorize_id', 'class'=> 'allassociates form-control select-search no-select', 'data-validation'=>'required']) }}
                                                                <label for="authorize_id">Authorized</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                  </div>
                              </form>
                          </div>
                      </div>
                   </div>
                </div>
                <div class="iq-card iq-accordion-block accordion-active">
                   <div class="active-mat clearfix">
                      <div class="container-fluid">
                         <div class="row">
                            <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Unit Wise </span> </a></div>
                         </div>
                      </div>
                   </div>
                   <div class="accordion-details">
                      <div class="row1">
                        <div class="col-12">
                            <form class="" role="form" id="unitWiseSalary"> 
                                <div class="panel mb-0">
                                    
                                    <div class="panel-body pb-0">
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="unit" class="form-control capitalize select-search" id="unit">

                                                        <option selected="" value="">Choose...</option>
                                                        @foreach($unitList as $key => $value)
                                                        <option value="{{ $key }}">{{ $value }}</option>
                                                        @endforeach
                                                        
                                                    </select>
                                                  <label for="unit">Unit</label>
                                                </div>
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="location" class="form-control capitalize select-search" id="location">
                                                        <option selected="" value="">Choose Location...</option>
                                                        @foreach($locationList as $key => $value)
                                                        <option value="{{ $key }}">{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                  <label for="location">Location</label>
                                                </div>

                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="area" class="form-control capitalize select-search" id="area">
                                                        <option selected="" value="">Choose...</option>
                                                        @foreach($areaList as $key => $value)
                                                        <option value="{{ $key }}">{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="area">Area</label>
                                                </div>
                                                
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="department" class="form-control capitalize select-search" id="department" disabled>
                                                        <option selected="" value="">Choose...</option>
                                                    </select>
                                                    <label for="department">Department</label>
                                                </div>
                                                
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="section" class="form-control capitalize select-search " id="section" disabled>
                                                        <option selected="" value="">Choose...</option>
                                                    </select>
                                                    <label for="section">Section</label>
                                                </div>
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="subSection" class="form-control capitalize select-search" id="subSection" disabled>
                                                        <option selected="" value="">Choose...</option> 
                                                    </select>
                                                    <label for="subSection">Sub Section</label>
                                                </div>
                                                
                                            </div> 
                                            <div class="col-3">
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="otnonot" class="form-control capitalize select-search" id="otnonot" >
                                                        <option selected="" value="">Choose...</option>
                                                        <option value="0">Non-OT</option>
                                                        <option value="1">OT</option>
                                                    </select>
                                                    <label for="otnonot">OT/Non-OT</label>
                                                </div>
                                                
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="floor" class="form-control capitalize select-search" id="floor" disabled >
                                                        <option selected="" value="">Choose...</option>
                                                    </select>
                                                    <label for="floor">Floor</label>
                                                </div>
                                                <div class="form-group has-float-label select-search-group">
                                                    <select name="line" class="form-control capitalize select-search" id="line" disabled >
                                                        <option selected="" value="">Choose...</option>
                                                    </select>
                                                    <label for="line">Line</label>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label has-required select-search-group">

                                                {{ Form::select('files', $files, 1, ['placeholder'=>'Select File', 'class'=>'form-control capitalize select-search file_type', 'id'=>'files', 'required']) }}
                                                  <label for="files">File</label>
                                                </div>
                                                <div id="range-section">
                                                    <div class="form-group has-float-label">
                                                      <input type="date" class=" form-control" id="doj_from" name="doj_from"  value="" max="{{date('Y-m-d')}}" autocomplete="off" />
                                                      <label for="doj_from">DOJ From</label>
                                                    </div>
                                                    <div class="form-group has-float-label">
                                                          <input type="date" class=" form-control" id="doj_to" name="doj_to"  value="" max="{{date('Y-m-d')}}" autocomplete="off" />
                                                          <label for="doj_to">DOJ To</label>
                                                    </div>
                                                </div>
                                                <div id="month-section" class="hide">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="month" id="yearMonth" name="year_month" placeholder=" Month-Year" required="required" value="{{ date('Y-m', strtotime('-1 month')) }}" max="{{ date('Y-m') }}" autocomplete="off" class="report_date form-control month-report"> 
                                                        <label for="yearMonth">Month</label>
                                                    </div>
                                                </div>
                                                <div id="report_print" class="form-group has-float-label hide">
                                                  <input type="date" class=" form-control" id="report_print_date" name="report_print_date"  value="{{date('Y-m-d')}}" autocomplete="off" />
                                                  <label for="report_print_date">Report Print Date</label>
                                                </div>
                                                <div class="form-group">
                                                  <button onclick="multiple()" class="btn btn-primary nextBtn btn-lg pull-right" type="button" id="unitFromBtn"><i class="fa fa-search"></i> Preview</button>
                                                </div>
                                            </div>   
                                        </div>
                                        
                                    </div>
                                </div>
                                
                            </form>
                        </div>
                        <!-- /.col -->
                    </div>
                   </div>
                </div>
                
            </div>
            <div class="panel">
                <div  class="panel-body">
                    <div id="result-show"></div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>
@push('js')
<script type="text/javascript">
    
    var loader = '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>';
    $(document).ready(function(){

        $('#doj_from').on('change',function(){
            $('#doj_to').attr('min',$(this).val());    
        });
    });

    var _token = $('input[name="_token"]').val();
    

    // Reuseable ajax function
    function ajaxOnChange(ajaxUrl, ajaxType, valueObject, successStoreId) {
        $.ajax({
            url : ajaxUrl,
            type: ajaxType,
            data: valueObject,
            success: function(data)
            {
                successStoreId.html(data);
            },
            error: function()
            {
                alert('failed...');
            }
        });
    }
    // HR Floor By Unit ID
    var unit = $("#unit");
    var floor = $("#floor")
    unit.on('change', function() {
        $( "#floor" ).prop( "disabled", false );
        ajaxOnChange('{{ url('hr/setup/getFloorListByUnitID') }}', 'get', {unit_id: $(this).val()}, floor);
        // line
        $.ajax({
           url : "{{ url('hr/reports/line_by_unit') }}",
           type: 'get',
           data: {unit : $(this).val()},
           success: function(data)
           {
                $('#line').removeAttr('disabled');
                $("#line").html(data);
           },
           error: function(reject)
           {
             console.log(reject);
           }
        });
    });


    //Load Department List By Area ID
    var area = $("#area");
    var department = $("#department");
    area.on('change', function() {
        $( "#department" ).prop( "disabled", false );
        ajaxOnChange('{{ url('hr/setup/getDepartmentListByAreaID') }}', 'get', {area_id: $(this).val()}, department);
    });

    //Load Section List by department
    var section = $("#section");
    department.on('change', function() {
        $( "#section" ).prop( "disabled", false );
        ajaxOnChange('{{ url('hr/setup/getSectionListByDepartmentID') }}', 'get', {area_id: area.val(), department_id: $(this).val()}, section);
    });

    //Load Sub Section List by Section
    var subSection = $("#subSection");
    section.on('change', function() {
        $( "#subSection" ).prop( "disabled", false );
        ajaxOnChange('{{ url('hr/setup/getSubSectionListBySectionID') }}', 'get', {area_id: area.val(), department_id: department.val(), section_id: $(this).val()}, subSection);
    });

    $(document).on('change', '.file_type', function(event) {
        event.preventDefault();
        var type = $(this).val();
        if(type == 'increment'){
            $("#month-section").removeClass('hide');
            $("#range-section").addClass('hide');
            $("#report_print").removeClass('hide');
        }else{
            $("#month-section").addClass('hide');
            $("#range-section").removeClass('hide');
            if(type == 'wages_adjustment'){
                $("#report_print").removeClass('hide');
            }else{
                $("#report_print").addClass('hide');
            }
        }
    });

    $(document).on('change', '.ind_file', function(event) {
        event.preventDefault();
        var type = $(this).val();
        if(type == 'wages_adjustment' || type == 'increment' || type == 'salary_certificate'){
            $("#print_date_ind").removeClass('hide');
        }else{
            $("#print_date_ind").addClass('hide');
        }
        if(type == 'increment'){
            $("#inc_month_ind").removeClass('hide');
        }else{
            $("#inc_month_ind").addClass('hide');
        }
        if(type == 'salary_certificate'){
            $("#authorizer_ind").removeClass('hide');
        }else{
            $("#authorizer_ind").addClass('hide');
        }
    });

    //individual salary sheet
    function individual() {
        var form = $("#employeeWiseSalary");
        var employee = $("#as_id").val();
        var files = $("#files1").val();
        
        if(employee.length > 0 && files=='inc_promo_his'){
           
            indi_history(employee);  

        }else
        {

            if(employee.length > 0 && files !== ''){
                $("#result-show").show().html(loader);
                $.ajax({
                    type: "post",
                    url: '{{ url("hr/employee/get-file")}}',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    data: form.serialize(), // serializes the form's elements.
                    success: function(response)
                    {
                        if(response.view !== 'error'){
                            setTimeout(() => {
                                $("#result-show").html(response.view);
                            }, 1000);
                        }
                    },
                    error: function (reject) {
                    }
                });
            }else{
                console.log(files);
                if(employee.length === 0){
                    $.notify("Please Select At Least One Employee", 'error');
                }
                if(files === ''){
                    $.notify("Please Select a file type", 'error');
                }
            }
        }            
    
    }      

    //multiple salary sheet
    function multiple() {
        var form = $("#unitWiseSalary");
        var files = $("#files").val();
        var unit = $("#unit").val();
        var location = $("#location").val();
        if (files == 'inc_promo_his'){
        $.notify("Increment Promotion History only for single employee", 'error'); 
        } else if(files == 'leave_register') {
            if(files !== '' && unit !== '' && location !== '') {
                performAjaxRequest();
            } else {
                $.notify("Please Select a file type, unit & location", 'error');
            }
        } else {
            if(files !== '' ) {
                performAjaxRequest();
            } else {
                $.notify("Please Select a file type", 'error');
            }
        }
        function performAjaxRequest() {
            $("#result-show").show().html(loader);
            $.ajax({
                type: "post",
                url: '{{ url("hr/employee/get-file")}}',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                data: form.serialize(), // serializes the form's elements.
                dataType: "json",
                success: function(response)
                {
                    // console.log(response);
                    if(response.view !== 'error'){
                        setTimeout(() => {
                            $("#result-show").html(response.view);
                        }, 1000);
                    }
                },
                error: function (reject) {
                }
            });
        }
    }
    
    function indi_history(id = null) {
        // console.log(id.length);
        // dd(id);
        if (id.length==2){
            $.notify("Please select only single employee", 'error');

        }else{
           $("#result-show").show().html(loader);
           $.ajax({
            type:'get',  
            url: '{{url("hr/employee/get-history/")}}/'+id,   
            data:{
                'month':$('#month').val(),
            },
            success:function(data){
                $("#result-show").html(data);
            }
        });
       }
    }


    
</script>
@endpush
@endsection