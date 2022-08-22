<template>
    <div class="panel panel-info">
        <!-- <div class="panel-heading">PI LIST</div> -->
        <div class="panel-body">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.file"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />

                        <label for="file"> File </label>
                    </div>
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.feeder_vessel"
                            :options="resultData.vesselList"
                            label="vessel_name"
                            :reduce="(vessel_name) => vessel_name.id"
                            placeholder="Choose Feeder Vessel..."
                        ></v-select>

                        <label for="vessel_name"> Feeder Vessel </label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.eta_ctg"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="eta_ctg">ETA. Ctg</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.doc_sub_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_sub_date">Document Submission To Bank:</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.lc"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />
                        <label for="lc">LC #</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.document_dsp"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="document_dsp">Document Dsp</label>
                    </div>
                    <div class="form-group  has-float-label">
                        <input
                            type="date"
                            v-model="inputField.vsl_berth"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="value">Vessel Berth</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.noting"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="noting">Noting</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.value"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />
                        <label for="value">Value</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.container_unstaff_date"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="container_unstaff_date"
                            >Container Unstaff Date</label
                        >
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.goods_unstaff_date"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="goods_unstaff_date"
                            >Goods Unstaff Date</label
                        >
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.assessment"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="assessment">Assessment</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.bank"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />
                        <label for="bank">Bank</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.examine"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="examine">Examine</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.delivery"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="delivery">Delivery</label>
                    </div>
                    <!-- <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.factory_arrival"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="factory_arrival">Factory Arrival</label>
                    </div> -->
                </div>
            </div>
            <hr />
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.doc_type"
                            :options="resultData.document_type"
                            placeholder="Choose Doc Type..."
                        ></v-select>

                        <label for="doc_type">Doc Type </label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.doc_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_date">Doc. Date :</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.sg_no"
                            class="form-control"
                            autocomplete="off"
                           
                        />
                        <label for="s_g">Shipping Guarantee No</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.sg_date"
                            class="datepicker form-control"
                            id="s_g_date"
                            autocomplete="off"
                        />
                        <label for="s_g_date">Shipping Guarantee Date</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.orig_s_g"
                            :options="[
                                { label: 'Original', value: 1 },
                                { label: 'S.G.', value: 0 },
                            ]"
                            label="label"
                            :reduce="(label) => label.value"
                            placeholder="Choose Orig/Shipping Guarantee...."
                        ></v-select>

                        <label for="orig_s_g">Orig/Shipping Guarantee</label>
                    </div>
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.priority"
                            :options="[1, 2, 3]"
                            placeholder="Choose Priority..."
                        ></v-select>

                        <label for="priority">Priority</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.loading_port"
                            :options="resultData.portList"
                            label="port_name"
                            :reduce="(port_name) => port_name.id"
                            placeholder="Choose Port of Loading..."
                        ></v-select>

                        <label for="port_name">Port of Loading</label>
                    </div>
                    <div class="row my-0">
                        <div class="col-sm-12 py-0">
                            <div
                                class="submit-invoice invoice-save-btn pull-right"
                            >
                                <button
                                    type="button"
                                    class="btn btn-outline-success"
                                    @click="save"
                                >
                                    <i class="fa fa-save"></i> Update
                                </button>
                            </div>
                        </div>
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
            resultData: [],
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
        this.resultData = this.data;
        this.inputField.import_master_id = this.resultData.import_master.id;
        this.inputField.file = this.resultData.btb_list.file_no;
        this.inputField.lc = this.resultData.btb_list.lc_number;
        this.inputField.value =
            parseFloat(
                this.resultData.import_master.acc_value
                    ? this.resultData.import_master.acc_value
                    : 0
            ) +
            parseFloat(
                this.resultData.import_master.fab_value
                    ? this.resultData.import_master.fab_value
                    : 0
            );

        this.inputField.vsl_berth = this.resultData.import_master.vsl_berth;
        this.inputField.priority = this.resultData.import_master.priority;
        this.inputField.sg_no = this.resultData.import_master.sg_no;
        this.inputField.orig_s_g = this.resultData.import_master.orig_s_g
            ? parseInt(this.resultData.import_master.orig_s_g)
            : "";
        this.inputField.loading_port =
            this.resultData.import_master.port_id != 0
                ? parseInt(this.resultData.import_master.port_id)
                : "";
        this.inputField.sg_date = this.resultData.import_master.sg_date;
        this.inputField.doc_sub_date =
            this.resultData.import_master.doc_sub_date;
        this.inputField.container_unstaff_date =
            this.resultData.import_master.container_unstaff_date;
        this.inputField.goods_unstaff_date =
            this.resultData.import_master.goods_unstaff_date;
        this.inputField.noting = this.resultData.import_master.noting;
        this.inputField.assessment = this.resultData.import_master.assessment;
        this.inputField.examine = this.resultData.import_master.examine;
        this.inputField.delivery = this.resultData.import_master.delivery;
        this.inputField.factory_arrival =
            this.resultData.import_master.factory_arrival;
        this.inputField.eta_ctg = this.resultData.import_master.eta_ctg;
        this.inputField.bank = this.resultData.btb_list.bank_short_name;
        this.inputField.document_dsp =
            this.resultData.import_master.document_dsp;
        this.inputField.feeder_vessel =
            this.resultData.import_master.vessel_id_1;
        this.inputField.doc_type = this.resultData.import_master.doc_type;
        this.inputField.doc_date =
            this.resultData.import_master.transp_doc_date;
    },
    computed: {},
    methods: {
        save() {
            try {
                axios
                    .post(
                        "/comm/import/import-data-update/consignment/port/" +
                            this.inputField.import_master_id,
                        this.inputField
                    )
                    .then(function (response) {
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href =
                                    window.location.origin +
                                    "/comm/import/import-data-update/consignment/list";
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
