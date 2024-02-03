<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addDeliveryAddress"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Export Delivery Address List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.delivery_address="{ item }">
                                            <div v-html="item.delivery_address" style="line-height: 1;" class="address"></div>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editDeliveryAddress(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteDeliveryAddress(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                            <v-card-title class="font-weight-bold text-center" style="font-size: 18px;">Are you sure you want to delete {{fieldsEdit.delivery_address}} ?</v-card-title>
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
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fields.country_id" :options="countryList" label="cnt_name" :reduce="country=>country.cnt_id" id="country"> </v-select>
                                                <label for="country">Country</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fields.port_id" :options="portList" label="port_name" :reduce="port=>port.id" id="port"> </v-select>
                                                <label for="port">Port</label>
                                            </div>
                                        </div>

                                        <div class="col-12">

                                            <label for="address"><span style="color: red;">*</span>Delivery Address</label>
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <editor
                                                    v-model="fields.delivery_address"
                                                    api-key="8n3ryznpz7dtue6hgr66ismg7p18pvoy0tlnh4etam3bu0aw"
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
                                    <div class="row" v-if="modalType == 'Update'">
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fieldsEdit.country_id" :options="countryList" label="cnt_name" :reduce="country=>country.cnt_id" id="country"> </v-select>
                                                <label for="country">Country</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fieldsEdit.port_id" :options="portList" label="port_name" :reduce="port=>port.id" id="port"> </v-select>
                                                <label for="port">Port</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label for="address"><span style="color: red;">*</span>Delivery Address</label>
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <editor
                                                    v-model="fieldsEdit.delivery_address"
                                                    api-key="8n3ryznpz7dtue6hgr66ismg7p18pvoy0tlnh4etam3bu0aw"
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
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : countInvoice()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End :: Add Edit Modal -->
            <!-- Update Check modal -->
            <div id="splTrack-modal" v-if="dialogUpdateCheck" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary"></h4>
                            <span class="btn btn-link text-right" @click="dialogUpdateCheck = false"><i class="las la-times"></i></span>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="font-weight-bold text-center">This address previously used in {{ this.totalInvioce }} export invoices. Do you want to update this data to all previous invoices.</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer text-center">
                                <a class="btn btn-primary btn-sm mr-3 text-white" @click="updateCheck(1)">Yes</a>
	                            <a class="btn btn-danger btn-sm mr-3 text-white" @click="updateCheck(2)">No</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Update Check modal -->
        </div>
    </div>
</template>
<script>
    import Editor from "@tinymce/tinymce-vue";
    export default {
        name: "exportDeliveryAddress",
        components: {
            editor: Editor,
        },
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                dialogDelete: false,
                dialog: false,
                dialogUpdateCheck: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    country_id: "",
                    port_id: "",
                    delivery_address: "",
                },
                fieldsEdit: {
                    country_id: "",
                    port_id: "",
                    delivery_address: "",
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
                        text: "Country",
                        value: "country.cnt_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Port",
                        value: "port.port_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Delivery Address",
                        value: "delivery_address",
                        align: "left",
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
                countryList: [],
                buyerList: [],
                portList: [],
                types: [
                    { key: 1, value: "Active" },
                    { key: 0, value: "Deactive" },
                ],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.exportDeliveryAddress;
            this.countryList = this.attributes.country;
            this.portList = this.attributes.port;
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
                    .get(this.url + "/commercial/setup/export_delivery_list", {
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
            addDeliveryAddress() {
                (this.fields = {
                    country_id: "",
                    port_id: "",
                    delivery_address: "",
                }),
                    (this.modalType = "Add");
                this.modalTitle = `Add Delivery Address Setup`;
                this.dialog = true;
            },
            deleteDeliveryAddress(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.delivery_address = data.delivery_address;
                this.fieldsEdit.index = k;
            },
            deleteConfirm() {
                try {
                    axios.delete("/commercial/setup/export_delivery_address/" + this.fieldsEdit.id).then((response) => {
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

            editDeliveryAddress(data, k) {
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.country_id = data.country_id;
                this.fieldsEdit.port_id = parseInt(data.port_id);
                this.fieldsEdit.delivery_address = data.delivery_address;
                this.fieldsEdit.index = k;
                this.modalType = "Update";
                this.modalTitle = `Edit Delivery Address Setup`;
                this.dialog = true;
            },

            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.patch("/commercial/setup/export_delivery_address/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].country_id = response.data.value.country_id;
                            this.filteredData[k].port_id = response.data.value.port_id;
                            this.filteredData[k].delivery_address = response.data.value.delivery_address;
                            this.filteredData[k].country = response.data.value.country;
                            this.filteredData[k].port = response.data.value.port;
                            this.fieldsEdit = {
                                country_id: "",
                                port_id: "",
                                delivery_address: "",
                            };
                        }
                        this.dialog = false;
                        this.dialogUpdateCheck = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            save() {
                axios.post("/commercial/setup/export_delivery_address", this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.filteredData.unshift(response.data.value);

                        this.fields = {
                            country_id: "",
                            port_id: "",
                            delivery_address: "",
                        };
                        this.dialog = false;
                    }

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },

            countInvoice() {
                axios.post("/commercial/setup/export_delivery_address/invoice_count", this.fieldsEdit).then((response) => {
                    if (response.data.type === "success") {
                        this.totalInvioce = parseInt(response.data.invioceCount);
                        let addressChange = response.data.addressChange;
                        if (this.totalInvioce > 0 && addressChange) {
                            this.dialog = false;
                            this.dialogUpdateCheck = true;
                        } else {
                            this.update();
                        }
                    } else {
                        $.notify(response.data.message, "error");
                    }
                });
            },
            updateCheck(flag) {
                this.fieldsEdit.flag = flag;
                axios.post("/commercial/setup/export_delivery_address/update_check", this.fieldsEdit).then((response) => {
                    if (response.data.type === "success") {
                        this.dialogUpdateCheck = false;
                        this.getDataLoad();
                    }
                    $.notify(response.data.message, response.data.type);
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
