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
                                <div class="col-md-12 heading-table py-0">
                                    <table class="table table-bordered table-sm" style="width:100%;">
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
                                                    <td>{{ pitem.po_no }}</td>
                                                    <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                                    <td class="text-center">{{ pitem.total_qty }}</td>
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
                                                        <td  style="background:#ffd68b;">{{ pitem.po_no }}</td>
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

                                            </template>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12 table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="text-center">Cut No</th>
                                                <th class="text-center">Marker No</th>
                                                <th class="text-center" colspan="2">Shade</th>
                                                <th class="text-center">No Of Plies</th>
                                                <th class="text-center">Remaining Plies</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(marker,i) in fields.marker_statements">
                                                <tr v-for="(shade,j) in marker.shades"  :key="i+'_'+j">
                                                    <td v-if="j===0" :rowspan="marker.shades.length">
                                                        <v-select v-model="marker.id" :options="item.markers.map(m => ({id:m.id,cut_no:m.cut_no}))" label="cut_no"
                                                            :reduce="(m) =>m.id" :id="`cut_no_${i}_${j}`" placeholder="Search Cut No. ...">
                                                            <template slot="no-options">
                                                                Type to search cut no ...
                                                            </template>
                                                        </v-select>
                                                    </td>
                                                    <td v-if="j===0" :rowspan="marker.shades.length">
                                                        <input type="text" :id="`marker_no_${i}_${j}`" v-model="marker.marker_no" class="text-center form-control bg-white" style="width:100%;">
                                                    </td>
                                                    <td>
                                                       <div class="d-flex">
                                                            <button v-if="j===0"  @click="add_marker_shades(marker)" title="Add More Marker Shade" type="button" class="mr-3 btn btn-sm btn-success ml-3">
                                                                <i class="fa fa-plus-square"></i>
                                                            </button>
                                                            <button v-else  @click="remove_marker_shades(marker,j)" title="Remove Marker Shade" type="button" class="mr-3 btn btn-sm btn-danger ml-3">
                                                                <i class="fa fa-minus-square"></i>
                                                            </button>
                                                            <v-select v-model="shade.shade_no" :id="`shade_no_${i}_${j}`" style="width:100%;" :options="shades" placeholder="Search Shade. ...">
                                                                <template slot="no-options">
                                                                    Type to search shade ...
                                                                </template>
                                                            </v-select>
                                                       </div>
                                                    </td>
                                                    <td>
                                                        <input type="text" :id="`shade_qty_${i}_${j}`" v-model="marker.shade_qty" class="text-center form-control bg-white" style="width:100%;">
                                                    </td>
                                                    <td>{{ marker.plies }}</td>
                                                    <td>{{ marker.remaining_plies }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="6">
                                                    <button  @click="add_marker()" title="Add More Marker" type="button" class="btn btn-sm btn-primary ml-3">
                                                        <i class="fa fa-plus-square"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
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
      name:"CutStatementEntry",
      props:['item'],
      data(){
            return {
                loading:false,
                po_expand:false,
                shades:[],
                fields:{
                    id:this.item.id,
                    marker_statements:[]
                }
            }
      },
      created(){
        this.getShades();
        this.viewData();
        this.getOrderFabricSupplier();
      },
      methods: {
        async getShades(){
            this.shades = [];
            await axios.get(`/production/cut-plan-shades?order_id=${this.item.order_id}&clr_id=${this.item.clr_id}`)
                .then(res => {
                    this.shades = res.data.length > 0 ? res.data.map(s => s.shade) : [];
                })
                .catch(err => console.log(err));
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
                this.po_expand = false;

                this.marker_statements.push({
                    cuts:[{
                        id:'',
                        markers:[{
                            marker_no: 'M'+ (total_marker > 0 ? (parseInt(cut[(total_marker - 1)].split('M')[0]) + 1) : 1),
                            shades:[{shade_no:'',shade_qty:''}]
                        }]
                    }]
                });
            })
            .catch(err => console.log(err));
        },
        add_marker(cut)
        {
            const total_marker = cut.markers.length;
            cut.markers.push({
                id:'',
                marker_no: 'M'+ (total_marker > 0 ? (parseInt(cut[(total_marker - 1)].split('M')[0]) + 1) : 1),
                shades:[{shade_no:'',shade_qty:''}]
            });
        },
        add_marker_shades(marker)
        {
            marker.shades.push({shade_no:'',shade_qty:''});
        },
        async getOrderFabricSupplier() {
            if (this.item.b_id && this.item.order_id) {
                this.item.sup_name = "";
                await axios
                    .get(`/production/order-fabric-supplier/${this.item.b_id}/${this.item.order_id}`)
                    .then((response) => {
                        this.item.sup_name = response.data;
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
