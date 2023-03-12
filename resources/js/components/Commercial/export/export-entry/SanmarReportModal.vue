<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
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
                                                <a data-toggle="tab" @click="active_report = 'printPLArea'" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" href="#tab_pl">PL</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printBCArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_bc">BC</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printDCArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_dc">DC</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printMCDArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_mcd">MCD</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printCWMArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_cwm">CWM</a>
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
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                        <!-- <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel`"
                                                target="_blank"
                                                class="btn btn-sm btn-info hidden-print"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </a> -->
                                    </div>
                                </div>

                                <hr />
                                <div class="tabbable">
                                    <div class="tab-content no-border">
                                        <div id="tab_pl" class="tab-pane in active">
                                            <div style="width:100%" id="printPLArea" >
                                                <table class="table table-bordered custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="100%" colspan="2" style="text-transform:uppercase;text-align:center;position:relative;">
                                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 16px;">PACKING LIST</h3>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="100%" colspan="2" style="text-transform:uppercase;text-align:center;position:relative;">
                                                                <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:15px;">MANUFACTURER'S NAME AND ADDRESS: {{ item.hr_unit_name }}</h4>
                                                                <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:12px;">{{ item.hr_unit_address }}</h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="30%" rowspan="2" style="vertical-align: top !important;padding:5px;"><b style="float: left;">S/C NO.:  {{ item.lc_contract_no }}</b><b style="float: right;">DATE: {{ dateFormat(item.contract_issue_date) }}</b></td>
                                                            <td width="50%" style="padding:5px;"><b style="float: left;">INV NO.: {{ item.invoice_no }}</b><b style="float:right;">DATE: {{ dateFormat(item.invoice_date) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="50%" style="padding:5px;"><b style="float: left;">EXP NO.: {{ item.exp_no }}</b><b style="float: right;">DATE: {{ dateFormat(item.exp_date) }}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom: 1px solid white;padding:5px;">
                                                                <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>MARKS &amp; Number:</b></p>
                                                                <p style="margin:0;">VENDOR #</p>
                                                                <p style="margin:0;">PRODUCT ID</p>
                                                                <p style="margin:0;">MEAS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; INCH</p>
                                                                <p style="margin:0;">G. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</p>
                                                                <p style="margin:0;">N. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</p>
                                                                <p style="margin:0;">CARTON COUNT : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; OF</p>
                                                                <p style="margin:0;">P.O. # :</p>
                                                                <p style="margin:0;">STYLE :</p>
                                                                <p style="margin:0;">COLOR :</p>
                                                                <p style="margin:0;">SIZE :</p>
                                                                <p style="margin:0;">QUANTITY : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; PCS</p>
                                                                <p style="margin:0;">MADE IN BANGLADESH</p>

                                                            </td>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom: 1px solid white;padding:5px;">
                                                                <p style="margin:0;margin-bottom:2px;">
                                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant:</b>
                                                                </p>
                                                                <div style="margin:5px 0 0 0;" v-html="item.address" class="custom-address"></div>
                                                                <p style="margin:10px 0 0 0;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify: {{ Object.values(item.notify_party_contacts).length > 0 ? 1 : '' }}</b></p>
                                                                <div style="margin:5px 0 0 0;" v-html="item.np_address" class="custom-address"></div>
                                                                <template v-if="Object.values(item.notify_party_contacts).length > 0">
                                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                                        <p :key="i+'1'" style="margin:10px 0 0 0;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify: {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : 2 }}</b></p>
                                                                        <div style="margin:5px 0;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                                    </template>
                                                                </template>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom:1px solid white;padding:5px;">


                                                            </td>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom:1px solid white;padding:5px;">
                                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Advising Bank:</b></p>
                                                                <p style="margin:0;"> {{ item.negotiating_bank }}</p>
                                                                <p v-html="item.lc_bank_branch_address"></p>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table class="table table-bordered custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50%" style="vertical-align: top !important;padding:5px;">
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Port of Loading</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: {{ item.port_of_loading }}, Bangladesh</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Ultimate Destination</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: {{ item.port_name }}</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Inco Term</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: {{ item.incoterm }}</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Country Of Origin</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: Bangladesh</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Freight</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: Collect</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">MID Code Number</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: BDCUTEDG1612GAZ</div>
                                                                </div>
                                                            </td>
                                                            <td width="50%" class="valign-middle" style="vertical-align: middle !important;padding:5px;">
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TTL GROSS WEIGHT</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TTL NET WEIGHT</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TOTAL CBM</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_cbm).toFixed(2) }} CBM</div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">CTN MEASUREMENT</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;display: flex;">: <span v-html="item.ctn_measurement" style="margin-left: 2px;"></span></div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">CONTAINER #</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;display: flex;">: {{ item.container }}</div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50%" colspan="2" style="padding:5px;vertical-align: top;border-left: 1px solid black !important;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>DESCRIPTION OF GOODS</b></td>
                                                            <td width="10%"  style="padding:5px;text-align: center;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>QUANTITY<br>PCS</b></td>
                                                            <td width="7%" style="padding:5px;text-align: center;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>CTN<br>QTY</b></td>

                                                        </tr>
                                                        <template v-for="(group,i) in item.export_po_list">
                                                            <tr :key="i+'_1'"><td width="100%" colspan="4" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid black !important;">{{ group.description }}</td></tr>
                                                            <tr>
                                                                <td width="25%" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid white;text-align: center;"><b style="text-decoration: underline;">PO.NO.</b></td>
                                                                <td width="25%" style="padding:5px;border-right: 1px solid white;text-align: center;"><b style="text-decoration: underline;">STYLE NO.</b></td>
                                                                <td width="50%" colspan="2" style="padding:5px;border-right: 1px solid black !important;"></td>
                                                            </tr>
                                                            <tr v-for="(po,j) in group.po_list" :key="i+'_'+j">
                                                                <td width="25%" style="padding:3px 5px;border-left: 1px solid black !important;border-right: 1px solid white;text-align: center;"><b>{{ po.po_no }}</b></td>
                                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.stl_no }}</b></td>
                                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.qty }}</b></td>
                                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid black !important;text-align: center;"><b>{{ po.ctn_qty }}</b></td>
                                                            </tr>
                                                            <tr :key="i+'_2'"><td colspan="4" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid black !important;"><b class="regular-font">HTS CODE # {{ group.hs_code }} CATEGORY # {{ group.cat_no }}</b></td></tr>
                                                            <tr><td colspan="4" style="border-bottom: 1px solid black !important;border-left: 1px solid black !important;border-right: 1px solid black !important;"></td></tr>
                                                        </template>
                                                            <tr>
                                                                <td width="50%" colspan="2" style="padding:5px;border: 1px solid black !important;border-right: 1px solid white;"><b>TOTAL</b></td>
                                                                <td width="25%" style="padding:5px;border: 1px solid black;border-right: 1px solid white;text-align: center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                                                <td width="25%" style="padding:5px;border: 1px solid black;text-align: center;border-right: 1px solid black !important;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                                            </tr>
                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>
                                        <div id="tab_bc" class="tab-pane">
                                            <div style="width:100%" id="printBCArea" >
                                                <table class="table table-borderless custom-table" width="100%">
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
                                                        <tr><td width="100%" colspan="3" style="text-align: center;padding-top:30px;padding-bottom: 30px;"><h4 style="font-size:18px;font-weight:bold;border-bottom: 2px solid black; width: 360px;margin: 0 auto;">NON-WOOD PACKAGING DECLARATION</h4></td></tr>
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
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;padding-bottom: 10px;"><b class="regular-font">DATE: {{ dateFormat(item.contract_issue_date) }}</b></td>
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
                                                            <tr><td colspan="3" style="height: 5px;"></td></tr>
                                                        </template>
                                                        <tr>
                                                            <td width="100%" colspan="3" style="padding:15px 5px;text-align: center;"><b class="regular-font">WE CERTIFY THAT THE SHIPMENT CONTAINS NO WOOD PACKING MATERIALS.</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="100%" colspan="3" style="padding:5px;">
                                                                <p><b class="regular-font">Name: {{ item.user_name }}</b></p>
                                                                <p>
                                                                    <img :src="image_src+'/assets/commercial/images/signature/insanur_islam.png'" width="200" style="margin: 5px 0;" alt="No Image" />
                                                                </p>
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
                                                </table>
                                            </div>
                                        </div>
                                        <div id="tab_dc" class="tab-pane">
                                            <div style="width:100%" id="printDCArea" >
                                                <table class="table table-borderless custom-table" width="100%">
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
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;padding-bottom: 10px;"><b class="regular-font">DATE: {{ dateFormat(item.contract_issue_date) }}</b></td>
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
                                                            <tr><td colspan="3" style="height: 5px;"></td></tr>
                                                        </template>
                                                        <tr>
                                                            <td width="100%" colspan="3" style="padding:10px 5px 20px 5px;">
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
                                                                <p>
                                                                    <img :src="image_src+'/assets/commercial/images/signature/insanur_islam.png'" width="200" style="margin: 5px 0;" alt="No Image" />
                                                                </p>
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
                                                </table>
                                            </div>
                                        </div>
                                        <div id="tab_mcd" class="tab-pane">
                                            <div style="width:100%" id="printMCDArea" >
                                                <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="100%" style="text-transform:uppercase;text-align:center;">
                                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 25px;">
                                                                    "MULTIPLE COUNTRY OF ORIGIN DECLARATION"
                                                                </h3>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="100%" style="padding-top:10px;">
                                                                <p class="regular-font" style="text-align: justify;margin: 0;text-transform: capitalize !important;">
                                                                    I, {{ item.user_name }} declare that the atricles described below and covered by the Inovice or entry to which this
                                                                    declaration relates were exported from the country identified below on the dates listed and were subjected to assemblies,
                                                                    manufacturing or processing operation in, and / or incorporate materials originating in, the foreign territory or
                                                                    country or countries or the H. K. or an insular possession or the H. K. identified below. I, declare that the
                                                                    information set-forth in this declaration is correct and true to the best of my information knowledge and belief.
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <table class="table table-bordered custom-table" width="100%">
                                                    <tbody>
                                                        <tr><td colspan="9"><b class="regular-font">A. BANGLADESH (COUNTRY)</b></td></tr>
                                                        <tr>
                                                            <td rowspan="2" style="text-align: center;"><b class="regular-font">Shipping Marks of<br> Indentification Number</b></td>
                                                            <td rowspan="2" style="text-align: center;"><b class="regular-font">Description or Article and Quantity</b></td>
                                                            <td rowspan="2" style="text-align: center;"><b class="regular-font">Description of<br> Manufacture and or<br> Processing. Operation<br> and Country of<br> Manufacture</b></td>
                                                            <td colspan="2" style="text-align: center;"><b class="regular-font">Date & Country of<br> Manufacture and or<br> Processing</b></td>
                                                            <td colspan="3" style="text-align: center;"><b class="regular-font">Materials</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: center;"><b class="regular-font">Country</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">Date of Exportation</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">Description of Materials</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">Country of Production</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">Date of Exportaion</b></td>
                                                        </tr>
                                                        <template v-for="(group,i) in item.export_po_list">


                                                                    <tr :key="i">

                                                                        <td v-if="i === 0" :rowspan="Object.values(item.export_po_list).length" style="vertical-align: top !important;padding: 3px 5px;">
                                                                            <p class="regular-font" style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>MARKS &amp; Number:</b></p>
                                                                            <p class="regular-font" style="margin:0;">VENDOR #</p>
                                                                            <p class="regular-font" style="margin:0;">PRODUCT ID</p>
                                                                            <p class="regular-font" style="margin:0;">MEAS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; INCH</p>
                                                                            <p class="regular-font" style="margin:0;">G. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</p>
                                                                            <p class="regular-font" style="margin:0;">N. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</p>
                                                                            <p class="regular-font" style="margin:0;">CARTON COUNT : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; OF</p>
                                                                            <p class="regular-font" style="margin:0;">P.O. # :</p>
                                                                            <p class="regular-font" style="margin:0;">STYLE :</p>
                                                                            <p class="regular-font" style="margin:0;">COLOR :</p>
                                                                            <p class="regular-font" style="margin:0;">SIZE : </p>
                                                                            <p class="regular-font" style="margin:0;">QUANTITY : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; PCS</p>
                                                                            <p class="regular-font" style="margin:0;">MADE IN BANGLADESH</p>
                                                                        </td>

                                                                        <td style="padding: 3px 5px;white-space: nowrap !important;">
                                                                            <table class="table table-borderless" width="100%">
                                                                                <tr><td colspan="2" class="regular-font" style="border:1px solid white;">{{ group.description }}</td></tr>
                                                                                <tr>
                                                                                    <td style="width: 50%;padding:3px 5px;text-align: center;border:1px solid white;"><b class="regular-font">PO.NO.</b></td>
                                                                                    <td style="width: 50%;padding:3px 5px;text-align: center;border:1px solid white;"><b class="regular-font">STYLE NO.</b></td>
                                                                                </tr>
                                                                                <tr v-for="(po,j) in group.po_list" :key="i+'_'+j">
                                                                                    <td style="width: 50%;padding:3px 5px;text-align: center;border:1px solid white;"><b class="regular-font">{{ po.po_no }}</b></td>
                                                                                    <td style="width: 50%;padding:3px 5px;text-align: center;border:1px solid white;"><b class="regular-font">{{ po.stl_no }}</b></td>
                                                                                </tr>
                                                                                <tr><td colspan="2" class="regular-font" style="border:1px solid white;">HTS CODE # {{ group.hs_code }} CATEGORY # {{ group.cat_no }}</td></tr>
                                                                            </table>
                                                                        </td>


                                                                        <td v-if="i === 0" :rowspan="Object.values(item.export_po_list).length" style="vertical-align: top !important;padding: 3px 5px;white-space: nowrap !important;">
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <b class="regular-font">"A" Cuttin Swing<br>Trimming and Packing</b>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <p style="margin:0;"><b class="regular-font">INV NO.: {{ item.invoice_no }}</b></p>
                                                                            <p style="margin:0;"><b class="regular-font">DATE: {{ dateFormat(item.invoice_date) }}</b></p>
                                                                            <p style="margin:0;"><b class="regular-font">S/C NO.: {{ item.lc_contract_no }}</b></p>
                                                                            <p style="margin:0;"><b class="regular-font">DATE: {{ dateFormat(item.contract_issue_date) }}</b></p>
                                                                        </td>
                                                                        <td v-if="i === 0" :rowspan="Object.values(item.export_po_list).length" style="vertical-align: top !important;text-align: center;padding: 3px 5px;">
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <b class="regular-font">Bangladesh</b>
                                                                        </td>
                                                                        <td v-if="i === 0" :rowspan="Object.values(item.export_po_list).length" style="vertical-align: top !important;text-align: center;padding: 3px 5px;">
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <b class="regular-font">{{ dateFormatTwo(item.ex_factory_date) }}</b>
                                                                        </td>
                                                                        <td style="text-align: center;padding: 3px 5px;vertical-align: top !important;" v-if="i === 0" :rowspan="Object.values(item.export_po_list).length" >
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <template v-for="(item_data,k) in item.items">
                                                                                <b class="regular-font" :key="k">{{ k }}</b>
                                                                                <template v-if="k !== 'Carton'">
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                </template>
                                                                            </template>

                                                                        </td>
                                                                        <td style="text-align: center;padding: 3px 5px;vertical-align: top !important;" v-if="i === 0" :rowspan="Object.values(item.export_po_list).length">
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <template v-for="(item_data,k) in item.items">
                                                                                <b class="regular-font" :key="k">(A)</b>
                                                                                <template v-if="k !== 'Carton'">
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                </template>
                                                                            </template>

                                                                        </td>
                                                                        <td style="text-align: center;padding: 3px 5px;vertical-align: top !important;" v-if="i === 0" :rowspan="Object.values(item.export_po_list).length">
                                                                            <br/>
                                                                            <br/>
                                                                            <br/>
                                                                            <template v-for="(date,k) in item.items">
                                                                                <b class="regular-font" :key="k">{{ date }}</b>
                                                                                <template v-if="k !== 'Carton'">
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                    <br/>
                                                                                </template>
                                                                            </template>

                                                                        </td>
                                                                    </tr>

                                                        </template>

                                                    </tbody>
                                                </table>
                                                <table class="table table-borderless" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td style="vertical-align: top !important;" width="50%">
                                                                <p style="margin: 0;"><b class="regular-font">Date: {{ currentDate() }}</b></p>
                                                                <p style="margin: 0;"><b class="regular-font">Name: {{ item.user_name }}</b></p>
                                                                <p>
                                                                    <img :src="image_src+'/assets/commercial/images/signature/insanur_islam.png'" width="150" style="margin: 0;" alt="No Image" />
                                                                </p>
                                                                <p class="bt-1" style="margin:0;"><b class="regular-font">Signature</b></p>


                                                            </td>
                                                            <td style="vertical-align: top !important;text-align: left;" width="50%">
                                                                <div style="width:100%;">
                                                                    <div style="width:110px;float:left;margin: 0;"><b class="regular-font">Designation</b></div>
                                                                    <div style="width:300px;float:left;margin: 0;"><b class="regular-font">: {{ item.designation_name }}</b></div><br>
                                                                    <div style="width:110px;float:left;margin: 0;"><b class="regular-font">Company</b></div>
                                                                    <div style="width:300px;float:left;margin: 0;"><b class="regular-font">: {{ item.hr_unit_name }}</b></div><br>
                                                                    <div style="width:110px;float:left;margin: 0;"><b class="regular-font">Address</b></div>
                                                                    <div style="width:300px;float:left;margin: 0;"><b class="regular-font">: {{ item.hr_unit_address }}</b></div>
                                                                </div>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2"> <p class="regular-font" style="margin:0;">Country or Countries when used in this declaration includes territories and insular possessions of the United States.
                                                                    The country will be identified in the declaration by the alphabetical designation appearing next to the name of the country.</p></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="tab_cwm" class="tab-pane">
                                            <div style="width:100%" id="printCWMArea" >
                                                <table class="table table-borderless custom-table" width="100%">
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
                                                            <td width="35%" style="padding:5px;text-transform: uppercase;padding-bottom: 10px;"><b class="regular-font">DATE: {{ dateFormat(item.contract_issue_date) }}</b></td>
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
                                                            <tr><td colspan="3" style="height: 5px;"></td></tr>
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
                                                            <td style="text-align: center;" class="regular-font"><b class="regular-font">TOTAL GR. WT<br>(KGS)</b></td>
                                                            <td class="print-hide"></td>
                                                        </tr>
                                                        <tr v-for="(size,i) in measurements" :key="i">
                                                            <td style="text-align: center;" class="regular-font">
                                                                <template v-if="size.editable">
                                                                    <input type="text" class="form-control" v-model="size.measurement">
                                                                </template>
                                                                <template v-else>
                                                                    {{ size.measurement }} INCH
                                                                </template>
                                                            </td>

                                                            <td style="text-align: center;" class="regular-font">
                                                                <template v-if="size.editable">
                                                                    <input type="text" @input="calculateTotal" class="form-control" v-model="size.total_ctn">
                                                                </template>
                                                                <template v-else>
                                                                    {{ size.total_ctn }}
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;" class="regular-font">
                                                                <template v-if="size.editable">
                                                                    <input type="text" @input="calculateTotal" class="form-control" v-model="size.total_qty">
                                                                </template>
                                                                <template v-else>
                                                                    {{ size.total_qty }}
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;" class="regular-font">
                                                                <template v-if="size.editable">
                                                                    <input type="text" @input="calculateTotal" class="form-control" v-model="size.total_net_weight">
                                                                </template>
                                                                <template v-else>
                                                                    {{ size.total_net_weight }}
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;" class="regular-font">
                                                                <template v-if="size.editable">
                                                                    <input type="text" @input="calculateTotal" class="form-control" v-model="size.total_gross_weight">
                                                                </template>
                                                                <template v-else>
                                                                    {{ size.total_gross_weight }}
                                                                </template>
                                                            </td>
                                                            <td class="text-center print-hide">
                                                                <button v-if="!size.editable" type="button" class="btn btn-primary btn-sm print-hide mr-3" @click="size.editable = true"><i class="fa fa-edit"></i></button>
                                                                <button v-else type="button" class="btn btn-primary btn-sm print-hide mr-3" @click="size.editable = false"><i class="fa fa-check"></i></button>
                                                                <button v-if="i !== 0" type="button" class="btn btn-danger btn-sm print-hide" @click="removeMeasurement(i)"><i class="fa fa-minus-square"></i></button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" text-center"><button type="button" style="float:left;" class="btn btn-success btn-sm print-hide" @click="addMeasurement"><i class="fa fa-plus-square"></i></button><b class="regular-font">TOTAL</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">{{ parseInt(total_ctn_qty) }} PCS</b></td>
                                                            <td style="text-align: center;"><b class="regular-font">{{ parseInt(total_invoice_qty) }} PCS</b></td>
                                                            <td style="text-align: center;"><b class="regular-font"> {{ parseFloat(total_net_weight).toFixed(2) }} KGS</b></td>
                                                            <td style="text-align: center;"><b class="regular-font"> {{ parseFloat(total_gross_weight).toFixed(2) }} KGS</b></td>
                                                            <td class="print-hide text-center">
                                                                <button type="button" :disabled="measurements.length > 0 ? false : true" class="btn btn-primary btn-sm print-hide" @click="saveMeasurement">Save</button>
                                                            </td>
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
                                                                <p>
                                                                    <img :src="image_src+'/assets/commercial/images/signature/insanur_islam.png'" width="200" style="margin: 5px 0;" alt="No Image" />
                                                                </p>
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
                                                </table>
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
    name:"SanmarReportModal",
    props:['item'],
    data(){
        return {
            active_report:"printPLArea",
            image_src:"",
            measurements:[{
                measurement:"",
                total_ctn:"",
                total_qty:"",
                total_net_weight:"",
                total_gross_weight:"",
                editable:false
            }],
            total_ctn_qty:0,
            total_invoice_qty:0,
            total_net_weight:0,
            total_gross_weight:0,
        }
    },
    created() {
            this.image_src = window.location.origin;
            if(this.item.measurements)
            {
                if(JSON.parse(this.item.measurements).length > 0)
                {
                    this.measurements = JSON.parse(this.item.measurements);
                    this.calculateTotal();
                }
            }

        },
    methods: {
        addMeasurement()
        {
            this.measurements.push({
                measurement:"",
                total_ctn:"",
                total_qty:"",
                total_net_weight:"",
                total_gross_weight:"",
                editable:true
            });
        },
        removeMeasurement(i)
        {
            if (this.measurements.length > 1) {
                this.measurements.splice(i, 1);
                this.calculateTotal();
            }
        },
        calculateTotal()
        {
            this.total_ctn_qty        = 0;
            this.total_invoice_qty    = 0;
            this.total_net_weight     = 0;
            this.total_gross_weight   = 0;
            Object.values(this.measurements).forEach((item) => {
                this.total_ctn_qty        += item.total_ctn ? parseInt(item.total_ctn) : 0;
                this.total_invoice_qty    += item.total_qty ? parseInt(item.total_qty) : 0;
                this.total_net_weight     += item.total_net_weight ? parseFloat(item.total_net_weight) : 0;
                this.total_gross_weight   += item.total_gross_weight ? parseFloat(item.total_gross_weight) : 0;
            });
        },
        printReport(){
            let css_path = "/assets/css/print/commercial/custom-invoice.css";
            if(this.active_report === 'printPLArea')
            {
                css_path = "/assets/css/print/commercial/export-invoice.css";
            }
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + css_path,
                ],
            });
            print.render(document.getElementById(this.active_report));
        },
        excelDownloadReport(){
            var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
        },
        number_format(num=0){
            num = parseFloat(num);
            return num.toLocaleString('en-IN');
        },
        dateFormat(date) {
            var datePart = date.match(/\d+/g),
                    year = datePart[2],
                    month = datePart[1],
                    day = datePart[0];
            return moment(year+'-'+month+'-'+day).format('DD-MMM-YYYY');
        },
        dateFormatTwo(date)
        {
            if(date)
            {
                var datePart = date.match(/\d+/g),
                    year = datePart[0],
                    month = datePart[1],
                    day = datePart[2];
                return day+'/'+month+'/'+year;
            }else{
                return '--/--/----';
            }

        },
        saveMeasurement()
        {
            if(this.measurements[0].measurement)
            {
                try {
                    axios
                        .post("/commercial/export/export-entry/update-sanmar-cwd-data",{id:this.item.id,measurements:this.measurements})
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                Object.values(this.measurements).forEach((item) => {
                                    item.editable=false;
                                });
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }else{
                $.notify('Please enter measurement data', 'add');
            }

        },
        currentDate() {
                const current = new Date();
                let ye = new Intl.DateTimeFormat("en", { year: "numeric" }).format(current);
                let mo = new Intl.DateTimeFormat("en", { month: "2-digit" }).format(current);
                let da = new Intl.DateTimeFormat("en", { day: "2-digit" }).format(current);
                console.log(`${da}-${mo}-${ye}`);
                return `${da}/${mo}/${ye}`;
            },

    },


}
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
ol.custom-marker > li::marker{
    content: counter(list) ")\a0";
}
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
.c-table td{
    white-space:nowrap;
}
.bt-1 {
        border-top: 1px solid #000;
        width: 137px !important;
    }
</style>
