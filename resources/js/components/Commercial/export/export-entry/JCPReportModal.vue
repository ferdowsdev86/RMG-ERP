<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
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
                            <input v-if="active_report=='printChmical'" type="date" v-model="date">
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col form-horizontal">
                            <div class="row">
                                <div class="col-md-10">
                                    <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                                        <li class="nav-item">
                                            <a data-toggle="tab" @click="active_report = 'printDVCArea'" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" href="#tab_dvc">DVC</a>
                                        </li>
                                        <li class="nav-item">
                                            <a data-toggle="tab" @click="active_report = 'printUCTVWArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_uctvw">UCTVW</a>
                                        </li>
                                        <li class="nav-item">
                                            <a data-toggle="tab" @click="active_report = 'printFSPIArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_fspi">FSPI</a>
                                        </li>
                                        <li class="nav-item">
                                            <a data-toggle="tab" @click="active_report = 'printLOIArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_loi">LOI</a>
                                        </li>
                                        <li class="nav-item">
                                            <a data-toggle="tab" @click="active_report = 'printChmical'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_chemical">JCP Chemical</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-2 text-right" style="padding-top: 25px;">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print mr-3"
                                        @click="printReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px;"
                                        >
                                    <i class="las la-print"></i>
                                    </button>
                                    <!-- <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel`" target="_blank" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                        </a> -->
                                </div>
                            </div>
                            <hr />
                            <div class="tabbable">
                                <div class="tab-content no-border">
                                    <div id="tab_dvc" class="tab-pane in active">
                                        <div style="width: 100%;" id="printDVCArea">
                                            <table class="table table-borderless custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="10%" style="text-transform: uppercase; text-align: center; position: relative; border-right-style: white;">
                                                            <img :src="image_src+'/assets/commercial/images/jcp.jpg'" width="100" height="30" salt="No Image" style="margin-top: 5px;" />
                                                        </td>
                                                        <td width="80%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                            <h3 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 16px; text-align: center;">J.C. Penney Purchasing LLC</h3>
                                                            <p style="margin: 0; color: black; font-size: 12px; text-align: center;">DOCUMENT VERIFICATION CHECKLIST -All Origins</p>
                                                        </td>
                                                        <td width="10%"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left;font-weight: 600;">
                                                            Supplier Name: GREAT SYNERGY LIMITED.<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left;font-weight: 600;">
                                                            Supplier Number: 764761<br />
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: bottom !important; padding: 5px; float: left; border-top-style: none !important;font-weight: 600;">
                                                            Factory Name: {{item.hr_unit_name}}<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none;font-weight: 600;">
                                                            Factory Number: F18690<br />
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: bottom !important; padding: 5px; float: left; border-top-style: none !important;font-weight: 600;">
                                                            SUB/ Contract Number: {{item.po_info[0]?item.po_info[0].lot_no.split("-")[0]:''}}/{{item.buyer_contract}}
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none;font-weight: 600;">First Sale Supplier? _________YES _________NO</td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left; border-top-style: none !important;font-weight: 600;">
                                                            B/L Number: {{item.bl_no}}<br/>
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none;font-weight: 600;">
                                                            ETD: {{item.vessel_sail?dateFormat(item.vessel_sail):''}} &nbsp;&nbsp;ETA: {{item.eta_destination_date?dateFormat(item.eta_destination_date):''}}<br/>
                                                            Vessel: {{item.mother_vessel}} {{item.mother_voyage_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left; border-top-style: none !important;font-weight: 600;">
                                                            Date Documents Were Sent to Consolidator: {{currentDate()}}<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none !important;font-weight: 600; text-transform: uppercase;">
                                                            CONSOLIDATOR : {{item.ship_company_name}} <br />
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="100%" style="font-weight: bold; margin: 0; color: black; font-size: 13px; border: none !important;">
                                                            Commodity: &nbsp;&nbsp;&nbsp;&nbsp;_____ &nbsp;&nbsp;&nbsp;Women’s&nbsp;&nbsp;&nbsp;&nbsp; _____&nbsp;&nbsp;&nbsp;Men’s &nbsp;&nbsp;&nbsp;&nbsp;_____&nbsp;&nbsp;&nbsp;Children’s
                                                            &nbsp;&nbsp;&nbsp;&nbsp;_____&nbsp;&nbsp;&nbsp;Footwear & Accessories&nbsp;&nbsp;&nbsp;&nbsp; _____&nbsp;&nbsp;&nbsp;Home &nbsp;&nbsp;&nbsp;&nbsp;_____ &nbsp;&nbsp;&nbsp;Toys
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="46%" style="font-weight: bold; margin: 0; color: black; font-size: 12px; text-align: center;"><u style="margin-top: 10px;">TYPE OF DOCUMENT</u></td>
                                                        <th width="4%"><span>INCL</span></th>
                                                        <th width="4%"><span>MISSIN</span></th>
                                                        <td width="46%" style="font-weight: bold; margin: 0; color: black; font-size: 12px; text-align: center;"><u style="margin-top: 10px;">REMARKS/COMMENTS</u></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4" style="font-weight: bold; margin: 0; color: black; font-size: 12px;" class="text-center">DOCUMENTS TO BE PROVIDED BY CONSOLIDATOR TO CUSTOMS BROKER</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight: bold;">BILL OF LADING/SEAWAY BILL</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><i class="arrow right"></i><i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;To be provided by consolidator & include on FTP file to broke</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight: bold;">LOGISTICS ORIGIN CHARGES DEBIT NOTE</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><i class="arrow right"></i><i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;To be provided by consolidator & include on FTP file to broke</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4" style="font-weight: bold; margin: 0; color: black; font-size: 12px;" class="text-center">DOCUMENTS TO BE PROVIDED BY SUPPLIERS TO CONSOLIDATOR</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <span style="font-weight: bold;">INVOICE: {{item.invoice_no}}</span><br />
                                                            Manual invoices must include complete description and HTS<br />
                                                            Classification
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;Unless exempt by JCPPL, Seller’s invoice to JCPPL must be XML <br />
                                                            &nbsp;&nbsp;approved format and include required certifications such as <br />
                                                            &nbsp;&nbsp;Manufacturer’s Certificate, VGM Declaration etc.
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight: bold;">FIRST SALE INVOICE</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;Only required for First Sale suppliers</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight: bold;">FIRST SALE PROFORMA INVOICE</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;Only required for First Sale suppliers</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight: bold;">
                                                            COST VALUE SUMMARY SHEET (CVSS) / <br />
                                                            TRANSACTION VALUE WORKSHEET (TVW)
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;Only required for First Sale suppliers</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <span style="font-weight: bold;">TOY SUPPLIERS</span> <br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Commercial Invoice<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Packing List<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> JCPPL Contract<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Children’s Product Certificate (CPC). Also known as <br />
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;General Conformity Certificate (GCC)<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Inspection certificate or waiver<br />
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight: bold;">INTERNATIONAL FOOTWEAR INVOICE (IFI)</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><i class="fa fa-caret-right" aria-hidden="true"></i>&nbsp;Only for footwear merchandise</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <span style="font-weight: bold;">DOCUMENTATION REQUIREMENTS</span><br />
                                                            <span style="font-weight: bold;">
                                                            For specific special programs and Free Trade Agreement <br />
                                                            countries.<br />
                                                            </span>
                                                            <span style="font-weight: bold;"><u>Scanned Copies Acceptable:</u><br /></span>
                                                            <span style="font-weight: bold;"><i class="fa fa-caret-right" aria-hidden="true"></i> GSP DECLARATION WITH COST SHEET</span><br />
                                                            <span style="font-weight: bold;"><i class="fa fa-caret-right" aria-hidden="true"></i> QIZ-QUALIFIED INDUSTRIAL ZONES</span> (Jordan, Egypt, Israel)<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Costing Sheet<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> QIZ Declaration<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> QIZ Statement Of Prod Approval<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Document Retention Affidavit<br />
                                                            <span style="font-weight: bold;">
                                                            The following programs may require Certificates & Affidavits <br />
                                                            noted below: AFRICA (AGOA), SINGAPORE, JORDAN,<br />
                                                            BAHRAIN, OMAN, MOROCCO, AUSTRALIA, CAFTA- (Central <br />
                                                            America), USMCA-(U.S./Mexico/Canada), HOPE (Haiti), Peru <br />
                                                            FTA:
                                                            </span>
                                                            <br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Certifícate Of Origin<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Costing Worksheets where applicable<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Supp. Affidavit Fabrics<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Fabric Mfg. Affidavit<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Supplier Affidavit Thread<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Trim Mfg. Affidavit Thread<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Supplier Affidavit Yarn<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Yarn Mfg. Affidavit<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Doc Retention Affidavit
                                                            <br />
                                                            <span style="font-weight: bold;">ALL Visa Countries :</span> copy of Visa must be emailed to : <br />
                                                            <u>jcparrival@expeditors.com.</u>
                                                            <br />
                                                            <span style="font-weight: bold;">Send Original Visas to</span><br />
                                                            <span style="font-weight: bold;">JCP Customs Sr. Manager – Attn : Brian Wolfrum</span><br />
                                                            3355 Blackburn St., Apt. 7203<br />
                                                            Dallas, Texas - 75204 <br />
                                                            <span style="font-weight: bold;"><u>Original documents</u> MUST be pouched to broker</span><br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Mexico : Tariff Preference Level (TPL) Certificate<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Haïti : Visa<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important;" class="fa fa-circle-thin" aria-hidden="true"></i> Dominicain República : CAFTA 2-1 Certificate
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="tab_uctvw" class="tab-pane">
                                        <div style="width: 100%;" id="printUCTVWArea">
                                            <div class="row fixed-a4-height">
                                                <div class="col">
                                                    <table class="table table-borderless custom-table" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td width="100%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                                    <h3 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 12px; text-align: center;">{{item.hr_unit_name}}</h3>
                                                                    <p style="margin: 0; color: black; font-size: 10px; text-align: center;">U.S. CUSTOMS "TRANSACTION VALUE" WORKSHEET</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-bordered custom-table" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <b>SELLER NAME & ADDRESS:</b>
                                                                </td>
                                                                <td style="text-transform: uppercase;"><strong>Invoice No :</strong> {{item.invoice_no}} <strong>Date :</strong> <span style="text-transform: uppercase;">{{item.invoice_date?dateFormat(item.invoice_date):''}}</span></td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    {{item.hr_unit_name}}<br />
                                                                    {{item.hr_unit_address}}
                                                                </td>
                                                                <td>
                                                                    <strong>CONTRACT NO :</strong> {{item.lc_contract_no}} <strong>DATE :</strong> <span style="text-transform: uppercase;">{{item.contract_issue_date?dateFormat(item.contract_issue_date):''}}</span> <br />
                                                                    &nbsp;
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <b>BUYER NAME AND & ADDRESS:</b>
                                                                </td>
                                                                <td>
                                                                    <b>ULTIMATE CONSIGNEE NAME AND & ADDRESS:</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    GREAT SYNERGY LIMITED <br />
                                                                    SUITE 904-05, HING YIP COMMERCIAL CENTRE, <br />
                                                                    280 DES VOEUX ROAD CENTRAL, HONG KONG.
                                                                </td>
                                                                <td>
                                                                    <!-- {{item.b_address}} <br /> -->
                                                                    <span v-html="item.address"></span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <b>PORT OF LADING: CHITTAGONG, BANGLADESH.</b>
                                                                </td>
                                                                <td>
                                                                    <b style="text-transform: uppercase;">FINAL DESTINATION: {{ item.port_name }}</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <b style="text-transform: uppercase;">CARRIER: {{ item.ship_company_name}}</b>
                                                                </td>
                                                                <td>
                                                                    <b style="text-transform: uppercase;">SAILING ON OR ABOUT: {{item.vessel_sail?dateFormat(item.vessel_sail):''}}</b>
                                                                </td>
                                                            </tr>
                                                            <tr style="border-bottom-style: none !important;">
                                                                <td style="border-bottom-style: none !important;">
                                                                    DESCRIPTION OF GOODS : <br />
                                                                    JCP ORDER NUMBER : <br />
                                                                    JCP STYLE NUMBER : <br />
                                                                    QUANTITY : <br />
                                                                    COUNTRY OF ORIGIN :
                                                                </td>
                                                                <td style="border-bottom-style: none !important;">
                                                                    {{Object.values(item.po_garment_description).toString()}} <br />
                                                                    {{item.order_code }} <br />
                                                                    {{Object.values(item.po_stl_no).toString()}} <br />
                                                                    {{item.total_invoice_qty}} PCS <br />
                                                                    BANGLADESH
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-bordered custom-table" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td>COST BREAKDOWN</td>
                                                                <td class="text-center">VALUE PER PCS</td>
                                                                <td class="text-center">TOTAL PCS</td>
                                                            </tr>
                                                            <template v-for="(cost,i) in us_transaction_value">
                                                                <tr :key="'fabric-assist-'+i">
                                                                    <td>FABRIC ASSIST</td>
                                                                    <td style="text-align: right !important;">
                                                                        <template v-if="cost.editable">
                                                                            <input type="number" class="form-control" v-model="cost.fabric_assist" @input="calculateTotal" style="text-align: right !important;" />
                                                                        </template>
                                                                        <template v-else>
                                                                            ${{cost.fabric_assist }}
                                                                        </template>
                                                                    </td>
                                                                    <td rowspan="5" style="text-align: center;">
                                                                        <template v-if="cost.editable">
                                                                            <input type="number" class="form-control" v-model="cost.total_pcs" @input="calculateTotal" style="text-align: center !important;" />
                                                                        </template>
                                                                        <template v-else>
                                                                            <br />
                                                                            <span id="totalpcs">{{cost.total_pcs}} PCS</span>
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr :key="'accessories-assist-'+i">
                                                                    <td>ACCESSORIES ASSIST</td>
                                                                    <td style="text-align: right !important;">
                                                                        <template v-if="cost.editable">
                                                                            <input type="number" class="form-control" v-model="cost.accessories_assist" @input="calculateTotal" style="text-align: right !important;" />
                                                                        </template>
                                                                        <template v-else>
                                                                            ${{cost.accessories_assist }}
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr :key="'hanger-cost-'+i">
                                                                    <td>HANGER COST</td>
                                                                    <td style="text-align: right !important;">
                                                                        <template v-if="cost.editable">
                                                                            <input type="number" class="form-control" v-model="cost.hanger_cost" @input="calculateTotal" style="text-align: right !important;" />
                                                                        </template>
                                                                        <template v-else>
                                                                            ${{cost.hanger_cost}}
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr :key="'processing-assist-'+i">
                                                                    <td>PROCESSING ASSIST</td>
                                                                    <td style="text-align: right !important;">
                                                                        <template v-if="cost.editable">
                                                                            <input type="number" class="form-control" v-model="cost.processing_assist" @input="calculateTotal" style="text-align: right !important;" />
                                                                        </template>
                                                                        <template v-else>
                                                                            ${{cost.processing_assist }}
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr :key="'cmp-assist'+i">
                                                                    <td>CMP ASSIST</td>
                                                                    <td style="text-align: right !important;">
                                                                        <template v-if="cost.editable">
                                                                            <input type="number" class="form-control" v-model="cost.cmp_assist" @input="calculateTotal" style="text-align: right !important;" />
                                                                        </template>
                                                                        <template v-else>
                                                                            ${{cost.cmp_assist }}
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr :key="'total-value-'+i">
                                                                    <td>
                                                                        <button v-if="!cost.editable" style="font-size: small;" type="button" class="btn btn-primary btn-sm print-hide mr-3" @click="cost.editable = true">
                                                                        <i class="fa fa-edit"></i>
                                                                        </button>
                                                                        <button v-else type="button" style="font-size: small;" class="btn btn-primary btn-sm print-hide mr-3" @click="cost.editable = false">
                                                                        <i class="fa fa-check"></i>
                                                                        </button>
                                                                        <button v-if="i !== 0" type="button" style="font-size: small;" class="btn btn-danger btn-sm print-hide" @click="removeTransactionValue(i)">
                                                                        <i class="fa fa-minus-square"></i>
                                                                        </button>
                                                                        TOTAL FIRST SALE PRICE PER PCS
                                                                    </td>
                                                                    <td style="text-align: right !important;">${{parseFloat(cost.total_value_per_pcs).toFixed(2)}}</td>
                                                                    <td style="text-align: right !important;">${{parseFloat(cost.total_first_sales_price_per_pcs).toFixed(2)}}</td>
                                                                </tr>
                                                                <tr :key="'blank-'+i">
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                            </template>
                                                            <tr>
                                                                <td colspan="2">
                                                                    <button type="button" style="float: left; font-size: small;" class="btn btn-success btn-sm print-hide" @click="addTransactionValue">
                                                                    <i class="fa fa-plus-square"></i>
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        style="font-size: small;"
                                                                        :disabled="us_transaction_value.length > 0 ? false : true"
                                                                        class="btn btn-primary btn-sm print-hide ml-3"
                                                                        @click="saveTransactionValue"
                                                                        >
                                                                    Save
                                                                    </button>
                                                                    &nbsp; GRAND TOTAL TO BE DECLARED TO U.S. CUSTOMS
                                                                </td>
                                                                <td style="text-align: right !important;">${{grand_total? parseFloat(grand_total).toFixed(2):0 }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="4">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="4" style="text-transform: uppercase;">GRAND TOTAL : {{grand_total_word}}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-borderless custom-table mt-1" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td width="20%" style="text-transform: uppercase; text-align: center; position: relative;"></td>
                                                                <td width="80%" style="text-transform: uppercase; text-align: left; position: relative;">
                                                                    <b>THIS TRANSACTION VALUE WORKSHEET SHOULD ACCOMPANY</b><br />
                                                                    {{item.hr_unit_name}}<br />
                                                                    <b>INVOICE AND WILL BE USED FOR U.S. CUSTOMS DECLARATION PURPOSE ONLY</b>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="tab_fspi" class="tab-pane">
                                        <div style="width: 100%;" id="printFSPIArea">
                                            <div class="row fixed-a4-height">
                                                <div class="col">
                                                    <table class="table table-borderless custom-table" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td width="100%" style="padding-bottom: 10px;font-weight: bold;" colspan="3"><em>For U.S. Customs Entry Only</em></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="10%">&nbsp;</td>
                                                                <td width="80%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                                    <h3 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 16px; text-align: center;">FIRST SALE PRO FORMA COMMERCIAL INVOICE</h3>
                                                                </td>
                                                                <td width="10%">
                                                                    <button class="btn btn-sm btn-primary hidden-print" v-if="display_pci_details_form" @click="savePciDetailsForm()">
                                                                    <i class="las la-save"></i> Save
                                                                    </button>
                                                                    <button class="btn btn-sm btn-success hidden-print" v-else @click="displayPciDetailsForm()">
                                                                    <i class="las la-edit"></i> Edit
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <br />
                                                    <table class="table table-borderless custom-table" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <b>SELLER NAME & ADDRESS:</b>
                                                                </td>
                                                                <td><b>Invoice No : {{item.invoice_no}} Date : <span style="text-transform: uppercase;">{{item.invoice_date?dateFormat(item.invoice_date):''}}</span></b></td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    {{item.hr_unit_name}}<br />
                                                                    {{item.hr_unit_address}}
                                                                </td>
                                                                <td>
                                                                    <b>CONTRACT NO : {{item.lc_contract_no}} DATED : <span style="text-transform: uppercase;">{{item.contract_issue_date?dateFormat(item.contract_issue_date):''}}</span> <br />
                                                                    <br />
                                                                    SUB# {{item.po_info[0]?item.po_info[0].lot_no.split("-")[0]:''}}/{{item.buyer_contract}}</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <br />
                                                                    &nbsp;<br />
                                                                    <b>BUYER NAME AND & ADDRESS:</b>
                                                                </td>
                                                                <td>
                                                                    <br />
                                                                    &nbsp;<br />
                                                                    <b>ULTIMATE CONSIGNEE NAME AND & ADDRESS:</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    GREAT SYNERGY LIMITED <br />
                                                                    SUITE 904-05, HING YIP COMMERCIAL CENTRE, <br />
                                                                    280 DES VOEUX ROAD CENTRAL, HONG KONG.
                                                                </td>
                                                                <td>
                                                                    <!-- {{item.b_address}} <br /> -->
                                                                    <span v-html="item.address"></span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <br />
                                                                    &nbsp; <br />
                                                                    <b>PORT OF LADING: CHITTAGONG, BANGLADESH.</b>
                                                                </td>
                                                                <td>
                                                                    <br />
                                                                    &nbsp; <br />
                                                                    <b style="text-transform: uppercase;">FINAL DESTINATION: {{ item.port_name }}</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <b style="text-transform: uppercase;">CARRIER: {{ item.ship_company_name}}</b>
                                                                </td>
                                                                <td>
                                                                    <b style="text-transform: uppercase;">SAILING ON OR ABOUT: {{item.vessel_sail?dateFormat(item.vessel_sail):''}}</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <b style="text-transform: uppercase;">
                                                                    PORT OF ENTRY : {{item.port_name}} <br />
                                                                    SHIPMENT MODE: BY SEA
                                                                    </b>
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p style="margin: 0; color: black; font-weight: bold; font-size: 6pt; text-align: center !important; font-style: italic !important;">
                                                        "Subject merchandise can only be sent to the United States"
                                                    </p>
                                                    <table class="table table-bordered text-center custom-table" style="width: 100%;">
                                                        <thead>
                                                            <tr v-if="display_pci_details_form" class="bg-primary">
                                                                <td width="10%"></td>
                                                                <td width="10%"></td>
                                                                <td width="10%"></td>
                                                                <td width="10%"></td>
                                                                <td width="10%">
                                                                    <input type="text" class="form-control" style="background-color: white;" v-model="details_garment_description" >
                                                                    <input type="text" class="form-control" style="background-color: white;" v-model="details_other_description" >
                                                                </td>
                                                                <td width="10%">
                                                                    <input type="text" class="form-control" style="background-color: white;" v-model="details_hs_code">
                                                                    <input type="text" class="form-control" style="background-color: white;" v-model="details_other_description_hs_code">
                                                                </td>
                                                                <td width="10%"></td>
                                                                <td width="10%"></td>
                                                                <td width="10%">
                                                                    <input type="text" class="form-control" style="background-color: white;" v-model="details_unit_price" @input="calculateAllExtended()">
                                                                </td>
                                                                <td width="10%"><input type="text" class="form-control d-none" style="background-color: white;" v-model="details_value"></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    JCPPC <br />
                                                                    CONTRACT#:
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    SEQ#
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    SUB/LOT#
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    JCPPC ORDER
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    DESCRIPTION OF GOODS
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    HTS #
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    C/O
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    QTY
                                                                </td>
                                                                <td width="10%" style="vertical-align:top;background-color: blue !important; text-align: center !important; color: white !important; font-weight: bold !important;">
                                                                    TTL FIRST SALE <br />
                                                                    UNIT PRICE PER PIECE <br />
                                                                    ($USD)
                                                                </td>
                                                                <td width="10%" style="ertical-align:top;background-color: blue; text-align: center; color: white; font-weight: bold;">
                                                                    EXTENDED ($USD)
                                                                </td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-for="(po,i) in $parent.viewJCPReportData.pci_details.details" >
                                                                <tr :key="i" :style="display_pci_details_form ? 'height: 90.40px;' : ''">
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'border-bottom: 1px solid white;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].buyer_contract">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.buyer_contract }}
                                                                        </template>
                                                                        <button class="btn btn-sm btn-danger mt-2" style="padding: 0;" v-if="display_pci_details_form" @click="removePciRow(i)">
                                                                        <i class="las la-times" style="font-size: 30px;"></i>
                                                                        </button>
                                                                    </td>
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'border-bottom: 1px solid white;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].sl_no">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.sl_no }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'border-bottom: 1px solid white;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].lot_no">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.lot_no }}
                                                                        </template>
                                                                        <!-- {{po.lot_no?po.lot_no.split("-")[1]:''}} <br />
                                                                            &nbsp; <br />
                                                                            &nbsp; -->
                                                                    </td>
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'border-bottom: 1px solid white;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].po_no">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.po_no }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'padding-bottom: 20px !important;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <textarea type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].garment_description"></textarea>
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.garment_description }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].hs_code">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.hs_code }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'border-bottom: 1px solid white;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].co">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.co }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%" :style="(details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description) ? 'border-bottom: 1px solid white;' : ''">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].inv_qty" @input="calculateTotalForDetailsRow(i)">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.inv_qty }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%" style="text-align: right !important;" >
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="item.pci_details.details[i].unit_price"  @input="calculateTotalForDetailsRow(i)">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{ currencyFormat(po.unit_price, $parent.viewJCPReportData.pci_details.currency.name) }}
                                                                        </template>
                                                                    </td>
                                                                    <td width="10%" style="text-align: right !important;" >
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].value">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{ currencyFormat(po.value, $parent.viewJCPReportData.pci_details.currency.name) }}
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr v-if="details_garment_description || $parent.viewJCPReportData.pci_details.details[i].details.garment_description">
                                                                    <td class="brtpn" style="border-top: 1px solid white;" :style="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description ? 'border-bottom: 1px solid white;' : ''">
                                                                        <!-- <button class="btn btn-sm btn-danger" style="padding: 0;" v-if="display_pci_details_form" @click="removePciRow(i)">
                                                                            <i class="las la-times" style="font-size: 30px;"></i>
                                                                            </button> -->
                                                                    </td>
                                                                    <td class="brtpn" style="border-top: 1px solid white;" :style="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description ? 'border-bottom: 1px solid white;' : ''"></td>
                                                                    <td  class="brtpn" style="border-top: 1px solid white;" :style="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description ? 'border-bottom: 1px solid white;' : ''"></td>
                                                                    <td  class="brtpn" style="border-top: 1px solid white;" :style="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description ? 'border-bottom: 1px solid white;' : ''"></td>
                                                                    <td  class="brtpn" style="border-top: 1px solid white;">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].details.garment_description">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.details.garment_description }}
                                                                        </template>
                                                                    </td>
                                                                    <td  class="brtpn" style="border-top: 1px solid white;">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].details.hs_code">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.details.hs_code }}
                                                                        </template>
                                                                    </td>
                                                                    <td  class="brtpn" style="border-top: 1px solid white;" :style="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description ? 'border-bottom: 1px solid white;' : ''"></td>
                                                                    <td  class="brtpn" style="border-top: 1px solid white;" :style="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description ? 'border-bottom: 1px solid white;' : ''"></td>
                                                                    <td class="text-right" style="text-align: right !important;">
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].details.unit_price" @input="calculateExtended(i)">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{ currencyFormat(po.details.unit_price, $parent.viewJCPReportData.pci_details.currency.name) }}
                                                                        </template>
                                                                    </td>
                                                                    <td class="text-right" style=" text-align: right !important;" >
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].details.value" readonly>
                                                                        </template>
                                                                        <template v-else>
                                                                            {{ currencyFormat(po.details.value, $parent.viewJCPReportData.pci_details.currency.name) }}
                                                                        </template>
                                                                    </td>
                                                                </tr>
                                                                <tr v-if="details_other_description || $parent.viewJCPReportData.pci_details.details[i].details.other_description">
                                                                    <td class="brtpn" style="border-top: 1px solid white;">
                                                                        <!-- <button class="btn btn-sm btn-danger" style="padding: 0;" v-if="display_pci_details_form" @click="removePciRow(i)">
                                                                            <i class="las la-times" style="font-size: 30px;"></i>
                                                                            </button> -->
                                                                    </td>
                                                                    <td class="brtpn" style="border-top: 1px solid white;"></td>
                                                                    <td class="brtpn" style="border-top: 1px solid white;"></td>
                                                                    <td class="brtpn" style="border-top: 1px solid white;"></td>
                                                                    <td>
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].details.other_description">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.details.other_description }}
                                                                        </template>
                                                                    </td>
                                                                    <td>
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" v-model="$parent.viewJCPReportData.pci_details.details[i].details.other_description_hs_code">
                                                                        </template>
                                                                        <template v-else>
                                                                            {{po.details.other_description_hs_code }}
                                                                        </template>
                                                                    </td>
                                                                    <td class="brtpn" style="border-top: 1px solid white;"></td>
                                                                    <td class="brtpn" style="border-top: 1px solid white;"></td>
                                                                    <td class="text-right" style="text-align: right !important;"></td>
                                                                    <td class="text-right" style="text-align: right !important;">
                                                                        $0.00
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <tr>
                                                                <td>
                                                                    <button class="btn btn-sm btn-success" style="padding: 0;" v-if="display_pci_details_form" @click="addBlankPciRow()">
                                                                    <i class="las la-plus" style="font-size: 30px;"></i>
                                                                    </button>
                                                                </td>
                                                                <td colspan="6"></td>
                                                                <td>{{ $parent.viewJCPReportData.pci_details.details.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.inv_qty); }, 0) }}</td>
                                                                <td>GRAND TOTAL (USD):</td>
                                                                <td style="text-align: right !important;">
                                                                    {{
                                                                    currencyFormat(
                                                                    $parent.viewJCPReportData.pci_details.details.reduce((accumulator, currentValue) => {
                                                                    return accumulator + parseFloat(currentValue.value);
                                                                    }, 0)
                                                                    +
                                                                    this.$parent.viewJCPReportData.pci_details.details.reduce((sum, detail) => {
                                                                    return sum + (parseFloat(detail.details.value) || 0);
                                                                    }, 0),
                                                                    $parent.viewJCPReportData.pci_details.currency.name
                                                                    )
                                                                    }}
                                                                </td>
                                                            </tr>
                                                            <tr style="border: none !important;">
                                                                <td colspan="9" style="text-align: right !important; border: none !important; font-weight: bold; font-style: italic !important;">
                                                                    TOTAL FOR U.S. CUSTOMS ENTRY PURPOSES ($USD)
                                                                </td>
                                                                <td style="text-align: right !important; border: none !important; font-weight: bold; font-style: italic !important;">{{
                                                                    currencyFormat(
                                                                    $parent.viewJCPReportData.pci_details.details.reduce((accumulator, currentValue) => {
                                                                    return accumulator + parseFloat(currentValue.value);
                                                                    }, 0)
                                                                    +
                                                                    this.$parent.viewJCPReportData.pci_details.details.reduce((sum, detail) => {
                                                                    return sum + (parseFloat(detail.details.value) || 0);
                                                                    }, 0),
                                                                    $parent.viewJCPReportData.pci_details.currency.name
                                                                    )
                                                                    }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-borderless custom-table mt-1" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="2">
                                                                    <p style="font-weight: bold;">
                                                                        <span>TOTAL # OF CARTONS: </span>
                                                                        <template v-if="display_pci_details_form">
                                                                            <input type="text" class="form-control" style="width: 100px" v-model="$parent.viewJCPReportData.pci_details.total_ctn_qty">
                                                                        </template>
                                                                        <template v-else>{{ $parent.viewJCPReportData.pci_details.total_ctn_qty }}</template>
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2">
                                                                    <p style="font-weight: bold; margin-bottom: 0 !important;">REMARKS:</p>
                                                                    <p style="text-align: center !important; font-size: 6pt; font-weight: bold; margin-top: 0 !important; font-style: italic !important;">
                                                                        "The term of sale stated above means that seller will transfer risk of loss and title to buyer at the later of 24 hours after lading or receipt from the freight
                                                                        forwarder of notice that the goods have been received and are in exportable condition for ocean shipments, or when the flight enters international air space for air
                                                                        shipments"
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td width="80%" style="text-align: right !important;"></td>
                                                                <td style="text-align: right !important;" width="20%">
                                                                    <p style="font-weight: bold; text-align: left !important;">SIGNED BY:</p>
                                                                    <p>
                                                                        <img v-if="parseInt(item.hr_unit_id) === 1" style="width:200px;height: auto !important;margin: 5px 0;" :src="image_src+'/assets/commercial/images/signature/mbm_zahead.png'">
                                                                        <img v-if="parseInt(item.hr_unit_id) === 2" style="width:200px;height: auto !important;margin: 5px 0;" :src="image_src+'/assets/commercial/images/signature/ceil_zahead.png'">
                                                                        <img v-if="parseInt(item.hr_unit_id) === 3" style="width:200px;height: auto !important;margin: 5px 0;" :src="image_src+'/assets/commercial/images/signature/aql_zahead.png'">
                                                                    </p>
                                                                    <p class="bt-1" style="margin-bottom: 5px; font-size: 8pt;"><b>AUTHORIZED SIGNATORY & DATE</b></p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-borderless custom-table mt-1" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td width="20%" style="text-transform: uppercase; text-align: center; position: relative;"></td>
                                                                <td width="80%" style="text-transform: uppercase; text-align: left; position: relative;">
                                                                    <b>THIS INVOICE VALUE WORKSHEET SHOULD ACCOMPANY</b><br />
                                                                    {{item.hr_unit_name}}<br />
                                                                    <b>CVSS OR TVWS AND WILL BE USED FOR U.S. CUSTOMS DECLARATION PURPOSE ONLY</b>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="tab_loi" class="tab-pane">
                                        <div class="col-md-12 text-center">
                                            <button type="button" class="btn btn-sm mr-3" :class="value === loi_type ? 'btn-success' : 'btn-outline-success'" v-for="value in loi_types" :key="value" @click="loi_type=value">{{ value }}</button>
                                        
                                        </div>
                                        <div style="width: 100%;" id="printLOIArea">
                                            
                                            <template v-if="loi_type === 'MAERSK'">
                                                <div class="letter-pad-bg" :style="`background-image: url('${image_src+bg_images[Number(item.hr_unit_id)]}')`"
                                                    style="width: 100%;background-size: cover;background-repeat: no-repeat;">
                                                    <div class="fixed-a4-height" style="width:90%;margin: 0 auto; background: transparent;">
                                                        <table class="table table-borderless table-sm" style="width:100%;">

                                                            <tbody class="report-content">
                                                                <tr>
                                                                    <td style="width: 80%;vertical-align: top;" colspan="2">
                                                                        <p> To :<br></p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;">
                                                                        <p>Date: {{ item.today_date }}</p>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 1000%;" colspan="3">
                                                                        <p>
                                                                            MAERSK A/S and their agents, servants and subcontractors.<br>
                                                                            And<br>
                                                                            MAERSK BANGLADESH LTD. and their agents, servants and subcontractors.<br><br>
                                                                            <b style="text-decoration: underline;">Subject : Letter Of Indemnity to Release Cargo without presentation of Original BL.</b><br>
                                                                        </p>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">Vessel/Voy</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: {{ item.mother_vessel }} {{ item.mother_voyage_no }}</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">POD</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: SAVANNAH</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">FINAL DEST</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: SAVANNAH</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">COMMODITY</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: {{ item.item }}</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">BILL OF LADING</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: {{ item.bl_no }}</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">CNTR NUMBER/SIZE</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: {{ item.containers }}</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 30%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">PLACE OF ISSUE</p>
                                                                    </td>
                                                                    <td style="width: 50%;vertical-align: top;">
                                                                        <p style="margin: 0px !important;">: DHAKA, BANGLADESH</p>
                                                                    </td>
                                                                    <td style="width: 20%;text-align: right;vertical-align: top;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="3" style="width: 100%;">
                                                                        <p style="text-align: justify;margin: 0;">
                                                                            <br>
                                                                            Dear Sirs,<br><br>
                                                                            Would like advise you that aforementioned Bill of Lading cargo shipped on the Vessel ({{ item.bl_no }}) by us is due to release to our valued buyer
                                                                            “J. C. Penney LLC” at 6501 Legacy Drive, Plano Texas USA but the bill of lading has not arrived at destination yet. As we, (<span style="text-transform: uppercase;">{{item.hr_unit_name}}</span>),
                                                                            have full confidence payments against these BLs will be received hereby request you to deliver the said Goods to “J. C. Penney Purchasing Corporation”
                                                                            at 6501 Legacy Drive, Plano Texas USA without presentation of the original bill of lading at destination. Unless otherwise provided herein,
                                                                            capitalized terms used herein without definition shall have the meaning given to them in the Bill of Lading.
                                                                            <br><br>
                                                                            In consideration of your complying with the Request, we hereby agree as follows: -
                                                                            <br><br>
                                                                            1. To indemnify you, your servants and agents and to hold all of you harmless in respect of any liability, loss, damage or expense of whatsoever nature which you may sustain by reason of delivering the Goods in accordance with the Request.
                                                                            <br><br>
                                                                            2. In the event of any proceedings being commenced against you or any of your servants or agents by reason of delivering the Goods in accordance with the Request, to provide you or them on demand with sufficient funds to defend the same.
                                                                            <br><br>
                                                                            3. If, in connection with the delivery of the Goods, the Vessel, or any other vessel or property in the same or associated ownership, management or control, should be arrested or detained or should the arrest or detention thereof be threatened, or should there be any interference in the use or trading of the vessel (whether by virtue of a caveat being entered on the ship's registry or otherwise howsoever), to provide on demand such bail or other security as may be required to prevent such arrest or detention or to secure the release of such vessel or property or to remove such interference and to indemnify you in respect of any liability, loss, damage or expense caused by such arrest or detention or threatened arrest or detention or such interference, whether or not such arrest or detention or threatened arrest or detention or such interference may be justified.
                                                                            <br><br>
                                                                            4. As soon as all original bills of lading for the Goods shall have come into our possession, to deliver the same to you, or otherwise to cause all original bills of lading to be delivered to you, whereupon our liability hereunder shall cease.
                                                                            <br><br>
                                                                            5. The liability of each and every person under this indemnity shall be joint and several and shall not be conditional upon your proceeding first against any person, whether or not such person is party to or liable under this indemnity.
                                                                            
                                                                        </p>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                           
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="letter-pad-bg" :style="`background-image: url('${image_src+bg_images[Number(item.hr_unit_id)]}')`"
                                                    style="width: 100%;background-size: cover;background-repeat: no-repeat;">
                                                    <div class="fixed-a4-height page-break-before" style="width:90%;margin: 0 auto; background: transparent;">
                                                        <table class="table table-borderless table-sm" style="width:100%;">

                                                            <tbody class="report-content">
                                                                
                                                                <tr>
                                                                    <td colspan="3" style="width: 100%;">
                                                                        
                                                                        <p style="page-break-before:always;margin: 0;text-align: justify;">
                                                                            6. This indemnity shall be governed by and construed in accordance with Laws of Bangladesh and each and every person liable under this indemnity shall at your request submit to the jurisdiction of the Competent Court of the People’s Republic of Bangladesh.
                                                                            <br><br>
                                                                            7. Each of the persons signing this indemnity represents, warrants and guarantees that he/she has full and proper legal authority to do so on behalf of the party for whom he/she signs.
                                                                            <br><br>
                                                                            <br><br>
                                                                            <br><br>
                                                                            Yours faithfully,<br><br>
                                                                            <img v-if="parseInt(item.hr_unit_id) === 1" style="width:200px;height: auto !important;" :src="image_src+'/assets/commercial/images/signature/mbm_zahead.png'">
                                                                            <img v-if="parseInt(item.hr_unit_id) === 2" style="width:200px;height: auto !important;" :src="image_src+'/assets/commercial/images/signature/ceil_zahead.png'">
                                                                            <img v-if="parseInt(item.hr_unit_id) === 3" style="width:200px;height: auto !important;" :src="image_src+'/assets/commercial/images/signature/aql_zahead.png'">
                                                                        </p>
                                                                        <br>
                                                                        <br>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                           
                                                        </table>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else-if="loi_type === 'MSC'">
                                                <div class="letter-pad-bg" :style="`background-image: url('${image_src+bg_images[Number(item.hr_unit_id)]}')`"
                                                
                                                :class="parseInt(item.hr_unit_id) == 1 ? 'mbm_letter-pad-bg' : parseInt(item.hr_unit_id) == 2 ? 'ceil_letter-pad-bg' : 'aql_letter-pad-bg'"
                                                    style="width: 100%;background-size: cover;background-repeat: no-repeat;">
                                                    <div class="fixed-a4-height" style="width:90%;margin: 0 auto; background: transparent;">
                                                        <table class="table table-borderless table-sm" style="width:100%;">
                                                            <tbody class="report-content">
                                                                <p style="margin-bottom: 5px;">Date: {{ item.today_date }} </p>
                                                                <p  style="margin-bottom: 10px;">
                                                                    To :<br> 
                                                                    MSC MEDITERRANEAN SHIPPING COMPANY BANGLADESH LTD.<br> 
                                                                    26/1 HR Bhaban Kakrail Dhaka <br> Dhaka – 1000, Bangladesh.
                                                                </p>
                                                                <p  style="margin-bottom: 10px;font-weight: bold;">
                                                                    REQUEST FOR TELEX RELEASE
                                                                </p>
                                                                <p style="margin-bottom: 10px;">
                                                                    FDR VSL/VOY: {{ item.feeder_vessel }} {{ item.feeder_voyage_no }} <br> 
                                                                    M.V. /VOY: {{ item.mother_vessel }} {{ item.mother_voyage_no }} <br> 
                                                                    Port of Loading: <span style="text-transform: uppercase;">{{ item.port_of_loading }}</span><br> 
                                                                    Port of Discharge: <span style="text-transform: uppercase;">{{ item.port_name }}</span><br> 
                                                                    Place of Delivery: <span style="text-transform: uppercase;">{{ item.port_name }}</span><br> 
                                                                    M.B/L No.: {{ item.bl_no }} <br> 
                                                                    Container No.: {{ item.container_no }} <br> 
                                                                    Cargo: {{ item.total_ctn_qty }} CTN <br> 
                                                                    Weight: {{ item.total_gross_weight }} GRW
                                                                </p>
                                                                <p style="margin-bottom: 10px;">Dear Sir,</p>
                                                                <p style="text-align: justify;">

                                                                    We confirm and hereby authorize a telex release of the above-mentioned container(s)/cargo for which we surrender original Bill of Lading to you to release the containers/cargo to:
                                                                </p>
                                                                
                                                                <h5 style="font-weight: bold;"> JC PENNEY PURCHASING LLC<br> 6501 LEGACY DRIVE.<br> 
                                                                    PLANO, TX, 75024-3698, <br> UNITED STATES</h5>
                                                                <p style="text-align: justify;">
                                                                    We also confirm that the Original Bill of Lading is duly endorsed by the Concern Bank which is handed over to the Carrier. We accept full responsibility for all consequences for delivering container(s) /cargo against this telex release to above mentioned authorized concern per destination local regulation.
                                                                    <br> <br> 
                                                                    We hereby further confirm that Messrs. Mediterranean Shipping Company S.A, its underwriters, subsidiaries, agencies, sub-agencies, all their representative directors and employees will not be liable in respect of any Obligation/Objection/Claim raised against this export proceeds and delivery of the container(s)/cargo.
                                                                    <br><br>
                                                                        
                                                                        Yours faithfully,<br>
                                                                        <img v-if="parseInt(item.hr_unit_id) === 1" style="width:200px;height: auto !important;" :src="image_src+'/assets/commercial/images/signature/mbm_zahead.png'">
                                                                        <img v-if="parseInt(item.hr_unit_id) === 2" style="width:200px;height: auto !important;" :src="image_src+'/assets/commercial/images/signature/ceil_zahead.png'">
                                                                        <img v-if="parseInt(item.hr_unit_id) === 3" style="width:200px;height: auto !important;" :src="image_src+'/assets/commercial/images/signature/aql_zahead.png'">
                                                                    
                                                                </p>
                                                            </tbody>
                                                        </table>
                                                        </div>
                                                        </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div id="tab_chemical" class="tab-pane">
                                        <div style="width: 100%;" id="printChmical">
                                            <table class="table table-borderless custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="10%" style="text-transform: uppercase; text-align: center; position: relative; border-right-style: white;">
                                                            <img :src="image_src+'/assets/commercial/images/jcp.jpg'" width="100" height="30" salt="No Image" style="margin-top: 5px;" />
                                                        </td>
                                                        <td width="80%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                        </td>
                                                        <td nowrap width="10%"> (Nov. 2024, v.2)</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" width="80%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                            <h3 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 16px; text-align: center;">The California Safer Clothes and Textiles Act AB 1817</h3>
                                                            <h2 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 16px; text-align: center;">PFAS Chemical Compliance Certificate</h2>
                                                            <p style="margin: 0; color: black; font-size: 12px; text-align: center;">(Required for ALL Private Brand <b>Textile Articles*</b>)</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table " width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Supplier Name:</td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float: left;font-weight: 600;">CUTTING EDGE IND. LTD</td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Supplier Number:</td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float: left;font-weight: 600;">764761</td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Supplier Email: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;"> razu.ahmed@mbm.group </td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Brand: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;"> {{item.brand || '&nbsp;' }} </td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Item Description: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">{{item.item}}</td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Color: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;"> {{ item_info(item.po_info,'pc9')}} </td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Sub/Lots: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">{{ item_info(item.po_info,'lot_no')}}</td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">PPK#: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;"> {{ item_info(item.po_info,'stl_no')}}</td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Contract# </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">{{ item.buyer_contract }}</td>
                                                        <td width="20%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">Date: </td>
                                                        <td width="80%" style="vertical-align: top !important; padding: 5px; float:left;font-weight: 600;">{{date || '&nbsp;'}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br/>
                                            <br/>
                                            <div>
                                                <h4 style=" font-weight: bold; margin: 0; color: black; font-size: 16px;">
                                                    The above listed product and all product components, comply with the California Safer Clothing and Textiles Act AB 1817 and do not contain any PFAS chemical above 100ppm as measured in total organic fluorine.
                                                </h4>
                                            </div>
                                            <br/>
                                            <br/>
                                            <div style="font-family: Arial, sans-serif; font-size: 13px; color: black;">
  <h6 style="font-weight: bold; margin: 0 0 10px 0;">
    By signature below, supplier certifies the information provided by supplier herein is true and correct.
  </h6>

  <table style="width: 100%; border-collapse: collapse; font-weight: 600;">
    <tr>
      <td style="width: 25%; padding: 4px;">Supplier Name:</td>
      <td style="width: 75%; border-bottom: 1px solid black; padding: 4px;">CUTTING EDGE IND. LTD</td>
    </tr>
    <tr>
      <td style="padding: 4px;">Authorized Signature:</td>
      <td style="border-bottom: 1px solid black; padding: 4px;">
                    <!-- <td width="10%" style="text-transform: uppercase; text-align: center; position: relative; border-right-style: white;"> -->
                    <img :src="image_src+'/assets/commercial/images/RszuAhmed.png'" width="200" height="70" salt="No Image" style="margin-top: 5px;" />
                    <!-- </td> -->


      &nbsp;</td>
    </tr>
    <tr>
      <td style="padding: 4px;">Printed Name:</td>
      <td style="border-bottom: 1px solid black; padding: 4px;">MD. RAZU AHMED</td>
    </tr>
    <tr>
      <td style="padding: 4px;">Title:</td>
      <td style="border-bottom: 1px solid black; padding: 4px;">ASSISTANT MANAGER</td>
    </tr>
    <tr>
      <td style="padding: 4px;">Date:</td>
      <td style="border-bottom: 1px solid black; padding: 4px;">{{date1}}</td>
    </tr>
  </table>
</div>

                                            <br/>
                                            <br/>
                                            <div>
                                                <h4 style=" font-size: 12px;">
                                                    * <span style=" font-weight: bold;">“Textile Articles”</span> means textile goods which are ordinarily used in households and businesses, including, but are not limited to, apparel, accessories, handbags, backpacks, draperies, shower curtains, furnishings, upholstery, beddings, towels, napkins, and tablecloths.
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- chemical end -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "JCPReportModal",
        props: ["item"],
        data() {
            return {
                image_src: "",
                active_report: "printDVCArea",
                date: null,
                date1: "",
                us_transaction_value: [
                    {
                        fabric_assist: 0,
                        accessories_assist: 0,
                        hanger_cost: 0,
                        processing_assist: 0,
                        cmp_assist: 0,
                        total_first_sales_price_per_pcs: 0,
                        total_value_per_pcs: 0,
                        total_pcs: 0,
                        editable: false,
                    },
                ],
                grand_total: "",
                grand_total_word: "",
                pci_details: [],
                display_pci_details_form: false,
                details_garment_description: '',
                details_other_description: '',
                details_hs_code: '',
                details_other_description_hs_code: '',
                details_unit_price: '',
                details_value: '',
                loi_type:'MAERSK',
                loi_types:['MAERSK','MSC'],
                bg_images:{
                    1: '/assets/letterheads/mbm-group-letterhead.svg',
                    2: '/assets/letterheads/ceil-letterhead.svg',
                    3: '/assets/letterheads/aql-letterhead.svg',
                }
            };
        },
        created() {
            this.image_src = window.location.origin;
            if (this.item.us_transaction_value) {
                if (JSON.parse(this.item.us_transaction_value).length > 0) {
                    this.us_transaction_value = JSON.parse(this.item.us_transaction_value);
                    this.calculateTotal();
                }
            }
            this.pci_details = this.item.pci_details;
            this.date1=this.currentDate();
        },
        watch: {
            details_garment_description(newVal) {
                this.$parent.viewJCPReportData.pci_details.details.map((detail) => {
                    detail.details.garment_description = newVal
                });
            },
            details_hs_code(newVal) {
                this.$parent.viewJCPReportData.pci_details.details.map((detail) => {
                    detail.details.hs_code = newVal
                });
            },
            details_other_description(newVal) {
                this.$parent.viewJCPReportData.pci_details.details.map((detail) => {
                    detail.details.other_description = newVal
                });
            },
            details_other_description_hs_code(newVal) {
                this.$parent.viewJCPReportData.pci_details.details.map((detail) => {
                    detail.details.other_description_hs_code = newVal
                });
            },
            details_unit_price(newVal) {
                console.log("newVal", newVal);
                this.$parent.viewJCPReportData.pci_details.details.map((detail) => {
                    detail.details.unit_price = newVal
                });
            },
            details_value(newVal) {
                this.$parent.viewJCPReportData.pci_details.details.map((detail) => {
                    detail.details.value = newVal
                });
            }
        },
        methods: {
            calculateTotalForDetailsRow(index) {
                let intQty = parseFloat(this.$parent.viewJCPReportData.pci_details.details[index].inv_qty)
                let unitPrice = parseFloat(this.$parent.viewJCPReportData.pci_details.details[index].unit_price)
                let value = intQty * unitPrice;
                this.$parent.viewJCPReportData.pci_details.details[index].value = value ? value : 0;
                this.calculateExtended(index);
            },
            calculateExtended(index) {
                let currentUnitPrice = parseFloat(this.$parent.viewJCPReportData.pci_details.details[index].details.unit_price);
                let currentQty = parseFloat(this.$parent.viewJCPReportData.pci_details.details[index].inv_qty);
                let currentMultiple = currentUnitPrice * currentQty;
                this.$parent.viewJCPReportData.pci_details.details[index].details.value = currentMultiple > 0 ? currentMultiple : 0;
            },
            calculateAllExtended() {
                for (let i = 0; i < this.$parent.viewJCPReportData.pci_details.details.length; i++) {
                    let currentQty = parseFloat(this.$parent.viewJCPReportData.pci_details.details[i].inv_qty);
                    let currentMultiple = this.details_unit_price * currentQty;
                    this.$parent.viewJCPReportData.pci_details.details[i].details.value = currentMultiple > 0 ? currentMultiple : 0;
                }
            },
            // currencyAsUsd(number) {
            //     return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', currencySign: 'accounting' }).format(number);
            // },
            displayPciDetailsForm() {
                this.display_pci_details_form = true;
            },
            savePciDetailsForm() {
                axios.post("/commercial/export/export-entry/save-pci-details/" + this.$parent.viewJCPReportData.id, { data: this.$parent.viewJCPReportData.pci_details })
                    .then(response => {
    
                        console.log(response)
                        if (response.status == 200) {
                            console.log(response)
                            $.notify(response.data.message, 'success');
    
                            this.display_pci_details_form = false;
                        }
                    })
                    .catch(err => {
                        $.notify("Something went wrong", 'error');
                    })
    
            },
            item_info(po_info,column){
                return [... new Set(po_info.map(po=>po[column]))].join(', ') || '&nbsp;'
                // const poData = po_info.map(po => po[column]);
                // const uniqueData = [...new Set(poData)];
                // return uniqueData.join(', ') || '&nbsp;';
            },
    
            addBlankPciRow() {
                // console.log(this.pci_details)
                this.$parent.viewJCPReportData.pci_details.details.push({
                    'buyer_contract': '',
                    'sl_no': '',
                    'lot_no': '',
                    'po_no': null,
                    'garment_description': '',
                    'hs_code': '',
                    'co': 'Bangladesh',
                    'inv_qty': '',
                    'unit_price': 0,
                    'value': 0,
                    'details': {
                        'garment_description': '',
                        'hs_code': '',
                        'unit_price': '',
                        'value': '',
                        'other_description': '',
                        'other_description_hs_code': '',
                    }
                });
            },
    
            removePciRow(index) {
                let concent = confirm("Are you sure you want to remove this row?");
                if (concent) {
                    this.$parent.viewJCPReportData.pci_details.details.splice(index, 1)
                }
    
            },
    
            addTransactionValue() {
                this.us_transaction_value.push({
                    fabric_assist: 0,
                    accessories_assist: 0,
                    hanger_cost: 0,
                    processing_assist: 0,
                    cmp_assist: 0,
                    total_first_sales_price_per_pcs: 0,
                    total_value_per_pcs: 0,
                    total_pcs: 0,
                    editable: true,
                });
            },
            removeTransactionValue(i) {
                if (this.us_transaction_value.length > 1) {
                    this.us_transaction_value.splice(i, 1);
                    this.calculateTotal();
                }
            },
    
            calculateTotal() {
                this.grand_total = 0;
                Object.values(this.us_transaction_value).forEach((item) => {
                    item.total_first_sales_price_per_pcs = 0;
                    item.total_value_per_pcs = 0;
                    item.total_value_per_pcs =
                        (item.fabric_assist ? parseFloat(item.fabric_assist) : 0) +
                        (item.accessories_assist ? parseFloat(item.accessories_assist) : 0) +
                        (item.hanger_cost ? parseFloat(item.hanger_cost) : 0) +
                        (item.processing_assist ? parseFloat(item.processing_assist) : 0) +
                        (item.cmp_assist ? parseFloat(item.cmp_assist) : 0);
                    item.total_first_sales_price_per_pcs = item.total_pcs ? item.total_value_per_pcs * parseInt(item.total_pcs) : 0;
                    this.grand_total += item.total_first_sales_price_per_pcs != 0 && item.total_first_sales_price_per_pcs ? parseFloat(item.total_first_sales_price_per_pcs) : 0;
                });
                // this.grand_total = Object.values(this.us_transaction_value).reduce((a, b) => a + parseInt(b.total_first_sales_price_per_pcs), 0);
    
                this.grand_total_word = "";
                if (this.grand_total != 0 && this.grand_total) {
                    try {
                        axios.post("/commercial/export/export-entry/number-to-word", { grand_total: this.grand_total }).then((response) => {
                            console.log(response.data);
                            this.grand_total_word = " US DOLLARS " + response.data + " ONLY";
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
    
            },
            printReport() {
                let css_path = "/assets/css/print/commercial/custom-invoice.css";
                if (this.active_report === "printDVCArea") {
                    css_path = "/assets/css/print/commercial/export-dvc-report.css";
                }
                if (this.active_report === "printUCTVWArea") {
                    Object.values(this.us_transaction_value).forEach((item) => {
                    item.editable = false;
                   });
                    css_path = "/assets/css/print/commercial/export-uctvw-report.css";
                }
                if (this.active_report === "printFSPIArea") {
                    css_path = "/assets/css/print/commercial/export-fspi-report.css";
                }
                if (this.active_report === "printLOIArea") {
                    css_path = "/assets/css/print/commercial/export-loi-report.css?v=3";
                }
                 if (this.active_report === "printChmical") {
                    css_path = "/assets/css/print/commercial/export-loi-report.css";
                }
    
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + css_path, base_url + "/assets/css/fontawesome.css"],
                });
                print.render(document.getElementById(this.active_report));
            },
            excelDownloadReport() {
                var url = "data:application/vnd.ms-excel," + encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
            },
            number_format(num = 0) {
                num = parseFloat(num);
                return num.toLocaleString("en-IN");
            },
            dateFormat(date) {
                var datePart = date.match(/\d+/g),
                    year = datePart[2],
                    month = datePart[1],
                    day = datePart[0];
                return moment(year + "-" + month + "-" + day).format("DD-MMM-YYYY");
            },
            currentDate() {
                const current = new Date();
                let month = current.toLocaleString("default", { month: "short" });
                const date = `${current.getDate()}-${month}-${current.getFullYear()}`;
                return date;
            },
            saveTransactionValue() {
                if (this.us_transaction_value.length != 0) {
                    try {
                        axios.post("/commercial/export/export-entry/update-transcation-cost-data", { id: this.item.id, us_transaction_value: this.us_transaction_value }).then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                Object.values(this.us_transaction_value).forEach((item) => {
                                    item.editable = false;
                                });
                            }
                        });
                    } catch (e) {
                        console.log(e);
                    }
                } else {
                    $.notify("Please enter transaction value data", "add");
                }
            },
        },
    };
</script>
<style scoped>
    ol.custom-marker {
    counter-reset: list;
    }
    ol.custom-marker > li {
    list-style: none;
    counter-increment: list;
    margin-bottom: 5px;
    text-align: justify;
    }
    ol.custom-marker > li::marker {
    content: counter(list) ")\a0";
    }
    .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
    }
    table {
    margin: 0 !important;
    color: black !important;
    }
    .table-bordered {
    border: 0px !important;
    }
    .table-bordered th,
    .table-bordered td {
    border: 1px solid black;
    }
    .c-table td {
    white-space: nowrap;
    }
    .bt-1 {
    border-top: 0.5px solid #000;
    width: 200px !important;
    }
    th span {
    -ms-writing-mode: tb-rl;
    -webkit-writing-mode: vertical-rl;
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    white-space: nowrap;
    }
    .letter-pad-bg{padding-top: 200px !important;}
</style>