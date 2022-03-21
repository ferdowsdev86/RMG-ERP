<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-sm-9 report-top-section">
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-success w-100p" @click="openNav('unitShow')">Unit</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                  
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(unit, key) in this.attributes.unitList" v-if="unitShow">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" :value="key">
                                            <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                          </div>
                                        </div>
                                        <!-- <div class="col p-0 pr-1" v-if="unitShow">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" value="" :id="'unit-all'" >
                                            <label class="custom-control-label" :for="'unit-all'"> ALL</label>
                                          </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('otShow')">OT Status</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="otShow" class="sidepanel">
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-if="otShow">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox"v-model="fields.otnonot"  class="custom-control-input bg-primary" value="1" :id="'emp-ot'" >
                                            <label class="custom-control-label" for="emp-ot"> OT</label>
                                          </div>
                                        </div>
                                        <div class="col p-0 pr-1" v-if="otShow">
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
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('empTypeShow')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Type">Emp. Type</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="empTypeShow" class="sidepanel">
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(emptype, key) in this.attributes.empType" v-if="empTypeShow">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input v-model="fields.emp_type" type="checkbox" class="custom-control-input bg-primary emptype" :value="key" :id="'emptype-'+key" >
                                            <label class="custom-control-label" :for="'emptype-'+key"> {{ emptype }}</label>
                                          </div>
                                        </div>
                                        <!-- <div class="col p-0 pr-1" v-if="empTypeShow">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary emptype" value="" :id="'emptype-all'" >
                                            <label class="custom-control-label" :for="'emptype-all'"> ALL</label>
                                          </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-success w-100p" @click="openNav('empStaShow')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Status">Emp. Status</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="empStaShow" class="sidepanel">
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(empstatus, key) in this.attributes.empStatus" v-if="empStaShow">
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
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('designationShow')">Designation</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col">
                                        <div id="designationShow" class="sidepanel z-index-3 w-100">
                                            <div class="form-group has-float-label select-search-group" v-if="designationShow">
                                                <v-select @input="designationChange" multiple v-model="fields.designation" :options="attributes.designation" label="hr_designation_name" :reduce="hr_designation_name=>hr_designation_name.hr_designation_id" placeholder="Choose Designation..." >
                                                    <template slot="option.hr_designation_id" slot-scope="option">
                                                      <div style="display: flex; align-items: baseline">
                                                        <p>{{ option.hr_designation_name }}</p>
                                                      </div>
                                                    </template>
                                                  </v-select>
                                                <label for="designation"> Designation </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col" v-if="desigConShow">
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group has-float-label select-search-group" v-if="designationShow">
                                                    <v-select v-model="fields.designation_condition" :options="desigCondition" label="name" :reduce="name=>name.label" placeholder="Choose Condition..." >
                                                        <template slot="option.label" slot-scope="option">
                                                          <div style="display: flex; align-items: baseline">
                                                            <p>{{ option.name }}</p>
                                                          </div>
                                                        </template>
                                                      </v-select>
                                                    <label for="designation"> Condition </label>
                                                </div>
                                            </div>
                                            <div class="col"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('departShow')">Department</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row">
                                    <div class="col-sm-11">
                                        <div id="departShow" class="sidepanel z-index-2 w-100">
                                            <div class="form-group has-float-label select-search-group" v-if="departShow">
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
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('sectionShow')">Section</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row">
                                    <div class="col-sm-11">
                                        <div id="sectionShow" class="sidepanel z-index-1 w-100"  v-if="sectionShow">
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
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('salaryShow')">Salary</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="salaryShow" class="sidepanel" v-if="salaryShow">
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
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('solShow')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Service Length">Service Len.</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="solShow" class="sidepanel" v-if="solShow">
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
                                <button class="btn btn-sm btn-outline-primary w-100p" @click="openNav('dojShow')">Date Of Join</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="dojShow" class="sidepanel" v-if="dojShow">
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
                        <div class="form-group mb-2">
                            <label for="" class="m-0 fwb"><h5>Available Column </h5></label> 
                            <hr class="mt-2"> 
                            <div class="column_section_content">
                                <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availableColumn">
                                    <input type="checkbox" v-model="fields.columns" :value="column" :id="'top-'+column.sl" checked="checked" class="custom-control-input bg-primary sta"> 
                                    <label :for="'top-'+column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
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
            <div class="row" v-if="reportShow">
                <div class="col-sm-2 pr-0">
                    <div class="panel" style="height:98%">
                        <div class="panel-body">
                            <div class="form-group mb-2 report-section-fixed">
                                <label for="" class="m-0 fwb"><h5>Available Column </h5></label> 
                                <hr class="mt-2"> 
                                <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availableColumn">
                                    <input type="checkbox" v-model="fields.columns" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta"> 
                                    <label :for="column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-10">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div class="col-sm-3" style="width: 25%; float:left">
                                        <button type="button" class="btn btn-sm btn-primary hidden-print"
                                        onclick="printDiv('report-section')" data-toggle="tooltip"
                                        data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 12px;"><i
                                        class="las la-print"></i></button>
                                    </div>
                                    <div class="col-sm-6" style="width: 50%; float:left">
                                        <h4 style="margin:4px 10px; font-weight: bold; text-align: center;">Employee Report </h4>
                                        <h5 style="text-align: center;">Total Employee <b>: {{ resultData.totalEmployees }}</b></h5>
                                        <h5 v-if="fields.columns.includes('salary')"  style="text-align: center;">Total Salary <b>: {{ resultData.totalSalary }}</b></h5>
                                    </div>
                                    <div class="col-sm-3" style="width: 25%; float:left"></div>
                                </div>
                            </div>
                            <div class="pageload" v-if="loader">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                            <div v-else class="report-section-fixed">
                                <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">   
                                    <thead>
                                        <tr>
                                          <!-- <th>SL</th> -->
                                          <th v-for="col in columnSequence" class="capitalize" v-html="columnName(col)"></th>
                                        </tr>
                                    </thead>
                                    <tbody>  
                                        <tr v-for="(d) in resultData.data">
                                            <td v-for="col in columnSequence">{{ d[col.name] }}</td>
                                        </tr>
                                        <tr v-if="resultData.data.length === 0">
                                            <td :colspan="fields.columns.length"> <p class="text-center">No Data Found!</p> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    import moment from 'moment'
    
    export default {
        name: "Adv-Report",
        data() {
            return {
                errors:[],
                loader:true,
                reportShow:false,
                unitShow: false,
                empTypeShow: false,
                empStaShow: false,
                otShow: false,
                departShow: false,
                designationShow: false,
                desigConShow: true,
                sectionShow: false,
                salaryShow: false,
                solShow: false,
                dojShow: false,
                gradeShow: false,
                fields: {
                    unit: [],
                    otnonot:[],
                    emp_type:[],
                    emp_status:['1'],
                    report_format: 0,
                    report_group:'as_unit_id',
                    // columns:['name', 'unit', 'designation', 'department', 'section', 'doj'],
                    columns:[{'sl':3,'name':'name'},{'sl':4,'name':'unit'},{'sl':9,'name':'designation'},{'sl':10,'name':'department'},{'sl':11,'name':'section'},{'sl':13,'name':'doj'}],
                    department:[],
                    designation:[],
                    section:[],
                    min_sal: 0,
                    max_sal: 0,
                    min_len: 0,
                    max_len: null,
                    designation_condition: '=',
                },
                getSection:[],
                resultData:[],
                availableColumn:[{'sl':1,'name':'id'},{'sl':2,'name':'rfid'},{'sl':3,'name':'name'},{'sl':4,'name':'unit'},{'sl':5,'name':'location'},{'sl':6,'name':'employee_type'},{'sl':7,'name':'gender'},{'sl':8,'name':'phone'},{'sl':9,'name':'designation'},{'sl':10,'name':'department'},{'sl':11,'name':'section'},{'sl':12,'name':'sub_section'},{'sl':13,'name':'doj'},{'sl':14,'name':'ot_nonot'},{'sl':15,'name':'service_length'},{'sl':16,'name':'grade_name'},{'sl':17,'name':'salary'},{'sl':18,'name':'floor'},{'sl':19,'name':'line'},{'sl':20,'name':'nid'},{'sl':21,'name':'blood_group'},{'sl':22,'name':'shift'},{'sl':23,'name':'last_education'},{'sl':24,'name':'father_name'},{'sl':25,'name':'mother_name'},{'sl':26,'name':'present_address'},{'sl':27,'name':'permanent_address'},{'sl':28,'name':'permanent_district'},{'sl':29,'name':'permanent_upazila'},{'sl':30,'name':'spouse_name'},{'sl':31,'name':'religion'}],
                // availableColumn:['id', 'rfid', 'name', 'unit', 'location', 'employee type', 'gender', 'phone', 'designation', 'department', 'section', 'sub_section', 'doj', 'ot_nonot', 'service_length', 'grade_name', 'salary', 'floor', 'line', 'nid', 'blood_group', 'shift', 'last_education', 'father_name', 'mother_name', 'present_address', 'permanent_address', 'permanent_district', 'permanent_upazila', 'spouse_name', 'religion'],
                desigCondition:[{'label':'=', 'name':'='},{'label':'<', 'name':'<'},{'label':'>', 'name':'>'},{'label':'<=', 'name':'<='},{'label':'>=', 'name':'>='}]
            }
        },
        props:['attributes'],
        
        computed: {
            columnSequence(){
                // return this.fields.columns;
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            }

        },
        methods:{
            openNav(type){
                let flag = 0;
                let targetDiv = $("#"+type);
                if(type === 'empTypeShow'){
                    if(this.empTypeShow === true){
                        this.empTypeShow = false;
                    }else{
                        this.empTypeShow = true;
                        flag = 1;
                    }
                }else if(type === 'unitShow'){
                    if(this.unitShow === true){
                        this.unitShow = false;
                    }else{
                        this.unitShow = true;
                        flag = 1;
                    }
                }else if(type === 'empStaShow'){
                    if(this.empStaShow === true){
                        this.empStaShow = false;
                    }else{
                        this.empStaShow = true;
                        flag = 1;
                    }
                }else if(type === 'otShow'){
                    if(this.otShow === true){
                        this.otShow = false;
                    }else{
                        this.otShow = true;
                        flag = 1;
                    }
                }else if(type === 'designationShow'){
                    if(this.designationShow === true){
                        this.designationShow = false;
                    }else{
                        this.designationShow = true;
                        flag = 1;
                    }
                }
                else if(type === 'departShow'){
                    if(this.departShow === true){
                        this.departShow = false;
                    }else{
                        this.departShow = true;
                        flag = 1;
                    }
                }else if(type === 'sectionShow'){
                    if(this.sectionShow === true){
                        this.sectionShow = false;
                    }else{
                        this.sectionShow = true;
                        flag = 1;
                    }
                }else if(type === 'salaryShow'){
                    if(this.salaryShow === true){
                        this.salaryShow = false;
                    }else{
                        this.salaryShow = true;
                        flag = 1;
                    }
                }else if(type === 'solShow'){
                    if(this.solShow === true){
                        this.solShow = false;
                    }else{
                        this.solShow = true;
                        flag = 1;
                    }
                }else if(type === 'dojShow'){
                    if(this.dojShow === true){
                        this.dojShow = false;
                    }else{
                        this.dojShow = true;
                        flag = 1;
                    }
                }else if(type === 'gradeShow'){
                    if(this.gradeShow === true){
                        this.gradeShow = false;
                    }else{
                        this.gradeShow = true;
                        flag = 1;
                    }
                }
            },
            columnName(text){
                return text.name.replace(/(?:_)/g, ' ');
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
                    // $('.app-loader').hide();
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        setTimeout(function(){
                            self.resultData = response.data;
                            self.loader = false;
                            
                        }, 2000); 
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                })
            },
            departmentChange(){
                this.fields.section = [];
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
            },
            designationChange(){
                let designLength = this.fields.designation.length;
                if(designLength > 1){
                    this.desigConShow = false;
                }else{
                    this.desigConShow = true;
                }
            }
        },
        mounted(){
            this.getSection = this.attributes.section;
            this.fields.min_sal = this.attributes.salaryMin;
            this.fields.max_sal = this.attributes.salaryMax;
        }
    }
</script>
<style>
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
</style>