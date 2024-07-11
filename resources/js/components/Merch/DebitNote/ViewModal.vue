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
                          <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">Debit Note {{ item.debit_note_no }} Details</h5>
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
                                            <td colspan="8" style="text-align: center;">
                                                <h3>{{ item.unit_id ? $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.unit_id)).hr_unit_name : null }}</h3>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b>Debit Note No.</b></td>
                                            <td><b>:</b> {{ item.debit_note_no }}</td>
                                            <td><b>Buyer</b></td>
                                            <td><b>:</b> {{ item.buyer_id ? Object.values($parent.attributes.buyers).find(b => parseInt(b.b_id) === parseInt(item.buyer_id)).b_name : 'N/A' }}</td>
                                            <td><b>Date</b></td>
                                            <td><b>:</b> {{ $parent.dateFormat(item.debit_note_date) }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Bank</b></td>
                                            <td><b>:</b>{{ item.lien_bank_id ? Object.values($parent.attributes.banks).find(b => parseInt(b.id) === parseInt(item.lien_bank_id)).bank_name : 'N/A' }}</td>
                                            <td><b>Bank Branch</b></td>
                                            <td><b>:</b> {{ item.lien_bank_branch_id ? Object.values($parent.attributes.bank_branches).find(b => parseInt(b.id) === parseInt(item.lien_bank_branch_id)).branch_name : 'N/A' }}</td>
                                            <td><b>Payment Receive Date</b></td>
                                            <td><b>:</b> {{ $parent.dateFormat(item.payment_rcv_date) }}</td>
                                        </tr>
                                    </tbody>
                                 </table>
                                 <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th class="text-center">Sample Shipment No.</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Value ($)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="item.ss_list.length > 0">
                                            <tr v-for="(data,i) in item.ss_list" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ data.ss_no }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ $parent.dateFormat(data.sample_date) }}</td>
                                                <td class="text-center">{{ data.total_qty }} </td>
                                                <td class="text-right">{{ numberFormat(data.total_value,2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3"  style="text-align: right;"><b>Total</b></td>
                                                <td  style="text-align: center;"><b>{{ numberFormat(item.total_qty,0) }}</b></td>
                                                <!-- <td  style="text-align: center;"><b>{{ numberFormat(item.total_fob,4) }}</b></td> -->
                                                <td  style="text-align: right;"><b>{{ numberFormat(item.total_value,2) }}</b></td>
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
      name:'SubContractViewModal',
      data() {
          return {
              loader:true,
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
          },
          numberFormat(value,decimal)
          {
             return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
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
