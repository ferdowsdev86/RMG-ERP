<template>
	<div>
		<div class="panel panel-info">
          <div class="panel-body">
            <div class="data-indexing" id="data-indexing">
                <form id="form-action">
                    <div class="row">
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.unit" :options="attributes.units" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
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
                              <input type="date" class="report_date form-control" id="from_date" v-model="fields.from_date" placeholder="YYYY-MM-DD" required="required" :max="attributes.max_date" autocomplete="off" />
                              <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="to_date" v-model="fields.to_date" placeholder="YYYY-MM-DD" required="required" :max="attributes.max_date" autocomplete="off" />
                              <label for="to_date">To Date</label>
                            </div>
                        </div>
                        
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.bill_type" :options="attributes.bill_type" label="name" :reduce="name=>name.id" placeholder="Choose Bill..." id="bill_type">
                                    <template slot="option.id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                              <label for="bill_type">Bill Type</label>
                            </div>
                        </div>
                        <div class="col-2 pr-0 hide">
                            <div class="form-group has-float-label has-required select-search-group">
                                <select name="shift_time" class="form-control capitalize select-search" id="shift_time" required="">
                                    
                                </select>
                              <label for="shift_time">Shift Time</label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group">
                              <button @click="generate()" class="btn btn-primary nextBtn btn-lg pull-right" type="button" id="unitFromBtn"><i class="fa fa-search"></i> Process</button>
                            </div>
                        </div>  
                    </div>
                </form>
            </div>
            <div class="data-process-section" id="data-processing" style="display:none">
                <div class="panel panel-success">
                    <div class="panel-heading"><h6>Data Process</h6></div>
                    <div class="panel-body" style="background: #fbfbfb;">
                        <div class="msg" id="top-msg">
                            <div class="alert alert-warning ">
                                <span class="alert-icon"><i class="fa fa-refresh fa-spin"></i></span>
                                <div class="notification-info">
                                    <h5 class=""><b id="unitName"></b> Data is being processed! Please don't close this page</h5>

                                </div>
                            </div>
                        </div>
                        <div class="att_status_section row" id="progressbar-box">
                            <div class="col-sm-1">
                                <img class="img-responsive" :src="url+'assets/img/loader-box.gif'" style="max-width: 64px;" alt="Synchronizing..." />
                            </div>
                            <div class="col-sm-11">
                                <div class="process_section" >
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-info progress-bar-striped active" id="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
                                          0%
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
        <div class="panel panel-info">
            <div class="panel-heading file-processing-log ">
                <h2 class="panel-title">
                    <a>
                        <i class="bigger-110 ace-icon fa fa-angle-right" data-icon-hide="ace-icon fa fa-angle-down" data-icon-show="ace-icon fa fa-angle-right"></i>
                        &nbsp;Log
                    </a>
                    <!-- <a class="btn btn-info btn-sm pull-right">
                        <i class="bigger-110 ace-icon fa fa-print"></i>
                    </a> -->
                </h2>
            </div>

            <div class="panel-body" >
                <div class="panel-body">
                    <div id="log-section"> {{ logs }}</div>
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
				dateArray: [],
				logs: '',
				fields:{
					unit: '',
					bill_type: '',
					from_date: '',
					to_date: '',
					type: '',
				}
			}
		},
		props:['attributes'],
		created(){
			this.fields.from_date = this.attributes.from_date;
			this.fields.to_date = this.attributes.to_date;
			this.fields.type = this.attributes.type;
		},
		methods:{
			generate(){
				this.logs = '';
				let flag = 0;
                if(this.fields.unit === ''){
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
                if(flag === 0){
                	$('.app-loader').show();
                	if(this.fields.unit == 1){
                		this.regularBillSave();
                	}else{
                		this.getDates();
                	}
                }
			},
			regularBillSave(){
				axios.post(this.url+'/hr/operation/support-process', this.fields)
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type === 'success'){
                        this.logs = response.data.message;
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                })
			},
			processBillSave(in_date, key){
				console.log(in_date, key)
				axios.get(this.url+'/hr/operation/support-bill-process', { 
                    params: {
                        'in_date': in_date,
                        'unit': this.fields.unit,
                        'bill_type': this.fields.bill_type
                    } 
                })
                .then(response => {
                    console.log(response.data)
                    
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                })
			},
			getDates() {
		        if (this.fields.from_date && this.fields.to_date) {
					let in_date = '';
		            const start = new Date(this.fields.from_date);
		            const end = new Date(this.fields.to_date);
		            const days = Math.floor((end - start) / (1000 * 60 * 60 * 24));
		            this.dateArray = [];
		            for (let i = 0; i <= days; i++) {
		              const currentDate = new Date(start.getTime() + (i * 24 * 60 * 60 * 1000));
		              const day = currentDate.getDate().toString().padStart(2, '0');
			          const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
			          const year = currentDate.getFullYear().toString();
			          in_date = `${year}-${month}-${day}`;
		              this.dateArray.push(in_date);
		            }
		        }
		      $('.app-loader').hide();
                if(this.dateArray.length > 0){
                    this.processBillSave(this.dateArray[0], 0);
                }else{
                    $.notify("Something wrong, please try again!", 'error');
                }
		   	}
		}
	}
</script>