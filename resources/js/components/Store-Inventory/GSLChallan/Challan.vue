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
                        Challan View
                    </h5>
                    <v-spacer></v-spacer>
                    <!-- <button type="button" class="btn btn-sm btn-primary" @click="printFunction()" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                        <i class="las la-print"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-success" @click="printExcelFunction()" data-toggle="tooltip"
                        data-placement="top" title="Print Excel Report" data-original-title="Print Excel Report" style="font-size: 14px; margin-left: 6px;">
                        <i class="las la-file-excel"></i>
                    </button> -->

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
                    <div class="px-4"  id="printArea" style="width:100%;" v-else>

                        <table class="w-100"
                            style="width:100%;display: table; line-height: 19px; font-weight: 600; font-size: 14px;">
                            <tr>
                                <td style="width: 50%;vertical-align: top;">
                                    Factory Address :<br />
                                    GSL
                                    <br />
                                    East Sadarpur, Ashulia, Savar, Dhaka
                                </td>
                                <td style="
                                        width: 50%;
                                        border-left: 1px solid;
                                        padding-left: 35px;vertical-align: top;
                                    ">
                                    To Address : <br />
                                    {{ item.unit_name }} <br />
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
                                Delivery Challan
                            </p>

                            <table class="border-none" style="width: 75%;float: left;">
                                <tr>
                                    <td style="font-weight: 800;">
                                        Challan No :
                                        {{ item.challan_no }}
                                    </td>
                                    <td>
                                        Challan Date :
                                        {{ item.challan_datetime }}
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
                                        Lock No. :
                                        {{ item.licence_no }}
                                    </td>
                                    <td>
                                       Driver Contact No :
                                        {{ item.contact }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Vechicle No :
                                        {{ item.vehicle_no }}
                                    </td>
                                    <td colspan="2">
                                        Order No. :
                                        {{ item.order_code }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Style No. :
                                        {{ item.style_no }}
                                    </td>
                                    <td>
                                        Color:
                                        {{ item.clr_name }}
                                    </td>
                                    <td>Article: {{item.art_name}}</td>
                                </tr>
                            </table>
                            <table class="table table-bordered table-sm" style="width: 25%;float: left;">
                                <tbody>
                                    <tr>
                                        <td style="text-align: center;"><b>Shrinkage</b></td>
                                        <td style="text-align: center;"><b>No. off Rolls</b></td>
                                        <td style="text-align: center;"><b>Qty (Yds)</b></td>
                                    </tr>
                                    <tr v-for="(sg,i) in shrinkage_group" :key="i">
                                        <td style="text-align: center;">{{ sg.sg }}</td>
                                        <td style="text-align: center;">{{ sg.roll }}</td>
                                        <td style="text-align: right;">{{ sg.qty }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-sm table-bordered mt-2" style="width:100%;" border="1">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Sl</th>
                                        <th style="text-align: center;">Roll No.</th>
                                        <th style="text-align: center;">Supplier Roll No.</th>
                                        <th style="text-align: center;">Shade</th>
                                        <th style="text-align: center;">Pattern</th>
                                        <th style="text-align: center;">Package</th>
                                        <th style="text-align: center;">Qty (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="rolls.length > 0">
                                        <tr v-for="(roll,i) in rolls" :key="i">
                                            <td style="text-align: center;">{{i+1}}</td>
                                            <td style="text-align: center;">{{roll.roll_no}}</td>
                                            <td style="text-align: center;">{{roll.sup_roll_no}}</td>
                                            <td style="text-align: center;">{{roll.shade}}</td>
                                            <td style="text-align: center;">{{roll.shrinkage_group}}</td>
                                            <td style="text-align: center;">{{roll.package}}</td>
                                            <td style="text-align: center;">{{roll.transfer_qty}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" style="text-align: right;"><b>Total</b></td>
                                            <td style="text-align: center;"><b>{{ item.total_roll_qty }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else><tr><td colspan="7" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>

                                </tbody>
                            </table>
                       </div>
                        <div style="width: 100%;">
                            <table  style="width: 100%;display: table;margin-top: 50px;">
                                <tr>
                                    <td width="33%" style="text-align: center;">
                                        <p style="margin: 0 auto;height: 20px;"></p>
                                        <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Receive By</p>
                                    </td>
                                    <td width="33%" style="text-align: center;">
                                        <p style="margin: 0 auto;height: 20px;width: 80%;">{{ item.created_by }} </p>
                                        <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Generate By</p>
                                    </td>
                                    <td width="34%" style="text-align: center;">
                                        <p style="margin: 0 auto;height: 20px;">{{ item.approved_by }}</p>
                                        <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Authorised By</p>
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
    name: "GSLChallanView",
    props: ["item"],
    data() {
        return {
            loader: true,
            rolls: [],
            shrinkage_group: [],
            unit:{},
            view_type:'print'
        };
    },
    created() {
        this.fetchRolls();
    },
    computed: {},
    mounted() {
        window.addEventListener("keydown", this.preventPrintShortcut);
    },
    beforeDestroy() { // use beforeUnmount in Vue 3
        window.removeEventListener("keydown", this.preventPrintShortcut);
    },
    methods: {
        preventPrintShortcut(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'p') {
            e.preventDefault();
            e.stopPropagation();
            $.notify("Printing is disabled on this page.","error");
            }
        },
        async fetchRolls()
        {
            axios
            .get("/store_inventory/gsl-challan/" + this.item.id)
            .then((response) => {
                this.loader = false;
                this.rolls = response.data.rolls;
                this.shrinkage_group = response.data.shrinkage_group;
            });
        },
        // printFunction() {
        //     this.view_type= 'print';
        //     var base_url = window.location.origin;
        //     var print = new SimplePrint({
        //         styles: [
        //             base_url + "/assets/css/bootstrap-5-2-0.css",
        //             // base_url + "/assets/css/fontawesome.css",
        //             base_url + "/assets/css/print/production/challanview.css",
        //         ],
        //     });
        //     print.render(document.getElementById("printArea"));
        // },

        // printExcelFunction()
        // {
        //     this.view_type= 'excel';
        //     var location = 'data:application/vnd.ms-excel;base64,';
        //     var excelTemplate = '<html> ' +
        //         '<head> ' +
        //         '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
        //         '</head> ' +
        //         '<body> ' +
        //         document.getElementById("excelArea").innerHTML +
        //         '</body> ' +
        //         '</html>'
        //     window.location.href = location + window.btoa(excelTemplate);

        //     this.view_type= 'print';

        // },

    },
};
</script>

<style scoped>
/* table.border-none {
    border-color: transparent; */
/* } */
</style>
