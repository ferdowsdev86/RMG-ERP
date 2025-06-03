<template>
    <div>
        <transition name="slide">
            <div class="custom-offcanvas">
                <!-- Header -->
                <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="$emit('close-modal')">
                    <i class="las la-chevron-left"></i>
                    </a>
                    <h5 style="margin-top: 6px;margin-left: 12px;" class="offcanvas-title"> View Statement
                    </h5>
                    <button type="button"
                          class="btn btn-sm btn-primary hidden-print pull-right"
                          @click="printStatementReport()"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Print Report"
                          style="font-size: 14px;margin-left: 10px;margin-right: 10px;position:absolute; right:0;">
                          <i class="las la-print"></i>
                      </button>
                </div>
                <!-- Body -->
                <!-- Header -->
                <div v-if="pageLoader" class="panel">
                    <div class="panel-body">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
                <div v-else class="container1 bg-white pt-0 pr-5 pl-5" id="printStatementArea">
                   
                    <div class="container1 mt-0">
                        <div class="statement-title">Statement</div>
                        <div class="row pl-3 pr-3">
                            <table width="100%">
                                <tr>
                                    <td style="width: 40%; vertical-align: top; padding-right: 15px;">
                                        <!-- Left Side: Customer Info -->
                                        <div class="statement-box">
                                            <p><strong>{{ receivable.code }}</strong></p>
                                            <p>{{ receivable.name }}</p>
                                            <p>{{ receivable.mobile_no }}</p>
                                            <p>{{ receivable.address }}</p>
                                        </div>
                                    </td>
                                    <td style="width: 60%; vertical-align: top;">
                                        <!-- Right Side: Balance Due -->
                                        <div class="statement-box">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h2 class="mb-0">Balance Due</h2>
                                                <div class="balance-due">
                                                    {{ receivable.due_balance ?? receivable.net_amount ?? 0 }}
                                                </div>
                                            </div>
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Current</th>
                                                        <th>30-60 Days</th>
                                                        <th>61-180 Days</th>
                                                        <th>181-360 Days</th>
                                                        <th>361+ Days</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ challan_lists.aging.current_balance ?? 0 }}</td>
                                                        <td>{{ challan_lists.aging.balance_30_60 ?? 0 }}</td>
                                                        <td>{{ challan_lists.aging.balance_61_180 ?? 0 }}</td>
                                                        <td>{{ challan_lists.aging.balance_181_360 ?? 0 }}</td>
                                                        <td>{{ challan_lists.aging.balance_361 ?? 0 }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                     <table class="table table-bordered align-middle mt-3 w-100" style="width:100%; margin-top: 10px;">
                        <thead>
                            <tr style="background: #089bab; border: 1px solid #ccc; text-align: center;">
                                <th class="text-center" style="vertical-align: middle; color: #ffffff;background: #089bab; border: 1px solid #ccc;">SL</th>
                                <th class="text-center" style=" vertical-align: middle;color: #ffffff; background: #089bab; border: 1px solid #ccc;">Challan Date</th>
                                <th style=" vertical-align: middle; background: #089bab;color: #ffffff; border: 1px solid #ccc;" >Challan Code</th>
                                <th class="text-center" style="vertical-align: middle; background: #089bab; color: #ffffff;border: 1px solid #ccc;">Amount</th>
                                <th class="text-center" style=" vertical-align: middle; background: #089bab;color: #ffffff; border: 1px solid #ccc;">Vat Amount</th>
                                <th class="text-center" style=" vertical-align: middle; background: #089bab;color: #ffffff; border: 1px solid #ccc;">Dicount Amount</th>
                                <th class="text-center" style=" vertical-align: middle; background: #089bab;color: #ffffff; border: 1px solid #ccc; white-space: nowrap;">Net Amount</th>
                                <th class="text-center" style=" vertical-align: middle; background: #089bab;color: #ffffff; border: 1px solid #ccc; white-space: nowrap;">Payment Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, k) in challan_lists">
                                <td class="text-center">{{ ++k }}</td>
                                <td class="text-center">{{ item.challan_date }}</td>
                                <td class="text-center" @click="viewData(item)">{{ item.challan_code }}</td>
                                <td class="text-right">{{ item.total_amount }}</td>
                                <td class="text-right">{{ item.vat_amount }}</td>
                                <td class="text-right">
                                    {{ item.discount_amount }}
                                </td>
                                <td class="text-right">
                                   {{ item.net_amount }}
                                </td>
                                 <td class="text-center">
                                   {{ item.payment_status == 1 ? 'Paid' : 'Due' }}
                                </td>
                            </tr>
                        </tbody>
                        
                    </table>
                    
                </div>
            </div>
        </transition>
        <challanSingleView v-if="displayPOForm" :challan="challan" @close-modal="closeStyleModal"></challanSingleView>          
    </div>
</template>
<script>
import { http } from "@/http";
import challanSingleView from './ChallanSingleView.vue';
export default {
    name: "ReceivableView",
    components: {
        challanSingleView
    },
    data() {
        return {
            displayPOForm: false,
            base_url: window.location.origin,
            pageLoader: false,
            challan_lists:[],
            challan: {},

        };
    },
    props:['receivable','is_approval'],
    created() {
        this.previewPoData();
    },
    computed: {},
    methods: {
        closeStyleModal() {
            this.displayPOForm = false;
        },
        viewData(row) {
            this.displayPOForm = true;
            this.challan = row;
        },

        previewPoData() {
            this.pageLoader = true;
            console.log(this.receivable);
            axios.get(this.base_url+'/mcontrading/customers-receive-invoice-list/'+this.receivable.id)
                .then(res => {
                    if(res.data.type == 'success'){
                        this.challan_lists = res.data.values;
                        this.pageLoader = false;
                    }else{
                        $.notify(res.data.message, res.data.type);
                    } 
                })
                .catch(err => {
                    console.log(err);
                });
        },

        printStatementReport(){
            var base_url = window.location.origin;
            var print = new SimplePrint({
              styles: [
                  base_url + "/assets/css/print/production/bundle_slip2.css",
              ],
            });
            print.render(document.getElementById("printStatementArea"));
        },
    }
};
</script>
<style scoped>
 .statement-box {
    border: 1px solid #ccc;
    padding: 10px;
    min-height: 156px;
    /* min-height: 180px; */
}
.statement-box p {
    text-transform: capitalize;
}
.balance-due {
    font-size: 28px;
    font-weight: bold;
    color: green;
}
.statement-title {
    font-weight: 600;
    font-size: 20px;
    /* text-align: center; */
    /* margin-bottom: 15px; */
}
.table th, .table td {
    text-align: center;
}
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
@media print {
    .statement-box {
        border: 1px solid #000;
    }
    table {
        border-collapse: collapse;
    }
    .table th, .table td {
        padding: 5px;
        border: 1px solid #000;
    }
    
}

</style>
