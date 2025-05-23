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
           <!-- Show style Modal -->
          <!-- Slide-in Modal -->
            <transition name="slide">
                <div v-if="displayPOForm" class="custom-offcanvas">
                    <!-- Header -->
                    <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                        <button type="button" class="btn btn-primary btn-sm ml-2 text-white" @click="closeStyleModal" aria-label="Close"> <i class="las la-chevron-circle-right" style=" font-size: 20px;margin-top: 3px; margin-right: 10px;"></i> </button>

                    <h5 style="    margin-top: 6px;margin-left: 12px;" class="offcanvas-title">PO View</h5>
                    </div>
                    <!-- Body -->
                    <div class="offcanvas-body p-3">
                          <div class="container bg-white p-4 rounded shadow-sm">
                            <div class="purchase-header d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">Purchase Order</h3>
                            <img src="logo.png" alt="Logo" class="logo">
                            </div>

                            <div class="row mb-3">
                            <div class="col-md-12">
                                <table> 
                                    <tr> 
                                        <td><strong>Supplier:</strong> </td>
                                         <td><strong>Supplier:</strong> </td>
                                    </tr>
                                     <tr> 
                                        <td><strong>Supplier:</strong> </td>
                                         <td><strong>Supplier:</strong> </td>
                                    </tr>
                                </table>
                                <!-- <p><strong>Vendor Name:</strong> Root Multitrade (240018)</p>
                                <p><strong>Address:</strong> House 115, Road-7, Sector-4, Uttara, Dhaka-1230. 7, Dhaka-1216</p>
                                <p><strong>Attention:</strong> Yasin Ali, Proprietor</p>
                                <p><strong>Mobile:</strong> 01929463015</p>
                                <p><strong>Email:</strong> rootmultitrade@gmail.com</p> -->
                            </div>
                            <!-- <div class="col-md-6">
                                <p><strong>PO Ref. No:</strong> PO-25-CEW-1-9881</p>
                                <p><strong>PO Date:</strong> 21st May 2025</p>
                                <p><strong>Quotation Ref.:</strong> QG-25-CEW1-10978</p>
                                <p><strong>Requisition Ref.:</strong> RQ-25-CEW-1-18752</p>
                                <p><strong>Delivery Location:</strong> Cutting Edge Industries Ltd., Gazipur</p>
                                <p><strong>Delivery Contact:</strong> Monowarul Islam, 01737233529</p>
                                <p><strong>Email:</strong> store.wash@cuttingedgebd.com</p>
                            </div> -->
                            </div>

                            <!-- <div class="mb-4">
                            <p><strong>Payment Mode:</strong> Full Credit (100% Account Payee-cheque in 45 days)</p>
                            <p><strong>Delivery Date:</strong> 22nd May 2025</p>
                            <p><strong>Currency:</strong> Taka (BDT)</p>
                            </div> -->

                            <!-- <div class="section-title">Order Details</div> -->
                            <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                <th>SL</th>
                                <th>Description</th>
                                <th>Unit</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>1</td>
                                <td>Acetic Acid (Green Acid)</td>
                                <td>KG</td>
                                <td>1,750.00</td>
                                <td>105</td>
                                <td>183,750.00</td>
                                </tr>
                                <tr>
                                <td>2</td>
                                <td>POLYELECTROLYTE (Type: CATIONIC, Packaging: BAG, Size: 25, Material: Solid)</td>
                                <td>KG</td>
                                <td>100.00</td>
                                <td>350</td>
                                <td>35,000.00</td>
                                </tr>
                                <tr>
                                <td>3</td>
                                <td>POLY ALUMINIUM CHLORIDE (PAC)</td>
                                <td>KG</td>
                                <td>3,000.00</td>
                                <td>69</td>
                                <td>207,000.00</td>
                                </tr>
                                <tr>
                                <td colspan="5" class="text-end">Total Amount</td>
                                <td>425,750.00</td>
                                </tr>
                            </tbody>
                            </table>

                            <p><strong>In Word:</strong> Four Lac Twenty Five Thousand Seven Hundred Fifty Taka only</p>

                            <div class="section-title">Terms & Conditions</div>
                            <ol class="terms">
                            <li>Product Terms: The supply must be made as per approved specification.</li>
                            <li>Quality Terms: If any quality issue arises, the supplier must replace it at their own cost.</li>
                            <li>Special Terms: Purchaser reserves the right to cancel any order if the terms are violated or conditions demand.</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="offcanvas-footer p-3 border-top"
                        style="position: fixed; bottom: 0px; background: #fff; width: 100%; padding: 6px 16px !important;">
                    <button type="button" class="btn btn-secondary" @click="closeStyleModal" style="width: 12%;">Close</button>
                    <button type="button" class="btn btn-primary" style="width: 12%;">Save</button>
                    </div>
                    
                </div>
            </transition>
            
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
import { http } from "@/http";
export default {
    name: "ChallanList",
    components: {
        DataTable
    },
    data() {
        return {
            dialog: false,
            loading: false,
            displayPOForm: false,
            loading: false,
            result_data_all: [],
            dataUrl: "/mcontrading/po-sales/challan-list",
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
    computed: { },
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
            // this.key = key;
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
