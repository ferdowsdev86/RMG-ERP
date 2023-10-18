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

                                                        <tr v-for="(po,i) in item.packing_heading" :key="i">
                                                            <td v-if="i==0" :rowspan="item.packing_heading.length" style="vertical-align: top;"><b>STLYE NO.</b></td>
                                                            <td style="vertical-align: top;"><b>{{po}}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <template v-if="item.decleration==true">
                                                            <tr>
                                                            <td><b>REX REG. NO.:</b></td>
                                                            <td><b>{{item.decleration_data.rex_no}}</b></td>
                                                           </tr>
                                                        </template>
                                                       
                                                    </tbody>
                                                </table>

                                                <br />
                                                <template v-if="item.decleration==true">

                                                    <p>
                                                    <b>
                                                        THIS IS TO CERTIFY THAT REX REG. NO. {{item.decleration_data.rex_no}} DATED {{item.decleration_data.rex_date}} FOR THE ITEM OF
                                                        {{item.description}}, CAT-{{item.cat_no.toString()}} HAS BEEN ISSUED BY THE COMPETENT AUTHORITY IN BANGLADESH AND IT COMPLYES WITH THE ORIGIN
                                                        REQUIREMENTS SPECIFIED FOR THOSE GOODS IN THE GSP CERTIFICATE FOR GOODS EXPORTED TO ITALY
                                                    </b>
                                                </p>
                                                <br />
                                                <p><b>WE DECLARE THE FULL VALIDITY OF THE ABOVE MENTIONED REX NUMBER AND THEREFORE THEY COULD BE USED FOR OBTAINING THE DUTY EXEMPTION DURING THE CLEARING OPERATIONS OF GOODS IN ITALY.</b></p>

                                                </template>
                                                <template v-else>
                                                    <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                    WE DO DCLARE THAT ITEM CARDING MARKED IN INVOICE, WE HAVE PRODUCE IN BANGLADESH BRING THE YARN FROM {{item.supplier_info}}.
                                                    </b>
                                                    </p>
                                                </template>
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

                                                        <tr v-for="(po,i) in item.packing_heading" :key="i">
                                                            <td v-if="i==0" :rowspan="item.packing_heading.length" style="vertical-align: top;"><b>STLYE NO.</b></td>
                                                            <td style="vertical-align: top;"><b>{{po}}</b></td>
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
                                                        <tr v-for="(po,i) in item.packing_heading" :key="i">
                                                            <td v-if="i==0" :rowspan="item.packing_heading.length" style="vertical-align: top;"><b>STLYE NO.</b></td>
                                                            <td style="vertical-align: top;"><b>{{po}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <template v-if="item.decleration==true">
                                                <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                        WE DO DCLARE THAT ITEM CARDING AS ABOVE REX REG. NO. {{item.decleration_data.rex_no}} DATED {{item.decleration_data.rex_date}} MARKED IN INVOICE, WE HAVE PRODUCE IN BANGLADESH BRING
                                                        THE YARN FROM {{item.supplier_info}}.
                                                    </b>
                                                </p>
                                             </template>
                                             <template v-else>
                                                <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                    WE DO DCLARE THAT ITEM CARDING MARKED IN INVOICE, WE HAVE PRODUCE IN BANGLADESH BRING THE YARN FROM {{item.supplier_info}}.
                                                    </b>
                                                </p>
                                                </template>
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
                                                        <tr v-for="(po,i) in item.packing_heading" :key="i">
                                                            <td v-if="i==0" :rowspan="item.packing_heading.length" style="vertical-align: top;"><b>STLYE NO.</b></td>
                                                            <td style="vertical-align: top;"><b>{{po}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>QTY</b></td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <template v-if="item.decleration==true">
                                                <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                        WE DECLARE THAT WE HAVE PRODUCED IN BANGLADESH THE ABOVE MENTIONED ITEM MARKED IN REX REG. NO.{{item.decleration_data.rex_no}} DATED {{item.decleration_data.rex_date}} USING THE FABRIC
                                                        PRODUCED IN BANGLADESH AT FACTORY {{item.supplier_info}} AFORESAID EXPORT L/C NO. {{item.elc_no}}. DATE: {{item.elc_date}}
                                                    </b>
                                                </p>
                                            </template>
                                            <template v-else>
                                                    <p style="text-transform: uppercase;">
                                                    <b style="text-transform: uppercase;">
                                                        WE DECLARE THAT WE HAVE PRODUCED IN BANGLADESH THE USING THE FABRIC PRODUCED IN BANGALDESH AT FACTORY {{item.supplier_info}} AFORESAID EXPORT L/C NO. {{item.elc_no}}. DATE: {{item.elc_date}}
                                                    </b>
                                                    </p>
                                                </template>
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
                                                        <tr v-for="(po,i) in item.packing_heading" :key="i+'_1'">
                                                            <td v-if="i==0" :rowspan="item.packing_heading.length" style="vertical-align: top;"><b>STLYE NO.</b></td>
                                                            <td style="vertical-align: top;"><b>{{po}}</b></td>
                                                        </tr>
                                                        <tr v-for="(gdesc,i) in item.garment_description" :key="i+'_2'">
                                                            <td v-if="i==0" :rowspan="item.garment_description.length" style="vertical-align: top;"><b>ITEM DESCRIPTION</b></td>
                                                            <td style="vertical-align: top;"><b>{{gdesc}}</b></td>
                                                        </tr>
                                                        <tr v-for="(fdesc,i) in item.fabric_description" :key="i+'_3'">
                                                            <td v-if="i==0" :rowspan="item.fabric_description.length" style="vertical-align: top;"><b>ITEM FABRICATION</b></td>
                                                            <td style="vertical-align: top;"><b>{{fdesc}}</b></td>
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
                                                <h3 class="text-center" style="font-weight: bold !important;">{{item.hr_unit_name }}</h3>
                                                <p class="text-center">{{item.hr_unit_address}}</p>
                                                <br />
                                                <table class="table table-borderless" width="100%">
                                                    <tbody>
                                                        <tr><td><img :src="image_src+'/assets/commercial/images/gruppo-coin-logo.png'" alt="GRUPPOCOIN" style="width:150px;"></td></tr>
                                                    </tbody>
                                                </table>
                                                <table class="table table-bordered table-sm" id="chemical-report" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-left: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-left: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-left: 1px solid white;border-bottom: 1px solid white;"></td>
                                                            <td style="text-align: center;font-size:7px;">Rev 11</td>
                                                            <td style="text-align: center;font-size:7px;">30/09/2010</td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"></td>
                                                            <td style="font-size:7px;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"></td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="6"  style="font-size:7px;border: 1px solid white;height: 40px;"></td>
                                                            <td colspan="5" style="font-size:7px;border-top: 1px solid white;border-left: 1px solid white;border-right:1px solid white;height: 40px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6"  style="font-size:7px;border-top: 1px solid white;border-left: 1px solid white;"></td>
                                                            <td colspan="5" style="font-size:7px;text-align: center;">Applicability</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Requirements Description</td>
                                                            <td style="font-size:7px;text-align: center;">Reference</td>
                                                            <td style="font-size:7px;text-align: center;">Test Method &amp; <br>Technical details</td>
                                                            <td style="font-size:7px;text-align: center;">U.M.</td>
                                                            <td style="font-size:7px;text-align: center;">Requirement</td>
                                                            <td style="font-size:7px;text-align: center;">Notes</td>
                                                            <td style="font-size:7px;text-align: center;">Children <br>Garment &amp; <br>Accessories</td>
                                                            <td style="font-size:7px;text-align: center;">Adult Garment &amp; <br>Accessories</td>
                                                            <td style="font-size:7px;text-align: center;">Children <br>Footwear</td>
                                                            <td style="font-size:7px;text-align: center;">Adult <br>Footwear</td>
                                                            <td style="font-size:7px;text-align: center;">Home <br>Textile</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Banned AZO dyes ( See attached List <span class="circle">1</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1902 "REACH" GB 17592</td>
                                                            <td style="font-size:7px;text-align: center;">EN 14362-1/2 LFGE5 82 02</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">≤ 20</td>
                                                            <td style="font-size:7px;text-align: center;">1 / 1b</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Pesticides ( See attached List <span class="circle">2</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">GC-MS</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">≤ 0.50</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Chlorinated Phenols( See attached List <span class="circle">6</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">GC-MS / GS-ECD</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">≤ 0.05</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Heavy Metals ( Extractable ) ( See attached List <span class="circle">10</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">ISO 105-E04 AAS/ICP</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;">2/3</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Heavy Metals ( Migrable )</td>
                                                            <td style="font-size:7px;text-align: center;">GPSD - EN 71 part 3</td>
                                                            <td style="font-size:7px;text-align: center;">EN71 part 3</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Chromium VI ( Cr<sup>+6</sup> )</td>
                                                            <td style="font-size:7px;text-align: center;">ISO 17075</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">UDL</td>
                                                            <td style="font-size:7px;text-align: center;">7</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Total Cadmium content</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">EN 1122</td>
                                                            <td style="font-size:7px;text-align: center;">%</td>
                                                            <td style="font-size:7px;text-align: center;">0.01</td>
                                                            <td style="font-size:7px;text-align: center;">10</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Organotin compounds ( See attached List B)</td>
                                                            <td style="font-size:7px;text-align: center;">GPSD</td>
                                                            <td style="font-size:7px;text-align: center;">GC - MS</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;">See List B</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Formaldehyde - Free and Released</td>
                                                            <td style="font-size:7px;text-align: center;">Reg (CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">ISO 14184-112</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">≤ 20</td>
                                                            <td style="font-size:7px;text-align: center;">11</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Nickel released</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">EN 1811 EN 12472</td>
                                                            <td style="font-size:7px;text-align: center;">pg/cm<sup>2</sup>/week</td>
                                                            <td style="font-size:7px;text-align: center;">≤ 0.5</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Plastics Plasticizers ( Phthalates ) ( See attached List <span class="circle">3</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">GC - MS</td>
                                                            <td style="font-size:7px;text-align: center;">%</td>
                                                            <td style="font-size:7px;text-align: center;">≤ 0.1</td>
                                                            <td style="font-size:7px;text-align: center;">12</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Allergenic dyes (See attached list <span class="circle">4</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">GC - MS</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">UDL</td>
                                                            <td style="font-size:7px;text-align: center;">4</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Carcinogens dyes ( See attached List <span class="circle">5</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH" Dir 67/584/EC Dir 91/325/EC</td>
                                                            <td style="font-size:7px;text-align: center;">GC - MS</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">UDL</td>
                                                            <td style="font-size:7px;text-align: center;">4</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Carcirogenic Asylamines ( See attached List <span class="circle">8</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">GC - MS</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">UDL</td>
                                                            <td style="font-size:7px;text-align: center;">4</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Asbestos</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">SEM</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;">Not Allowed</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Flame Retardant ( See Attached List <span class="circle">7</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;">GC-MS</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">UDL</td>
                                                            <td style="font-size:7px;text-align: center;">13</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Volatiles Compounds ( See attached List A)</td>
                                                            <td style="font-size:7px;text-align: center;">GPSO</td>
                                                            <td style="font-size:7px;text-align: center;">GC-MS</td>
                                                            <td style="font-size:7px;text-align: center;">mg/m<sup>3</sup></td>
                                                            <td style="font-size:7px;text-align: center;">See List A</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Nonyl-Phenol</td>
                                                            <td style="font-size:7px;text-align: center;">Dir. 2003/53/CE</td>
                                                            <td style="font-size:7px;text-align: center;">GC - MS</td>
                                                            <td style="font-size:7px;text-align: center;">%</td>
                                                            <td style="font-size:7px;text-align: center;">0.1</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Determination of the pH of the acqueous extract</td>
                                                            <td style="font-size:7px;text-align: center;">GPSD</td>
                                                            <td style="font-size:7px;text-align: center;">ISO 3071/KCI solution</td>
                                                            <td style="font-size:7px;text-align: center;">pH value</td>
                                                            <td style="font-size:7px;text-align: center;">4.0 - 7.5</td>
                                                            <td style="font-size:7px;text-align: center;">6</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Odour</td>
                                                            <td style="font-size:7px;text-align: center;">GB 18401 + GPSD</td>
                                                            <td style="font-size:7px;text-align: center;">Gruppo COIN - IHTM</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;">Absent</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Dymethil Fumarate ( CAS n. 624-49-7 )</td>
                                                            <td style="font-size:7px;text-align: center;">Dec. 251/2009/CE</td>
                                                            <td style="font-size:7px;text-align: center;">GC-MS / GS-ECD</td>
                                                            <td style="font-size:7px;text-align: center;">ppm</td>
                                                            <td style="font-size:7px;text-align: center;">UDL</td>
                                                            <td style="font-size:7px;text-align: center;">5/8</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size:7px;">Substances &amp; Chemicals included in the SVHC ( See attached List <span class="circle">9</span>)</td>
                                                            <td style="font-size:7px;text-align: center;">Reg.(CE) 1907 "REACH"</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;">%</td>
                                                            <td style="font-size:7px;text-align: center;">0.1</td>
                                                            <td style="font-size:7px;text-align: center;"></td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                            <td style="font-size:7px;text-align: center;font-weight: bold !important;">✓</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding-top: 30px !important;border:1px solid white;" colspan="2"></td>
                                                            <td style="font-size:7px;text-align: center;padding-top: 30px !important;border:1px solid white;">
                                                                <b>Notes</b>
                                                            </td>
                                                            <td colspan="8" style="border:1px solid white"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid white"></td>
                                                            <td colspan="10" style="font-size:6px;border:1px solid white;">
                                                                1 In case 22nd Arnmine (2.4 Xylldine) is found LMGB method have to be applied after authorization given by Gruppo COIN O.A.U.( giordano.artuzzi@gruppocoir lb Optical brigthner have to be considered as dyestuff<br>
                                                                2 Extraction with ISO 105 E04 solution<br>
                                                                3 Minimum Detection limit for Chromium VI 3 ppm<br>
                                                                4 Detection limit : 20 ppm<br>
                                                                5 Minimum Detection Limit : 0.01 ppm<br>
                                                                6 For all item in contact with skin and for Children<br>
                                                                7 For Leather items : Apparel ( Garments 8 Accessories ). Footwear ( materials 8 finished prod 7a EN ISO 4044 for sample preparation<br>
                                                                6 Applicable to essicant materials to be included in packaging of products<br>
                                                                9 Requirement for Piercing and Jewellery items Is ≤ 0.2 pg/cm<sup>2</sup>/week<br>
                                                                10 Only for Plastic accessories<br>
                                                                11 For Leather (Garment and Footwear ) material refere to ISO 17226 .<br>
                                                                12 Single Compound and count of the sum<br>
                                                                13 Detection Limit : 10 ppm<br>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid white" colspan="2"></td>
                                                            <td style="font-size:7px;text-align: center;border:1px solid white;">
                                                                <b>Legends</b>
                                                            </td>
                                                            <td colspan="8" style="border:1px solid white"></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid white"></td>
                                                            <td colspan="5" style="font-size:6px;border:1px solid white;vertical-align: top !important;">
                                                                <b style="font-size:7px;">UDL</b> Under detection limit<br>
                                                                <b style="font-size:7px;">ppm</b> Part per Milian<br>
                                                                <b style="font-size:7px;">GC - MS</b> Gaschromatografy - Mass<br>
                                                                <b style="font-size:7px;">GC - ECD</b> Gaschromatografy - Electron Capture Detector<br>
                                                                <b style="font-size:7px;">GPSD</b> General Product Safety Directive<br>
                                                                <b style="font-size:7px;">µg</b> micro grams<br>

                                                            </td>
                                                            <td colspan="5" style="border:1px solid white;">
                                                                <img :src="image_src+'/assets/commercial/images/signature/ovs-s.jpeg'" width="280" height="90" style="margin-top: 20px !im
                                                                ;" alt="No Image" />
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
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
                                                            <td colspan="2" style="font-size: 14px !important;">Product description:&nbsp;{{Object.values(item.garment_description).toString()}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Fabrication:&nbsp;{{Object.values(item.fabric_description).toString()}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">L/C No:&nbsp;{{item.elc_no}}&nbsp;&nbsp;&nbsp;Date:&nbsp;{{item.elc_date}}</td>

                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Inv No:&nbsp;{{item.invoice_no}}&nbsp;&nbsp;&nbsp;Date:&nbsp;{{item.invoice_date}}</td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;vertical-align: top;">STLYE NO.: {{ Object.values(item.packing_heading).toString()}}</td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="2" style="font-size: 14px !important;">Quantity:&nbsp;{{ item.total_ctn_qty }} Ctns,&nbsp;&nbsp;{{item.total_invoice_qty}}&nbsp;PCS</td>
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

                                                <!-- <img :src="image_src+'/assets/commercial/images/signature/ovs-s.jpeg'" width="280" height="90" alt="No Image" /> -->
                                                <p style="padding-top: 5px !important;margin-top: 100px;font-size: 14px !important;">Signed by or for the manufacturer</p>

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

                                        <div class="row fixed-a4-height hidden-print" style="margin-top: 380px;">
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

        },
        methods: {
            currentDate() {
                const current = new Date();
                let month = current.getMonth() + 1;
                month =  month.toString().length === 2 ? month : ('0'+month);
                const date = `${current.getDate()}-${month}-${current.getFullYear()}`;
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
    .circle {
        border-radius: 50%;
        padding: 0px 3px;
        border: 1px solid #000;
        color: #000;
        text-align: center;
        font-size: 6px;
    }
</style>
