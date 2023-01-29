<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="add"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Stuffing Location List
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
                                            <a class="btn btn-xs btn-info text-white" @click="edit(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <!-- <a class="btn btn-xs btn-danger text-white" @click="deleteDeliveryAddress(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a> -->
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

            <!-- Start :: Modal -->
            <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h4 class="modal-title text-white">{{modalTitle}}</h4>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i class="fa fa-window-close text-white"></i></a>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required">
                                                <input class="form-control" id="code" v-model="fields.code" />
                                                <label for="code">Code</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required">
                                                <textarea class="form-control" rows="2" id="address" v-model="fields.address"></textarea>
                                                <label for="address">Address</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="save()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End :: Modal -->
        </div>
    </div>
</template>
<script>
    export default {
        name: "ExportStuffingLocation",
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
                fields: {},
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
                        text: "Code",
                        value: "code",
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
                index:""
            };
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
                    .get(this.url + "/commercial/setup/stuffing-location-list", {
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
            add() {
                this.fields = {
                    id: "",
                    code: "",
                    address: "",
                }
                this.modalType = "Add";
                this.modalTitle = `Add Stuffing Location`;
                this.dialog = true;
            },
            // deleteDeliveryAddress(data, k) {
            //     this.dialogDelete = true;
            //     this.fieldsEdit.id = data.id;
            //     this.fieldsEdit.delivery_address = data.delivery_address;
            //     this.fieldsEdit.index = k;
            // },
            // deleteConfirm() {
            //     try {
            //         axios.delete("/commercial/setup/export_delivery_address/" + this.fieldsEdit.id).then((response) => {
            //             if (response.data.type === "success") {
            //                 var k = this.fieldsEdit.index;
            //                 this.filteredData.splice(k, 1);
            //                 this.dialogDelete = false;
            //             }

            //             $.notify(response.data.message, response.data.type);
            //         });
            //     } catch (e) {
            //         console.log(e);
            //     }
            // },

            edit(data, k) {
                this.fields.id = data.id;
                this.fields.code = data.code;
                this.fields.address = data.address;
                this.index = k;
                this.modalType = "Update";
                this.modalTitle = `Edit ${data.code} Stuffing Location`;
                this.dialog = true;
            },


            save() {
                axios.post("/commercial/setup/stuffing-location", this.fields).then((response) => {
                    if (response.data.status === true) {
                        let data = response.data.value;
                        if(this.fields.id)
                        {
                            this.filteredData[this.index].id = data.id;
                            this.filteredData[this.index].code = data.code;
                            this.filteredData[this.index].address = data.address;
                        }else{
                            this.filteredData.unshift(data);

                        }
                        this.fields = {
                            id: "",
                            code: "",
                            address: "",
                        };
                        this.index = "";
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
