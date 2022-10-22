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
                                        Initial Inventory List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            v-model="search"
                                            autofocus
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
                                        <template #item.gate_in_code="{ item }">
                                            <a
                                                @click="
                                                    color_wise_insertion(item)
                                                "
                                                style="color: #3490dc"
                                            >
                                                {{ item.gate_in_code }}
                                            </a>
                                        </template>

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <button v-if="item.mr_cat_id.split(',').includes('1')"
                                                :disabled="
                                                    item.gate_in_status < 2
                                                        ? true
                                                        : false
                                                "
                                                @click="roll_entry_modal(item)"
                                                type="button"
                                                class="btn btn-sm"
                                                :class="
                                                    item.gate_in_status < 2
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
                                                data-toggle="tooltip" data-placement="top" title="Fabric Roll Entry"
                                            >
                                                <i class="las la-list-ul"></i>
                                            </button>
                                            <button v-if="item.mr_cat_id.split(',').includes('2')||item.mr_cat_id.split(',').includes('3')"
                                                :disabled="
                                                    item.gate_in_status < 2
                                                        ? true
                                                        : false
                                                "
                                                @click="acc_entry_modal(item)"
                                                type="button"
                                                class="btn btn-sm"
                                                :class="
                                                    item.gate_in_status < 2
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
                                                data-toggle="tooltip" data-placement="top" title="Accessories Entry"
                                            >
                                                <i class="fa fa-tasks" aria-hidden="true"></i>
                                            </button>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- start pi modal -->
                    <v-dialog v-model="dialog" persistent max-width="800px">
                        <v-card>
                            <v-card-title
                                class="modal-card-title"
                                style="padding: 2px 24px 2px !important"
                            >
                                <div
                                    class="d-flex justify-content-between"
                                    style="
                                        align-items: center;
                                        padding-bottom: 2px;
                                        width: 100%;
                                        font-family: 'Times New Roman', serif;
                                    "
                                >
                                    <h3
                                        style="
                                            color: #25a7b5;
                                            font-weight: bold;
                                            font-family: 'Times New Roman',
                                                serif;
                                        "
                                    >
                                        Initial Inventory
                                    </h3>

                                    <!-- <div>
                                        <input
                                            v-model="filter_po_no"
                                            type="text"
                                            name="filter"
                                            id="filter_po_no"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Filter Po No"
                                        />
                                    </div> -->
                                </div>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container class="px-0">
                                    <div class="row border">
                                        <div class="col-12">
                                            <table
                                                class="table table-sm table-bordered table-hover"
                                                style="
                                                    display: table;
                                                    margin-bottom: 0rem;
                                                "
                                            >
                                                <thead></thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="col">
                                                            ILC No
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.lc_number
                                                            }}
                                                        </td>
                                                        <th scope="col">
                                                            Invoice No
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.imp_code
                                                            }}
                                                        </td>
                                                        <th scope="col">
                                                            Gate In No
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.gate_in_code
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">
                                                            Challan No
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.challan_no
                                                            }}
                                                        </td>
                                                        <th scope="col">
                                                            PKG Qty
                                                        </th>
                                                        <td>
                                                            {{ fields.package }}
                                                        </td>
                                                        <th scope="col">
                                                            PKG Uom
                                                        </th>
                                                        <td>
                                                            {{ fields.pkg_uom }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">
                                                            Value
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.pkg_value
                                                            }}
                                                        </td>
                                                        <th scope="col">
                                                            Ship Mode
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.shipping_mode_name
                                                            }}
                                                        </td>
                                                        <th scope="col">
                                                            BL No
                                                        </th>
                                                        <td>
                                                            {{
                                                                fields.transp_doc_no1
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div
                                            class="col-12"
                                            style="
                                                padding-bottom: 0px !important;
                                            "
                                        >
                                            <div v-if="inputField.mr_cat_id.split(',').includes('1')"
                                                class="form-group has-float-label has-required"
                                            >
                                                <input
                                                    type="number"
                                                    v-model="inputField.width"
                                                    class="form-control"
                                                    id="width"
                                                    placeholder="Please Enter Width"
                                                    style="width: 225px"
                                                />
                                                <label for="width"
                                                    >Width :</label
                                                >
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div
                                                class="w-100 table-responsive"
                                                style="max-height: 385px"
                                            >
                                                <table
                                                    class="table table-sm table-bordered table-hover"
                                                    style="
                                                        display: table;
                                                        margin-bottom: 0rem;
                                                    "
                                                >
                                                    <thead>
                                                        <tr
                                                            class="sticky-top"
                                                            style="
                                                                background: aliceblue;
                                                            "
                                                        >
                                                            <th scope="col" v-if="inputField.mr_cat_id.split(',').includes('2')||inputField.mr_cat_id.split(',').includes('3')">
                                                                Item
                                                            </th>
                                                            <th scope="col">
                                                                Color
                                                            </th>
                                                            <th scope="col" v-if="inputField.mr_cat_id.split(',').includes('2')||inputField.mr_cat_id.split(',').includes('3')">
                                                                Article
                                                            </th>
                                                            <th scope="col">
                                                                Challan Qty
                                                            </th>
                                                            <th scope="col">
                                                                UOM
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                style="
                                                                    width: 105px;
                                                                "
                                                            >
                                                                Qty
                                                            </th>
                                                            <th v-if="inputField.mr_cat_id.split(',').includes('1')"
                                                                scope="col"
                                                                style="
                                                                    width: 105px;
                                                                "
                                                            >
                                                                Roll Qty
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                colspan="6"
                                                                style="
                                                                    text-align: center;
                                                                "
                                                                v-if="
                                                                    inputField.pi_data ==
                                                                    0
                                                                "
                                                            >
                                                                No Po Found
                                                            </td>
                                                        </tr>
                                                        <tr
                                                            v-for="(
                                                                pi, index
                                                            ) in inputField.pi_data"
                                                            :key="index"
                                                        >
                                                            <td v-if="inputField.mr_cat_id.split(',').includes('2')||inputField.mr_cat_id.split(',').includes('3')">
                                                                {{
                                                                    pi.item_name
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    pi.clr_name
                                                                }}
                                                            </td>
                                                            <td v-if="inputField.mr_cat_id.split(',').includes('2')||inputField.mr_cat_id.split(',').includes('3')">
                                                                {{
                                                                    pi.art_name
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    pi.challan_qty
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    pi.measurement_short_name
                                                                }}
                                                            </td>
                                                            <td>
                                                                <input
                                                                    type="number"
                                                                    v-model="
                                                                        pi.qty
                                                                    "
                                                                    class="form-control"
                                                                    autocomplete="off"
                                                                    style="
                                                                        text-align: center;
                                                                    "
                                                                />
                                                            </td>
                                                            <td v-if="inputField.mr_cat_id.split(',').includes('1')">
                                                                <input
                                                                    type="number"
                                                                    v-model="
                                                                        pi.roll_qty
                                                                    "
                                                                    class="form-control"
                                                                    autocomplete="off"
                                                                    style="
                                                                        text-align: center;
                                                                    "
                                                                />
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="row"
                                        style="justify-content: space-around"
                                    >
                                        <div
                                            class="col-4"
                                            v-for="(
                                                file, file_key
                                            ) in inputField.file_data"
                                            :key="file_key"
                                        >
                                            <img
                                                class=""
                                                :src="url + file.file"
                                                alt="Image Not Found"
                                                style="max-height: 150px"
                                            />
                                        </div>
                                    </div>
                                </v-container>
                                <!-- <v-container class="px-0">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.width"
                                            class="form-control"
                                            id="width"
                                            placeholder="Please Enter Width"
                                            style="width: 225px"
                                        />
                                        <label for="width">Width :</label>
                                    </div>
                                    <div
                                        class="w-100 table-responsive"
                                        style="max-height: 385px"
                                    >
                                        <table
                                            class="table table-sm table-bordered table-hover"
                                            style="display: table"
                                        >
                                            <thead>
                                                <tr
                                                    class="sticky-top"
                                                    style="
                                                        background: aliceblue;
                                                    "
                                                >
                                                    <th scope="col">Color</th>
                                                    <th scope="col">
                                                        Challan Qty
                                                    </th>
                                                    <th scope="col">UOM</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 105px"
                                                    >
                                                        Qty
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 105px"
                                                    >
                                                        Roll Qty
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td
                                                        colspan="5"
                                                        style="
                                                            text-align: center;
                                                        "
                                                        v-if="
                                                            inputField.pi_data ==
                                                            0
                                                        "
                                                    >
                                                        No Po Found
                                                    </td>
                                                </tr>
                                                <tr
                                                    v-for="(
                                                        pi, index
                                                    ) in inputField.pi_data"
                                                    :key="index"
                                                >
                                                    <td>
                                                        {{ pi.clr_name }}
                                                    </td>
                                                    <td>
                                                        {{ pi.challan_qty }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            pi.measurement_short_name
                                                        }}
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="number"
                                                            v-model="pi.qty"
                                                            class="form-control"
                                                            autocomplete="off"
                                                            style="
                                                                text-align: center;
                                                            "
                                                        />
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="number"
                                                            v-model="
                                                                pi.roll_qty
                                                            "
                                                            class="form-control"
                                                            autocomplete="off"
                                                            style="
                                                                text-align: center;
                                                            "
                                                        />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div
                                        class="row"
                                        style="justify-content: space-around"
                                    >
                                        <div
                                            class="col-4"
                                            v-for="(
                                                file, file_key
                                            ) in inputField.file_data"
                                            :key="file_key"
                                        >
                                        <a :href="url + file.file" target="_blank">
                                            <img
                                                class=""
                                                :src="url + file.file"
                                                alt="Image Not Found"
                                                style="max-height: 150px"
                                            />
                                        </a>
                                        </div>
                                    </div>
                                </v-container> -->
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
                                    style="color: white"
                                    @click="save"
                                >
                                    Save
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end pi modal -->
                </v-app>
            </div>
        </div>
        <RollEntryModal
            v-if="rollEntryModal"
            :data="rollEntryData"
            :item="rollEntrySelectedItem"
            @hideModal="rollEntryModal = false"
        />
        <AccEntryModal
            v-if="accEntryModal"
            :data="accEntryData"
            :item="accEntrySelectedItem"
            @hideModal="accEntryModal = false"
        />
    </div>
</template>
<script>
import RollEntryModal from "./RollEntryModal";
import AccEntryModal from "./AccEntryModal";

export default {
    name: "Initial_inventory_List",
    components: {
        RollEntryModal,
        AccEntryModal,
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
            rollEntryModal: false,
            rollEntryData: {},
            rollEntrySelectedItem: null,
            accEntryModal: false,
            accEntryData: {},
            accEntrySelectedItem: null,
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
                    text: "Challan No",
                    value: "challan_no",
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
                    filterable: false,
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
                    text: "Actions",
                    value: "actions",
                    //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            inputField: {
                gate_in_id: null,
                pi_data: [],
                file_data: [],
                selected_index: null,
                mr_cat_id: "",
                import_master_id: null,
                package: null,
                pkg_uom_id: null,
                width: null,
            },
            fields: {
                lc_number: null,
                imp_code: null,
                gate_in_code: null,
                challan_no: null,
                package: null,
                pkg_uom: null,
                pkg_value: null,
                shipping_mode_name: null,
                transp_doc_no1: null,
            },
            errors: {},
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
                .get(this.url + "/store_inventory/initial_inventory/list", {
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
                    if(self.search.trim().length === 9 && self.tableData.length === 1){
                        let item = self.tableData[0];
                        this.color_wise_insertion(item);
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        color_wise_insertion(item) {
            this.fields.lc_number = item.lc_number;
            this.fields.imp_code = item.imp_code;
            this.fields.gate_in_code = item.gate_in_code;
            this.fields.challan_no = item.challan_no;
            this.fields.package = item.package;
            this.fields.pkg_uom = item.pkg_uom;
            this.fields.pkg_value = item.pkg_value;
            this.fields.shipping_mode_name = item.shipping_mode_name;
            this.fields.transp_doc_no1 = item.transp_doc_no1;
            axios
                .get(
                    this.url +
                        "/store_inventory/initial_inventory/get_pi_info/" +
                        item.id +
                        "/" +
                        item.gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.inputField.pi_data = Object.values(
                            response.data.child_data
                        );
                        this.inputField.file_data = Object.values(
                            response.data.file
                        );
                        this.inputField.gate_in_id = item.gate_in_id;
                        this.inputField.mr_cat_id = item.mr_cat_id;
                        this.inputField.package = item.package;
                        this.inputField.import_master_id = item.id;
                        this.inputField.pkg_uom_id = item.pkg_uom_id;
                        this.inputField.width = item.width;
                        this.inputField.selected_index =
                            this.tableData.indexOf(item);
                        this.dialog = true;
                    }
                });
        },
        save() {
            // if (
            //     this.inputField.width == null ||
            //     this.inputField.width.trim().length == 0
            // ) {
            //     alert('ok');
            //     $.notify("Width is Required!", "error");
            // } else {
                axios
                    .post("/store_inventory/initial_inventory", this.inputField)
                    .then((response) => {
                        if (response.data.type === "success") {
                            $.notify(response.data.message, response.data.type);
                            this.tableData[
                                this.inputField.selected_index
                            ].gate_in_status = 2;
                            this.tableData[
                                this.inputField.selected_index
                            ].width = this.inputField.width;
                            this.dialog = false;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            // }
        },
        roll_entry_modal(item) {
            axios
                .get(
                    this.url +
                        "/store_inventory/initial_inventory/get_roll_info/" +
                        item.id +
                        "/" +
                        item.gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.rollEntryModal = true;
                        this.rollEntryData = response.data;
                        this.rollEntrySelectedItem = item;
                    }
                });
        },
        acc_entry_modal(item){
            axios
                .get(
                    this.url +
                        "/store_inventory/initial_inventory/get_acc_info/" +
                        item.id +
                        "/" +
                        item.gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.accEntryModal = true;
                        this.accEntryData = response.data;
                        this.accEntrySelectedItem = item;
                    }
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
