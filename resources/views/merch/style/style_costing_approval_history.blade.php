<div class="col-md-12 px-0">
    @if(!$costing_history->isEmpty())
    <ul class="speciality-list m-0 p-0">
        @foreach($costing_history as $history)
            @php
            $user = $history->user_name;
            if($history->status == 1){
                $color = 'iq-bg-success';
                $icon = 'la-check-circle';
            }elseif($history->status == 2){
                $color = 'iq-bg-danger';
                $icon = 'la-times-circle';
            }else{
                $color = 'iq-bg-warning';
                $icon = 'la-clock';
                $user = $history->notified_users;
            }
            @endphp
            <li class="d-flex mb-4 align-items-center">
            <div class="user-img img-fluid">
                <a href="#" class="{{ $color }}">
                    <i class="las f-18 {{$icon}}"></i>
                </a>
            </div>
            <div class="media-support-info ml-3">

                <h6 style="text-transform:uppercase;font-size:10px;">
                {{$history->label_name}}
                <small class="float-right mt-1" style="font-size:9px;">{{ ($history->status == 0) ? date('d-m-Y h:i A',strtotime($history->created_at)) : date('d-m-Y h:i A',strtotime($history->updated_at)) }}</small>
                </h6>
                <h6  style="text-transform:capitalize !important;font-size:10px;">- {{ $user }}</h6>
                @if($history->comment != null)
                <span class="mb-0">
                <blockquote style="padding: 0 5px;font-size:10px;">{{ $history->comment }}</blockquote>
                </span>
                @endif
            </div>
            </li>
        @endforeach
    </ul>
    @else
    <p class='text-danger text-center'>No Costing History Available!</p>
    @endif
</div>
