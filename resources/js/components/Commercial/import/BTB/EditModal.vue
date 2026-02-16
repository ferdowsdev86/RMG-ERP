<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
          <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
              <div class="modal-content">
                  <div class="modal-header">
                      <div class="row">
                            <div class="col-md-5 d-flex pb-0">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    Edit
                                </h5>
                            </div>
                            <div class='col-md-7 pb-0' v-if="warning_msg">
                                <div class="alert alert-danger alert-dismissible fade show m-0" style="border:1px solid white !important;" role="alert">
                                    <marquee behavior="scroll" direction="left"><strong>{{warning_msg}}</strong></marquee>
                                </div>
                            </div>
                        </div>
                  </div>
                  <form id="sampleModal">
                      <div class="modal-body" style="padding: 10px 0 0 0;">
                          <div class="container-fluid pt-3">
                              <div class="row">
                                  <div class="col-md-12 px-0">
                                      <div class="card" style="z-index: 9 !important;">
                                          <div class="card-body bordered">
                                              <h5 class="floating-title">Information</h5>
                                              <div class="row py-3 mx-1">
                                                    <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                            <v-select disabled id="btb_type" v-model="fields.btb_type" :options="btb_types" label="key" :reduce="btb_type=>btb_type.value">

                                                            </v-select>
                                                            <label for="btb_type" >BTB Type</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                        <div class="form-group has-required has-float-label">
                                                            <v-select :disabled="parseInt(fields.lc_type_id) === 4 ? true : false" v-model="fields.lc_type_id" :options="lc_types" label="lc_type_name" :reduce="lc_type=>lc_type.id">

                                                            </v-select>
                                                            <label for="lc_type_id" >Type</label>
                                                            <small v-if="errors.lc_type_id" class="text-danger">{{ errors.lc_type_id[0] }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="hidden" id="file_id" class="form-control" v-model="fields.file_id" autocomplete="off" readonly />
                                                            <input type="text" id="file_no" class="form-control" v-model="fields.file_no" autocomplete="off" readonly />
                                                            <label for="file_no" >File No.</label>
                                                            <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                        <div class="form-group has-required has-float-label">
                                                            <v-select v-model="fields.lc_status" :options="lcStatus" label="value" :reduce="status=>status.key" placeholder="Select L/C Status">

                                                            </v-select>
                                                            <label for="file_no" >{{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} Status</label>
                                                            <small v-if="errors.lc_status" class="text-danger">{{ errors.lc_status[0] }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-sm-4 py-0 pb-3" v-if="fields.lc_status === 'Foreign'">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.epz_status" id="epz_status" :options="epz_status" label="key" :reduce="status=>status.value" placeholder="Select EPZ Status">

                                                                </v-select>
                                                                <label for="epz_status" >EPZ Status</label>
                                                                <small v-if="errors.epz_status" class="text-danger">{{ errors.epz_status[0] }}</small>
                                                            </div>
                                                        </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="text" id="bank" class="form-control" v-model="fields.bank" autocomplete="off" readonly />
                                                          <label for="bank">Bank</label>
                                                          <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="bank" class="form-control" v-model="fields.branch_name" autocomplete="off" readonly />
                                                          <label for="bank">Bank Branch</label>
                                                          <small v-if="errors.bank_branch_id" class="text-danger">{{ errors.bank_branch_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="hidden" id="item_id" class="form-control" v-model="fields.item_id" autocomplete="off" />
                                                          <input type="text" id="item" class="form-control" v-model="fields.item" autocomplete="off" readonly />
                                                          <label for="file_no" >Item</label>
                                                          <small v-if="errors.item" class="text-danger">{{ errors.item[0] }}</small>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="hidden" id="supplier_id" class="form-control" v-model="fields.mr_supplier_id" autocomplete="off" />
                                                          <input type="text" id="mr_supplier_id" class="form-control" v-model="fields.mr_supplier" autocomplete="off" readonly />
                                                          <label for="mr_supplier_id" >Supplier</label>
                                                          <small v-if="errors.mr_supplier_id" class="text-danger">{{ errors.mr_supplier_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="text" id="lc_number" :disabled="fields.is_dummy" class="form-control" v-model="fields.lc_number" autocomplete="off" />
                                                          <label for="lc_number" >{{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} number</label>
                                                          <small v-if="errors.lc_number" class="text-danger">{{ errors.lc_number[0] }}</small>
                                                          <input type="checkbox" v-model="fields.is_dummy" /> Dummy {{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} No.
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="date" id="lc_date" :disabled="fields.is_dummy" class="form-control" v-model="fields.lc_date" autocomplete="off" />
                                                          <label for="lc_date" >{{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} Date</label>
                                                          <small v-if="errors.lc_date" class="text-danger">{{ errors.lc_date[0] }}</small>

                                                      </div>
                                                  </div>
                                                      <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.lc_currency" :options="lc_currencies" label="currency_name" :reduce="currency=>currency.id" id="lc_currency">
                                                                </v-select>
                                                          <label for="file_no" >Payment By</label>
                                                          <small v-if="errors.lc_currency" class="text-danger">{{ errors.lc_currency[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <!-- <input type="text" id="lc_period" class="form-control" v-model="fields.lc_period" autocomplete="off" /> -->
                                                          <v-select v-model="fields.lc_period" :options="periods" id="lc_period">
                                                          </v-select>
                                                          <label for="lc_period" >Period</label>
                                                          <small v-if="errors.lc_period" class="text-danger">{{ errors.lc_period[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.from_date_id" :options="btb_from_dates" label="name" :reduce="from_date=>from_date.id">

                                                          </v-select>
                                                          <label for="from_date_id" >From The Date Of</label>
                                                          <small v-if="errors.from_date_id" class="text-danger">{{ errors.from_date_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.interest_type" :options="lc_interest" label="value" :reduce="interest=>interest.key" id="interest_type">
                                                          </v-select>
                                                          <label for="interest_type" >Interest</label>
                                                          <small v-if="errors.interest_type" class="text-danger">{{ errors.interest_type[0] }}</small>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="text" id="supplier_period" class="form-control" v-model="fields.supplier_period" autocomplete="off" />
                                                          <label for="supplier_period" >Supplier Period</label>
                                                          <small v-if="errors.supplier_period" class="text-danger">{{ errors.supplier_period[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="bbk_reference_no" class="form-control" v-model="fields.bbk_reference_no" autocomplete="off" />
                                                          <label for="bbk_reference_no" >BBK Ref. No.</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-12 py-0 pb-3">
                                                      <div class="form-group has-float-label pr-3">
                                                          <input type="text" id="remarks" class="form-control" v-model="fields.remarks" autocomplete="off" />
                                                          <label for="remarks" >Remarks</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="cancel_amount"  class="form-control text-right" v-model="fields.cancel_amount" autocomplete="off" />
                                                          <label for="cancel_amount" >Cancel Amount</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="date" id="cancel_date"  class="form-control" v-model="fields.cancel_date" autocomplete="off" />
                                                          <label for="cancel_date" >Cancel Date</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="date" id="close_date"  class="form-control" v-model="fields.close_date" autocomplete="off" />
                                                          <label for="close_date" >File Close Date</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-4 py-0 pb-3">
                                                        <div class="form-group has-float-label" :class="fields.lc_status === 'Foreign' && fields.epz_status === 2 ? 'has-required' : ''">
                                                            <v-select v-model="fields.insurance_company_id" :options="insurance_companies" label="company_name" :reduce="company=>Number(company.id)" id="insurance_company_id">
                                                            </v-select>
                                                            <label for="insurance_company_id" >Insurance Company</label>
                                                            <small v-if="errors.insurance_company_id" class="text-danger">{{ errors.insurance_company_id[0] }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 py-0 pb-3">
                                                        <div class="form-group has-float-label">
                                                            <v-select v-model="fields.from_port_id" :options="port_list" label="port_address" :reduce="port=>port.id" id="from_port_id">
                                                            </v-select>
                                                            <label for="from_port_id" >From Address</label>
                                                            <small v-if="errors.from_port_id" class="text-danger">{{ errors.from_port_id[0] }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 py-0 pb-3">
                                                        <div class="form-group has-float-label">
                                                            <v-select v-model="fields.to_port_id" :options="port_list" label="port_address" :reduce="port=>port.id" id="to_port_id">
                                                            </v-select>
                                                            <label for="to_port_id" >To Address</label>
                                                            <small v-if="errors.to_port_id" class="text-danger">{{ errors.to_port_id[0] }}</small>
                                                        </div>
                                                    </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12 px-0">
                                      <div class="card">
                                          <div class="card-body bordered">
                                              <h5 class="floating-title">Amendmend Information</h5>
                                              <div class="row pt-3 pb-4 px-2 mx-1" style="overflow-x:scroll;">
                                                  <table class="table table-sm table-bordered" id="amendment_section">
                                                      <thead class="bg-primary">
                                                          <tr>
                                                              <th class="text-center">Action</th>
                                                              <th class="text-center">Amend No<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Amend Date<sup class="text-danger">*</sup></th>
                                                              <!-- <th class="text-center">Insurance Charge</th> -->
                                                              <th class="text-center">Bank Charge (BDT)</th>
                                                              <th class="text-center" style="width:150px;">Bank Charge Date</th>
                                                              <!-- <th class="text-center" style="width:150px;">Bank Charge Exc. Rate</th> -->
                                                              <th class="text-center">TOT L/C Amount ({{ fields.lc_currency ? $parent.attributes.currencies.find(item => parseInt(item.id) == parseInt(fields.lc_currency)).currency_name : null }})<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Increase/Decrease<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Amount ({{ fields.lc_currency ? $parent.attributes.currencies.find(item => parseInt(item.id) == parseInt(fields.lc_currency)).currency_name : null }})<sup class="text-danger">*</sup></th>
                                                          </tr>
                                                      </thead>
                                                      <tbody>
                                                          <tr  v-for="(btb_child,i) in fields.btb_child" :key="i" :style="btb_child.amend_reason === 'Cancel' ? 'background: #ffafaf;' : ''">
                                                              <td style="white-space: nowrap;">
                                                                  <button type="button" :disabled="fields.mr_supplier_id ? false : true"
                                                                          class="btn btn-xs btn-warning mr-2"
                                                                          @click="showAmendPIList(i)"
                                                                          data-toggle="tooltip"
                                                                          data-placement="top"
                                                                          :title="`Show Amend ${btb_child.amend_no} PI List`"
                                                                          data-original-title="Show PI List"
                                                                          >
                                                                          <i class="ace-icon fa fa-th-list"></i>
                                                                  </button>
                                                                  <button type="button" class="btn btn-xs btn-primary text-white mr-2"
                                                                      data-toggle="tooltip" data-placement="top" :title="`Add ${btb_child.amend_no} Amendmend Information`"
                                                                      @click="editRow(btb_child,i)"><i class="ace-icon fa fa-pencil bigger-120"></i
                                                                  ></button>
                                                                  <button type="button"  data-toggle="tooltip"
                                                                  data-placement="top"
                                                                  title="Remove"
                                                                  data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeChild(i)">
                                                                  <i class="ace-icon fa fa-trash"> </i>
                                                                  </button>
                                                              </td>
                                                              <td>
                                                                  <input type="hidden" v-model="btb_child.id" class="form-control" />
                                                                  <input type="hidden" v-model="btb_child.btb_master_id" class="form-control" />
                                                                  <input type="text" v-model="btb_child.amend_no" class="form-control text-center" :class="errors[`btb_child.${i}.amend_no`] ? 'is-invalid' : ''" />
                                                                  <!-- <small v-if="errors[`btb_child.${i}.amend_no`]" class="text-danger">{{ errors[`btb_child.${i}.amend_no`][0] }}</small> -->
                                                              </td>
                                                              <td>
                                                                  <input type="date" v-model="btb_child.amend_date" class="form-control"  :class="errors[`btb_child.${i}.amend_date`] ? 'is-invalid' : ''" />
                                                                  <!-- <small v-if="errors[`btb_child.${i}.amend_date`]" class="text-danger">{{ errors[`btb_child.${i}.amend_date`][0] }}</small> -->
                                                              </td>
                                                              <!-- <td>
                                                                  <input type="text" v-model="btb_child.insurance_charge"  @input="calculateToalInsuranceCharge"  class="form-control text-right"  :class="errors[`btb_child.${i}.insurance_chrage`] ? 'is-invalid' : ''" />
                                                                </td> -->
                                                              <td>
                                                                  <input type="text" v-model="btb_child.lc_charge"  class="form-control text-right"/>
                                                                  <small v-if="Object.keys(errors).length && errors[`btb_child.${i}.lc_charge`]" class="text-danger">{{ errors[`btb_child.${i}.lc_charge`][0] }}</small>
                                                              </td>
                                                              <td>
                                                                    <input type="date" v-model="btb_child.lc_charge_date" class="form-control text-right" style="width:180px;" />
                                                                    <small v-if="Object.keys(errors).length && errors[`btb_child.${i}.lc_charge_date`]" class="text-danger">{{ errors[`btb_child.${i}.lc_charge_date`][0] }}</small>
                                                                </td>
                                                              <td>
                                                                  <input type="text" v-model="btb_child.amend_value"  @input="setAmendAmount(i)"  class="form-control text-right"  :class="errors[`btb_child.${i}.amend_value`] ? 'is-invalid' : ''" />
                                                                  <!-- <small v-if="errors[`btb_child.${i}.amend_value`]" class="text-danger">{{ errors[`btb_child.${i}.amend_value`][0] }}</small> -->
                                                              </td>
                                                              <td style="width:160px;">
                                                                  <v-select v-model="btb_child.amend_reason" @input="setAmendAmount(i)" :options="amend_reason" class="is-invalid">
                                                                      <small v-if="errors[`btb_child.${i}.amend_reason`]" class="text-danger">{{ errors[`btb_child.${i}.amend_reason`][0] }}</small>

                                                                  </v-select>
                                                              </td>
                                                              <td>
                                                                  <input type="text" v-model="btb_child.amount" @keyup="calculateTotalValue()" class="form-control text-right"  :class="errors[`btb_child.${i}.amount`] ? 'is-invalid' : ''" />
                                                                  <!-- <small v-if="errors[`btb_child.${i}.amount`]" class="text-danger">{{ errors[`btb_child.${i}.amount`][0] }}</small> -->
                                                              </td>

                                                          </tr>
                                                          <tr>
                                                              <td>
                                                                    <button type="button" v-if="pi_list.length > 0"
                                                                        class="btn btn-xs btn-success mr-2"
                                                                        @click="supplier_pi_modal = true"
                                                                        data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Show PI List"
                                                                        data-original-title="Show PI List"
                                                                        >
                                                                        <i class="ace-icon fa fa-th-list"></i>
                                                                    </button>
                                                                    <button type="button"
                                                                        class="btn btn-xs btn-primary"
                                                                        @click="addMoreChild"
                                                                        data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Add More"
                                                                        data-original-title="Add More"
                                                                        >
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                    </button>
                                                              </td>
                                                              <td colspan="2" class="text-right"><b>Total</b></td>
                                                              <td class="text-right pr-4"><b>{{fields.total_lc_charge}}</b></td>
                                                              <td colspan="3"></td>
                                                              <td class="text-right pr-4"><b>{{ fields.total_amend_amount }}</b></td>
                                                              <!-- <td colspan="8"></td> -->
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12 px-0" style="margin-bottom:100px;">
                                      <div class="card">
                                          <div class="card-body bordered">
                                              <h5 class="floating-title">Charge Information</h5>
                                              <div class="col-md-12 py-3" style="display: flex;justify-content: space-between;flex-wrap: wrap;">
                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="lc_open_charge" >LC Open USD</label>
                                                      <input type="text" id="lc_open_charge" class="form-control text-right" style="width: 110px;" v-model="fields.lc_open_charge" autocomplete="off" />
                                                      <small v-if="errors.lc_open_charge" class="text-danger">{{ errors.lc_open_charge[0] }}</small>
                                                  </div>

                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="stamp_charge" >Stamp BDT</label>
                                                      <input type="text" id="stamp_charge" class="form-control text-right" style="width: 110px;" v-model="fields.stamp_charge" autocomplete="off" />
                                                      <small v-if="errors.stamp_charge" class="text-danger">{{ errors.stamp_charge[0] }}</small>
                                                  </div>

                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="credit_report_charge" >Credit Report USD</label>
                                                      <input type="text" id="credit_report_charge" class="form-control text-right" style="width: 140px;" v-model="fields.credit_report_charge" autocomplete="off" />
                                                      <small v-if="errors.credit_report_charge" class="text-danger">{{ errors.credit_report_charge[0] }}</small>
                                                  </div>

                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="vat_on_credit_report_charge" >Vat on Credit BDT</label>
                                                      <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" style="width: 135px;" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                                      <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                                  </div>

                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="lc_clause_charge" >LC Clause BDT</label>
                                                      <input type="text" id="lc_clause_charge" class="form-control text-right" style="width: 120px;" v-model="fields.lc_clause_charge" autocomplete="off" />
                                                      <small v-if="errors.lc_clause_charge" class="text-danger">{{ errors.lc_clause_charge[0] }}</small>
                                                  </div>

                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="dc_amendment_charge" >DC Amendment</label>
                                                      <input type="text" id="dc_amendment_charge" class="form-control text-right" style="width: 130px;" v-model="fields.dc_amendment_charge" autocomplete="off" />
                                                      <small v-if="errors.dc_amendment_charge" class="text-danger">{{ errors.dc_amendment_charge[0] }}</small>
                                                  </div>

                                                  <div class="form-group has-float-label pb-3">
                                                      <label for="minimum_charge" >Minimum</label>
                                                      <input type="text" id="minimum_charge" class="form-control text-right" style="width: 100px;" v-model="fields.minimum_charge" autocomplete="off" />
                                                      <small v-if="errors.minimum_charge" class="text-danger">{{ errors.minimum_charge[0] }}</small>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="modal-footer">
                          <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="$emit('hideModal')"><i class="las la-times"></i> Close</button>
                          <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="updateData()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Update</button>
                      </div>
                  </form>
              </div>
          </div>

          <div id="splTrack-modal" v-if="editRowDataModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
              <div role="document" class="modal-dialog modal-xl" style="width:75% !important;
                  margin: 50px auto;
                  left: 0;">
                  <div class="modal-content" style="height: auto !important;">
                      <div class="modal-header">
                          <h4 class="modal-title text-primary">Amend {{ editRowData.amend_no }} Information</h4>
                      </div>
                      <form id="sampleModal">
                          <div class="modal-body" style="padding: 0px 15px;">
                              <div class="container">
                                  <div class="row pt-3">
                                       <table class="table table-sm table-bordered" id="amendment_section">
                                              <thead class="bg-primary">
                                                  <tr>
                                                      <th class="text-center">Amend No</th>
                                                      <th class="text-center">Amend Date</th>
                                                      <th class="text-center">Total L/C Amount</th>
                                                      <th class="text-center">Increase/Decrease</th>
                                                      <th class="text-center">Amount</th>
                                                  </tr>
                                              </thead>
                                              <tbody>
                                                  <tr>
                                                      <td class="text-center">{{ editRowData.amend_no }}</td>
                                                      <td class="text-center">{{ editRowData.amend_date }}</td>
                                                      <td class="text-right">{{ editRowData.amend_value }}</td>
                                                      <td class="text-center">{{ editRowData.amend_reason }}</td>
                                                      <td class="text-right">{{ editRowData.amount }}</td>
                                                  </tr>
                                              </tbody>
                                       </table>
                                     <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-float-label">
                                              <input type="text" id="exchange_rate" class="form-control text-right" v-model="editRowData.exchange_rate" autocomplete="off" />
                                              <label for="exchange_rate">Exchange Rate</label>
                                          </div>
                                      </div>
                                     <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <v-select v-model="editRowData.credit_report" :options="credit_report" ></v-select>
                                              <label for="credit_report">Credit Report</label>
                                          </div>
                                          <small v-if="errorsRow.credit_report" class="text-danger">{{ errorsRow.credit_report }}</small>
                                      </div>
                                     <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <v-select id="currency_id" v-model="editRowData.currency_id" :options="amend_currencies" label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency"></v-select>
                                              <label for="currency_id">Currency</label>
                                          </div>
                                          <small v-if="errorsRow.currency_id" class="text-danger">{{ errorsRow.currency_id }}</small>
                                      </div>
                                     <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-float-label">
                                              <input type="text" id="lca_no" class="form-control" v-model="editRowData.lca_no" autocomplete="off" />
                                              <label for="lca_no">LCA No.</label>
                                          </div>
                                      </div>
                                     <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <input type="date" id="last_ship_date" class="form-control" v-model="editRowData.last_ship_date" autocomplete="off" />
                                              <label for="last_ship_date">Last Shipment Date</label>
                                          </div>
                                          <small v-if="errorsRow.last_ship_date" class="text-danger">{{ errorsRow.last_ship_date }}</small>
                                      </div>
                                      <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <input type="date" id="expiry_date" class="form-control" v-model="editRowData.expiry_date" autocomplete="off" />
                                              <label for="expiry_date">Expiry Date</label>
                                          </div>
                                          <small v-if="errorsRow.expiry_date" class="text-danger">{{ errorsRow.expiry_date }}</small>
                                      </div>
                                      <table class="table table-sm table-bordered" id="amendment_section">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="text-center font-weight-bold">Action</th>
                                                <th class="text-center font-weight-bold">Marine Cover No.</th>
                                                <th class="text-center font-weight-bold">Marine Cover Date</th>
                                                <th class="text-center font-weight-bold">Receipt No</th>
                                                <th class="text-center font-weight-bold">Premium (BDT)</th>
                                                <th class="text-center font-weight-bold">File</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(value,i) in editRowData.insurance" :key="i">
                                                <td class="text-center"><button @click="editRowData.insurance.splice(i,1)" type="button" class="btn btn-sm btn-danger text-center"><i class="fa fa-trash"></i></button></td>
                                                <td class="text-center">
                                                    <input type="text" :id="`marine_cover_no_${i}}`" class="form-control" v-model="value.marine_cover_no" autocomplete="off" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="date" :id="`marine_cover_date_${i}}`" class="form-control" v-model="value.marine_cover_date" autocomplete="off" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" :id="`receipt_no_${i}}`" class="form-control" v-model="value.receipt_no" autocomplete="off" />
                                                </td>
                                                <td class="text-right">
                                                    <input type="number" :id="`insurance_charge_${i}}`" min="0" class="form-control text-right" v-model="value.insurance_charge" autocomplete="off" />
                                                </td>
                                                <td>

                                                    <div class="d-flex flex-wrap">
                                                        <input type="file" :id="`insurance_file_${i}}`"  :ref="`fileInput_${i}`" class="file-btn"  @change="onFileChange($event, i)" />
                                                        <button type="button" @click="removeFile(i)" class="btn btn-sm btn-outline-danger ml-2"><i class="fa fa-window-close"></i></button>
                                                        <button type="button" class="btn btn-sm btn-outline-success ml-2" @click="downloadFile(value.bill_rcv_id)" v-if="parseInt(value.file_path) === 1"><i class="fa fa-cloud-download"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center"><button @click="editRowData.insurance.push({id:'',marine_cover_no:'',marine_cover_date:'',receipt_no:'',insurance_charge:''})" type="button" class="btn btn-sm btn-success text-center"><i class="fa fa-plus-circle"></i></button></td>
                                                <td class="text-right font-weight-bold" colspan="3">Total</td>
                                                <td class="text-right font-weight-bold">{{ parseFloat(editRowData.insurance.reduce((total,mc) => parseFloat(total) + parseFloat(mc.insurance_charge || 0),0)).toFixed(2) }}</td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                  </div>
                              </div>
                          </div>
                          <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                              <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="editRowDataModal = false">Close</button>
                              <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="updateRowData()">Save</button>
                          </div>
                      </form>
                  </div>
              </div>
          </div>

          <!-- Start :: Old Amend PI List -->
          <div id="splTrack-modal" v-if="amend_pi_modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
              class="modal fade show" style="
                  display: block;
                  padding-left: 0px;
                  background: rgba(0, 0, 0, 0.5);
                  overflow: scroll;
              " aria-modal="true">
              <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important;margin: 50px auto;
                  left: 0;">
                  <div class="modal-content" style="height: auto !important;">
                      <div class="modal-header row m-0 bg-primary">
                          <div class="col-md-12 p-0 m-0">
                              <h4 class="modal-title text-white">
                               Amend {{ amend_no }} PI List
                              </h4>
                          </div>
                      </div>
                      <form id="sampleModal">
                          <div class="modal-body" style="
                                  padding: 0px;
                                 height: 50vh;overflow: scroll;
                              ">
                              <div class="container p-o">
                                  <table class="table table-bordered m-0 c-table table-sm">
                                      <thead>
                                          <tr>
                                              <th class="text-center sticky-head bg-primary" width="25px">SL</th>
                                              <th class="text-center sticky-head bg-primary">PI No.</th>
                                              <th class="text-center sticky-head bg-primary">PI Qty</th>
                                              <th class="text-center sticky-head bg-primary">PI Value</th>
                                              <th class="text-center sticky-head bg-primary">Inc(+)/Dec(-) Value</th>
                                              <th class="text-center sticky-head bg-primary">Status</th>
                                              <th class="text-center sticky-head bg-primary">PI Type</th>
                                              <th class="text-center sticky-head bg-primary">Check</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          <tr v-show="!amend_pi_list.length">
                                              <td colspan="7" class="text-center text-danger">
                                                  No Records Found
                                              </td>
                                          </tr>
                                          <tr v-show="amend_pi_list.length" v-for="(pi, i) in amendPIList" :key="i">
                                              <td class="text-center">
                                                  {{ i + 1 }}
                                              </td>
                                              <td class="text-left">
                                                  {{ pi.pi_no }}
                                              </td>
                                              <td class="text-center">
                                                  {{ pi.total_pi_qty }}
                                              </td>
                                              <td class="text-right">
                                                  {{ parseFloat(pi.pi_value) + parseFloat(pi.freight_charge||0) }}
                                              </td>
                                              <td class="text-right">
                                                  {{ parseFloat(pi.total_pi_value) + parseFloat(pi.freight_charge||0) }}
                                              </td>
                                              <td class="text-center font-weight-bold">
                                                  <span v-if="parseInt(pi.id_status) === 0"></span>
                                                  <span v-else-if="parseInt(pi.id_status) === 1" class="text-danger">Cancelled</span>
                                                  <span v-else-if="parseInt(pi.id_status) === 2" class="text-primary">Increased</span>
                                                  <span v-else-if="parseInt(pi.id_status) === 3" class="text-warning">Decreased</span>
                                                  <span v-else style="color:chocolate;">Others</span>
                                              </td>
                                              <td class="text-center">
                                                    <template v-if="parseInt(pi.block_status) === 1">
                                                        <span class="label label-primary">BLOCK PI</span>
                                                    </template>
                                                    <template v-else>
                                                        <span v-if="parseInt(pi.tt_foc_type) === 1 && parseInt(pi.pi_type) === 0" class="label label-success" style="background:green !important;">TT</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 2 && parseInt(pi.pi_type) === 0" class="label label-warning" style="background:orange !important;">TT</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 0"  class="label label-primary">REGULAR PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 1"  class="label label-primary">DIRECT PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 2"  class="label label-primary" style="background:darkred !important;">CHEMICAL PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 3"  class="label label-primary" style="background:chocolate !important;">MACHINARIS PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 4"  class="label label-primary" style="background:grey !important;">OTHERS PI</span>
                                                    </template>
                                                </td>
                                              <td class="text-center">
                                                  <input type="checkbox" :checked="pi.checked" @change="changeAmendPICheckedStatus(pi)"
                                                      name="pi_no" :id="`pi_no_${pi.pi_id}`" />
                                              </td>
                                          </tr>
                                      </tbody>
                                  </table>
                              </div>
                          </div>
                          <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                              <table class="table table-borderless m-0 c-table table-sm">
                                  <tbody>
                                      <tr>
                                          <td width="25%"></td>
                                          <td width="50%">
                                              <div class="col-md-12 p-0">
                                                  <div class="row">
                                                      <div class="col-md-5">
                                                          <div class="form-group has-float-label m-0">
                                                              <label for="total_qty" >Total Qty</label>
                                                              <input type="text" id="total_qty" class="form-control text-right" v-model="total_amend_pi_qty" autocomplete="off" readonly />
                                                          </div>
                                                      </div>

                                                      <div class="col-md-5">
                                                          <div class="form-group has-float-label m-0">
                                                              <label for="total_qty" >Total Value</label>
                                                              <input type="text" id="total_qty" class="form-control text-right" v-model="total_amend_pi_value" autocomplete="off" readonly />
                                                          </div>
                                                      </div>
                                                      <div class="col-md-2"></div>

                                                  </div>
                                              </div>
                                          </td>
                                          <td width="25%">
                                              <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                :disabled="amendCloseBtn"  @click="amend_pi_modal = false">
                                                  Close
                                              </button>
                                              <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                 :disabled="amendConfirmBtn"  @click="confirmSelectedAmendPI()">
                                                  Confirm
                                              </button>
                                          </td>
                                      </tr>
                                  </tbody>
                              </table>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
          <!-- End :: Old Amend PI List -->

          <!-- Start :: New Amend PI List -->
          <div id="splTrack-modal" v-if="supplier_pi_modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
              class="modal fade show" style="
                  display: block;
                  padding-left: 0px;
                  background: rgba(0, 0, 0, 0.5);
                  overflow: scroll;
              " aria-modal="true">
              <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important;margin: 50px auto;
                  left: 0;">
                  <div class="modal-content" style="height: auto !important;">
                      <div class="modal-header row m-0 bg-primary">
                          <div class="col-md-8 p-0 m-0">
                              <h4 class="modal-title text-white">
                               {{ fields.mr_supplier }} PI List
                              </h4>
                          </div>
                          <div class="icon-input col-md-4 p-0 m-0">
                              <input class="form-control float-right bg-white" style="width: 250px" type="text"
                                  v-model="searchValue" placeholder="Search..." />
                              <i class="fa fa-search"></i>
                          </div>
                      </div>
                      <form id="sampleModal">
                          <div class="modal-body" style="
                                  padding: 0px;
                                 height: 50vh;overflow: scroll;
                              ">
                              <div class="container p-o">
                                  <table class="table table-bordered m-0 c-table table-sm">
                                      <thead>
                                          <tr>
                                              <th class="text-center sticky-head bg-primary" width="25px">SL</th>
                                              <th class="text-center sticky-head bg-primary">PI No.</th>
                                              <th class="text-center sticky-head bg-primary">PI Qty</th>
                                              <th class="text-center sticky-head bg-primary">PI Value</th>
                                              <th class="text-center sticky-head bg-primary">Inc(+)/Dec(-) Value</th>
                                              <th class="text-center sticky-head bg-primary">Status</th>
                                              <th class="text-center sticky-head bg-primary">PI Type</th>
                                              <th class="text-center sticky-head bg-primary" style="padding-bottom: 0px;">
                                                  <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll()' />
                                              </th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          <tr v-show="!pi_list.length">
                                              <td colspan="10" class="text-center text-danger">
                                                  No Records Found
                                              </td>
                                          </tr>
                                          <tr v-show="pi_list.length" v-for="(pi, i) in piList" :key="i">
                                              <td class="text-center">
                                                  {{ i + 1 }}
                                              </td>
                                              <td class="text-left">
                                                  {{ pi.pi_no }}
                                              </td>
                                              <td class="text-center">
                                                  {{ pi.total_pi_qty }}
                                              </td>
                                              <td class="text-right">
                                                  {{ parseFloat(pi.pi_value) + parseFloat(pi.freight_charge||0) }}
                                              </td>
                                              <td class="text-right">
                                                  {{ parseFloat(pi.total_pi_value) + parseFloat(pi.freight_charge||0) }}
                                              </td>
                                              <td class="text-center font-weight-bold">
                                                  <span v-if="parseInt(pi.id_status) === 0"></span>
                                                  <span v-else-if="parseInt(pi.id_status) === 1" class="text-danger">Cancelled</span>
                                                  <span v-else-if="parseInt(pi.id_status) === 2" class="text-primary">Increased</span>
                                                  <span v-else-if="parseInt(pi.id_status) === 3" class="text-primary">Decreased</span>
                                                  <span v-else  style="color:chocolate;">Others</span>
                                              </td>
                                              <td class="text-center">
                                                    <template v-if="parseInt(pi.block_status) === 1">
                                                        <span class="label label-primary">BLOCK PI</span>
                                                    </template>
                                                    <template v-else>
                                                        <span v-if="parseInt(pi.tt_foc_type) === 1 && parseInt(pi.pi_type) === 0" class="label label-success" style="background:green !important;">TT</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 2 && parseInt(pi.pi_type) === 0" class="label label-warning" style="background:orange !important;">TT</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 0"  class="label label-primary">REGULAR PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 1"  class="label label-primary">DIRECT PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 2"  class="label label-primary" style="background:darkred !important;">CHEMICAL PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 3"  class="label label-primary" style="background:chocolate !important;">MACHINARIS PI</span>
                                                        <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 4"  class="label label-primary" style="background:grey !important;">OTHERS PI</span>
                                                    </template>
                                                </td>
                                              <td class="text-center">
                                                  <input type="checkbox" v-model="checkedPI" :value="pi.pi_id" @change="updateCheckAll"
                                                      name="pi_no" :id="`pi_no_${pi.pi_id}`" />
                                              </td>
                                          </tr>
                                      </tbody>
                                  </table>
                              </div>
                          </div>
                          <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                              <table class="table table-borderless m-0 c-table table-sm">
                                  <tbody>
                                      <tr>
                                          <td width="25%"></td>
                                          <td width="50%">
                                              <div class="col-md-12 p-0">
                                                  <div class="row">
                                                      <div class="col-md-5">
                                                          <div class="form-group has-float-label m-0">
                                                              <label for="total_qty" >Total Qty</label>
                                                              <input type="text" id="total_qty" class="form-control text-right" v-model="total_pi_qty" autocomplete="off" readonly />
                                                          </div>
                                                      </div>
                                                      <div class="col-md-2"></div>
                                                      <div class="col-md-5">
                                                          <div class="form-group has-float-label m-0">
                                                              <label for="total_qty" >Total Value</label>
                                                              <input type="text" id="total_qty" class="form-control text-right" v-model="total_pi_value" autocomplete="off" readonly />
                                                          </div>
                                                      </div>

                                                  </div>
                                              </div>
                                          </td>
                                          <td width="25%">
                                              <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                  @click="supplier_pi_modal = false">
                                                  Close
                                              </button>
                                              <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                  @click="confirmSelectedPI()">
                                                  Confirm
                                              </button>
                                          </td>
                                      </tr>
                                  </tbody>
                              </table>

                          </div>
                      </form>
                  </div>
              </div>
          </div>
          <!-- End :: New Amend PI List -->
      </div>
  </template>

  <script>
    export default {
        name:"EditModal",
        props:['item','amend_currencies','btb_from_dates','lc_types','index','insurance_companies', 'port_list'],
        data(){
            return {
                btnLoader:false,
                editRowDataModal:false,
                amend_pi_modal:false,
                supplier_pi_modal:false,
                isCheckAll: false,
                amend_pi_list:[],
                pi_list:[],
                checkedPI: [],
                amend_no:"",
                amend_index:"",
                searchValue: "",
                total_amend_pi_qty:0,
                total_amend_pi_value:0,
                total_pi_qty:0,
                total_pi_value:0,
                warning_msg:'',
                btb_types:[
                    {key:'Regular',value:0},
                    {key:'TT',value:1},
                    // {key:'FOC TT',value:2},
                    {key:'Chemical',value:3},
                    {key:'Machinaries',value:4},
                    {key:'RTGS',value:5},
                    {key:'Others',value:6},
                    {key:'MCon Trading',value:7},
                ],
                epz_status:[{key:'Yes',value:1},{key:'No',value:2}],
                fields:{
                    id:"",
                    file_id:"",
                    file_no:"",
                    lc_status:"Foreign",
                    epz_status:2,
                    bank:"",
                    bank_id:"",
                    branch_name:"",
                    bank_branch_id:"",
                    lc_number:"",
                    lc_date:"",
                    item_id:[],
                    item:"",
                    mr_supplier_id:"",
                    mr_supplier:"",
                    lc_currency:'1',
                    lc_period:"",
                    from_date_id:"",
                    bl_date:"",
                    airway_bl_date:"",
                    interest_type:2,
                    lc_type_id:"",
                    supplier_period:"",
                    remarks:"",
                    bbk_reference_no:"",
                    cancel_amount:"",
                    cancel_date:"",
                    close_date:"",
                    insurance_company_id:"",
                    btb_child:[{
                        id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',insurance_charge:'',amend_value:'',amend_reason:'',
                        amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                        marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""
                        }],
                    total_amend_amount:"",
                    total_ic:"",
                    lc_open_charge:"",
                    stamp_charge:"",
                    credit_report_charge:"",
                    vat_on_credit_report_charge:"",
                    lc_clause_charge:"",
                    dc_amendment_charge:"",
                    minimum_charge:"",
                    from_port_id:"",
                    to_port_id:"",
                    btb_type:'',
                    is_dummy:false,
                },
                lc_currencies:[],
                lc_interest:[{'key':1,'value':'With Interest'},{'key':2,'value':'Without Interest'}],
                lcStatus:[{'key':'Local','value':'Local'},{'key':'Foreign','value':'Foreign'}],
                amend_reason:['New','Increase','Decrease','Others','Cancel'],
                credit_report:['Yes','No'],
                periods:['0','30','60','90','120','150','180','360'],
                errors:{},
                editRowData:{},
                errorsRow:{},
                amendCloseBtn:false,
                amendConfirmBtn:false,
            }
        },
        created(){
            this.lc_currencies = this.amend_currencies;
            this.fields.id= this.item.id;
            this.fields.file_id= this.item.file_id;
            this.fields.file_no= this.item.file.file_no;
            this.fields.lc_status= this.item.lc_status;
            this.fields.epz_status= parseInt(this.item.epz_status);
            this.fields.bank= this.item.bank.bank_name;
            this.fields.bank_id= this.item.bank_id;
            this.fields.branch_name= this.item.bank_branch ? this.item.bank_branch.branch_name : '';
            this.fields.bank_branch_id= this.item.bank_branch_id;
            this.fields.lc_number= this.item.lc_number;
            this.fields.lc_date= this.item.lc_date;
            this.fields.item_id = this.item.item_id;
            this.fields.item= this.item.item;
            this.fields.mr_supplier_id= this.item.mr_supplier_id;
            this.fields.mr_supplier= this.item.btb_type == 7 ? this.item.mcon_supplier.name : this.item.supplier.sup_name;
            this.fields.lc_currency= this.item.lc_currency;
            this.fields.lc_period= this.item.lc_period;
            this.fields.from_date_id= this.item.from_date_id;
            this.fields.bl_date= this.item.bl_date;
            this.fields.airway_bl_date= this.item.airway_bl_date;
            this.fields.interest_type= parseInt(this.item.interest_type);
            this.fields.lc_type_id= this.item.lc_type_id;
            this.fields.supplier_period= this.item.supplier_period;
            this.fields.remarks= this.item.remarks;
            this.fields.bbk_reference_no= this.item.bbk_reference_no;
            this.fields.cancel_amount= this.item.cancel_amount;
            this.fields.cancel_date= this.item.cancel_date;
            this.fields.close_date= this.item.close_date;
            this.fields.btb_child = this.item.btb_child;
            this.fields.total_amend_amount= this.item.total_amend_amount;
            this.fields.total_ic= this.item.total_ic ? this.item.total_ic : 0;
            this.fields.total_lc_charge= this.item.total_lc_charge ? this.item.total_lc_charge : 0;
            this.fields.lc_open_charge= this.item.lc_open_charge;
            this.fields.stamp_charge= this.item.stamp_charge;
            this.fields.credit_report_charge= this.item.credit_report_charge;
            this.fields.vat_on_credit_report_charge= this.item.vat_on_credit_report_charge;
            this.fields.lc_clause_charge= this.item.lc_clause_charge;
            this.fields.dc_amendment_charge= this.item.dc_amendment_charge;
            this.fields.minimum_charge = this.item.minimum_charge;
            this.fields.insurance_company_id= this.item.insurance_company_id ? parseInt(this.item.insurance_company_id) : '';
            this.fields.from_port_id=this.item.from_port_id;
            this.fields.to_port_id=this.item.to_port_id;
            this.fields.btb_type=parseInt(this.item.btb_type);
            this.fields.is_dummy = parseInt(this.item.is_dummy) === 1  ? true  : false;
            this.filePercentage();
        },
        computed:{
            piList() {
                let resultArray = this.pi_list;
                if (this.searchValue != "" && this.searchValue) {
                    resultArray = resultArray.filter((item) => {
                        return (
                            item.pi_no
                                ?.toLowerCase()
                                .includes(this.searchValue.toLowerCase().trim())
                        );
                    });
                }
                return resultArray;
            },
            amendPIList()
            {
                return this.amend_pi_list;
            }
        },
        methods:{
            onFileChange(event, index) {
                const file = event.target.files[0];
                if (file) {
                    this.editRowData.insurance[index].file = file;
                }
            },

            removeFile(index) {
                this.editRowData.insurance[index].file = null;
                const fileInputElement = this.$refs[`fileInput_${index}`][0];
                if (fileInputElement) {
                    fileInputElement.value = '';
                }
            },
            async filePercentage()
            {
                if(this.fields.file_id)
                {
                    this.warning_msg = '';
                    await axios
                    .get('/commercial/import/btb_list/file-percentage/'+this.fields.file_id)
                    .then((res) => {
                        this.warning_msg = res.data > 0 ? `This file ${this.fields.file_no} has a total usage of  ${res.data}%` : null;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
                }

            },
            showAmendPIList(index)
            {
                this.amend_pi_list = [];
                this.amend_no      = this.fields.btb_child[index].amend_no;
                this.amend_index   = index;
                this.amend_pi_list = this.fields.btb_child[index].pi_id;
                this.amend_pi_modal = true;
                this.calculateCheckedAmendPIValue();
            },
            changeAmendPICheckedStatus(pi)
            {
                    pi.checked = !pi.checked;
                    let total_checked = 0;
                    Object.values(this.amend_pi_list).forEach((item) => {
                        if(item.checked)
                        {
                            total_checked++;
                        }
                    });
                    if(parseInt(total_checked) < 1)
                    {
                        this.amendCloseBtn = true;
                        this.amendConfirmBtn = true;
                        $.notify("At least one PI should be checked!", "error");
                    }else{
                        this.amendCloseBtn = false;
                        this.amendConfirmBtn = false;
                    }

                    this.calculateCheckedAmendPIValue();
            },
            calculateCheckedAmendPIValue()
            {

                this.total_amend_pi_qty = 0;
                this.total_amend_pi_value = 0;
                if (this.amend_pi_list.length > 0) {
                    Object.values(this.amend_pi_list).forEach((item) => {
                            if(item.checked)
                            {
                                this.total_amend_pi_qty += parseFloat(item.total_pi_qty);
                                this.total_amend_pi_value += parseFloat(item.total_pi_value) + parseFloat(item.freight_charge||0);
                            }
                    });
                    this.total_amend_pi_value = (this.total_amend_pi_value).toFixed(2);
                }
            },
            confirmSelectedAmendPI()
            {
                if (this.amend_pi_list.length > 0) {
                    let total_checked = 0;
                    Object.values(this.amend_pi_list).forEach((item) => {
                        if(item.checked)
                        {
                            total_checked++;
                        }
                    });
                    if(total_checked > 0)
                    {
                        this.fields.btb_child[this.amend_index].amend_value = parseFloat(this.total_amend_pi_value.toString().replace(/-/g, '').trim()).toFixed(2);
                        this.fields.btb_child[this.amend_index].amount = parseFloat(this.total_amend_pi_value.toString().replace(/-/g, '').trim()).toFixed(2);
                        if(this.amend_index !== 0)
                        {
                            if(parseFloat(this.total_amend_pi_value) > 0)
                            {
                                this.fields.btb_child[this.amend_index].amend_reason = 'Increase';
                            }else if(parseFloat(this.total_amend_pi_value) < 0){
                                this.fields.btb_child[this.amend_index].amend_reason = 'Decrease';
                            }else{
                                this.fields.btb_child[this.amend_index].amend_reason = 'Others';
                            }
                        }
                        this.calculateTotalValue();
                        this.amend_pi_modal = false;
                    }else {
                        $.notify("Please checked at least one PI!", "error");
                    }

                }
            },

            addMoreChild()
            {

                this.fields.btb_child.push({id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',insurance_chrage:'',lc_charge:'',amend_value:'',amend_reason:'',
                        amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                        marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:"",insurance:[]});
                const amend_index = this.fields.btb_child.length - 1;
                const params = {
                    file_id:this.fields.file_id,
                    mr_supplier_id:this.fields.mr_supplier_id,
                    btb_type:this.fields.btb_type,
                }
                axios.post('btb/file-and-supplier-wise-pi-data',params)
                .then(res => {
                    if(res.data.total_pi_value)
                    {
                        this.pi_list = [];
                        this.checkedPI = [];
                        this.fields.btb_child[amend_index].amend_no = amend_index > 0 ? parseInt(this.fields.btb_child[amend_index - 1].amend_no) + 1 : 0;
                        this.fields.btb_child[amend_index].amend_date = res.data.current_date;
                        this.fields.btb_child[amend_index].credit_report = 'No';
                        this.fields.btb_child[amend_index].last_ship_date = res.data.last_shipment_date;
                        this.fields.btb_child[amend_index].amend_reason = 'Increase';
                        this.pi_list = res.data.pi_data;
                        this.supplier_pi_modal = true;
                    }else{
                        this.fields.btb_child[amend_index].amend_no = amend_index > 0 ? parseInt(this.fields.btb_child[amend_index - 1].amend_no) + 1 : 0;
                        this.fields.btb_child[amend_index].amend_date = res.data.current_date;
                        this.fields.btb_child[amend_index].amend_reason = 'Decrease';
                        this.fields.btb_child[amend_index].credit_report = 'No';
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            },
            removeChild(index)
            {
                // if (this.fields.btb_child.length !== 1) {
                    this.fields.btb_child.splice(index, 1);
                    this.calculateTotalValue();
                    this.calculateToalInsuranceCharge();
                    this.calculateToalLcCharge();
                // }
            },

            checkAll(){
                this.isCheckAll = !this.isCheckAll;
                this.checkedPI = [];
                if(this.isCheckAll){ // Check all
                    Object.values(this.pi_list).forEach((item) => {
                        this.checkedPI.push(item.pi_id);
                    });
                }else{
                    Object.values(this.pi_list).forEach((item) => {
                        this.checkedPI = [];
                    });
                }
                this.calculateCheckedPIValue();
            },
            updateCheckAll()
            {
                if(this.pi_list.length === this.checkedPI.length){
                    this.isCheckAll = true;
                }else{
                    this.isCheckAll = false;
                }
                this.calculateCheckedPIValue();
            },
            calculateCheckedPIValue()
            {
                this.total_pi_qty = 0;
                this.total_pi_value = 0;
                if (this.checkedPI.length > 0) {
                    Object.values(this.checkedPI).forEach((item) => {
                        let pi_data = this.pi_list.filter((pi) => {
                            return parseInt(pi.pi_id) == parseInt(item);
                        })[0];
                        this.total_pi_qty += parseFloat(pi_data.total_pi_qty);
                        this.total_pi_value += parseFloat(pi_data.total_pi_value) + parseFloat(pi_data.freight_charge)||0;
                    });
                    this.total_pi_value = (this.total_pi_value).toFixed(2);
                }
            },
            confirmSelectedPI() {
                if (this.checkedPI.length > 0) {
                    this.fields.btb_child[this.fields.btb_child.length - 1].pi_id = [];
                    let amount = 0;
                    Object.values(this.checkedPI).forEach((item) => {
                        let pi_data = this.pi_list.filter((pi) => {
                            return parseInt(pi.pi_id) == parseInt(item);
                        })[0];
                        pi_data.checked = true;
                        this.fields.btb_child[this.fields.btb_child.length - 1].pi_id.push(pi_data);
                        amount += parseFloat(pi_data.total_pi_value) + parseFloat(pi_data.freight_charge||0);
                    });
                    this.fields.btb_child[this.fields.btb_child.length - 1].amend_value = parseFloat(amount.toString().replace(/-/g, '').trim()).toFixed(2);
                    this.fields.btb_child[this.fields.btb_child.length - 1].amount = parseFloat(amount.toString().replace(/-/g, '').trim()).toFixed(2);
                    if(parseFloat(amount) > 0)
                    {
                        this.fields.btb_child[this.fields.btb_child.length - 1].amend_reason = 'Increase';
                    }else if(parseFloat(amount) < 0){
                        this.fields.btb_child[this.fields.btb_child.length - 1].amend_reason = 'Decrease';
                    }else{
                        this.fields.btb_child[this.fields.btb_child.length - 1].amend_reason = 'Others';
                    }
                    this.calculateTotalValue();
                    this.supplier_pi_modal = false;
                } else {
                    this.po_list = [];
                    $.notify("Please checked at least one PI!", "error");
                }
            },

            setAmendAmount(i){
                if (this.fields.btb_child[i].amend_reason) {
                    this.fields.btb_child[i].amount = parseFloat(this.fields.btb_child[i].amend_value).toFixed(2);
                    this.calculateTotalValue();
                }
            },
            calculateTotalValue()
            {
                let sum_value = 0;
                Object.values(this.fields.btb_child).forEach((item) => {
                    if(item.amend_reason === 'Decrease')
                    {
                        sum_value -= item.amount ? parseFloat(item.amount) : 0;
                    }else{
                        if(item.amend_reason !== 'Cancel')
                        {
                            sum_value += item.amount ? parseFloat(item.amount) : 0;
                        }

                    }

                });
                this.fields.total_amend_amount = sum_value.toFixed(2);
            },
            calculateToalInsuranceCharge(){
                let total = 0;
                Object.values(this.fields.btb_child).forEach((item) => {
                    total += item.insurance_charge ? parseFloat(item.insurance_charge) : 0;
                });
                this.fields.total_ic = parseFloat(total).toFixed(2);
            },
            calculateToalLcCharge (){
                let total = 0;
                Object.values(this.fields.btb_child).forEach((item) => {
                    total += item.lc_charge ? parseFloat(item.lc_charge) : 0;
                });
                this.fields.total_lc_charge = parseFloat(total).toFixed(2);
            },
            updateData(){
                this.btnLoader = true;
                const contentType = {
                    headers: {
                    'Content-Type': 'multipart/form-data'
                    }
                };
                const formData = new FormData();

                // Append main fields
                for (const [key, value] of Object.entries(this.fields)) {
                    if (key !== 'btb_child') {
                        formData.append(key, value === null ? '' : value);
                    }
                }

                // Append btb_child array
                this.fields.btb_child.forEach((child, childIndex) => {
                    for (const [key, value] of Object.entries(child)) {
                        if (key !== 'insurance' && key !== 'pi_id') {
                            formData.append(`btb_child[${childIndex}][${key}]`, value === null ? '' : value);
                        }
                    }

                    // Append insurance details
                    child.insurance.forEach((insurance, insuranceIndex) => {
                        for (const [key, value] of Object.entries(insurance)) {
                            if (key === 'file' && value) {
                                formData.append(`btb_child[${childIndex}][insurance][${insuranceIndex}][file]`, value);
                            } else {
                                formData.append(`btb_child[${childIndex}][insurance][${insuranceIndex}][${key}]`, value === null ? '' : value);
                            }
                        }
                    });

                    // Append PI details
                    child.pi_id.forEach((pi, piIndex) => {
                        for (const [key, value] of Object.entries(pi)) {
                            formData.append(`btb_child[${childIndex}][pi_id][${piIndex}][${key}]`, value === null ? '' : value);
                        }
                    });
                });


                axios.post('btb/update',formData,contentType)
                .then(res => {
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    if(res.data.status === true)
                    {
                        this.$emit('update',res.data);
                    }else{
                        this.errors = res.data.errors;
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            },
            setAmendAmount(i)
            {
                this.fields.btb_child[i].amount = parseFloat(this.fields.btb_child[i].amend_value).toFixed(2);
                this.calculateTotalValue();
            },
            editRow(btb_child,index)
            {
                // console.log(btb_child);
                // if(btb_child.amend_no && btb_child.amend_date && btb_child.amend_value && btb_child.amend_reason && btb_child.amount)
                // {
                    this.errorsRow = {};
                    this.editRowData={};
                    this.editRowData = btb_child;
                    this.editRowData.index = index;
                    this.editRowDataModal = true;
                // }else{
                //     $.notify('Fill up amendmend information first!','error');
                // }

            },
            downloadFile(bill_id) {
                window.open('/billReceive/zipDownload/' + bill_id, '_blank');
            },
            updateRowData()
            {
                this.errorsRow = {
                    credit_report:'',
                    currency_id:'',
                    last_ship_date:'',
                    expiry_date:'',
                };
                if(!this.editRowData.credit_report)
                {
                    this.errorsRow.credit_report = "The field is required";
                }
                if(!this.editRowData.currency_id)
                {
                    this.errorsRow.currency_id = "The field is required";
                }
                if(!this.editRowData.last_ship_date)
                {
                    this.errorsRow.last_ship_date = "The field is required";
                }
                if(!this.editRowData.expiry_date)
                {
                    this.errorsRow.expiry_date = "The field is required";
                }
                if(this.editRowData.credit_report && this.editRowData.currency_id && this.editRowData.last_ship_date && this.editRowData.expiry_date)
                {
                    this.errorsRow = {};
                    const index = this.editRowData.index;
                    this.fields.btb_child[index].credit_report = this.editRowData.credit_report;
                    this.fields.btb_child[index].currency_id = this.editRowData.currency_id;
                    if(this.fields.lc_status === 'Foreign')
                    {
                        this.fields.btb_child[index].marine_cover_no = this.editRowData.marine_cover_no;
                        this.fields.btb_child[index].marine_cover_date = this.editRowData.marine_cover_date;
                    }
                    this.fields.btb_child[index].lca_no = this.editRowData.lca_no;
                    this.fields.btb_child[index].last_ship_date = this.editRowData.last_ship_date;
                    this.fields.btb_child[index].expiry_date = this.editRowData.expiry_date;
                    this.fields.btb_child[index].insurance = this.editRowData.insurance;
                    this.editRowDataModal = false;
                }else{
                    $.notify('Fill up the required field!','error');
                }

            },
        }

  }
  </script>

  <style scoped>
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
  }
  .report-header{display: none;}
  .wd100{width: 100px !important;}
  .form-control{
      height: 35px !important;
  }
  .form-group label{
      color:black !important;
  }

  .vs__search{
      height: 20px !important;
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
  #amendment_section td{
      vertical-align: middle !important;
  }
  #amendment_section th,#charge_section td{
      vertical-align: baseline !important;
  }
  .cancel_section{border: 1px solid #eee;}
  .cursor-pointer{
      cursor: pointer;
  }
  .font12{
      font-size: 12px !important;
  }
  .v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
  .v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
  .v-data-table > .v-data-table__wrapper > table > thead > tr > td{
      font-size: 12px !important;
  }
  .delete_title{
      width: 400px;
      margin: 0 auto;
      font-weight: bold;
  }
  .action-btn::after
  {
      display: none !important;
  }
  .card {
      z-index: 0;
      border: none;
      position: relative;
      display: flex;
      flex-direction: column;
      min-width: 0;
      word-wrap: break-word;
      background-color: #fff;
      background-clip: border-box;
      border-radius: 0.25rem;
  }
  .card-body {
      flex: 1 1 auto;
      min-height: 1px;
      padding-top: 20px !important;
      padding-bottom: 0px !important;
  }
  .bordered {
      border: 1px #ccc solid;
  }
  .floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
  }
  .form-group{
      margin-bottom: 0px !important;
  }
  .file-btn{
    border: 1px solid #d7dbda;
    width: 180px;
    margin: 1px;
    padding: 3px;
    border-radius: 7px;
  }
  </style>
