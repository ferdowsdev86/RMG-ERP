<template>
    <div class="panel panel-info">
        <div class="row mt-1">
            <div class="col-10"></div>

            <div class="col-2 text-center">
                <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printFunction()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                    <i class="las la-print"></i>
                </button>
            </div>
        </div>

        <div class="panel-body" id="printArea">
            <u><h2 class="text-center">FOC Details</h2></u>
            <h5 class="text-center" style="width: auto;">FILE # {{ this.data.files[0].file_no }}</h5>
            <div class="row mt-2">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless table-hover">
                            <tbody>
                                <tr style="height: 35px !important;">
                                    <th style="text-align: left !important; width: 33.33%;padding:0px;">
                                        <span style="width: 200px !important; border: 1px solid #b7b5b5 !important; padding: 5px !important; font-size: 14px; font-weight: bold;">
                                            {{ data.import_foc.mcat_id == 1 ? "FAB" : data.import_foc.mcat_id == 2 ? "ACC" : "" }}
                                        </span>
                                    </th>
                                    <th style="text-align: center; width: 33.33%;">
                                        <span style="width: 200px !important; border: 1px solid #b7b5b5 !important; padding: 5px !important; font-size: 14px; font-weight: bold;">{{data.import_foc.ship_mode}}</span>
                                    </th>
                                    <th style="text-align: right !important; width: 33.33%;padding:0px;">
                                        <span style="width: 200px !important; border: 1px solid #b7b5b5 !important; padding: 5px !important; font-size: 14px; font-weight: bold;">FREIGHT : {{ data.import_foc.freight }}</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #b7b5b5 !important; text-align: center;">{{data.sales_contract_wise_file[0].short_code}}</th>
                                    <th style="border: 1px solid #b7b5b5 !important; text-align: center;">{{data.foc_items[0].foc_no}}</th>
                                    <th style="border: 1px solid #b7b5b5 !important; text-align: center;">{{data.booking_id}}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12">
                    <table class="table table-sm table-borderless table-hover">
                        <tbody>
                            <!-- <tr v-if="!epz_ship_mode"> -->
                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important;">SALES&nbsp;CONTACT</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{data.import_foc.lc_contract_no}}</td>
                            </tr>
                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important;">NAME&nbsp;OF&nbsp;SUPPLIER</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{data.import_foc.sup_name}}</td>
                                <th style="border: 1px solid #b7b5b5 !important;">INVOICE&nbsp;NO</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{data.import_foc.invoice_no}}</td>
                            </tr>

                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important;">DOCUMENT&nbsp;TYPE</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{data.import_foc.doc_type}}</td>
                                <th style="border: 1px solid #b7b5b5 !important;">VALUE</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{data.import_foc.value}}</td>
                            </tr>

                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important;">FOC&nbsp;DOCUMENTARY&nbsp;RCV&nbsp;DT:</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{data.import_foc.doc_date }}</td>
                                <th style="border: 1px solid #b7b5b5 !important;">CURRENCY</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{data.import_foc.currency_name}}</td>
                            </tr>

                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important;">ITEM</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{data.foc_data[0].item_name}}</td>
                                <th style="border: 1px solid #b7b5b5 !important;">WEIGHT</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{data.import_foc.weight }}</td>
                            </tr>
                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important;">PACKAGE&nbsp;QUANTITY</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{data.import_foc.package}}</td>
                                <th style="border: 1px solid #b7b5b5 !important;">CBM</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{data.import_foc.cbm}}</td>
                            </tr>
                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important; width: 20%;">INVOICE&nbsp;DATE</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important; width: 35%;">&nbsp;{{ data.import_foc.invoice_date }}</td>
                                <th style="border: 1px solid #b7b5b5 !important; width: 15%;">UOM</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important; width: 15%;">&nbsp;{{data.foc_data[0].uom_name}}</td>
                            </tr>
                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important; width: 20%;">HBL&nbsp;NO</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important; width: 35%;">&nbsp;{{data.import_foc.hbl_no}}</td>
                                <th style="border: 1px solid #b7b5b5 !important; width: 15%;">MBL&nbsp;NO</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important; width: 15%;">&nbsp;{{data.import_foc.bl_no}}</td>
                            </tr>
                            <tr>
                                <th style="border: 1px solid #b7b5b5 !important; width: 20%;">SHIP&nbsp;CO</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important; width: 35%;">&nbsp;{{data.import_foc.ship_co}}</td>
                                <th style="border: 1px solid #b7b5b5 !important; width: 15%;">MBL&nbsp;DATE</th>
                                <td style="text-align: left; border: 1px solid #b7b5b5 !important; width: 15%;">&nbsp;{{data.import_foc.bl_date}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <u>
                        <h4 class="border-left-heading">
                            ITEM DETAILS :
                        </h4>
                    </u>
                </div>

                <div class="col-12">
                    <table class="table table-sm table-borderless table-hover" border="1">
                        <thead>
                            <tr>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Style</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Item</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Description</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Color</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Article</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Garment's Qty</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Unit Price</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">QTY</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">UOM</th>
                                <th style="border: 1px solid #b7b5b5;text-align:center;">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="focItem in data.foc_data" :key="focItem.id">
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.stl_no }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.item_name }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.description }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.color_name }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.article_name }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.garments_qty }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.unit_price }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.qty }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.uom_name }}</td>
                                <td style="border: 1px solid #b7b5b5;text-align:center;">{{ focItem.value }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <u>
                        <h4 class="border-left-heading">
                            VESSEL INFORMATION :
                        </h4>
                    </u>
                </div>

                <div class="col-12">
                    <table class="table table-sm table-borderless table-hover">
                        <tbody>
                            <!-- <tr v-if="!epz_ship_mode"> -->
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="1">SHIPPING COMPANY</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{data.import_foc.ship_co || ''}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="1">M.VESSEL & VOYAGE NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{data.import_foc.mother_vessel_name!=null?data.import_foc.mother_vessel_name:''}}&nbsp;{{data.import_foc.mother_voyage_no}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="1">F.VESSEL & VOYAGE NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{data.import_foc.feeder_vessel_name!=null?data.import_foc.feeder_vessel_name:''}}&nbsp;{{data.import_foc.feeder_voyage_no}}
                                </th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 24.66%;">ETA&nbsp;BANGLADESH</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 16.66%;">{{data.import_foc.eta_ctg || ''}}</th>
                                <th style="text-align: center; border: 1px solid #b7b5b5 !important; width: 19.66%;">UNSTUFF</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 19.66%;">{{data.import_foc.container_unstuff_date || ''}}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12 mt-5">
                    <table class="table table-sm table-borderless table-hover">
                        <tbody>
                            <tr>
                                <th style="text-align: left;"><span style="border-top: 1px solid black; font-size: 12px;">DOCUMENTS ENTRY BY</span></th>
                                <th style="text-align: right;"><span style="border-top: 1px solid black; font-size: 12px;">DOCUMENTS CHECKED BY</span></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>

    <!-- /.page-content -->
</template>

<script>
    import SimplePrint from "simple-print";
    export default {
        name: "FOCDetails",
        data() {
            return {
                url: window.location.origin,
                epz_ship_mode: true,
                doc_date: "B.L. Date",
                dialog: false,
                pi_dialog: false,
                pi_dialog_header_title: "",
                pi_dialog_done_btn_for_add: false,
                pi_dialog_done_btn_for_edit: false,
                pi_field_edit_index: false,
                resultData: [],
                port_list: [],
                pi_information: [],
                totalQtyCheck: false,
                totalPiInputedQtyCheck: false,
                totalPiValue: "",
                totalPiQuantity: 0,
                total_inputed_qty: 0,
                inputField: {
                    import_master_id: "",
                    f_uom: "",
                    f_currency: "",
                    acc_uom: "",
                    acc_currency: "",
                    import_code: "",
                    ilc_nbr: "",
                    country: "",
                    port: "",
                    ship_mode: "",
                    ship_co: "",
                    freight: "",
                    doc_type: "",
                    feeder_vessel: "",
                    mother_vessel: "",
                    rcv_date: "",
                    transport_doc_no: "",
                    transport_doc_ref: "",
                    transport_doc_date: "",
                    weight: "",
                    cbm: "",
                    package: "",
                    mother_voyage_no: "",
                    feeder_voyage_no: "",
                    fab_qty: "",
                    f_value: "",
                    acc_qty: "",
                    acc_value: "",
                    fcl: "",
                    pi: [],
                    container: [],
                },
                pi_input: [
                    {
                        inv_no: "",
                        inv_date: "",
                        pi_no: "",
                        u_price: "",
                        f_qty: "",
                        value: "",
                    },
                ],
                port_list_single: "",
                query: "",
                selected: false,
                selected_pi_no: "",
                suggestions: { data: [] },
                Fabric_field: false,
                Accessories_field: false,
            };
        },

        props: ["data"],
        mounted() {},
        created() {},
        computed: {},
        methods: {
            printFunction() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/foc-report.css"],
                });
                print.render(document.getElementById("printArea"));
            },
        },
    };
</script>
<style>
    .consignment-pi-table .v-select.select-data.vs--single.vs--searchable {
        width: 95px;
    }

    .select-data .vs__selected-options {
        white-space: nowrap;
        flex-wrap: nowrap;
        overflow: hidden;
    }
    .consignment-pi-table {
        padding-top: 15px;
        padding-left: 15px;
        padding-right: 15px;
    }
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type="number"] {
        -moz-appearance: textfield;
    }

    #autosuggest__input {
        outline: none;
        position: relative;
        display: block;
        border: 1px solid #616161;
        padding: 10px;
        width: 100%;
        box-sizing: border-box;
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
    }

    #autosuggest__input.autosuggest__input-open {
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
    }

    .autosuggest__results-container {
        position: relative;
        width: 100%;
    }

    .autosuggest__results {
        font-weight: 300;
        margin: 0;
        position: absolute;
        z-index: 10000001;
        width: 100%;
        border: 1px solid #e0e0e0;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
        background: white;
        padding: 0px;
    }

    .autosuggest__results ul {
        list-style: none;
        padding-left: 0;
        margin: 0;
    }

    .autosuggest__results .autosuggest__results-item {
        cursor: pointer;
        padding: 15px;
    }

    #autosuggest ul:nth-child(1) > .autosuggest__results_title {
        border-top: none;
    }

    .autosuggest__results .autosuggest__results_title {
        color: gray;
        font-size: 11px;
        margin-left: 0;
        padding: 15px 13px 5px;
        border-top: 1px solid lightgray;
    }

    .autosuggest__results .autosuggest__results-item:active,
    .autosuggest__results .autosuggest__results-item:hover,
    .autosuggest__results .autosuggest__results-item:focus,
    .autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
        background-color: #f6f6f6;
    }
    .autosuggest__results ul {
        height: 200px;
        overflow: auto;
    }
</style>