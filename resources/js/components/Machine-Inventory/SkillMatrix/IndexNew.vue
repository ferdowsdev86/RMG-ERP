<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">
                        <div data-v-2edc8225="" class="col-9 py-0">
                            <ul data-v-2edc8225="" id="pills-tab" role="tablist" class="nav nav-pills mb-1 pl-0">
                                <li data-v-2edc8225="" role="presentation" class="nav-item">
                                    <button data-v-2edc8225="" id="pills-package-tab"
                                        data-toggle="pill" data-target="#pills-package" type="button" role="tab" aria-controls="pills-pi"
                                        aria-selected="true" @click="activeTabChenge('skll-matrix')" class="nav-link active">
                                        <i data-v-2edc8225="" class="fa fa-braille"></i>
                                        skill-matrix
                                    </button>
                                </li>
                                <li data-v-2edc8225="" role="presentation" class="nav-item">
                                    <button data-v-2edc8225="" id="pills-package-tab"
                                        data-toggle="pill" data-target="#pills-head_cut" @click="activeTabChenge('operation-skll-matrix')" type="button" role="tab" aria-controls="pills-pi"
                                        aria-selected="true" class="nav-link">
                                        <i data-v-2edc8225="" class="las la-users"></i> Operation Wise Manpower
                                    </button>
                                </li>
                                <li data-v-2edc8225="" role="presentation" class="nav-item">
                                    <button data-v-2edc8225="" id="pills-package-tab"
                                        data-toggle="pill" data-target="#pills-head_cut" @click="activeTabChenge('Pg-skll-matrix')" type="button" role="tab" aria-controls="pills-pi"
                                        aria-selected="true" class="nav-link">
                                        <i data-v-2edc8225="" class="las la-users"></i> PG Skill Matrix
                                    </button>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12" style="margin:0px; padding:0px;" v-if="activeTab === 'Pg-skll-matrix'">
            <div class="col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <div class="row">
                            <div class="col-sm-2 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.unit_id" :options="hr_units" label="hr_unit_short_name" @input="unitChenge"
                                                        :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                    <template slot="no-options">
                                                    Type to search unit ...
                                                    </template>
                                                    </v-select>
                                    <label for="unit_id">Unit</label>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.line_id" :options="query.unit_id ? attributes.lines[hr_units.find(u => parseInt(u.hr_unit_id) === parseInt(query.unit_id)).hr_unit_short_name] : []" label="line_name" :reduce="line => line.line_id" id="attributes." placeholder="Type to line ...">
                                        <template slot="no-options">
                                            Type to line ...
                                        </template>
                                    </v-select>
                                    <label for="attributes.">Line No</label>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.pg_id" :options="attributes.process_grade" label="name" :reduce="pg => pg.id" id="process_grade" placeholder="Type to search grade ...">
                                        <template slot="no-options">
                                            Type to search Grade ...
                                        </template>
                                    </v-select>
                                    <label for="process_grade">Process Grade</label>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <!-- <v-select v-model="query.floor_id" :options="attributes.hrfloor" label="hr_floor_name" :reduce="oper => oper.id" id="floor_name" placeholder="Type to search floor name ...">
                                        <template slot="no-options">
                                            Type to search floor ...
                                        </template>
                                    </v-select> -->
                                    <!-- <v-select v-model="query.line_id" :options="query.unit_id ? attributes.hrfloor[query.unit_id] : []" label="line_name" :reduce="line => line.line_id" id="attributes." placeholder="Type to line ...">
                                        <template slot="no-options">
                                            Type to line ...
                                        </template>
                                    </v-select> -->
                                        <v-select v-model="query.floor_id" :options="query.unit_id ? attributes.hrfloor[query.unit_id] : []" label="name"
                                            :reduce="floor=>floor.hr_floor_id" id="floor_id" placeholder="Type to search floor ...">
                                        <template slot="no-options">
                                        Type to search floor ...
                                        </template>
                                        </v-select>
                                    <label for="floor_id">Floor Name</label>
                                </div>
                            </div>

                            <!-- <div class="col-sm-4 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.designation_id" :options="designations" label="hr_designation_name"
                                                        :reduce="designation=>designation.hr_designation_id" id="designation_id" placeholder="Type to search designation ...">
                                                    <template slot="no-options">
                                                    Type to search designation ...
                                                    </template>
                                                    </v-select>
                                    <label for="designation_id">Designation</label>
                                </div>
                            </div> -->

                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label">
                                    <input
                                        type="date"
                                        v-model="query.date"
                                        class="report_date datepicker form-control"
                                        id="from_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="from_date">Date</label>
                                </div>
                            </div>


                            <div class="col-sm-5 col-md-2" >
                                <div class="form-group m-0 text-center" style="width: 50%;float: left;">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm mr-3 text-white" title="Search"
                                        @click="getDataPGSkillMatrix()"
                                    >
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm  text-white" title="Reset"
                                        @click="reload()"
                                    >
                                        <i class="fa fa-refresh"></i>
                                    </button>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row" v-if="loader">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else>
                <PGSkillMatrix :item="PGSkillMatrixDataGet"/>
            </div>
        </div>
        <div class="col-md-12" style="margin:0px; padding:0px;" v-if="activeTab === 'operation-skll-matrix'">
            <div class="col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <div class="row">
                            <div class="col-sm-2 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.unit_id" :options="hr_units" label="hr_unit_short_name" @input="unitChenge"
                                                        :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                    <template slot="no-options">
                                                    Type to search unit ...
                                                    </template>
                                                    </v-select>
                                    <label for="unit_id">Unit</label>
                                </div>
                            </div>
                            <!-- <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.employee_id" :filterable="false" :options="employees" label="employee_name"
                                                        :reduce="employee=>employee.associate_id" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                        <template slot="no-options">
                                        Type to search employee ...
                                        </template>
                                    </v-select>
                                    <label for="employee_id">Employee ID</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="text"
                                    v-model="query.name" />
                                    <label for="name">Name</label>
                                </div>
                            </div> -->
                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.line_id" :options="query.unit_id ? attributes.lines[hr_units.find(u => parseInt(u.hr_unit_id) === parseInt(query.unit_id)).hr_unit_short_name] : []" label="line_name" :reduce="line => line.line_id" id="attributes." placeholder="Type to line ...">
                                        <template slot="no-options">
                                            Type to line ...
                                        </template>
                                    </v-select>
                                    <label for="attributes.">Line No</label>
                                </div>
                            </div>
                            <!-- <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="text"
                                    v-model="query.contact_no" />
                                    <label for="contact_no">Contact No.</label>
                                </div>
                            </div> -->
                            <!-- <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="text"
                                    v-model="query.grade_id" />
                                    <label for="grade">Grade</label>
                                </div>
                            </div> -->
                            <div class="col-sm-4 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.designation_id" :options="designations" label="hr_designation_name"
                                                        :reduce="designation=>designation.hr_designation_id" id="designation_id" placeholder="Type to search designation ...">
                                                    <template slot="no-options">
                                                    Type to search designation ...
                                                    </template>
                                                    </v-select>
                                    <label for="designation_id">Designation</label>
                                </div>
                            </div>

                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label">
                                    <input
                                        type="date"
                                        v-model="query.date"
                                        class="report_date datepicker form-control"
                                        id="from_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="from_date">Date</label>
                                </div>
                            </div>
                            <!-- <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label">
                                    <input
                                        type="date"
                                        v-model="query.to_date"
                                        @change="setToDate"
                                        class="report_date datepicker form-control"
                                        id="to_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="to_date">To DOJ</label>
                                </div>
                            </div> -->
                            <!-- <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.pg_id" :options="attributes.process_grade" label="name" :reduce="pg => pg.id" id="process_grade" placeholder="Type to search grade ...">
                                        <template slot="no-options">
                                            Type to search Grade ...
                                        </template>
                                    </v-select>
                                    <label for="process_grade">Process Grade</label>
                                </div>
                            </div> -->
                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.op_id" :options="attributes.operationList" label="operation_name" :reduce="oper => oper.id" id="operation_name" placeholder="Type to search operation name ...">
                                        <template slot="no-options">
                                            Type to search Operation ...
                                        </template>
                                    </v-select>
                                    <label for="operation_name">Operation Name</label>
                                </div>
                            </div>

                            <div class="col-sm-5 col-md-2" >
                                <div class="form-group m-0 text-center" style="width: 50%;float: left;">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm mr-3 text-white" title="Search"
                                        @click="getDataOperation()"
                                    >
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm  text-white" title="Reset"
                                        @click="reload()"
                                    >
                                        <i class="fa fa-refresh"></i>
                                    </button>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row" v-if="loader">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="row">


                <div class="col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body color-list">
                            <div class="row" >
                                    <div class="col-sm-3" style="width: 25%; float: left">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>

                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                            title="Download Details" data-original-title="Excel Download"
                                            style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                    <h4 class="text-center font-weight-bold">
                                        <!-- Style Reconciliation Report -->
                                        <br>
                                    </h4>
                                </div>
                                <br>
                                <div id="printarea">
                                    <table data-v-4b997e69="" id="app-table" class="table table-striped table-bordered table-sm datatable-custom-grid">
                                        <thead data-v-4b997e69="">
                                            <tr style="background: #089bab24;">
                                                <th colspan="2" class="text-center table-title pr-4" >
                                                    Total
                                                </th>
                                                <th  class="text-center table-title pr-4" >
                                                    {{ totalEmployees(operationDataGet) }}
                                                </th>
                                                <th  class="text-center table-title pr-4" >
                                                    {{ totalPresents(operationDataGet) }}
                                                </th>
                                                <th class="text-center table-title pr-4" >
                                                    {{ totalAbsents(operationDataGet) }}
                                                </th>
                                            </tr>
                                            <tr data-v-4b997e69="">
                                                <th data-v-4b997e69="" class="text-center table-title pr-4" style="width: 40px;">
                                                    SL
                                                </th>
                                                <th data-v-4b997e69="" class="text-center table-title pr-4" style="width: 200px;">
                                                    Operation Name
                                                </th>
                                                <th data-v-4b997e69="" class="text-center table-title pr-4" style="width: 50px;">
                                                    Number of Employees
                                                </th>
                                                <th data-v-4b997e69="" class="text-center table-title pr-4" style="width: 50px;">
                                                    Number of Presents
                                                </th>
                                                <th data-v-4b997e69="" class="text-center table-title pr-4" style="width: 50px;">
                                                    Number of Absents
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody data-v-4b997e69="">
                                            <tr data-v-4b997e69="" class="hover:bg-blue-100 transition duration-200" id="id_4146" v-for="(row, index) in operationDataGet" @click="employeeDetels(row)">
                                                <td data-v-4b997e69="" style="text-align: center;"> {{ index+1 }} </td>
                                                <td data-v-4b997e69="" style="text-align: left;" > {{ row.operation_name }} </td>
                                                <td data-v-4b997e69="" style="text-align: center;">{{ row.number_of_employees }}</td>
                                                <td data-v-4b997e69="" style="text-align: center;">{{ row.number_of_presents }}</td>
                                                <td data-v-4b997e69="" style="text-align: center;">{{ row.number_of_absents }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="right_modal_item" v-if="employeeDetelsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:70% !important;">
                    <div class="modal-content">
                        <div class="modal-header" data-v-4b997e69 style="background-color: rgb(8, 155, 171);">
                            <a class="view prev_btn-job"style="color: #fff;" @click="employeeDetelsModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="color: #fff;"> Operation-wise Employee List</h5>
                            <button type="button" class="close" @click="employeeDetelsModal = false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="col-sm-12" style="width: 100%; float: left">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printFunctionDteles()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="excelDownloadDteles()" data-toggle="tooltip" data-placement="top"
                                    title="Download Details" data-original-title="Excel Download"
                                    style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                            <div class="col-sm-12" style="padding: 0px; margin: 0px;" id="printareaDteles">
                                <h3 class="pt-2 pb-2"> {{ employeeDetelsData.operation_name  }}</h3>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr class="bg-primary">
                                            <th class="text-center bg-primary font-weight-bold" style="widtd:10px;">SL.</th>
                                            <th class="text-center bg-primary font-weight-bold"  style="widtd:100px;">Employee ID</th>
                                            <th class="text-center bg-primary font-weight-bold" >Name</th>
                                            <th class="text-center font-weight-bold">Contact No.</th>
                                            <th class="text-center bg-primary font-weight-bold" >Grade</th>
                                            <th class="text-center bg-primary font-weight-bold" >Designation</th>
                                            <th class="text-center bg-primary font-weight-bold" >No. Of Machine</th>
                                            <th class="text-center bg-primary font-weight-bold" >Line No.</th>
                                            <th class="text-center bg-primary font-weight-bold" >Attendance</th>
                                        </tr>
                                        <!-- {{ employeeDetelsData.employee_row }} -->
                                        <!-- v-if="employeeDetelsData.employee_row.length > 0" -->
                                        <tr  v-for="(row,i) in employeeDetelsData.employee_row" :key="i">
                                            <td class="text-center">
                                                {{ i+1 }}
                                            </td>
                                            <td class="text-center">
                                                {{ row.employee_id }}
                                            </td>
                                            <td class="text-left">
                                                {{ row.name }}
                                            </td>
                                            <td class="text-left">
                                                {{ row.contract_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ row.grade }}
                                            </td>
                                            <td class="text-left">
                                                {{ row.designation }}
                                            </td>
                                            <td class="text-center">
                                                {{ row.machine }}
                                            </td>
                                            <td class="text-left">
                                                {{ row.line }}
                                            </td>
                                            <td class="text-center">
                                                {{ row.attendance }}
                                            </td>

                                        </tr>

                                        <!-- <tr v-else>
                                            <td
                                                colspan="9"
                                                class="text-center"
                                            >
                                                No Records
                                            </td>
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12" style="margin:0px; padding:0px;" v-if="activeTab === 'skll-matrix'">
            <div class="col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <div class="row">
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.unit_id" :options="hr_units"  @input="unitChenge()" label="hr_unit_short_name"
                                                        :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                    <template slot="no-options">
                                                    Type to search unit ...
                                                    </template>
                                                    </v-select>
                                    <label for="unit_id">Unit</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.employee_id" :filterable="false" :options="employees" label="employee_name"
                                                        :reduce="employee=>employee.associate_id" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                        <template slot="no-options">
                                        Type to search employee ...
                                        </template>
                                    </v-select>
                                    <label for="employee_id">Employee ID</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="text"
                                    v-model="query.name" />
                                    <label for="name">Name</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.line_id" :options="query.unit_id ? attributes.lines[hr_units.find(u => parseInt(u.hr_unit_id) === parseInt(query.unit_id)).hr_unit_short_name] : []" label="line_name" :reduce="line => line.line_id" id="attributes." placeholder="Type to line ...">
                                        <template slot="no-options">
                                            Type to line ...
                                        </template>
                                    </v-select>
                                    <label for="attributes.">Line No</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="text"
                                    v-model="query.contact_no" />
                                    <label for="contact_no">Contact No.</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="text"
                                    v-model="query.grade_id" />
                                    <label for="grade">Grade</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.designation_id" :options="designations" label="hr_designation_name"
                                                        :reduce="designation=>designation.hr_designation_id" id="designation_id" placeholder="Type to search designation ...">
                                                    <template slot="no-options">
                                                    Type to search designation ...
                                                    </template>
                                                    </v-select>
                                    <label for="designation_id">Designation</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label">
                                    <input
                                        type="date"
                                        v-model="query.from_date"
                                        @change="setFromDate"
                                        class="report_date datepicker form-control"
                                        id="from_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="from_date">From DOJ</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label">
                                    <input
                                        type="date"
                                        v-model="query.to_date"
                                        @change="setToDate"
                                        class="report_date datepicker form-control"
                                        id="to_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="to_date">To DOJ</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.pg_id" :options="attributes.process_grade" label="name" :reduce="pg => pg.id" id="process_grade" placeholder="Type to search grade ...">
                                        <template slot="no-options">
                                            Type to search Grade ...
                                        </template>
                                    </v-select>
                                    <label for="process_grade">Process Grade</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="query.op_id" :options="attributes.operationList" label="operation_name" :reduce="oper => oper.id" id="operation_name" placeholder="Type to search operation name ...">
                                        <template slot="no-options">
                                            Type to search Grade ...
                                        </template>
                                    </v-select>
                                    <label for="operation_name">Operation Name</label>
                                </div>
                            </div>

                            <div class="col-sm-5 col-md-2">
                                <div class="form-group m-0 text-center" style="width: 50%;float: left;">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm mr-3 text-white" title="Search"
                                        @click="getData()"
                                    >
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm  text-white" title="Reset"
                                        @click="reload()"
                                    >
                                        <i class="fa fa-refresh"></i>
                                    </button>
                                </div>
                                <div class="form-group m-0 text-right" v-if="!loader" style="width: 50%;float: left;">
                                    <button type="button" @click="addItem" class="btn btn-primary btn-sm text-white"><i class="las la-plus-circle"></i> Add New</button>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="panel-body color-list">
                <!-- <div class="panel panel-info"> -->
                    <!-- <div class="panel-body color-list" style="zoom: 95%;"> -->
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            ref="inside"
                            :exports="exports"
                            @clicked="operationModal"
                        />
                    <!-- </div> -->
                </div>
                </div>
            </div>

            <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="closeModal" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Skill Matrix</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <div class="container-fluid pt-3">
                                        <div class="row"  v-if="modalType == 'Add'">
                                            <label class="switch mr-2">
                                                <input type="checkbox" @click="toggleCheckbox">
                                                <div class="slider round"></div>
                                            </label>
                                            <b class="mr-2">Employee Type:</b> <span v-html="this.fields.employee_type ? 'NEW' : 'OLD'"></span>
                                            &nbsp;&nbsp;&nbsp;<button type="button" v-if="this.fields.employee_type" class="btn btn-sm btn-outline-success" @click="recruitmentList()"><i class="fa fa-list"></i> Recruitment List</button>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-2 p-1" v-if="modalType == 'Add'">
                                                <template v-if="this.fields.employee_type">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.employee_id" :filterable="false" @input="setEmployeeData" :options="employees" label="employee_name"
                                                            :reduce="employee=>employee.associate_id" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                                        <template slot="no-options">
                                                        Type to search employee ...
                                                        </template>
                                                        </v-select>
                                                        <label for="employee_id" >Employee</label>
                                                        <small v-if="errors.employee_id" class="text-danger">{{ errors.employee_id[0] }}</small>
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <div class="form-group has-required has-float-label" style="float: left;width: 65%;">
                                                        <v-select v-model="fields.employee_id" :filterable="false" @input="setEmployeeData" :options="employees" label="employee_name"
                                                            :reduce="employee=>employee.associate_id" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                                        <template slot="no-options">
                                                        Type to search employee ...
                                                        </template>
                                                        </v-select>
                                                        <label for="employee_id" >Employee</label>
                                                        <small v-if="errors.employee_id" class="text-danger">{{ errors.employee_id[0] }}</small>
                                                    </div>
                                                    <div class="has-float-label" style="float: inline-start;width: 33%;margin-left: -8px;">
                                                        <button @click="startScanning" type="button" class="btn btn-primary btn-sm text-white btn-sm ml-2">
                                                            <i class="las la-qrcode"></i> Scan
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="modalType == 'Edit' && fields.employee_id">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" v-model="fields.employee_id" class="form-control bg-white" id="employee_id" readonly>
                                                    <label for="employee_id" >Employee ID</label>
                                                    <small v-if="errors.employee_id" class="text-danger">{{ errors.employee_id[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="modalType == 'Edit'">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" v-model="fields.as_name" class="form-control bg-white" id="as_name" readonly>
                                                    <label for="as_name" >Name</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="modalType == 'Edit'">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" v-model="fields.contact" class="form-control bg-white" id="contact" readonly>
                                                    <label for="contact" >Contact No.</label>
                                                </div>
                                            </div>

                                            <div class="col-md-2 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control bg-white" id="hr_unit_short_name" v-model="fields.hr_unit_short_name" readonly>
                                                    <label for="hr_unit_short_name">Unit</label>
                                                    <small v-if="errors.hr_unit_short_name" class="text-danger">{{ errors.hr_unit_short_name[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-md-2 p-1"  v-if="this.fields.employee_type">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control bg-white" id="hr_section_name" v-model="fields.hr_section_name" readonly>
                                                    <label for="hr_section_name">Section</label>
                                                    <small v-if="errors.hr_section_name" class="text-danger">{{ errors.hr_section_name[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1"  v-if="this.fields.employee_type">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.hr_subsec_name" readonly>
                                                    <label for="hr_subsec_name">Sub Section</label>
                                                    <small v-if="errors.hr_subsec_name" class="text-danger">{{ errors.hr_subsec_name[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.grade" readonly>
                                                    <label for="grade" >Grade</label>
                                                    <small v-if="errors.grade" class="text-danger">{{ errors.grade[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-else>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.old_grade" readonly>
                                                    <label for="grade" >Present Grade</label>
                                                    <small v-if="errors.grade" class="text-danger">{{ errors.grade[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="this.fields.employee_type">
                                                <div class="form-group  has-required has-float-label">
                                                    <v-select v-model="fields.new_emp_designation_id" :options="designations" @input="designationWiseGradeNew" label="hr_designation_name"
                                                        :reduce="designation=>designation.hr_designation_id" id="new_emp_designation_id" placeholder="Type to search grade ...">
                                                    <template slot="no-options">
                                                    Type to search grade ...
                                                    </template>
                                                    </v-select>
                                                    <label for="new_emp_designation_id" >Proposed Designation</label>
                                                    <small v-if="errors.new_emp_designation_id" class="text-danger">{{ errors.new_emp_designation_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control bg-white" id="designation" v-model="fields.designation" readonly>
                                                    <label for="designation">Present Designation</label>
                                                    <small v-if="errors.designation" class="text-danger">{{ errors.designation[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <!-- <input type="text" class="form-control" id="line_no" v-model="fields.line_name"> -->
                                                    <v-select v-model="fields.line_id" :options="fields.hr_unit_short_name ? attributes.lines[fields.hr_unit_short_name] : []" label="line_name"
                                                        :reduce="l=>l.line_id" id="hr_line_id" placeholder="Type to line ...">
                                                    <template slot="no-options">
                                                    Type to line ...
                                                    </template>
                                                    </v-select>
                                                    <label for="hr_line_id">Line No.</label>
                                                    <small v-if="errors.hr_line_id" class="text-danger">{{ errors.line_no[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control bg-white" id="doj" v-model="fields.doj" readonly>
                                                    <label for="doj">Date Of Joining</label>
                                                    <small v-if="errors.doj" class="text-danger">{{ errors.doj[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control bg-white" id="total_experience" v-model="fields.total_experience" readonly>
                                                    <label for="total_experience">Total Year Of Experience</label>
                                                    <small v-if="errors.total_experience" class="text-danger">{{ errors.total_experience[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="date" class="form-control" id="last_update_date" v-model="fields.last_update_date" >
                                                    <label for="last_update_date">Last Update</label>
                                                    <small v-if="errors.last_update_date" class="text-danger">{{ errors.last_update_date[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control bg-white" id="noom" v-model="fields.noom" readonly>
                                                    <label for="noom">No Of Operating M/C</label>
                                                    <small v-if="errors.noom" class="text-danger">{{ errors.noom[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control bg-white" id="noop" v-model="fields.noop" readonly>
                                                    <label for="noop">No Of Operation</label>
                                                    <small v-if="errors.noop" class="text-danger">{{ errors.noop[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control bg-white" id="present_salary" v-model="fields.present_salary" readonly>
                                                    <label for="present_salary">Present Salary</label>
                                                    <small v-if="errors.present_salary" class="text-danger">{{ errors.present_salary[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="new_employee_salary" v-model="fields.new_employee_salary" >
                                                    <label for="present_salary">Salary</label>
                                                    <small v-if="errors.new_employee_salary" class="text-danger">{{ errors.new_employee_salary[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="proposed_increment" v-model="fields.proposed_increment" @keyup="calculateGrossSalary" :class="fields.proposed_increment < 0?'form-control bg-warning':'form-control'">
                                                    <label for="proposed_increment">Proposed Increment</label>
                                                    <small v-if="errors.proposed_increment" class="text-danger">{{ errors.proposed_increment[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.grade" readonly>
                                                    <label for="grade" >Proposed Grade</label>
                                                    <small v-if="errors.grade" class="text-danger">{{ errors.grade[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <v-select v-model="fields.proposed_grade_id" :options="proposedDesignations" label="hr_designation_name"  @input="designationWiseGradeOld"
                                                        :reduce="designation=>designation.hr_designation_id" id="hr_designation_id" placeholder="Type to search grade ...">
                                                    <template slot="no-options">
                                                    Type to search grade ...
                                                    </template>
                                                    </v-select>
                                                    <label for="hr_designation_id" >Proposed Designation</label>
                                                    <small v-if="errors.hr_designation_id" class="text-danger">{{ errors.hr_designation_id[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-1" v-if="!this.fields.employee_type">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control " id="proposed_gross_salary" v-model="fields.proposed_gross_salary" readonly>
                                                    <label for="proposed_gross_salary">Proposed Gross Salary</label>
                                                    <small v-if="errors.proposed_gross_salary" class="text-danger">{{ errors.proposed_gross_salary[0] }}</small>
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-2 p-1">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control " id="process_grade" v-model="fields.process_grade">
                                                    <label for="process_grade">Process Grade</label>
                                                    <small v-if="errors.process_grade" class="text-danger">{{ errors.process_grade[0] }}</small>
                                                </div>
                                            </div> -->
                                        </div>
                                <div class="row" v-if="loader2">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div class="pageload report-section-fixed">
                                                        <div class="animationLoading">
                                                            <div id="container-loader">
                                                                <div id="one"></div>
                                                                <div id="two"></div>
                                                                <div id="three"></div>
                                                            </div>
                                                            <div id="four"></div>
                                                            <div id="five"></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="row" >

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr class="bg-primary">
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2" style="widtd:150px;">M/C</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2" style="widtd:150px;">Operation</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">SMV</td>
                                                        <td class="text-center font-weight-bold" colspan="5">Avg. Cycle Time</td>

                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">Avg. Cycle Time</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">Effeciency Level (%)</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">Earned Point</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">Process Grade</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">Remarks</td>
                                                        <td class="text-center bg-primary font-weight-bold" rowspan="2">Action</td>
                                                    </tr>
                                                    <tr class="bg-primary">
                                                        <td class="text-center font-weight-bold">1</td>
                                                        <td class="text-center font-weight-bold">2</td>
                                                        <td class="text-center font-weight-bold">3</td>
                                                        <td class="text-center font-weight-bold">4</td>
                                                        <td class="text-center font-weight-bold">5</td>
                                                    </tr>
                                                    <tr v-show="fields.skills.length" v-for="(skill,i) in fields.skills" :key="i">
                                                        <td class="text-center">
                                                            <v-select id="machine_id" style="width:150px;" @input="total_machine()" class="select-data" v-model="skill.machine_id"
                                                                :options="machines"
                                                                label="machine_short_name" :reduce="(machine) => machine.id"
                                                                placeholder="Choose machine ..."
                                                            ></v-select>
                                                        </td>
                                                        <td class="text-center">
                                                            <v-select id="operation_id"  style="width:150px;" @input="total_operation(skill)" class="select-data" v-model="skill.operation_id"
                                                                :options="operations"
                                                                label="operation_name" :reduce="(operation) => operation.id"
                                                                placeholder="Choose operation ..."
                                                            ></v-select>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`smv_${i}`" class="form-control" v-model="skill.assemble" @input="calculateEfficiencyLevel(skill)" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`cycle1_${i}`" class="form-control" v-model="skill.cycle1" @input="calculateAvgCycleTime(skill)" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`cycle2_${i}`" class="form-control" v-model="skill.cycle2" @input="calculateAvgCycleTime(skill)" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`cycle3_${i}`" class="form-control" v-model="skill.cycle3" @input="calculateAvgCycleTime(skill)" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`cycle4_${i}`" class="form-control" v-model="skill.cycle4" @input="calculateAvgCycleTime(skill)" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`cycle5_${i}`" class="form-control" v-model="skill.cycle5" @input="calculateAvgCycleTime(skill)" />
                                                        </td>
                                                        <td class="text-center">{{ skill.average_cycle }}</td>
                                                        <td class="text-center">{{ skill.efficiency_level }}%</td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`earn_point_${i}`" class="form-control text-center" v-model="skill.earn_point" readonly>
                                                        </td>
                                                        <td class="text-center">
                                                            <template>
                                                                <v-select :id="`pg_id_${i}`" style="width:120px;" class="select-data" v-model="skill.pg_id"
                                                                :options="attributes.process_grade"
                                                                label="name" :reduce="(gd) => gd.id"
                                                                placeholder="Select Please ..."
                                                            ></v-select>
                                                            </template>
                                                            <!-- <template v-if="fields.skills.filter(item => parseFloat(item.efficiency_level) > 0).reduce((maxIdx, item, idx, arr) => parseFloat(item.efficiency_level) > parseFloat(arr[maxIdx].efficiency_level) ? idx : maxIdx, 0) === i">
                                                                <v-select :id="`pg_id_${i}`" style="width:120px;" class="select-data" v-model="skill.pg_id"
                                                                :options="attributes.process_grade"
                                                                label="name" :reduce="(gd) => gd.id"
                                                                placeholder="Select Please ..."
                                                            ></v-select>
                                                            </template> -->
                                                        </td>

                                                        <td class="text-center">
                                                            <input type="text" :id="`remarks_${i}`" class="form-control" v-model="skill.remarks">
                                                        </td>
                                                        <td class="text-center">
                                                            <button v-if="parseInt(i) !== 0" type="button" data-toggle="tooltip"
                                                                data-placement="top" title="Remove"
                                                                data-original-title="Remove"
                                                                class="btn btn-xs btn-danger text-white" @click="
                                                                    removeRow(
                                                                        i
                                                                    )
                                                                ">
                                                                <i class="ace-icon fa fa-trash">
                                                                </i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr v-show="fields.skills.length">
                                                        <td colspan="2">
                                                            <button type="button" data-toggle="tooltip"
                                                                data-placement="top" title="Add More"
                                                                data-original-title="Add More"
                                                                class="btn btn-xs btn-success text-white" @click="
                                                                    addRow()
                                                                ">
                                                                <i class="ace-icon fa fa-plus-circle">
                                                                </i>
                                                            </button>
                                                        </td>
                                                        <td colspan="7" class="text-right">Average</td>
                                                        <td class="text-center">{{ fields.average_efficiency }}%</td>
                                                        <td class="text-center">{{ fields.total_earn_point }}</td>
                                                        <td colspan="3"></td>
                                                    </tr>
                                                    <tr v-show="!fields.skills.length">
                                                        <td
                                                            colspan="14"
                                                            class="text-center"
                                                        >
                                                            No Records
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="closeModal"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                    <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- show po modal -->
            <div class="modal fade apps-modal" id="poModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:auto; width: 75%; left: 8%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center">New Employees List</h4>
                            <hr>
                        <div class="item_section quick-bom-table">
                                <div v-if="po_loading" class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                    <div id="seven"></div>
                                </div>
                                <div v-else>
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList" style= "width:100%;">
                                        <thead>
                                            <tr class="text-center active">
                                                <th width="100" class="vertical-align bg-primary text-white">Name</th>
                                                <th width="100" class="vertical-align bg-primary text-white">Unit</th>
                                                <th width="100" class="vertical-align bg-primary text-white">Designation</th>
                                                <th width="100" class="vertical-align bg-primary text-white">Section</th>
                                                <th width="100" class="vertical-align bg-primary text-white">Sub Section</th>
                                                <th width="100" class="vertical-align bg-primary text-white">DOJ</th>
                                                <th width="100" class="vertical-align bg-primary text-white">Contract No</th>
                                                <th style="width:2% !important; z-index: 2;" class="vertical-align bg-primary">
                                            </th>
                                            </tr>
                                        </thead>

                                        <tbody class="xyz-body">
                                            <tr class="text-center" v-for="employee in employees" :class="employee.revision_status == '1'?'table-success':''">
                                                <td>{{employee.as_name}}</td>
                                                <td>{{employee.hr_unit_short_name}}</td>
                                                <td>{{employee.hr_designation_name}}</td>
                                                <td>{{employee.hr_section_name}}</td>
                                                <td>{{employee.hr_subsec_name}}</td>
                                                <td>{{employee.as_doj}}</td>
                                                <td>{{employee.as_contact}}</td>
                                                <td>
                                                    <div class="custom-control custom-radio custom-control-inline move-radio" v-if="employee.revision_status != '1'">
                                                        <input type="radio" class="custom-control-input" :id="'item-'+employee.associate_id" :value="employee" v-model="select_employee" @change="itemOnChange(employee, $event)">
                                                        <label class="custom-control-label control-labelbox" :for="'item-'+employee.associate_id"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                            <div class="row" style="margin-top: 20px !important;">
                                <div class="col-sm-8"></div>
                                <div class="col-sm-2">

                                </div>
                                <div class="col-sm-2" >
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="setEmployeeData()"> <i class="fa fa-check"></i> OK &nbsp; </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- start :: modal -->
            <div id="splTrack-modal"  v-if="operation" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
                <div class="modal-dialog modal-dialog-centered right-modal-width" role="document" >
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i></i> Operation Name List   </h5>
                            <button type="button" class="close  text-white"  @click="operation = false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col text-center">Sl.No</th>
                                                <th class="text-center" scope="col text-center">Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(data,i) in operationData" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-left">{{ data.operation_name }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-right pt-3">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="operation = false"><i class="las la-times"></i> Close</button>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end :: modal -->


            <!-- QR Code Model  -->
                    <div class="modal fade" id="qrScannerModal" tabindex="-1" role="dialog" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header py-2">
                                    <h5 class="modal-title" id="qrScannerModalLabel">📷 Scan QR/Barcode</h5>
                                    <button type="button" class="close" @click="stopScanning">
                                    <span>&times;</span>
                                    </button>
                                </div>
                                <div v-show="isScanning" id="reader" class="scanner-frame"></div>
                            </div>
                        </div>
                    </div>
                <!-- end :: QR Code Model  -->



            <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
        </div>

    </div><!-- /.page-content -->
</template>

<script>
import Pagination from '../../Pagination.vue';
import { Html5Qrcode, Html5QrcodeSupportedFormats } from "html5-qrcode";
import DataTable from '@/components/DataTable.vue';
import PGSkillMatrix from '../reports/PgSkillMatrix.vue';
import ViewModal from './ViewModal.vue';
export default {
name: "SkillMatrixList",
props: ['attributes'],
components: { ViewModal,Pagination,DataTable,PGSkillMatrix },
data() {
    return {
        url: window.location.origin,
        loading: true,
        viewModal: false,
        entryModal: false,
        employeeDetelsModal: false,
        operation: false,
        po_loading: false,
        isModalVisible: false,
        modalType:'Add',
        modalTitle:'',
        tableData:[],
        employeeDetelsData:[],
        operationData:[],
        operationDataGet:[],
        PGSkillMatrixDataGet:[],
        select_employee:[],
        activeTab: this.attributes.activeTab ?? 'skll-matrix',
        urldata:"",
        isScanning:false,
        query: {
            employee_id: "",
            name: "",
            contact_no: "",
            designation_id:"",
            unit_id:"",
            from_date: "",
            to_date: "",
            line_no:"",
            grade_id: "",
            pg_id:'',
            line_id:''
        },
        pagination: {
            current_page: 1
        },
        limit:25,
        per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],
        machines:[],
        pgrades:[],
        associates:[],
        operations:[],
        designations:[],
        proposedDesignations:[],
        employees:[],
        new_employees:[],
        views:true,
        edits:true,
        hr_units:[],
        unit_list:[],
        process_grade_list:[],
        designation_list:[],
        lines_list:[],
        hrfloor_list:[],
        viewData:{},
        loader:false,
        loader2:false,
        // loader1: true,
        fields:{
            employee_id:'',
            hr_unit_short_name:'',
            designation:'',
            new_emp_designation_id:'',
            hr_section_name:'',
            hr_subsec_name:'',
            employee_type:false,
            doj:'',
            total_experience:'',
            last_update_date:this.attributes.current_date,
            noom:'',
            noop:'',
            line_no:'',
            line_id:"",
            associate_id:'',
            present_salary:'',
            new_employee_salary:'',
            proposed_increment:0,
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            total_earn_point:'',
            grade:'',
            old_grade:'',
            process_grade:'',
            skills:[{
                machine_id:'',
                operation_id:'',
                assemble:'',
                cycle1:'',
                cycle2:'',
                cycle3:'',
                cycle4:'',
                cycle5:'',
                average_cycle:'',
                efficiency_level:'',
                pg_id:'',
                earn_point:'',
                remarks:'',
            }]
        },
        dataUrl: "/skill-matrix-lists",
        columns: [
            {
                title: "SL",
                type: "sl",
                key: "sl",
                isVisible: true,
                orderable: true,
                textAlign: 'center',

            },
            {
                title: "Unit",
                type: "select",
                options: [],
                key: "unit_id",
                // key: "hr_unit_short_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '100px',
                render: row => this.unit_list[row.unit_id]
            },
            {
                title: "Employee ID",
                type: "text",
                key: "employee_id",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '100px',
            },
            {
                title: "Name",
                type: "text",
                key: "name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '200px',
            },
            {
                title: "Contact No.",
                type: "text",
                key: "contract_no",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '100px',
            },
            {
                title: "Grade",
                type: "text",
                key: "grade_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
                width: '100px',
            },
            {
                title: "Process Grade",
                // type: "text",
                // key: "pg_id",
                type: "select",
                options: [],
                key: "pg_id",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
                width: '70px',
                render: row => this.process_grade_list[row.pg_id]
            },
            {
                title: "Designation",
                type: "select",
                options: [],
                key: "designation_id",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '100px',
                render: row => this.designation_list[row.designation_id]
            },
            {
                title: "Section",
                type: "text",
                key: "section",
                isVisible: true,
                isFilter: false,
                orderable: false,
                textAlign: 'left',
                width: '100px',
            },
            {
                title: "Sub Section",
                type: "text",
                key: "sub_section",
                isVisible: true,
                isFilter: false,
                orderable: false,
                textAlign: 'center',
                width: '100px',
            },
            {
                title: "DOJ",
                type: "text",
                key: "doj",
                isVisible: true,
                isFilter: false,
                orderable: true,
                textAlign: 'center',
                width: '100px',
            },
            {
                title: "Avg. Efficiency",
                type: "text",
                key: "averageEfficiency",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
                width: '100px',
            },
            {
                title: "Total Earn Point",
                type: "text",
                key: "total_earn_point",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
                width: '100px',
            },
            {
                title: "No. Of Machine",
                type: "text",
                key: "noom",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
                width: '100px',
            },
            {
                title: "No. Of Operation",
                type: "custom-click",
                key: "noop",
                isVisible: true,
                isFilter: false,
                orderable: true,
                textAlign: 'center',
                width: '100px',
                render: this.renderSentCommercial
            },

            {
                title: "Line No.",
                // type: "text",
                // key: "line_no",
                type: "select",
                options: [],
                key: "line_id",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
                width: '100px',
                render: row => this.attributes.linesList[row.line_id]
            },
            {
                title: "Last Update Date",
                type: "text",
                key: "last_update_date",
                isVisible: true,
                isFilter: false,
                orderable: true,
                textAlign: 'center',
                width: '100px',
            },

            {
                title: "Action",
                type: "action",
                key: "actions",
                isVisible: true,
                isFilter: false,
                orderable: false,
                textAlign: 'center',
                render: row => '<button type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action"><i class="las la-cog action-icon-group"></i></button>',
                icon: row => 'ace-icon fa fa-pencil bigger-120',
                actions: [

                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.view,
                            disabled: row => !this.views
                        },
                        {
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.edit,
                            disabled: row => !this.edits
                        },
                    ],
            },
        ],



        exports: {
                csv: "",
                excel: false,
                excelpro:true,
                pdf: "",
                print: false,
            },
        getPointData:{
            skills:'',
            employee_type:'',
            },

            gradeWiseDesgination :{
                "3": "374",
                "4": "298",
                "5": "398",
                "6": "414"
               },

        errors:{}
    };
},

mounted() {

    // console.log('hi');
        // console.log(this.approvedlist);

},

created() {
    this.machines = this.attributes.machines;
    this.operations = this.attributes.operations;
    // this.designations = this.attributes.hr_designation;
    // this.proposedDesignations = this.attributes.hr_designation;
    this.designation_list = this.attributes.hr_designation;
    this.hr_units = this.attributes.hr_units;
    this.point = this.attributes.point;
    this.pgrades = this.attributes.process_grade;
    this.associates = this.attributes.worker_associate;
    this.operationList = this.attributes.operationList;
    this.section = this.attributes.section;
    this.subSection = this.attributes.subSection;
    this.query.date =  this.attributes.date;
    this.activeTab = this.attributes.activeTab ?? 'skll-matrix';
    this.query.unit_id = this.attributes.auth_user_unit ?? 1;
    this.unit_list = this.attributes.unitList;
    this.process_grade_list = this.attributes.processGradeList;
    this.lines_list =  this.attributes.linesList;
    this.hrfloor_list =  this.attributes.hrfloor;

    // console.log(this.lines_list);

    this.loadData();

},

computed: {

},
methods: {
    loadData(){
            // this.tableData = this.data;
            // this.fields.res_year_month = this.dates;
            const unitOptions = Object.keys(this.unit_list).map(key => ({ value: key, label: this.unit_list[key] }));
            this.units = unitOptions;
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }

            const pgOptions = Object.keys(this.process_grade_list).map(key => ({ value: key, label: this.process_grade_list[key] }));
            this.processGrade = pgOptions;
            const pgColumn = this.columns.find(column => column.key === 'pg_id');
            if (pgColumn) {
                pgColumn.options = pgOptions;
            }

            const designationOptions = Object.keys(this.designation_list).map(key => ({
                value: key, label: this.designation_list[key],
                hr_designation_id: key, hr_designation_name: this.designation_list[key],
            }));
            this.proposedDesignations = designationOptions;
            this.designations = designationOptions;
            const designationColumn = this.columns.find(column => column.key === 'designation_id');
            if (designationColumn) {
                designationColumn.options = designationOptions;
            }

            this.lineLoad();



            // this.lines_list[row.line_id]

            // const prdtypListOptions = Object.keys(this.prdtyp_list).map(key => ({ value: key, label: this.prdtyp_list[key] }));
            // this.prdtypList = prdtypListOptions;

            // const prdtypListColumn = this.columns.find(column => column.key === 'prd_type_id');
            // if (prdtypListColumn) {
            //     prdtypListColumn.options = prdtypListOptions;
            // }
            // const buyerListColumn = Object.keys(this.buyer_list).map(key => ({
            //     value: key, label:this.buyer_list[key]
            //  }));
            // this.buyerList = buyerListColumn;
        },
        lineLoad(){
            let lines = this.query.unit_id ? this.attributes.lines[this.hr_units.find(u => parseInt(u.hr_unit_id) === parseInt(this.query.unit_id)).hr_unit_short_name] : [];
            this.lines_list = lines.reduce((acc, item) => {
                acc[item.line_id] = item.line_name;
                return acc;
            }, {});

            const lineOptions = Object.keys(this.lines_list).map(key => ({ value: key, label: this.lines_list[key] }));
            this.lineGrade = lineOptions;
            const lineColumn = this.columns.find(column => column.key === 'line_id');
            if (lineColumn) {
                lineColumn.options = lineOptions;
            }
            console.log(this.lines_list)
            console.log(this.query.unit_id)
            console.log(this.attributes.lines)
        },
        unitChenge(){
            this.lineLoad();
        },
    async startScanning() {
     $('#qrScannerModal').modal('show');
      const qrRegionId = "reader";

      if (this.qrScanner) {
        await this.qrScanner.stop();
        await this.qrScanner.clear();
      }

      this.isScanning = true;
      this.qrScanner = new Html5Qrcode(qrRegionId);

      try {
        await this.qrScanner.start(
          { facingMode: "environment" },
          {
            fps: 10,
            qrbox: 250,
            formatsToSupport: [
              Html5QrcodeSupportedFormats.QR_CODE,
              Html5QrcodeSupportedFormats.CODE_128,
              Html5QrcodeSupportedFormats.EAN_13,
              Html5QrcodeSupportedFormats.UPC_A,
              Html5QrcodeSupportedFormats.CODE_39,
            ],
          },
          (decodedText) => {
            this.handleScannedCode(decodedText);
          },
          () => {} // optional error handler
        );
      } catch (err) {
        console.error("Camera error:", err);
      }
    },
    async handleScannedCode(scannedText) {
      try {            // this.employees = [];
            axios.post(`/skill-matrix-employee-list`,{search:scannedText,type:this.fields.employee_type, searchType:1})
            .then(response => {
                let employee_data = response.data[0];
                 console.log(employee_data);
                this.fields.employee_id = employee_data.associate_id;
                this.fields.designation = employee_data.hr_designation_name;
                this.fields.doj = employee_data.as_doj;
                this.fields.total_experience = employee_data.emp_adv_info_work_exp;
                this.fields.present_salary = employee_data.ben_current_salary;
                this.fields.hr_unit_short_name = employee_data.hr_unit_short_name;
                this.fields.hr_section_name = employee_data.hr_section_name;
                this.fields.hr_subsec_name = employee_data.hr_subsec_name;
                this.fields.line_no = employee_data.hr_line_name;
                this.fields.unit_id = employee_data.as_unit_id;
                this.fields.name = employee_data.as_name;
                this.fields.designation_id = employee_data.as_designation_id;
                this.fields.contract_no = employee_data.as_contact;
                this.fields.old_grade = employee_data.hr_designation_grade;
                this.stopScanning();
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            })

      } catch (e) {
        console.error("Invalid QR Code:", scannedText);
      }

    //   this.stopScanning();
    },

    async stopScanning() {
     $('#qrScannerModal').modal('hide');
      if (this.qrScanner) {
        await this.qrScanner.stop();
        await this.qrScanner.clear();
        this.qrScanner = null;
        this.isScanning = false;
      }
    },

    async exportData() {
        $(".app-loader").show();
        const query = $.param(this.query);
        const limit = this.limit ? this.limit : "All"
        const dataUrl = "/skill-matrix-list-data?limit="+limit+"&"+ query+'&excel=download';
        await axios
            .get(dataUrl)
            .then((res) => {
                // console.log("res.data.download", res.data.download);
                window.open(res.data.download, '_blank');
                $(".app-loader").hide();
            })
            .catch((err) => {
                console.log(err);
                $(".app-loader").hide();
            });
        },

        getData() {
            this.$refs.inside.filter('', this.query);
        },
        activeTabChenge(row){
            if(row === 'skll-matrix' ){
                this.activeTab = row;
            }else if ((row === 'Pg-skll-matrix')){
                this.query.unit_id =this.attributes.auth_user_unit;
                this.activeTab = row;
                this.getDataPGSkillMatrix();
            }else{
                this.query.unit_id =this.attributes.auth_user_unit;
                this.activeTab = row;
                this.getDataOperation();
            }

        },

        totalEmployees: function (data) {
            return data.reduce((i, val) => {
                return i + parseInt(val.number_of_employees);
            }, 0);
        },
        totalPresents: function (data) {
            return data.reduce((i, val) => {
                return i + parseInt(val.number_of_presents);
            }, 0);
        },
        totalAbsents: function (data) {
            return data.reduce((i, val) => {
                return i + parseInt(val.number_of_absents);
            }, 0);
        },

        getDataOperation(){

            console.log(this.query);
                this.loader = true,
                this.operationDataGet = [];
                axios
                    .get("/skill-matrix-operation-list-get/",{params: Object.assign(this.query)})
                    .then((res) => {
                    this.operationDataGet = res.data;
                    this.loader = false;
                    // console.log( this.operationDataGet);

                    // this.operation = true;
                })
                .catch(err=>{
                    console.log(err);
                    this.loader = false;
                    // this.$refs.inside.filter('', this.query);
                    // this.operation = true;
                });
                // this.$refs.inside.filter('', this.query);
        },
        getDataPGSkillMatrix(){
            // console.log(this.query);
            this.loader = true,
            this.PGSkillMatrixDataGet = [];
            axios
                .get("/ie/reports/builder/pg-skill-matrix/",{params: Object.assign(this.query)})
                .then((res) => {
                this.PGSkillMatrixDataGet = res.data.data;
                this.loader = false;
            })
            .catch(err=>{
                console.log(err);
                this.loader = false;
            });
        },
        renderSentCommercial(row) {
                return `<a class="text-success" data-type="Order View"
                     data-toggle="tooltip" data-placement="top" title="Operation Details">
                         ${row.noop}
                    </a>`;
        },
        operationModal(row){
            // console.log(row);
            axios
                .get("/operation-list-get/" + row.master_id)
                .then((res) => {
            // axios.get('operation-list-get',row)
            // .then(res => {
                this.operationData = res.data.operationList;
                this.operation = true;
            })
            .catch(err=>{
                console.log(err);
                this.operation = true;
            });

            console.log(row.operation_name)
            // this.buttonType = 'Edit';
        },

        employeeDetels(row){
            this.employeeDetelsData = row;
            this.employeeDetelsModal = true;
            this.modalTitle = '';
            console.log(row);
        },
        printFunction(type=null) {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            var base_url = window.location.origin;
            if(type !== null){
                var css = "@page { size: portrait; }";
            }else{
                var css = "";
            }
            var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

            var myStylesLocation =
                base_url + "/assets/css/print/merch/reports.css";

            $.ajax({
                url: bootstrap,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            $.ajax({
                url: myStylesLocation,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write(
                '<style type="text/css">' + css + "</style>"
            );

            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },
        printFunctionDteles(type=null) {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            var base_url = window.location.origin;
            if(type !== null){
                var css = "@page { size: portrait; }";
            }else{
                var css = "";
            }
            var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

            var myStylesLocation =
                base_url + "/assets/css/print/merch/reports.css";

            $.ajax({
                url: bootstrap,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            $.ajax({
                url: myStylesLocation,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write(
                '<style type="text/css">' + css + "</style>"
            );

            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printareaDteles").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        excelDownloadDteles() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printareaDteles").html());
            location.href = url;
            return false;
        },




        reload() {
            this.query = {
                employee_id: "",
                name: "",
                contact_no: "",
                designation_id:"",
                unit_id:"",
                from_date: "",
                to_date: "",
                line_no:"",
                grade_id: ""

            };
            this.pagination = {
                current_page: 1
            },
            this.limit = 25;
            this.getData();
        },
        setFromDate() {
            if (this.query.from_date) {
                this.query.to_date = this.query.from_date;
            }
        },
        setToDate() {
            if (this.query.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.query.from_date && this.query.to_date) {
                if (
                    Date.parse(this.query.to_date) <
                    Date.parse(this.query.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },

    onSearch(search, loading){
        if(search.length >= 3) {
            this.employees = [];
            loading(true);
            axios.post(`/skill-matrix-employee-list`,{search:search,type:this.fields.employee_type})
            .then(response => {
                this.employees = response.data;
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            })
            .finally(() => {
                loading(false);
            })
        }
    },
    setEmployeeData()
    {
        // if(this.fields.employee_type){
        //     console.log(this.employees,'new');

        //     let employee_data = this.employees.filter((employee) => {
        //                 return parseInt(employee.associate_id) == parseInt(this.fields.employee_id);
        //             })[0];
        // this.fields.designation = employee_data.hr_designation_name;

        // this.fields.doj = employee_data.as_doj;
        // this.fields.total_experience = employee_data.emp_adv_info_work_exp;
        // this.fields.present_salary = employee_data.ben_current_salary;
        // this.fields.hr_unit_short_name = employee_data.hr_unit_short_name;
        // this.fields.hr_section_name = employee_data.hr_section_name;
        // this.fields.hr_subsec_name = employee_data.hr_subsec_name;
        // this.fields.line_no = employee_data.hr_line_name;

        // this.fields.unit_id = employee_data.as_unit_id;
        // this.fields.name = employee_data.as_name;
        // this.fields.designation_id = employee_data.as_designation_id;
        // this.fields.contract_no = employee_data.as_contact;

        // }
        // else{
        //     console.log(this.employees,'old');
        console.log(this.fields.employee_id);
        let employee_data = this.employees.filter((employee) => {
                return parseInt(employee.associate_id) == parseInt(this.fields.employee_id);
            })[0];
        this.fields.designation = employee_data.hr_designation_name;

        this.fields.doj = employee_data.as_doj;
        this.fields.total_experience = employee_data.emp_adv_info_work_exp;
        this.fields.present_salary = employee_data.ben_current_salary;
        this.fields.hr_unit_short_name = employee_data.hr_unit_short_name;
        this.fields.hr_section_name = employee_data.hr_section_name;
        this.fields.hr_subsec_name = employee_data.hr_subsec_name;
        this.fields.line_no = employee_data.hr_line_name;
        // this.fields.line_id = employee_data.hr_line_name;

        this.fields.unit_id = employee_data.as_unit_id;
        this.fields.name = employee_data.as_name;
        this.fields.designation_id = employee_data.as_designation_id;
        this.fields.contract_no = employee_data.as_contact;
        this.fields.old_grade = employee_data.hr_designation_grade;
        this.loader2 = true;
        axios.post(`/skill-matrix-employee-data-get`, { search: this.fields.employee_id, type: this.fields.employee_type, searchType: 1 })
            .then(response => {
                this.loader2 = false;
                if(response.data.type == 'success'){
                    const master_id = response.data.skill.id;
                    this.errors={};
                    this.editIndex= null;
                    this.fields = {
                        id:'',
                        as_name:'',
                        contact:'',
                        employee_id:'',
                        hr_unit_short_name:'',
                        designation:'',
                        new_emp_designation_id:'',
                        hr_section_name:'',
                        hr_subsec_name:'',
                        doj:'',
                        total_experience:'',
                        last_update_date: '',
                        noom:'',
                        noop:'',
                        line_no:'',
                        line_id:'',
                        present_salary:'',
                        new_employee_salary:'',
                        proposed_increment:0,
                        proposed_grade_id:'',
                        proposed_gross_salary:'',
                        average_efficiency:'',
                        total_earn_point:'',
                        employee_type:false,
                        skills:[]
                    };
                    
                    if(master_id)
                    {
                        axios
                            .get("/skill-matrix/" + master_id+"/edit")
                            .then((response) => {
                                if(response.data.type == 'success')
                                {
                                    let master = response.data.master;
                                    let details = response.data.details;
                                    this.fields.id=master.id;
                                    this.fields.hr_unit_short_name = master.hr_unit_short_name;
                                    this.fields.as_name=master.as_name;
                                    this.fields.contact=master.contact;
                                    this.fields.employee_id=master.employee_id;
                                    this.fields.designation=master.hr_designation_name;
                                    this.fields.new_emp_designation_id = master.new_emp_designation_id;
                                    this.fields.new_employee_salary = master.new_employee_salary;
                                    this.fields.doj=master.as_doj;
                                    this.fields.last_update_date=master.last_update_date;
                                    this.fields.noom=master.noom;
                                    this.fields.noop=master.noop;
                                    this.fields.line_no=master.line_no;
                                    this.fields.line_id=master.line_id;
                                    this.fields.associate_id = master.associate_id;
                                    this.fields.process_grade = master.process_grade;


                                    this.fields.average_efficiency = master.average_efficiency;
                                    this.fields.total_earn_point = master.total_earn_point;
                                    if(this.fields.employee_id)
                                    {
                                        this.fields.total_experience=master.emp_adv_info_work_exp;
                                        this.fields.present_salary=master.ben_current_salary;
                                        this.fields.proposed_increment=master.proposed_increment;
                                        this.fields.proposed_grade_id= master.proposed_grade_id;
                                        this.fields.proposed_gross_salary=master.proposed_gross_salary;
                                        this.fields.old_grade = master.hr_designation_grade;
                                        this.designationWiseGradeOld();
                                    }else{
                                        this.fields.employee_type = true;
                                        this.fields.hr_section_name = master.hr_section_name;
                                        this.fields.hr_subsec_name = master.hr_subsec_name;
                                        this.designationWiseGradeNew();
                                    }

                                    this.fields.skills=details;
                                    //this.calculateTotalAvgCycle();
                                    this.modalType = 'Edit';
                                    this.modalTitle = `Edit ${this.fields.as_name} Skill Matrix`;
                                }else{
                                    $.notify(response.data.message,response.data.type);
                                }

                            });
                    }
                    
                }
            });

        $("#poModal").modal('hide');
       
    // }

    },
    addItem()
    {
        this.employees = [];
        this.errors={};
        this.editIndex= '';
        this.fields = {
            employee_id:'',
            hr_unit_short_name:'',
            designation:'',
            new_emp_designation_id:'',
            hr_section_name:'',
            hr_subsec_name:'',
            employee_type:false,
            doj:'',
            total_experience:'',
            last_update_date:this.attributes.current_date,
            noom:'',
            noop:'',
            line_no:'',
            line_id:'',
            present_salary:'',
            new_employee_salary:'',
            proposed_increment:0,
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            total_earn_point:'',
            unit_id:'',
            name:'',
            designation_id:'',
            contract_no:'',
            process_grade:'',
            skills:[{
                machine_id:'',
                operation_id:'',
                assemble:'',
                cycle1:'',
                cycle2:'',
                cycle3:'',
                cycle4:'',
                cycle5:'',
                average_cycle:'',
                efficiency_level:'',
                earn_point:'',
                pg_id:'',
                remarks:'',
            }]
        };
        this.getPointData={
            skills:'',
            employee_type:'',
            },
        this.modalType = 'Add';
        this.entryModal = true;
        this.modalTitle = '';
        this.errors={};
        this.editIndex = '';
    },
    addRow()
    {
        this.fields.skills.push({
                machine_id:'',
                operation_id:'',
                assemble:'',
                cycle1:'',
                cycle2:'',
                cycle3:'',
                cycle4:'',
                cycle5:'',
                average_cycle:'',
                efficiency_level:'',
                earn_point:'',
                pg_id:'',
                remarks:'',
            });
    },
    removeRow(index) {
        if (this.fields.skills.length > 1) {
            this.fields.skills.splice(index, 1);
            this.calculateTotalAvgCycle();
            this. total_machine();
        }
    },
    calculateAvgCycleTime(skill)
    {
        console.log(skill);
        let cycle1 = skill.cycle1 ? parseInt(skill.cycle1) : 0;
        let cycle2 = skill.cycle2 ? parseInt(skill.cycle2) : 0;
        let cycle3 = skill.cycle3 ? parseInt(skill.cycle3) : 0;
        let cycle4 = skill.cycle4 ? parseInt(skill.cycle4) : 0;
        let cycle5 = skill.cycle5 ? parseInt(skill.cycle5) : 0;
        skill.average_cycle = parseInt((cycle1+cycle2+cycle3+cycle4+cycle5)/5);
        this.calculateEfficiencyLevel(skill);
    },
    calculateEfficiencyLevel(skill)
    {

        let smv = skill.assemble ? parseFloat(skill.assemble) : 0;
        let average_cycle = skill.average_cycle ? parseInt(skill.average_cycle) : 0;
        skill.efficiency_level = average_cycle > 0 ? parseInt(((smv*60)/average_cycle)*100) : 0;

        this.getPointData.skills = skill;
        this.getPointData.employee_type = this.fields.employee_type;

         let resultArray = Object.values(this.point).filter((item) => {
            if( (item.op_id == skill.operation_id)&&(item.from_avg <= skill.efficiency_level)&&(item.to_avg >= skill.efficiency_level))
               {
                return item;
               }

            });

            if(this.fields.employee_type == false){
            // skill.earn_point = resultArray[0]?resultArray[0].existing_operator_score:0;
            skill.earn_point = resultArray[0]?resultArray[0].new_operator_score:0;
            }
            if(this.fields.employee_type == true)
            {
            skill.earn_point = resultArray[0]?resultArray[0].new_operator_score:0;
            }
            this.calculateTotalAvgCycle();


    },
    calculateTotalAvgCycle()
    {
        let average_efficiency = 0;
        let total_earn_point = 0;
        Object.values(this.fields.skills).forEach((skill) => {
            average_efficiency += skill.efficiency_level ? parseInt(skill.efficiency_level) : 0;
            total_earn_point += skill.earn_point ? parseInt(skill.earn_point) : 0;
        });
        this.fields.average_efficiency = parseInt(average_efficiency/parseInt(this.fields.skills.length));
        this.fields.total_earn_point = parseInt(total_earn_point);



     if(total_earn_point > 50)
     {
            axios.post("/skill-matrix/get-final-result", this.fields)
            .then((res) => {
                if (res.data.type === 'success')
                {
                this.proposedDesignations = res.data.designation;

                if(this.fields.employee_type==false)
                {
                this.fields.proposed_grade_id = null;
                this.fields.proposed_gross_salary =  res.data.salary;
                this.fields.proposed_increment = parseInt(this.fields.proposed_gross_salary) - parseInt(this.fields.present_salary);

                this.fields.proposed_grade_id = this.gradeWiseDesgination[res.data.grade];
                this.fields.grade = res.data.grade;
                }
                if(this.fields.employee_type==true)
                {
                    this.fields.proposed_grade_id = null;
                    this.fields.new_employee_salary = res.data.salary;
                    this.fields.new_emp_designation_id = this.gradeWiseDesgination[res.data.grade];
                    this.fields.grade = res.data.grade;
                }
            }

            })
            .catch((err) => {
                console.log(err);
            });

        }
        else{
            this.fields.proposed_grade_id = null;
            this.proposedDesignations = this.attributes.hr_designation;
            this.fields.proposed_gross_salary = 0;
            this.fields.new_employee_salary = 0;
        }
    },
    total_machine()
    {
        let machine_id = [];
        let skills = this.fields.skills;
        Object.values(this.fields.skills).forEach((skill) => {
            if(skill.machine_id)
            {
                machine_id.push(skill.machine_id);
            }
        });
        let noom = [...new Set(machine_id)];
        this.fields.noom = noom.length;
    },
    total_operation(data)
    {
        let operation_id = [];
        let skills = this.fields.skills;
        Object.values(this.fields.skills).forEach((skill) => {
            if(skill.operation_id)
            {
                operation_id.push(skill.operation_id);
            }
        });
        let noop = [...new Set(operation_id)];
        this.fields.noop = noop.length;
        this.calculateEfficiencyLevel(data);
    },
    calculateGrossSalary()
    {
        //let gross_salary = (this.fields.present_salary ? parseFloat(this.fields.present_salary) : 0) + (this.fields.proposed_increment ? parseFloat(this.fields.proposed_increment) : 0);
        let gross_salary = (this.fields.present_salary ? parseFloat(this.fields.present_salary) : 0);
        this.fields.proposed_gross_salary = parseFloat(gross_salary);
    },
    save() {
        if (this.fields.skills.length > 0)
        {
            if(!this.fields.employee_id)
            {
                $.notify('The employee field is required!','error');
            }
            // else if(!this.fields.new_emp_designation_id){
            //     $.notify('Proposed Designation is required!','error');
            // }
            // else if(!this.fields.designation)
            // {
            //     $.notify('The designation is required!','error');
            // }
            else if(!this.fields.last_update_date)
            {
                $.notify('The last update date is required!','error');
            }else if(!this.fields.noom)
            {
                $.notify('The number of operating machine is required!','error');
            }else if(!this.fields.noop)
            {
                $.notify('The number of operation is required!','error');
            }else if(!this.fields.line_id)
            {
                $.notify('The line no is required!','error');
            }else{
                axios
                .post("/skill-matrix", this.fields)
                .then((res) => {
                    if (res.data.type === 'success') {

                        $.notify(res.data.message,res.data.type);
                        this.entryModal = false;
                        this.employees = [];
                        this.fields.employee_type = false;
                        window.location.reload();
                        this.getData();

                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }


        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    edit(item,index=null)
    {
        this.errors={};
        this.editIndex= index;
        this.fields = {
            id:'',
            as_name:'',
            contact:'',
            employee_id:'',
            hr_unit_short_name:'',
            designation:'',
            new_emp_designation_id:'',
            hr_section_name:'',
            hr_subsec_name:'',
            doj:'',
            total_experience:'',
            last_update_date: '',
            noom:'',
            noop:'',
            line_no:'',
            line_id:'',
            present_salary:'',
            new_employee_salary:'',
            proposed_increment:0,
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            total_earn_point:'',
            employee_type:false,
            skills:[]
        };
        try {
            axios
                .get("/skill-matrix/" + item.id+"/edit")
                .then((response) => {
                    if(response.data.type == 'success')
                    {
                        let master = response.data.master;
                        let details = response.data.details;
                        this.fields.id=master.id;
                        this.fields.hr_unit_short_name = master.hr_unit_short_name;
                        this.fields.as_name=master.as_name;
                        this.fields.contact=master.contact;
                        this.fields.employee_id=master.employee_id;
                        this.fields.designation=master.hr_designation_name;
                        this.fields.new_emp_designation_id = master.new_emp_designation_id;
                        this.fields.new_employee_salary = master.new_employee_salary;
                        this.fields.doj=master.as_doj;
                        this.fields.last_update_date=master.last_update_date;
                        this.fields.noom=master.noom;
                        this.fields.noop=master.noop;
                        this.fields.line_no=master.line_no;
                        this.fields.line_id=master.line_id;
                        this.fields.associate_id = master.associate_id;
                        this.fields.process_grade = master.process_grade;


                        this.fields.average_efficiency = master.average_efficiency;
                        this.fields.total_earn_point = master.total_earn_point;
                        if(this.fields.employee_id)
                        {
                            this.fields.total_experience=master.emp_adv_info_work_exp;
                            this.fields.present_salary=master.ben_current_salary;
                            this.fields.proposed_increment=master.proposed_increment;
                            this.fields.proposed_grade_id= master.proposed_grade_id;
                            this.fields.proposed_gross_salary=master.proposed_gross_salary;
                            this.fields.old_grade = master.hr_designation_grade;
                            this.designationWiseGradeOld();
                        }else{
                            this.fields.employee_type = true;
                            this.fields.hr_section_name = master.hr_section_name;
                            this.fields.hr_subsec_name = master.hr_subsec_name;
                            this.designationWiseGradeNew();
                        }

                        this.fields.skills=details;
                        //this.calculateTotalAvgCycle();
                        this.modalType = 'Edit';
                        this.entryModal = true;
                        this.modalTitle = `Edit ${this.fields.as_name} Skill Matrix`;
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }

                });
        } catch (e) {
            console.log(e);
        }


    },
    update() {
        if (this.fields.skills.length > 0)
        {
            if(!this.fields.last_update_date)
            {
                $.notify('The last update date is required!','error');
            }else if(!this.fields.noom)
            {
                $.notify('The number of operating machine is required!','error');
            }else if(!this.fields.noop)
            {
                $.notify('The number of operation is required!','error');
            }else if(!this.fields.line_id)
            {
                $.notify('The line no is required!','error');
            }else{
                axios
                    .put(
                        "/skill-matrix/"+this.fields.id,
                        this.fields
                    )
                    .then((res) => {
                        if (res.data.type == 'success') {
                            this.getData();
                            this.entryModal = false;
                            this.fields.employee_type = false;
                        } else {
                            this.errors = res.data.errors;
                        }
                        $.notify(
                            res.data.message,
                            res.data.type
                        );
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    view(item)
    {
        this.viewData = {};
        try {
            axios
                .get(`/skill-matrix/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewModal = true;
                });
        } catch (e) {
            console.log(e);
        }
    },
    toggleCheckbox() {
        this.fields.employee_type = !this.fields.employee_type;
        this.proposedDesignations = this.attributes.hr_designation;

        if(this.fields.employee_type===true)
        {
            this.employees = this.attributes.employees;
        }
        if(this.fields.employee_type===false)
        {
            this.employees = [];
        }

            this.fields.employee_id= '';
            this.fields.hr_unit_short_name= '';
            this.fields.designation= '';
            this.fields.new_emp_designation_id= '';
            this.fields.hr_section_name= '';
            this.fields.hr_subsec_name= '';
            this.fields.doj= '';
            this.fields.noom= '';
            this.fields.noop= '';
            this.fields.line_no= '';
            this.fields.line_id= '';
            this.fields.associate_id= '';
            this.fields.present_salary= '';
            this.fields.new_employee_salary= '';
            this.fields.proposed_increment= 0;
            this.fields.proposed_grade_id= '';
            this.fields.proposed_gross_salary= '';
            this.fields.average_efficiency= '';
            this.fields.total_earn_point= '';
            this.total_experience= '';
            this.fields.grade= '';
            this.fields.old_grade= '';
            this.fields.skills = [{
                machine_id:'',
                operation_id:'',
                assemble:'',
                cycle1:'',
                cycle2:'',
                cycle3:'',
                cycle4:'',
                cycle5:'',
                average_cycle:'',
                efficiency_level:'',
                earn_point:'',
                pg_id:'',
                remarks:'',
            }];

            this.calculateTotalAvgCycle();

    },

    closeModal(){
        this.entryModal = false;
        this.employees = [];
    },
    designationWiseGradeNew()
    {
               if(this.fields.new_emp_designation_id == '374')
                {
                 this.fields.grade = 3;
                }
                else if (this.fields.new_emp_designation_id == '298')
                {
                 this.fields.grade = 4;
                }
                else if (this.fields.new_emp_designation_id == '398')
                {
                 this.fields.grade = 5;
                }
                else if (this.fields.new_emp_designation_id == '414')
                {
                 this.fields.grade = 6;
                }
               else
               {}

    },
    designationWiseGradeOld()
    {

            if(this.fields.proposed_grade_id == '374')
            {
            this.fields.grade = 3;
            }
            else if (this.fields.proposed_grade_id == '298')
            {
            this.fields.grade = 4;
            }
            else if (this.fields.proposed_grade_id == '398')
            {
            this.fields.grade = 5;
            }
            else if (this.fields.proposed_grade_id == '414')
            {
            this.fields.grade = 6;
            }
            else
            {}

},
      itemOnChange(item,event){

        if(event.target.checked==true)
        {
            this.fields.employee_id =  item.associate_id;
        }
        else
        {
            this.fields.employee_id = "";
        }

        },
        recruitmentList(){
            $("#poModal").modal('show');
         },



}
};
</script>

<style scoped>
td.text-center {
    text-wrap: nowrap;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
/* .scanner-view { */
  /* width: 100vw; */
  /* width: 100%;
  height: 150px;
  padding: 0;
  margin: 0 auto;
  box-sizing: border-box;
  background-color: #000; */
    /* width: 149%;
    height: 229px;
    padding: 14px;
    margin: 0 auto;
    box-sizing: border-box;
} */

/* @media only screen and (max-width: 768px) {
  .scanner-view {
    height: 100vh;
  }
} */

.scanner-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: #0796a5;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

/* Scanner box */
.scanner-container {
  background: #fff;
  border-radius: 6px;
  padding: 10px;
  box-shadow: 0 0 10px #0796a5;
  width: auto;
}

/* Scanner header */
.scanner-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: bold;
  margin-bottom: 5px;
}

/* Close button */
.close-btn {
  background: none;
  border: none;
  font-size: 20px;
  cursor: pointer;
}

/* QR scanner camera view */
.scanner-frame {
  width: 100%;
  max-width: 400px;
  height: 226px;
  border: 5px solid #0796a5;
  box-sizing: border-box;
}

.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
  z-index: 99999;
}
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
  -webkit-transform: translateX(24px);
  -ms-transform: translateX(24px);
  transform: translateX(24px);
}

.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
tr:hover td {
  background-color: #e0f2fe; /* Light blue */
  transition: background 0.2s ease-in-out;
}

</style>
