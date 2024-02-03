<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addShppingCompany"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Shipping Company List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editShppingCompany(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                        </template>
                                        <template v-slot:item.status="{ item }">
                                            <i v-if="item.status==1" class="fa fa-check-circle-o text-success" style="font-size: 25px;" aria-hidden="true"></i>
                                            <i v-if="item.status==2" class="fa fa-times-circle text-danger" style="font-size: 25px;" aria-hidden="true"></i>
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
                        <div role="document" class="modal-dialog modal-md">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title text-primary">Shipping Company</h4>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false">
                                        <i class="fa fa-window-close text-white"></i>
                                    </a>
                                </div>
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 0px 15px;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="ship_company_name" v-model="fields.ship_company_name" placeholder="Shpping Company" autocomplete="off" />
                                                        <label for="ship_company_name">Shpping Company</label>
                                                        <small v-if="errors.ship_company_name" class="text-danger">{{ errors.ship_company_name[0] }}</small>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="short_name" v-model="fields.short_name" placeholder="Short Name" autocomplete="off" />
                                                        <label for="short_name">Short Name</label>
                                                        <small v-if="errors.short_name" class="text-danger">{{ errors.short_name[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="license_no" v-model="fields.license_no" placeholder="Short Name" autocomplete="off" />
                                                        <label for="license_no">License No.</label>
                                                        <small v-if="errors.license_no" class="text-danger">{{ errors.license_no[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                            <label for="address"><span style="color: red;">*</span>Address</label>
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <!-- <textarea class="form-control" rows="2" id="address" v-model="fields.address"></textarea> -->
                                                <editor
                                                    v-model="fields.address"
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
                                        <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Add Modal -->
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
import Editor from "@tinymce/tinymce-vue";
    export default {
        name: "shippingCompany",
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
                dialogEdit: false,
                modalType: "Add",
                modalTitle: "",
                message: "",
                units: "",
                fields: {
                    ship_company_name: "",
                    short_name: "",
                    license_no: "",
                    address:"",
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
                        text: "Shipping Company",
                        value: "ship_company_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Short Name",
                        value: "short_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "License NO",
                        value: "license_no",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Address",
                        value: "address",
                        align: "left",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Status",
                        value: "status",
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
            this.tableData = this.attributes.shippingCompany;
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
                    .get(this.url + "/commercial/setup/shipping_company_list", {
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
            addShppingCompany() {
                this.fields = {
                    ship_company_name: "",
                    short_name: "",
                    license_no: "",
                };
                this.modalType = "Add";
                this.dialog = true;
            },
            editShppingCompany(data, k) {
                this.errors = {
                    ship_company_name: [],
                    short_name: [],
                    license_no: [],
                };
                this.fields = {
                    id: data.id,
                    ship_company_name: data.ship_company_name,
                    short_name: data.short_name,
                    license_no: data.license_no,
                    address: data.address,
                    index: k,
                };
                this.modalType = "Edit";
                this.modalTitle = `Edit ${data.name} Data`;
                this.dialog = true;
            },
            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.put("/commercial/setup/shipping_company/" + this.fields.id, this.fields).then((response) => {
                        var k = this.fields.index;
                        if (response.data.status === true) {
                            console.log(response.data);
                            this.filteredData[k].ship_company_name = response.data.value.ship_company_name;
                            this.filteredData[k].short_name = response.data.value.short_name;
                            this.filteredData[k].license_no = response.data.value.license_no;
                            this.filteredData[k].address = response.data.value.address;
                            this.fields = {
                                ship_company_name: "",
                                short_name: "",
                                address:""
                            };
                            this.dialog = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                this.errors = {
                    ship_company_name: [],
                    short_name: [],
                };

                if (!this.fields.ship_company_name && !this.fields.short_name) {
                    this.errors[`ship_company_name`] = ["The ship company field is required"];
                    this.errors[`short_name`] = ["The short name field is required"];
                } else {
                    axios.post("/commercial/setup/shipping_company", this.fields).then((response) => {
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
    .address p{margin: 0;}
</style>
