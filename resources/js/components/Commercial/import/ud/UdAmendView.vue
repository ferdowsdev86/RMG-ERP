<template>
  <div>
      <div class="panel">
          <div class="panel-body">
              <div class="row">
                  <div class="col-sm-12">
                      <div class="panel panel-info">
                          <div class="panel-heading page-headline-bar">
                              <div class="row">
                                  <div class="col-6"><h4>Amend Information</h4></div>
                                  <div v-if="ud_type == 'PI'" class="col-6 text-right">
                                      <a @click="printFunctionUd()" type="button" class="btn btn-xs btn-warning text-white article-update" data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud Report">
                                          <i class="fa fa-print" aria-hidden="true"></i> UD
                                      </a>
                                      <a @click="printFunctionUdBgmea()" type="button" class="btn btn-xs btn-warning text-white article-update" data-toggle="tooltip" data-placement="top" title="" data-original-title="UD BGMEA">
                                          <i class="fa fa-print" aria-hidden="true"></i> UD BGMEA
                                      </a>
                                  </div>
                              </div>
                          </div>

                          <div class="row">
                              <div class="col-sm-12">
                                  <div class="panel-body">
                                      <table class="table table-bordered">
                                          <tr class="border">
                                              <th class="border-right-none">UD NO</th>
                                              <td class="border-left-none">: {{fields.ud_no}}</td>
                                              <th class="border-right-none margin-right">UD Date</th>
                                              <td class="border-right-none">: {{fields.ud_date}}</td>
                                              <th class="border-right-none">File NO</th>
                                              <td class="border-left-none">: {{fields.file_no}}</td>
                                              <th class="border-right-none">Remarks</th>
                                              <td>: {{fields.remarks}}</td>
                                          </tr>
                                      </table>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <!-- /.end panel body -->
      </div>

      <div v-if="ud_type == 'PI'" class="panel" v-for="(pi, key) in amendMentData.amendData">
          <div class="panel-body">
              <div class="row">
                  <div class="col form-horizontal">
                      <div class="p-3">
                          <div class="tabbable">
                              <div class="tab-content no-border">
                                  <div>
                                      <div class="row">
                                          <div class="col-6">
                                              <p><b>Amend NO:</b> {{pi.amend_no}}</p>
                                              <p><b>Amend Date:</b> {{pi.amend_date}}</p>
                                          </div>
                                          <div class="col-6 text-right">
                                              <!-- <a 
                :href="'/commercial/import/ud/amendment/ud_amend_report/'+pi.id" 
                type="button" class="btn btn-xs btn-primary text-white article-update" data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud Amend" >UD Amend</a> -->

                                              <a @click="printFunctionUdAmend()" type="button" class="btn btn-xs btn-primary text-white article-update" data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud Amend">
                                                  <i class="fa fa-print" aria-hidden="true"></i>UD Amend
                                              </a>
                                              <a
                                                  @click="printFunctionUdAmendBgmea()"
                                                  type="button"
                                                  class="btn btn-xs btn-primary text-white article-update"
                                                  data-toggle="tooltip"
                                                  data-placement="top"
                                                  title=""
                                                  data-original-title="Ud Amend BGMEA"
                                              >
                                                  <i class="fa fa-print" aria-hidden="true"></i>UD Amend BGMEA
                                              </a>
                                          </div>
                                      </div>
                                      <hr class="text-info" />
                                      <div class="col-sm-12 table-responsive p-0">
                                          <table class="table table-bordered table-striped">
                                              <thead>
                                                  <tr>
                                                      <th width="10%">PI</th>
                                                      <th width="10%">Category</th>
                                                      <th width="10%">Item</th>
                                                      <th width="10%">Supplier</th>
                                                      <th width="10%">PI Qty</th>
                                                      <th width="10%">Unit Price</th>
                                                      <th width="10%">UOM</th>
                                                      <th width="10%">Value</th>
                                                      <th width="10%">Garment Qty</th>
                                                      <th width="10%">Delivery Date</th>
                                                  </tr>
                                              </thead>
                                              <tbody>
                                                  <tr v-for="(detailsData, detailsKey) in pi.details" class="edit_rows">
                                                      <td width="10%">{{ detailsData.pi_no }}</td>
                                                      <td width="10%">{{ detailsData.mcat_name }}</td>
                                                      <td width="10%">{{ detailsData.item_name }}</td>
                                                      <td width="10%">{{ detailsData.sup_name }}</td>
                                                      <td width="10%">{{ detailsData.total_pi_qty }}</td>
                                                      <td width="10%">{{ detailsData.pi_unit_price }}</td>
                                                      <td width="10%">
                                                          {{ detailsData.measurement_name }}
                                                      </td>
                                                      <td width="10%">
                                                          {{ detailsData.total_pi_value }}
                                                      </td>
                                                      <td width="10%">{{ detailsData.booking_qty }}</td>
                                                      <td width="10%">{{ detailsData.delivery_date }}</td>
                                                  </tr>
                                              </tbody>

                                              <tfoot>
                                                  <th width="20%" align="right" colspan="9">
                                                      <b>Total :</b>
                                                  </th>
                                                  <th>
                                                      {{ calculateAmendQty(pi.details) }}
                                                  </th>
                                              </tfoot>
                                          </table>
                                      </div>
                                  </div>

                                  <!-- /#home -->
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <!-- /.end panel body -->
      </div>

      <div v-if="ud_type == 'FOC'" class="panel">
          <div class="panel-body">
              <div class="row">
                  <div class="col">
                      <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0" cellspacing="0" border="0">
                          <thead>
                              <tr>
                                  <th style="vertical-align: middle;" width="10%">Contract No</th>
                                  <th style="vertical-align: middle;" width="10%">Style</th>
                                  <th style="vertical-align: middle;" width="10%">Supplier</th>
                                  <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                  <th style="vertical-align: middle;" width="10%">UOM</th>
                                  <th style="vertical-align: middle;" width="10%">Garment Qty</th>
                                  <th style="vertical-align: middle;" width="10%">Consumption</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr v-for="(item, k) in focData" v-bind:key="k">
                                  <td>{{item.lc_contract_no}}</td>

                                  <td>{{ item.stl_no }}</td>
                                  <td>{{ item.sup_name }}</td>
                                  <td>{{item.order_delivery_date}}</td>
                                  <td>{{item.measurement_name}}</td>

                                  <td>{{item.ud_garment_qty}}</td>
                                  <td>{{item.ud_consumption}}</td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>
          <!-- /.end panel body -->
      </div>

      <!-- ud_amend bgema-->
      <div class="row report-gsp-fixed" id="printAreaUdAmendBgmea" style="display: none;">
          <div class="row mb-2">
              <div class="col">
                  <div style="text-align: right !important;">
                      <img class="" :src="'http://127.0.0.1:8000/assets/idcard/mbm.png'" alt="Image Not Found" style="max-height: 70px;" />
                  </div>
              </div>
          </div>

          <div class="container-fluid">
              <div class="row">
                  <p class="p-header mt-5 mb-5">
                      CB-462/LVI/HBC/22
                      <br />
                      March 6, 2022
                      <br />
                      <br />
                      To
                      <br />
                      The Chairman
                      <br />
                      Utilization Declartion Committee
                      <br />
                      BGMEA Complex,23/1 Panthapath
                      <br />
                      Link Road (3rd floor)
                      <br />
                      Karwan Bazar,
                      <br />
                      Dhaka
                  </p>

                  <b style="font-size: 18px; font-family: 'Times New Roman', Helvetica, sans-serif;"> Dear Sir,</b>

                  <br />
                  <br />

                  <p>
                      <b style="font-size: 18px; font-family: 'Times New Roman', Helvetica, sans-serif;">Subject:</b>
                      <span style="font-family: 'Times New Roman', Helvetica, sans-serif; text-decoration: underline; font-size: 18px;">
                          Amendent of UD NO. <b style="font-size: 18px;">{{amendMentData.ud.ud_no}}</b> dated <b style="font-size: 18px;">{{amendMentData.ud.ud_date}}</b> against LEV/CE-009/2022 Dated 09-05-2022 of LEVI STRAUSS AND CO.
                          United States.
                      </span>
                  </p>

                  <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">We need to arrange some fabrics are (free of cost) from supplier Master Textile Mills Ltd. Pakistan</p>

                  <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">These L/C are against form Contract No. LEV/CE-009/2022 Dated 09-05-2022 of LEVI STRAUSS AND CO. United States.</p>

                  <div class="col-12">
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">We request you incorporate the aforesaid change in the subject UD.</p>
                  </div>

                  <div class="col-12">
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Thanking You</p>
                      <br />
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Truly Yours</p>
                  </div>
              </div>

              <div class="content-footer-part">
                  <div class="row bb-2" style="font-style: italic;">
                      <p class="p-footer">
                          MBM GARMENTS LTD.
                      </p>
                  </div>
                  <div class="row footer-address-section">
                      <div class="col br-2">
                          <p class="p-footer">
                              Factory: M19 & M14,Section 14, Mirpur, Dhaka-1216
                          </p>
                          <p class="p-footer">
                              900 1357,805 5714,805 5715,Fax:(8802) 805 5038
                          </p>
                          <p class="p-footer">Email: mbmcomm@mbmdhaka.com</p>
                      </div>
                      <div class="col">
                          <p class="p-footer">
                              Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)
                          </p>
                          <p class="p-footer">
                              Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411
                          </p>
                          <p class="p-footer">Email:info@mbmdhaka.com</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- ud_amend bgema-->

      <!-- ud_amend -->
      <div class="row report-gsp-fixed" id="printAreaUdAmend" style="display: none;">
          <div class="row mb-2">
              <div class="col">
                  <div style="text-align: right !important;">
                      <img class="" :src="'http://127.0.0.1:8000/assets/idcard/mbm.png'" alt="Image Not Found" style="max-height: 70px;" />
                  </div>
              </div>
          </div>

          <div class="container-fluid">
              <div class="row">
                  <p class="p-header mt-5 mb-5">
                      CB-462/LVI/HBC/22
                      <br />
                      March 6, 2022
                      <br />
                      <br />
                      To
                      <br />
                      The Chairman
                      <br />
                      Utilization Declartion Committee
                      <br />
                      BGMEA Complex,23/1 Panthapath
                      <br />
                      House#7/7A
                      <br />
                      Sector #17,Block #H-1,
                      <br />
                      Dhaka
                  </p>

                  <b style="font-size: 18px; font-family: 'Times New Roman', Helvetica, sans-serif;"> Dear Sir,</b>

                  <br />
                  <br />

                  <p>
                      <b style="font-size: 18px; font-family: 'Times New Roman', Helvetica, sans-serif;">Subject:</b>
                      <span style="font-family: 'Times New Roman', Helvetica, sans-serif; text-decoration: underline; font-size: 18px;">
                          Amendent of UD NO. <b style="font-size: 18px;">{{amendMentData.ud.ud_no}}</b> dated <b style="font-size: 18px;">{{amendMentData.ud.ud_date}}</b> against LEV/CE-009/2022 Dated 09-05-2022 of LEVI STRAUSS AND CO.
                          United States.
                      </span>
                  </p>

                  <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">
                      Back to back
                      <span v-for="(btbInfo2, key2) in amendMentData.btb_lc_no" style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">
                          <span v-if="key2 > 0" style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">,&nbsp;</span> {{btbInfo2.lc_number}} Dt. {{btbInfo2.lc_date}} value US$
                          {{btbInfo2.total_amend_amount}}
                          <span v-if="key2 == 0" style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">has been increase making total credit value US$890227.57</span> covering Fabric favoring
                          {{btbInfo2.sup_name}}
                      </span>
                  </p>

                  <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">
                      These L/C are against form Contract No. LEV/CE-009/2022 Dated 09-05-2022 of LEVI STRAUSS AND CO. United States. We request you incorporate the aforesaid change in the subject UD.
                  </p>

                  <div class="col-12">
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Thanking You</p>
                      <br />
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Truly Yours</p>
                  </div>
              </div>

              <div class="content-footer-part">
                  <div class="row bb-2" style="font-style: italic;">
                      <p class="p-footer">
                          MBM GARMENTS LTD.
                      </p>
                  </div>
                  <div class="row footer-address-section">
                      <div class="col br-2">
                          <p class="p-footer">
                              Factory: M19 & M14,Section 14, Mirpur, Dhaka-1216
                          </p>
                          <p class="p-footer">
                              900 1357,805 5714,805 5715,Fax:(8802) 805 5038
                          </p>
                          <p class="p-footer">Email: mbmcomm@mbmdhaka.com</p>
                      </div>
                      <div class="col">
                          <p class="p-footer">
                              Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)
                          </p>
                          <p class="p-footer">
                              Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411
                          </p>
                          <p class="p-footer">Email:info@mbmdhaka.com</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- ud_amend -->

      <!-- ud -->
      <div class="row report-gsp-fixed" id="printAreaud" style="display: none;">
          <div class="row mb-2">
              <div class="col">
                  <div style="text-align: right !important;">
                      <img class="" :src="'http://127.0.0.1:8000/assets/idcard/mbm.png'" alt="Image Not Found" style="max-height: 70px;" />
                  </div>
              </div>
          </div>

          <div class="container-fluid">
              <div class="row">
                  <p class="p-header mt-5 mb-5">
                      CB-462/01/GST
                      <br />
                      March 6, 2022
                      <br />
                      <br />
                      To
                      <br />
                      The Chairman
                      <br />
                      Utilization Declartion Committee
                      <br />
                      BGMEA Complex,7/7A,Sector-17
                      <br />
                      Block-H-1, Uttara
                      <br />
                      Dhaka
                  </p>

                  <b style="font-size: 16px; font-family: 'Times New Roman', Helvetica, sans-serif;"> Dear Sir,</b>

                  <br />
                  <br />

                  <p>
                      <b style="font-size: 16px; font-family: 'Times New Roman', Helvetica, sans-serif;">Subject:</b>
                      <span style="font-family: 'Times New Roman', Helvetica, sans-serif; text-decoration: underline; font-size: 18px;">
                          Issuance of Utilization Declartion against Special Bonded Warehouse Licence No.806/CUS-SBW/2007 dated 14-11-2007
                      </span>
                  </p>

                  <p style="font-size: 16px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">
                      Back to back We would like to inform you that, we have got an Export Order of <b style="font-size: 18px;">{{amendMentData.ud.garment_qty}}</b> Pcs Men's & woven pant for export to USA against Contract No.
                      WSCE2358WSCE2358A/CUTTING EDGE DT: 29-05-2022 Value US$672,747.00 Utliizing Amount US$672,747.00 We have opened the following Back to Back L/C for procurement the Raw Materials:
                  </p>

                  <table class="table table-bordered table-sm text-center">
                      <thead>
                          <tr>
                              <th scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">Sl No.</th>
                              <th scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">BB L/C No.</th>
                              <th scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">Date</th>
                              <th scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">Value</th>
                              <th scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">Supplier</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr v-for="(btbInfo, key) in amendMentData.btb_lc_no">
                              <td scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">{{key=key+1}}</td>
                              <td scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">{{btbInfo.lc_number}}</td>
                              <td scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">{{btbInfo.lc_date}}</td>
                              <td scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">{{btbInfo.total_amend_amount}}</td>
                              <td scope="col" style="font-size: 14px; font-family: 'Times New Roman', Helvetica, sans-serif; border: 1px solid black;">{{btbInfo.sup_name}}</td>
                          </tr>
                      </tbody>
                  </table>

                  <p style="font-size: 16px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">We request you issue Utilization Declartion against subject Special Bonded Warehouse License.</p>

                  <div class="col-12">
                      <p style="font-size: 16px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Thanking You</p>
                      <br />
                      <p style="font-size: 16px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Truly Yours</p>
                  </div>
              </div>

              <div class="content-footer-part">
                  <div class="row bb-2" style="font-style: italic;">
                      <p class="p-footer">
                          MBM GARMENTS LTD.
                      </p>
                  </div>
                  <div class="row footer-address-section">
                      <div class="col br-2">
                          <p class="p-footer">
                              Factory: M19 & M14,Section 14, Mirpur, Dhaka-1216
                          </p>
                          <p class="p-footer">
                              900 1357,805 5714,805 5715,Fax:(8802) 805 5038
                          </p>
                          <p class="p-footer">Email: mbmcomm@mbmdhaka.com</p>
                      </div>
                      <div class="col">
                          <p class="p-footer">
                              Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)
                          </p>
                          <p class="p-footer">
                              Avenue # 11, Mirpur DOHS,Dhaka,PABX: +8809611 411 411
                          </p>
                          <p class="p-footer">Email:info@mbmdhaka.com</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- end ud -->
      <!-- ud bgmea -->

      <div class="row report-gsp-fixed" id="printAreauUdBgmea" style="display: none;">
          <div class="row mb-2">
              <div class="col">
                  <div style="text-align: right !important;">
                      <img class="" :src="'http://127.0.0.1:8000/assets/idcard/mbm.png'" alt="Image Not Found" style="max-height: 70px;" />
                  </div>
              </div>
          </div>

          <div class="container-fluid">
              <div class="row">
                  <p class="p-header mt-5 mb-5">
                      CB-462/01/GST
                      <br />
                      March 6, 2022
                      <br />
                      <br />
                      To
                      <br />
                      The Chairman
                      <br />
                      Utilization Declartion Committee
                      <br />
                      BGMEA Complex,7/7A,Sector-17
                      <br />
                      Block-H-1, Uttara
                      <br />
                      Dhaka
                  </p>

                  <b style="font-size: 18px; font-family: 'Times New Roman', Helvetica, sans-serif;">Dear Sir,</b>

                  <br />
                  <br />

                  <p>
                      <b style="font-size: 18px; font-family: 'Times New Roman', Helvetica, sans-serif;">Subject:</b>
                      <span style="font-family: 'Times New Roman', Helvetica, sans-serif; text-decoration: underline; font-size: 18px;">
                          Issuance of Utilization Declartion against Special Bonded Warehouse Licence No.806/CUS-SBW/2007 dated 14-11-2007
                      </span>
                  </p>

                  <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">
                      Back to back We would like to inform you that, we have got an Export Order of <b style="font-size: 18px;">{{amendMentData.ud.garment_qty}}</b> Pcs Men's & woven pant for export to USA against Contract No.
                      WSCE2358WSCE2358A/CUTTING EDGE DT: 29-05-2022 Value US$672,747.00 Utliizing Amount US$672,747.00 We have opened the following Back to Back L/C for procurement the Raw Materials:
                  </p>

                  <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">
                      We need to arrange are some fabrics & accessories (free of cost) form the supplier Penfabric SDN.BERHAD Malaysia, Andersen & Stender Denmark & Great Synergy Ltd. HK
                  </p>

                  <div class="col-12">
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Thanking You</p>
                      <br />
                      <p style="font-size: 18px; line-height: 1.2; font-family: 'Times New Roman', Helvetica, sans-serif;">Truly Yours</p>
                  </div>
              </div>

              <div class="content-footer-part">
                  <div class="row bb-2" style="font-style: italic;">
                      <p class="p-footer">
                          MBM GARMENTS LTD.
                      </p>
                  </div>
                  <div class="row footer-address-section">
                      <div class="col br-2">
                          <p class="p-footer">
                              Factory: M19 & M14,Section 14, Mirpur, Dhaka-1216
                          </p>
                          <p class="p-footer">
                              900 1357,805 5714,805 5715,Fax:(8802) 805 5038
                          </p>
                          <p class="p-footer">Email: mbmcomm@mbmdhaka.com</p>
                      </div>
                      <div class="col">
                          <p class="p-footer">
                              Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)
                          </p>
                          <p class="p-footer">
                              Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411
                          </p>
                          <p class="p-footer">Email:info@mbmdhaka.com</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- end ud bgmea -->
      <!--New Modal End -->
      <div class="modal" id="piItemInfoModal" tabindex="-1" role="dialog" aria-labelledby="">
          <div class="modal-dialog modal-lg" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                          <i class="las la-chevron-left"></i>
                      </a>
                      <h5 class="modal-title right-modal-title text-center" id="modal-title-right-group"></h5>
                  </div>
                  <div class="modal-body">
                      <div class="modal-content-result content-result" id="body_result_section">
                          <table class="table table-responsive table-bordered table-striped" width="50%" cellpadding="0" cellspacing="0" border="0">
                              <thead>
                                  <tr>
                                      <th style="vertical-align: middle;" width="10%">PI No</th>
                                      <th style="vertical-align: middle;" width="10%">Category</th>
                                      <th style="vertical-align: middle;" width="10%">Item</th>
                                      <th style="vertical-align: middle;" width="10%">Supplier</th>
                                      <th style="vertical-align: middle;" width="10%">Pi Qty</th>
                                      <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                      <th style="vertical-align: middle;" width="10%">UOM</th>
                                      <th style="vertical-align: middle;" width="10%">Value</th>
                                      <th style="vertical-align: middle;" width="10%">Garment Qty</th>
                                      <th style="vertical-align: middle;" width="10%">Delivery date</th>
                                      <th style="vertical-align: middle;" width="2%">&nbsp; &nbsp;</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <tr v-for="(item, k) in piData" v-bind:key="k">
                                      <td>{{ item.pi_no }}</td>
                                      <td>
                                          {{ item.mcat_name }}
                                      </td>
                                      <td>{{ item.item_name }}</td>
                                      <td>{{ item.sup_name }}</td>
                                      <td>{{ item.total_pi_qty }}</td>
                                      <td>{{ item.pi_unit_price }}</td>
                                      <td>{{ item.measurement_name }}</td>
                                      <td>{{ item.total_pi_value }}</td>
                                      <td>{{ item.booking_qty }}</td>
                                      <td>{{ item.delivery_date }}</td>
                                      <td class="">
                                          <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                              <input type="checkbox" class="custom-control-input" :id="'item-check-' + item.item_id + item.pi_id + k" v-model="checkedItems" :value="item" />
                                              <label class="custom-control-label" :for="'item-check-' + item.item_id + item.pi_id + k"></label>
                                          </div>
                                      </td>
                                  </tr>
                              </tbody>
                          </table>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <div class="inner_buttons">
                          <button class="btn btn-sm btn-outline-success confirm-disbursed" @click="selectItem()" tabindex="0"><i class="las la-check"></i> Done</button>
                          <a class="prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!--New Modal End -->
  </div>
  <!-- /.page-content -->
</template>

<script>
  import SimplePrint from "simple-print";
  export default {
      name: "UdAmend",
      data() {
          return {
              fields: {
                  file_id: "",

                  file_no: "",
                  ud_id: "",
                  ud_no: "",
                  remarks: "",
                  ud_date: "",
                  ud_amend_id: "",
                  ud_amend_no: "",
                  ud_amend_qty: 0,
                  items: [],
                  isAmend: "",
              },
              amend_no: "",
              image_src: "",
              checkedItems: [],
              ud_type: "",
              piData: [],
              amendMentData: [],
              focData: [],
              files: [],
              saveButton: false,
              sumValues: "",
          };
      },
      props: ["data"],
      mounted() {
          //this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
          this.fields.file_no = this.files.filter((file) => {
              return file.id === parseInt(this.fields.file_id);
          })[0].file_no;
      },
      created() {
          this.fields.ud_no = this.data.ud_data.ud.ud_no;
          this.fields.file_id = this.data.ud_data.ud.cm_file_id;
          this.fields.remarks = this.data.ud_data.ud.remarks;
          this.fields.ud_date = this.data.ud_data.ud.ud_date;
          this.fields.ud_id = this.data.ud_data.ud.id;
          this.ud_type = this.data.ud_type;
          this.fields.ud_amend_id = this.data.ud_data.amend_0_id.id;
          this.files = this.data.ud_data.file_no;
          this.amendMentData = this.data.ud_data;
          this.focData = this.data.foc_data;
          // console.log(this.data);
      },
      computed: {},

      methods: {
          printFunctionUdAmend() {
              var base_url = window.location.origin;
              var print = new SimplePrint({
                  styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/ud_amend.css"],
              });
              print.render(document.getElementById("printAreaUdAmend"));
          },
          printFunctionUd() {
              var base_url = window.location.origin;
              var print = new SimplePrint({
                  styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/ud.css"],
              });
              print.render(document.getElementById("printAreaud"));
          },
          printFunctionUdBgmea() {
              var base_url = window.location.origin;

              var print = new SimplePrint({
                  styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/ud_bgmea.css"],
              });
              print.render(document.getElementById("printAreauUdBgmea"));
          },

          printFunctionUdAmendBgmea() {
              var base_url = window.location.origin;
              var print = new SimplePrint({
                  styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/ud_amend_bgmea.css"],
              });
              print.render(document.getElementById("printAreaUdAmendBgmea"));
          },

          searchItem() {
              this.saveButton = false;
              axios
                  .get(`/commercial/import/ud/get_pi_info/${this.fields.file_id}`)
                  .then((response) => {
                      this.piData = response.data;
                      // console.log(this.piData);
                  })
                  .catch((error) => {
                      console.log(error);
                      this.errors = true;
                  });

              $("#piItemInfoModal").modal("show");
          },
          selectItem() {
              if (this.checkedItems.length > 0) {
                  this.fields.items = this.checkedItems;
                  $("#piItemInfoModal").modal("hide");
              }
          },
          save() {
              if (this.fields.items.length > 0) {
                  try {
                      axios.post("/commercial/import/ud/amendment", this.fields).then((response) => {
                          if (response.data.type === "success") {
                              this.fields.items = [];
                              this.amendMentData = response.data.updated_data;
                          }
                          $.notify(response.data.message, response.data.type);
                      });
                  } catch (e) {
                      $.notify(response.data.message, response.data.type);
                      console.log(e);
                  }
              } else {
                  $.notify("Please Select Items", "error");
              }
          },

          calculateTotalQty: function (values) {
              var pi_qty = 0;
              if (typeof values !== "undefined") {
                  pi_qty = values.reduce((acc, val) => {
                      return acc + parseInt(val.total_pi_qty);
                  }, 0);
              } else {
                  pi_qty = parseInt(0);
              }

              this.fields.ud_amend_qty = pi_qty;
              return pi_qty;
          },
          calculateAmendQty: function (values) {
              var amend_qty = values.reduce((acc, val) => {
                  return acc + parseInt(val.total_pi_qty);
              }, 0);

              return amend_qty;
          },
          setAmendId(item) {
              setInterval(() => {
                  this.fields.ud_amend_id = item.id;
                  this.fields.ud_amend_no = item.amend_no;
              }, 1500);
          },
      },
  };
</script>

<style>
  .modal_custom_size {
      width: 750px !important;
  }
  @media (min-width: 576px) {
      .modal_custom_size {
          max-width: 800px;
          margin: 1.75rem auto;
      }
  }
</style>
