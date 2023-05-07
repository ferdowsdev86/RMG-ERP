<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        PI Forwarding List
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
                                        :items-per-page="10"
                                        :search="search"
                                        class="elevation-2"
                                    >
                                        <template
                                            v-slot:header.sales_contract_no="{
                                                header,
                                            }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterSalesContractNo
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
                                                        v-model="
                                                            filterSalesContractNo
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterSalesContractNo =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>
                                        <template
                                            v-slot:header.pi_no="{ header }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterPiNo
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
                                                        v-model="filterPiNo"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="filterPiNo = ''"
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template
                                            v-slot:header.supplier="{ header }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterSupplier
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
                                                        width: 200px;
                                                    "
                                                >
                                                    <v-text-field
                                                        v-model="filterSupplier"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterSupplier = ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template #item.pi_no="{ item }">
                                            <td
                                                class="text-center v-data-table__divider"
                                                :class="
                                                    item.status == 2
                                                        ? 'bg-warning'
                                                        : ''
                                                "
                                            >
                                                {{ item.pi_no }}
                                            </td>
                                        </template>
                                        <template #item.btb_status="{ item }">
                                            <td
                                                class="text-center v-data-table__divider text-white"
                                                :class="
                                                    parseInt(
                                                        item.btb_status
                                                    ) === 1
                                                        ? 'table-success'
                                                        : 'table-danger'
                                                "
                                            >
                                                {{
                                                    parseInt(
                                                        item.btb_status
                                                    ) === 1
                                                        ? "Done"
                                                        : "Not Done"
                                                }}
                                            </td>
                                        </template>
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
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
                                                    <a
                                                        :href="`view/${item.id}?view_type=commercial_view`"
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="ace-icon fa fa-eye bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >View</span
                                                        >
                                                    </a>

                                                    <!-- <a v-if="parseInt(item.btb_status) === 0"
                                                        :href="url + '/commercial/import/pi-revision/' + item.id" type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                            class="text-warning fa fa-pencil bigger-120"></i><span
                                                            class="text-black"> Revision</span></a> -->
                                                    <a
                                                        :href="
                                                            url +
                                                            '/commercial/import/pi-revision/' +
                                                            item.id
                                                        "
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="text-warning fa fa-pencil bigger-120"
                                                        ></i
                                                        ><span
                                                            class="text-black"
                                                        >
                                                            Revision</span
                                                        ></a
                                                    >
                                                    <a
                                                        :href="
                                                            item.file_exists
                                                                ? '/commercial/import/pi/pi_download/' +
                                                                  item.id
                                                                : '#'
                                                        "
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="fa fa-download"
                                                            :class="
                                                                item.file_exists
                                                                    ? 'text-success'
                                                                    : 'text-muted'
                                                            "
                                                        ></i>
                                                        <span class="text-black"
                                                            >Download</span
                                                        >
                                                    </a>

                                                    <a
                                                        v-if="
                                                            parseInt(
                                                                item.btb_status
                                                            ) === 0
                                                        "
                                                        @click="
                                                            returnModal(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        :disabled="
                                                            item.status == 1 ||
                                                            item.status == 6
                                                                ? false
                                                                : true
                                                        "
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="fa fa-arrow-circle-left"
                                                            :class="
                                                                item.status ==
                                                                    1 ||
                                                                item.status == 6
                                                                    ? ''
                                                                    : 'text-muted'
                                                            "
                                                        ></i>
                                                        <span class="text-black"
                                                            >Return</span
                                                        >
                                                    </a>
                                                </div>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                    </v-main>

                    <!-- Return modal -->
                    <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6>Return to Merchandiser</h6>
                                <v-spacer></v-spacer>
                                <button
                                    type="button"
                                    class="close"
                                    @click="dialog = false"
                                >
                                    <i class="fa fa-times"></i>
                                </button>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <textarea
                                            rows="3"
                                            v-model="inputField.comment"
                                            class="form-control"
                                            autocomplete="off"
                                        ></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>

                                <v-btn
                                    color="cyan darken-1"
                                    style="color: white"
                                    @click="returnToMerch"
                                >
                                    Return
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- Return modal -->
                </v-app>
            </div>
            <!-- edit-modal -->
            <!-- <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Edit Currency
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <v-row>
                                <v-col cols="12" sm="12" md="12">
                                    <v-text-field
                                        v-model="fieldsEdit.name"
                                        placeholder="Enter Name"
                                        label="Name"
                                        class="v-text-custom-font"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" md="12">
                                    <v-text-field
                                        v-model="fieldsEdit.symbol"
                                        placeholder="Enter Symbol"
                                        label="Symbol"
                                        class="v-text-custom-font"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-container>
                        <small class="required-indicator-color"
                            >*indicates required field</small
                        >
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
                        <v-btn color="blue darken-1" text @click="update()">
                            Update
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog> -->
            <!-- delete modal -->
            <!-- <v-dialog v-model="dialogDelete" max-width="500px">
                <v-card>
                    <v-card-title class="font-weight-bold text-center"
                        >Are you sure you want to delete
                        {{ fieldsEdit.name }}?</v-card-title
                    >
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogDelete = false"
                            >Cancel</v-btn
                        >
                        <v-btn color="blue darken-1" text @click="deleteConfirm"
                            >OK</v-btn
                        >
                        <v-spacer></v-spacer>
                    </v-card-actions>
                </v-card>
            </v-dialog> -->
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "SalesContract",
    data() {
        return {
            url: window.location.origin,
            filterSalesContractNo: "",
            filterPiNo: "",
            filterSupplier: "",
            dialogDelete: false,
            dialog: false,
            selectedIndex: "",
            inputField: {
                comment: "",
                selected_pi_id: null,
                status: null,
            },
            fields: {
                name: "",
                symbol: "",
            },
            fieldsEdit: {
                name: "",
                symbol: "",
                id: "",
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",

                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Sales Contract No.",
                    value: "sales_contract_no",
                    align: "left",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PI No",
                    value: "pi_no",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "supplier",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "PI Qty",
                    value: "total_pi_qty",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "PI Value",
                    value: "total_pi_value",
                    align: "right",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Category",
                    value: "pi_category",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ship Mode",
                    value: "ship_mode",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "PI Date",
                    value: "pi_date",
                    align: "center",
                    width: "110px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BTB Status",
                    value: "btb_status",
                    align: "center",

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
        };
    },

    props: ["dbdata"],

    mounted() {
        // console.log('hi');
    },
    created() {
        this.tableData = this.dbdata;
        // console.log(this.tableData);
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterSalesContractNo) {
                conditions.push(this.filterSalesContractNoData);
            }
            if (this.filterPiNo) {
                conditions.push(this.filterPiNoData);
            }
            if (this.filterSupplier) {
                conditions.push(this.filterSupplierData);
            }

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
        filterSalesContractNoData(item) {
            return item.sales_contract_no
                .toLowerCase()
                .includes(this.filterSalesContractNo.toLowerCase());
        },
        filterPiNoData(item) {
            return item.pi_no
                .toLowerCase()
                .includes(this.filterPiNo.toLowerCase());
        },
        filterSupplierData(item) {
            return item.supplier
                .toLowerCase()
                .includes(this.filterSupplier.toLowerCase());
        },
        returnModal(item, index) {
            this.selectedIndex = index;
            this.inputField.selected_pi_id = item.id;
            this.inputField.status = item.status;

            if (confirm("Are you sure?")) {
                this.dialog = true;
            }
        },
        returnToMerch() {
            if (("return", this.inputField.comment.trim() == "")) {
                $.notify("Provide a valid Reason", "error");
            } else {
                let status = 2;
                if (this.inputField.status == "6") {
                    status = 7;
                }
                try {
                    axios
                        .post(
                            "/commercial/import/pi/return_to_merch",
                            this.inputField
                        )
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type == "success") {
                                this.tableData[this.selectedIndex].status =
                                    status;
                                // this.tableData.splice(this.selectedIndex, 1);
                                this.dialog = false;
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }
        },
        // save() {
        //     try {
        //         axios
        //             .post("/commercial/setup/currency", this.fields)

        //             .then((response) => {
        //                 //    console.log(response.data);
        //                 if (response.data.type === "success") {
        //                     this.filteredData.unshift(response.data.value);
        //                     this.fields = {
        //                         name: "",
        //                         symbol: "",
        //                     };
        //                 }
        //                 $.notify(response.data.message, response.data.type);
        //             });
        //     } catch (e) {
        //         console.log(e);
        //     }
        // },
        // editCurrency(data, k) {
        //     // console.log(data);
        //     this.fieldsEdit.name = data.currency_name;
        //     this.fieldsEdit.symbol = data.currency_symbol;
        //     this.fieldsEdit.id = data.id;
        //     this.fieldsEdit.index = k;
        //     // $("#editModal").modal('show');
        //     this.dialog = true;
        // },
        // update() {
        //     try {
        //         axios
        //             .patch(
        //                 "/commercial/setup/currency/" + this.fieldsEdit.id,
        //                 this.fieldsEdit
        //             )

        //             .then((response) => {
        //                 // console.log(response.data);
        //                 if (response.data.type === "success") {
        //                     var k = this.fieldsEdit.index;
        //                     this.filteredData[k].currency_name =
        //                         response.data.value.currency_name;
        //                     this.filteredData[k].currency_symbol =
        //                         response.data.value.currency_symbol;
        //                     this.fieldsEdit = {
        //                         name: "",
        //                         symbol: "",
        //                         id: "",
        //                     };
        //                     this.dialog = false;
        //                 }

        //                 $.notify(response.data.message, response.data.type);
        //             });
        //     } catch (e) {
        //         console.log(e);
        //     }
        // },
        // deleteCurrency(data, k) {
        //     this.dialogDelete = true;
        //     this.fieldsEdit.id = data.id;
        //     this.fieldsEdit.name = data.currency_name;
        //     this.fieldsEdit.index = k;
        // },

        // deleteConfirm() {
        //     try {
        //         axios
        //             .delete("/commercial/setup/currency/" + this.fieldsEdit.id)

        //             .then((response) => {
        //                 if (response.data.type === "success") {
        //                     var k = this.fieldsEdit.index;
        //                     this.filteredData.splice(k, 1);
        //                     this.dialogDelete = false;
        //                 }

        //                 $.notify(response.data.message, response.data.type);
        //             });
        //     } catch (e) {
        //         console.log(e);
        //     }
        // },
    },
};
</script>
