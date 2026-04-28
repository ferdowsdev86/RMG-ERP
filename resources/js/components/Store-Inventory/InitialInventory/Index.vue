<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="col-12">
                        <app-datatable :options="options" :dataUrl="dataUrl" :pagination="false" />
                        <pagination v-if="options.responseData.length > 0" v-model="options.request.page" :records="options.meta.total" :per-page="options.meta.per_page" @paginate="getListData(dataUrl)"/>
                    </div>
                </div>
            </div>
            <AccEntryModal v-if="accEntryModalShow" :gate_id="gate_id" @hideModal="accEntryModalShow = false" />
        </div>
    </div>
</template>

<script>
import AccEntryModal from "./AccEntryModal";
import Pagination from 'vue-pagination-2';

export default {
    name: "InitialInventoryList",
    components: {
        AccEntryModal,
        Pagination
    },
    data() {
        return {
            url: window.location.origin,
            attributes:[],
            pageLoader: false,
            grn_btn_disable: false,
            grn_btn_loader: false,
            grn_id:null,
            gate_id:null,
            loader: false,
            dialog: false,
            accEntryModalShow: false,
            accEntryData: {},
            accEntrySelectedItem: null,
            btnLoader:false,
            tableData: [],
            inspection_data:{},
            gate_in_data:{},
            package_data:[],
            back_to_draft:false,
            inputField: {
                gate_in_id: null,
                pi_data: [],
                file_data: [],
                selected_index: null,
                mr_cat_id: "",
                import_master_id: null,
                package: null,
                pkg_uom_id: null,
                width: null,
            },
            fields: {},
            errors: {},
            dataUrl: "/store_inventory/initial_inventory/list",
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
                        title: "Unit",
                        type: "select",
                        options: [],
                        key: "unit",
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Buyer',
                        type: 'text',
                        key: 'b_shortname',
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        isFilter: true,
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Gate In No',
                        type: 'component',
                        key: 'gate_in_code',
                        isVisible: true,
                        orderable: false,
                        isFilter: true,
                        rowValues: true,
                        componentName: 'gate-in-action'
                    },
                    {
                        title: 'Receive Date',
                        type: 'date',
                        key: 'receive_date',
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Challan No',
                        type: 'text',
                        key: 'challan_no',
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Packing Status',
                        type: 'select',
                        key: 'packing_status',
                        options: [
                            { value: 2, label: 'Complete' },
                            { value: 1, label: 'Draft' },
                            { value: 0, label: 'No' }
                        ],
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Bin Status',
                        type: 'select',
                        key: 'bin_status',
                        options: [
                            { value: 2, label: 'Yes' },
                            { value: 1, label: 'No' }
                        ],
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'PKG Qty',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        isFilter: true,
                        orderable: true
                    },
                    {
                        title: 'PKG Uom',
                        type: 'custom-html',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable: false,
                        render: row => this.attributes.uom[row.pkg_uom_id],
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'fab_value',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        isFilter: true,
                        orderable: true
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'custom-html',
                        key: 'mr_supplier_id',
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        render: row => this.attributes.supplier[row.mr_supplier_id]
                    },
                    {
                        title: "Received Qty",
                        type: "text",
                        key: "inventory_qty",
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                        // render: row => row.mr_cat_id == 1 ? this.attributes.received_by_gate_in_id[row.gate_in_id] : this.attributes.acc_received_by_gate_in_id[row.gate_in_id]
                    },
                    {
                        title: 'Transfered',
                        type: 'text',
                        key: 'transfered',
                        isFilter: false,
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'action',
                        isVisible: true,
                        componentName: 'roll-action'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    page: 1
                },
                exports: {
                    csv: window.location.origin + '/store_inventory/initial_inventory/export-csv',
                    excel: window.location.origin + '/store_inventory/initial_inventory/export-excel',
                    pdf: window.location.origin + '/store_inventory/initial_inventory/pdf',
                    print: window.location.origin + '/store_inventory/initial_inventory/print',
                },
                filter: {},
            },

            uoms: [],
        };
    },
    // props: ['data'],
    created() {
        this.loadAttributes();
        //this.tableData = this.data;
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function () {
            this.getListData()
        },
    },
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
        // this.getListData()
    },
    computed:{

    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/store_inventory/initial_inventory/initial-inventory-accessories-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.back_to_draft = response.data.values.back_to_draft;
                    console.log(this.attributes);
                    this.pageLoader = false;
                    //unit in column head drop down
                    console.log(this.attributes.units);
                    const unitColumn = this.options.columns.find(column => column.key === 'unit');
                    if(unitColumn){
                        unitColumn.options = Object.keys(this.attributes.units).map(key => ({ value: key, label: this.attributes.units[key]['hr_unit_short_name'] }));
                        console.log(unitColumn.options);
                    }
                    this.getListData();
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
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
            await axios.get(url ?? this.url + "/store_inventory/initial_inventory/list", { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = Object.values(res.data.data || {})
                    this.options.links = res.data.links || {}
                    this.options.meta = res.data.meta || {}
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        grn_modal(gate_in_id,challan_no)
        {
            if(this.grn_btn_disable) return;
            if (confirm(`Are you sure for Challan No. ${challan_no} GRN?`)) {
                this.grn_btn_disable = this.grn_btn_loader = true;
                this.grn_id = gate_in_id;
                axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/store_grn_data/" +
                    gate_in_id
                )
                .then((response) => {
                    this.grn_btn_disable = this.grn_btn_loader = false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status == "success") {
                        this.grn_id = null;
                        this.getListData();
                    }
                });
            }
        },

        color_wise_insertion(item) {
            this.gate_id = item.gate_in_id
            this.accEntryModalShow = true;
        }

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
.add-more-icon {
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}
.sticky-top1 {
    position: -webkit-sticky;
    position: sticky;
    top: 60px;
    z-index: 4;
    background: white;
}
.sticky-top2 {
    position: -webkit-sticky;
    position: sticky;
    top: 130px;
    z-index: 99;
    background: white;
}
.sticky-top3 {
    position: -webkit-sticky;
    position: sticky;
    top: 190px;
    z-index: 1;
}
.sticky-top4 {
    position: -webkit-sticky;
    position: sticky;
    top: 60px;
    z-index: 2;
}

.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.vam{
    vertical-align: middle !important;
}
</style>
