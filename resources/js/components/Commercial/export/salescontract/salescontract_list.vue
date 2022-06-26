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
                                        Sales Contract List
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
                                        <template
                                            v-slot:header.lc_contract_no="{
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
                                                                filterLcContractNo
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
                                                        v-model="filterLcContractNo"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="filterLcContractNo = ''"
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
                                            v-slot:header.b_name="{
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
                                                                filterBuyer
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
                                                        v-model="filterBuyer"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterBuyer = ''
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
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <a
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                @click="
                                                    editCurrency(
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
                                                    deleteCurrency(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i class="fa fa-trash"></i
                                            ></a>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                    </v-main>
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
            filterLcContractNo: "",
            filterBuyer: "",
            dialogDelete: false,
            dialog: false,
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
                    text: "Export LC / Contract No",
                    value: "lc_contract_no",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "hr_unit_name",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract No By",
                    value: "contract_no_by",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract Qty",
                    value: "contract_qty",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Elc Date",
                    value: "elc_date",
                    align: "center",
                    width: '110px',
                    filterable: true,
                    divider: true,
                },
                {
                    text: "LC Type",
                    value: "lc_contract_type",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "15%",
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

            if (this.filterLcContractNo) {
                conditions.push(this.filterLcContractNoData);
            }
            if (this.filterBuyer) {
                conditions.push(this.filterBuyerData);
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
        filterLcContractNoData(item) {
            return item.lc_contract_no
                .toLowerCase()
                .includes(this.filterLcContractNo.toLowerCase());
        },
        filterBuyerData(item) {
            return item.b_name
                .toLowerCase()
                .includes(this.filterBuyer.toLowerCase());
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
