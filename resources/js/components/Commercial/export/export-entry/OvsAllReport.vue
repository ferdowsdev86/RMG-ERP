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
                                <div class="row" id="printAntiMoldBagsStatement">
                                    <div class="col">
                                        <div class="row">
                                            <!-- <div class="col">
                                                <div
                                                    style="
                                                        text-align: left !important;
                                                    "
                                                >
                                                </div>
                                            </div> -->
                                        </div>
                                       
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">AZO FREE CERTIFICATE</h4>
                                                <p id="dateCertificate">DATE: {{dateFormat()}}</p>

                                                <br />

                                                <table class="table table-borderless subject" >
                                                    <tbody>
                                                        <tr>
                                                            <td>INV NO. <b>{{item.invoice_no}}</b></td>
                                                            <td>DATE: <b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO. <b>{{item.lc_contract_no}}</b></td>
                                                            <td>DATE: <b>{{item.contract_issue_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>QTY</td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>VALUE:</td>
                                                            <td><b>${{item.total_invoice_value}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    THIS IS TO CERTIFY THAT WE HAVE MANUFACTURE THE ABOVE ITEM AT OUR FACTORY AND HAVE BEEN USED "AZO FREE" DYESTUFFY DURING DYEING OF YERN AND CONFIRM THAT ALL THE GOODS TO BE DELIVERED
                                                    AGAINST THE ABOVE MENTIONED L/C
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name}}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">BENEFICIARY'S STATEMENT</h4>
                                                <p id="dateCertificate">DATE: 08-OCT-22</p>

                                                <br />

                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>INV NO. <b>{{item.invoice_no}}</b></td>
                                                            <td>DATE: <b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO. <b>{{item.lc_contract_no}}</b></td>
                                                            <td>DATE: <b>{{item.contract_issue_date}}</b></td>
                                                        </tr>

                          

                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                                    <td v-if="(i==0)">STLYE NO.</td>
                                                                    <td v-else></td>
                                                                    <td><b>{{po.style}}</b></td>
                                                                    
                                                        </tr>

                                                        <tr>
                                                            <td>QTY</td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>REX REG. NO.:</td>
                                                            <td><b>{{item.decleration_data.rex_no}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    THIS IS TO CERTIFY THAT REX REG. NO. <b>{{item.decleration_data.rex_no}}</b> DATED <b>{{item.decleration_data.rex_date}}</b> FOR THE ITEM OF <b>{{item.po_garment_description.toString()}}</b>, CAT-<b>{{item.cat_no.toString()}}</b> HAS BEEN ISSUED BY THE COMPETENT AUTHORITY IN BANGLADESH AND IT COMPLYES WITH THE
                                                    ORIGIN REQUIREMENTS SPECIFIED FORTHOSE GOODS IN THE GSP CERTIFICATE FOR GOODS EXPORTED TO ITALY
                                                </p>
                                                <br />
                                                <p>WE DECLARE THE FULL VALIDITY OF THE ABOVE MENTIONED REX NUMBER AND THEREFORE THEY COULD BE USED FOR OBTAINING THE DUTY EXEMPTION DURING THE CLEARING OPERATIONS OF GOODS IN ITALY.</p>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">BENEFICIARY'S CERTIFICATE</h4>
                                                <p id="dateCertificate">DATE: 08-OCT-22</p>

                                                <br />

                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>INV NO. <b>{{item.invoice_no}}</b></td>
                                                            <td>DATE: <b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO. <b>{{item.lc_contract_no}}</b></td>
                                                            <td>DATE: <b>{{item.contract_issue_date}}</b></td>
                                                        </tr>
                                            <tr v-for="(po,i) in item.packing_data" :key="i">
                                                          <td v-if="(i==0)">STLYE NO.</td>
                                                          <td v-else></td>
                                                          <td><b>{{po.style}}&nbsp;&nbsp;{{po.style.substring(po.style.length - 2)}}</b></td>
                                                        
                                             </tr>
                                          
<!-- 

                                                        <tr>
                                                            <td>STLYE NO.</td>
                                                            <td>231JEG001-22 OVS-C&nbsp;&nbsp;-C</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>231JEG001-22 OVS-W&nbsp;&nbsp;-W</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>231JEG001-22 OVSIT&nbsp;&nbsp;IT</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>231TRG002-22 OVS-C&nbsp;&nbsp;-C</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>231TRG002-22 OVS-W&nbsp;&nbsp;-W</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>231TRG002-22 OVSIT&nbsp;&nbsp;IT</td>
                                                        </tr> -->
                                                        <tr>
                                                            <td>QTY</td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>VALUE.:</td>
                                                            <td><b>${{item.total_invoice_value}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    WE ARE CONFIRMING THAT THE FOLLOWING SHIPPING DOCUMENTS HAVE BEEN SUBMIITED TO OVS HONG KONG SOURCING LTD. ATLANTA TRADE CENTER HOUSE NO.1 (8TH & 9TH) FLOOR, ROAD NO.1/A SECTOR #4 UTTARA,
                                                    DHAKA-1230 BANGLADESH.
                                                </p>
                                                <br />
                                                <p>
                                                    1.COMMERCIAL INVOICE <br>
                                                    2.PACKING LIST <br>
                                                    3.LOADING LIST <br>
                                                    4.BILL OF LADING<br>
                                                    5.PRODUCER CERTIFICATE<br>
                                                    6.BENEFICIARY'S STATEMENT<br>
                                                    7.BENEFICIARY'S CERTIFICATE <br>
                                                    8.AZO FREE CERTIFICATE<br>
                                                    9.WEIGHT/MEASURMENT<br>
                                                    10.INSPECTION CERTIFICATE<br>
                                                </p>
                                               
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">BENEFICIARY'S CERTIFICATE</h4>
                                                <p id="dateCertificate">DATE: 08-OCT-22</p>

                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>INV NO. <b>{{item.invoice_no}}</b></td>
                                                            <td>DATE: <b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO. <b>{{item.lc_contract_no}}</b></td>
                                                            <td>DATE: <b>{{item.contract_issue_date}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                          <td v-if="(i==0)">STLYE NO.</td>
                                                          <td v-else></td>
                                                          <td><b>{{po.style}}&nbsp;&nbsp;{{po.style.substring(po.style.length - 2)}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>QTY</td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <p>
                                                    WE DO DCLARE THAT ITEM CARDING AS ABOVE REX REG. NO. <b>{{item.decleration_data.rex_no}}</b> DATED <b>{{item.decleration_data.rex_date}}</b> MARKED IN INVOICE, WE HAVE PRODUCE IN BANGLADESH BRING THE YARN FROM BADSHA SPINNINNG LTD. JAMIRDIA, VALUKA,
                                                    MYMENSINGH, BANGLADESH
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">BENEFICIARY'S CERTIFICATE</h4>
                                                <p id="dateCertificate">DATE: 08-OCT-22</p>

                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>INV NO. <b>{{item.invoice_no}}</b></td>
                                                            <td>DATE: <b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO. <b>{{item.lc_contract_no}}</b></td>
                                                            <td>DATE: <b>{{item.contract_issue_date}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                          <td v-if="(i==0)">STLYE NO.</td>
                                                          <td v-else></td>
                                                          <td><b>{{po.style}}&nbsp;&nbsp;{{po.style.substring(po.style.length - 2)}}</b></td>
                                                         </tr>
                                                        <tr>
                                                            <td>QTY</td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    WE DECLARE THAT WE HAVE PRODUCED IN BANGLADESH THE ABOVE MENTIONED ITEM MARKED IN REX REG. NO. <b>{{item.decleration_data.rex_no}}</b> DATED <b>{{item.decleration_data.rex_date}}</b> USING THE FABRIC PRODUCED IN BANGLADESH AT FACTORY PIONNER DENIMS
                                                    LTD. HORITOLA, SHAHPUR BAZAR, MADHABPUR, HOBIGONJ, BANGLADESH AFORESAID EXPORT L/C NO. <br />
                                                    <b>{{item.lc_contract_no}}</b>. DATE: <b>{{item.invoice_date}}</b>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">PRODUCER CERTIFICATE</h4>

                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>INVOICE NO.</td>
                                                            <td>:&nbsp;&nbsp;<b>{{item.invoice_no}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO.</td>
                                                            <td>:&nbsp;&nbsp;<b>{{item.lc_contract_no}}</b></td>
                                                        </tr>
                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                            <td v-if="(i==0)">STLYE NO.</td>
                                                          <td v-else></td>
                                                          <td v-if="(i==0)">:&nbsp;&nbsp;<b>{{po.style}}</b></td>
                                                          <td v-else>&nbsp;&nbsp;&nbsp;<b>{{po.style}}</b></td>
                                                         
                                                          </tr>
                                                        <tr>
                                                            <td>ITEM DESCRIPTION</td>
                                                            <td><b>:&nbsp;&nbsp;{{item.po_garment_description.toString()}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>ITEM FABRICATION</td>
                                                            <td><b>:&nbsp;&nbsp;{{item.po_fabric_description.toString()}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Quantity</td>
                                                            <td>:&nbsp;&nbsp;<b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    THIS IS TO CERTIFY THAT WE HAVE PRODUCED THE ABOVE MENTIONED GOODS/ITEMS/ARTICALE IN OUR OWN FACTORY ESTABLISHED IN BANGLADESH BY USING BANGLADESH ORIGIN FABRICS/YARN UNDER THE ABOVE
                                                    MENTION L/C. THE FINISED GOOD ARE BANGLADESH ORIGIN
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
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
                                                            <td>:&nbsp;&nbsp;LA SPEZIA</td>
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
                                                            <td>:&nbsp;{{item.etd_hub_date}}</td>
                                                            <td>ETA :</td>
                                                            <td>:&nbsp;{{item.eta_feeder}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PROJ.M/VSL:</td>
                                                            <td>: {{item.mother_vessel}}</td>
                                                            <td>Voyage :</td>
                                                            <td><b>:&nbsp;{{item.mother_voyage_no}}W</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>ETD</td>
                                                            <td>:&nbsp;{{item.etd_feeder}}</td>
                                                            <td>ETA-LA SPEZIA :</td>
                                                            <td>:&nbsp;{{item.eta_destination_date}}</td>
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
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Style No</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Order No</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Colour</th>
                                                            <th  style="font-weight: bold; font-size:11px !important;border:1px solid black;">Container No</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Size</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Seal</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Stuffing Date</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Mode</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">PCS</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">CBM</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">CTNS</th>
                                                            <th  style="font-weight: bold; font-size:11px!important;border:1px solid black;">Weight(kgs)</th>
                                                        </tr>

                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                            <td  style="font-weight: bold; font-size:9px !important;border:1px solid black;">{{po.style}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{po.po_no}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;"></td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{item.contianer.container_no}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{item.contianer.size}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{item.contianer.container_sl}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{item.staffing_date}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{item.ship_mode}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{po.qty}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{po.cbm}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{po.carton}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;border:1px solid black;">{{po.net_weight}}</td>
                                                            </tr>
                                                        <tr>
                                                            <td colspan="8"  style="font-weight: bold; font-size:9px!important;;border:1px solid black; text-align: left;">TOTAL</td>

                                                            <td  style="font-weight: bold; font-size:9px!important;;border:1px solid black;">{{totalPCS.toFixed(2)}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;;border:1px solid black;">{{totalCBM.toFixed(2)}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;;border:1px solid black;">{{totalcarton.toFixed(2)}}</td>
                                                            <td  style="font-weight: bold; font-size:9px!important;;border:1px solid black;">{{totalNetWeight.toFixed(2)}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>


                                        <div class="row fixed-a4-height" >
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <table class="table table-borderless subject" style="width: 35%;" >
                                                   
                                                        <tr>
                                                            <td ><b>INVOICE NO.</b></td>
                                                            <td ><b>:&nbsp;&nbsp;{{item.invoice_no}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>DATE</b></td>
                                                            <td><b>:&nbsp;&nbsp;{{item.invoice_date}}</b></td>
                                                        </tr>
                                                   
                                                </table>

                                                <h4 class="text-center">ANTI-MOLD BAGS STATEMENT</h4>
                                                <p class="text-center">TO WHOM MIGNT BE CONCERNED</p>

                                                <br />
                                                <p>
                                                    WE'D LIKE TO HEREBY DECLARE THAT WE ARE NOT ADDING ANY ANTI-MOLD BAGS (DIMETHYL-FUMARATE,SILICA GEL OR OTHER SIMILAR SUBSTANCES) TO THE GOODS WE ARE PRODUCING AND SHIPPING TO OVIESSE SPA
                                                    AND/OR UPIM
                                                </p>
                                            </div>
                                        </div>
                                       

                                        <!-- <div class="content-footer-part">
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
                                                
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Cancel </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0"><i class="fa fa-print"></i> Print</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "antiMoldBagsStatement",
        data() {
            return {
                image_src: "",
                month: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
            };
        },
        props: ["item"],
        created() {
            this.image_src = window.location.origin + this.item.hr_unit_logo;
        },
        computed: {
    totalPCS: function(){
      let sum = 0;
      this.item.packing_data.forEach(function(item) {
         sum += parseFloat(item.qty);
      });

     return sum;
      },
      totalCBM: function(){
      let sum = 0;
      this.item.packing_data.forEach(function(item) {
         sum += parseFloat(item.cbm);
      });

     return sum;
      },
      totalcarton: function(){
      let sum = 0;
      this.item.packing_data.forEach(function(item) {
         sum += parseFloat(item.carton);
      });

     return sum;
      },
      totalNetWeight: function(){
      let sum = 0;
      this.item.packing_data.forEach(function(item) {
         sum += parseFloat(item.net_weight);
      });

     return sum;
      }

     
      },
        methods: {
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
            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/exportEntry/ovs-all-report.css"],
                });

                print.render(document.getElementById("printAntiMoldBagsStatement"));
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
</style>
