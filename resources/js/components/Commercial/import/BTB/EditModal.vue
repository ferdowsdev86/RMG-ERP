<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
              <div class="modal-content">
                  <div class="modal-header">
                      <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                          <i class="las la-chevron-left"></i>
                      </a>
                      <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                          Edit
                      </h5>
                      <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
                  <form id="sampleModal">
                      <div class="modal-body" style="padding: 10px 0 0 0;">
                          <div class="container-fluid pt-3">
                              <div class="row">
                                  <div class="col-md-12">
                                      <div class="card" style="z-index: 9 !important;">
                                          <div class="card-body bordered">
                                              <h5 class="floating-title">L/C Information</h5>
                                              <div class="row py-3">
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="hidden" id="file_id" class="form-control" v-model="fields.file_id" autocomplete="off" readonly />
                                                          <input type="text" id="file_no" class="form-control" v-model="fields.file_no" autocomplete="off" readonly />
                                                          <label for="file_no" >File No.</label>
                                                          <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.lc_status" :options="lcStatus" @input="setInsuranceCompanyInfo" label="value" :reduce="status=>status.key" placeholder="Select L/C Status">

                                                          </v-select>
                                                          <label for="file_no" >L/C Status</label>
                                                          <small v-if="errors.lc_status" class="text-danger">{{ errors.lc_status[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="text" id="bank" class="form-control" v-model="fields.bank" autocomplete="off" readonly />
                                                          <label for="bank">Bank</label>
                                                          <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="bank" class="form-control" v-model="fields.branch_name" autocomplete="off" readonly />
                                                          <label for="bank">Bank Branch</label>
                                                          <small v-if="errors.bank_branch_id" class="text-danger">{{ errors.bank_branch_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="hidden" id="item_id" class="form-control" v-model="fields.item_id" autocomplete="off" />
                                                          <input type="text" id="item" class="form-control" v-model="fields.item" autocomplete="off" readonly />
                                                          <label for="file_no" >Item</label>
                                                          <small v-if="errors.item" class="text-danger">{{ errors.item[0] }}</small>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="hidden" id="supplier_id" class="form-control" v-model="fields.mr_supplier_id" autocomplete="off" />
                                                          <input type="text" id="mr_supplier_id" class="form-control" v-model="fields.mr_supplier" autocomplete="off" readonly />
                                                          <label for="mr_supplier_id" >Supplier</label>
                                                          <small v-if="errors.mr_supplier_id" class="text-danger">{{ errors.mr_supplier_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="text" id="lc_number" class="form-control" v-model="fields.lc_number" autocomplete="off" />
                                                          <label for="lc_number" >L/C number</label>
                                                          <small v-if="errors.lc_number" class="text-danger">{{ errors.lc_number[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="date" id="lc_date" class="form-control" v-model="fields.lc_date" autocomplete="off" />
                                                          <label for="lc_date" >L/C Date</label>
                                                          <small v-if="errors.lc_date" class="text-danger">{{ errors.lc_date[0] }}</small>
                                                      </div>
                                                  </div>
                                                      <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.lc_currency" :options="lc_currencies" id="lc_currency">
                                                          </v-select>
                                                          <label for="file_no" >Payment By</label>
                                                          <small v-if="errors.lc_currency" class="text-danger">{{ errors.lc_currency[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <!-- <input type="text" id="lc_period" class="form-control" v-model="fields.lc_period" autocomplete="off" /> -->
                                                          <v-select v-model="fields.lc_period" :options="periods" id="lc_period">
                                                          </v-select>
                                                          <label for="lc_period" >Period</label>
                                                          <small v-if="errors.lc_period" class="text-danger">{{ errors.lc_period[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.from_date_id" :options="btb_from_dates" label="name" :reduce="from_date=>from_date.id">

                                                          </v-select>
                                                          <label for="from_date_id" >From The Date Of</label>
                                                          <small v-if="errors.from_date_id" class="text-danger">{{ errors.from_date_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <!-- <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="date" id="bl_date" class="form-control" v-model="fields.bl_date" autocomplete="off" />
                                                          <label for="bl_date" >B/L Date</label>
                                                          <small v-if="errors.bl_date" class="text-danger">{{ errors.bl_date[0] }}</small>
                                                      </div>
                                                  </div>
                                                      <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="date" id="airway_bl_date" class="form-control" v-model="fields.airway_bl_date" autocomplete="off" />
                                                          <label for="airway_bl_date" >Airway B/L Date</label>
                                                          <small v-if="errors.airway_bl_date" class="text-danger">{{ errors.airway_bl_date[0] }}</small>
                                                      </div>
                                                  </div> -->
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.interest_type" :options="lc_interest" label="value" :reduce="interest=>interest.key" id="interest_type">
                                                          </v-select>
                                                          <label for="interest_type" >Interest</label>
                                                          <small v-if="errors.interest_type" class="text-danger">{{ errors.interest_type[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <v-select v-model="fields.lc_type_id" :options="lc_types" label="lc_type_name" :reduce="lc_type=>lc_type.id">

                                                          </v-select>
                                                          <label for="lc_type_id" >L/C Type</label>
                                                          <small v-if="errors.lc_type_id" class="text-danger">{{ errors.lc_type_id[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-required has-float-label">
                                                          <input type="text" id="supplier_period" class="form-control" v-model="fields.supplier_period" autocomplete="off" />
                                                          <label for="supplier_period" >Supplier Period</label>
                                                          <small v-if="errors.supplier_period" class="text-danger">{{ errors.supplier_period[0] }}</small>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="bbk_reference_no" class="form-control" v-model="fields.bbk_reference_no" autocomplete="off" />
                                                          <label for="bbk_reference_no" >BBK Ref. No.</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 col-sm-12 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label pr-3">
                                                          <input type="text" id="remarks" class="form-control" v-model="fields.remarks" autocomplete="off" />
                                                          <label for="remarks" >Remarks</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="cancel_amount"  class="form-control text-right" v-model="fields.cancel_amount" autocomplete="off" />
                                                          <label for="cancel_amount" >Cancel Amount</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="date" id="cancel_date"  class="form-control" v-model="fields.cancel_date" autocomplete="off" />
                                                          <label for="cancel_date" >Cancel Date</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-2 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="date" id="close_date"  class="form-control" v-model="fields.close_date" autocomplete="off" />
                                                          <label for="close_date" >File Close Date</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-3 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <input type="text" id="insurance_company" class="form-control" v-model="fields.insurance_company" autocomplete="off" />
                                                          <label for="insurance_company" >Insurance Company</label>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-3 px-1 py-0 pb-3">
                                                      <div class="form-group has-float-label">
                                                          <textarea id="insurance_company_address" class="form-control" v-model="fields.insurance_company_address" autocomplete="off" style="height:80px !important;"></textarea>
                                                          <label for="insurance_company_address" >Insurance Company Address</label>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12">
                                      <div class="card">
                                          <div class="card-body bordered">
                                              <h5 class="floating-title">Amendmend Information</h5>
                                              <div class="row pt-3 pb-4 px-2" style="overflow-x:scroll;">
                                                  <table class="table table-sm table-bordered" id="amendment_section">
                                                      <thead class="bg-primary">
                                                          <tr>
                                                              <th class="text-center">Action</th>
                                                              <th class="text-center">Amendment No<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Amendment Date<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">TOT L/C Amount<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Increase/Decrease<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Amount<sup class="text-danger">*</sup></th>
                                                              <!-- <th class="text-center">Exchange Rate<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Credit Report<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Currency<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Marine Cover No.<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Marine Cover Date<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">LCA No.<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Last Ship. Date<sup class="text-danger">*</sup></th>
                                                              <th class="text-center">Expiry Date<sup class="text-danger">*</sup></th> -->
                                                          </tr>
                                                      </thead>
                                                      <tbody>
                                                          <tr  v-for="(btb_child,i) in fields.btb_child" :key="i">
                                                              <td>
                                                                  <button type="button" class="btn btn-xs btn-primary text-white mr-2"
                                                                      data-toggle="tooltip" data-placement="top" :title="`Add ${btb_child.amend_no} Amendmend Information`"
                                                                      @click="editRow(btb_child,i)"
                                                                      ><i
                                                                          class="ace-icon fa fa-pencil bigger-120"
                                                                      ></i
                                                                  ></button>
                                                                  <button type="button" v-if="i !== 0"  data-toggle="tooltip"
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
                                                              <td>
                                                                  <input type="text" v-model="btb_child.amend_value"  @input="setAmendAmount(i)"  class="form-control text-right"  :class="errors[`btb_child.${i}.amend_value`] ? 'is-invalid' : ''" />
                                                                  <!-- <small v-if="errors[`btb_child.${i}.amend_value`]" class="text-danger">{{ errors[`btb_child.${i}.amend_value`][0] }}</small> -->
                                                              </td>
                                                              <td>
                                                                  <v-select v-model="btb_child.amend_reason" @input="setAmendAmount(i)" :options="amend_reason" class="is-invalid">
                                                                      <small v-if="errors[`btb_child.${i}.amend_reason`]" class="text-danger">{{ errors[`btb_child.${i}.amend_reason`][0] }}</small>

                                                                  </v-select>
                                                              </td>
                                                              <td>
                                                                  <input type="text" v-model="btb_child.amount" @keyup="calculateTotalValue()" class="form-control text-right"  :class="errors[`btb_child.${i}.amount`] ? 'is-invalid' : ''" />
                                                                  <!-- <small v-if="errors[`btb_child.${i}.amount`]" class="text-danger">{{ errors[`btb_child.${i}.amount`][0] }}</small> -->
                                                              </td>
                                                              <!-- <td>
                                                                  <input type="text" v-model="btb_child.exchange_rate" class="form-control wd100 text-right"  :class="errors[`btb_child.${i}.exchange_rate`] ? 'is-invalid' : ''" />
                                                              </td>
                                                              <td>
                                                                  <v-select v-model="btb_child.credit_report" :options="credit_report" class="wd100">

                                                                  </v-select>
                                                                  <small v-if="errors[`btb_child.${i}.credit_report`]" class="text-danger">{{ errors[`btb_child.${i}.credit_report`][0] }}</small>
                                                              </td>
                                                              <td>
                                                                  <v-select v-model="btb_child.currency_id" :options="amend_currencies"  label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency" class="wd100">

                                                                  </v-select>
                                                                  <small v-if="errors[`btb_child.${i}.currency_id`]" class="text-danger">{{ errors[`btb_child.${i}.currency_id`][0] }}</small>
                                                              </td>
                                                              <td>
                                                                  <input type="text" v-model="btb_child.marine_cover_no" class="form-control" style="width: 115px;"  :class="errors[`btb_child.${i}.marine_cover_no`] ? 'is-invalid' : ''" />
                                                              </td>
                                                              <td>
                                                                  <input type="date" v-model="btb_child.marine_cover_date" class="form-control"  :class="errors[`btb_child.${i}.marine_cover_date`] ? 'is-invalid' : ''" />
                                                                  </td>
                                                              <td>
                                                                  <input type="text" v-model="btb_child.lca_no" class="form-control wd100"  :class="errors[`btb_child.${i}.lca_no`] ? 'is-invalid' : ''" />
                                                                  </td>
                                                              <td>
                                                                  <input type="date" v-model="btb_child.last_ship_date" class="form-control" style="width:110px"  :class="errors[`btb_child.${i}.last_ship_date`] ? 'is-invalid' : ''" />
                                                              </td>
                                                              <td>
                                                                  <input type="date" v-model="btb_child.expiry_date" class="form-control"  :class="errors[`btb_child.${i}.expiry_date`] ? 'is-invalid' : ''" />
                                                              </td> -->
                                                          </tr>
                                                          <tr>
                                                              <td>
                                                                  <button type="button"
                                                                  class="btn btn-xs btn-success"
                                                                  @click="addMoreChild"
                                                                  data-toggle="tooltip"
                                                                  data-placement="top"
                                                                  title="Add More"
                                                                  data-original-title="Add More"
                                                                  >
                                                                  <i class="ace-icon fa fa-plus"></i>
                                                                  </button>
                                                              </td>
                                                              <td colspan="4"></td>
                                                              <td><input type="text" v-model="fields.total_amend_amount" class="form-control text-right" readonly /></td>
                                                              <!-- <td colspan="8"></td> -->
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12" style="margin-bottom:100px;">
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
                          <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="updateData()"><i class="las la-check"></i> Update</button>
                      </div>
                  </form>
              </div>
          </div>

          <div id="splTrack-modal" v-if="editRowDataModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
              <div role="document" class="modal-dialog modal-lg" style="width: 800px;
                  margin: 50px auto;
                  left: 0;">
                  <div class="modal-content" style="height: auto !important;">
                      <div class="modal-header">
                          <h4 class="modal-title text-primary">Enter {{ editRowData.amend_no }} Amendmend Information</h4>
                      </div>
                      <form id="sampleModal">
                          <div class="modal-body" style="padding: 0px 15px;">
                              <div class="container">
                                  <div class="row pt-3">
                                       <table class="table table-sm table-bordered" id="amendment_section">
                                              <thead class="bg-primary">
                                                  <tr>
                                                      <th class="text-center">Amendment No</th>
                                                      <th class="text-center">Amendment Date</th>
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
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-float-label">
                                              <input type="text" id="exchange_rate" class="form-control text-right" v-model="editRowData.exchange_rate" autocomplete="off" />
                                              <label for="exchange_rate">Exchange Rate</label>
                                          </div>
                                      </div>
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <v-select v-model="editRowData.credit_report" :options="credit_report" ></v-select>
                                              <label for="credit_report">Credit Report</label>
                                          </div>
                                          <small v-if="errorsRow.credit_report" class="text-danger">{{ errorsRow.credit_report }}</small>
                                      </div>
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <v-select id="currency_id" v-model="editRowData.currency_id" :options="amend_currencies" label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency"></v-select>
                                              <label for="currency_id">Currency</label>
                                          </div>
                                          <small v-if="errorsRow.currency_id" class="text-danger">{{ errorsRow.currency_id }}</small>
                                      </div>
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3" v-if="fields.lc_status === 'Foreign'">
                                          <div class="form-group has-float-label">
                                              <input type="text" id="marine_cover_no" class="form-control" v-model="editRowData.marine_cover_no" autocomplete="off"  />
                                              <label for="marine_cover_no">Marine Cover No.</label>
                                          </div>
                                      </div>
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3" v-if="fields.lc_status === 'Foreign'">
                                          <div class="form-group has-float-label">
                                              <input type="date" id="marine_cover_date" class="form-control" v-model="editRowData.marine_cover_date" autocomplete="off"  />
                                              <label for="marine_cover_date">Marine Cover Date</label>
                                          </div>
                                      </div>
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-float-label">
                                              <input type="text" id="lca_no" class="form-control" v-model="editRowData.lca_no" autocomplete="off" />
                                              <label for="lca_no">LCA No.</label>
                                          </div>
                                      </div>
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <input type="date" id="last_ship_date" class="form-control" v-model="editRowData.last_ship_date" autocomplete="off" />
                                              <label for="last_ship_date">Last Shipment Date</label>
                                          </div>
                                          <small v-if="errorsRow.last_ship_date" class="text-danger">{{ errorsRow.last_ship_date }}</small>
                                      </div>
                                      <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                          <div class="form-group has-required has-float-label">
                                              <input type="date" id="expiry_date" class="form-control" v-model="editRowData.expiry_date" autocomplete="off" />
                                              <label for="expiry_date">Expiry Date</label>
                                          </div>
                                          <small v-if="errorsRow.expiry_date" class="text-danger">{{ errorsRow.expiry_date }}</small>
                                      </div>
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
      </div>
  </template>

  <script>
  export default {
      name:"EditModal",
      props:['item','amend_currencies','btb_from_dates','lc_types','index'],
      data(){
          return {
              editRowDataModal:false,
              fields:{
                  id:"",
                  file_id:"",
                  file_no:"",
                  lc_status:"Foreign",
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
                  lc_currency:'USD',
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
                  insurance_company:"",
                  insurance_company_address:"",
                  btb_child:[{
                      id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                      amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                      marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""
                      }],
                  total_amend_amount:"",
                  lc_open_charge:"",
                  stamp_charge:"",
                  credit_report_charge:"",
                  vat_on_credit_report_charge:"",
                  lc_clause_charge:"",
                  dc_amendment_charge:"",
                  minimum_charge:""
              },
              lc_currencies:['USD','BDT'],
              lc_interest:[{'key':1,'value':'With Interest'},{'key':2,'value':'Without Interest'}],
              lcStatus:[{'key':'Local','value':'Local'},{'key':'Foreign','value':'Foreign'}],
              amend_reason:['New','Increase','Decrease','Others'],
              credit_report:['Yes','No'],
              periods:['30','90','120','180','360'],
              errors:{},
              editRowData:{},
              errorsRow:{}
          }
      },
      created(){
          this.fields.id= this.item.id;
          this.fields.file_id= this.item.file_id;
          this.fields.file_no= this.item.file.file_no;
          this.fields.lc_status= this.item.lc_status;
          this.fields.bank= this.item.bank.bank_name;
          this.fields.bank_id= this.item.bank_id;
          this.fields.branch_name= this.item.bank_branch ? this.item.bank_branch.branch_name : '';
          this.fields.bank_branch_id= this.item.bank_branch_id;
          this.fields.lc_number= this.item.lc_number;
          this.fields.lc_date= this.item.lc_date;
          this.fields.item_id = this.item.item_id;
          this.fields.item= this.item.item;
          this.fields.mr_supplier_id= this.item.mr_supplier_id;
          this.fields.mr_supplier= this.item.supplier.sup_name;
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
          this.fields.lc_open_charge= this.item.lc_open_charge;
          this.fields.stamp_charge= this.item.stamp_charge;
          this.fields.credit_report_charge= this.item.credit_report_charge;
          this.fields.vat_on_credit_report_charge= this.item.vat_on_credit_report_charge;
          this.fields.lc_clause_charge= this.item.lc_clause_charge;
          this.fields.dc_amendment_charge= this.item.dc_amendment_charge;
          this.fields.minimum_charge = this.item.minimum_charge;
          this.fields.insurance_company=this.item.insurance_company;
          this.fields.insurance_company_address=this.item.insurance_company_address;
          this.setInsuranceCompanyInfo();
      },
      methods:{
          setInsuranceCompanyInfo()
          {
              if(this.fields.lc_status === "Foreign")
              {
                  this.fields.insurance_company = "SONAR BANGLA INSURANCE LIMITED";
                  this.fields.insurance_company_address = "Paramount Heights (14th Floor), 65/2/1, Box Culvert Road, Purana Paltan, Dhaka-1000";
              }else{
                  this.fields.insurance_company = "";
                  this.fields.insurance_company_address = "";
              }
          },
          addMoreChild()
          {

              this.fields.btb_child.push({id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                      amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                      marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""});
              const amend_index = this.fields.btb_child.length - 1;
              const params = {
                  file_id:this.fields.file_id,
                  mr_supplier_id:this.fields.mr_supplier_id,
                  item_id:this.fields.item_id,
              }
              axios.post('btb/file-and-supplier-wise-pi-data',params)
              .then(res => {
                  if(res.data.total_pi_value)
                  {
                      this.fields.btb_child[amend_index].pi_id = res.data.pi_id;
                      this.fields.btb_child[amend_index].amend_no = amend_index;
                      this.fields.btb_child[amend_index].amend_date = res.data.current_date;
                      this.fields.btb_child[amend_index].amend_value = res.data.total_pi_value;
                      this.fields.btb_child[amend_index].amount = res.data.total_pi_value;
                      this.fields.btb_child[amend_index].credit_report = 'No';
                      this.fields.btb_child[amend_index].last_ship_date = res.data.last_shipment_date;
                      // this.fields.btb_child[amend_index].expiry_date = res.data.expiry_date;
                      this.fields.btb_child[amend_index].amend_reason = 'Increase';
                      this.calculateTotalValue();
                  }else{
                      // $.notify('No PI Data Found','error');
                      // this.fields.btb_child.splice(amend_index, 1);
                      this.fields.btb_child[amend_index].amend_no = amend_index;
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
              if (this.fields.btb_child.length !== 1) {
                  this.fields.btb_child.splice(index, 1);
                  this.calculateTotalValue();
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
                      sum_value += item.amount ? parseFloat(item.amount) : 0;
                  }

              });
              this.fields.total_amend_amount = parseFloat(sum_value).toFixed(2);
          },

          updateData(){
              axios.post('btb/update',this.fields)
              .then(res => {
                  if(res.data.status === true)
                  {

                      $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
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
              if(btb_child.amend_no && btb_child.amend_date && btb_child.amend_value && btb_child.amend_reason && btb_child.amount)
              {
                  this.errorsRow = {};
                  this.editRowData={};
                  this.editRowData = btb_child;
                  this.editRowData.index = index;
                  this.editRowDataModal = true;
              }else{
                   $.notify('Fill up amendmend information first!','error');
              }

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
  </style>
