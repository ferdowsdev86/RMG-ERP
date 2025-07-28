<template>
    <div>
        <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Statement View - {{ statement.order_no }}, color - {{ statement.clr_name }}, {{ statement.cut_marker }}</h5>
                                
                            </div>
                            <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">
                                <span type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()"
                                    data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                    style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                    <i class="las la-print"></i> Print
                                </span>

                                 <a target="_blank" class="btn btn-sm btn-danger ml-3" :href="`/production/bundle-cut/statement/${statement.id}`"><i class="fa fa-file-pdf-o text-white"></i></a>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" id="printArea">
                        <!-- <h4 class="text-center" style="text-align: center; text-decoration: underline; margin-bottom: 5px;">Cutting Statement</h4>
                        <table class="border-0" border="0" style="width:100%;">
                            <tr>
                                <td><h5 class="text-left">Unit-{{ statement.unit_name }}</h5></td>
                                <td><h5 class="text-right">{{ statement.code }}</h5></td>
                            </tr>
                        </table> -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 10px;">
                            <div style="width:100%;">
                                <div style="width:33%; float: left">
                                    <div style="font-weight: bold;">{{ statement.code }}</div>
                                </div>
                                <div style="width:33%; float: left">
                                    <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size:16px;">
                                        Cutting Statement
                                    </div>
                                </div>
                                <div style="width:33%; float: left; text-align: right; ">
                                    <img v-if="statement.unit_logo" :src="statement.unit_logo" :alt="statement.unit_name" style="width:80px;">
                                    <h5 v-else class="text-left">Unit-{{ statement.unit_name }}</h5>
                                </div>
                            </div>
                        </div>
                        <!-- <h5 class="text-center">Unit-{{ statement.unit_name }}</h5>
                        <h5 class="text-center">{{ statement.code }}</h5> -->
                        <div class="statement-summary heading-table">
                            <table class="table table-bordered table-sm mb-0" style="width:100%;">
                                <tbody>
                                    <tr>
                                        <td><b>Buyer</b></td>
                                        <td><b>:</b> {{ statement.buyer_name }}</td>
                                        
                                        <td><b>Order</b></td>
                                        <td><b>:</b> {{ statement.order_no }}</td>
                                        <td><b>Description</b></td>
                                        <td><b>:</b> {{ statement.stl_description }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Gmt. Qty</b></td>
                                        <td><b>:</b> {{ statement.garment_qty }}</td>
                                        <td><b>Color</b></td>
                                        <td><b>:</b> {{ statement.clr_name }}</td>
                                        <td><b>Color Qty</b></td>
                                        <td><b>:</b> {{ statement.clr_qty }}, <b>Excess Cut -{{ statement.excess_cut_prctg }}%</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <!-- <td><b>Fabric Supplier</b></td>
                                        <td><b>:</b> {{ item.sup_name }}</td> -->
                                        <td><b>Line</b></td>
                                        <td><b>:</b> {{ statement.line_name }}</td>
                                        <td><b>Input Date</b></td>
                                        <td><b>:</b> {{ statement.statement_date }}</td>
                                        <td><b>Style</b></td>
                                        <td><b>:</b> {{ statement.stl_no }}</td>
                                    </tr>
                                </tbody>
                            </table>    
                        </div>
                        <div v-if="pageloader" class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                        <div v-else>
                            <br>
                            <table class="table table-bordered table-sm" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>{{ statement.cut_marker }}</th>
                                        <th style="text-align: center;">PO</th>
                                        <th style="text-align: center;" v-for="size in statement_data.sizes" :key="size.size_no">
                                            {{ size.size_no }}
                                        </th>
                                        <th style="text-align: center;">Total</th>
                                        <th style="text-align: center;">Delivery Date</th>
                                        <th style="text-align: center;">Country</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(po, index) in statement_data.po_data" :key="index">
                                        <td style="text-align: center;">{{ index + 1 }}</td>
                                        <td style="text-align: center;">
                                            {{ po.po_no }}
                                            <span v-if="po.split_po_no && po.split_po_no != null" class="text-red">
                                                <br>
                                                Split-{{ po.split_po_no }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;" v-for="size in statement_data.sizes" :key="size.size_no">
                                            {{ po.size[size.size_no] ?? 0 }}
                                        </td>
                                        <td style="text-align: center;">{{ po.total_qty }}</td>
                                        <td style="text-align: center;">{{ po.delivery_dt }}</td>
                                        <td style="text-align: center;">{{ po.country }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;" colspan="2"><strong>Total</strong></td>
                                        <td style="text-align: center;" v-for="size in statement_data.sizes" :key="'total-' + size.size_no">
                                            <strong>{{ size.size_qty }}</strong>
                                        </td>
                                        <td style="text-align: center;"><strong>{{ statement.total_qty }}</strong></td>
                                        <td style="text-align: center;" colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="footer-content">
                            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 30px;">
                                <div style="width:100%;">
                                    <div style="width:33%; float: left">
                                        <div style="text-align: center;">{{ statement.created_by }}</div>
                                        <hr style="margin: 1px;">
                                        <div style="text-align: center;">Issued</div>
                                    </div>
                                    <div style="width:33%; float: left;">
                                        <div style="text-align: center;">&nbsp;</div>
                                    </div>
                                    <div style="width:33%; float: left;">
                                        <div style="text-align: center;">&nbsp;</div>
                                        <hr style="margin: 1px;">
                                        <div style="text-align: center;">Received</div>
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
    name: "StView",
    props: ['statement'],
    data() {
        return {
            url: window.location.origin,
            pageloader: false,
            statement_data: {}
        }
    },
    created() {
        this.statement_info();
    },
    computed: {
        //
    },
    methods: {
        statement_info() {
            this.pageloader = true;
            axios.get(this.url+'/production/bundle-statement-show', {
                params: {statement_id: this.statement.id, cpm_id: this.statement.cpm_id},
            })
            .then(res => {
                this.statement_data = res.data;
                this.pageloader = false;
            })
            .catch(err => console.log(err));
        },

        printReport(){
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/production/cut-plan.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        }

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
    .bg-printed{
        background: #dbfe9e;
    }
    .right-modal-width {
        width: 95% !important;
    }
    .fixed_making{
        height: calc(70vh);
        overflow: auto;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .modal.left .modal-body, .modal.right .modal-body {
        padding: 15px;
    }
</style>
