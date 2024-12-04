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
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.code}} Form Kaa {{ item.incentive_type }}% 2P</h5>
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
                                          <td>(ছ) বিশেষ নগদ সহায়তা প্রদানকারী ব্যাংক শাখা কর্তৃক পূরণীয়ঃ</td>
                                      </tr>
                                      <tr>
                                          <td style="height:20px;"></td>
                                      </tr>
                                  </tbody>
                              </table>
                              <table class="table table-bordered custom-table" width="100%">
                                  <tbody>
                                      <tr>
                                          <td style="text-align:center;vertical-align: top;" width="20%">প্রত্যাবাসিত রপ্তানিমূল্য (বৈদেশিক মুদ্রায়)</td>
                                          <td style="text-align:center;vertical-align: top;" width="20%">প্রযোজ্য ক্ষেত্রে জাহাজ ভাড়ার পরিমান</td>
                                          <td style="text-align:center;vertical-align: top;" width="20%">বৈদেশিক মুদ্রায় পরিশোধ্য কমিশন, ইনসুরেন্স ইত্যাদি (যদি থাকে) </td>
                                          <td style="text-align:center;vertical-align: top;" width="20%">নীট এফওবি রপ্তানি মূল্য <br> (বৈদেশিক মুদ্রায়)<br><br>(১)-(২ + ৩)</td>
                                          <td style="text-align:center;vertical-align: top;" width="20%">পরিশোধ্য বিশেষ নগদ সহায়তার পরিমান (টাকায়)<br>৪ * {{ $parent.incentive_type_bangla[item.incentive_type] }}%  *(রপ্তানিমূল্য প্রত্যাবাসনের তারিখে সংশিষ্ঠ বৈদেশিক মুদ্রার ওডি সাইট ক্রয় মূল্য)</td>
                                      </tr>
                                      <tr>
                                          <td style="text-align:center;">১</td>
                                          <td style="text-align:center;">২</td>
                                          <td style="text-align:center;">৩</td>
                                          <td style="text-align:center;">৪</td>
                                          <td style="text-align:center;">৫</td>
                                      </tr>
                                      <tr>
                                          <td style="height:100px;"></td>
                                          <td style="height:100px;"></td>
                                          <td style="height:100px;"></td>
                                          <td style="height:100px;"></td>
                                          <td style="height:100px;"></td>
                                      </tr>

                                  </tbody>
                              </table>
                              <br>
                              <br>
                              <table class="table table-borderless custom-table" style="width:100%;">
                                  <tbody>
                                       <tr>
                                        <td>বিশেষ নগদ সহায়তার পরিমান ------------ টাকা (কথায় ঃ ------------------------)</td>
                                        </tr>

                                       <tr>
                                        <td>পরিশোধের তারিখঃ ---------------</td>
                                        </tr>

                                    </tbody>
                            </table>
                              <table class="table table-borderless custom-table" style="width:100%;">
                                  <tbody>
                                       <tr>
                                          <td width="60%" style="height: 238px;
                                              vertical-align: top;
                                              padding-top: 25px;" ></td>
                                          <td width="40%" style="text-align:right;vertical-align: bottom;">
                                              <div style="width: 270px;
                                                  text-align: center;
                                                  float: right;
                                                  border-top: 1px dashed black;">বিশেষ নগদ সহায়তা অনুমোদনের<br> ক্ষমতাপ্রাপ্ত ব্যাংক কর্মকর্তার স্বাক্ষর নাম ও পদবী</div>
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
      name:"OracleFormKaaOnePercent2pModal",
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
