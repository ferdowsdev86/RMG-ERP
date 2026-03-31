@extends('merch.layout')
@section('title', 'Sales Contract Amend')
@push('css')
<style>
    input[type=text], input[type=number] {
    padding: 4px !important;
}


.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit; /* [1] */
  z-index: 1055; /* [2] */
}

.modal-footer{
  position: sticky;
  bottom: 0;
  background-color: inherit; /* [1] */
  z-index: 1055; /* [2] */
}
.fif-width{
        width: 15%;
        margin-right: 5px;
    }

  .table-scroll {
  position: relative;
  width:100%;
  z-index: 1;
  margin: auto;
  overflow: auto;
  height: 380px;
}
.table-scroll table {
  width: 100%;
  min-width: 1280px;
  margin: auto;
  border-collapse: separate;
  border-spacing: 0;
}

.table-scroll thead th {
  background-color: #fff; /* [1] */


  position: -webkit-sticky;
  position: sticky;
  top: 0;
  z-index: 4;
}
/* safari and ios need the tfoot itself to be position:sticky also */
.table-scroll tfoot,
.table-scroll tfoot th,
.table-scroll tfoot td {
  position: -webkit-sticky;
  position: sticky;
  bottom: 0;
  background-color: #fff; /* [1] */
  z-index: 1055;
}

</style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>

                <li class="active">Sales Contract Amend</li>
                <li class="top-nav-btn">
                  {{-- <a class="btn btn-sm btn-danger mr-3" data-toggle="tooltip" data-placement="top" title="Click To Download Active Amendment PDF Report" onClick="download_report()"><i class="las la-file-pdf"></i></a> --}}
                  @if($last_amend_lock_status == 0 || $last_amend_lock_status == 2 || $last_amend_lock_status == 3)
                  <a class="btn btn-sm btn-warning mr-3" data-toggle="tooltip" data-placement="top" title="Send last amendment to commercial"  onClick="sendToCommercial()"><i class="fa fa-paper-plane"></i></a>
                  @endif
                  {{-- @if ($sales->id == 486 || $sales->mr_buyer_b_id == 197)
                  <a class="btn btn-outline-primary" onClick="downloadCentric()"> <i class="fa fa-file-pdf-o"></i> Download C</a>
                  @else --}}
                  <a class="btn btn-outline-primary" onClick="pdfDownload()"> <i class="fa fa-file-pdf-o"></i> Download</a>
                  <!-- @if ($last_amend_lock_status == 1)
                    @if($sales->mr_buyer->b_name == 'H&M' && $sales->last_amend_no != 0)
                    <a class="btn btn-sm btn-success mr-3" data-toggle="tooltip" data-placement="top" title="Click To Download Amendment PDF" target="_blank" href="{{ url('merch/sales_contract/report_amend_pdf_download',$sales->id) }}"><i class="las la-file-medical"></i></a>
                    @endif
                    @if($sales->mr_buyer_b_id == 44 || $sales->mr_buyer_b_id == 170)
                    <a class="btn btn-sm btn-success mr-3" data-toggle="tooltip" data-placement="top" title="Download GSL Contract Report" target="_blank" href="{{ url('/merch/sales_contract/report_pdf_download/'.$sales->id.'?type=comm_sales_contract') }}"><i class="las la-file-medical"></i></a>
                    @endif
                    @if(($sales->mr_buyer_b_id == 68 || $sales->mb_buyer_b_id == 197) && $sales->lsa_status == 1)
                    <a class="btn btn-sm btn-success mr-3" data-toggle="tooltip" data-placement="top" title="Download LSA Contract Report" target="_blank" href="{{ url('/merch/sales_contract/report_pdf_download/'.$sales->id.'?type=lsa_sales_contract') }}"><i class="las la-file-medical"></i></a>
                    @endif

                    <a class="btn btn-sm btn-danger mr-3" data-toggle="tooltip" data-placement="top" title="Download Merch Contract Report" target="_blank" href="{{ url('merch/sales_contract/report_pdf_download',$sales->id) }}"><i class="las la-file-pdf"></i></a>
                  @endif -->
                  {{-- @endif --}}

                  <a class="btn btn-sm btn-primary" href="{{ url('merch/sales_contract/sales_contract_list') }}"><i class="las la-list"></i></a>
              </li>
            </ul><!-- /.breadcrumb -->
        </div>

          <div class="panel">
            <?php $url = explode('/',Request::url()); ?>
            {{-- <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i> Sales Contract Update  </small></h1>
            </div> --}}



            <div class="panel-body">

              @include('inc/message')
                <form class="form-horizontal" role="form" method="post" action=" {{ url('merch/sales_contract/amendment') }}" enctype="multipart/form-data">
                  @csrf
                    <div class="row">


                                  <div class="col-md-4 ">

                                      <div class="form-group has-float-label select-search-group has-required">
                                            <select name="buyer" id="buyer" class="form-control col-xs-10" disabled>
                                                <option value="" selected>Select Buyer</option>
                                                @foreach($buyer as $key => $value)
                                                    <option value="{{ $key }}" {{ $key == $sales->mr_buyer_b_id ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="product" >Buyer </label>
                                            <input type="hidden" name="buyer" value="{{$sales->mr_buyer_b_id}}">
                                      </div>

                                      <div class="form-group has-float-label select-search-group has-required">
                                            <select name="unit" id="unit" class="form-control col-xs-10" data-validation="required" disabled>
												<option value="" selected>Select</option>
												@foreach($unit as $key => $value)
													<option value="{{ $key }}" {{ $key == $sales->hr_unit_id ? 'selected' : '' }}>
														{{ $value }}
													</option>
												@endforeach
											</select>
                                            <label for="unit" >Unit: </label>
                                      </div>
                                      <div class="form-group has-float-label select-search-group has-required">
											<label class="col-sm-6 control-label no-padding-right" for="contract_no" >Contract Source:<span style="color: red">&#42;</span></label>

											<select name="contract_no" id="c_number_by" class="form-control col-xs-10" data-validation="required" disabled>
												<option value="" selected>Select</option>
												<option value="In House" {{ $sales->contract_no_by == 'In House' ? 'selected' : '' }}>In House</option>
												<option value="Buyer" {{ $sales->contract_no_by == 'Buyer' ? 'selected' : '' }}>Buyer</option>
											</select>
											<label for="contract_no" >Contract Source: </label>

                                      </div>
                                      @if(($sales->mr_buyer_b_id == 68 || $sales->mr_buyer_b_id == 197) && in_array($sales->lsa_status, [1,2]))
                                      <div class="form-group has-float-label">
                                        @php
                                          $groupType = $sales->lsa_status == 1?'LSA':'Non LSA';
                                        @endphp
                                        <!-- <input type="hidden" name="lsa_status" id="contract_lsa_status" value="{{ $sales->lsa_status }}"> -->
                                        <input type="hidden" name="lsa_status" id="contract_lsa_status" value="">
                                        <input type="text" id="group_type" class=" form-control" value="{{$groupType}}" readonly />
                                        <label for="group_type" > LSA Status </label>
                                      </div>
                                      @else
                                      <input type="hidden" name="lsa_status" id="contract_lsa_status" value="">
                                      @endif

                                      <div class="row" id="lev_info"></div>

                                      <div class="form-group">
                                        <input type="hidden" name="con_id" value="{{$sales->id}}">
                                          @if ($last_amend_lock_status != 4)
                                          <button type="button" class="btn btn-primary btn-sm" id="add_order_button" data-toggle="modal" data-target="#right_modal_lg-group" style="width:49%;border-radius: 5px;">Add Order</button>
                                          <button type="submit" class="btn btn-sm btn-success"  style="width:49%;border-radius: 5px;">Submit</button>
                                          @else
                                          <h4 class="center" style="padding: 4px;color:red; border:1px solid red; border-radius:5px;">Approval Pending</h4>
                                          @endif
                                      </div>

                                  </div>
                                  <div class="col-md-4">

                                      <div class="form-group has-float-label has-required">
                                        @php
                                          if(($sales->mr_buyer_b_id == 68 || $sales->mr_buyer_b_id == 197) && in_array($sales->lsa_status, [1,2])){
                                            $contractNo = $sales->ref_contract_no !=null?$sales->ref_contract_no:$sales->lc_contract_no;
                                          }else{
                                            $contractNo = $sales->lc_contract_no;
                                          }
                                        @endphp
                                          <input type="text" name="exlc_contract_no"  value="{{$contractNo}}" placeholder="Enter" id="exlc_contract_no" class=" form-control" readonly="readonly" data-validation ="required">
                                          <label for="exlc_contract_no" > Export LC / Contract No. </label>
                                      </div>

                                      <div class="form-group has-float-label has-required">
                                            <input type="text" name="total_contract_qty" id="total_contract_qty" placeholder="Enter" class=" form-control"  data-validation ="required" value="{{$total_qty}}"  readonly />
                                            <label for="total_contract_qty" > Contract Qty: </label>
                                      </div>
                                      <div class="form-group has-float-label has-required">
                                            <input type="text" name="total_contract_value" id="total_contract_value"  placeholder="Enter" class="contract_value form-control" value="{{$total_value}}"  data-validation ="required" readonly/>
                                            <label for="total_contract_value" > Contract Value: </label>
                                      </div>

                                      {{-- <div class="form-group has-float-label has-required">
                                          <input type="text" name="elc_date" id="elc_date" placeholder="Enter" class=" form-control" value="{{date('d-m-Y',strtotime($sales->contract_issue_date))}}" readonly=/>
                                          <label for="elc_date" > Contract Issue Date: </label>
                                      </div> --}}



                                    <div class="form-group has-float-label has-required">
                                          <input type="date" name="close_date"  value="{{$sales->close_date}}" placeholder="yyyy-mm-dd" id="close_date_id" class=" form-control datepicker" required/>
                                          <label for="close_date_id" > Contract Expiry Date: </label>
                                    </div>

                                      <div class="form-group has-float-label has-required">
                                          <input type="date" name="elc_amend_date" id="elc_amend_date" placeholder="Enter" class=" form-control" value="{{date('d-m-Y')}}" />
                                          <label for="elc_amend_date" > Contract Amend Date: </label>
                                      </div>

                                  </div>
                                  <div class="col-md-4 ">

                                    <div class="form-group has-float-label has-required">
                                    <input type="date" name="lsd"  value="{{$sales->lsd}}" placeholder="yyyy-mm-dd" id="last_shipment_date_id" class=" form-control datepicker" required/>
                                    <label for="last_shipment_date_id" > Last Shipment Date: </label>
                                </div>

                                    <div class="row">
                                      <div class="col">
                                        <div class="form-group ">
                                          <?php  $lc=$sales->lc_contract_type;?>
                                            <label class="form-check-label col-sm-6 control-label no-padding-right pl-0" for="cmpc" >Export Type: </label>

                                            <div class="col-sm-6">
                                              <input type="radio" class="form-check-input" id="lctype" name="lctype" value="ELC" <?php if($lc=='ELC'){ echo "checked=checked";}?> > ELC <br/>
                                              <input type="radio" class="form-check-input" id="lctype" name="lctype" value="Contract" <?php if($lc=='Contract'){ echo "checked=checked";}?> > Contract <br/>
                                              <input type="radio" class="form-check-input" id="lctype" name="lctype" value="FOC" <?php if($lc=='FOC'){ echo "checked=checked";}?> > FOC
                                          </div>
                                        </div>
                                      </div>
                                      <div class="col">
                                        <div class="form-group ">

                                          <label class="form-check-label col-sm-6 control-label no-padding-right pl-0" for="is_amend" >Amendment: </label>

                                          <div class="col-sm-6">
                                            <input type="checkbox" name="is_amend" class="form-check-input is_amend" value="1" id="is_amend">
                                            <input type="hidden" name="amendment_id" value="0" id="amendment_id" >
                                            <input type="hidden" name="sales_contract_id" value="{{$contract_id}}" id="sales_contract_id" >
                                            <input type="hidden" name="last_amend_lock_status" value="{{$last_amend_lock_status}}" id="last_amend_lock_status" >

                                        </div>
                                      </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col">
                                        <div class="form-group file-zone ">

                                          <label> Sales Contract Upload </label>
                                          <input type="file" name="upload_sales_contract[]" multiple="multiple" id="upload_sales_contract" data-validation="mime size"
                                              data-validation-allowing="docx, doc, pdf, jpg, png, jpeg"
                                              data-validation-max-size="1M"
                                              data-validation-error-msg-size="You can not upload file larger than 1MB"
                                              data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
                                          <span id="upload_error" class="red"
                                              style="display: none; font-size: 14px;">You
                                              can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
                                              <1 MB).</span>

                                      </div>
                                      </div>
                                    </div>

                                    <div class="row">
                                      <div class="col">

                                        <table class="table table-borderless">
                                          <tbody>
                                            <tr>
                                              @foreach ($fileName as $key => $fName)
                                              @php
                                                $ext = $fName['extension'];
                                                switch ($ext) {
                                                  case 'pdf':
                                                  $fileClass = 'fa fa-file-pdf-o text-danger fa-2x';
                                                    break;
                                                    case 'xlsx':
                                                  $fileClass =  'fa fa-file-excel-o text-success fa-2x';
                                                    break;
                                                    case 'csv':
                                                  $fileClass =  'fa fa-file-excel-o text-success fa-2x';
                                                    break;

                                                  default:
                                                  $fileClass =  'fa fa-file-image-o fa-2x';
                                                  }
                                              @endphp

                                              <td class="">
                                                <a href="{{ asset($fName['url']) }}" target="blank" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{{$fName['name']}}">
                                                  <i class="{{$fileClass}}"></i>
                                                </a>
                                                <a style="vertical-align:17px !important; border:1px solid red; border-radius:25px !important; background: red !important; color:#fff !important" type="button" onclick="deleteFile({{$fName['id']}})"  class="fa fa-times">
                                                </a>
                                              </td>

                                              @endforeach
                                            </tr>

                                          </tbody>
                                        </table>

                                      </div>
                                    </div>

                                  </div>
                          </div>
                          {{-- <div class="row">
                            <div class="col-12">
                               <div id="table_foot"></div>
                            </div>
                            <div class="col-md-12 form-horizontal table-responsive">
                              <div class="table table-bordered">
                                <div id="table_head" ></div>
                                <div id="order_list_des"></div>
                              </div>
                            </div>
                          </div> --}}

                          <div class="row">
                            <div class="col-md-12 table-responsive"  style="margin-top: 20px;">
                              <table  class="table  table-bordered" >
                                <tfoot id="table_foot">

                                </tfoot>


                              </table>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12 table-responsive"  >
                              <table  class="table  table-bordered" >

                                <thead id="table_head">

                                </thead>

                                <tbody id="order_list_des">
                                </tbody>

                              </table>
                            </div>
                          </div>
                          <br>
                          @php
                            $amendValue = array_values($amend->toArray());
                            // dd($amendValue );
                          @endphp
                          <div class="row">
                            <div class="col-md-12 form-horizontal">

                              <div class="p-3">
                                <div class="ul-list">
                                  <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                    @foreach ($amendValue as $key => $info)
                                    <li class="nav-item" >
                                      <a data-toggle="tab" data-amendment-no="{{$info['amend_no']}}" data-amend_id="{{$last_amend_id}}" data-amend_date="{{$info['elc_amend_date']}}"  class="amend-active-tav nav-link {{ $key == array_key_last($amendValue) ? 'active' : '' }}" role="tab" aria-controls="home" aria-selected="true" href="#tab_{{$info['amend_no']}}">
                                        @if ($info['lock_status'] == 1)
                                        <i data-v-9685e0de="" aria-hidden="true" class="fa fa-lock" style="font-size:16px !important; "></i>
                                        @else
                                        <i data-v-9685e0de="" aria-hidden="true" class="fa fa-unlock" style="color:green !important; font-size:16px !important;"></i>
                                        @endif
                                      Amend No: <span style="font-weight: 600">{{ $info['amend_no']}}</span>
                                      </a>
                                    </li>
                                    @endforeach

                                  </ul>

                                </div>


                                <hr>
                                @php
                                $amendDataValue = array_values($amendData->toArray());
                                @endphp
                                <div class="tabbable">

                                  <div class="tab-content no-border" >

                                    @foreach ($amendDataValue as $key1 => $order)

                                      <div id="tab_{{$order['amend_no']}}" class="tab-pane{{ $key1 == array_key_last($amendDataValue) ? ' in active' : '' }}">
                                        <div class="col-sm-12 table-responsive p-0 table-scroll" id="table-scroll">
                                          <table class="table table-bordered table-striped main-table" id="main-table">
                                            <?php
                                            $amend_qty=0; $amend_order_val=0;

                                             ?>
                                            </thead>
                                            <thead>
                                                      <tr>
                                                        <th class="text-center" width="15%">Order Number</th>
                                                        <th class="text-center" width="15%">Style</th>
                                                        @if ($sales['mr_buyer_b_id'] == 68 || $sales['mr_buyer_b_id'] == 197)
                                                        <th class="text-center" width="10%">Destination</th>
                                                        <th class="text-center" width="10%">Affiliate</th>
                                                        @endif
                                                        <th class="text-center" width="10%">FOB</th>
                                                        @if ($sales['mr_buyer_b_id'] == 68 || $sales['mr_buyer_b_id'] == 197)
                                                        <th class="text-center" width="10%">RFID</th>
                                                        <th class="text-center" width="10%">FOB with RFID</th>
                                                        @endif
                                                        <th class="text-center" width="15%">Qty</th>
                                                        <th class="text-center" width="15%">Value</th>
                                                        <th class="text-center" width="15%">Order Type</th>
                                                        <th class="text-center" width="15%">Po Status</th>
                                                      <tr>
                                                  </thead>
                                              <tbody id="">

                                                      @foreach($order['details'] as $key2 => $data)
                                                        <tr class="edit_rows" id="{{$data->mr_order_entry_order_id}}">
                                                          <td class="text-center" width="10%">{{$data->order_no??''}}</td>
                                                          <td class="text-center" width="10%">{{$data->stl_no??''}}</td>
                                                          @if ($sales['mr_buyer_b_id'] == 68 || $sales['mr_buyer_b_id'] == 197)
                                                          <td class="text-center" width="10%">{{$data->destination??''}}</td>
                                                          <td class="text-center" width="10%">{{$data->lsa_status??''}}</td>
                                                          <td class="text-center" width="10%">{{$data->order_fob??0}}</td>
                                                          <td class="text-center" width="10%">{{$data->additional_cost??0}}</td>
                                                          <td class="text-center" width="10%">{{$data->contract_fob??0}}</td>
                                                          @else
                                                          <td class="text-center" width="10%">{{$data->contract_fob??0}}</td>
                                                          @endif
                                                          <td class="text-center" width="10%">{{$data->order_qty??0}}</td>
                                                          <td class="text-center" width="10%">{{$order_value=$data->contract_fob*$data->order_qty}}</td>
                                                          <td class="text-center" width="10%">{{$data->order_type_text}}</td>
                                                          <td class="text-center" width="10%">
                                                            @if ($data->po_info == '[]')
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Not Entry"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>
                                                            @else
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Ok"><i class="las la-check-circle text-green f-25"></i></a>
                                                            @endif
                                                          </td>
                                                        </tr>

                                                        <?php
                                                        if($data->order_type != 2){
                                                          $amend_qty+=$data->order_qty;
                                                          $amend_order_val+=$order_value;
                                                        }


                                                        ?>
                                                      @endforeach
                                                  </tbody>


                                                  <tfoot>
                                                    @if ($sales['mr_buyer_b_id'] == 68 || $sales['mr_buyer_b_id'] == 197)
                                                    <th width="20%" class="text-right" colspan="2" ><b>Total Qty:</b></th>
                                                    <th class="text-left" colspan="3" >{{$amend_qty}}</th>
                                                    <th width="20%" class="text-right" colspan="2" ><b>Total Value:</b></th>
                                                    <th class="text-left" width="20%" colspan="3">
                                                      {{ $amend_order_val }}
                                                      @if(($sales->mr_buyer_b_id == 68 || $sales->mr_buyer_b_id == 197) && $sales->lsa_status == 1)
                                                      / For LSA Value: {{ $sales->lsa_value }}
                                                      @endif
                                                    </th>
                                                  @else
                                                    <th width="20%" class="text-right" colspan="3" ><b>Total Qty:</b></th>
                                                    <th class="text-left" >{{$amend_qty}}</th>
                                                    <th width="20%" class="text-right"  ><b>Total Value:</b></th>
                                                    <th class="text-left" width="20%" colspan="3">{{$amend_order_val}}</th>
                                                  @endif


                                                  </tfoot>

                                          </table>
                                        </div>
                                    </div>
                                    @endforeach<!-- /#home -->
                                  </div>
                                </div>
                              </div>

                            </div>
                          </div>
                          {{-- <div class="clearfix form-actions">
                            <div class="col-sm-offset-4 col-sm-4">
                              <input type="hidden" name="con_id" value="{{$sales->id}}">
                                <button class="btn btn-sm btn-success" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Submit
                                </button>


                            </div>
                        </div> --}}
            </form>
            </div>





          </div>
                <!-- PAGE CONTENT ENDS -->
    </div>

</div><!-- /.page-content -->


{{-- <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
    <div class="modal-dialog modal-lg right-modal-width" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <div>
                  <input id="orderSearch" type="text" class="text form-control" placeholder="Search..">

              </div>
              <div>
                <button type="button" id="modal_data" class="btn btn-primary btn-sm">Done</button>
                  <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Cancel</button>
              </div>


            </div>
            <div class="modal-body">

                <div class="modal-content-result" id="content-result"></div>



            </div>


        </div>
    </div>
</div> --}}


<div class="modal right fade" id="right_modal_lg-group" tabindex="-1" role="dialog" aria-labelledby="right_modal_lg-group">
  <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
    <div class="modal-content">
      <div class="modal-header">
        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
            <i class="las la-chevron-left"></i>
        </a>
        <h5 class="modal-title right-modal-title text-center" id="modal-title-right-group">  </h5>
        {{-- <div class="form-group has-float-label select-search-group fif-width">
          <input id="orderSearch" type="text" class="text form-control " placeholder="Search Order">
          <label for="orderSearch" >Search Order: </label>
        </div>
        &nbsp;
        <div class="form-group has-float-label select-search-group fif-width">
            <input id="styleSearch" type="text" class="text form-control " placeholder="Search Style">
            <label for="styleSearch" >Search Style: </label>
        </div>
        <div class="form-group has-float-label select-search-group fif-width">
            <input id="brandSearch" type="text" class="text form-control " placeholder="Search Brand">
            <label for="brandSearch" >Search Brand: </label>
        </div>
        <div class="form-group has-float-label select-search-group fif-width">
            <input id="seasonSearch" type="text" class="text form-control" placeholder="Search Season">
            <label for="seasonSearch" >Search Season: </label>
        </div>
        <div class="form-group has-float-label select-search-group fif-width">
            <input id="deliverySearch" type="text" class="text form-control" placeholder="Search Delivery Date">
            <label for="deliverySearch" >Search Delivery Date: </label>
        </div>
        <div class="form-group has-float-label select-search-group">
            <button type="button" class="btn btn-primary" id="searchFilter"><i class="fa fa-search"></i></button>
        </div>

        --}}

        <div class="form-group has-float-label select-search-group fif-width">
          <input id="toDeliverySearch" type="date" class="text form-control" placeholder="Search Delivery Date">
          <label for="toDeliverySearch" >To Delivery Date: </label>
      </div>
      <div class="form-group has-float-label select-search-group fif-width">
          <input id="fromDeliverySearch" type="date" class="text form-control" placeholder="From Delivery Date">
          <label for="fromDeliverySearch" >From Delivery Date: </label>
      </div>
      <div class="form-group has-float-label select-search-group fif-width">
          	<select name="brands[]" id="brands" class="form-control" multiple>
				@foreach($brand as $key => $value)
					<option value="{{ $key }}">{{ $value }}</option>
				@endforeach
			</select>
          	<label for="modal-brand" >Brand (multiple): </label>
      </div>
      <div class="form-group has-float-label select-search-group">
          <button type="button" class="btn btn-primary" id="generateFilter"><i class="fa fa-search"></i> Generate</button>
      </div>

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="modal-content-result content-result" id="body_result_section">

        </div>
      </div>
      <div class="modal-footer">
        <div class="inner_buttons">



          <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0">
           <i class="las la-check"></i> Done
          </button>
          <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade apps-modal unlock-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
  <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
          <div class="content-area p-4">
            <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)"
                accept-charset="utf-8" enctype="multipart/form-data">
                @csrf
              <div class="col-md-12 text-center">
                <h5 class="font-weight-bold">Are you sure to send last amendment to commercial?</h5>
                <input type="hidden" id="amend_id" name="amend_id">
              </div>
              <hr>
              <div class="submit-invoice invoice-save-btn text-center">
                <button type="button" onclick="$('.unlock-modal').modal('hide');" class="btn btn-outline-danger mr-3"> <i class="lar la-times-circle"></i> Cancel</button>
                <button type="button" onclick="lockAmendment()" class="btn btn-outline-success"> <i class="las la-check-circle"></i> Yes</button>
              </div>

            </form>
          </div>

      </div>
  </div>
</div>

<!-- modal -->
<div class="modal fade apps-modal" id="pdf-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:220px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">PDF Download <b id="po-total-qty"></b></h4>
                <h5 class="text-center">SC No: <b id="priority-po-no">{{ $sales->lc_contract_no }}</b></h5>
            </div>
            <div id="po-priority" class="pb-1" style="overflow:auto">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col">
                              @php
                                if($sales->mr_buyer->b_name == 'H&M' && $sales->last_amend_no != 0){
                                  $urlForm = url("merch/sales_contract/report_amend_pdf_download/$sales->id");
                                }else{
                                  $urlForm = url("merch/sales_contract/report_pdf_download/$sales->id");
                                }
                              @endphp
                                <form role="form" method="get" action="{{ $urlForm }}" target="_blank">
                                    <div class="form-group has-float-label has-required select-search-group">
                                      <select name="amend_seclected_id" id="amend_sectect_id">
                                        @php
                                          $amendDataInfo = array_values($amendData->toArray());
                                        @endphp
                                        @if (!empty($amendDataInfo))
                                          @foreach ($amendDataInfo as $key2 => $order)
                                            <option value="{{ $order['id'] }}" @if($key2 == array_key_last($amendDataInfo)) selected="selected" @endif>
                                              Amend No: {{ $order['amend_no'] }} 
                                              @if ($order['lock_status'] == 1)
                                                - Lock
                                              @else
                                                - Unlock
                                              @endif
                                            </option>
                                          @endforeach
                                        @endif
                                      </select>
                                      <label for="amend_sectect_id"> Amendment </label>
                                  </div>
                                  @if($sales->mr_buyer->b_name == 'H&M' && $sales->last_amend_no != 0)
                                  <button type="submit" data-toggle="tooltip" data-placement="top" title="Click To Download Amendment PDF" class="btn btn-sm btn-success mr-3"><i class="las la-file-medical"></i></button>
                                  @endif
                                  @if($sales->mr_buyer_b_id == 44 || $sales->mr_buyer_b_id == 170)
                                  <button name="type" value="comm_sales_contract" type="submit" data-toggle="tooltip" data-placement="top" title="Download GSL Contract Report" class="btn btn-sm btn-success mr-3"><i class="las la-file-medical"></i></button>
                                  @endif
                                  {{-- @if(($sales->mr_buyer_b_id == 68 || $sales->mr_buyer_b_id == 197) && $sales->lsa_status == 1)
                                  <button name="type" value="lsa_sales_contract" type="submit" data-toggle="tooltip" data-placement="top" title="Download APPAREL TO MBM Contract Report" class="btn btn-sm btn-success mr-3"><i class="las la-file-medical"></i>APPAREL</button>
                             
                                  @if ($sales->mr_buyer_b_id == 68)
                                    <button type="submit" data-toggle="tooltip" data-placement="top" title="Download Levi's To APPAREL Contract Report" class="btn btn-sm btn-danger mr-3"><i class="las la-file-pdf"></i> Levi's</button>
                                  @else if ($sales->mr_buyer_b_id == 197)
                                    <button type="submit" data-toggle="tooltip" data-placement="top" title="Download Levi's To APPAREL Contract Report" class="btn btn-sm btn-danger mr-3"><i class="las la-file-pdf"></i> Levi's</button>
                                  
                                  <button type="submit" data-toggle="tooltip" data-placement="top" title="Download Levi's To APPAREL Contract Report" class="btn btn-sm btn-danger mr-3"><i class="las la-file-pdf"></i> Levi's</button>
                                  
                                  @else
                                  <button type="submit" data-toggle="tooltip" data-placement="top" title="Download Merch Contract Report" class="btn btn-sm btn-danger mr-3"><i class="las la-file-pdf"></i></button>
                                  @endif --}}
                                  @if($sales->mr_buyer_b_id == 68 && $sales->lsa_status == 1)
                                      <button name="type" value="lsa_sales_contract" type="submit"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download APPAREL TO MBM Contract Report"
                                              class="btn btn-sm btn-success mr-3">
                                          <i class="las la-file-medical"></i> APPAREL
                                      </button>
                                  @endif

                                  @if($sales->mr_buyer_b_id == 197 && $sales->lsa_status == 1)
                                      <button onclick="downloadCentricLsa()" name="type" value="lsa_sales_contract" type="button"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download APPAREL TO MBM Contract Report"
                                              class="btn btn-sm btn-success mr-3">
                                          <i class="las la-file-medical"></i> APPAREL
                                      </button>
                                  @endif

                                  @if($sales->mr_buyer_b_id == 203 && $sales->lsa_status == 1)
                                      <button onclick="downloadIacLsa()" name="type" value="iac_sales_contract" type="button"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download APPAREL TO MBM Contract Report"
                                              class="btn btn-sm btn-success mr-3">
                                          <i class="las la-file-medical"></i> APPAREL
                                      </button>
                                  @endif

                                  @if($sales->mr_buyer_b_id == 214 && $sales->lsa_status == 1)
                                      <button onclick="downloadOrbLsa()" name="type" value="orb_sales_contract" type="button"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download APPAREL TO MBM Contract Report"
                                              class="btn btn-sm btn-success mr-3">
                                          <i class="las la-file-medical"></i> APPAREL
                                      </button>
                                  @endif

                                  @if($sales->mr_buyer_b_id == 215 && $sales->lsa_status == 1)
                                      <button onclick="downloadLivLsa()" name="type" value="liv_sales_contract" type="button"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download APPAREL TO MBM Contract Report"
                                              class="btn btn-sm btn-success mr-3">
                                          <i class="las la-file-medical"></i> APPAREL
                                      </button>
                                  @endif

                                  {{-- Levi's Button: Show only for b_id 68 or 197 --}}
                                  @if($sales->mr_buyer_b_id == 68)
                                      <button type="submit"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download Levi's To APPAREL Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i> Levi's
                                      </button>
                                  @elseif($sales->mr_buyer_b_id == 197)
                                      <button type="button"
                                              onClick="downloadCentric()"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download CENTRIC To APPAREL Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i> CENTRIC
                                      </button>
                                  @elseif($sales->mr_buyer_b_id == 203)
                                      <button type="button"
                                              onClick="downloadIac()"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download IAC To APPAREL Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i> IAC
                                      </button>

                                  @elseif ($sales->mr_buyer_b_id == 72)
                                    <button type="button"
                                              onClick="downloadBor()"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download Borch Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i> Borch
                                      </button>
                                  @elseif ($sales->mr_buyer_b_id == 214)
                                    <button type="button"
                                              onClick="downloadOrb()"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download Orbico Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i> ORBICO
                                      </button>
                                  @elseif ($sales->mr_buyer_b_id == 215)
                                    <button type="button"
                                              onClick="downloadLiv()"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download LIVERPOOL Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i> LIVERPOOL
                                      </button>
                                  @elseif ($sales->mr_buyer_b_id == 206)
                                    <button type="button"
                                            onClick="downloadLuckyGsl()"
                                            data-toggle="tooltip" data-placement="top"
                                            title="Download GSL Contract Report"
                                            class="btn btn-sm btn-success mr-3">
                                        <i class="las la-file-pdf"></i> GSL
                                    </button>
                                    <button type="button"
                                            onClick="downloadLucky()"
                                            data-toggle="tooltip" data-placement="top"
                                            title="Download Lucky Buyer Contract Report"
                                            class="btn btn-sm btn-danger mr-3">
                                        <i class="las la-file-pdf"></i> Lucky Buyer
                                    </button>
                                  @else
                                      <button type="submit"
                                              data-toggle="tooltip" data-placement="top"
                                              title="Download Merch Contract Report"
                                              class="btn btn-sm btn-danger mr-3">
                                          <i class="las la-file-pdf"></i>
                                      </button>
                                  @endif
                                </form>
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
var b_id = $('#buyer').val();
var sales_contract_id = $('#sales_contract_id').val();
var last_amend_lock_status = $('#last_amend_lock_status').val();

function sendToCommercial()
{

  var amendment_id = $('#pills-tab li a.active').data('amend_id');
  $('#amend_id').val(amendment_id);
  $('.unlock-modal').modal({
    keyboard: false,
        backdrop: 'static',
  });

}

function lockAmendment()
{
  if($('#amend_id').val())
  {
    $.ajax({
        url: "{{ url('merch/sales_contract/lock-last-amendment') }}/"+$('#amend_id').val(),
        type: "GET",
        success: function(response){

            if(response.type == 'success')
            {
              $('#amend_id').val('');
              $('.unlock-modal').modal('hide');
              window.location.reload();
              $.notify(response.message,response.type);

            }

        }
    });
  }
}

function deleteFile(id) {
		if (confirm("Are you sure you want to delete?")) {
			var id = id;
			$.ajax({
					url: '{{url("merch/proforma_invoice/deleteFile/")}}/'+id,
					type: 'get',
					success: function(response)
					{

						if(response.type === 'success'){
							$.notify(response.message, response.type);
							window.location.reload();
						}else{
							$.notify(response.message, response.type);
							console.log(response);
						}
					},
					error: function(reject)
					{
					console.log(reject);
					}
				});

		}
		return false;
	}

// function check_all() {
//         if($('#select_all:checked').length == 1){
//             $('.select_data').prop('checked',true);
//         }else{
//             $('.select_data').prop('checked',false);
//         }
//     }

//     function on_check_all_item_checked_check_all(){
//         var total = $('.select_data').length; //count total checkbox
//         var total_checked =  $('.select_data:checked').length;//count total checked checkbox
//         (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
//     }

function check_all() {
        var checked =$('#checkAll').prop('checked');
        console.log('hi',checked);
        if(!checked) {
            selectemp = $('#orderListTable tr.add input:checkbox:checked').length;


        } else {
            selectemp = $('#orderListTable tr.add input:checkbox:not(:checked)').length;
        }
        $('#orderListTable tr.add input:checkbox').prop('checked', checked);
    }

  $(document).ready(function(){

  // $("body").on("keyup", "#orderSearch", function(e) {
  //       if(e.keyCode == 13){
  //           var value = $(this).val().toLowerCase();
  //           $('#orderListTable tr').removeAttr('class');
  //           $("#orderListTable #order_info tr").filter(function() {
  //               $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
  //               if($(this).text().toLowerCase().indexOf(value) > -1) {
  //                   $(this).attr('class','add');
  //                   var numberOfChecked = $('#orderListTable tr.add input:checkbox:checked').length;
  //                   var numberOfCheckBox = $('#orderListTable tr.add input:checkbox').length;
  //                   if(numberOfChecked == numberOfCheckBox) {
  //                       $('#checkAll').prop('checked', true);
  //                   } else {
  //                       $('#checkAll').prop('checked', false);
  //                   }
  //               }
  //           });
  //       }
  //   });

  $(document).on('click', '#searchFilter', function(event) {
            event.preventDefault();
            var order = $.trim($('#orderSearch').val().toLowerCase());
            var style = $.trim($('#styleSearch').val().toLowerCase());
            var brand = $.trim($('#brandSearch').val().toLowerCase());
            var season = $.trim($('#seasonSearch').val().toLowerCase());
            var delivery = $.trim($('#deliverySearch').val().toLowerCase());
            var createdBy = $.trim($('#createdBySearch').val().toLowerCase());
            var orderType = $.trim($('#orderTypeSearch').val().toLowerCase());
            if(buyer == '68' || buyer == '197'){
              var lsa_status = $.trim($('#lsa_status').val().toLowerCase());
            }
            $('#orderListTable tr').removeAttr('class');
            $("#orderListTable #order_info tr").filter(function() {
                var buyer = $("#buyer").val();

                var rowOrder = $(this).find("td:eq(0)").text().toLowerCase();
                var rowStyle = $(this).find("td:eq(1)").text().toLowerCase();
                var rowBrand = $(this).find("td:eq(2)").text().toLowerCase();
                var rowSeason = $(this).find("td:eq(3)").text().toLowerCase();
                var rowDelivery = $(this).find("td:eq(5)").text().toLowerCase();
                var rowOrderType = $(this).find("td:eq(6)").text().toLowerCase();

                if(buyer == '68' || buyer == '197'){
                    var rowLsaStatus = $(this).find("td:eq(7)").text().toLowerCase();
                    var rowCreatedBy = $(this).find("td:eq(8)").text().toLowerCase();

                    if(Array.isArray(lsa_status) && lsa_status.length > 0){
                      var matches = rowOrder.indexOf(order) > -1 &&
                      rowStyle.indexOf(style) > -1 &&
                      rowBrand.indexOf(brand) > -1 &&
                      rowSeason.indexOf(season) > -1 &&
                      rowDelivery.indexOf(delivery) > -1 &&
                      rowCreatedBy.indexOf(createdBy) > -1 &&
                      rowOrderType.indexOf(orderType) > -1 &&
                      $.trim(rowLsaStatus) == $.trim(lsa_status);
                    }else{
                      var matches = rowOrder.indexOf(order) > -1 &&
                      rowStyle.indexOf(style) > -1 &&
                      rowBrand.indexOf(brand) > -1 &&
                      rowSeason.indexOf(season) > -1 &&
                      rowDelivery.indexOf(delivery) > -1 &&
                      rowCreatedBy.indexOf(createdBy) > -1 &&
                      rowOrderType.indexOf(orderType) > -1;
                    }

                }else{
                    var rowCreatedBy = $(this).find("td:eq(7)").text().toLowerCase();
                    var matches = rowOrder.indexOf(order) > -1 &&
                        rowStyle.indexOf(style) > -1 &&
                        rowBrand.indexOf(brand) > -1 &&
                        rowSeason.indexOf(season) > -1 &&
                        rowDelivery.indexOf(delivery) > -1 &&
                        rowCreatedBy.indexOf(createdBy) > -1 &&
                        rowOrderType.indexOf(orderType) > -1;
                }

                $(this).toggle(matches);

                if (matches) {
                    $(this).attr('class', 'add');
                    var numberOfChecked = $('#orderListTable tr.add input:checkbox:checked').length;
                    var numberOfCheckBox = $('#orderListTable tr.add input:checkbox').length;
                    $('#checkAll').prop('checked', numberOfChecked == numberOfCheckBox);
                }
            });
        });

    // console.log($('#pills-tab li.active').data('amend_id'));

    var amendment_id = $('#pills-tab li a.active').data('amend_id');
    var amendment_date = $('#pills-tab li a.active').data('amend_date');
    console.log(amendment_id,amendment_date);
    $("#amendment_id").val(amendment_id);
    $("#elc_amend_date").val(amendment_date);


    $(".amend-active-tav").on("click", function(e){
      amendment_id = $(this).data('amend_id');
      amendment_date = $(this).data('amend_date');
      $("#amendment_id").val(amendment_id);
      $("#elc_amend_date").val(amendment_date);
      // console.log(amendment_date,amendment_id,'hi');
    });

    $(':radio:not(:checked)').attr('disabled', true);

    var is_amend = 0;
    $("#is_amend").on("click", function(e){
        if($('#is_amend').prop('checked')) {
          console.log($('#is_amend').prop('checked'));
          is_amend = 1;
          let currentDate = new Date().toISOString().slice(0, 10);
          $("#elc_amend_date").val(currentDate);
          if(b_id == 68 || b_id == 197){
            lev_info='<div class="col">\
                                        <div class="form-group has-float-label">\
                                            <input type="text" name="common_destination"  value="" placeholder="Enter Destination" id="common_destination" class="col-xs-12 form-control" autocomplete="off"/>\
                                            <label for="common_destination" > Destination: </label>\
                                        </div>\
                                    </div>\
                                    <div class="col">\
                                        <div class="form-group has-float-label">\
                                            <input type="number" step="any" name="common_additional_cost"  value="" placeholder="Enter Common Cost" id="common_additional_cost" class="col-xs-12 form-control" autocomplete="off"/>\
                                            <label for="common_additional_cost" > Additional Cost: </label>\
                                        </div>\
                                    </div>';

            $("#lev_info").html(lev_info);
          }

      } else {
        $("#lev_info").html('');
        is_amend = 0;
        $("#elc_amend_date").val(amendment_date);
        console.log($('#is_amend').prop('checked'))
      }
    });

    var base_url = $("#base_url").val();

    var order_num=0;

    function makeReadOnly(){
      var selected_option= $("#c_number_by option:selected").text();
      if(selected_option == "In House"){
        $("#contract_value").prop("readonly", "readonly");
      }
      else{
        var value= parseFloat($("#contract_value").val());
        var five_percent= parseFloat((value*5)/100);
        var suggestion_string= "+ 5% ="+(parseFloat(value+five_percent).toFixed(2))+"; - 5% ="+(parseFloat(value-five_percent).toFixed(2));
        $("#contract_value_suggestion").text(suggestion_string);
      }
      var count=0;
      $("#order_list_des").find('.edit_rows').each(function(){
        count++;
      });
      order_num=count;
    }
    //make readonly or show suggestion on load
    makeReadOnly();

     /*
      * Restrict modal open if Contract Source is not selected
      * -----------------------
      */
    $("#add_order_button").on("click", function(e){

        var selected_option= $("#c_number_by option:selected").text();
        var unit  = $("#unit").val();
        var lsa_status = $('#contract_lsa_status').val();

        if($('#is_amend').prop('checked') && (b_id == 68) || b_id == 197){
                var common_destination= $("#common_destination").val();
                var common_additional_cost= $("#common_additional_cost").val();
                console.log(common_destination,common_additional_cost);
                if(common_destination === "" || common_additional_cost === ""){
                    alert("Destination / Additional Cost Empty!");
                    e.stopPropagation();
                }

        }else{
            var common_destination = '';
            var common_cost = 0;
        }

        if($('#is_amend').prop('checked')){
            $("#order_list_des").html("");
            $("#body_result_section").html(loaderContent)
            if(b_id != '' && unit!=''){
                // Action Element list
                $.ajax({
                    url : "{{ url('merch/sales_contract/getorderlist_for_amend') }}",
                    type: 'get',
                    data: {
                      buyer_id:b_id,
                      unit_id:unit,
                      is_amend:is_amend,
                      amendment_id:amendment_id,
                      contract_id:sales_contract_id,
                      lsa_status:lsa_status
                    },
                    success: function(data)
                    {
                        if(data!=""){
                            $("#body_result_section").html(data);
                        }

                    },
                    error: function()
                    {
                        $("#body_result_section").html("<span>No Order, Please select Buyer and Unit</span>");
                        // $("#content-result").html("<span>No Order, Please select Buyer and Unit</span>");
                    }
                });
            }
            else{
                // $("#content-result").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#body_result_section").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#order_list_des").html("");
            }

        }else{
          if(last_amend_lock_status == 1){
            $.notify("Amendment Already Locked!", "error");
            e.stopPropagation();
          }else{
            $("#order_list_des").html("");
            $("#body_result_section").html(loaderContent)
            if(b_id != '' && unit!=''){
                // Action Element list
                $.ajax({
                    url : "{{ url('merch/sales_contract/getorderlist_for_amend') }}",
                    type: 'get',
                    data: {
                      buyer_id:b_id,
                      unit_id:unit,
                      is_amend:is_amend,
                      amendment_id:amendment_id,
                      contract_id:sales_contract_id,
                      lsa_status:lsa_status
                    },
                    success: function(data)
                    {
                        if(data!=""){
                            $("#body_result_section").html(data);
                        }

                    },
                    error: function()
                    {
                        $("#body_result_section").html("<span>No Order, Please select Buyer and Unit</span>");
                        // $("#content-result").html("<span>No Order, Please select Buyer and Unit</span>");
                    }
                });
            }
            else{
                // $("#content-result").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#body_result_section").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#order_list_des").html("");
            }

          }
        }


    });

    $("#generateFilter").on("click", function(e){

        var b_id = $('#buyer').val();
        var to_date = $('#toDeliverySearch').val();
        var from_date = $('#fromDeliverySearch').val();
        var unit  = $("#unit").val();
        var brand  = $("#brands").val();

        var selected_option= $("#c_number_by option:selected").text();
        $("#order_list_des").html("");

        if(to_date !== null && to_date !== '' &&  from_date !== null && from_date !==''){
          $("#body_result_section").html(loaderContent)
          if(b_id != '' && unit!=''){
                // Action Element list
                $.ajax({
                    url : "{{ url('merch/sales_contract/filter_order_list_date_wise_for_amend') }}",
                    type: 'get',
                    data: {
                      buyer_id:b_id,
                      unit_id:unit,
                      is_amend:is_amend,
                      amendment_id:amendment_id,
                      fromDate:from_date,
                      toDate:to_date,
                      brand:brand,
                      contract_id:sales_contract_id
                    },
                    success: function(data)
                    {
                        if(data!=""){
                            $("#body_result_section").html(data);
                        }

                    },
                    error: function()
                    {
                        $("#body_result_section").html("<span>No Order, Please select Buyer and Unit</span>");
                        // $("#content-result").html("<span>No Order, Please select Buyer and Unit</span>");
                    }
                });
            }
            else{
                // $("#content-result").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#body_result_section").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#order_list_des").html("");
            }

        }else{
            console.log('hello')
            $.notify('To date or From date empty', 'error');
        }


      });





 /*
  * SHOW DATA AFTER MODAL HIDE
  * -----------------------
  */
    var sgmodal = $("#right_modal_lg-group");
    $("body").on("click", "#modal_data", function(e) {
        order_num=0; //initialize order number
        var data= '';
        var table_head='';
        var table_foot='';
        var sum_qty = 0;
        var sum_value = 0;
        var lsa_status_text = '';
        var contractText   = $("#c_number_by option:selected").html();

        if(b_id == 68 || b_id == 197){

                table_head='<tr>\
                      <th class="text-center" width="10%">Order Number</th>\
                      <th class="text-center" width="20%">Style No</th>\
                      <th class="text-center" width="10%">Destination</th>\
                      <th class="text-center" width="10%">FOB</th>\
                      <th class="text-center" width="10%">RFID</th>\
                      <th class="text-center" width="10%">Fob with RFID</th>\
                      <th class="text-center" width="10%">Ex-Factory</th>\
                      <th class="text-center" width="10%">Qty</th>\
                      <th class="text-center" width="10%">Value</th>\
                      <th class="text-center" width="10%">Order Type</th>\
                    <tr>';

                table_foot='<th width="20%" class="text-right" colspan="7"><b>Total QTY:</b></th>\
                            <th >\
                              <input type="text" name="total_amend_qty" readonly="readonly" id="total_qty" style="padding:0 !important; width: 100% !important;">\
                            </th>\
                            <th width="20%" class="text-right" colspan="7"><b>Total Value:</b></th>\
                            <th width="20%">\
                              <input type="text" name="total_amend_value" readonly="readonly" id="total_value" style="padding:0 !important; width: 100% !important;">\
                            </th>';

            }else{
              var common_destination= '';
                var common_additional_cost= 0;

                table_head='<tr>\
                      <th class="text-center" width="20%">Order Number</th>\
                      <th class="text-center" width="20%">Style No</th>\
                      <th class="text-center" width="10%">FOB</th>\
                      <th class="text-center" width="10%">Ex-Factory</th>\
                      <th class="text-center" width="20%">Qty</th>\
                      <th class="text-center" width="20%">Value</th>\
                      <th class="text-center" width="10%">Order Type</th>\
                    <tr>';

                table_foot='<th width="20%" class="text-right" colspan="4"><b>Total QTY:</b></th>\
                            <th >\
                              <input type="text" name="total_amend_qty" readonly="readonly" id="total_qty">\
                            </th>\
                            <th width="20%" class="text-right" colspan="4"><b>Total Value:</b></th>\
                            <th width="20%">\
                              <input type="text" name="total_amend_value" readonly="readonly" id="total_value">\
                            </th>';
            }

        // table_head='<tr>\
        //                   <th width="20%">Order Number</th>\
        //                   <th width="20%">Qty</th>\
        //                   <th width="20%">FOB</th>\
        //                   <th width="20%">Value</th>\
        //                 <tr>';

        //     table_foot='<th width="20%" align="right"><b>Total :</b></th>\
        //                         <th colspan="2" >\
        //                           <input type="text" name="total_amend_qty" readonly="readonly" id="total_qty">\
        //                         </th>\
        //                         <th width="20%">\
        //                           <input type="text" name="total_amend_value" readonly="readonly" id="total_value">\
        //                         </th>';

        var existing_orders= [];

        $("#order_list_des").find(".edit_rows").each(function(){
            existing_orders.push(parseInt($(this).attr('id')));

        });

        $("#table_head").html(table_head);
        $("#table_foot").html(table_foot);

        $('.checkbox-input').each(function(i, v){
                // $("#select_item .modal-body").find('input:checkbox').prop('checked', true);


              if ($(this).is(":checked"))
            {
                //count number of order
                order_num++;
                var id= $(this).val();
                if(b_id == 68 || b_id == 197){
                    if($('#is_amend').prop('checked')){

                    var item_name= $(this).next().text();
                    var qty= $(this).next().next('.qty').val();
                    var destination = $("#common_destination").val();
                    var fob= $(this).next().next().next('.fob').val();
                    var rfid= $("#common_additional_cost").val()
                    var order_del_date= $(this).next().next().next().next('.ord_del_date').val();
                    var style= $(this).next().next().next().next().next('.ord_style').val();
                    var order_code= $(this).next().next().next().next().next().next('.ord_code').val();
                    var style_id= $(this).next().next().next().next().next().next().next('.ord_style_id').val();
                    var style_gmt_desc= $(this).next().next().next().next().next().next().next().next('.ord_style_gmt_desc').val();

                    var ord_fabric_sup_id= $(this).next().next().next().next().next().next().next().next().next('.ord_fabric_sup_id').val();
                    var ord_fabric_sup_name= $(this).next().next().next().next().next().next().next().next().next().next('.ord_fabric_sup_name').val();
                    var ord_fabric_art_id= $(this).next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_id').val();
                    var ord_fabric_art_name= $(this).next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_name').val();
                    var ord_type= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_type').val();
                    var order_type_text= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next('.order_type_text').val();
                    lsa_status_text= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.lsa_status_text').val();
                  }else{
                    var common_destination = $(this).next().next().next('.destination').val();
                    var common_additional_cost = $(this).next().next().next().next('.additional_cost').val();


                    var item_name= $(this).next().text();
                    var destination = common_destination;
                    var fob= $(this).next().next().next().next().next('.fob').val();
                    var rfid= common_additional_cost;
                    var qty= $(this).next().next('.qty').val();
                    var order_del_date= $(this).next().next().next().next().next().next('.ord_del_date').val();
                    var sales_order_id= $(this).next().next().next().next().next().next().next('.sales_order_id').val();

                    var style= $(this).next().next().next().next().next().next().next().next('.ord_style').val();

                    var order_code= $(this).next().next().next().next().next().next().next().next().next('.ord_code').val();
                    var style_id= $(this).next().next().next().next().next().next().next().next().next().next('.ord_style_id').val();
                    var style_gmt_desc= $(this).next().next().next().next().next().next().next().next().next().next().next('.ord_style_gmt_desc').val();

                    var ord_fabric_sup_id= $(this).next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_sup_id').val();
                    var ord_fabric_sup_name= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_sup_name').val();
                    var ord_fabric_art_id= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_id').val();
                    var ord_fabric_art_name= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_name').val();
                    var ord_type= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_type').val();
                    var order_type_text= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.order_type_text').val();
                    lsa_status_text= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.lsa_status_text').val();
                    console.log(ord_type,order_type_text);
                  }

                }else{

                  if($('#is_amend').prop('checked')){
                    var rfid= 0;
                    var item_name= $(this).next().text();
                    var qty= $(this).next().next('.qty').val();
                    var fob= $(this).next().next().next('.fob').val();
                    var order_del_date= $(this).next().next().next().next('.ord_del_date').val();
                    var style= $(this).next().next().next().next().next('.ord_style').val();
                    var order_code= $(this).next().next().next().next().next().next('.ord_code').val();
                    var style_id= $(this).next().next().next().next().next().next().next('.ord_style_id').val();
                    var style_gmt_desc= $(this).next().next().next().next().next().next().next().next('.ord_style_gmt_desc').val();

                    var ord_fabric_sup_id= $(this).next().next().next().next().next().next().next().next().next('.ord_fabric_sup_id').val();
                    var ord_fabric_sup_name= $(this).next().next().next().next().next().next().next().next().next().next('.ord_fabric_sup_name').val();
                    var ord_fabric_art_id= $(this).next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_id').val();
                    var ord_fabric_art_name= $(this).next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_name').val();
                    var ord_type= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_type').val();
                    var order_type_text= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next('.order_type_text').val();

                  }else{

                    var common_additional_cost = 0;
                    var item_name= $(this).next().text();
                    var fob= $(this).next().next().next().next().next('.fob').val();
                    var rfid= common_additional_cost;
                    var qty= $(this).next().next('.qty').val();
                    var order_del_date= $(this).next().next().next().next().next().next('.ord_del_date').val();
                    var sales_order_id= $(this).next().next().next().next().next().next().next('.sales_order_id').val();

                    var style= $(this).next().next().next().next().next().next().next().next('.ord_style').val();

                    var order_code= $(this).next().next().next().next().next().next().next().next().next('.ord_code').val();
                    var style_id= $(this).next().next().next().next().next().next().next().next().next().next('.ord_style_id').val();
                    var style_gmt_desc= $(this).next().next().next().next().next().next().next().next().next().next().next('.ord_style_gmt_desc').val();

                    var ord_fabric_sup_id= $(this).next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_sup_id').val();
                    var ord_fabric_sup_name= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_sup_name').val();
                    var ord_fabric_art_id= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_id').val();
                    var ord_fabric_art_name= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_fabric_art_name').val();
                    var ord_type= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.ord_type').val();
                    var order_type_text= $(this).next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next().next('.order_type_text').val();

                  }


                }


                var final_fob= (parseFloat(fob) + parseFloat(rfid)).toFixed(4);

                // console.log('sales_order_id:'+sales_order_id);
                // console.log('item_name:'+item_name);
                //     console.log('qty:'+qty);
                //     console.log('destination:'+destination);
                //     console.log('fob:'+fob);
                //     console.log('rfid:'+rfid);
                //     console.log('final_fob:'+final_fob);
                //     console.log('order_del_date:'+order_del_date);
                //     console.log('style:'+style);
                //     console.log('order_code:'+order_code);
                //     console.log('style_id:'+style_id);
                //     console.log('style_gmt_desc:'+style_gmt_desc);
                //     console.log('ord_fabric_sup_id:'+ord_fabric_sup_id);
                //     console.log('ord_fabric_sup_name:'+ord_fabric_sup_name);
                //     console.log('ord_fabric_art_id:'+ord_fabric_art_id);
                //     console.log('fabric_art_name:'+ord_fabric_art_name);
                var cvalue=parseFloat(qty*final_fob).toFixed(4);

                if(jQuery.inArray(id, existing_orders) !== -1){
                  data+= $("#order_list_des").find("#"+id)[0].outerHTML;
                }
                else{
                  if (b_id == 68 || b_id == 197) {

                      if($('#is_amend').prop('checked')){

                        data+='<tr>\
                            <td class="text-center" width="10%">\
                                <input type="hidden" name="order_id[]" value="'+id+'" readonly/>\
                                <input type="hidden" name="order_no[]" id="items[]" placeholder="" value="'+item_name+'" readonly/>\
                                <input type="hidden" name="order_code[]" placeholder="" value="'+order_code+'" readonly/>\
                                <input type="hidden" name="ord_fabric_sup_id[]" placeholder="" value="'+ord_fabric_sup_id+'" readonly/>\
                                <input type="hidden" name="ord_fabric_sup_name[]" placeholder="" value="'+ord_fabric_sup_name+'" readonly/>\
                                <input type="hidden" name="ord_fabric_art_id[]" placeholder="" value="'+ord_fabric_art_id+'" readonly/>\
                                <input type="hidden" name="fabric_art_name[]" placeholder="" value="'+ord_fabric_art_name+'" readonly/>\
                                '+item_name+'</td>\
                            <td class="text-center" width="10%">\
                                <input type="hidden" name="stl_no[]" placeholder="" value="'+style+'" readonly/>\
                                <input type="hidden" name="style_gmt_desc[]" placeholder="" value="'+style_gmt_desc+'" readonly/>\
                                <input type="hidden" name="style_id[]" placeholder="" value="'+style_id+'" readonly/>\
                                '+style+'</td>\
                            <td width="10%"><input type="text" name="destination[]" class="destination text-center" placeholder="" value="'+destination+'" style="padding:0 !important; width: 100% !important"/></td>\
                            <td class="text-center" width="10%"><input type="hidden" name="order_fob[]" placeholder="" value="'+fob+'" readonly/>'+fob+'</td>\
                            <td width="10%"><input type="number" step="any" name="rfid[]" class="rfid text-center" id="rfid_'+id+'" data-rfid="'+id+'" data-fob="'+fob+'" data-qty="'+qty+'" value="'+rfid+'" style="padding:0 !important; width: 100% !important"/></td>\
                            <td width="10%"><input type="text" class="final_fob text-center" name="fob[]"  id="final_fob_'+id+'" value="'+final_fob+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                            <td class="text-center" width="10%"><input type="hidden" name="order_delivery_date[]" class="order_delivery_date" placeholder="" value="'+order_del_date+'"  readonly/>'+order_del_date+'</td>\
                            <td class="text-center" width="10%"><input type="hidden" name="qty[]" class="qty" placeholder="" value="'+qty+'"  readonly/>'+qty+'</td>\
                            <td width="10%">\
                            <input type="text" name="order_value[]" class="order_value text-center" value="'+cvalue+'" id="final_value_'+id+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                            <td class="text-center" width="10%"><input type="hidden" name="orderType[]" class="orderType" placeholder="" value="'+ord_type+'"  readonly/>'+order_type_text+'</td>\
                            </tr>';

                      }else{
                        data+='<tr>\
                              <td class="text-center" width="10%">\
                                <input type="hidden" name="order_id[]" value="'+id+'" readonly/>\
                                <input type="hidden" name="order_no[]" id="items[]" placeholder="" value="'+item_name+'" readonly/>\
                                <input type="hidden" name="order_code[]" placeholder="" value="'+order_code+'" readonly/>\
                                <input type="hidden" name="ord_fabric_sup_id[]" placeholder="" value="'+ord_fabric_sup_id+'" readonly/>\
                                <input type="hidden" name="ord_fabric_sup_name[]" placeholder="" value="'+ord_fabric_sup_name+'" readonly/>\
                                <input type="hidden" name="ord_fabric_art_id[]" placeholder="" value="'+ord_fabric_art_id+'" readonly/>\
                                <input type="hidden" name="fabric_art_name[]" placeholder="" value="'+ord_fabric_art_name+'" readonly/>\
                                '+item_name+'</td>\
                              <td class="text-center" width="10%">\
                              <input type="hidden" name="stl_no[]" placeholder="" value="'+style+'" readonly/>\
                              <input type="hidden" name="style_gmt_desc[]" placeholder="" value="'+style_gmt_desc+'" readonly/>\
                              <input type="hidden" name="style_id[]" placeholder="" value="'+style_id+'" readonly/>\
                              '+style+'</td>\
                              <td width="10%"><input type="text" name="destination[]" class="destination text-center" placeholder="" value="'+destination+'" style="padding:0 !important; width: 100% !important"/></td>\
                              <td class="text-center" width="10%"><input type="hidden" name="order_fob[]" placeholder="" value="'+fob+'" readonly/>'+fob+'</td>\
                              <td width="10%"><input type="number" step="any" name="rfid[]" class="rfid text-center" id="rfid_'+id+'" data-rfid="'+id+'" data-fob="'+fob+'" data-qty="'+qty+'" value="'+rfid+'" style="padding:0 !important; width: 100% !important"/></td>\
                              <td width="10%"><input type="text" class="final_fob text-center" name="fob[]"  id="final_fob_'+id+'" value="'+final_fob+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                              <td class="text-center" width="10%"><input type="hidden" name="order_delivery_date[]" class="order_delivery_date" placeholder="" value="'+order_del_date+'"  readonly/>'+order_del_date+'\
                              <input style="" type="hidden" name="sales_order_id[]" class="sales_order_id text-center"  value="'+sales_order_id+'"  readonly/></td>\
                              <td class="text-center" width="10%"><input type="hidden" name="qty[]" class="qty" placeholder="" value="'+qty+'"  readonly/>'+qty+'</td>\
                              <td width="10%">\
                              <input type="text" name="order_value[]" class="order_value text-center" value="'+cvalue+'" id="final_value_'+id+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                              <td class="text-center" width="10%"><input type="text" name="lsa_status[]" placeholder="" value="'+lsa_status_text+'"  readonly/><input type="hidden" name="orderType[]" class="orderType" placeholder="" value="'+ord_type+'"  readonly/>'+order_type_text+'</td>\
                              </tr>';

                      }

                    }else{
                      data+='<tr>\
                            <td class="text-center" width="10%">\
                                <input type="hidden" name="order_id[]" value="'+id+'" readonly/>\
                                <input type="hidden" name="order_no[]" id="items[]" placeholder="" value="'+item_name+'" readonly/>\
                                <input type="hidden" name="order_code[]" placeholder="" value="'+order_code+'" readonly/>\
                                <input type="hidden" name="ord_fabric_sup_id[]" placeholder="" value="'+ord_fabric_sup_id+'" readonly/>\
                                <input type="hidden" name="ord_fabric_sup_name[]" placeholder="" value="'+ord_fabric_sup_name+'" readonly/>\
                                <input type="hidden" name="ord_fabric_art_id[]" placeholder="" value="'+ord_fabric_art_id+'" readonly/>\
                                <input type="hidden" name="fabric_art_name[]" placeholder="" value="'+ord_fabric_art_name+'" readonly/>\
                                '+item_name+'</td>\
                            <td class="text-center" width="10%">\
                                <input type="hidden" name="stl_no[]" placeholder="" value="'+style+'" readonly/>\
                                <input type="hidden" name="style_gmt_desc[]" placeholder="" value="'+style_gmt_desc+'" readonly/>\
                                <input type="hidden" name="style_id[]" placeholder="" value="'+style_id+'" readonly/>\
                                '+style+'</td>\
                                <td class="text-center" width="20%"><input type="hidden" class="text-center" name="fob[]"  placeholder="" value="'+fob+'"  readonly/>'+fob+'</td>\
                            <td class="text-center" width="10%"><input type="hidden" name="order_delivery_date[]" class="order_delivery_date" placeholder="" value="'+order_del_date+'"  readonly/>'+order_del_date+'\
                              <input style="" type="hidden" name="sales_order_id[]" class="sales_order_id text-center"  value="'+sales_order_id+'"  readonly/></td>\
                            <td class="text-center" width="10%"><input type="hidden" name="qty[]" class="qty" placeholder="" value="'+qty+'"  readonly/>'+qty+'</td>\
                            <td width="10%">\
                            <input type="text" name="order_value[]" class="order_value text-center" value="'+cvalue+'" id="final_value_'+id+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                            <td class="text-center" width="10%"><input type="text" name="lsa_status[]" placeholder="" value="'+lsa_status_text+'"  readonly/><input type="hidden" name="orderType[]" class="orderType" placeholder="" value="'+ord_type+'"  readonly/>'+order_type_text+'</td>\
                            </tr>';

                    }
                }

              // Calculate Total Quantity & Value

                if(ord_type != 2){
                    sum_qty += parseInt(qty);
                    sum_value += parseFloat(cvalue);
                }
            }
          });


        // Set Values
        $("#order_list_des").html(data);
        $("#total_qty").val(sum_qty);
        sum_value = parseFloat(sum_value).toFixed(4);
        $("#total_value").val(sum_value);


        if(contractText == "In House"){
            $("#contract_qty").val(sum_qty);
            $("#contract_value").val(sum_value);
            $("#contract_value_suggestion").text("");
        }
        else{
            $("#contract_qty").val(sum_qty);
            $("#contract_value").val(sum_value);

            var increased_value= sum_value + getPercentage(sum_value, 5);
            var decreased_value= sum_value - getPercentage(sum_value, 5);
            calculateNewFOB(sum_value, "Buyer");

            var suggestion_string= "+ 5% ="+decreased_value+"; - 5% ="+increased_value;
            $("#contract_value_suggestion").text(suggestion_string);
        }




        var expire_date = new Date(getExpireDate());
        // var currentDate = new Date();
        var dateLimit = new Date(Date.parse(new Date(expire_date.getFullYear(), expire_date.getMonth(), expire_date.getDate() + 15)));

        $("#exp_date").val(getFormattedDate(dateLimit));

        sgmodal.modal('hide');

        // Checking for Contract Qty and Contract Value
        var contract_qty= $("#contract_qty").val();
        var contract_value= $("#contract_value").val();
        checkQuantity(contract_qty,sum_qty);
        checkValue(contract_value,sum_value);
    });

    if( b_id == 68 || b_id == 197){
            $(document).on("keyup blur", ".rfid", function(e) {
            var sum_value = 0;
            var current_rfid= $(this).val();
            var order_id= $(this).data('rfid');
            var fob= $(this).data('fob');
            var qty= $(this).data('qty');
            var final_fob = (parseFloat(fob) + parseFloat(current_rfid)).toFixed(4);
            var final_value = parseFloat(qty*final_fob).toFixed(4);
            $("#final_fob_"+order_id).val(final_fob);
            $("#final_value_"+order_id).val(final_value);

            $(".order_value").each(function(){
                sum_value += parseFloat($(this).val());
            });
            $("#contract_value").val(sum_value);
            $("#total_value").val(sum_value);


        });
          }


    function getFormattedDate(date) {
        var year = date.getFullYear();
        var month = (1 + date.getMonth()).toString();
        month = month.length > 1 ? month : '0' + month;

        var day = date.getDate().toString();
        day = day.length > 1 ? day : '0' + day;

        return year + '-' +month + '-' + day;
    }


    //calculate percentage
    function getPercentage(value, percent){
        return ((value*percent)/100);
    }

    $("#contract_qty").on("keyup", function() {
        var contractQty= $("#contract_qty").val();
        var sumQty= $("#total_qty").val();

        //alert(contract_qty);
        if(sumQty!=""){
          checkQuantity(contractQty,sumQty);
        }

    });
    $("#contract_value").on("change", function() {

        var contract_value= $("#contract_value").val();
        var sumValue= $("#total_value").val();
        var contractText   = $("#c_number_by option:selected").html();

        calculateNewFOB(contract_value, contractText);
    });

    //calculate new FOB
    function calculateNewFOB(contract_value, contractText){
        var old_total_value= parseFloat($("#total_value").val()).toFixed(2);
        var new_total_value= contract_value;

        var value_difference= (new_total_value - old_total_value);
        var extra_value=  parseFloat(value_difference / order_num).toFixed(2);

        $("#order_list_des").find(".qty").each(function(){
            var qty= parseFloat($(this).val()).toFixed(2);
            var old_fob= parseFloat($(this).parent().next().find('.fob').val()).toFixed(2);

            var old_value= parseFloat($(this).parent().next().next().next().find('.order_value').val()).toFixed(2);
            var test= old_value+extra_value;
            var new_value= parseFloat(parseFloat(old_value)+parseFloat(extra_value)).toFixed(2);

            var new_fob= parseFloat(new_value / qty).toFixed(2);

          console.log(new_fob);
          //console.log(sumValue);
          //console.log(contractText);



            $(this).parent().next().next().find('.new_fob').val(new_fob);
            $(this).parent().next().next().next().next().find('.new_order_value').val(new_value);
            $("#new_total_value").val(contract_value);
        });

        if(contractText == "Buyer"){
            var increased_value= parseFloat(parseFloat(old_total_value) + parseFloat(getPercentage(old_total_value, 5))).toFixed(2);

            var decreased_value= parseFloat(parseFloat(old_total_value) - parseFloat(getPercentage(old_total_value, 5))).toFixed(2);

            checkValueWhenBuyer(contract_value, increased_value, decreased_value, old_total_value);
        }
        else{
            checkValue(contract_value,old_total_value);
        }

    }

    //expire date calculation
    function getExpireDate(){
        var date_array= [];
        $("#order_list_des").find('.po_delivery_date').each(function(){
            if($(this).val() != ""){
                date_array.push($(this).val());
            }
        });
        //if no po delivery date, then find order delivery date

        if(date_array.length==0){
            date_array= [];
            $("#order_list_des").find('.order_delivery_date').each(function(){
                if($(this).val() != null){
                    date_array.push($(this).val());
                }
            });
        }
        if(date_array.length>0){
            date_array.sort();
            date_array.reverse();
            return date_array[0];
        }
        else
            return null;
    }

    function checkQuantity(contract_qty,sum_qty){
       if(contract_qty>sum_qty){
        alert('Contract quantity is Greater than Order Quantity');
      }

    }

    function checkValue(contract_value,sum_value){
       if(contract_value>sum_value){
        alert('Contract Value is Greater than Order Value');

      }
    }

    //check contract value when source is buyer
    function checkValueWhenBuyer(contract_value,increased_value,decreased_value,old_total_value){

        var msg= 'Contract value will be between '+decreased_value+' and '+increased_value;
        contract_value= parseFloat(contract_value);
        increased_value= parseFloat(increased_value);
        decreased_value= parseFloat(decreased_value);
        old_total_value= parseFloat(old_total_value);

        if(contract_value>increased_value){
            alert(msg);
            $("#contract_value").val(old_total_value);
            calculateNewFOB(old_total_value, "Buyer");
        }
        if(contract_value<decreased_value){
            alert(msg);
            $("#contract_value").val(old_total_value);
            calculateNewFOB(old_total_value, "Buyer");
        }
    }
});


function download_report()
{
  let sales_id = "{{ $sales->id }}";
  var amendment_id = $('#pills-tab li a.active').data('amend_id');
  window.open("{{ url('merch/sales_contract/amendment_report_pdf_download') }}/"+sales_id+'/'+amendment_id, '_blank');
  // alert(sales_id+' == '+amendment_id);
  // url('merch/sales_contract/amendment_report_pdf_download')
  // $.ajax({
  //       url : "{{ url('merch/sales_contract/amendment_report_pdf_download') }}/"+sales_id+'/'+amendment_id,
  //       type: 'get',
  //       success: function(data)
  //       {
  //           $.notify(data.message,data.type);
  //       }
  //   });
}

function pdfDownload() {
  $('#pdf-details').modal('show');
}

function downloadCentricLsa() {
    const url = '{{ route('sales-contract.centric-pdf', $sales->id) }}?lsa=1';
    window.open(url, '_blank');
}

function downloadCentric() {
    const url = '{{ route('sales-contract.centric-pdf', $sales->id) }}';
    window.open(url, '_blank');
}

function downloadIacLsa() {
    const url = '{{ route('sales-contract.iac-pdf', $sales->id) }}?lsa=1';
    window.open(url, '_blank');
}

function downloadIac() {
    const url = '{{ route('sales-contract.iac-pdf', $sales->id) }}';
    window.open(url, '_blank');
}

function downloadBor() {
    const url = '{{ route('sales-contract.bor-pdf', $sales->id) }}';
    window.open(url, '_blank');
}

function downloadOrb() {
    const url = '{{ route('sales-contract.orb-pdf', $sales->id) }}';
    window.open(url, '_blank');
}

function downloadOrbLsa() {
    const url = '{{ route('sales-contract.orb-pdf', $sales->id) }}?lsa=1';
    window.open(url, '_blank');
}

function downloadLiv() {
    const url = '{{ route('sales-contract.liv-pdf', $sales->id) }}';
    window.open(url, '_blank');
}

function downloadLivLsa() {
    const url = '{{ route('sales-contract.liv-pdf', $sales->id) }}?lsa=1';
    window.open(url, '_blank');
}

function downloadLucky() {
    const url = '{{ route('sales-contract.lucky-pdf', $sales->id) }}';
    window.open(url, '_blank');
}

function downloadLuckyGsl() {
    const url = '{{ route('sales-contract.lucky-pdf', $sales->id) }}?gsl=1';
    window.open(url, '_blank');
}
</script>
@endpush
@endsection
