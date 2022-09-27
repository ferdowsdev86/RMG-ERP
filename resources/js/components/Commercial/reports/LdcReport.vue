<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">

                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printLDC()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                        <h4 class="text-center">LDC Report</h4>
                        <hr>
                        <div style="width:100%;" id="printArea">
                            <div class="panel-body" style="margin:0px 30px">
                                <div class="row">
                                <div class="col">
                                    <div class="row">
                                        <div class="col">
                                            <div style="text-align:right !important">
                                            <img class="" :src="data.hr_unit_logo" alt="Image Not Found" style="max-height: 70px;"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row fixed-a4-height">
                                        <div style="width:100%;">
                                            <p style="margin:0;text-align: center;"><b style="text-decoration:underline;font-size:16px;">DEVELOPING COUNTRY DECLARATION</b></p>
                                            <p style="margin:0;font-weight:normal;margin-bottom:15px;"><b style="font-size:16px;"> I Declared That:</b></p>
                                            <p style="margin:0;font-weight:normal;margin-bottom:15px;">
                                                &emsp;(a)&emsp;The last process in the manufacture of the goods described below was performed in <b style="text-decoration:underline;font-size:16px;">BANGLADESH.</b> (preference country); and
                                            </p>
                                            <p style="margin:0;font-weight:normal;">&emsp;(b)&emsp;Not less than 50% of their total factory cost is represented by the sum of the allowable expenditure of the factory on materials, labor and overheads and the cost of inner containers of <b style="text-decoration:underline;font-size:16px;">BANGLADESH.</b> (name of relevant preference countries and, if applicable, Australia);" and</p>

                                            <p style="margin:0;font-weight:normal;margin-bottom:15px;">&emsp;(c)&emsp;The packing, transport cost of freight to the wharf, and terminal handling charges a
                                            re included in the invoice value.</p>

                                        </div>

                                        <table class="table table-bordered  table-sm" style="width:100%;">
                                            <tbody>
                                                <tr>
                                                    <td colspan="6" style="border:1px solid white;height:0px;border-bottom:1px solid black;">
                                                         <p style="font-weight:bold;margin:0;font-size:14px;text-align: center;">Description of Goods: </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;height: 0px;">Item No's</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;height: 0px;">Marks and Numbers</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;height: 0px;">CTN QTY</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;height: 0px;">Quantity in PCS</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;height: 0px;">Description</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;height: 0px;">Number & Days of Invoices</td>

                                                </tr>
                                               <tr v-for="(item, index) in data.export_po" :key="index">
                                                    <td style="vertical-align: top;text-align:center;height: 0px;font-weight:normal">{{ index+1 }}</td>
                                                    <td style="vertical-align: top;text-align:center;height: 0px;font-weight:normal">PO # {{item.po_no }} </td>

                                                    <td style="vertical-align: top;text-align:center;height: 0px;font-weight:normal">{{item.carton_qty }} </td>
                                                    <td style="vertical-align: top;text-align:center;height: 0px;font-weight:normal">{{ item.inv_qty }} </td>
                                                    <td style="vertical-align: top;text-align:center;height: 0px;font-weight:normal">{{  item.fabric_description}} </td>
                                                    <td style="vertical-align: top;text-align:center;height: 0px;font-weight:normal">INVOICE # {{ data.invoice_no}} DT. {{ data.invoice_date}}</td>
                                               </tr>
                                               <tr >
                                                    <td style="height:0px" colspan="2" ></td>
                                                    <td style="height:0px;text-align:center;">{{data.total_ctn_qty}}</td>

                                                    <td style="height:0px;text-align:center;" >{{data.total_invoice_qty}}</td>
                                                    <td style="height:0px" colspan="2"></td>
                                               </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <footer class="print-footer-part" >
                                        <div class="row" style="border-bottom: 2px solid #000;margin:0;">

                                            <p style="margin:0 10px 0 0;">{{data.hr_unit_name}}</p>

                                        </div>
                                        <div class="row footer-address-section" style="margin:0;">
                                            <div class="col" style="border-right: 2px solid #000;">
                                                <p>Factory:{{data.hr_unit_address}}</p>
                                                <p>{{data.hr_unit_telephone}}</p>
                                                <p>Email:mbmcomm@mbmdhaka.com</p>
                                            </div>
                                            <div class="col">
                                                <p>Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)</p>
                                                <p>Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411</p>
                                                <p>Email:info@mbmdhaka.com</p>
                                            </div>
                                        </div>
                                    </footer>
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
import moment from "moment";
export default {
    name: "LdcReport",
    data() {
        return {
            base_url: window.location.origin,

        };
    },
    props: ["data", "fields"],

    methods: {

        onScroll: function (event) {

        },


        printLDC() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/ldc-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() {

    },
};
</script>
<style scoped>



</style>
