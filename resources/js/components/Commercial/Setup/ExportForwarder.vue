<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addExportForwarder"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Export Forwarder List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.address="{ item }">
                                            <div v-html="item.address" style="line-height: 1;" class="address"></div>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editExportForwarder(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteExportForwarder(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                    <!-- delete modal -->
                    <v-dialog v-model="dialogDelete" max-width="500px">
                        <v-card>
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.name}}?</v-card-title>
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
            <!-- Start :: Add Edit Modal -->
            <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary">{{modalTitle}}</h4>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i class="fa fa-window-close text-white"></i></a>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row" v-if="modalType == 'Add'">
                                        <div class="col-6">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="name" v-model="fields.name" placeholder="Name" autocomplete="off" />
                                                <label for="name">Name</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="license_no" v-model="fields.license_no" placeholder="License No" autocomplete="off" />
                                                <label for="license_no">License No</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row" v-for="(exportForwarderAddress,i) in fields.exportForwarderAddress" :key="i">
                                                <div class="col-12">
                                                    <label for="address"><span style="color: red;">*</span>Export Forwarder Address</label>
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <!-- <textarea class="form-control" rows="2" id="address" v-model="fields.address"></textarea> -->
                                                        <editor
                                                            v-model="exportForwarderAddress.export_forwarder"
                                                            api-key="faf0twj1mmowjxpb93929wl92zrhfrz3fk7q13nb8546k86o"
                                                            :init="{
                                                            height: 250,
                                                            menubar: false,
                                                            plugins: [
                                                            'advlist autolink lists link charmap print preview anchor',
                                                            'searchreplace visualblocks code fullscreen',
                                                            'insertdatetime media table paste code help wordcount','table advtable tableofcontents'
                                                            ],
                                                            toolbar:
                                                            'undo redo | formatselect | bold italic backcolor | \
                                                            alignleft aligncenter alignright alignjustify | \
                                                            bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                        }"
                                                        />
                                                    </div>
                                                </div>

                                                <div class="col-12 text-right">
                                                    <button v-if="i !== 0" type="button" class="btn btn-xs btn-danger text-white" @click="removeExportForwarderRow(i)">
                                                        <i class="ace-icon fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 text-right">
                                                    <button type="button" class="btn btn-xs btn-success text-white" @click="addExportForwarderRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-if="modalType == 'Update'">
                                        <div class="col-6">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="name" v-model="fieldsEdit.name" placeholder="Name" autocomplete="off" />
                                                <label for="name">Name</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="license_no" v-model="fieldsEdit.license_no" placeholder="license_no" autocomplete="off" />
                                                <label for="license_no">License No</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="address"><span style="color: red;">*</span> Export Forwarder Address</label>
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <!-- <textarea class="form-control" rows="2" id="address" v-model="fields.address"></textarea> -->
                                                <editor
                                                    v-model="fieldsEdit.address"
                                                    api-key="faf0twj1mmowjxpb93929wl92zrhfrz3fk7q13nb8546k86o"
                                                    :init="{
                                                            height: 250,
                                                            menubar: false,
                                                            plugins: [
                                                            'advlist autolink lists link charmap print preview anchor',
                                                            'searchreplace visualblocks code fullscreen',
                                                            'insertdatetime media table paste code help wordcount','table advtable tableofcontents'
                                                            ],
                                                            toolbar:
                                                            'undo redo | formatselect | bold italic backcolor | \
                                                            alignleft aligncenter alignright alignjustify | \
                                                            bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                        }"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End :: Add Edit Modal -->
        </div>
    </div>
</template>
<script>
    import Editor from "@tinymce/tinymce-vue";
    export default {
        name: "exportForwarderAddress",
        components: {
            editor: Editor,
        },
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                tags: [],
                dialogDelete: false,
                dialogUpdateCheck: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    name: "",
                    license_no:"",
                    exportForwarderAddress: [{ export_forwarder: "" }],
                },
                fieldsEdit: {
                    name: "",
                    license_no:"",
                    address: "",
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
                    {
                        text: "Name",
                        value: "name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Address",
                        value: "address",
                        align: "left",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "License No",
                        value: "license_no",
                        align: "center",
                        //   width: "25%",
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

                errors: {},
            };
        },
        props: ["attributes"],
        created() {},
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
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios
                    .get(this.url + "/commercial/setup/export_forwarder_list", {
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
            addExportForwarderRow() {
                this.fields.exportForwarderAddress.push({ export_forwarder: "" });
            },
            removeExportForwarderRow(index) {
                if (this.fields.exportForwarderAddress.length !== 1) {
                    this.fields.exportForwarderAddress.splice(index, 1);
                }
            },

            addExportForwarder() {
                (this.fields = {
                    name: "",
                    license_no:"",
                    exportForwarderAddress: [{ export_forwarder: "" }],
                }),
                    (this.modalType = "Add");
                this.modalTitle = `Add Export Forwarder`;
                this.dialog = true;
            },
            deleteExportForwarder(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.address = data.address;
                this.fieldsEdit.name = data.name;
                this.fieldsEdit.license_no = data.license_no;
                this.fieldsEdit.index = k;
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/commercial/setup/export_forwarder/" + this.fieldsEdit.id)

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

            editExportForwarder(data, k) {
                console.log(data);
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.address = data.address;
                this.fieldsEdit.name = data.name;
                this.fieldsEdit.license_no = data.license_no;
                this.fieldsEdit.index = k;
                this.modalType = "Update";
                this.modalTitle = `Edit Export Forwarder`;
                this.dialog = true;
            },

            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.patch("/commercial/setup/export_forwarder/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].license_no = response.data.value.license_no;
                            this.filteredData[k].address = response.data.value.address;
                            this.fieldsEdit = {
                                name: "",
                                address: "",
                                license_no:""
                            };
                            this.dialogUpdateCheck = false;
                        }
                        this.dialog = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            save() {
                axios.post("/commercial/setup/export_forwarder", this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.getDataLoad();
                        this.fields = {
                            name: "",
                            license_no:"",
                            exportForwarderAddress: [{ export_forwarder: "" }],
                        };
                        this.dialog = false;
                    }

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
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
    .address p{margin: 0;}
</style>
