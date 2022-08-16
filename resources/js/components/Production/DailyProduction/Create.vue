<template>
	<div class="panel panel-info">
        <div class="panel-heading"><h6>Daily Production</h6></div> 
        <div class="panel-body">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <div class="row">
                        <div class="col-sm-5 pr-0">
                            
                            <div class="form-group has-required has-float-label select-search-group">
                                <v-select @input="unitChange" v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Choose unit..." >
	                                <template slot="option.hr_unit_id" slot-scope="option">
	                                  <div style="display: flex; align-items: baseline">
	                                    <p>{{ option.hr_unit_name }}</p>
	                                  </div>
	                                </template>
	                            </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>
                        <div class="col-sm-4 pr-0">
                            
                            <div class="form-group has-required has-float-label">
                                <input type="date" v-model="fields.production_date" id="production_date" placeholder="Production Date" class="form-control" required @input="dateChange">
                                <label for="production_date">Production Date </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="row">
                                
                            </div>
                        </div>
                        
                    </div>
                    
                    <div class="rule-section">
                        <div class="iq-card-spacial pb-0">
                            <div class="iq-sp-head">
                                <p class="card-title">Production </p>
                            </div>
                            <div class="iq-sp-body pb-0">
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-6">
                                        <table class="table table-bordered table-hover table-head table-quick">
                                            <thead>
                                                <tr>
                                                    <th>Plan</th>
                                                    <th>Achievement</th>
                                                    <th>Deviation</th>
                                                    <!-- <th> % </th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td> <input type="number" v-model="fields.prod_plan" class="form-control" required  autocomplete="off" @input="calPer('prod')"> </td>
                                                    <td>
                                                        <input type="number" v-model="fields.prod_achive" class="form-control" required  autocomplete="off" @input="calPer('prod')">
                                                    </td>
                                                    <td>
                                                        <b class="text-center">{{ fields.prod_deviation }}</b>
                                                    </td>
                                                    <!-- <td>
                                                        <b class="text-center">0</b>
                                                    </td> -->
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="iq-card-spacial pb-0">
                            <div class="iq-sp-head">
                                <p class="card-title">CM </p>
                            </div>
                            <div class="iq-sp-body pb-0">
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-6">
                                        <table class="table table-bordered table-hover table-head table-quick">
                                            <thead>
                                                <tr>
                                                    <th>Plan</th>
                                                    <th>Achievement</th>
                                                    <th>Deviation</th>
                                                    <!-- <th>%</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td> <input type="number" v-model="fields.cm_plan" class="form-control" required  autocomplete="off" @input="calPer('cm')"> </td>
                                                    <td>
                                                        <input type="number" v-model="fields.cm_achive" class="form-control" required  autocomplete="off" @input="calPer('cm')">
                                                    </td>
                                                    <td>
                                                        <b class="text-center">{{ fields.cm_deviation }}</b>
                                                    </td>
                                                    <!-- <td>
                                                        <b class="text-center">0</b>
                                                    </td> -->
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="iq-card-spacial pb-0">
                            <div class="iq-sp-head">
                                <p class="card-title">SAH </p>
                            </div>
                            <div class="iq-sp-body pb-0">
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-6">
                                        <table class="table table-bordered table-hover table-head table-quick">
                                            <thead>
                                                <tr>
                                                    <th>Plan</th>
                                                    <th>Achievement</th>
                                                    <th>Deviation</th>
                                                    <!-- <th>%</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td> <input type="number" v-model="fields.sah_plan" class="form-control" required  autocomplete="off" @input="calPer('sah')"> </td>
                                                    <td>
                                                        <input type="number" v-model="fields.sah_achive" class="form-control" required  autocomplete="off" @input="calPer('sah')">
                                                    </td>
                                                    <td>
                                                        <b class="text-center">{{ fields.sah_deviation }}</b>
                                                    </td>
                                                    <!-- <td>
                                                        <b class="text-center">0</b>
                                                    </td> -->
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="iq-card-spacial pb-0">
                            <div class="iq-sp-head">
                                <p class="card-title">Efficiency </p>
                            </div>
                            <div class="iq-sp-body pb-0">
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-6">
                                        <table class="table table-bordered table-hover table-head table-quick">
                                            <thead>
                                                <tr>
                                                    <th>Plan(%)</th>
                                                    <th>Achievement(%)</th>
                                                    <th>Deviation(%)</th>
                                                    <!-- <th>%</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td> <input type="number" v-model="fields.eff_plan" class="form-control"required  autocomplete="off" @input="calPer('eff')"> </td>
                                                    <td>
                                                        <input type="number" v-model="fields.eff_achive" class="form-control" required  autocomplete="off" @input="calPer('eff')">
                                                    </td>
                                                    <td>
                                                        <b class="text-center">{{ fields.eff_deviation }}</b>
                                                    </td>
                                                    <!-- <td>
                                                        <b class="text-center">0</b>
                                                    </td> -->
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="iq-card-spacial pb-0">
                            <div class="iq-sp-head">
                                <p class="card-title"> </p>
                            </div>
                            <div class="iq-sp-body pb-0">
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-3">
                                        <div class="form-group has-float-label has-required text-right">
                                            <input type="number" class="form-control" id="ot-hour-plan" placeholder="OT Hour Plan" required="required" v-model="fields.hour_plan"  />
                                            <label  for="ot-hour-plan"> OT Hour Plan </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-3">
                                       <button class="btn btn-primary pull-right" type="button" @click="generate()">
                                            <i class=" fa fa-save"></i> Save
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="rule-overlay" id="rule-overlay"></div>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
</template>

<script>
export default {
  name: "DailyProductionCreate",
  data() {
    return {
      	base_url: window.location.origin,
        errors:[],
        fields: {
           	unit_id: '',
           	production_date: '',
           	prod_plan: 0,
           	prod_achive: 0,
           	prod_deviation: 0,
            cm_plan: 0,
            cm_achive: 0,
            cm_deviation: 0,
           	sah_plan: 0,
           	sah_achive: 0,
           	sah_deviation: 0,
           	eff_plan: 0,
           	eff_achive: 0,
           	eff_deviation: 0,
           	hour_plan: 0,
        }
    };
  },
  props: ["attributes"],
  created() {
    this.fields.production_date = this.attributes.production_date;
  },
  computed: {},
  methods: {
  	unitChange(){
  		if(this.fields.unit_id === null){
            $(".rule-overlay").show();
        }else{
            this.loadProductionInfo();
            $(".rule-overlay").hide();
        }
  	},
  	dateChange(){
  		this.loadProductionInfo();
  	},
  	loadProductionInfo(){
  		$(".rule-overlay").show();
        axios.get(this.base_url+'/production/operation/production-unit-date-wise', {
            params: {
                production_date: this.fields.production_date,
                unit_id: this.fields.unit_id
            }
        })
        .then(response => {
            $(".rule-overlay").hide();
            if(response.data.type === 'success'){
            	this.fields = response.data.value;
            }else{
            	$.notify(response.data.message, response.data.type);
            }
        })
        .catch(error => {
            console.log(error)
        })
  	},
  	calPer(type){
  		let plan = this.fields[type+'_plan'];
  		let achive = this.fields[type+'_achive'];
  		let divi = parseFloat(plan) - parseFloat(achive);
  		this.fields[type+'_deviation'] = parseFloat(divi).toFixed(2);
  	},
    generate() {
    	$('.app-loader').show();
    	axios.post(this.base_url+'/production/operation/daily-production', this.fields)
        .then(response => {
        	console.log(response.data)
            $('.app-loader').hide();
            $.each(response.data.message, function(index, val) {
            	$.notify(val, response.data.type);
            });
            
        })
        .catch(error => {
            $('.app-loader').hide();
            $.notify("Something wrong, please try again!", 'error');
            console.log(error)
        })
    },
  },
  mounted(){

  }
};
</script>