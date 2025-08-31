<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-sm-9 report-top-section">
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.unit.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')" @mouseleave="openNav('unit', 'mouseleave')">Unit</button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">

                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(unit, key) in attributes.unitList" v-if="showAttributes.unit.show">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" @change="checkUnitMultiple()" :value="key">
                                            <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                          </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    <div  v-if="fields.report_type != 'pg-skill-matrix' && fields.report_type != 'day-efficiency-new'">
                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary'].includes(fields.report_type)">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.location.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('location', 'click')" @mouseover="openNav('location', 'mouseover')" @mouseleave="openNav('location', 'mouseleave')">location</button>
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

                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.otnonot.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('ot', 'click')" @mouseover="openNav('ot', 'mouseover')" @mouseleave="openNav('ot', 'mouseleave')">OT Status</button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="otShow" class="sidepanel" v-if="showAttributes.ot.show">
                                    <div class="row">
                                        <div class="col p-0 pr-1">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" v-model="fields.otnonot"  class="custom-control-input bg-primary" value="1" :id="'emp-ot'" >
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

                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)" >
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.emp_type.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('empType', 'click')" @mouseover="openNav('empType', 'mouseover')" @mouseleave="openNav('empType', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Type">Emp. Type</button>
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
                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)" >
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.emp_status.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('empSta', 'click')" @mouseover="openNav('empSta', 'mouseover')" @mouseleave="openNav('empSta', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Status">Emp. Status</button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="empStaShow" class="sidepanel" v-if="showAttributes.empSta.show">
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(empstatus, key) in this.attributes.empStatus">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" v-model="fields.emp_status" class="custom-control-input bg-primary empstatus" :value="key" :id="'empstatus-'+key" @change="employeeType">
                                            <label class="custom-control-label" :for="'empstatus-'+key"> {{ empstatus }}</label>
                                          </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)"  >
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.department.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('depart', 'click')" @mouseover="openNav('depart', 'mouseover')" @mouseleave="openNav('depart', 'mouseleave')">Department</button>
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
                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)" >
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.section.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('section', 'click')" @mouseover="openNav('section', 'mouseover')" @mouseleave="openNav('section', 'mouseleave')">Section</button>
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
                                                <label for="section"> Section</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)" >
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.designation.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('designation', 'click')" @mouseover="openNav('designation', 'mouseover')" @mouseleave="openNav('designation', 'mouseleave')">Designation</button>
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
                                            <div class="row" v-if="fields.report_type != 'line-wise-summary'">
                                                <div class="col-sm-4 p-0" >
                                                    <div class="form-group has-float-label select-search-group" >
                                                        <v-select v-model="fields.designation_condition" :options="desigCondition" label="name" :reduce="name=>name.label" placeholder="Choose Condition..." @input="desigCondiChange">
                                                            <template slot="option.label" slot-scope="option">
                                                              <div style="display: flex; align-items: baseline">
                                                                <p>{{ option.name }}</p>
                                                              </div>
                                                            </template>
                                                          </v-select>
                                                        <label for="designation">Condition</label>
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

                        <div class="row mt-0"  v-if="fields.report_type == 'line-wise-summary'">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.operation.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('operation', 'click')" @mouseover="openNav('operation', 'mouseover')" @mouseleave="openNav('operation', 'mouseleave')">Operation</button>
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="operationShow" class="sidepanel z-index-2 w-100"  v-if="showAttributes.operation.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select multiple v-model="fields.operation" :options="getOperation" label="operation_name" :reduce="operation_name=>operation_name.id" id="operation" placeholder="Choose operation...">
                                                    <template slot="option.id" slot-scope="option">
                                                      <div style="display: flex; align-items: baseline">
                                                        <p>{{ option.operation_name }}</p>
                                                      </div>
                                                    </template>
                                                  </v-select>
                                                <label for="operation"> Operation </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row p-0 mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.max_len !== null?'btn-outline-success':'btn-outline-primary'" @click="openNav('sol', 'click')" @mouseover="openNav('sol', 'mouseover')" @mouseleave="openNav('sol', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Service Length">Service Len.</button>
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
                        <div class="row p-0 mt-0" v-if="!['operator-skill-summary','line-wise-summary', 'day-efficiency-new'].includes(fields.report_type)">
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

                    </div>
                    <div class="col-sm-3">
                        <div class="form-group has-float-label select-search-group capitalize">
                            <v-select v-model="fields.report_type" :options="getType" label="label" :reduce="(item) => item.value" placeholder="Choose report type..." @input="reportChange">
                              </v-select>
                            <label for="to_designation">Report Type </label>
                        </div>
                        <div class="form-group has-float-label select-search-group capitalize"  v-if="['operator-skill-summary'].includes(fields.report_type)">
                            <v-select v-model="fields.floor_ids" id="floor" multiple :options="floors" label="hr_floor_name" :reduce="fl => fl.hr_floor_id" placeholder="Select Please...">
                              </v-select>
                            <label for="floor">Floor</label>
                        </div>

                        <div v-if="fields.report_type != 'pg-skill-matrix'" class="form-group has-float-label select-search-group">
                                    <v-select
                                        @search="onSearchStyle"
                                        v-model="fields.stl_id"
                                        :options="styles"
                                        label="stl_no"
                                        :reduce="(style) => style.stl_id"
                                        @input="getDependentData('style')"
                                        placeholder="Choose Style...">
                                        <template slot="no-options">
                                            Type to search Style No. ...
                                        </template>
                                    </v-select>
                                    <label for="style">Style</label>
                                </div>
                         <!-- Start :: Order Select Box -->
                         <div
                                class="form-group has-float-label select-search-group"
                                 v-if="['day-efficiency', 'day-efficiency-new'].includes(fields.report_type)"
                            >
                                <v-select
                                    @search="onSearchOrder"
                                    v-model="fields.order_id"
                                    :options="orders"
                                    label="order_code"
                                    :reduce="(order) => order.order_id"
                                    placeholder="Choose Order..."
                                >
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order">Order</label>
                            </div>
                        <div
                            class="form-group has-float-label select-search-group"
                                v-if="['day-efficiency-new'].includes(fields.report_type)"
                        >
                            <v-select
                                id="shift"
                                v-model="fields.shift_id"
                                :options="[{label: 'Day', value: 1}, {label: 'Night', value: 2}]"
                                label="label"
                                :reduce="(item) => item.value"
                                placeholder="select a shift"
                            >
                            </v-select>
                            <label for="shift">Shift</label>
                        </div>
                            <!-- End :: Order Select Box -->
                        <div class="row" id="range-form" v-if="fields.report_type == 'day-efficiency' || fields.report_type == 'day-efficiency-new' || fields.report_type == 'pg-skill-matrix'">
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input
                                        type="date"
                                        v-model="fields.from_date"
                                        @change="setFromDate"
                                        class="report_date datepicker form-control"
                                        id="from_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="from_date">From Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input
                                        type="date"
                                        v-model="fields.to_date"
                                        @change="setToDate"
                                        class="report_date datepicker form-control"
                                        id="to_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="to_date">To Date</label>
                                </div>
                            </div>
                        </div>
                        <div class="report_format_section" v-if="fields.report_type == 'skill-matrix'">
                            <hr>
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
                            <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view :key="$route.path" :attributes="attributes" :fields="fields" :availcolumn="availableColumn" ></router-view>
        </div>
    </div>
</template>
<script>
    import Report from './Report';
    import VueRouter from 'vue-router';
    const router = new VueRouter({
        mode: 'history',
        routes: [
            {
              path: '?:report_type',
              name: 'report',
              component: Report,
              props: true
            }
        ],
        linkActiveClass:'active'
    });
    const originalPush = VueRouter.prototype.push
    VueRouter.prototype.push = function push(location) {
      return originalPush.call(this, location).catch(err => err)
    }

    export default {
        name: "IE-Adv-Report",
        data() {
            return {
                base_url: window.location.origin,
                errors:[],
                reportShow:false,
                resultData: [],
                monthSection:false,
                columnSection:true,
                eojSection: false,
                showAttributes:{
                    unit:{'show':true},
                    location:{'show':false},
                    empType:{'show':false},
                    empSta:{'show':false},
                    ot:{'show':false},
                    depart:{'show':false},
                    designation:{'show':false},
                    section:{'show':false},
                    operation:{'show':false},
                    salary:{'show':false},
                    sol:{'show':false},
                    doj:{'show':false},
                    eoj:{'show':false},

                    desigConShow: true,
                    designationToShow: false,
                },
                fields: {
                    report_type:'skill-matrix',
                    unit: [],
                    location: [],
                    otnonot:['1'],
                    emp_type:['3'],
                    emp_status:['1'],
                    report_format: 0,
                    report_group:'as_unit_id',
                    year_month: '',
                    to_date: '',
                    from_date: '',
                    date_type: 'month',
                    columns:[{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':8,'name':'designation'},{'sl':12,'name':'doj'},{'sl':17,'name':'line'},{'sl':18,'name':'salary'},{'sl':19,'name':'basic'},{'sl':34,'name':'last_increment'},{'sl':35,'name':'last_update'}],
                    department:[],
                    designation:[],
                    to_designation:'',
                    section:[],
                    min_sal: 0,
                    max_sal: 0,
                    min_len: 0,
                    max_len: null,
                    designation_condition: '=',
                    operation:[],
                    floor_ids:[],
                    order_id:null,
                    stl_id:null
                },
                getSection:[],
                getOperation:[],
                getDesignation:[],
                orders:[],
                styles:[],
                delayTimeout:null,

                availableColumn:[{'sl':1,'name':'unit'},{'sl':2,'name':'location'},{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':5,'name':'employee_type'},{'sl':6,'name':'gender'},{'sl':7,'name':'phone'},{'sl':8,'name':'designation'},{'sl':9,'name':'department'},{'sl':10,'name':'section'},{'sl':11,'name':'sub_section'},{'sl':12,'name':'doj'},{'sl':13,'name':'ot_nonot'},{'sl':14,'name':'service_length'},{'sl':15,'name':'grade_name'},{'sl':16,'name':'floor'},{'sl':17,'name':'line'},{'sl':18,'name':'salary'},{'sl':19,'name':'basic'},{'sl':20,'name':'nid'},{'sl':22,'name':'shift'},{'sl':23,'name':'last_education'},{'sl':32,'name':'rfid'},{'sl':33,'name':'as_status_date'},{'sl':34,'name':'last_increment'},{'sl':35,'name':'last_update'}],

                desigCondition:[{'label':'=', 'name':'='},{'label':'<', 'name':'<'},{'label':'>', 'name':'>'},{'label':'<=', 'name':'<='},{'label':'>=', 'name':'>='},{'label':'-', 'name':'To'}],
                getType:[
                    {'label': 'Skill Matrix', 'value': 'skill-matrix'},
                    {'label': 'Line Wise Summary', 'value': 'line-wise-summary'},
                    // {'label': 'Day Efficiency By Date Range', 'value': 'day-efficiency'},
                    {'label': 'Day Efficiency By Date Range', 'value': 'day-efficiency-new'},
                    {'label': 'Operator Skill Summary', 'value': 'operator-skill-summary'},
                    {'label': 'PG Skill Matrix', 'value': 'pg-skill-matrix'}
                ],
                floors:[]
            }
        },
        props:['attributes'],
        router,
        computed: {
            columnSequence(){
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            },
            yearYear(){
                const current = new Date();
                const month = ((current.getMonth()+1) < 10 ? '0' : '') + (current.getMonth()+1);
                return current.getFullYear()+'-'+month;
            }
        },
    methods: {
        getDependentData(type) {
            console.log('this.fields.stl_id', this.fields.stl_id)
            if (type === "style") {
                this.orders = [];
            }
            axios
                .post("/merch/reports/builder/get_dependent_data", {
                    style: this.fields.stl_id,
                    type: type,
                    report_type: this.fields.report_type,
                })
                .then((response) => {
                    if (type === "style") {
                        this.orders = response.data.orders;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        onSearchStyle(search, loading){
                if(search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        axios.get('/merch/search/mbm-order-no', {
                            params: {
                                keyword: search
                            }
                        })
                        .then(response => {
                            this.styles = response.data
                        })
                        .catch(error => {
                            console.log(error)
                            this.errors = true
                        })
                        .finally(() => {
                            loading(false);
                        })
                    }, 1000);
                }
            },
            onSearchOrder(search, loading) {
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        axios.get('/merch/search/get-order-search', {
                            params: {
                            keyword: search
                            }
                        })
                        .then((response) => {
                            // console.log(response);
                            this.orders = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                    }, 1000);
                }
            },
            checkUnitMultiple()
            {
                if(this.fields.report_type === 'operator-skill-summary')
                {
                    this.floors = [];
                    if(this.fields.unit.length > 1)
                    {
                        this.fields.unit.shift();
                        this.floors =  this.attributes.unit_wise_floors[parseInt(this.fields.unit[0])];
                    }else if(this.fields.unit.length === 1)
                    {
                        this.floors =  this.attributes.unit_wise_floors[parseInt(this.fields.unit[0])];
                    }
                }
            },
            setFromDate() {
                if (this.fields.from_date) {
                    this.fields.to_date = this.fields.from_date;
                }
            },
            setToDate() {
                if (this.fields.from_date === "") {
                    $.notify("From date is required", "error");
                } else if (this.fields.from_date && this.fields.to_date) {
                    if (
                        Date.parse(this.fields.to_date) <
                        Date.parse(this.fields.from_date)
                    ) {
                        $.notify(
                            "To date must be greater than or equal from date",
                            "error"
                        );
                    }
                }
            },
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
                        // console.log(response.data)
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
                let flag = false;
                if(this.fields.report_type === 'operator-skill-summary')
                {
                    if(this.fields.unit.length === 0)
                    {
                        flag = true;
                        $.notify('Unit is required','error');
                    }
                }
                // if(this.fields.report_type === 'day-efficiency')
                // {
                //     if(!this.fields.from_date && !this.fields.to_date)
                //     {
                //         flag = true;
                //         $.notify('From date and To date is required','error');
                //     }
                // }
                if(!flag)
                {
                    let data = $.param(this.fields);
                    console.log('data', data);
                    this.$router.push({ name: 'report', params: { report_type: data } });
                }

            },
            reportChange(){
                let type = this.fields.report_type;
                this.columnSection = true;
                if(type === 'line-wise-summary'){
                    this.columnSection = false;
                }
                if(this.fields.report_type === 'operator-skill-summary')
                {
                    this.fields.unit = [];
                    this.floors = [];
                }
            },
            employeeType(){
                if(this.fields.emp_status.includes('2') || this.fields.emp_status.includes('5')){
                    this.eojSection = true;
                }else{
                    this.eojSection = false;
                }
            }
        },
        mounted(){
            this.getSection = this.attributes.section;
            this.getOperation = this.attributes.operation;
            this.getDesignation = this.attributes.designation;
            this.fields.min_sal = this.attributes.salaryMin;
            this.fields.max_sal = this.attributes.salaryMax;
            this.fields.year_month = this.attributes.yearMonth;
            this.fields.to_date = this.attributes.date;
            this.fields.from_date = this.attributes.date;
            if(this.attributes.input.report_type !== undefined && this.attributes.input.report_type !== ''){
                this.fields.report_type = this.attributes.input.report_type;
                this.reportChange();

            }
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
        top: 20px;
        left: 0;
        display: inline-block;
    }
    .form-control {
        height: 28px;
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
    .scolumn_section_content{
        height: 278px;
        overflow: auto;
        width: auto;
    }
</style>
