<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    PassBook & Volume List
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
                                    <template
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
                                    </template>

                                    <template v-slot:item.actions="{ item }">
                                        <a
                                            type="button"
                                            class="btn btn-xs btn-success text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="PassBook And Volume"
                                            @click="edit(item.id)"
                                            ><i
                                                class="ace-icon fa fa-pencil"
                                            ></i
                                        ></a>
                                        <a
                                            type="button"
                                            class="btn btn-xs btn-info text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="View"
                                            @click="view(item.id)"
                                            ><i class="ace-icon fa fa-eye"></i
                                        ></a>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
        <v-app>
            <!-- Passbook & Volume Edit  modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Passbook & Volume Entry
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-6">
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
                                        <input
                                            id="supplier"
                                            type="text"
                                            v-model="inputField.supplier"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="supplier">Supplier</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            id="passbook_page_no"
                                            type="text"
                                            v-model="
                                                inputField.passbook_page_no
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Passbook Page No"
                                        />
                                        <label for="passbook_page_no"
                                            >Passbook Page No</label
                                        >
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input
                                            id="lc"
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
                                            type="text"
                                            v-model="inputField.value"
                                            id="value"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="value">Value</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="
                                                inputField.passbook_volume_no
                                            "
                                            id="passbook_volume_no"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Passbook Volume No"
                                        />
                                        <label for="passbook_volume_no"
                                            >Passbook Volume No</label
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
                        <v-btn color="blue darken-1" @click="update">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- Passbook & Volume Edit modal -->

            <!-- Passbook & Volume View  modal -->
            <v-dialog v-model="viewDialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <div class="row">
                            <div class="col text-info">
                                Passbook & Volume Entry
                            </div>
                            <div class="col text-right">
                                <a
                                    data-toggle="tooltip"
                                    data-dismiss="modal"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Back"
                                    class="btn btn-danger btn-xs"
                                    @click="viewDialog = false"
                                    ><i
                                        class="fa fa-window-close text-white"
                                    ></i
                                ></a>
                            </div>
                        </div>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-sm table-bordered table-hover"
                                        >
                                            <tbody>
                                                <tr>
                                                    <th>File</th>
                                                    <td>
                                                        {{ inputField.file }}
                                                    </td>
                                                    <th>LC #</th>
                                                    <td>{{ inputField.lc }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Value</th>
                                                    <td>
                                                        {{ inputField.value }}
                                                    </td>

                                                    <th>Supplier</th>
                                                    <td>
                                                        {{
                                                            inputField.supplier
                                                        }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Passbook Page No</th>
                                                    <td>
                                                        {{
                                                            inputField.passbook_page_no
                                                        }}
                                                    </td>
                                                    <th>Passbook Volume No</th>
                                                    <td>
                                                        {{
                                                            inputField.passbook_volume_no
                                                        }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                </v-card>
            </v-dialog>
            <!-- Passbook & Volume View modal -->
        </v-app>
    </div>
</template>

<script>
export default {
    name: "Passbook_And_Volume_List",
    data() {
        return {
            dialog: false,
            viewDialog: false,
            inputField: {
                import_master_id: "",
                file: "",
                supplier: "",
                lc: "",
                value: "",
                passbook_page_no: "",
                passbook_volume_no: "",
            },
            filterIlcNbrInput: "",
            search: "",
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
                    text: "File",
                    value: "file",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "ILC Nbr",
                    value: "lc_number",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "pkg_value",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Pkg",
                    value: "package",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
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

            if (this.filterIlcNbrInput) {
                conditions.push(this.filterIlcNbr);
            }
            if (this.filterItemNameInput) {
                conditions.push(this.filterItemName);
            }
            if (this.filterItemCodeInput) {
                conditions.push(this.filterItemCode);
            }
            if (this.filterDescriptionInput) {
                conditions.push(this.filterDescription);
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
        filterIlcNbr(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterIlcNbrInput.toLowerCase());
        },
        view(id) {
            this.inputField.import_master_id = id;
            this.inputField.file = "";
            this.inputField.lc = "";
            this.inputField.supplier = "";
            this.inputField.value = "";
            this.inputField.passbook_page_no = "";
            this.inputField.passbook_volume_no = "";
            try {
                axios
                    .get(
                        "/commercial/import/passbook_and_volume/" + id + "/edit"
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.inputField.file = response.data.value.file;
                            this.inputField.lc = response.data.value.lc_number;
                            this.inputField.supplier =
                                response.data.value.sup_name;
                            this.inputField.value = response.data.value.value;
                            this.inputField.passbook_page_no =
                                response.data.value.passbook_page_no;
                            this.inputField.passbook_volume_no =
                                response.data.value.passbook_volume_no;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
            this.viewDialog = true;
        },
        edit(id) {
            this.inputField.import_master_id = id;
            this.inputField.file = "";
            this.inputField.lc = "";
            this.inputField.supplier = "";
            this.inputField.value = "";
            this.inputField.passbook_page_no = "";
            this.inputField.passbook_volume_no = "";
            try {
                axios
                    .get(
                        "/commercial/import/passbook_and_volume/" + id + "/edit"
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.inputField.file = response.data.value.file;
                            this.inputField.lc = response.data.value.lc_number;
                            this.inputField.supplier =
                                response.data.value.sup_name;
                            this.inputField.value = response.data.value.value;
                            this.inputField.passbook_page_no =
                                response.data.value.passbook_page_no;
                            this.inputField.passbook_volume_no =
                                response.data.value.passbook_volume_no;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
            this.dialog = true;
        },
        update() {
            let self = this;
            try {
                axios
                    .put(
                        "/commercial/import/passbook_and_volume/" +
                            this.inputField.import_master_id,
                        this.inputField
                    )
                    .then(function (response) {
                        if (response.data.type === "success") {
                            self.dialog = false;
                            $.notify(response.data.message, response.data.type);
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
