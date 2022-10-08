<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-sm-9 report-top-section">
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')" @mouseleave="openNav('unit', 'mouseleave')">Unit</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                  
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(unit, key) in attributes.unitList" v-if="showAttributes.unit.show">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" :value="key">
                                            <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                          </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('location', 'click')" @mouseover="openNav('location', 'mouseover')" @mouseleave="openNav('location', 'mouseleave')">location</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="locationShow" class="sidepanel">
                                  
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(location, key) in attributes.locationList" v-if="showAttributes.location.show">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary location" :id="'location-'+key" v-model="fields.location" :value="key">
                                            <label class="custom-control-label" :for="'location-'+key"> <p>{{ location }}</p></label>
                                          </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-success w-100p" @click="openNav('ot', 'click')" @mouseover="openNav('ot', 'mouseover')" @mouseleave="openNav('ot', 'mouseleave')">OT Status</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="otShow" class="sidepanel" v-if="showAttributes.ot.show">
                                    <div class="row">
                                        <div class="col p-0 pr-1">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox"v-model="fields.otnonot"  class="custom-control-input bg-primary" value="1" :id="'emp-ot'" >
                                            <label class="custom-control-label" for="emp-ot"> OT</label>
                                          </div>
                                        </div>
                                        <div class="col p-0 pr-1">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" v-model="fields.otnonot" class="custom-control-input bg-primary" value="0" :id="'emp-nonot'" >
                                            <label class="custom-control-label" for="emp-nonot"> NonOT</label>
                                          </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-success w-100p" @click="openNav('empType', 'click')" @mouseover="openNav('empType', 'mouseover')" @mouseleave="openNav('empType', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Type">Emp. Type</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="empTypeShow" class="sidepanel" v-if="showAttributes.empType.show">
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(emptype, key) in this.attributes.empType">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input v-model="fields.emp_type" type="checkbox" class="custom-control-input bg-primary emptype" :value="key" :id="'emptype-'+key" @change="empTypeChange">
                                            <label class="custom-control-label" :for="'emptype-'+key"> {{ emptype }}</label>
                                          </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-success w-100p" @click="openNav('empSta', 'click')" @mouseover="openNav('empSta', 'mouseover')" @mouseleave="openNav('empSta', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Status">Emp. Status</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="empStaShow" class="sidepanel" v-if="showAttributes.empSta.show">
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(empstatus, key) in this.attributes.empStatus">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" v-model="fields.emp_status" class="custom-control-input bg-primary empstatus" :value="key" :id="'empstatus-'+key">
                                            <label class="custom-control-label" :for="'empstatus-'+key"> {{ empstatus }}</label>
                                          </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('depart', 'click')" @mouseover="openNav('depart', 'mouseover')" @mouseleave="openNav('depart', 'mouseleave')">Department</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.depart.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select @input="departmentChange" multiple v-model="fields.department" :options="attributes.department" label="hr_department_name" :reduce="hr_department_name=>hr_department_name.hr_department_id" placeholder="Choose Department..." >
                                                    <template slot="option.hr_department_id" slot-scope="option">
                                                      <div style="display: flex; align-items: baseline">
                                                        <p>{{ option.hr_department_name }}</p>
                                                      </div>
                                                    </template>
                                                  </v-select>
                                                <label for="department"> Department </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('section', 'click')" @mouseover="openNav('section', 'mouseover')" @mouseleave="openNav('section', 'mouseleave')">Section</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="sectionShow" class="sidepanel z-index-2 w-100"  v-if="showAttributes.section.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select multiple v-model="fields.section" :options="getSection" label="hr_section_name" :reduce="hr_section_name=>hr_section_name.hr_section_id" placeholder="Choose section...">
                                                    <template slot="option.hr_section_id" slot-scope="option">
                                                      <div style="display: flex; align-items: baseline">
                                                        <p>{{ option.hr_section_name }}</p>
                                                      </div>
                                                    </template>
                                                  </v-select>
                                                <label for="section"> Section </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('designation', 'click')" @mouseover="openNav('designation', 'mouseover')" @mouseleave="openNav('designation', 'mouseleave')">Designation</button> 
                            </div>
                            <div class="col-sm-9">
                                <div id="designationShow" class="sidepanel z-index-1 w-100" v-if="showAttributes.designation.show">
                                    <div class="row w-100">
                                        <div class="col">
                                            <div class="form-group has-float-label select-search-group" >
                                                <v-select @input="designationChange" multiple v-model="fields.designation" :options="getDesignation" label="hr_designation_name" :reduce="hr_designation_name=>hr_designation_name.hr_designation_id" placeholder="Choose Designation..." >
                                                    <template slot="option.hr_designation_id" slot-scope="option">
                                                      <div style="display: flex; align-items: baseline">
                                                        <p>{{ option.hr_designation_name }}</p>
                                                      </div>
                                                    </template>
                                                  </v-select>
                                                <label for="designation"> Designation </label>
                                            </div>
                                        </div>
                                    
                                        <div class="col" v-if="showAttributes.desigConShow">
                                            <div class="row">
                                                <div class="col-sm-4 p-0" >
                                                    <div class="form-group has-float-label select-search-group" >
                                                        <v-select v-model="fields.designation_condition" :options="desigCondition" label="name" :reduce="name=>name.label" placeholder="Choose Condition..." @input="desigCondiChange">
                                                            <template slot="option.label" slot-scope="option">
                                                              <div style="display: flex; align-items: baseline">
                                                                <p>{{ option.name }}</p>
                                                              </div>
                                                            </template>
                                                          </v-select>
                                                        <label for="designation"> Condition </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-8 pl-0">
                                                    <div class="form-group has-float-label select-search-group" v-if="showAttributes.designationToShow">
                                                        <v-select v-model="fields.to_designation" :options="getDesignation" label="hr_designation_name" :reduce="hr_designation_name=>hr_designation_name.hr_designation_id" placeholder="Choose Designation..." >
                                                            <template slot="option.hr_designation_id" slot-scope="option">
                                                              <div style="display: flex; align-items: baseline">
                                                                <p>{{ option.hr_designation_name }}</p>
                                                              </div>
                                                            </template>
                                                          </v-select>
                                                        <label for="to_designation">To Designation </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('salary', 'click')" @mouseover="openNav('salary', 'mouseover')" @mouseleave="openNav('salary', 'mouseleave')">Salary</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="salaryShow" class="sidepanel" v-if="showAttributes.salary.show">
                                    <div class="row">
                                        <div class="col-5 pr-0">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" id="min_sal" v-model="fields.min_sal" placeholder="Min Salary" required="required" :min="attributes.salaryMin" :max="attributes.salaryMax" autocomplete="off" class="report_date min_sal form-control">
                                                <label for="min_sal">Min</label>
                                            </div>
                                        </div> 
                                        <div class="col-1 p-0" style="line-height: 35px;">
                                            <div class="c1DHiF text-center">-</div>
                                        </div> 
                                        <div class="col-6 pl-0">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" id="max_sal" v-model="fields.max_sal" placeholder="Max Salary" required="required"  :min="attributes.salaryMin" :max="attributes.salaryMax" autocomplete="off" class="report_date max_sal form-control">
                                                <label for="max_sal">Max</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('sol', 'click')" @mouseover="openNav('sol', 'mouseover')" @mouseleave="openNav('sol', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Service Length">Service Len.</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="solShow" class="sidepanel" v-if="showAttributes.sol.show">
                                    <div class="row">
                                        <div class="col-5 pr-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" id="min_len" v-model="fields.min_len" placeholder="Min Service Length" min="0" autocomplete="off" class="min_len form-control">
                                                <label for="min_len">Min</label>
                                            </div>
                                        </div> 
                                        <div class="col-1 p-0" style="line-height: 35px;">
                                            <div class="c1DHiF text-center">-</div>
                                        </div> 
                                        <div class="col-6 pl-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" id="max_len" v-model="fields.max_len" placeholder="Max Service Length" min="0" autocomplete="off" class="report_date max_len form-control">
                                                <label for="max_len">Max</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('doj', 'click')" @mouseover="openNav('doj', 'mouseover')" @mouseleave="openNav('doj', 'mouseleave')">Date Of Join</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="dojShow" class="sidepanel" v-if="showAttributes.doj.show">
                                    <div class="row">
                                        <div class="col-5 pr-0">
                                            <div class="form-group has-float-label">
                                                <input type="month" id="from_doj" v-model="fields.from_doj" 
                                                :max="attributes.yearMonth" placeholder="From DOJ" required="required"  autocomplete="off" class="report_date from_doj form-control">
                                                <label for="from_doj">From</label>
                                            </div>
                                        </div> 
                                        <div class="col-1 p-0" style="line-height: 35px;">
                                            <div class="c1DHiF text-center">-</div>
                                        </div> 
                                        <div class="col-6 pl-0">
                                            <div class="form-group has-float-label">
                                                <input type="month" id="to_doj" v-model="fields.to_doj" placeholder="Max Salary" required="required"  :max="attributes.yearMonth" autocomplete="off" class="report_date to_doj form-control">
                                                <label for="to_doj">To</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group has-float-label select-search-group capitalize">
                            <v-select v-model="fields.report_type" :options="getType" placeholder="Choose report type..." @input="reportChange">
                              </v-select>
                            <label for="to_designation">Report Type </label>
                        </div>
                        <div class="report_format_section">
                            <hr>
                            <div class="month_section" v-if="monthSection">
                                <div class="form-group has-float-label">
                                    <input type="month" id="month" v-model="fields.year_month" 
                                    :max="attributes.yearMonth" placeholder="Select month" required="required"  autocomplete="off" class="report_date month form-control">
                                    <label for="month">Month</label>
                                </div>    
                            </div>
                            <div class="column_section" v-if="columnSection">
                                
                                <div class="form-group mb-2">
                                    <label for="" class="m-0 fwb"><h5>Available Column </h5></label> 
                                    <hr class="mt-2"> 
                                    <div class="column_section_content" id="column-section">
                                        <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availableColumn">
                                            <input type="checkbox" v-model="fields.columns" :value="column" :id="'top-'+column.sl" checked="checked" class="custom-control-input bg-primary sta"> 
                                            <label :for="'top-'+column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
                <div class="row ">
                    <div class="col">
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Filter</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <div class="loader-section" v-if="reportShow">
                <div class="pageload" v-if="loader">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
                <report v-else :data="getData" :selectedcolumn="fields.columns" :availablecolumn="availableColumn"></report>
            </div>
        </div>
    </div>
</template>
<script>
    import moment from 'moment'
    import report from './Report'
    export default {
        name: "Adv-Report",
        data() {
            return {
                errors:[],
                loader:true,
                reportShow:false,
                monthSection:false,
                columnSection:true,
                showAttributes:{
                    unit:{'show':false},
                    location:{'show':false},
                    empType:{'show':false},
                    empSta:{'show':false},
                    ot:{'show':false},
                    depart:{'show':false},
                    designation:{'show':false},
                    section:{'show':false},
                    salary:{'show':false},
                    sol:{'show':false},
                    doj:{'show':false},
                    
                    desigConShow: true,
                    designationToShow: false,
                },
                fields: {
                    report_type:'employee',
                    unit: [],
                    location: [],
                    otnonot:[],
                    emp_type:[],
                    emp_status:['1'],
                    report_format: 0,
                    report_group:'as_unit_id',
                    
                    columns:[{'sl':1,'name':'unit'},{'sl':5,'name':'name'},{'sl':9,'name':'designation'},{'sl':10,'name':'department'},{'sl':11,'name':'section'},{'sl':13,'name':'doj'}],
                    department:[],
                    designation:[],
                    to_designation:'',
                    section:[],
                    min_sal: 0,
                    max_sal: 0,
                    min_len: 0,
                    max_len: null,
                    designation_condition: '=',
                },
                getSection:[],
                getDesignation:[],
                getData:[],
                dataCount:0,
                dataLimit:100,
                clientHeight:0,
                availableColumn:[{'sl':1,'name':'unit'},{'sl':2,'name':'location'},{'sl':3,'name':'id'},{'sl':4,'name':'rfid'},{'sl':5,'name':'name'},{'sl':6,'name':'employee_type'},{'sl':7,'name':'gender'},{'sl':8,'name':'phone'},{'sl':9,'name':'designation'},{'sl':10,'name':'department'},{'sl':11,'name':'section'},{'sl':12,'name':'sub_section'},{'sl':13,'name':'doj'},{'sl':14,'name':'ot_nonot'},{'sl':15,'name':'service_length'},{'sl':16,'name':'grade_name'},{'sl':17,'name':'salary'},{'sl':18,'name':'floor'},{'sl':19,'name':'line'},{'sl':20,'name':'nid'},{'sl':21,'name':'blood_group'},{'sl':22,'name':'shift'},{'sl':23,'name':'last_education'},{'sl':24,'name':'father_name'},{'sl':25,'name':'mother_name'},{'sl':26,'name':'present_address'},{'sl':27,'name':'permanent_address'},{'sl':28,'name':'permanent_district'},{'sl':29,'name':'permanent_upazila'},{'sl':30,'name':'spouse_name'},{'sl':31,'name':'religion'}],
                
                desigCondition:[{'label':'=', 'name':'='},{'label':'<', 'name':'<'},{'label':'>', 'name':'>'},{'label':'<=', 'name':'<='},{'label':'>=', 'name':'>='},{'label':'-', 'name':'To'}],
                getType:['employee', 'attendance']
            }
        },
        props:['attributes'],
        components:{
          report
        },
        computed: {
            
        },
        
        watch: {
            
        },
        methods:{
            openNav(type, category){
                let flag = 0;
                let set = 0;
                if(category === 'click'){
                    flag = 1;
                }
                if(this.showAttributes[type].flag === 1){
                    set = 1;
                }
                if(flag === 1 || set === 0){
                    if(flag === 1 && set === 0){
                        this.showAttributes[type].show = true;
                    }else{
                        if(category === 'mouseover'){
                            this.showAttributes[type].show = true;
                        }else if(category === 'mouseleave'){
                            this.showAttributes[type].show = false;
                        }else{
                            this.showAttributes[type].show = this.showAttributes[type].show?false:true;
                        }
                    }

                    if(category === 'click'){
                        this.showAttributes[type].flag = this.showAttributes[type].show?1:0;
                    }
                }
            },
            columnName(text){
                return text.name.replace(/(?:_)/g, ' ');
            },
            departmentChange(){
                this.fields.section = [];
                if(this.fields.department.length > 0){
                    axios.get('/hr/reports/get-section-by-multi-department', {
                        params: {department_id: this.fields.department}
                    })
                    .then(response => {
                        // console.log(response.data);
                        if(response.data.type === 'success'){
                            this.getSection = response.data.value;
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                }else{
                    this.getSection = this.attributes.section;
                }
            },
            designationChange(){
                let designLength = this.fields.designation.length;
                if(designLength > 1){
                    this.showAttributes.desigConShow = false;
                }else{
                    this.showAttributes.desigConShow = true;
                }
            },
            empTypeChange(){
                this.fields.designation = [];
                if(this.fields.emp_type.length > 0){
                    axios.get('/hr/reports/get-designation-by-multi-emptype', {
                        params: {emp_type_id: this.fields.emp_type}
                    })
                    .then(response => {
                        console.log(response.data)
                        if(response.data.type === 'success'){
                            this.getDesignation = response.data.value;
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                }else{
                    this.getDesignation = this.attributes.designation;
                }
                
            },
            desigCondiChange(){
                this.showAttributes.designationToShow = false;
                if(this.fields.designation_condition === '-'){
                    this.showAttributes.designationToShow = true;
                }

            },
            filter(){
                $('html, body').animate({
                    scrollTop: $("#report-section-container").offset().top
                }, 2000);

                let self = this;
                self.reportShow = true;
                self.loader = true;

                axios.get('/hr/reports/employees-report', {
                    params: self.fields
                })
                .then(response => {
                    self.resultData = [];
                    // $('.app-loader').hide();
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        setTimeout(function(){
                            self.getData = response.data;
                            
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                        }, 1000); 
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                })
            },
            
            reportChange(){
                let type = this.fields.report_type;
                this.columnSection = false;
                this.monthSection = false;
                if(type === 'employee'){
                    this.columnSection = true;
                }else if(type === 'attendance'){
                    this.monthSection = true;
                }
                console.log(this.fields.report_type)
            }
            
        },
        mounted(){
            this.getSection = this.attributes.section;
            this.getDesignation = this.attributes.designation;
            this.fields.min_sal = this.attributes.salaryMin;
            this.fields.max_sal = this.attributes.salaryMax;
        }
    }
</script>
<style scoped>
    .custom-control-label{
        min-width: 45px;
    }
    .sidepanel  {
        width: auto;
        position: absolute;
        z-index: 1;
        height: auto;
        top: 0;
        left: 0;
        display: inline-block;
    }
    .form-control {
        height: 28px;
    }
    .report-section-fixed{
        height: calc(100vh - 180px);
        padding-bottom: 10px;
        overflow: auto;
        top: 0;
    }

    #report-section table thead tr th{
        position: sticky;
        top: 0;
        border-bottom:1px solid #ccc;
    }
    .custom-control {
        padding-top: 4px;
    }
    .report-top-section{
        border-right:1px solid #ccc;
    }
    .input-col {
        z-index:0;
    }
    .z-index-1{
        z-index:1
    }
    .z-index-2{
        z-index:2
    }
    .z-index-3{
        z-index:3
    }
    .column_section_content{
        height: 355px;
        overflow: auto;
        width: auto;
    }
    .loader-section{
        width: 100%;
        overflow: hidden;
        background: #fff;
        border-radius: 10px;
    }
</style>