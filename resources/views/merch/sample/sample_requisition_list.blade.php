@extends('merch.layout')
@section('title', 'Sample List')
@section('main-content')
    @push('css')
        <style type="text/css">
            tr td:nth-child(2) {
                display: block;
                width: 75px !important;
            }

            tr th:nth-child(3) input {
                width: 80px !important;
            }

            tr th:nth-child(6) input {
                width: 70px !important;
            }

            tr th:nth-child(7) input {
                width: 80px !important;
            }

            tr th:nth-child(8) select {
                width: 80px !important;
            }

            tr th:nth-child(9) select {
                width: 100px !important;
            }

            .dropdown-menu {
                min-width: 60px !important;
            }

            .dropdown-toggle::after {
                display: none;
                content: "none";
            }

        </style>
    @endpush
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="fa fa-home home-icon"></i>
                        <a href="#">Merchandisign</a>
                    </li>
                    <li>
                        <a href="#">Sample</a>
                    </li>
                    <li class="active">Sample Requisition List</li>
                </ul><!-- /.breadcrumb -->
            </div>

            @include('inc/message')
            <div class="page-content">
                {{-- <div class="panel ">

                    <div class="panel-body pb-0">
                        <!-- Display Erro/Success Message -->
                        <form class="row" role="form" id="empFilter" method="get" action="#">
                            <div class="col-3">
                                <div class="form-group has-float-label has-required select-search-group">
                                    {{ Form::select('unit', $allUnit, null, ['placeholder' => 'Select Unit', 'id' => 'unit', 'class' => 'form-control']) }}
                                    <label for="unit"> Unit </label>
                                </div>
                            </div>

                            <div class="col-3">
                                <div class="form-group has-float-label select-search-group">
                                    <select name="otnonot" id="otnonot" class="form-control filter">
                                        <option value="">Select OT/Non-OT</option>
                                        <option value="0">Non-OT</option>
                                        <option value="1">OT</option>
                                    </select>
                                    <label for="otnonot">OT/Non-OT </label>
                                </div>
                            </div>

                            <div class="col-3">
                                <div class="form-group has-float-label select-search-group">
                                    {{ Form::select('emp_type', $empTypes, null, ['placeholder' => 'Select Employee Type', 'id' => 'emp_type', 'class' => 'form-control']) }}
                                    <label for="emp_type"> Employee Type </label>
                                </div>
                            </div>

                            <div class="col-2">
                                <button type="button" id="" class="btn btn-primary  empFilter">
                                    <i class="fa fa-search"></i>
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div> --}}


                <div class="panel ">
                    <div class="panel-heading">
                        <h6>Sample Requisition List</h6>
                    </div>


                    <div class="col-12 worker-list pb-3 pt-3">
                        <table id="dataTables" class="table table-striped table-bordered"
                            style="overflow-x: auto;width: 100%;" border="1">
                            <thead>
                                <tr>
                                    <th>Sl.</th>
                                    <th>Buyer</th>
                                    <th>Style</th>
                                    <th>Product</th>
                                    <th>Description</th>
                                    <th>Color</th>
                                    <th>Sample Type</th>
                                    <th>Quantity</th>
                                    <th>Requisition Date</th>
                                    <th>Sample Delevery Date</th>
                                    <th>Test Send Date</th>
                                    <th>Test Status</th>
                                    @can('Manage Employee')
                                        <th>Action</th>
                                    @endcan
                                </tr>
                            </thead>

                        </table>
                    </div>
                </div>


                <div class="modal fade" id="splTrack-modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Sample Tracking</h4>
                            </div>
                            <form id="sampleModal">
                                <div class="modal-body" style="padding:0 15px">
                                    <div id="splTrackModalBody" style="padding: 20px;">
                                        <input type="hidden" name="splid" id="splid">
                                        <div class="mb-2">
                                            <div class="row">
                                                <label class="col-sm-4 col-form-label" for="sqltestsend">Test Send
                                                    Date:</label>
                                                <div class="form-group col-sm-4 select-search-group has-required">
                                                    <input class="form-control" type="date" name="testsend"
                                                        id="sqltestsend">
                                                </div>
                                            </div>
                                            {{-- <div class="row">
                                                <label class="col-sm-4 col-form-label" for="sqlreqdate">Requisition
                                                    Date:</label>
                                                <div class="form-group col-sm-4 select-search-group has-required">
                                                    <input class="form-control" type="date" name="reqdate"
                                                        id="sqlreqdate">
                                                </div>
                                            </div> --}}
                                            <div class="row">
                                                <label class="col-sm-4 col-form-label" for="sqlstatus">Test Status:</label>
                                                <div class="form-group col-sm-4 select-search-group has-required">
                                                    <select class="form-control form-select" name="sqlstatus"
                                                        id="sqlstatus">
                                                        <option value='0' selected>Select Test Status</option>
                                                        <option value="Pass">Pass</option>
                                                        <option value="Fail">Fail</option>
                                                    </select>
                                                </div>
                                            </div>

                                        </div>
                                        <hr>
                                        <div id="sampleTypes"></div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default btn-sm"
                                        data-dismiss="modal">Cancel</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm">Done</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div><!-- /.page-content -->
        </div>
    </div>
    @push('js')
        <script type="text/javascript">
            $("#sqlstatus").change(function() {
                var smpTestStatus = $("#sqlstatus").val();
                var smpTestSendDate = $("#sqltestsend").val() ?? false;
                var smpId = $("#splid").val();
                if (!smpTestSendDate) {
                    $.notify('Provide Test Send Date!', 'error');
                }
                if (smpTestStatus != 0) {
                    $.ajax({
                        url: "{{ url('merch/sample/checkTestSendDate') }}",
                        type: 'get',
                        data: {
                            'smpId': smpId,
                            'smpTestSendDate': smpTestSendDate,
                        },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(data) {
                            if (data.status == 'error') {
                                $.notify(data.message, data.status);
                            }
                        },
                        error: function(error) {
                            console.log(error)
                        }
                    });
                }
            });
            $(document).on('click', '.splTrack', function() {
                $('#splTrack-modal').modal('show');
                // console.log($(this).data('spltrackingid'))
                var splid = $(this).data('spltrackingid');
                var test_send_data = $(this).data('spltestsenddt');
                var test_status = $(this).data('splteststatus');
                // if (test_status) {
                //     $("#sqlstatus").val(test_status).change();
                // }
                $("#sqltestsend").val(test_send_data);
                $("#splid").val(splid);
                $.ajax({
                    url: "{{ url('merch/sample/getSampleTypes') }}",
                    type: 'get',
                    data: {
                        'splid': splid
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $('#sampleTypes').html(data);
                    },
                    error: function(error) {
                        console.log(error)
                    }
                });

            })

            $(document).on('click', '#splTrackDone', function() {
                var sqltestsend = $("#sqltestsend").val() ?? false;
                var sqlstatus = $("#sqlstatus").val() ?? false;

                // if (!sqltestsend || sqlstatus == 0) {
                //     if (!sqltestsend) {
                //         $.notify('Provide Test Send Date!', 'error');
                //     } else {
                //         $.notify('Provide Test Status!', 'error');
                //     }
                // }

                if (!sqltestsend) {
                    $.notify('Provide Test Send Date!', 'error');
                } else {
                    var form = $("#sampleModal");

                    $.ajax({
                        url: "{{ url('merch/sample/spltrackinsert') }}",
                        type: 'post',
                        data: form.serialize(),
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        // dataType: 'json',
                        success: function(data) {
                            if (data.status == 'success') {
                                $.notify(data.message, data.status);

                                $('#splTrack-modal').modal('hide');
                                // toastr()->success('Sample  Updated Successfully!!');
                                // return back();
                                location.reload();
                            } else {
                                $.notify(data.message, data.status);
                            }

                            // $('#washTypeModalBody').html(data);
                        },
                        error: function(error) {
                            // alert('failed...');
                            console.log(error)
                        }
                    });

                }
            });


            //// sample tracking end ///
            $(document).ready(function() {
                $('#dataTables').DataTable({
                    // processing: true,
                    // serverSide: true,
                    order: [],
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    // processing: true,
                    responsive: false,
                    serverSide: true,
                    processing: true,
                    language: {
                        processing: '<i class="fa fa-spinner fa-spin f-60" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
                    },
                    scroller: {
                        loadingIndicator: false
                    },
                    pagingType: "full_numbers",
                    ajax: {
                        url: "{{ url('merch/sample/sample_requisition_listcollect') }}",
                    },
                    dom: 'lBfrtip',
                    buttons: [{
                            extend: 'csv',
                            className: 'btn-sm btn-success',
                            title: 'Manpower Bullantin',
                            "action": allExport,
                            exportOptions: {
                                // columns: ':visible'
                                columns: [0, 2, 3, 4, 5]
                            }
                        },
                        {
                            extend: 'excel',
                            className: 'btn-sm btn-warning',
                            title: 'Manpower Bullantin ',
                            "action": allExport,
                            exportOptions: {
                                // columns: ':visible'
                                columns: [0, 2, 3, 4, 5]
                            }
                        },
                        {
                            extend: 'pdf',
                            className: 'btn-sm btn-primary',
                            title: 'Manpower Bullantin',
                            "action": allExport,
                            exportOptions: {
                                // columns: ':visible'
                                columns: [0, 2, 3, 4, 5]
                            }
                        },
                        {
                            extend: 'print',
                            className: 'btn-sm btn-default',
                            title: 'Manpower Bullantin',
                            "action": allExport,
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5]
                            }
                        }
                    ],
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex'
                        },
                        {
                            data: 'buyer',
                            name: 'buyer'
                        },
                        {
                            data: 'style',
                            name: 'style',
                            orderable: false
                        },
                        {
                            data: 'product',
                            name: 'product'
                        },
                        {
                            data: 'garment_description',
                            name: 'garment_description'
                        },
                        {
                            data: 'color',
                            name: 'color'
                        },
                        {
                            data: 'sample_name',
                            name: 'sample_name'
                        },
                        {
                            data: 'quantity',
                            name: 'quantity'
                        },
                        {
                            data: 'requisition_date',
                            name: 'requisition_date'
                        },
                        {
                            data: 'sample_delevary_date',
                            name: 'sample_delevary_date'
                        },
                        {
                            data: 'test_send_date',
                            name: 'test_send_date'
                        },
                        {
                            data: 'test_status',
                            name: 'test_status'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }

                    ]
                });

            });

            function commentRender(id, sample_id) {
                var html = '';
                if ($('#' + id).val() == 0) {
                    html += '<div class="row">';
                    html += '<div class="has-float-label w-100">';
                    html += '<textarea class="form-control" id="comment-' + sample_id + '" name="comment[' + sample_id +
                        ']" rows="2"></textarea>';
                    html += '<label for="comment">Comment</label>';
                    html += '</div>';
                    html += '</div>';
                }
                $($('#' + id).closest('.type').children('.comment')).html(html);
                $('#comment-' + sample_id).focus();
            }
        </script>
    @endpush
@endsection
