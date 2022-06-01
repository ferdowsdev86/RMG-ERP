@extends('merch.layout')
@section('title', 'TNA Report One')

@push('css')
<style type="text/css">
.relative{
    position: relative;
}
.absolute{
    position: absolute;
}
.order-title{
    width: 280px;
    background: #333;
    color: white;
    text-align: center;
    margin: 0 auto;
    border-radius: 5px;
    border: 5px solid white;
    box-shadow: 0 0px 2px rgba(0,0,0,0.5);
}
.line{
    background-color: #333;border-radius: 5px;
}

.hline{
    height: 23px;
    width: 82%;
    z-index:11;
}
.mt-100{margin-top:100px;}
.line-mb{
    margin: 0 auto 189px auto;
}

/************* Start :: Light Box **************/
.light-box{
    position: absolute;
    top: -55px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.bulb{
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: 5px solid #fff;
    box-shadow: 0 0px 3px rgba(0,0,0,0.5);
    cursor: pointer;
}
.handle{
    width: 5px;
    height: 25px;
    background: #333;
}
ul.color-bar {
    list-style: none;
    display: flex;
    height: auto;
    padding: 10px;
    margin: 5px auto;
    justify-content: center !important;
}

.color-bar li {
    display: contents !important;
    height: 30px !important;
    margin-bottom: 5px;
    display: flex;
    justify-content: center;
    align-items: center;
}

span.color-label {
    width: 40px;
    display: block;
    height: 30px !important;
    float: left;
    margin: 0 5px;
    border-radius: 50%;
    cursor: pointer;
}
.color-bar li .bg-success:hover,.bg-success.active{
    box-shadow: 0 0 5px 5px rgba(49, 192, 44, 1);
}
.color-bar li .bg-warning:hover,.bg-warning.active{
    box-shadow: 0 0 5px 5px rgba(252, 158, 91, 1);
}
.color-bar li .bg-danger:hover,.bg-danger.active{
    box-shadow: 0 0 5px 5px rgba(242, 99, 97, 1);
}

/************* Start :: Light Box **************/

@keyframes growProgressBar {
  0%, 33% { --pgPercentage: 0; }
  100% { --pgPercentage: var(--value); }
}

@property --pgPercentage {
  syntax: '<number>';
  inherits: false;
  initial-value: 0;
}

div[role="progressbar"] {
  --size: 235px;
  --fg: #333;
  --bg: #fff;
  --pgPercentage: var(--value);
  animation: growProgressBar 3s 1 forwards;
  width: var(--size);
  height: var(--size);
  border-radius: 50%;
  display: grid;
  place-items: center;
  background: 
    radial-gradient(closest-side, white 80%, transparent 0 99.9%, white 0),
    conic-gradient(var(--fg) calc(var(--pgPercentage) * 1%), var(--bg) 0)
    ;
  font-family: Helvetica, Arial, sans-serif;
  font-size: calc(var(--size) / 5);
  color: var(--fg);
  z-index: 1;
  position: absolute;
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
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Time & Action </a>
                </li>

                <li class="active">TNA Report One</li>

                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" href="{{ url('merch/time_action/report_one') }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>

                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter" onclick="$('#right_modal_navbar').modal('show')">
                        <i class="fa fa-filter"></i>
                    </a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="page-content">
            <div class="">
                <div class="panel panel-info pb-5">
                    <div class="panel-body pb-5" id="panel-body-section">
                        <div class="row" id="content-section">
                            <div class="col-md-12">
                                <ul class="color-bar">
                                    <li><span class="color-label bg-success" onClick="toggleLightActiveInactive('success')" data-toggle="tooltip" data-placement="top" title="Complete" ></span></li>
                                    <li><span class="color-label bg-warning" onClick="toggleLightActiveInactive('warning')" data-toggle="tooltip" data-placement="top" title="Warning" ></span></li>
                                    <li><span class="color-label bg-danger" onClick="toggleLightActiveInactive('danger')" data-toggle="tooltip" data-placement="top" title="Late" ></span></li>
                                </ul>
                            </div>
                            <div class="col-sm-12">
                                <div class="col-md-12 pt-5">
                                    <h4 class="order-title">ORDER ID: 21SULEV002</h4>
                                </div>
                                <div class="responsive-timeline mt-100 relative col-md-12 px-0">
                                    <div class="line hline line_one line-mb relative">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                    <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;top:0;right:0;"></div>

                                    <div class="line hline line_two line-mb relative">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                    <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;top: 212px;left: 0;transform: rotate(180deg);"></div>
                                    <div class="line hline line_three relative line-mb">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                    <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;top: 424px;right: 0;"></div>
                                    <div class="line hline line_four line-mb relative">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                    <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;top: 636px;left: 0;transform: rotate(180deg);"></div>
                                    <div class="line hline line_five line-mb relative">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                    <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;top: 848px;right: 0;"></div>
                                    <div class="line hline line_six line-mb relative">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('js')
<script type="text/javascript">

</script>
@endpush