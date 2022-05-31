<template>
    <div id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        style="display: block;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg right-modal-width">
            <div class="modal-content">
                <div class="modal-header"><a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                        data-original-title="Back" class="view prev_btn" @click="hideModal"><i class="las la-chevron-left"></i></a>
                    <h5 id="modal-title-right" class="modal-title right-modal-title text-center" v-if="reportType === 'Style'">Style - {{ styleCode }} TNA Details</h5> 
                    <h5 id="modal-title-right" class="modal-title right-modal-title text-center" v-if="reportType === 'Order'">Order - {{ orderCode }} TNA Details</h5> 
                    <h5 id="modal-title-right" class="modal-title right-modal-title text-center" v-if="reportType === 'Style & Order'">Style - {{ styleCode }} and Order - {{ orderCode }} TNA Details</h5> 
                    <button
                        type="button" data-dismiss="modal" aria-label="Close" class="close" @click="hideModal"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <div id="content-result" class="modal-content-result">
                        <div class="panel">
                            <div class="panel-body pb-5" id="panel-body-section">
                                <div class="row" id="content-section">
                                    <div class="col-md-12">
                                        <ul class="color-bar">
                                            <li><span class="color-label bg-success" :class="light === 'bg-success' ? 'active' : ''" @click="toggleLightActiveInactive('bg-success')" data-toggle="tooltip" data-placement="top" title="Complete" ></span></li>
                                            <li><span class="color-label bg-warning" :class="light === 'bg-warning' ? 'active' : ''" @click="toggleLightActiveInactive('bg-warning')" data-toggle="tooltip" data-placement="top" title="Warning" ></span></li>
                                            <li><span class="color-label bg-danger" :class="light === 'bg-danger' ? 'active' : ''" @click="toggleLightActiveInactive('bg-danger')" data-toggle="tooltip" data-placement="top" title="Late" ></span></li>
                                        </ul>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="col-md-12 pt-5">
                                            <h4 class="order-title" v-if="reportType === 'Style' || reportType === 'Style & Order'">STYLE: {{ styleCode }}</h4>
                                            <h4 class="order-title" v-if="reportType === 'Order' || reportType === 'Style & Order'">ORDER: {{ orderCode }}</h4>
                                        </div>
                                        <div class="responsive-timeline mt-100 relative col-md-12 px-0">
                                            <template  v-if="tnaData.tna_actions.length > 0">
                                                <template v-for="(action_data,actionIndex) in tnaData.tna_actions">
                                                    <div class="line hline line_one line-mb relative" :key="actionIndex">
                                                        <template v-for="(data,index) in action_data">
                                                            <div class="light-box" :style="(actionIndex/2 == 0) ? {left: (index * 20)+'%',width:'20%'} : {right: (index * 20)+'%',width:'20%'}" :key="data.id">
                                                                <div class="bulb" :class="[data.bg_color,light === data.bg_color ? 'active' : '']"></div>
                                                                <div class="handle"></div>
                                                                <div style="margin-top: 25px;text-align:center;">{{ data.tna_library_name }}</div>
                                                                <div class="text-center" v-if="data.stage_date">Target Date: {{ data.stage_date }}</div>
                                                                <div class="text-center" v-if="data.action_date">Complete Date: {{ data.action_date }}</div>
                                                                <div class="text-center" v-if="data.status"> {{ data.status }}</div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <template v-if="tnaData.tna_actions.length > 1">
                                                        <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;" :style="(actionIndex/2 == 0) ? {top:(actionIndex*212)+'px',right:0} : {top: (actionIndex*212)+'px',left: 0,transform: 'rotate(180deg)'}" :key="((actionIndex+1)*212)"></div>
                                                        <!-- <div role="progressbar" v-if="actionIndex === 1" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"  :key="((actionIndex+2) * 11)" style="--value:50;"></div> -->
                                                    </template>
                                                    
                                                </template>
                                                
                                                    <!-- <div class="light-box" style="left:0;width:20%;">
                                                        <div class="bulb bg-success"></div>
                                                        <div class="handle"></div>
                                                        <div style="margin-top: 25px;text-align:center;">Completed</div>
                                                    </div>
                                                    <div class="light-box" style="left:20%;width:20%;">
                                                        <div class="bulb bg-warning"></div>
                                                        <div class="handle"></div>
                                                        <div style="margin-top: 25px;text-align:center;">Active</div>
                                                    </div>
                                                    <div class="light-box" style="left:40%;width:20%;">
                                                        <div class="bulb bg-warning"></div>
                                                        <div class="handle"></div>
                                                        <div style="margin-top: 25px;text-align:center;">Offset</div>
                                                    </div>
                                                    <div class="light-box" style="left:60%;width:20%;">
                                                        <div class="bulb bg-danger"></div>
                                                        <div class="handle"></div>
                                                        <div style="margin-top: 25px;text-align:center;">Late</div>
                                                    </div>
                                                    <div class="light-box" style="left:80%;width:20%;">
                                                        <div class="bulb bg-danger"></div>
                                                        <div class="handle"></div>
                                                        <div style="margin-top: 25px;text-align:center;">Late Day</div>
                                                    </div> -->
                                            </template>
                                            <template v-else>
                                                <div class="text-center text-danger">No Data Found</div>
                                            </template>

                                            <!-- <div class="line hline line_one line-mb relative">
                                                <div class="light-box" style="left:0;width:20%;">
                                                    <div class="bulb bg-success"></div>
                                                    <div class="handle"></div>
                                                    <div style="margin-top: 25px;text-align:center;">Completed</div>
                                                </div>
                                                <div class="light-box" style="left:20%;width:20%;">
                                                    <div class="bulb bg-warning"></div>
                                                    <div class="handle"></div>
                                                    <div style="margin-top: 25px;text-align:center;">Active</div>
                                                </div>
                                                <div class="light-box" style="left:40%;width:20%;">
                                                    <div class="bulb bg-warning"></div>
                                                    <div class="handle"></div>
                                                    <div style="margin-top: 25px;text-align:center;">Offset</div>
                                                </div>
                                                <div class="light-box" style="left:60%;width:20%;">
                                                    <div class="bulb bg-danger"></div>
                                                    <div class="handle"></div>
                                                    <div style="margin-top: 25px;text-align:center;">Late</div>
                                                </div>
                                                <div class="light-box" style="left:80%;width:20%;">
                                                    <div class="bulb bg-danger"></div>
                                                    <div class="handle"></div>
                                                    <div style="margin-top: 25px;text-align:center;">Late Day</div>
                                                </div>
                                            </div> -->

                                            <!-- <div role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="--value:50;top:0;right:0;"></div>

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
                                            </div> -->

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
</template>

<script>
export default {
    name:'TrafficLightModal',
    props:['tnaData','trafficLightReportType'],
    data() {
        return {
            styleCode:'',
            orderCode:'',
            light:'',
            reportType: '',
        }
    },
    methods:{
        hideModal()
        {
            this.$emit('hideModal','');
        },
        toggleLightActiveInactive(value)
        {
            if(this.light !== ''){
                (this.light === value) ? this.light = '' : this.light = value;
            }else{
                this.light = value;
            }
        }
    },
    mounted() {
        this.reportType = this.trafficLightReportType;
        this.styleCode = this.tnaData.stl_no;
        this.orderCode = this.tnaData.order_code;
        
    }
}
</script>

<style>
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
    width: 30px;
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