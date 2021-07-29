<template>
	<tr>
        <td>
            {{ attDate }}
        </td>
        <td :class="[{ 'text-white': bgColor != 'bg-default'}, bgColor]">
            
            <span v-if="card.info.as_status !== '1' && card.info.as_status !== 6 && date === card.info.lastDayMonth && (card.info.as_status_date | moment('YYYY-MM')) == card.yearMonth" class="label label-danger">{{ card.as_status_name }}</span>
            <span v-else>{{ attStatus }}</span>
            
            <span v-if="late_status === 1" style="height: auto;float:right;" class="label label-warning pull-right">Late</span>

            <span v-if="remarks !== ''" style="height: auto;float:right;" class="label label-danger pull-right">{{ remarks }} </span>
            
            <span v-if="date == card.info.lastDayMonth && (card.info.as_doj | moment('YYYY-MM')) == card.yearMonth" style="height: auto;float:right;" class="label label-danger pull-right">Joining</span>
            
            <span v-if="Object.keys(card.generalDate).includes(date)" style="height: auto;float:right;" class="label label-warning pull-right">Weekend-General</span>
            
            <span v-if="Object.keys(card.otPresentDate).includes(date) && card.info.as_ot === '1'" style="height: auto;float:right;" class="label label-warning pull-right">OT</span>

        </td>
        <td>
            {{ floor }}
        </td>
        <td>
            {{ line }}
        </td>
        <td>
            <input v-if="mode === 'edit'" class="intime manual form-control" :id="'intime-'+date" type="text" v-model="intime" placeholder="HH:mm:ss" autocomplete="off" :disabled="attDisable" v-on:change="onchangeTime($event)">
            <p v-else>
                {{ intime }}
            </p>
        </td>
        <td>
            <input v-if="mode === 'edit'" class="outtime manual form-control" :id="'outtime-'+date" type="text" v-model="outtime"  placeholder="HH:mm:ss"  autocomplete="off" :disabled="attDisable" v-on:change="onchangeTime($event)">
            <p v-else>
                {{ outtime }}
            </p>
        </td>
        <td>
            {{ ot }}
        </td>
        <td v-if="mode === 'edit'">
            <button v-if="saveMode === true" class="btn btn-outline-primary btn-sm single_date" type="button" @click="singleSave(date)">
              <i class="ace-icon fa fa-check bigger-110"></i>
            </button>
            <button v-if="attDisable === false" class="btn btn-outline-success pull-right btn-sm" type="button">
              <i class="ace-icon fa fa-undo bigger-110"></i>
            </button>
        </td>
    </tr>
</template>

<script>
    import moment from 'moment'
    export default {
        name: "Job-Card-View-Single",
        data() {
          return {
            moment: moment,
            attDate: this.date,
            attStatus:'Absent',
            bgColor:'bg-danger',
            intime:'-',
            outtime:'-',
            ot:'-',
            late_status:0,
            remarks:'',
            floor:'',
            line:'',
            loader:true,
            attDisable:false,
            saveMode:false
          }
        },
        props:['card', 'date', 'mode'],
        methods:{
            timeCardPreview(){
                let data = this.card;
                let self = this;
                data.lineId = data.info.as_line_id??'';
                data.floorId = data.info.as_floor_id??'';
                if(Object.keys(data.leaveDate).includes(self.date)){
                    self.attStatus = data.leaveDate[self.date];
                    self.bgColor = 'bg-primary';
                    self.attDisable = true;
                }else if(Object.keys(data.holidayDate).includes(self.date)){
                    self.attStatus = data.holidayDate[self.date] == null?'Weekend':data.holidayDate[self.date];
                    self.bgColor = 'bg-warning';
                    self.attDisable = true;
                }else if(Object.keys(data.outsideDate).includes(self.date)){
                    self.attStatus = data.outsideDate[self.date] == 'WFHOME'?'Work From Home':data.outsideDate[self.date];
                    self.bgColor = 'bg-success';
                    self.attDisable = true;
                }else if(Object.keys(data.presentDate).includes(self.date)){
                    self.attStatus = "Present";
                    self.bgColor = 'bg-default';
                    self.attDisable = false;
                    if(data.presentDate[self.date].in_time != null && data.presentDate[self.date].in_time != '' && data.presentDate[self.date].remarks != 'DSI'){
                        self.intime = moment(data.presentDate[self.date].in_time).format('HH:mm:ss');
                    }
                    if(data.presentDate[self.date].out_time != null && data.presentDate[self.date].out_time != ''){
                        self.outtime = moment(data.presentDate[self.date].out_time).format('HH:mm:ss');
                    }
                    self.ot = 0;
                    if(data.info.as_ot === '1'){
                        self.ot = this.$helpers.numberToTimeClockFormat(data.presentDate[self.date].ot_hour);
                    }
                    if(data.presentDate[self.date].late_status === '1'){
                        self.late_status = 1;
                    }

                    if(data.presentDate[self.date].remarks === 'HD'){
                        self.remarks = 'Half Day';
                    }

                    if(data.presentDate[self.date].line_id != null){
                        data.lineId = data.presentDate[self.date].line_id??'';
                        data.floorId = data.line[data.lineId].hr_line_floor_id??'';
                    }
                }

                if(data.floor[data.floorId]){
                    self.floor = data.floor[data.floorId].hr_floor_name;
                }
                if(data.line[data.lineId]){
                    self.line = data.line[data.lineId].hr_line_name;
                }
            },
            onchangeTime(e){
                this.saveMode = true;
            },
            singleSave(date){
                console.log(date)
            }
            
        },
        mounted(){
          this.timeCardPreview();
        }
    }
</script>