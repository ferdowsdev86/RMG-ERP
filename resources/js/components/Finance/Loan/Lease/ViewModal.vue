<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
          class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
          <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
              <div class="modal-content">
                  <div class="modal-header bg-primary text-white text-left">
                      <div class="col-md-5 d-flex">
                          <a class="view prev_btn-job text-white" @click="hideModal" title="Hide Modal">
                              <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                          </a>
                          <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">Lease {{ item.reference_code }} Details</h5>
                      </div>
                  </div>
                  <div class="modal-body" style="padding: 0px 15px;">
                      <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                          <template v-if="loader">
                              <div class="row">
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
                          </template>
                          <template v-else>
                              <div class="row">
                                 <table class="table table-borderless table-sm" style="width: 100%;">
                                    <tbody>
                                        <tr>
                                            <td colspan="8" style="text-align: center;"><h3><b>{{ $parent.attributes.units[item.unit_id].hr_unit_name }}</b></h3></td>
                                        </tr>
                                        <tr>
                                            <td><b>ERP Code</b></td>
                                            <td><b>:</b> {{ item.code }}</td>
                                            <td><b>Reference Code</b></td>
                                            <td><b>:</b> {{ item.reference_code }}</td>
                                            <td><b>Asset Account</b></td>
                                            <td><b>:</b> {{ $parent.attributes.assets[item.da_id].name }}</td>
                                            <td><b>Lease Account</b></td>
                                            <td><b>:</b> {{ $parent.attributes.banks[item.cb_id].bank }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Draw Date</b></td>
                                            <td><b>:</b> {{ $parent.dateFormat(item.opening_date) }}</td>
                                            <td><b>Maturity Date</b></td>
                                            <td><b>:</b> {{ $parent.dateFormat(item.maturity_date) }}</td>
                                            <td><b>Lease Amount</b></td>
                                            <td><b>:</b> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.amount) }}</td>
                                            <td><b>Interest Rate</b></td>
                                            <td><b>:</b> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.interest_rate) }}%</td>
                                        </tr>
                                        <tr>
                                            <td><b>Total Years</b></td>
                                            <td><b>:</b> {{ parseInt(item.total_years) > 1 ? (parseInt(item.total_years)+' Years') : (parseInt(item.total_years * 10)+' Months')}}</td>
                                            <td><b>Total Installment</b></td>
                                            <td><b>:</b> {{ item.total_installment }}</td>
                                            <td><b>Tenor Days</b></td>
                                            <td><b>:</b> {{ new Intl.NumberFormat('en-IN').format(item.tenor_days) }}</td>
                                            <td><b>Remarks</b></td>
                                            <td><b>:</b> {{ item.remarks }}</td>
                                        </tr>
                                    </tbody>
                                 </table>
                                 <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">SL</th>
                                            <th style="text-align: center;">Payment Date</th>
                                            <th style="text-align: center;">Opening Amount</th>
                                            <th style="text-align: center;">Installment Amount</th>
                                            <th style="text-align: center;">Principle</th>
                                            <th style="text-align: center;">Interest</th>
                                            <th style="text-align: center;">Closing Amount</th>
                                            <th style="text-align: center;">Payment Type</th>
                                            <th style="text-align: center;">Payment Bank</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="item.installments.length > 0">
                                            <tr v-for="(data,i) in item.installments" :key="i" :style="data.status == 1 ? 'background:#dcf7dc;' : ''">
                                                <td style="text-align: center;">{{ data.serial }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ $parent.dateFormat(data.end_date) }}</td>
                                                <td  style="text-align: right;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.opening_amount) }} </td>
                                                <td  style="text-align: right;"> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.installment_amount) }} </td>
                                                <td  style="text-align: right;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.principle_amount) }} </td>
                                                <td  style="text-align: right;"> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.interest_amount) }}</td>
                                                <td  style="text-align: right;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.closing_amount) }} </td>
                                                <td style="text-align: center;">{{ data.payment_type ? payment_types[parseInt(data.payment_type)] : '' }}</td>
                                                <td style="text-align: center;">{{ data.payee_bank_id ? $parent.attributes.banks[data.payee_bank_id].bank : '' }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3"  style="text-align: right;"><b>Total</b></td>
                                                <td  style="text-align: right;"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.total_installment_amount) }}</b></td>
                                                <td  style="text-align: right;"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(Math.round(item.installments.reduce((total,payment) => parseFloat(total) + parseFloat(payment.principle_amount),0))) }}</b></td>
                                                <td  style="text-align: right;"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.interest_amount) }}</b></td>
                                                <td colspan="3"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                              </div>
                          </template>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                          @click="hideModal"><i class="las la-times"></i> Close</button>
                  </div>
              </div>
          </div>
      </div>
  </template>

  <script>
  export default {
      name:'ViewModal',
      data() {
          return {
              loader:true,
              payment_types:{1:'Cheque',2:'Bank Transfer'}
          }
      },
      props:['item'],
      mounted() {
        this.loader = false;
      },
      methods: {
          hideModal()
          {
              this.$emit('hideModal');
          }
      },
  }
  </script>

  <style scoped>
  table th{
      text-transform: capitalize;
      white-space: nowrap;
      text-align: center;
  }
  table td{
      white-space: nowrap;
  }
  </style>
