<div class="col-md-12 px-0">
    @if(count($bill_history) > 0)
    <ul class="speciality-list m-0 p-0">
        @foreach($bill_history as $history)
            @php
             $user = $history->name;
            if($history->status == 1){
                $color = 'iq-bg-warning';
                $icon = 'fa-paper-plane-o';
            }elseif($history->status == 2){
                $color = 'iq-bg-success';
                $icon = 'fa-check-circle';
            }elseif($history->status == 3){
                $color = 'iq-bg-danger';
                $icon = 'fa-times-circle';
            }else{
                $color = 'iq-bg-info';
                $icon = 'fa fa-paper-plane-o';
            }
            @endphp
            <li class="d-flex mb-4 align-items-center">
            <div class="user-img img-fluid">
                <a href="#" class="{{ $color }}">
                    <i class="fa {{$icon}}"></i>
                </a>
            </div>
            <div class="media-support-info ml-3">

                <h6 style="text-transform:uppercase;font-size:10px;">
                {{$history->message}}
                <small class="float-right mt-1 text-dark" style="font-size:9px;">{{ $history->date }}</small>
                </h6>
                <h6  style="text-transform:capitalize !important;font-size:10px;">- {{ $user }}</h6>
                @if($history->remarks)
                <span class="mb-0">
                <blockquote style="padding: 0 5px;font-size:10px;"><b>Remarks:</b> {{ $history->remarks }}</blockquote>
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
