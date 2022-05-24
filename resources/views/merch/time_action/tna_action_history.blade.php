<div class="col-md-12">
    <h5 class="text-center font-weight-bold bg-primary" style="width: 120px;margin:0 auto 15px auto;">History</h5>
    @if(!$histories->isEmpty())
    <ul class="speciality-list m-0 p-0">
        @foreach($histories as $history)
            @php
            $user = $history->user->name;
            $action_date = $history->action_date;
            $new_date = '';
            $target_date = $history->order_tna_action->action_date;
            if($history->action_status == 1){
                $label = 'Complete';
                $color = 'iq-bg-success';
                $icon = 'la-check-circle';
                
            }elseif($history->action_status == 3){
                $label = 'Late';
                $color = 'iq-bg-danger';
                $icon = 'la-times-circle';
            }else{
                $label = 'New Date Given';
                $color = 'iq-bg-warning';
                $icon = 'la-clock';
                $new_date = $history->action_date;
            }
            @endphp
            <li class="d-flex mb-4 align-items-center">
            <div class="user-img img-fluid">
                <a href="#" class="{{ $color }}">
                    <i class="las f-18 {{$icon}}"></i>
                </a>
            </div>
            <div class="media-support-info ml-3">

                <h6 style="text-transform:uppercase;">{{ $label }}</h6>
                <h6  style="text-transform:capitalize !important;">Done By: {{ $user }}
                    <small class="float-right mt-1" style="font-size:9px;">{{ date('d-m-Y h:i A',strtotime($history->created_at)) }}</small>
                </h6>
                <h6  style="text-transform:capitalize !important;">
                    @if($new_date)
                    <span class="mt-1" style="font-size:9px;">Previous Date: {{ date('d-m-Y',strtotime($target_date))  }}</span><br>
                    <span class="mt-1" style="font-size:9px;">Changed Date: {{ date('d-m-Y',strtotime($new_date))  }}</span>
                    @else   
                    <span class="mt-1" style="font-size:9px;">Target Date: {{ date('d-m-Y',strtotime($history->order_tna_action->actual_date ? $history->order_tna_action->actual_date : $target_date))  }}</span><br>
                    <span class="mt-1" style="font-size:9px;">Complete Date: {{ date('d-m-Y',strtotime($action_date))  }}</span>
                    @endif
                </h6>
                @if($history->comment != null)
                <span class="mb-0">
                <blockquote style="padding: 0 5px;">{{ $history->comment }}</blockquote>
                </span>
                @endif
            </div>
            </li>
        @endforeach
    </ul>
    @else
    <p class='text-danger text-center'>No History Available!</p>
    @endif
</div>