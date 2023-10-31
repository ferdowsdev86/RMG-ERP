<template>
    <div>
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog"
            aria-labelledby="right_modal_common">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8">
                                <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back" class="view prev_btn"
                                    @click="$emit('hideModal', '')"><i class="las la-chevron-left"></i></a>
                                <h5 style="float:left;" id="modal-title-right"
                                    class="modal-title right-modal-title text-center">
                                    {{ parseInt(params.type) === 1 ? 'Monthly Shipped Target' : 'Monthly Shipped Achieved' }}
                                    Report
                                </h5>
                            </div>
                            <div class="col-md-4">

                            </div>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="row" v-if="loader">
                            <div class="col">
                                <div class="panel">
                                    <div class="panel-body pt-5">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="row">
                            <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                                <div class="panel">
                                    <div class="panel-body pt-0" id="report-section">
                                        <div class="col-md-12 pb-0" style="width:100%;">
                                            <table class="table table-borderless"
                                                style="width:100%;margin:0 !important;">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%">
                                                            <button type="button"
                                                                class="btn btn-sm btn-warning hidden-print"
                                                                @click="printCustomReport()" data-toggle="tooltip"
                                                                data-placement="top" title=""
                                                                data-original-title="Print Report"
                                                                style="font-size: 14px">
                                                                <i class="las la-print"></i>
                                                            </button>
                                                            <!-- <a :href="urldata" target="_blank" type="button"
                                                                class="btn btn-sm btn-success hidden-print"
                                                                data-toggle="tooltip" data-placement="top" title=""
                                                                data-original-title="Excel Download"
                                                                style="font-size: 14px">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </a> -->
                                                        </td>
                                                        <td width="60%" style="text-align:center;" class="report-head">
                                                            <h5 class="report-title" style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    ">
                                                                 {{ parseInt(params.type) === 1 ? 'Monthly Shipped Target' : 'Monthly Shipped Achieved' }} Report
                                                            </h5>
                                                        </td>
                                                        <td width="20%"></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="100%" colspan="3"><b>Run Time:</b>
                                                            {{resultData.run_time}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="report-section-fixed"  style="max-height: calc(100vh - 200px);overflow: auto;">
                                            <table class="table table-bordered table-sm custom-table"
                                                style="width:100%;margin:0 !important;">
                                                <thead>
                                                    <tr class="table-footer">
                                                        <th colspan="7" style="text-align:right;"><b>Total</b></th>
                                                        <th style="text-align:center;">
                                                            {{parseFloat(resultData.total_qty).toLocaleString('en-US')}}
                                                        </th>
                                                        <th></th>
                                                        <th style="text-align:right;">
                                                            ${{parseFloat(resultData.total_value).toLocaleString('en-US')}}
                                                        </th>

                                                        <th :colspan="parseInt(params.type) === 2 ? 3 : 2"></th>
                                                        <th v-if="parseInt(params.type) === 2" style="text-align:center;">
                                                            {{parseFloat(resultData.shipped_qty).toLocaleString('en-US')}}
                                                        </th>
                                                        <th v-if="parseInt(params.type) === 2" style="text-align:right;">
                                                            ${{parseFloat(resultData.shipped_value).toLocaleString('en-US')}}
                                                        </th>
                                                        <th v-if="parseInt(params.type) === 2" colspan="2"></th>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">SL.</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Unit</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Bank</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Buyer</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Order No.
                                                        </th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">PO No.</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Country</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Price</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Value</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">PO Ex-Fty
                                                            Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Expected Date
                                                            AS PO</th>
                                                        <th v-if="parseInt(params.type) === 2" class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Invoice</th>
                                                        <th v-if="parseInt(params.type) === 2" class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Shipped Qty
                                                        </th>
                                                        <th v-if="parseInt(params.type) === 2" class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Shipped Value
                                                        </th>
                                                        <th v-if="parseInt(params.type) === 2" class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Expected Date
                                                            AS Invoice</th>
                                                        <th v-if="parseInt(params.type) === 2" class="bg-primary text-white text-center sticky-head"
                                                            style="text-align: center;white-space:nowrap;">Invoice Stage
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(po,i) in Object.values(resultData.master_data)">
                                                        <tr v-for="(inv,j) in Object.values(po.invoice_list)"
                                                            :key="i+'_'+j">
                                                            <td v-if="j === 0" :rowspan="po.rows" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;">
                                                                {{ i+1 }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;">
                                                                {{ po.unit }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;">
                                                                {{ po.bank }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;">
                                                                {{ po.buyer }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ po.order_code }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ po.po_no }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ po.cnt_name }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align: center;">
                                                                {{ po.po_qty }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align:right;">
                                                                ${{ po.selling_fob }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows"
                                                                style="border: 1px solid #dee2e6;text-align:right;">
                                                                ${{ parseFloat(po.value).toLocaleString('en-US') }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ po.po_ex_fty }}</td>
                                                            <td v-if="j === 0" :rowspan="po.rows" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ po.expected_dt }}</td>
                                                            <td v-if="parseInt(params.type) === 2" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space: nowrap;">
                                                                {{ inv.inv_no }}</td>
                                                            <td v-if="parseInt(params.type) === 2" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;">
                                                                {{ inv.inv_qty }}</td>
                                                            <td v-if="parseInt(params.type) === 2" style="border: 1px solid #dee2e6;text-align: right;">
                                                                {{ parseFloat(inv.inv_value).toLocaleString('en-US') }}
                                                            </td>
                                                            <td v-if="parseInt(params.type) === 2" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ inv.inv_exfty ? inv.inv_exfty : 'X' }}</td>
                                                            <td v-if="parseInt(params.type) === 2" class="text-center"
                                                                style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">
                                                                {{ inv.stage ? inv.stage : 'X' }}</td>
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
                    <div class="modal-footer">
                        <div class="inner_buttons">
                            <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip"
                                data-dismiss="modal" @click="$emit('hideModal', '')"><i class="las la-times"></i> Close
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import moment from "moment";
    export default {
        name: "ReceivableShipped",
        props: ["params"],
        data() {
            return {
                url: window.location.origin,
                loader: true,
                resultData: [],
            };
        },
        methods: {
            download_excel() {
                this.fields.excel = "download";
                // this.report_preview();
                let self = this;
                var query = $.param(self.fields);
                self.urldata =
                    "/merch/filter-wise-reservation-report?" +
                    query + 'excel';
            },
            printReport() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/merch/reservation-report.css",
                    ],
                });
                print.render(document.getElementById("printArea"));
            },
            loadResponse() {
                axios.get('/dashboard/shipped-target-achieved', {
                        params: this.params
                    })
                    .then(response => {

                        this.resultData = response.data;
                        setTimeout(() => this.loader = false, 200);
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true;
                    })
            },


        },


        mounted() {
            $("#right_modal_common").modal('show')
            this.loadResponse();
        },
    };
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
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
.sticky-head{
    position: sticky;
    top:0 !important;
    z-index:999;
}
</style>
