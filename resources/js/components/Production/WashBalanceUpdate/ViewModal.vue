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
                          <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">Wash Balance {{ item.code }} Details</h5>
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
                                            <td><b>Wash Unit</b></td>
                                            <td><b>:</b> {{ item.wash_unit_id ? $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_name : null }}</td>
                                            <td><b>Factory</b></td>
                                            <td><b>:</b> {{ item.factory_unit_id ? $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.factory_unit_id)).hr_unit_name : null }}</td>
                                            <td><b>Date</b></td>
                                            <td><b>:</b> {{ $parent.dateFormat(item.date) }}</td>
                                        </tr>
                                    </tbody>
                                 </table>
                                 <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr class="sticky-head">
                                            <th class="text-center" style="font-size:10px;">SL</th>
                                            <th class="text-center" style="font-size:10px;">Unit</th>
                                            <th class="text-center" style="font-size:10px;">Buyer</th>
                                            <th class="text-center" style="font-size:10px;">Style</th>
                                            <th class="text-center" style="font-size:10px;">PO No.</th>
                                            <th class="text-center" style="font-size:10px;">Country</th>
                                            <th class="text-center" style="font-size:10px;">Color</th>
                                            <th class="text-center" style="font-size:10px;">Shipment Date</th>
                                            <th class="text-center" style="font-size:10px;">Order Qty</th>
                                            <th class="text-center" style="font-size:10px;">Current Rcvd Qty</th>
                                            <th class="text-center" style="font-size:10px;width:100px;">Adjusted Rcvd Qty</th>
                                            <th class="text-center" style="font-size:10px;">Total Rcvd Qty</th>
                                            <th class="text-center" style="font-size:10px;">Current Del. Qty</th>
                                            <th class="text-center" style="font-size:10px;width:100px;">Adjusted Del. Qty</th>
                                            <th class="text-center" style="font-size:10px;">Total Del. Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="item.po_list.length > 0">
                                                    <tr v-for="(data,i) in item.po_list" :key="i">
                                                        <td class="text-center" style="font-size:10px;">{{ i+1 }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.unit }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.buyer }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.stl_no }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.po_no }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.cnt_name }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.clr_name }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;white-space: nowrap;"> {{ $parent.dateFormat(data.po_ex_fty) }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.po_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;"> {{ data.current_rcvd_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{data.rcvd_qty}}</td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            {{ parseInt(data.current_rcvd_qty||0) + parseInt(data.rcvd_qty||0) }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;"> {{ data.current_send_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{data.send_qty}}</td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            {{ parseInt(data.current_send_qty||0) + parseInt(data.send_qty||0) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr class="sticky-footer">
                                                    <td class="text-center" style="font-size:10px;"><button type="button"
                                                            class="btn btn-warning btn-sm" @click="poModalShow"><i
                                                                class="fa fa-th-list"></i></button></td>
                                                    <td colspan="8" class="text-right"><b>Total</b></td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(item.po_list.reduce((total,{current_rcvd_qty}) => parseInt(total) + parseInt(current_rcvd_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(item.po_list.reduce((total,{rcvd_qty}) => parseInt(total) + parseInt(rcvd_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(parseInt(item.po_list.reduce((total,{current_rcvd_qty}) => parseInt(total) + parseInt(current_rcvd_qty||0),0))+parseInt(item.po_list.reduce((total,{rcvd_qty}) => parseInt(total) + parseInt(rcvd_qty||0),0))) }}</b>
                                                    </td>

                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(item.po_list.reduce((total,{current_send_qty}) => parseInt(total) + parseInt(current_send_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(item.po_list.reduce((total,{send_qty}) => parseInt(total) + parseInt(send_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(parseInt(item.po_list.reduce((total,{current_send_qty}) => parseInt(total) + parseInt(current_send_qty||0),0))+parseInt(item.po_list.reduce((total,{send_qty}) => parseInt(total) + parseInt(send_qty||0),0))) }}</b>
                                                    </td>
                                                </tr>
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
      name:'WashBalanceViewModal',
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
