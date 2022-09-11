<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right py-0">
                <a class="btn btn-primary btn-sm" @click="create">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Payment Planning List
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
                                    :items-per-page="5"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template #item.lc_contract_no="{ item }">
                                        <td
                                            class="border text-center"
                                            style="
                                                color: rgb(25, 118, 210);
                                                cursor: pointer;
                                            "
                                            @click="
                                                get_report_parameter(item.id)
                                            "
                                        >
                                            {{ item.lc_contract_no }}
                                        </td>
                                    </template>
                                    <!-- <template
                                        v-slot:header.lc_number="{ header }"
                                    >
                                        {{ header.text }}
                                        <v-menu
                                            offset-y
                                            :close-on-content-click="false"
                                        >
                                            <template
                                                v-slot:activator="{ on, attrs }"
                                            >
                                                <v-btn
                                                    icon
                                                    v-bind="attrs"
                                                    v-on="on"
                                                >
                                                    <v-icon
                                                        small
                                                        :color="
                                                            filterIlcNbrInput
                                                                ? '#089bab'
                                                                : ''
                                                        "
                                                    >
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div
                                                style="
                                                    background-color: white;
                                                    width: 280px;
                                                "
                                            >
                                                <v-text-field
                                                    v-model="filterIlcNbrInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterIlcNbrInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template> -->

                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a
                                                type="button"
                                                class="action-btn dropdown-toggle"
                                                data-toggle="dropdown"
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                title="Action"
                                            >
                                                <i
                                                    class="las la-cog action-icon-group"
                                                ></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <!-- <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Consignment View"
                                                    :href="`view/${item.id}`"
                                                    ><i
                                                        class="ace-icon fa fa-eye bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >View</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Consignment Edit"
                                                    :href="`edit/${item.id}`"
                                                    ><i
                                                        class="ace-icon fa fa-pencil bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Edit</span
                                                    >
                                                </a> -->

                                                <!-- <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Shipping Guarantee Latter"
                                                    @click="
                                                        viewShippingGuarantee(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Shipping
                                                        Guarantee</span
                                                    >
                                                </a> -->
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Latter Print"
                                                    @click="
                                                        viewLetterPrint(item)
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Letter Print</span
                                                    >
                                                </a>
                                                <!-- <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Assessment
                                                        Purpose Latter"
                                                    @click="
                                                        viewAssessmentPurpose(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Assessment
                                                        Purpose</span
                                                    >
                                                </a> -->
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
                <!-- Report Parameter modal -->
                <v-dialog v-model="report_dialog" persistent max-width="500px">
                    <v-card>
                        <v-card-title class="modal-card-title">
                            <h6 class="font-weight-bold modal-h4 text-center">
                                Report Parameter
                            </h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row">
                                    <div class="col-6">
                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <input
                                                type="text"
                                                id="ref"
                                                v-model="
                                                    inputReportParameter.ref_no
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                placeholder="Enter Reference No."
                                            />
                                            <label for="ref">Ref.#</label>
                                        </div>
                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <input
                                                type="number"
                                                id="fc_percantage"
                                                v-model="
                                                    inputReportParameter.fc_percantage
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                placeholder="Enter FC %"
                                            />
                                            <label for="fc_percantage"
                                                >FC %</label
                                            >
                                        </div>
                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <input
                                                type="number"
                                                id="cd_percantage"
                                                v-model="
                                                    inputReportParameter.cd_percantage
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                placeholder="Enter CD %"
                                            />
                                            <label for="cd_percantage"
                                                >CD %</label
                                            >
                                        </div>
                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <input
                                                type="number"
                                                id="tax_at_source"
                                                v-model="
                                                    inputReportParameter.tax_at_source
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                placeholder="Enter Tax At Source %"
                                            />
                                            <label for="tax_at_source"
                                                >Tax At Source %</label
                                            >
                                        </div>

                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <input
                                                type="number"
                                                id="rmg_fund"
                                                v-model="
                                                    inputReportParameter.rmg_fund
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                placeholder="Enter RMG Fund %"
                                            />
                                            <label for="rmg_fund"
                                                >RMG Fund %</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div
                                            class="form-group has-float-label mb-1"
                                        >
                                            <textarea
                                                id="attn_name"
                                                v-model="
                                                    inputReportParameter.attn_name
                                                "
                                                placeholder="Enter Attn Name"
                                                style="
                                                    border-radius: 6px;
                                                    border: 1px solid #d7dbda;
                                                    height: 35px;
                                                    border-color: #d7dbda;
                                                    width: 100%;
                                                    padding: 5px 12px;
                                                "
                                                autocomplete="off"
                                                rows="1"
                                            ></textarea>
                                            <label for="attn_name"
                                                >Attn Name</label
                                            >
                                        </div>
                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <input
                                                type="number"
                                                id="fdd_amount"
                                                v-model="
                                                    inputReportParameter.fdd_amount
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                placeholder="Enter Fdd Amount."
                                            />
                                            <label for="fdd_amount"
                                                >Fdd Amount</label
                                            >
                                        </div>
                                        <div class="form-group has-float-label">
                                            <v-select
                                                class="select-data"
                                                v-model="
                                                    inputReportParameter.currency_id
                                                "
                                                :options="currencyList"
                                                label="currency_name"
                                                :reduce="
                                                    (currency_name) =>
                                                        currency_name.id
                                                "
                                                placeholder="Currency"
                                            ></v-select>

                                            <label for="currency_id"
                                                >Currency</label
                                            >
                                        </div>

                                        <div
                                            class="form-group has-float-label mb-1"
                                        >
                                            <textarea
                                                id="short_note"
                                                v-model="
                                                    inputReportParameter.short_note
                                                "
                                                placeholder="Enter Short Note"
                                                style="
                                                    border-radius: 6px;
                                                    border: 1px solid #d7dbda;
                                                    height: 35px;
                                                    border-color: #d7dbda;
                                                    width: 100%;
                                                    padding: 5px 12px;
                                                "
                                                autocomplete="off"
                                                rows="1"
                                            ></textarea>
                                            <label for="short_note"
                                                >Short Note</label
                                            >
                                        </div>
                                        <div
                                            class="form-group has-float-label mb-1"
                                        >
                                            <textarea
                                                id="description"
                                                v-model="
                                                    inputReportParameter.description
                                                "
                                                placeholder="Enter Description"
                                                style="
                                                    border-radius: 6px;
                                                    border: 1px solid #d7dbda;
                                                    height: 35px;
                                                    border-color: #d7dbda;
                                                    width: 100%;
                                                    padding: 5px 12px;
                                                "
                                                autocomplete="off"
                                                rows="1"
                                            ></textarea>
                                            <label for="description"
                                                >Description</label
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
                                @click="report_dialog = false"
                            >
                                Close
                            </v-btn>
                            <v-btn
                                color="blue darken-1"
                                @click="save_report_parameter"
                                style="color: white"
                            >
                                Save
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- Report Parameter modal -->
                <CreateModal
                    v-if="createModal"
                    :data="createData"
                    @hideModal="createModal = false"
                />
                <LetterPrintModal
                    v-if="letterPrintModal"
                    :item="viewLetterPrintData"
                    @hideModal="letterPrintModal = false"
                />
            </v-app>
        </div>
    </div>
</template>

<script>
import CreateModal from "./Create";
import LetterPrintModal from "./LetterPrint";

export default {
    name: "Payment_planning_List",
    components: {
        CreateModal,
        LetterPrintModal,
    },
    data() {
        return {
            report_dialog: false,

            // filterIlcNbrInput: "",
            search: "",
            inputReportParameter: {
                cm_sales_contract_id: null,
                currency_id: null,
            },
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "File No",
                    value: "file_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "L/C No",
                    value: "lc_contract_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "value",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Currency",
                    value: "currency",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            createModal: false,
            createData: {},
            currencyList: [],
            viewLetterPrintData: [],
            letterPrintModal: false,
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];
            // if (this.filterIlcNbrInput) {
            //     conditions.push(this.filterIlcNbr);
            // }
            // if (this.filterItemNameInput) {
            //     conditions.push(this.filterItemName);
            // }
            // if (this.filterItemCodeInput) {
            //     conditions.push(this.filterItemCode);
            // }
            // if (this.filterDescriptionInput) {
            //     conditions.push(this.filterDescription);
            // }
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }
            return this.tableData;
        },
    },
    methods: {
        // filterIlcNbr(item) {
        //     return item.lc_number
        //         ?.toLowerCase()
        //         .includes(this.filterIlcNbrInput.toLowerCase());
        // },

        create() {
            axios
                .get("/commercial/bank/payment_planning/create")
                .then((response) => {
                    if (response.data.type === "success") {
                        this.createData = response.data.value;
                    } else {
                        this.createData = [];
                    }
                    this.createModal = true;
                });
        },
        get_report_parameter(cm_sales_contract_id) {
            this.inputReportParameter.cm_sales_contract_id =
                cm_sales_contract_id;
            axios
                .get(
                    "/commercial/bank/payment_planning/get_report_parameter/" +
                        cm_sales_contract_id
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.currencyList = response.data.currencyList;
                        if (response.data.value) {
                            this.inputReportParameter.ref_no =
                                response.data.value.ref_no ?? null;
                            this.inputReportParameter.fc_percantage =
                                response.data.value.fc_percantage;
                            this.inputReportParameter.cd_percantage =
                                response.data.value.cd_percantage;
                            this.inputReportParameter.tax_at_source =
                                response.data.value.tax_at_source;
                            this.inputReportParameter.rmg_fund =
                                response.data.value.rmg_fund;
                            this.inputReportParameter.attn_name =
                                response.data.value.attn_name;
                            this.inputReportParameter.fdd_amount =
                                response.data.value.fdd_amount;
                            this.inputReportParameter.currency_id = response
                                .data.value.currency_id
                                ? parseInt(response.data.value.currency_id)
                                : null;
                            this.inputReportParameter.short_note =
                                response.data.value.short_note;
                            this.inputReportParameter.description =
                                response.data.value.description;
                        }
                    }
                    this.report_dialog = true;
                });
        },
        save_report_parameter() {
            let self = this;
            axios
                .post(
                    "/commercial/bank/payment_planning/save_report_parameter",
                    this.inputReportParameter
                )
                .then(function (response) {
                    if (response.data.type === "success") {
                        self.report_dialog = false;
                    }

                    $.notify(response.data.message, response.data.type);
                });
        },
        viewLetterPrint(data) {
            this.viewLetterPrintData = [];
            try {
                axios
                    .get("/commercial/bank/payment_planning/letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewLetterPrintData = response.data;
                            this.letterPrintModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style></style>
