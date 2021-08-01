<template>
	<div>
        <div class="pageload" v-if="loader==true">
            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
        </div>
		<table v-else class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;font-size:13px;display: block;overflow-x: auto;white-space: nowrap;" cellpadding="2" cellspacing="0" border="1" align="center">
            <thead>
                <tr>
                    <th width="10%">Date</th>
                    <th width="20%">Attendance Status</th>
                    <th width="10%">Floor</th>
                    <th width="8%">Line</th>
                    <th width="10%">Shift</th>
                    <th width="12%">In Time</th>
                    <th width="12%">Out Time</th>
                    <th width="8%">OT Hour</th>
                    <th width="10%">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="jobcard.info.totalDay === 0">
                    <td colspan="9" class="text-center">No Record Found!</td>
                </tr>
                <template v-else v-for="(i) in range(jobcard.info.firstDayMonth, jobcard.info.lastDayMonth)">
                  <tr v-if="jobcard.specialAttDate[i]">
                    <td>{{ i }}</td>
                    <td class="bg-dark text-white">Present</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                      <p v-if="jobcard.specialAttDate[i].in_time != '' && jobcard.specialAttDate[i].in_time != null">
                        <input type="text" class="friday form-control" name="intime" :value="jobcard.specialAttDate[i].in_time | moment('HH:mm:ss') ">
                      </p>
                      <p v-else>-</p>
                    </td>
                    <td>
                      <p v-if="jobcard.specialAttDate[i].out_time != ''">
                        <input type="text" class="friday form-control" name="outtime" :value="jobcard.specialAttDate[i].out_time | moment('HH:mm:ss') ">
                      </p>
                      <p v-else>-</p>
                    </td>
                    <td>
                        {{ $helpers.numberToTimeClockFormat(jobcard.specialAttDate[i].ot_hour) }}
                    </td>
                    <td>
                        
                    </td>
                  </tr>
                  <viewSingleCard :card="jobcard" :date="i" :mode="'edit'"></viewSingleCard>
                </template>
            </tbody>
            <tfoot style="border-top:2px double #999">
                <tr>
                    <th style="text-align:right">Total present</th>
                    <th>{{ jobcard.info.totalPresent }}</th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th style="text-align:right">Total Over Time</th>
                    <th>
                      <b v-if="jobcard.info.as_ot === '1'">{{ $helpers.numberToTimeClockFormat(jobcard.info.otHour) }}</b>
                      <b v-else>-</b>
                    </th>
                    <td v-if="jobcard.lock === 0 && jobcard.info.as_status === '1'">
                        <button class="btn btn-outline-primary pull-right" @click="formSave()" type="button">
                          <i class="ace-icon fa fa-check bigger-110"></i> Save
                        </button>
                    </td>
                </tr>
            </tfoot>
        </table>
	</div>
</template>
<script>
    import moment from 'moment'
    import viewSingleCard from './ViewSingleCard';
    
    export default {
        name: "job-card-edit",
        data() {
          return {
            fields: {
                month_year:'',
                associate:'',
            },
            associates:[],
            errors: {},
            //jobcard: [],
            loader:true
          }
        },
        props:['params', 'jobcard'],
        components:{
          viewSingleCard
        },
        methods:{
            range : function (startDate, endDate) {
              var now = startDate, dates = [];
      
              while(moment(startDate) <= moment(endDate)){
                dates.push(startDate);
                startDate = moment(startDate).add(1, 'days').format("YYYY-MM-DD");
              }
              return dates;
            },
            formSave(){
                let totalRow = ($(".single_date").length) - 1;
                if($(".single_date").length > 0){
                    $('.app-loader').show();
                }
                $(".single_date").each((i, element) => {
                    setTimeout(() => {
                        $(element).click()
                        if(i === totalRow){
                            this.salaryProcess()
                        }
                    }, i * 300);
                });
            },
            salaryProcess(){
                setTimeout(() => {
                    let self = this;
                    axios.post('/hr/operation/individual-salary-process', {
                        info: self.jobcard.info
                    })
                    .then(response => {
                        $('.app-loader').hide();
                        if(response.data.type === 'success'){
                            self.jobcard.info.otHour = response.data.value.otCount;
                            self.jobcard.info.totalAbsent = response.data.value.absentCount;
                            self.jobcard.info.totalPresent = response.data.value.presentCount;
                        }
                        $.notify(response.data.message, response.data.type);
                    })
                    .catch(error => {
                        console.log(error)
                    })
                },400);
            }
        },
        mounted(){
            this.loader = true;
            setTimeout(() => this.loader = false, 200);
        }
    }
</script>