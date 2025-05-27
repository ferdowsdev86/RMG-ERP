<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addWarehouse"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Warehouse List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editWarehouse(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" v-if="is_approval" @click="deleteWarehouse(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                <div role="warehouse" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary">{{modalTitle}}</h4>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i class="fa fa-window-close text-white"></i></a>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row" v-if="modalType == 'Add'">
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fields.location_id" :options="locationList" label="hr_location_name" :reduce="unit=>unit.hr_location_id" id="unit"> </v-select>
                                                <label for="unit">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row" v-for="(warehouse,i) in fields.warehouse" :key="i">
                                                <div class="col-11">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <textarea class="form-control" rows="1" :id="'name-'+i" v-model="warehouse.name"></textarea>
                                                        <label :for="'name-'+i">Warehouse</label>
                                                    </div>
                                                </div>

                                                <div class="col-1">
                                                    <button v-if="i !== 0 && (isSuperAdmin() || isDeveloper())" type="button" class="btn btn-xs btn-danger text-white" @click="removeWarehouseRow(i)">
                                                        <i class="ace-icon fa fa-trash"></i>
                                                    </button>

                                                    <button type="button" v-if="i == 0" class="btn btn-xs btn-success text-white" @click="addWarehouseRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-if="modalType == 'Update'">
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fieldsEdit.location_id" :options="locationList" label="hr_location_name" :reduce="unit=>unit.hr_location_id" id="unit"> </v-select>
                                                <label for="unit">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <textarea class="form-control" rows="1" :id="'name'" v-model="fieldsEdit.name"></textarea>
                                                <label :for="'name'">Warehouse</label>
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
    export default {
        name: "storeInventoryWarehouse",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                dialogDelete: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    location_id: "",
                    warehouse: [{ name: "" }],
                },
                fieldsEdit: {
                    location_id: "",
                    name: "",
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
                        text: "Unit",
                        value: "location.hr_location_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Warehouse",
                        value: "name",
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
                locationList: [],
                errors: {},
            };
        },
        props: ["attributes", "candelete"],
        created() {
            this.tableData = this.attributes.warehouse;
            this.locationList = this.attributes.locationList;
            this.is_approval = this.candelete;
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
                    .get(this.url + "/store_inventory/setup/warehouse_list", {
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
                        console.log(response.data);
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
            addWarehouse() {
                (this.fields = {
                    location_id: "",
                    warehouse: [{ name: "" }],
                }),
                    (this.modalType = "Add");
                this.modalTitle = `Add Warehouse`;
                this.dialog = true;
            },
            deleteWarehouse(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.name = data.name;
                this.fieldsEdit.index = k;
            },
            deleteConfirm() {
                try {
                    axios.delete("/store_inventory/setup/warehouse/" + this.fieldsEdit.id).then((response) => {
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

            addWarehouseRow() {
                this.fields.warehouse.push({ documents_address: "" });
            },
            removeWarehouseRow(index) {
                if (this.fields.warehouse.length !== 1) {
                    this.fields.warehouse.splice(index, 1);
                }
            },

            editWarehouse(data, k) {
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.name = data.name;
                this.fieldsEdit.location_id = parseInt(data.location.hr_location_id);
                this.fieldsEdit.index = k;
                this.modalType = "Update";
                this.modalTitle = `Edit Warehouse`;
                this.dialog = true;
            },

            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.patch("/store_inventory/setup/warehouse/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].location_id = response.data.value.location_id;
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].location = response.data.value.location;

                            this.fieldsEdit = {
                                location_id: "",
                                name: "",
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
                axios.post("/store_inventory/setup/warehouse", this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.getDataLoad();
                        this.fields = {
                            location_id: "",
                            warehouse: [{ name: "" }],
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
</style>
