<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <!-- <div class="col-md-12 text-right">
                    <button
                        class="btn btn-primary btn-sm"
                        @click="addMachineLibrary"
                    >
                        <i class="las la-plus-circle"></i> Add New
                    </button>
                </div> -->
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Gate In List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :options.sync="options"
                                        :items-per-page="10"
                                        :search="search"
                                        :server-items-length="totalDesserts"
                                        :loading="loading"
                                        class="elevation-2"
                                    >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template #item.package="{ item }">
                                            <a
                                                style="color: #3490dc"
                                                @click="receive_qty(item)"
                                                >{{ item.package }}</a
                                            >
                                        </template>
                                        <template #item.receipt="{ item }">
                                            <button
                                                :disabled="
                                                    item.challan_no == null
                                                        ? true
                                                        : false
                                                "
                                                @click="printSlip(item)"
                                                type="button"
                                                class="btn btn-sm"
                                                :class="
                                                    item.challan_no == null
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
                                            >
                                                Print
                                            </button>
                                        </template>
                                        <!-- <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <a
                                                class="btn btn-xs btn-info text-white"
                                                @click="
                                                    editMachineLibrary(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            <a
                                                class="btn btn-xs btn-danger text-white"
                                                @click="
                                                    deleteMachineLibrary(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i class="fa fa-trash"></i
                                            ></a>
                                        </template> -->
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- receive  modal -->
                    <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6
                                    class="font-weight-bold modal-h4 text-center"
                                >
                                    Receive Quantity - {{inputField.invoice_no}}
                                </h6>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col-6">
                                            <div
                                                class="form-group has-float-label has-required"
                                            >
                                                <input
                                                    type="text"
                                                    v-model="
                                                        inputField.challan_no
                                                    "
                                                    class="form-control"
                                                    id="challan_no"
                                                    autocomplete="off"
                                                    placeholder="Enter Challan No"
                                                />

                                                <label for="challan_no"
                                                    >Challan No</label
                                                >
                                            </div>
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="date"
                                                    v-model="
                                                        inputField.receive_date
                                                    "
                                                    class="datepicker form-control"
                                                    id="receive_date"
                                                    autocomplete="off"
                                                />
                                                <label for="receive_date"
                                                    >Receive Date :</label
                                                >
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="number"
                                                    v-model="inputField.package"
                                                    class="form-control"
                                                    id="package"
                                                    autocomplete="off"
                                                    readonly="readonly"
                                                />

                                                <label for="package"
                                                    >Package Qty</label
                                                >
                                            </div>
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="text"
                                                    v-model="inputField.pkg_uom"
                                                    class="form-control"
                                                    id="pkg_uom"
                                                    autocomplete="off"
                                                    readonly="readonly"
                                                />

                                                <label for="pkg_uom"
                                                    >Package UOM</label
                                                >
                                            </div>
                                        </div>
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
                                <v-btn
                                    color="blue darken-1"
                                    @click="store_receive_qty"
                                    style="color: white"
                                >
                                    Done
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end receive modal -->
                </v-app>
            </div>
        </div>
        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display:none;"></slip_print>
        <!-- <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display:none;"></slip_print> -->

    </div>
</template>
<script>
import slip_print from "./SlipPrint.vue";
export default {
    name: "GateInList",
    components: {
        slip_print,
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            // filterNameInput: "",
            // filterPhoneInput: "",
            // filterShortCodeInput: "",
            // filterEmailInput: "",
            // filterTypeInput: "",
            // bankModal: false,
            // tags: [],
            dialog: false,
            printDialog: false,
            selectedItem: null,
            inputField: {
                package: 0,
                pkg_uom: "",
                challan_no: "",
                receive_date: null,
                invoice_no: "",
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    //   width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                // {
                //     text: "File No",
                //     value: "file_no",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "ILC No",
                    value: "lc_number",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Invoice No",
                    value: "imp_code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Gate In No",
                    value: "gate_in_code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PKG Qty",
                    value: "package",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PKG Uom",
                    value: "pkg_uom",
                    align: "center",
                    // width: "60px",
                    filterable: false,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "pkg_value",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Country",
                //     value: "cnt_name",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Port",
                //     value: "port_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Ship Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Ship. Co",
                //     value: "shipping_company_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: false,
                //     divider: true,
                // },
                // {
                //     text: "Freight",
                //     value: "freight",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "BL No",
                    value: "transp_doc_no1",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BL Date",
                    value: "transp_doc_date",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Bill Of Entry Bank Sub Date",
                //     value: "control_bank_sub_date",
                //     align: "center",
                //     width: "105px",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Receipt",
                    value: "receipt",
                    //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
                // {
                //     text: "Actions",
                //     value: "actions",
                //     //   width: "25%",
                //     align: "center",
                //     sortable: false,
                //     divider: true,
                // },
            ],
            tableData: [],
            errors: {},
            slip_data: {},
        };
    },
    props: ["data"],
    created() {
        this.tableData = this.data;
    },
    watch: {
        options: {
            handler() {
                this.getDataLoad();
            },
            deep: true,
        },
        search() {
            this.getDataLoad();
        },
    },
    computed: {
        filteredData() {
            // let conditions = [];

            // if (this.filterNameInput) {
            //     conditions.push(this.filterName);
            // }
            // if (this.filterPhoneInput) {
            //     conditions.push(this.filterPhone);
            // }
            // if (this.filterShortCodeInput) {
            //     conditions.push(this.filterShortCode);
            // }
            // if (this.filterEmailInput) {
            //     conditions.push(this.filterEmail);
            // }
            // if (this.filterTypeInput) {
            //     conditions.push(this.filterType);
            // }
            // if (conditions.length > 0) {
            //     return this.tableData.filter((data) => {
            //         return conditions.every((condition) => {
            //             return condition(data);
            //         });
            //     });
            // }
            return this.tableData;
        },
    },
    methods: {
        getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get(this.url + "/store_inventory/gate_in/list", {
                    params: {
                        search: self.search,
                        columns: self.headers,
                        sortBy: sortBy[0],
                        sortDesc: sortDesc[0],
                        page: page,
                        itemsPerPage: itemsPerPage,
                    },
                })
                .then((response) => {
                    // console.log(response.data);
                    self.tableData = response.data.data;
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        // filterName(item) {
        //     return item.bank_name
        //         ?.toLowerCase()
        //         .includes(this.filterNameInput.toLowerCase());
        // },
        // filterShortCode(item) {
        //     return item.short_code
        //         ?.toLowerCase()
        //         .includes(this.filterShortCodeInput.toLowerCase());
        // },
        // filterType(item) {
        //     return item.type
        //         ?.toLowerCase()
        //         .includes(this.filterTypeInput.toLowerCase());
        // },
        receive_qty(item) {
            this.inputField.receive_date = new Date()
                .toISOString()
                .slice(0, 10);

            this.selectedItem = item;
            this.inputField.challan_no = item.challan_no ? item.challan_no : "";
            this.inputField.package = item.package;
            this.inputField.pkg_uom = item.pkg_uom;
            this.inputField.invoice_no = item.imp_code;

            this.dialog = true;
        },
        store_receive_qty() {

            let self = this;
            try {
                if (this.inputField.challan_no.trim().length == 0) {
                    $.notify("Challan No is required!", "error");
                } else {
                    axios
                        .put(
                            "/store_inventory/gate_in/" + this.selectedItem.id,
                            this.inputField
                        )
                        .then(function (response) {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                Object.values(self.tableData).forEach(
                                    (val, index) => {
                                        if (val.id == self.selectedItem.id) {
                                            val.challan_no =
                                                self.inputField.challan_no;
                                            val.gate_in_code = response.data.gate_in_code;
                                        }
                                    }
                                );
                                self.dialog = false;
                            }
                        });
                }
            } catch (e) {
                console.log(e);
            }
        },
        printSlip(item){
            this.printDialog=false;
            axios
                .get(this.url + "/store_inventory/gate_in/slip_data/"+item.id)
                .then((response) => {
                    this.slip_data=response.data;
                    this.slip_data.master_data.challan_no=item.challan_no;
                    this.slip_data.master_data.gate_in_code=item.gate_in_code;
                    this.printDialog=true;
                });
        }
    },
};
</script>
<style>
.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}
.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}
</style>
