@extends('production.layout')
@section('title', 'Packing Entry')
@section('main-content')
@push('css')
    <style>
        .select2 {
            width: 100% !important;
        }
        .size-qty{
            position: relative;
        }
        .preview-po{
            width: 14%;
            margin: 0 auto;
        }
        .preview-small {
            width: 20% !important;
        }

        .dropdown-menu{
            min-width: 60px !important;
        }

        .dropdown-toggle::after {
            display: none;
            content: "none";
        }

        .dropdown-menu.show {
            margin-left: -25px;
        }
        .file-zone {
            padding: 6px 10px;
        }
        .order-info{
            position: absolute; top: 10px;
        }
        /*.upload-sec-section{
            position: absolute;
            top: 10px;
            width: 100%;
        }*/
        #po-list-section{
            height: 500px;
            overflow: auto;
        }
        
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Packing</a>
                </li>
                <li>
                    <a href="#">PO</a>
                </li>
                <li class="active">Create</li>
                <li class="top-nav-btn">
                    {{-- <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/po') }}"><i class="las la-list"></i> PO List</a> &nbsp;
                    <a class="btn btn-sm btn-success text-white" href="{{ url('merch/orders') }}"><i class="las la-list"></i> Order List</a> --}}
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-success">
                <div class="panel-body pb-2 rule-section">
                    <div class="row">
                        <div class="offset-sm-2 col-sm-8">
                            <form role="form" method="get" action="{{ url('production/packing/po-wise-packing')}}" class="packingReport" id="packingReportEmp">
                                <div class="panel" style="margin-bottom: 0;">

                                    <div class="panel-body" style="padding-bottom: 5px;">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="form-group has-float-label has-required select-search-group">

                                                    {{ Form::select('po_no', [Request::get('po_no') => Request::get('po_no')], Request::get('po_no'), ['placeholder'=>'PO number', 'id'=>'po_no', 'class'=> 'group-po-no no-select ', 'required'=>'required']) }}
                                                    <label  for="po_no"> PO Number </label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-search"></i> Search</button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                </div>
            </div>
            @php
                $existBuyer = [51];
            @endphp
            @if(isset($po) && $po != null)
                <div class="iq-accordion career-style mat-style  ">
                    @if(in_array($order->mr_buyer_b_id, $existBuyer))
                    <div class="iq-card iq-accordion-block accordion-active">
                       <div class="active-mat clearfix">
                          <div class="container-fluid">
                             <div class="row">
                                <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Packing File Upload </span> </a></div>
                             </div>
                          </div>
                       </div>
                       <div class="accordion-details">
                            <hr>
                            <div class="row">
                                <div class="offset-sm-3 col-sm-6">
                                    
                                    <form class="" id="pdfProcess" method="post" enctype="multipart/form-data"> 
                                        {{ csrf_field() }} 
                                        <input type="hidden" name="po_no" id="po_no" value="{{ $po_no }}">
                                        <input type="hidden" name="order_id" id="order_id" value="{{ $order_id }}">
                                        <input type="hidden" name="b_id" id="b_id" value="{{ $order->mr_buyer_b_id }}">
                                        <div class="process w-100 mt-3" id="process-file">
                                            <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                            
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group has-required file-zone">
                                                        <label for="file"> Packing File Upload </label> 
                                                        <input type="file" name="size_color_file" id="file" class="">
                                                    </div>
                                                    <button type="submit" class=" btn btn-outline-primary btn-sm "><i class="las la-recycle"></i> Process </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                       </div>
                    </div>
                    @endif
                </div>
                <div class="iq-card">
                    <div class="iq-card-header mb-0">
                        <div class="row">
                            <div class="col">
                                <h4 class="iq-header-title">List of Packing </h4>
                            </div>
                            
                        </div>
                    </div>
                    <div class="iq-card-body p-0">
                        <table class="table table-striped table-bordered table-head">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>PO</th>
                                    <th>Color</th>
                                    <th>Headline</th>
                                    <th>Description</th>
                                    <th>Total Qty</th>
                                    <th>Gross Weight</th>
                                    <th>Net Weight</th>
                                    <th>CBM</th>
                                    <th>Files</th>
                                    <th>
                                        <p class="text-center">Action</p>
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $i = 0; @endphp
                                @if(count($getPacking) > 0)
                                @foreach($getPacking as $po)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $po->po_no }}</td>
                                        <td>{{ $getColor[$po->clr_id]->clr_name??'' }}</td>
                                        <td>{{ $po->headline }}</td>
                                        <td>{{ $po->description }}</td>
                                        <td>
                                            <a class="po-qty-raw" data-id="{{ $po->id }}" data-po-qty="{{ $po->total_qty }}" data-toggle="tooltip" data-placement="top" title="Size Breakdown Qty">{{ $po->total_qty }}</a>
                                        </td>
                                        <td>{{ $po->gross_weight }}</td>
                                        <td>{{ $po->net_weight }}</td>
                                        <td>{{ $po->cbm }}</td>
                                        <td>
                                            @if($po->file_url != null)
                                            <a href='{{ url($po->file_url) }}' target="_blank"data-toggle="tooltip" data-placement="top" title="" class="btn btn-outline-primary btn-sm capitalize"><i class="fa fa-file-pdf-o"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Delete PO"onclick="event.preventDefault();
                                               if(confirm('Are you really want to delete?')){
                                               document.getElementById('form-delete-{{$po->id}}')
                                               .submit()
                                               }"><i class="fa fa-trash" ></i></a>
                                            <form style="display:none" id="{{'form-delete-'.$po->id}}" method="post" action='{{ url("production/packing/auto-packing-delete/$po->id") }}'>
                                                @csrf
                                            </form>
                                            
                                        </td>
                                    </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="11" class="text-center">No Data Found!</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div><!-- /.page-content -->
    </div>
</div>
{{-- modal --}}
<div class="modal fade apps-modal" id="po-qty-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:300px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">PO Size color breakdown <b id="po-total-qty"></b></h4>
                <h5 class="text-center">PO No: <b id="size-po-no"></b></h5>
                <h5 class="text-center">Total Qty: <b id="size-po-total-qty"></b></h5>
            </div>
            <div id="po-qty-size-details" class="pb-1" style="overflow:auto"></div>
        </div>
    </div>
</div>
@push('js')

    @if(session()->has('message'))
        <script type="text/javascript">
            toastr.info({{session()->get('message')}});
        </script>
    @endif
    <script>
        $('#pdfProcess').submit(function(e) {
            e.preventDefault();
            $("#alert-section").hide();
            let formData = new FormData(this);
            $(".app-loader").show();
            $.ajax({
                type:'POST',
                url: "{{ url('/production/packing/file-process-text') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {
                    console.log(response)
                    $(".app-loader").hide();
                    if(response.type === 'success'){
                        $.notify('Successfully PO Upload', 'success');
                        location.reload();
                    }else{
                        $("#alert-message").html(response.message);
                        $("#alert-section").show();
                    }
                    
                },
                error: function (jqXHR, exception) {
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = 'Not connect.\n Verify Network.';
                    } else if (jqXHR.status == 404) {
                        msg = 'Requested page not found. [404]';
                    } else if (jqXHR.status == 500) {
                        msg = 'Internal Server Error [500].';
                    } else if (exception === 'parsererror') {
                        msg = 'Requested JSON parse failed.';
                    } else if (exception === 'timeout') {
                        msg = 'Time out error.';
                    } else if (exception === 'abort') {
                        msg = 'Ajax request aborted.';
                    } else {
                        msg = 'Uncaught Error.\n' + jqXHR.responseText;
                    }
                    $(".app-loader").hide();
                    $("#alert-message").html(msg);
                    $("#alert-section").show();
                }
           });
        });

        $(document).on('click','.po-qty-raw', function(){
            $('#po-qty-details').modal('show');
            $("#po-qty-size-details").html('<div class="animationLoading1 p-4"><div id="container-loader"><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div></div>');
            var id = $(this).data('id');
            var poQty = $(this).data('po-qty');
            $("#size-po-no").html(id);
            $("#size-po-total-qty").html(poQty);
            $.ajax({
                type: "GET",
                url: "{{ url('/production/packing/single-po-size-breakdown') }}",
                data:{
                    id: id
                },
                success: function(response)
                {
                    // console.log(response);
                    if(response !== 'error'){
                        $('#po-qty-size-details').html(response);
                    }else{
                        $('#po-qty-size-details').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
                    }
                },
                error: function (reject) {
                    console.log(reject);
                }
            });
        });
    </script>
@endpush
@endsection

