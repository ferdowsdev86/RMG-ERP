<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-3 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.invoice_no}} Invoice Details</h5>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group has-float-label"  v-if="parseInt(item.mr_buyer_b_id) === 51">
                                    <label class="mr-2">Weight List Format</label>
                                    <div style="display:flex;align-items: center;border: 1px solid #d7d7d7;padding: 3px;border-radius: 5px;">
                                        <input type="radio" id="view_type_1" :checked="parseInt(view_type) === 1 ? true : false" v-model="view_type" value="1"> Regular
                                        <input type="radio" style="margin-left:10px;" id="view_type_2" :checked="parseInt(view_type) === 2 ? true : false" v-model="view_type" value="2"> Buyer
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-right" style="display: flex;justify-content: end;align-items: center;">
                                <label class="switch mr-2" v-if="[171,49].includes(parseInt(item.mr_buyer_b_id))">
                                    <input type="checkbox" :checked="hide_section" @click="hide_section = !hide_section">
                                    <div class="slider round"></div>
                                </label>
                                <div class="form-group"  v-if="parseInt(item.mr_buyer_b_id) === 72">
                                    <label class="mr-2">Invoice Type</label>
                                    <input type="radio" id="view_type_1" :checked="parseInt(view_type) === 1 ? true : false" v-model="view_type" value="1"> CM
                                    <input type="radio" id="view_type_2" :checked="parseInt(view_type) === 2 ? true : false" v-model="view_type" value="2"> FOB
                                </div>
                                <div class="form-group text-left" style="width:250px;margin-right:10px;"  v-if="[1,2].includes(parseInt(item.lsa_status)) && item.file_id">
                                    <input type="checkbox" @click="customText = !customText">
                                    <label>Show First Sale Invoice</label><br>
                                    <template v-if="!apparel_invoice">
                                        <input type="checkbox" @click="apparel_resource_invoice = !apparel_resource_invoice">
                                        <label>Show Apparel Resource Invoice</label>
                                    </template>

                                </div>
                                <button v-if="!editBtn && item.file_id" type="button" class="btn btn-sm btn-outline-success mr-3" @click="editBtn = !editBtn"><i class="fa fa-edit"></i></button>
                                <button v-if="[1,2].includes(parseInt(item.lsa_status)) && item.file_id"
                                    type="button"
                                    class="btn btn-sm btn-info hidden-print"
                                    @click="apparelStatus()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    {{apparel_invoice === false ? 'Show Apparel Invoice' : 'Show Non Apparel Invoice'}}
                                </button>
                                <!-- <template v-if="parseInt(item.mr_buyer_b_id) == 44 && gsl_status">
                                    <a href="javascript:void(0)" class="btn btn-sm hidden-print mr-2" @click="gslEditMode = !gslEditMode" :class="gslEditMode ? 'btn-success' : 'btn-warning'">{{ gslEditMode ? 'Save' : 'Edit Invoice'}}</a>
                                </template> -->
                                <button v-if="[44,206].includes(parseInt(item.mr_buyer_b_id))"
                                    type="button"
                                    class="btn btn-sm hidden-print"
                                    :class="gsl_status === true ? 'btn-info' : 'btn-success'"
                                    @click="gsl_status = !gsl_status"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    {{ gsl_status === true ? 'Hide GSL Invoice' : 'Show GSL Invoice'}}
                                </button>
                                <button v-if="parseInt(item.mr_buyer_b_id) === 51"
                                    type="button"
                                    class="btn btn-sm btn-info hidden-print"
                                    @click="$emit('showAllReport',item.id)"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    Show All Report
                                </button>
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px;margin-left: 10px;margin-right: 10px;"
                                >
                                    <i class="las la-print"></i>
                                </button>
                                <template v-if="parseInt(item.mr_buyer_b_id) == 44">
                                    <a href="javascript:void(0)" v-if="gsl_status" class="btn btn-sm btn-success hidden-print mr-2" @click="excelDownloadReport()" ><i class="fa fa-file-excel-o"></i></a>

                                    <a v-else :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel?view_type=${view_type}`"
                                        target="_blank"
                                        class="btn btn-sm btn-info hidden-print mr-2"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="font-size: 14px"
                                    >
                                        <i class="fa fa-file-excel-o"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn btn-sm btn-danger hidden-print" @click="pdfDownloadReport()" ><i class="las la-file-pdf"></i></a>
                                    <a href="javascript:void(0)" class="ml-2 btn btn-sm btn-outline-info hidden-print" @click="pdfDownloadReport(true)" ><i class="las la-file-pdf"></i></a>
                                </template>

                                <template v-else>
                                    <a v-if="item.file_id && parseInt(item.mr_buyer_b_id) !== 51" :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel?view_type=${view_type}`"
                                        target="_blank"
                                        class="btn btn-sm btn-info hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="font-size: 14px"
                                    >
                                        <i class="fa fa-file-excel-o"></i>
                                    </a>
                                </template>

                                <template v-if="parseInt(item.mr_buyer_b_id) === 51">
                                <button type="button" class="btn btn-sm btn-success hidden-print ml-2"
                                    @click="excelInvoiceDownload('invoice_area')" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-info hidden-print mx-2"
                                    @click="excelInvoiceDownload('weight_report')" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                                </template>
                                <!-- <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/pdf`"
                                    target="_blank"
                                    class="btn btn-sm btn-danger hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="PDF Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-pdf-o"></i>

                                </a> -->
                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="row" v-if="editBtn">
                            <div class="col-md-3">
                                <div class="form-group has-required has-float-label">
                                    <input type="text" v-model="item.apparel_inv_no" id="inv_no" class="form-control">
                                    <label for="inv_no">Apparel Invoice No</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group has-required has-float-label">
                                    <input type="date" v-model="item.apparel_inv_date" id="inv_date" class="form-control">
                                    <label for="inv_date">Apparel Invoice Date</label>
                                </div>
                            </div>
                            <div class="col-md-2 text-left">
                                <button type="button" class="btn btn-sm btn-outline-success" @click="updateApparelInvoice()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger ml-3" @click="editBtn = !editBtn"><i class="fa fa-times-circle"></i></button>
                            </div>

                        </div>
                        <!-- Start :: G-Star Buyer -->
                        <div style="width:100%" id="printArea" v-if="parseInt(item.mr_buyer_b_id) === 49">
                            <template v-if="parseInt(item.lc_type) === 3">
                                <SMS :item="item" />
                            </template>
                            <template v-else>
                                <table class="table table-bordered custom-table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="text-align:center;" colspan="5">
                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">{{ item.hr_unit_name }}</h3>
                                                <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                                <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%" rowspan="4" colspan="2">
                                                <p style="margin:0;margin-bottom:2px;"><b>Exporter:</b></p>
                                                <p style="margin:0;">
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}
                                                </p>
                                            </td>
                                            <td width="10%" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                                            <td width="20%" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>:</b> {{ item.invoice_no }}</td>
                                            <td width="15%" style="text-align:left;border-top:0px;border-left:0px;padding: 0 5px;"><b>Date:</b> {{ item.invoice_date }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>U/D NO.</b></td>
                                            <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b>{{ item.ud_no }}</td>
                                            <td style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>Date: </b> {{ item.ud_date }}</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>{{ parseInt(item.lc_type) === 2 ? 'L/C No.' : 'S/C No.' }}</b></td>
                                            <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b>{{ item.elc_no }}</td>
                                            <td style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>Date: </b>{{ item.elc_date }}</td>
                                        </tr>
                                        <tr v-if="item.file_id">
                                            <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 0 5px;border-bottom: 0;"><b>Exp No.</b></td>
                                            <td style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;border-bottom: 0;"><b>: </b> {{ item.exp_no }}</td>
                                            <td style="text-align:left;border-left:0px;padding: 0 5px;border-bottom: 0;"><b>Date: </b>{{ item.exp_date }}</td>
                                        </tr>


                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" rowspan="2" colspan="2">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">INVOICE ADDRESS & CONSIGNEE ADDRESS:</b></p>
                                                <p style="margin:0;" v-html="item.address"></p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" colspan="3">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">COUNTRY OF ORIGIN OF GOODS:</b></p>
                                                <p style="margin:0;">BANGLADESH</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" colspan="3">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">TERMS OF DELIVERY AND PAYMENT:</b></p>
                                                <p style="margin:0;">{{ item.incoterm }}, DHAKA <br>ADVANCE TT (SELF-BILLING)</p>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">PRE-CARRIAGE BY:</b></p>
                                                <p style="margin:0;">TRUCK</p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">PLACE OF RECEIPT BY PRE-CARRIER:</b></p>
                                                <p style="margin:0;">{{ item.port_of_loading }}</p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border-bottom:0px;" width="50%" colspan="3" rowspan="3">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">CORRESPONDING BANK:</b></p>
                                                <p style="margin:0;">
                                                    {{ item.lc_issue_bank }}
                                                </p>
                                                <p style="margin:0;" v-html="item.buyer_bank_branch_address"></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">VESSEL NO:</b>{{ item.feeder_vessel }}</p>
                                                <p style="margin:0;">BY {{ item.shipping_mode_name }}</p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">PORT OF LOADING:</b></p>
                                                <p style="margin:0;">{{ item.port_of_loading }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border-bottom:0px;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">PORT OF DISCHARGE:</b></p>
                                                <p style="margin:0;">{{ item.port_name }}</p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border-bottom:0px;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">FINAL DESTINATION:</b></p>
                                                <p style="margin:0;">{{ item.destination }}</p>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                                <table class="table table-bordered custom-table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align: top;border-bottom:1px solid white;" colspan="6"><p style="margin:0;"><b>Description OF GOODS &/or Services</b></p></td>
                                            <td colspan="7" style="border-bottom:1px solid white;"></td>
                                        </tr>
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align: top;border-top:1px solid white;" colspan="6">

                                                <p style="margin:0;" v-for="(gm_desc,i) in item.po_garment_description" :key="i">{{ gm_desc }}</p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align: top;border-top:1px solid white;" colspan="7">
                                                <p v-for="(fb_desc,i) in item.po_fabric_description" :key="i" style="margin:0;">{{ fb_desc }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO/MATERIAL</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL PACK<br>PIECES</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL <br>PIECES</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>TOTAL CTNS</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>MATERIAL/GROUP</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>FABRIC COMPOSITION</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL NET<br>WEIGHT</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL GROSS<br>WEIGHT</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL<br>CBM</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>UNIT</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>H.S. CODE</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>RATE <br> {{ item.currency_name }}/PK </b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>AMOUNT {{ item.currency_name }} </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">
                                            <td style="text-align:left;white-space: nowrap;" class="pt-6">{{ po.po_no }}/{{ po.stl_no }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.material_group }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.fabric_description }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.net_weight ? parseFloat(po.net_weight).toFixed(2) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.gross_weight ? parseFloat(po.gross_weight).toFixed(2) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.cbm ? parseFloat(po.cbm).toFixed(4) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">CM</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                            <td style="text-align:right;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                            <td style="text-align:right;white-space: nowrap;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:right;"><b>GRAND TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }} PK</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }} CTNS</b></td>
                                            <td></td>
                                            <td></td>
                                            <td style="text-align:center;"><b>{{ parseFloat(item.total_net_weight).toFixed(2) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseFloat(item.total_gross_weight).toFixed(2) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseFloat(item.total_cbm).toFixed(4) }}</b></td>
                                            <td style="text-align:center;"><b>CM</b></td>
                                            <td></td>
                                            <td></td>
                                            <td style="text-align:right;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>

                                        <tr>
                                            <td colspan="13" style="text-transform:uppercase;text-align:center;" :style="item.decleration ? '' : 'border-bottom:1px solid white;'">
                                                <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                            </td>
                                        </tr>
                                        <tr v-if="item.decleration">
                                            <td colspan="13" style="border:1px solid white;text-align:justify;padding:5px 5px 15px 5px; text-transform:uppercase;">
                                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                                    The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                                    this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                                    to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                                </p>
                                                <p v-if="parseInt(item.hr_unit_id) === 1">
                                                    The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                    indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                                    and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                                </p>
                                                <p v-if="parseInt(item.hr_unit_id) === 3">
                                                    The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                    indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                                    the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                                </p>

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered custom-table" width="100%">
                                    <tbody>

                                        <tr>
                                            <td style="padding:5px;text-transform:uppercase;vertical-align: top;" width="15%">
                                                <p style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0 0 5px 0;"><b>SHIPPING MARKS</b></p>
                                                <p style="margin:0;">G.S</p>
                                                <p style="margin:0;">Order No. : </p>
                                                <p style="margin:0;">Style No. : </p><br>
                                                <p style="margin:0;">C/No. : </p>
                                            </td>
                                            <td style="text-transform:uppercase;padding: 5px;vertical-align: top;" width="25%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                <div style="margin:0;" v-html="item.delivery_address"></div>
                                            </td>
                                            <td style="text-transform:uppercase;padding: 5px;vertical-align: top;" width="20%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                <div style="margin:0;" v-html="item.np_address"></div>
                                            </td>
                                            <td style="text-transform:uppercase;padding: 5px;vertical-align: top;" width="20%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Original Shipping Documents:</b></p>
                                                <div style="margin:0;" v-html="item.documents_address"></div>
                                            </td>
                                            <td style="text-transform:uppercase;padding: 5px;vertical-align: top;" width="20%">
                                                <template v-if="parseInt(item.lc_type) !== 4">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Advising Bank:</b></p>
                                                    <p style="margin:0;">
                                                        {{ item.negotiating_bank }}
                                                    </p>
                                                    <div style="margin:0;" v-html="item.lc_bank_branch_address"></div>
                                                    <p style="margin:0;">ACCOUNT NO: {{ item.lean_bank_acc_no }}</p>
                                                    <p style="margin:0;">SWIFT NO: {{ item.lean_bank_swift_code }}</p>
                                                </template>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div style="width:100%;border:1px solid black; margin-top:15px;padding:15px 0;" v-if="parseInt(item.tc_po) > 0 && hide_section === true">
                                    <table class="table table-borderless custom-table" width="100%">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO/MATERIAL</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL PIECES</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>TOTAL CTNS</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL NET WEIGHT</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL GROSS WEIGHT</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL CBM</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>H.S. CODE</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>FABRIC COMPOSITION</b></td>
                                            </tr>
                                            <template v-for="(po,i) in item.po_info">
                                                <tr  :key="i" v-if="parseInt(po.tc_status) === 1">
                                                    <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.po_no }}/{{ po.stl_no }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseFloat(po.net_weight).toFixed(2) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseFloat(po.gross_weight).toFixed(2) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseFloat(po.cbm).toFixed(4) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ po.fabric_description }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>
                        <!-- End :: G-Star Buyer -->

                        <!--  Start :: Winner Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 102">
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-align:center;" colspan="9">
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" rowspan="4" colspan="4">
                                            <p style="margin:0;margin-bottom:2px;"><b>A/C &amp; RISK:</b></p>
                                            <div style="margin:0;" v-html="item.address"></div>
                                        </td>
                                        <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>INVOICE NO.</b></td>
                                        <td colspan="2" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>:</b> {{ item.invoice_no }}</td>
                                        <td style="text-align:right;border-top:0px;border-left:0px;padding: 0 5px;border-right:0px;"><b>DATE:</b></td>
                                        <td style="text-align:right;border-top:0px;border-left:0px;padding: 0 5px;">{{ item.invoice_date }}</td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>{{ parseInt(item.lc_type) === 2 ? 'L/C NO.' : 'Contract NO.' }}</b></td>
                                        <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;white-space:nowrap;"><b>: </b>{{ item.elc_no }}</td>
                                        <td style="text-align:right;border-bottom:0px;border-left:0px;padding: 0 5px;border-right:0px;"><b>DATE: </b></td>
                                        <td style="text-align:right;border-bottom:0px;border-left:0px;padding: 0 5px;">{{ item.elc_date }}</td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 0 5px;border-bottom: 0;"><b>EXP NO.</b></td>
                                        <td colspan="2" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;border-bottom: 0;"><b>: </b> {{ item.exp_no }}</td>
                                        <td style="text-align:right;border-left:0px;padding: 0 5px;border-bottom: 0;border-right:0px;"><b>DATE: </b></td>
                                        <td style="text-align:right;border-left:0px;padding: 0 5px;border-bottom: 0;">{{ item.exp_date }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>MASTER LC.</b></td>
                                        <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b>{{ item.master_lc }}</td>
                                        <td style="text-align:right;border-bottom:0px;border-left:0px;padding: 0 5px;border-right:0px;"><b>DATE: </b></td>
                                        <td style="text-align:right;border-bottom:0px;border-left:0px;padding: 0 5px;">{{ item.master_lc_date }}</td>
                                    </tr>

                                   <tr>
                                        <td colspan="4" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;">
                                            <p style="margin:0;margin-bottom:2px;"><b>SHIPPER/EXPORTER/MANUFACTURER:</b></p>
                                            <p style="margin:0;">
                                                {{ item.hr_unit_name }} <br>
                                                {{ item.hr_unit_address }}
                                            </p>
                                        </td>
                                        <td colspan="3" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;white-space:nowrap;">
                                            <p style="margin:0;margin-bottom:2px;"><b>PAYING BANK:</b></p>
                                            <p style="margin:0;"> {{ item.lc_issue_bank }} </p>
                                            <p style="margin:0;" v-html="item.buyer_bank_branch_address"></p>
                                            <p><b>TERMS OF PAYMENT: </b> DA AT 90 DAYS FROM SHIP DATE</p>
                                        </td>
                                        <td colspan="2" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;white-space:nowrap;">
                                            <p style="margin:0;margin-bottom:2px;"><b>EXPORTER BANK:</b></p>
                                            <p style="margin:0;"> {{ item.negotiating_bank }}</p>
                                            <p style="margin:0;" v-html="item.lc_bank_branch_address"></p>
                                        </td>
                                   </tr>
                                   <tr>
                                        <td colspan="4" rowspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party</b></p>
                                            <div style="margin:5px 0;" v-html="item.np_address" class="custom-address" ></div>
                                        </td>
                                        <td colspan="5" style="border-bottom:0px;"></td>
                                   </tr>
                                   <tr>
                                        <td colspan="2" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border-right:0px;border-top:0px;border-bottom:0px;">
                                            <p style="margin:0;margin-bottom:2px;"><b>GOODS ORIGIN</b></p>
                                        </td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;">
                                            <p style="margin:0;margin-bottom:2px;"><b>:</b> BANGLADESH</p>
                                        </td>
                                   </tr>
                                   <tr>
                                        <td colspan="2" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border-right:0px;border-top:0px;border-bottom:0px;">
                                            <p style="margin:0;margin-bottom:2px;"><b>TERMS OF SHIPMENT</b></p>
                                        </td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;">
                                            <p style="margin:0;margin-bottom:2px;text-transform:uppercase;"><b style="text-transform:uppercase;">:</b> {{ item.incoterm }} BANGLADESH</p>
                                        </td>
                                   </tr>
                                   <tr>
                                        <td colspan="2" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border-right:0px;border-top:0px;">
                                            <p style="margin:0;margin-bottom:2px;"><b>SHIPMENT MODE</b></p>
                                        </td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;">
                                            <p style="margin:0;margin-bottom:2px;text-transform:uppercase;"><b style="text-transform:uppercase;">:</b> BY {{ item.shipping_mode_name }}</p>
                                        </td>
                                   </tr>
                                   <tr>
                                        <td colspan="2" style="padding-left:5px;text-transform:uppercase;"><b>CARRIER:</b><br> {{ item.ship_company_name }}</td>
                                        <td colspan="2" style="padding-left:5px;"><b>SAILING ON / ABOUT:</b><br> {{ item.vessel_sail }}</td>
                                        <td colspan="5" style="padding-left:5px;"><b>BILL OF LADING NO:</b> {{ item.bl_no }}</td>
                                   </tr>
                                   <tr>
                                        <td colspan="2" style="padding-left:5px;text-transform:uppercase;"><b>PORT OF LOADING:</b><br> {{ item.port_of_loading }}</td>
                                        <td colspan="2" style="padding-left:5px;text-transform:uppercase;"><b>FINAL DESTINATION:</b><br> {{ item.port_name }}, {{ item.destination }}</td>
                                        <td colspan="2" style="border-right:0px;padding-left:5px;"><b>REMARKS:</b> </td>
                                        <td colspan="3" style="border-left:0px;"><span><b>CAT NO:</b> {{ item.cat_no }}</span> <span style="float:right;margin-right:20px;"><b>HTS:</b> {{ item.hs_code }}</span></td>
                                   </tr>
                                   <tr>
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="2"><b>MARKS AND NUMBERS</b></td>
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="3"><b>DESCRIPTION OF GOODS</b></td>
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="2"><b>QUANTITY</b></td>
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>UNIT <br>PRICE</b></td>
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>VALUE<br>U.S. DOLLARS</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="border-right:0px;border-bottom:0;"></td>
                                        <td colspan="3" style="vertical-align:top;border-left:0px;border-right:0px;border-bottom:0;padding-top:10px;"><b style="text-decoration: underline;">READY MADE GARMENTS:</b></td>
                                        <td colspan="2" style="border-left:0px;border-right:0px;border-bottom:0;"></td>
                                        <td colspan="2" style="vertical-align:top;text-align:right;border-left:0px;border-bottom:0;padding-top:10px;"><b style="text-decoration: underline;text-transform:uppercase;">{{ item.incoterm }} {{ item.port_of_loading }}, BANGLADESH<br>IN U.S. DOLLARS</b></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;border-top:0px;border-right:0px;border-bottom:0;border-right:0px;text-transform:uppercase;" colspan="2"><b style="text-decoration: underline;">SHIPPING MARKS:</b></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;border-right:0px;text-transform:uppercase;padding-left:10px;"><b style="text-decoration: underline;">PO NO.</b></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;border-right:0px;text-transform:uppercase;padding-left:10px;"><b style="text-decoration: underline;">STYLE NO.</b></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;border-right:0px;text-transform:uppercase;"><b style="text-decoration: underline;">COLOR</b></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;border-right:0px;text-transform:uppercase;"><b style="text-decoration: underline;">QTY/PCS</b></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;border-right:0px;text-transform:uppercase;"><b style="text-decoration: underline;">CTN QTY</b></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;border-right:0px;text-transform:uppercase;"></td>
                                        <td style="text-align:center;border-top:0px;border-left:0px;border-bottom:0;text-transform:uppercase;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border-top:0px;border-right:0px;vertical-align:top;white-space:nowrap;padding-left:5px;padding-top:10px;" colspan="2" :rowspan="Object.values(item.po_info).length+2">
                                            FGL SHIPMENT<br>
                                            CANADA<br><br>
                                            WHITE WEAVE SPORTSWEAR<br><br>
                                            5800 FERRIER, MONTREAL,<br><br>
                                            QUEBEC H4P 1M7<br>
                                            PO #<br>
                                            STYLE NO.<br>
                                            STYLE NAME :<br>
                                            COLOR :<br>
                                            SIZE :<br>
                                            QNTY :<br>
                                            CTN NO.<br>
                                            MADE IN BANGALDESH<br>
                                            CTN NO.<br>
                                            MADE IN BANGALDESH<br>
                                            <br><br>
                                            <b>1 TO {{ parseInt(item.total_ctn_qty) }} CTN</b>
                                            <br>
                                            <br>
                                            <b style="text-decoration:underline;">FABRIC CONTENTS:</b>
                                            <p v-for="(fab_desc,i) in item.po_fabric_description" :key="i">{{ fab_desc }}</p>
                                        </td>
                                        <td colspan="3" style="border-left:0px;border-right:0px;border-bottom:0;border-top:0px;padding-top:10px;">
                                            <p v-for="(gd_desc,i) in item.po_garment_description" :key="i">{{ gd_desc }}</p>
                                        </td>
                                        <td colspan="4" style="border-left:0px;border-bottom:0;border-top:0px;"></td>

                                    </tr>
                                    <tr v-for="(po,k) in item.po_info" :key="k" style="height:30px;">
                                        <td style="text-align:center;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;padding-left:10px;">{{ po.po_no }}</td>
                                        <td style="text-align:center;white-space:nowrap;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;padding-left:10px;">{{ po.stl_no }}</td>
                                        <td style="text-align:center;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;">{{ po.pc9 }}</td>
                                        <td style="text-align:right;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;">{{ parseInt(po.inv_qty) }}</td>
                                        <td style="text-align:right;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                        <td style="text-align:right;padding-right:3px;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                        <td style="text-align:right;padding-right:3px;border-left:0px;border-bottom:0;border-top:0px;">{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="7" style="border-left:0px;border-top:0px;" :style="`height:${parseInt(460) - parseInt(Object.values(item.po_info).length * 30)}px;`"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align:right;padding:5px;"><b>TOTAL</b></td>
                                        <td style="text-align:right;padding:5px;"><b>{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                                        <td style="text-align:right;padding:5px;"><b>{{ parseInt(item.total_ctn_qty) }} CTN</b></td>
                                        <td style="text-align:right;padding:5px;"><b>USD</b></td>
                                        <td style="text-align:right;padding:5px;"><b>{{ item.currency_symbol }}{{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" style="text-align:center;text-transform:uppercase;padding:5px;"><b>IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="border-right:0px;border-bottom:0px;padding-left:5px;vertical-align:top;"><b style="text-decoration:underline;">REMARKS:</b></td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;vertical-align:top;"><b style="text-decoration:underline;">SALER/VENDOR NAME:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-bottom:0px;vertical-align:top;">WINNERS CREATIONS LTD.</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="border-right:0px;border-bottom:0px;border-top:0px;vertical-align:top;"></td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">ADDRESS:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;">HOUSE NO. 10-KA, ROAD NO.10, BARIDHARA, GULSHAN</td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:0px;border-bottom:0px;border-top:0px;padding-left:5px;vertical-align:top;"><b>TTL QUANTITY</b></td>
                                        <td style="border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b>:</b> {{ parseInt(item.total_invoice_qty) }} PCS</td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">ZIP CODE:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;">1212</td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:0px;border-bottom:0px;border-top:0px;padding-left:5px;vertical-align:top;"><b>TTL CARTONS</b></td>
                                        <td style="border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b>:</b> {{ parseInt(item.total_ctn_qty) }} CTN</td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">CITY:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;">DHAKA</td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:0px;border-bottom:0px;border-top:0px;padding-left:5px;vertical-align:top;"><b>TTL GRS WT.</b></td>
                                        <td style="border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b>:</b> {{ parseFloat(item.total_gross_weight).toFixed(2) }} KG</td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">COUNTRY:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;">BANGLADESH</td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:0px;border-bottom:0px;border-top:0px;padding-left:5px;vertical-align:top;"><b>TTL NET WT.</b></td>
                                        <td style="border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b>:</b> {{ parseFloat(item.total_net_weight).toFixed(2) }} KG</td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;">Tel: (88)-02-8832060, 8832421</td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:0px;border-bottom:0px;border-top:0px;padding-left:5px;vertical-align:top;"><b>TTL VOLUME</b></td>
                                        <td style="border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b>:</b> {{ parseFloat(item.total_cbm).toFixed(2) }} CBM</td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;">FAX: 88-02-9891702.</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="border-right:0px;border-bottom:0px;border-top:0px;vertical-align:top;"></td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">MANUFACTURER'S FULL NAME:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;text-transform:uppercase;vertical-align:top;">{{ item.hr_unit_name }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="border-right:0px;border-bottom:0px;border-top:0px;vertical-align:top;"></td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">ADDRESS:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;text-transform:uppercase;vertical-align:top;">{{ item.hr_unit_address }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" rowspan="3" style="text-align:center;border-right:0px;border-top:0px;padding:5px;vertical-align:top;"> <b style="text-decoration:underline;">"FREIGHT {{ item.feeder_mode ? item.feeder_mode : 'COLLECT' }}"</b></td>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-bottom:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">CITY:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;"> GAZIPUR</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-top:0px;border-bottom:0px;vertical-align:top;"><b style="text-decoration:underline;">ZIP CODE:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;border-bottom:0px;padding:5px;vertical-align:top;"> 1702</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align:right;border-right:0px;border-left:0px;border-top:0px;vertical-align:top;"><b style="text-decoration:underline;">COUNTRY:</b></td>
                                        <td colspan="3" style="text-align:left;border-left:0px;border-top:0px;padding:5px;vertical-align:top;"> BANGLADESH</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!--  End :: Winner Buyer -->

                        <!--  Start :: OVS Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 51">
                            <div style="width:100%" id="invoice_area">
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-align:center;border:none;" colspan="6">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">{{ item.hr_unit_name }}</h3>
                                            <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%" border="1">
                                <tbody>
                                    <tr>
                                        <td colspan="2" rowspan="4" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                                            <p style="margin:0;">
                                                    <b>{{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}</b>
                                            </p>
                                        </td>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice Number</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_date }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>L/C Number</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.elc_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.elc_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="2" :rowspan="Number(item.country_id) === 229 ? 7 : 6" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">{{parseInt(item.country_id) === 229 ? 'For Accounts & Risk Of/Consignee:' : 'For Accounts & Risk Of:'}}</b></p>
                                            <p style="margin:0;"><b v-html="item.address"></b></p>
                                        </td>
                                        <td width="25%" style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Exp No.</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_date }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>B/L No.</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.bl_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.vessel_sail }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Vessel Name & Voyage No.</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.feeder_vessel }} {{  item.feeder_voyage_no ? ', '+item.feeder_voyage_no : ''}}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Container No.</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.container }} </b></td>
                                    </tr>
                                    <tr v-if="Number(item.country_id) === 229">
                                        <td width="25%" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>e-TIN</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: 148277344574</b></td>
                                    </tr>
                                    <tr>
                                        <td :colspan="item.delivery_address ? 1 : 2" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" :width="item.delivery_address ? '25%' : '50%'">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.country_id) === 229 ? 'Delivery Address and Notify' : 'Notify'}}:</b></p>
                                            <p style="margin:0;"><b v-html="item.np_address"></b></p>
                                        </td>
                                        <td style="text-transform:uppercase;padding: 5px;vertical-align: top !important;" width="25%" v-if="item.delivery_address">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                <div style="margin:0;font-weight:bold;" v-html="item.delivery_address"></div>
                                            </td>
                                        <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="25%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">LC Issuing Bank:</b></p>
                                            <p style="margin:0;"><b>{{ item.lc_issue_bank }}</b></p>
                                            <p style="margin:0;"><b v-html="item.buyer_bank_branch_address"></b></p>
                                        </td>
                                        <td rowspan="5" colspan="3" width="25%" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                                            <p style="margin:0;margin-bottom:5px;"><b>{{item.b_name}} {{item.destination}}</b></p>
                                            <p style="margin:0;"><b>CARTON NO</b></p>
                                            <p style="margin:0;"><b>GROSS WEIGHT</b></p>
                                            <p style="margin:0;"><b>NET WEIGHT</b></p>
                                            <p style="margin:0;"><b>SUPPLIER ITEM CODE</b></p>
                                            <p style="margin:0;"><b>OVIESSE ITEM CODE</b></p>
                                            <p style="margin:0;"><b>PS PER INNER BOX/BLISTER</b></p>
                                            <p style="margin:0;"><b>TOTAL PCS PER MASTER</b></p>
                                            <p style="margin:0;"><b>CARTON</b></p>

                                        </td>
                                   </tr>
                                   <tr>
                                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Country Of Origin</b></td>
                                        <td width="30%" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: Bangladesh</b></td>

                                        <td rowspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="25%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Beneficiary Bank:</b></p>
                                            <p style="margin:0;"><b>{{ item.negotiating_bank }}</b></p>
                                            <p style="margin:0;"><b  v-html="item.lc_bank_branch_address"></b></p>
                                        </td>
                                   </tr>
                                   <tr>
                                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Term</b></td>
                                        <td width="30%" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{ item.incoterm }} {{ item.port_of_loading }}</b></td>
                                   </tr>
                                   <tr>
                                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Port Of Loading</b></td>
                                        <td width="30%" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{ item.port_of_loading }}, Bangladesh</b></td>
                                   </tr>
                                   <tr>
                                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Country Of Destination</b></td>
                                        <td width="30%" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{item.port_name}}, {{ item.destination }}</b></td>
                                   </tr>

                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%" border="1">
                                <tbody>
                                    <template v-if="parseInt(item.packing_data_length) > 0">
                                        <tr>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Style No.</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="2"><b>Goods Description</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Quantity</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Unit Price <br> {{ item.currency_name }} </b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Description</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Composition</b></td>
                                        </tr>

                                        <template v-for="(po,i) in item.packing_data">
                                            <template v-for="(head,j) in po.po_head_list">
                                                <template v-for="(pitem,k) in head.list">
                                                    <tr :key="i+'_'+j+'_'+k">
                                                        <td :rowspan="head.rowspan" style="white-space:nowrap;font-weight:bold;padding-left:5px;padding-right:5px;" v-if="k === 0" :style="item.packing_data_rowspan > 6 ? {paddingTop:'5px',paddingBottom:'5px'} : {paddingTop:'10px',paddingBottom:'10px'}">{{head.style}}</td>
                                                        <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;" :style="item.packing_data_rowspan > 6 ? {paddingTop:'5px',paddingBottom:'5px'} : {paddingTop:'10px',paddingBottom:'10px'}">{{pitem.description}}</td>
                                                        <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;" :style="item.packing_data_rowspan > 6 ? {paddingTop:'5px',paddingBottom:'5px'} : {paddingTop:'10px',paddingBottom:'10px'}" :rowspan="head.rowspan" v-if="k === 0">{{head.composition}}</td>
                                                        <td style="text-align:right;font-weight:bold;padding-left:5px;padding-right:5px;" :style="item.packing_data_rowspan > 6 ? {paddingTop:'5px',paddingBottom:'5px'} : {paddingTop:'10px',paddingBottom:'10px'}">{{pitem.qty}} Pcs</td>
                                                        <td style="text-align:right;font-weight:bold;padding-left:5px;padding-right:5px;" :style="item.packing_data_rowspan > 6 ? {paddingTop:'5px',paddingBottom:'5px'} : {paddingTop:'10px',paddingBottom:'10px'}">{{ item.currency_symbol }}{{number_format(pitem.unit_price)}}</td>
                                                        <td style="text-align:right;font-weight:bold;padding-left:5px;padding-right:5px;" :style="item.packing_data_rowspan > 6 ? {paddingTop:'5px',paddingBottom:'5px'} : {paddingTop:'10px',paddingBottom:'10px'}">{{ item.currency_symbol }}{{number_format(pitem.value)}}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </template>
                                    </template>

                                    <template v-else>
                                        <tr>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Style No.</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="2"><b>Goods Description</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Quantity</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Unit Price <br> {{ item.currency_name }} </b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Description</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Composition</b></td>
                                        </tr>
                                        <template v-for="(po,i) in item.packing_data">
                                            <template v-for="(head,j) in po.po_head_list">
                                                    <tr :key="i+'_'+j">
                                                        <td :rowspan="head.rowspan" style="white-space:nowrap;font-weight:bold;padding-left:5px;padding-right:5px;">{{head.style}}</td>
                                                        <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{head.description}}</td>
                                                        <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{head.composition}}</td>
                                                        <td style="text-align:right;font-weight:bold;padding-left:5px;padding-right:5px;">{{head.qty}} Pcs</td>
                                                        <td style="text-align:right;font-weight:bold;padding-left:5px;padding-right:5px;">{{ item.currency_symbol }}{{number_format(head.unit_price)}}</td>
                                                        <td style="text-align:right;font-weight:bold;padding-left:5px;padding-right:5px;">{{ item.currency_symbol }}{{number_format(head.value)}}</td>
                                                    </tr>
                                            </template>
                                        </template>
                                    </template>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td style="text-align:left;font-weight:bold;padding-left:5px;padding-right:5px;">
                                        Cat No: {{item.cat_no}}<br>
                                        H.S Code: {{item.hs_code}}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_carton)}} CTN</b></td>
                                        <td style="text-align:center;"><b>TOTAL</b></td>
                                        <td style="text-align:right; padding-left:5px; padding-right:5px;"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_qty)}} Pcs</b></td>
                                        <td></td>
                                        <td style="text-align:right; padding-left:5px;padding-right:5px;"><b>{{ item.currency_symbol }}{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.packing_value)}}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align:right;padding-left:5px;padding-right:5px;"><b>LESS {{item.inspection_charge}}% INSPECTION CHARGE =</b></td>
                                        <td style="text-align:right;padding-left:5px;padding-right:5px;"><b>{{ item.currency_symbol }}{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.total_discount_amount)}}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style=""></td>
                                        <td style="text-align:center;"><b>TOTAL</b></td>
                                        <td style="border-left:1px solid white;text-align:right;padding-left:5px;padding-right:5px;"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_qty)}} Pcs</b></td>
                                        <td  style="border-left:1px solid white;"></td>
                                        <td style="text-align:right;padding-left:5px;padding-right:5px;"><b>{{ item.currency_symbol }}{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.total_invoice_value)}}</b></td>
                                    </tr>
                                    <tr><td colspan="6" style="text-transform:uppercase;text-align: center;"><b style="text-transform:uppercase;">Total U.S. Dollars {{item.total_invoice_value_in_words}}</b></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table c-table" width="100%" border="1" style="margin-top:20px !important;" v-if="parseInt(item.packing_data_length) > 0">
                                <tbody>
                                    <tr>
                                        <td style="text-align:center;"><b>STYLE</b></td>
                                        <td style="text-align:center;"><b>GROUP</b></td>
                                        <td style="text-align:center;"><b>TOTAL QTY</b></td>
                                        <td style="text-align:center;"><b>CTN QTY</b></td>
                                        <td style="text-align:center;"><b>NET WT.</b></td>
                                        <td style="text-align:center;"><b>GROSS WT.</b></td>
                                        <td style="text-align:center;"><b>MEAS</b></td>
                                    </tr>
                                    <template v-for="(po,i) in item.packing_data">
                                        <template v-for="(head,j) in po.po_list">
                                            <tr :key="i+'_'+j">
                                                <td :rowspan="po.po_rowspan" style="white-space:nowrap;font-weight:bold;padding-left:5px;padding-right:5px;" v-if="j === 0">{{po.po_no}}</td>
                                                <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{head.gender}}</td>
                                                <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{new Intl.NumberFormat('en-IN').format(head.qty)}} Pcs</td>

                                                <template v-if="parseInt(view_type) === 1">
                                                    <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{new Intl.NumberFormat('en-IN').format(head.carton)}} Ctn</td>
                                                    <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(head.net_weight)}} Kgs</td>
                                                    <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(head.gross_weight)}} Kgs</td>
                                                    <td style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(head.cbm)}} CBM</td>
                                                </template>
                                                <template v-else>
                                                    <td v-if="j === 0" :rowspan="po.po_rowspan" style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">
                                                        {{new Intl.NumberFormat('en-IN').format(po.carton)}} Ctn
                                                    </td>
                                                    <td v-if="j === 0" :rowspan="po.po_rowspan" style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">
                                                        {{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(po.net_weight)}} Kgs
                                                    </td>
                                                    <td v-if="j === 0" :rowspan="po.po_rowspan" style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">
                                                        {{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(po.gross_weight)}} Kgs
                                                    </td>
                                                    <td v-if="j === 0" :rowspan="po.po_rowspan" style="text-align:center;font-weight:bold;padding-left:5px;padding-right:5px;">
                                                        {{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(po.cbm)}} CBM
                                                    </td>
                                                </template>
                                            </tr>
                                        </template>
                                    </template>
                                    <tr>
                                        <td style="text-align:center;" colspan="2"><b>Total</b></td>
                                        <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_qty)}} Pcs</b></td>
                                        <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_carton)}} Ctn</b></td>
                                        <td style="text-align:center;"><b>{{parseFloat(item.packing_net_weight).toFixed(2)}} Kgs</b></td>
                                        <td style="text-align:center;"><b>{{parseFloat(item.packing_gross_weight).toFixed(2)}} Kgs</b></td>
                                        <td style="text-align:center;"><b>{{parseFloat(item.packing_cbm).toFixed(2)}} CBM</b></td>

                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%" border="1" :style="parseInt(item.packing_data_length) > 0 && parseInt(item.gender) > 1 ? 'margin-top:10px !important;' : 'margin-top:0px !important;'" style="page-break-after: always;">
                                <tbody>
                                    <tr>
                                        <td width="20%" style="border-right:1px solid white;border-bottom: none;padding-left:5px;padding-right:5px;" :style="parseInt(item.packing_data_length) > 0 && parseInt(item.gender) > 1 ? '' : 'border-top:1px solid white;'"><b>Total Qty</b></td>
                                        <td width="2%" style="border-right:1px solid white;border-bottom: none;" :style="parseInt(item.packing_data_length) > 0 && parseInt(item.gender) > 1 ? '' : 'border-top:1px solid white;'"><b>:</b></td>
                                        <td width="20%" style="text-align:right;border-right:1px solid white;border-bottom: none;" :style="parseInt(item.packing_data_length) > 0 && parseInt(item.gender) > 1 ? '' : 'border-top:1px solid white;'"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_qty)}} Pcs</b></td>
                                        <td width="78%" colspan="3" style="border-bottom: none;" :style="parseInt(item.packing_data_length) > 0 && parseInt(item.gender) > 1 ? '' : 'border-top:1px solid white;'"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="border-right:1px solid white;border-top:none;border-bottom: none;padding-left:5px;padding-right:5px;"><b>Total Ctn</b></td>
                                        <td width="2%" style="border-right:1px solid white;border-top:none;border-bottom: none;"><b>:</b></td>
                                        <td width="20%" style="text-align:right;border-right:1px solid white;border-top:none;border-bottom: none;"><b>{{new Intl.NumberFormat('en-IN').format(item.packing_carton)}} CTN</b></td>
                                        <td width="78%" colspan="3" style="border-top:none;border-bottom: none;"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="border-right:1px solid white;border-top:none;border-bottom: none;padding-left:5px;padding-right:5px;"><b>Total Net Wt.</b></td>
                                        <td width="2%" style="border-right:1px solid white;border-top:none;border-bottom: none;"><b>:</b></td>
                                        <td width="20%" style="text-align:right;border-right:1px solid white;border-top:none;border-bottom: none;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.packing_net_weight)}} KGS</b></td>
                                        <td width="78%" colspan="3" style="border-top:none;border-bottom: none;"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="border-right:1px solid white;border-top:none;border-bottom: none;padding-left:5px;padding-right:5px;"><b>Total Gross Wt.</b></td>
                                        <td width="2%" style="border-right:1px solid white;border-top:none;border-bottom: none;"><b>:</b></td>
                                        <td width="20%" style="text-align:right;border-right:1px solid white;border-top:none;border-bottom: none;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.packing_gross_weight)}} KGS</b></td>
                                        <td width="78%" colspan="3" style="border-top:none;border-bottom: none;"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="border-right:1px solid white;border-top:none;padding-left:5px;padding-right:5px;"><b>Total CBM</b></td>
                                        <td width="2%" style="border-right:1px solid white;border-top:none;"><b>:</b></td>
                                        <td width="20%" style="text-align:right;border-right:1px solid white;border-top:none;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.packing_cbm)}} CBM</b></td>
                                        <td width="78%" colspan="3" style="border-top:none;"></td>
                                    </tr>

                                    <tr v-if="item.decleration">
                                        <td colspan="6" v-if="[96,99,229].includes(Number(item.country_id))" style="text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                                            <b>EXPORTER DELARATION:<br>THE EXPORTER OF THE PRODUCTS  COVERED BY THIS DOCUMENT DECLARES THAT, EXCEPT WHERE OTHERWISE CLEARLY INDICATED, AND IN COMPLIANCE WITH THE RUNNING  RULES IN THE EUROPEAN COMMUNITY,THESE  PRODUCTS ARE OF BANGLADESH ORIGIN</b>
                                        </td>
                                        <td colspan="6" v-else style="text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                                <b>REX DECLARATION :<br>The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ item.declaration_hscode }}</b>
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 1">
                                                <b>REX DECLARATION :<br>The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                                and that the origin criterion in "W" {{ item.declaration_hscode }}</b>
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 3">
                                                <b>REX DECLARATION :<br>The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                                the origin criterion in "W" {{ item.declaration_hscode }}</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr v-else>
                                        <td colspan="6" v-if="[96,99,229].includes(Number(item.country_id))" style="text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                                            <b>EXPORTER DELARATION:<br>THE EXPORTER OF THE PRODUCTS  COVERED BY THIS DOCUMENT DECLARES THAT, EXCEPT WHERE OTHERWISE CLEARLY INDICATED, AND IN COMPLIANCE WITH THE RUNNING  RULES IN THE EUROPEAN COMMUNITY,THESE  PRODUCTS ARE OF BANGLADESH ORIGIN</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                            <br><br></br>
                            <div style="width:100%;" id="weight_report" v-if="viewWeightReportModal">
                     
                                <table class="table table-bordered custom-table c-table weight-list-table" width="100%" border="1">
                                    <tbody>
                                         <tr>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+9" style="text-align:center;border:1px solid white;border-bottom:1px solid black;">
                                                <b style="font-size:15px;">{{item.hr_unit_name}}</b><br>
                                                <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+9" style="padding-top:10px;text-align:center;border-left:1px solid white;
                                            border-right:1px solid white;border-top:1px solid black;"><b style="font-size:13px;">WEIGHT LIST</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_no }}</b></td>
                                            <td colspan="4" rowspan="11" width="50%" style="text-transform:uppercase;vertical-align:middle !important;padding: 5px;border-bottom: 0px;">
                                                <div style="width:200px;margin:0 auto;border: 1px solid black;padding: 10px;">
                                                    <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                                                    <p style="margin:0;"><b>{{item.b_name}} {{item.destination}}</b></p>
                                                    <br>
                                                    <p style="margin:0;"><b>CARTON NO</b></p>
                                                    <p style="margin:0;"><b>GROSS WEIGHT</b></p>
                                                    <p style="margin:0;"><b>NET WEIGHT</b></p>
                                                    <p style="margin:0;"><b>SUPPLIER ITEM CODE</b></p>
                                                    <p style="margin:0;"><b>OVIESSE ITEM CODE</b></p>
                                                    <p style="margin:0;"><b>PS PER INNER BOX/BLISTER</b></p>
                                                    <p style="margin:0;"><b>TOTAL PCS PER MASTER</b></p>
                                                    <p style="margin:0;"><b>CARTON</b></p>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_date }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>L/C Number</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.elc_no }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.elc_date }}</b></td>
                                        </tr>

                                        <tr v-if="item.file_id">
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Exp No.</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_no }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_date }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>B/L No.</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.bl_no }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.vessel_sail }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Port Of Loading</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{ item.port_of_loading }}, Bangladesh</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Country Of Destination</b></td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+3" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{ item.destination }}</b></td>
                                        </tr>
                                        <tr>
                                            <template v-if="item.delivery_address">
                                            <td :colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px; border-bottom: 0px;" width="50%">

                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.country_id) === 229 ? 'Delivery Address and Notify' : 'Notify'}}:</b>
                                                    </p>
                                                <p style="margin:0;"><b v-html="item.np_address"></b></p>
                                            </td>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+1">
                                                <p style="margin:0;margin-bottom:2px;">
                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b>
                                                </p>
                                                <div style="margin:0;font-weight:bold;" v-html="item.delivery_address"></div>



                                            </td>
                                            </template>
                                            <template v-else>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px; border-bottom: 0px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.country_id) === 229 ? 'Delivery Address and Notify' : 'Notify'}}:</b></p>
                                                <p style="margin:0;"><b v-html="item.np_address"></b></p>
                                            </td>
                                            </template>

                                        </tr>

                                        <template v-for="(pdata,i) in weightReportData.packing_data">
                                            <template v-if="i === 0">
                                                <tr :key="i">
                                                    <td rowspan="2" style="text-align:center;"><b>STYLE</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>DIVISION</b></td>
                                                    <td :colspan="parseInt(weightReportData.total_column||0)" style="text-align:center;"><b>SIZE</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>GROUP</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>SIZE</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>TOTAL QTY</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>CTN QTY</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>NET WT.</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>GROSS WT.</b></td>
                                                    <td rowspan="2" style="text-align:center;"><b>MEAS</b></td>
                                                </tr>
                                                <tr :key="i+'_2'">
                                                    <td v-for="(size,j) in pdata.sizes" :key="j"  style="text-align:center;"><b>{{size}}</b></td>
                                                    <template v-if="(parseInt(weightReportData.total_column||0) - parseInt(pdata.total_column||0)) > 0">
                                                        <td style="font-weight:bold;" v-for="(s,sk) in (parseInt(weightReportData.total_column||0) - parseInt(pdata.total_column||0))" :key="i+'_'+sk"></td>
                                                    </template>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr :key="i+'_2'">
                                                    <td></td>
                                                    <td></td>
                                                    <td v-for="(size,j) in pdata.sizes" :key="j" style="text-align:center;"><b>{{size}}</b></td>
                                                    <template v-if="(parseInt(weightReportData.total_column||0) - parseInt(pdata.total_column||0)) > 0">
                                                        <td style="font-weight:bold;" v-for="(s,sk) in (parseInt(weightReportData.total_column||0) - parseInt(pdata.total_column||0))" :key="i+'_'+sk"></td>
                                                    </template>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            </template>
                                            <template v-for="(heading,h) in pdata.headlines">
                                                <tr v-for="(size,m) in heading.gender_list" :key="i+'_'+h+'_'+m">
                                                    <td v-if="h === 0 && m === 0" :rowspan="pdata.rowspan" style="text-align:center;font-weight:bold;">{{pdata.po_no}}</td>
                                                    <td v-if="m === 0" :rowspan="heading.rowspan" style="text-align:center;font-weight:bold;">{{heading.title}}</td>
                                                    <template v-if="m === 0">
                                                        <td :rowspan="heading.rowspan" v-for="(s,sk) in heading.sizes" :key="i+'_'+sk" style="text-align:center;font-weight:bold;">{{s.qty}}</td>
                                                    </template>

                                                    <template v-if="(parseInt(weightReportData.total_column||0) - parseInt(pdata.total_column||0)) > 0 && m === 0">
                                                        <td style="font-weight:bold;"  :rowspan="heading.rowspan" v-for="(s,sk) in (parseInt(weightReportData.total_column||0) - parseInt(pdata.total_column||0))" :key="i+'_'+sk"></td>
                                                    </template>

                                                    <td style="text-align:center;font-weight:bold;">{{size.gender}}</td>
                                                    <td style="text-align:center;font-weight:bold;">{{size.size_range}}</td>
                                                    <td style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN').format(size.qty)}} Pcs</td>

                                                    <template v-if="parseInt(view_type) === 1">
                                                        <td style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN').format(size.carton)}} Ctn</td>
                                                        <td style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(size.net_weight)}} Kgs</td>
                                                        <td style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(size.gross_weight)}} Kgs</td>
                                                        <td style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(size.cbm)}} CBM</td>
                                                    </template>
                                                    <template v-else>
                                                        <td  v-if="m === 0" :rowspan="heading.rowspan" style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN').format(heading.carton)}} Ctn</td>
                                                        <td  v-if="m === 0" :rowspan="heading.rowspan" style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(heading.net_weight)}} Kgs</td>
                                                        <td  v-if="m === 0" :rowspan="heading.rowspan" style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(heading.gross_weight)}} Kgs</td>
                                                        <td  v-if="m === 0" :rowspan="heading.rowspan" style="text-align:center;font-weight:bold;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(heading.cbm)}} CBM</td>
                                                    </template>

                                                </tr>
                                            </template>


                                            <tr :key="i+'_3'">
                                                <td :colspan="parseInt(weightReportData.total_column||0)+4" style="text-align:center;"><b>Total</b></td>
                                                <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(pdata.qty)}} Pcs</b></td>
                                                <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(pdata.carton)}} Ctn</b></td>
                                                <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(pdata.net_weight)}} Kgs</b></td>
                                                <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(pdata.gross_weight)}} Kgs</b></td>
                                                <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(pdata.cbm)}} CBM</b></td>
                                            </tr>

                                        </template>
                                        <tr>
                                            <td :colspan="parseInt(weightReportData.total_column||0)+4" style="text-align:center;"><b>Grand Total</b></td>
                                            <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(weightReportData.qty||0)}} Pcs</b></td>
                                            <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN').format(weightReportData.carton||0)}} Ctn</b></td>
                                            <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(weightReportData.net_weight||0)}} Kgs</b></td>
                                            <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(weightReportData.gross_weight||0)}} Kgs</b></td>
                                            <td style="text-align:center;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(weightReportData.cbm||0)}} CBM</b></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-borderless custom-table" width="100%" style="margin-top:10px !important;">
                                    <tbody>
                                        <tr>
                                            <td width="20%"><b>Total Qty</b></td>
                                            <td width="2%"><b>:</b></td>
                                            <td width="20%" style="text-align:right;"><b>{{new Intl.NumberFormat('en-IN').format(weightReportData.qty||0)}} Pcs</b></td>
                                            <td width="78%"></td>
                                        </tr>
                                        <tr>
                                            <td width="20%"><b>Total Ctn</b></td>
                                            <td width="2%"><b>:</b></td>
                                            <td width="20%" style="text-align:right;"><b>{{new Intl.NumberFormat('en-IN').format(weightReportData.carton||0)}} CTN</b></td>
                                            <td width="78%"></td>
                                        </tr>
                                        <tr>
                                            <td width="20%"><b>Total Net Wt.</b></td>
                                            <td width="2%"><b>:</b></td>
                                            <td width="20%" style="text-align:right;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(weightReportData.net_weight||0)}} KGS</b></td>
                                            <td width="78%"></td>
                                        </tr>
                                        <tr>
                                            <td width="20%"><b>Total Gross Wt.</b></td>
                                            <td width="2%"><b>:</b></td>
                                            <td width="20%" style="text-align:right;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(weightReportData.gross_weight||0)}} KGS</b></td>
                                            <td width="78%"></td>
                                        </tr>
                                        <tr>
                                            <td width="20%"><b>Total CBM</b></td>
                                            <td width="2%"><b>:</b></td>
                                            <td width="20%" style="text-align:right;"><b>{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(weightReportData.cbm||0)}} CBM</b></td>
                                            <td width="78%"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                         <!--  End :: OVS Buyer -->

                        <!--  Start :: SANMAR Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 56">
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="100%" colspan="2" style="text-transform:uppercase;text-align:center;position:relative;">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 16px;">COMMERCIAL INVOICE</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="100%" colspan="2" style="text-transform:uppercase;text-align:center;position:relative;">
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:15px;">MANUFACTURER'S NAME AND ADDRESS: {{ item.hr_unit_name }}</h4>
                                            <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:12px;">{{ item.hr_unit_address }}</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="30%" rowspan="2" style="vertical-align: top !important;padding:5px;"><b style="float: left;"> {{ parseInt(item.lc_type) === 2 ?  'L/C NO.:' : 'S/C No.:' }}  {{ item.elc_no }}</b><b style="float: right;">DATE: {{ dateFormat(item.elc_date) }}</b></td>
                                        <td width="50%" style="padding:5px;"><b style="float: left;">INV NO.: {{ item.invoice_no }}</b><b style="float:right;">DATE: {{ dateFormat(item.invoice_date) }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td width="50%" style="padding:5px;"><b style="float: left;">EXP NO.: {{ item.exp_no }}</b><b style="float: right;">DATE: {{ dateFormat(item.exp_date) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom:1px solid white;padding:5px;">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">S/C Issuing Bank Name & Address:</b></p>
                                            <p style="margin:0;"> {{ item.lc_issue_bank }} </p>
                                            <p style="margin:0;" v-html="item.buyer_bank_branch_address"></p>

                                        </td>
                                        <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom:1px solid white;padding:5px;">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Advising Bank:</b></p>
                                            <p style="margin:0;"> {{ item.negotiating_bank }}</p>
                                            <p style="margin:0;" v-html="item.lc_bank_branch_address"></p>

                                        </td>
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
                                                <!-- <div style="width:20%;text-transform:uppercase;float: left;"></div> -->
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TTL GROSS WEIGHT</div>
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</div>
                                            </div>
                                            <div style="width:100%;display: flex;justify-content: center;">
                                                <!-- <div style="width:20%;text-transform:uppercase;float: left;"></div> -->
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TTL NET WEIGHT</div>
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</div>
                                            </div>
                                            <div style="width:100%;display: flex;justify-content: center;">
                                                <!-- <div style="width:20%;text-transform:uppercase;float: left;"></div> -->
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TOTAL CBM</div>
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_cbm).toFixed(2) }} CBM</div>
                                            </div>
                                            <div style="width:100%;display: flex;justify-content: center;">
                                                <!-- <div style="width:20%;text-transform:uppercase;float: left;"></div> -->
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">CTN MEASUREMENT</div>
                                                <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;display: flex;">: <span v-html="item.ctn_measurement" style="margin-left: 2px;"></span></div>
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
                                            <td width="10%" style="padding:5px;text-align: center;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>UNIT PRICE<br>FOB/PC</b></td>
                                            <td width="23%" style="padding:5px;text-align: center;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>AMOUNT IN<br>US$</b></td>
                                        </tr>
                                        <template v-for="(group,i) in item.export_po_list">
                                            <tr :key="i+'_1'"><td width="100%" colspan="6" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid black !important;">{{ group.description }}</td></tr>
                                            <tr>
                                                <td width="25%" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid white;text-align: center;"><b style="text-decoration: underline;">PO.NO.</b></td>
                                                <td width="25%" style="padding:5px;border-right: 1px solid white;text-align: center;"><b style="text-decoration: underline;">STYLE NO.</b></td>
                                                <td width="50%" colspan="4" style="padding:5px;border-right: 1px solid black !important;"></td>
                                            </tr>
                                            <tr v-for="(po,j) in group.po_list" :key="i+'_'+j">
                                                <td width="25%" style="padding:3px 5px;border-left: 1px solid black !important;border-right: 1px solid white;text-align: center;"><b>{{ po.po_no }}</b></td>
                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.stl_no }}</b></td>
                                                <td width="10%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.qty }}</b></td>
                                                <td width="7%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.ctn_qty }}</b></td>
                                                <td width="10%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ item.currency_symbol }}{{ po.price }}</b></td>
                                                <td width="23%" style="padding:3px 5px;text-align: center;border-right: 1px solid black !important;"><b>{{ item.currency_symbol }}{{ po.value }}</b></td>
                                            </tr>
                                            <tr :key="i+'_2'"><td colspan="6" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid black !important;"><b>HTS CODE # {{ group.hs_code }} CATEGORY # {{ group.cat_no }}</b></td></tr>
                                        </template>
                                        <tr><td colspan="6" style="border-bottom: 1px solid black !important;border-left: 1px solid black !important;border-right: 1px solid black !important;"></td></tr>
                                        <tr>
                                            <td width="50%" colspan="2" style="padding:5px;border-left: 1px solid black !important;"><b>TOTAL</b></td>
                                            <td width="10%" style="padding:5px;border-right: 1px solid white;text-align: center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td width="7%" style="padding:5px;border-right: 1px solid white;text-align: center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td width="10%" style="padding:5px;border-right: 1px solid white;text-align: center;"></td>
                                            <td width="23%" style="padding:5px;text-align: center;border-right: 1px solid black !important;"><b>{{ item.currency_symbol }}{{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>
                                    </tbody>
                                </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr><td width="100%" colspan="5" style="padding:5px;text-transform:uppercase;text-align:center;"><b>U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b></td></tr>
                                    <tr><td width="100%" colspan="5" style="padding:5px;text-align: center;"><b>WE CERTIFY NO WOOD PACKING MATERIAL IS IN THIS SHIPMENT</b></td></tr>
                                    <tr><td width="100%" colspan="5" style="padding:5px;text-align: center;border-left:1px solid white;border-right:1px solid white;border-bottom:1px solid white;"><b>GOODS ARE OF BANGLADESH ORIGIN</b></td></tr>
                                </tbody>
                            </table>
                        </div>
                        <!--  End :: SANMAR Buyer -->

                        <!--  Start :: Yours Clothing Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 138">
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;position:relative;vertical-align:middle;" colspan="4">
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:center;padding: 5px;vertical-align:middle;">INVOICE NO. {{ item.invoice_no }}</td>
                                        <td colspan="2" style="text-align:center;padding: 5px;vertical-align:middle;">DATE.  {{ item.invoice_date }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="height:25px;"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:left;padding: 5px;vertical-align:middle;">FOR ACCOUNT AND RISK OF</td>
                                        <td colspan="2" style="text-align:center;padding: 5px;vertical-align:middle;">SHIPPER</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:left;padding: 5px;vertical-align:top;">
                                            <div style="margin:0;text-transform:uppercase;" v-html="item.address" class="custom-address"></div>
                                        </td>
                                        <td colspan="2" style="text-align:center;padding: 5px;vertical-align:top;">
                                            <div style="margin:0;text-transform:uppercase;" class="custom-address">
                                                {{ item.hr_unit_name }} <br>
                                                {{ item.hr_unit_address }}
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:left;padding: 5px;vertical-align:middle;">NOTIFY</td>
                                        <td colspan="2" style="text-align:center;padding: 5px;vertical-align:middle;">NEGOTIATING BANK</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align:left;padding: 5px;vertical-align:top;">
                                            <div style="margin:0;text-transform:uppercase;" v-html="item.np_address" class="custom-address"></div>
                                        </td>
                                        <td colspan="2" style="text-align:center;padding: 5px;vertical-align:top;">
                                            <div style="margin:0;text-transform:uppercase;" class="custom-address">
                                                {{ item.negotiating_bank }}<br>
                                                <span v-html="item.lc_bank_branch_address"></span>
                                                <br>Swift No: {{ item.lc_bank_branch_swift_code }}
                                                <br> A/C No - {{ item.lc_bank_branch_acc_no }}
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align:center;text-transform:uppercase;padding:5px;vertical-align:middle;">TERMS OF DELIVERY AND PAYMENT: {{ item.incoterm }} {{ item.port_of_loading }}.</td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="4" style="text-align:center;text-transform:uppercase;padding:5px;">
                                           DRAWN UNDER PURCHASE {{ parseInt(item.lc_type) === 2 ?  'L/C NO.':'CONTRACT NO.' }} {{ item.elc_no }} DATE: {{ item.elc_date }}.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align:center;text-transform:uppercase;padding:5px;vertical-align:middle;">APPLICANT BANK</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align:center;text-transform:uppercase;padding:5px;vertical-align:top;">
                                            <div style="margin:0;text-transform:uppercase;" class="custom-address">
                                                {{ item.lc_issue_bank }}<br>
                                                <span v-html="item.buyer_bank_branch_address"></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;">EXP NUMBER</td>
                                        <td width="25%" style="text-align:center;text-transform:uppercase;padding:5px;vertical-align:middle;">{{ item.exp_no }}</td>
                                        <td width="25%" style="vertical-align:middle;padding:5px;">EXP DATE</td>
                                        <td width="25%" style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">{{ item.exp_date }}</td>
                                    </tr>
                                    <tr>
                                        <td style="vertical-align:middle;padding:5px;">MODE OF SHIPMENT</td>
                                        <td style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">{{ item.shipping_mode_name }}</td>
                                        <td style="vertical-align:middle;padding:5px;">COUNTRY OF ORIGIN</td>
                                        <td style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">BANGLADESH</td>
                                    </tr>
                                    <tr>
                                        <td style="vertical-align:middle;padding:5px;">PORT OF LOADING</td>
                                        <td style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">{{ item.port_of_loading }}, BANGALDESH</td>
                                        <td style="vertical-align:middle;padding:5px;">PORT OF DESTINATION</td>
                                        <td style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">{{ item.port_name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="vertical-align:middle;padding:5px;">B/L NO</td>
                                        <td style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">{{ item.bl_no }}</td>
                                        <td style="vertical-align:middle;padding:5px;">B/L DATE</td>
                                        <td style="text-align:center;text-transform:uppercase;vertical-align:middle;padding:5px;">{{ item.bl_date }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td rowspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;vertical-align:middle;padding:5px;">ORDER NO.</td>
                                        <td rowspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;vertical-align:middle;padding:5px;">STYLE NO.</td>
                                        <td rowspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;vertical-align:middle;padding:5px;">COLOR</td>
                                        <td rowspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;vertical-align:middle;padding:5px;">QUANTITY <br>IN PCS</td>
                                        <td rowspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;vertical-align:middle;padding:5px;">DESCRIPTION OF GOODS</td>
                                        <td colspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;vertical-align:middle;padding:5px;"> {{ item.incoterm }} {{ item.port_of_loading }}</td>
                                    </tr>
                                    <tr>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                    </tr>
                                    <tr v-for="(po,i) in item.po_info" :key="i">
                                        <td style="text-align:left;vertical-align:middle;padding:5px;">{{ po.po_no }}</td>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;">{{ po.sl_no }}</td>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;">{{ po.pc9 }}</td>
                                        <td style="text-align:center;">{{ parseInt(po.inv_qty) }}</td>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;white-space:nowrap;">{{ po.garment_description }}</td>
                                        <td style="text-align:right;vertical-align:middle;padding:5px;">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                        <td style="text-align:right;vertical-align:middle;padding:5px;">{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                        <td style="height:25px;"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;">TOTAL</td>
                                        <td></td>
                                        <td style="text-align:right;vertical-align:middle;padding:5px;">{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" style="vertical-align:bottom;padding-top:10px;padding:5px;">
                                            FAB: {{ item.fabric_description }}
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;">TOTAL</td>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;">{{ parseInt(item.total_invoice_qty) }}</td>
                                        <td rowspan="2" colspan="4"></td>
                                        <td rowspan="2"></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td style="text-align:center;vertical-align:middle;padding:5px;">PCS</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="60%" colspan="2" style="border-top:0px;border-left: 1px solid;"></td>
                                        <td width="40%" style="border-top:0px;vertical-align:middle;padding:5px;border-right: 1px solid;">DESCRIPTION</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;">TOTAL QTY</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;">{{ parseInt(item.total_invoice_qty)  }}</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;">COMPOSITION</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;">TOTAL CTN</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;">{{ parseFloat(item.total_ctn_qty).toFixed(2)  }}</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;">COLOR/SIZE</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;">TOTAL G.W.</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;">{{ parseFloat(item.total_gross_weight).toFixed(2) }}</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;">PACKAGE</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;">TOTAL N.W.</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;">{{ parseFloat(item.total_net_weight).toFixed(2) }}</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;">PACKAGE WEIGHT</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;">CTN Measurement</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;">AS MENTIONED IN PACKING LIST</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;">QUANTITY</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;">TOTAL CBM:</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;">{{ parseFloat(item.total_cbm).toFixed(2) }}</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;">PO NO</td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="vertical-align:middle;padding:5px;border-left: 1px solid;border-bottom:1px solid;">H.S. CODE:</td>
                                        <td width="35%" style="vertical-align:middle;padding:5px;border-bottom:1px solid;">{{ item.hs_code }}</td>
                                        <td style="vertical-align:middle;padding:5px;border-right: 1px solid;border-bottom:1px solid;">SUPPLIER ITEM NO</td>
                                    </tr>

                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="10%" style="border-top:0px;vertical-align:top;padding:5px;border-right:0;"> Notes:</td>
                                        <td width="90%" style="text-align:justify;border-top:0px;vertical-align:top;padding:5px;border-left:0;">
                                            The exporter of the products covered by this document customs identification number {{ item.shipping_bill_no }} declares that,
                                            except where otherwise clearly indicated, these products are of BANGLADESH preferential origin in accordance with
                                            the rules of origin of the Generalised Scheme of Preferences of the UK and that the origin criterion met is 'W' "{{ item.declaration_hscode }}".

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!--  End :: Yours Clothing Buyer -->

                        <!--  Start :: VAP Sourcing Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 123">
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;position:relative;vertical-align:middle;" colspan="8">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 16px;">{{ item.hr_unit_name }}</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;position:relative;vertical-align:middle;" colspan="8">
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 14px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" rowspan="3" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%" >
                                            <p style="margin:0;margin-bottom:2px;">01<b style="margin:0;"> &nbsp;&nbsp; Shipper/Exporter:</b></p>
                                            <p style="margin:0;">
                                                <b>{{ item.hr_unit_name }}</b> <br> {{ item.hr_unit_address }}
                                            </p>
                                        </td>
                                        <td width="35%" colspan="3" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;border-bottom:0px;padding: 5px;vertical-align: middle;">10 <b>&nbsp;&nbsp;Invoice No.: {{ item.invoice_no }}</b></td>
                                        <td width="15%" style="text-align:right;border-top:0px;border-left:0px;border-bottom:0px;padding: 5px;vertical-align: middle;"><b>DT: {{ item.invoice_date }}</b></td>

                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="3" style="text-align:left;border-top:0px;border-bottom:0px;border-left:0px;border-right:0px;border-bottom:0px;padding: 5px;vertical-align: middle;">11 <b>&nbsp;&nbsp;{{ parseInt(item.lc_type) === 2 ?  'L/C No.':'Contract No.' }}: {{ item.elc_no }}</b></td>
                                        <td style="text-align:right;border-top:0px;border-bottom:0px;border-left:0px;border-bottom:0px;padding: 5px;vertical-align: middle;"><b>DT: {{ item.elc_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="3" style="text-align:left;border-top:0px;border-left:0px;border-left:0px;border-right:0px;padding: 5px;vertical-align: middle;">12 <b>&nbsp;&nbsp;Exp No.: {{ item.exp_no }}</b></td>
                                        <td style="text-align:right;border-top:0px;border-left:0px;padding: 5px;vertical-align: middle;"><b>DT: {{ item.exp_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;">02 <b style="margin:0;">&nbsp;&nbsp;FOR ACCOUNT &amp; RISK OF:</b></p>
                                            <div v-html="item.address"></div>
                                        </td>
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;">13 <b style="margin:0;">&nbsp;&nbsp;NAME &amp; ADDRESS OF NEGOTIATING BANK:</b></p>
                                            <div style="margin:0;">
                                                <b>{{ item.negotiating_bank }}</b><br>
                                                <div v-html="item.lc_bank_branch_address" style="margin:0;"></div>
                                                <div style="margin:0;">
                                                    <b>A/C#</b> {{ item.lc_bank_branch_acc_no }}<br>
                                                    <b>Swift#</b>{{ item.lc_bank_branch_swift_code }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;">03 <b style="margin:0;">&nbsp;&nbsp;NOTIFY PARTY AND CONSIGNEE:</b></p>
                                            <div v-html="item.np_address" style="margin:0;margin-top:-5px;"></div>
                                        </td>
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;">14 <b style="margin:0;">&nbsp;&nbsp;PAYMENT MODE:</b></p>
                                            <div style="margin:0;">TT PAYMENT AGAINST COPY OF BILL OF LADING</div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-transform:uppercase;padding: 5px;">04 &nbsp;&nbsp;TERMS OF DELIVERY: {{ item.incoterm }}, BANGLADESH</td>
                                        <td colspan="4" style="padding: 5px;">15 &nbsp;&nbsp;CONSIGNMENT OF: READYMADE GARMENTS</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-transform:uppercase;padding: 5px;">05 &nbsp;&nbsp;PORT OF LOADING: {{ item.port_of_loading }}, BANGLADESH</td>
                                        <td colspan="4" style="text-transform:uppercase;padding: 5px;">16 &nbsp;&nbsp;DISPATCH: BY {{ item.shipping_mode_name }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-transform:uppercase;padding: 5px;">06 &nbsp;&nbsp;PORT OF DELIVERY: {{ item.port_name }}</td>
                                        <td colspan="4" style="padding: 5px;">17 &nbsp;&nbsp;CONTAINER NO:</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-transform:uppercase;padding: 5px;">07 &nbsp;&nbsp;FEEDER VESSEL: {{ item.feeder_vessel }}</td>
                                        <td colspan="4" style="padding: 5px;">18 &nbsp;&nbsp;SEAL NO:</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="padding: 5px;">08 &nbsp;&nbsp;SHIPPING ON BOARD: </td>
                                        <td colspan="4" style="padding: 5px;">19 &nbsp;&nbsp;CARGO GROSS WEIGHT: {{ item.total_gross_weight > 0 ? item.total_gross_weight+' KGS' : ''  }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="padding: 5px;">09 &nbsp;&nbsp;BILL OF LOADING NO: {{ item.bl_no }}</td>
                                        <td colspan="4" style="padding: 5px;">20 &nbsp;&nbsp;CARGO VOLUME: {{ item.total_cbm > 0 ? item.total_cbm+' CBM' : ''}}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="border-top:0px;text-align:center;"><b>ITEM NO</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>DESCRIPTION OF GOODS</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>PO NUMBER</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>H.S. CODE NO</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>CTN QNTY</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>QUANTITY</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>UNIT PRICE (FOB CTG.)</b></td>
                                        <td style="border-top:0px;text-align:center;"><b>AMOUNT</b></td>
                                    </tr>
                                    <tr v-for="(po,i) in item.po_info" :key="i">
                                        <td style="text-align:center;white-space:nowrap;">{{ po.stl_no }}</td>
                                        <td style="text-align:center;text-transform:uppercase;white-space:nowrap;">{{ po.garment_description }}</td>
                                        <td style="text-align:center;white-space:nowrap;">{{ po.po_no }}</td>
                                        <td style="text-align:center;">{{ po.hs_code }}</td>
                                        <td style="text-align:center;">{{po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                        <td style="text-align:center;">{{parseInt(po.inv_qty) }} PCS</td>
                                        <td style="text-align:center;">US{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                        <td style="text-align:center;white-space:nowrap;">US{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="height:30px;"></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align:right;"><b>TOTAL</b></td>
                                        <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                        <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                                        <td></td>
                                        <td style="text-align:center;white-space:nowrap;"><b>US{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" style="height:20px;"></td>
                                    </tr>
                                    <tr v-if="item.decleration">
                                        <td colspan="8" style="text-align:justify;text-transform:uppercase;border:0px;padding-top:10px;padding-bottom:10px;">
                                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                                The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 1">
                                                The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                                and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 3">
                                                The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                                the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="padding: 5px;"><b>SHIPPING MARKS</b></td>
                                        <td colspan="6" style="border-top:0px;border-right:0px;border-bottom:0px;padding:5px;"><b>FABRICATION: {{ item.fabric_description }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="padding: 5px;">
                                            P.O. NUMBER:<br>
                                            STYLE NO:<br>
                                            DESCRIPTION:<br>
                                            COLOUR:<br>
                                            SIZE:<br>
                                            QUANTITY:<br>
                                            MONTH/YEAR:<br>
                                            CARTON NUMBER:
                                        </td>
                                        <td colspan="6" style="border-top:0px;border-right:0px;border-bottom:0px;vertical-align:middle;padding:5px;text-transform:uppercase;"><b>TOTAL U.S. DOLLARS: {{ item.total_invoice_value_in_words }}</b></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <!--  End :: VAP Sourcing Buyer -->

                        <!--  Start :: BORCH Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 72 || parseInt(item.mr_buyer_b_id) === 121">

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;" width="100%" colspan="2">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">{{ item.hr_unit_name }}</h3>
                                            <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}<br>
                                                    {{ item.hr_unit_telephone }}
                                                </b>
                                            </p>
                                        </td>
                                        <td style="padding: 5px 0;" width="50%">
                                            <table v-if="item.file_id" class="table table-borderless" width="100%" style="margin:0px;">
                                                <tbody>
                                                    <tr>
                                                        <td width="23%" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>Invoice No.</b></td>
                                                        <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>: {{ item.invoice_no }}</b></td>
                                                        <td width="10%" style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>Date</b></td>
                                                        <td width="20%" style="text-align:left;border-top:0px;border-right:0px;border-left:0px;padding: 0px 5px 5px 5px;"><b>: {{ item.invoice_date }}</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                                                        <td style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: {{ item.exp_no }}</b></td>
                                                        <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                                                        <td style="text-align:left;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: {{ item.exp_date }}</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>{{ parseInt(item.lc_type) === 2 ?  'L/C No.':'Contract No.' }}</b></td>
                                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>: {{ item.elc_no }}</b></td>
                                                        <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>Date</b></td>
                                                        <td style="text-align:left;border-bottom:0px;border-right:0px;border-left:0px;padding: 5px 5px 0px 5px;"><b>: {{ item.elc_date }}</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                                            <p style="margin:0;">
                                                <b>{{ item.negotiating_bank }}</b><br>
                                                <b v-html="item.lc_bank_branch_address"></b><br>
                                                <b>Swift No: {{ item.lc_bank_branch_swift_code }}<br> Account No: {{ item.lc_bank_branch_acc_no }}</b>
                                            </p>
                                        </td>

                                        <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.lc_type) === 2 ? 'L/C' : 'Contract' }} Issuing Bank:</b></p>
                                            <p style="margin:0;">
                                                <b>{{ item.lc_issue_bank }}</b><br>
                                                <b v-html="item.buyer_bank_branch_address"></b><br>
                                                <b>Swift : NDEA DK KK</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <template v-if="!item.delivery_address && item.notify_party_contacts.length === 0">
                                        <tr v-if="item.file_id">
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;">
                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47 || parseInt(item.mr_buyer_b_id) === 56">Applicant:</b>
                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                </p>
                                                <p style="margin:0;">
                                                    <b v-if="parseInt(item.mr_buyer_b_id) === 44">
                                                        GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                    </b>
                                                    <b v-html="item.address" v-else></b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.mr_buyer_b_id) === 44 ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address"></div>

                                                <!-- <p style="margin:0;">
                                                    <b v-html="item.np_address"></b>
                                                </p> -->
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <template v-if="item.delivery_address && item.notify_party_contacts.length > 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47">Applicant:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <b v-if="parseInt(item.mr_buyer_b_id) === 44">
                                                            GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                        </b>
                                                        <b v-html="item.address" v-else></b>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                        <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>

                                                    </template>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.mr_buyer_b_id) === 44 ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                    <div style="margin:5px 0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>
                                                    <!-- <p style="margin:0;">
                                                        <b v-html="item.np_address"></b>
                                                    </p> -->
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.country_id) === 99 ? 'Delivery To' : 'Delivery Address:' }}</b></p>
                                                    <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                                    <!-- <p style="margin:0;">
                                                        <b v-html="item.delivery_address"></b>
                                                    </p> -->
                                                </td>

                                            </tr>
                                        </template>

                                        <template v-if="item.delivery_address && item.notify_party_contacts.length === 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47">Applicant:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                    </p>
                                                    <p style="margin:0;margin-bottom:10px;">
                                                        <b v-if="parseInt(item.mr_buyer_b_id) === 44">
                                                            GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                        </b>
                                                        <b v-html="item.address" v-else></b>
                                                    </p>
                                                </td>

                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" rowspan="2">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.country_id) === 99 ? 'Delivery To' : 'Delivery Address:' }}</b></p>
                                                    <div style="margin:0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                                    <!-- <p style="margin:0;">
                                                        <b v-html="item.delivery_address"></b>
                                                    </p> -->
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.mr_buyer_b_id) === 44 ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                    <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>
                                                    <!-- <p style="margin:0;">
                                                        <b v-html="item.np_address"></b>
                                                    </p> -->
                                                </td>
                                            </tr>
                                        </template>

                                        <template v-if="!item.delivery_address && item.notify_party_contacts.length > 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47">Applicant:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                    </p>
                                                    <p style="margin:0;margin-bottom:10px;">
                                                        <b v-if="parseInt(item.mr_buyer_b_id) === 44">
                                                            GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                        </b>
                                                        <b v-html="item.address" v-else></b>
                                                    </p>
                                                </td>

                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" rowspan="2">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                        <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address" :key="i+'2'"></div>
                                                        <!-- <p style="margin:0;margin-bottom:5px;" :key="i+'2'">
                                                            <b v-html="party.address"></b>
                                                        </p> -->
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{parseInt(item.mr_buyer_b_id) === 44 ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                    <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>
                                                    <!-- <p style="margin:0;">
                                                        <b v-html="item.np_address"></b>
                                                    </p> -->
                                                </td>
                                            </tr>
                                        </template>
                                    </template>

                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%" >
                                <tbody>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 121">
                                        <td width="100%" colspan="4" style="text-align:center;border-top:0px;text-transform:uppercase;padding:5px;"><b>TERMS OF DELIVERY AND PAYMENT: 90 Days At Sight</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td width="25%" :style="parseInt(item.mr_buyer_b_id) === 72 ? 'border-top:0px;' : ''" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin : Bangladesh</b></td>
                                        <td width="25%" :style="parseInt(item.mr_buyer_b_id) === 72 ? 'border-top:0px;' : ''" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading : {{ item.port_of_loading }}</b></td>
                                        <td width="25%" :style="parseInt(item.mr_buyer_b_id) === 72 ? 'border-top:0px;' : ''" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode : {{ item.shipping_mode_name }}</b></td>
                                        <td width="25%" :style="parseInt(item.mr_buyer_b_id) === 72 ? 'border-top:0px;' : ''" style="text-align:left;text-transform:uppercase;padding:5px;"><b>Inco Term : {{ item.incoterm }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Final Destination : {{ item.destination }}</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port Of Discharge : {{ item.port_name }}</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Feeder VSL : {{ item.feeder_vessel }} {{ item.feeder_voyage_no }}</b></td>
                                        <td style="text-align:left;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About : {{ item.vessel_sail }}</b></td>
                                    </tr>

                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">

                                    <tbody>
                                        <tr>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>Style No.</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;width:200px;"><b>Description Of Goods</b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabrication</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>HS Code</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">
                                            <td style="text-align:center;" class="pt-6">{{ po.po_no }}</td>
                                            <td style="text-align:center;" class="pt-6" >{{ po.stl_no }}</td>
                                            <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.garment_description }}</td>
                                            <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6" >{{ po.fabric_description }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseInt(view_type) === 1 ? parseFloat(po.unit_price).toFixed(2) : parseFloat(po.custom_price).toFixed(2) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseInt(view_type) === 1 ? parseFloat(po.value).toFixed(2) :  parseFloat(po.custom_total).toFixed(2) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:right;" colspan="5"><b>TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseInt(view_type) === 1 ? parseFloat(item.total_invoice_value).toFixed(2) :  parseFloat(item.custom_total).toFixed(2) }}</b></td>


                                        </tr>
                                        <tr>
                                            <td colspan="9" style="text-transform:uppercase;text-align:center;">
                                                <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ parseInt(view_type) === 1 ? item.total_invoice_value_in_words : item.custom_total_invoice_value_in_words }}</b>
                                            </td>

                                        </tr>
                                    </tbody>
                            </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>

                                    <tr>
                                        <td width="20%" style="text-align:left;padding-top:5px;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                                        <td style="text-align:left;padding-top:5px;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KG</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: {{ parseFloat(item.total_net_weight).toFixed(2) }} KG</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseFloat(item.total_cbm).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="text-align:left;padding-left:5px;padding-bottom:5px;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                                        <td  style="text-align:left;text-transform:uppercase;padding-bottom:5px;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ item.carton_measurement }}</b></td>
                                    </tr>


                                    <tr v-if="item.decleration">
                                        <td colspan="11" style="text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                                <b>DECLARATION :</b><br>The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 1">
                                                <b>DECLARATION :</b><br>The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                                and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 3">
                                                <b>DECLARATION :</b><br>The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                                the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!--  End :: BORCH Buyer -->

                        <!--  Start :: Inditex Group Buyer -->
                        <div style="width:100%" id="printArea" v-else-if="parseInt(item.mr_buyer_b_id) === 162">

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;" width="100%" colspan="6">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">{{ item.hr_unit_name }}</h3>
                                            <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;" width="100%" colspan="6">
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;vertical-align:middle !important;padding: 5px;" width="20%">
                                            <p style="margin:0;"><b style="margin:0;">BUYER</b></p>
                                        </td>

                                        <td style="text-transform:uppercase;vertical-align:middle !important;padding: 5px;" width="25%">
                                            <p style="margin:0;"><b style="margin:0;">BUYER BANK</b></p>
                                        </td>
                                        <td width="17.5%" style="vertical-align:middle !important;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>Medici Invoice No.</b></td>
                                        <td width="24%" style="vertical-align:middle !important;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>: </b></td>
                                        <td width="4%" style="vertical-align:middle !important;text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>Date</b></td>
                                        <td width="9.5%" style="vertical-align:middle !important;text-align:left;border-top:0px;border-left:0px;padding: 0px 5px ;"><b>: </b></td>
                                    </tr>
                                    <tr>

                                        <td rowspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="20%">
                                            <p style="margin:0;"><b v-html="item.address"></b></p>
                                        </td>

                                        <td rowspan="3" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="25%">
                                            <p style="margin:0;">
                                                <b>{{ item.lc_issue_bank }}</b><br>
                                                <b>
                                                    Account Name: MEDICI FASHON DMCC<br>
                                                    Account No: 023-525819-101<br>
                                                    Swift Code: BBMEAEAD<br>
                                                    IBAN No: AE02 0200 0000 2352 5819 101 <br>
                                                    Currency: USD

                                                </b>
                                            </p>
                                        </td>
                                        <td style="vertical-align:middle !important;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>Manufacturer Invoice No.</b></td>
                                        <td style="vertical-align:middle !important;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>: {{ item.invoice_no }}</b></td>
                                        <td style="vertical-align:middle !important;text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>Date</b></td>
                                        <td style="vertical-align:middle !important;text-align:left;border-top:0px;border-left:0px;padding: 0px 5px;"><b>: {{ item.invoice_date }}</b></td>
                                    </tr>

                                    <tr>
                                        <td style="vertical-align:middle !important;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>{{ parseInt(item.lc_type) === 2 ? 'LC' : 'SC' }} No</b></td>
                                        <td style="vertical-align:middle !important;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>: {{ item.elc_no }}</b></td>
                                        <td style="vertical-align:middle !important;text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0px 5px;"><b>Date</b></td>
                                        <td style="vertical-align:middle !important;text-align:left;border-bottom:0px;border-left:0px;padding: 0px 5px;"><b>: {{ item.elc_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="vertical-align:middle !important;text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Exp No.</b></td>
                                        <td style="vertical-align:middle !important;text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>: {{ item.exp_no }}</b></td>
                                        <td style="vertical-align:middle !important;text-align:right;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td style="vertical-align:middle !important;text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_date }}</b></td>
                                    </tr>

                                    <tr>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:middle !important;padding: 5px;" width="20%">
                                            <p style="margin:0;"><b style="margin:0;">MANUFACTURER</b></p>
                                        </td>
                                        <td style="text-transform:uppercase;vertical-align:middle !important;text-decoration-thickness: 2px;padding: 5px;" width="25%">
                                            <p style="margin:0;"><b style="margin:0;">MANUFACTURER BANK</b></p>
                                        </td>

                                        <td colspan="4" style="text-transform:uppercase;vertical-align:middle !important;text-decoration-thickness: 2px;padding: 5px;" width="55%">
                                            <p style="margin:0;"><b style="margin:0;">SHIPMENT DETAILS</b></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="20%">
                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}<br>
                                                    {{ item.hr_unit_telephone }}
                                                </b>
                                            </p>
                                        </td>
                                        <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="25%">
                                           <p style="margin:0;">
                                                <b>{{ item.negotiating_bank }}</b><br>
                                                <b v-html="item.lc_bank_branch_address"></b><br>
                                                <b>Swift No: {{ item.lc_bank_branch_swift_code }}<br> Account No: {{ item.lc_bank_branch_acc_no }}</b>
                                            </p>
                                        </td>
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="55%">
                                            <div style="width:100%;">
                                                <div style="width:43%;float:left;"><b>Forwarder</b></div><div style="width:57%;float:left;"><b style="text-transform:uppercase;">: {{ item.ship_company_name }}</b> </div>
                                                <div style="width:43%;float:left;"><b>Transport Method</b></div><div style="width:57%;float:left;"><b style="text-transform:uppercase;">: {{ item.shipping_mode_name }}</b> </div>
                                                <div style="width:43%;float:left;"><b>BL/HAWB No</b></div><div style="width:57%;float:left;"><b>: {{ item.bl_no ? item.bl_no : 'TBC' }}</b> </div>
                                                <div style="width:43%;float:left;"><b>BL Date</b></div><div style="width:57%;float:left;"><b>: {{ item.bl_date ? item.bl_date : 'TBC' }}</b> </div>
                                                <div style="width:43%;float:left;"><b>Shipment Date</b></div><div style="width:57%;float:left;"><b>: {{ item.vessel_sail ? item.vessel_sail : 'TBC' }}</b> </div>
                                                <div style="width:43%;float:left;"><b>Payment Term</b></div><div style="width:57%;float:left;"><b>: CAD 15 DAYS</b> </div>
                                                <div style="width:43%;float:left;"><b>Shipment Term</b></div><div style="width:57%;float:left;"><b style="text-transform:uppercase;">: {{ item.incoterm }} {{ item.port_of_loading }} Port (Incoterms 2020)</b> </div>
                                                <div style="width:43%;float:left;"><b>Country of Origin</b></div><div style="width:57%;float:left;"><b>: BANGLADESH</b> </div>
                                                <div style="width:43%;float:left;"><b>Port/Airport of Departure</b></div><div style="width:57%;float:left;"><b style="text-transform:uppercase;">: {{ item.port_of_loading }}, BANGLADESH</b> </div>
                                                <div style="width:43%;float:left;"><b>Port/Airport of Destination</b></div><div style="width:57%;float:left;"><b style="text-transform:uppercase;">: {{ item.port_name }}, {{ item.destination }}</b> </div>
                                                <div style="clear:both;"></div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="text-transform:uppercase;vertical-align:middle !important;padding: 0 5px !important;" width="20%">
                                            <p style="margin:0;"><b style=":0;">CONSIGNEE</b></p>
                                        </td>
                                        <td style="text-transform:uppercase;vertical-align:middle !important;padding: 0 5px !important;" width="25%">
                                            <p style="margin:0;"><b style=":0;">CONSIGNEE BANK</b></p>
                                        </td>
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:middle !important;padding: 0 !important;" width="55%">
                                            <div style="width:100%;display:flex;justify-content:space-between;">
                                                <template v-if="Object.values(item.notify_party_contacts).length > 0">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <div :key="i" style="width:50%;padding:5px 0;" :style="i === 1 ? 'border-left:1px solid black;' : ''">
                                                            <b style="padding-left:5px;">NOTIFY {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}</b>
                                                        </div>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <div style="width:100%;">
                                                       <b style="margin:0;">NOTIFY 1</b>
                                                    </div>
                                                </template>
                                            </div>
                                        </td>

                                    </tr>

                                    <tr>
                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 0 5px !important;" width="20%">
                                            <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>
                                        </td>
                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 0 5px !important;" width="25%">

                                        </td>
                                        <td colspan="4" style="text-transform:uppercase;vertical-align:middle !important;padding: 0 5px !important;" width="55%">
                                            <div style="width:100%;display:flex;justify-content:space-between;">
                                                <template v-if="Object.values(item.notify_party_contacts).length > 0">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <div :key="i" style="width:50%;min-height:80px;padding-left:5px;" :style="i === 1 ? 'border-left:1px solid black;' : ''">
                                                            <div style="margin:0;font-weight: bold;" v-html="party.address" class="custom-address" ></div>
                                                        </div>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <div style="width:100%;">

                                                    </div>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>Style No.</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>Snipes PO</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Description Of Goods</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>HS Code</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Shipped<br> Qty (CTN)</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Shipped <br>Qty (Pcs)</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> (USD) </b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Total Amount <br> (USD) </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">
                                            <td width="15%" style="text-align:center;">{{ po.po_no }}</td>
                                            <td width="15%" style="text-align:center;" >{{ po.stl_no }}</td>
                                            <td width="7%" style="text-align:center;">{{ po.sl_no }}</td>
                                            <td width="22%" style="text-align:center;" >{{ po.fabric_description }}</td>
                                            <td width="9%" style="text-align:center;">{{ po.hs_code }}</td>
                                            <td width="8%" style="text-align:center;">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td width="8%" style="text-align:center;">{{ parseInt(po.inv_qty) }}</td>
                                            <td width="6%" style="text-align:right;padding-right:5px;">{{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                            <td width="10%" style="text-align:right;padding-right:5px;">{{ parseFloat(po.value).toFixed(2) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:right;" colspan="4"></td>
                                            <td style="text-align:center;"><b>TOTAL UNIT</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td style="text-align:center;"><b>USD</b></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-transform:uppercase;text-align:left;padding:5px;vertical-align:middle !important;">
                                                <b>AMOUNT IN WORDS: USD {{ item.total_invoice_value_in_words }}</b>
                                            </td>
                                            <td colspan="4" style="padding:5px;"><b>TOTAL AMOUNT DUE (USD)</b></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>
                                    </tbody>
                            </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr v-if="item.decleration">
                                        <td colspan="11" style="text-align:justify;padding:5px;text-transform:uppercase;border-top:0px;vertical-align:middle !important;"><b>REX Declaration</b></td>
                                    </tr>
                                    <tr v-if="item.decleration">
                                        <td colspan="11" style="text-align:justify;padding:5px;text-transform:uppercase; ">
                                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                                The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 1">
                                                The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                                and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 3">
                                                The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                                the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total NO. OF PCS</b></td>
                                        <td width="45%" style="text-align:left;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ item.total_invoice_qty }} PCs</b></td>
                                        <td width="30%" rowspan="6"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total NO. OF CARTONS</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ parseInt(item.total_ctn_qty) }} CTN</b></td>

                                    </tr>
                                    <tr>
                                        <td style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>TOTAL GROSS WEIGHT</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</b></td>

                                    </tr>
                                    <tr>
                                        <td style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>TOTAL NET WEIGHT </b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</b></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:left;padding-left:5px;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>TOTAL VOLUME</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseFloat(item.total_cbm).toFixed(2) }} CBM</b></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:left;padding-left:5px;padding-bottom:5px;text-transform:uppercase;border-top:0px;border-right:0px;"><b>DIMENSION OF BOXES</b></td>
                                        <td style="text-align:left;text-transform:uppercase;padding-bottom:5px;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ item.carton_measurement }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"></td>
                                        <td style="text-align:center;">Signature & Date</td>
                                    </tr>



                                </tbody>
                            </table>
                        </div>
                        <!--  End :: Inditex Group Buyer -->

                        <!-- Start :: Levis Apparel -->
                        <div style="width:100%;"  id="printArea" v-else-if="[68,197,203].includes(parseInt(item.mr_buyer_b_id)) && parseInt(item.lsa_status) === 1">
                            <table class="table table-bordered table-sm custom-table" width="100%" v-if="apparel_invoice">
                                <tbody>
                                    <tr>
                                        <td colspan="11" style="text-transform:uppercase;text-align:center;position:relative;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">{{ item.hr_unit_name }}</h3>
                                            <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                            <h5 style="position:absolute;right:10px;bottom:0;font-weight:bold;margin:0;color:black;font-size: 13px;" v-if="customText">FIRST SALE INVOICE</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="3" colspan="6" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Manufacturer / Exporter:</b></p>
                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}
                                                </b>
                                            </p>
                                        </td>
                                        <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;white-space: nowrap;"><b>Invoice No.</b></td>
                                        <td colspan="2" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;white-space: nowrap;"><b>: {{ item.invoice_no }}</b></td>
                                        <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>Date</b></td>
                                        <td style="text-align:left;border-top:0px;border-left:0px;padding: 0px 5px 5px 5px;"><b>: {{ item.invoice_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;white-space: nowrap;"><b>Exp No.</b></td>
                                        <td colspan="2" style="text-align:left;border-left:0px;border-right:0px;padding: 5px;white-space: nowrap;"><b>: {{ item.exp_no }}</b></td>
                                        <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                                        <td style="text-align:left;border-left:0px;padding: 5px;"><b>: {{ item.exp_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;white-space: nowrap;"><b>{{ parseInt(item.lc_type) === 2 ?  'L/C No.':'Contract No.' }}</b></td>
                                        <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;white-space: nowrap;"><b>: {{ item.ref_contract_no }}</b></td>
                                        <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>Date</b></td>
                                        <td style="text-align:left;border-bottom:0px;border-left:0px;padding: 5px 5px 0px 5px;"><b>: {{ item.apparel_issue_date }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="6" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                                            <p style="margin:0;">
                                                <b>{{ item.negotiating_bank }}</b><br>
                                                <b v-html="item.lc_bank_branch_address"></b>

                                            </p>
                                        </td>
                                        <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.lc_type) === 2 ?  'L/C':'CONTRACT' }} ISSUING BANK:</b></p>
                                            <p style="margin:0;">
                                                <b>{{ item.lsa_bank_name }}</b><br>
                                                <b v-html="item.lsa_bank_branch_address"></b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;">
                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Buyer Address:</b>
                                            </p>
                                            <p style="margin:0;">
                                                <b v-html="item.apparel_address"></b>
                                            </p>
                                        </td>
                                        <td rowspan="2" colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                            <p style="margin:0;">
                                                <b v-html="item.np_address"></b>
                                            </p>
                                            <template v-if="item.delivery_address && item.notify_party_contacts.length === 0">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Ship To:</b></p>
                                                <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                            </template>
                                            <template v-if="!item.delivery_address && item.notify_party_contacts.length > 0">
                                                <template v-for="(party,i) in item.notify_party_contacts">
                                                    <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                    <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                </template>
                                            </template>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"  style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;">
                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Ultimate Buyer Name & Address:</b>
                                            </p>
                                            <p style="margin:0;">
                                                <b v-html="item.address"></b>
                                            </p>
                                        </td>
                                    </tr>
                                    <template v-if="item.delivery_address && item.notify_party_contacts.length > 0">
                                        <tr>
                                            <td colspan="6" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Ship To:</b></p>
                                                <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                            </td>
                                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <template v-for="(party,i) in item.notify_party_contacts">
                                                    <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                    <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                </template>
                                            </td>
                                        </tr>
                                    </template>

                                    <tr v-if="item.file_id">
                                        <td width="25%" colspan="3" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin : Bangladesh</b></td>
                                        <td width="25%" colspan="3" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading : {{ item.port_of_loading }}</b></td>
                                        <td colspan="2"  style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode : {{ item.shipping_mode_name }}</b></td>
                                        <td colspan="3" style="text-align:left;border-top:0px;text-transform:uppercase;padding:5px;"><b>Inco Term : {{ customText ? 'EXW' : item.incoterm }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td colspan="3" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Final Destination : {{ item.destination }}</b></td>
                                        <td colspan="3" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port Of Discharge : {{ item.port_name }}</b></td>
                                        <td colspan="2" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Feeder VSL : {{ item.feeder_vessel }} {{ item.feeder_voyage_no }}</b></td>
                                        <td colspan="3" style="text-align:left;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About : {{ item.vessel_sail }}</b></td>
                                    </tr>
                                    <tr v-if="parseInt(item.country_id) === 101">
                                        <td colspan="6" style="text-align:left;text-transform:uppercase;padding:5px;"><b>IO No.: {{ item.io_no }}</b></td>
                                        <td colspan="5" style="text-align:left;text-transform:uppercase;padding:5px;"></td>
                                    </tr>
                                    <tr>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Material</b></td>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Hanger</b></td>
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>Description Of <br>Goods</b></td>
                                        <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Composition</b></td>
                                        <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>HS Code</b></td>
                                        <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap; "><b>Carton Qty</b></td>
                                        <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>Quantity (Pcs)</b></td>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                        <td width="15%" colspan="2" style="text-align:center;border-top:0px;text-transform:uppercase;width:150px !important;"><b v-if="customText">Amount {{ item.currency_name }}</b><b v-else>Amount Fob {{ item.currency_name }} </b></td>
                                    </tr>
                                    <tr v-for="(po,i) in item.po_info" :key="i">
                                        <td style="text-align:center;" class="pt-6">{{ customText ? 'AR' : '' }}{{ po.po_no }}{{ po.sl_no ? ('-'+po.sl_no) : '' }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ po.pc9}}</td>
                                        <td style="text-align:center;" class="pt-6">{{ po.hanger_status }}</td>
                                        <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.garment_description }}</td>
                                        <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.fabric_description }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                        <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                        <td colspan="2" style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                    </tr>

                                    <tr>
                                        <td style="text-align:right;"  colspan="6"><b>TOTAL</b></td>
                                        <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                        <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                        <td></td>
                                        <td colspan="2" style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                    <td colspan="11" style="text-transform:uppercase;text-align:center;">
                                        <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="11" style="text-transform:uppercase;text-align:center;" v-if="parseInt(item.country_id) === 231">
                                        <b>THE SUBJECT MERCHANDISE CAN ONLY BE SENT TO THE UNITED STATES</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="11" style="text-transform:uppercase;text-align:center;" v-if="parseInt(item.country_id) === 231">
                                        <b>THE SUBJECT PRODUCTS ARE INTNEDED TO BE ADMITED TO A UNITED STATES FOREIGN TRADE ZONE</b>
                                    </td>
                                </tr>
                                <tr>
                                        <td width="20%" colspan="2" style="text-align:left;padding-top:5px;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                                        <td colspan="9" style="text-align:left;padding-top:5px;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KG</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" colspan="2" style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                                        <td colspan="9" style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: {{ parseFloat(item.total_net_weight).toFixed(2) }} KG</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" colspan="2" style="text-align:left;padding-left:5px;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                                        <td colspan="9" style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseFloat(item.total_cbm).toFixed(3) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" colspan="2" style="text-align:left;padding-left:5px;padding-bottom:5px;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                                        <td colspan="9" style="text-align:left;text-transform:uppercase;padding-bottom:5px;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ item.carton_measurement }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="11" style="padding:5px;text-transform:uppercase;">
                                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;"><b>SHIPPING MARKS</b></p>
                                            <div style="margin:5px 0;">
                                                <template v-if="item.warehouse_address_id">
                                                    <div style="font-weight: bold !important;" v-html="item.warehouse_address"></div>
                                                </template>
                                                <template v-else>
                                                    <b>{{ item.destination }}</b>
                                                </template>
                                            </div>
                                            <p style="margin:0;"><b>C/NO:</b> </p>
                                            <p style="margin:0;"><b>MADE IN BANGLADESH</b> </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div style="width:100%;margin-top:20px;">
                                <div style="width:60%;margin:0 auto;text-align:center;">

                                    <table class="table table-bordered custom-table" width="100%" v-if="parseInt(item.country_id) === 99">
                                        <tbody>
                                            <tr><td colspan="5" style="text-align:center;border-top:0;border-left:0;border-right:0;"><b style="font-size:9pt !important;">MRP BREAKDOWN:</b><br></td></tr>
                                            <tr>
                                                <td style="text-align:center;"><b>STYLE NO.</b></td>
                                                <td style="text-align:center;"><b>PO NO.</b></td>
                                                <td style="text-align:center;"><b>QTY</b></td>
                                                <td style="text-align:center;"><b>MRP-Rs/PCS</b></td>
                                                <td style="text-align:center;"><b>TTL VALUE</b></td>
                                            </tr>
                                            <tr  v-for="(po,i) in item.po_info" :key="i">
                                                <td style="text-align:center;" class="pt-6">{{ po.pc9 }}</td>
                                                <td style="text-align:center;" class="pt-6">{{ po.po_no }}</td>
                                                <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                                <td style="text-align:right;padding-right:3px;" class="pt-6">RS {{ po.inr > 0  ? parseFloat(po.inr).toFixed(2) : '0.00' }}</td>
                                                <td style="text-align:right;padding-right:3px;" class="pt-6">RS {{ parseFloat(po.inr_total).toFixed(2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="text-align:right;"><b>TOTAL</b></td>
                                                <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                                                <td></td>
                                                <td style="text-align:right;padding-right:3px;"><b>RS {{ item.inr_total }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                        <!-- End :: Levis Apparel -->


                        <!-- Start :: JCP -->
                        <div style="width:100%;" id="printArea" ref="contentToConvert" v-else-if="[44,206].includes(parseInt(item.mr_buyer_b_id)) && gsl_status">
                            <!-- <button @click="generatePDF">Generate PDF</button> -->
                            <table class="table table-bordered table-sm custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td colspan="8" style="text-transform:uppercase;text-align:center;position:relative;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:14px;">GREAT SYNERGY LIMITED</h3>
                                            <span class="address" style="text-transform:uppercase;margin:0;color:black;">UNIT D, 8/F, MORRISON PLAZA, 9 MORRISON HILL ROAD, WANCHAI, HONG KONG</span>
                                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px; text-decoration: underline; font-size: 20px;">COMMERCIAL INVOICE</h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left;">INVOICE #</th>
                                        <td style="text-align: left;" colspan="2">
                                            <!-- <input v-if="gslEditMode" v-model="gsl_invoice_no" class="form-control"> -->
                                            <span>{{ item.gs_invoice_no ?? item.apparel_inv_no }}</span>
                                        </td>
                                        <th style="text-align: left;" colspan="2">CEIL REF #</th>
                                        <td>{{ item.invoice_no }}</td>
                                        <!-- <th style="text-align: left;">&nbsp;</th> -->
                                        <th style="text-align: left;" colspan="2">ULTIMATE CONSIGNEE/ BUYER</th>
                                    </tr>
                                    <tr>
                                        <td>DATE</td>
                                        <td style="text-align: left;" colspan="5">{{ dateFormat(item.exp_date) }}</td>
                                        <!-- <td>&nbsp;</td> -->
                                        <td colspan="2">
                                            <template v-if="parseInt(item.mr_buyer_b_id) === 44">JC PENNEY PURCHASING LLC <br> 6501 LEGACY DRIVE.<br>PLANO, TX, U.S.A. 75024-3698</template>
                                            <template v-else-if="parseInt(item.mr_buyer_b_id) === 206" v-html="item.address"></template>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left;" colspan="6">SELLER</th>
                                        <!-- <td style="text-align: left;">&nbsp;</td> -->
                                        <th style="text-align: left;" colspan="2">SHIPPER</th>
                                    </tr>

                                    <tr>
                                        <td colspan="2">GREAT SYNERGY LIMITED UNIT D, 8/F, MORRISON PLAZA, 9 MORRISON HILL ROAD, WANCHAI, HONG KONG</td>
                                        <td colspan="4">&nbsp;</td>
                                        <td colspan="2">
                                            {{ item.hr_unit_name }} {{ item.hr_unit_address }} {{ item.hr_unit_telephone }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>

                                    <tr>
                                        <th style="text-align: left;" colspan="5">SHIPMENT FROM CHITTAGONG, BANGLADESH. SHIP TO&nbsp;:&nbsp;FOREST PARK, USA BY SEA</th>
                                        <th style="text-align: left; width: 300px; vertical-align: text-top !important;">SHIPPER BANK</th>
                                        <td colspan="2">THE HONG KONG SHANGHAI BANKING CORP. LTD 1, QUEEN'S ROAD, CENTRAL HONG KONG ACCOUNT NO:&nbsp;652482704838 SWIFT CODE:&nbsp;HSBCCHKHHHKH</td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5">&nbsp;</td>
                                        <td colspan="3"><b>PAYMENT :</b> T.T PAYMENT</td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>

                                    <tr v-if="item.file_id">
                                        <td colspan="5">&nbsp;</td>
                                        <th colspan="3" style="text-align: left;">CONTRACT No. : {{ item.elc_no }} DATED: {{ item.elc_date }}</th>
                                    </tr>

                                    <tr>
                                        <td style="border: 1px solid black;" colspan="5">DESCRIPTION OF GOODS</td>
                                        <!-- <td>&nbsp;</td> -->
                                        <td style="border: 1px solid black;">QUANTITY</td>
                                        <td style="border: 1px solid black;">UNIT PRICE</td>
                                        <td style="border: 1px solid black;">TOTAL VALUE</td>
                                    </tr>

                                    <tr>
                                        <td colspan="6">AS PER CONTRACT {{ item.buyer_contract }} <br /> 100% COTTON WOMENS WOVEN SHIRT</td>
                                        <td style="border: 1px solid black;">PRICE/ PCS</td>
                                        <td style="border: 1px solid black;">EXW</td>
                                    <tr>

                                    <tr>
                                        <td style="text-decoration: underline; width: 180px;">PO/ DI NO.</td>
                                        <td style="text-decoration: underline; width: 230px;">ORDER #</td>
                                        <td style="text-decoration: underline; width: 200px;">LOT NO.</td>
                                        <td style="text-decoration: underline; width: 100px;">CTNS</td>
                                        <td style="width: 80px;">&nbsp;</td>
                                        <td style="text-decoration: underline; width: 300px;">PCS</td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>

                                    <tr v-for="(po, i) in item.po_info" :key="i">
                                        <td style="text-align: left; width: 180px;">{{ po.delivery_id }}</td>
                                        <td style="text-align: left; width: 230px;">{{ po.po_no }}</td>
                                        <td style="text-align: left; width: 200px;">{{ po.lot_no }}</td>
                                        <td style="text-align: left; width: 100px;">{{ parseInt(po.carton_qty||0) }}</td>
                                        <td style="width: 80px;">&nbsp;</td>
                                        <td style="text-align: left; width: 100px;">{{ parseInt(po.inv_qty) }} PCS</td>
                                        <td style="text-align: left; width: 200px;">US {{ currencyFormat(parseFloat(po.gs_unit_price||0)) }} / PC</td>
                                        <td style="text-align: left; width: 300px;">US {{ currencyFormat(parseFloat(po.gs_value||0)) }}</td>
                                    </tr>

                                    <tr>
                                        <td colspan="3">&nbsp;</td>
                                        <th style="text-align: left; border-top: 1px solid black; width: 100px;">{{ item.po_info.reduce((total, item) => total + parseFloat(item.carton_qty ? parseInt(item.carton_qty) : 0 || 0), 0) }}</th>
                                        <td style="width: 20px;">&nbsp;</td>
                                        <th style="text-align: left; border-top: 1px solid black; width: 200px;">{{ item.po_info.reduce((total, item) => total + parseFloat(item.inv_qty || 0), 0) }} PCS</th>
                                        <td>&nbsp;</td>
                                        <th style="text-align: left; border-top: 1px solid black; width: 300px;">US {{ currencyFormat(item.po_info.reduce((total, item) => total + parseFloat(item.gs_value || 0), 0)) }}</th>
                                    </tr>

                                    <tr>
                                        <td colspan="8">H.S CODE# {{ item.hs_code }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6">&nbsp;</td>
                                        <td>NET WT:</td>
                                        <td>{{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</td>
                                    </tr>

                                    <tr>
                                        <!-- <th colspan="2">DELIVERY TO PARTY</th> -->
                                        <td colspan="6">&nbsp;</td>
                                        <td>GROSS WT:</td>
                                        <td>{{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</td>
                                    </tr>

                                    <tr>
                                        <td colspan="2"><b>DELIVERY TO PARTY</b><br />JC PENNEY PURCHASING LLC <br> WAREHOUSE NO. 9468-0<br />120 PENNEY ROAD<br />FOREST PARK, GA 30297, USA</td>
                                        <td colspan="6">&nbsp;</td>
                                    </tr>

                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>

                                    <tr>
                                        <td colspan="8">THIS IS TO STATE THAT THE COUNTRY OF ORIGIN OF THIS MERCHENDISE IS BANGLADESH <br/>DEDUCT 0 PERCENT FOR TICKET</td>
                                    </tr>

                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>

                                    <tr>
                                        <th style="text-align: left;" colspan="7">INVOICE VALUE IN WORDS&nbsp;:&nbsp;U.S. DOLLARS {{ convertNumberToWords(item.po_info.reduce((total, item) => total + parseFloat(item.gs_value || 0), 0), 'USD').toUpperCase() }}</th>
                                    </tr>

                                    <tr>
                                        <td colspan="8">&nbsp;</td>
                                    </tr>

                                    <tr v-if="item.file_id">
                                        <td colspan="5">EXP NO.&nbsp;:&nbsp;{{ item.exp_no }}</td>
                                        <!-- <th colspan="2"></th> -->
                                        <td colspan="3">DATED&nbsp;:&nbsp;{{ dateFormat(item.exp_date) }}</td>
                                        <!-- <td></td>
                                        <td>&nbsp;</td> -->
                                    </tr>
                                    <tr v-if="withSeal">
                                        <td colspan="3">&nbsp;</td>
                                        <td colspan="2">
                                            <img style="width: 290px;" src="/assets/signature/gs_export_seal_n_sign.png" alt="GS Export Seal ana Sign">
                                        </td>
                                        <td colspan="3">&nbsp;</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        <!-- End :: JCP -->

                        <div style="width:100%;"  id="printArea" v-else>
                            <table class="table table-borderless" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;position:relative;">
                                            <img v-if="parseInt(item.mr_buyer_b_id) === 47" style="height:50px;position:absolute;top:0;left:0;" :src="item.hr_unit_logo" alt="Logo" />
                                            <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">APPAREL RESOURCE ASIA PTE. LTD</h3>
                                                <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">168 ROBINSON ROAD # 18-02 CAPITAL TOWER SINGAPORE (068912)</span>
                                                <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                            </template>
                                            <template v-else-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && apparel_resource_invoice">
                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">APPAREL RESOURCE ASIA PTE. LTD</h3>
                                                <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">168 ROBINSON ROAD # 18-02, CAPITAL TOWER, SINGAPORE (068912)</span>
                                                <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                            </template>
                                            <template v-else>
                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;">{{ item.hr_unit_name }}</h3>
                                                <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                                <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                                            </template>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>

                                    <tr>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%" v-if="parseInt(item.mr_buyer_b_id) === 56">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Manufacturer's Name And Address:</b></p>
                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}<br>
                                                    {{ item.hr_unit_telephone }}
                                                </b>
                                            </p>
                                        </td>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%" v-else-if="apparel_resource_invoice">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">SELLER:</b></p>
                                            <p style="margin:0;">
                                                <b>
                                                    APPAREL RESOURCE ASIA PTE. LTD.<br>
                                                    168 ROBINSON ROAD # 18-02<br>
                                                    CAPITAL TOWER, SINGAPORE (068912)<br>
                                                    SELLER UEN ID: 202309043K
                                                </b>
                                            </p>
                                        </td>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%" v-else-if="!apparel_resource_invoice && parseInt(item.country_id) === 30">
                                            <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Manufacturer:</b></p>
                                            </template>
                                            <template v-else>
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Manufacturer / Exporter / Seller / Shipper:</b></p>
                                            </template>

                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}<br>
                                                    {{ item.hr_unit_telephone }}
                                                </b>
                                            </p>
                                        </td>

                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%" v-else>
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">{{ [44,170].includes(parseInt(item.mr_buyer_b_id)) ? 'Shipper' : 'Shipper/Exporter' }}:</b></p>
                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}<br>
                                                    {{ item.hr_unit_telephone }}
                                                </b>
                                            </p>
                                        </td>
                                        <td style="padding: 5px 0;" width="50%" :style="apparel_resource_invoice ? 'vertical-align: top;' : ''">
                                            <table class="table table-borderless" width="100%" style="margin:0px;">
                                                <tbody>
                                                    <tr>
                                                        <td width="23%" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>Invoice No.</b></td>
                                                        <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>: {{ apparel_resource_invoice ? item.apparel_inv_no : item.invoice_no }}</b></td>
                                                        <td width="10%" style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0px 5px 5px 5px;"><b>Date</b></td>
                                                        <td width="20%" style="text-align:left;border-top:0px;border-right:0px;border-left:0px;padding: 0px 5px 5px 5px;"><b>: {{ apparel_resource_invoice ? item.apparel_inv_date : item.invoice_date }}</b></td>
                                                    </tr>
                                                    <template v-if="!apparel_resource_invoice">
                                                        <tr v-if="item.file_id">
                                                            <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                                                            <td style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: {{ item.exp_no }}</b></td>
                                                            <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                                                            <td style="text-align:left;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: {{ item.exp_date }}</b></td>
                                                        </tr>
                                                        <tr v-if="item.file_id">
                                                            <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>{{ parseInt(item.lc_type) === 2 ?  'L/C No.':'Contract No.' }}</b></td>
                                                            <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>: {{ item.elc_no }}</b></td>
                                                            <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 5px 5px 0px 5px;"><b>Date</b></td>
                                                            <td style="text-align:left;border-bottom:0px;border-right:0px;border-left:0px;padding: 5px 5px 0px 5px;"><b>: {{ parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 ? item.contract_issue_date : item.elc_date }}</b></td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <template v-if="apparel_resource_invoice && parseInt(item.mr_buyer_b_id)">
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SELLER BANK:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.lc_issue_bank }}</b><br>
                                                    <b v-html="item.buyer_bank_branch_address"></b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">BUYER BANK:</b></p>
                                                <p style="margin:0;">
                                                    <b>BANK OF AMERICA<br>
                                                    9 RAFFLES PLAZA # 17-00<br>
                                                    REPUBLIC PLAZA<br>
                                                    SINGAPORE
                                                    </b>
                                                </p>
                                            </td>
                                        </tr>
                                        <template v-if="!item.delivery_address && item.notify_party_contacts.length === 0">
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">BUYER ADDRESS:</b>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <b v-html="item.address"></b>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NOTIFY PARTY:</b></p>
                                                    <div v-html="item.np_address" style="font-weight: bold;"></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="item.delivery_address && item.notify_party_contacts.length > 0">
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">BUYER ADDRESS:</b>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <b v-html="item.address"></b>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                        <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NOTIFY PARTY:</b></p>
                                                    <div v-html="item.np_address" style="font-weight: bold;"></div>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                    <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                                </td>

                                            </tr>
                                        </template>
                                        <template v-if="item.delivery_address && item.notify_party_contacts.length === 0">
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">BUYER ADDRESS:</b>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <b v-html="item.address"></b>
                                                    </p>
                                                </td>
                                                <td rowspan="2" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NOTIFY PARTY:</b></p>
                                                    <div v-html="item.np_address" style="font-weight: bold;"></div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                    <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="!item.delivery_address && item.notify_party_contacts.length > 0">
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">BUYER ADDRESS:</b>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <b v-html="item.address"></b>
                                                    </p>
                                                </td>
                                                <td rowspan="2" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                        <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                    </template>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NOTIFY PARTY:</b></p>
                                                    <div v-html="item.np_address" style="font-weight: bold;"></div>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-else-if="parseInt(item.mr_buyer_b_id) === 68 && [10,30,233].includes(parseInt(item.country_id))">
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">CONSIGNEE:</b></p>
                                                <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address"></div>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SELLER BANK:</b></p>
                                                </template>
                                                <template v-else>
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.lc_type) === 2 ?  'L/C':'CONTRACT' }} ISSUING BANK:</b></p>
                                                </template>

                                                <p style="margin:0;">

                                                    <!-- <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                       <br><b> ACCOUNT NO : 260-648449-178<br>SWIFT CODE :HSBCSGSG</b>
                                                    </template> -->
                                                    <template v-if="apparel_invoice === false">
                                                        <b>{{ item.lsa_bank_name }}</b><br>
                                                        <b v-html="item.lsa_bank_branch_address"></b>
                                                        <br><b> ACCOUNT NO : 260-648449-178<br>SWIFT CODE :HSBCSGSG</b>
                                                    </template>
                                                    <template v-else>
                                                        <b>{{ item.lc_issue_bank }}</b><br>
                                                        <b v-html="item.buyer_bank_branch_address"></b>
                                                    </template>

                                                </p>
                                                <br>
                                                <template v-if="parseInt(item.country_id) === 10">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">Leuru S.A. remit payment to:</b></p>
                                                    <p style="margin:0;">
                                                        <b>
                                                            Beneficiary:  Levi Strauss de México.<br>
                                                            Bank: Bank of America<br>
                                                            Account No.: 1459027976<br>
                                                            ABA: 0260-0959-3<br>
                                                            Swift code BOFAUS3N
                                                        </b>
                                                    </p>
                                                </template>
                                                <template v-else-if="parseInt(item.country_id) === 233">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">Martex S.A. remit payment to:</b></p>
                                                    <p style="margin:0;">
                                                        <b>
                                                            Beneficiary: Levi Strauss de México S.A. de C.V.<br>
                                                            Bank: Bank of America<br>
                                                            Account #: 1459027976<br>
                                                            Swift code: BOFAUS3N<br>
                                                            ABA: 026009593
                                                        </b>
                                                    </p>
                                                </template>
                                            </td>
                                        </tr>
                                        <template v-if="!item.delivery_address && item.notify_party_contacts.length === 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SELLER NAME:</b>
                                                        </template>
                                                        <template v-else>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant Address:</b>
                                                        </template>

                                                    </p>
                                                    <p style="margin:0;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b>APPAREL RESOURCE ASIA PTE. LTD <br>168 ROBINSON ROAD # 18-02 <br>CAPITAL TOWER <br>SINGAPORE (068912) <br>SELLER UEN ID: 202309043K</b>
                                                        </template>
                                                        <template v-else>
                                                        <b v-html="item.address"></b>
                                                        </template>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NEGOTIATING BANK:</b></p>
                                                    <p style="margin:0;">
                                                        <b>{{ item.negotiating_bank }}</b><br>
                                                        <b v-html="item.lc_bank_branch_address"></b><br>
                                                        <!-- <b>Account No: {{ item.lc_bank_branch_acc_no }}</b><br>
                                                        <b>Swift No: {{ item.lc_bank_branch_swift_code }}</b> -->
                                                    </p>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="item.delivery_address && item.notify_party_contacts.length > 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SELLER NAME:</b>
                                                        </template>
                                                        <template v-else>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant Address:</b>
                                                        </template>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b>APPAREL RESOURCE ASIA PTE. LTD <br>168 ROBINSON ROAD # 18-02 <br>CAPITAL TOWER <br>SINGAPORE (068912) <br>SELLER UEN ID: 202309043K</b>
                                                        </template>
                                                        <template v-else>
                                                        <b v-html="item.address"></b>
                                                        </template>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NEGOTIATING BANK:</b></p>
                                                    <p style="margin:0;">
                                                        <b>{{ item.negotiating_bank }}</b><br>
                                                        <b v-html="item.lc_bank_branch_address"></b><br>
                                                        <!-- <b>Account No: {{ item.lc_bank_branch_acc_no }}</b><br>
                                                        <b>Swift No: {{ item.lc_bank_branch_swift_code }}</b> -->
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                    <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                        <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                    </template>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="item.delivery_address && item.notify_party_contacts.length === 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SELLER NAME:</b>
                                                        </template>
                                                        <template v-else>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant Address:</b>
                                                        </template>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b>APPAREL RESOURCE ASIA PTE. LTD <br>168 ROBINSON ROAD # 18-02 <br>CAPITAL TOWER <br>SINGAPORE (068912) <br>SELLER UEN ID: 202309043K</b>
                                                        </template>
                                                        <template v-else>
                                                        <b v-html="item.address"></b>
                                                        </template>
                                                    </p>
                                                </td>
                                                <td rowspan="2" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NEGOTIATING BANK:</b></p>
                                                    <p style="margin:0;">
                                                        <b>{{ item.negotiating_bank }}</b><br>
                                                        <b v-html="item.lc_bank_branch_address"></b><br>
                                                        <!-- <b>Account No: {{ item.lc_bank_branch_acc_no }}</b><br>
                                                        <b>Swift No: {{ item.lc_bank_branch_swift_code }}</b>  -->
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                    <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="!item.delivery_address && item.notify_party_contacts.length > 0">
                                            <tr v-if="item.file_id">
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SELLER NAME:</b>
                                                        </template>
                                                        <template v-else>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant Address:</b>
                                                        </template>
                                                    </p>
                                                    <p style="margin:0;">
                                                        <template v-if="apparel_invoice === false && parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.lsa_status) === 2 && [30,283].includes(parseInt(item.country_id))">
                                                            <b>APPAREL RESOURCE ASIA PTE. LTD <br>168 ROBINSON ROAD # 18-02 <br>CAPITAL TOWER <br>SINGAPORE (068912) <br>SELLER UEN ID: 202309043K</b>
                                                        </template>
                                                        <template v-else>
                                                        <b v-html="item.address"></b>
                                                        </template>
                                                    </p>
                                                </td>
                                                <td rowspan="2" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NEGOTIATING BANK:</b></p>
                                                    <p style="margin:0;">
                                                        <b>{{ item.negotiating_bank }}</b><br>
                                                        <b v-html="item.lc_bank_branch_address"></b><br>
                                                        <!-- <b>Account No: {{ item.lc_bank_branch_acc_no }}</b><br>
                                                        <b>Swift No: {{ item.lc_bank_branch_swift_code }}</b> -->
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                        <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                        <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                    </template>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-else>
                                        <tr v-if="item.file_id">
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%" v-if="parseInt(item.mr_buyer_b_id) === 56">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Advising Bank:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.negotiating_bank }}</b><br>
                                                    <b v-html="item.lc_bank_branch_address"></b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%" v-else>
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.negotiating_bank }}</b><br>
                                                    <b v-html="item.lc_bank_branch_address"></b>
                                                    <b v-if="parseInt(item.country_id) === 99 || parseInt(item.mr_buyer_b_id) === 138 || parseInt(item.mr_buyer_b_id) === 70"><br>Swift No: {{ item.lc_bank_branch_swift_code }}<br v-if="parseInt(item.mr_buyer_b_id) === 70"> Account No: {{ item.lc_bank_branch_acc_no }}</b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%" v-if="[44,170,206].includes(parseInt(item.mr_buyer_b_id))">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">ULTIMATE CONSIGNEE / BUYER:</b></p>
                                                <p style="margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 44">
                                                    <b>JC PENNEY PURCHASING LLC <br> 6501 LEGACY DRIVE.<br>PLANO, TX, U.S.A. 75024-3698</b>
                                                </p>
                                                <p style="margin:0;" v-else>
                                                    <b v-html="item.address"></b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%" v-else-if="parseInt(item.mr_buyer_b_id) === 56">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">S/C Issuing Bank Name & Address:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.lc_issue_bank }}</b><br>
                                                    <b v-html="item.buyer_bank_branch_address"></b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%" v-else>
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.lc_type) === 2 ? 'L/C' : 'Contract' }} Issuing Bank:</b></p>
                                                <p style="margin:0;">
                                                    <template v-if="apparel_invoice === false">
                                                        <b>{{ item.lsa_bank_name }}</b><br>
                                                        <b v-html="item.lsa_bank_branch_address"></b>
                                                    </template>
                                                    <template v-else>
                                                        <b>{{ item.lc_issue_bank }}</b><br>
                                                        <b v-html="item.buyer_bank_branch_address"></b>
                                                    </template>
                                                    <!-- <b>{{ item.lc_issue_bank }}</b><br>
                                                    <b v-html="item.buyer_bank_branch_address"></b> -->
                                                </p>
                                            </td>
                                        </tr>
                                        <template v-if="parseInt(item.mr_buyer_b_id) === 47">
                                            <tr>
                                                    <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant:</b></p>
                                                        <p style="margin:0;">
                                                            <b>{{ item.b_name }} HENNES & MAURITZ GBC AB</b><br>
                                                            <b v-if="item.address">{{ item.address }} {{ item.city }}, {{ item.cnt_name }}</b>
                                                        </p>
                                                    </td>
                                                    <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Consignee:</b></p>
                                                        <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address"></div>
                                                        <!-- <p style="margin:0;">
                                                            <b v-html="item.np_address"></b>
                                                        </p> -->
                                                    </td>
                                                </tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="!item.delivery_address && item.notify_party_contacts.length === 0">
                                                <tr v-if="item.file_id">
                                                    <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                        <p style="margin:0;margin-bottom:2px;">
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47 || parseInt(item.mr_buyer_b_id) === 56">Applicant:</b>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                        </p>
                                                        <p style="margin:0;">
                                                            <b v-if="[44,170,206].includes(parseInt(item.mr_buyer_b_id))"><!--44=JCP,170=Piazza Italia,206=Lucky Brand-->
                                                                GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                            </b>
                                                            <b v-html="item.address" v-else></b>
                                                        </p>
                                                    </td>
                                                    <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{[44,170,206].includes(parseInt(item.mr_buyer_b_id)) ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                        <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address"></div>

                                                        <!-- <p style="margin:0;">
                                                            <b v-html="item.np_address"></b>
                                                        </p> -->
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="parseInt(item.mr_buyer_b_id) === 56">
                                                <tr>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>MARKS &amp; Number:</b></p>
                                                            <p style="margin:0;"><b>VENDOR #</b></p>
                                                            <p style="margin:0;"><b>PRODUCT ID</b></p>
                                                            <p style="margin:0;"><b>MEAS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; INCH</b></p>
                                                            <p style="margin:0;"><b>G. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</b></p>
                                                            <p style="margin:0;"><b>N. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</b></p>
                                                            <p style="margin:0;"><b>CARTON COUNT : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; OF</b></p>
                                                            <p style="margin:0;"><b>P.O. # :</b></p>
                                                            <p style="margin:0;"><b>STYLE :</b></p>
                                                            <p style="margin:0;"><b>COLOR :</b></p>
                                                            <p style="margin:0;"><b>SIZE :</b></p>
                                                            <p style="margin:0;"><b>QUANTITY : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; PCS</b></p>
                                                            <p style="margin:0;"><b>MADE IN BANGLADESH</b></p>

                                                        </td>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;">
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant:</b>
                                                            </p>
                                                            <div style="margin:5px 0 0 0;font-weight: bold;" v-html="item.address" class="custom-address"></div>
                                                            <p style="margin:10px 0 0 0;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify: {{ Object.values(item.notify_party_contacts).length > 0 ? 1 : '' }}</b></p>
                                                            <div style="margin:5px 0 0 0;font-weight: bold;" v-html="item.np_address" class="custom-address"></div>
                                                            <template v-if="Object.values(item.notify_party_contacts).length > 0">
                                                                <template v-for="(party,i) in item.notify_party_contacts">
                                                                    <p :key="i+'1'" style="margin:10px 0 0 0;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify: {{ Object.values(item.notify_party_contacts).length > 1 ? (parseInt(Object.values(item.notify_party_contacts).length) - parseInt(i))+1 : 2 }}</b></p>
                                                                    <div style="margin:5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>

                                                                </template>
                                                            </template>

                                                        </td>

                                                    </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="item.delivery_address && item.notify_party_contacts.length > 0">
                                                    <tr v-if="item.file_id">
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;">
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47">Applicant:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                            <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                            </p>
                                                            <p style="margin:0;">
                                                                <b v-if="[44,170].includes(parseInt(item.mr_buyer_b_id))">
                                                                    GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                                </b>
                                                                <b v-html="item.address" v-else></b>
                                                            </p>
                                                        </td>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <template v-for="(party,i) in item.notify_party_contacts">
                                                                <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : '' }}:</b></p>
                                                                <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>

                                                            </template>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{[44,170].includes(parseInt(item.mr_buyer_b_id)) ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                            <div style="margin:5px 0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>

                                                        </td>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.country_id) === 99 ? 'Delivery To' : 'Delivery Address:' }}</b></p>
                                                            <div style="margin:5px 0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>

                                                        </td>

                                                    </tr>
                                                </template>

                                                <template v-if="item.delivery_address && item.notify_party_contacts.length === 0">
                                                    <tr v-if="item.file_id">
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;">
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47">Applicant:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                            </p>
                                                            <p style="margin:0;margin-bottom:10px;">
                                                                <b v-if="[44,170].includes(parseInt(item.mr_buyer_b_id))">
                                                                    GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                                </b>
                                                                <b v-html="item.address" v-else></b>
                                                            </p>
                                                        </td>

                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" rowspan="2">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ parseInt(item.country_id) === 99 ? 'Delivery To' : 'Delivery Address:' }}</b></p>
                                                            <div style="margin:0;font-weight: bold;" v-html="item.delivery_address" class="custom-address" ></div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{[44,170].includes(parseInt(item.mr_buyer_b_id)) ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                            <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>

                                                        </td>
                                                    </tr>
                                                </template>

                                                <template v-if="!item.delivery_address && item.notify_party_contacts.length > 0">
                                                    <tr v-if="item.file_id">
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;">
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-if="parseInt(item.mr_buyer_b_id) === 47">Applicant:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) !== 99">Applicant Address:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else-if="parseInt(item.mr_buyer_b_id) === 68 && parseInt(item.country_id) === 99">Account Of:</b>
                                                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;" v-else>For Account And Risk Of:</b>
                                                            </p>
                                                            <p style="margin:0;margin-bottom:10px;">
                                                                <b v-if="[44,170].includes(parseInt(item.mr_buyer_b_id))">
                                                                    GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG
                                                                </b>
                                                                <b v-html="item.address" v-else></b>
                                                            </p>
                                                        </td>

                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%" rowspan="2">
                                                            <template v-for="(party,i) in item.notify_party_contacts">
                                                                <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                                <div style="margin:0 0 5px 0;font-weight: bold;" v-html="party.address" class="custom-address" :key="i+'2'"></div>

                                                            </template>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{[44,170].includes(parseInt(item.mr_buyer_b_id)) ? 'Delivery To Party:' : 'Notify Party:'}}</b></p>
                                                            <div style="margin:0;font-weight: bold;" v-html="item.np_address" class="custom-address" ></div>

                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>

                                        </template>
                                    </template>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%" v-if="parseInt(item.mr_buyer_b_id) !== 56">
                                <tbody>
                                    <tr v-if="parseInt(item.country_id) === 99">
                                        <td colspan="4" style="border-top:0px;text-transform:uppercase;padding:5px;"><b>PAYMENT TERM: TT ADVANCE </b></td>
                                    </tr>
                                    <tr v-if="parseInt(item.country_id) === 30">
                                        <td colspan="4" style="border-top:0px;text-transform:uppercase;padding:5px;"><b>PAYMENT TERM: TT, 20 DAYS FROM B/L DATE </b></td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 138" style="text-align: center;">
                                        <td colspan="4" style="border-top:0px;text-transform:uppercase;padding:5px;"><b>TERMS OF DELIVERY AND PAYMENT: {{ item.incoterm }} {{ item.port_of_loading }}.</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td width="25%" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin : Bangladesh</b></td>
                                        <td width="25%" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading : {{ item.port_of_loading }}</b></td>
                                        <td width="25%" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode : {{ item.shipping_mode_name }}</b></td>
                                        <td width="25%" style="text-align:left;border-top:0px;text-transform:uppercase;padding:5px;"><b>Inco Term : {{ item.incoterm }}</b></td>
                                    </tr>
                                    <tr v-if="item.file_id">
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;" v-if="parseInt(item.country_id) === 30"><b>Final Destination : ITAPEVI, {{ item.destination }}</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;" v-else><b>Final Destination : {{ item.destination }}</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port Of Discharge : {{ item.port_name }}</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Feeder VSL : {{ item.feeder_vessel }} {{ item.feeder_voyage_no }}</b></td>
                                        <td style="text-align:left;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About : {{ item.vessel_sail }}</b></td>
                                    </tr>
                                    <tr v-if="[44,206].includes(parseInt(item.mr_buyer_b_id))">
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;"><b>AS PER CONTRACT: {{ item.buyer_contract }}</b></td>
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;"><b>PAYMENT: T.T PAYMENT</b></td>
                                    </tr>
                                    <tr v-if="parseInt(item.country_id) === 101">
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;"><b>IO No.: {{ item.io_no }}</b></td>
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;"></td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 136">
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;vertical-align:top;">
                                            <b>H.S CODE: {{ item.hs_code }}</b><br>
                                            <b>CAT: {{item.cat_no}}</b>
                                        </td>
                                        <td style="text-align:left;text-transform:uppercase;padding:5px;vertical-align:top;">
                                            <b>BL NO: {{ item.bl_no }}</b><br>
                                            <b>DATE: {{item.bl_date}}</b>
                                        </td>
                                        <td style="text-align:left;text-transform:uppercase;padding:5px;vertical-align:top;">
                                            <b>BRAND: {{ item.brand }}</b>
                                        </td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 134">
                                        <td colspan="4" style="text-align:left;text-transform:uppercase;padding:5px;">
                                            <b>TERMS OF PAYMENT: AT 60 DAYS END OF THE MONTH AFTER SHIPMENT DATE</b>
                                        </td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 134">
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;">
                                            <b>H.S CODE: {{ item.hs_code }}</b><br>
                                            <b>CAT: {{item.cat_no}}</b>
                                        </td>
                                        <td colspan="2" style="text-align:left;text-transform:uppercase;padding:5px;">
                                            <b>BILL OF LADING NO: {{ item.bl_no }}</b><br>
                                            <b>DATE: {{item.bl_date}}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%" v-else>
                                <tbody>
                                    <tr>
                                        <td width="35%" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading : {{ item.port_of_loading }}, Bangladesh</b></td>
                                        <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Ultimate Destination : {{ item.port_name }}</b></td>
                                        <td width="35%" style="text-align:left;border-top:0px;text-transform:uppercase;padding:5px;"><b>Inco Term : {{ item.incoterm }}</b></td>
                                    </tr>
                                    <tr>

                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country Of Origin : Bangladesh</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Freight : Collect</b></td>
                                        <td style="text-align:left;text-transform:uppercase;padding:5px;"><b>MID Code Number : BDCUTEDG1612GAZ</b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <template v-if="apparel_invoice === false && [68,197,203].includes(parseInt(item.mr_buyer_b_id)) && parseInt(item.lsa_status) === 2">
                                    <tbody>
                                        <tr>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Material</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;width:80px !important;"><b>Hanger</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;width:200px;"><b>Description Of Goods</b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Composition</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>HS Code</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;width:150px !important;"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">
                                            <td style="text-align:center;" class="pt-6">{{ po.po_no }}{{ po.sl_no ? ('-'+po.sl_no) : '' }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.pc9 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.hanger_status }}</td>
                                            <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.garment_description }}</td>
                                            <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.fabric_description }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>

                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.actual_unit_price).toFixed(2) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.actual_value) > 0 ? po.actual_value : (parseFloat(po.actual_unit_price) * parseFloat(po.inv_qty)).toFixed(2) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:right;" colspan="6"><b>TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_actual_invoice_value) > 0 ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.total_actual_invoice_value)  : new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.po_info.reduce((total,po) => parseFloat(total) + parseFloat((parseFloat(po.actual_unit_price) * parseFloat(po.inv_qty)).toFixed(2)||0),0)) }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="10" style="text-transform:uppercase;text-align:center;">
                                                <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ parseFloat(item.total_actual_invoice_value) > 0 ? convertNumberToWords(item.total_actual_invoice_value,'USD') : convertNumberToWords(item.po_info.reduce((total,po) => parseFloat(total) + parseFloat((parseFloat(po.actual_unit_price) * parseFloat(po.inv_qty)).toFixed(2)||0),0),'USD') }}</b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                                <template v-else-if="parseInt(item.mr_buyer_b_id) === 47 && parseInt(item.size_group_status) === 1">
                                    <tbody>
                                        <tr>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;width:200px;"><b>Description Of Goods</b></td>
                                            <td width="12%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabrication</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>HS Code</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>CTN</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>DOZ Qty</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>

                                        <template v-for="(po,i) in item.po_info">
                                            <tr v-for="(sg,k) in po.size_group"  :key="i+'_'+k">
                                                <td style="text-align:center;" class="pt-6" v-if="parseInt(k) === 0" :rowspan="po.size_group.length">{{ po.po_no }}</td>
                                                <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;text-transform:uppercase;" class="pt-6" v-if="parseInt(k) === 0" :rowspan="po.size_group.length">{{ po.garment_description }}</td>
                                                <td style="text-align:left;padding-left:3px;padding-right:3px;text-transform:uppercase;" class="pt-6" v-if="parseInt(k) === 0" :rowspan="po.size_group.length">{{ po.fabric_description }}</td>

                                                <td style="text-align:center;" class="pt-6" v-if="parseInt(k) === 0" :rowspan="po.size_group.length">{{ po.hs_code }}</td>
                                                <td style="text-align:center;" class="pt-6" v-if="parseInt(k) === 0" :rowspan="po.size_group.length">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                                <td style="text-align:center;" class="pt-6" v-if="parseInt(k) === 0" :rowspan="po.size_group.length">{{ parseFloat(parseInt(po.size_total_qty)/12).toFixed(2) }}</td>

                                                <td style="text-align:left;text-transform:uppercase;" class="pt-6">({{ alphabets[k] }})  {{ sg.group_name }}</td>
                                                <td style="text-align:center;" class="pt-6">{{ parseInt(sg.size) }}</td>
                                                <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                                <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(parseInt(sg.size) * parseFloat(po.unit_price)).toFixed(2) }}</td>
                                            </tr>
                                        </template>


                                        <tr>
                                            <td style="text-align:right;" colspan="4"><b>TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseFloat(item.total_size_dzn_qty).toFixed(2) }}</b></td>
                                            <td></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_size_qty) }}</b></td>
                                            <td></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>

                                        <tr>
                                            <td colspan="10" style="text-transform:uppercase;text-align:center;">
                                                <b>INVOICE VALUE IN WORDS: {{ item.total_invoice_value_in_words }}</b>
                                            </td>
                                        </tr>

                                    </tbody>
                                </template>
                                <template v-else-if="parseInt(item.mr_buyer_b_id) === 136 || parseInt(item.mr_buyer_b_id) === 134">
                                    <tbody>
                                        <tr>
                                            <td width="14%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>SHIPPING MARK</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Style No.</b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;width:200px;"><b>Description Of Goods</b></td>
                                            <td width="16%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Composition</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">
                                            <td style="vertical-align: top !important;" class="pt-6" v-if="i === 0 && parseInt(item.mr_buyer_b_id) === 136" :rowspan="Object.values(item.po_info).length">
                                                <p><b style="text-decoration: underline;">MAIN MARKS: </b></p>
                                                <p>STYLE NO :  </p>
                                                <p>CARTON NO :     </p>
                                                <p>PIECES :  </p>
                                                <p><b style="text-decoration: underline;">SIDE SHIP MARK </b></p>
                                                <p>COLOR / SIZE</p>
                                                <p>QTY :&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PCS</p>
                                                <p>G.W. :&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;KGS</p>
                                                <p>N.W. :&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;KGS</p>
                                                <p>CARTON MEAS : CM</p>
                                            </td>
                                            <td style="vertical-align: top !important;" class="pt-6" v-if="i === 0 && parseInt(item.mr_buyer_b_id) === 134" :rowspan="Object.values(item.po_info).length">

                                                <p>ENTREPOT CONTINENTAL LOGLEERS</p>
                                                <p>LOG GRIMONPRE</p>
                                                <p>FRANCE</p>
                                            </td>
                                            <td style="text-align:center;" class="pt-6">{{ po.po_no }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.stl_no }}</td>
                                            <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.garment_description }}</td>
                                            <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.fabric_description }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:right;" colspan="5"><b>TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" style="text-transform:uppercase;text-align:center;">
                                                <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                                <template v-else-if="parseInt(item.mr_buyer_b_id) === 157">
                                    <tbody>
                                        <tr>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Style No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Article</b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;width:200px;"><b>Description Of Goods</b></td>
                                            <td width="16%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Composition</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">

                                            <td style="text-align:center;" class="pt-6">{{ po.po_no }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.stl_no }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ item.order_costing[po.mr_order_entry_order_id] }}</td>
                                            <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.garment_description }}</td>
                                            <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.fabric_description }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:right;" colspan="5"></td>
                                            <td colspan="3"><b>H.S CODE: {{ item.hs_code }}</b><br>
                                            <b>CAT: {{item.cat_no}}</b></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:right;" colspan="5"><b>TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td></td>
                                            <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" style="text-transform:uppercase;text-align:center;">
                                                <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                                <template v-else>
                                    <tbody>
                                        <tr>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) !== 159 "><b>PO No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) === 159 "><b>JOB No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) !== 47 "><b>{{ [68,197,203].includes(parseInt(item.mr_buyer_b_id)) ? 'Material' : 'Style No.' }}</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;width:80px !important;" v-if="parseInt(item.mr_buyer_b_id) === 68 "><b>Hanger</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) === 44 "><b>Lot No.</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) === 44 "><b>Delivery ID</b></td>
                                            <td style="text-align:center;border-top:0px;text-transform:uppercase;width:200px;"><b>Description Of Goods</b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) !== 44 && parseInt(item.mr_buyer_b_id) !== 56"><b>{{ parseInt(item.mr_buyer_b_id) === 47 ? 'Fabrication' : 'Fabric Composition' }}</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>{{ (['30','283'].includes(item.country_id) && parseInt(item.mr_buyer_b_id) === 68 ) ? 'NCM Code' : 'HS Code'}}</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                                            <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                            <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;" v-if="parseInt(item.mr_buyer_b_id) === 47"><b>DOZ Qty</b></td>
                                            <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                            <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;width:150px !important;"><b>Amount <br> Fob {{ item.currency_name }} </b></td>
                                        </tr>

                                        <tr v-for="(po,i) in item.po_info" :key="i">
                                            <td style="text-align:center;" class="pt-6">{{ po.po_no }}{{ po.sl_no ? ('-'+po.sl_no) : '' }}</td>
                                            <td style="text-align:center;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) !== 47 ">{{ [68,197,203].includes(parseInt(item.mr_buyer_b_id)) ? po.pc9 : po.stl_no }}</td>
                                            <td style="text-align:center;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) === 68 ">{{ po.hanger_status }}</td>
                                            <td style="text-align:center;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) === 44 ">{{ po.lot_no }}</td>
                                            <td style="text-align:center;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) === 44 ">{{ po.delivery_id }}</td>
                                            <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;" class="pt-6">{{ po.garment_description }}</td>
                                            <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) !== 44 && parseInt(item.mr_buyer_b_id) !== 56">{{ po.fabric_description }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                            <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                            <td style="text-align:center;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) === 47">{{ parseFloat(parseInt(po.inv_qty)/12).toFixed(2) }}</td>

                                            <td style="text-align:right;padding-right:3px;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) === 170">{{ item.currency_symbol }} {{ (parseFloat(po.unit_price) - (parseFloat(po.unit_price) * 0.03)).toFixed(2) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6" v-else>{{ item.currency_symbol }} {{ parseInt(item.mr_buyer_b_id) === 110 ? po.unit_price : parseFloat(po.unit_price).toFixed(2) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6" v-if="parseInt(item.mr_buyer_b_id) === 170">{{ item.currency_symbol }} {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseInt(po.inv_qty) * (parseFloat(po.unit_price) - (parseFloat(po.unit_price) * 0.03)).toFixed(2)) }}</td>
                                            <td style="text-align:right;padding-right:3px;" class="pt-6" v-else>{{ item.currency_symbol }} {{ parseFloat(po.value).toFixed(2) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="text-align:right;" v-if="parseInt(item.mr_buyer_b_id) === 47" colspan="4"><b>TOTAL</b></td>
                                            <td style="text-align:right;" v-else-if="parseInt(item.mr_buyer_b_id) === 44" colspan="6"><b>TOTAL</b></td>
                                            <td style="text-align:right;" v-else-if="parseInt(item.mr_buyer_b_id) === 159" colspan="5"><b>TOTAL</b></td>
                                            <td style="text-align:right;" v-else-if="parseInt(item.mr_buyer_b_id) === 56" colspan="4"><b>TOTAL</b></td>
                                            <td style="text-align:right;" v-else-if="parseInt(item.mr_buyer_b_id) === 68" colspan="6"><b>TOTAL</b></td>
                                            <td style="text-align:right;" v-else colspan="5"><b>TOTAL</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                            <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                            <td style="text-align:center;" v-if="parseInt(item.mr_buyer_b_id) === 47"><b>{{ parseFloat(parseInt(item.total_invoice_qty)/12).toFixed(2) }}</b></td>
                                            <td></td>
                                            <template v-if="parseInt(item.mr_buyer_b_id) === 44 || parseInt(item.mr_buyer_b_id) === 121">
                                                <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.invoice_value).toFixed(2) }}</b></td>
                                            </template>
                                            <template v-else-if="parseInt(item.mr_buyer_b_id) === 170">
                                                <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.po_info.reduce((total,po) => parseFloat(total) + parseFloat(parseInt(po.inv_qty) * (parseFloat(po.unit_price) - (parseFloat(po.unit_price) * 0.03)).toFixed(2)||0),0)) }}</b></td>
                                            </template>
                                            <template v-else>
                                                <template v-if="parseFloat(item.total_discount_amount) > 0">
                                                    <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.invoice_value).toFixed(2) }}</b></td>
                                                </template>
                                                <template v-else>
                                                    <td style="text-align:right;padding-right:3px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                                </template>

                                            </template>

                                        </tr>

                                        <template v-if="parseInt(item.mr_buyer_b_id) === 44">
                                            <tr>
                                                <td colspan="9" style="text-transform:uppercase;text-align:right;">
                                                    DEDUCT <b>{{ item.pli_discount }}</b> PERCENT FOR P.L.I. ( - )
                                                </td>
                                                <td style="text-transform:uppercase;text-align:right;">
                                                    <b>{{ item.currency_symbol }} {{ parseFloat(item.pli_discount_amount).toFixed(2) }}</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="9" style="text-transform:uppercase;text-align:right;">
                                                DEDUCT <b>{{ item.spl_discount }}</b> PERCENT FOR SPECIAL PROGRAM ( - )

                                                </td>
                                                <td style="text-transform:uppercase;text-align:right;">
                                                    <b>{{ item.currency_symbol }} {{ parseFloat(item.spl_discount_amount).toFixed(2) }}</b>
                                                </td>
                                            </tr>
                                            <template v-if="parseFloat(item.transport_charge) > 0">
                                                <tr>
                                                <td colspan="9" style="text-transform:uppercase;text-align:right;">
                                                <b>TOTAL INVOICE VALUE</b>
                                                </td>
                                                <td style="text-transform:uppercase;text-align:right;">
                                                    <b>{{ item.currency_symbol }} {{ (parseFloat(item.total_invoice_value) - parseFloat(item.transport_value)).toFixed(2) }}</b>
                                                </td>
                                            </tr>
                                                <tr>
                                                    <td colspan="9" style="text-transform:uppercase;text-align:right;">
                                                    Inland Transport Charge @ {{ item.currency_symbol }} {{item.transport_charge}}/pc
                                                    </td>
                                                    <td style="text-transform:uppercase;text-align:right;">
                                                        <b>{{ item.currency_symbol }} {{ parseFloat(item.transport_value).toFixed(2) }}</b>
                                                    </td>
                                                </tr>
                                                <tr>
                                                <td colspan="9" style="text-transform:uppercase;text-align:right;">
                                                <b>TOTAL</b>
                                                </td>
                                                <td style="text-transform:uppercase;text-align:right;">
                                                    <b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b>
                                                </td>
                                            </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                <td colspan="9" style="text-transform:uppercase;text-align:right;">
                                                <b>TOTAL INVOICE VALUE</b>
                                                </td>
                                                <td style="text-transform:uppercase;text-align:right;">
                                                    <b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b>
                                                </td>
                                            </tr>
                                            </template>


                                        </template>
                                        <template v-else>
                                            <template v-if="parseInt(item.mr_buyer_b_id) === 171">

                                                    <tr>
                                                        <td colspan="8" style="text-transform:uppercase;text-align:right;">
                                                        <b>{{item.discount_remarks}} (-)</b>

                                                        </td>
                                                        <td style="text-transform:uppercase;text-align:right;padding-right:3px;">
                                                            <b>{{ item.currency_symbol }} {{ parseFloat(item.total_discount_amount).toFixed(2) }}</b>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="8" style="text-transform:uppercase;text-align:right;">
                                                        <b>{{item.prc_remarks}} (-)</b>

                                                        </td>
                                                        <td style="text-transform:uppercase;text-align:right;padding-right:3px;">
                                                            <b>{{ item.currency_symbol }} {{ parseFloat(item.total_prc_amount).toFixed(2) }}</b>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="8" style="text-transform:uppercase;text-align:right;">
                                                        <b>GRAND TOTAL</b>
                                                        </td>
                                                        <td style="text-transform:uppercase;text-align:right;padding-right:3px;">
                                                            <b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b>
                                                        </td>
                                                    </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="parseFloat(item.total_discount_amount) > 0">
                                                    <tr>
                                                        <td colspan="8" style="text-transform:uppercase;text-align:right;">
                                                        <b>{{item.discount_remarks}} (-)</b>

                                                        </td>
                                                        <td style="text-transform:uppercase;text-align:right;padding-right:3px;">
                                                            <b>{{ item.currency_symbol }} {{ parseFloat(item.total_discount_amount).toFixed(2) }}</b>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="8" style="text-transform:uppercase;text-align:right;">
                                                        <b>GRAND TOTAL</b>
                                                        </td>
                                                        <td style="text-transform:uppercase;text-align:right;padding-right:3px;">
                                                            <b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>

                                        </template>
                                        <tr>
                                            <template v-if="parseInt(item.mr_buyer_b_id) === 44">
                                                <td colspan="10" style="text-transform:uppercase;text-align:center;">
                                                    <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                                </td>
                                            </template>
                                            <template v-else-if="parseInt(item.mr_buyer_b_id) === 159">
                                                <td colspan="9" style="text-transform:uppercase;text-align:center;">
                                                    <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                                </td>
                                            </template>
                                            <template v-else-if="parseInt(item.mr_buyer_b_id) === 56">
                                                <td colspan="8" style="text-transform:uppercase;text-align:center;">
                                                    <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                                </td>
                                            </template>
                                            <template v-else-if="parseInt(item.mr_buyer_b_id) === 68">
                                                <td colspan="10" style="text-transform:uppercase;text-align:center;">
                                                    <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                                </td>
                                            </template>
                                            <template v-else-if="parseInt(item.mr_buyer_b_id) === 170">
                                                <td colspan="10" style="text-transform:uppercase;text-align:center;">
                                                    <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ convertNumberToWords(item.po_info.reduce((total,po) => parseFloat(total) + parseFloat(parseInt(po.inv_qty) * (parseFloat(po.unit_price) - (parseFloat(po.unit_price) * 0.03)).toFixed(2)||0),0),'USD') }}</b>
                                                </td>
                                            </template>
                                            <template v-else>
                                                <td colspan="9" style="text-transform:uppercase;text-align:center;">
                                                    <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b>
                                                </td>
                                            </template>

                                        </tr>
                                    </tbody>
                                </template>
                            </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="20%" style="text-align:left;padding-top:5px;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                                        <td style="text-align:left;padding-top:5px;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KG</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: {{ parseFloat(item.total_net_weight).toFixed(2) }} KG</b></td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 134">
                                        <td width="20%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total PCS QTY</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseInt(item.total_invoice_qty) }}</b></td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 134">
                                        <td width="20%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CTNS QTY</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseInt(item.total_ctn_qty) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" style="text-align:left;padding-left:5px;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseInt(item.mr_buyer_b_id) === 68 ? parseFloat(item.total_cbm).toFixed(3) : parseFloat(item.total_cbm).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="20%" :style="parseInt(item.mr_buyer_b_id) === 68 || parseInt(item.mr_buyer_b_id) === 47 || parseInt(item.mr_buyer_b_id) === 161 ? 'border-bottom:0px;' : ''" style="text-align:left;padding-left:5px;padding-bottom:5px;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                                        <td  :style="parseInt(item.mr_buyer_b_id) === 68 || parseInt(item.mr_buyer_b_id) === 47 || parseInt(item.mr_buyer_b_id) === 161 ? 'border-bottom:0px;' : ''" style="text-align:left;text-transform:uppercase;padding-bottom:5px;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ item.carton_measurement }}</b></td>
                                    </tr>
                                    <tr v-if="withSeal">
                                        <td>&nbsp;</td>
                                        <td>
                                            <img style="width: 290px; margin-left: 200px;" src="/assets/signature/ceil_export_seal_n_sign.png" alt="CEIL Export Seal ana Sign">
                                        </td>

                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 161">
                                        <td width="20%"  style="border-top:0px;border-bottom:0px;text-align:left;padding-left:5px;padding-bottom:5px;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Cat No</b></td>
                                        <td style="border-top:0px;border-bottom:0px;text-align:left;text-transform:uppercase;padding-bottom:5px;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ item.cat_no }}</b></td>
                                    </tr>

                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 68">
                                        <td colspan="9" style="padding:5px;text-transform:uppercase;">
                                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;"><b>SHIPPING MARKS</b></p>
                                            <div style="margin:5px 0;">
                                                <template v-if="item.warehouse_address_id">
                                                    <div style="font-weight: bold !important;" v-html="item.warehouse_address"></div>
                                                </template>
                                                <template v-else>
                                                    <b>{{ item.destination }}</b>
                                                </template>
                                            </div>
                                            <p style="margin:0;"><b>C/NO:</b> </p>
                                            <p style="margin:0;"><b>MADE IN BANGLADESH</b> </p>
                                        </td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 47">
                                        <td colspan="9" style="padding:5px;">
                                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                                            <p style="margin:0;">VIA HAMBURG IN TRANSIT</p>
                                            <p style="margin:0;"><b>To :</b> {{ item.dc_code }}</p>
                                            <p style="margin-top:5px;margin-bottom:5px;"><b>ORDER NO.</b> {{ item.order_code }}</p>
                                            <p style="margin:0;"><b>COLOR:</b> </p>
                                            <p style="margin:0;"><b>SIZE:</b> </p>
                                            <p style="margin:0;"><b>TOTAL PCS IN CTN:</b> </p>
                                            <p style="margin:0;"><b>TOTAL NO OF CTNS:</b> </p>
                                            <p style="margin:0;"><b>CTN NO.:</b> </p>
                                            <p style="margin-top:10px;margin-bottom:0px;"><b>COUNTRY OF MANUFACTURER:</b> </p>
                                            <p style="margin:0;"><b>COUNTRY OF ORIGIN:</b> </p>
                                            <p style="margin:0;"><b>TOTAL NET WEIGHT:</b> </p>
                                            <p style="margin:0;"><b>TOTAL GROSS WEIGHT:</b> </p>
                                        </td>
                                    </tr>
                                    <tr v-if="item.decleration">
                                        <td colspan="11" style="text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                                <b>DECLARATION :</b><br>The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 1">
                                                <b>DECLARATION :</b><br>The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                                and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>
                                            <p v-if="parseInt(item.hr_unit_id) === 3">
                                                <b>DECLARATION :</b><br>The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                                the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                                            </p>

                                        </td>
                                    </tr>
                                    <tr v-if="parseInt(item.mr_buyer_b_id) === 138">
                                        <td colspan="11" style="text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                                            <p>
                                                <b>Notes: </b>The exporter of the products covered by this document customs identification number {{ item.shipping_bill_no }} declares that,
                                                except where otherwise clearly indicated, these products are of BANGLADESH preferential origin in accordance with
                                                the rules of origin of the Generalised Scheme of Preferences of the UK and that the origin criterion met is 'W' "{{ item.declaration_hscode }}".
                                            </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div style="width:100%;margin-top:20px;">
                                <div style="width:60%;margin:0 auto;text-align:center;">

                                    <table class="table table-bordered custom-table" width="100%" v-if="parseInt(item.country_id) === 99">
                                        <tbody>
                                            <tr><td colspan="5" style="text-align:center;border-top:0;border-left:0;border-right:0;"><b style="font-size:9pt !important;">MRP BREAKDOWN:</b><br></td></tr>
                                            <tr>
                                                <td style="text-align:center;"><b>STYLE NO.</b></td>
                                                <td style="text-align:center;"><b>PO NO.</b></td>
                                                <td style="text-align:center;"><b>QTY</b></td>
                                                <td style="text-align:center;"><b>MRP-Rs/PCS</b></td>
                                                <td style="text-align:center;"><b>TTL VALUE</b></td>
                                            </tr>
                                            <tr  v-for="(po,i) in item.po_info" :key="i">
                                                <td style="text-align:center;" class="pt-6">{{ po.pc9 }}</td>
                                                <td style="text-align:center;" class="pt-6">{{ po.po_no }}</td>
                                                <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                                <td style="text-align:right;padding-right:3px;" class="pt-6">RS {{ po.inr > 0  ? parseFloat(po.inr).toFixed(2) : '0.00' }}</td>
                                                <td style="text-align:right;padding-right:3px;" class="pt-6">RS {{ parseFloat(po.inr_total).toFixed(2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="text-align:right;"><b>TOTAL</b></td>
                                                <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                                                <td></td>
                                                <td style="text-align:right;padding-right:3px;"><b>RS {{ item.inr_total }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div style="width:100%;border:1px solid black; margin-top:15px;padding:15px 0;" v-if="parseInt(item.tc_po) > 0 && hide_section === true && parseInt(item.mr_buyer_b_id) === 171">
                                    <table class="table table-borderless custom-table" width="100%">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO/MATERIAL</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL PIECES</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>TOTAL CTNS</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL NET WEIGHT</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL GROSS WEIGHT</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>TOTAL CBM</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>H.S. CODE</b></td>
                                                <td style="text-align:center;border-top:0px;text-transform:uppercase;" ><b>FABRIC COMPOSITION</b></td>
                                            </tr>
                                            <template v-for="(po,i) in item.po_info">
                                                <tr  :key="i" v-if="parseInt(po.tc_status) === 1">
                                                    <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.po_no }}/{{ po.stl_no }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseInt(po.inv_qty) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseFloat(po.net_weight).toFixed(2) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseFloat(po.gross_weight).toFixed(2) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ parseFloat(po.cbm).toFixed(4) }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                                    <td style="text-align:center;" class="pt-6">{{ po.fabric_description }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                        </div>

                        <!-- <span>{{item.mr_buyer_b_id}}|{{gsl_status}}</span> -->

                        <!-- Invoice Files -->
                        <div class="panel w100 mt-5" v-if="item.file_id">
                            <table class="table table-bordered table-heading" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th class="text-center">File Type</th>
                                    <th class="text-center">File Name</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template  v-if="item.files.length > 0">
                                    <tr v-for="(file,index) in item.files" :key="index">
                                        <td class="text-center">{{index+1}}</td>
                                        <td class="text-center" v-html="file.icon"></td>
                                        <td class="text-left">{{file.file_name}}</td>
                                        <td class="text-center">

                                            <a v-if="file.file_name !== 'Packaging'" :href="file.file_path" download class="btn btn-sm btn-success"><i
                                                            class="ace-icon fa fa-download bigger-120"
                                                        ></i></a>
                                            <a target='_blank' :href="`/commercial/export/export-entry/packaging-files-download/${item.id}`"  v-if="file.file_name === 'Packaging' && file.total_files > 0" class="btn btn-sm btn-success"><i class="ace-icon fa fa-download bigger-120"></i></a>
                                        </td>
                                    </tr>
                                </template>
                                <tr :key="item.files.length+1">
                                    <td class="text-center">{{item.files.length+1}}</td>
                                    <td class="text-center"> <i class="fa fa-file-pdf-o text-danger fa-3x"></i></td>
                                    <td class="text-left">VGM</td>
                                    <td class="text-center"><a target='_blank' :href="`/commercial/export/export-document/vgm-download/${item.id}?type=vgm`"  class="btn btn-sm btn-success"><i
                                                        class="ace-icon fa fa-download bigger-120"
                                                    ></i></a></td>
                                </tr>
                                <tr :key="item.files.length+2">
                                    <td class="text-center">{{item.files.length+2}}</td>
                                    <td class="text-center"> <i class="fa fa-file-pdf-o text-danger fa-3x"></i></td>
                                    <td class="text-left">VGM APL</td>
                                    <td class="text-center"><a target='_blank' :href="`/commercial/export/export-document/vgm-download/${item.id}?type=apl_vgm`"  class="btn btn-sm btn-success"><i
                                                     class="ace-icon fa fa-download bigger-120"
                                                    ></i></a></td>
                                </tr>
                                <tr :key="item.files.length+3" v-if="[1,11].includes(parseInt(item.ship_mode_id)) && parseInt(item.mr_buyer_b_id) === 72">
                                    <td class="text-center">{{item.files.length+3}}</td>
                                    <td class="text-center"> <i class="fa fa-file-pdf-o text-danger fa-3x"></i></td>
                                    <td class="text-left">AIR NOC</td>
                                    <td class="text-center"><a target='_blank' :href="`/commercial/export/export-entry/air_noc/${item.id}`"  class="btn btn-sm btn-success"><i
                                                     class="ace-icon fa fa-download bigger-120"
                                                    ></i></a></td>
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
import moment from 'moment';
import SMS from "./SMS.vue";
export default {
    name:"ViewModal",
    components: {
        SMS
    },
    props:['item'],
    data(){
        return {
            alphabets:['A','B','C','D','E','F','G','H','I'],
            hide_section:true,
            apparel_invoice:true,
            view_type:1,
            viewWeightReportModal:false,
            weightReportData:{},
            customText:false,
            gsl_status: false,
            // gslEditMode: false,
            gsl_invoice_no: null,
            apparel_resource_invoice:false,
            btnLoader:false,
            editBtn:false,
            withSeal: false,
        }
    },
    created(){
        if(parseInt(this.item.mr_buyer_b_id) === 51)
        {
            this.viewWeightListReport(this.item.id);
        }
        this.view_type=1;
    },
    methods: {
        // excelDownload() {
        //     var myBlob =  new Blob( [$("#excelSection").html()] , {type:'application/vnd.ms-excel'});
        //     var url = window.URL.createObjectURL(myBlob);
        //     var a = document.createElement("a");
        //     document.body.appendChild(a);
        //     a.href = url;
        //     a.download = "cut-to-ship.xls";
        //     a.click();
        //     setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        // },
        apparelStatus()
        {
            this.apparel_invoice = !this.apparel_invoice;
            this.item.lsa_status = this.apparel_invoice === true ? 1 : 2;
        },
        printReport(){
             var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/"+(parseInt(this.item.mr_buyer_b_id) === 49 ? "gstar-export-invoice.css" : "export-invoice.css"),
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        excelDownloadReport() {
            // Get the content of the target element
            const content = $("#printArea").html();

            // Create the Excel-compatible data URL
            const url = "data:application/vnd.ms-excel," + encodeURIComponent(content).replace(/(\d{12,})/g, "&nbsp;$1");

            // Create a temporary anchor element
            const link = document.createElement("a");
            link.href = url;

            // Set the desired file name
            let filename = this.item.gs_invoice_no??'';
            link.download = `${filename}-gsl-commercial-invoice.xls`;

            // Trigger the download
            document.body.appendChild(link);
            link.click();

            // Clean up the DOM
            document.body.removeChild(link);

            return false;
        },
        pdfDownloadReport(withSeal = false) {
            // Get the content of the target area
            this.withSeal = withSeal

            setTimeout(function () {
                // this.withSeal = withSeal;

                const content = document.getElementById("printArea").innerHTML;

                // Create a hidden iframe
                const iframe = document.createElement("iframe");
                iframe.style.position = "absolute";
                iframe.style.top = "-9999px";
                document.body.appendChild(iframe);

                // Write the content to the iframe's document
                const doc = iframe.contentWindow || iframe.contentDocument;
                const docContent = doc.document || doc;
                docContent.open();
                docContent.write(`<html>
                    <head>
                    <title>Export to PDF</title>
                    <style>
                        /* Customize your styles here */
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        table { border-collapse: collapse; width: 100%; }
                        th, td { padding: 8px; text-align: left; }
                    </style>
                    </head>
                    <body>${content}</body>
                </html>`);
                docContent.close();

                // Wait for the iframe content to load and trigger print
                iframe.onload = () => {
                    doc.focus();
                    doc.print(); // Opens print dialog for user to save as PDF
                    document.body.removeChild(iframe); // Clean up the iframe
                };
            }, 1000);

            setTimeout(function () {
                this.withSeal = false;
            }, 5000);
        },
        number_format(num=0){
            num = parseFloat(num).toFixed(2);
            return num.toLocaleString('en-IN');
        },
        dateFormat(date) {
            var datePart = date.match(/\d+/g),
                    year = datePart[2],
                    month = datePart[1],
                    day = datePart[0];
            return moment(year+'-'+month+'-'+day).format('DD-MMM-YYYY');
        },
        viewWeightListReport(id) {
            this.weightReportData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/weight-list-report/" + id)
                    .then((response) => {
                        this.weightReportData = response.data;
                        this.viewWeightReportModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        updateApparelInvoice() {

            if(this.item.apparel_inv_no && this.item.apparel_inv_date)
            {
                this.btnLoader = true;
                try {
                    axios
                        .post("/commercial/export/export-entry/apparel-invoice-update",{
                            id:this.item.id,
                            apparel_inv_no:this.item.apparel_inv_no,
                            apparel_inv_date:this.item.apparel_inv_date,
                        })
                        .then((response) => {
                            this.btnLoader = false;
                            $.notify(response.data.message,response.data.status);
                            if(response.data.status == 'success')
                            {
                                this.editBtn = !this.editBtn;
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }

        },
        excelInvoiceDownload(area) {
            var myBlob =  new Blob( [$(`#${area}`).html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.item.invoice_no+`-${area === 'invoice_area' ?'invoice' : 'weight-list'}.xls`;
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        isNumeric(value) {
            return !isNaN(parseFloat(value)) && isFinite(value);
        },
        convertNumberToWords(number, currency) {
            const hyphen = ' ';
            const conjunction = ' and ';
            const separator = ' ';
            const negative = 'negative ';
            const decimal = ' point ';

            let cents;
            switch (currency) {
                case "USD":
                case "GBP":
                case "EUR":
                cents = ' cent';
                break;
                case "TK":
                case "BDT":
                cents = ' poysha';
                break;
                default:
                cents = ' cent';
            }

            const dictionary = {
                0: 'zero',
                1: 'one',
                2: 'two',
                3: 'three',
                4: 'four',
                5: 'five',
                6: 'six',
                7: 'seven',
                8: 'eight',
                9: 'nine',
                10: 'ten',
                11: 'eleven',
                12: 'twelve',
                13: 'thirteen',
                14: 'fourteen',
                15: 'fifteen',
                16: 'sixteen',
                17: 'seventeen',
                18: 'eighteen',
                19: 'nineteen',
                20: 'twenty',
                30: 'thirty',
                40: 'forty', // Corrected the spelling error from 'fourty' to 'forty'
                50: 'fifty',
                60: 'sixty',
                70: 'seventy',
                80: 'eighty',
                90: 'ninety',
                100: 'hundred',
                1000: 'thousand',
                1000000: 'million',
                1000000000: 'billion',
                1000000000000: 'trillion',
                1000000000000000: 'quadrillion',
                1000000000000000000: 'quintillion'
            };

            if (!this.isNumeric(number)) {
                return false;
            }

            if ((number >= 0 && parseInt(number) < 0) || parseInt(number) < 0 - Number.MAX_SAFE_INTEGER) {
                // overflow
                console.error('convertNumberToWords only accepts numbers between -' + Number.MAX_SAFE_INTEGER + ' and ' + Number.MAX_SAFE_INTEGER);
                return false;
            }

            if (number < 0) {
                return negative + this.convertNumberToWords(Math.abs(number), currency);
            }

            // Format number with 2 decimal places
            number = parseFloat(number).toFixed(2);

            let string = '';
            let fraction = null;

            if (number.toString().includes('.')) {
                [number, fraction] = number.toString().split('.');
            }

            switch (true) {
                case number < 21:
                string = dictionary[number];
                break;
                case number < 100:
                const tens = Math.floor(number / 10) * 10;
                const units = number % 10;
                string = dictionary[tens];
                if (units) {
                    string += hyphen + dictionary[units];
                }
                break;
                case number < 1000:
                const hundreds = Math.floor(number / 100);
                const remainder1 = number % 100;
                string = dictionary[hundreds] + ' ' + dictionary[100];
                if (remainder1) {
                    string += ' ' + this.convertNumberToWords(remainder1, currency);
                }
                break;
                default:
                const baseUnit = Math.pow(1000, Math.floor(Math.log(number) / Math.log(1000)));
                const numBaseUnits = Math.floor(number / baseUnit);
                const remainder2 = number % baseUnit;
                string = this.convertNumberToWords(numBaseUnits, currency) + ' ' + dictionary[baseUnit];
                if (remainder2) {
                    string += separator + this.convertNumberToWords(remainder2, currency);
                }
            }

            if (fraction !== null && this.isNumeric(fraction)) {
                // Check if the decimal part is .00 and exclude it
                if (fraction === '00' || fraction === '0') {
                // Do nothing
                } else {
                string += conjunction;

                const isZero = fraction.toString().charAt(0) === '0';

                if (isZero) {
                    const words = Array.from(fraction.toString()).map(number => dictionary[number]);
                    string += words.join(' ');
                } else {
                    switch (true) {
                    case fraction < 21:
                        string += dictionary[fraction];
                        break;
                    case fraction < 100:
                        const tens = Math.floor(fraction / 10) * 10;
                        const units = fraction % 10;
                        string += dictionary[tens];
                        if (units) {
                        string += hyphen + dictionary[units];
                        }
                        break;
                    }
                }

                if (currency !== 'BDT' && currency !== 'TK') {
                    if (fraction < 10) {
                    string += cents;
                    } else {
                    string += cents + 's';
                    }
                } else {
                    string += cents;
                }
                }
            }

            return string;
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
.c-table td{
    white-space:nowrap;
}
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
  }

  .slider:before {
    position: absolute;
      content: "";
      height: 20px;
      width: 20px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: 0.4s;
  }

  input:checked + .slider {
    background-color: #089bab;
  }

  input:focus + .slider {
    box-shadow: 0 0 1px #101010;
  }

  input:checked + .slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
  }

  .slider.round {
    border-radius: 34px;
  }

  .slider.round:before {
    border-radius: 50%;
  }
  </style>
