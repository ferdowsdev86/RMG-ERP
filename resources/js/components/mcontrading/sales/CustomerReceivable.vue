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
        <receivableView v-if="displayPOForm" :receivable="receivable" @close-modal="closeReceivableModal"></receivableView>          
    </div>
</template>
<script>
import receivableView from './ReceivableView.vue';
import DataTable from '../../DataTable.vue';
import { http } from "@/http";
export default {
    name: "CustomerReceivable",
    components: {
        DataTable, receivableView
    },
    data() {
        return {
            dialog: false,
            loading: false,
            displayPOForm: false,
            loading: false,
            receivable: {},
            result_data_all: [],
            dataUrl: "/mcontrading/customer-receivable-list",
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
                    title: "Code",
                    type: "text",
                    key: "code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Customer Name",
                    type: "text",
                    key: "name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                
                {
                    title: "Mobile No",
                    type: "text",
                    key: "mobile_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Address",
                    type: "text",
                    key: "address",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Email",
                    type: "text",
                    key: "email",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                
                {
                    title: "Total Amount",
                    type: "text",
                    key: "net_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Payment Amount",
                    type: "text",
                    key: "payment_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Due Balance",
                    type: "text",
                    key: "due_balance",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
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
        closeReceivableModal() {
            this.displayPOForm = false;
        },
        viewData(row) {
            this.displayPOForm = true;
            this.receivable = row;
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
