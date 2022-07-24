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
                            v-model="inputField.doc_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_date">Doc.Sub. Date :</label>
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
                    <div class="form-group has-required has-float-label">
                        <input
                            type="date"
                            v-model="inputField.vsl_berth"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="value">Vsl Berth</label>
                    </div>

                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.shipment_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_date">Shipment Date</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.master_bL"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Master BL"
                        />
                        <label for="value">Master BL#</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.house_bL"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Master BL"
                        />
                        <label for="value">House BL#</label>
                    </div>

                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.mother_vessel"
                            :options="resultData.vesselList"
                            label="vessel_name"
                            :reduce="(vessel_name) => vessel_name.id"
                            placeholder="Choose Mother Vessel..."
                        ></v-select>

                        <label for="vessel_name"> Mother Vessel </label>
                    </div>
                    <a
                        type="button"
                        class="btn btn-sm btn-primary text-white col-12"
                        @click="dialog = true"
                        >Container <i class="ace-icon fa fa-plus bigger-120"></i
                    ></a>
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
                    <div class="form-group  has-float-label">
                        <input
                            type="date"
                            v-model="inputField.container_unstaff_date"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="container_unstaff_date">Container Unstaff Date</label>
                    </div>
                    <div class="form-group  has-float-label">
                        <input
                            type="date"
                            v-model="inputField.goods_unstaff_date"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="goods_unstaff_date">Goods Unstaff Date</label>
                    </div>
                    <div class="form-group  has-float-label">
                        <input
                            type="date"
                            v-model="inputField.goods_unstaff_date"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="goods_unstaff_date">Noting</label>
                    </div>
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.port_of_loading"
                            :options="resultData.portList"
                            label="port_name"
                            :reduce="(port_name) => port_name.id"
                            placeholder="Choose Port of Loading..."
                        ></v-select>

                        <label for="port_name">Port of Loading</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="text"
                            v-model="inputField.shipped_by"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                            style="height: 25px"
                        />
                        <label for="value">Goods Shipped By</label>
                    </div>
                    <hr />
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
                            v-model="inputField.vsl_of_outer"
                            class="datepicker form-control"
                            id="vsl_of_outer"
                            autocomplete="off"
                        />
                        <label for="vsl_of_outer">Vsl of Outer</label>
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
                        <v-select
                            class="select-data"
                            v-model="inputField.orig_s_g"
                            :options="['Original', 'S.G.']"
                            placeholder="Choose Orig/S. G...."
                        ></v-select>

                        <label for="orig_s_g">Orig/S. G.</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.s_g_date"
                            class="datepicker form-control"
                            id="s_g_date"
                            autocomplete="off"
                        />
                        <label for="s_g_date">S.G. date</label>
                    </div>
                    <div class="form-group has-float-label">
                        <input
                            type="date"
                            v-model="inputField.bank_sub_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_date">Bank Sub Date</label>
                    </div>
                    <div class="form-group has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.priority"
                            :options="[]"
                            placeholder="Choose Priority..."
                        ></v-select>

                        <label for="priority">Priority</label>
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
                        <label for="pkg">Bank</label>
                    </div>

                    <div class="row my-0">
                        <div class="col-6 py-0 pr-1">
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    v-model="inputField.s_g"
                                    class="form-control"
                                    autocomplete="off"
                                />
                                <label for="s_g">S.G.#</label>
                            </div>
                        </div>
                        <div class="col-6 py-0 pl-1">
                            <div class="form-group has-float-label">
                                <input
                                    type="number"
                                    v-model="inputField.f_unit"
                                    class="form-control"
                                    autocomplete="off"
                                />
                                <label for="f_unit">F Unit</label>
                            </div>
                        </div>
                    </div>
                    <div class="row my-0">
                        <div class="col-6 py-0 pr-1">
                            <div class="form-group has-float-label">
                                <input
                                    type="number"
                                    v-model="inputField.weight"
                                    class="form-control"
                                    id="weight"
                                    autocomplete="off"
                                    placeholder="Enter Weight"
                                />
                                <label for="weight">Weight(KG)</label>
                            </div>
                        </div>
                        <div class="col-6 py-0 pl-1">
                            <div class="form-group has-float-label">
                                <input
                                    type="number"
                                    v-model="inputField.cbm"
                                    class="form-control"
                                    id="cbm"
                                    autocomplete="off"
                                    placeholder="Enter CBM"
                                />
                                <label for="cbm">CBM</label>
                            </div>
                        </div>
                    </div>
                    <div v-if="Fabric_field">
                        <div class="row my-0">
                            <div class="col-6 py-0 pr-1">
                                <div class="form-group has-float-label">
                                    <input
                                        type="number"
                                        v-model="inputField.fab_qty"
                                        class="form-control"
                                        autocomplete="off"
                                    />
                                    <label for="fab_qty">Fab Qty</label>
                                </div>
                            </div>
                            <div class="col-6 py-0 pl-1">
                                <div class="form-group has-float-label">
                                    <v-select
                                        class="select-data"
                                        v-model="inputField.f_uom"
                                        :options="resultData.uomList"
                                        label="measurement_short_name"
                                        :reduce="
                                            (measurement_short_name) =>
                                                measurement_short_name.id
                                        "
                                        placeholder="UOM"
                                    ></v-select>

                                    <label for="f_uom">UOM</label>
                                </div>
                            </div>
                        </div>
                        <div class="row my-0">
                            <div class="col-6 py-0 pr-1">
                                <div class="form-group has-float-label">
                                    <input
                                        type="number"
                                        v-model="inputField.fab_value"
                                        class="form-control"
                                        autocomplete="off"
                                    />
                                    <label for="f_value">Fab Value</label>
                                </div>
                            </div>
                            <div class="col-6 py-0 pl-1">
                                <div class="form-group has-float-label">
                                    <v-select
                                        class="select-data"
                                        v-model="inputField.f_currency"
                                        :options="resultData.currencyList"
                                        label="currency_name"
                                        :reduce="
                                            (currency_name) => currency_name.id
                                        "
                                        placeholder="Currency"
                                    ></v-select>

                                    <label for="f_currency">Currency</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="Accessories_field">
                        <div class="row my-0">
                            <div class="col-6 py-0 pr-1">
                                <div class="form-group has-float-label">
                                    <input
                                        type="number"
                                        v-model="inputField.acc_qty"
                                        class="form-control"
                                        autocomplete="off"
                                    />
                                    <label for="acc_qty">Acc Qty</label>
                                </div>
                            </div>
                            <div class="col-6 py-0 pl-1">
                                <div class="form-group has-float-label">
                                    <v-select
                                        class="select-data"
                                        v-model="inputField.acc_uom"
                                        :options="resultData.uomList"
                                        label="measurement_short_name"
                                        :reduce="
                                            (measurement_short_name) =>
                                                measurement_short_name.id
                                        "
                                        placeholder="UOM"
                                    ></v-select>

                                    <label for="acc_uom">UOM</label>
                                </div>
                            </div>
                        </div>
                        <div class="row my-0">
                            <div class="col-6 py-0 pr-1">
                                <div class="form-group has-float-label">
                                    <input
                                        type="number"
                                        v-model="inputField.acc_value"
                                        class="form-control"
                                        autocomplete="off"
                                    />
                                    <label for="f_value">Acc Value</label>
                                </div>
                            </div>
                            <div class="col-6 py-0 pl-1">
                                <div class="form-group has-float-label">
                                    <v-select
                                        class="select-data"
                                        v-model="inputField.acc_currency"
                                        :options="resultData.currencyList"
                                        label="currency_name"
                                        :reduce="
                                            (currency_name) => currency_name.id
                                        "
                                        placeholder="Currency"
                                    ></v-select>

                                    <label for="f_currency">Currency</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row my-0">
                <div class="col-sm-12 py-0">
                    <div class="submit-invoice invoice-save-btn pull-right">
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
        <v-app>
            <!-- container  modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Container Information
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <v-select
                                            class="select-data"
                                            v-model="inputField.fcl_lcl"
                                            :options="[
                                                { label: 'FCL', value: 1 },
                                                { label: 'LCL', value: 0 },
                                            ]"
                                            label="label"
                                            :reduce="(label) => label.value"
                                            placeholder="Choose FCL/LCL..."
                                        ></v-select>

                                        <label for="fcl_lcl">FCL/LCL</label>
                                    </div>
                                </div>
                                <div class="col-6"></div>
                            </div>
                            <div
                                class="row consignment-pi-table table-responsive mt-1"
                                style="height: 320px; width: auto"
                            >
                                <table
                                    class="table table-hover table-sm table-bordered"
                                    style="text-align: center"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 50px">
                                                <button
                                                    class="btn btn-xs btn-outline-success"
                                                    @click="addContainerRow"
                                                >
                                                    <i
                                                        class="ace-icon fa fa-plus"
                                                    ></i>
                                                </button>
                                            </th>
                                            <th scope="col">Container</th>
                                            <th scope="col">Size</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr
                                            v-for="(
                                                container_data, index
                                            ) in inputField.container"
                                            :key="index"
                                        >
                                            <td>
                                                <button
                                                    class="btn btn-xs btn-outline-danger"
                                                    @click="
                                                        removeContainerRow(
                                                            index
                                                        )
                                                    "
                                                >
                                                    <i
                                                        class="ace-icon fa fa-trash"
                                                    >
                                                    </i>
                                                </button>
                                            </td>

                                            <td>
                                                <input
                                                    type="text"
                                                    v-model="
                                                        container_data.container_name
                                                    "
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="text"
                                                    v-model="
                                                        container_data.container_size
                                                    "
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="dialog = false">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- container modal -->
        </v-app>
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
                mother_vessel: "",
                fcl_lcl: "",
                doc_type: "",
                f_uom: "",
                f_currency: "",
                acc_uom: "",
                acc_currency: "",
                container: [],
            },
            Fabric_field: false,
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
        this.inputField.shipped_by = this.resultData.btb_list.sup_name;
        if (this.resultData.btb_list.sup_code) {
            this.inputField.shipped_by +=
                "(" + this.resultData.btb_list.sup_code + ")";
        }
        this.inputField.vsl_berth = this.resultData.import_master.vsl_berth;
        this.inputField.eta_ctg = this.resultData.import_master.eta_ctg;
        this.inputField.bank = this.resultData.btb_list.bank_short_name;
        this.inputField.document_dsp =
            this.resultData.import_master.document_dsp;
        this.inputField.feeder_vessel =
            this.resultData.import_master.vessel_id_1;
        this.inputField.mother_vessel = this.resultData.import_master.vessel_id;
        this.inputField.fcl_lcl = parseInt(this.resultData.import_master.fcl);
        this.inputField.doc_type = this.resultData.import_master.doc_type;
        this.inputField.weight = this.resultData.import_master.weight;
        this.inputField.cbm = this.resultData.import_master.cubic_measurement;
        this.inputField.master_bL =
            this.resultData.import_master.transp_doc_no1;
        this.inputField.house_bL = this.resultData.import_master.transp_doc_no2;
        this.inputField.fab_qty = this.resultData.import_master.fab_qty;
        this.inputField.fab_value = this.resultData.import_master.fab_value;
        this.inputField.f_uom = this.resultData.import_master.fab_uom_id;
        this.inputField.f_currency =
            this.resultData.import_master.fab_currency_id;
        this.inputField.acc_qty = this.resultData.import_master.acc_qty;
        this.inputField.acc_uom = this.resultData.import_master.acc_uom_id;

        this.inputField.acc_value = this.resultData.import_master.acc_value;
        this.inputField.acc_currency =
            this.resultData.import_master.acc_currency_id;
        this.inputField.container = this.resultData.import_child_container;
        this.Fabric_field = this.resultData.fab_item;
        this.Accessories_field = this.resultData.acc_item;
        //comm/import/import-data-update/consignment/list
    },
    computed: {},
    methods: {
        addContainerRow() {
            this.inputField.container.push({
                container_name: "",
                container_size: "",
            });
        },
        removeContainerRow(index) {
            this.inputField.container.splice(index, 1);
        },
        save() {
            try {
                axios
                    .post(
                        "/comm/import/import-data-update/consignment/seas/" +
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
