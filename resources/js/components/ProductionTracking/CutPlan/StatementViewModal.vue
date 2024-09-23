<template>
  <div>
    <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-lg right-modal-sm-width" role="document" >
        <div class="modal-content">
          <div class="modal-header">
              <div class="row">
                  <div class="col-md-8 text-left d-flex">
                      <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                          <i class="las la-chevron-left"></i>
                      </a>
                      <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.statement_no }} - Statement View</h5>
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
                       <!-- <a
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
                      </a> -->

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
                <div class="" id="printArea" v-else>
                    <div class="modal-body row" style="padding: 10px 0 0 0;">
                        <!-- <div class="col-md-12 py-0 mb-10">
                            <table class="table table-borderless table-sm" style="width:100%;">
                                <tr><td style="font-size:16px;font-weight:bold;text-align:center;">{{ item.hr_unit_name }}</td></tr>
                                <tr><td style="font-size:13px;font-weight:bold;text-decoration:underline;text-align:center;">CUT PLAN</td></tr>
                            </table>
                        </div> -->
                        <div class="col-md-12 heading-table py-0">
                            <table class="table table-bordered table-sm mb-0" style="width:100%;">
                                <tbody>
                                    <tr>
                                        <td><b>Buyer</b></td>
                                        <td><b>:</b> {{ item.b_name }}</td>
                                        <td><b>Style</b></td>
                                        <td><b>:</b> {{ item.master.stl_no }}</td>
                                        <td><b>Order</b></td>
                                        <td><b>:</b> {{ item.order_code }}</td>
                                        <td><b>Description</b></td>
                                        <td><b>:</b> {{ item.master.stl_description }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>G. Qty</b></td>
                                        <td><b>:</b> {{ item.order_qty }}</td>
                                        <td><b>Color</b></td>
                                        <td><b>:</b> {{ item.clr_code_name }}</td>
                                        <td><b>Color Qty</b></td>
                                        <td><b>:</b> {{ item.master.clr_qty }}</td>
                                        <td><b>Season</b></td>
                                        <td><b>:</b> {{ item.master.se_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Fabric Supplier</b></td>
                                        <td><b>:</b> {{ item.sup_name }}</td>
                                        <td><b>Line</b></td>
                                        <td>
                                            <div class="row">
                                                <div class="col hidden-print">
                                                    <input type="text" v-model="item.line_name" class="form-control">
                                                </div>
                                                <div class="col">
                                                    <b>:</b> {{ item.line_name }}
                                                </div>
                                            </div>
                                        </td>
                                        <td><b>Input Date</b></td>
                                        <td><b>:</b> {{ item.master.input_date }}</td>
                                        <td><b>Excess Cut %</b></td>
                                        <td><b>:</b> {{ item.master.excess_cut_prctg }}%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="iq-card">
                            <div class="iq-card-body pb-0 pt-0 hidden-print">
                               
                                <ul class="nav nav-tabs">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" :class="activeTab == 'all_size'?'active':''" @click="onChangeTag('all_size')" id="raw-material-tab" data-bs-toggle="tab" role="tab" aria-controls="raw-material" aria-selected="true"> <i class="las la-cash-register"></i> All Size</a>
                                    </li>
                                    
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" :class="activeTab == 'custom_size'?'active':''" @click="onChangeTag('custom_size')" id="production-tab" data-bs-toggle="tab" role="tab" aria-controls="production" aria-selected="false" tabindex="0"> <i class="las la-cut"></i> Customize Size</a>
                                    </li>
                                </ul>
                                
                            </div>
                        </div>
                        <div v-if="activeTab == 'all_size' && Object.values(item.sizes).length > 0" class="col-md-12 table-responsive">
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
                                        <th class="text-center" colspan="5"><b>ALL</b></th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-right"><b><i style="font-size: 18px;margin-right: 40px;background:#ececec;" class="fa" @click="ord_po_expand = !ord_po_expand" :class="ord_po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Size</b></th>
                                        <!-- <th v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_no }}{{ size.inseam != ''?'x'+size.inseam:''}}</th> -->
                                        <th v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_no }}</th>
                                        <th colspan="2" class="text-center"><b>Total</b></th>
                                        <th>&nbsp;</th>
                                        <th style="white-space: nowrap;" class="text-center"><b>Delivery Date</b></th>
                                        <th class="text-center"><b>Country</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(item.po_sizes).length > 0">
                                        <tr v-if="ord_po_expand" v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}</td>
                                            <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                            <td colspan="2" class="text-center">{{ pitem.ref_po_qty > 0?pitem.ref_po_qty:pitem.total_qty }}</td>
                                            <th>&nbsp;</th>
                                            <td class="text-center">{{ pitem.delivery_dt }}</td>
                                            <td class="text-center">{{ pitem.country }}</td>
                                        </tr>
                                        <tr v-if="ord_po_expand">
                                            <td colspan="2" class="text-right"><b><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="po_expand = !po_expand" :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Total Qty</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ececec;font-weight:bold;">{{ size.size_order_qty }}</td>
                                            <td colspan="2" class="text-center" style="background:#ececec;font-weight:bold;">{{ item.total_order_size_qty }}</td>
                                            <td :rowspan="po_expand ? (3+Object.values(item.po_sizes).length) : 3" style="vertical-align:bottom;font-weight:bold;">{{ item.total_plan_cut_prctg }}%</td>
                                        </tr>
                                        <template v-if="po_expand">
                                            <tr v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i+'_extra'">
                                                <td class="text-center" style="background:#ffd68b;">{{ i+1 }}</td>
                                                <td style="background:#ffd68b;">{{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}</td>
                                                <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" style="background:#ffebc7;">
                                                {{size.size_extra_qty}}
                                                </td>
                                                <td colspan="2" class="text-center" style="background:#ffd68b;font-weight:bold;">{{ pitem.total_extra_qty }}</td>
                                                <td class="text-center">{{ pitem.delivery_dt }}</td>
                                                <td class="text-center">{{ pitem.country }}</td>
                                            </tr>
                                        </template>
                                        <tr v-if="ord_po_expand">
                                            <td colspan="2" class="text-right" style="background:#dcf3dc;"><b>Total Excess Cut Qty</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ size.size_exc_cut_qty }}</td>
                                            <td colspan="2" class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ item.total_exc_cut_qty }}</td>
                                        </tr>
                                        <tr v-if="ord_po_expand">
                                            <td colspan="2" class="text-right" style="background:#ffd68b;"><b>Total Planned Cut Qty</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ffd68b;color:darkred;font-weight:bold;">{{ size.size_plan_cut_qty }}</td>
                                            <td colspan="2" class="text-center" style="background:#ffd68b;font-weight:bold;color:darkred;">{{ item.total_plan_cut_qty }}</td>
                                        </tr>
                                        <tr v-if="po_qty_expand">
                                            <td class="text-center">
                                                <b> Cut Marker</b>
                                            </td>
                                            <td style="white-space: nowrap;" class="text-center"><b>PO</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i"></td>
                                            <td class="text-center"><b>Qty</b></td>
                                            <td class="text-center"><b>T.Qty</b></td>
                                            <td class="text-center"><b>Plies</b></td>
                                            <td class="text-center"><b>Delivery Date</b></td>
                                            <td class="text-center"><b>Country</b></td>
                                            <td class="text-center"><b>SG#</b></td>
                                            <td class="text-center"><b>Shade</b></td>
                                        </tr>
                                        <template v-if="po_qty_expand" v-for="(item,i) in item.markers">
                                            <tr v-for="(p,pk) in (item.po)">
                                                <td v-if="pk == 0" :rowspan="item.total_po">
                                                    <div class="form-check form-check-inline" v-if="item.statement_status === '0'">
                                                        <input type="checkbox" :id="i+'mark_'+pk" class="form-check-input" v-model="cut_marker" :value="item">
                                                        <label :for="i+'mark_'+pk" class="form-check-label">
                                                            <strong>{{ item.cut_marker }}</strong>
                                                        </label>
                                                    </div>
                                                    <div v-else class="">
                                                        <strong class="text-success">{{ item.cut_marker }}</strong>
                                                    </div>

                                                </td>
                                                <td>
                                                    {{ (p.ref_po_no && p.ref_po_no != null)?p.ref_po_no:p.po_no }}
                                                </td>
                                                <td v-for="(size,j) in p.sizes" :key="i+'mark_'+j" class="text-center" :style="parseInt(size.qty) > 0 ? 'background:#cde4cd;' : ''">
                                                    <!-- {{ parseInt(size.qty) > 0 ? size.qty : '' }} -->
                                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="size.shade_wise_qty" :data-original-title="size.shade_wise_qty" v-if="parseInt(size.qty) > 0">{{ size.qty }}</a>
                                                </td>
                                                <td class="text-center">{{ p.po_qty }}</td>
                                                <td class="text-center" v-if="pk == 0" :rowspan="item.total_po">{{ item.total_qty }}</td>
                                                <td class="text-center" v-if="pk == 0" :rowspan="item.total_po">{{ item.st_total_plies }}</td>
                                                <td class="text-center">{{ p.delivery_dt }}</td>
                                                <td class="text-center">{{ p.country }}</td>
                                                <td class="text-center" v-if="pk == 0" :rowspan="item.total_po">{{ item.shrinkage }}</td>
                                                <td class="text-center" v-if="pk == 0" :rowspan="item.total_po">
                                                    <span v-for="(s,sk) in item.shades">
                                                        <span v-if="sk==0">{{ s.shade_no }}</span>
                                                        <span v-else> + {{ s.shade_no }}</span>
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td class="text-right" colspan="2">
                                                <b><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="po_qty_expand = !po_qty_expand" :class="po_qty_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Total Qty</b>
                                            </td>
                                            <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">
                                                <b>{{ size.cut_marker_qty>0?size.cut_marker_qty:'' }}</b>
                                            </td>
                                            <td class="text-center"><b>{{ item.total_cut_qty }}</b></td>
                                            <td class="text-center"><b>{{ item.total_cut_qty }}</b></td>
                                            <td class="text-center"><b>{{ item.total_plies }}</b></td>
                                            <!-- <td colspan="5" class="text-right">Per Unit Consumption</td> -->
                                            <!-- <td class="text-center">{{ item.consumption }}</td>
                                            <td colspan="7"></td> -->
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div v-if="activeTab == 'custom_size' && Object.values(item.sizes).length > 0" class="col-md-12 table-responsive mb-2">
                            <div class="size_list hidden-print" style="margin-bottom:15px">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                            <input type="checkbox" class="custom-control-input bg-primary size" id="size-all" v-model="isCheckAll" @click='checkAll($event)'>
                                            <label class="custom-control-label" for="size-all"> <p>All</p></label>
                                        </div>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="row">
                                            <div v-if="size.cut_marker_qty>0" class="col-2 p-0" v-for="(size,i) in item.sizes">
                                              <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                                <input type="checkbox" class="custom-control-input bg-primary size" :id="'size-'+i" v-model="size.size_flag" @change='updateCheckall($event, size)'>
                                                <label class="custom-control-label" :for="'size-'+i"> {{ size.size_no }}{{ size.inseam != ''?'x'+size.inseam:''}}</label>
                                              </div>
                                            </div>
                                        </div>  
                                    </div>
                                </div>
                            </div>

                            <table class="table table-bordered table-sm" style="width:100%;">
                                <thead>
                                    
                                    <tr>
                                        <th colspan="2" class="text-right"><b> Size</b></th>
                                        <th v-if="size.cut_marker_qty>0 && size.size_flag" v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_no }}{{ size.inseam != ''?'x'+size.inseam:''}}</th>
                                        <th class="text-center"><b>Total</b></th>
                                        <th>Plies</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(item.po_sizes).length > 0">
                                        <tr>
                                            <td class="text-right" colspan="2">
                                                <b>Total Qty</b>
                                            </td>
                                            <td v-if="size.cut_marker_qty>0 && size.size_flag" class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">
                                                <b>{{ size.cut_marker_qty>0?size.cut_marker_qty:'' }}</b>
                                            </td>
                                            
                                            <td class="text-center"><b>{{ item.total_cut_qty }}</b></td>
                                            <td class="text-center"><b>{{ item.total_plies }}</b></td>
                                            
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
    </div>
  </div>
</template>

<script>
  import moment from 'moment';
  export default {
      name:"StatementView",
      props:['item'],
      data(){
            return {
                loading:false,
                po_expand:false,
                ord_po_expand:true,
                po_qty_expand:true,
                activeTab: 'all_size',
                isCheckAll: true,
                selected_size: false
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
                await axios.get(`/production/cut-plan-statement-show/${this.item.id}`)
                    .then(res => {
                        // console.log(res.data);
                        if(res.data.type === 'success'){
                            this.item.inseams = res.data.inseams;
                            this.item.sizes = res.data.sizes;
                            this.item.po_sizes = res.data.po_sizes;
                            this.item.markers = res.data.markers;
                            this.item.total_cut_qty = res.data.total_cut_qty;
                            this.item.total_plies = res.data.total_plies;
                            this.item.master = res.data.master;
                            this.item.size_category = res.data.size_category;
                            this.item.size_colspan = res.data.size_colspan;
                            this.loading = false;
                            this.po_expand = false;
                        }else{
                            $.notify(res.data.message, res.data.type)
                        }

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
            onChangeTag(tabCategory){
                this.activeTab = tabCategory;
            },
            checkAll(event){
                if (event.target.checked) {
                    this.isCheckAll = true;
                    Object.values(this.item.sizes).forEach((item) => {
                        item.size_flag = 1;
                    });
                }else{
                    this.isCheckAll = false;
                    Object.values(this.item.sizes).forEach((item) => {
                        item.size_flag = 0;
                    });
                }
                this.changeSummary();
            },
            updateCheckall(event, value){
                
                if (event.target.checked) {
                    value.size_flag = 1
                } else {
                    value.size_flag = 0
                }

                if(this.item.sizes.length === 0) {
                    this.isCheckAll = false;
                }
                this.changeSummary();
            },
            changeSummary(){
                let total = 0;
                $.map(this.item.sizes, function(value) {
                    if(value.size_flag){
                        total += value.cut_marker_qty !== ''?parseInt(value.cut_marker_qty):0;
                    }
                });
                this.item.total_cut_qty = parseInt(total);
            }
      },
      mounted() {
        $('[data-toggle="tooltip"]').tooltip();
        $("#right_modal_common").modal('show');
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

.icon-input {
  margin-bottom: 10px;
  position: relative;
  top: 0px;

}
.icon-input i {
  position: absolute;
  top: 0;
  right: 0px;
  width: 30px;
  height: 35px;
  background: #0796a5;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 0 6px 6px 0;
  color: white;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.right-modal-sm-width {
    width: 94% !important;
}
i{
    cursor: pointer;
}
.modal-body{
    padding-bottom:0px !important;
}
</style>
