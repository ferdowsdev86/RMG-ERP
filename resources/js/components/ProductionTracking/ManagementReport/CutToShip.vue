<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pt-0" id="printarea">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3"
                                    style="width: 25%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary"  @click="$parent.$parent.filterSectionToggle()"><i class="fa" :class="!$parent.$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                        @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                        title="Download Details" data-original-title="Excel Download"
                                        style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                                <div class="col-sm-6" style="width: 50%; float: left">
                                    <h4
                                        style="
                                            margin: 4px 10px;
                                            font-weight: bold;
                                            text-align: center;
                                            text-transform: capitalize;
                                        "
                                    >
                                        {{ reportName }} Report
                                    </h4>
                                </div>
                            </div>
                            <h6 v-if="fields.shipment_flag" style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                Date: {{ fields.from_delivery_date }} To {{ fields.to_delivery_date }}
                            </h6>
                            <h6 v-if="!fields.shipment_flag" style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                Production Date: {{ fields.production_date }}
                            </h6>
                        </div>
                        <div class="table-responsive report-section-fixed"  id="excelSection">
                            <table class="table table-bordered table-hover table-sm example-test" border="1" cellpadding="5" id="example">
                                <thead>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Unit</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">&nbsp;Buyer&nbsp;</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">&nbsp;&nbsp;&nbsp;Style&nbsp;Number&nbsp;&nbsp;&nbsp;</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Order No</th>
                                        <!-- <th class="sticky-head bg-primary" style="text-align:center;">Order Delivery Date</th> -->
                                        <th class="sticky-head bg-primary" style="text-align:center;">Order&nbsp;Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">PI&nbsp;Cons.</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">PI&nbsp;Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Receive&nbsp;Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Issue&nbsp;Cons.</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Issue&nbsp;Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="result_data.category === 2">PO&nbsp;No.</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;width: 100px;" v-if="result_data.category === 2">&nbsp;&nbsp;&nbsp;&nbsp;Color&nbsp;Name&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                        <th class="sticky-head bg-primary" style="text-align:center; width:140px;" v-if="result_data.category === 2">Ex&nbsp;Factory&nbsp;Date</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="result_data.category === 2">PO Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Cutting</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Cutting WIP</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Sewing</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Sewing WIP</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Wash</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Wash WIP</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Finishing</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Finishing WIP</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Packing</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Ship</th>
                                </thead>
                                <tbody>
                                    <template v-if="result_data.master_data.length > 0">

                                        <template>
                                            <template v-for="(order,i) in result_data.master_data">
                                                <tr v-for="(po,j) in order.po_list" :key="i+'_'+j">
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.unit }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.buyer }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;">{{ order.stl_no }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;" >{{ order.order_no }}</td>
                                                    <!-- <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_delivery_date }}</td> -->
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_qty }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.pi_consumption }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.pi_qty }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.receive_qty }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.issue_consumption }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.issue_qty }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_no }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.clr_name }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        {{ po.po_ex_fty }}
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_qty }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" >{{ po.po_cutting > 0 ? po.po_cutting : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.cutting_wip > 0 ? po.cutting_wip : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" :class="parseInt(po.po_cutting) > 0 && parseInt(po.po_sewing) > parseInt(po.po_cutting)?'text-red fwb':''">{{ po.po_sewing > 0 ? po.po_sewing : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.sewing_wip > 0 ? po.sewing_wip : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" :class="parseInt(po.po_cutting) > 0 && parseInt(po.po_wash) > parseInt(po.po_sewing)?'text-red fwb':''">{{ po.po_wash > 0 ? po.po_wash : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.wash_wip > 0 ? po.wash_wip : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" :class="parseInt(po.po_finishing) > parseInt(po.po_wash)?'text-red fwb':''">{{ po.po_finishing > 0 ? po.po_finishing : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.finishing_wip > 0 ? po.finishing_wip : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" :class="parseInt(po.po_packing) > parseInt(po.po_finishing)?'text-red fwb':''">{{ po.po_packing > 0 ? po.po_packing : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" :class="parseInt(po.po_ship_qty) > parseInt(po.po_packing)?'text-red fwb':''">{{ po.po_ship_qty > 0 ? po.po_ship_qty : 0 }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                    <template v-else>
                                        <tr><td style="text-align:center;" :colspan="result_data.category === '1' ? 11 : 24">No Data Found</td></tr>
                                    </template>
                                </tbody>
                            </table>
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
    </div>

</template>
<script>
import moment from "moment";
import OrderSummaryModal from "../../Merch/reports/OrderSummaryModal.vue";
export default {
    name: "CutShipReport",
    components: {
        OrderSummaryModal
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            orderSummaryFlag:false,
            invoice_data:{},
        };
    },
    props: ['fields', 'result_data'],

    computed: {

        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
    },

    methods: {
        excelDownload() {
            var myBlob =  new Blob( [$("#excelSection").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "cut-to-ship.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        orderHistory(data){
            this.invoice_data = data;
            this.orderSummaryFlag = true;
        }
    },
    mounted() {

    },
};
</script>
<style scoped>
.panel-body {
    padding: 10px;
}

.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 150px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

.cash-incentive-section{
    overflow: auto;
    top: 0;
    max-height: 500px;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}
.sticky-head2 {
    position: sticky;
    top: 25px;
    background: white;
}
.sticky-head4 {
    position: sticky;
    top: 29px;
    background: white;
}
.sticky-head3 {
    position: sticky;
    top: 50px;
    background: white;
}
.sticky-footer {
    position: sticky;
    bottom: 0px;
    left:0px;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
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
.fund-report td{
    white-space:nowrap;
}
.hover-bg:hover{
    background: rgb(255,255,0,0.5);
    cursor: pointer;
}
.nav-pills .nav-link {
    color: #089bab;
    background: #ceebee;
    border-radius: 25px;
}
.nav-pills .nav-link.active, .nav-pills .show>.nav-link,.nav-pills .nav-link:hover {
    color: #ffffff;
    background: #099fb0;
    border-radius: 25px;
    box-shadow: 0px 0px 5px rgba(0,0,0,0.5);
}
.table-footer{
    position: sticky;
    bottom: -10px;
    z-index: 99;
}
</style>
