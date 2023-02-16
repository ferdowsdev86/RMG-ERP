<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-12">
                    <div class="row mb-2">
                            <div class="col-sm-4 col-md-2">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="options.filter.warehouse_id" :options="wareHouseInfo" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Warehouse"> </v-select>
                                        <label for="sub_category">Ware House Name</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <div class="form-group has-float-label">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="options.filter.bin_id" :options="binList" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Bin"> </v-select>
                                            <label for="sub_category">Bin Name </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="col-sm-4 col-md-2">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to Factory Roll No..."
                                       v-model.lazy="options.filter.factory_roll_no" />
                                <label for="buyer">Factory Roll</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to Challan No..."
                                       v-model.lazy="options.filter.challan_no" />
                                <label for="buyer">Challan No</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="has_in_inventory" v-model="options.filter.inventory_check">
                                <label class="custom-control-label" for="has_in_inventory">Has In Inventory</label>
                            </div>
                        </div>
                </div>
                    <app-datatable :options="options"/>
                </div>
                <v-app>
                    <!-- Inventory  modal -->
                    <v-row justify="center">
                        <v-dialog v-model="dialog" persistent max-width="700px">
                            <v-card>
                                <v-card-title class="modal-card-title">
                                    <h6 class="font-weight-bold modal-h4 text-center">Add To Inventory</h6>
                                </v-card-title>

                                <v-card-text class="card-padding" style="padding:0 !important;">

                                    <!-- <v-container>
                                        <table class="table table-striped table-bordered m-0" style="width:100%; ">
                                            <tbody>
                                                <tr>
                                                    <td width="15%" ><b>Style: </b></td>
                                                    <td width="35%">{{fields.stl_no}}</td>
                                                    <td width="15%"><b>Supplier:</b></td>
                                                    <td width="15%">{{fields.sup_id != '' ?sup_list[fields.sup_id].sup_name: ''}}</td>
                                                </tr>
                                                <tr>
                                                    <td width="15%"><b>Color:</b></td>
                                                    <td width="35%">{{fields.clr_id != '' ?color_list[fields.clr_id].clr_name: ''}}</td>
                                                    <td width="15%"><b>Challan:</b></td>
                                                    <td width="35%">{{fields.challan_no}}</td>
                                                </tr>
                                                <tr>
                                                    <td width="15%"><b>Buyer:</b></td>
                                                    <td width="35%">{{fields.buyer_id != '' ?buyerList[fields.buyer_id].b_name: ''}}</td>
                                                    <td width="15%"><b>Roll No:</b></td>
                                                    <td width="35%">{{fields.roll_no}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </v-container> -->
                                    <!-- <v-container>
                                        <table class="table table-borderless m-0" style="width:100%; background: #eee;">
                                            <tbody>
                                                <tr>
                                                    <td width="15%" ><b>Style: {{fields.stl_no}}</b></td>
                                                    <td width="35%">{{fields.stl_no}}</td>
                                                    <td width="15%"><b>Supplier:</b></td>
                                                    <td width="15%">{{fields.sup_id != '' ?sup_list[fields.sup_id].sup_name: ''}}</td>
                                                </tr>
                                                <tr>
                                                    <td width="15%"><b>Color:</b></td>
                                                    <td width="35%">{{fields.clr_id != '' ?color_list[fields.clr_id].clr_name: ''}}</td>
                                                    <td width="15%"><b>Challan:</b></td>
                                                    <td width="35%">{{fields.challan_no}}</td>
                                                </tr>
                                                <tr>
                                                    <td width="15%"><b>Buyer:</b></td>
                                                    <td width="35%">{{fields.buyer_id != '' ?buyerList[fields.buyer_id].b_name: ''}}</td>
                                                    <td width="15%"><b>Roll No:</b></td>
                                                    <td width="35%">{{fields.roll_no}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </v-container> -->
                                    <v-container >
                                        <table class="table table-borderless m-0 modal-table" style="width:100%; background: #eee;">
                                            <tbody>
                                                <tr>
                                                    <td width="70%" ><b>Style: </b>{{fields.stl_no}}</td>

                                                    <td width="30%"><b>Supplier:</b> {{ fields.sup_id ? sup_list[fields.sup_id].sup_name: ''}}</td>

                                                </tr>
                                                <tr>
                                                    <td width="70%"><b>Color:</b> {{fields.clr_id ?color_list[fields.clr_id]?.clr_name: ''}}</td>

                                                    <td width="30%"><b>Challan:</b> {{fields.challan_no}}</td>

                                                </tr>
                                                <tr>
                                                    <td width="70%"><b>Buyer:</b> {{fields.buyer_id ?buyerList[fields.buyer_id].b_name: ''}}</td>

                                                    <td width="30%"><b>Roll No:</b> {{fields.roll_no}}</td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </v-container>
                                    <!-- <v-divider></v-divider> -->
                                    <v-container>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select v-model="fields.ware_house_id" :options="wareHouseList" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Warehouse" @input="getBinInfoIdWise"> </v-select>
                                                    <label for="sub_category">Ware House Name</label>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select v-model="fields.bin_id" :options="binList" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Bin" @input="getWareHouseInfoIdWise"> </v-select>
                                                    <label for="sub_category">Bin Name </label>
                                                </div>
                                            </div>
                                        </div>
                                    </v-container>
                                    <small class="required-indicator-color" style="padding-left:15px !important;">*indicates required field</small>
                                </v-card-text>
                                <v-divider></v-divider>
                                <v-card-actions>
                                    <v-spacer></v-spacer>
                                    <v-btn color="blue darken-1" text @click="modalClose">
                                        Close
                                    </v-btn>
                                    <v-btn color="blue darken-1" text @click="addtoFinalInventory()">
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
        name: "finalInventory",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalPages: 0,
                search: "",
                dialog: false,
                fields: {
                    roll_no: "",
                    ware_house_id: "",
                    bin_id: "",
                    inspection_id: "",
                    item_inspection_id: "",
                    gate_in_id: "",
                    style_id: "",
                    buyer_id: "",
                    sup_id: "",
                    challan_no: "",
                    stl_no: "",
                    clr_id: "",
                    uom_id: "",
                    item_id: "",
                    order_id: "",
                    roll_act_yds: "",
                    cm_pi_details_id: "",
                },
                tableIndex: "",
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
                        text: "Challan No",
                        value: "challan_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Ware house",
                        value: "ware_house_name",
                        align: "center",
                        filterable: false,
                        divider: true,
                    },
                    {
                        text: "Bin",
                        value: "bin_name",
                        align: "center",
                        filterable: false,
                        divider: true,
                    },
                    {
                        text: "Color",
                        value: "color_name",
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
                        sortable: false,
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
                    // {
                    //     text: "Shrinkage Group",
                    //     value: "shrinkage_group",
                    //     align: "center",
                    //     filterable: true,
                    //     divider: true,
                    // },
                    // {
                    //     text: "Shade",
                    //     value: "shade",
                    //     align: "center",
                    //     filterable: true,
                    //     divider: true,
                    // },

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
                wareHouseInfo: [],
                binList: [],
                buyerList: [],
                sup_list: [],
                color_list: [],
                options: {
                    loader: false,
                    title: 'Custom Datatable',
                    responseData: [],
                    columns: [
                        {
                            title: 'SL',
                            type: 'sl',
                            isVisible: false,
                            orderable: false
                        },
                        {
                            title: 'Factory Roll',
                            type: 'text',
                            key: 'roll_no',
                            isVisible: true,
                            orderable: true
                        },
                        {
                            title: 'Challan No',
                            type: 'text',
                            key: 'challan_no',
                            isVisible: true,
                            orderable: true
                        },
                        {
                            title: 'Ware house',
                            type: 'text',
                            key: 'ware_house_name',
                            isVisible: true,
                            orderable: false,
                        },
                        {
                            title: 'Bin',
                            type: 'text',
                            key: 'bin_name',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Color',
                            type: 'text',
                            key: 'color_name',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Invoice Yds',
                            type: 'text',
                            key: 'inv_yds',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'LOT',
                            type: 'text',
                            key: 'lot_no',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Actual Width',
                            type: 'text',
                            key: 'act_width',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Before Wash Length',
                            type: 'text',
                            key: 'before_wash_length',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Before Wash width',
                            type: 'text',
                            key: 'before_wash_width',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Average Length',
                            type: 'text',
                            key: 'avg_length',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Average width',
                            type: 'text',
                            key: 'avg_width',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Shrinkage Length',
                            type: 'text',
                            key: 'shrinkage_length',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Shrinkage Width',
                            type: 'text',
                            key: 'shrinkage_width',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Action',
                            type: 'action',
                            key: 'action',
                            isVisible: true,
                            componentName: 'final-inventory-action'
                        },
                    ],
                    meta: {},
                    links: {},
                    request: {
                        per_page: 30,
                        search: "",
                        orderBy: "",
                        orderDir: ""
                    },
                    exports: {
                        csv: window.location.origin + '/store_inventory/final_inventory/export-csv',
                        excel: window.location.origin + '/store_inventory/final_inventory/export-excel',
                        pdf: window.location.origin + '/store_inventory/final_inventory/export-pdf',
                        print: window.location.origin + '/store_inventory/final_inventory/export-print',
                    },
                    filter: {
                        warehouse_id:'',
                        bin_id:'',
                        challan_no:'',
                        factory_roll_no:'',
                        inventory_check: false
                    },
                },
            };
        },
        props: ["data"],
        created() {
            this.buyerList = this.data.buyer_list;
            this.sup_list = this.data.sup_list;
            this.color_list = this.data.color_list;
        },
        watch: {
            /*options: {
                handler() {
                    this.getDataLoad();
                },
                deep: true,
            },
            search() {
                this.getDataLoad();
            },*/
            'options.filter.warehouse_id': function (){
                this.getFilterBinInfoIdWise()
                this.getListData()
            },
            'options.filter.bin_id': function (){
                this.getListData()
            },
            'options.filter.factory_roll_no': function (){
                this.getListData()
            },
            'options.filter.challan_no': function (){
                this.getListData()
            },
            'options.filter.inventory_check': function (){
                this.getListData()
            }
        },
        computed: {
            //
        },
        mounted() {
            this.getListData();
            this.getWareHouseFilterInfo()
        },
        methods: {
            setOrderable(orderBy, orderDir) {
                this.options.request.orderBy = orderBy;
                this.options.request.orderDir = orderDir;
                this.getListData()
            },
            async getListData(url) {
                this.options.loader = true
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
                await axios.get(url ?? this.url + "/store_inventory/final_inventory/fabric_final_inventory-roll", {params: Object.assign(this.options.request, this.options.filter)})
                    .then(res => {
                        this.options.responseData = res.data.data
                        this.options.links = res.data.links
                        this.options.meta = res.data.meta
                        this.options.loader = false
                    })
                    .catch(err => {
                        console.log(err)
                    })
            },
            /*getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios
                    .get(this.url + "/store_inventory/final_inventory/fabric_final_inventory-roll", {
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
                        // console.log(response.data)
                        self.tableData = response.data;
                        self.totalPages = response.data.total;
                        self.loading = false;
                        // console.log(self.search.length,self.tableData.length)
                        if(self.search.length === 9 ){
                            let item = self.tableData.filter(m => m.roll_no === self.search);
                            if(item.length > 0){
                                this.addFinalInventory(item[0], 0)
                            }

                        }
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },*/
            async addFinalInventory(data, k) {

                console.log('1',data);

                this.tableIndex = k;
                this.fields.roll_no = data.roll_no;
                this.fields.inspection_id = data.inspection_id;
                this.fields.item_inspection_id = data.id;
                this.fields.ware_house_id = data.ware_house_id;
                this.fields.bin_id = data.bin_id;
                this.fields.gate_in_id = data.gate_in_id;
                this.fields.gate_in_details_id = data.gate_in_details_id;
                this.fields.style_id = data.mr_style_stl_id;
                this.fields.buyer_id = data.mr_buyer_b_id;
                this.fields.sup_id = data.mr_supplier_id;
                this.fields.challan_no = data.challan_no;
                this.fields.stl_no = data.stl_no;
                this.fields.clr_id = data.clr_id;
                this.fields.uom_id = data.pi_uom_id;
                this.fields.item_id = data.mr_cat_item_id;
                this.fields.order_id = data.order_id;
                this.fields.roll_act_yds = data.act_yds;
                this.fields.cm_pi_details_id = data.cm_pi_details_id;
                // console.log(this.fields.sup_id)
                await axios
                    .get(this.url + "/store_inventory/final_inventory/fabric_get_ware_house_list")
                    .then((response) => {
                        this.wareHouseList = response.data;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
                this.getBinInfo();
                this.dialog = true;
            },
            getBinInfo() {
                axios
                    .get(this.url + "/store_inventory/final_inventory/fabric_get_bin_list")
                    .then((response) => {
                        this.binList = response.data;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            getBinInfoIdWise() {
                // console.log(this.fields.ware_house_id);
                let wareHouseId = this.fields.ware_house_id;
                axios
                    .get(this.url + "/store_inventory/final_inventory/fabric_get_bin_list_id_wise/" + wareHouseId)
                    .then((response) => {
                        this.binList = response.data;
                        this.fields.bin_id = "";
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            getFilterBinInfoIdWise() {
                // console.log(this.fields.ware_house_id);
                let wareHouseId = this.options.filter.warehouse_id;
                if (wareHouseId){
                    axios
                        .get(this.url + "/store_inventory/final_inventory/fabric_get_bin_list_id_wise/" + wareHouseId)
                        .then((response) => {
                            this.binList = response.data;
                            this.fields.bin_id = "";
                        })
                        .catch((error) => {
                            $.notify("Something wrong, please try again!", "error");
                            console.log(error);
                        });
                }
            },
            getWareHouseInfoIdWise() {
                // console.log(this.fields.ware_house_id);
                let binId = this.fields.bin_id;
                axios
                    .get(this.url + "/store_inventory/final_inventory/fabric_get_warehouse_id_bin_wise/" + binId)
                    .then((response) => {
                        // console.log(response.data);
                        this.fields.ware_house_id = response.data.warehouse_id;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            async getWareHouseFilterInfo(){
                await axios
                    .get(this.url + "/store_inventory/final_inventory/fabric_get_ware_house_list")
                    .then((response) => {
                        this.wareHouseInfo = response.data;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            addtoFinalInventory() {
                // console.log(this.fields.ware_house_id);
                axios
                    .post(this.url + "/store_inventory/final_inventory/fabric", this.fields)
                    .then((response) => {
                        // console.log(response.data);

                        if (response.data.type === "success") {
                            var k = this.tableIndex;

                            console.log(this.options.responseData[k])
                            this.options.responseData[k].ware_house_name = response.data.value.ware_house_name;
                            this.options.responseData[k].ware_house_id = response.data.value.ware_house_id;
                            this.options.responseData[k].bin_name = response.data.value.bin_name;
                            this.options.responseData[k].bin_id = response.data.value.bin_id;
                            this.dialog= false;
                            this.search= '';
                            this.fields = {
                                roll_no: "",
                                ware_house_id: "",
                                bin_id: "",
                                inspection_id: "",
                                item_inspection_id: "",
                            };
                        }
                        $.notify(response.data.message, response.data.type);
                    })
                    .catch((error) => {
                        // $.notify(response.data.message, response.data.type);
                        console.log(error);
                    });
            },
            modalClose(){
                this.dialog= false
                this.search= ''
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
    .modal-main-containers {
        height: 238px;
        overflow: auto;
    }
    .modal-table tr td{
        font-size:13px !important;
    }
</style>
