<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5); font-size: 7px !important;" 
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important; font-size: 7px !important;" >
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back to List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Challan View
                    </h5>
                    <v-spacer></v-spacer>
                    <button
                        type="button"
                        class="btn btn-sm btn-primary"
                        @click="printFunction()"
                        data-toggle="tooltip"
                        data-placement="top"
                        title=""
                        data-original-title="Print Report"
                        style="font-size: 10px"
                    >
                        <i class="las la-print"></i>
                    </button>

                    <button
                        type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="close"
                        @click="$emit('hideModal', '')"
                    >
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px;    padding: 9px 0px 1px !important;">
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
                                <img
                                    class="unit-logo"
                                    style="height: 60px"
                                    :src="
                                        '../../..' +
                                        resultData.master_data
                                            .factory_information.hr_unit_logo
                                    "
                                    :alt="
                                        resultData.master_data
                                            .factory_information
                                            .hr_unit_short_name
                                    "
                                />
                            </div>
                        </div>

                        <table
                            class="w-100"
                            style="display: table; line-height: 19px"
                        >
                            <tr>
                                <td style="width: 50%;font-size: 7px !important;">
                                    Factory Address :<br />
                                    {{
                                        resultData.master_data
                                            .factory_information.hr_unit_name
                                    }}<br />{{
                                        resultData.master_data
                                            .factory_information
                                            .hr_unit_address
                                    }}<br />
                                    {{
                                        resultData.master_data
                                            .factory_information
                                            .hr_unit_telephone
                                    }}
                                </td>
                                <td
                                    style="
                                        width: 50%;
                                        border-left: 1px solid;
                                        padding-left: 35px;
                                        font-size: 7px !important;
                                    "
                                >
                                    To Address : <br />
                                    {{ resultData.master_data.to_address }}
                                </td>
                            </tr>
                        </table>
                        <p
                            style="
                                text-align: center;
                                margin-top: 12px;
                                font-weight: 800;
                                font-size: 7px !important;
                            "
                        >
                            Delivery Challan
                        </p>
                        <table
                            class="w-100"
                            style="display: table; line-height: 19px; font-size: 7px !important;"
                        >
                            <tr>
                                <td style=" font-size: 7px !important;">
                                    Challan No :
                                    {{ resultData.master_data.challan_no }}
                                </td>
                                <td style=" font-size: 7px !important;">
                                    Driver Name :
                                    {{ resultData.master_data.driver_name }}
                                </td>
                                <td style=" font-size: 7px !important;">
                                    Shiping Mode :
                                    {{
                                        resultData.master_data
                                            .shipping_mode_name
                                    }}
                                </td>
                            </tr>
                            <tr>
                                <td style=" font-size: 7px !important;">
                                    Transport Name :
                                    {{ resultData.master_data.transport_name }}
                                </td>
                                <td style=" font-size: 7px !important;">
                                    Drever Licence No :
                                    {{ resultData.master_data.licence_no }}
                                </td>
                                <td style=" font-size: 7px !important;">
                                    Challan Date :
                                    {{ resultData.master_data.challan_date }}
                                </td>
                            </tr>
                            <tr>
                                <td style=" font-size: 7px !important;">
                                    Lock No :
                                    {{ resultData.master_data.lock_no }}
                                </td>
                                <td style=" font-size: 7px !important;">
                                    Driver Contact No :
                                    {{ resultData.master_data.contact }}
                                </td>
                                <td style=" font-size: 7px !important;">
                                    Vechicle No :
                                    {{ resultData.master_data.vehicle_no }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" style=" font-size: 7px !important;">
                                    Destination :
                                    {{ resultData.master_data.destination }}
                                </td>
                            </tr>
                        </table>
                        <table
                            v-if="resultData.master_data.challan_type == 0"
                            class="table table-sm table-bordered table-hover mt-2"
                            style="display: table"
                        >
                            <thead>
                                <tr style="background: aliceblue">
                                    <th scope="col" style=" font-size: 7px !important;">SL#</th>
                                    <th scope="col" style=" font-size: 7px !important;">Order No</th>
                                    <th scope="col" style=" font-size: 7px !important;">Invoice</th>
                                    <th scope="col" style=" font-size: 7px !important;">Buyer</th>
                                    <th scope="col" style=" font-size: 7px !important;">Style No</th>
                                    <th scope="col" style=" font-size: 7px !important;">Description</th>
                                    <th scope="col" style=" font-size: 7px !important;">Po NO</th>
                                    <th scope="col" style=" font-size: 7px !important;">Color</th>
                                    <th scope="col" style=" font-size: 7px !important;">Country</th>
                                    <th scope="col" style=" font-size: 7px !important;">Shift Qty</th>
                                    <th scope="col" style=" font-size: 7px !important;">Carton Qty</th>
                                    <th scope="col" style=" font-size: 7px !important;">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td
                                        colspan="11"
                                        style="text-align: center"
                                        v-if="resultData.child_data.length == 0"
                                    >
                                        No Po Found
                                    </td>
                                </tr>
                                <tr
                                    v-for="(
                                        order_item, index
                                    ) in resultData.child_data"
                                    :key="index"
                                >
                                    <td style=" font-size: 7px !important;">{{ index + 1 }}</td>
                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.order_code }}
                                    </td>
                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.invoice }}
                                    </td>
                                    <td style=" font-size: 7px !important;">
                                        {{ resultData.master_data.b_name }}
                                    </td>
                                    <td style=" font-size: 7px !important;"> {{ order_item.stl_no }}</td>
                                    <td style=" font-size: 7px !important;">{{ order_item.stl_description }}</td>
                                    <td style=" font-size: 7px !important;">{{ order_item.po_no }}</td>
                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.clr_name }}
                                    </td>
                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.cnt_name }}
                                    </td>

                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.shift_qty }}
                                    </td>
                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.carton_qty }}
                                    </td>

                                    <td style=" font-size: 7px !important;">
                                        {{ order_item.remarks }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7"></td>
                                    <td style=" font-size: 7px !important;">Total</td>
                                    <td style=" font-size: 7px !important;">{{ total_shift_qty }}</td>
                                    <td style=" font-size: 7px !important;">{{ total_carton_qty }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <table
                            v-if="resultData.master_data.challan_type == 1"
                            class="table table-sm table-bordered table-hover mt-2"
                            style="display: table"
                        >
                            <thead>
                                <tr style="background: aliceblue">
                                    <th scope="col" style=" font-size: 7px !important;">SL#</th>
                                    <th scope="col" style=" font-size: 7px !important;">Item</th>
                                    <th scope="col" style=" font-size: 7px !important;">Order No</th>
                                    <th scope="col" style=" font-size: 7px !important;">Buyer</th>
                                    <th scope="col" style=" font-size: 7px !important;">Style No</th>
                                    <th scope="col" style=" font-size: 7px !important;">Description</th>
                                    <th scope="col" style=" font-size: 7px !important;">Po NO</th>
                                    <th scope="col" style=" font-size: 7px !important;">Color</th>
                                    <th scope="col" style=" font-size: 7px !important;">Country</th>
                                    <th scope="col" style=" font-size: 7px !important;">Shift Qty</th>
                                    <th scope="col" style=" font-size: 7px !important;">Carton Qty</th>
                                    <th scope="col" style=" font-size: 7px !important;">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td
                                        colspan="11"
                                        style="text-align: center"
                                        v-if="resultData.child_data.length == 0"
                                    >
                                        No Po Found
                                    </td>
                                </tr>
                                <tr
                                    v-for="(
                                        order_item, index
                                    ) in resultData.child_data"
                                    :key="index"
                                >
                                    <td>{{ index + 1 }}</td>
                                    <td>
                                        {{ order_item.item_name }}
                                    </td>
                                    <td>
                                        {{ order_item.order_code }}
                                    </td>

                                    <td>
                                        {{ resultData.master_data.b_name }}
                                    </td>
                                    <td>{{ order_item.stl_no }}</td>
                                    <td>{{ order_item.stl_description }}</td>
                                    <td>{{ order_item.po_no }}</td>
                                    <td>
                                        {{ order_item.clr_name }}
                                    </td>
                                    <td>
                                        {{ order_item.cnt_name }}
                                    </td>

                                    <td>
                                        {{ order_item.shift_qty }}
                                    </td>
                                    <td>
                                        {{ order_item.carton_qty }}
                                    </td>

                                    <td>
                                        {{ order_item.remarks }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7"></td>
                                    <td style=" font-size: 7px !important;">Total</td>
                                    <td>{{ total_shift_qty }}</td>
                                    <td>{{ total_carton_qty }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="w-100 footer-part">
                            <ul style="line-height: 26px">
                                <li style=" font-size: 7px !important;">Sample</li>
                                <li style=" font-size: 7px !important;">Gum Tape</li>
                                <li style=" font-size: 7px !important;">Empty Ctn =</li>
                                <li style=" font-size: 7px !important;">Ok to shift Certificate</li>
                            </ul>
                            <table
                                class="w-100"
                                style="
                                    display: table;
                                    text-align: center;
                                    margin-top: 50px;
                                "
                            >
                                <tr>
                                    <td style=" font-size: 7px !important;">Receive By</td>
                                    <td style=" font-size: 7px !important;">Check By</td>
                                    <td style=" font-size: 7px !important;">Authorised By</td>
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
    props: ["data"],
    data() {
        return {
            resultData: null,
            total_shift_qty: null,
            total_carton_qty: null,
        };
    },
    created() {
        this.loader = false;
        this.resultData = this.data.value;
        Object.entries(this.resultData.child_general_data).forEach(
            ([key, value]) => {
                this.resultData.child_data.push({
                    id: value.id,
                    item: value.mr_cat_item_id,
                    item_name: value.item_name,
                    po_no: value.po_no,
                    order_code: value.order_code,
                    stl_no: value.stl_no,
                    stl_description: value.stl_description,
                    clr_name: value.clr_name,
                    po_qty: value.po_qty,
                    shift_qty: value.shift_qty,
                    carton_qty: value.carton_qty,
                    uom: value.uom_id,
                    invoice: value.invoice,
                    remarks: value.remarks,
                });
            }
        );
        if (this.resultData.child_data.length != 0) {
            Object.entries(this.resultData.child_data).forEach(
                ([key, value]) => {
                    if (value.shift_qty) {
                        this.total_shift_qty += parseFloat(value.shift_qty);
                    }
                    if (value.carton_qty) {
                        this.total_carton_qty += parseFloat(value.carton_qty);
                    }
                }
            );
        }
    },
    computed: {},
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
};
</script>

<style scoped></style>
