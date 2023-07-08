<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addFile"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        File List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a v-if="item.status==1" class="btn btn-xs btn-info text-white" @click="editFile(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteFile(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
                                        </template>

                                        <template v-slot:item.status="{ item }">
                                            <i v-if="item.status==1" class="fa fa-check-circle-o text-success" style="font-size: 25px;" aria-hidden="true"></i>
                                            <i v-if="item.status==0" class="fa fa-times-circle text-danger" style="font-size: 25px;" aria-hidden="true"></i>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                    <!-- Start :: Add Modal -->
                    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                        <div role="document" class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-primary">
                                    <h4 class="modal-title text-white">File Generate</h4>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm text-white" @click="dialog = false">
                                        <i class="fa fa-window-close"></i>
                                    </a>
                                </div>
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 0px 15px;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <v-select
                                                            v-model="fields.hr_unit"
                                                            label="hr_unit_short_name"
                                                            @input="file_check(fields.hr_unit)"
                                                            :options="Object.values(units)"
                                                            :reduce="unit=>unit.hr_unit_id"
                                                            placeholder="Choose Unit..."
                                                        ></v-select>
                                                        <label for="type">Unit</label>
                                                        <small v-if="errors.hr_unit" class="text-danger">{{ errors.hr_unit[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="file_no" v-model="fields.file_no" placeholder="File No" autocomplete="off"/>
                                                        <label for="type">File No</label>
                                                        <small v-if="errors.file_no" class="text-danger">{{ errors.file_no[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <v-select
                                                            v-model="fields.bank_id"
                                                            label="bank_name"
                                                            :options="Object.values(banks)"
                                                            :reduce="bank=>bank.id"
                                                            placeholder="Choose Bank..."
                                                        ></v-select>
                                                        <label for="bank">Bank</label>
                                                        <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="save()">Generate</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Add Modal -->

                    <!-- Start :: Edit Modal -->
                    <div id="splTrack-modal" v-if="dialogEdit" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                        <div role="document" class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-primary">
                                    <h4 class="modal-title text-white">Edit File</h4>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm text-white" @click="dialogEdit = false">
                                        <i class="fa fa-window-close"></i>
                                    </a>
                                </div>
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 0px 15px;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="file_no" v-model="fieldsEdit.file_no" placeholder="File No" autocomplete="off" />
                                                        <label for="type">File No</label>
                                                    </div>
                                                
                                                </div>
                                                <div class="col-6">
                                                    <v-select v-model="fieldsEdit.status" label="value" :options="status" :reduce="status=>status.key" placeholder="Choose Status..."></v-select>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <v-select
                                                            v-model="fieldsEdit.bank_id"
                                                            label="bank_name"
                                                            :options="Object.values(banks)"
                                                            :reduce="bank=>bank.id"
                                                            placeholder="Choose Bank..."
                                                        ></v-select>
                                                        <label for="bank">Bank</label>
                                                        <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                                    </div>
                                                </div>
                                            
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="update()">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Edit Modal -->

                    <!-- delete modal -->
                    <v-dialog v-model="dialogDelete" max-width="500px">
                        <v-card>
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.file_no}}?</v-card-title>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                                <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                                <v-spacer></v-spacer>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- delete modal -->
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "cmFile",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                dialogDelete: false,
                dialog: false,
                dialogEdit: false,
                modalType: "Add",
                modalTitle: "",
                message: "",
                units: "",
                banks: [],
                fields: {
                    file_no: "",
                    hr_unit: "",
                    file_type: "",
                    status: "",
                    bank_id: "",
                },
                fieldsEdit: {
                    file_no: "",
                    hr_unit: "",
                    file_type: "",
                    status: "",
                    bank_id: "",
                },
                types: [
                    { key: 1, value: "Master For Fabric" },
                    { key: 2, value: "Machinery,Asset" },
                ],
                status: [
                    { key: 1, value: "created" },
                    { key: 0, value: "close" },
                ],
                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        width: "8%",
                        divider: true,
                        class: "custom-header",
                    },

                    {
                        text: "Unit",
                        value: "unit.hr_unit_short_name",
                        align: "center",
                        width: "23%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "File No",
                        value: "file_no",
                        align: "center",
                        width: "23%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Bank",
                        value: "bank.short_code",
                        align: "center",
                        width: "23%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Status",
                        value: "status",
                        align: "center",
                        width: "23%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Actions",
                        value: "actions",
                        width: "23%",
                        align: "center",
                        sortable: false,
                        divider: true,
                    },
                ],
                tableData: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.cmFile;
            this.units = this.attributes.unit;
            this.banks = this.attributes.banks;
        },
        computed: {
            filteredData() {
                let conditions = [];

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
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios
                    .get(this.url + "/commercial/setup/file_list", {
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
            addFile() {
                this.fields = {
                    file_no: "",
                    hr_unit: "",
                    file_type: "",
                    status: 1,
                };
                this.dialog = true;
            },
            deleteFile(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.file_no = data.file_no;
                this.fieldsEdit.index = k;
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/commercial/setup/file/" + this.fieldsEdit.id)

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

            file_check(data) {
                axios
                    .get("/commercial/setup/previous_file_check/" + data)
                    .then((response) => {
                        console.log(response.data);

                        if (response.data.file_no == null) {
                            if (data == 1) {
                                this.fields.file_no = "GB000";
                            } else if (data == 2) {
                                this.fields.file_no = "CB000";
                            } else if (data == 3) {
                                this.fields.file_no = "AB000";
                            } else {
                            }
                        } else {
                            this.message = "File : " + response.data.file_no;

                            this.fields.file_no = response.data.file_no;

                            let result = this.fields.file_no.substring(2);

                            if (data == 1) {
                                let addNumber = parseInt(result) + 1;
                                let text = addNumber.toString();
                                let length = text.length;

                                if (length == 1) {
                                    this.fields.file_no = "GB" + text.padStart(3, "0");
                                } else if (length == 2) {
                                    this.fields.file_no = "GB" + text.padStart(3, "0");
                                } else {
                                    this.fields.file_no = "GB" + (parseInt(result) + 1);
                                }
                            } else if (data == 2) {
                                let addNumber = parseInt(result) + 1;
                                let text = addNumber.toString();
                                let length = text.length;

                                if (length == 1) {
                                    this.fields.file_no = "CB" + text.padStart(3, "0");
                                } else if (length == 2) {
                                    this.fields.file_no = "CB" + text.padStart(3, "0");
                                } else {
                                    this.fields.file_no = "CB" + (parseInt(result) + 1);
                                }
                            } else if (data == 3) {
                                let addNumber = parseInt(result) + 1;
                                let text = addNumber.toString();
                                let length = text.length;

                                if (length == 1) {
                                    this.fields.file_no = "AB" + text.padStart(3, "0");
                                } else if (length == 2) {
                                    this.fields.file_no = "AB" + text.padStart(3, "0");
                                } else {
                                    this.fields.file_no = "AB" + (parseInt(result) + 1);
                                }
                            } else {
                            }
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            editFile(data, k) {
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.file_no = data.file_no;
                this.fieldsEdit.hr_unit = data.hr_unit;
                this.fieldsEdit.bank_id = data.bank_id ? parseInt(data.bank_id) : "";
                if (data.status == 1) {
                    this.fieldsEdit.status = "created";
                } else {
                    this.fieldsEdit.status = "close";
                }
                this.fieldsEdit.index = k;
                this.dialogEdit = true;
            },
            update() {
                // console.log(this.fieldsEdit);
                if (this.fieldsEdit.status == "created") {
                    this.fieldsEdit.status = 1;
                }
                if (this.fieldsEdit.status == "close") {
                    this.fieldsEdit.status = 2;
                }

                try {
                    axios.patch("/commercial/setup/file/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        var k = this.fieldsEdit.index;
                        // console.log(this.filteredData[k]);
                        this.filteredData[k].file_no = response.data.value.file_no;
                        this.filteredData[k].hr_unit = response.data.value.hr_unit;
                        this.filteredData[k].file_type = response.data.value.file_type;
                        this.filteredData[k].status = response.data.value.status;
                        this.filteredData[k].bank_id = response.data.value.bank_id;
                        this.filteredData[k].bank.short_code = response.data.value.bank.short_code;

                        this.fieldsEdit = {
                            id: "",
                            file_no: "",
                            hr_unit: "",
                            file_type: "",
                            status: "",
                            bank_id: "",
                        };

                        this.dialogEdit = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                this.errors = {
                    file_no: [],
                    hr_unit: [],
                    bank_id: [],
                };
                
                if(!this.fields.hr_unit){
                    this.errors['hr_unit'] = ["The unit field is required"];
                } else if (!this.fields.file_no) {
                    this.errors['file_no'] = ["The file no field is required"];
                }   else if(!this.fields.bank_id){
                    this.errors['bank_id'] = ["The Bank field is required"];
                } else {
                    axios.post("/commercial/setup/file", this.fields).then((response) => {
                        console.log(this.filteredData);
                        if (response.data.status === true) {
                            console.log(response.data.value);
                            this.filteredData.unshift(response.data.value);
                            this.dialog = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }
            },
        },
    };
</script>
<style scoped>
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
