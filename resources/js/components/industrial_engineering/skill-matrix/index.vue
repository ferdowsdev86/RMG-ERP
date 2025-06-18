<template>
    <div class="col-md-12 px-0">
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
            <div class="col-sm-12 col-md-6 col-lg-4 p-2">
                <div class="panel border">
                    <div class="panel-heading text-center">
                        <h6>Stopwatch</h6>
                    </div>
                    <div class="panel-body pl-1">
                        <form @submit.prevent="save" class="form-horizontal">
                            <div class="row pl-2">
                                <div class="col-md-12 py-0">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="text" id="Tim" :value="padNumber(fields.time)" readonly
                                            class="form-control-text form-control bg-primary text-white" />
                                    </div>
                                </div>
                                <div class="col-md-12 py-1">
                                    <div class="form-group mb-0 d-flex justify-content-between">
                                        <div style="width:60%;text-align: left;">
                                            <button type="button" class="btn btn-sm btn-success text-white" :disabled="fields.workerId && fields.smv && fields.operation && fields.machine ? false : true" @click="startStop"><i class="fa fa-play" aria-hidden="true"></i> Start</button>
                                            <button type="button" class="btn btn-sm ml-3" style="background: #ff9824 !important;border-color: #ff9824 !important;color:white;" @click="capac" :disabled="fields.laps.length === 5 || cycleDisable"><i class="fa fa-plus-square" aria-hidden="true"></i> Lap</button>

                                            <!-- <button type="button" class="btn btn-sm btn-danger text-white" @click="startStop"><i class="fa fa-stop" aria-hidden="true"></i> Stop</button> -->
                                        </div>
                                        <div style="width:40%;text-align: right;">
                                            <button type="button" class="btn btn-sm mx-2" style="background: lightgray !important;" @click="pauseTime"><i class="fa" :class="paused ? 'fa-play' : 'fa-pause'" aria-hidden="true"></i> {{paused ? 'Resume' : 'Pause'}}</button>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-12 d-flex pb-0" style="align-items: center;">
                                    <label class="switch mr-2">
                                        <input type="checkbox" @click="toggleCheckbox">
                                        <div class="slider round"></div>
                                    </label>
                                    <b class="mr-2">Employee Type:</b> <span style="height: 20px;padding: 5px 10px;" class="badge" :class="this.fields.employee_type ? 'badge-success' : 'badge-danger'">{{ this.fields.employee_type ? 'NEW' : 'OLD' }}</span>
                                </div>
                                <div class="col-md-12 py-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="ccp" v-model="fields.capacity" readonly class="form-control" />
                                        <label for="ccp">Capacity (Pcs/Hr)</label>
                                    </div>
                                </div>
                                <div class="col-md-12 py-2">
                                    <div class="form-group mb-0 has-float-label d-flex align-items-center has-required">
                                        <div class="flex-grow-1">
                                            <v-select v-if="this.fields.employee_type === false" v-model="fields.workerId" :filterable="false" :options="Object.values(employees)" label="employee_name"
                                                                :reduce="employee=>employee.associate_id" @input="setEmployeeData" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                                <template slot="no-options">
                                                Type to search employee ...
                                                </template>
                                            </v-select>
                                            <v-select v-else v-model="fields.workerId" :options="Object.values(employees)" label="employee_name"
                                                                :reduce="employee=>employee.associate_id" @input="setEmployeeData" id="employee_id" placeholder="Type to search employee ...">
                                                <template slot="no-options">
                                                Type to search employee ...
                                                </template>
                                            </v-select>
                                            <!-- <input type="text" v-model="fields.workerId" class="form-control" required /> -->
                                            <label>Name/ID</label>
                                        </div>
                                        <button @click="qrCodeScanner=!qrCodeScanner" :disabled="this.fields.employee_type ? true : false" type="button" class="btn btn-primary btn-sm text-white ml-2 d-flex align-items-center">
                                            <i class="las la-qrcode mr-1"></i> Scan
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2"  v-if="this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control bg-white text-left" id="hr_section_name" v-model="fields.hr_section_name" readonly>
                                        <label for="hr_section_name">Section</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2"  v-if="this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control bg-white text-left" id="hr_subsec_name" v-model="fields.hr_subsec_name" readonly>
                                        <label for="hr_subsec_name">Sub Section</label>
                                    </div>
                                </div>
                                <div class="col-md-12 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <v-select
                                        class="select-data flex-grow-1"
                                        id="operation"
                                        v-model="fields.operation"
                                        :options="operationList"
                                        label="operation_name"
                                        :reduce="(operation) => operation.id"
                                        placeholder="Select Operation Name"
                                    ></v-select>
                                        <label for="operation">Operation Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <v-select
                                            class="select-data flex-grow-1"
                                            id="machine"
                                            v-model="fields.machine"
                                            :options="machineList"
                                            label="machine_short_name"
                                            :reduce="(machine) => machine.id"
                                            placeholder="Select Machine Name"
                                        ></v-select>
                                        <label for="machine">Machine</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select
                                            class="select-data flex-grow-1"
                                            id="line_id"
                                            v-model="fields.line"
                                            :options="linesList"
                                            label="line_name"
                                            :reduce="(line) => line.line_id"
                                            placeholder="Select Line No"
                                        ></v-select>
                                        <label for="line_id">Line No</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <input type="number" v-model="fields.allowance" class="form-control" required />
                                        <label>Allowance (%)</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <input type="number" v-model="fields.smv" class="form-control" required />
                                        <label>SMV</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <input type="number"  v-model="fields.cycle" class="form-control" required />
                                        <label>No of Pcs/Cycle</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <input type="number"  v-model="fields.avgTime"  class="form-control" />
                                        <label>Average Time (Sec)</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <input type="number"  v-model="fields.efficiency_level"  class="form-control" />
                                        <label>Effeciency Level (%)	</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <input type="number"  v-model="fields.earn_point"  class="form-control" />
                                        <label>Earned Point	</label>
                                    </div>
                                    <small class="text-danger" v-if="parseFloat(fields.earn_point) === 0">No Earned Point</small>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.grade" readonly>
                                        <label for="grade" >Grade</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-else>
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.old_grade" readonly>
                                        <label for="grade" >Present Grade</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select v-model="fields.new_emp_designation_id" :options="proposedDesignations" @input="designationWiseGradeNew" label="hr_designation_name"
                                            :reduce="designation=>designation.hr_designation_id" id="new_emp_designation_id" placeholder="Type to search grade ...">
                                        <template slot="no-options">
                                        Type to search grade ...
                                        </template>
                                        </v-select>
                                        <label for="new_emp_designation_id" >Proposed Designation</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="!this.fields.employee_type">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control bg-white" id="total_experience" v-model="fields.total_experience" readonly>
                                                <label for="total_experience">Total Experience</label>
                                            </div>
                                        </div>
                                 <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="!this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control bg-white" id="present_salary" v-model="fields.present_salary" readonly>
                                        <label for="present_salary">Present Salary</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control" id="new_employee_salary" v-model="fields.new_employee_salary" >
                                        <label for="present_salary">Salary</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="!this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="proposed_increment" v-model="fields.proposed_increment" @keyup="calculateGrossSalary" :class="fields.proposed_increment < 0?'form-control bg-warning':'form-control'">
                                        <label for="proposed_increment">Proposed Increment</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="!this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control bg-white" id="hr_subsec_name" v-model="fields.grade" readonly>
                                        <label for="grade" >Proposed Grade</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="!this.fields.employee_type">
                                        <div class="form-group mb-0 has-float-label">
                                        <v-select v-model="fields.proposed_grade_id" :options="proposedDesignations" label="hr_designation_name"  @input="designationWiseGradeOld"
                                            :reduce="designation=>designation.hr_designation_id" id="hr_designation_id" placeholder="Type to search grade ...">
                                        <template slot="no-options">
                                        Type to search grade ...
                                        </template>
                                        </v-select>
                                        <label for="hr_designation_id" >Proposed Designation</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="!this.fields.employee_type">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" class="form-control " id="proposed_gross_salary" v-model="fields.proposed_gross_salary" readonly>
                                        <label for="proposed_gross_salary">Proposed Gross Salary</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6 col-6 py-2" v-if="parseFloat(fields.efficiency_level) > parseFloat(fields.max_eff_level)">
                                    <div class="form-group mb-0 has-float-label" >
                                        <v-select  class="select-data" v-model="fields.pg_id"
                                            :options="processGradeList"
                                            label="name" :reduce="(gd) => gd.id"
                                            placeholder="Select Please ..."
                                        ></v-select>
                                        <label>Process Grade</label>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12 col-12 py-2 d-flex justify-content-between">
                                    <div class="col-md-6 pl-0">
                                        <button type="button" class="btn btn-sm btn-danger text-white mr-2" @click="clearAll()"><i class="fa fa-times-circle"></i>Clear</button>
                                    </div>
                                    <div class="col-md-6 pr-0 text-right">
                                        <button type="button" class="btn btn-sm btn-warning text-white mr-2" @click="reset()"><i class="fa fa-undo"></i>Reset</button>
                                        <button type="button" class="btn btn-sm btn-primary  text-white" @click="save()" :disabled="btnDisable"><i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i>Save</button>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" v-model="fields.countId" />
                        </form>

                        <!-- Lap Table -->
                        <div id="lap" class="mt-3" v-if="fields.laps.length > 0">
                            <table class="table table-bordered table-sm text-center" style="width:100%;margin: 0 auto;">
                                <!-- <thead class="thead-light">
                                    <tr>
                                        <th>Cycle #</th>
                                        <th>Running Total (s)</th>
                                        <th>This Lap (s)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(lap, index) in laps" :key="index">
                                        <td>Lap {{ index + 1 }}</td>
                                        <td>{{ lap.total }}</td>
                                        <td>{{ lap.lap }}</td>
                                    </tr>
                                </tbody> -->
                                <tbody>
                                    <tr class="bg-primary text-white">
                                        <td class="text-center" :colspan="fields.laps.length"><b>Lap</b></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" v-for="(cycle,i) in fields.laps" :key="`${i}_cycle_head`"><b>{{ i+1 }}</b>
                                            <button type="button" class="btn btn-xs btn-danger ml-3 text-white" @click="RemoveCycle(i)"><i class="fa fa-times-circle"></i></button></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" v-for="(cycle,i) in fields.laps" :key="`${i}_cycle_body`">{{ cycle.lap }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- QR Code Model  -->
                        <!-- <div class="modal fade" id="qrScannerModal" tabindex="-1" role="dialog" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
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
                        </div> -->
                    <!-- end :: QR Code Model  -->

                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-8 p-2">
                <div class="panel border">
                    <div class="panel-heading text-center">
                        <h6>Skill Matrix Details</h6>
                    </div>
                    <div class="panel-body pt-0">

                        <div id="lap" class="mt-1">
                                <!-- Desktop View -->
                                <div class="desktop-view">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm text-center" style="width: 100%;">
                                            <tbody>
                                                <tr class="bg-primary text-white text-center">
                                                    <td class="font-weight-bold" rowspan="2">Sl.No</td>
                                                    <td class="font-weight-bold" rowspan="2">Machine</td>
                                                    <td class="font-weight-bold" rowspan="2">Operation</td>
                                                    <td class="font-weight-bold" rowspan="2">SMV</td>
                                                    <td class="font-weight-bold" colspan="5">Cycle</td>
                                                    <td class="font-weight-bold" rowspan="2">Avg. Cycle Time</td>
                                                    <td class="font-weight-bold" rowspan="2">Eff. Level (%)</td>
                                                    <td class="font-weight-bold" rowspan="2">Earned Point</td>
                                                    <td class="font-weight-bold" rowspan="2">Process Grade</td>
                                                </tr>
                                                <tr class="bg-primary text-white text-center">
                                                    <td class="font-weight-bold">1</td>
                                                    <td class="font-weight-bold">2</td>
                                                    <td class="font-weight-bold">3</td>
                                                    <td class="font-weight-bold">4</td>
                                                    <td class="font-weight-bold">5</td>
                                                </tr>
                                                <tr v-for="(lap, index) in skillDetails" :key="index">
                                                    <td>{{ index + 1 }}</td>
                                                    <td>{{ lap.machine_short_name }}</td>
                                                    <td>{{ lap.operation_name }}</td>
                                                    <td>{{ lap.assemble }}</td>
                                                    <td>{{ lap.cycle1 }}</td>
                                                    <td>{{ lap.cycle2 }}</td>
                                                    <td>{{ lap.cycle3 }}</td>
                                                    <td>{{ lap.cycle4 }}</td>
                                                    <td>{{ lap.cycle5 }}</td>
                                                    <td>{{ lap.average_cycle }}</td>
                                                    <td>{{ lap.efficiency_level }}</td>
                                                    <td>{{ lap.earn_point }}</td>
                                                    <td>{{ lap.pg_id ? processGradeList.find(pg => parseInt(pg.id) === parseInt(lap.pg_id))?.name : '' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Mobile View -->
                                <div class="mobile-view">
                                    <div v-for="(lap, index) in skillDetails" :key="index" class="card mb-3 p-2" style="border: 1px solid #0796a5;">
                                    <h5 style="font-size: 1.2em;border-bottom: 1px solid #000;color: rgba(8, 155, 171, 1);"> Sl.No: {{ index + 1 }}</h5>
                                    <p style="padding: 2px 6px;"><strong>Machine:</strong> {{ lap.machine_short_name }}</p>
                                    <p style="padding: 2px 6px;"><strong>Operation:</strong> {{ lap.operation_name }}</p>
                                    <p style="padding: 2px 6px;"><strong>SMV:</strong> {{ lap.assemble }}</p>
                                    <p style="padding: 2px 6px;"><strong>Cycle 1:</strong> {{ lap.cycle1 }}</p>
                                    <p style="padding: 2px 6px;"><strong>Cycle 2:</strong> {{ lap.cycle2 }}</p>
                                    <p style="padding: 2px 6px;"><strong>Cycle 3:</strong> {{ lap.cycle3 }}</p>
                                    <p style="padding: 2px 6px;"><strong>Cycle 4:</strong> {{ lap.cycle4 }}</p>
                                    <p style="padding: 2px 6px;"><strong>Cycle 5:</strong> {{ lap.cycle5 }}</p>
                                    <p style="padding: 2px 6px;"><strong>Avg. Cycle Time:</strong> {{ lap.average_cycle }}</p>
                                    <p style="padding: 2px 6px;"><strong>Efficiency Level (%):</strong> {{ lap.efficiency_level }}</p>
                                    <p style="padding: 2px 6px;"><strong>Earned Point:</strong> {{ lap.earn_point }}</p>
                                    <p style="padding: 2px 6px;"><strong>Process Grade:</strong> {{ lap.pg_id ? processGradeList.find(pg => parseInt(pg.id) === parseInt(lap.pg_id))?.name : '' }}</p>
                                    </div>
                                </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="qrCodeScanner" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-12 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="qrCodeScanner=false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Scan Employee ID Card QR Code</h5>
                                <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-0" style="padding-top: 0;">
                        <div class="col-md-12 p-0 m-0" >
                            <div class="panel panel-info p-0 m-0">
                                <div class="col-md-12 p-0" style="height: calc(100vh - 120px);">
                                    <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive" v-if="!destroyed">

                                        <!-- Focus box -->
                                        <div v-show="showFocusBox" class="focus-box"></div>

                                        <div v-show="showScanConfirmation" class="scan-confirmation">
                                            <img :src="`${url}/assets/images/icons/checkmark.png`" alt="Checkmark" style="height:100px;" />
                                        </div>
                                        <div class="loading-indicator" v-if="loading">
                                            Loading...
                                        </div>
                                        <div class="icon-group">
                                            <a @click="torchActive = !torchActive" :disabled="torchNotSupported">
                                                <img :src="icon" alt="toggle torch" />
                                            </a>
                                            <a @click="switchCamera" style="margin: 0 15px;">
                                                <img :src="`${url}/assets/images/icons/camera-switch.png`" alt="switch camera" />
                                            </a>
                                            <a @click="resetAll" style="margin-right:15px;">
                                                <img :src="`${url}/assets/images/icons/refresh.png`" alt="switch camera" />
                                            </a>
                                            <a @click="showNavBar" class="showmenu">
                                                <img :src="`${url}/assets/images/icons/hamburger.png`" alt="hamburger menu" />
                                            </a>
                                        </div>
                                    </qrcode-stream>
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
import QrcodeVue from 'qrcode.vue';
import { QrcodeStream } from 'vue-qrcode-reader'
import { decrypt } from 'dotenv';
export default {
    name: "SkillMatrixNew",
    components: { QrcodeStream,QrcodeVue },
    data() {
        return {
            url: window.location.origin,
            isScanning:false,
            loader:false,
            loading:false,
            fields: {
                unit_id:null,
                time: 0,
                capacity: '',
                workerId: '',
                line: '',
                machine: '',
                allowance: '',
                cycle: '',
                operation: '',
                avgTime: '',
                countId: '',
                master_id:'',
                smv:'',
                efficiency_level:'',
                earn_point:'',
                laps:[],
                employee_type:false,
                max_eff_level:0,
                pg_id:null,
                new_emp_designation_id:'',
                hr_section_name:'',
                hr_subsec_name:'',
                doj:'',
                total_experience:'',
                present_salary:'',
                new_employee_salary:'',
                proposed_increment:0,
                proposed_grade_id:'',
                proposed_gross_salary:'',
                grade:'',
                old_grade:'',
                process_grade:'',
            },
            btnLoader:false,
            btnDisable:false,
            operationList:[],
            employees:[],
            attributes:[],
            skillDetails:[],
            machineList:[],
            linesList:[],
            processGradeList:[],
            laps: [],
            timer: null,
            startTime: null,
            running: false,
            paused: false,
            pauseTimeAt: 0,
            totalPausedDuration: 0,
            previousLap: 0,
            point:[],
            cycleDisable:true,
            qrCodeScanner:false,
            camera: 'auto',
            destroyed: false,
            error: '',
            decodedString: '',
            torchActive: false,
            torchNotSupported: false,
            showScanConfirmation: false,
            noRearCamera: false,
            noFrontCamera: false,
            showFocusBox: true,
            lastLapTime: 0,
            proposedDesignations:[],
            newEmployees:[]
        };
    },
    created() {
        this.loadAttributes();
        // this.handleScannedCode('');
    },
    computed: {
        icon() {
            if (this.torchActive){
                return `${this.url}/assets/images/icons/torch-on.png`;
            }else{
                return `${this.url}/assets/images/icons/torch-off.png`;
            }
        }
    },
    methods: {
        toggleCheckbox()
        {
            this.fields.employee_type = !this.fields.employee_type;
            this.employees = this.fields.employee_type === true ? this.newEmployees : [];

            this.fields.time= 0;
            this.fields.capacity= '';
            this.fields.workerId= '';
            this.fields.line= '';
            this.fields.machine= '';
            this.fields.allowance= '';
            this.fields.cycle= '';
            this.fields.operation= '';
            this.fields.avgTime= '';
            this.fields.countId= '';
            this.fields.master_id='';
            this.fields.smv='';
            this.fields.efficiency_level='';
            this.fields.earn_point='';
            this.fields.laps=[];
            this.fields.max_eff_level=0;
            this.fields.pg_id=null
            this.running = false;
            this.paused = false;
            this.cycleDisable = true;
            this.lastLapTime = 0;
            this.skillDetails = [];
        },
        calculateGrossSalary()
        {
            //let gross_salary = (this.fields.present_salary ? parseFloat(this.fields.present_salary) : 0) + (this.fields.proposed_increment ? parseFloat(this.fields.proposed_increment) : 0);
            let gross_salary = (this.fields.present_salary ? parseFloat(this.fields.present_salary) : 0);
            this.fields.proposed_gross_salary = parseFloat(gross_salary);
        },
        designationWiseGradeOld()
        {
            if(this.fields.proposed_grade_id == '374'){
                this.fields.grade = 1; ///3
            }
            else if (this.fields.proposed_grade_id == '298'){
                this.fields.grade = 2; //4
            }
            else if (this.fields.proposed_grade_id == '398'){
                this.fields.grade = 3; //5
            }else{

            }
        },
        designationWiseGradeNew()
        {
                if(this.fields.new_emp_designation_id == '374')
                    {
                    this.fields.grade = 1; //3
                    }
                    else if (this.fields.new_emp_designation_id == '298')
                    {
                    this.fields.grade = 2;//4
                    }
                    else if (this.fields.new_emp_designation_id == '398')
                    {
                    this.fields.grade = 3; //5
                    }
                    // else if (this.fields.new_emp_designation_id == '414')
                    // {
                    //  this.fields.grade = 6;
                    // }
                else
                {}

        },
        padNumber(num)
        {
            return num.toString().padStart(2, '0');
        },
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/industrial_engineering/skill-matrix-new-attributes`)
            .then((response) => {
                this.machineList = response.data.machineList;
                this.operationList = response.data.operationList;
                this.linesList = response.data.linesList;
                this.processGradeList = response.data.processGradeList;
                this.point = response.data.point;
                this.newEmployees = response.data.employees;
                this.proposedDesignations = response.data.hr_designation;
                this.pageLoader = false;
            })
            .catch((error) => {
                console.log(error);
            })
        },

        async onInit( promise ) {
            this.loading = true;
            try {
                const { capabilities, stream } = await promise;
                this.torchNotSupported = !capabilities.torch;

                const [track] = stream.getVideoTracks();
                const supported = track.getCapabilities?.();

                const constraints = {
                    width: { ideal: 1280 },  // Adjust for mobile devices
                    height: { ideal: 720 },
                    advanced: []
                };
                // Add continuous focus if supported
                if (supported?.focusMode?.includes('continuous')) {
                    constraints.advanced.push({ focusMode: 'continuous' });
                }
                // Add zoom if supported
                if (supported?.zoom) {
                    constraints.advanced.push({ zoom: supported.zoom.max });
                }
                await track.applyConstraints(constraints);
            } catch (error) {
                if (error.name === 'NotAllowedError') {
                    this.error = "user denied camera access permisson"
                } else if (error.name === 'NotFoundError') {
                    this.error = "no suitable camera device installed"
                } else if (error.name === 'NotSupportedError') {
                    this.error = "page is not served over HTTPS (or localhost)"
                } else if (error.name === 'NotReadableError') {
                    this.error = "maybe camera is already in use"
                } else if (error.name === 'OverconstrainedError') {
                    this.error = " did you requested the front camera although there is none?"
                } else if (error.name === 'StreamApiNotSupportedError') {
                    this.error = "browser seems to be lacking features"
                }
            } finally {
                this.loading = false;
                this.showScanConfirmation = this.camera === "off"
            }
        },
        async onDecode(decodedString) {
            this.decodedString = decodedString;

            this.pause();
            this.loading = true;  // Start loading state

            try {
                // this.onSearch(decodedString, true);
                this.employees = [];
                axios.post(`/skill-matrix-employee-list`,{search:decodedString,type:this.fields.employee_type})
                .then(response => {
                    this.employees = response.data;
                    this.handleScannedCode(decodedString);
                })
                .catch(error => {
                    console.log(error);
                });

            } catch (error) {
                this.showError("An error occurred while decoding the QR code.");
            } finally {
                this.loading = false;  // Stop loading state
                this.unpause();
            }
        },

        showError(message) {
            // Implement error message display logic (e.g., show a toast, or update a UI element)
            this.errorMessage = message;
            console.error(message);  // Log the error for debugging
        },
        paintBoundingBox(detectedCodes, ctx) {
            for (const detectedCode of detectedCodes) {
                const { boundingBox: { x, y, width, height } } = detectedCode;

                ctx.lineWidth = 2;
                ctx.strokeStyle = '#007bff';  // Default blue color for bounding box

                // Optional: Change color or style if it's the active detected code
                if (detectedCode.active) {
                    ctx.strokeStyle = '#00ff00';  // Green for active QR code
                }

                ctx.strokeRect(x, y, width, height);
            }
        },
        async reload () {
            this.destroyed = true

            await this.$nextTick()

            this.destroyed = false
        },
        unpause () {
            this.camera = 'auto';
        },

        pause () {
            this.camera = 'off';
        },

        timeout (ms) {
            return new Promise(resolve => {
                window.setTimeout(resolve, ms)
            })
        },
        switchCamera () {
            switch (this.camera) {
                case 'auto':
                this.camera = 'rear'
                break
                case 'front':
                this.camera = 'rear'
                break
                case 'rear':
                this.camera = 'front'
                break
            }
        },
        resetAll()
        {
            this.decodedString = '';
            this.unpause();
            this.reload();
            // this.qrCodeScannerModal = false;
        },
        downloadImage()
        {
            var canvas = document.getElementsByTagName("canvas");
            // Convert the canvas to data
            var image = canvas.toDataURL("image/jpeg", 1.0);
            // Create a link
            var aDownloadLink = document.createElement('a');
            // Add the name of the file to the link
            aDownloadLink.download = 'canvas_image.png';
            // Attach the data to the link
            aDownloadLink.href = image;
            // Get the code to click the download link
            aDownloadLink.click();
        },
        showNavBar()
        {
            $('body').toggleClass('sidebar-main');
        },
        // async startScanning() {
        //     $('#qrScannerModal').modal('show');
        //     const qrRegionId = "reader";

        //     if (this.qrScanner) {
        //         await this.qrScanner.stop();
        //         await this.qrScanner.clear();
        //     }

        //     this.isScanning = true;
        //     this.qrScanner = new Html5Qrcode(qrRegionId);
        //     try {
        //         await this.qrScanner.start(
        //             {
        //                 facingMode: "environment"
        //             },
        //             {
        //                 fps: 10,
        //                 qrbox: { width: 300, height: 300 },
        //                 formatsToSupport: [
        //                     Html5QrcodeSupportedFormats.QR_CODE,
        //                     Html5QrcodeSupportedFormats.CODE_128,
        //                     Html5QrcodeSupportedFormats.EAN_13,
        //                     Html5QrcodeSupportedFormats.UPC_A,
        //                     Html5QrcodeSupportedFormats.CODE_39,
        //                 ],
        //             },
        //             (decodedText) => {
        //                 this.handleScannedCode(decodedText);
        //             },
        //             () => { } // optional error handler
        //         );
        //     } catch (err) {
        //         console.error("Camera error:", err);
        //     }
        // },
        onSearch(search, loading){
            if(search.length >= 3 && this.fields.employee_type === false) {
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
        setEmployeeData(){
            this.handleScannedCode(this.fields.workerId);
        },
        async handleScannedCode(scannedText) {
            try {
                this.skillDetails = [];     // this.employees = [];
                axios.post(`/skill-matrix-employee-data-get`, { search: scannedText, type: this.fields.employee_type, searchType: 1 })
                    .then(response => {
                        this.fields.workerId = scannedText;

                        let employee_data = (this.fields.employee_type === false ? this.employees : this.newEmployees).filter((employee) =>  parseInt(employee.associate_id) == parseInt(this.fields.workerId))[0];
                        console.log(employee_data);

                        this.fields.name = employee_data.as_name;
                        this.fields.contract_no = employee_data.as_contact;
                        this.fields.doj = employee_data.as_doj;
                        this.fields.total_experience = employee_data.emp_adv_info_work_exp;
                        this.fields.present_salary = employee_data.ben_current_salary;
                        this.fields.hr_unit_short_name = employee_data.hr_unit_short_name;
                        this.fields.hr_section_name = employee_data.hr_section_name;
                        this.fields.hr_subsec_name = employee_data.hr_subsec_name;
                        this.fields.unit_id = employee_data.as_unit_id;

                        if(response.data.type == 'success'){
                            this.fields.master_id = response.data.skill.id;
                            this.skillDetails = response.data.details;
                            this.fields.line = response.data.skill.line_id ?? employee_data.as_line_id;
                            this.fields.max_eff_level = response.data.max_eff_level ?? 0;
                            this.fields.new_emp_designation_id = response.data.skill.new_emp_designation_id;
                            this.fields.new_employee_salary = response.data.skill.new_employee_salary;
                            if(this.fields.employee_type === false)
                            {
                                this.fields.old_grade = employee_data.hr_designation_grade;
                                this.fields.proposed_increment=response.data.skill.proposed_increment;
                                this.fields.proposed_grade_id= response.data.skill.proposed_grade_id;
                                this.fields.proposed_gross_salary=response.data.skill.proposed_gross_salary;
                                // this.employees = [];
                                // this.employees.push({associate_id:response.data.skill.associate_id,employee_name:response.data.skill.employee_name});
                                this.designationWiseGradeOld();
                            }else{
                                this.designationWiseGradeNew();
                            }

                            this.resetAll();
                            this.qrCodeScanner = false;
                        }else{
                            this.fields.line = employee_data.as_line_id;
                        }
                        // if(this.fields.employee_type===true)
                        // {
                        //     let employee_data = this.newEmployees.filter((employee) =>  parseInt(employee.associate_id) == parseInt(this.fields.workerId))[0];
                        //     this.fields.doj = employee_data.as_doj;
                        //     this.fields.total_experience = employee_data.emp_adv_info_work_exp;
                        //     this.fields.present_salary = employee_data.ben_current_salary;
                        //     this.fields.hr_unit_short_name = employee_data.hr_unit_short_name;
                        //     this.fields.hr_section_name = employee_data.hr_section_name;
                        //     this.fields.hr_subsec_name = employee_data.hr_subsec_name;
                        //     this.fields.unit_id = employee_data.as_unit_id;
                        //     this.fields.old_grade = employee_data.hr_designation_grade;
                        // }
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                        // $.notify(error.message);
                    })

            } catch (e) {
                console.error("Invalid QR Code:", scannedText);
            }

            //   this.stopScanning();
        },
        calculateEfficiencyLevel(skill)
        {

            let smv = parseFloat(this.fields.smv||0);
            let average_cycle = skill ? parseInt(skill) : 0;
            this.fields.efficiency_level = average_cycle > 0 ? parseInt(((smv*60)/average_cycle)*100) : 0;

            // this.getPointData.skills = skill;
            // this.getPointData.employee_type = this.fields.employee_type;

            let resultArray = Object.values(this.point).filter((item) => {
                return (parseInt(item.op_id) === parseInt(this.fields.operation)) &&
                    (item.from_avg <= this.fields.efficiency_level) &&
                    (item.to_avg >= this.fields.efficiency_level);
            });
                // console.log(resultArray);

            //     if(this.fields.employee_type == false){
                this.fields.earn_point = resultArray[0] ? resultArray[0].existing_operator_score : 0;
            //     skill.earn_point = resultArray[0]?resultArray[0].new_operator_score:0;
            //     }
            //     if(this.fields.employee_type == true)
            //     {
            //     skill.earn_point = resultArray[0]?resultArray[0].new_operator_score:0;
            //     }
            //     this.calculateTotalAvgCycle();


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
        // startStop() {
        //     if (this.running) {
        //         clearInterval(this.timer);
        //         this.running = false;
        //     } else {
        //         this.startTime = Date.now();
        //         this.timer = setInterval(() => {
        //             const elapsed = Date.now() - this.startTime;
        //             this.fields.time = Math.floor(elapsed / 1000);
        //         }, 100);
        //         this.running = true;
        //     }
        // },
        // pauseTime()
        // {

        // },
        startStop() {
            if (this.running) {
                clearInterval(this.timer);
                this.running = false;
                this.paused = false;
                this.totalPausedDuration = 0;
                // this.fields.time = 0;
            } else {
                this.startTime = Date.now();
                this.totalPausedDuration = 0;
                this.fields.time = 0;
                this.runTimer();
                this.running = true;
                this.cycleDisable = false;
                this.paused = false;
            }
        },
        pauseTime() {
            if (this.running && !this.paused) {
                clearInterval(this.timer);
                this.paused = true;
                this.pauseTimeAt = Date.now();
                this.cycleDisable = true;
            } else if (this.running && this.paused) {
                this.totalPausedDuration += Date.now() - this.pauseTimeAt;
                this.runTimer();
                this.paused = false;
                this.cycleDisable = false;
            }
        },
        runTimer() {
            this.timer = setInterval(() => {
                const elapsed = Date.now() - this.startTime - this.totalPausedDuration;
                this.fields.time = Math.floor(elapsed / 1000);
            }, 100);
        },

         formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;

            const paddedMinutes = String(minutes).padStart(2, '0');
            const paddedSeconds = String(remainingSeconds).padStart(2, '0');

            return `${paddedMinutes}:${paddedSeconds}`;
        },
        RemoveCycle(i)
        {
            if(confirm(`Are you sure you want to remove lap ${i+1}?`)) {
                this.fields.laps.splice(i, 1);
                this.fields.cycle = this.fields.laps.length || null;
                if (this.fields.cycle && this.fields.laps.length > 0) {
                    const avg = Math.round(parseInt(this.fields.laps.reduce((total,{lap}) => parseInt(total)+parseInt(lap||0),0)) / parseInt(this.fields.cycle));
                    this.fields.avgTime = avg;
                    const cap = (3600 / avg).toFixed(2);
                    this.fields.capacity = cap;
                    this.calculateEfficiencyLevel(this.fields.avgTime);
                }
            }
        },
        clearAll()
        {
            if(confirm('Are you sure you want to clear all fields?')) {
                this.fields = {
                    time: 0,
                    capacity: '',
                    workerId: '',
                    line: '',
                    machine: '',
                    allowance: '',
                    cycle: '',
                    operation: '',
                    avgTime: '',
                    countId: '',
                    master_id:'',
                    smv:'',
                    efficiency_level:'',
                    earn_point:'',
                    laps:[],
                    employee_type:false,
                    max_eff_level:0,
                    pg_id:null,
                    new_emp_designation_id:'',
                    hr_section_name:'',
                    hr_subsec_name:'',
                    doj:'',
                    total_experience:'',
                    present_salary:'',
                    new_employee_salary:'',
                    proposed_increment:0,
                    proposed_grade_id:'',
                    proposed_gross_salary:'',
                    grade:'',
                    old_grade:'',
                    process_grade:'',
                };
                this.running = false;
                this.paused = false;
                this.cycleDisable = true;
                this.lastLapTime = 0;
                this.skillDetails = [];
            }
        },
        reset() {
            clearInterval(this.timer);
            this.running = false;
            this.paused = false;
            this.cycleDisable = true;
            this.fields.time= 0;
            this.fields.machine = '';
            this.fields.cycle = '';
            this.fields.operation = '';
            this.fields.laps=[];
            this.fields.pg_id='';
            this.fields.capacity = '';
            this.fields.avgTime = '';
            this.fields.efficiency_level = '';
            this.fields.earn_point = '';
            this.lastLapTime = 0;
        },
        capac() {
            // this.cycleDisable = true;
            const total = parseInt(this.fields.time || 0);
            if(this.fields.laps.length > 0)
            {
                // this.fields.laps.push({ lap: parseInt(total) - parseInt(this.fields.laps.reduce((total,{lap}) => parseInt(total)+parseInt(lap||0),0)) });
                this.fields.laps.push({ lap: parseInt(total) - parseInt(this.lastLapTime) });
            }else{
                this.fields.laps.push({ lap: total });
            }
            this.lastLapTime = total;
            this.fields.cycle = this.fields.laps.length || null;
            if (this.fields.cycle && this.fields.laps.length > 0) {
                const avg = Math.round(parseInt(this.fields.laps.reduce((total,{lap}) => parseInt(total)+parseInt(lap||0),0)) / parseInt(this.fields.cycle));
                console.log(this.fields.laps.reduce((total,{lap}) => parseInt(total)+parseInt(lap||0),0),this.fields.cycle);
                this.fields.avgTime = avg;
                const cap = (3600 / avg).toFixed(2);
                this.fields.capacity = cap;
                this.calculateEfficiencyLevel(this.fields.avgTime);
            }
        },
        // time: 0,
        //         capacity: '',
        //         master_id:'',
        //         workerId: '23C122806N',
        //         line: '',
        //         machine: '',
        //         allowance: 0,
        //         cycle: 1,
        //         operation: '',
        //         avgTime: '',
        //         countId: '',
        //         smv:'',
        //         efficiency_level:0,
        //         earn_point:0,
        save(){
            // this.dialog=true;

            if(this.btnDisable) return;
            let flag = false;
            if(!this.fields.workerId)
            {
                $.notify('Worker ID is required','error');
                flag = true;
            }else if(!this.fields.operation){
                $.notify('operation is required','error');
                flag = true;
            }else if(!this.fields.machine){
                $.notify('Machine is required','error');
                flag = true;
            }else if(!this.fields.smv){
                $.notify('SMV is required','error');
                flag = true;
            }else if(!this.fields.avgTime){
                $.notify('Averg Time is required','error');
                flag = true;
            }else if(!this.fields.efficiency_level){
                $.notify('Effeciency Level is required','error');
                flag = true;
            }else if(!this.fields.avgTime){
                $.notify('Averg Time is required','error');
                flag = true;
            }else if(!this.fields.earn_point){
                $.notify('Earned Point is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                // this.loader = true;
                axios.post('skill-matrix-details-store',this.fields)
                .then(res => {
                        this.btnDisable = this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        this.handleScannedCode(this.fields.workerId);
                        if(res.data.status === 'success'){
                            this.running = false;
                            this.paused = false;
                            this.cycleDisable = true;
                            this.fields.time= 0;
                            this.fields.machine = '';
                            this.fields.cycle = '';
                            this.fields.operation = '';
                            this.fields.laps=[];
                            this.fields.pg_id='';
                            this.fields.capacity = '';
                            this.fields.avgTime = '';
                            this.fields.efficiency_level = '';
                            this.fields.earn_point = '';
                            this.lastLapTime = 0;
                        }

                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },
        // save() {
        //     alert('Data saved (mock)!');
        //     // skill-matrix-details-store
        //     // real save logic here
        // },
        clearForm() {
            Object.keys(this.fields).forEach((key) => (this.fields[key] = ''));
            this.reset();
        }
    }
};
</script>

<style scoped>
.form-control-text {
    height: 45px;
    line-height: 43px;
    font-size: 20px;
    color: #000;
    text-align: center;
}

.form-control {
    color: #000;
    text-align: center;
}

.form-group {
    margin-bottom: 19px;
    text-align: center;
}

/* .panel {
    border: 1px solid #bce8f1;
    border-radius: 5px;
    box-shadow: 0 0 5px #cce;
}

.panel-heading {
    background-color: #fff;
    padding: 10px;
}

.panel-body {
    padding: 15px;
} */

.table th,
.table td {
    font-size: 0.9rem;
}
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
.mobile-view {
  display: none;
}
.desktop-view {
  display: block;
}


@media (max-width: 767.98px) {
  .mobile-view {
    display: block;
  }
  .desktop-view {
    display:none;
    }
}

.desktop-view .table td{
    font-size: 0.7rem !important;
}
.icon-group{
    position: absolute;
    bottom: 25px;
    margin:0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    left: 40%;
    width: 20%;
}
.icon-group a {
    background: rgba(255,255,255,0.8);
    border-radius: 5px;
    border: none;
    padding: 2px;
}
.icon-group img {
    width:40px;height:40px;
}
.loading-indicator {
  font-weight: bold;
  font-size: 2rem;
  text-align: center;
}
.scan-confirmation {
    position: absolute;
    top:0;left:0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, .8);
    display: flex;
    flex-flow: row nowrap;
    justify-content: center;
    align-items: center;
}
.scan-confirmation img{
    align-items: center;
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
.focus-box {
    position: absolute;
    top: 40%;
    left: 50%;
    width: 200px;
    height: 200px;
    border: 3px solid #00ff00; /* Green border to highlight the focus area */
    transform: translateX(-50%);
    pointer-events: none; /* Ensure it doesn't block camera input */
    box-sizing: border-box;
    opacity: 0.8;
}
.custom-btn{
    width: 65px !important;
    padding: 3px 5px !important;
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
</style>
