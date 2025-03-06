<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click=" addCuttingSize"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Cutting Size List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <!-- <v-data-table :headers="headers" :items="tableData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a v-if="item.created_by == attributes.self_id || attributes.manage_access" class="btn btn-xs btn-info text-white" @click="editCuttingSize(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a v-if="item.created_by == attributes.self_id || attributes.manage_access" class="btn btn-xs btn-danger text-white" @click="deleteCuttingSize(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table> -->
                                    <v-data-table
                                      :headers="headers"
                                      :items="filteredData"
                                      :items-per-page="15"
                                      class="elevation-2"
                                      :search="search"
                                    >
                                      <!-- Column-Specific Filters in Headers -->
                                      <template v-slot:[`column.buyer_name`]="{ column }">
                                        <v-text-field
                                          v-model="filters.buyer_name"
                                          label="Search Buyer"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <template v-slot:[`column.country_name`]="{ column }">
                                        <v-text-field
                                          v-model="filters.country_name"
                                          label="Search Country"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <template v-slot:[`column.gender`]="{ column }">
                                        <v-text-field
                                          v-model="filters.gender"
                                          label="Search Gender"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <template v-slot:[`column.ref_size`]="{ column }">
                                        <v-text-field
                                          v-model="filters.ref_size"
                                          label="Search Reference Size"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <template v-slot:[`column.digit_size`]="{ column }">
                                        <v-text-field
                                          v-model="filters.digit_size"
                                          label="Search Digit Size"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <template v-slot:[`column.text_size`]="{ column }">
                                        <v-text-field
                                          v-model="filters.text_size"
                                          label="Search Text Size"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <template v-slot:[`column.creator`]="{ column }">
                                        <v-text-field
                                          v-model="filters.creator"
                                          label="Search Created By"
                                          single-line
                                          hide-details
                                        ></v-text-field>
                                      </template>

                                      <!-- Table Body and Actions -->
                                      <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                      </template>

                                      <template v-slot:item.actions="{ item }">
                                        <a
                                          v-if="item.created_by == attributes.self_id || attributes.manage_access"
                                          class="btn btn-xs btn-info text-white"
                                          @click="editCuttingSize(item, tableData.indexOf(item))"
                                          ><i class="ace-icon fa fa-pencil bigger-120"></i
                                        ></a>
                                        <a
                                          v-if="item.created_by == attributes.self_id || attributes.manage_access"
                                          class="btn btn-xs btn-danger text-white"
                                          @click="deleteCuttingSize(item, tableData.indexOf(item))"
                                          ><i class="fa fa-trash"></i
                                        ></a>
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
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.buyer_id" :options="buyerList" label="b_name" :reduce="buyer=>buyer.b_id" id="buyer"> </v-select>
                                                    <label for="buyer">Buyer</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.country_id" :options="countryList" label="cnt_name" :reduce="item=>item.cnt_id" id="country_id"> </v-select>
                                                    <label for="country_id">Country</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.gender" :options="genderList" id="gender"> </v-select>
                                                    <label for="gender">Gender</label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'reference_size_id'" v-model="fields.ref_size" placeholder="Reference Size" autocomplete="off" />
                                                    <label :for="'reference_size_id'">Reference Size</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'digit_size_id'" v-model="fields.digit_size" placeholder="Digit Size" autocomplete="off" />
                                                    <label :for="'digit_size_id'">Digit Size</label>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" :id="'text_size_id'" v-model="fields.text_size" placeholder="Text Size" autocomplete="off" />
                                                    <label :for="'text_size_id'">Text Size</label>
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
        name: "cuttingSize",
        data() {
            return {
                dialogDelete: false,
                dialogExcel: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    buyer_id: "",
                    country_id: "",
                    ref_size: "",
                    digit_size: "",
                    text_size: "",
                    gender: null,
                },
                fieldsEdit: {
                    buyer_id: "",
                    country_id: "",
                    ref_size: "",
                    digit_size: "",
                    text_size: "",
                    gender: null,
                },
                search: "",
                filters: {
                  buyer_name: '',
                  country_name: '',
                  gender: '',
                  ref_size: '',
                  digit_size: '',
                  text_size: '',
                  creator: '',
                },
                headers: [
                  { text: "SL", align: "center", sortable: false, value: "index", width: "7%" },
                  { text: "Buyer", value: "buyer_name", align: "center", width: "10%", filterable: true },
                  { text: "Country", value: "country_name", align: "center", width: "15%", filterable: true },
                  { text: "Gender", value: "gender", align: "center", width: "10%", filterable: true },
                  { text: "Reference Size", value: "ref_size", align: "center", width: "15%", filterable: true },
                  { text: "Digit Size", value: "digit_size", align: "center", width: "15%", filterable: true },
                  { text: "Text Size", value: "text_size", align: "center", width: "15%", filterable: true },
                  { text: "Created By", value: "creator", align: "center", width: "15%", filterable: true },
                  { text: "Actions", value: "actions", width: "15%", align: "center", sortable: false },
                ],
                tableData: [],
                buyerList: [],
                countryList: [],
                genderList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.cuttingSize;
            this.buyerList = Object.values(this.attributes.buyer);
            this.countryList = Object.values(this.attributes.country);
            this.genderList = Object.values(this.attributes.gender_list);
        },
        computed: {
          filteredData() {
            return this.tableData.filter(item => {
              return (
                (!this.filters.buyer_name || item.buyer_name.toLowerCase().includes(this.filters.buyer_name.toLowerCase())) &&
                (!this.filters.country_name || item.country_name.toLowerCase().includes(this.filters.country_name.toLowerCase())) &&
                (!this.filters.gender || item.gender.toLowerCase().includes(this.filters.gender.toLowerCase())) &&
                (!this.filters.ref_size || item.ref_size.toLowerCase().includes(this.filters.ref_size.toLowerCase())) &&
                (!this.filters.digit_size || item.digit_size.toLowerCase().includes(this.filters.digit_size.toLowerCase())) &&
                (!this.filters.text_size || item.text_size.toLowerCase().includes(this.filters.text_size.toLowerCase())) &&
                (!this.filters.creator || item.creator.toLowerCase().includes(this.filters.creator.toLowerCase()))
              );
            });
          }
        },
        methods: {
            addCuttingSize() {
                this.fields = {
                    buyer_id: "",
                    country_id: "",
                    ref_size: "",
                    digit_size: "",
                    text_size: "",
                    gender: "",
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `Cutting Size`;
            },
            deleteCuttingSize(data, k) {
                this.fields = {
                    buyer_id: "",
                    country_id: "",
                    ref_size: "",
                    digit_size: "",
                    text_size: "",
                    gender: "",
                };
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.index = k;
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/production/setup/cutting_size/" + this.fields.id)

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
            editCuttingSize(data, k) {
                this.fields.buyer_id = data.buyer_id;
                this.fields.country_id = data.country_id;
                this.fields.ref_size = data.ref_size;
                this.fields.digit_size = data.digit_size;
                this.fields.text_size = data.text_size;
                this.fields.gender = data.gender;
                this.fields.id = data.id;
                this.fields.index = k;
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            update() {
                try {
                    axios.patch("/production/setup/cutting_size/" + this.fields.id, this.fields).then((response) => {
                        var k = this.fields.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.tableData = response.data.value;
                            this.fields = {
                                buyer_id: "",
                                country_id: "",
                                ref_size: "",
                                digit_size: "",
                                text_size: "",
                                gender: "",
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
                axios.post("/production/setup/cutting_size", this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.tableData = response.data.value;
                        this.dialog = false;
                    }
                    this.fields = {
                        buyer_id: "",
                        country_id: "",
                        ref_size: "",
                        digit_size: "",
                        text_size: "",
                        gender: "",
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
    .v-data-table, .v-data-table__divider{
        overflow-wrap: normal !important;
    }
</style>
