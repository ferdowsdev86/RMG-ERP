<template>
	<div>
		<div class="panel panel-info">
          <div class="panel-body">
            <div class="row">
                <div class="col data-indexing" id="data-indexing" style="position:relative">
                    <div class="row">
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.unit_id" :options="attributes.units" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit" @input="onChangeProcess()">
                                    <template slot="option.hr_unit_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.hr_unit_short_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                              <label for="unit">Unit</label>
                            </div>
                        </div>
                        
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="from_date" v-model="fields.from_date" placeholder="YYYY-MM-DD" required="required" @input="onChangeProcess()" :max="attributes.max_date" autocomplete="off" />
                              <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="to_date" v-model="fields.to_date" placeholder="YYYY-MM-DD" required="required" @input="onChangeProcess()" :max="attributes.max_date" autocomplete="off" />
                              <label for="to_date">To Date</label>
                            </div>
                        </div>
                        
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="setBill" :options="attributes.bill_type" label="name" :reduce="name=>name" placeholder="Choose Bill..." id="bill_type" @input="onChangeProcess()">
                                </v-select>
                              <label for="bill_type">Bill Type</label>
                            </div>
                        </div>
                        <div class="col-2 pr-0" v-if="fields.unit_id == 2 || fields.unit_id == 1 || fields.unit_id == 3">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.billing_time" :options="billing_time" placeholder="Choose..." label="label" :reduce="(report_type) => report_type.key" required id="billing-time">
                                </v-select>
                                <label for="billing-time">Category</label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group">
                              <button @click="generate()" class="btn btn-primary nextBtn btn-lg pull-right" type="button" id="unitFromBtn"><i class="fa fa-search"></i> Process</button>
                            </div>
                        </div>
                        <div class="col-10 pr-0">
                            <div class="form-group has-float-label select-search-group mb-0 booking_no">
                                <v-select class="auto-width-select" multiple taggable v-model="fields.exclusion" placeholder="Enter remove associates..." @paste.native="handlePaste" />
                                <label for="font-weight-bold"> <b class="text-dark">Exclude Associate</b> </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group has-float-label has-required select-search-group mb-0 booking_no">
                                <a class="btn btn-sm btn-danger" @click="clearExclude"><i class="fa fa-close"></i> Clear</a>
                            </div>
                        </div> 
                    </div>
                    <div class="row" v-if="initialFlag">
                        <div style="position: absolute; width: 100%; height: 100%; top: -8px; left: -8px; background: #000; opacity: 0.2; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col data-process-section" id="data-processing" v-if="resultFlag">
                    <div class="panel panel-success">
                        <div class="panel-heading"><h6>Data Process - {{ setBill.name }} Bill Generate {{ fields.from_date }} TO {{ fields.to_date }}</h6></div>
                        <div class="panel-body" style="background: #fbfbfb;">
                            <div class="msg" id="top-msg">
                                <template v-for="item in process">
                                    <div v-if="item.flag" :class="'alert alert-'+item.status">
                                        <span class="alert-icon-sm">
                                            <i v-if="item.status == 'info'" class="fa fa-angle-double-right"></i>
                                            <i v-if="item.status == 'warning'" class="fa fa-refresh fa-spin"></i>
                                            <i v-if="item.status == 'success'" class="fa fa-check"></i>
                                            <i v-else class="fa fa-exclamation-triangle"></i>
                                        </span>
                                        <div class="notification-info">
                                            <h5 class=""> {{ item.name }} Process - {{ item.message }}
                                            </h5>
                                        </div>
                                    </div>
                                </template>
                                <hr>
                                <div class="notification-info">
                                    <h5 class=""> {{ resultMsg }}</h5>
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
		name: 'BillInitial',
		data() {
			return {
				url: window.location.origin,
                initialFlag: false,
                resultFlag: false,
				dateArray: [],
                process:[],
                setBill:{},
                resultMsg: '',
                billing_time: [
                    { key: 0, label: "Regular" },
                    { key: 1, label: "Ramadan" },
                    { key: 2, label: "Ramadan General" },
                ],
				fields:{
					unit_id: '',
					bill_type: '',
					from_date: '',
					to_date: '',
                    exclusion: [],
                    billing_time: 0
				}
			}
		},
		props:['attributes'],
		created(){
			this.fields.from_date = this.attributes.from_date;
			this.fields.to_date = this.attributes.to_date;
		},
		methods:{
            onChangeProcess(){
                this.resultMsg = '';
                if(parseInt(this.fields.unit_id) < 1 || typeof this.setBill.id === 'undefined'){
                    return ;
                }
                this.fields.bill_type = this.setBill.id;
                if(this.fields.bill_type == 4) {
                    this.process = [
                        {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                        {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                        {'flag':false, 'name': 'Generate Bill', 'status':'warning', 'value':3, 'message':'Processing'},
                    ];
                    return ;
                }
                if(this.fields.unit_id == 1 || this.fields.unit_id == 10){
                    if(this.setBill.id == 1 || this.setBill.id == 2 || this.setBill.id == 5){
                        this.process = [
                            {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                            {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill', 'status':'warning', 'value':3, 'message':'Processing'},
                        ];
                    }else{
                        this.process = [
                            {'flag':true, 'name': 'Not Yet', 'status':'danger', 'message':'Not Develop'},
                        ];
                    }
                }else if(this.fields.unit_id == 3){
                    if(this.setBill.id == 1 || this.setBill.id == 5){
                        this.process = [
                            {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                            {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 05:30:00', 'status':'warning', 'value':3, 'time':'05:30:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 06:30:00', 'status':'warning', 'value':3, 'time':'06:30:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 07:00:00', 'status':'warning', 'value':3, 'time':'07:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 08:00:00', 'status':'warning', 'value':3, 'time':'08:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 09:00:00', 'status':'warning', 'value':3, 'time':'09:00:00', 'message':'Processing'},
                        ];
                    }else if(this.setBill.id == 2){
                        this.process = [
                            {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                            {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill', 'status':'warning', 'value':3, 'message':'Processing'},
                        ];
                    }else{
                        this.process = [
                            {'flag':true, 'name': 'Not Yet', 'status':'danger', 'message':'Not Develop'},
                        ];
                    }
                }else if(this.fields.unit_id == 2){
                    if(this.setBill.id == 1){
                        this.process = [
                            {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                            {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 06:00:00', 'status':'warning', 'value':3, 'time':'06:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 06:30:00', 'status':'warning', 'value':3, 'time':'06:30:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 07:00:00', 'status':'warning', 'value':3,'time':'07:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 07:30:00', 'status':'warning', 'value':3,'time':'07:30:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 08:00:00', 'status':'warning', 'value':3,'time':'08:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 09:00:00', 'status':'warning', 'value':3,'time':'09:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 11:00:00', 'status':'warning', 'value':3,'time':'11:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 14:00:00', 'status':'warning', 'value':3,'time':'14:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 15:00:00', 'status':'warning', 'value':3,'time':'15:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Updated Special Category Bill', 'value':4,'status':'warning', 'message':'Processing'},
                        ];
                    }else if(this.setBill.id == 5){
                        this.process = [
                            {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                            {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 06:00:00', 'status':'warning', 'value':3, 'time':'06:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 06:30:00', 'status':'warning', 'value':3, 'time':'06:30:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 07:00:00', 'status':'warning', 'value':3,'time':'07:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 07:00:00', 'status':'warning', 'value':3,'time':'07:30:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 08:00:00', 'status':'warning', 'value':3,'time':'08:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 09:00:00', 'status':'warning', 'value':3,'time':'09:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 11:00:00', 'status':'warning', 'value':3,'time':'11:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 14:00:00', 'status':'warning', 'value':3,'time':'14:00:00', 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill - 15:00:00', 'status':'warning', 'value':3,'time':'15:00:00', 'message':'Processing'},
                        ];
                    }else if(this.setBill.id == 2){
                        this.process = [
                            {'flag':true, 'name': 'Initial', 'status':'info', 'value':1, 'message':'Processing'},
                            {'flag':false, 'name': 'Remove if already generate Bill', 'status':'warning', 'value':2, 'message':'Processing'},
                            {'flag':false, 'name': 'Generate Bill', 'status':'warning', 'value':3, 'message':'Processing'},
                        ];
                    }else{
                        this.process = [
                            {'flag':true, 'name': 'Not Yet', 'status':'danger', 'message':'Not Develop'},
                        ];
                    }
                }
            },
			generate(){
                this.resultMsg = '';
				let flag = 0;
                if(this.fields.unit_id === ''){
                    $.notify("Unit is required!", 'error');
                    flag = 1;
                }
                if(this.fields.bill_type === ''){
                    $.notify("Bill is required!", 'error');
                    flag = 1;
                }
                if(this.fields.from_date === ''){
                    $.notify("From date is required!", 'error');
                    flag = 1;
                }
                if(this.fields.to_date === ''){
                    $.notify("To date is required!", 'error');
                    flag = 1;
                }

                if(flag === 0 && typeof this.process[0].value !== 'undefined'){
                    this.resultFlag = true;
                    this.initialFlag = true;
                	this.getProcessing(this.process[0], 0)
                }
			},
			getProcessing(processData, position){
                processData.status = 'warning';
                processData.flag = true;
                let data = {
                    'fields': this.fields,
                    'process': processData
                }
                axios.post(this.url+'/hr/operation/bill-generator-process', data)
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    processData.message = response.data.message;
                    processData.status = response.data.type;
                    if(response.data.type === 'success'){
                        // next process
                        this.nextProcess(parseInt(position+1));
                    }else{
                        this.resultMsg = 'Bill Process Not completed, please try again!';
                        this.initialFlag = false;
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                })
            },
            nextProcess(position){
                if(typeof this.process[position] !== 'undefined'){
                    this.getProcessing(this.process[position], position)
                }else{
                    this.resultMsg = 'Bill Process completed successfully';
                    this.initialFlag = false;
                }
            },
            handlePaste(e) {
                e.preventDefault();

                if (!Array.isArray(this.fields.exclusion)) {
                    this.fields.exclusion = [];
                }

                const pastedText = (e.clipboardData || window.clipboardData).getData('text');

                const values = pastedText
                    .split(/\r?\n|\t|,/)
                    .map(v => v.trim())
                    .filter(v => v);

                values.forEach(val => {
                    if (!this.fields.exclusion.includes(val)) {
                        this.fields.exclusion.push(val);
                    }
                });
            },
            clearExclude() {
                this.fields.exclusion = [];
            }
		}
	}
</script>

<style scoped>
    .alert-warning .alert-icon-sm {
      background-color: #e19b0b;
      border-color: #ffeeba;
    }
    .alert-primary .alert-icon-sm {
      background-color: #004085;
      border-color: #b8daff;
    }
    .alert-success .alert-icon-sm {
        background-color: #155724;
        border-color: #c3e6cb;
    }
    .alert-info .alert-icon-sm {
        background-color: #0c5460;
        border-color: #bee5eb;
    }
    .alert-danger .alert-icon-sm,.alert-error .alert-icon-sm{
        background-color: #721c24;
        border-color: #f5c6cb;
    }
    .alert-icon-sm {
      width: 25px;
      height: 25px;
      display: inline-block;
      border-radius: 100%;
    }
    .alert-icon-sm i {
      width: 25px;
      height: 25px;
      display: block;
      text-align: center;
      line-height: 25px;
      font-size: 15px;
      color: #FFF;
    }
</style>