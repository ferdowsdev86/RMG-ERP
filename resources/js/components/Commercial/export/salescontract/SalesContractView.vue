<template>
    <div>
        <div class="row">
            <div class="col-sm-12 ">
                <div class="panel panel-info">
                    <div class="panel-heading page-headline-bar">
                        <h5> Contract Information</h5>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel-body">
                                <table class="table table-bordered">
                                    <tr class="border-bottom-none">
                                        <th class="border-right-none" style="vertical-align: baseline;">Buyer</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.buyer[resultData.sales.mr_buyer_b_id]
                                        }} </td>
                                        <th class="border-right-none margin-right" style="vertical-align: baseline;">Export LC / Contract No</th>
                                        <td class="border-right-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.lc_contract_no }} </td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Contract Qty</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.total_qty }}</td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Contract Value</th>
                                        <td style="vertical-align: baseline;">:&nbsp;{{ getTwoDecimal(resultData.total_value) }} </td>
                                    </tr>
                                    <tr class="">
                                        <th class="border-right-none" style="vertical-align: baseline;">Unit</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.unit[resultData.sales.hr_unit_id]
                                        }}
                                        </td>
                                        <th class="border-right-none margin-right" style="vertical-align: baseline;">Contract Issue Date</th>
                                        <td class="border-right-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.contract_issue_date | moment("DD-MM-YYYY") }} </td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Last Shipment Date</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.lsd | moment("DD-MM-YYYY") }}
                                        </td>
                                        <th class="border-right-none" style="vertical-align: baseline;"> Expiry Date</th>
                                        <td style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.close_date | moment("DD-MM-YYYY") }}</td>
                                    </tr>
                                    

                                </table>
                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 ">
                <div class="panel panel-info">
                    <div class="panel-heading page-headline-bar">
                        <h5>Bank Information</h5>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel-body">
                                <table class="table table-bordered">
                                    <tr >
                                        <th class="border-right-none" style="vertical-align: baseline;">File</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.file[resultData.sales.file_no_id]
                                        }} </td>
                                        <th class="border-right-none margin-right" style="vertical-align: baseline;">Buyer Bank</th>
                                        <td class="border-right-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.bank[resultData.sales.btb_bank_id]
                                        }} </td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Buyer Bank Branch</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.branch[resultData.sales.buyer_bank_branch_id]
                                        }}</td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Lean Bank</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.bank[resultData.sales.lc_open_bank_id]
                                        }} </td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Lean Bank Branch</th>
                                        <td class="" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.branch[resultData.sales.lc_bank_branch_id]
                                        }} </td>
                                    </tr>
                                    <!-- <tr class="">
                                        <th class="border-right-none margin-right" style="vertical-align: baseline;">Value</th>
                                        <td class="border-right-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.initial_value }} </td>
                                        <th class="border-right-none" style="vertical-align: baseline;">Currency</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{
                                                resultData.currency_mode[resultData.sales.currency_id]
                                        }}</td>
                                        <th class="border-right-none" style="vertical-align: baseline;">UD NO.</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.ud_no }}</td>
                                        <th class="border-right-none" style="vertical-align: baseline;">UD Date</th>
                                        <td class="border-left-none" style="vertical-align: baseline;">:&nbsp;{{ resultData.sales.ud_date }}</td>
                                    </tr> -->

                                </table>
                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
        <div class="panel panel-info" v-for="item in resultData.amendData">
            <div class="panel-heading page-headline-bar">
                <table class="table borderless">

                    <tr>
                        <th style="border:none !important;" width="25%">Ammend No:&nbsp;{{ item.amend_no }}</th>
                        <th style="border:none !important;" width="25%">Contract Qty:&nbsp;{{ item.contract_qty }}</th>
                        <th style="border:none !important;" width="25%">Contract Value:&nbsp;
                            {{ getTwoDecimal(item.contract_value) }}</th>
                        <th style="border:none !important;" width="25%">Amend Date:&nbsp;{{ item.elc_amend_date }}</th>
                    </tr>
                </table>
            </div>
            <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">
                <!-- 2nd ROW -->
                <div class="row">
                    <!-- ORDERS -->
                    <div class="col-sm-12 table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" width="20%">Order Number</th>
                                    <th class="text-center" width="20%">Style</th>
                                    <th class="text-center" width="20%">FOB</th>
                                    <th class="text-center" width="20%">Qty</th>
                                    <th class="text-center" width="20%">Value</th>
                                </tr>
                            </thead>

                            <tbody>


                                <tr v-for="order in item.details" class="edit_rows">
                                    <td class="text-center" width="20%">{{ order.order_no }}</td>
                                    <td class="text-center" width="20%">{{ order.stl_no }}</td>
                                    <td class="text-center" width="20%">{{ order.contract_fob }}</td>
                                    <td class="text-center" width="20%">{{ order.order_qty }}</td>
                                    <td class="text-center" width="20%">{{ (order.contract_fob * order.order_qty).toFixed(2) }}</td>
                                </tr>

                            </tbody>

                            <tfoot>
                                <th width="20%"class="text-right" colspan="3"><b>Total :</b></th>

                                <th class="text-center">{{ item.contract_qty }}</th>
                                <th class="text-center" width="20%">{{ getTwoDecimal(item.contract_value) }}</th>

                            </tfoot>

                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>





</template>

<script>
export default {
    name: "SalesContractView",
    data() {
        return {

            amend_qty: 0,
            amend_order_val: 0,
            resultData: []
        };
    },

    props: ["data"],


    created() {
        this.resultData = this.data;
        this.buyer_bank_branch_id = this.data.branch;
        this.lc_bank_branch_id = this.data.branch;
    },

    methods: {

        getTwoDecimal(val) {
            return parseFloat(val).toFixed(2);
        },
    },
};
</script>

<style>
.border-right-none {
    border-right-style: hidden !important;
}

.border-left-none {
    border-right-style: hidden !important;
}

.border-bottom-none {
    border-bottom-style: hidden !important;
}
</style>
