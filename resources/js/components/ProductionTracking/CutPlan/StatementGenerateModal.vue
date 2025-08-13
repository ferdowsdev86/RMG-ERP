<template>
  <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg right-modal-sm-width" role="document" >
    <div class="modal-content">
      <div class="modal-header">
          <div class="row">
              <div class="col-md-8 text-left d-flex">
                  <a class="view close ml-0" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                      <i class="las la-chevron-left"></i>
                  </a>
                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.code }} - Statement Preview on current Cut Plan</h5>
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
                                    <td><b>:</b> {{ item.clr_code_name || item.clr_name }}</td>
                                    <td><b>Color Qty</b></td>
                                    <td><b>:</b> {{ item.clr_qty }}</td>
                                    <td><b>Season</b></td>
                                    <td><b>:</b> {{ item.se_name }}</td>
                                </tr>
                                <tr>
                                    <td><b>Fabric Supplier</b></td>
                                    <td colspan="5"><b>:</b>{{ item.sup_name }}</td>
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
                                    <th colspan="2" class="text-right"><b><i style="font-size: 18px;margin-right: 40px;background:#ececec;" class="fa" @click="ord_po_expand = !ord_po_expand" :class="ord_po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Size</b></th>
                                    <th v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_no }}</th>
                                    <th class="text-center"><b>Total</b></th>
                                    <th style="white-space: nowrap;" class="text-center"><b>Delivery Date</b></th>
                                    <th class="text-center"><b>Country</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="Object.values(item.po_sizes).length > 0">
                                    <tr v-if="ord_po_expand" v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i">
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td>{{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}</td>
                                        <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                        <td class="text-center">{{ pitem.ref_po_qty > 0?pitem.ref_po_qty:pitem.total_qty }}</td>
                                        <td class="text-center">{{ pitem.delivery_dt }}</td>
                                        <td class="text-center">{{ pitem.country }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="text-right"><b><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="po_expand = !po_expand" :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Total Qty</b></td>
                                        <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ececec;font-weight:bold;">{{ size.size_order_qty }}</td>
                                        <td class="text-center" style="background:#ececec;font-weight:bold;">{{ item.total_order_size_qty }}</td>
                                        <td colspan="2" :rowspan="po_expand ? (3+Object.values(item.po_sizes).length) : 3" style="vertical-align:bottom;font-weight:bold;">{{ item.total_plan_cut_prctg }}%</td>
                                    </tr>
                                    <template v-if="po_expand">
                                        <tr  v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i+'_extra'">
                                            <td class="text-center" style="background:#ffd68b;">{{ i+1 }}</td>
                                            <td  style="background:#ffd68b;">{{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}</td>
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
                                        <td class="text-center"><b>Cut Marker</b></td>
                                        <td style="white-space: nowrap;" class="text-center"><b>PO</b></td>
                                        <td v-for="(size,i) in item.sizes" :key="i"></td>
                                        <td class="text-center"><b>Qty</b></td>
                                        <td class="text-center"><b>No of Plies</b></td>
                                        <td class="text-center"><b>SG#</b></td>
                                        <td class="text-center"><b>Shade</b></td>
                                    </tr>
                                    <template v-for="(item,i) in item.markers">
                                        <tr v-for="(p,pk) in (item.po)">
                                            <td v-if="pk == 0" :rowspan="item.total_po">
                                                <div class="form-check form-check-inline" v-if="item.statement_status === '0'">
                                                    <!-- <input type="checkbox" :id="i+'mark_'+pk" class="form-check-input" v-model="cut_marker" :value="item"> -->
                                                    <label :for="i+'mark_'+pk" class="form-check-label">
                                                        <strong>{{ item.cut_marker }}</strong>
                                                    </label>
                                                </div>
                                                <div v-else class="">
                                                    <strong class="text-success">{{ item.cut_marker }}</strong>
                                                </div>

                                            </td>
                                            <td>
                                                {{ p.ref_po_no != null?p.ref_po_no:p.po_no }}
                                                ({{ p.country }})
                                            </td>
                                            <td v-for="(size,j) in p.sizes" :key="i+'mark_'+j" class="text-center" :style="parseInt(size.qty) > 0 ? 'background:#cde4cd;' : ''">
                                                <!-- {{ parseInt(size.qty) > 0 ? size.qty : '' }} -->
                                                <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="size.shade_wise_qty" :data-original-title="size.shade_wise_qty" v-if="parseInt(size.qty) > 0">{{ size.qty }}</a>
                                            </td>
                                            <td>{{ p.po_qty }}</td>
                                            <td v-if="pk == 0" :rowspan="item.total_po">{{ item.st_total_plies }}</td>
                                            <td v-if="pk == 0" :rowspan="item.total_po">{{ item.shrinkage }}</td>
                                            <td v-if="pk == 0" :rowspan="item.total_po">
                                                <span v-for="(s,sk) in item.shades">
                                                    <span v-if="sk==0">{{ s.shade_no }}</span>
                                                    <span v-else> + {{ s.shade_no }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr>
                                        <td class="text-right" colspan="2"><b>Total Qty</b></td>
                                        <td class="text-center" v-for="(size,i) in Object.values(item.sizes)" :key="i">{{ size.cut_marker_qty }}</td>
                                        <td class="text-center">{{ item.total_cut_qty }}</td>
                                        <!-- <td colspan="5" class="text-right">Per Unit Consumption</td> -->
                                        <!-- <td class="text-center">{{ item.consumption }}</td>
                                        <td colspan="7"></td> -->
                                    </tr>

                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                <h4 class="text-red text-center">As per current cut plan base</h4>
                <div class="modal-footer">
                    <div class="row" v-if="cut_marker.length > 0">
                        <div class="col-sm-3 pl-0"></div>
                        <div class="col-sm-3 pl-0">
                            <div class="form-group has-float-label">
                                <input type="date" id="input_date" class="form-control" v-model="input_date">
                                <label for="input_date">Input Date</label>
                            </div>
                        </div>
                        <div class="col-sm-3 pl-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="line_id" id="line" style="width:100%;" :options="line_list" placeholder="Search line. ..." label="hr_line_name" :reduce="hr_line_name=>hr_line_name.hr_line_id">
                                    <template slot="no-options">
                                        Type to search line ...
                                    </template>
                                </v-select>
                                <label for="line">Line</label>
                            </div>
                        </div>
                        <div class="col-md-3 pl-0 text-right">
                            <!-- <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button> -->

                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i class="fa fa-save"></i> Generate</button>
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
      name:"StatementGenerate",
      props:['item'],
      data(){
            return {
                loading:false,
                po_expand:false,
                ord_po_expand:false,
                cut_marker:[],
                line_id: '',
                input_date: '',
                line_list:[]
            }
      },
      created(){
        this.input_date = moment(new Date());
        let current = new Date();
        this.input_date = `${current.getFullYear()}-${current.getMonth() + 1}-${current.getDate()}`;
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
                await axios.get(`/production/cut-plan-statement/${this.item.id}`)
                    .then(res => {
                        this.item.inseams = res.data.inseams;
                        this.item.sizes = res.data.sizes;
                        this.item.po_sizes = res.data.po_sizes;
                        this.item.markers = res.data.markers;
                        this.item.total_cut_qty = res.data.total_cut_qty;
                        this.line_list = res.data.line_list;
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
            save(){
                if(this.line_id == '' || this.line_id == null){
                    $.notify('Please select line!', 'error');
                    return ;
                }
                $(".app-loader").show();
                let value = {};
                value.line_id = this.line_id;
                value.input_date = this.input_date;
                value.b_id = this.item.b_id;
                value.order_id = this.item.order_id;
                value.cut = this.cut_marker;

                // console.log(value)
                axios.post('/production/cut-plan-statement-generate',value)
                .then(res => {
                    $(".app-loader").hide();
                    // console.log(res.data);
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        $('.close').click();
                        this.$emit('hideModal');
                        this.$emit('statementShow', res.data.value)
                    }

                })
                .catch(err=>{
                    console.log(err);
                });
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
