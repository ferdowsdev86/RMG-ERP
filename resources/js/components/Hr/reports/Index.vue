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
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.otnonot.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('ot', 'click')" @mouseover="openNav('ot', 'mouseover')" @mouseleave="openNav('ot', 'mouseleave')">OT Status</button> 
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
                        <div class="row pt-3">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.emp_status.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('empSta', 'click')" @mouseover="openNav('empSta', 'mouseover')" @mouseleave="openNav('empSta', 'mouseleave')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Status">Emp. Status</button> 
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
                        <div class="row pt-3">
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
                                                <label for="section"> Section </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                        <div class="row pt-3">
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
                                <button class="btn btn-sm btn-outline-success w-100p" @click="openNav('salary', 'click')" @mouseover="openNav('salary', 'mouseover')" @mouseleave="openNav('salary', 'mouseleave')">Salary</button> 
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
                        <div v-if="attributes.lastSegment === 'builder'" class="form-group has-float-label select-search-group capitalize">
                            <v-select v-model="fields.report_type" :options="getType" placeholder="Choose report type..." @input="reportChange">
                              </v-select>
                            <label for="to_designation">Report Type </label>
                        </div>
                        <div class="report_format_section">
                            <hr>
                            <div class="month_section" v-if="monthSection">
                                <div class="form-inline mb-3 mt-10">
                                    <div class="custom-control custom-radio custom-control-inline">
                                       <input type="radio" id="form-month" class="date_type custom-control-input" v-model="fields.date_type" value="month" checked>
                                       <label class="custom-control-label cursor-pointer" for="form-month"> Month </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                       <input type="radio" id="form-range" class="date_type custom-control-input" v-model="fields.date_type" value="range">
                                       <label class="custom-control-label cursor-pointer" for="form-range"> Range </label>
                                    </div>
                                </div>
                                <div class="form-group has-float-label" v-if="fields.date_type === 'month'">
                                    <input type="month" id="month" v-model="fields.year_month" 
                                    :max="attributes.yearMonth" placeholder="Select month" required="required" autocomplete="off" class="report_date month form-control">
                                    <label for="month">Month</label>
                                </div>
                                <div class="row" id="range-form" v-else>
                                    <div class="col">
                                        <div class="form-group has-float-label has-required">
                                            <input type="date" v-model="fields.from_date" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" :max="attributes.date" autocomplete="off" />
                                            <label for="from_date">From Date</label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label has-required">
                                            <input type="date" v-model="fields.to_date" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" :max="attributes.date" autocomplete="off" />
                                            <label for="to_date">To Date</label>
                                        </div>
                                    </div>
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
            <div class="row" v-if="reportShow">
                <div class="col-sm-2 pr-0">
                    <div class="panel" style="height:98%">
                        <div class="panel-body">
                            <div class="form-group mb-2 report-section-fixed">
                                <label for="" class="m-0 fwb"><h5>Available Column </h5></label> 
                                <hr class="mt-2"> 
                                <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availableColumn">
                                    <input type="checkbox" v-model="fields.columns" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta" @change="availableColumnChagne"> 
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
                                        data-original-title="Print Report" style="font-size: 14px;"><i
                                        class="las la-print"></i></button>

                                        <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a>
                                    </div>
                                    <div class="col-sm-6" style="width: 50%; float:left">
                                        <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize">{{ fields.report_type }} Report </h4>
                                        <h5 style="text-align: center;">Total Employee <b>: {{ getData.totalEmployees }}</b></h5>
                                        <h5 v-if="fields.report_type === 'attendance'" style="text-align: center;">
                                            {{ getData.start_date }} To {{ getData.end_date }}
                                        </h5>
                                        <h5 v-if="fields.columns.includes('salary')"  style="text-align: center;">Total Salary <b>: {{ getData.totalSalary }}</b></h5>
                                    </div>
                                    <div class="col-sm-3" style="width: 25%; float:left"></div>
                                </div>
                            </div>
                            <div class="pageload" v-if="loader">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                            <div v-else class="report-section-fixed" v-on:scroll="onScroll">
                                <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">   
                                    <thead>
                                        <tr>
                                          <th v-for="col in columnSequence" class="capitalize cursor-pointer text-center" @click="sortBy(col.name)"> 
                                                <span v-html="columnName(col)"></span> 
                                                <span v-if="sort.field === col.name" class="dataTables_filter">
                                                    <i :class="sort.desc?'las la-sort-amount-down':'las la-sort-amount-up'"></i>
                                                </span>
                                            </th>
                                            <th v-if="fields.report_type === 'attendance'" v-for="addcol in getData.addColumnInfo" class="capitalize cursor-pointer text-center"> 
                                                <span>{{ addcol }}</span>
                                            </th>
                                            <th v-if="fields.report_type === 'attendance'" v-for="addcolsum in getData.addColumnSummary" class="capitalize cursor-pointer text-center"> 
                                                <span>{{ addcolsum }}</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>  
                                        <tr v-for="(d) in resultData">
                                            <td v-for="col in columnSequence">
                                                <p v-if="col.name === 'name' ||col.name === 'designation' ||col.name === 'department'" class="text-block-extra">
                                                    {{ d[col.name] }}
                                                </p>
                                                <p v-else>
                                                    {{ d[col.name] }}
                                                </p>
                                            </td>
                                            <td v-if="fields.report_type === 'attendance'" v-for="addcol in getData.addColumnInfo" :class="d.attendance[addcol].status === 'absent'?'table-danger':d.attendance[addcol].status === 'present'?d.attendance[addcol].info.late_status === '1'?'table-warning':'table-success':''" class="capitalize">
                                                <span v-if="d.attendance[addcol].status === 'present'">
                                                    <p class="text-block"> 
                                                        <span v-if="d.attendance[addcol].info.intime !== null && d.attendance[addcol].info.remarks !== 'DSI'">
                                                            {{ d.attendance[addcol].info.intime }}
                                                        </span>
                                                        <span v-else>
                                                            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                                        </span>
                                                         - 
                                                        <span>
                                                            {{ d.attendance[addcol].info.outtime }}
                                                        </span>
                                                    </p>
                                                </span>
                                                <span v-else >
                                                    {{ d.attendance[addcol].status }}
                                                </span>
                                            </td>
                                            
                                            <td v-if="fields.report_type === 'attendance'" v-for="adcolsum in getData.addColumnSummary">
                                                {{ d.attendance[adcolsum].status }}
                                            </td>
                                        </tr>
                                        <tr v-if="resultData.length === 0">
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
                    otnonot:['0'],
                    emp_type:['1','2'],
                    emp_status:['1'],
                    report_format: 0,
                    report_group:'as_unit_id',
                    year_month: '',
                    to_date: '',
                    from_date: '',
                    date_type: 'month',
                    columns:[{'sl':1,'name':'unit'},{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':8,'name':'designation'},{'sl':9,'name':'department'},{'sl':10,'name':'section'}],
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
                resultData:[],
                getData:[],
                sort: {
                    field: '',
                    format: 'text',
                    desc: false       
                },
                dataCount:0,
                dataLimit:100,
                clientHeight:0,
                availableColumn:[{'sl':1,'name':'unit'},{'sl':2,'name':'location'},{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':5,'name':'employee_type'},{'sl':6,'name':'gender'},{'sl':7,'name':'phone'},{'sl':8,'name':'designation'},{'sl':9,'name':'department'},{'sl':10,'name':'section'},{'sl':11,'name':'sub_section'},{'sl':12,'name':'doj'},{'sl':13,'name':'ot_nonot'},{'sl':14,'name':'service_length'},{'sl':15,'name':'grade_name'},{'sl':16,'name':'salary'},{'sl':17,'name':'floor'},{'sl':18,'name':'line'},{'sl':19,'name':'nid'},{'sl':20,'name':'blood_group'},{'sl':21,'name':'shift'},{'sl':22,'name':'last_education'},{'sl':23,'name':'father_name'},{'sl':24,'name':'mother_name'},{'sl':25,'name':'present_address'},{'sl':26,'name':'permanent_address'},{'sl':27,'name':'permanent_district'},{'sl':28,'name':'permanent_upazila'},{'sl':29,'name':'spouse_name'},{'sl':30,'name':'religion'},{'sl':31,'name':'rfid'}],
                
                desigCondition:[{'label':'=', 'name':'='},{'label':'<', 'name':'<'},{'label':'>', 'name':'>'},{'label':'<=', 'name':'<='},{'label':'>=', 'name':'>='},{'label':'-', 'name':'To'}],
                getType:['employee', 'attendance'],
                urldata:''
            }
        },
        props:['attributes'],
        
        computed: {
            columnSequence(){
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            },
            yearYear(){
                const current = new Date();
                const month = ((current.getMonth()+1) < 10 ? '0' : '') + (current.getMonth()+1);
                return current.getFullYear()+'-'+month;
            }
            // sortedData:function() {
                
            //     let self = this;
            //     let field = self.sort.field;
            //     if(field === 'designation'){
            //         field = 'grade_sequence';
            //     }else if(field === 'unit'){
            //         field = 'as_unit_id';
            //     }
            //     try {
            //         return self.resultData.sort((a,b) => {
            //             let modifier = 1;
            //             if(self.sort.desc) modifier = -1;
            //             if(self.sort.format === 'digit'){
            //                 if(a[field] < b[field]) return a[field] - b[field];
            //                 if(a[field] > b[field]) return b[field] - a[field];
                            
            //             }else{
            //                 if(a[field] < b[field]) return -1 * modifier;
            //                 if(a[field] > b[field]) return 1 * modifier;
            //                 return 0;
            //             }
                        
            //         });
            //     } catch (error) {
            //         console.log(error)
            //     }
            // }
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
                $('html, body').animate({
                    scrollTop: $("#report-section-container").offset().top
                }, 2000);

                let self = this;
                self.fields.export = '';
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
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            self.availableColumnChagne();
                        }, 1000); 
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                })
            },
            sortBy: function (field){
                // if(['designation', 'unit', 'salary'].includes(field)){
                //     this.sort.format = 'digit';
                // }else{
                //     this.sort.format = 'text';
                // }

                // if(field == this.sort.field){
                //     this.sort.desc = !this.sort.desc
                // }else{
                //     this.sort.field = field;
                //     this.sort.desc = true;
                // }
                
            },
            onScroll: function (event){
                // let content = event.target;
                // let st = content.scrollTop;
                // let sh = content.scrollHeight;
                // let ch = content.clientHeight;
                // let scrollHeight = Math.ceil(st + ch);
                // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
                //     this.clientHeight = scrollHeight;
                //     this.infinityScroll();
                // }
            },

            infinityScroll(){
                let self = this;
                if(self.getData.data.length > self.dataCount){
                    setTimeout(function(){
                        let start = self.dataCount;
                        let end = start + self.dataLimit;
                        let data = self.getData.data.slice(start, end);
                        self.resultData = self.resultData.concat(data);
                        self.dataCount = self.resultData.length;
                    }, 400);
                }else{
                    console.log('No data found!')
                } 
            },
            reportChange(){
                let type = this.fields.report_type;
                this.columnSection = false;
                this.monthSection = false;
                if(type === 'employee'){
                    this.fields.columns =[{'sl':1,'name':'unit'},{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':8,'name':'designation'},{'sl':9,'name':'department'},{'sl':10,'name':'section'}];
                    this.columnSection = true;
                }else if(type === 'attendance'){
                    this.monthSection = true;
                    this.fields.columns =[{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':8,'name':'designation'}];
                }
                
            },
            availableColumnChagne(){
                let self = this;
                var query = $.param(self.fields);
                self.urldata = '/hr/reports/employees-report?'+query+'&export=excel';
            }
            
        },
        mounted(){
            this.getSection = this.attributes.section;
            this.getDesignation = this.attributes.designation;
            this.fields.min_sal = this.attributes.salaryMin;
            this.fields.max_sal = this.attributes.salaryMax;
            this.fields.year_month = this.attributes.yearMonth;
            this.fields.to_date = this.attributes.date;
            this.fields.from_date = this.attributes.date;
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
    .table-warning {
        background-color: #fff271;
    }
    .table-danger {
        background-color: #ff7775;
    }
    .table-success {
        background-color: #4ac223;
    }
    @media print {
        .text-block {
          white-space: nowrap !important;
          width: 80px !important;
        }
    }
    .text-block {
      white-space: nowrap;
      width: 80px;
    }
    .text-block-extra {
      width: 200px;
    }
</style>