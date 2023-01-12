<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addUOMConversion"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        UOM Conversion List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editUOMConversion(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteUOMConversion(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.br_name}}?</v-card-title>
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
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.from_uom_id" :options="uomData" label="measurement_name" :reduce="uom=>uom.id" id="from_uom"> </v-select>
                                                    <label for="from_uom">From UOM (per unit)</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.to_uom_id" :options="uomData" label="measurement_name" :reduce="uom=>uom.id" id="to_uom"> </v-select>
                                                    <label for="to_uom">To UOM</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="value" v-model="fields.value" placeholder="Value" autocomplete="off" />
                                                    <label for="value">Value</label>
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
        name: "uomConversionSetup",
        data() {
            return {
                dialogDelete: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    from_uom_id: "",
                    to_uom_id: "",
                    value : "",
                },
                fieldsEdit: {
                    from_uom_id: "",
                    to_uom_id: "",
                    value : "",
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
                        text: "Form UOM",
                        value: "from_uom.measurement_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "To UOM",
                        value: "to_uom.measurement_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Value",
                        value: "value",
                        align: "center",
                        //   width: "20%",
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
                uomData: [],

                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.uomConversion;
            this.uomData = this.attributes.uom;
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
            addUOMConversion() {
                this.fields = {
                    from_uom_id: "",
                    to_uom_id: "",
                    value : "",
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `UOM Conversion`;
            },
            deleteUOMConversion(data, k) {
                this.fields = {
                    from_uom_id: "",
                    to_uom_id: "",
                    value : "",
                };
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.index = k;
            },

            deleteConfirm() {
                try {
                    axios.delete('/uom_convertion/'+this.fields.id)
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
            editUOMConversion(data, k) 
            {
                this.fields.from_uom_id = parseInt(data.from_uom_id);
                this.fields.to_uom_id = parseInt(data.to_uom_id);
                this.fields.id = data.id;
                this.fields.value = data.value;
                this.fields.index = k;
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            update() {
                try {
                    axios.patch('/uom_convertion/'+this.fields.id, this.fields)
                    .then((response) => {
                        var k = this.fields.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.filteredData[k].from_uom_id = response.data.value.from_uom_id;
                            this.filteredData[k].to_uom_id = response.data.value.to_uom_id;
                            this.filteredData[k].value = response.data.value.value;
                            this.filteredData[k].from_uom = response.data.value.from_uom;
                            this.filteredData[k].to_uom = response.data.value.to_uom;
                           
                            this.fields = {
                                from_uom_id: "",
                                to_uom_id: "",
                                value : "",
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
                axios.post("/uom_convertion",this.fields)
                .then((response) => {
                    console.log(this.filteredData);
                    if (response.data.status === true) {
                        this.filteredData.unshift(response.data.value);
                        this.dialog = false;
                    }
                    this.fields = {
                        from_uom_id: "",
                        to_uom_id: "",
                        value : "",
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
