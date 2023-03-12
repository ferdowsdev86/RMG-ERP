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
                        <div class="col-md-4 text-right"></div>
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
                                    <!-- <li class="nav-item">
                                        <a data-toggle="tab" @click="active_report = 'printDCArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_dc">DC</a>
                                    </li>
                                    <li class="nav-item">
                                        <a data-toggle="tab" @click="active_report = 'printMCDArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_mcd">MCD</a>
                                    </li>
                                    <li class="nav-item">
                                        <a data-toggle="tab" @click="active_report = 'printCWMArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_cwm">CWM</a>
                                    </li> -->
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
                                                            <img :src="image_src" width="100" height="30" salt="No Image" style="margin-top: 5px;" />
                                                        </td>
                                                        <td width="90%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                            <h3 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 16px; text-align: center;">J.C. Penney Purchasing LLC</h3>
                                                            <p style="margin: 0; color: black; font-size: 12px; text-align: center;">DOCUMENT VERIFICATION CHECKLIST -All Origins</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left;">
                                                            Supplier Name: GREAT SYNERGY LIMITED.<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left;">
                                                            Supplier Number: 764761<br />
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: bottom !important; padding: 5px; float: left; border-top-style: none !important;">
                                                            Factory Name: {{item.hr_unit_name}}<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none;">
                                                            Factory Number: F18690<br />
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: bottom !important; padding: 5px; float: left; border-top-style: none !important;">
                                                            SUB/ Contract Number: {{item.po_info[0]?item.po_info[0].lot_no.split("-")[0]:''}}/{{item.buyer_contract}}
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none;">First Sale Supplier? _________YES _________NO</td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left; border-top-style: none !important;">
                                                            B/L Number: {{item.bl_no}}<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none;">
                                                            ETD: {{dateFormat(item.vessel_sail)}} &nbsp;&nbsp;ETA: {{dateFormat(item.eta_destination_date)}}<br />
                                                            Vessel: {{item.mother_vessel}} {{item.mother_voyage_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left; border-top-style: none !important;">
                                                            Date Documents Were Sent to Consolidator: {{currentDate()}}<br />
                                                            &nbsp;
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left; border-top-style: none !important;">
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
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Commercial Invoice<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Packing List<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> JCPPL Contract<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Children’s Product Certificate (CPC). Also known as <br />
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;General Conformity Certificate (GCC)<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Inspection certificate or waiver<br />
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
                                                            &nbsp;&nbsp;<i  style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Costing Sheet<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> QIZ Declaration<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> QIZ Statement Of Prod Approval<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Document Retention Affidavit<br />
                                                            <span style="font-weight: bold;">
                                                                The following programs may require Certificates & Affidavits <br />
                                                                noted below: AFRICA (AGOA), SINGAPORE, JORDAN,<br />
                                                                BAHRAIN, OMAN, MOROCCO, AUSTRALIA, CAFTA- (Central <br />
                                                                America), USMCA-(U.S./Mexico/Canada), HOPE (Haiti), Peru <br />
                                                                FTA:
                                                            </span>
                                                            <br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Certifícate Of Origin<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Costing Worksheets where applicable<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Supp. Affidavit Fabrics<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Fabric Mfg. Affidavit<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Supplier Affidavit Thread<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Trim Mfg. Affidavit Thread<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Supplier Affidavit Yarn<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Yarn Mfg. Affidavit<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Doc Retention Affidavit
                                                            <br />
                                                            <span style="font-weight: bold;">ALL Visa Countries :</span> copy of Visa must be emailed to : <br />
                                                            <u>jcparrival@expeditors.com.</u>
                                                            <br />

                                                            <span style="font-weight: bold;">Send Original Visas to</span><br />
                                                            <span style="font-weight: bold;">JCP Customs Sr. Manager – Attn : Brian Wolfrum</span><br />
                                                            3355 Blackburn St., Apt. 7203<br />
                                                            Dallas, Texas - 75204 <br />
                                                            <span style="font-weight: bold;"><u>Original documents</u> MUST be pouched to broker</span><br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Mexico : Tariff Preference Level (TPL) Certificate<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Haïti : Visa<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Dominicain República : CAFTA 2-1 Certificate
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
                                            <table class="table table-borderless custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="100%" style="text-transform: uppercase; text-align: center; position: relative;">
                                                            <h3 style="text-transform: uppercase; font-weight: bold; margin: 0; color: black; font-size: 16px; text-align: center;">{{item.hr_unit_name}}</h3>
                                                            <p style="margin: 0; color: black; font-size: 12px; text-align: center;">U.S. CUSTOMS "TRANSACTION VALUE" WORKSHEET</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%" style="vertical-align: top !important; padding: 5px; float: left;">
                                                            SELLER NAME & ADDRESS:
                                                        </td>
                                                        <td width="50%" style="padding: 5px; float: left;">
                                                            Invoice No : 230430-CB458-JCP Date : FEB 12, 2023
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td  rowspan="3" style="vertical-align: bottom !important; padding: 5px; float: left; border-top-style: none !important;">


                                                        </td>
                                                        <td  style="padding: 5px; float: left; border-top-style: none;">
                                                        </td>
                                                    </tr>



                                                    <tr>

                                                        <td  style="padding: 5px; float: left; border-top-style: none;">
                                                            CONTRACT NO : GSL/CE/JCP/01  DATED : 01-APR-2020
                                                        </td>
                                                    </tr>

                                                    <tr>

                                                        <td  style="padding: 5px; float: left; border-top-style: none;">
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
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Commercial Invoice<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Packing List<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> JCPPL Contract<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Children’s Product Certificate (CPC). Also known as <br />
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;General Conformity Certificate (GCC)<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Inspection certificate or waiver<br />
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
                                                            &nbsp;&nbsp;<i  style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Costing Sheet<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> QIZ Declaration<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> QIZ Statement Of Prod Approval<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Document Retention Affidavit<br />
                                                            <span style="font-weight: bold;">
                                                                The following programs may require Certificates & Affidavits <br />
                                                                noted below: AFRICA (AGOA), SINGAPORE, JORDAN,<br />
                                                                BAHRAIN, OMAN, MOROCCO, AUSTRALIA, CAFTA- (Central <br />
                                                                America), USMCA-(U.S./Mexico/Canada), HOPE (Haiti), Peru <br />
                                                                FTA:
                                                            </span>
                                                            <br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Certifícate Of Origin<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Costing Worksheets where applicable<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Supp. Affidavit Fabrics<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Fabric Mfg. Affidavit<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Supplier Affidavit Thread<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Trim Mfg. Affidavit Thread<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Supplier Affidavit Yarn<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Yarn Mfg. Affidavit<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Doc Retention Affidavit
                                                            <br />
                                                            <span style="font-weight: bold;">ALL Visa Countries :</span> copy of Visa must be emailed to : <br />
                                                            <u>jcparrival@expeditors.com.</u>
                                                            <br />

                                                            <span style="font-weight: bold;">Send Original Visas to</span><br />
                                                            <span style="font-weight: bold;">JCP Customs Sr. Manager – Attn : Brian Wolfrum</span><br />
                                                            3355 Blackburn St., Apt. 7203<br />
                                                            Dallas, Texas - 75204 <br />
                                                            <span style="font-weight: bold;"><u>Original documents</u> MUST be pouched to broker</span><br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Mexico : Tariff Preference Level (TPL) Certificate<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Haïti : Visa<br />
                                                            &nbsp;&nbsp;<i style="font-size: 8px !important" class="fa fa-circle-thin" aria-hidden="true"></i> Dominicain República : CAFTA 2-1 Certificate
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="tab_dc" class="tab-pane">
                                        <div style="width: 100%;" id="printDCArea">
                                            <!-- <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="100%" style="text-transform:uppercase;text-align:center;position:relative;">
                                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 25px;">{{ item.hr_unit_name }}</h3>
                                                                <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:13px;">{{ item.hr_unit_address }}</h5>
                                                                <div style="border-bottom: 1px solid black;border-top:1px solid black;height:2px;margin: 0;"></div>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                                <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr><td width="100%" colspan="3" style="text-align: center;padding-top:15px;padding-bottom: 15px;"><h4 style="font-size:18px;font-weight:bold;border-bottom: 2px solid black; width: 200px;margin: 0 auto;">DENIM CERTIFICATE</h4></td></tr>
                                                        <tr>
                                                            <td width="35%" style="padding:5px;"><b class="regular-font">INV NO.: {{ item.invoice_no }}</b></td>
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;"><b class="regular-font">DATE: {{ dateFormat(item.invoice_date) }}</b></td>
                                                            <td width="30%" style="padding:5px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="35%" style="padding:5px;"><b class="regular-font">S/C NO.: {{ item.lc_contract_no }}</b></td>
                                                            <td width="35%" style="padding:5px;"></td>
                                                            <td width="30%" style="padding:5px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;padding-bottom: 20px;"><b class="regular-font">DATE: {{ dateFormat(item.contract_issue_date) }}</b></td>
                                                            <td width="35%" style="padding:5px;"></td>
                                                            <td width="30%" style="padding:5px;"></td>
                                                        </tr>
                                                        <template v-for="(group,i) in item.export_po_list">
                                                            <tr :key="i+'_1'"><td width="100%" colspan="3" style="padding:5px;" class="regular-font">{{ group.description }}</td></tr>
                                                            <tr>
                                                                <td width="35%" style="padding:5px;text-align: center;"><b style="text-decoration: underline;" class="regular-font">PO.NO.</b></td>
                                                                <td width="35%" style="padding:5px;text-align: center;"><b style="text-decoration: underline;" class="regular-font">STYLE NO.</b></td>
                                                                <td width="30%" style="padding:5px;"></td>
                                                            </tr>
                                                            <tr v-for="(po,j) in group.po_list" :key="i+'_'+j">
                                                                <td width="35%" style="padding:3px 5px;text-align: center;"><b class="regular-font">{{ po.po_no }}</b></td>
                                                                <td width="35%" style="padding:3px 5px;text-align: center;"><b class="regular-font">{{ po.stl_no }}</b></td>
                                                                <td width="30%" style="padding:5px;"></td>
                                                            </tr>
                                                            <tr :key="i+'_2'"><td colspan="3" style="padding:5px;"><b class="regular-font">HTS CODE # {{ group.hs_code }} CATEGORY # {{ group.cat_no }}</b></td></tr>
                                                            <tr><td colspan="3" style="height: 10px;"></td></tr>
                                                        </template>
                                                        <tr>
                                                            <td width="100%" colspan="3" style="padding:20px 5px;">
                                                                <p class="regular-font">WE HEREBY CERTIFY THAT, THE DENIM GARMENTS AND/OR ACCESSORIES WERE NOT MADE BY A
                                                                PROCESS IN WHICH:</p>
                                                                <ol style="margin:0 10px;padding: 0;" class="custom-marker">
                                                                    <li>THE DENIM GARMENTS AND/OR ACCESSORIES WERE DISPOSED IN A CHAMBER IN DRY CONTACT
                                                                    TOGETHER WITH GRANULES OF A COARSE, PERMEABLE MATERIAL (INCLUDING WITHOUT LIMITA-
                                                                    TION PUMICE STONES) WHICH HAVE BEEN IMPREGNATED WITH A BLEACHING AGENT (INCLUDING
                                                                    WITHOUT LIMITATION HYPOCHLORITE BLEACH AND/OR POTASSIUM PERMANGANATE);</li>
                                                                    <li>THE DENIM GARMENTS AND/OR ACCESSORIES WERE BLEACHED IN A DEY STATE BY TUMBLING
                                                                    THE DENIM GARMENTS AND/OR ACCESSORIES AND THE GRANULES TOGETHER FOR A PERIOD OF
                                                                    TIME SUFFICIENT TO RANDOMLY FADE THE DENIM GARMENTS AND/OR ACCESSORIES; AND</li>
                                                                    <li>THE FADED DENIM GARMENTS AND/OR ACCESSORIES ARE SEPARATED FROM THE GRANULES.</li>
                                                                </ol>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="100%" colspan="3" style="padding:5px;">
                                                                <p><b class="regular-font">Name: {{ item.user_name }}</b></p>
                                                                <br>
                                                                <br>
                                                                <br>
                                                                <br>
                                                                <p class="bt-1" style="margin-bottom: 5px;"><b class="regular-font">Signature</b></p>
                                                                <div style="width:100%;">
                                                                    <div style="width:70px;float:left;"><b class="regular-font">Title</b></div>
                                                                    <div style="width:300px;float:left;"><b class="regular-font">: {{ item.designation_name }}</b></div><br>
                                                                    <div style="width:70px;float:left;"><b class="regular-font">Address</b></div>
                                                                    <div style="width:300px;float:left;"><b class="regular-font">: {{ item.hr_unit_name }}<br>{{ item.hr_unit_address }}</b></div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table> -->
                                        </div>
                                    </div>
                                    <div id="tab_mcd" class="tab-pane">
                                        <div style="width: 100%;" id="printMCDArea"></div>
                                    </div>
                                    <div id="tab_cwm" class="tab-pane">
                                        <div style="width: 100%;" id="printCWMArea">
                                            <!-- <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="100%" style="text-transform:uppercase;text-align:center;position:relative;">
                                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 25px;">{{ item.hr_unit_name }}</h3>
                                                                <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:13px;">{{ item.hr_unit_address }}</h5>
                                                                <div style="border-bottom: 1px solid black;border-top:1px solid black;height:2px;margin: 0;"></div>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                                <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr><td width="100%" colspan="3" style="text-align: center;padding-top:15px;padding-bottom: 15px;"><h4 style="font-size:18px;font-weight:bold;border-bottom: 2px solid black; width: 430px;margin: 0 auto;">CERTIFICATE OF WEIGHTS AND MEASUREMENT</h4></td></tr>
                                                        <tr>
                                                            <td width="35%" style="padding:5px;"><b class="regular-font">INV NO.: {{ item.invoice_no }}</b></td>
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;"><b class="regular-font">DATE: {{ dateFormat(item.invoice_date) }}</b></td>
                                                            <td width="30%" style="padding:5px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="35%" style="padding:5px;"><b class="regular-font">S/C NO.: {{ item.lc_contract_no }}</b></td>
                                                            <td width="35%" style="padding:5px;"></td>
                                                            <td width="30%" style="padding:5px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;padding-bottom: 20px;"><b class="regular-font">DATE: {{ dateFormat(item.contract_issue_date) }}</b></td>
                                                            <td width="35%" style="padding:5px;"></td>
                                                            <td width="30%" style="padding:5px;"></td>
                                                        </tr>
                                                        <template v-for="(group,i) in item.export_po_list">
                                                            <tr :key="i+'_1'"><td width="100%" colspan="3" style="padding:5px;" class="regular-font">{{ group.description }}</td></tr>
                                                            <tr>
                                                                <td width="35%" style="padding:5px;text-align: center;"><b style="text-decoration: underline;" class="regular-font">PO.NO.</b></td>
                                                                <td width="35%" style="padding:5px;text-align: center;"><b style="text-decoration: underline;" class="regular-font">STYLE NO.</b></td>
                                                                <td width="30%" style="padding:5px;"></td>
                                                            </tr>
                                                            <tr v-for="(po,j) in group.po_list" :key="i+'_'+j">
                                                                <td width="35%" style="padding:3px 5px;text-align: center;"><b class="regular-font">{{ po.po_no }}</b></td>
                                                                <td width="35%" style="padding:3px 5px;text-align: center;"><b class="regular-font">{{ po.stl_no }}</b></td>
                                                                <td width="30%" style="padding:5px;"></td>
                                                            </tr>
                                                            <tr :key="i+'_2'"><td colspan="3" style="padding:5px;"><b class="regular-font">HTS CODE # {{ group.hs_code }} CATEGORY # {{ group.cat_no }}</b></td></tr>
                                                            <tr><td colspan="3" style="height: 10px;"></td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                                <table class="table table-bordered custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td style="text-align: center;" class="regular-font"><b class="regular-font">MEASUREMENT</b></td>
                                                            <td style="text-align: center;" class="regular-font"><b class="regular-font">TTL CTN</b></td>
                                                            <td style="text-align: center;" class="regular-font"><b class="regular-font">TTL QTY PCS</b></td>
                                                            <td style="text-align: center;" class="regular-font"><b class="regular-font">TOTAL NET WT<br>(KGS)</b></td>
                                                        </tr>
                                                        <tr v-for="(size,i) in item.size_list" :key="i">
                                                            <td style="text-align: center;" class="regular-font">{{ size.sname }} INCH</td>
                                                            <td style="text-align: center;" class="regular-font">{{ size.qty }}</td>
                                                            <td style="text-align: center;" class="regular-font">{{ size.ctn_qty }}</td>
                                                            <td style="text-align: center;" class="regular-font">{{ size.net_weight }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b class="regular-font">TOTAL</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">{{ parseInt(item.total_ctn_qty) }} PCS</b></td>
                                                            <td style="text-align: center;"><b class="regular-font"> {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br>
                                                <table class="table table-bordered custom-table" style="width:50%;">
                                                    <tbody>
                                                        <tr>
                                                            <td><b class="regular-font">NET WEIGHT</b></td>
                                                            <td><b class="regular-font">: {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b class="regular-font">GROSS WEIGHT</b></td>
                                                            <td><b class="regular-font">: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b class="regular-font">CTN</b></td>
                                                            <td><b class="regular-font">: {{ parseInt(item.total_ctn_qty) }} CTN</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b class="regular-font">MEASUREMENT</b></td>
                                                            <td><b class="regular-font">: {{ parseFloat(item.total_cbm).toFixed(2) }} CBM</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br>
                                                <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="100%" colspan="3" style="padding:5px;">
                                                                <p><b class="regular-font">Name: {{ item.user_name }}</b></p>
                                                                <br>
                                                                <br>
                                                                <br>
                                                                <br>
                                                                <p class="bt-1" style="margin-bottom: 5px;"><b class="regular-font">Signature</b></p>
                                                                <div style="width:100%;">
                                                                    <div style="width:70px;float:left;"><b class="regular-font">Title</b></div>
                                                                    <div style="width:300px;float:left;"><b class="regular-font">: {{ item.designation_name }}</b></div><br>
                                                                    <div style="width:70px;float:left;"><b class="regular-font">Address</b></div>
                                                                    <div style="width:300px;float:left;"><b class="regular-font">: {{ item.hr_unit_name }}<br>{{ item.hr_unit_address }}</b></div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table> -->
                                        </div>
                                    </div>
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
        name: "SanmarReportModal",
        props: ["item"],
        data() {
            return {
                image_src: "",
                active_report: "printDVCArea",
            };
        },
        created() {
            this.image_src = window.location.origin + "/assets/commercial/images/jcp.jpg";
        },
        methods: {
            printReport() {
                let css_path = "/assets/css/print/commercial/custom-invoice.css";
                if (this.active_report === "printDVCArea") {
                    css_path = "/assets/css/print/commercial/export-dvc-report.css";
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
        border-top: 1px solid #000;
        width: 137px !important;
    }
    th span {
        -ms-writing-mode: tb-rl;
        -webkit-writing-mode: vertical-rl;
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        white-space: nowrap;
    }
</style>
