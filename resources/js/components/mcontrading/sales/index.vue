<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <DataTable :dataUrl="dataUrl" :columns="columns" ref="inside" :exports="exports" />
                </div>
            </div>
        </div>
        <!-- Show style Modal -->
        <!-- Slide-in Modal -->
        <transition name="slide">
            <div v-if="displayPOForm" class="custom-offcanvas">
                <!-- Header -->
                <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                    <!-- <button type="button" class="btn btn-primary btn-sm ml-2 text-white" @click="closeStyleModal"
                        aria-label="Close"> <i class="las la-chevron-circle-right"
                            style=" font-size: 20px;margin-top: 3px; margin-right: 10px;"></i> </button> -->
                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="closeStyleModal">
                    <i class="las la-chevron-left"></i>
                    </a>
                    <h5 style="    margin-top: 6px;margin-left: 12px;" class="offcanvas-title">PO View
                    </h5>
                    <button
                          type="button"
                          class="btn btn-sm btn-primary hidden-print pull-right"
                          @click="printReport()"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Print Report"
                          style="font-size: 14px;margin-left: 10px;margin-right: 10px;position:absolute; right:0;"
                      >
                          <i class="las la-print"></i>
                      </button>
                </div>
                <!-- Body -->
                <!-- Header -->
                <div class="container bg-white pt-0" id="printArea">
                    <div class="container-fluid py-3" style="margin-bottom:10px;">
                        
                        <div class="row align-items-start">
                            <!-- Left: Logo and Purchase Order -->
                            <div class="col-sm-6 " style="width:49%; float: left;">
                                <div>
                                    <img :src="base_url+'/images/mconlogo.png'" alt="MCon Logo" style="height: 48px;" class="mb-1" />
                                    
                                </div>
                            </div>
                            <!-- Right: Company Info -->
                            <div class="col-sm-6" style="width:50%; float: left;">
                                <div class="">
                                    <!-- Vertical line using Bootstrap utility (or use a border) -->
                                    <div>
                                        <div class="fw-bold">MCon Trading Ltd.</div>
                                        <div class="small">
                                            <div><span class="text-muted">&#128222;</span> +88 096 7841 1412 (Ext. –
                                                1131)</div>
                                            <div><span class="text-primary">&#128231;</span> info@mconbd.com</div>
                                            <div><span class="text-primary">&#128279;</span> www.mconbd.com</div>
                                            <div><span class="text-primary">&#128205;</span> M-19 & M-14, Section–14,
                                                Mirpur, Dhaka–1216, Bangladesh.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4 style="marging-top:10px; text-align:center; font-weight:600">Purchase Order</h4>
                    </div>
                    
                    <div class="mx-auto">
                        <table class="table table-bordered align-middle mb-0">
                            <tbody>
                                <tr>
                                    <td colspan="2" class="w-50">
                                        <strong>Vendor Name:</strong> Maruf ENT (210002)
                                    </td>
                                    <td colspan="2" class="text-center">
                                        <div>
                                            <barcode value="PO-25-MTL-006036" tag="svg"
                                                :options="{ height: 20, width: 1, displayValue: true, }">
                                            </barcode>
                                            <!-- <div class="fw-bold text-monospace letter-spacing-2">PO-25-MTL-006036
                                            </div> -->
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <strong>Address:</strong>
                                    </td>
                                    <td colspan="2" class="text-right">
                                        <strong>PO Ref. No:</strong> PO-25-MTL-006036<br />
                                        <strong>PO Date:</strong> 11th May 2025<br />
                                        <strong>Quotation Ref. No:</strong> QG-25-MTL-007052<br />
                                        <strong>Requisition Ref. No:</strong> RQ-25-MTL-11923
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <strong>Attention:</strong>
                                    </td>
                                    <td colspan="2" class="text-right">
                                        <strong>Delivery Location:</strong> MCON TRADING LTD House-1358,<br />
                                        Road-50 (old), 9 (New), Avenue-11, Mirpur-DOHS,<br />
                                        Dhaka-1216
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <strong>Payment Mode:</strong><br />
                                        <span class="small">- Advance Payment (10% Cash Cheque in 30 days)</span>
                                    </td>
                                    <td colspan="2" class="text-right">
                                        <strong>Delivery Contact:</strong> MD. NIAMAT ULLAH KHAN<br />
                                        <strong>Mobile:</strong> 01712032435<br />
                                        <strong>Mail:</strong> niamat.khan@mbm.group
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <strong>Delivery Date:</strong> <span class="fw-bold">31st May 2025</span>
                                    </td>
                                    <td colspan="2">
                                        <strong>Currency:</strong> <span class="fw-bold">Taka (BDT)</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <table class="table table-bordered align-middle mt-3 w-100" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">SL</th>
                                <th style="width: 35%;">Description</th>
                                <th class="text-center" style="width: 10%;">Unit</th>
                                <th class="text-center" style="width: 10%;">Qty</th>
                                <th class="text-center" style="width: 20%;">Unit Price</th>
                                <th class="text-center" style="width: 20%;">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">1</td>
                                <td>New Product 1</td>
                                <td class="text-center">kg</td>
                                <td class="text-center">1.00</td>
                                <td class="text-right">100</td>
                                <td class="text-right">100.00</td>
                            </tr>
                            <tr>
                                <td class="text-center">2</td>
                                <td>pr 1</td>
                                <td class="text-center">kg</td>
                                <td class="text-center">2.00</td>
                                <td class="text-right">200</td>
                                <td class="text-right">400.00</td>
                            </tr>
                            <tr>
                                <td class="text-center">3</td>
                                <td>pr 2</td>
                                <td class="text-center">kg</td>
                                <td class="text-center">7.00</td>
                                <td class="text-right">300</td>
                                <td class="text-right">2,100.00</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="border-0"></th>
                                <th class="text-right">Total Amount</th>
                                <th class="text-right fw-bold">2,600.00</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div><strong>In word: Two Thousand Six Hundred Taka only </strong></div>
                    <div class="mt-3"><strong>Remarks:</strong> on test</div>
                    <div class="mt-4">
                        <div><strong>Terms & Conditions</strong></div>
                        <ol>
                            <li>The Supply has to be completed within 03 Days from the date of issuance of purchase
                                order.</li>
                            <li>The Supply must be done as per the direction of the consultant who has been appointed by
                                MBM authority.</li>
                            <!-- Add more terms as needed -->
                        </ol>
                    </div>
                    <div class="text-right mt-5">
                        <strong>PO Issued by MD. NIAMAT ULLAH KHAN</strong>
                    </div>
                </div>

            </div>
        </transition>
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
import { http } from "@/http";
export default {
    name: "SalesPOList",
    components: {
        DataTable
    },
    data() {
        return {
            base_url: window.location.origin,
            dialog: false,
            loading: false,
            displayPOForm: false,
            loading: false,
            result_data_all: [],
            dataUrl: "/mcontrading/po-sales/data-list",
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
                    title: "PO Code",
                    type: "text",
                    key: "po_code",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "PO Date",
                    type: "text",
                    key: "po_date",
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
                    title: "Total Amount",
                    type: "text",
                    key: "total_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Discount Amount",
                    type: "text",
                    key: "discount_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Vat Amount",
                    type: "text",
                    key: "vat_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                {
                    title: "Net Amount",
                    type: "text",
                    key: "net_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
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
    computed: {},
    methods: {
        // dataListGet(){
        //     let url = '/mcontrading/po-sales/data-list';
        //     axios.get(url)
        //     .then(res => {
        //         this.tapeColors = res.data.tape_color;
        //         this.articles = res.data.article;
        //     })
        //     .catch(err=>{
        //         console.log(err);
        //     });
        // },
        openStyleModal() {
            this.displayPOForm = true;
        },
        closeStyleModal() {
            this.displayPOForm = false;
        },
        viewData(row) {
            this.openStyleModal();
            // this.loading = true;
            // this.$router.push({ name: "SalesPOView", params: { id: row.id } });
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
