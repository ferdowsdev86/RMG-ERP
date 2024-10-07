<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg" role="document"  style="width: 100% !important;">
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.invoice_no}} Form Kha {{ item.incentive_type }}% 2P</h5>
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
                                          <td width="50%">১১। মোট প্রত্যাবসিত রপ্তানী মূল্য (বৈদেশিক মুদ্রায়) ঃ US ${{ item.total_rim_value }}</td>
                                          <td width="50%">নীট এফওবি রপ্তানী মূল্য (বৈদেশিক মুদ্রায়) ঃ US ${{ item.total_net_fob_value }}</td>
                                      </tr>
                                      <tr>
                                          <td>১২। প্রত্যাবসিত রপ্তানী মুল্যের সনদপত্র নম্বার ঃ</td>
                                          <td>তারিখঃ ঃ</td>
                                      </tr>
                                      <tr>
                                          <td colspan="2" style="text-align:right;height:100px;vertical-align: middle;">(রপ্তানীকারকের স্বাক্ষর ও তারিখ)</td>
                                      </tr>
                                      <tr>
                                          <td colspan="2">এতদ্বারা প্রত্যায়ন করা যাইতেছে যে, আমাদের নিজস্ব কারখানায় তৈরী পোশাক/বস্ত্র সামগ্রী উপরোক্ত ৬ ও ৭ নং ক্রমিকে বর্ণিত সুত্র থেকে উপকরণাদি সংগ্রহের মাধ্যমে রপ্তানির বিপরীতে বিশেষ নগদ সহায়তার জন্য
                                              ঊপরোক্ত অণুচ্ছেদগুলোতে উল্লিখিত বক্তব্য সঠিক ও নির্ভুল । বিদেশী ক্রেতা/আমদানীকারকের ক্রয়াদেশের যথার্থতা/বিশ্বাসযোগ্যতা সম্পর্কেও নিশ্চিত করা হলো ।
                                          </td>
                                      </tr>
                                      <tr>
                                          <td colspan="2" style="text-align:right;height:120px;vertical-align: bottom;">(রপ্তানীকারকের স্বাক্ষর ও তারিখ)</td>
                                      </tr>
                                      <tr>
                                          <td colspan="2">
                                              রপ্তানিকারকের ঊপরোক্ত ঘোষণাগুলির যথার্থতা যাচাইয়ে সঠিক পাওয়া গিয়াছে। ৮ নং ক্রমিকে উল্লেখিত ঘোষিত রপ্তনীমূল্য যৌক্তিক ও বিদ্যমান আন্তর্জাতিক বাজার মূল্যের
                                              সঙ্গে সংগতি পূর্ন পাওয়া গিয়াছে এবং বিদেশী ক্রেতার যথারথতা/বিশ্বাসযোগ্যতা সম্পর্কেও নিশ্চিত হওয়া গিয়েছে। প্রত্যাবাসিত রপ্তানি মূল্যের (নীট এফওবি মূল্য) ওপর বিশেষ সহায়তা পরিশোধের সুপারিশ করা হলো ।
                                          </td>
                                      </tr>
                                      <tr>
                                          <td style="height:200px;verticle-align:middle;">বিজিএমইএ কর্মকর্তার স্বাক্ষর, তারিখ ও সীল</td>
                                          <td style="height:200px;verticle-align:middle;text-align:right;">বিজিএমইএ কর্মকর্তার স্বাক্ষর, তারিখ ও সীল</td>
                                      </tr>
                                      <tr><td colspan="2" style="text-align:center;font-weight:bold;">[কোন প্রকার ঘষামাজা, কাঁটাছেড়া বা সংশোধন করা হইলে এই প্রত্যায়ন পত্র বাতিল বলিয়া গন্য হইবে]</td></tr>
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
      name:"OracleFormKhaOnePercent2pModal",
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
