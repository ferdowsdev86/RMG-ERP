<template>
    <div class="panel panel-info">
        <!-- <div class="panel-heading">PI LIST</div> -->
        <div class="panel-body">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.file"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />

                        <label for="file"> File </label>
                    </div>
                    <div class="form-group has-required has-float-label">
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
                    <div class="form-group has-required has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.mother_vessel"
                            :options="resultData.vesselList"
                            label="vessel_name"
                            :reduce="(vessel_name) => vessel_name.id"
                            placeholder="Choose Feeder Vessel..."
                        ></v-select>

                        <label for="vessel_name"> Mother Vessel </label>
                    </div>
                    <div class="form-group has-required has-float-label">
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
                    <div class="form-group has-required has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.fcl_lcl"
                            :options="[]"
                            placeholder="Choose FCL/LCL..."
                        ></v-select>

                        <label for="fcl_lcl">FCL/LCL</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.orig_s_g"
                            :options="[]"
                            placeholder="Choose Orig/S. G...."
                        ></v-select>

                        <label for="orig_s_g">Orig/S. G.</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.priority"
                            :options="[]"
                            placeholder="Choose Priority..."
                        ></v-select>

                        <label for="priority">Priority</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <v-select
                            class="select-data"
                            v-model="inputField.doc_type"
                            :options="resultData.document_type"
                            placeholder="Choose Doc Type..."
                        ></v-select>

                        <label for="doc_type">Doc Type </label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.lc"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />
                        <label for="lc">LC #</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="date"
                            v-model="inputField.vsl_of_outer"
                            class="datepicker form-control"
                            id="vsl_of_outer"
                            autocomplete="off"
                        />
                        <label for="vsl_of_outer">Vsl of Outer</label>
                    </div>
                    <div class="form-group has-required has-float-label">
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
                            type="date"
                            v-model="inputField.s_g_date"
                            class="datepicker form-control"
                            id="s_g_date"
                            autocomplete="off"
                        />
                        <label for="s_g_date">S.G. date</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="date"
                            v-model="inputField.bank_sub_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_date">Bank Sub Date</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="date"
                            v-model="inputField.doc_date"
                            class="datepicker form-control"
                            id="doc_date"
                            autocomplete="off"
                        />
                        <label for="doc_date">Doc. Date :</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="number"
                            v-model="inputField.value"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Value"
                        />
                        <label for="value">Value $</label>
                    </div>
                    <div class="form-group has-required has-float-label">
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
                <div class="col-sm-3">
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.supplier"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />
                        <label for="supplier">Supplier</label>
                    </div>
                    <div class="form-group has-required has-float-label">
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

                    <div class="form-group has-required has-float-label">
                        <input
                            type="number"
                            v-model="inputField.fab_qty"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Fab Qty"
                        />
                        <label for="fab_qty">Fab Qty</label>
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
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.house_bL"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Master BL"
                        />
                        <label for="value">House BL#</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.house_bL"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Master BL"
                        />
                        <label for="value">S.G.#</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.cont_size_1"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Cont# & Size 1"
                        />
                        <label for="value">Cont# & Size 1</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.cont_size_2"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Cont# & Size 2"
                        />
                        <label for="value">Cont# & Size 2</label>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.pkg"
                            class="form-control"
                            autocomplete="off"
                            readonly="readonly"
                        />
                        <label for="pkg">PKG</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.shipped_by"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Goods Shipped By"
                        />
                        <label for="value">Goods Shipped By</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="number"
                            v-model="inputField.f_unit"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="f_unit">F Unit</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="number"
                            v-model="inputField.eta_ctg"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="eta_ctg">ETA. Ctg</label>
                    </div>

                    <div class="form-group has-required has-float-label">
                        <input
                            type="number"
                            v-model="inputField.document_dsp"
                            class="form-control"
                            autocomplete="off"
                        />
                        <label for="document_dsp">Document Dsp</label>
                    </div>
                    <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            v-model="inputField.vsl_berth"
                            class="form-control"
                            autocomplete="off"
                            placeholder="Enter Vsl Berth"
                        />
                        <label for="value">Vsl Berth</label>
                    </div>
                </div>
            </div>
            <div class="row my-0">
                <div class="col-sm-12 py-0">
                    <div class="submit-invoice invoice-save-btn pull-right">
                        <button type="button" class="btn btn-outline-success">
                            <i class="fa fa-save"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Consignment_On_High_Seas",
    data() {
        return {
            resultData: [],
            inputField: {},
        };
    },

    props: ["data"],

    mounted() {
        // console.log('hi');
    },
    created() {
        this.resultData = this.data;
    },
    computed: {},
    methods: {},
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
