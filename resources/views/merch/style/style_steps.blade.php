@push("css")
<style type="text/css">
    .steps-div{
        padding-bottom: 0px;
        padding-top: 15px;
        border-left: 0px solid #fff;
    }
    .steps>li.active .step, .steps>li.active:before, .steps>li.complete .step, .steps>li.complete:before{
        /* border-color: #039e08; */
        border-color: #089bab;

    }
    .steps>li:last-child:before {
    max-width: 50%;
    width: 50%;
}
    /* .step{
        transform: rotate(-48deg);
    } */
    li.a{
        text-decoration: none;
    }
    .title:hover{
        cursor: pointer;
        text-decoration: none;
    }

    @media print{
        li{
            display: none;
        }

    }
</style>
@endpush
<div class="steps-div">
    <ul class="steps" style="margin-left: 0">
    <?php
        $active = '';
        $url = url('merch/style-costing/'.$id);
    ?>

    @if(isset($data['bom']))
        @php
        $active = 'class=active';
        @endphp
    @else
        @php
            $active = '';
        @endphp
    @endif
        <li data-step="1"  {{$active}}>
            <a href="{{ $url }}" >
                <span class="step">1</span>
                <span class="title">Style BOM</span>
            </a>
        </li>

    @if(isset($data['costing']))
        @php
        $active = 'class=active';
        @endphp
    @else
        @php
        $active = '';
        @endphp

    @endif
    @if(!isset($data['bom']))
        @php
            $active = '';
        @endphp
    @endif

        <li data-step="2" {{$active}}>
            <a href="{{ $url }}" >
                <span class="step">2</span>
                <span class="title">Style Costing</span>
            </a>
        </li>

    @if($data['approval'] == 1)
        @php
        $active = 'class=active';
        $color = '#5293c4';
        $tooltip = '';
        @endphp
    @else
        @php
        $active = '';
        $tooltip = 'No Approval Request';
        $color = '#CED1D6';
        @endphp
    @endif

    @if(!isset($data['costing']))
        @php
            $active = '';
            $tooltip = 'Add Costing First';
        @endphp
    @endif

        <li data-step="3" {{$active}} >
            <a href="{{ $url }}" >
                <span class="step" style="border-color: {{$color}}; "> 3 </span>
                <span class="title" rel='tooltip' data-tooltip='{{$tooltip}}' data-tooltip-location='top'>Costing Approval</span>
            </a>
        </li>
    </ul>
</div>
