<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addModal"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Size Category List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editModal(item)"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteModal(item.id)"><i class="fa fa-trash"></i></a>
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

        <!-- Start :: Modal -->
        <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{modalTitle}}</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal" @submit.prevent="save()">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="hidden" class="form-control" v-model="fields.id" />
                                                    <input type="text" class="form-control" v-model="fields.size_name" placeholder="Enter Size" autocomplete="off" required />
                                                    <label :for="'percentage_id'">Size</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" v-model="fields.category_name" placeholder="Enter Category" autocomplete="off" required />
                                                    <label :for="'percentage_id'">Category</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success btn-sm text-white mr-2">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "sizeCategory",
        data() {
            return {
                dialogDelete: false,
                dialogExcel: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    size_name: "",
                    category_name: "",
                },
                fieldsEdit: {
                    size_name: "",
                    category_name: "",
                },
                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        divider: true,
                        class: "custom-header",
                    },
                    {
                        text: "Size",
                        value: "size_name",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Category",
                        value: "category_name",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Actions",
                        value: "actions",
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
            this.tableData = this.attributes.sizeCategory;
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
            deleteModal(id) {
                this.fields = { id: id, size_name: '', category_name:  '' };
                this.dialogDelete = true;
            },
            addModal() {
                this.fields = { id: "", size_name: "", category_name: "" };
                this.modalTitle = 'Add Size Category';
                this.dialog = true;
            },
            editModal(data) {
                this.fields = { id: data.id, size_name: data.size_name, category_name:  data.category_name };
                this.modalTitle = 'Edit Size Category';
                this.dialog = true;
            },
            save() {
                if(this.fields.size_name.trim() != '' && this.fields.category_name.trim() != '') {
                    axios.post("/production/setup/size_category", this.fields).then((response) => {
                        if (response.data.success === true) {
                            this.tableData = response.data.updatedData;
                            this.dialog = false;
                        }
                        this.fields = { size_name: "", category_name: "" };
                        $.notify(response.data.message, response.data.success === true ? "success" : "error");
                    });
                } else {
                    $.notify("Both Size and Category are Required!", "error");
                }
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/production/setup/size_category/" + this.fields.id)
                        .then((response) => {
                            console.log("response", response);
                            if (response.data.status === true) {
                                this.tableData = response.data.value;
                                this.dialogDelete = false;
                            }
                            $.notify(response.data.message, 'success');
                        });
                } catch (e) {
                    console.log(e);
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
</style>