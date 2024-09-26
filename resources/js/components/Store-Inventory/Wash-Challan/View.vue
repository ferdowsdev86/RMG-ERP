<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Fabric Wash Challan
                    </h5>
                    <v-spacer></v-spacer>
                    <button type="button" class="btn btn-sm btn-primary" @click="printFunction()" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                        <i class="las la-print"></i>
                    </button>

                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal', '')">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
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
                    <div class="px-4" v-else id="printArea" style="padding: 50px;">
                        <div class="d-flex flex-row-reverse">
                            <div>
                                <img class="unit-logo" style="height: 60px"
                                    :src="'../../..' + item.from_unit_logo"
                                    :alt="item.from_unit_name" />
                            </div>
                        </div>

                        <table class="w-100"
                            style="display: table; line-height: 19px; font-weight: 600; font-size: 14px;">
                            <tr>
                                <td style="width: 50%">
                                    Factory Address :<br />
                                    {{
                                            item.from_unit_name
                                    }}
                                    <br />
                                    {{
                                            item.from_unit_address
                                    }}
                                </td>
                                <td style="
                                        width: 50%;
                                        border-left: 1px solid;
                                        padding-left: 35px;
                                    ">
                                    To Address : <br />
                                    {{ item.to_unit_name }} <br />
                                    {{ item.to_unit_address }}
                                </td>
                            </tr>
                        </table>
                        <div id="excelArea">

                        <p style="
                                text-align: center;
                                margin-top: 12px;
                                font-weight: 800;
                                font-size: large;
                            ">
                            Fabric Wash Challan
                        </p>

                        <table class="w-100 border-none" style="display: table; line-height: 19px" >
                            <tr>
                                <td style="font-weight: 800;">
                                    Challan No :
                                    {{ item.challan_no }}
                                </td>
                                <td>
                                    Driver Name :
                                    {{ item.driver_name }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Transport Name :
                                    {{ item.transport_name }}
                                </td>
                                <td>
                                    Challan Date :
                                    {{ item.challan_date }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Driver Contact No :
                                    {{ item.contact }}
                                </td>
                                <td>
                                    Vechicle No :
                                    {{ item.vehicle_no }}
                                </td>
                            </tr>
                        </table>
                        <table class="table table-sm table-bordered mt-2" style="width:100%;" :border="view_type === 'excel' ? 1 : 0">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Sl</th>
                                    <th style="text-align: center;">Color</th>
                                    <th style="text-align: center;">Total Roll</th>
                                    <th style="text-align: center;">Total Qty (Yds)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="item.colors.length > 0">
                                    <tr v-for="(clr,i) in item.colors" :key="i">
                                        <td style="text-align: center;">{{i+1}}</td>
                                        <td style="text-align: left;">{{clr.clr_name}}</td>
                                        <td style="text-align: center;">{{clr.total_roll}}</td>
                                        <td style="text-align: right;">{{clr.total_roll_qty}}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align: right;"><b>Grand Total</b></td>
                                        <td style="text-align: center;"><b>{{ item.total_rolls }}</b></td>
                                        <td style="text-align: right;"><b>{{ item.total_roll_qty }}</b></td>
                                    </tr>
                                </template>
                                <template v-else><tr><td colspan="4" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>

                            </tbody>
                        </table>
                       </div>


                        <div class="w-100">
                            <table class="w-100" style="
                                    display: table;
                                    text-align: center;
                                    margin-top: 100px;
                                ">
                                <tr>
                                    <td style="text-align: center;">
                                        <p style="width:220px;margin: 0 auto;border-top: 1px dashed black;">Receive By</p>
                                    </td>
                                    <td style="text-align: center;">
                                        <p style="width:220px;margin: 0 auto;border-top: 1px dashed black;">Check By</p>
                                    </td>
                                    <td style="text-align: center;">
                                        <p style="width:220px;margin: 0 auto;border-top: 1px dashed black;">Authorised By</p>
                                    </td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>
</template>

<script>
import SimplePrint from "simple-print";

export default {
    name: "WashChallanView",
    props: ["id"],
    data() {
        return {
            loader: true,
            item: {},
            unit:{},
            view_type:'print'
        };
    },
    created() {
        this.getChallanData();
    },

    methods: {
        getChallanData()
        {
            axios
            .get("/store_inventory/wash-challan/" + this.id)
            .then((response) => {
                this.loader = false;
                this.item = response.data;
            });
        },
        printFunction() {
            this.view_type= 'print';
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/fontawesome.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },

        printExcelFunction()
        {
            this.view_type= 'excel';
            var location = 'data:application/vnd.ms-excel;base64,';
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("excelArea").innerHTML +
                '</body> ' +
                '</html>'
            window.location.href = location + window.btoa(excelTemplate);

            this.view_type= 'print';

        },

    },
};
</script>

<style scoped>
/* table.border-none {
    border-color: transparent; */
/* } */
</style>
