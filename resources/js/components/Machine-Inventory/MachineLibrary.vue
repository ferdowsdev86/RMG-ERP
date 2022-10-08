<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addMachineLibrary"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Machine Library List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template v-slot:header.bank_name="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterNameInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterNameInput" autofocus class="pa-4" type="text" label="Enter the bank name"></v-text-field>
                                                    <v-btn @click="filterNameInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:header.mobile="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterShortCodeInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 200px;">
                                                    <v-text-field v-model="filterShortCodeInput" autofocus class="pa-4" type="text" label="Enter the short code"></v-text-field>
                                                    <v-btn @click="filterShortCodeInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>
                                        <template v-slot:header.bank_email="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterEmailInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterEmailInput" autofocus class="pa-4" type="text" label="Enter the type"></v-text-field>
                                                    <v-btn @click="filterEmailInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:header.bank_type="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterTypeInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterTypeInput" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterTypeInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editMachineLibrary(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteMachineLibrary(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.machine_full_name}}?</v-card-title>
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
                                                <input type="text" class="form-control" :id="'machine_full_name'" v-model="fields.machine_full_name" placeholder="Machine Full Name" autocomplete="off" required />
                                                <label for="machine_full_name">Machine Full Name</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'machine_short_name'" v-model="fields.machine_short_name" placeholder="Machine Short Name" autocomplete="off" required />
                                                <label for="machine_short_name">Machine Short Name</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'brand_name'" v-model="fields.brand_name" placeholder="Brand Name" autocomplete="off" required />
                                                <label for="brand_name">Brand Name</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="row" v-for="(document,i) in fields.machine_model" :key="i">
                                                <div class="col-11">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" :id="'machine_model-'+i" v-model="document.model_name" placeholder="Machine Model" autocomplete="off" required />
                                                        <label :for="'machine_model-'+i">Machine Model</label>
                                                    </div>
                                                </div>

                                                <div class="col-1">
                                                    <button v-if="i !== 0" type="button" class="btn btn-xs btn-danger text-white" @click="removeMachineLibraryRow(i)">
                                                        <i class="ace-icon fa fa-trash"></i>
                                                    </button>

                                                    <button type="button" v-if="i == 0" class="btn btn-xs btn-success text-white" @click="addMachineLibraryRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-if="modalType == 'Update'">
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'machine_full_name'" v-model="fieldsEdit.machine_full_name" placeholder="Machine Full Name" autocomplete="off" required />
                                                <label for="machine_full_name">Machine Full Name</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'machine_short_name'" v-model="fieldsEdit.machine_short_name" placeholder="Machine Short Name" autocomplete="off" required />
                                                <label for="machine_short_name">Machine Short Name</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'brand_name'" v-model="fieldsEdit.brand_name" placeholder="Brand Name" autocomplete="off" required />
                                                <label for="brand_name">Brand Name</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="row" v-for="(document,i) in fieldsEdit.machine_model" :key="i">
                                                <div class="col-11">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" :id="'machine_model-'+i" v-model="document.model_name" placeholder="Machine Model" autocomplete="off" required />
                                                        <label :for="'machine_model-'+i">Machine Model</label>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <button v-if="i !== 0" type="button" class="btn btn-xs btn-danger text-white" @click="removeEditMachineLibraryRow(i)">
                                                        <i class="ace-icon fa fa-trash"></i>
                                                    </button>

                                                    <button type="button" v-if="i == 0" class="btn btn-xs btn-success text-white" @click="addEditMachineLibraryRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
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
    </div>
</template>
<script>
    export default {
        name: "machineLibrary",
        data() {
            return {
                filterNameInput: "",
                filterPhoneInput: "",
                filterShortCodeInput: "",
                filterEmailInput: "",
                filterTypeInput: "",
                bankModal: false,
                tags: [],
                dialogDelete: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    machine_full_name: "",
                    machine_short_name: "",
                    brand_name: "",
                    machine_model: [{ model_name: "" }],
                },
                fieldsEdit: {
                    machine_full_name: "",
                    machine_short_name: "",
                    brand_name: "",
                    machine_model: [{ model_name: "" }],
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
                        text: "Full Name",
                        value: "machine_full_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Short Name",
                        value: "machine_short_name",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Brand Name",
                        value: "brand_name",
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
                countryList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.machineLibrary;
            this.countryList = this.attributes.country;
        },
        computed: {
            filteredData() {
                let conditions = [];

                if (this.filterNameInput) {
                    conditions.push(this.filterName);
                }
                if (this.filterPhoneInput) {
                    conditions.push(this.filterPhone);
                }
                if (this.filterShortCodeInput) {
                    conditions.push(this.filterShortCode);
                }
                if (this.filterEmailInput) {
                    conditions.push(this.filterEmail);
                }
                if (this.filterTypeInput) {
                    conditions.push(this.filterType);
                }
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
            filterName(item) {
                return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
            },
            filterShortCode(item) {
                return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
            },
            filterType(item) {
                return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
            },
            addMachineLibrary() {
                (this.fields = {
                    machine_full_name: "",
                    machine_short_name: "",
                    brand_name: "",
                    machine_model: [{ model_name: "" }],
                }),
                    (this.modalType = "Add");
                this.modalTitle = `Add Machine Library`;
                this.dialog = true;
            },
            deleteMachineLibrary(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.machine_full_name = data.machine_full_name;
                this.fieldsEdit.machine_short_name = data.machine_short_name;
                this.fieldsEdit.index = k;
            },
            deleteConfirm() {
                try {
                    axios.delete("/machine-library/" + this.fieldsEdit.id).then((response) => {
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

            addMachineLibraryRow() {
                this.fields.machine_model.push({ machine_model: "" });
            },
            removeMachineLibraryRow(index) {
                if (this.fields.machine_model.length !== 1) {
                    this.fields.machine_model.splice(index, 1);
                }
            },

            addEditMachineLibraryRow() {
                this.fieldsEdit.machine_model.push({ machine_model: "" });
            },
            removeEditMachineLibraryRow(index) {
                if (this.fieldsEdit.machine_model.length !== 1) {
                    this.fieldsEdit.machine_model.splice(index, 1);
                }
            },

            editMachineLibrary(data, k) {
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.machine_full_name = data.machine_full_name;
                this.fieldsEdit.machine_short_name = data.machine_short_name;
                this.fieldsEdit.brand_name = data.brand_name;
                this.fieldsEdit.machine_model = data.machine_model;
                this.fieldsEdit.index = k;
                this.modalType = "Update";
                this.modalTitle = `Edit Machine Library`;

                console.log(this.fieldsEdit.machine_model);
                this.dialog = true;
            },

            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.patch("/machine-library/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].machine_full_name = response.data.value.machine_full_name;
                            this.filteredData[k].machine_short_name = response.data.value.machine_short_name;
                            this.filteredData[k].brand_name = response.data.value.brand_name;
                            this.filteredData[k].machine_model = response.data.value.machine_model;

                            this.fieldsEdit = {
                                machine_full_name: "",
                                machine_short_name: "",
                                brand_name: "",
                                machine_model: [{ model_name: "" }],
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
                axios.post("/machine-library", this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.filteredData.unshift(response.data.value);
                        this.fields = {
                            machine_full_name: "",
                            machine_short_name: "",
                            brand_name: "",
                            machine_model: [{ machine_model: "" }],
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
