<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
            </div>
        </div>  
        <challanSingleView v-if="displayPOForm" :challan="challan" @close-modal="closeStyleModal"></challanSingleView>          
    </div>
</template>
<script>
import challanSingleView from './ChallanSingleView.vue';
import DataTable from '../../DataTable.vue';
import { http } from "@/http";
export default {
    name: "ChallanList",
    components: {
        DataTable, challanSingleView
    },
    data() {
        return {
            dialog: false,
            loading: false,
            displayPOForm: false,
            loading: false,
            challan: {},
            result_data_all: [],
            dataUrl: "/mcontrading/sales/challan-list",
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
                    title: "PO No",
                    type: "text",
                    key: "po_code",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Challan Code",
                    type: "text",
                    key: "challan_code",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                
                {
                    title: "Challan Date",
                    type: "text",
                    key: "challan_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Customer Name",
                    type: "text",
                    key: "customer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Warehouse",
                    type: "text",
                    key: "warehouse_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                
                {
                    title: "Total Qty",
                    type: "text",
                    key: "total_po_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Delivery Qty",
                    type: "text",
                    key: "total_ch_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Total Amount",
                    type: "text",
                    key: "total_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                // {
                //     title: "Discount Amount",
                //     type: "text",
                //     key: "discount_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                //  {
                //     title: "Vat Amount",
                //     type: "text",
                //     key: "vat_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                //  {
                //     title: "Net Amount",
                //     type: "text",
                //     key: "net_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                 {
                    title: "Created By",
                    type: "text",
                    key: "created_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Created At",
                    type: "text",
                    key: "created_at",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-primary btn-sm"><i class="ace-icon fa fa-eye bigger-120 text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-eye bigger-120',
                    action: row => this.viewData(row),
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            dialog: false,
            fields: {
                id: null,
                mainReference: "",
                secondReference: "",
                additionalReference: "",
                tapeColor: null,
                article: null
            },

            tapeColors: [],
            articles: [],
        };
    },
    created() {
        // this.dataListGet();
    },
    computed: { },
    methods: {
        closeStyleModal() {
            this.displayPOForm = false;
        },
        viewData(row) {
            this.displayPOForm = true;
            this.challan = row;
        },
        printReport(){
            var base_url = window.location.origin;
            var print = new SimplePrint({
              styles: [
                  base_url + "/assets/css/print/production/bundle_slip2.css",
              ],
            });
            print.render(document.getElementById("printArea"));
        },
    }
};
</script>
<style>
    .color-list .col-sm-12.col-md-12 {
        padding-top: 0px;
    }
    /* Slide from right */
.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}
.slide-enter-to, .slide-leave-from {
  transform: translateX(0);
}

/* Optional styling for offcanvas */
.custom-offcanvas {
  position: fixed;
  top: 0;
  right: 0;
  height: 100%;
  width: 70%;
  background: #fff;
  z-index: 1050;
  box-shadow: -2px 0 5px rgba(0,0,0,0.3);
  overflow-y: auto;
}


</style>
