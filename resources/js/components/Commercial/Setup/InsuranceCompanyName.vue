<template>
    <div class="row">
        <div class="col-sm-5">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h6>Insurance Company Name</h6>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" id="insurence_company_name" placeholder="Name" class="form-control" v-model="fields.company_name" autocomplete="off" required />
                                        <label for="insurence_company_name"> Name</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" id="branch_name" placeholder="Branch Name" class="form-control" v-model="fields.branch_name" autocomplete="off" required />
                                        <label for="branch_name">Branch Name</label>
                                    </div>
                                </div>
                                
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" id="short_code" placeholder="Short Code" class="form-control" v-model="fields.short_code" autocomplete="off" required />
                                        <label for="short_code">Short Code</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" id="mc_code" placeholder="Marine Cover Code" class="form-control" v-model="fields.mc_code" autocomplete="off" required />
                                        <label for="mc_code">Marine Cover Code</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" id="email" placeholder="Email" class="form-control" v-model="fields.email" autocomplete="off" required />
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <input type="number" id="rate" placeholder="Rate" class="form-control" v-model="fields.rate" autocomplete="off" required />
                                        <label for="rate">Rate</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group has-required has-float-label">
                                        <textarea type="text" id="address" placeholder="Address" class="form-control" v-model="fields.address" autocomplete="off" required></textarea>
                                        <label for="address">Address</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button class="btn btn-outline-success" @click="save"><i class="fa fa-save"></i> Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-7">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Insurance Company List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template v-slot:header.company_name="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterComanyName ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterComanyName" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterComanyName = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:header.short_code="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterShortCode ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterShortCode" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterShortCode = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a type="button" class="btn btn-xs btn-primary text-white article-update" @click="editInsuranceCompanyName(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <!-- <a class="btn btn-xs btn-danger text-white" @click="deleteInsuranceCompanyName(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a> -->
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- edit-modal -->
                        <v-row justify="center">
                            <v-dialog v-model="dialog" persistent max-width="500px">
                                <v-card>
                                    <v-card-title class="modal-card-title">
                                        <h6 class="font-weight-bold modal-h4 text-center">Edit Insurance Company</h6>
                                    </v-card-title>

                                    <v-card-text class="card-padding">
                                        <v-container>
                                            <v-row>
                                                <v-col cols="6" sm="6" md="6">
                                                    <v-text-field v-model="fields.company_name" placeholder="Name" label="Name" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                                <v-col cols="6" sm="6" md="6">
                                                    <v-text-field v-model="fields.branch_name" placeholder="Branch Name" label="Branch Name" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                                <v-col cols="6" sm="6" md="6">
                                                    <v-text-field v-model="fields.short_code" placeholder="Short Code" label="Short Code" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                                <v-col cols="6" sm="6" md="6">
                                                    <v-text-field v-model="fields.mc_code" placeholder="Marine Cover Code" label="Marine Cover Code" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                                <v-col cols="6" sm="6" md="6">
                                                    <v-text-field v-model="fields.email" placeholder="Email" label="Email" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                                <v-col cols="6" sm="6" md="6">
                                                    <v-text-field v-model="fields.rate" placeholder="Rate" label="Rate" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                                <v-col cols="12" sm="12" md="12">
                                                    <v-text-field v-model="fields.address" placeholder="Address" label="Address" class="v-text-custom-font"></v-text-field>
                                                </v-col>
                                            </v-row>
                                        </v-container>
                                        <small class="required-indicator-color">*indicates required field</small>
                                    </v-card-text>
                                    <v-card-actions>
                                        <v-spacer></v-spacer>
                                        <v-btn color="blue darken-1" text @click="dialog = false">
                                            Close
                                        </v-btn>
                                        <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn>
                                    </v-card-actions>
                                </v-card>
                            </v-dialog>
                        </v-row>
                        <!-- edit-modal -->

                        <!-- </v-container> -->
                    </v-main>
                    <!-- export button -->
                    <div class="table-footer-prepend d-flex pl-2 align-center">
                        <!-- <v-tooltip bottom>
                                        <template v-slot:activator="{ on }">

                                        <v-btn small
                                                class="ma-1"
                                                color="#089bab"
                                                v-on="on"

                                            >

                                            <i class="las la-print"></i>
                                        </v-btn>
                                        </template>
                                        <span>Print</span>
                                    </v-tooltip>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on }">

                                        <v-btn small
                                                class="ma-1"
                                                color="red"
                                                v-on="on"

                                            >

                                            <i class="fa fa-file-excel-o"></i>
                                        </v-btn>
                                        </template>
                                        <span>Excell</span>
                                    </v-tooltip>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on }">

                                        <v-btn small
                                                class="ma-1"
                                                color="green"
                                                v-on="on"

                                            >


                                            <i class="las la-file-csv"></i>
                                        </v-btn>
                                        </template>
                                        <span>CSV</span>
                                    </v-tooltip> -->
                    </div>
                    <!-- export button -->
                </v-app>
            </div>

            <!-- Modal -->
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
    export default {
        name: "InsuranceCompanyName",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                filterComanyName: "",
                filterShortCode: "",
                dialogDelete: false,
                dialog: false,
                fields: {
                    id: "",
                    company_name: "",
                    short_code: "",
                    mc_code: "",
                    address: "",
                    email: "",
                    rate: "",
                    branch_name: "",
                },
                index: "",
                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        width: "10%",
                        divider: true,
                        class: "custom-header",
                    },
                    { text: "Name", value: "company_name", align: "center", filterable: true, divider: true },
                    { text: "Branch", value: "branch_name", align: "center", filterable: true, divider: true },
                    { text: "Short COde", value: "short_code", align: "center", filterable: true, divider: true },
                    { text: "MC Code", value: "mc_code", align: "center", filterable: false, divider: true },
                    { text: "Email", value: "email", align: "center", filterable: false, divider: true },
                    { text: "Rate", value: "rate", align: "center", filterable: false, divider: true },
                    { text: "Address", value: "address", align: "center", filterable: false, divider: true },
                    { text: "Actions", value: "actions", width: "15%", align: "center", sortable: false, divider: true },
                ],
                tableData: [],
            };
        },

        mounted() {
            // console.log('hi');
        },
        computed: {
            filteredData() {
                let conditions = [];

                if (this.filterComanyName) {
                    conditions.push(this.filterInsuranceName);
                }
                if (this.filterShortCode) {
                    conditions.push(this.filterInsuranceShortCode);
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
                    .get(this.url + "/commercial/setup/insurance_company_name_list", {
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
            filterInsuranceName(item) {
                return item.company_name.toLowerCase().includes(this.filterComanyName.toLowerCase());
            },
            filterInsuranceShortCode(item) {
                return item.short_code.toLowerCase().includes(this.filterShortCode.toLowerCase());
            },
            save() {
                try {
                    axios
                        .post("/commercial/setup/insurance_company_name", this.fields)

                        .then((response) => {
                            this.filteredData.unshift(response.data.value);
                            if (response.data.type === "success") {
                                this.fields = {
                                    id: "",
                                    company_name: "",
                                    short_code: "",
                                    mc_code: "",
                                    address: "",
                                    email: "",
                                    rate: "",
                                    branch_name: "",
                                };
                            }
                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }
            },
            editInsuranceCompanyName(data, k) {
                this.fields.company_name = data.company_name;
                this.fields.short_code = data.short_code;
                this.fields.mc_code = data.mc_code;
                this.fields.address = data.address;
                this.fields.email = data.email;
                this.fields.rate = data.rate;
                this.fields.branch_name = data.branch_name;
                this.fields.id = data.id;
                this.index = k;
                this.dialog = true;
                // $("#editModal").modal('show');
            },
            update() {
                try {
                    axios
                        .patch("/commercial/setup/insurance_company_name/" + this.fields.id, this.fields)

                        .then((response) => {
                            // console.log(response.data);
                            if (response.data.type === "success") {
                                this.filteredData[this.index].company_name = response.data.value.company_name;
                                this.filteredData[this.index].short_code = response.data.value.short_code;
                                this.filteredData[this.index].mc_code = response.data.value.mc_code;
                                this.filteredData[this.index].address = response.data.value.address;
                                this.filteredData[this.index].email = response.data.value.email;
                                this.filteredData[this.index].rate = response.data.value.rate;
                                this.filteredData[this.index].branch_name = response.data.value.branch_name;
                                this.fieldsEdit = {
                                    id: "",
                                    company_name: "",
                                    short_code: "",
                                    mc_code: "",
                                    address: "",
                                    email: "",
                                    rate: "",
                                    branch_name: ""
                                };
                                this.index = "";
                                this.dialog = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }
            },
        },
    };
</script>
