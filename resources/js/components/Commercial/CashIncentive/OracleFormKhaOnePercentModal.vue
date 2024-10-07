<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.code}} Form Kha {{ item.incentive_type }}%</h5>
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
                                          <td width="70%" v-if="parseInt(item.incentive_type) == 1">(অনুচ্ছেদ ৪ (ক) এফই সার্কুলার নং-০১/২০২০ দ্রষ্টব্য)</td>
                                          <td width="70%" v-else-if="parseFloat(item.incentive_type) == 0.5">(এফই সার্কুলার নং-০৫/২০২৪)</td>
                                          <td width="70%" v-else>(এফই সার্কুলার নং-১২/২০২৪)</td> 
                                          <td width="30%" style="text-align:right;">ফরম ”খ”</td>
                                      </tr>
                                      <tr>
                                          <td colspan="2" style="text-align:center;">
                                              <h4 style="font-size:14px;font-weight:bold;">বিজিএমইএ/বিকেএমইএ/বিটিটিএলএমইএ/বিএসটিএমপিআই এ প্রদেয় প্রত্যয়ন সনদপত্র</h4>
                                              <p style="text-decoration:underline;font-size:14px;">বস্ত্রখাতে রপ্তানিতে বিশেষ নগদ সহায়তার প্রত্যয়ন সনদপত্র</p>
                                          </td>
                                      </tr>
                                      <tr><td colspan="2" style="height:20px;"></td></tr>
                                  </tbody>
                              </table>
                              <table class="table table-borderless custom-table" width="100%">
                                  <tbody>
                                      <tr>
                                        <td style="vertical-align: top !important;">১। (ক) আবেদনকারী প্রতিষ্ঠানের নাম, ঠিকানা ও ইআরপি নম্বর ঃ </td>
                                        <td colspan="3" style="vertical-align: top !important;">{{ item.unit_name }}<br>
                                            <span v-html="item.unit_address"></span><br>
                                            <span v-if="parseInt(item.unit_id) === 1">260326210032219</span>
                                            <span v-if="parseInt(item.unit_id) === 2">260326210105919</span>
                                            <span v-if="parseInt(item.unit_id) === 3">260326210128919</span>
                                        </td>
                                      </tr>
                                      <tr><td style="height:20px;"></td></tr>
                                      <tr>
                                        <td>২। রপ্তানি ঋণপত্র/চুক্তিপত্র নম্বর ঃ </td>
                                        <td><b>এল সি নম্বর</b> </td>
                                        <td><b>তারিখ</b> </td>
                                        <td><b>মূল্য</b> </td>
                                      </tr>
                                      <tr v-for="(sc,i) in item.sales_contracts" :key="i">
                                        <td></td>
                                        <td><b>{{ sc.sc_lc_no }} <span v-if="sc.reference_code"><br>({{ sc.reference_code }})</span></b></td>
                                        <td><b>{{ sc.contract_date }}</b></td>
                                        <td><b>${{ sc.contract_value }}</b></td>
                                      </tr>
                                      <tr>
                                          <td style="text-transform:uppercase;vertical-align:top !important;">৩। বিদেশী ক্রেতার নাম ও ঠিকানা ঃ </td>
                                          <td colspan="3" style="padding-left:27px;text-transform:uppercase;vertical-align:top !important;"> <span v-html="item.buyer_address"></span></td>
                                      </tr>
                                      <tr>
                                          <td style="text-transform:uppercase;vertical-align:top !important;">৪। বিদেশী ক্রেতার ব্যাংকের নামও ঠিকানা ঃ </td>
                                          <td colspan="3" style="padding-left:27px;text-transform:uppercase;vertical-align:top !important;">{{ item.buyer_bank }} <br> <span v-html="item.buyer_bank_address"></span></td>
                                      </tr>
                                      <tr>
                                          <td colspan="4">Notify Buyer:<br>৫। ইনভয়েস ঃ</td>
                                      </tr>
                                  </tbody>
                              </table>
                              <table class="table table-bordered custom-table" width="100%">
                                    <thead>
                                        <tr>
                                            <td style="text-align:center;" colspan="2"><b>ইনভয়েস নম্বর</b></td>
                                            <td style="text-align:center;"><b>তারিখ</b></td>
                                            <td style="text-align:center;"><b>ইনভয়েস মূল্য</b></td>
                                            <td style="text-align:center;"><b>ইনভয়েস পন্যের পরিমান</b></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center;" colspan="2"><b>১</b></td>
                                            <td style="text-align:center;"><b>২</b></td>
                                            <td style="text-align:center;"><b>৩</b></td>
                                            <td style="text-align:center;"><b>৪</b></td>
                                        </tr>
                                    </thead>
                                  <tbody>


                                      <tr v-for="(invoice,i) in item.invoices" :key="i">
                                          <td style="text-align:center;border-right:1px solid white;">{{ i+1 }}</td>
                                          <td style="text-align:center;border-left:1px solid white;">{{ parseInt(invoice.invoice_source) === 1 ? invoice.invoice_no : invoice.inv_no }}</td>
                                          <td style="text-align:center;">{{ invoice.invdt }}</td>
                                          <td style="text-align:right;">${{ parseFloat(invoice.invoice_value).toFixed(2) }}</td>
                                          <td style="text-align:right;">{{ parseFloat(invoice.invoice_qty).toFixed(2) }} PCS</td>
                                      </tr>
                                      <tr>
                                        <td colspan="3" style="text-align:center;"><b>Total</b></td>
                                        <td style="text-align:right;"><b>${{ item.total_invoice_value }}</b></td>
                                        <td style="text-align:right;"><b>{{ parseFloat(item.export_qty).toFixed(2) }} PCS</b></td>
                                      </tr>
                                      <tr><td colspan="5" style="height:20px;"></td></tr>

                                  </tbody>
                              </table>
                              <br>
                              <table class="table table-borderless custom-table" width="100%">
                                    <tbody>
                                        <tr>
                                          <td>৬। রপ্তানীকৃত তৈরি পোশাক/বস্ত্র উৎপাদনের স্থানীয় সংগ্রহ সুত্র (সরবরাহ কারীর নাম ও ঠিকানা) ঃ </td>
                                      </tr>
                                    </tbody>
                                </table>
                              <table class="table table-bordered custom-table" width="100%">
                                    <thead>
                                      <tr>
                                          <td width="35%" style="text-align:center;verticle-align:top;"><b>সররাহকারীর নাম ও ঠিকানা</b></td>
                                          <td width="25%" colspan="2"  style="text-align:center;verticle-align:top;"><b>পন্যের নাম ও পরিমান</b></td>
                                          <td width="25%" colspan="2"  style="text-align:center;verticle-align:top;"><b>অভ্যন্তরীণ ব্যাক টু ব্যাক ঋনপত্র / <br>ডকুমেন্টারী কালেকশন নম্বর, তারিখ</b></td>
                                          <td width="15%" style="text-align:center;verticle-align:top;"><b>মূল্য</b></td>
                                      </tr>
                                      <tr>
                                          <td style="text-align:center;"><b>১</b></td>
                                          <td colspan="2"  style="text-align:center;"><b>২</b></td>
                                          <td style="text-align:center;"><b>৩</b></td>
                                          <td style="text-align:center;"><b>৪</b></td>
                                          <td style="text-align:center;"><b>৫</b></td>
                                      </tr>
                                  </thead>
                                  <tbody>
                                    <template v-for="(btb_group,group_name) in item.btb_group">
                                        <template v-if="group_name === 'Local'">
                                            <template v-for="(btb,i) in btb_group">
                                                <tr :key="group_name+'_'+i+'_'+1">
                                                    <td style="text-transform:uppercase;vertical-align: top !important;">{{ btb.supplier_name }}</td>
                                                    <td style="text-align:center;text-transform:uppercase;vertical-align: top !important;">{{ btb.item_type }}</td>
                                                    <td style="text-transform:uppercase;vertical-align: top !important;">{{ btb.items }}</td>
                                                    <td style="text-align:center;vertical-align: top !important;">{{ btb.lc_number }} </td>
                                                    <td style="text-align:center;vertical-align: top !important;"><span style="text-transform:uppercase;">{{ btb.lc_date }}</span></td>
                                                    <td style="text-align:center;vertical-align: top !important;"> ${{ btb.lc_value }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                </tbody>
                              </table>
                              <br>
                              <table class="table table-borderless custom-table" width="100%">
                                    <tbody>
                                        <tr>
                                          <td >৭। রপ্তানীকৃত তৈরি পোশাক/বস্ত্র উৎপাদনে ব্যবহৃত আমদানিকৃত উপকরনাদির স্থানীয় সংগ্রহ সুত্র (সরবরাহ কারীর নাম ও ঠিকানা) ঃ </td>
                                        </tr>
                                    </tbody>
                              </table>
                              <table class="table table-bordered custom-table" width="100%">
                                    <thead>
                                      <tr>
                                          <td width="35%" style="text-align:center;verticle-align:top;"><b>সররাহকারীর নাম ও ঠিকানা</b></td>
                                          <td width="25%" colspan="2"  style="text-align:center;verticle-align:top;"><b>পন্যের নাম ও পরিমান</b></td>
                                          <td width="25%" colspan="2"  style="text-align:center;verticle-align:top;"><b>অভ্যন্তরীণ ব্যাক টু ব্যাক ঋনপত্র / <br>ডকুমেন্টারী কালেকশন নম্বর, তারিখ</b></td>
                                          <td width="15%" style="text-align:center;verticle-align:top;"><b>মূল্য</b></td>
                                      </tr>
                                      <tr>
                                          <td style="text-align:center;"><b>১</b></td>
                                          <td colspan="2"  style="text-align:center;"><b>২</b></td>
                                          <td style="text-align:center;"><b>৩</b></td>
                                          <td style="text-align:center;"><b>৪</b></td>
                                          <td style="text-align:center;"><b>৫</b></td>
                                      </tr>
                                  </thead>
                                  <tbody>
                                    <template v-for="(btb_group,group_name) in item.btb_group">
                                        <template v-if="group_name === 'Foreign'">
                                            <template v-for="(btb,i) in btb_group">
                                                <tr :key="group_name+'_'+i+'_'+1">
                                                    <td style="text-transform:uppercase;vertical-align: top !important;">{{ btb.supplier_name }}</td>
                                                    <td style="text-align:center;text-transform:uppercase;vertical-align: top !important;">{{ btb.item_type }}</td>
                                                    <td style="text-transform:uppercase;vertical-align: top !important;">{{ btb.items }}</td>
                                                    <td style="text-align:center;vertical-align: top !important;">{{ btb.lc_number }} </td>
                                                    <td style="text-align:center;vertical-align: top !important;"><span style="text-transform:uppercase;">{{ btb.lc_date }}</span></td>
                                                    <td style="text-align:center;vertical-align: top !important;"> ${{ btb.lc_value }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                </tbody>
                              </table>
                              <br>
                              <table class="table table-borderless custom-table" width="100%">
                                  <tbody>
                                      <tr>
                                          <td width="20%" style="vertical-align: top !important;"> ৮। রপ্তানি পণ্যের বিবরন ঃ </td>
                                          <td width="39%" style="vertical-align: top !important;">{{ item.garment_description }}</td>
                                          <td WIDTH="25%" style="vertical-align: top !important;"> পরিমান ঃ {{ item.export_qty }} Pcs </td>
                                          <td WIDTH="25%" style="vertical-align: top !important;"> মূল্য ঃ ${{ item.total_invoice_value }}</td>
                                      </tr>
                                      <tr><td colspan="4" style="height:20px;"></td></tr>
                                      <tr>
                                          <td style="vertical-align: top !important;">৯। জাহাজীকরনের তারিখ ঃ</td>
                                          <td style="vertical-align: top !important;">
                                            <ol>
                                                <li v-for="(invoice,i) in item.invoices" :key="i">{{ invoice.vslsail }}</li>
                                            </ol>
                                          </td>
                                          <td style="vertical-align: top !important;">গন্তব্য বন্দর ঃ</td>
                                          <td style="vertical-align: top !important;">
                                            <ol>
                                                <li v-for="(invoice,i) in item.invoices" :key="i">{{ invoice.country }}</li>
                                            </ol>
                                          </td>
                                      </tr>
                                      <tr><td style="height:20px;"></td></tr>
                                  </tbody>
                              </table>
                              <table class="table table-borderless custom-table" width="100%">
                                  <tbody>
                                    <tr>
                                          <td>১০। ইএক্সপি নম্বর,মূল্য এবং তারিখঃ</td>
                                      </tr>
                                    </tbody>
                                </table>

                              <table class="table table-bordered custom-table" width="100%">
                                <thead>
                                      <tr>
                                          <td style="text-align:center;"><b>ইএক্সপি নম্বর</b></td>
                                          <td style="text-align:center;"><b>তারিখ</b></td>
                                          <td colspan="2" style="text-align:center;"><b>ইএক্সপি মূল্য</b></td>
                                      </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(invoice,i) in item.invoices" :key="i">
                                        <td style="text-align:center;">{{ invoice.export_number }}</td>
                                        <td style="text-align:center;">{{ invoice.expdt }}</td>
                                        <td style="text-align:center;">USD</td>
                                        <td style="text-align:right;">${{ parseFloat(invoice.invoice_value).toFixed(2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align:center;"><b>Total</b></td>
                                        <td style="text-align:right;"><b>${{ item.total_invoice_value }}</b></td>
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
      name:"OracleFormKhaOnePercentModal",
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
