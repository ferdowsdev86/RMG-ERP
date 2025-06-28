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
                                   <button type="button" :disabled="btnDisable" class="btn btn-sm btn-primary" @click="save()">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save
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
                            <div class="row" id="printArea" v-else>
                                <div class="col-md-12 heading-table py-0">
                                    <table class="table table-bordered table-sm" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td><b>Unit</b></td>
                                                <td><b>:</b> {{ item.hr_unit_name }}</td>
                                                <td><b>Buyer</b></td>
                                                <td><b>:</b> {{ item.b_name }}</td>
                                                <td><b>Style</b></td>
                                                <td><b>:</b> {{ (item.gsl_style && item.gsl_style != null)?item.gsl_style:item.stl_no }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Description</b></td>
                                                <td><b>:</b> {{ item.stl_description }}</td>
                                                <td><b>Season</b></td>
                                                <td><b>:</b> {{ item.se_name }}</td>
                                                <td><b>Fabric Supplier</b></td>
                                                <td colspan="5"><b>:</b> {{ item.sup_name }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 p-0">
                                    <div class="container-fluid">
                                        <div class="d-flex flex-wrap justify-content-start">
                                            <div class="card border flex-grow-1 m-2" style="width: 70%;">
                                                <div class="card-header" style="background: rgb(236 239 239);">
                                                    <b>Color Consumption Details</b>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered table-sm ctable" style="width:100%;">
                                                        <thead>
                                                            <tr class="bg-primary text-center">
                                                                <th>SL</th>
                                                                <th>Order</th>
                                                                <th>Color</th>
                                                                <th>Order Qty</th>
                                                                <th>Width</th>
                                                                <th>Bulk Cons.</th>
                                                                <th>Fab. Rcv. Qty (Yds) </th>
                                                                <th>Bulk Cons. (Net)</th>
                                                                <th>Wastage Cons.</th>
                                                                <th>Achieve Cons.</th>
                                                                <th>Fab. Req. Qty (Yds)</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="fields.colors.length > 0">
                                                                <tr v-for="(color,i) in fields.colors" :key="i" :style="index === i ? 'background:#dfffd9;' : ''">
                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                    <td class="text-center">{{ color.order_code }}</td>
                                                                    <td class="text-center">{{ color.clr_name }}</td>
                                                                    <td class="text-center">{{ color.clr_qty }}</td>
                                                                    <td class="text-center">{{ color.width }}</td>
                                                                    <td class="text-center">{{ color.bulk_consumption }}</td>
                                                                    <td class="text-center">{{ color.fabric_rcv_qty }}</td>
                                                                    <td class="text-center">
                                                                        <template v-if="wastage_breakdown && index===i">
                                                                            <input type="text" v-model="color.net_consumption" @input="calculateTotal(i)" :id="`net_consumption_${i}`" class="form-control bg-white">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{ color.net_consumption }}
                                                                        </template>

                                                                    </td>
                                                                    <td class="text-center">{{color.wastage_consumption}}</td>
                                                                    <td class="text-center">{{color.achieve_consumption}}</td>
                                                                    <td class="text-center">{{color.fabric_req_qty}}</td>
                                                                    <td class="text-center">
                                                                        <button type="button" v-if="!wastage_breakdown && index === null" @click="wastageBreakdownForm(color,i)" class="btn btn-sm btn-outline-success"><i class="fa fa-edit"></i></button>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr><td colspan="9" class="text-danger text-center">No Data Available</td></tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card border flex-grow-1 m-2" style="width: 25%;">
                                                <div class="card-header" style="background: rgb(236 239 239);">
                                                    <b>Fabric Wastage Breakdown</b>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered table-sm ctable" style="width:100%;">
                                                        <tbody>
                                                            <tr>
                                                                <th>Cutting Wastage (%)</th>
                                                                <td>
                                                                    <input :disabled="!wastage_breakdown" type="text" @input="calculateWastageTotalPct" class="form-control text-right" v-model="wastage_data.cut_waste_pct"/>
                                                                </td>

                                                            </tr>
                                                            <tr>
                                                                <th>Head Cutting (37 Inch) (%)</th>
                                                                <td>
                                                                    <input :disabled="!wastage_breakdown" type="text" @input="calculateWastageTotalPct" class="form-control text-right" v-model="wastage_data.head_cut_pct"/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Panel Defect (%)</th>
                                                                <td>
                                                                    <input :disabled="!wastage_breakdown" type="text" @input="calculateWastageTotalPct" class="form-control text-right" v-model="wastage_data.penal_defect"/>
                                                                </td>
                                                            </tr>
                                                            <tr class="table-success">
                                                                <th>Total Wastage (%)</th>
                                                                <td class="text-right">{{ wastage_data.total_wastage }}</td>
                                                            </tr>
                                                            <tr class="table-warning">
                                                                <th>Extra Cutting Plan (%)</th>
                                                                <td class="text-right">{{ fields.excess_cut_prctg }}</td>
                                                            </tr>
                                                            <tr class="table-info">
                                                                <th>Total Fabric Req. (%)</th>
                                                                <td class="text-right">{{ wastage_data.total_pct }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                </div>
                                                <div class="card-footer text-right">
                                                    <button type="button" class="btn btn-sm btn-outline-danger" :disabled="!wastage_breakdown" @click="wastage_breakdown=false;index=null;">Cancel</button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" :disabled="!wastage_breakdown" @click="saveWastageData">Confirm</button>
                                                </div>
                                            </div>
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
      name:"AchieveConsumptionModal",
      props:['item'],
      data(){
            return {
                loading:false,
                wastage_breakdown:false,
                btnDisable:false,
                btnLoader:false,
                index:null,
                fields:{},
                wastage_data:{
                    cut_waste_pct:'',
                    head_cut_pct:'',
                    penal_defect:'',
                    total_wastage:'',
                    total_pct:''
                }
            }
      },
      created(){
        this.fields = {...this.item,colors:[]};
        this.getOrderColorData();
      },

      methods: {
            save(){
                if(this.btnDisable)
                {
                    return;
                }

                let flag = false;
                let counter = 0;
                this.fields.colors.forEach(clr => {
                    if(!clr.fabric_req_qty || parseFloat(clr.fabric_req_qty) <= 0)
                    {
                        counter++;
                    }
                });
                if(counter > 0)
                {
                    flag = true;
                    $.notify("Please insert color consumption data","error");
                }
                if(!flag)
                {
                    this.btnDisable = this.btnLoader = true;
                    axios.post(`/production/cut-plan-order-color-achieve-consumption-data-store`,{colors:this.fields.colors})
                    .then(res => {
                        this.btnDisable = this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.$emit('hideModal');
                        }

                    })
                    .catch(err => console.log(err));
                }
            },
            async getOrderColorData()
            {
                this.loading = true;
                await axios.get(`/production/cut-plan-order-color-achieve-consumption/${this.item.id}`)
                    .then(res => {
                        this.loading = false;
                        this.index = null;
                        this.wastage_data = {
                            cut_waste_pct:'',
                            head_cut_pct:'',
                            penal_defect:'',
                            total_pct:''
                        };
                        this.fields.colors = res.data;

                    })
                    .catch(err => console.log(err));
            },

            wastageBreakdownForm(color,index)
            {
                this.wastage_breakdown=true;
                this.index=index;
                this.wastage_data={
                    cut_waste_pct:color.cut_waste_pct,
                    head_cut_pct:color.head_cut_pct,
                    penal_defect:color.penal_defect,
                    total_wastage:color.total_wastage,
                    total_pct:color.total_pct
                };
            },

            calculateTotal(index)
            {
                this.fields.colors[index].achieve_consumption = parseFloat(parseFloat(this.fields.colors[index].net_consumption||0) + parseFloat(this.fields.colors[index].wastage_consumption||0)).toFixed(3);
                this.fields.colors[index].fabric_req_qty = Math.round(parseFloat(this.fields.colors[index].achieve_consumption) * this.fields.colors[index].clr_qty);
                this.fields.colors[this.index].wastage_consumption = parseFloat(this.wastage_data.total_pct) > 0 && parseFloat(this.fields.colors[this.index].net_consumption) > 0 ? parseFloat((this.wastage_data.total_pct * this.fields.colors[this.index].net_consumption)/100).toFixed(3) : 0;
                this.fields.colors[this.index].achieve_consumption = parseFloat(parseFloat(this.fields.colors[this.index].net_consumption||0) + parseFloat(this.fields.colors[this.index].wastage_consumption||0)).toFixed(3);
                this.fields.colors[this.index].fabric_req_qty = Math.ceil(parseFloat(this.fields.colors[this.index].achieve_consumption) * this.fields.colors[this.index].clr_qty);
            },

            saveWastageData()
            {
                if(parseFloat(this.wastage_data.total_pct) > 0){
                    this.fields.colors[this.index].cut_waste_pct = this.wastage_data.cut_waste_pct;
                    this.fields.colors[this.index].head_cut_pct  = this.wastage_data.head_cut_pct;
                    this.fields.colors[this.index].penal_defect  = this.wastage_data.penal_defect;
                    this.fields.colors[this.index].total_wastage  = this.wastage_data.total_wastage;
                    this.fields.colors[this.index].total_pct     = this.wastage_data.total_pct;
                    // this.fields.colors[this.index].wastage_consumption  = parseFloat(this.wastage_data.total_pct) > 0 ? parseFloat(this.wastage_data.total_pct/100).toFixed(4) : 0;
                    this.fields.colors[this.index].wastage_consumption = parseFloat(this.wastage_data.total_pct) > 0 && parseFloat(this.fields.colors[this.index].net_consumption) > 0 ? parseFloat((this.wastage_data.total_pct * this.fields.colors[this.index].net_consumption)/100).toFixed(3) : 0;
                    this.fields.colors[this.index].achieve_consumption = parseFloat(parseFloat(this.fields.colors[this.index].net_consumption||0) + parseFloat(this.fields.colors[this.index].wastage_consumption||0)).toFixed(3);
                    this.fields.colors[this.index].fabric_req_qty = Math.ceil(parseFloat(this.fields.colors[this.index].achieve_consumption) * this.fields.colors[this.index].clr_qty);
                    this.wastage_breakdown = false;
                    this.index = null;
                    this.wastage_data = {
                        cut_waste_pct:'',
                        head_cut_pct:'',
                        penal_defect:'',
                        total_pct:''
                    };
                }
            },

            calculateWastageTotalPct()
            {
                this.wastage_data.total_wastage = (parseFloat(this.wastage_data.cut_waste_pct||0) + parseFloat(this.wastage_data.head_cut_pct||0) + parseFloat(this.wastage_data.penal_defect||0)).toFixed(2);
                this.wastage_data.total_pct = (parseFloat(this.fields.excess_cut_prctg||0) + parseFloat(this.wastage_data.total_wastage||0)).toFixed(2);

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
    .ctable th, .ctable td{font-size: 10px !important;}
</style>
