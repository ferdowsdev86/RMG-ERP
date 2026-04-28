<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-12">
                    <div class="row mb-2">
                        <div class="col-sm-4 col-md-2">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <div class="form-group has-float-label">
                                    <v-select id="unit" v-model="options.filter.unit_id" :options="data.units" label="label" :reduce="item => item.value" placeholder="Select an Unit" required></v-select>
                                    <label for="unit">Unit</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2">
                            <div class="form-group m-0 has-float-label select-search-group" v-if="options.filter.unit_id">
                                <div class="form-group has-float-label">
                                    <v-select id="warehouse" v-model="options.filter.warehouse_id" :options="keyedWarehouses[options.filter.unit_id]" label="label" :reduce="item => item.value" @input="getBins(options.filter.warehouse_id)" placeholder="Select a Warehouse" required></v-select>
                                    <label for="warehouse">Ware House</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2">
                            <div class="form-group m-0 has-float-label select-search-group" v-if="binList.length > 0">
                                <div class="form-group has-float-label">
                                    <div class="form-group has-float-label">
                                        <v-select id="bin" v-model="options.filter.bin_id" :options="binList" label="label" :reduce="item => item.value" placeholder="Select Bin"> </v-select>
                                        <label for="bin">Bin</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                        <div class="col-sm-4 col-md-2">
                            <button class="btn btn-sm btn-success" @click="getRecords">Submit</button>
                        </div>
                    </div>
                    <div class="row report-section-fixed table-container">
                        <div class="col-sm-12">
                            <div class="table-wrapper">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered full-table">
                                        <thead>
                                            <tr>
                                                <th>Serial</th>
                                                <!-- <th>Order</th>
                                                <th>Color</th>
                                                <th>Article</th> -->
                                                <!-- <th>Item</th> -->
                                                <th>Warehouse</th>
                                                <th>Bin</th>
                                                <th>Roll Count</th>
                                                <th>Yds</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody v-if="loading">
                                            <tr>
                                                <td colspan="7">
                                                    <div class="animationLoading" style="width: 100%;">
                                                        <div id="container-loader">
                                                            <div id="one"></div>
                                                            <div id="two"></div>
                                                            <div id="three"></div>
                                                        </div>
                                                        <div id="four"></div>
                                                        <div id="five"></div>
                                                        <div id="six"></div>
                                                        <div id="seven"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tbody v-else>
                                            <template v-if="options.responseData.length > 0">
                                                <tr v-for="(item, i) in options.responseData">
                                                    <td>{{ options.meta.from + i }}</td>
                                                    <!-- <td>{{ item.order }}</td>
                                                    <td>{{ item.color }}</td>
                                                    <td>{{ item.article }}</td> -->
                                                    <!-- <td>{{ item.item }}</td> -->
                                                    <td>{{ item.warehouse }}</td>
                                                    <td>{{ item.bin }}</td>
                                                    <td>{{ item.roll_count }}</td>
                                                    <td>{{ item.yds }}</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-success" @click="openBinCard(item)">Bin Card</button>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="7" class="text-center">No records!</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>

                                    <pagination v-if="options.responseData.length > 0" v-model="page" :records="this.options.meta.total" :per-page="this.options.meta.per_page" @paginate="getRecords"/>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <Modal v-if="binCardData != null" :data="binCardData" @close-bin-card="closeBinCard" />
            </div>
        </div>
    </div>
</template>
<script>
    import Pagination from 'vue-pagination-2';
    import Modal from './Modal.vue';

    export default {
        name: "BinCard",
        components: { Pagination, Modal },
        data() {
            return {
                url: window.location.origin,
                loading: false,
                page: 1,
                binCardData: null,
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
                            title: 'Style',
                            type: 'text',
                            key: 'stl_no',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Order',
                            type: 'text',
                            key: 'order_code',
                            isVisible: true,
                            orderable: false
                        },
                        // {
                        //     title: 'PO NO',
                        //     type: 'text',
                        //     key: 'po_no',
                        //     isVisible: true,
                        //     orderable: false
                        // },
                        {
                            title: 'Shrinkage Group',
                            type: 'text',
                            key: 'shrinkage_group',
                            isVisible: true,
                            orderable: false
                        },
                        {
                            title: 'Shade',
                            type: 'text',
                            key: 'shade',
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
                        unit_id: null,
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
            // 'options.filter.warehouse_id': function (){
            //     this.getFilterBinInfoIdWise()
            //     this.getListData()
            // },
            // 'options.filter.bin_id': function (){
            //     this.getListData()
            // },
            // 'options.filter.factory_roll_no': function (){
            //     this.getListData()
            // },
            // 'options.filter.challan_no': function (){
            //     this.getListData()
            // },
            // 'options.filter.inventory_check': function (){
            //     this.getListData()
            // }
        },
        computed: {
            keyedWarehouses() {
                return this.data.warehouses.reduce((acc, group) => {
                    // group is the array of warehouses for a specific unit
                    // We take the unit_id from the first item in that group
                    const unitId = group[0].unit_id;
                    acc[unitId] = group;
                    return acc;
                }, {});
            }
        },
        mounted() {
            // this.getListData();
            // this.getWareHouseFilterInfo()
        },
        methods: {
            openBinCard(data) {
                this.binCardData = {
                    // order_id: data.order_id,
                    // clr_id: data.clr_id,
                    // art_id: data.art_id,
                    // item_id: data.item_id,
                    unit_id: data.unit_id,
                    warehouse_id: data.warehouse_id,
                    bin_id: data.bin_id,
                }
            },
            closeBinCard() {
                this.binCardData = null;
            },
            async getBins(warehouse_id) {
                await axios.get(`${this.url}/store_inventory/bin_card/get_bins`, { params: {
                    'warehouse_id': warehouse_id,
                } })
                .then(res => {
                    this.binList = res.data
                });
            },
            async getRecords() {
                this.loading = true;
                await axios.get(`${this.url}/store_inventory/bin_card/records`, {
                    params: {
                        'unit_id': this.options.filter.unit_id,
                        'warehouse_id': this.options.filter.warehouse_id,
                        'bin_id': this.options.filter.bin_id,
                        'page': this.page,
                    }
                })
                .then(res => {
                    this.options.responseData = res.data.data
                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                })
                .finally(() => {
                    this.loading = false;
                })
            },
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
                this.fields.roll_act_yds = data.inv_yds;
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
    
</style>
