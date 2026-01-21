<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-4 text-left d-flex py-0 align-items-center">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                Log Details
                            </h5>
                        </div>
                        <div class="col-md-8 text-right d-flex py-0">
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="date" v-model="search.from_date"
                                        class="form-control"
                                        id="from_date"
                                        readonly
                                    />
                                    <label for="from_date">From Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="date" v-model="search.to_date"
                                        class="form-control"
                                        id="to_date"
                                        readonly
                                    />
                                    <label for="to_date">To Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <v-select
                                        v-model="search.log_date_id"
                                        :options="log_dates" id="log_date"
                                        label="snap_date"
                                        :reduce="(dt) => dt.id"
                                        placeholder="Choose Log Date..."
                                    ></v-select>
                                    <label for="log_date">Log Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    @click="logFilter()" :disabled="btnLoader"
                                >
                                    <i :class="btnLoader ? 'fa fa-spinner fa-spin' : 'fa fa-search'"></i> Generate
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printNotReceivedData">
                    <template  v-if="Object.keys(report_data).length">
                         <table class="table table-sm table-bordered" style="width: 50%;margin: auto;">
                            <thead>
                                <tr class="text-center">
                                    <th class="table-info">Previous Total ({{ report_data.log_date }}) ($)</th>
                                    <th class="table-success">Current Total ($)</th>
                                    <th class="table-warning">Difference ($)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <tr  class="text-center">
                                    <th><span>$</span>{{ numberFormat(report_data.total_prev_value,2) }}</th>
                                    <th><span>$</span>{{ numberFormat(report_data.total_current_value,2) }}</th>
                                    <th  :class="Number(report_data.total_difference) > 0 ? 'text-danger' : ''"><span>$</span>{{ numberFormat(Math.abs(report_data.total_difference),2) }}</th>
                                    <th><span :class="report_data.total_status === 'Increase' ? 'badge badge-success' : report_data.total_status === 'Decrease' ? 'badge badge-danger' : 'badge badge-warning'">{{ report_data.total_status}}</span></th>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div class="card mb-3 booking-card border-dashed mt-3" >

                            <div class="card-body pt-0 pb-2">
                                <div class="col-md-12 p-0 my-scroll" style="max-height: 500px;">
                                    <table class="table table-sm table-bordered po-table">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">File No</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">As Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Contract No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Country</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Export Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <template v-if="report_data.order_stage.length">
                                                <tr v-for="(po,i) in report_data.order_stage" :class="po.change_status === 'added' ? 'table-success' : (po.change_status === 'updated' ? 'table-warning' : 'table-danger')">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }} <small v-if="po.change_status === 'updated' && po?.changed_fields?.qty">({{ po.old_po_qty }})</small></td>
                                                    <td style="text-align: center;font-size:11px;"> </td>
                                                    <td style="text-align: center;font-size:11px;"></td>
                                                    <td style="text-align: center;font-size:11px;"></td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.selling_fob }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ parseFloat(po.value).toFixed(2) }} <small v-if="po.change_status === 'updated' && po?.changed_fields?.value">({{ po.old_value }})</small></td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po?.invoice_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po?.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po?.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po?.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">Order</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;text-transform: capitalize;">{{ po.change_status }}</td>
                                                </tr>
                                            </template> -->
                                            <template v-if="report_data.all_stage.length">
      
                                                <tr v-for="(po,i) in report_data.all_stage" :key="`invoice_${i}`" :class="po.change_status === 'added' ? 'table-success' : (po.change_status === 'updated' ? 'table-warning' : 'table-danger')">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.short_qty || 0 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.selling_fob }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ parseFloat(po.value).toFixed(2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.stage_status === 'Receive' ? po.ex_factory_date : po.invoice_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_expected_dt ? po.bl_expected_dt : (po.invoice_expected_dt ? po.invoice_expected_dt : po.expected_dt) }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage_status }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;text-transform: capitalize;">{{ po.change_status }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>



                       
                    </template>
                    
                       
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
export default {
    name: "MonthlyReceivableLogComparison",
    props:['fields','resultData'],
    data() {
        return {
            btnLoader:false,
            order_stage_expand:false,
            po_stage_expand:false,
            inv_stage_expand:false,
            bl_stage_expand:false,
            rcv_stage_expand:false,
            order_po_stage:false,
            inv_bl_rim_stage:false,
            inv_bl_rim_stage_expand:false,
            order_po_stage_expand:false,
            search:{
                from_date:null,
                to_date:null,
                log_date_id:null,
            },
            report_data:{},
            log_dates:[],
            stages:{
                'order_stage': 'Order',
                'po_stage': 'PO',
                'inv_stage': 'Invoice',
                'bl_stage': 'BL',
                'rim_stage': 'Received',
                'courier_stage': 'Courier',
            }
        };
    },
    methods: {
        async fetchLogDates()
        {
            await axios
                .get("/commercial/management-reports/monthly-receivable-log-dates", {params:this.search})
                .then((res) => {
                    this.log_dates = res.data;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        logFilter()
        {
            if(this.btnLoader) return;
            if(!this.search.log_date_id)
            {
                $.notify("Please select log date","warning");
                return;
            }
            this.report_data = {};
            this.btnLoader = true;
            this.order_po_stage =false;
            this.inv_bl_rim_stage =false;
            this.inv_bl_rim_stage_expand =false;
            this.order_po_stage_expand =false;
            axios
                .post("/commercial/management-reports/monthly-receivable-log-data", {
                    from_date:this.search.from_date,
                    to_date:this.search.to_date,
                    log_date_id:this.search.log_date_id,
                    details_data: this.resultData.details_data,
                    master_data: this.resultData.master_data,
                    po_confirm_data: this.resultData.po_confirm_data,
                    summary: this.resultData.summary,
                })
                .then((res) => {
                    this.btnLoader = false;
                    this.report_data = res.data;
                })
                .catch((error) => {
                    this.btnLoader = false;
                    console.log(error);
                });
        },
        numberFormat(value,decimal=0,locale = 'en-IN') {
            if (value === null || value === undefined || isNaN(value)) return '';
            return new Intl.NumberFormat(locale, {minimumFractionDigits: decimal}).format(value); // optional custom symbol
        },
    },
    created()  {
        this.search.from_date = this.fields.from_date;
        this.search.to_date   = this.fields.to_date;
        this.fetchLogDates();
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:30px;
    z-index: 999;
    background: white;
  }
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.table-success {
    background-color: #c7eed8;
}
.po-table th,.po-table td{white-space: nowrap;}
.border-dashed {
  border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}
.card-header{
  background: #fff;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}
.booking-card {
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.fade-enter-active,
.fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
  max-height: 0;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.summary-info {
  font-size: 0.9rem;
}

@media (max-width: 768px) {
  .summary-info span {
    display: block;
    margin-right: 0 !important;
    margin-bottom: 2px;
  }
}
</style>
