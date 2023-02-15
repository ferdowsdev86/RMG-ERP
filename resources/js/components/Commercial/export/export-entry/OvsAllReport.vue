<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Anti Mold Bags Statement">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" id="printOvsAllReport">
                                    <div class="col">
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <h4 class="text-center" style="text-decoration: underline; margin-bottom: 0px !important;"><b>AZO FREE CERTIFICATE</b></h4>

                                                <table class="table table-borderless subject c-table">
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td><b>DATE: {{currentDate()}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>INV NO. {{item.invoice_no}}</b></td>
                                                            <td><b>DATE: {{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>L/C NO. {{item.elc_no}}</b></td>
                                                            <td><b>DATE: {{item.elc_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>VALUE:</b></td>
                                                            <td><b>${{item.total_invoice_value}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    <b>
                                                        THIS IS TO CERTIFY THAT WE HAVE MANUFACTURE THE ABOVE ITEM AT OUR FACTORY AND HAVE BEEN USED "AZO FREE" DYESTUFFY DURING DYEING OF YERN AND CONFIRM THAT ALL THE GOODS TO BE DELIVERED
                                                        AGAINST THE ABOVE MENTIONED L/C
                                                    </b>
                                                </p>
                                                <br />
                                                <br />
                                                <div class="row mt-5">
                                                    <div class="col text-center">
                                                        <img :src="image_src+'/assets/commercial/images/signature/ovs-s.jpeg'" width="250" height="80" alt="No Image" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <h4 class="text-center" style="text-decoration: underline;"><b>BENEFICIARY'S STATEMENT</b></h4>

                                                <table class="table table-borderless subject c-table">
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td><b>DATE: {{currentDate()}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>INV NO. {{item.invoice_no}}</b></td>
                                                            <td><b>DATE: {{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>L/C NO. {{item.elc_no}}</b></td>
                                                            <td><b>DATE: {{item.elc_date}}</b></td>
                                                        </tr>

                                                        <tr v-for="(po,i) in item.po_list" :key="i">
                                                            <td v-if="(i==0)"><b>STLYE NO.</b></td>
                                                            <td v-else></td>
                                                            <td><b>{{po}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>REX REG. NO.:</b></td>
                                                            <td><b>{{item.decleration_data.rex_no}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    <b>
                                                        THIS IS TO CERTIFY THAT REX REG. NO. {{item.decleration_data.rex_no}} DATED {{item.decleration_data.rex_date}} FOR THE ITEM OF
                                                        {{Object.values(item.po_garment_description).toString()}}, CAT-{{item.cat_no.toString()}} HAS BEEN ISSUED BY THE COMPETENT AUTHORITY IN BANGLADESH AND IT COMPLYES WITH THE ORIGIN
                                                        REQUIREMENTS SPECIFIED FOR THOSE GOODS IN THE GSP CERTIFICATE FOR GOODS EXPORTED TO ITALY
                                                    </b>
                                                </p>
                                                <br />
                                                <p><b>WE DECLARE THE FULL VALIDITY OF THE ABOVE MENTIONED REX NUMBER AND THEREFORE THEY COULD BE USED FOR OBTAINING THE DUTY EXEMPTION DURING THE CLEARING OPERATIONS OF GOODS IN ITALY.</b></p>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <h4 class="text-center" style="text-decoration: underline;"><b>BENEFICIARY'S CERTIFICATE</b></h4>

                                                <table class="table table-borderless subject c-table">
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td><b>DATE: {{currentDate()}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>INV NO. {{item.invoice_no}}</b></td>
                                                            <td><b>DATE: {{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>L/C NO. {{item.elc_no}}</b></td>
                                                            <td><b>DATE: {{item.elc_date}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.po_list" :key="i">
                                                            <td v-if="(i==0)"><b>STLYE NO.</b></td>
                                                            <td v-else></td>
                                                            <td><b>{{po}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>VALUE.:</b></td>
                                                            <td><b>${{item.total_invoice_value}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                        WE ARE CONFIRMING THAT THE FOLLOWING SHIPPING DOCUMENTS HAVE BEEN SUBMIITED TO OVS HONG KONG SOURCING LTD. {{item.supplier_info}}.
                                                    </b>
                                                </p>
                                                <br />
                                                <p>
                                                    <b>
                                                        1.COMMERCIAL INVOICE <br />
                                                        2.PACKING LIST <br />
                                                        3.LOADING LIST <br />
                                                        4.BILL OF LADING<br />
                                                        5.PRODUCER CERTIFICATE<br />
                                                        6.BENEFICIARY'S STATEMENT<br />
                                                        7.BENEFICIARY'S CERTIFICATE <br />
                                                        8.AZO FREE CERTIFICATE<br />
                                                        9.WEIGHT/MEASURMENT LIST<br />
                                                        10.INSPECTION CERTIFICATE<br />
                                                    </b>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <h4 class="text-center" style="text-decoration: underline;"><b>BENEFICIARY'S CERTIFICATE</b></h4>

                                                <table class="table table-borderless subject c-table">
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td><b>DATE: {{currentDate()}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>INV NO.{{item.invoice_no}}</b></td>
                                                            <td><b>DATE: {{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>L/C NO. {{item.elc_no}}</b></td>
                                                            <td><b>DATE: {{item.elc_date}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.po_list" :key="i">
                                                            <td v-if="(i==0)"><b>STLYE NO.</b></td>
                                                            <td v-else></td>
                                                            <td><b>{{po}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                        WE DO DCLARE THAT ITEM CARDING AS ABOVE REX REG. NO. {{item.decleration_data.rex_no}} DATED {{item.decleration_data.rex_date}} MARKED IN INVOICE, WE HAVE PRODUCE IN BANGLADESH BRING
                                                        THE YARN FROM {{item.supplier_info}}.
                                                    </b>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <h4 class="text-center" style="text-decoration: underline;"><b>BENEFICIARY'S CERTIFICATE</b></h4>

                                                <table class="table table-borderless subject c-table">
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td><b>DATE: {{currentDate()}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>INV NO. {{item.invoice_no}}</b></td>
                                                            <td><b>DATE: {{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>L/C NO. {{item.elc_no}}</b></td>
                                                            <td><b>DATE: {{item.elc_date}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.po_list" :key="i">
                                                            <td v-if="(i==0)"><b>STLYE NO.</b></td>
                                                            <td v-else></td>
                                                            <td><b>{{po}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                        WE DECLARE THAT WE HAVE PRODUCED IN BANGLADESH THE ABOVE MENTIONED ITEM MARKED IN REX REG. NO.{{item.decleration_data.rex_no}} DATED {{item.decleration_data.rex_date}} USING THE FABRIC
                                                        PRODUCED IN BANGLADESH AT FACTORY {{item.supplier_info}} AFORESAID EXPORT L/C NO. {{item.elc_no}}. DATE: {{item.elc_date}}
                                                    </b>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <h4 class="text-center" style="text-decoration: underline;"><b>PRODUCER CERTIFICATE</b></h4>

                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td><b>INVOICE NO.</b></td>
                                                            <td>:&nbsp;&nbsp;<b>{{item.invoice_no}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>L/C NO.</b></td>
                                                            <td>:&nbsp;&nbsp;<b>{{item.elc_no}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.po_list" :key="i">
                                                            <td v-if="(i==0)"><b> STLYE NO.</b></td>
                                                            <td v-else></td>
                                                            <td v-if="(i==0)">:&nbsp;&nbsp;<b>{{po}}</b></td>
                                                            <td v-else>&nbsp;&nbsp;&nbsp;<b>{{po}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>ITEM DESCRIPTION</b></td>
                                                            <td><b>:&nbsp;&nbsp;{{Object.values(item.po_garment_description).toString()}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>ITEM FABRICATION</b></td>
                                                            <td><b>:&nbsp;&nbsp;{{item.po_fabric_description.toString()}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>QUANTITY</b></td>
                                                            <td>:&nbsp;&nbsp;<b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    <b>
                                                        THIS IS TO CERTIFY THAT WE HAVE PRODUCED THE ABOVE MENTIONED GOODS/ITEMS/ARTICALE IN OUR OWN FACTORY ESTABLISHED IN BANGLADESH BY USING BANGLADESH ORIGIN FABRICS/YARN UNDER THE ABOVE
                                                        MENTION L/C. THE FINISED GOOD ARE BANGLADESH ORIGIN
                                                    </b>
                                                </p>
                                            </div>
                                        </div>
                                        <!-- <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col text-center">
                                                <h3>{{item.hr_unit_name}}</h3>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <h6 class="text-center">LODING ADVICE</h6>
                                                <p class="text-center"><b>TO: OVS-SPA-OVS ITAY</b></p>

                                                <br />
                                                <table class="table table-borderless subject text-left">
                                                    <tbody>
                                                        <tr>
                                                            <td>S/NAME.</td>
                                                            <td>:&nbsp;{{item.hr_unit_name}}</td>
                                                            <td>Buyer Name</td>
                                                            <td>:&nbsp;OVS-SPA-OVS ITAY</td>
                                                        </tr>
                                                        <tr>
                                                            <td>H B/L</td>
                                                            <td>:&nbsp;MLL2602662</td>
                                                            <td>Booking Date</td>
                                                            <td>:&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                            <td>C/Inv No</td>
                                                            <td>:&nbsp;<b>{{item.invoice_no}}</b></td>
                                                            <td>C/Inv Date</td>
                                                            <td>:&nbsp;<b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C No.</td>
                                                            <td>:&nbsp;<b>{{item.lc_contract_no}}</b></td>
                                                            <td>L/C Date</td>
                                                            <td>:&nbsp;<b>{{item.contract_issue_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOS</td>
                                                            <td><b>:&nbsp;Freight {{item.feeder_mode}}</b></td>
                                                            <td>Dischg Port</td>
                                                            <td>:&nbsp;{{item.port_name}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PL.OF.DEL</td>
                                                            <td>:&nbsp;LA SPEZIA</td>
                                                            <td>Date of Del</td>
                                                            <td>:&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PROJ. F/VSL</td>
                                                            <td>:&nbsp;{{item.feeder_vessel}}</td>
                                                            <td>Voyage :</td>
                                                            <td><b>:&nbsp;{{item.feeder_voyage_no}}W</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>ETD-CHITTAGONG</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.etd_hub_date)}}</b></td>
                                                            <td>ETA :</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.eta_feeder)}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>PROJ.M/VSL:</td>
                                                            <td>: {{item.mother_vessel}}</td>
                                                            <td>Voyage :</td>
                                                            <td><b>:&nbsp;{{item.mother_voyage_no}}W</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>ETD</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.etd_feeder)}}</b></td>
                                                            <td>ETA-LA SPEZIA :</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.eta_destination_date)}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Load Port</td>
                                                            <td>: CHATTOGRAM</td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Style No</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Order No</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Colour</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Container No</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Size</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Seal</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Stuffing Date</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Mode</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">PCS</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">CBM</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">CTNS</th>
                                                            <th style="font-weight: bold; font-size: 11px !important; border: 1px solid black;">Weight(kgs)</th>
                                                        </tr>

                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{po.style}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{po.po_no}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;"></td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{item.contianer.container_no}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{item.contianer.size}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{item.contianer.container_sl}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{item.staffing_date}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{item.ship_mode}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{po.qty}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{po.cbm}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{po.carton}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{po.net_weight}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" style="font-weight: bold; font-size: 9px !important; border: 1px solid black; text-align: left;">TOTAL</td>

                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{totalPCS.toFixed(2)}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{totalCBM.toFixed(2)}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{totalcarton.toFixed(2)}}</td>
                                                            <td style="font-weight: bold; font-size: 9px !important; border: 1px solid black;">{{totalNetWeight.toFixed(2)}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div> -->
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <p><b>TO</b></p>
                                                <p style="margin: 0; font-weight: bold;" v-html="item.np_address"></p>

                                                <h6 class="text-center"><b>STATEMENT OF ACCEPTANCE OF RESTRICTIONS</b></h6>
                                                <h6 class="text-center"><b>ON THE USE OF CHEMICALS</b></h6>
                                                <p class="text-center"><b>For textile, apparel, accessories and footwear</b></p>
                                                <br />
                                                <p>
                                                    We would like to hereby confirm that our products named as L/C No - <b>{{item.elc_no}}</b> DT: <b>{{dateFormat2(item.elc_date)}}</b> and INVOLCE No.
                                                    <b>{{item.invoice_no}}</b> in all their elements have been produced in compliance with the restrictions our <b>"CHEMICAL SAFETY REQUIREDMENTS"</b>
                                                </p>
                                                <br />
                                                <p>We also confirm that you will be entitled to check our products, by any method, at every stage of the production cycle</p>
                                                <br />
                                                <p>
                                                    You will be entitled to cancel your order or to sent back the already delivered goods in case there was some evidence that the goods contain the chemical substances over the allowed limit
                                                    foreseen by our <b>"CHEMICAL SAFETY REQUIREDMENTS".</b>
                                                </p>
                                                <br />
                                                <p>You will be entitled to obtain from us Test Reports issued by the official appointed institutes.</p>
                                                <br />
                                                <p>We will be responsible for any problem caused by the use of products in case they contain dangerous substances over the defined limits</p>
                                                <br />
                                                <br />
                                                <p style="text-decoration: underline; width: 200px !important;"><b>{{currentDate()}}</b></p>
                                                <p><b style="padding-bottom: 5px !important;">DATE</b></p>
                                                <img :src="image_src+'/assets/commercial/images/signature/ovs-s.jpeg'" width="280" height="90" alt="No Image" />
                                                <p style="text-decoration: overline; padding-top: 5px !important; width: 200px !important;"><b>SIGNATURE</b></p>
                                            </div>
                                        </div>

                          

                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h3 class="text-center"><b>{{item.hr_unit_name }}</b></h3>
                                                <p class="text-center"><b>{{item.hr_unit_address}}</b></p>
                                                <br />
                                                <br />

                                                <table class="table table-borderless subject" style="width: 35%;">
                                                    <tr>
                                                        <td><b>INVOICE NO.</b></td>
                                                        <td><b>:&nbsp;&nbsp;{{item.invoice_no}}</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>DATE</b></td>
                                                        <td><b>:&nbsp;&nbsp;{{item.invoice_date}}</b></td>
                                                    </tr>
                                                </table>

                                                <h4 class="text-center" style="text-decoration: underline;"><b>ANTI-MOLD BAGS STATEMENT</b></h4>
                                                <p class="text-center"><b>TO WHOM MIGNT BE CONCERNED</b></p>

                                                <br />
                                                <p>
                                                    <b>
                                                        WE'D LIKE TO HEREBY DECLARE THAT WE ARE NOT ADDING ANY ANTI-MOLD BAGS (DIMETHYL-FUMARATE,SILICA GEL OR OTHER SIMILAR SUBSTANCES) TO THE GOODS WE ARE PRODUCING AND SHIPPING TO OVS
                                                        SPA AND/OR UPIM
                                                    </b>
                                                </p>
                                                <br />
                                                <br />
                                                <div class="row mt-5">
                                                    <div class="col text-center">
                                                        <img :src="image_src+'/assets/commercial/images/signature/ovs-s.jpeg'" width="250" height="80" alt="No Image" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" >
                                            <div class="col">
                                                <div
                                                    
                                                >
                                                    <img
                                                        class=""
                                                        :src="image_src+item.hr_unit_logo"
                                                        alt="Image Not Found"
                                                        style="max-height: 90px"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                            <h4 class="text-center" style="text-decoration: underline;"><b>Declaration about organic cotton content</b></h4>
                                           <br>
                                           <br>
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">We, Cutting Edge Industries Ltd. 1612, Dakhin Salna, Salna Bazar, Gazipur Sadar, Gazipur‐ 1702, Bangladesh.</td>
                                                           
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">
                                                                Declare under our sole responsibility that the product: 
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Product description:&nbsp;{{Object.values(item.po_garment_description).toString()}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Fabrication:&nbsp;{{item.po_fabric_description.toString()}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">L/C No:&nbsp;{{item.elc_no}}&nbsp;&nbsp;&nbsp;Date:&nbsp;{{item.elc_date}}</td>
                                                            
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Inv No:&nbsp;{{item.invoice_no}}&nbsp;&nbsp;&nbsp;Date:&nbsp;{{item.invoice_date}}</td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.po_list" :key="i">
                                                            <td v-if="(i==0)" colspan="2" style="font-size: 14px !important;">Style No:&nbsp;{{po}}</td>
                                                            <td v-else></td>
                                                           
                                                        </tr>
                                                        
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Quantity:&nbsp;{{ item.packing_carton }} Ctns,&nbsp;&nbsp;{{item.total_invoice_qty}}&nbsp;PCS</td>
                                                        </tr>
                                                    </tbody>
                                                </table>  

                                                <br />
                                                <p style="font-size: 14px !important;">Which this declaration relates to, is made with a 100% of organic content.</p>
                                                <br />
                                                <p style="font-size: 14px !important;">This declaration is made on the basis of the transaction certificates collected from our yarn/fabric supplier.</p>
                                                <br />
                                                <p style="font-size: 14px !important;">Place and date of issue:&nbsp;{{ item.hr_unit_name }}</p>
                                               
                                                <p style="font-size: 14px !important;">Date:&nbsp;{{currentDate()}}</p>
                                               
                                                <img :src="image_src+'/assets/commercial/images/signature/ovs-s.jpeg'" width="280" height="90" alt="No Image" />
                                                <p style="text-decoration: overline; padding-top: 5px !important; width: 200px !important;">Signed by or for the manufacturer</p>

                                            </div>
                                          
                                        </div>

                                        <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p>
                                                    {{ item.hr_unit_name }}
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                <div class="col br-2">
                                                    <p>
                                                        Factory:{{
                                                            item.hr_unit_address
                                                        }}
                                                    </p>
                                                    <p>
                                                        {{
                                                            item.hr_unit_telephone
                                                        }}
                                                    </p>
                                                    <p>
                                                        Email:mbmcomm@mbmdhaka.com
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Corporate Office: Plot:
                                                        # 1358, Road # 50
                                                        (old),9 (new)
                                                    </p>
                                                    <p>
                                                        Avenue # 11, Mirpur
                                                        DOHS,Dhaka, PABX:
                                                        +8809611 411 411
                                                    </p>
                                                    <p>
                                                        Email:info@mbmdhaka.com
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
<br>
<br>
                                        <div class="row fixed-a4-height hidden-print mt-5">
                                            <div class="col-12">
                                                <table class="table table-striped table-bordered table-head download-table table-sm">
                                                    <thead>
                                                        <th class="bg-primary text-center">SL</th>
                                                        <th class="bg-primary text-center">Style</th>
                                                        <th class="bg-primary text-center">Headline</th>
                                                        <th class="bg-primary text-center">Description</th>
                                                        <th class="bg-primary text-center">Files</th>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="(parseInt(item.packing_files_length) === 0)">
                                                            <tr>
                                                                <td colspan="5" class="text-center text-danger">No Data Found</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr v-for="(file,i) in item.packing_files" :key="i">
                                                                <td class="text-center">{{(i+1)}}</td>
                                                                <td class="text-center">{{file.po_no}}</td>
                                                                <td class="text-center">{{file.headline}}</td>
                                                                <td class="text-left">{{file.description}}</td>
                                                                <td class="text-center">
                                                                    <a
                                                                        :href="image_src+file.file_url"
                                                                        download
                                                                        target="_blank"
                                                                        data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Download"
                                                                        class="btn btn-outline-primary btn-sm capitalize"
                                                                        data-original-title="Download"
                                                                    >
                                                                        <i class="fa fa-file-pdf-o"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                                <table class="table table-striped table-bordered table-head download-table table-sm mt-2">
                                                    <thead>
                                                        <th class="bg-primary text-center">Name</th>

                                                        <th class="bg-primary text-center">Files</th>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="(item.loding_advice_file == null)">
                                                            <tr>
                                                                <td colspan="2" class="text-center text-danger">No Data Found</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td class="text-center">Loding Advice</td>
                                                                <td class="text-center">
                                                                    <a
                                                                        :href="image_src+'/storage/'+item.loding_advice_file.file"
                                                                        download
                                                                        target="_blank"
                                                                        data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Download"
                                                                        class="btn btn-outline-primary btn-sm capitalize"
                                                                        data-original-title="Download"
                                                                    >
                                                                        <i class="fa fa-file-pdf-o"></i>
                                                                    </a>
                                                                    <!-- <a :href="image_src+file.file_url" download target="_blank" data-toggle="tooltip" data-placement="top" title="Download" class="btn btn-outline-primary btn-sm capitalize" data-original-title="Download"><i class="fa fa-file-pdf-o"></i></a> -->
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Close </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0"><i class="fa fa-print"></i> Print</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "ovsAllReport",
        mounted() {
        this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
       },
        data() {
            return {
                image_src: "",

                month: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
            };
        },
        props: ["item"],
        created() {
            this.image_src = window.location.origin;
        },
        computed: {
            totalPCS: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.qty);
                });

                return sum;
            },
            totalCBM: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.cbm);
                });

                return sum;
            },
            totalcarton: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.carton);
                });

                return sum;
            },
            totalNetWeight: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.net_weight);
                });

                return sum;
            },
        },
        methods: {
            currentDate() {
                const current = new Date();
                const date = `${current.getDate()}-${current.getMonth() + 1}-${current.getFullYear()}`;
                return date;
            },

            dateFormat(date = null) {
                let formatedDate = "";
                if (date) {
                    var datePart = date.match(/\d+/g),
                        year = datePart[0],
                        month = datePart[1],
                        day = datePart[2];
                    formatedDate = day + "-" + month + "-" + year;
                }
                return formatedDate;
            },
            dateFormat2(date = null) {
                let formatedDate = "";
                if (date) {
                    var datePart = date.match(/\d+/g),
                        year = datePart[0],
                        month = datePart[1],
                        day = datePart[2];
                    formatedDate = day + "." + month + "." + year;
                }
                return formatedDate;
            },
            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/exportEntry/ovs-all-report.css"],
                });

                print.render(document.getElementById("printOvsAllReport"));
            },
        },
    };
</script>

<style scoped>
    .p {
        text-align: justify !important;
    }
    .bt-1 {
        border-top: 1px solid #000;
        width: 137px !important;
    }

    .fixed-a4-height table.table-bordered > tbody > tr > td {
        border: 1px solid #000;
    }

    .bb-2 {
        border-bottom: 2px solid #000;
    }

    .bb-1 {
        border-bottom: 1px solid #000;
        font-size: 9pt !important;
    }
    .bb-2 p {
        margin-left: 10px !important;
        font-family: "Z003";
        font-size: 20px !important;
    }

    .br-2 {
        border-right: 3px solid #000;
        margin-top: 5px;
    }

    .fixed-a4-height {
        height: 800px !important;
        min-height: 800px !important;
    }

    .modal-footer {
        position: sticky;
        bottom: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }
    span {
        font-size: 12px;
    }
    table.subject td {
        padding: 0px !important;
    }
    .download-table td {
        border: 1px solid #dee2e6 !important;
    }
    .download-table th {
        color: white !important;
    }
    .custom-table {
    margin:0 !important;
    color: black !important;
}
    .custom-table{
        border: 0px !important;
    }
    .custom-table th, .custom-table td{
        border: 1px solid black;
    }
    .c-table td{
        white-space:nowrap;
    }
</style>
