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
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="70%">সার্কুলার নং ২১/২০১০ এর ০৪(ক) অনুচ্ছেদ দ্রষ্টব্য</td>
                                        <td width="30%" style="text-align:right;">ফরম ”ঘ”</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:center;">
                                            <b style="text-decoration:underline;font-size:14px;">বিজিএমইএ কর্তৃক প্রদেয় সনদপত্র <br> বাজার সম্প্রসারণ সহায়তা প্রাপ্তির সনদ পত্র।</b>
                                        </td>
                                    </tr>
                                    <tr><td colspan="2" style="height:20px;"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td>১। (ক) আবেদনকারী প্রতিষ্ঠানের নাম ঃ <b style="text-transform:uppercase;">{{ item.unit_name }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="padding-left:55px;text-transform:uppercase;">ঠিকানা ঃ <span v-html="item.unit_address"></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">২। রপ্তানী ঋনপত্র/চুক্তিপত্র নম্বর ঃ {{ item.sales_contracts }} 4% NEW MARKET ({{ item.code }})</td>
                                    </tr>
                                    <tr><td style="height:20px;"></td></tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">৩। বিদেশী ক্রেতার নাম ঃ {{ item.buyer_name }}</td> 
                                    </tr>
                                    <tr>
                                        <td style="padding-left:27px;text-transform:uppercase;">ঠিকানা ঃ <span v-html="item.buyer_address"></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">৪। ক্রেতার ব্যাংকের নাম ঃ {{ item.bank_name }}</td> 
                                    </tr>
                                    <tr>
                                        <td style="padding-left:27px;text-transform:uppercase;">ঠিকানা ঃ <span v-html="item.bank_address"></span></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%">৫। ক) ইনভয়েস নম্বর ঃ</td>
                                        <td width="70%" colspan="3"></td>
                                    </tr>
                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="text-align:center;">{{ i+1 }}</td>
                                        <td>{{ invoice.invoice_no }}</td>
                                        <td>তারিখঃ</td>
                                        <td style="text-transform:uppercase;">{{ invoice.invoice_date }}</td>
                                    </tr>
                                    <tr><td colspan="4" style="height:20px;"></td></tr>
                                    <tr>
                                        <td colspan="4"><b>খ) ইনভয়েসে ঊলেখিত পন্যের পরিমান ঃ </b>{{ item.invoice_qty }} Pcs &nbsp;&nbsp;&nbsp; <b>মূল্য ঃ </b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="40%" style="font-weight:bold;verticle-align:top;">৬। ক) রপ্তানী পন্যে ব্যবহৃত স্থানীয় এবং <br> <span style="margin-left:30px;">দেশীয় ও আমদানী কৃত ঊপকরনাদির বর্ননাঃ</span></td> 
                                        <td width="30%" style="font-weight:bold;verticle-align:top;">পরিমান ঃ</td>
                                        <td width="30%" style="font-weight:bold;verticle-align:top;"> মূল্য ঃ ${{ item.pi_value }}</td>
                                    </tr>
                                    <template v-for="(pi_group,group_name) in item.pi_group">
                                        <template v-if="group_name === 'Local'">
                                            <template v-for="(pig,i) in pi_group">
                                                <tr v-for="(pi,k) in pig.items" :key="group_name+i+k">
                                                    <td colspan="3" style="text-transform:uppercase;"><span style="margin-left:25px;">{{ k+1 }}</span> <span style="margin-left:10px;">{{ pi }}</span></td>
                                                </tr>
                                            </template>
                                            <tr :key="group_name+i+'_'+1"><td colspan="3" style="height:20px;"></td></tr>
                                        </template>
                                        <template v-if="group_name === 'Foreign'">
                                            <template v-for="(pig,i) in pi_group">
                                                <tr v-for="(pi,k) in pig.items" :key="group_name+i+k">
                                                    <td colspan="3" style="text-transform:uppercase;"><span style="margin-left:25px;">{{ k+1 }}</span> <span style="margin-left:10px;">{{ pi }}</span></td>
                                                </tr>
                                            </template>
                                        </template>
                                        
                                    </template>
                                    <tr>
                                        <td colspan="3" style="font-weight:bold;">খ) সংগ্রহসূত্র (সরবারাহকারীর নাম ঠিকানা ঃ</td> 
                                    </tr>
                                    <template v-for="(pi_group,group_name) in item.pi_group">
                                        <template v-if="group_name === 'Local'">
                                            <tr v-for="(pi,i) in pi_group" :key="group_name+i">
                                                <td colspan="3"><span style="margin-left:25px;">{{ i+1 }}</span> <span style="margin-left:10px;">{{ pi.supplier_name }}, </span><span v-html="pi.supplier_address"></span></td>
                                            </tr>
                                        </template>
                                        <template v-if="group_name === 'Foreign'">
                                            <tr v-for="(pi,i) in pi_group" :key="group_name+i">
                                                <td colspan="3"><span style="margin-left:25px;">{{ item.total_local_lc+1 }}</span> <span style="margin-left:10px;">{{ pi.supplier_name }}, </span><span v-html="pi.supplier_address"></span></td>
                                            </tr>
                                        </template>
                                        
                                    </template>
                                    <tr><td colspan="3" style="height:20px;"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td>
                                            <b>৭। ক) রপ্তানি পণ্যের বিবরন ঃ</b> {{ item.fabric_description }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>খ) প্রকৃত রপ্তানীকৃত পন্যের পরিমান ঃ {{ item.invoice_qty }} Pcs &nbsp;&nbsp;&nbsp;<b>মূল্য ঃ </b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr><td style="height:20px;"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%" colspan="2" style="font-weight:bold;">৮। জাহাজীকরনের তারিখ ঃ</td> 
                                        <td width="70%" colspan="3" style="font-weight:bold;">গন্তব্য বন্দর ঃ</td>
                                    </tr>

                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="padding-left:20px;">{{ i+1 }}</td>
                                        <td style="text-transform:uppercase;">{{ invoice.vessel_sail }}</td>
                                        <td style="text-transform:uppercase;">{{ invoice.cnt_name }}</td>
                                    </tr>
                                    <tr><td style="height:20px;"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%" colspan="2" style="font-weight:bold;">৯। ইএক্সপি নম্বরঃ</td> 
                                        <td width="30%" style="text-align:center;font-weight:bold;">তারিখঃ</td> 
                                        <td width="70%" colspan="2" style="font-weight:bold;">মূল্যঃ {{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</td>
                                    </tr>

                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="padding-left:20px;">{{ i+1 }}.</td>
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
                    base_url + "/assets/css/print/commercial/cash-incentive.css",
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
