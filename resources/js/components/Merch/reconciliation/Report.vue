<template>
	<div>
		<div class="panel w-100">
          <div class="panel-body">
            <div class="">
              <div class="pageload" v-if="loader==true">
                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
              </div>
              <div v-else >
                <div class="panel">
                  <div class="panel-body table-responsive p-0 report-section-fixed" id="report-section">
                    <div class="headline">
                        <div class="row">
                            <div class="col-sm-3"
                                style="width: 25%; float: left">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printFunction()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                    title="Download Details" data-original-title="Excel Download"
                                    style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                            <div class="col-sm-6" style="width: 50%; float: left">
                                <h4 style="
                                        margin: 4px 10px;
                                        font-weight: bold;
                                        text-align: center;
                                        text-transform: capitalize;
                                    "
                                >
                                    Order Reconciliation Report
                                </h4>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover table-sm custom-table " border="1" cellpadding="5" id="example">
                      <thead>
                        <tr>
                          <th class="sticky-head table-bg-primary" style="text-align:center;" v-if="params.mode !== 'list'">
                            <!-- <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll($event)'> -->
                          </th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Unit</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;" v-if="params.mode == 'list'">Production&nbsp;Date</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Month&nbsp;Year</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;" v-if="params.mode == 'list'">&nbsp;&nbsp;Floor&nbsp;&nbsp;</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;" v-if="params.mode == 'list'">Line</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Buyer</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">&nbsp;&nbsp;Style&nbsp;number&nbsp;&nbsp;</th>
                          
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Order No</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Order&nbsp;Qty</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;" v-if="params.mode !== 'list'">Order&nbsp;Status</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Product Class</th>
                          
                          <template v-if="params.mode == 'list'">
                            <th class="sticky-head table-bg-primary" style="text-align:center;">PO No</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Color Name</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Sewing SMV</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Sewing Qty</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Worked Hour</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Produced Hour</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Man Hours</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Day Eff%</th>
                          </template>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">FOB&nbsp;Unit ($)</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Total&nbsp;FOB ($)</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Pre&nbsp;Cost&nbsp;CM/Unit ($)</th>
                            <th v-if="params.mode == 'list'" class="sticky-head table-bg-primary" style="text-align:center;">Total&nbsp;Pre&nbsp;Cost CM ($)</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Post&nbsp;CM/Unit ($)</th>
                            <th v-if="params.mode == 'list'" class="sticky-head table-bg-primary" style="text-align:center;">Total&nbsp;Post&nbsp;CM ($)</th>
                          <template v-if="params.mode == 'list'">
                            <th class="sticky-head table-bg-primary" style="text-align:center;">CPM&nbsp;WM</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Cost&nbsp;Unit ($)</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">Profit & Loss ($)</th>
                            <th class="sticky-head table-bg-primary" style="text-align:center;">P&L/Unit ($)</th>
                          </template>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Product Type</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Garment&nbsp;Type</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">&nbsp;Brand&nbsp;</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Season</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;">Gender</th>
                          <th class="sticky-head table-bg-primary" style="text-align:center;" nowrap="">Created By</th>
                          </tr>
                      </thead>
                      <tbody>
                        <template v-if="result_data.length > 0">
                          <template v-for="(order,i) in result_data">
                            <tr :style="order.bg_color">
                              <td class="text-center" v-if="params.mode !== 'list'">
                                  <!-- <input v-if="parseFloat(order.unit_post_cm) != 0" type="checkbox" v-model="order_ids" :id="'checkbox_'+i" :value="order.order_id" @change='updateCheckall($event, order.order_id)'> -->
                              </td>
                              <td style="text-align:center;">{{ order.unit }}</td>
                              <td style="text-align:center;" v-if="params.mode == 'list'">{{ order.production_date }}</td>
                              <td style="text-align:center;">{{ order.month_year }}</td>
                              <td style="text-align:center;" v-if="params.mode == 'list'">{{ order.floor }}</td>
                              <td style="text-align:center;" v-if="params.mode == 'list'">{{ order.line }}</td>
                              <td style="text-align:center;">{{ order.buyer }}</td>
                              <td style="text-align:center;">{{ order.stl_no }}</td>
                              <td style="text-align:center;">
                                <a v-if="params.mode == 'list'" @click="costinView(order)" style="cursor: pointer" class="text-success">
                                  {{ order.order_no }}
                                </a>
                                <p v-else>
                                  {{ order.order_no }}
                                </p>
                              </td>
                              <td style="text-align:center;">{{ order.order_qty }}</td>
                              <td style="text-align:center;" v-if="params.mode !== 'list'">
                                <a @click="costinView(order)"><span class="badge " :class="order.order_status == 'Active'?'badge-success':'badge-warning'">
                                  {{ order.order_status }}
                                </span></a>
                              </td>
                              <td style="text-align:center;">{{ order.product_class }}</td>
                              
                              <template v-if="params.mode == 'list'">
                                <td style="text-align:center;">{{ order.po_no }}</td>
                                <td style="text-align:center;">{{ order.clr_name }}</td>
                                <td style="text-align:center;">{{ order.sewing_smv }}</td>
                                <td style="text-align:center;">{{ order.sewing_qty }}</td>
                                <td style="text-align:center;">{{ order.working_hour }}</td>
                                <td style="text-align:center;">{{ order.produced_hour }}</td>
                                <td style="text-align:center;">{{ order.man_hours }}</td>
                                <td style="text-align:center;">{{ order.day_eff }}</td>
                              </template>
                                <td style="text-align:center;">{{ order.unit_fob }}</td>
                                <td style="text-align:center;">{{ order.total_order_fob }}</td>
                                <td style="text-align:center;">{{ order.unit_pre_cm }}</td>
                                <td v-if="params.mode == 'list'" style="text-align:center;">{{ order.total_pre_cm }}</td>
                                <td style="text-align:center;">
                                  <!-- <a :class="order.unit_post_cm >= 0?'text-success':'text-red'" target="_blank" :href="url+'/merch/orders/costingView/'+order.order_id+'/view'">{{ order.unit_post_cm }}</a> -->
                                  <a v-if="params.mode == 'list'" :class="order.unit_post_cm >= 0?'text-success':'text-red'" @click="costinView(order)">{{ order.unit_post_cm }}</a>
                                  <a v-else :class="order.unit_post_cm >= 0?'text-success':'text-red'"  @click="ordPostCmModal(order)">{{ order.unit_post_cm }}</a>
                                </td>
                                <td v-if="params.mode == 'list'" style="text-align:center;">
                                  {{ order.total_post_cm }}
                                </td>
                              <template  v-if="params.mode == 'list'">
                                <td style="text-align:center;">{{ order.cpm_ww }}</td>
                                <td style="text-align:center;">{{ order.unit_cost }}</td>
                                <td style="text-align:center;">{{ order.profit_loss }}</td>
                                <td style="text-align:center;">{{ order.unit_p_l }}</td>
                              </template>
                              <td style="text-align:center;">{{ order.product_type }}</td>
                              <td style="text-align:center;">{{ order.garment_type }}</td>
                              <td style="text-align:center;">{{ order.brand }}</td>
                              <td style="text-align:center;">{{ order.season }}</td>
                              <td style="text-align:center;">{{ order.gender }}</td>
                              <td style="text-align:center;">{{ order.created_by }}</td>
                            </tr>
                        </template>
                        </template>
                        <template v-else>
                            <tr><td style="text-align:center;" :colspan="params.mode === 'close_open' ? 19 : 35">No Data Found!</td></tr>
                        </template>
                      </tbody>
                    </table>
                  </div>
                  <!-- <div class="panel-footer pt-4" v-if="params.mode == 'close_open'">
                    <div class='row'>
                      <div class="col-md-6 pr-0">
                          
                      </div>
                      <div class="col-md-3 pr-0">
                          <div class="form-group has-required has-float-label">
                              <v-select v-model="activity_status" :options="statusList" placeholder="Select status" > </v-select>
                              <label for="status">Status </label>
                          </div>
                      </div>
                      
                      <div class='col-sm-3 pr0'>
                          <div class="submit-invoice invoice-save-btn pull-right">
                              <button type="button" class="btn btn-outline-success" @click="onClickUpdate()"> <i class="fa fa-save"></i> Update</button>
                          </div>
                      </div>
                    </div>  
                  </div> -->
                </div>  
              </div>
            </div>
          </div>
        </div>
        <OrderSummaryModal
            v-if="orderSummaryFlag"
            :item="invoice_data"
            @hideModal="orderSummaryFlag = false"
        />
        <OrderReconciliationBomModal
            v-if="reconciliationBomFlag"
            :order="order_data"
            @hideModal="reconciliationBomFlag = false"
            @reportPreview="reportPreview"
        />
        <OrderCostingViewModal v-if="orderCostingModal" :order_data="order_data" @hideModal="orderCostingModal = false" />
	</div>
</template>

<script>
    import OrderSummaryModal from "./../reports/OrderSummaryModal.vue";
    import OrderReconciliationBomModal from "./BomCosting.vue";
    import OrderCostingViewModal from "../order_costing/View";
    export default {
        name: "ReconciliationReport",
        data() {
          return {
            url: window.location.origin,
            loader:true,
            orderSummaryFlag: false,
            reconciliationBomFlag: false,
            orderCostingModal: false,
            result_data:[],
            isCheckAll: false,
            invoice_data:{},
            order_data:{},
            order_ids:[],
            activity_status:null,
            statusList:['Active','Closed']
          }
        },
        components:{
          OrderSummaryModal,
          OrderReconciliationBomModal,
          OrderCostingViewModal
        },
        props:['params', 'attributes'],
        created(){
          this.reportPreview();
        },
        methods:{
          reportPreview(){
            this.loader = true;
            this.result_data = [];
            this.order_ids = [];
            axios.post('/merch/reconciliation-report', this.params)
            .then((response) => {
              if(response.data.type === 'success'){
                this.result_data = response.data.values;
              }else{
                // console.log()
                $.notify(response.data.message, response.data.type);
              }
              this.loader = false;
            })
            .catch((error) => {
                console.log(error);
                this.errors = true;
            });
          },
          checkAll(event){
            this.order_ids = [];
            if (event.target.checked) {
              this.isCheckAll = true;
              if(this.result_data.length > 0){
                  Object.values(this.result_data).forEach((item) => {
                    if(parseFloat(item.unit_post_cm) != 0){
                      this.order_ids.push(item.order_id);
                    }
                  });
              }
            }else {
              this.isCheckAll = false;
            }
          },
          updateCheckall(event, order_id){
            this.total_qty = 0;
            if (event.target.checked) {
                let listA = this.result_data.map((t) => t.po_id);
                // this.order_ids.push(order_id);
                let allIncluded = listA.every((listA) => this.order_ids.includes(listA));
                if(allIncluded){
                    this.isCheckAll = true;
                }else{
                    this.isCheckAll = false;
                }
            } else {
                if (this.result_data.length != this.order_ids.length){
                    this.isCheckAll = false;
                }else{
                    this.isCheckAll = true;
                }
            }
            
            if(this.result_data.length === 0) {
                this.isCheckAll = false;
            }
          },
          onClickUpdate(){
            let flag = 0;
            let msg = '';
            if(this.order_ids.length == 0){
              flag = 1;
              msg = 'No Order Select!';
            }
            if(this.activity_status == null){
              flag = 1;
              msg = 'No Status Select!';
            }
            if(flag == 0){
              $('.app-loader').show();
              axios.post('/merch/reconciliation', {activity_status:this.activity_status, order_ids: this.order_ids})
              .then((response) => {
                if(response.data.type === 'success'){
                  this.reportPreview();
                }else{
                  $.notify(response.data.message, response.data.type);
                }
                $('.app-loader').hide();
              })
              .catch((error) => {
                  console.log(error);
                  this.errors = true;
              });
            }else{
              $.notify(msg, 'error');
            }
          },
          orderHistory(data){
            this.invoice_data = data;
            this.orderSummaryFlag = true;
          },
          ordPostCmModal(data){
            this.order_data = data;
            this.reconciliationBomFlag = true;
          },
          excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "reconciliation.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
          },
          costinView(order) {
            this.order_data = order;
            this.orderCostingModal = true;
          }
        },
        mounted(){
          
        }
    }
</script>
<style scoped>
  span.lib-label{
      font-size: 11px;
  }
  .customize-header{
      min-height: 50px !important;
  }
  .table-bg-primary {
    color: #fff;
    background: #089bab;
  }
  .custom-table td{
    white-space:nowrap;
  }
  
  tr>td:first-child {
    position: sticky !important;
    left: 0;
  }
  tr>th:first-child {
    position: sticky !important;
    left: 0;
    background: #089bab;
    color: #fff;
    z-index: 2;
  }
  tr>th:first-child {
    background: #089bab;
  }
  tr>td:first-child {
      background: white;
  }

  tr>th:first-child {
      background: #089eaf;
  }
  .report-section-fixed {
    height: calc(100vh - 150px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
  }
  .sticky-head {
    position: sticky;
    top: 0;
    background: #089bab;
    color: #fff;
    z-index: 1;
  }
  
</style>