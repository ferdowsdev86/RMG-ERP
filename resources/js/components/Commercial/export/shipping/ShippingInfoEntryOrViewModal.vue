<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModalview')" data-toggle="tooltip"
                        data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Shipping Info - {{  resultData.value.invoice_no }}
                    </h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModalview', '')">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 40px">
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
                        <div class="col-sm-12 py-0">
                            <div class="panel-body py-0" id="printArea">

                                <div class="tab-content" id="myTabContent">
                                    <!-- start export document vessel -->

                                    <div class="row">
                                        <div class="col-12">
                                            <h3 class="border-left-heading">
                                                Export Document:
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered table-hover">

                                                <tbody>
                                                    <tr>
                                                        <th>Ex-Factory Date</th>
                                                        <td>{{ inputField.ex_factory_date }}</td>
                                                        <th>Examin Date</th>
                                                        <td>{{ inputField.examine_date }}</td>
                                                        <th>Passbook Vol NO</th>
                                                        <td>{{ inputField.passbook_vol_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Shipping Bill NO</th>
                                                        <td>{{ inputField.shipping_bill_no }}</td>
                                                        <th>Exp Release Date</th>
                                                        <td>{{ inputField.exp_release_date }}</td>
                                                        <th>Passbook Page NO</th>
                                                        <td>{{ inputField.passbook_page_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Shipping Bill Date</th>
                                                        <td>{{ inputField.shipping_bill_date }}</td>

                                                        <th>Shipping Discount</th>
                                                        <td>{{ inputField.shipping_discount }}</td>

                                                    </tr>
                                                    <tr>
                                                        <th>Cus Noting</th>
                                                        <td>{{ inputField.cus_noting }}</td>


                                                    </tr>
                                                    <tr>
                                                        <th>Assessment Date</th>
                                                        <td>{{ inputField.assessment_date }}</td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- end Export Document vessel -->
                                    <!-- start feeder vessel -->
                                    <div class="row">
                                        <div class="col-12">
                                            <h3 class="border-left-heading">
                                                Feeder Vessel:
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered table-hover">
                                                    <tbody>
                                                        <tr>
                                                            <th>Forwarder Name</th>
                                                            <td>{{ inputField.forwarder_name }}</td>
                                                            <th>FCR Date</th>
                                                            <td>{{ inputField.fcr_date }}</td>
                                                            <th>Vessel Sail</th>
                                                            <td>{{ inputField.vessel_sail }}</td>
                                                            <th> Document sub. to buyer</th>
                                                            <td>{{ resultData.value.doc_sub_buyer_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Shipping Company</th>
                                                            <td>
                                                                {{
                                                                        inputField.shipping_co != null ?
                                                                            inputField.shipping_co.short_name : ""
                                                                }}
                                                            </td>
                                                            <th>Vessel Berth</th>
                                                            <td>{{ inputField.vsl_berth }}</td>
                                                            <th>Freight Mode</th>
                                                            <td>{{ inputField.feeder_mode }}</td>
                                                            <th> IC Rec Date</th>
                                                            <td>{{ resultData.value.lc_receive_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Staffing Location</th>
                                                            <td>{{ inputField.staffing_location }}</td>
                                                            <th>B.L. No. of Forwarder</th>
                                                            <td>{{ inputField.bl_no }}</td>
                                                            <th>Freight Amount</th>
                                                            <td>{{ inputField.feeder_amount }}</td>
                                                            <th>Payment sub. DT</th>
                                                            <td>{{ resultData.value.payment_inv_sd_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Staffing Dt.</th>
                                                            <td>{{ inputField.staffing_dt }}</td>
                                                            <th>B.L. date of Forwarder</th>
                                                            <td>{{ inputField.bl_date }}</td>
                                                            <th>Insurance Amount</th>
                                                            <td>{{ resultData.value.insurance_charge }}</td>
                                                            <th>BL Surrender Date</th>
                                                            <td>{{ inputField.bl_surrender_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>FCR No.</th>
                                                            <td>{{ inputField.fcr_no }}</td>
                                                            <th>Feeder Vessel</th>
                                                            <td>{{ resultData.value.feeder_vessel
                                                            }}</td>
                                                            <th>BL Release Date</th>
                                                            <td>{{ inputField.bl_release_date }}</td>
                                                            <th>Eta. Feeder</th>
                                                            <td>{{ inputField.eta_feeder }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Etd. Feeder</th>
                                                            <td>{{ inputField.etd_feeder }}</td>
                                                            <th>Feeder Voyage No</th>
                                                            <td>{{ inputField.feeder_voyage_no }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right" v-if="inputField.vessel_sail_approve_status == 'pending'">
                                            <button type="button" class="btn btn-primary" @click="VesselSailDateApprove">Confirm Vessel Sail Date</button>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <h3 class="border-left-heading">
                                                Mother Vessel:
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">

                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered table-hover">
                                                    <tbody>
                                                        <tr>
                                                            <th>Hub</th>
                                                            <td>{{ inputField.hub != null ? inputField.hub.hub_name : ""
                                                            }}
                                                            </td>
                                                            <th>Mother Vessel</th>
                                                            <td>{{ resultData.value.mother_vessel
                                                            }}</td>
                                                            <th>Etd. Hub</th>
                                                            <td>{{ inputField.etd_hub }}</td>
                                                            <th>Eta. Dest</th>
                                                            <td>{{ inputField.eta_dest }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Mother Voyage No</th>
                                                            <td>{{ inputField.mother_voyage_no }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>



                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <h3 class="border-left-heading">
                                                Container :
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive"
                                                style="  max-height: 250px; width: auto;  padding: 0px 15px; ">
                                                <table class="table table-hover table-sm table-bordered" style="
                                                    text-align: center;
                                                    display: table;
                                                ">
                                                    <thead>
                                                        <tr>

                                                            <th scope="col">
                                                                Container Number
                                                            </th>
                                                            <th scope="col">
                                                                Size
                                                            </th>
                                                            <th scope="col">
                                                                Container SL.
                                                            </th>
                                                            <!-- <th scope="col">
                                                                Quantity
                                                            </th> -->
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr v-for="(
                                                            container_data,
                                                            index
                                                        ) in inputField.container" :key="index">


                                                            <td>
                                                                {{ container_data.container_number }}
                                                            </td>
                                                            <td>
                                                                {{ container_data.container_size }}
                                                            </td>
                                                            <td>
                                                                {{ container_data.container_sl }}

                                                            </td>
                                                            <!-- <td>
                                                                {{ container_data.container_qty }}
                                                            </td> -->
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end feeder vessel -->


                                </div>
                                <!-- Delwar -->
                            </div>




                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Shipping_info_entry_or_update",
    props: ["data"],
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            resultData: [],
            inputField: {
                export_master_id: "",
                hub: null,
                mother_vessel: null,
                feeder_vessel: null,
                shipping_co: null,
                container: [],
                feeder_mode: "",
            },
            feeder_modes: ["Collected", "PMP"],
            import_fabric_from_epz: false,
        };
    },
    created() {
        this.resultData = this.data;
        this.inputField.export_master_id = this.resultData.value.id;
        this.inputField.shipping_co = this.resultData.shipping_company
            ? this.resultData.shipping_company
            : "";
        this.inputField.voyage = this.resultData.value.voyage;
        this.inputField.staffing_dt = this.resultData.value.staffing_date;
        this.inputField.vsl_berth = this.resultData.value.vessel_berth;

        this.inputField.staffing_location =
            this.resultData.value.staffing_location;
        this.inputField.bl_no = this.resultData.value.bl_no;

        this.inputField.mother_vessel = this.resultData.motherVessel
            ? this.resultData.motherVessel
            : "";
        this.inputField.feeder_vessel = this.resultData.feederVessel
            ? this.resultData.feederVessel
            : "";
        this.inputField.vessel_sail = this.resultData.value.vessel_sail;
        this.inputField.vessel_sail_approve_status = this.resultData.value.vessel_sail_approve_status;
        this.inputField.forwarder_name = this.resultData.value.forwarder_name;
        this.inputField.hub = this.resultData.hub
            ? this.resultData.hub
            : "";
        this.inputField.bl_date = this.resultData.value.bl_date;
        this.inputField.etd_hub = this.resultData.value.etd_hub_date;
        this.inputField.eta_dest = this.resultData.value.eta_destination_date;
        this.inputField.fcr_no = this.resultData.value.fcr_no;
        this.inputField.fcr_date = this.resultData.value.fcr_date;
        this.inputField.cus_noting = this.resultData.value.cus_noting;
        this.inputField.assessment_date = this.resultData.value.assessment_date;
        this.inputField.examine_date = this.resultData.value.examine_date;
        this.inputField.exp_release_date =
            this.resultData.value.exp_release_date;
        this.inputField.ex_factory_date = this.resultData.value.ex_factory_date;
        this.inputField.feeder_mode = this.resultData.value.feeder_mode;
        this.inputField.shipping_bill_no =
            this.resultData.value.shipping_bill_no;
        this.inputField.shipping_bill_date =
            this.resultData.value.shipping_bill_date;
        this.inputField.shipping_discount =
            this.resultData.value.shipping_discount;
        this.inputField.passbook_vol_no = this.resultData.value.passbook_vol_no;
        this.inputField.passbook_page_no =
            this.resultData.value.passbook_page_no;
        this.inputField.feeder_amount = this.resultData.value.feeder_amount;
        this.inputField.bl_release_date = this.resultData.value.bl_release_date;
        this.inputField.bl_surrender_date =
            this.resultData.value.bl_surrender_date;
        this.inputField.import_from_epz = this.resultData.value.import_from_epz;
        if (this.inputField.import_from_epz == 1) {
            this.import_fabric_from_epz = true;
        } else {
            this.import_fabric_from_epz = false;
        }

        this.inputField.container = this.resultData.container;
        this.inputField.eta_feeder = this.resultData.value.eta_feeder;
        this.inputField.feeder_voyage_no = this.resultData.value.feeder_voyage_no;
        this.inputField.mother_voyage_no = this.resultData.value.mother_voyage_no;
        this.inputField.etd_feeder = this.resultData.value.etd_feeder;

        this.loader = false;
    },
    computed: {},
    methods: {
        setImportFromEpz() {
            if (this.import_fabric_from_epz) {
                this.inputField.import_from_epz = 0;
            } else {
                this.inputField.import_from_epz = 1;
            }
        },
        addContainerRow() {
            this.inputField.container.push({
                container_number: "",
                container_size: "",
                container_sl: "",
                container_qty: "",
            });
        },
        removeContainerRow(index) {
            this.inputField.container.splice(index, 1);
        },
        update() {
            let self = this;
            try {
                axios
                    .put(
                        "/commercial/export/shipping_info/" +
                        this.inputField.export_master_id,
                        this.inputField
                    )
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.$emit("hideModalview");
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        VesselSailDateApprove(){
            let self = this;
            try {
                axios
                    .put(
                        "/commercial/export/approve-vessel-sail-date/" +
                        this.inputField.export_master_id
                    )
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.$emit("hideModalview");
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        }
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

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
    left: 574px;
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

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
    z-index: 10030 !important;
}
</style>
