<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-info btn-sm" @click="excelDataUpload"><i class="fa fa-file-excel-o"></i>Excel</button>
                    <button class="btn btn-primary btn-sm" @click="addPermissions"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Permission List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editPermissions(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>

        <!-- excel modal -->
        <div id="dialogExcel-modal" v-if="dialogExcel" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Excel File Upload</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-link btn-sm" @click="dialogExcel = false"><i class="fa fa-window-close text-drak"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="form-group has-float-label has-required">
                                            <input type="file" class="form-control" style="line-height: 16px;" id="file_upload" v-on:change="onExcelFile" />
                                            <label for="file_upload">File Upload</label>
                                        </div>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <a href="/assets/excel/adminstrator/sampleAddPermission.xlsx" download>
                                            Sample Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-outline-success btn-sm" @click="excelDataSave()"><i class="fa fa-save"></i> Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- excel modal -->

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
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="name" v-model="fields.name" placeholder="Name" autocomplete="off" />
                                                    <label for="name">Name</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.module" :options="moduleList" label="module" :reduce="(module) => module.module" placeholder="Choose module..."></v-select>

                                                    <!-- <input type="text" class="form-control" id="module" v-model="fields.module" placeholder="module" autocomplete="off" /> -->
                                                    <label for="module">Module</label>
                                                </div>
                                            </div>
                                            <div class="col-12" v-if="modalType == 'Add'">
                                                <div class="row" v-for="(group,i) in fields.groupList" :key="i">
                                                    <div class="col-11">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input class="form-control" :id="'documents_address'" v-model="group.groups" autocomplete="off" />
                                                            <label :for="'documents_address'">Groups</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-1">
                                                        <button v-if="i !== 0" type="button" class="btn btn-xs btn-danger text-white" @click="removeShippingDocumentRow(i)">
                                                            <i class="ace-icon fa fa-trash"></i>
                                                        </button>

                                                        <button type="button" v-if="i == 0" class="btn btn-xs btn-success text-white" @click="addShippingDocumentRow">
                                                            <i class="ace-icon fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12" v-if="modalType == 'Update'">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="groups" v-model="fields.groups" placeholder="groups" autocomplete="off" />
                                                    <label for="groups">Groups</label>
                                                </div>
                                            </div>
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
</template>
<script>
    export default {
        name: "addPermission",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                dialogDelete: false,
                dialogExcel: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    name: "",
                    module: "",
                    groupList: [{ groups: "" }],
                },
                fieldsEdit: {
                    name: "",
                    module: "",
                    groups: "",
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
                        text: "Module",
                        value: "module",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Groups",
                        value: "groups",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Action",
                        value: "actions",
                        align: "center",
                        //   width: "25%",
                        sortable: false,
                        divider: true,
                        class: "custom-header",
                    },
                ],
                tableData: [],
                moduleList: [],
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.permissions;
            this.moduleList = this.attributes.module;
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
                    .get(this.url + "/hr/adminstrator/user/add-permission/list", {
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
            excelDataUpload() {
                this.dialogExcel = true;
            },
            addShippingDocumentRow() {
                this.fields.groupList.push({ groups: "" });
            },
            removeShippingDocumentRow(index) {
                if (this.fields.groupList.length !== 1) {
                    this.fields.groupList.splice(index, 1);
                }
            },

            onExcelFile(e) {
                this.file_upload = e.target.files[0];
                console.log(this.file_upload);
            },
            addPermissions() {
                this.fields = {
                    name: "",
                    module: "",
                    groupList: [{ groups: "" }],
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = "Add Permission";
            },

            excelDataSave() {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                formData.append("excelDataFile", this.file_upload);

                axios.post("/hr/adminstrator/user/add-permission/excel_data_upload", formData, config).then((response) => {
                    console.log(response.data.id);

                    if (response.data.status === true) {
                        this.getDataLoad();
                        this.dialogExcel = false;
                    }

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
            editPermissions(data, k) {
                this.fields.id = data.id;
                this.fields.name = data.name;
                this.fields.module = data.module;
                this.fields.groups = data.groups;
                this.fields.index = k;
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = "Edit";
            },

            update() {
                try {
                    axios.patch("/hr/adminstrator/user/add-permission/" + this.fields.id, this.fields).then((response) => {
                        var k = this.fields.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.filteredData[k].id = response.data.value.id;
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].module = response.data.value.module;
                            this.filteredData[k].groups = response.data.value.groups;

                            this.fields = {
                                name: "",
                                module: "",
                                groups: "",
                            };
                        }
                        this.dialog = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                axios.post("/hr/adminstrator/user/add-permission/add", this.fields).then((response) => {
                    console.log(this.filteredData);
                    if (response.data.status === true) {
                        // this.filteredData.unshift(response.data.value);
                        this.getDataLoad();
                        this.dialog = false;
                    }
                    this.fields = {
                        name: "",
                        module: "",
                        groupList: [{ groups: "" }],
                    };

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
        },
    };
</script>
<style>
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
