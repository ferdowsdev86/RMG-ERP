<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.code }} - Cut Plan</h5>
                              </div>
                              <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">

                                   <button
                                      type="button"
                                      class="btn btn-sm btn-warning hidden-print"
                                      @click="printReport()"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Print Report"
                                      style="font-size: 14px;margin-left: 10px;margin-right: 10px;"
                                  >
                                      <i class="las la-print"></i>
                                  </button>
                                   <a
                                      :href="`/production/cut-plan/${item.id}?excel=download`"
                                      class="btn btn-sm btn-success hidden-print"
                                      target="_blank"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Excel Report"
                                      style="font-size: 14px;margin-left: 10px;margin-right: 10px;"
                                  >
                                  <i class="las la-file-excel"></i>
                                  </a>
                                  <a
                                      :href="`/production/cut-plan/${item.id}?excel=download&category=size`"
                                      class="btn btn-sm btn-success hidden-print"
                                      target="_blank"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Excel Report for only size"
                                      style="font-size: 14px;margin-left: 10px;margin-right: 10px;"
                                  >
                                  <i class="las la-table"></i>
                                  </a>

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
                            <div class="row" id="printArea" v-else>
                                <div class="col-md-12 py-0 mb-10">
                                    <table class="table table-borderless table-sm" style="width:100%;">
                                        <tr><td style="font-size:16px;font-weight:bold;text-align:center;">{{ item.hr_unit_name }}</td></tr>
                                        <tr><td style="font-size:13px;font-weight:bold;text-decoration:underline;text-align:center;">CUT PLAN</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-12 heading-table py-0">
                                    <table class="table table-bordered table-sm" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td><b>Buyer</b></td>
                                                <td><b>:</b> {{ item.b_name }}</td>
                                                <td><b>Style</b></td>
                                                <td><b>:</b> {{ (item.gsl_style && item.gsl_style != null)?item.gsl_style:item.stl_no }}</td>
                                                <td><b>Order</b></td>
                                                <td><b>:</b> {{ item.order_code }}</td>
                                                <td><b>Description</b></td>
                                                <td><b>:</b> {{ item.stl_description }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>G. Qty</b></td>
                                                <td><b>:</b> {{ item.order_qty }}</td>
                                                <td><b>Color</b></td>
                                                <td><b>:</b> {{ item.clr_code_name | item.clr_name }}</td>
                                                <td><b>Color Qty</b></td>
                                                <td><b>:</b> {{ item.clr_qty }}</td>
                                                <td><b>Season</b></td>
                                                <td><b>:</b> {{ item.se_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Fabric Supplier</b></td>
                                                <td colspan="5"><b>:</b> {{ item.sup_name }}</td>
                                                <td><b>Excess Cut %</b></td>
                                                <td><b>:</b> {{ item.excess_cut_prctg }}%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 table-responsive" v-if="Object.values(item.sizes).length > 0">
                                    <table class="table table-bordered table-sm" style="width:100%;">
                                        <thead>
                                            <tr v-if="typeof item.size_category !== 'undefined' && Object.values(item.size_category).length > 1">
                                                <th colspan="2" class="text-right sticky-head">&nbsp;</th>
                                                <th class="text-center sticky-head" :colspan="cols" v-for="(cols,k) in item.size_colspan" :style="k=== 'REG'?'background:#fffbe6; border:1px solid #d7cc88':'background:#e6e8ff; border: 1px solid #a8ade3'">{{ k }}</th>
                                                <th colspan="3" class="text-right sticky-head">&nbsp;</th>
                                            </tr>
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
                                                <tr v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td>
                                                        {{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}
                                                        <span v-if="pitem.ref_po_no != null" class="text-red nowrap">
                                                            <br>
                                                            Split-{{ pitem.po_no }}
                                                        </span>
                                                    </td>
                                                    <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                                    <td class="text-center">{{ pitem.ref_po_qty > 0?pitem.ref_po_qty:pitem.total_qty }}</td>
                                                    <td class="text-center">{{ pitem.delivery_dt }}</td>
                                                    <td class="text-center">{{ pitem.country }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="po_expand = !po_expand" :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Total Order Qty</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ececec;font-weight:bold;">{{ size.size_order_qty }}</td>
                                                    <td class="text-center" style="background:#ececec;font-weight:bold;">{{ item.total_order_size_qty }}</td>
                                                    <td colspan="2" :rowspan="po_expand ? (3+Object.values(item.po_sizes).length) : 3" style="vertical-align:bottom;font-weight:bold;">{{ item.total_plan_cut_prctg }}%</td>
                                                </tr>
                                                <template v-if="po_expand">
                                                    <tr  v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i+'_extra'">
                                                        <td class="text-center" style="background:#ffd68b;">{{ i+1 }}</td>
                                                        <td  style="background:#ffd68b;">
                                                            {{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}
                                                        </td>
                                                        <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" style="background:#ffebc7;">
                                                        {{size.size_extra_qty}}
                                                        </td>
                                                        <td class="text-center" style="background:#ffd68b;font-weight:bold;">{{ pitem.total_extra_qty }}</td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="2" class="text-right" style="background:#dcf3dc;"><b>Total Excess Cut Qty</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ size.size_exc_cut_qty }}</td>
                                                    <td class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ item.total_exc_cut_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right" style="background:#ffd68b;"><b>Total Planned Cut Qty</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ffd68b;color:darkred;font-weight:bold;">{{ size.size_plan_cut_qty }}</td>
                                                    <td class="text-center" style="background:#ffd68b;font-weight:bold;color:darkred;">{{ item.total_plan_cut_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td style="white-space: nowrap;" class="text-center"><b>Marker ID</b></td>
                                                    <td class="text-center"><b>Cut No</b></td>
                                                    <td v-for="(size,i) in item.sizes" :key="i"></td>
                                                    <td class="text-center"><b>Pcs</b></td>
                                                    <td class="text-center"><b>No of Plies</b></td>
                                                    <td class="text-center"><b>Qty</b></td>
                                                    <td class="text-center"><b>Marker C/W(")</b></td>
                                                    <td class="text-center"><b>Yds</b></td>
                                                    <td class="text-center"><b>Inch</b></td>
                                                    <td class="text-center"><b>Net Yds</b></td>
                                                    <td class="text-center"><b>Net Yds + 2%</b></td>
                                                    <td class="text-center"><b>M/ Eff</b></td>
                                                    <td class="text-center"><b>Pattern</b></td>
                                                    <td class="text-center"><b>SG#</b></td>
                                                    <td class="text-center"><b>Cut Date</b></td>
                                                    <td class="text-center"><b>Shade</b></td>
                                                    <td class="text-center"><b>Remarks</b></td>
                                                </tr>
                                                <tr v-for="(item,i) in item.markers" :key="i+'_mark'">

                                                    <td class="text-center">{{ item.marker_no }}</td>
                                                    <td class="text-center">{{ item.cut_no }}</td>
                                                    <td v-for="(size,j) in item.sizes" :key="i+'mark_'+j" class="text-center" :style="parseInt(size.cut_qty) > 0 ? 'background:#cde4cd;' : ''">
                                                        {{ parseInt(size.cut_qty) > 0 ? size.cut_qty : '' }}
                                                        <!-- <input type="number" style="width:40px;" v-model="size.cut_qty" min="0" :id="`marker_cut_qty_${i+'_'+j}`" class="text-center form-control" /> -->
                                                    </td>
                                                    <td class="text-center">{{ item.total_cut_qty }}</td>
                                                    <td class="text-center">{{item.total_plies}}</td>
                                                    <td class="text-center">{{ item.total_item_qty }}</td>
                                                    <td class="text-center">{{item.marker_cw}}</td>
                                                    <td class="text-center">{{item.yds}}</td>
                                                    <td class="text-center">{{item.inches}}</td>
                                                    <td class="text-center">{{ item.net_yds }}</td>
                                                    <td class="text-center">{{ item.net_yds_extra }}</td>
                                                    <td class="text-center">{{item.m_eff}}</td>
                                                    <td class="text-center">{{item.pattern}}</td>
                                                    <td class="text-center">{{item.sg}}</td>
                                                    <td class="text-center" style="white-space:nowrap;">{{item.cut_date ? dateFormat(item.cut_date) : ''}}</td>
                                                    <td class="text-center">{{item.shade}}</td>
                                                    <td class="text-center">{{item.remarks}}</td>
                                                </tr>
                                                <!-- <tr>
                                                    <td class="text-right" colspan="2"><b>Total</b></td>
                                                    <td class="text-center" :colspan="Object.values(item.sizes).length" :key="i"></td>
                                                    <td class="text-center">{{ item.total_marker_cut_qty }}</td>
                                                    <td class="text-center">{{ item.total_marker_plies }}</td>
                                                    <td class="text-center">{{ item.total_marker_item_qty }}</td>
                                                </tr> -->
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Balance</b></td>
                                                    <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i" :style="parseInt(size.size_balance_qty) > 0 ? 'background:#ffd68b;' : ''">{{ size.size_balance_qty }}</td>
                                                    <td class="text-center">{{ parseInt(item.total_marker_balance_qty) > 0 && parseInt(item.total_plan_cut_qty) > 0 ? parseFloat((parseInt(item.total_marker_balance_qty)/parseInt(item.total_plan_cut_qty)) * 100).toFixed(2) : 0 }}% </td>
                                                    <td class="text-center"><b>{{ item.total_marker_plies }}</b></td>
                                                    <td class="text-center"><b>{{ item.total_marker_item_qty }}</b></td>
                                                    <td></td>
                                                    <td class="text-center font-weight-bold">{{ item.total_yds }}</td>
                                                    <td class="text-center font-weight-bold">{{ item.total_inches }}</td>
                                                    <td class="text-center font-weight-bold">{{ item.total_net_yds }}</td>
                                                    <td class="text-center font-weight-bold">{{ item.total_net_yds_extra }}</td>
                                                    <td colspan="6"></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Actual Cut Qty</b></td>
                                                    <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">{{ size.size_actual_cut_qty }}</td>
                                                    <td class="text-center">{{ item.total_marker_actual_qty }}</td>
                                                    <td colspan="5" class="text-right">Per Unit Consumption</td>
                                                    <td class="text-center">{{ item.consumption }}</td>
                                                    <td colspan="7"></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right" colspan="2"><b>Cutting (%)</b></td>
                                                    <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">{{ size.size_cut_prctg }}%</td>
                                                    <td class="text-center"><b>{{ item.total_marker_cut_qty }}</b></td>
                                                    <td colspan="13"></td>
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
                po_expand:false,
            }
      },
      created(){
        this.viewData();
        this.getOrderFabricSupplier();
      },
      methods: {
            printReport(){
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/print/production/cut-plan.css",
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
                        this.item.size_category = res.data.size_category;
                        this.item.size_colspan = res.data.size_colspan;
                        this.loading = false;
                        this.po_expand = false;
                    })
                    .catch(err => console.log(err));
            },
            async getOrderFabricSupplier() {
                if (this.item.b_id && this.item.order_id) {
                    this.item.sup_name = "";
                    await axios
                        .post(`/production/order-fabric-supplier`,{
                            b_id:this.item.b_id,
                            order_id:this.item.order_id
                        })
                        .then((response) => {
                            this.item.sup_name = response.data.sup_name;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
                }
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            },
      },
      mounted() {
        $('[data-toggle="tooltip"]').tooltip();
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
