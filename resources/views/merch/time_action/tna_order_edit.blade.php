@extends('merch.layout')
@section('title', 'Order TNA List')
@section('main-content')
@push('css')
        <style>
            .ui-autocomplete {
                position: absolute;
                z-index: 2150000000 !important;
                cursor: default;
                border: 2px solid #ccc;
                padding: 5px 0;
                border-radius: 2px;
            }
            .close-button {
                position: absolute;
                z-index: 100;
                right: 5px;
                border: none;
                padding: 4px 6px;
                color: #fff;
                font-size: 13px;
                top: -10px;
                background: rgb(8 155 171);
                border-radius: 50%;
                font-weight: 500;
            }
            .opr-item{
                border: 1px solid #d1d1d1;
                margin: 3px;
            }


            @media only screen and (max-width: 767px) {

                .modal{margin-top: 45px;}
                .checkbox label input[type=checkbox].ace+.lbl, .radio label input[type=radio].ace+.lbl{margin-left: 10px;}
                input[type=checkbox].ace+.lbl, input[type=radio].ace+.lbl{ margin-left: 10px; }

            }
            @media only screen and (max-width: 480px) {

                .modal{margin-top: 85px;}
                .checkbox label input[type=checkbox].ace+.lbl, .radio label input[type=radio].ace+.lbl{margin-left: 10px;}
                input[type=checkbox].ace+.lbl, input[type=radio].ace+.lbl{margin-left: 10px;}
                .modalDiv .col-xs-8 {width: 100% !important; padding-top: 10px;}
                .modalDiv .col-xs-4 {padding-left: 0px;}

            }

            .slide_upload {
                width: auto;
                height: 100px;
                position: relative;
                cursor: pointer;
                background: #eee;
                border: 1px solid rgb(8 155 171);
                border-radius: 5px;
                overflow: hidden;
            }
            .slide_upload img {
                width: 100%;
                padding: 2px;
                object-fit: cover;
            }
            .slide_upload::before{content: "+";position: absolute;top: 50%;color: rgb(8 155 171);left: 50%;font-size: 52px;margin-left: -17px;margin-top: -37px;}

        </style>
    @endpush

<div class="main-content">
  <div class="main-content-inner">
      <div class="breadcrumbs ace-save-state" id="breadcrumbs">
          <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Merchandising</a>
              </li>
              <li>
                  <a href="#">Time & Action</a>
              </li>
              <li class="active">Order TNA</li>
          </ul><!-- /.breadcrumb -->
      </div>

      @include('inc/message')
      <div class="panel">
          <div class="panel-body">
              <div class="style_section">
                  <!-- -Form 1---------------------->
              </div>
              <form class="form-horizontal col-sm-12" role="form" method="post" action="{{ url('merch/time_action/tna_order_update')}}" enctype="multipart/form-data">
                  {{ csrf_field() }}
                  <div class="row">

                      <div class="col-sm-5">

                          <input type="hidden" name="stl_order_type" id="inlineRadio1" value="Development" required="required" readonly>
                          <span style="color: green">* TNA Generate</span>
                          <!-- PAGE CONTENT BEGINS -->

                          <div class="form-horizontal" style="margin-top: 10px">

                              <div class="form-group">
                                  <div class="form-group has-float-label select-search-group has-required">

                                    {{ Form::select('mbm_order', $order_en, $tna->order_id, ['placeholder'=>'Select ','id'=>'order_id','class'=> 'col-xs-12', 'data-validation' => 'required']) }}
                                      <label for="order_id" >MBM Order </label>
                                  </div>
                              </div>
                                  <div class="form-group has-required has-float-label">
                                      <input type="date" class="form-control" id="confirm_date" name="confirm_date" placeholder="Confirm Date"required="required" value="{{$tna->confirm_date}}" autocomplete="off" required/>
                                      <label for="confirm_date" > Confirm Date </label>
                                  </div>
                              
                              <div class="form-group has-float-label has-required">

                                <input type="text" id="lead_days" name="lead_days" placeholder="Enter Text" class="col-xs-12 form-control" data-validation="required length custom" data-validation-length="1-50" value="{{$tna->lead_days}}"/>
                                <label for="lead_days" >Lead Days</label>
                                <div id="msg" class="col-sm-9 pull-right" style="color: red"></div>
                            </div>
                            <div class="form-group has-float-label has-required">
                                <input type="text" id="tolerance_days" name="tolerance_days" placeholder="Enter Text" class="col-xs-12 form-control" data-validation="required length custom" data-validation-length="1-50" value="{{$tna->tolerance_days}}"/>
                                <label for="tolerance_days" >Tolerance Days</label>
                                <div id="msg" class="col-sm-9 pull-right" style="color: red">
                                </div>
                            </div>
                              
                              <div class="form-group">
                                  <div class="form-group has-float-label select-search-group has-required">

                                    {{ Form::select('tna_templatetype', $tnatype, $tna->mr_tna_template_id, ['placeholder'=>'Select ','id'=>'tna_type','class'=> 'col-xs-12', 'data-validation' => 'required']) }}
                                      <label for="tna_type" >TNA Type </label>
                                  </div>
                              </div>
                              
                              <div class="form-group has-required has-float-label">
                                  <input type="date" class="form-control" id="ok-to-begin" name="ok_to_begin" placeholder="Ok to Begin"required="required" value="{{$tna->begin_date}}" autocomplete="off" required/>
                                  <label for="ok-to-begin" > Ok To Begin </label>
                                  <div id="msg" class="col-sm-9 pull-right" style="color: red"></div>
                              </div>
                              
                              <div class="form-group has-required has-float-label">
                                  <input type="date" class="form-control" id="rev-ok-to-begin" name="rev_ok_to_begin" placeholder="Rev Ok to Begin"required="required" value="{{$tna->revise_begin_date}}" autocomplete="off" required/>
                                  <label for="rev-ok-to-begin" > Rev Ok To Begin </label>
                                  <div id="msg" class="col-sm-9 pull-right" style="color: red"></div>
                              </div>

                          </div>
                          <div class="clearfix form-actions">
                              <div >
                                <input type='hidden' value='{{$tna->id}}' name='tna_id'>
                                  <a style="padding-left: 10px; padding-right: 10px; border-radius: 5px; color: white" class="btn btn-sm btn-primary generatetna" type="submit">
                                      Generate TNA
                                  </a>
                                  <button style="width: 100px; border-radius: 5px" class="btn btn-sm btn-success" type="submit">
                                      Save
                                  </button>
                                  <button class="btn btn-sm" type="reset">
                                      <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                  </button>
                              </div>
                          </div>
                          {{-- <div class="clearfix form-actions col-md-9"> 
                            <div class="col-md-offset-3 "> 
                               <input type='hidden' value='{{$tna->id}}' name='tna_id'>
                                <a class="btn btn-info generatetna" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Generate TNA
                                </a>
                                <button class="btn btn-info" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Update
                                </button>
                                <button class="btn" type="reset">
                                    <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                </button>
                            </div>
                        </div>  --}}
                          <!-- /.col -->
                      </div>


                      <div class="col-sm-7 tna-generate">
                        <h5 class="page-header">Time & Action</h5>
                        <table  style="width:100%;border:1px solid #ccc;font-size:12px;"  cellpadding="2" cellspacing="0" border="1" align="center"> 
                            <thead>
                                <tr>
                                  <th width="10%" style="text-align:center">SL</th>
                                  <th width="23%" style="text-align:center">Activity</th>
                                  <th width="22%" style="text-align:center">Sys. Gen. Date </th>
                                  <th width="22%" style="text-align:center">Actual Date </th>
                                  <th width="22%" style="text-align:center">Remark</th>
                                </tr> 
                            </thead>
                            <tbody>                    
          
                              @php($i=1)
                                 <?php 
                                  date_default_timezone_set('Asia/Dhaka');
                                  $order_a= DB::table('mr_order_entry AS o')
                                         ->select([
                                          'o.order_delivery_date'
                                        ])
                                     ->where('order_id',$tna->order_id)
                                     ->first();
          
                                // SyS Gen. Date calculation
                                  $delv_date2=$order_a->order_delivery_date;            
                                  $date2=date_create($delv_date2);
                                  $GDD2=date_format($date2,"Y-m-d");
                                  
                                  //$GDD2=date('Y/m/d', strtotime('+1 day', strtotime($GDD2)));
                                  $lead_tole2= $tna->lead_days+$tna->tolerance_days; 
                                  
                                  $yy2=date('Y-m-d', strtotime('-'.$lead_tole2.' day', strtotime($GDD2)));
                                  //dd($delv_date2, $date2, $GDD2, $lead_tole2, $yy2);
                                  
                              ?>
                              @foreach($tnaction AS $taction)
          
                                <?php 
          
                                      // Offset day 
                                        //dd($taction);
                                          $libray2=DB::table('mr_tna_template_to_library AS l')
                                            ->select([
                                                      'l.id',
                                                      'l.offset_day'                                               
                                                  ])
                                          
                                          ->where('l.mr_tna_template_id', $taction->tmid)
                                          ->where('l.id','>', $taction->lib_id)
                                          ->get();            
          
                                          $offset2=$taction->offset_day;
                                           foreach($libray2 AS $lib2){
                                             $offset2+=$lib2->offset_day;
                                           }                                           
                                      if($taction->tna_temp_logic=="OK to Begin"){                                 
                                          $offset1=$taction->offset_day;
                                          $sg_date1=date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($yy2)));                             
                                      }
                                      //dd($offset2);
                                      if($taction->tna_temp_logic=="DCD or FOB"){
          
                                          $offset1=$taction->offset_day;
                                          $sg_date1=date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($GDD2))); 
                                      }
                                      //dd($taction);
                                  ?>
                               
                                <tr style="text-align:center">
                                    <td><?=$i ?>
                                    <input type='hidden' value='{{$taction->tlid}}' name='lib_id[]'>
                                    </td>
                                    <td><?= $taction->tna_lib_action; ?></td>
                                    <td><?= $sg_date1; ?></td>
                                    <td ><input type="date" class="form-control" name="actualdate[]" placeholder="Actual Date" value='{{$taction->actual_date}}'/></td>
                                                                 
                                    <td ><input type="text" name='remark[]' placeholder="Remarks" class="form-control" value='{{$taction->remarks}}'/></td>
                                </tr>
                                   @php( $i=$i+1)
                              @endforeach  
                            </tbody>
                        </table> 
                      </div>
                  </div><!--- /. Row Form 1---->

              </form>
          </div>


  {{-- <div class="panel panel-default"></div> --}}
</div><!-- /.page-content -->
</div>
</div>

@push('js')
<script type="text/javascript">

  $(document).ready(function(){ 
  /*  $.fn.datepicker.noConflict = function(){
     $.fn.datepicker = old;
     return this;
  };*/
     
  
  
   /// Generate TNA
       var basedon = $(".generatetna");
       var action_place=$(".tna-generate");
        basedon.on("click", function(){ 
  
          // Action Element list
          $.ajax({
              url : "{{ url('merch/time_action/tna_generate') }}",
              type: 'get',
              data: {
                order_id: $("#order_id").val(),             
                confirm_date:$("#confirm_date").val(),
                lead_days:$("#lead_days").val(),
                tolerance_days:$("#tolerance_days").val(),
                tna_type: $("#tna_type").val(),
                ok_to_begin:$("#ok_to_begin").val(),
                rev_ok_to_begin:$("#rev_ok_to_begin").val()
              },
               
              success: function(data)
              {
                  action_place.html(data);
                   // return $.fn.datepicker to previously assigned value
                  $(".datepicker").datepicker({
                      dateFormat: 'yy-mm-dd'
                  });
              },
              error: function()
              {
                  alert('failed...');
              }
          });
  
      });
  /// 
  
  });
  </script>
@endpush
@endsection
