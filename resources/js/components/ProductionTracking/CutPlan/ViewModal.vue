<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.code }} - Cut Plan</h5>
                              </div>
                              <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">

                                   <button
                                      type="button"
                                      class="btn btn-sm btn-primary hidden-print"
                                      @click="printReport()"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Print Report"
                                      style="font-size: 14px;margin-left: 10px;margin-right: 10px;"
                                  >
                                      <i class="las la-print"></i>
                                  </button>

                              </div>
                          </div>

                      </div>
                      <div class="modal-body">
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
                                <div class="col-md-12">
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <td><b>Buyer</b></td>
                                                <td><b>:</b> {{ item.b_name }}</td>
                                                <td><b>Style</b></td>
                                                <td><b>:</b> {{ item.stl_no }}</td>
                                                <td><b>Order</b></td>
                                                <td><b>:</b> {{ item.order_code }}</td>
                                                <td><b>Description</b></td>
                                                <td><b>:</b> {{ item.stl_description }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>G. Qty</b></td>
                                                <td><b>:</b> {{ item.order_qty }}</td>
                                                <td><b>Color</b></td>
                                                <td><b>:</b> {{ item.clr_name }}</td>
                                                <td><b>Color Qty</b></td>
                                                <td><b>:</b> {{ item.clr_qty }}</td>
                                                <td><b>Season</b></td>
                                                <td><b>:</b> {{ item.se_name }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="6"></td>
                                                <td><b>Excess Cut %</b></td>
                                                <td><b>:</b> {{ item.excess_cut_prctg }}%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 table-responsive" v-if="Object.values(item.sizes).length > 0">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr v-if="Object.values(item.inseams).length > 0">
                                                <th colspan="2" class="text-right"><b>Inseam</b></th>
                                                <th v-for="(inseam,i) in item.inseams" :key="i" :colspan="inseam.colspan" class="text-center">{{ inseam.group_no }}</th>
                                                <th class="text-center" colspan="3"><b>ALL</b></th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="text-right"><b>Size</b></th>
                                                <th v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_no }}</th>
                                                <th class="text-center"><b>Total</b></th>
                                                <th style="white-space: nowrap;" class="text-center"><b>Delivery Date</b></th>
                                                <th class="text-center"><b>Country</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(item.po_sizes).length > 0">
                                                <tr v-for="(item,i) in Object.values(item.po_sizes)" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td>{{ item.po_no }}</td>
                                                    <td v-for="(size,j) in item.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                                    <td class="text-center">{{ item.total_qty }}</td>
                                                    <td class="text-center">{{ item.delivery_dt }}</td>
                                                    <td class="text-center">{{ item.country }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right"><b>Total Order Qty</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_order_qty }}</td>
                                                    <td class="text-center">{{ item.total_order_size_qty }}</td>
                                                    <td colspan="2" rowspan="3"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right"><b>Total Excess Cut Qty</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_exc_cut_qty }}</td>
                                                    <td class="text-center">{{ item.total_exc_cut_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right"><b>Total Planned Cut Qty</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_plan_cut_qty }}</td>
                                                    <td class="text-center">{{ item.total_plan_cut_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td style="white-space: nowrap;" class="text-center"><b>Marker ID</b></td>
                                                    <td class="text-center"><b>Cut No</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i"></td>
                                                    <td class="text-center"><b>Pcs</b></td>
                                                    <td class="text-center"><b>No of Plies</b></td>
                                                    <td class="text-center"><b>Qty</b></td>
                                                </tr>
                                                <tr v-for="(item,i) in item.markers" :key="i+'_mark'">

                                                    <td class="text-center">{{ item.marker_no }}</td>
                                                    <td class="text-center">{{ item.cut_no }}</td>
                                                    <td v-for="(size,j) in item.sizes" :key="i+'mark_'+j" class="text-center" :style="parseInt(size.cut_qty) > 0 ? 'background:#cde4cd;' : ''">
                                                        {{ size.cut_qty }}
                                                        <!-- <input type="number" style="width:40px;" v-model="size.cut_qty" min="0" :id="`marker_cut_qty_${i+'_'+j}`" class="text-center form-control" /> -->
                                                    </td>
                                                    <td class="text-center">{{ item.total_cut_qty }}</td>
                                                    <td class="text-center">{{item.total_plies}}</td>
                                                    <td class="text-center">{{ item.total_item_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Total</b></td>
                                                    <td class="text-center" :colspan="Object.values(item.sizes).length" :key="i"></td>
                                                    <td class="text-center">{{ item.total_marker_cut_qty }}</td>
                                                    <td class="text-center">{{ item.total_marker_plies }}</td>
                                                    <td class="text-center">{{ item.total_marker_item_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Balance</b></td>
                                                    <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i" :style="parseInt(size.size_balance_qty) > 0 ? 'background:#ffd68b;' : ''">{{ size.size_balance_qty }}</td>
                                                    <td class="text-center">{{ item.total_marker_balance_qty }}</td>
                                                    <td colspan="2" rowspan="3"></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Actual Cut Qty</b></td>
                                                    <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">{{ size.size_actual_cut_qty }}</td>
                                                    <td class="text-center">{{ item.total_marker_actual_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Cutting (%)</b></td>
                                                    <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">{{ size.size_cut_prctg }}%</td>
                                                    <td class="text-center">{{ this.item.total_plan_cut_prctg }}%</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                      </div>
                  </div>
              </div>
          </div>
  </template>

  <script>
  import moment from 'moment';
  export default {
      name:"CutPlanReport",
      props:['item'],
      data(){
            return {
                loading:false,
            }
      },
      created(){
        this.viewData();
      },
      methods: {
            printReport(){
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/print/production/bundle_slip.css",
                    ],
                });
                print.render(document.getElementById("printArea"));
            },
            async viewData()
            {
                this.loading = true;
                await axios.get(`/production/cut-plan/${this.item.id}`)
                    .then(res => {
                        this.item.inseams = res.data.inseams;
                        this.item.sizes = res.data.sizes;
                        this.item.po_sizes = res.data.po_sizes;
                        this.item.markers = res.data.markers;
                        this.loading = false;
                    })
                    .catch(err => console.log(err));
            },
      },


  }
  </script>

<style scoped>
    .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
    }

</style>
