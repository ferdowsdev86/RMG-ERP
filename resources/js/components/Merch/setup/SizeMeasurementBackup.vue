<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-info btn-sm" @click="excelDataUpload"><i class="fa fa-file-excel-o"></i>Excel</button>
                    <button class="btn btn-primary btn-sm" @click="addSizeMeasurement"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Size Measurement List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editSizeMeasurement(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteSizeMeasurement(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.size}}?</v-card-title>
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
                                        <a href="/assets/excel/sizeMeasurement/sampleSizeMeasurement.xlsx" download>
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
                                        <div class="row" v-if="modalType === 'Add'">
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.style_id" multiple :options="attributes.style" label="full_name" :reduce="style=>style.stl_id" id="style"> </v-select>
                                                    <label for="style">Style</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.style_reference" multiple :options="attributes.style_reference" label="stl_product_name" :reduce="style=>style.stl_product_name" id="style_reference"> </v-select>
                                                    <label for="style">Style Referance</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.supplier_id" multiple :options="supplierList" label="sup_name" :reduce="supplier=>supplier.sup_id" id="supplier"> </v-select>
                                                    <label for="supplier">Supplier</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="size" v-model="fields.size" placeholder="size" autocomplete="off" />
                                                    <label for="size">Size</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" id="measurement" v-model="fields.measurement" placeholder="Measurement" autocomplete="off" />
                                                    <label for="measurement">Measurement</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" id="additional_measurement" v-model="fields.additional_measurement" placeholder="additional_measurement" autocomplete="off" />
                                                    <label for="additional_measurement">Additional Measurement</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" id="drawcord_measurement" v-model="fields.drawcord_measurement" placeholder="Drawcord Measurement" autocomplete="off" />
                                                    <label for="drawcord_measurement">Drawcord Measurement</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" v-if="modalType === 'Update'">
                                            <div class="col-12" v-if="fieldsEdit.style_id">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fieldsEdit.style_id" :options="attributes.style" label="full_name" :reduce="style=>style.stl_id" id="style"> </v-select>
                                                    <label for="style">Style</label>
                                                </div>
                                            </div>
                                            <div class="col-12" v-if="fieldsEdit.style_reference">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fieldsEdit.style_reference" :options="attributes.style_reference" label="stl_product_name" :reduce="style_r=>style_r.stl_product_name" id="style_reference"> </v-select>
                                                    <label for="style">Style Referance</label>
                                                </div>
                                            </div>
                                            <div class="col-12" v-if="fieldsEdit.supplier_id">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fieldsEdit.supplier_id" :options="supplierList" label="sup_name" :reduce="supplier=>supplier.sup_id" id="supplier"> </v-select>
                                                    <label for="supplier">Supplier</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="size" v-model="fieldsEdit.size" placeholder="size" autocomplete="off" />
                                                    <label for="size">Size</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" id="measurement" v-model="fieldsEdit.measurement" placeholder="Measurement" autocomplete="off" />
                                                    <label for="measurement">Measurement</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" id="additional_measurement" v-model="fieldsEdit.additional_measurement" placeholder="additional_measurement" autocomplete="off" />
                                                    <label for="additional_measurement">Additional Measurement</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="number" class="form-control" id="drawcord_measurement" v-model="fieldsEdit.drawcord_measurement" placeholder="Drawcord Measurement" autocomplete="off" />
                                                    <label for="drawcord_measurement">Drawcord Measurement</label>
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
        name: "sizeMeasurement",
        data() {
            return {
                dialogDelete: false,
                dialog: false,
                dialogExcel: false,
                file_upload: "",
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    style_id: [],
                    supplier_id: [],
                    size: "",
                    style_reference: [],
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                },
                fieldsEdit: {
                    style_id: [],
                    supplier_id: [],
                    size: "",
                    style_reference: [],
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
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
                        text: "Style",
                        value: "style.stl_no",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Style Reference",
                        value: "style_reference",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Supplier",
                        value: "supplier.sup_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Size",
                        value: "size",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Measurement",
                        value: "measurement",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Addt Measurement",
                        value: "additional_measurement",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Drawcord Measurement",
                        value: "drawcord_measurement",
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
                supplierList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.sizeMeasurement;
            this.supplierList = this.attributes.supplier;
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
            excelDataUpload() {
                this.dialogExcel = true;
            },
            onExcelFile(e) {
                this.file_upload = e.target.files[0];
                console.log(this.file_upload);
            },
            addSizeMeasurement() {
                this.fields = {
                    style_id: [],
                    supplier_id: [],
                    style_reference: [],
                    size: "",
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `Size Measurement`;
            },
            deleteSizeMeasurement(data, k) {
                this.fields = {
                    style_id: [],
                    supplier_id: [],
                    style_reference: [],
                    size: "",
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                };
                // this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.size = data.size;
                this.fields.index = k;
                if (confirm("are you sure?"))
                this.deleteConfirm();
            },

            deleteConfirm() {
                try {
                    axios.delete("/merch/setup/size_measurement/" + this.fields.id).then((response) => {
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
            editSizeMeasurement(data, k) {
                this.fieldsEdit.style_id = data.style_id;
                this.fieldsEdit.supplier_id = data.supplier_id != null ? parseInt(data.supplier_id) : null;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.size = data.size;
                this.fieldsEdit.style_reference = data.style_reference != null ? data.style_reference : null;
                this.fieldsEdit.measurement = data.measurement;
                this.fieldsEdit.additional_measurement = data.additional_measurement;
                this.fieldsEdit.drawcord_measurement = data.drawcord_measurement;
                this.fieldsEdit.index = k;
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
                console.log(this.fieldsEdit);
            },

            update() {
                try {
                    axios.patch("/merch/setup/size_measurement/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        var k = this.fieldsEdit.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.filteredData[k].id = response.data.value.id;
                            this.filteredData[k].size = response.data.value.size;
                            this.filteredData[k].measurement = response.data.value.measurement;
                            this.filteredData[k].additional_measurement = response.data.value.additional_measurement;
                            this.filteredData[k].supplier = response.data.value.supplier;
                            this.filteredData[k].style = response.data.value.style;
                            this.filteredData[k].style_reference = response.data.value.style_reference;
                            this.filteredData[k].supplier_id = response.data.value.supplier_id;
                            this.filteredData[k].style_id = response.data.value.style_id;
                            this.filteredData[k].drawcord_measurement = response.data.value.drawcord_measurement;

                            this.fieldsEdit = {
                                style_id: [],
                                supplier_id: [],
                                size: "",
                                measurement: "",
                                style_reference: "",
                                additional_measurement: "",
                                drawcord_measurement: "",
                            };
                        }
                        this.dialog = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            excelDataSave() {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                formData.append("excelDataFile", this.file_upload);

                axios.post("/merch/setup/excel_data_upload", formData, config).then((response) => {
                    console.log(response.data.value);
                    if (response.data.status === true) {
                        for (let i = 0; i < Object.values(response.data.value).length; i++) {
                            this.filteredData.unshift(response.data.value[i]);
                        }
                        this.fields = {
                            style_id: [],
                            supplier_id: [],
                            style_reference: [],
                            size: "",
                            measurement: "",
                            style_reference: "",
                            additional_measurement: "",
                            drawcord_measurement: "",
                        };
                        this.dialogExcel = false;
                    }
                    window.location.reload();
                    //$.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                });
            },
            save() {
                axios.post("/merch/setup/size_measurement", this.fields).then((response) => {
                    if (response.data.status === true) {
                        for (let i = 0; i < Object.values(response.data.value).length; i++) {
                            this.filteredData.unshift(response.data.value[i]);
                        }
                        this.fields = {
                            style_id: [],
                            supplier_id: [],
                            size: "",
                            measurement: "",
                            style_reference: "",
                            additional_measurement: "",
                            drawcord_measurement: "",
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
