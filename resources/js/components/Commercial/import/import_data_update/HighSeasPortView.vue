<template>
    <div class="panel panel-info">
        <div class="panel-body border">
            <div class="row">
                <div class="col-12">
                    <h3 class="border-left-heading">
                        Consignment on High Seas :
                    </h3>
                </div>

                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">File</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.file}}</td>
                                    <th style="border: 1px solid #000 !important;">Shipment Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.shipment_date}}</td>
                                    <th style="border: 1px solid #000 !important;">Master BL No</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.master_bL}}</td>
                                    <th style="border: 1px solid #000 !important;">House BL No</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.house_bL}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Feeder Vessel</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.feeder_vessel!=null?inputField.feeder_vessel.vessel_name:""}}</td>
                                    <th style="border: 1px solid #000 !important;">Mother Vessel</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.mother_vessel!=null?inputField.mother_vessel.vessel_name:""}}</td>
                                    <th style="border: 1px solid #000 !important;">LC No</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.lc}}</td>
                                    <th style="border: 1px solid #000 !important;">Port of Loading</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.loading_port!=null?inputField.loading_port.port_name:""}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Goods Shipped By</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.shipped_by}}</td>
                                    <th style="border: 1px solid #000 !important;">Doc Type</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.doc_type}}</td>
                                    <th style="border: 1px solid #000 !important;">Docoument Received Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.doc_recv_date}}</td>
                                    <th style="border: 1px solid #000 !important;">Vsl of Outer</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.outer_vsl}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Priority</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.priority}}</td>
                                    <th style="border: 1px solid #000 !important;">Supplier</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.supplier}}</td>
                                    <th style="border: 1px solid #000 !important;">Bank Sub. Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.bank_sub_date}}</td>
                                    <th style="border: 1px solid #000 !important;">ETA. Bangladesh</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.eta_ctg}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Document Dsp</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.document_dsp}}</td>
                                    <th style="border: 1px solid #000 !important;">Orig/Shipping Guarantee</th>
                                    <td style="border: 1px solid #000 !important;">
                                        <span v-if="inputField.orig_s_g==1">Original</span>
                                        <span v-if="inputField.orig_s_g==0">Shipping Guarantee</span>
                                    </td>
                                    <th style="border: 1px solid #000 !important;">Shipping Guarantee No</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.sg_no}}</td>
                                    <th style="border: 1px solid #000 !important;">Shipping Guarantee date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.sg_date}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">PKG</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.pkg}}</td>
                                    <th style="border: 1px solid #000 !important;">Weight(KG)</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.weight}}</td>
                                    <th style="border: 1px solid #000 !important;">CBM</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.cbm}}</td>
                                    <th style="border: 1px solid #000 !important;">Vessel Berth</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.vsl_berth}}</td>
                                </tr>

                                <tr v-if="Fabric_field">
                                    <th style="border: 1px solid #000 !important;">Consignment Value</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.pkg_value}}</td>
                                    <th style="border: 1px solid #000 !important;">Currency</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.pkg_currency_id!=null? portData.currencyList[inputField.pkg_currency_id]:''}}</td>
                                    <th style="border: 1px solid #000 !important;">Fab Qty</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.fab_qty}}</td>
                                    <th style="border: 1px solid #000 !important;">Fab UOM</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.f_uom!=null? inputField.f_uom.measurement_short_name: "" }}</td>
                                </tr>

                                <tr v-if="Accessories_field">
                                    <th style="border: 1px solid #000 !important;">Consignment Value</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.pkg_value}}</td>
                                    <th style="border: 1px solid #000 !important;">Currency</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.pkg_currency_id!=null? portData.currencyList[inputField.pkg_currency_id]:''}}</td>
                                    <th style="border: 1px solid #000 !important;">Acc Qty</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.acc_qty}}</td>
                                    <th style="border: 1px solid #000 !important;">Acc UOM</th>
                                    <td style="border: 1px solid #000 !important;">
                                        {{inputField.acc_uom!=null? inputField.acc_uom.measurement_short_name: "" }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h3 class="border-left-heading">
                        Container Information :
                    </h3>
                </div>
                <div class="col-12">
                    <h6>
                        <b>FCL/LCL :</b>
                        <span v-if="inputField.fcl_lcl==1">FCL</span>
                        <span v-if="inputField.fcl_lcl==0">LCL</span>
                    </h6>
                </div>
                <div class="col-6">
                    <table class="table table-hover table-sm table-bordered" style="text-align: center;">
                        <thead>
                            <tr>
                                <th style="border: 1px solid #000 !important;">Container</th>
                                <th style="border: 1px solid #000 !important;">Size</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(
                                                container_data, index
                                            ) in inputField.container"
                                :key="index"
                            >
                                <td style="border: 1px solid #000 !important;">
                                    {{container_data.container_name}}
                                </td>
                                <td style="border: 1px solid #000 !important;">
                                    {{container_data.container_size}}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row" v-if="inputField.vsl_berth">
                <div class="col-12">
                    <h3 class="border-left-heading">
                        Consignment on Port :
                    </h3>
                </div>

                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">File</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.file}}</td>
                                    <th style="border: 1px solid #000 !important;">Feeder Vessel</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.vessel_name!=null? inputField.feeder_vessel.vessel_name: ""}}</td>
                                    <th style="border: 1px solid #000 !important;">ETA. Bangladesh</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.eta_ctg}}</td>
                                    <th style="border: 1px solid #000 !important;">Document Submission To Bank</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.doc_sub_date}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">LC No</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.lc}}</td>
                                    <th style="border: 1px solid #000 !important;">Document Dsp</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.document_dsp}}</td>
                                    <th style="border: 1px solid #000 !important;">Vessel Berth</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.vsl_berth}}</td>
                                    <th style="border: 1px solid #000 !important;">Noting</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.noting}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Value</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.value}}</td>
                                    <th style="border: 1px solid #000 !important;">Container Unstaff Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.container_unstaff_date}}</td>
                                    <th style="border: 1px solid #000 !important;">Goods Unstaff Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.goods_unstaff_date}}</td>
                                    <th style="border: 1px solid #000 !important;">Assessment</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.assessment}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Bank</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.bank}}</td>
                                    <th style="border: 1px solid #000 !important;">Examine</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.examine}}</td>
                                    <th style="border: 1px solid #000 !important;">Delivery</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.delivery}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Doc Type</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.doc_type}}</td>
                                    <th style="border: 1px solid #000 !important;">Doc Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.doc_date}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Shipping Guarantee No</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.sg_no}}</td>
                                    <th style="border: 1px solid #000 !important;">Shipping Guarantee Date</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.sg_date}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Orig/Shipping Guarantee</th>
                                    <td style="border: 1px solid #000 !important;">
                                        <span v-if="inputField.orig_s_g==1">Original</span>
                                        <span v-if="inputField.orig_s_g==0">Shipping Guarantee</span>
                                    </td>
                                    <th style="border: 1px solid #000 !important;">Priority</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.priority}}</td>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #000 !important;">Port of Loading</th>
                                    <td style="border: 1px solid #000 !important;">{{inputField.loading_port!=null?inputField.loading_port.port_name:""}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>
</template>

<script>
    export default {
        name: "Consignment_On_Port",
        data() {
            return {
                dialog: false,
                portData: [],
                inputField: {
                    import_master_id: "",
                    feeder_vessel: "",
                    doc_type: "",
                    acc_currency: "",
                    orig_s_g: "",
                    loading_port: "",
                    priority: "",
                },
                Accessories_field: false,
            };
        },

        props: ["data"],

        mounted() {
            // console.log('hi');
        },
        created() {
            ///port
            this.portData = this.data;
            this.inputField.pkg_value = this.portData.import_master.pkg_value;

            this.inputField.pkg_currency_id = this.portData.import_master.pkg_currency_id;
            this.inputField.import_master_id = this.portData.import_master.id;
            this.inputField.file = this.portData.btb_list.file_no;
            this.inputField.lc = this.portData.btb_list.lc_number;
            this.inputField.value = parseFloat(this.portData.import_master.acc_value ? this.portData.import_master.acc_value : 0) + parseFloat(this.portData.import_master.fab_value ? this.portData.import_master.fab_value : 0);

            this.inputField.vsl_berth = this.portData.import_master.vsl_berth;
            this.inputField.priority = this.portData.import_master.priority;
            this.inputField.sg_no = this.portData.import_master.sg_no;
            this.inputField.orig_s_g = this.portData.import_master.orig_s_g ? parseInt(this.portData.import_master.orig_s_g) : "";
            this.inputField.loading_port = this.portData.portList != 0 ? this.portData.portList : "";

            this.inputField.sg_date = this.portData.import_master.sg_date;
            this.inputField.doc_sub_date = this.portData.import_master.doc_sub_date;
            this.inputField.container_unstaff_date = this.portData.import_master.container_unstaff_date;
            this.inputField.goods_unstaff_date = this.portData.import_master.goods_unstaff_date;
            this.inputField.noting = this.portData.import_master.noting;
            this.inputField.assessment = this.portData.import_master.assessment;
            this.inputField.examine = this.portData.import_master.examine;
            this.inputField.delivery = this.portData.import_master.delivery;
            this.inputField.factory_arrival = this.portData.import_master.factory_arrival;
            this.inputField.eta_ctg = this.portData.import_master.eta_ctg;
            this.inputField.bank = this.portData.btb_list.bank_short_name;
            this.inputField.document_dsp = this.portData.import_master.document_dsp;
            this.inputField.feeder_vessel = this.portData.import_master.vessel_id_1;
            this.inputField.doc_type = this.portData.import_master.doc_type;
            this.inputField.doc_date = this.portData.import_master.transp_doc_date;

            ///seas

            this.inputField.supplier = this.portData.btb_list.sup_name;
            this.inputField.shipped_by = this.portData.btb_list.sup_name;
            if (this.portData.btb_list.sup_code) {
                this.inputField.shipped_by += "(" + this.portData.btb_list.sup_code + ")";
            }
            this.inputField.eta_ctg = this.portData.import_master.eta_ctg;

            this.inputField.document_dsp = this.portData.import_master.document_dsp;

            this.inputField.shipment_date = this.portData.import_master.transp_doc_date;
            this.inputField.outer_vsl = this.portData.import_master.outer_vsl;
            this.inputField.pkg = this.portData.import_master.package;
            this.inputField.orig_s_g = this.portData.import_master.orig_s_g ? parseInt(this.portData.import_master.orig_s_g) : "";

            this.inputField.bank_sub_date = this.portData.import_master.bank_sub_date;
            this.inputField.sg_no = this.portData.import_master.sg_no;
            this.inputField.feeder_vessel = this.portData.feeder_vessel;
            this.inputField.mother_vessel = this.portData.mother_vessel;
            this.inputField.fcl_lcl = this.portData.import_master.fcl ? parseInt(this.portData.import_master.fcl) : "";
            this.inputField.doc_type = this.portData.import_master.doc_type;
            this.inputField.weight = this.portData.import_master.weight;
            this.inputField.cbm = this.portData.import_master.cubic_measurement;
            this.inputField.master_bL = this.portData.import_master.transp_doc_no1;
            this.inputField.house_bL = this.portData.import_master.transp_doc_no2;
            this.inputField.fab_qty = this.portData.import_master.fab_qty;
            this.inputField.fab_value = this.portData.import_master.fab_value;
            this.inputField.f_uom = this.portData.fab_uom;
            this.inputField.f_currency = this.portData.f_currency;
            this.inputField.acc_qty = this.portData.import_master.acc_qty;
            this.inputField.acc_uom = this.portData.acc_uom;

            this.inputField.acc_value = this.portData.import_master.acc_value;
            this.inputField.acc_currency = this.portData.acc_currency;
            this.inputField.container = this.portData.import_child_container;
            this.Fabric_field = this.portData.fab_item;
            this.Accessories_field = this.portData.acc_item;
            this.inputField.doc_recv_date = this.portData.import_master.doc_recv_date;
        },
        computed: {},
        methods: {
            save() {
                try {
                    axios.post("/comm/import/import-data-update/consignment/port/" + this.inputField.import_master_id, this.inputField).then(function (response) {
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href = window.location.origin + "/comm/import/import-data-update/consignment/list";
                            }, 500);
                        }

                        $.notify(response.data.message, response.data.type);
                    });
                } catch (e) {
                    console.log(e);
                }
            },
        },
    };
</script>
<style>
    .select-data .vs__selected-options {
        white-space: nowrap;
        flex-wrap: nowrap;
        overflow: hidden;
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
</style>
