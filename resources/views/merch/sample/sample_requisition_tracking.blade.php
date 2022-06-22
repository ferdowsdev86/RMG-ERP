<input type="hidden" name="sample_types" id="sample_types" value="{{$data->sample_types}}">
<input type="hidden" name="splid" id="splid" value="{{$data->req_id}}">
@php
    $m_status=1;
    $p_status=null;
    if($data->sample_types ==2 || $data->sample_types ==3){
        $m_status = $dev_data['material_status']->status??null;
        $p_status = $dev_data['production_status']->status??null;
        $b_d_status = $dev_data['buyer_dispatch_status']->status??null;
        $t_s_status = $dev_data['test_send_status']->status??null;
        $t_status = $dev_data['test_status']->status??null;
        $b_status=$dev_data['buyer_status']->status??null;
    }

    if($data->sample_types ==1 || $data->sample_types ==3){
        $fail_sample=$bulk_data['fail_sample']??null;
        $p_status = $bulk_data['production_status']->status??null;
        $sample_types = $bulk_data['sample_types']??null;
        $other_status = $bulk_data['other_status']??null;
        $count=count(($bulk_data['bulk'])->where('role',1)->where('status',1));
    }
@endphp

<div class="row">
    <div class="col-8" style="max-height: 75vh;overflow-x: hidden; overflow-y: auto;">
        @if ($data->sample_types ==2 || $data->sample_types ==3)
            <div class="">
                <div class="row">
                    <label class="col col-form-label font-weight-bold " for="sqltestsend">Raw Material Availability Check:</label>
                    <div class="form-group col select-search-group has-required row">
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="rawStatus" id="rawStatusYes" value="1" <?php print($m_status=='1'? 'checked disabled':'') ?>>
                            <label class="form-check-label" for="rawStatusYes">Yes</label>

                        </div>
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="rawStatus" id="rawStatusNo"  value="0" <?php print($m_status=='1'? 'disabled':'') ?> <?php print($m_status=='0'? 'checked':'')?>>
                            <label class="form-check-label" for="rawStatusNo">No</label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
        @endif
        <div class="">
            <div class="row">
                <label class="col col-form-label font-weight-bold " for="sqltestsend">Sample Production Complete:</label>
                <div class="form-group col select-search-group has-required row">
                    <div class="col m-auto">
                        <input class="form-check-input" type="radio" name="productionStatus" id="productionStatusYes" value="1" <?php print(($m_status!='1'||$p_status=='1')?'disabled':'') ?> <?php print($p_status=='1'? 'checked':'') ?>>
                        <label class="form-check-label" for="productionStatusYes">Yes</label>
                    </div>
                    <div class="col m-auto">
                        <input class="form-check-input" type="radio" name="productionStatus" id="productionStatusNo"  value="0" <?php print(($m_status!='1'||$p_status=='1')?'disabled':'') ?> <?php print($p_status=='0'? 'checked':'') ?>>
                        <label class="form-check-label" for="productionStatusNo">No</label>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        @if ($data->sample_types ==2 || $data->sample_types ==3)
            <div class="">
                <div class="row">
                    <label class="col col-form-label font-weight-bold " for="sqltestsend">Sample Dispatch to buyer:</label>
                    <div class="form-group col select-search-group has-required row">
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="buyerDispatchStatus" id="buyerDispatchStatusYes"  value="1" <?php print(($p_status!='1'||$b_d_status=='1')?'disabled':'') ?> <?php print($b_d_status=='1'? 'checked':'') ?>>
                            <label class="form-check-label" for="buyerDispatchStatusYes">Yes</label>
                        </div>
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="buyerDispatchStatus" id="buyerDispatchStatusNo"  value="0" <?php print(($p_status!='1'||$b_d_status=='1')?'disabled':'') ?> <?php print($b_d_status=='0'? 'checked':'') ?>>
                            <label class="form-check-label" for="buyerDispatchStatusNo">No</label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="">
                <div class="row">
                    <label class="col col-form-label font-weight-bold " for="sqltestsend">Sample send to test:</label>
                    <div class="form-group col select-search-group has-required row">
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="testSendStatus" id="testSendStatusYes"  value="1" <?php print(($p_status!='1'||$t_s_status=='1')?'disabled':'') ?> <?php print($t_s_status=='1'? 'checked':'') ?>>
                            <label class="form-check-label" for="testSendStatusYes">Yes</label>
                        </div>
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="testSendStatus" id="testSendStatusNo"  value="0" <?php print(($p_status!='1'||$t_s_status=='1')?'disabled':'') ?> <?php print($t_s_status=='0'? 'checked':'') ?>>
                            <label class="form-check-label" for="testSendStatusNo">No</label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="">
                <div class="row">
                    <label class="col col-form-label font-weight-bold" for="sqlstatus">Test Status:</label>
                    <div class="form-group col select-search-group has-required row">
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="testStatus" id="testStatusYes" onclick="devCommentRender('testComment',this.id)" value="1" <?php print(($t_s_status!='1'||$t_status=='1')?'disabled':'') ?> <?php print($t_status=='1'? 'checked':'') ?>>
                            <label class="form-check-label" for="testStatusYes">Pass</label>
                        </div>
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="testStatus" id="testStatusNo" onclick="devCommentRender('testComment',this.id)" value="0" <?php print(($t_s_status!='1'||$t_status=='1')?'disabled':'') ?> >
                            <label class="form-check-label" for="testStatusNo">Fail</label>
                        </div>
                    </div>
                </div>
                <div class="testComment"></div>
            </div>
            <hr>
            <div class="">
                <div class="row">
                    <label class="col col-form-label font-weight-bold" for="sqlstatus">Buyer Status:</label>
                    <div class="form-group col select-search-group has-required row">
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="buyerStatus" id="buyerStatusYes" onclick="devCommentRender('buyerComment',this.id)"  value="1" <?php print(($b_d_status!='1'||$b_status=='1')?'disabled':'') ?> <?php print($b_status=='1'? 'checked':'') ?>>
                            <label class="form-check-label" for="buyerStatusYes">Pass</label>
                        </div>
                        <div class="col m-auto">
                            <input class="form-check-input" type="radio" name="buyerStatus" id="buyerStatusNo" onclick="devCommentRender('buyerComment',this.id)"  value="0" <?php print(($b_d_status!='1'||$b_status=='1')?'disabled':'') ?>>
                            <label class="form-check-label" for="buyerStatusNo">Fail</label>
                        </div>
                    </div>
                </div>
                <div class="buyerComment"></div>
            </div>
            <hr>
        @endif

        @if ($data->sample_types ==1 || $data->sample_types ==3)
            <label for="sampleTypes" class="font-weight-bold">Sample:</label>
            @php

                $i=1;
            @endphp
            @foreach ($sample_types as $sample_type)
                @php
                    $f_flag=false;
                    $f_status=$fail_sample->where('sample_id',$sample_type->sample_id)->last()??null;
                    if(isset($f_status)){
                        $f_flag=true;
                    }
                    $o_status = $other_status->where('sample_id',$sample_type->sample_id)->last()->status??null;
                @endphp
                <div class=" type">
                    <div class="row">
                        <label class="col-sm-6 col-form-label">{{$i}}&nbsp;.&nbsp;{{$sample_type->sample_name}}</label>
                        <div class="form-check col-sm-3 m-auto">
                            <input class="form-check-input" type="radio" name="bulk_status[{{$sample_type->sample_id}}]" id="statusPass{{$sample_type->sample_id}}" onclick="commentRender(this.id, {{$sample_type->sample_id}})" value="1" <?php print(($count=='0'||$o_status=='1'||$f_flag)?'disabled':'') ?> <?php print($o_status=='1'? 'checked':'') ?>>
                            <label class="form-check-label" for="statusPass{{$sample_type->sample_id}}">Pass</label>
                        </div>
                        <div class="form-check col-sm-3 m-auto">
                            <input class="form-check-input" type="radio" name="bulk_status[{{$sample_type->sample_id}}]" id="statusFail{{$sample_type->sample_id}}" onclick="commentRender(this.id, {{$sample_type->sample_id}})" value="0" <?php print(($count=='0'||$o_status=='1'||$f_flag)?'disabled':'') ?> >
                            <label class="form-check-label" for="statusFail{{$sample_type->sample_id}}">Fail</label>
                        </div>
                    </div>
                    <div class="comment"></div>
                </div>
                <hr>
                @php
                    $i++;
                @endphp
            @endforeach
        @endif

    </div>
    {{-- history part --}}
    <div class="col-4" style="max-height: 75vh;overflow-x: hidden; overflow-y: auto;">
        @if ($data->sample_types ==2 || $data->sample_types ==3)
            @php
                $dev=$dev_data['development_data']->groupBy('role')??null;
            @endphp
            @if (isset($dev))
                @foreach ($dev as $key=>$item)
                    <div class="col-sm-12">
                        <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                            <div class="panel-heading d-flex justify-content-between">
                                    @if ($key==1)
                                        <h6 >Material Status</h6>
                                    @elseif ($key==2)
                                        <h6 >Production Status</h6>
                                    @elseif ($key==3)
                                        <h6 >Dispatch to Buyer</h6>
                                    @elseif ($key==4)
                                        <h6 >Send to Test</h6>
                                    @elseif ($key==5)
                                        <h6 >Test Status</h6>
                                    @elseif ($key==6)
                                        <h6 >Buyer Status</h6>
                                    @endif
                            </div>
                            <div class="panel-body">
                                <ul class="iq-timeline">
                                    @if(count($item) > 0)
                                        @foreach ($item as $status)
                                            @php
                                                $fail_color_status=false;
                                                if($status->status!='1'){
                                                    $fail_color_status=true;
                                                }
                                            @endphp
                                            <li <?php print($fail_color_status?'style="color: red;"':''); ?>>
                                                <div class="timeline-dots" <?php print($fail_color_status?'style="border: 3px solid red;"':''); ?>></div>
                                                <h6 class="float-left mb-1" <?php print($fail_color_status?'style="color: red;"':''); ?>>
                                                    @if ($key==1)
                                                        {{($status->status=='1')?'Available':'Unavailable'}}
                                                    @elseif ($key==2)
                                                        @if($status->status=='1')
                                                            Completed
                                                        @elseif ($status->status=='0')
                                                            Incomplete
                                                        @else
                                                            Return
                                                        @endif
                                                    @elseif ($key==3)
                                                        @if($status->status=='1')
                                                            Sent
                                                        @elseif ($status->status=='0')
                                                            Not Sent
                                                        @else
                                                            Return
                                                        @endif
                                                    @elseif ($key==4)
                                                        @if($status->status=='1')
                                                            Sent
                                                        @elseif ($status->status=='0')
                                                            Not Sent
                                                        @else
                                                            Return
                                                        @endif
                                                    @else
                                                        {{($status->status==1)?'Pass':'Fail'}}
                                                    @endif
                                                </h6>
                                                <small class="float-right mt-1">{{date('d F, Y',strtotime($status->created_at))}}</small>
                                                <div class="d-inline-block w-100">
                                                    <p>{{$status->comment}}</p>
                                                </div>
                                            </li>
                                        @endforeach
                                    @else
                                        <center>No logs found </center>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endif

        @if ($data->sample_types ==1 || $data->sample_types ==3)
            @php
                $bulk_p=$bulk_data['bulk']->where('role',1)??null;
                $bulk_o=$bulk_data['bulk']->where('role',2)->groupBy('sample_name')??null;
            @endphp
            @if (isset($bulk_p))
                <div class="col-sm-12">
                    <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                        <div class="panel-heading d-flex justify-content-between">
                                <h6 >Production Status</h6>
                        </div>
                        <div class="panel-body">
                            <ul class="iq-timeline">
                                @if(count($bulk_p) > 0)
                                    @foreach ($bulk_p as $status)
                                        @php
                                            $fail_color_status=false;
                                            if($status->status!='1'){
                                                $fail_color_status=true;
                                            }
                                        @endphp
                                        <li <?php print($fail_color_status?'style="color: red;"':''); ?>>
                                            <div class="timeline-dots" <?php print($fail_color_status?'style="border: 3px solid red;"':''); ?>></div>
                                            <h6 class="float-left mb-1" <?php print($fail_color_status?'style="color: red;"':''); ?>>
                                                @if($status->status=='1')
                                                    Completed
                                                @elseif ($status->status=='0')
                                                    Incomplete
                                                @else
                                                    Return
                                                @endif
                                            </h6>
                                            <small class="float-right mt-1">{{date('d F, Y',strtotime($status->created_at))}}</small>
                                            <div class="d-inline-block w-100">
                                                <p>{{$status->comment}}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                @else
                                    <center>No logs found </center>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            @if (isset($bulk_o))
                @foreach ($bulk_o as $key=>$status)
                    <div class="col-sm-12">
                        <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                            <div class="panel-heading d-flex justify-content-between">
                                    <h6 >{{$key}}</h6>
                            </div>
                            <div class="panel-body">
                                <ul class="iq-timeline">
                                    @if(count($status) > 0)
                                        @foreach ($status as $item)
                                            @php
                                                $fail_color_status=false;
                                                if($item->status!='1'){
                                                    $fail_color_status=true;
                                                }
                                            @endphp
                                            <li <?php print($fail_color_status?'style="color: red;"':''); ?>>
                                                <div class="timeline-dots" <?php print($fail_color_status?'style="border: 3px solid red;"':''); ?>></div>
                                                <h6 class="float-left mb-1" <?php print($fail_color_status?'style="color: red;"':''); ?>>{{$item->status=='1'?'Pass':'Fail'}}</h6>
                                                <small class="float-right mt-1">{{date('d F, Y',strtotime($item->created_at))}}</small>
                                                <div class="d-inline-block w-100">
                                                    <p>{{$item->comment}}</p>
                                                </div>
                                            </li>
                                        @endforeach
                                    @else
                                        <center>No logs found </center>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endif
    </div>
</div>
