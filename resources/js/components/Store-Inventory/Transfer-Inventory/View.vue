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
                    <button type="button" class="btn btn-sm btn-primary" @click="printFunction()" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                        <i class="las la-print"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-success" @click="printExcelFunction()" data-toggle="tooltip"
                        data-placement="top" title="Print Excel Report" data-original-title="Print Excel Report" style="font-size: 14px; margin-left: 6px;">
                        <i class="las la-file-excel"></i>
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
                    <div class="px-4" v-else id="printArea">
                        <div class="d-flex flex-row-reverse">
                            <div>
                                <img class="unit-logo" style="height: 60px"
                                    :src="'../../..' + unit.from_unit_logo"
                                    :alt="unit.from_unit_name" />
                            </div>
                        </div>

                        <table class="w-100"
                            style="display: table; line-height: 19px; font-weight: 600; font-size: 14px;">
                            <tr>
                                <td style="width: 50%">
                                    Factory Address :<br />
                                    {{
                                            unit.from_unit_name
                                    }}
                                    <br />
                                    {{
                                            unit.from_unit_address
                                    }}
                                </td>
                                <td style="
                                        width: 50%;
                                        border-left: 1px solid;
                                        padding-left: 35px;
                                    ">
                                    To Address : <br />
                                    {{ unit.to_unit_name }} <br />
                                    {{ unit.to_unit_address }}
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

                        <table class="w-100 border-none" style="display: table; line-height: 19px" >
                            <tr>
                                <td style="font-weight: 800;">
                                    Challan No :
                                    {{ item.challan_no }}
                                </td>
                                <td style="font-weight: 800;">
                                    Transferred Challan No :
                                    {{ item.store_challan_no }}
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
                                    Drever Licence No :
                                    {{ item.licence_no }}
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
                                    Destination :
                                    {{ item.destination }}
                                </td>
                                <td>
                                    Vechicle No :
                                    {{ item.vehicle_no }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    PI No. :
                                    {{ item.pi_no }}
                                </td>

                                <td colspan="2">
                                    Style No. :
                                    {{ item.stl_no }}
                                </td>
                            </tr>
                        </table>
                        <table class="table table-sm table-bordered mt-2" style="width:100%;" :border="view_type === 'excel' ? 1 : 0">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl</th>
                                    <th class="text-center">Roll No.</th>
                                    <th class="text-center">Supplier Roll No.</th>
                                    <th class="text-center">Order</th>
                                    <th class="text-center">Style</th>
                                    <th class="text-center">Color</th>
                                    <th class="text-center">Qty (Yds)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="item.rolls.length > 0">
                                    <template v-for="(rollList,i) in item.rolls">
                                        <tr v-for="(roll,j) in Object.values(rollList)" :key="i+'_'+j">
                                            <td class="text-center">{{(i * 50) + (j+1)}}</td>
                                            <td class="text-center">{{roll.roll_no}}</td>
                                            <td class="text-center">{{roll.sup_roll_no}}</td>
                                            <td class="text-center">{{roll.order_code}}</td>
                                            <td class="text-center">{{roll.stl_no}}</td>
                                            <td class="text-center">{{roll.clr_name}}</td>
                                            <td class="text-center">{{roll.transfer_qty ?? roll.inv_yds}}</td>
                                        </tr>
                                    </template>
                                    <tr>
                                        <td colspan="6" style="text-align: right;"><b>Total</b></td>
                                        <td style="text-align: center;"><b>{{ item.total_roll_qty }}</b></td>
                                    </tr>
                                </template>
                                <template v-else><tr><td colspan="7" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>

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
    name: "Challan_View",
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
        axios
            .get("/store_inventory/transfer-inventory/" + this.id)
            .then((response) => {
                this.loader = false;
                this.item = response.data;
                const from_unit = this.$parent.attributes.units.find(u => parseInt(u.hr_unit_id) === parseInt(this.item.from_unit_id));
                const to_unit = this.$parent.attributes.units.find(u => parseInt(u.hr_unit_id) === parseInt(this.item.to_unit_id));
                this.unit = {
                    from_unit_name: from_unit.hr_unit_name,
                    from_unit_address: from_unit.hr_unit_address,
                    from_unit_logo: from_unit.hr_unit_logo,
                    to_unit_name: to_unit.hr_unit_name,
                    to_unit_address: to_unit.hr_unit_address
                }
            });
    },
    computed: {},
    methods: {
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
