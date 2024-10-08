<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg" role="document"  style="width: 100% !important;">
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-4 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.code}} Form Kaa {{ item.incentive_type }}%</h5>
                              </div>
                                <div class="col-md-6 text-right">
                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="item-check"
                                        @click="signature_page_break = !signature_page_break" />
                                        <label class="custom-control-label" for="item-check" style="padding-left: 15px;">Page Break Before Signature</label>
                                    </div>
                                </div>
                              <div class="col-md-2 text-right">
                                   <a :href="`/commercial/cash-incentive/download-excel?id=${item.id}&&type=3`" target="_blank"
                                      class="btn btn-sm btn-success hidden-print mr-3"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="font-size: 14px"
                                    >
                                        <i class="fa fa-file-excel-o"></i>
                                    </a>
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
                                          <td width="70%" v-if="parseInt(item.incentive_type) == 1">(অনুচ্ছেদ ০৩ (খ) এফই সার্কুলার নং ০১/২০২০ দ্রষ্টব্য)</td>
                                          <td width="70%" v-else-if="parseFloat(item.incentive_type) == 0.5">(এফই সার্কুলার নং ০৫/২০২৪)</td>
                                          <td width="70%" v-else>(এফই সার্কুলার নং ১২/২০২৪)</td>
                                          <td width="30%" style="text-align:right;">ফরম ”ক”</td>
                                      </tr>
                                      <tr>
                                          <td colspan="2" style="text-align:center;">
                                              <b style="text-decoration:underline;font-size:14px;">বস্ত্রখাতে রপ্তানিতে বিশেষ নগদ সহায়তার আবেদনপত্র।</b>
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
                                          <td style="padding-left:55px;text-transform:uppercase;">রপ্তানি নিবন্ধন সনদ পত্র নং  ঃ

                                            <span v-if="parseInt(item.unit_id) === 1">260326210032219</span>
                                            <span v-if="parseInt(item.unit_id) === 2">260326210105919</span>
                                            <span v-if="parseInt(item.unit_id) === 3">260326210128919</span>
                                        </td>
                                      </tr>
                                      <tr>
                                          <td style="text-transform:uppercase;">(খ) রপ্তনী ঋনপত্র/চুক্তিপত্র নম্বর,তারিখ ও মূল্য ঃ {{ item.sales_contract_text }} ({{ item.sc_code }})</td>
                                      </tr>
                                      <tr><td style="height:20px;"></td></tr>
                                      <tr>
                                          <td style="text-transform:uppercase;">(গ) রপ্তানিকৃত পণ্য ঊৎপাদনে ব্যবহৃত স্থানীয় সংগ্রহসূত্র, পরিমাণ ও মূল্য ঃ</td>
                                      </tr>
                                     <tr><td style="height:20px;"></td></tr>
                                  </tbody>
                              </table>
                              <table class="table table-bordered custom-table" width="100%">
                                  <thead>
                                      <tr>
                                          <th width="35%" style="text-align:center;verticle-align:top;" colspan="2">সররাহকারীর নাম ও ঠিকানা</th>
                                          <th width="20%" style="text-align:center;verticle-align:top;">পরিমান</th>
                                          <th width="25%" style="text-align:center;verticle-align:top;">মূল্য</th>
                                          <th width="20%" style="text-align:center;verticle-align:top;">পরিশোধিত পদ্ধতি</th>
                                      </tr>
                                      <tr>
                                          <th style="text-align:center;" colspan="2">১</th>
                                          <th style="text-align:center;">২</th>
                                          <th style="text-align:center;">৩</th>
                                          <th style="text-align:center;">৪</th>
                                      </tr>
                                  </thead>
                                  <tbody>

                                     <template v-for="(btb_group,group_name) in item.btb_group">
                                          <template v-if="group_name === 'Local'">
                                              <template v-for="(btb,i) in btb_group">
                                                  <tr :key="group_name+'_'+i+'_'+1">
                                                      <td style="border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ i+1 }}</td>
                                                      <td style="border-left:0;border-right:0;border-bottom:1px solid black;text-transform:uppercase;vertical-align: top !important;">{{ btb.supplier_name }}<br> {{ btb.supplier_address }}</td>
                                                      <td style="border-left:0;border-right:0;border-bottom:1px solid black;text-transform:uppercase;vertical-align: top !important;">{{ btb.items }}</td>
                                                      <td style="text-align:right;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;"> ${{ btb.lc_value }}</td>
                                                      <td style="text-align:center;border-left:0;border-bottom:1px solid black;vertical-align: top !important;">{{ btb.lc_number }} <br> <span style="text-transform:uppercase;">{{ btb.lc_date }}</span></td>

                                                  </tr>
                                              </template>
                                          </template>
                                     </template>
                                     <tr>
                                        <td colspan="2" style="border-left:0;border-right:0;border-bottom:0;"></td>
                                        <td style="border-left:0;border-right:0;border-bottom:0;">{{ item.local_import_qty }} Pcs</td>
                                        <td style="text-align:right;border-left:0;border-right:0;border-bottom:0;">Total Values: US ${{ item.local_import_value }}</td>
                                        <td style="border-left:0;border-right:0;border-bottom:0;"></td>
                                    </tr>

                                  </tbody>
                              </table>
                              <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td>(রপ্তানি পণ্যের বর্ণনা, মূল্য ও সংগ্রহসুত্রের বিষয়ে বিজিএমই/বিকেএমইএ এর প্রত্যয়নপত্র দাখিল করিতে হবে। পরিশোধ পদ্ধতির স্বপক্ষে প্রয়োজনীয় দলিলাদি দাখিল করতে হবে।)</td>
                                    </tr>
                                    <tr><td style="height:20px;"></td></tr>
                                    <tr><td>
                                        (ঘ) রপ্তানিকৃত পণ্য উৎপাদনে ব্যবহৃত আমদানিকৃত উপকরণাদি ঃ
                                    </td></tr>
                                </tbody>
                            </table>
                              <table class="table table-bordered custom-table" width="100%">
                                  <thead>
                                      <tr>
                                        <th width="35%" style="text-align:center;verticle-align:top;" colspan="2">সররাহকারীর নাম ও ঠিকানা</th>
                                          <th width="20%" style="text-align:center;verticle-align:top;">পরিমান</th>
                                          <th width="25%" style="text-align:center;verticle-align:top;">মূল্য</th>
                                          <th width="20%" style="text-align:center;verticle-align:top;">পরিশোধিত পদ্ধতি</th>
                                      </tr>
                                      <tr>
                                          <th style="text-align:center;" colspan="2">১</th>
                                          <th style="text-align:center;">২</th>
                                          <th style="text-align:center;">৩</th>
                                          <th style="text-align:center;">৪</th>
                                      </tr>
                                  </thead>
                                  <tbody>

                                     <template v-for="(btb_group,group_name) in item.btb_group">
                                          <template v-if="group_name === 'Foreign'">
                                              <template v-for="(btb,i) in btb_group">
                                                  <tr :key="group_name+i+'_'+1">
                                                      <td style="border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ i+1 }}</td>
                                                      <td style="border-left:0;border-right:0;border-bottom:1px solid black;text-transform:uppercase;vertical-align: top !important;">{{ btb.supplier_name }} <br> {{ btb.supplier_address }}</td>
                                                      <td style="border-left:0;border-right:0;border-bottom:1px solid black;text-transform:uppercase;vertical-align: top !important;">{{ btb.items }}</td>
                                                      <td style="text-align:center;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;"> ${{ btb.lc_value }}</td>
                                                      <td style="text-align:center;border-left:0;border-bottom:1px solid black;vertical-align: top !important;">{{ btb.lc_number }} <br> <span style="text-transform:uppercase;">{{ btb.lc_date }}</span></td>

                                                  </tr>
                                              </template>

                                          </template>
                                     </template>
                                     <tr>
                                        <td colspan="2" style="border-left:0;border-right:0;border-bottom:0;"></td>
                                        <td style="border-left:0;border-right:0;border-bottom:0;">{{ item.foreign_import_qty }} Pcs</td>
                                        <td style="text-align:right;border-left:0;border-right:0;border-bottom:0;">Total Values: US ${{ item.foreign_import_value }}</td>
                                        <td style="border-left:0;border-right:0;border-bottom:0;"></td>
                                    </tr>

                                  </tbody>
                              </table>

                              <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                          <td style="border-top:0;border-left:0;border-right:0;border-bottom:0;padding-top:10px;">
                                              (৩ নং কলামে ঊলেখিত ঋনপত্রগুলির পাঠযোগ্য সত্যায়িত কপি দাখিল করিতে হইবে। )
                                          </td>
                                      </tr>
                                      <tr>
                                          <td style="border:0;padding-top:15px;">(ঙ) রপ্তানি চালানের বিবরনঃ</td>
                                      </tr>
                                </tbody>
                                </table>
                              <table class="table table-bordered custom-table" width="100%">
                                   <thead>
                                        <tr>
                                          <th width="25%" colspan="2" style="text-align:center;verticle-align:top;">পন্যের বর্ননা</th>
                                          <th width="7%" style="text-align:center;verticle-align:top;">পরিমান</th>
                                          <th width="10%" style="text-align:center;verticle-align:top;">আমদানিকারক দেশের নাম</th>
                                          <th width="10%" style="text-align:center;verticle-align:top;">ইনভয়েস মূল্য<br>(বৈদেশিক মুদ্রায়)</th>
                                          <th width="10%" style="text-align:center;verticle-align:top;">জাহাজীকরনের<br>তারিখ</th>
                                          <th width="18%" style="text-align:center;verticle-align:top;">ইএক্সপি নম্বর</th>
                                          <th width="10%" style="text-align:center;verticle-align:top;">বৈদেশিক মুদ্রায় <br>প্রত্যাবাসিত রপ্তানি মূল্য</th>
                                          <th width="10%" style="text-align:center;verticle-align:top;">প্রত্যাবাসনের তারিখ</th>
                                      </tr>
                                      <tr>
                                          <th style="text-align:center;" colspan="2">১</th>
                                          <th style="text-align:center;">২</th>
                                          <th style="text-align:center;">৩</th>
                                          <th style="text-align:center;">৪</th>
                                          <th style="text-align:center;">৫</th>
                                          <th style="text-align:center;">৬</th>
                                          <th style="text-align:center;">৭</th>
                                          <th style="text-align:center;">৮</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      <tr  v-for="(invoice,i) in item.invoices" :key="i">
                                          <td style="text-align:center;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ i+1 }}</td>
                                          <td style="text-transform:uppercase;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ invoice.goods_description }}</td>
                                          <td style="text-align:right;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ invoice.invoice_qty }}</td>
                                          <td style="text-align:center;text-transform:uppercase;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ invoice.country }}</td>
                                          <td style="text-align:right;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">${{ parseFloat(invoice.invoice_value).toFixed(2) }}</td>
                                          <td style="text-align:center;text-transform:uppercase;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ invoice.vslsail }}</td>
                                          <td style="text-align:center;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">{{ invoice.export_number }}</td>
                                          <td style="text-align:center;border-left:0;border-right:0;border-bottom:1px solid black;vertical-align: top !important;">${{ parseFloat(invoice.rim_value).toFixed(2) }}</td>
                                          <td style="text-align:center;text-transform:uppercase;border-left:0;border-bottom:1px solid black;vertical-align: top !important;">{{ invoice.rcvdt }}</td>
                                      </tr>
                                      <tr>
                                          <td colspan="2" style="text-align:right;border:0;">Total</td>
                                          <td style="text-align:right;border:0;">{{ item.export_qty }} PCS</td>
                                          <td style="border:0;"></td>
                                          <td style="text-align:right;border:0;">${{ item.total_invoice_value }}</td>
                                          <td style="border:0;"></td>
                                          <td style="border:0;"></td>
                                          <td style="text-align:center;border:0;">${{ item.total_rim_value }}</td>
                                          <td style="border:0;"></td>
                                      </tr>

                                  </tbody>
                              </table>
                               <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                          <td style="padding-top:10px;border:0;">(কমার্শিয়াল ইনভয়েস, প্যাকিং লিষ্ট এবং জাহাজীকরনের প্রমাণস্বরূপ কতৃপক্ষের ইস্যুকৃত এবং প্রত্যয়নকৃত বিল অব লেডিং/এয়ারওয়ে বিল, বিল অব এক্সপোর্ট (শুল্ক কত্পক্ষের ইস্যুকৃত পরীক্ষিত এবং on-board হওয়ার স্বপক্ষে পরিবহন কত্পক্ষের প্রত্যয়নকৃত) এর পূর্ণাঙ্গ সেট ইত্যাদির সত্যায়িত পাঠযোগ্য কপি এবং রপ্তানিমূল্য প্রত্যাবাসন সনদপত্র দাখিল করিতে হইবে।)</td>
                                      </tr>
                                      <tr><td style="height:20px;border:0;"></td></tr>
                                      <tr>
                                           <td style="padding-bottom:15px;border:0;">(চ) বিশেষ নগদ সহায়তার আবেদনকৃত অংকঃ</td>
                                      </tr>
                                </tbody>
                                </table>
                                <table class="table table-bordered custom-table" width="100%">
                                  <thead>
                                      <tr>
                                          <th colspan="2" style="text-align:center;verticle-align:top;">প্রত্যাবাসিত রপ্তানিমূল্য</th>
                                          <th style="text-align:center;verticle-align:top;">প্রযোজ্য ক্ষেত্রে জাহাজ ভাড়ার পরিমাণ</th>
                                          <th style="text-align:center;verticle-align:top;">বৈদেশিক মুদ্রায় বিদেশে পরিশোধ্য কমিশন, ইনসুরেন্স ইত্যাদি<br>(যদি থাকে)</th>
                                          <th style="text-align:center;verticle-align:top;">নীট এফওবি রপ্তানি মূল্য<br>(১)-(২+৩)</th>
                                          <th style="text-align:center;verticle-align:top;">প্রাপ্য সহয়তা <br><br> (৪)  _ _ _ _ _</th>
                                      </tr>
                                      <tr>
                                          <th style="text-align:center;" colspan="2">১</th>
                                          <th style="text-align:center;">২</th>
                                          <th style="text-align:center;">৩</th>
                                          <th style="text-align:center;">৪</th>
                                          <th style="text-align:center;">৫</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                        <tr  v-for="(invoice,i) in item.invoices" :key="i">
                                            <td width="10%" style="text-align:center;border-right:">{{ i+1 }}</td>
                                            <td width="20%" style="text-align:right;border-left:0;border-right:">{{ parseFloat(invoice.rim_value).toFixed(2) }}</td>
                                            <td width="20%" style="text-align:right;text-transform:uppercase;border-left:0;border-right:">{{ invoice.fread_amount > 0 ? parseFloat(invoice.fread_amount).toFixed(2) : 0 }}</td>
                                            <td width="20%" style="text-align:right;text-transform:uppercase;border-left:0;border-right:">{{ invoice.insurance_amount > 0 ? parseFloat(invoice.insurance_amount).toFixed(2) : 0 }}</td>
                                            <td width="20%" style="text-align:right;border-left:0;border-right:">${{ parseFloat(invoice.net_fob_value).toFixed(2) }}</td>
                                            <td width="10%" style="text-align:right;text-transform:uppercase;border-left:0;">{{ invoice.incentive_value }}</td>
                                        </tr>

                                        <tr :style="signature_page_break === true ? 'page-break-before: always;' : ''">
                                          <td  widtd="10%" style="text-align:center;"><b>Total</b></td>
                                          <td widtd="20%" style="text-align:right;"><b>${{ item.total_rim_value }}</b></td>
                                          <td widtd="20%" style="text-align:right;"><b>${{ item.total_fread_value }}</b></td>
                                          <td widtd="20%" style="text-align:right;"><b>${{ item.total_insurance_value }}</b></td>
                                          <td widtd="20%" style="text-align:right;"><b>${{ item.total_net_fob_value }}</b></td>
                                          <td widtd="10%" style="text-align:right;"><b>${{ item.total_incentive_value }}</b></td>
                                        </tr>
                                        <tr><td style="border:0;width: 100%;" colspan="6">(প্রযোজ্য ক্ষেত্রে জাহাজ ভাড়ার উল্লেখিত সম্বলিত ফ্রেইট সার্টিফিকেটের সত্যায়িত কপি দাখিল করিতে হইবে।)</td></tr>
                                        <tr>
                                            <td style="border:0;width: 100%;" colspan="6">
                                                এই মর্মে অঙ্গিকার করা যাইতেছে যে, আমাদেও নিজস্ব কারখানায় উৎপাদিত তৈরি পশাক/বস্ত্রজাত সামগ্রী রপ্তানির বিপরীতে বিশেষ নগদ সহায়তার জন্য আবেদন করা হলো।
                                                পণ্য রপ্তানির বিপরীতে বাজার স¤প্রসারণ সহায়তার জন্য আবেদন করা হইল। এই আবেদনপত্রে প্রদত্ত তথ্যাদি/ঘোষণা সম্পূর্ণ সঠিক। যদি পরবর্তীতে কোন ভুল/অসত্য তথ্য/প্রতারণা/জালিয়াতি প্রমাণিত হয় তবে গ্রহীত বিশেষ নগদ সহায়তার সমুদয় অর্থ বা এর
                                                অংশবিশেষ আমার/আমাদের নিকট হতে এবং/অথবা আমার/ আমাদের ব্যাংক হিসাব থেকে আদায়/ফেরত নেয়া যাবে।
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="height: 150px;border:0;
                                                vertical-align: top;
                                                padding-top: 100px;width: 50%;"> তারিখঃ</td>
                                            <td colspan="3" style="text-align:right;vertical-align: top;border:0;height: 150px;padding-top: 100px;width: 50%;">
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
      name:"OracleFormKaaOnePercentModal",
      props:['item'],
      data(){
          return {
            signature_page_break:false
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

  .table-bordered th, .table-bordered td{
      border: 1px solid black;
  }
  </style>
