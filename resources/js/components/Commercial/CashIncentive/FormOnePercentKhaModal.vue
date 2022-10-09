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
                                        <td width="70%">(অনুচ্ছেদ ০৩ (খ) এফই সার্কুলার নং ০১/২০২০ দ্রষ্টব্য)</td>
                                        <td width="30%" style="text-align:right;">ফরম ”ক”</td> 
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:center;">
                                            <b style="text-decoration:underline;font-size:14px;">বস্ত্রখাতে রপ্তানিতে বিশেষ নগদ সহায়তার আবেদন পত্র।</b>
                                        </td>
                                    </tr>
                                    <tr><td colspan="2" style="height:20px;"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody> 
                                    <tr>
                                        <td>(ক) আবেদনকারী প্রতিষ্ঠানের নাম ঃ <b style="text-transform:uppercase;">{{ item.unit_name }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="padding-left:55px;text-transform:uppercase;">ঠিকানা ঃ <span v-html="item.unit_address"></span></td>
                                    </tr>
                                    <tr>
                                        <td style="padding-left:55px;text-transform:uppercase;">রপ্তানি নিবন্ধন সনদ পত্র নং  ঃ 260326210105919</td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">(খ) রপ্তনী ঋনপত্র/চুক্তিপত্র নম্বর,তারিখ ও মূল্য ঃ {{ item.sales_contracts }} 1% SPECIAL CASH SUBSIDY ({{ item.code }}, PART-01)</td>
                                    </tr>
                                    <tr><td style="height:20px;">(পাঠযোগ্য সত্যায়িত কপি দাখিল করতে হবে)</td></tr>
                                    <tr>
                                        <td style="text-transform:uppercase;">(গ) রপ্তানিকৃত পণ্য ঊৎপাদনে ব্যবহিৃত পণ্যের স্থানীয় সংগ্রহসূত্র, পরিমাণ ও মূল্য <br> ঃ</td> 
                                    </tr> 
                                   <tr><td style="height:20px;"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <thead>
                                    <tr>
                                        <td width="40%" colspan="2" style="text-align:center;verticle-align:top;">সররাহকারীর নাম ও ঠিকানা</td>
                                        <td width="20%" style="text-align:center;verticle-align:top;">পরিমান</td>
                                        <td width="15%" style="text-align:center;verticle-align:top;">মূল্য</td>
                                        <td width="25%" style="text-align:center;verticle-align:top;">পরিশোধ পদ্ধতি</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;" colspan="2">১</td> 
                                        <td style="text-align:center;">২</td>
                                        <td style="text-align:center;">৩</td>
                                        <td style="text-align:center;">৪</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                   <template v-for="(btb_group,group_name) in item.btb_group">
                                        <template v-if="group_name === 'Local'">
                                            <template v-for="(btb,i) in btb_group">
                                                <tr :key="group_name+i+'_'+1">
                                                    <td style="border-right:0;">{{ i+1 }}</td>
                                                    <td style="border-left:0;border-right:0;text-transform:uppercase;">{{ btb.supplier_name }}, {{ btb.supplier_address }}</td>
                                                    <td style="border-left:0;border-right:0;text-transform:uppercase;">{{ btb.items }}</td>
                                                    <td style="text-align:center;border-left:0;"> {{ item.lc_currency === 'BDT' ? '৳' : '$' }} {{ btb.lc_value }}</td>
                                                    <td style="text-align:center;border-left:0;border-right:0;">{{ btb.lc_number }} <br> <span style="text-transform:uppercase;">{{ btb.lc_date }}</span></td>
                                                    
                                                </tr>
                                            </template>
                                            
                                        </template>
                                   </template>
                                   <tr>
                                        <td colspan="5" style="border-left:0;border-right:0;border-bottom:0;padding-top:15px;">
                                            (৩ নং কলামে ঊলেখিত
                                            ঋনপত্রগুলির পাঠযোগ্য সত্যায়িত কপি দাখিল করিতে হইবে। রপ্তনি পন্যের বর্ননা, পরিমান, মূল্য এবং সংগ্রহসূত্রের বিষয়ে
                                            বিজিএমইএ/বিকেএমইএ/বিটিএমএ প্রদত্ত সনদপত্র দাখিল করিতে হইবে।)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align:right;border:0;">ফরম ”ক”</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="border:0;">(২) আমদানী কৃত আনুসংগিক ঊপকরণাদিঃ</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <thead>
                                    <tr>
                                        <td width="40%" colspan="2" style="text-align:center;verticle-align:top;">সররাহকারীর নাম ও ঠিকানা</td>
                                        <td width="20%" style="text-align:center;verticle-align:top;">পন্যের নাম ও পরিমান</td>
                                        <td width="25%" style="text-align:center;verticle-align:top;">অভ্যন্তরীণ ব্যাক টু ব্যাক ঋনপত্র / <br>ডকুমেন্টারী কালেকশন নম্বর, তারিখ</td>
                                        <td width="15%" style="text-align:center;verticle-align:top;">মূল্য</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;" colspan="2">১</td> 
                                        <td style="text-align:center;">২</td>
                                        <td style="text-align:center;">৩</td>
                                        <td style="text-align:center;">৪</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                   <template v-for="(btb_group,group_name) in item.btb_group">
                                        <template v-if="group_name === 'Foreign'">
                                            <template v-for="(btb,i) in btb_group">
                                                <tr :key="group_name+i+'_'+1">
                                                    <td style="border-right:0;">{{ i+1 }}</td>
                                                    <td style="border-left:0;border-right:0;text-transform:uppercase;">{{ btb.supplier_name }}, {{ btb.supplier_address }}</td>
                                                    <td style="border-left:0;border-right:0;text-transform:uppercase;">{{ btb.items }}</td>
                                                    <td style="text-align:center;border-left:0;border-right:0;">{{ btb.lc_number }} <br> <span style="text-transform:uppercase;">{{ btb.lc_date }}</span></td>
                                                    <td style="text-align:center;border-left:0;"> {{ item.lc_currency === 'BDT' ? '৳' : '$' }} {{ btb.lc_value }}</td>
                                                </tr>
                                            </template>
                                            
                                        </template>
                                   </template>
                                   <tr>
                                        <td colspan="5" style="border-left:0;border-right:0;border-bottom:0;padding-top:10px;">
                                            (৩ নং কলামে ঊলেখিত ঋনপত্রগুলির পাঠযোগ্য সত্যায়িত কপি দাখিল করিতে হইবে। )
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="border:0;padding-top:15px;">(ঘ) রপ্তানি চালানের বিবরনঃ</td>
                                    </tr>
                                </tbody>
                            </table>
                            
                            <table class="table table-bordered custom-table" width="100%">
                                <thead>
                                    <tr>
                                        <td width="25%" colspan="2" style="text-align:center;verticle-align:top;">পন্যের বর্ননা</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">পরিমান</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">আমদানিকারক দেশের নাম</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">ইনভয়েস মূল্য<br>(বৈদেশিক মুদ্রায়)</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">জাহাজীকরনের<br>তারিখ</td>
                                        <td width="15%" style="text-align:center;verticle-align:top;">ইএক্সপি নম্বর</td>
                                        <td width="20%" style="text-align:center;verticle-align:top;" colspan="2">বৈদেশিক মুদ্রায় প্রত্যাবাসিত রপ্তানি<br>মূল্য ও প্রত্যাবাসনের তারিখ</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;" colspan="2">১</td> 
                                        <td style="text-align:center;">২</td>
                                        <td style="text-align:center;">৩</td>
                                        <td style="text-align:center;">৪</td>
                                        <td style="text-align:center;">৫</td>
                                        <td style="text-align:center;">৬</td>
                                        <td style="text-align:center;" colspan="2">৭</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr  v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="text-align:center;border-right:">{{ i+1 }}</td>
                                        <td style="text-transform:uppercase;border-left:0;border-right:">{{ invoice.fabric_description }}</td>
                                        <td style="text-align:right;border-left:0;border-right:">{{ invoice.total_invoice_qty }}</td>
                                        <td style="text-align:center;text-transform:uppercase;border-left:0;border-right:">{{ invoice.cnt_name }}</td>
                                        <td style="text-align:right;border-left:0;border-right:">${{ parseFloat(invoice.total_invoice_value).toFixed(2) }}</td>
                                        <td style="text-align:center;text-transform:uppercase;border-left:0;border-right:">{{ invoice.vessel_sail }}</td>
                                        <td style="text-align:center;border-left:0;border-right:">{{ invoice.exp_no }}</td>
                                        <td style="text-align:center;border-left:0;border-right:">${{ parseFloat(invoice.rim_value).toFixed(2) }}</td>
                                        <td style="text-align:center;text-transform:uppercase;border-left:0;">{{ invoice.bank_sub_date }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:right;border:0;">Total</td>
                                        <td style="text-align:right;border:0;">{{ item.invoice_qty }} PCS</td>
                                        <td style="border:0;"></td>
                                        <td style="text-align:right;border:0;">${{ item.total_invoice_value }}</td>
                                        <td style="border:0;"></td>
                                        <td style="border:0;"></td>
                                        <td style="text-align:center;border:0;">${{ item.total_rim_value }}</td>
                                        <td style="border:0;"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" style="padding-top:10px;border:0;">(রপ্তানি ইনভয়েস, প্যাকিং লিষ্ট এবং বিল অব লেডিং/এয়ারওয়ে বিল ইত্যাদির সত্যায়িত পাঠযোগ্য কপি এবং মূল রপ্তানিমূল্য প্রত্যাবাসন সনদপত্র (পিআরসি) দাখিল করিতে হইবে।)</td>
                                    </tr>
                                    <tr>
                                         <td colspan="9" style="padding-bottom:15px;border:0;">(ঙ) বাজার স¤প্রসারণ সহায়তার আবেদনকৃত অংকঃ</td>
                                    </tr>
                                </tbody>
                            </table>
                             <table class="table table-bordered custom-table" width="100%">
                                <thead>
                                    <tr>
                                        <td width="25%" colspan="2" style="text-align:center;verticle-align:top;">প্রত্যাবাসিত রপ্তানিমূল্য</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">প্রযোজ্য ক্ষেত্রে জাহাজ ভাড়ার পরিমাণ</td> 
                                        <td width="10%" style="text-align:center;verticle-align:top;">বৈদেশিক মুদ্রায় বিদেশে পরিশোধ্য কমিশন, ইনসুরেন্স ইত্যাদি<br>(যদি থাকে)</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">নীট এফওবি রপ্তানি মূল্য<br>(১)-(২+৩)</td>
                                        <td width="10%" style="text-align:center;verticle-align:top;">প্রাপ্য সহয়তা</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;" colspan="2">১</td> 
                                        <td style="text-align:center;">২</td>
                                        <td style="text-align:center;">৩</td>
                                        <td style="text-align:center;">৪</td>
                                        <td style="text-align:center;">৫</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr  v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="text-align:center;border-right:">{{ i+1 }}</td>
                                        <td style="text-align:right;border-left:0;border-right:">${{ parseFloat(invoice.rim_value).toFixed(2) }}</td>
                                        <td style="text-align:right;text-transform:uppercase;border-left:0;border-right:">0</td>
                                        <td style="text-align:right;border-left:0;border-right:">0</td>
                                        <td style="text-align:right;border-left:0;border-right:">${{ parseFloat(invoice.rim_value).toFixed(2) }}</td>
                                        <td style="text-align:right;text-transform:uppercase;border-left:0;">{{ (invoice.rim_value * 0.04) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;"><b>Total</b></td>
                                        <td style="text-align:right;"><b>${{ item.rim_value_total }}</b></td>
                                        <td style="text-align:right;"><b>$0.00</b></td>
                                        <td style="text-align:right;"><b>$0.00</b></td>
                                        <td style="text-align:right;"><b>${{ item.rim_value_total }}</b></td>
                                        <td style="text-align:right;"><b>${{ item.incentive_value_total }}</b></td>
                                    </tr>
                                    <tr><td colspan="6" style="border:0;">*২ নং অনুছেদ উল্লেখিত হার।</td></tr>
                                    <tr><td colspan="6" style="border:0;">(প্রযোজ্য ক্ষেত্রে জাহাজ ভাড়ার উল্লেখিত সম্বলিত ফ্রেইট সার্টিফিকেটের সত্যায়িত কপি দাখিল করিতে হইবে।)</td></tr>
                                    <tr>
                                        <td colspan="6" style="border:0;">
                                            এই মর্মে অঙ্গিকার করা যাইতেছে যে, আমাদেও নিজস্ব কারখানায় প্রক্রিয়াজাত/উৎপাদিত পণ্য রপ্তানির বিপরীতে বাজার স¤প্রসারণ সহায়তার জন্য আবেদন করা হইল। এই
                                            আবেদনপত্রে প্রদত্ত তথ্যাদি/ঘোষণা সম্পূর্ণ সঠিক। যদি পরবর্তীতে ইহাতে কোন ভুল/অসত্য/প্রতারণা/জালিয়াতি প্রমাণিত হয় তবে গ"হীত সহায়তার সমুদয় অর্থ বা উহার
                                            অংশবিশেষ আমার/আমাদের নিকট হইতে আমাদের ব্যাংক হিসাব আদায় করিয়া লওয়া যাইবে।
                                        </td>
                                    </tr>
                                     <tr>
                                        <td style="height: 150px;border:0;
                                            vertical-align: top;
                                            padding-top: 100px;" colspan="3"> তারিখঃ</td>
                                        <td style="text-align:right;vertical-align: top;border:0;height: 150px;padding-top: 100px;" colspan="3">
                                            <div style="width: 270px;
                                                text-align: center;
                                                float: right;
                                                border-top: 1px dashed black;">
                                            আবেদনকারী প্রতিষ্ঠানের স্বত্তাধিকারী/<br>ক্ষমতাপ্রপ্ত কর্মকর্তার স্বাক্ষর ও পদবী।    
                                            </div>
                                        </td>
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
    name:"FormOnePercentKhaModal",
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
