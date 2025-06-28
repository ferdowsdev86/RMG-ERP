<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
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
        <div v-else>
            <div class="panel">
                <div class="panel-body">

                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                        @add-new="addNew"
                    >
                    <template #header_btn="{ emitAddNew }"> <!-- Access slot prop -->
                        <button class="btn btn-primary btn-sm" @click="emitAddNew"> <!-- Use emitAddNew -->
                            <i class="las la-plus-circle"></i> Add New
                        </button>
                    </template>
                </DataTable>
                </div>
            </div>

        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="dialog=false;" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }} </h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog=false;"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    :disabled="btnDisable" @click="save()"><i v-if="btnLoader"
                                        class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                    {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div v-if="loading" class="animationLoading row">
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
                                    <div class="row" v-else>
                                        <div class="col-md-4">
                                            <div class="form-group has-float-label has-required">
                                                <label for="month_year" class="control-label">Month Year</label>
                                                <input type="month" v-model="fields.month_year" class="form-control" id="month_year" />
                                            </div>
                                        </div>
                                        <div class="col-md-12 pb-0">
                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                <li v-for="(item, k) in fields.salary_data" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                    <a @click="active_index = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                        :href="`#tab_${k}`" :class="k === active_index ? 'active' : ''">
                                                        <i class="green ace-icon fa bigger-120" :class="k==='marketing_team' ? 'fa-users' : (k === 'doctors' ? 'fa-user-md' :'fa-user-secret')"></i>
                                                        <span style="font-weight: 600;">{{ k === 'doctors_advocates' ? 'Dcotors & Advocates' : stringUnderscoreReplace(k) }}</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a @click="active_index = 'income_data'" data-toggle="tab" class="amend-active-tav nav-link" role="tab"
                                                    aria-controls="home" aria-selected="true"
                                                        :href="`#tab_income_data`" :class="active_index === 'income_data' ? 'active' : ''">
                                                        <i class="green ace-icon fa fa-file bigger-120"></i>
                                                        <span style="font-weight: 600;">Income Statement Group</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <hr />
                                        <div class="col-md-12 pt-3">
                                            <div class="tabbable">
                                                <div class="tab-content no-border">
                                                    <div v-for="(item, k) in fields.salary_data" :key="k" :id="`#tab_${k}`" class="tab-pane" :class="k === active_index ? ' in active' : ''">
                                                        <div class="panel-body py-0">
                                                            <div class="row">
                                                                <template v-if="k==='marketing_team'">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group has-float-label">

                                                                            <v-select v-model="item.debit_acc_id"
                                                                                :options="Object.values(ledgers)" :id="`debit_acc_id_${k}`" label="value"
                                                                                :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                placeholder="Select Please...">
                                                                            </v-select>
                                                                            <label :for="`debit_acc_id_${k}`">Ledger Head</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="form-group has-float-label">
                                                                            <label for="month">Currency</label>
                                                                            <div class="custom-input-div">
                                                                                <template v-for="(currency,i) in currencies">
                                                                                    <input :key="i+'_'+k" type="radio" :id="currency" v-model="item.currency" :value="currency" :style="currency === 'USD' ? 'margin-left: 3px;' : ''">
                                                                                    {{ currency }}
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 table-responsive" style="height: 400px;overflow: auto;">
                                                                        <table class="table table-sm table-bordered w-100">
                                                                            <thead>
                                                                                <tr class="text-center sticky-1">
                                                                                    <th>SL</th>
                                                                                    <th>Unit</th>
                                                                                    <th>Associate ID</th>
                                                                                    <th>Name</th>
                                                                                    <th>Designation</th>
                                                                                    <th>Department</th>
                                                                                    <th>Amount</th>
                                                                                    <th><i class="fa fa-trash"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr v-for="(emp,i) in item.employees" :key="i">
                                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                                    <td class="text-center">{{ emp.unit }}</td>
                                                                                    <td class="text-center">{{ emp.associate_id }}</td>
                                                                                    <td class="text-center">{{ emp.name }}</td>
                                                                                    <td class="text-center">{{ emp.designation }}</td>
                                                                                    <td class="text-center">{{ emp.department }}</td>
                                                                                    <td>
                                                                                        <input type="text" :id="`salary_${i}_${k}`" v-model="emp.salary" @input="sumMktSalary()" class="form-control text-right" />
                                                                                    </td>
                                                                                    <td class="text-center"><button @click="removeMktEmployee(k,i)" type="button" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button></td>
                                                                                </tr>
                                                                                <tr class="sticky-footer">
                                                                                    <td class="text-center" colspan="2"><button type="button" class="btn btn-sm btn-outline-success" @click="showEmployees()"><i class="fa fa-th-list" aria-hidden="true"></i></button></td>
                                                                                    <td class="text-right" colspan="4"><b>Total</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_amount }}</b></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </template>
                                                                <template v-else-if="k==='doctors_advocates'">
                                                                    <div class="col-md-5">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group has-float-label">

                                                                                    <v-select v-model="item.debit_acc_id"
                                                                                        :options="Object.values(ledgers)" :id="`debit_acc_id_${k}`" label="value"
                                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                    <label :for="`debit_acc_id_${k}`">Debit Ledger Head</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                <div class="form-group has-float-label">

                                                                                    <v-select v-model="item.credit_acc_id"
                                                                                        :options="Object.values(ledgers)" :id="`credit_acc_id_${k}`" label="value"
                                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                    <label :for="`credit_acc_id_${k}`">Credit Ledger Head</label>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6">
                                                                                <div class="form-group has-float-label has-required">
                                                                                    <input type="date" v-model="item.date" :id="`${k}_date`" class="form-control">
                                                                                    <label for="month">Date</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group has-float-label">
                                                                                    <label for="month">Currency</label>
                                                                                    <div class="custom-input-div">
                                                                                        <template v-for="(currency,i) in currencies">
                                                                                            <input :key="i+'_'+k" type="radio" :id="currency" v-model="item.currency" :value="currency" :style="currency === 'USD' ? 'margin-left: 3px;' : ''">
                                                                                            {{ currency }}
                                                                                        </template>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-7">
                                                                        <table class="table table-sm table-bordered" style="width: 100%;margin:0 auto;">
                                                                            <thead>
                                                                                <tr class="text-center">
                                                                                    <th>Action</th>
                                                                                    <th>Unit</th>
                                                                                    <th>Cost Center</th>
                                                                                    <th>Source</th>
                                                                                    <th>Amount</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-for="(unit,i) in item.units">
                                                                                    <tr v-for="(type,j) in unit.types" :key="i+'_'+j+'_'+k">
                                                                                        <td class="text-center" v-if="j===0" :rowspan="unit.types.length">
                                                                                            <button @click="removeDoctorsAdvocates(i)" type="button" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button>
                                                                                        </td>
                                                                                        <td v-if="j===0" :rowspan="unit.types.length">
                                                                                            <v-select v-model="unit.unit_id"
                                                                                                :options="unit_list" :id="`unit_id_${i}_${k}`" label="hr_unit_short_name"
                                                                                                :reduce="(acc) => acc.hr_unit_id" placeholder="Select Please...">
                                                                                            </v-select>
                                                                                        </td>
                                                                                        <td v-if="j===0" :rowspan="unit.types.length">
                                                                                            <v-select v-model="unit.cost_center_id" style="width: 250px;"
                                                                                                :options="unit.unit_id && cost_centers.length > 0 ? cost_centers.filter(c => parseInt(c.unit_id) === parseInt(unit.unit_id)) : []" :id="`cost_center_id_${i}_${k}`" label="value"
                                                                                                :reduce="(acc) => acc.id" placeholder="Select Please...">
                                                                                            </v-select>
                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            {{ type.name }}
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="text" :disabled="!unit.unit_id || !unit.cost_center_id ? true : false" @input="sumDcotorsAdvocatesSalary()" :id="`amount_${i}_${j}_${k}`" v-model="type.amount" class="form-control text-right" />
                                                                                        </td>

                                                                                    </tr>
                                                                                </template>
                                                                                <tr>
                                                                                    <td class="text-center">
                                                                                        <button @click="addMoreDoctorsAdvocates()" type="button" class="btn btn-xs btn-outline-success"><i class="fa fa-plus-square"></i></button>
                                                                                    </td>
                                                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_amount }}</b></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>


                                                                </template>
                                                                <template v-else>
                                                                    <div class="col-md-2">
                                                                        <div class="form-group has-float-label has-required">
                                                                            <input type="date" v-model="item.date" :id="`${k}_date`" class="form-control">
                                                                            <label :for="`${k}_date`" >Date</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="form-group has-float-label">
                                                                            <label for="month">Currency</label>
                                                                            <div class="custom-input-div">
                                                                                <template v-for="(currency,i) in currencies">
                                                                                    <input :key="i+'_'+k" type="radio" :id="currency" v-model="item.currency" :value="currency" :style="currency === 'USD' ? 'margin-left: 3px;' : ''">
                                                                                    {{ currency }}
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="form-group has-float-label has-required">
                                                                            <input type="number" v-model="item.dollar_rate" :id="`${k}_dollar_rate`" class="form-control">
                                                                            <label :for="`${k}_dollar_rate`">Dollar Rate</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 table-responsive" style="height: 400px;overflow: auto;">
                                                                        <table class="table table-sm table-bordered w-100">
                                                                            <thead>
                                                                                <tr class="text-center sticky-1">
                                                                                    <th>Cost Center</th>
                                                                                    <th>Associate ID</th>
                                                                                    <th>Name</th>
                                                                                    <th>Designation</th>
                                                                                    <th>Department</th>
                                                                                    <th>Amount (USD)</th>
                                                                                    <th>Amount (BDT)</th>
                                                                                    <th>Extra Amount (BDT)</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-for="(unit,i) in item.units">
                                                                                    <template v-for="(coa,j) in unit.coas">
                                                                                        <tr :key="`${i}_${j}_${k}`" class="table-success">
                                                                                            <td>
                                                                                                <div class="form-group has-float-label mt-2">
                                                                                                    <v-select v-model="unit.unit_id"
                                                                                                        :options="unit_list" :id="`unit_id_${i}_${j}_${k}`" label="hr_unit_short_name"
                                                                                                        :reduce="(acc) => acc.hr_unit_id" placeholder="Select Please...">
                                                                                                    </v-select>
                                                                                                    <label :for="`unit_id_${k}`">Unit</label>
                                                                                                </div>
                                                                                            </td>
                                                                                            <td colspan="7">
                                                                                                <div class="d-flex justify-content-between">
                                                                                                    <div class="form-group has-float-label mt-2">
                                                                                                        <v-select v-model="coa.debit_acc_id"
                                                                                                            :options="Object.values(ledgers)" :id="`debit_acc_id_${i}_${j}_${k}`" label="value"
                                                                                                            :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                                            placeholder="Select Please...">
                                                                                                        </v-select>
                                                                                                        <label :for="`debit_acc_id_${i}_${j}_${k}`">Debit Ledger Head</label>
                                                                                                    </div>
                                                                                                    <div class="form-group has-float-label mt-2">
                                                                                                        <v-select v-model="coa.credit_acc_id"
                                                                                                            :options="Object.values(ledgers)" :id="`credit_acc_id_${i}_${j}_${k}`" label="value"
                                                                                                            :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                                            placeholder="Select Please...">
                                                                                                        </v-select>
                                                                                                        <label :for="`credit_acc_id_${i}_${j}_${k}`">Credit Ledger Head</label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr v-for="(emp,l) in coa.employees" :key="`${i}_${j}_${l}_${k}`">
                                                                                            <td>
                                                                                                <v-select v-model="emp.cost_center_id" style="min-width: 250px;"
                                                                                                    :options="unit.unit_id && cost_centers.length > 0 ? cost_centers.filter(c => parseInt(c.unit_id) === parseInt(unit.unit_id)) : []" :id="`cost_center_id_${i}_${k}`" label="value"
                                                                                                    :reduce="(acc) => acc.id" placeholder="Select Please...">
                                                                                                </v-select>
                                                                                            </td>
                                                                                            <td class="text-center">{{ emp.associate_id }}</td>
                                                                                            <td class="text-center">{{ emp.name }}</td>
                                                                                            <td class="text-center">{{ emp.designation }}</td>
                                                                                            <td class="text-center">{{ emp.department }}</td>
                                                                                            <td>
                                                                                                <input type="text" :id="`salary_${i}_${k}`" :disabled="!item.dollar_rate" v-model="emp.usd_amount" @input="sumForeignSalary()" class="form-control text-right" />
                                                                                            </td>
                                                                                            <td class="text-right">{{ emp.bdt_amount }}</td>
                                                                                            <td>
                                                                                                <input type="text" :id="`salary_${i}_${k}`"  v-model="emp.extra_fee_bdt" @input="sumForeignSalary()" class="form-control text-right" />
                                                                                            </td>
                                                                                        </tr>
                                                                                    </template>
                                                                                </template>

                                                                                <tr class="sticky-footer">
                                                                                    <td class="text-right" colspan="5"><b>Total</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_amount_usd }}</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_amount_bdt }}</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_extra_fee_bdt }}</b></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div :id="`#tab_income_data`" class="tab-pane" :class="active_index === 'income_data' ? ' in active' : ''">
                                                        <div class="panel-body py-0">
                                                            <div class="row">
                                                                <table class="table table-sm table-bordered">
                                                                    <thead>
                                                                        <tr class="text-center">
                                                                            <th rowspan="2">Group Name</th>
                                                                            <th rowspan="2">Type</th>
                                                                            <th colspan="6">Units</th>
                                                                        </tr>
                                                                        <th v-for="(unit,i) in fields.income_data[0].units" :key="i" class="text-center">{{ unit.unit_name }}</th>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="(inc,i) in fields.income_data" :key="i">
                                                                            <td>{{ inc.name }}</td>
                                                                            <td class="text-center">{{ stringUnderscoreReplace(inc.type) }}</td>
                                                                            <td v-for="(unit,j) in inc.units" :key="`${i}_${j}`">
                                                                                <input type="text" :id="`${i}_${j}_amount`" v-model="unit.amount" class="form-control text-right" />
                                                                            </td>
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

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--Start::Employee List modal-->
        <div id="right_modal_item" v-if="employeeModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="employeeModal=false;" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">MARKETING & MERCHANDISING EMPLOYEE LIST </h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="employeeModal=false;"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="confirmEmployees()"><i class="las la-check"></i>
                                    Confirm
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group  has-search">
                                        <span class="fa fa-search form-control-feedback"></span>

                                        <textarea rows="2" style="width:100%;overflow: hidden;" @keydown.enter="selectAllEmployee()"
                                                        id="invoice_no" v-model="associate_id_search"
                                                        autocomplete="off" class="form-control styled-textarea bg-white"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <table class="table table-sm table-bordered w-100">
                                        <thead>
                                            <tr  class="text-center sticky-1">
                                                <th>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="select_all" v-model="checkAll" @click="select_all()">
                                                        <label class="custom-control-label" for="select_all"></label>
                                                    </div>
                                                </th>
                                                <th>SL</th>
                                                <th>Unit</th>
                                                <th>Associate ID</th>
                                                <th>Name</th>
                                                <th>Designation</th>
                                                <th>Department</th>
                                                <th>Salary</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="sticky-2">
                                                <td></td>
                                                <td></td>
                                                <td><input type="text" v-model="search_params.unit" class="form-control" placeholder="Search Unit"/></td>
                                                <td><input type="text" v-model="search_params.associate_id" class="form-control" placeholder="Search Associate ID"/></td>
                                                <td><input type="text" v-model="search_params.name" class="form-control" placeholder="Search Name"/></td>
                                                <td><input type="text" v-model="search_params.designation" class="form-control" placeholder="Search Designation"/></td>
                                                <td><input type="text" v-model="search_params.department" class="form-control" placeholder="Search Department"/></td>
                                                <td class="text-right"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetSearch"><i class="fa fa-undo" aria-hidden="true"></i> Reset</button></td>
                                            </tr>
                                            <tr v-for="(emp,i) in mkt_emplyoee" :key="i">
                                                <td class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" :id="`select_all_${emp.associate_id}`" :checked="selectedEmployees.includes(emp.associate_id) ? true : false" @change="select_single_item()" v-model="selectedEmployees" :value="emp.associate_id">
                                                        <label class="custom-control-label" :for="`select_all_${emp.associate_id}`"></label>
                                                    </div>
                                                </td>
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ emp.unit }}</td>
                                                <td class="text-center">{{ emp.associate_id }}</td>
                                                <td class="text-center">{{ emp.name }}</td>
                                                <td class="text-center">{{ emp.designation }}</td>
                                                <td class="text-center">{{ emp.department }}</td>
                                                <td class="text-right">{{ emp.salary }}</td>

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
        <!--End::Employee List modal-->
    </div>
</template>
<script>
import { kebabCase } from 'lodash';
import DataTable from '../DataTable.vue';
import moment from 'moment-timezone';
import { remove } from 'lodash';
export default {
    name: "CommonSalary",
    components: {
        DataTable
    },
    data() {
        return {
            attributes:[],
            pageLoader: false,
            dialog: false,
            btnLoader:false,
            btnDisable:false,
            loading: false,
            modalType:'Add',
            modalTitle:'',
            fields: {},
            ledgers:[],
            active_index:'marketing_team',
            dataUrl: "/accounting/monthly-common-salary-datatable",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "Month",
                    type: "text",
                    key: "month",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Year",
                    type: "text",
                    key: "year",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Salary",
                    type: "text",
                    key: "salary_data",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'left',
                    render: this.salaryData
                },


                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '42px',
                    actions: [
                        {
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.editItem,
                            disabled: row => false
                        },
                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.viewItem,
                            disabled: row => false
                        },

                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            marketing_employees:[],
            currencies:['BDT','USD'],
            viewMenu: false,
            employeeModal:false,
            employeeType:null,
            top: '0px',
            left: '0px',
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>',
            search_params: {
                unit: null,
                associate_id: null,
                name: null,
                department:null,
                designation:null,
            },
            selectedEmployees:[],
            checkAll:false,
            dollarRate:0,
            unit_list:[],
            cost_centers:[],
            sub_cost_centers:[],
            associate_id_search:null,

        };
    },
    created() {
        this.ledgerList();
        this.units();
        this.costCenterList();
    },
    watch:{
        'fields.month_year': function (val) {
            const date = moment(val, 'YYYY-MM').endOf('month').format('YYYY-MM-DD');
            this.fields.salary_data.doctors_advocates.date = date;
            this.fields.salary_data.foreigners.date = date;
            this.marketing_employee_list();
            this.dollar_rate();
        }
    },
    computed: {
        mkt_emplyoee()
        {
            if (this.marketing_employees.length > 0) {
                const employeeData = Array.from(this.marketing_employees).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return employeeData;
            }
            return [];
        }
    },
    methods: {
        salaryData(row)
        {
            const salary_data = JSON.parse(row.salary_data);
            return `<ul style="list-style-type: none;padding: 0;margin: 0;">
                <li><b>Marketing Team: </b>${salary_data.marketing_team.currency} ${salary_data.marketing_team.total_amount}</li>
                <li><b>Doctors &b Advocates: </b>${salary_data.doctors_advocates.currency} ${salary_data.doctors_advocates.total_amount}</li>
                <li><b>Foreign Employess: </b>BDT ${parseFloat(salary_data.foreigners.total_amount_bdt)+parseFloat(salary_data.foreigners.total_extra_fee_bdt||0)}</li>
                </ul>`;
        },
        selectAllEmployee()
        {
            const associate_ids = this.associate_id_search.split(/\r?\n/).filter(line => line.trim() !== '');
            if(this.marketing_employees.length > 0 && associate_ids.length > 0)
            {
                this.selectedEmployees = this.marketing_employees.length > 0 ? this.marketing_employees.filter(emp => associate_ids.includes(emp.associate_id)).map(emp => emp.associate_id) : [];
                this.checkAll = this.selectedEmployees.length == this.marketing_employees.length ? true : false;
                this.associate_id_search = null;
            }
        },
        select_all()
        {
            this.checkAll = !this.checkAll;
            this.selectedEmployees = this.checkAll && this.mkt_emplyoee.length > 0 ? this.mkt_emplyoee.map(item => item.associate_id) : [];
        },
        select_single_item()
        {
            this.checkAll = this.selectedEmployees.length === this.mkt_emplyoee.length ? true : false;
        },
        confirmEmployees()
        {
            if(this.selectedEmployees.length > 0)
            {
                const employeeTypeKey = this.employeeType === 'marketing' ? 'marketing_team' : 'foreigners';
                const employeesList = this.marketing_employees || [];
                const selectedEmployees = this.selectedEmployees || [];
                const employee_data = employeesList.filter(item => selectedEmployees.includes(item.associate_id)).sort((a, b) => selectedEmployees.indexOf(a.associate_id) - selectedEmployees.indexOf(b.associate_id));
                if (Array.isArray(employee_data) && employee_data.length > 0) {
                    this.fields.salary_data.marketing_team.employees.push(
                        ...employee_data.filter(
                            item => !this.fields.salary_data.marketing_team.employees.some(emp => emp.associate_id === item.associate_id)
                        )
                    );
                }
                this.sumMktSalary();
                this.employeeModal = false;
            }
        },
        removeMktEmployee(index)
        {
            this.fields.salary_data.marketing_team.employees.splice(index,1);
            this.sumMktSalary();
        },
        sumMktSalary()
        {
            this.fields.salary_data.marketing_team.total_amount = this.fields.salary_data.marketing_team.employees.reduce((acc, item) => parseFloat(acc) + parseFloat(item.salary), 0);
        },
        sumDcotorsAdvocatesSalary()
        {
            let total = 0;
            this.fields.salary_data.doctors_advocates.units.forEach((unit, i) => {
                unit.types.forEach((type, j) => {
                    total += parseFloat(type.amount||0);
                });
            });
            this.fields.salary_data.doctors_advocates.total_amount = total;
        },
        sumForeignSalary()
        {
            let total_usd = 0;
            let total_bdt = 0;
            let total_extra_fee_bdt = 0;
            this.fields.salary_data.foreigners.units.forEach((unit, i) => {
                unit.coas.forEach((coa, j) => {
                    coa.employees.forEach((emp, k) => {
                        total_usd += parseFloat(emp.usd_amount||0);
                        emp.bdt_amount = Math.round(parseFloat(emp.usd_amount||0) * parseFloat(this.fields.salary_data.foreigners.dollar_rate||0));
                        total_bdt += parseFloat(emp.bdt_amount||0);
                        total_extra_fee_bdt += parseFloat(emp.extra_fee_bdt||0);
                    });
                });
            });
            this.fields.salary_data.foreigners.total_amount_usd = total_usd;
            this.fields.salary_data.foreigners.total_amount_bdt = total_bdt;
            this.fields.salary_data.foreigners.total_extra_fee_bdt = total_extra_fee_bdt;
        },
        showEmployees()
        {
            this.checkAll = false;
            this.selectedEmployees = this.fields.salary_data.marketing_team.employees.map(item => item.associate_id);
            this.checkAll = this.selectedEmployees.length === this.mkt_emplyoee.length ? true : false;
            this.resetSearch();
            this.employeeModal = true;
        },
        resetSearch()
        {
            this.search_params = {
                unit: null,
                associate_id: null,
                name: null,
                department:null,
                designation:null,
            };
        },
        stringUnderscoreReplace(value)
        {
            return value.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());
        },
        async ledgerList()
        {
            this.all_ledgers = [];
            this.ledgers = [];
            await axios
                    .get('/accounting/ledger-report-coa-list')
                    .then((res) => {
                        this.all_ledgers = res.data;
                        this.ledgers = this.all_ledgers;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
        },

        async units()
        {
            this.unit_list = [];
            await axios
                .get('/accounting/monthly-common-salary-unit-list')
                .then((res) => {
                    this.unit_list = res.data;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async costCenterList()
        {
            this.cost_centers = [];
            await axios
                .get('/accounting/monthly-common-salary-cost-center-list')
                .then((res) => {
                    this.cost_centers = res.data;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async foreign_employee_list()
        {
            this.fields.salary_data.foreigners.units = [];
            await axios
                .get('/accounting/foreign-employee-list')
                .then((res) => {
                    this.fields.salary_data.foreigners.units = res.data;
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        async marketing_employee_list()
        {
            this.marketing_employees = [];
            if(this.fields.month_year)
            {
                this.loading = true;
                await axios
                    .get('/accounting/marketing-employee-list/'+this.fields.month_year)
                    .then((res) => {
                        this.loading = false;
                        this.marketing_employees = res.data;
                        if(this.marketing_employees.length > 0)
                        {
                            this.fields.salary_data.marketing_team.employees = [];
                            this.marketing_employees.forEach(emp => {
                                if(parseInt(emp.mkt_team_common_group) === 1)
                                {
                                    this.selectedEmployees.push(emp.associate_id);
                                    this.confirmEmployees();
                                }

                            });
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }else{
                $.notify('Please select month year first','error');
            }

        },
        async dollar_rate()
        {
            this.fields.salary_data.foreigners.dollar_rate = 0;
            if(this.fields.month_year)
            {
                await axios
                    .get('/accounting/monthly-common-salary-dollar-rate/'+this.fields.month_year)
                    .then((res) => {
                        this.fields.salary_data.foreigners.dollar_rate = res.data;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }else{
                $.notify('Please select month year first','error');
            }

        },
        resetForm()
        {
            this.fields = {
                id:"",
                month_year:null,
                salary_data:{
                    marketing_team:{
                        debit_acc_id:452,
                        currency:'BDT',
                        employees:[],
                        total_amount:0
                    },
                    doctors_advocates:{
                        debit_acc_id:407,
                        credit_acc_id:779,
                        date:null,
                        currency:'BDT',
                        units:[{unit_id:'1',cost_center_id:null,types:[{name:'Doctors',amount:null},{name:'Advocates',amount:null}]}],
                        total_amount:0
                    },
                    foreigners:{
                        currency:'USD',
                        date:null,
                        dollar_rate:0,
                        units:[],
                        total_amount_usd:0,
                        total_amount_bdt:0,
                        total_extra_fee_bdt:0
                    },
                },
                income_data: this.incomeObjectData()
            }
            this.active_index = 'marketing_team';
        },
        incomeObjectData(){
            return [
                        {
                            code:1,
                            key:'production_in_house_own_products',
                            name:'Production In-house - Own Products',
                            type:'qty',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:2,
                            key:'production_in_house_sub_con_products',
                            name:'Production In-house - Sub-Con Products',
                            type:'qty',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:3,
                            key:'production_out_side_own_products',
                            name:'Production Out-side - Own Products',
                            type:'qty',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:4,
                            key:'sales_in_unit_own_products',
                            name:'Sales In Unit Own Products',
                            type:'qty',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:4,
                            key:'sales_in_unit_sub_con_products',
                            name:'SALES in unit-Sub-Con Products',
                            type:'qty',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:5,
                            key:'sales_in_value_sub_con_products',
                            name:'SALES in value-Sub-Con Products',
                            type:'value',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:6,
                            key:'manufacturing_depreciation',
                            name:'Manufacturing Depreciation',
                            type:'value',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                        {
                            code:7,
                            key:'operating_depreciation',
                            name:'Operating Depreciation',
                            type:'value',
                            units:[
                                {unit_id:1,unit_name:'MBM',amount:null},
                                {unit_id:2,unit_name:'CEIL',amount:null},
                                {unit_id:3,unit_name:'AQL',amount:null},
                                {unit_id:-2,unit_name:'CEW',amount:null},
                                {unit_id:8,unit_name:'CEW-1',amount:null},
                                {unit_id:17,unit_name:'CEW-2',amount:null},
                            ]
                        },
                    ];
        },
        addMoreDoctorsAdvocates()
        {
            this.fields.salary_data.doctors_advocates.units.push({unit_id:'1',cost_center_id:null,types:[{name:'Doctors',amount:null},{name:'AdvjsonAdvocatesocates',amount:null}]});
        },
        removeDoctorsAdvocates(index)
        {
            this.fields.salary_data.doctors_advocates.units.splice(index,1);
        },
        addNew()
        {
            this.resetForm();
            this.fields.month_year = moment().subtract(1, 'months').format('YYYY-MM');
            this.dollar_rate();
            this.marketing_employee_list();
            this.foreign_employee_list();
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Monthly Common Salary';
        },
        async save()
        {
            if(this.btnDisable) return;
            this.btnLoader = this.btnDisable = true;
            await axios
                .post('/accounting/monthly-common-salary',this.fields)
                .then((res) => {
                    this.btnLoader = this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.dialog = false;
                        this.$refs.inside.getListData();
                    }
                })
                .catch((err) => {
                    this.btnLoader = this.btnDisable = false;
                    console.log(err);
                });
        },
        editItem(row)
        {
            this.resetForm();
            this.fields = {id:row.id,month_year:row.month_year,salary_data:JSON.parse(row.salary_data),income_data: row.income_data ? JSON.parse(row.income_data) : this.incomeObjectData()};
            this.marketing_employee_list();
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = 'Monthly Common Salary';
        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    .custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-2{
    position: sticky;
    top: 31px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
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
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
}
.has-search .form-control {
    padding-left: 2.375rem;
}

.has-search .form-control-feedback {
    position: absolute;
    z-index: 2;
    display: block;
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.375rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}
</style>
