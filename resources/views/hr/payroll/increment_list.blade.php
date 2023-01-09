@extends('hr.layout') 
@section('title', 'Increment')
@section('main-content')
@push('css')
    <style type="text/css">
        {{-- removing the links in print and adding each page header --}}
        a[href]:after { content: none !important; }
        thead {display: table-header-group;}

        /*.form-group {overflow: hidden;}*/
        table.header-fixed1 tbody {max-height: 240px;  overflow-y: scroll;}
        /*table th:nth-child(2) input{
            width: 80px!important;
        }*/
        .nav-year{
            font-size: 14px;
            font-weight: bold;
            color: #706f6f;
            padding: 0 10px;
            border-right: 1px solid #706f6f;
        }
        .nav-year:last-child{
            border: 0;
        }
        #dataTables th:nth-child(3) input{
          width: 70px !important;
        }
        #dataTables th:nth-child(5) input, #dataTables th:nth-child(9) input{
          width: 50px !important;
        }
        #dataTables th:nth-child(2) select{
          width: 100px !important;
        } 


    </style>
@endpush
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="#"> Human Resource </a>
				</li> 
				<li>
					<a href="#"> Payroll </a>
				</li>
				<li class="active"> Increment </li>
                <li class="top-nav-btn">
                    <a href="{{url('hr/payroll/increment')}}" class="btn btn-sm btn-primary">Add Increment</a>
                </li>
			</ul><!-- /.breadcrumb --> 
		</div>
        @php
            $year = request()->get('year')??date('Y');

        @endphp
        <div class="panel">
            <div class="panel-body text-center p-2">
                @foreach(range(date('Y')-12, date('Y')) as $i)
                    <a href="{{url('hr/payroll/increment-list?year='.$i)}}" class="nav-year @if($i == $year) text-primary @endif" data-toggle="tooltip" data-placement="top" title="" data-original-title="Yearly Report" >
                        {{$i}}
                    </a>
                @endforeach
            </div>
        </div>

		<div class="page-content"> 
            <div class="panel panel-success">
                <div class="panel-body">
                    
                    <table id="dataTables" class="table table-striped table-bordered" style="width: 100% !important;">
                        <thead>
                            <tr>
                                <th>Sl.</th>
                                <th>Unit Name</th>
                                <th>Associate ID</th>
                                <th>Name</th>
                                {{-- <th>Oracle ID</th> --}}
                                <th>OT/Non-OT</th>
                                <th>Designation</th>
                                <th>Inc. Type</th>
                                <th>Inc. Amount</th>
                                <th>Month</th>
                                <th>Applied Date</th>
                                <th>Effective Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
		</div><!-- /.page-content -->
	</div>
</div>
<div id="increment_letter_bn" style="display: none;">
    @include('hr.common.increment_letter_bn')
</div>
<div id="increment_letter_en" style="display: none;">
    @include('hr.common.increment_letter_en')
</div>

<div id="ddd" style="display: none;">
    @include('hr.common.incrementpromotionbnboth')
</div>


@push('js')
<script type="text/javascript"> 
  
function printBnLetter(letter2)
{ 
    if (letter2.type==='single'){
            $('#bn_letter_name').text(letter2.name);
            $('#bn_letter_designation').text(letter2.designation);
            $('#bn_letter_id').text(letter2.associate_id);
            $('#bn_letter_section').text(letter2.section);
            $('#bn_prev_salary').text(letter2.Previous_salary);
            $('#bn_incr').text(letter2.increment_amount);
            $('#bn_present_salary').text(letter2.new_salary);
            $('#bn_effective_date').text(letter2.effective_date);
            $('#dearStatus2').text(letter2.dearStatus2);
            $('#signature').text(letter2.signature);
            printDiv('increment_letter_bn');
        }else{
            $('#bn_letter_name_both').text(letter2.name);
            $('#bn_letter_designation_both').text(letter2.designation);
            $('#bn_letter_id_both').text(letter2.associate_id);
            $('#bn_letter_section_both').text(letter2.section);
            $('#bn_prev_salary_both').text(letter2.Previous_salary);
            $('#bn_incr_both').text(letter2.increment_amount);
            $('#bn_present_salary_both').text(letter2.new_salary);
            $('#bn_effective_date_both').text(letter2.effective_date);
            $('#bn_effective_date_both1').text(letter2.effective_date);
            $('#pre_desg_name_both').text(letter2.pre_desg_name);
            $('#cur_desg_name_both').text(letter2.cur_desg_name);
            $('#dearStatus1').text(letter2.dearStatus2);
           printDiv('ddd');
        }
}

function printEnLetter(letter)
{ 
    $('#letter_gender').text(letter.gender);
    $('#dear_name').text(letter.dear_name);
    $('#letter_name').text(letter.name);
    $('#letter_title').text(letter.title);
    $('#letter_doj').text(letter.doj);
    $('#letter_designation').text(letter.prev_desg);
    $('#letter_id').text(letter.associate_id);
    $('#letter_department').text(letter.department);
    $('#en_prev_desg').text(letter.prev_desg);
    $('#en_curr_desg').text(letter.curr_desg);
    $('#effective_date').text(letter.effective_date);
    $('#increment_amount').text(letter.increment_amount);
    $('#pre_salary').text(letter.pre_salary);
    $('#basic').text(letter.basic);
    $('#house_rent').text(letter.house_rent);
    $('#food_allowance').text(letter.food_allowance);
    $('#medical_allowance').text(letter.medical_allowance);
    $('#conveyance_allowance').text(letter.conveyance_allowance);
    $('#grand_total').text(letter.grand_total);
    $('#grand_salary').text(letter.grand_total);
    $('#salary_inword').text(letter.salary_inword);
    $('#inType').text(letter.inType);
    $('#pro_designation').text(letter.pro_designation);
    $('#pro_head').text(letter.pro_head);
    $('#unit_name').text(letter.unit_name);
    $('#head_deg_name').text(letter.head_deg_name);

    printDiv1('increment_letter_en');
}

$(document).ready(function(){
    var totalempcount = 0;
    var totalemp = 0;
    var searchable = [2,3,4,8];
    var selectable = [1]; //use 4,5,6,7,8,9,10,11,....and * for all
    var dropdownList = {
        '1' :[@foreach($unitList as $e) <?php echo "'$e'," ?> @endforeach]
    };
    var exportColName = ['SL.','Unit Name','Associate ID','Name','OT/Non-OT','Designation','Increment Type','Increment Amount', 'Month','Applied Date','Effective Date'];
        var exportCol = [0,1,2,3,4,5,6,7,8,9,10];
    var dt =  $('#dataTables').DataTable({
           order: [], //reset auto order
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            processing: true,
            responsive: false,
            serverSide: true,
            language: {
              processing: '<i class="ace-icon fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;"></i>'
                },
            scroller: {
                loadingIndicator: false
            },
            pagingType: "full_numbers",
            ajax: {
                url: '{!! url("hr/payroll/increment-list-data?year=".$year) !!}',
                type: "get",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            },
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'csv',
                    className: 'btn-sm btn-success',
                    title: '',
                    header: true,
                    footer: false,
                    exportOptions: {
                          columns: exportCol,
                          format: {
                              header: function ( data, columnIdx ) {
                                  return exportColName[columnIdx];
                              }
                          }
                    },
                    "action": allExport,
                },
                {
                    extend: 'excel',
                    className: 'btn btn-sm btn-warning',
                    title: '',
                    header: true,
                    footer: false,
                    exportOptions: {
                          columns: exportCol,
                          format: {
                              header: function ( data, columnIdx ) {
                                  return exportColName[columnIdx];
                              }
                          }
                    },
                    "action": allExport,
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-sm btn-primary',
                    title: '',
                    header: true,
                    footer: false,
                    exportOptions: {
                          columns: exportCol,
                          format: {
                              header: function ( data, columnIdx ) {
                                  return exportColName[columnIdx];
                              }
                          }
                    },
                    "action": allExport,
                },
                {

                  extend: 'print', 
                  className: 'btn btn-sm btn-default',
                  title: '',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,

                }
            ],

            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'hr_unit_name',  name: 'hr_unit_name' },
                { data: 'associate_id',  name: 'associate_id' },
                { data: 'as_name', name: 'as_name'},
                { data: 'as_ot', name: 'as_ot'},
                { data: 'designation', name: 'designation'},
                { data: 'increment_type', name: 'increment_type'},
                { data: 'increment_amount',  name: 'increment_amount' },
                { data: 'month',  name: 'month' },
                { data: 'applied_date',  name: 'applied_date' },
                { data: 'effective_date',  name: 'effective_date' },
                { data: 'action',  name: 'action' }
            ],
            initComplete: function () {
                var api =  this.api();

                // Apply the search
                api.columns(searchable).every(function () {
                    var column = this;
                    var input = document.createElement("input");
                    input.setAttribute('placeholder', $(column.header()).text());
                    input.setAttribute('style', 'width: 140px; height:25px; border:1px solid whitesmoke;');

                    $(input).appendTo($(column.header()).empty())
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
                    });

                    $('input', this.column(column).header()).on('click', function(e) {
                        e.stopPropagation();
                    });
                });

                api.columns(selectable).every( function (i, x) {
                    var column = this;

                    var select = $('<select style="width: 140px; height:25px; border:1px solid whitesmoke; font-size: 12px; font-weight:bold;"><option value="">'+$(column.header()).text()+'</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function(e){
                            var val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );
                            column.search(val ? '^'+val+'$' : '', true, false ).draw();
                            e.stopPropagation();
                        });

                    $.each(dropdownList[i], function(j, v) {
                        select.append('<option value="'+v+'">'+v+'</option>')
                    });
                // }, 1000);
                });
            }
        }); 
    
   
   
   
});
</script>
@endpush
@endsection