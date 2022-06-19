<div class="col-12" style="max-height: 85vh;overflow-x: hidden; overflow-y: auto;">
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
