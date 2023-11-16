<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click=" addShadeShrinkage"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Shade Shrinkage List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="tableData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editShadeShrinkage(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteShadeShrinkage(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.tape_color}}?</v-card-title>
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
                                            <template v-if="modalType === 'Add'">
                                                <div class="col-4">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <v-select v-model="fields.order_id" :options="orderList" label="order_code" :reduce="order=>order.order_id" id="order_id" @input="filter()"> </v-select>
                                                        <label for="order_id">Order</label>
                                                    </div>
                                                </div>
                                            </template>
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.po_id" :options="filterList" label="po_no" :reduce="item=>item.po_id" id="po_id" @input="filter()"> </v-select>
                                                    <label for="po_id">PO</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.clr_id" :options="filterList" label="clr_name" :reduce="item=>item.clr_id" id="color_id"> </v-select>
                                                    <label for="color_id">Color</label>
                                                </div>
                                            </div>

                                            <template v-if="modalType !== 'Add'">
                                                <div class="col-4"></div>
                                            </template>

                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'shade_id'" v-model="fields.shade" placeholder="Shade" autocomplete="off" />
                                                    <label :for="'shade_id'">Shade</label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" :id="'total_roll_id'" v-model="fields.total_roll" placeholder="Total Roll" autocomplete="off" />
                                                    <label :for="'total_roll_id'">Total Roll</label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" :id="'total_yds_id'" v-model="fields.total_yds" placeholder="Total Yard" autocomplete="off" />
                                                    <label :for="'total_yds_id'">Total Yard</label>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'shrinkage_id'" v-model="fields.shrinkage" placeholder="Shrinkage" autocomplete="off" />
                                                    <label :for="'shrinkage_id'">Shrinkage</label>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'cutable_width_id'" v-model="fields.cutable_width" placeholder="Cutable Width" autocomplete="off" />
                                                    <label :for="'cutable_width_id'">Cutable Width</label>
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
        name: "ShadeShrinkage",
        data() {
            return {
                dialogDelete: false,
                dialogExcel: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    order_id: "",
                    po_id: "",
                    clr_id: "",
                    shade: "",
                    total_roll: "",
                    total_yds: "",
                    shrinkage: "",
                    cutable_width: "",
                },
                fieldsEdit: {
                    order_id: "",
                    po_id: "",
                    clr_id: "",
                    shade: "",
                    total_roll: "",
                    total_yds: "",
                    shrinkage: "",
                    cutable_width: "",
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
                        text: "PO",
                        value: "po_no",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Color",
                        value: "color_name",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Shade",
                        value: "shade",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Total Roll",
                        value: "total_roll",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Total Yard",
                        value: "total_yds",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Shrinkage",
                        value: "shrinkage",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Cutable Width",
                        value: "cutable_width",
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
                orderList: [],
                supplierList: [],
                filterList: [],
                totalPoList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.shadeShrinkage;
            this.orderList = Object.values(this.attributes.order_entry);
        },
        computed: {},
        methods: {
            addShadeShrinkage() {
                this.fields = {
                    order_id: "",
                    po_id: "",
                    clr_id: "",
                    shade: "",
                    total_roll: "",
                    total_yds: "",
                    shrinkage: "",
                    cutable_width: "",
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `Shade Shrinkage`;
            },
            deleteShadeShrinkage(data, k) {
                this.fields = {
                    order_id: "",
                    po_id: "",
                    clr_id: "",
                    shade: "",
                    total_roll: "",
                    total_yds: "",
                    shrinkage: "",
                    cutable_width: "",
                };
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.index = k;
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/production/setup/shade_shrinkage/" + this.fields.id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                var k = this.fields.index;
                                this.tableData.splice(k, 1);
                                this.dialogDelete = false;
                            }
                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }
            },
            editShadeShrinkage(data, k) {
                this.fields.po_id = parseInt(data.po_id);
                this.fields.clr_id = data.clr_id;
                this.fields.shade = data.shade;
                this.fields.total_roll = data.total_roll;
                this.fields.total_yds = data.total_yds;
                this.fields.shrinkage = data.shrinkage;
                this.fields.cutable_width = data.cutable_width;
                this.fields.id = data.id;
                this.fields.index = k;
                this.filter();
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            update() {
                try {
                    axios.patch("/production/setup/shade_shrinkage/" + this.fields.id, this.fields).then((response) => {
                        var k = this.fields.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.tableData = response.data.value;
                            this.fields = {
                                order_id: "",
                                po_id: "",
                                clr_id: "",
                                shade: "",
                                total_roll: "",
                                total_yds: "",
                                shrinkage: "",
                                cutable_width: "",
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
                axios.post("/production/setup/shade_shrinkage", this.fields).then((response) => {
                    console.log(this.filteredData);
                    if (response.data.status === true) {
                        this.tableData = response.data.value;
                        this.dialog = false;
                    }
                    this.fields = {
                        order_id: "",
                        po_id: "",
                        clr_id: "",
                        shade: "",
                        total_roll: "",
                        total_yds: "",
                        shrinkage: "",
                        cutable_width: "",
                    };
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
            filter() {
                axios.post("/production/setup/shade_shrinkage_filter", this.fields).then((response) => {
                    this.filterList = response.data.filterData;
                });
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
