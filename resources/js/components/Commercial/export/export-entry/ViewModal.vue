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
                                <!-- <button type="button"
                                    @click="excelDownloadReport()"
                                    target="_blank"
                                    class="btn btn-sm btn-info hidden-print"
                                    id="excel"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Excel Download"
                                    ><i class="fa fa-file-excel-o"></i
                                ></button> -->
                            </div>
                        </div>
                       
                    </div>
                    <div class="modal-body">
                        <div style="width:100%;"  id="printArea">
                            <table class="table table-borderless" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;">
                                            <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_name }}</h3>
                                            <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                            <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">COMMERCIAL INVOICE</h5>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                                            <p style="margin:0;">
                                                <b>
                                                    {{ item.hr_unit_name }} <br>
                                                    {{ item.hr_unit_address }}
                                                </b>
                                            </p>
                                        </td>
                                        <td style="text-transform:uppercase;padding: 5px 0;" width="50%">
                                            <table class="table table-borderless" width="100%" style="margin:0px;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                                                        <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: {{ item.invoice_no }}</b></td>
                                                        <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                                        <td style="text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_date }}</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                                                        <td style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: {{ item.exp_no }}</b></td>
                                                        <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                                                        <td style="text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: {{ item.exp_date }}</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>L/C No.</b></td>
                                                        <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: {{ item.lc_contract_no }}</b></td>
                                                        <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                                        <td style="text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.contract_issue_date }}</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                                            <p style="margin:0;"><b>{{ item.negotiating_bank }}</b></p>
                                        </td>
                                        <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">L/C Issuing Bank:</b></p>
                                            <p style="margin:0;"><b>{{ item.lc_issue_bank }}</b></p>
                                        </td>
                                    </tr>
                                    <template v-if="!item.delivery_address && item.notify_party_contacts.length === 0">
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.b_name }}</b><br>
                                                    <b>{{ item.address }}, {{ item.city }} - {{ item.zip }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.np_name }}</b><br>
                                                    <b>{{ item.np_contact_no }}</b><br>
                                                    <b>{{ item.np_address }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                            </td>
                                        </tr>
                                    </template>
                                    
                                    <template v-if="item.delivery_address && item.notify_party_contacts.length > 0">
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.b_name }}</b><br>
                                                    <b>{{ item.address }}, {{ item.city }} - {{ item.zip }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.np_name }}</b><br>
                                                    <b>{{ item.np_contact_no }}</b><br>
                                                    <b>{{ item.np_address }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.delivery_address }}</b><br>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <template v-for="(party,i) in item.notify_party_contacts">
                                                    <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                    <p style="margin:0;margin-bottom:5px;" :key="i+'2'">
                                                        <b>{{ party.name }}</b><br>
                                                        <b>{{ party.contact_no }}</b><br>
                                                        <b>{{ party.address }}</b><br>
                                                        <b>{{ item.cnt_name }}</b>
                                                    </p>
                                                </template>
                                            </td>
                                        </tr>
                                    </template>
                                   
                                    <template v-if="item.delivery_address && item.notify_party_contacts.length === 0">
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                                <p style="margin:0;margin-bottom:10px;">
                                                    <b>{{ item.b_name }}</b><br>
                                                    <b>{{ item.address }}, {{ item.city }} - {{ item.zip }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.np_name }}</b><br>
                                                    <b>{{ item.np_contact_no }}</b><br>
                                                    <b>{{ item.np_address }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.delivery_address }}</b><br>
                                                </p>
                                            </td>
                                        </tr>
                                    </template>
                                    
                                    <template v-if="!item.delivery_address && item.notify_party_contacts.length > 0">
                                        <tr>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                                <p style="margin:0;margin-bottom:10px;">
                                                    <b>{{ item.b_name }}</b><br>
                                                    <b>{{ item.address }}, {{ item.city }} - {{ item.zip }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                <p style="margin:0;">
                                                    <b>{{ item.np_name }}</b><br>
                                                    <b>{{ item.np_contact_no }}</b><br>
                                                    <b>{{ item.np_address }}</b><br>
                                                    <b>{{ item.cnt_name }}</b>
                                                </p>
                                            </td>
                                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                <template v-for="(party,i) in item.notify_party_contacts">
                                                    <p :key="i+'1'" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                    <p style="margin:0;margin-bottom:5px;" :key="i+'2'">
                                                        <b>{{ party.name }}</b><br>
                                                        <b>{{ party.contact_no }}</b><br>
                                                        <b>{{ party.address }}</b><br>
                                                        <b>{{ item.cnt_name }}</b>
                                                    </p>
                                                </template>
                                            </td>
                                        </tr>
                                    </template>
                                    
                                    

                                        <!-- <template v-if="item.total_notify_party_row === 'Odd' ">
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                    <p style="margin:0;">
                                                        <b>{{ item.b_name }}</b><br>
                                                        <b>{{ item.address }}, {{ item.city }} - {{ item.zip }}</b><br>
                                                        <b>{{ item.cnt_name }}</b>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party">
                                                        <p :key="i+'1'" v-if="i === 0" style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                        <p style="margin:0;" :key="i+'2'" v-if="i === 0">
                                                            <b>{{ party.name }}</b><br>
                                                            <b>{{ party.address }}</b><br>
                                                            <b>{{ party.cnt_name }}</b>
                                                        </p>
                                                    </template>
                                                </td>
                                            </tr>
                                            <template v-if="item.total_notify_party === 3 ">
                                                <tr>
                                                    <template v-for="(party,i) in item.notify_party">
                                                        <td v-if="i === 1 || i === 2" :key="i" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                            <p style="margin:0;">
                                                                <b>{{ party.name }}</b><br>
                                                                <b>{{ party.address }}</b><br>
                                                                <b>{{ party.cnt_name }}</b>
                                                            </p>
                                                        </td>
                                                    </template>
                                                </tr>
                                            </template>
                                            <template v-if="item.total_notify_party === 5 ">
                                                <tr>
                                                    <template v-for="(party,i) in item.notify_party">
                                                        <td v-if="i === 3 || i === 4" :key="i" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ i+1 }}:</b></p>
                                                            <p style="margin:0;">
                                                                <b>{{ party.name }}</b><br>
                                                                <b>{{ party.address }}</b><br>
                                                                <b>{{ party.cnt_name }}</b>
                                                            </p>
                                                        </td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding:5px;" width="50%">
                                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                                    <p style="margin:0;">
                                                        <b>{{ item.b_name }}</b><br>
                                                        <b>{{ item.address }}, {{ item.city }} - {{ item.zip }}</b><br>
                                                        <b>{{ item.cnt_name }}</b>
                                                    </p>
                                                </td>
                                                <td style="text-transform:uppercase;vertical-align:top !important;padding:5px;" width="50%">
                                                    <template v-for="(party,i) in item.notify_party">
                                                        <p :key="i+'1'" :style="i !== 0 ? 'margin-top:5px;margin-bottom:2px;' : 'margin-bottom:2px;'"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Also Notify Party {{ i+1 }}:</b></p>
                                                        <p style="margin:0;" :key="i+'2'">
                                                            <b>{{ party.name }}</b><br>
                                                            <b>{{ party.address }}</b><br>
                                                            <b>{{ party.cnt_name }}</b>
                                                        </p>
                                                    </template>
                                                </td>
                                            </tr>
                                        </template> -->
                                </tbody>
                            </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin</b></td>
                                        <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: Bangladesh</b></td>
                                        <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode</b></td>
                                        <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;">
                                            <b v-if="item.ship_mode_id === '2'">: Sea</b>
                                            <b v-if="item.ship_mode_id === '3'">: Air</b>
                                        </td>
                                        <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading</b></td>
                                        <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: {{ item.port_of_loading }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Final Destination</b></td>
                                        <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: {{ item.port_name }}, {{ item.cnt_name }}</b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About</b></td>
                                        <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b></td>
                                        <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Inco Term</b></td>
                                        <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: {{ item.incoterm }}</b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Style No.</b></td>
                                        <!-- <td width="10%" style="text-align:center;border-top:0px;"><b>Order No.</b></td> -->
                                        <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Description</b></td>
                                        <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Composition</b></td>
                                        <!-- <td style="text-align:center;"><b>Ctn Measurement</b></td> -->
                                        <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>HS Code</b></td>
                                        <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                                        <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                                        <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                                        <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob USD </b></td>
                                    </tr>
                                    
                                    <tr v-for="(po,i) in item.po_info" :key="i">
                                        <td style="text-align:center;" class="pt-6">{{ po.po_no }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ po.stl_no }}</td>
                                        <!-- <td style="text-align:center;">{{ po.order_code }}</td> -->
                                        <td style="text-align:left;" class="pt-6">{{ po.fabric_description }}</td>
                                        <td style="text-align:left;" class="pt-6">{{ po.garment_description }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ po.hs_code }}</td>
                                        <!-- <td style="text-align:center;">889797</td> -->
                                        <td style="text-align:center;" class="pt-6">{{ parseFloat(po.inv_qty).toFixed(2) }}</td>
                                        <td style="text-align:center;" class="pt-6">{{ parseFloat(po.cartons).toFixed(2) }}</td>
                                        <td style="text-align:right;" class="pt-6">$ {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                        <td style="text-align:right;" class="pt-6">$ {{ parseFloat(po.value).toFixed(2) }}</td>
                                    </tr>

                                    <tr>
                                        <td style="text-align:right;" colspan="5"><b>TOTAL</b></td>
                                        <td style="text-align:center;"><b>{{ parseFloat(item.total_invoice_qty).toFixed(2) }}</b></td>
                                        <td style="text-align:center;"><b>{{ parseFloat(item.total_ctn_qty).toFixed(2) }}</b></td>
                                        <td></td>
                                        <td style="text-align:right;"><b>$ {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" style="text-align:center;text-transform:uppercase;">
                                            <b>(IN WORDS) {{ item.total_invoice_value_in_words }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="30%" style="text-align:left;padding-top:10px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                                        <td style="text-align:left;padding-top:10px;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</b></td>
                                    </tr>
                                    <tr>
                                        <td width="30%" style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</b></td>
                                    </tr>
                                    <tr>
                                        <td width="30%" style="text-align:left;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ parseFloat(item.total_cbm).toFixed(2) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="30%" style="text-align:left;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                                        <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ item.carton_measurement }}</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Invoice Files -->
                        <div class="panel w100 mt-5" v-if="item.files.length > 0">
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
                                <tr v-for="(file,index) in item.files" :key="index">
                                    <td class="text-center">{{index+1}}</td>
                                    <td class="text-center" v-html="file.icon"></td>
                                    <td class="text-left">{{file.file_name}}</td>
                                    <td class="text-center">
                                        <a :href="file.file_path" download class="btn btn-sm btn-success"><i
                                                        class="ace-icon fa fa-download bigger-120"
                                                    ></i></a>
                                    </td>
                                </tr>
                                <!-- <tr :key="item.files.length+1">
                                    <td class="text-center">{{item.files.length+1}}</td>
                                    <td class="text-center"> <i class="fa fa-file-pdf-o text-danger fa-3x"></i></td>
                                    <td class="text-left">VGM</td>
                                    <td class="text-center"><a target='_blank' :href="`/commercial/export/export-document/vgm-download/${item.id}`"  class="btn btn-sm btn-success"><i
                                                        class="ace-icon fa fa-download bigger-120"
                                                    ></i></a></td>
                                </tr> -->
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
    name:"ViewModal",
    props:['item'],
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
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        excelDownloadReport(){
            var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
        }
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