<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
               <div class="panel-body">
                   <app-datatable-2 :options="options" />
               </div>
            </div>
        </div>
        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display:none;"></slip_print>
    </div>
</template>
<script>
import slip_print from "./SlipPrint.vue";
export default {
    name: "GateInList",
    components: {
        slip_print,
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            printDialog: false,
            selectedItem: null,
            errors: {},
            slip_data: {},
            uomOptions: [],
            shipModeOptions: [],
            statusOptions: [],
            options: {
                loader: false,
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable:false,
                        searchable: null,
                    },
                    {
                        title: 'ILC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            type: 'text',
                            key: 'lc_number',
                            value: null
                        }
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        /*key: 'imp_code',*/
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            title: 'Invoice No',
                            type: 'text',
                            key: 'inv_no',
                            value: null
                        }
                    },
                    {
                        title: 'Gate In No',
                        type: 'text',
                        key: 'gate_in_code',
                        isVisible: true,
                        orderable:false,
                        searchable: {
                            title: 'Gate In No',
                            type: 'text',
                            key: 'gate_in_code',
                            value: null
                        }
                    },
                    {
                        title: 'Challan No',
                        type: 'text',
                        key: 'challan_no',
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            title: 'Challan No',
                            type: 'text',
                            key: 'challan_no',
                            value: null
                        }
                    },
                    {
                        title: 'PKG Qty',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        orderable:false,
                        searchable: null
                    },
                    {
                        title: 'PKG Uom',
                        type: 'text',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable:false,
                        searchable: {
                            title: 'PKG Uom',
                            // type: 'option',
                            type: 'text',
                            key: 'pkg_uom',
                            // options: [
                            //     { label: 'Roll', value: 'roll' },
                            //     { label: 'Ctn', value: 'ctn' },
                            //     { label: 'KG', value: 'kg' },
                            //     { label: 'Pkg', value: 'pkg' },
                            //     { label: 'Doz', value: 'doz' },
                            //     { label: 'Yard', value: 'yd.' }
                            // ],
                            value: null
                        }
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'pkg_value',
                        isVisible: true,
                        orderable:true,
                        searchable: null,
                    },
                    {
                        title: 'Ship Mode',
                        type: 'text',
                        key: 'shipping_mode_name',
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            title: 'Ship Mode',
                            // type: 'option',
                            type: 'text',
                            key: 'shipping_mode_name',
                            // options: [
                            //     { label: 'Sea/Ship', value: 'Sea/Ship' },
                            //     { label: 'Air', value: 'Air' },
                            //     { label: 'EPZ', value: 'EPZ' },
                            //     { label: 'Land/Road', value: 'Land/Road' }
                            // ],
                            value: null
                        }
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            title: 'BL No',
                            type: 'text',
                            key: 'transp_doc_no1',
                            value: null
                        },
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            title: 'BL Date',
                            type: 'datepicker',
                            key: 'transp_doc_date',
                            value: null
                        }
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable:true,
                        searchable: {
                            title: 'Supplier',
                            type: 'text',
                            key: 'sup_name',
                            value: null
                        }
                    },
                    {
                        title: 'Status',
                        type: 'component',
                        key: 'inspection_result',
                        isVisible: true,
                        orderable:true,
                        componentName: 'challan-receive-status',
                        searchable: null,
                        // searchable: {
                        //     title: 'Status',
                        //     // type: 'option',
                        //     type: 'text',
                        //     key: 'inspection_result',
                        //     // options: [
                        //     //     { label: 'Pass', value: '1' }
                        //     // ],
                        //     value: null
                        // }
                    },
                    {
                        title: 'Receipt',
                        type: 'component',
                        key: 'receipt',
                        isVisible: true,
                        rowValues: true,
                        componentName: 'challan-receive-print-slip',
                        searchable: null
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
                    csv: '/store_inventory/challan_received/export-CSV',
                    excel: '/store_inventory/challan_received/export-Excel',
                    pdf: '/store_inventory/challan_received/export-PDF',
                    print: '/store_inventory/challan_received/export-Print',
                },
                filter:{
                    name: ''
                },
            },
        };
    },
    props: [],
    watch: {

    },
    created() {
        this.uomOptions = ['roll', 'ctn', 'kg', 'Pkg', 'doz', 'yd.'];
        this.shipModeOptions = ['Sea/Ship', 'Air', 'EPZ', 'Land/Road'];
        this.statusOptions  = ['pass'];
        this.getListData()
    },
    methods: {
        reset() {
            this.options.columns = this.options.columns.map(col => {
                if (col.searchable && col.searchable.value && col.searchable.value.length > 0) {
                    col.searchable.value = null;
                }

                return col;
            });

            this.getListData();
        },
        refresh() {
            this.getListData();
        },
        async exportAction(type, url) {
            let searchables = new Object();
            this.options.columns.filter(col => {
                return col.searchable
            }).map(col => {
                searchables[col.searchable.key] = col.searchable.value
            });

            // console.log(this.options.columns);
            let columns = this.options.columns.filter(col => col.key && col.key != 'receipt' ? true : false).map(col => {
                return { 'key': col.key, 'isVisible': col.isVisible, 'title': col.title, 'type': col.type };
            });
            let _columns = { 'columns' : columns };
            
            window.open(`${this.url}/store_inventory/challan_received/list?${$.param(this.options.request)}&${$.param(this.options.filter)}&${$.param(searchables)}&${$.param({ action: type })}&${$.param(_columns)}`, '_blank');
            // await axios.get(url ?? this.url + "/store_inventory/challan_received/list", {params: Object.assign(this.options.request, this.options.filter, searchables, { action: type }, _columns)})
            //     .then(res => {
            //         window.open(res.request.responseURL, 'blank');
            //     })
            //     .catch(err => {
            //         console.log(err)
            //     })
        },
        printSlip(item){
            this.printDialog=false;
            setTimeout(() => {
                this.slip_data.challan_no=item.challan_no;
                this.slip_data.gate_in_code=item.gate_in_code;
                this.printDialog=true;
            }, 10)
        },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            
            let searchables = new Object();
            this.options.columns.filter(col => {
                return col.searchable
            }).map(col => {
                searchables[col.searchable.key] = col.searchable.value
            });

            // console.log(searchables)
            // console.log(searchables);
            // searchables = JSON.stringify(searchables);
            
            await axios.get(url ?? this.url + "/store_inventory/challan_received/list", {params: Object.assign(this.options.request, this.options.filter, searchables)})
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
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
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
</style>
