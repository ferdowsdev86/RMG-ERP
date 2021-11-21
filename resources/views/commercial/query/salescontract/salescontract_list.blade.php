
<div class="panel panel-info col-sm-12 col-xs-12">
   <br>
    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
        <ul class="breadcrumb">
            <li>
                <i class="ace-icon fa fa-angle-double-right"></i>
                 <a href="#" class="search_all" > MBM Group </a>
            </li>
            <li>
                @if($request1['view'] == 'allunit')
                    <a href="#" class="search_unit">All Units</a>
                @elseif($request1['view'] == 'allbuyers')
                    <a href="#" class="search_buyer">All Buyers</a>
                @endif
            </li>
            <li>
                {{$request1['unit_name']}}  
                {{$request1['buyer_name']}}  
            </li>
        </ul><!-- /.breadcrumb -->

    </div>
    <hr>
    <p class="search-title">Search results of  {{ $showTitle }}</p>
    <div class="panel-body">
        <!-- <h4 class="center">MBM Group</h4> -->
        
        <div class="row choice_2_div" id="choice_2_div" name="choice_2_div">
                <div class="col-sm-12 worker-list">
                    <table id="dataTables" class="table table-striped table-bordered" style="display: block; overflow-x: auto; width: 100%;">
                        <thead>
                            <tr>
                                <th width="5%">SL.</th>
                                <th width="20%">Unit</th>
                                <th width="20%">Buyer</th>
                                <th width="20%">LC Contract No</th>
                                <th width="20%">Value</th>
                                <th width="20%">Bank</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                    </table>
                </div>

        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
        var searchable = [2,3,4,5];
        // var selectable = [4,6]; //use 4,5,6,7,8,9,10,11,....and * for all
        // var dropdownList = {
        //     '4' :['Male', 'Female'],
        //     '6' :['Created', 'Approved', 'Pending']
        // };

        var dTable =  $('#dataTables').DataTable({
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
                url: '{!! url("commercial/query/salescontract_list") !!}',
                data: {
                    unit: '{{ isset($request1['unit'])?$request1['unit']:'' }}',
                    buyer: '{{ isset($request1['buyer'])?$request1['buyer']:'' }}'
                },
                type: "get",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            },
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copy',
                    className: 'btn-sm btn-info text-center',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'csv',
                    className: 'btn-sm btn-success',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    className: 'btn-sm btn-warning',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    className: 'btn-sm btn-primary',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {

                    extend: 'print',
                    autoWidth: true,
                    className: 'btn-sm btn-default print',
                    exportOptions: {
                        columns: ':visible',
                        stripHtml: false
                    }

                }
            ],

            columns: [
                { data: 'DT_RowIndex',      name: 'DT_RowIndex' },
                { data: 'hr_unit_name',             name: 'hr_unit_name' },
                { data: 'b_name',       name: 'b_name' },
                { data: 'lc_contract_no',   name: 'lc_contract_no' },
                { data: 'initial_value',            name: 'initial_value' },
                { data: 'bank_name',             name: 'bank_name' } 

            ],
            initComplete: function () {
                var api =  this.api();

                // Apply the search
                api.columns(searchable).every(function () {
                    var column = this;
                    var input = document.createElement("input");
                    input.setAttribute('placeholder', $(column.header()).text());

                    $(input).appendTo($(column.header()).empty())
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
                    });

                    $('input', this.column(column).header()).on('click', function(e) {
                        e.stopPropagation();
                    });
                });

                // each column select list
                // api.columns(selectable).every( function (i, x) {
                //     var column = this;

                //     var select = $('<select><option value="">'+$(column.header()).text()+'</option></select>')
                //         .appendTo($(column.header()).empty())
                //         .on('change', function(e){
                //             var val = $.fn.dataTable.util.escapeRegex(
                //                 $(this).val()
                //             );
                //             column.search(val ? val : '', true, false ).draw();
                //             e.stopPropagation();
                //         });

                //     $.each(dropdownList[i], function(j, v) {
                //         select.append('<option value="'+v+'">'+v+'</option>')
                //     });
                // });
            }
        });
        
    });


    
</script>