<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Roll List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="tableData" :options.sync="options" :items-per-page="25" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template #item.clr_id="{ item }">
                                            {{ item.clr_id }}
                                        </template>

                                        <template #item.actions="{ item }">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Initial Stage" @click="addFinalInventory(item, tableData.indexOf(item))">
                                                <i class="las la-plus-square text-yellow f-25"></i>
                                            </a>
                                            
                                        </template>

                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- Inventory  modal -->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialog"
                    persistent
                    max-width="500px"
                    >

                    <v-card>

                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Roll No</h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="col">
                                    <div class="form-group has-required has-float-label">
                                        <v-select v-model="fields.ware_house_id" :options="wareHouseList" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Warehouse" @input="getBinInfo">
                                                
                                            </v-select>
                                        <label for="sub_category" >Sub Category </label>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <v-select v-model="fields.bin_id" :options="binList" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Bin">
                                                
                                            </v-select>
                                        <label for="sub_category" >Sub Category </label>
                                    </div>
                                </div>
                            </v-container>
                            <small class="required-indicator-color">*indicates required field</small>
                        </v-card-text>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="addtoFinalInventory()"
                        >
                            Add
                        </v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>
                </v-app>
            </div>
        </div>

    </div>
</template>
<script>
    export default {
        name: "FinalInventory",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                search: "",
                dialog:false,
                fields:{
                    roll_no:'',
                    ware_house_id:'',
                    bin_id:'',
                    inspection_id:'',
                    fabric_inspection_id:'',
                },
                headers: [
                    {
                        text: "SL.",
                        align: "center",
                        sortable: false,
                        value: "index",
                        divider: true,
                    },
                    // {
                    //     text: "Invoice Roll",
                    //     value: "supplier.sup_name",
                    //     align: "center",
                    //     filterable: true,
                    //     divider: true,
                    //     sortable: false
                    // },
                    {
                        text: "Factory Roll",
                        value: "roll_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Color",
                        value: "clr_id",
                        align: "center",
                        filterable: false,
                        divider: true,
                    },

                    {
                        text: "Invoice Yds",
                        value: "inv_yds",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "LOT",
                        value: "lot_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Actual Width",
                        value: "act_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Before Wash Length",
                        value: "before_wash_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Before Wash width",
                        value: "before_wash_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Average Length",
                        value: "avg_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Average width",
                        value: "avg_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    
                    {
                        text: "Shrinkage Length",
                        value: "shrinkage_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shrinkage Width",
                        value: "shrinkage_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shrinkage Group",
                        value: "shrinkage_group",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shade",
                        value: "shade",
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
                wareHouseList: [],
                binList: [],
            };
        },
        //props: [""],
        created() {
            //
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
            //
        },
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios.get(this.url + "/store_inventory/final_inventory/final_inventory-roll", {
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
            addFinalInventory(data,k){
                console.log(data);
                
                this.fields.roll_no = data.roll_no;
                this.fields.inspection_id = data.inspection_id;
                this.fields.fabric_inspection_id = data.id;
                axios.get(this.url+"/store_inventory/final_inventory/get_ware_house_list")
                .then((response)=>{
                    this.wareHouseList = response.data;
                })
                .catch((error)=>{
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error); 
                })
                this.dialog=true;
            },
            getBinInfo(){
                
                console.log(this.fields.ware_house_id);
                axios.get(this.url+"/store_inventory/final_inventory/get_bin_list/"+this.fields.ware_house_id)
                .then((response)=>{
                    this.binList = response.data;
                })
                .catch((error)=>{
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error); 
                })
                
            },
            addtoFinalInventory(){
                
                // console.log(this.fields.ware_house_id);
                axios.post(this.url+"/store_inventory/final_inventory",this.fields)
                .then((response)=>{
                    if(response.data.type === 'success'){
                        this.dialog=false; 
                        this.fields={
                            roll_no:'',
                            ware_house_id:'',
                            bin_id:'',
                            inspection_id:'',
                            fabric_inspection_id:''
                        };
                    }
                    $.notify(response.data.message, response.data.type);
                })
                .catch((error)=>{
                    $.notify(response.data.message, response.data.type);
                    console.log(error); 
                })
                
            }
        },
    };
</script>
<style scoped>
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
    .modal-main-containers{
        height:238px;
        overflow:auto;
    }
</style>
