@extends('merch.layout')
@section('title', 'Sample List')
@section('main-content')
    @push('css')
        <style type="text/css">
            .dataTables tr td:nth-child(2) {
                display: block;
                width: 75px !important;
            }

            .dataTables tr th:nth-child(3) input {
                width: 80px !important;
            }

            .dataTables tr th:nth-child(6) input {
                width: 70px !important;
            }

            .dataTables tr th:nth-child(7) input {
                width: 80px !important;
            }

            .dataTables tr th:nth-child(8) select {
                width: 80px !important;
            }

            .dataTables tr th:nth-child(9) select {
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
                <div class="panel ">
                    <div class="panel-heading">
                        <h6>Sample Requisition List</h6>
                    </div>


                    <div class="col-12 worker-list pb-3 pt-3">
                        <table id="dataTables" class="dataTables table table-striped table-bordered"
                            style="overflow-x: auto;width: 100%;" border="1">
                            <thead>
                                <tr>
                                    <th>Sample</th>
                                    <th>Buyer</th>
                                    <th>Product</th>
                                    <th>Description</th>
                                    <th>Color</th>
                                    <th>Quantity</th>
                                    <th>Requisition Date</th>
                                    <th>Sample Delevery Date</th>
                                    <th>Style</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                        </table>
                    </div>
                </div>

                <div class="modal fade" id="splTrack-modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                    <div class="modal-dialog modal-lg" role="document" style="margin: auto;width: auto;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Sample Tracking</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="sampleModal">
                                <div class="modal-body" style="padding:0 15px">
                                    <div id="splTrackModalBody" style="padding: 20px;">
                                        <div id="sampleTypes"></div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm">Done</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="track-modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                    <div class="modal-dialog modal-lg" role="document" style="margin: auto;width: auto;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Tracking History</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="padding:0 15px">
                                <div id="trackModalBody" style="padding: 20px;">
                                    <div id="trackingHistory"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="splReqHistory-modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                    <div class="modal-dialog modal-lg" role="document" style="margin: auto;width: auto;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">History</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="overflow: auto;padding:15px">
                                <div id="splReqHistoryModalBody" >

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.page-content -->
        </div>
    </div>
    @push('js')
        <script type="text/javascript">
            $(document).on('click', '.spl_req_history', function() {

                var splid = $(this).data('splid');
                $('#splReqHistory-modal').modal('show');
                $.ajax({
                    url: "{{ url('merch/sample/getSplReqHistory') }}",
                    type: 'get',
                    data: {
                        'splid': splid
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $('#splReqHistoryModalBody').html(data);
                    },
                    error: function(error) {
                        console.log(error)
                    }
                });

            })

            $(document).on('click', '.splTrack', function() {
                $('#splTrack-modal').modal('show');
                var splid = $(this).data('spltrackingid');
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
                            if (data.tracking_complete == true) {
                                location.reload();
                            }
                        } else {
                            $.notify(data.message, data.status);
                        }
                    },
                    error: function(error) {
                        console.log(error)
                    }
                });
            });

            $(document).on('click', '.tracking_status', function() {
                $('#track-modal').modal('show');
                var spl_req_id = $(this).data('spltrackingid');
                $.ajax({
                    url: "{{ url('merch/sample/getSampleTrackingHistory') }}",
                    type: 'get',
                    data: {
                        'splid': spl_req_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $('#trackingHistory').html(data);
                    },
                    error: function(error) {
                        console.log(error)
                    }
                });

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
                                columns: [0, 1, 2, 3, 4, 5,6,7,8]
                            }
                        },
                        {
                            extend: 'excel',
                            className: 'btn-sm btn-warning',
                            title: 'Manpower Bullantin ',
                            "action": allExport,
                            exportOptions: {
                                // columns: ':visible'
                                columns: [0, 1, 2, 3, 4, 5,6,7,8]
                            }
                        },
                        {
                            extend: 'pdf',
                            className: 'btn-sm btn-primary',
                            title: 'Manpower Bullantin',
                            "action": allExport,
                            exportOptions: {
                                // columns: ':visible'
                                columns: [0, 1, 2, 3, 4, 5,6,7,8]
                            }
                        },
                        {
                            extend: 'print',
                            className: 'btn-sm btn-default',
                            title: 'Manpower Bullantin',
                            "action": allExport,
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5,6,7,8]
                            }
                        }
                    ],
                    columns: [{
                            data: 'smp_id',
                            name: 'smp_id'
                        },
                        {
                            data: 'buyer',
                            name: 'buyer'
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
                            data: 'style',
                            name: 'style',
                            orderable: false
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }

                    ],
                    createdRow: (row, data, dataIndex, cells) => {
                        $(cells[8]).addClass(data.status_color);
                        $(cells[8]).addClass('text-center');
                    },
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

            function devCommentRender(name,id) {
                var html = '';
                if ($('#' + id).val() == 0) {
                    html += '<div class="row">';
                    html += '<div class="has-float-label w-100">';
                    html += '<textarea class="form-control" id="' + name + '" name="' + name +
                        '" rows="2"></textarea>';
                    html += '<label for="comment">Comment</label>';
                    html += '</div>';
                    html += '</div>';
                }

                $('.'+name).html(html);
                $('#' + name).focus();
            }
        </script>
    @endpush
@endsection
