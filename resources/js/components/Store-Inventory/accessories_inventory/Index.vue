<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
            </div>
        </div>

        <!-- Start :: Bin Modal -->
        <div id="splTrack-modal" v-if="binModal" tabindex="-1" role="dialog"
            aria-labelledby="sizeLabel" class="modal fade show modal-style" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Add To Inventory</h4>
                        <i class="fa fa-window-close pull-right text-danger" style="font-size: 20px;" aria-hidden="true" @click="binModal=false"></i>
                    </div>
                    <div class="modal-body px-2" style="padding-top: 20px">
                        <div class="col-md-12">
                            <table class="table table-borderless m-0 modal-table" style="width: 100%; background: #eee;">
                                <tbody>
                                    <tr>
                                        <td><b>Unit:</b> {{library.units[fields.unit_id]?.hr_unit_name}}</td>
                                        <td><b>Buyer:</b> {{fields.mr_buyer_b_id ? library.buyers[fields.mr_buyer_b_id] : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Supplier:</b> {{library.suppliers[fields.mr_supplier_id]?.sup_name}}</td>
                                        <td><b>Challan No.:</b> {{fields.challan_no}}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Acc. Code:</b> {{fields.acc_code}}</td>
                                        <td><b>Order Code: </b>{{fields.order_code}}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Style: </b>{{fields.stl_no}}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.update_warehouse_id" :options="Object.values(library.ware_houses)" label="name" :reduce="warehouse=>warehouse.id" placeholder="Select Warehouse" @input="getBinList()"> </v-select>
                                        <label for="sub_category">Warehouse</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.update_bin_id" :options="binList" label="name" :reduce="bin=>bin.id" placeholder="Select Bin" @input="setWarehouse()"> </v-select>
                                        <label for="sub_category">Bin</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                        <button type="button"  class="btn btn-outline-danger btn-sm mr-2" @click="binModal = false">
                           <i class="fa fa-times-circle-o"></i> Close
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-outline-primary btn-sm" @click="addtoFinalInventory()" :disabled="btnDisabled">
                           <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i class="fa fa-check-circle" v-else></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Bin Modal -->
    </div>
</template>

<script>
    import DataTable from '../../DataTable.vue';
    export default {
        name: "AccesoriesInventoryList",
        components: {
            DataTable
        },
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                to: "",
                from: "",
                page: "",
                prev_page_url: "",
                next_page_url: "",
                currentPage: "",
                totalPages: "",
                options: {},
                binModal: false,
                fields:{},
                index:null,
                btnDisabled: false,
                btnLoader: false,
                search: "",
                dataUrl: "/store_inventory/final_inventory/accessories-datatable",
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        key: "sl",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Unit",
                        type: "select",
                        options: [],
                        key: "unit_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '97px',
                        render: row => this.library.units[row.unit_id]?.hr_unit_short_name
                    },
                    {
                        title: "Buyer",
                        type: "select",
                        options: [],
                        key: "b_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '120px',
                        render: row => row.mr_buyer_b_id ? this.library.buyers[row.mr_buyer_b_id] : ''
                    },
                    {
                        title: "Challan No",
                        type: "text",
                        key: "challan_no",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Warehouse",
                        type: "select",
                        options: [],
                        key: "warehouse",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '97px',
                        render: row => row.warehouse_id ? this.library.ware_houses[row.warehouse_id]?.name : ''
                    },
                    {
                        title: "Bin",
                        type: "select",
                        options: [],
                        key: "bin",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '95px',
                        render: row => row.bin_id ? this.library.bins[row.bin_id]?.name : ''
                    },
                    {
                        title: "Acc. Code",
                        type: "text",
                        key: "acc_code",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '100px',
                    },
                    {
                        title: "Supplier",
                        type: "select",
                        options: [],
                        key: "sup_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        // width: '150px',
                        render: row => this.library.suppliers[row.mr_supplier_id]?.sup_name
                    },
                    {
                        title: "Item",
                        type: "select",
                        options: [],
                        key: "item_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        // width: '100px',
                        render: row => this.library.items[row.mr_cat_item_id]?.item_name
                    },
                    {
                        title: "Style",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Order Code",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '100px',
                    },
                    {
                        title: "Received Qty",
                        type: "text",
                        key: "received_qty",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '100px',
                    },

                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: 'center',
                        actions: [
                            {
                                label: "Edit",
                                icon: "fa-edit",
                                action: this.binItem,
                                disabled: row => false
                            },
                        ]
                    },
                ],
                exports: {
                    csv: "",
                    excel: true,
                    pdf: "",
                    print: false,
                },
                library: {},
                binList:[]
            };
        },
        created() {
            this.libraryList();
        },
        mounted() {

        },
        watch: {
            options: {
                handler() {
                    this.getDataLoad();
                },
                deep: true,
            },
        },
        methods: {
            binItem(data, k) {
                this.btnDisabled = this.btnLoader = false;
                this.fields = {...data,update_warehouse_id: data.warehouse_id, update_bin_id: data.bin_id};
                delete this.fields.actions;
                this.index = k;
                this.getBinList();
                this.binModal = true;
            },
            async libraryList() {
                await axios
                    .get(this.url + "/store_inventory/final_inventory/accessories-library-data")
                    .then((response) => {
                        this.library = response.data;

                        const columnMappings = [
                            { key: 'unit_name', libraryKey: 'units', valueKey: 'hr_unit_id', labelKey: 'hr_unit_short_name' },
                            { key: 'b_name', libraryKey: 'buyers', valueKey: 'b_id', labelKey: 'b_name' },
                            { key: 'sup_name', libraryKey: 'suppliers', valueKey: 'sup_id', labelKey: 'sup_name' },
                            { key: 'item_name', libraryKey: 'items', valueKey: 'id', labelKey: 'item_name' },
                            { key: 'warehouse', libraryKey: 'ware_houses', valueKey: 'id', labelKey: 'name' },
                            { key: 'bin', libraryKey: 'bins', valueKey: 'id', labelKey: 'name' },
                        ];

                        columnMappings.forEach(mapping => {
                            const column = this.columns.find(column => column.key === mapping.key);
                            if (column && this.library[mapping.libraryKey]) {
                                if(mapping.key == 'b_name')
                                {
                                    column.options = Object.values(this.library[mapping.libraryKey]).map((item,key) => ({
                                        value: key,
                                        label: item,
                                    }));
                                }else{
                                    column.options = Object.values(this.library[mapping.libraryKey]).map(item => ({
                                        value: item[mapping.valueKey],
                                        label: item[mapping.labelKey],
                                    }));
                                }
                            }
                        });
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            getBinList() {
                this.binList = Object.values(this.library.bins).filter(bin => parseInt(bin.warehouse_id) === parseInt(this.fields.update_warehouse_id));
            },
            setWarehouse() {
                this.fields.update_warehouse_id = this.binList.find(bin => parseInt(bin.id) === parseInt(this.fields.bin_id)).warehouse_id;
            },
            async addtoFinalInventory() {
                if(this.btnDisabled) return;
                if(this.fields.update_warehouse_id === null || this.fields.update_bin_id === null){
                    $.notify("Please select warehouse and bin", "error");
                    return;
                }
                this.btnDisabled = this.btnLoader = true;
                await axios
                    .post(this.url + "/store_inventory/final_inventory/accessories", this.fields)
                    .then((response) => {
                        this.btnDisabled = this.btnLoader = false;
                        $.notify(response.data.message, response.data.status);
                        if (response.data.status === "success") {
                            this.$refs.inside.getListData();
                            this.binModal = false;
                            this.fields = {};
                            this.index = null;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
        },
    };
</script>
<style scoped>
.modal-style{
    display: block;
    padding-left: 0px;
    background: rgba(0, 0, 0, 0.5);
    overflow: scroll;
}
</style>
