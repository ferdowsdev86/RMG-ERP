<template>
    <div class="row">
        <div class="col-sm-4">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h6>Master</h6>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    v-model="fields.unit"
                                    :options="unit"
                                    label="hr_unit_short_name"
                                    :reduce="
                                        (hr_unit_short_name) =>
                                            hr_unit_short_name.hr_unit_short_name
                                    "
                                    placeholder="Select Unit"
                                >
                                    <template
                                        slot="option.id"
                                        slot-scope="option"
                                    >
                                        <div
                                            style="
                                                display: flex;
                                                align-items: baseline;
                                            "
                                        >
                                            <p>
                                                {{ option.hr_unit_short_name }}
                                            </p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="unit"> Unit </label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    v-model="fields.item"
                                    :options="item"
                                    label="name"
                                    :reduce="(name) => name.id"
                                    placeholder="Select Item"
                                >
                                    <template
                                        slot="option.id"
                                        slot-scope="option"
                                    >
                                        <div
                                            style="
                                                display: flex;
                                                align-items: baseline;
                                            "
                                        >
                                            <p>{{ option.item }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="item">Item </label>
                            </div>

                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    id="renewal-data"
                                    placeholder="Enter Renewal Data"
                                    class="form-control"
                                    v-model="fields.renewal_data"
                                    autocomplete="off"
                                    required
                                />
                                <label for="renewal_data">Renewal Data</label>
                            </div>

                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    id="expiry-data"
                                    placeholder="Enter Expiry Data"
                                    class="form-control"
                                    v-model="fields.expiry_data"
                                    autocomplete="off"
                                    required
                                />
                                <label for="expiry_data">Expiry Data</label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    :options="[
                                        { label: 'Active', value: 1 },
                                        { label: 'InActive', value: 0 },
                                    ]"
                                    v-model="fields.status"
                                    autocomplete="off"
                                    placeholder="Select Status"
                                    label="label"
                                    :reduce="(label) => label.value"
                                ></v-select>
                                <label for="status">Status</label>
                            </div>

                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    id="remarks"
                                    placeholder="Enter Remarks"
                                    class="form-control"
                                    v-model="fields.remarks"
                                    autocomplete="off"
                                />
                                <label for="remarks">Remarks </label>
                            </div>

                            <div class="form-group has-float-label">
                                <input
                                    type="file"
                                    id="file"
                                    placeholder="Enter File Upload"
                                    class="form-control"
                                    v-on:change="onFileChange1"
                                    autocomplete="off"
                                    style="height: auto"
                                />
                                <label for="file"> File Upload </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button class="btn btn-outline-success" @click="save">
                            <i class="fa fa-save"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Master Information List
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
                                            v-slot:header.name="{ header }"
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
                                                                filterNameInput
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
                                                            filterNameInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterNameInput = ''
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

                                        <!-- <template v-slot:header.category.category_name="{ header }">
                                                    {{ header.text }}
                                                    <v-menu offset-y :close-on-content-click="false">
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterCategoryInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                        </v-btn>
                                                    </template>
                                                    <div style="background-color: white; width: 280px">
                                                        <v-text-field
                                                        v-model="filterCategoryInput"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                        ></v-text-field>
                                                        <v-btn
                                                        @click="filterCategoryInput = ''"
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn>
                                                    </div>
                                                    </v-menu>
                                                </template> -->
                                        <template
                                            v-slot:header.description="{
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
                                                                filterRemarksInput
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
                                                        v-model="
                                                            filterRemarksInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterRemarksInput =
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
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template
                                            v-slot:item.expiry_date="{ item }"
                                        >
                                            <div
                                                :style="
                                                    item.expiry_date_background
                                                        ? 'color: red;'
                                                        : ''
                                                "
                                            >
                                                {{ item.expiry_date }}
                                            </div>
                                        </template>
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >

                                            <a
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                @click="
                                                    editSubCategory(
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
                                                    deleteSubCategory(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i class="fa fa-trash"></i
                                            ></a>

                                            <!-- <a
                                                :href="'#'"
                                                class="btn btn-xs btn-success text-white"
                                                @click="viewData(item.file)"

                                                ><i class="fa fa-file"></i>
                                            </a> -->

                                            <a
                                                type="button"
                                                class="btn btn-xs text-white article-update btn-success"
                                                :href="
                                                    '/compliance/master/master_file_download/' +
                                                    item.id
                                                "
                                                ><i
                                                    class="ace-icon fa fa-download bigger-120"
                                                ></i
                                            ></a>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- export button -->
                    <div class="table-footer-prepend d-flex pl-2 align-center">
                        <!-- <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="#089bab"
                                            v-on="on"

                                        >
                                        <i class="las la-print"></i>
                                    </v-btn>
                                    </template>
                                    <span>Print</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="red"
                                            v-on="on"

                                        >

                                        <i class="fa fa-file-excel-o"></i>
                                    </v-btn>
                                    </template>
                                    <span>Excell</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="green"
                                            v-on="on"

                                        >


                                        <i class="las la-file-csv"></i>
                                    </v-btn>
                                    </template>
                                    <span>CSV</span>
                                </v-tooltip> -->
                    </div>
                    <!-- export button -->
                </v-app>
            </div>
            <!-- edit-modal -->
            <v-row justify="center">
                <v-dialog v-model="dialog" persistent max-width="500px">
                    <v-card>
                        <v-card-title class="modal-card-title">
                            <h6 class="font-weight-bold modal-h4 text-center">
                                Edit Master Information
                            </h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="col">
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <v-select
                                            v-model="fieldsEdit.unit"
                                            :options="unit"
                                            label="hr_unit_short_name"
                                            :reduce="
                                                (hr_unit_short_name) =>
                                                    hr_unit_short_name.hr_unit_short_name
                                            "
                                            placeholder="Select Unit"
                                        >
                                            <template
                                                slot="option.id"
                                                slot-scope="option"
                                            >
                                                <div
                                                    style="
                                                        display: flex;
                                                        align-items: baseline;
                                                    "
                                                >
                                                    <p>
                                                        {{
                                                            option.hr_unit_short_name
                                                        }}
                                                    </p>
                                                </div>
                                            </template>
                                        </v-select>
                                        <label for="category">Unit </label>
                                    </div>

                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <v-select
                                            v-model="fieldsEdit.item_id"
                                            :options="item"
                                            label="name"
                                            :reduce="(item) => item.id"
                                            placeholder="Select Item"
                                        >
                                            <template
                                                slot="option.id"
                                                slot-scope="option"
                                            >
                                                <div
                                                    style="
                                                        display: flex;
                                                        align-items: baseline;
                                                    "
                                                >
                                                    <p>{{ option.name }}</p>
                                                </div>
                                            </template>
                                        </v-select>
                                        <label for="item">Item </label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="renewal-data"
                                            placeholder="Enter Renewal Data"
                                            class="form-control"
                                            v-model="fieldsEdit.renewal_data"
                                            autocomplete="off"
                                        />
                                        <label for="renewal_data"
                                            >Renewal Data</label
                                        >
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="expiry-data"
                                            placeholder="Enter Expiry Data"
                                            class="form-control"
                                            v-model="fieldsEdit.expiry_data"
                                            autocomplete="off"
                                            required
                                        />
                                        <label for="expiry_data"
                                            >Expiry Data</label
                                        >
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="status"
                                            id="status"
                                            placeholder="Enter Status Name"
                                            class="form-control"
                                            v-model="fieldsEdit.status"
                                            autocomplete="off"
                                            required
                                        />
                                        <label for="status">Status</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="remarks"
                                            placeholder="Enter Remarks"
                                            class="form-control"
                                            v-model="fieldsEdit.remarks"
                                            autocomplete="off"
                                        />
                                        <label for="remarks">Remarks </label>
                                    </div>

                                    <!-- <div class="form-group has-float-label">
                                        <input type="file" id="file" placeholder="Enter File Upload"
                                            class="form-control" v-on:change="onFileChange1" autocomplete="off" />
                                        <label for="file"> File Upload </label>
                                    </div> -->
                                </div>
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
                </v-dialog>
            </v-row>
            <!-- edit-modal -->

            <!-- delete modal -->

            <v-dialog v-model="dialogDelete" max-width="500px">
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
            </v-dialog>
            <!-- delete modal -->
        </div>

        <div
            class="modal fade"
            id="viewModal2"
            tabindex="-1"
            aria-labelledby="viewModal2"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-lg">
                <div class="modal-content border border-primary">
                    <div class="modal-header">
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <img
                                    v-bind:src="dataView"
                                    width="550px"
                                    height="500px"
                                    download
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.page-content -->
</template>
<script>
export default {
    name: "SubCategory",
    data() {
        return {
            filterNameInput: "",
            file1: "",
            dataView: {},
            filterCategoryInput: "",
            filterRemarksInput: "",
            dialogDelete: false,
            dialogView: false,
            dialog: false,
            fields: {
                unit: "",
                item: "",
                renewal_data: "",
                expiry_data: "",
                status: "",
                remarks: "",
            },
            fieldsEdit: {
                unit: "",
                item_id: "",
                renewal_data: "",
                expiry_data: "",
                status: "",
                remarks: "",
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Unit",
                    value: "unit",
                    align: "center",
                    width: "23%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Item",
                    value: "item.name",
                    align: "center",
                    width: "23%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Renewal Date",
                    value: "renewal_date",
                    align: "center",
                    width: "23%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Expiry Date",
                    value: "expiry_date",
                    align: "center",
                    width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Remarks",
                    value: "remarks",
                    align: "center",
                    width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "130px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
        };
    },
    props: ["unit", "item", "master_report"],

    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
    },

    created() {
        this.tableData = this.master_report;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterCategoryInput) {
                conditions.push(this.filterCategory);
            }
            if (this.filterRemarksInput) {
                conditions.push(this.filterRemarks);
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
        viewData(data) {
            this.dataView = data;
            console.log(this.dataView);
            $("#viewModal2").modal("show");
        },
        onFileChange1(e) {
            this.file1 = e.target.files[0];
            console.log(this.file1);
        },

        downloadItem(url, label) {
            console.log(url);
            alert("hi");

            axios
                .get(
                    "http://127.0.0.1:8000/storage/fileUploadMasterReport/" +
                        url +
                        ".png",
                    { responseType: "blob" }
                )
                .then((response) => {
                    const blob = new Blob([response.data], {
                        type: "image/png",
                    });
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(blob);
                    link.download = label.item;
                    link.click();
                    URL.revokeObjectURL(link.href);
                })
                .catch(console.error);
        },
        filterName(item) {
            return item.name
                ?.toLowerCase()
                .includes(this.filterNameInput.toLowerCase());
        },
        filterCategory(item) {
            return item.category.category_name
                ?.toLowerCase()
                .includes(this.filterCategoryInput.toLowerCase());
        },
        filterRemarks(item) {
            return item.description
                ?.toLowerCase()
                .includes(this.filterRemarksInput.toLowerCase());
        },
        save() {
            try {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };

                console.log(this.fields);

                let formData = new FormData();
                formData.append("file1", this.file1);
                formData.append("fields", JSON.stringify(this.fields));
                //console.log(formData);
                //axios.post('compliance-master',this.fields)
                axios
                    .post("compliance-master", formData, config)
                    .then((response) => {
                        console.log(response.data);
                        if (response.data.type === "success") {
                            console.log(response.data.value);
                            this.filteredData.unshift(response.data.value);
                            this.fields = {};
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        editSubCategory(data, k) {
            console.log(data);

            this.fieldsEdit.id = data.id;
            this.fieldsEdit.unit = data.unit;
            this.fieldsEdit.item_id = data.item.id;
            this.fieldsEdit.item = data.item;
            this.fieldsEdit.renewal_data = data.renewal_date;
            this.fieldsEdit.expiry_data = data.expiry_date;
            this.fieldsEdit.status = data.status;
            this.fieldsEdit.remarks = data.remarks;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update() {
            try {
                axios
                    .patch(
                        "/compliance-master/" + this.fieldsEdit.id,
                        this.fieldsEdit
                    )

                    .then((response) => {
                        // console.log(response.data);
                        if (response.data.type === "success") {
                            var k = this.fieldsEdit.index;
                            console.log(response.data.value);

                            this.filteredData[k].unit =
                                response.data.value.unit;
                            this.filteredData[k].item.item_id =
                                response.data.value.item.item_id;
                            this.filteredData[k].renewal_data =
                                response.data.value.renewal_data;
                            this.filteredData[k].expiry_data =
                                response.data.value.expiry_data;
                            this.filteredData[k].status =
                                response.data.value.status;
                            this.filteredData[k].remarks =
                                response.data.value.remarks;
                            this.fieldsEdit = {
                                unit: "",
                                item: "",
                                renewal_data: "",
                                expiry_data: "",
                                status: "",
                                remarks: "",
                            };
                            this.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        deleteSubCategory(data, k) {
            this.dialogDelete = true;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.unit = data.unit;
            this.fieldsEdit.index = k;
        },

        deleteConfirm() {
            try {
                axios
                    .delete("/compliance-master/" + this.fieldsEdit.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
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

<style></style>
