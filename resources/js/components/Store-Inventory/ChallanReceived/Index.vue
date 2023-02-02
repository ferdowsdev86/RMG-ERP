<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
               <div class="panel-body">
                   <app-datatable :options="options" />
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
            options: {
                loader: false,
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable:false
                    },
                    {
                        title: 'ILC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'imp_code',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Gate In No',
                        type: 'text',
                        key: 'gate_in_code',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'Challan No',
                        type: 'text',
                        key: 'challan_no',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'PKG Qty',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'PKG Uom',
                        type: 'text',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'pkg_value',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'Ship Mode',
                        type: 'text',
                        key: 'shipping_mode_name',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'Status',
                        type: 'text',
                        key: 'inspection_result',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Receipt',
                        type: 'component',
                        key: 'receipt',
                        isVisible: true,
                        rowValues: true,
                        componentName: 'challan-receive-print-slip'
                    },
                    // {
                    //     title: 'Action',
                    //     type: 'action',
                    //     key: 'actions',
                    //     isVisible: true,
                    //     orderable:false,
                    //     componentName: 'action-button'
                    // }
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
                    csv: '/export-csv',
                    excel: '/export-excel',
                    pdf: '/export-pdf',
                    print: '/export-print',
                },
                filter:{
                    department_id:'',
                    designation_id:'',
                    section_id:'',
                    line_id:'',
                    name:'',
                    contact:'',
                    status: 1,
                },
            },
        };
    },
    props: [],
    watch: {

    },
    mounted() {
            this.getListData()
    },
    methods: {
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
            await axios.get(url ?? this.url + "/store_inventory/challan_received/list", {params: Object.assign(this.options.request, this.options.filter)})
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
