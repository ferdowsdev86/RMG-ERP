<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addqtySeg"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Cutting Percentage List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editqtySeg(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteqtySeg(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                                            <div class="col-6" v-if="modalType === 'Add'">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'percentage_id'" v-model="fields.percentage" placeholder="Percentage" autocomplete="off" />
                                                    <label :for="'percentage_id'">Percentage</label>
                                                </div>
                                            </div>
                                            <div class="col-6" v-if="modalType === 'Update'">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'percentage_id'" v-model="fieldsEdit.percentage" placeholder="Percentage" autocomplete="off" />
                                                    <label :for="'percentage_id'">Percentage</label>
                                                </div>
                                            </div>
                                            <div class="col-6"></div>
                                            <div class="col-12" v-if="modalType === 'Update'">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'max_val_id'" v-model="fieldsEdit.max_val" placeholder="Max Value" autocomplete="off" />
                                                            <label :for="'max_val_id'">Max Value</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'min_val_id'" v-model="fieldsEdit.min_val" placeholder="Min Value" autocomplete="off" />
                                                            <label :for="'min_val_id'">Min Value</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'qty_id'" v-model="fieldsEdit.qty" placeholder="Qty" autocomplete="off" />
                                                            <label :for="'qty_id'">Qty</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12" v-if="modalType === 'Add'">
                                                <div class="row" v-for="(qtySeg,index) in fields.qtySeg" :key="index">
                                                    <div class="col">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'min_val-'+index" v-model="qtySeg.min_val" placeholder="Min Value" autocomplete="off" />
                                                            <label :for="'min_val-'+index">Min Value</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'max_val-'+index" v-model="qtySeg.max_val" placeholder="Max Value" autocomplete="off" />
                                                            <label :for="'max_val-'+index">Max Value</label>
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'qty-'+index" v-model="qtySeg.qty" placeholder="Qty" autocomplete="off" />
                                                            <label :for="'qty-'+index">Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1" v-if="index == 0">
                                                        <button type="button" class="btn btn-xs btn-success text-white mt-2" @click="addqtySegRow">
                                                            <i class="ace-icon fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-1" v-if="index !== 0">
                                                        <button class="btn btn-xs btn-danger text-white mt-2" @click.prevent="removeqtySegRow(index)">
                                                            <i class="ace-icon fa fa-trash"></i>
                                                        </button>
                                                    </div>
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
        name: "cuttingPercentage",
        data() {
            return {
                dialogDelete: false,
                dialogExcel: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    percentage: "",
                    qtySeg: [{ min_val: "", max_val: "", qty: "" }],
                },
                fieldsEdit: {
                    percentage: "",
                    min_val: "",
                    max_val: "",
                    qty: "",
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
                        text: "Percentage",
                        value: "percentage",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Max value",
                        value: "max_val",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Min value",
                        value: "min_val",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Quantry",
                        value: "qty",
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
                buyerList: [],
                itemList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.cuttingPercentage;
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
            addqtySeg() {
                this.fields = {
                    percentage: "",
                    qtySeg: [{ min_val: "", max_val: "", qty: "" }],
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `Cutting Percentage`;
            },
            deleteqtySeg(data, k) {
                this.fields = {
                    percentage: "",
                    qtySeg: [{ min_val: "", max_val: "", qty: "" }],
                };
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.tape_color = data.tape_color;
                this.fields.index = k;
            },
            addqtySegRow() {
                this.fields.qtySeg.push({ form_qty: "", to_qty: "", extra_qty: "" });
            },
            removeqtySegRow(index) {
                if (this.fields.qtySeg.length !== 1) {
                    this.fields.qtySeg.splice(index, 1);
                }
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/production/setup/cutting_percentage/" + this.fields.id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                var k = this.fields.index;
                                this.filteredData.splice(k, 1);
                                this.dialogDelete = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }
            },
            editqtySeg(data, k) {
                this.fieldsEdit.percentage = data.percentage;
                this.fieldsEdit.min_val = data.min_val;
                this.fieldsEdit.max_val = data.max_val;
                this.fieldsEdit.qty = data.qty;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.index = k;
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            update() {
                try {
                    axios.patch("/production/setup/cutting_percentage/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        var k = this.fieldsEdit.index;
                        if (response.data.status === true) {
                            this.tableData = response.data.value;
                            this.fieldsEdit = {
                                percentage: "",
                                min_val: "",
                                max_val: "",
                                qty: "",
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
                axios.post("/production/setup/cutting_percentage", this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.tableData = response.data.value;
                        this.dialog = false;
                    }
                    this.fields = {
                        percentage: "",
                        qtySeg: [{ min_val: "", max_val: "", qty: "" }],
                    };

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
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
