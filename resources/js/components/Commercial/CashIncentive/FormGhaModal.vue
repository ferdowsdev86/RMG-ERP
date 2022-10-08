<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.invoice_no}} Invoice Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>

                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div style="width:100%" id="printArea">
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="70%">সার্কুলার নং ২১/২০১০ এর ০৪(ক) অনু"েছদ দ্রষ্টব্য</td>
                                        <td width="30%" style="text-align:right;">ফরম ”ঘ”</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:center;">
                                            <b style="text-decoration:underline;font-size:14px;">বিজিএমইএ কর্ত"ক প্রদেয় সনদপত্র <br> বাজার সম্প্রসারণ সহায়তা প্রাপ্তির সনদ পত্র।</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr>
                                        <td>১। (ক) আবেদনকারী প্রতিষ্ঠানের নাম ঃ <b style="text-transform:uppercase;">{{ item.unit_name }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="padding-left:55px;text-transform:uppercase;">ঠিকানা ঃ {{ item.unit_address }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">২। রপ্তানী ঋনপত্র/চুক্তিপত্র নম্বর ঃ {{ item.sales_contracts }} 4% NEW MARKET ({{ item.code }})</td>
                                    </tr>
                                    <tr><td style="height:20px;"></td></tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">৩। বিদেশী ক্রেতার নাম ঃ {{ item.buyer_name }}</td> 
                                    </tr>
                                    <tr>
                                        <td style="padding-left:27px;text-transform:uppercase;">ঠিকানা ঃ {{ item.buyer_address }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">৪। ক্রেতার ব্যাংকের নাম ঃ {{ item.bank_name }}</td> 
                                    </tr>
                                    <tr>
                                        <td style="padding-left:27px;text-transform:uppercase;">ঠিকানা ঃ {{ item.bank_address }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%">৫। ক) ইনভয়েস নম্বর ঃ</td>
                                        <td width="70%" colspan="3"></td>
                                    </tr>
                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="text-align:right;padding-right:50px;">{{ i+1 }}</td>
                                        <td>{{ invoice.invoice_no }}</td>
                                        <td>তারিখঃ</td>
                                        <td style="text-transform:uppercase;">{{ invoice.invoice_date }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"><b>খ) ইনভয়েসে ঊলেখিত পন্যের পরিমান ঃ </b>{{ item.invoice_qty }} Pcs <b>মূল্য ঃ </b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%" colspan="2">৮। জাহাজীকরনের তারিখ ঃ</td> 
                                        <td width="70%" colspan="3">গন্তব্য বন্দর ঃ</td>
                                    </tr>

                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td>{{ i+1 }}</td>
                                        <td style="text-transform:uppercase;">{{ invoice.vessel_sail }}</td>
                                        <td style="text-transform:uppercase;">{{ invoice.cnt_name }}</td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%" colspan="2" style="font-weight:bold;">৯। ইএক্সপি নম্বরঃ</td> 
                                        <td width="30%" style="text-align:center;font-weight:bold;">তারিখঃ</td> 
                                        <td width="70%" colspan="2" style="font-weight:bold;">মূল্যঃ {{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</td>
                                    </tr>

                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td>{{ i+1 }}.</td>
                                        <td style="text-transform:uppercase;">{{ invoice.exp_no }}</td>
                                        <td style="text-transform:uppercase;">{{ invoice.exp_date }}</td>
                                        <td style="text-align:right;" width="15%">{{ item.currency_symbol }}{{ invoice.total_invoice_value }}</td>
                                        <td></td>
                                    </tr>
                                    
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </div>
</template>

<script>
export default {
    name:"FormGhaModal",
    props:['item'],
    data(){
        return {
            
        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },


    },


}
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
table {
    margin:0 !important;
    color: black !important;
}
.table-bordered{
    border: 0px !important;
}
.table-bordered th, .table-bordered td{
    border: 1px solid black;
}
</style>
