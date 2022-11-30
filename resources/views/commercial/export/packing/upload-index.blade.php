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
                                                    
                                                    {{ Form::select('po_id', [Request::get('po_id') => Request::get('po_id')], Request::get('po_id'), ['placeholder'=>'PO number', 'id'=>'po_id', 'class'=> 'po-no no-select ', 'required'=>'required']) }}
                                                    <label  for="po_id"> PO Number </label>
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
                    @if(!in_array($po->mr_buyer_b_id, $existBuyer))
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
                                        <input type="hidden" name="po_id" id="po_id" value="{{ $po->po_id }}">
                                        <input type="hidden" name="b_id" id="b_id" value="{{ $po->mr_buyer_b_id }}">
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
                        
                    </div>
                </div>
            @endif
        </div><!-- /.page-content -->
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
                    // if(response.type === 'success' || (response.stage !== undefined && response.stage === 1)){
                    //     $.notify('Successfully PO Upload', 'success');
                    //     location.reload();
                    // }else{
                    //     $("#alert-message").html(response.message);
                    //     $("#alert-section").show();
                    // }
                    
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
    </script>
@endpush
@endsection

