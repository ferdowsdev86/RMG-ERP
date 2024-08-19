@extends('production.layout')
@section('title', 'Floor Status')
@section('main-content')
    <div class="main-content floor-status">
        <div class="main-content-inner">
            <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div id="floor-status-row" class="row">
                        <div class="col-md-12 pb-0">
                            <span class="header-title"> Floor Att Status</span>
                        </div>
                        <div class="col-md-2 col-xs-6 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <select name="unit" class="form-control capitalize select-search" id="unit"  >
                                    <option value=""> Select Unit</option>
                                    @foreach($unitList as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                              <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-6 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <select name="floor_id" class="form-control capitalize select-search" id="floor_id" disabled >
                                    <option selected="" value="">Choose...</option>
                                </select>
                                <label for="floor_id">Floor</label>
                            </div>
                        </div>

                        <div class="col-md-2 col-xs-6 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <select name="line_id" class="form-control capitalize select-search" id="line_id" disabled >
                                    <option selected="" value="">Choose...</option>
                                </select>
                                <label for="line_id">Line</label>
                            </div>
                        </div>

                        <div class="col-md-3 col-xs-6 pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="report_date datepicker form-control" id="in_date" name="in_date" placeholder="Y-m-d" required="required" value="{{ date('Y-m-d') }}" autocomplete="off" />
                                <label for="incentive-date">Date</label>
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-6 pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" onclick="filter()"><i class="fa fa-search"></i> Generate</button>
                                &nbsp;&nbsp; &nbsp;&nbsp; 
                                <button type="button" class="btn btn-outline-primary hide-mobile" onclick="printMe('result-data')"><i class="fa fa-print"></i> </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body pt-0">
                        <div class="iq-card-body no-padding" id="print-area">
                          <style type="text/css" media="print">
                              .table{
                                width: 100%;
                              }
                              a{text-decoration: none;}
                              .table-bordered {
                                  border-collapse: collapse;
                              }
                              .table-bordered th,
                              .table-bordered td {
                                border: 1px solid #777 !important;
                                padding:5px;
                              }
                              .no-border td, .no-border th{
                                border:0 !important;
                                vertical-align: top;
                              }
                              .f-16 th, .f-16 td, .f-16 td b{
                                font-size: 16px !important;
                              }
                          </style>
                          <div class="result-data" id="result-data">

                            
                            
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
@push('js')
<script type="text/javascript">
    function filter() 
    {
      $("#result-data").html(loaderContent);
      
      var unit = $('select[name="unit"]').val();
      var floor = $('select[name="floor_id"]').val();
      var line = $('select[name="line_id"]').val();
      
      var in_date = $('input[name="in_date"]').val();
      var flag = 0;
      
      if(flag === 0){
        
        $('html, body').animate({
            scrollTop: $("#result-data").offset().top
        }, 2000);
        let url = '{{ url("production-tracking/reports/floor-attendance-data") }}';
        
        $.ajax({
            type: "GET",
            url: url,
            data: {
                unit:unit,
                in_date:in_date,
                floor_id:floor,
                line_id:line
            }, // serializes the form's elements.
            success: function(response)
            {
              $("#result-data").html(response);
            },
            error: function (reject) {
              console.log(reject);
            }
        });

      }else{
        console.log('required');
        $("#result-data").html('');
      }
    }
    $('#unit').on("change", function(){
        $.ajax({
            url : "{{ url('hr/attendance/floor_by_unit') }}",
            type: 'get',
            data: {unit : $(this).val()},
            success: function(data)
            {
                $('#floor_id').removeAttr('disabled');
                
                $("#floor_id").html(data);
            },
            error: function(reject)
            {
               console.log(reject);
            }
        });
        $.ajax({
            url : "{{ url('hr/reports/line_by_unit') }}",
            type: 'get',
            data: {unit : $(this).val()},
            success: function(data)
            {
                $('#line_id').removeAttr('disabled');
                $("#line_id").html(data);
            },
            error: function(reject)
            {
                console.log(reject);
            }
        });
    });
</script>
@endpush
@endsection

