<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addGarmentHSCode"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Garment H.S. Code List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editGarmentHSCode(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                        </template>
                                        <template v-slot:item.status="{ item }">
                                            <div v-if="item.status==1" style="font-size: 0.875rem; margin: 0px !important;" class="bg-success">
                                                Created
                                            </div>
                                            <div v-if="item.status==2" style="font-size: 0.875rem; margin: 0px !important;" class="bg-danger text-white">
                                                Close
                                            </div>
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
                                <div class="modal-header">
                                    <h4 class="modal-title text-primary">Garment H.S. Code</h4>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false">
                                        <i class="fa fa-window-close text-white"></i>
                                    </a>
                                </div>
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 0px 15px;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="swift_code" v-model="fields.hs_code" placeholder="H.S Code" autocomplete="off" />
                                                        <label for="hs_code">H.S Code</label>
                                                        <small v-if="errors.hs_code" class="text-danger">{{ errors.hs_code[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="swift_code" v-model="fields.product_code" placeholder="Product Code" autocomplete="off" />
                                                        <label for="product_code">Product Code</label>
                                                        <small v-if="errors.product_code" class="text-danger">{{ errors.product_code[0] }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="save()">Save</button>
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
                                <div class="modal-header">
                                    <h4 class="modal-title text-primary">Edit H.S Code</h4>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialogEdit = false">
                                        <i class="fa fa-window-close text-white"></i>
                                    </a>
                                </div>
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 0px 15px;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="swift_code" v-model="fieldsEdit.hs_code" placeholder="H.S Code" autocomplete="off" />
                                                        <label for="hs_code">H.S Code</label>
                                                        <small v-if="errors.hs_code" class="text-danger">{{ errors.hs_code[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="swift_code" v-model="fieldsEdit.product_code" placeholder="Product Code" autocomplete="off" />
                                                        <label for="product_code">Product Code</label>
                                                        <small v-if="errors.product_code" class="text-danger">{{ errors.product_code[0] }}</small>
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
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "garmentHSCode",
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
                fields: {
                    hs_code: "",
                    product_code: "",
                },
                fieldsEdit: {
                    id: "",
                    hs_code: "",
                    product_code: "",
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
                        text: "H.S. Code",
                        value: "hs_code",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Product Code",
                        value: "product_code",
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
        created() {
            this.tableData = this.attributes.garmentHSCode;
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
                    .get(this.url + "/commercial/setup/garment_hs_code_list", {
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

            addGarmentHSCode() {
                this.fields = {
                    hs_code: "",
                    product_code: "",
                };
                this.dialog = true;
            },
            editGarmentHSCode(data, k) {
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.hs_code = data.hs_code;
                this.fieldsEdit.product_code = data.product_code;
                this.fieldsEdit.index = k;
                this.dialogEdit = true;
            },
            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.patch("/commercial/setup/garment_hs_code/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        var k = this.fieldsEdit.index;
                        if (response.data.status === true) {
                            console.log(response.data);
                            this.filteredData[k].hs_code = response.data.value.hs_code;
                            this.filteredData[k].product_code = response.data.value.product_code;
                            this.fieldsEdit = {
                                id: "",
                                hs_code: "",
                                product_code: "",
                            };
                            this.dialogEdit = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                this.errors = {
                    hs_code: [],
                    product_code: [],
                };

                if (!this.fields.hs_code && !this.fields.short_code) {
                    this.errors[`hs_code`] = ["The hs code field is required"];
                    this.errors[`product_code`] = ["The product code field is required"];
                } else {
                    axios.post("/commercial/setup/garment_hs_code", this.fields).then((response) => {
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
