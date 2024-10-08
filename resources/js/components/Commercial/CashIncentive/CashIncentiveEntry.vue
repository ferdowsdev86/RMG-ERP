<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="row py-2">
                <div class="col-md-3 py-0">
                    <div class="form-group has-required has-float-label">
                        <v-select v-model="fields.file_id" :filterable="false" :options="files" label="file_no"
                            :reduce="file=>file.file_no" @search="onSearch" id="file_no" placeholder="Type to search File No. ...">
                        <template slot="no-options">
                        Type to search File No. ...
                        </template>
                        </v-select>
                        <label for="file_no" >File No.</label>
                        <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                    </div>
                </div>
                <div class="col-md-4 d-flex py-0">
                    <div class="form-group has-required has-float-label w-100 d-flex pt-2" style="border: 1px solid #d7dbda;border-radius: 5px;">
                        <div class="w-100" :class="i === 0 ? 'mx-1' : 'mr-1'"  v-for="(inc,i) in incentive_types" :key="i">
                            <input type="radio"  :checked="fields.incentive_type == inc ? true : false" :id="`incentive_type_${inc}`" @change="setType(inc)" /> {{ inc }}%
                        </div>
                        <label>Incentive Percent</label>
                    </div>
                </div>
                <div class="col-md-5 text-right py-0">
                    <div class="form-group">
                        <button type="button" class="btn btn-sm btn-success" @click="getFileInvoiceList"> <i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </div>

            <div class="row py-0">

                <!-- <div class="col-md-2 py-0">
                    <div class="form-group has-required has-float-label">
                        <input type="text" id="code" v-model="fields.code" class="form-control" readonly />
                        <label for="code">Code</label>
                    </div>
                </div> -->
                <div class="col-md-2 py-0">
                    <div class="form-group has-required has-float-label">
                        <input type="text" id="code" v-model="fields.unit_name" class="form-control" readonly />
                        <label for="code">Unit</label>
                    </div>
                </div>
                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <input type="date" id="bank_submit_date" v-model="fields.bs_dt" class="form-control" />
                        <label for="bank_submit_date">Bank Submit Date</label>
                    </div>
                </div>
                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <input type="text" id="code" v-model="fields.rcv_amount_bdt" class="form-control" />
                        <label for="code">Certificate Receive Amount BDT</label>
                    </div>
                </div>
                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <input type="date" id="audit_party_certificate_date" v-model="fields.cr_dt" class="form-control" />
                        <label for="audit_party_certificate_date">Certificate Receive Date</label>
                    </div>
                </div>

                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <input type="date" id="bank_certificate_rcv_date" v-model="fields.fc_dt" class="form-control" />
                        <label for="bank_certificate_rcv_date">Fund Credit Date</label>
                    </div>
                </div>
                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <input type="text" id="bgmea_certificate_rcv_date" v-model.trim="fields.afn" class="form-control" />
                        <label for="bgmea_certificate_rcv_date">Audit Firm Name</label>
                    </div>
                </div>
                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <v-select v-model="fields.status
                            " :options="
                                status
                            " label="name" :reduce="
                                (
                                    status
                                ) =>
                                    status.value
                            " id="status" placeholder="Select Please">
                        </v-select>
                        <label for="status">Status</label>
                    </div>
                </div>
                <div class="col-md-2 py-0">
                    <div class="form-group has-float-label">
                        <v-select v-model="fields.bank_authorizer
                            " :options="
                                users
                            " label="name" :reduce="
                                (
                                    user
                                ) =>
                                    user.id
                            " id="bank_authorizer" placeholder="Select Please">
                        </v-select>
                        <label for="bank_authorizer">Bank Authorizer</label>
                    </div>
                </div>
                <div class="col-md-12 py-0">
                    <table class="table table-bordered table-sm">
                        <thead class="bg-primary">
                            <th class="text-center">SL</th>
                            <th class="text-center">Export Certificate No.</th>
                            <th class="text-center">Export Certificate Date</th>
                            <td class="text-center">
                                <i class="ace-icon fa fa-trash text-white"></i>
                            </td>
                        </thead>
                        <tbody>
                            <tr v-for="(crt,i) in fields.certificate" :key="i">
                                <td>{{ i+1 }}</td>
                                <td><input type="text" class="form-control" v-model.trim="crt.number"/></td>
                                <td><input type="date" class="form-control" v-model.trim="crt.date"/></td>
                                <td class="text-center">
                                             <button type="button" data-toggle="tooltip"
                                                        data-placement="top" title="Remove"
                                                        data-original-title="Remove"
                                                        class="btn btn-xs btn-danger" :disabled="parseInt(fields.certificate.length) === 1 ? true : false" @click="parseInt(fields.certificate.length) > 1 ? fields.certificate.splice(i,1) : ''">
                                                        <i class="ace-icon fa fa-trash">
                                                        </i>
                                                    </button>
                                        </td>
                            </tr>
                            <tr><td colspan="4"><button type="button" data-toggle="tooltip"
                                                        data-placement="top" title="Add"
                                                        data-original-title="Add"
                                                        class="btn btn-xs btn-success" @click="fields.certificate.push({number:'',date:''})">
                                                        <i class="ace-icon fa fa-plus-square">
                                                        </i>
                                                    </button></td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-md-12">
                    <table class="table table-bordered table-sm">
                        <thead class="bg-primary">
                            <th class="text-center">SL</th>
                            <th class="text-center">SC/LC No</th>
                            <th class="text-center">Reference No</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Value</th>
                            <td class="text-center">
                                <i class="ace-icon fa fa-trash text-white"></i>
                            </td>
                        </thead>
                        <tbody>
                            <tr v-for="(sc_lc,i) in fields.sc_lc_list" :key="i">
                                <td>{{ i+1 }}</td>
                                <td><input type="text" class="form-control" v-model.trim="sc_lc.sc_lc_no"/></td>
                                <td><input type="text" class="form-control" v-model.trim="sc_lc.reference_code"/></td>
                                <td><input type="date" class="form-control" v-model.trim="sc_lc.sc_lc_date"/></td>
                                <td><input type="text" class="form-control text-right" v-model.trim="sc_lc.sc_lc_value" @input="RemoveComma" /></td>
                                <td class="text-center">
                                             <button type="button" data-toggle="tooltip"
                                                        data-placement="top" title="Remove"
                                                        data-original-title="Remove"
                                                        class="btn btn-xs btn-danger" :disabled="parseInt(fields.sc_lc_list.length) === 1 ? true : false" @click="parseInt(fields.sc_lc_list.length) > 1 ? fields.sc_lc_list.splice(i,1) : ''">
                                                        <i class="ace-icon fa fa-trash">
                                                        </i>
                                                    </button>
                                        </td>
                            </tr>
                            <tr><td colspan="6"><button type="button" data-toggle="tooltip"
                                                        data-placement="top" title="Add"
                                                        data-original-title="Add"
                                                        class="btn btn-xs btn-success" @click="fields.sc_lc_list.push({sc_lc_no:'',reference_code:'',sc_lc_date:'',sc_lc_value:''})">
                                                        <i class="ace-icon fa fa-plus-square">
                                                        </i>
                                                    </button></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card" style="margin-top:30px;">
                 <div class="card-body bordered">
                    <h5 class="floating-title">
                        Incentive Child
                    </h5>
                    <div class="row py-0">

                        <div class="col-md-12 p-0" style="max-height: 500px;overflow: scroll;">
                            <table class="table table-bordered table-sm invoice_child">
                                <thead>
                                    <tr>
                                        <th class="text-center sticky-head2">SL</th>
                                        <th class="text-center sticky-head2">Invoice No.</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Buyer</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Bank</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Exp No</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">ELC</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Country</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Vsl Sail</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">RDT</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Inv Value</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Rim Value</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Freight Charge</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Insurance Amount</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Net FOB Value</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">Incentive Value</th>
                                        <th class="text-center sticky-head2" style="z-index:99 !important;">
                                            <i class="ace-icon fa fa-trash text-white"></i>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template  v-if="Object.values(fields.invoices).length > 0">
                                        <tr v-show="Object.values(fields.invoices).length" v-for="(invoice, i) in Object.values(fields.invoices)" :key="i">
                                            <td class="text-center">
                                                {{ i+1 }}
                                            </td>
                                            <td class="text-center" style="white-space: nowrap;">
                                                {{ parseInt(invoice.invoice_source) === 1 ? invoice.invoice_no : invoice.inv_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ invoice.byr }}
                                            </td>
                                            <td class="text-center">
                                                {{ invoice.bnk }}
                                            </td>
                                            <td class="text-center" style="white-space: nowrap;">
                                                {{ invoice.export_number }}
                                            </td>
                                            <td class="text-center" style="white-space: nowrap;">
                                                {{ invoice.elc_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ invoice.country }}
                                            </td>
                                            <td>
                                                <input type="date" style="width:100px;" class="form-control" v-model="invoice.vsl_sail" />
                                            </td>
                                            <td>
                                                <input type="date" style="width:100px;" class="form-control" v-model="invoice.rdt" />
                                            </td>
                                            <td>
                                                <input type="text" style="width:100px;" class="form-control text-right" :class="parseFloat(invoice.invoice_value) > 0 ? '' : 'bg-danger text-white'" v-model.trim="invoice.invoice_value" />
                                            </td>
                                            <td>
                                                <input type="text" style="width:100px;" class="form-control text-right" :class="parseFloat(invoice.rim_value) > 0 ? '' : 'bg-danger text-white'" @input="calculate_incentive_value" v-model.trim="invoice.rim_value" />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" style="width:100px;" class="form-control text-right" @input="calculate_incentive_value" v-model.trim="invoice.fread_amount" />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" style="width:100px;" class="form-control text-right" @input="calculate_incentive_value" v-model.trim="invoice.insurance_amount" />
                                            </td>
                                            <td class="text-right">
                                                {{ invoice.net_fob_value }}
                                            </td>
                                            <td class="text-right">
                                                {{ invoice.incentive_value }}
                                            </td>

                                            <td class="text-center">
                                                <button type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Remove"
                                                            data-original-title="Remove"
                                                            class="btn btn-xs btn-danger" @click="
                                                                removeInvoice(
                                                                    i
                                                                )
                                                            ">
                                                            <i class="ace-icon fa fa-trash">
                                                            </i>
                                                        </button>
                                            </td>
                                        </tr>
                                        <tr class="sticky-footer" v-show="invoiceList.length > 0">
                                            <td class="sticky-footer">
                                                <button  type="button"
                                                    class="btn btn-sm btn-warning"
                                                    title="Show Invoice List" @click="invoiceListDataModal = true">
                                                    <i class="fa fa-list"></i>
                                                </button>
                                            </td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold"></td>
                                            <td class="sticky-footer text-right font-weight-bold">Total</td>
                                            <td class="sticky-footer text-right font-weight-bold">{{ fields.total_invoice_value > 0 ? fields.total_invoice_value : '' }}</td>
                                            <td class="sticky-footer text-right font-weight-bold">{{ fields.total_rim_value > 0 ? fields.total_rim_value : '' }}</td>
                                            <td class="sticky-footer text-right font-weight-bold">{{ fields.total_fread_value > 0 ? fields.total_fread_value : '' }}</td>
                                            <td class="sticky-footer text-right font-weight-bold">{{ fields.total_insurance_value > 0 ? fields.total_insurance_value : '' }}</td>
                                            <td class="sticky-footer text-right font-weight-bold">{{ fields.total_net_fob_value > 0 ? fields.total_net_fob_value : '' }}</td>
                                            <td class="sticky-footer text-right font-weight-bold">{{ fields.total_incentive_value > 0 ? fields.total_incentive_value : '' }}</td>
                                            <td></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="16" class="text-center text-danger">
                                                No Invoice Selected
                                            </td>
                                        </tr>
                                    </template>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" style="margin-top:30px;">
                 <div class="card-body bordered">
                    <h5 class="floating-title">
                        BTB Information
                    </h5>
                    <div class="row py-0">

                        <div class="col-md-12 p-0" style="max-height: 500px;overflow: scroll;">
                            <table class="table table-bordered table-sm ">
                                <thead>
                                    <tr>
                                        <th class="text-center sticky-head2">SL</th>
                                        <th class="text-center sticky-head2">
                                            <input v-model="btb_filter.supplier_name" type="text" name="btb_filter_supplier" id="btb_filter_supplier" class="form-control" autocomplete="off" placeholder="Supplier Name" :readonly="Object.keys(fields.btb_information).length == 0" style="background: white;" />
                                        </th>
                                        <th class="text-center sticky-head2">
                                            <input v-model="btb_filter.items" type="text" name="btb_filter_supplier" id="btb_filter_supplier" class="form-control" autocomplete="off" placeholder="Item Name and Qty" :readonly="Object.keys(fields.btb_information).length == 0" style="background: white;" />
                                        </th>
                                        <th class="text-center sticky-head2">
                                            <input v-model="btb_filter.lc_no" type="text" name="btb_filter_supplier" id="btb_filter_supplier" class="form-control" autocomplete="off" placeholder="LC NO" :readonly="Object.keys(fields.btb_information).length == 0" style="background: white;" />
                                        </th>
                                        <th class="text-center sticky-head2">
                                            <input v-model="btb_filter.lc_date" type="text" name="btb_filter_supplier" id="btb_filter_supplier" class="form-control" autocomplete="off" placeholder="LC Date" :readonly="Object.keys(fields.btb_information).length == 0" style="background: white;" />
                                        </th>
                                        <th class="text-center sticky-head2">
                                            <input v-model="btb_filter.value" type="number" name="btb_filter_supplier" id="btb_filter_supplier" class="form-control" autocomplete="off" placeholder="Value" :readonly="Object.keys(fields.btb_information).length == 0" style="background: white;" />
                                        </th>
                                        <th class="text-center sticky-head2">
                                            <input v-if="Object.keys(fields.btb_information).length > 0" type="checkbox" id="check" v-model="check_all_btb" :value="false" @change="check_all_btb_data()" />
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template  v-if="Object.values(fields.btb_information).length > 0">
                                        <tr v-show="Object.values(fields.btb_information).length" v-for="(btb, btb_i) in Object.values(filteredBTBData)" :key="btb_i">
                                            <td class="text-center">
                                                {{ btb_i+1 }}
                                            </td>
                                            <td class="text-center" style="white-space: nowrap;">
                                                {{ btb.supplier_name }}
                                            </td>
                                            <td class="text-center">
                                                {{ btb.items }}
                                            </td>
                                            <td class="text-center">
                                                {{ btb.lc_number }}
                                            </td>
                                            <td class="text-center" style="white-space: nowrap;">
                                                {{ btb.lc_date }}
                                            </td>
                                            <td class="text-center">
                                                <input type="number"  v-model="btb.lc_value" class="form-control p-1"  autocomplete="off" :readonly="btb.check ? false : true" style="width: 90px; text-align: right;" />
                                            </td>
                                            <td>
                                                <input type="checkbox" id="check" v-model="btb.check" :value="false" @change="check_all_btb_data_are_select_or_not()" />
                                            </td>

                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="7" class="text-center text-danger">
                                                No BTB Data Found
                                            </td>
                                        </tr>
                                    </template>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 text-right">
                <button v-if="fields.invoices.length" type="button" class="btn btn-primary btn-md text-white"
                    @click="save()">
                    <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-floppy-o" aria-hidden="true"></i>Save
                </button>
            </div>
        </div>

        <!-- Start :: Invoice Modal -->
        <div v-if="invoiceListDataModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="invoiceListDataModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Invoice List
                        </h5>
                        <button type="button" class="close" @click="invoiceListDataModal=false" data-dismiss="modal" aria-label="Close">
                        <!-- <span aria-hidden="true">&times;</span> -->
                        </button>
                        <div class="col-md-2 py-0">
                            <div class="form-group has-float-label">
                                <input type="number" id="code" v-model.number="start_serial" min="1" @keyup="invoiceChecked" class="form-control" />
                                <label for="code">Start Serial</label>
                            </div>
                        </div>
                        <div class="col-md-2 py-0">
                            <div class="form-group has-float-label">
                                <input type="number" id="code" v-model.number="end_serial" min="1" @keyup="invoiceChecked" class="form-control" />
                                <label for="code">End Serial</label>
                            </div>
                        </div>
                        <div class="icon-input col-md-3 p-0">
                            <input class="form-control float-right" style="width: 250px" type="text"
                                v-model="invoiceSearchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>

                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 10px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row" v-if="loader">
                                    <div class="col">
                                        <div class="panel">
                                            <div class="panel-body pt-5">
                                                <div class="pageload report-section-fixed">
                                                    <div class="animationLoading">
                                                        <div id="container-loader">
                                                            <div id="one"></div>
                                                            <div id="two"></div>
                                                            <div id="three"></div>
                                                        </div>
                                                        <div id="four"></div>
                                                        <div id="five"></div>
                                                        <div id="six"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" v-else>

                                    <div class="col-md-12" style="margin-bottom: 100px !important;">
                                        <table class="table table-bordered m-0 invoice_list table-sm">
                                            <tbody>
                                                <tr>
                                                    <td class="text-center sticky-head">SL</td>
                                                    <td class="text-center sticky-head">Invoice No.</td>
                                                    <td class="text-center sticky-head">Invoice Date</td>
                                                    <td class="text-center sticky-head">Exp No.</td>
                                                    <td class="text-center sticky-head">SC/LC No.</td>
                                                    <td class="text-center sticky-head">Buyer</td>
                                                    <td class="text-center sticky-head">Bank</td>
                                                    <td class="text-center sticky-head">Vsl Sail</td>
                                                    <td class="text-center sticky-head">Country</td>
                                                    <td class="text-center sticky-head">Realise Amount</td>
                                                    <td class="text-center sticky-head">Realise Date</td>
                                                    <td class="text-center sticky-head">File Tenor</td>
                                                    <td class="text-center sticky-head">Invoice Tenor</td>
                                                    <td class="text-center sticky-head">
                                                        <input type="checkbox" v-model="isCheckAll" @click='checkAll()'>
                                                    </td>
                                                </tr>
                                                <tr v-show="!Object.values(invoice_list).length">
                                                    <td colspan="13" class="text-center text-danger">
                                                        No Records Found
                                                    </td>
                                                </tr>
                                                <tr :style="checkedInvoice.includes(invoice.inv_no) ? 'background: #dbffda !important;color: black;' : ''" v-show="Object.values(invoice_list).length" v-for="(invoice, i) in Object.values(invoice_list)" :key="i" >
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-left" style="white-space: nowrap;">
                                                        {{ parseInt(invoice.invoice_source) === 1 ? invoice.invoice_no : invoice.inv_no }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.invoice_date }}
                                                    </td>
                                                    <td class="text-left" style="white-space: nowrap;">
                                                        {{ invoice.export_number }}
                                                    </td>
                                                    <td class="text-left" style="white-space: nowrap;">
                                                        {{ invoice.elc_no }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.byr }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.bnk }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.vsl_sail }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.country }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ parseFloat(invoice.rim_value).toFixed(2) }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.rdt }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ tenor_days }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.tenor_days }}
                                                    </td>

                                                    <td class="text-center">
                                                        <input type="checkbox" v-model="checkedInvoice" :value="invoice.inv_no"
                                                        name="invoice_no" :id="`invoice_no_${invoice.inv_no}`" @change="updateCheckAll()" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="invoiceListDataModal=false"><i class="las la-times"></i> Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="confirmSelectedInvoice()"><i class="las la-check"></i> Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- End :: Invoice Modal -->
    </div>
</template>

<script>
export default {
    name: "OracleCashIncentiveEntry",
    data() {
        return {
            check_all_btb: false,
            btb_filter:{
                supplier_name: null,
                items: null,
                lc_no: null,
                lc_date: null,
                value: null,
            },
            invoiceListDataModal:false,
            btnLoader:false,
            incentive_types:[0.3,0.5,1,2,3,4],
            fields:{
                code:'',
                incentive_type:'',
                file_id:'',
                file_no:'',
                unit_id:'',
                unit_name:'',
                bs_dt:'',//Bank Submit Date
                rcv_amount_bdt:'',
                cr_dt:'',//Certificate Receive Date
                fc_dt:'',//Fund Credit Date
                afn:'',//Audit Firm Name
                status:'',//Responsible Person
                total_invoice_value:0,
                total_rim_value:0,
                total_fread_value:0,
                total_insurance_value:0,
                total_net_fob_value:0,
                total_incentive_value:0,
                invoices:[],
                btb_information: [],
                sc_lc_list:[{sc_lc_no:'',sc_lc_date:'',sc_lc_value:''}],
                certificate:[{number:'',date:''}],
                bank_authorizer:''
            },
            tenor_days:0,
            invoiceList:[],
            checkedInvoice:[],
            isCheckAll:false,
            files:[],
            fileSearchValue:"",
            invoiceSearchValue:"",
            start_serial:'',
            end_serial:'',
            loader:false,
            errors:{},
            users:[],
            status:[
                {name:'Work In Progress',value:1},
                {name:'At Bank',value:2},
                {name:'Observation Received',value:3},
                {name:'Waiting For Certificate',value:4},
                {name:'Certificate Received',value:5},
                {name:'Submitted To Bangladesh Bank',value:6},
                {name:'Payment Received',value:7}
            ]
        };
    },

    props: ["attributes"],
    created() {
        this.fields.incentive_type = 0.3;
        // this.fields.code = this.attributes.tracking_code;
        this.users = this.attributes.users;
    },
    computed: {
        filteredBTBData: function () {
            let filteredBtb = this.fields.btb_information;
            if (this.btb_filter.supplier_name && this.btb_filter.supplier_name.trim().length != 0) {
                filteredBtb = filteredBtb.filter((value) => {
                    return value.supplier_name
                        ?.toLowerCase()
                        .includes(
                            this.btb_filter.supplier_name.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.btb_filter.items && this.btb_filter.items.trim().length != 0) {
                filteredBtb = filteredBtb.filter((value) => {
                    return value.items
                        ?.toLowerCase()
                        .includes(
                            this.btb_filter.items.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.btb_filter.lc_no && this.btb_filter.lc_no.trim().length != 0) {
                filteredBtb = filteredBtb.filter((value) => {
                    return value.lc_number
                        ?.toLowerCase()
                        .includes(
                            this.btb_filter.lc_no.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.btb_filter.lc_date && this.btb_filter.lc_date.trim().length != 0) {
                filteredBtb = filteredBtb.filter((value) => {
                    return value.lc_date
                        ?.toLowerCase()
                        .includes(
                            this.btb_filter.lc_date.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.btb_filter.value && this.btb_filter.value.trim().length != 0) {
                filteredBtb = filteredBtb.filter((value) => {
                    return value.lc_value
                        ?.toLowerCase()
                        .includes(
                            this.btb_filter.value.trim().toLowerCase().trim()
                        );
                });
            }


            let found_uncheck_btb = false;
            Object.values(filteredBtb).forEach(function (val) {
                if (val.check == false) {
                    found_uncheck_btb = true;
                }
            });
            if (found_uncheck_btb) {
                this.check_all_btb = false;
            } else {
                this.check_all_btb = true;
            }

            return filteredBtb;
        },
        invoice_list()
        {
            let resultArray = this.invoiceList;
            if (this.invoiceSearchValue != "" && this.invoiceSearchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.invoice_no
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.inv_no
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.exp_no
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.elc_no
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.bnk
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.country
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.byr
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        }
    },
    watch:{
        start_serial: function(val){
            if(val)
            {
                this.start_serial = isNaN(val) || val <= 0 ? '' : val;
                if(this.end_serial)
                {
                    this.start_serial = (this.end_serial < this.start_serial) ? '' : val;
                }
            }else{
                this.start_serial = '';
            }

        },
        end_serial: function(val){
            if(val)
            {
                this.end_serial = isNaN(val) || val <= 0 ? '' : val;
                if(this.start_serial)
                {
                    this.end_serial = (this.end_serial < this.start_serial) ? '' : val;
                }
            }else{
                this.end_serial = '';
            }
        }
    },
    methods: {
        setType(type)
        {
            this.fields.incentive_type=type;
        },
        onSearch(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/import/foc/file-list/${search}`)
                .then(response => {
                    this.files = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },

        getFileInvoiceList()
        {
            if(!this.fields.file_id)
            {
                $.notify('Please select file!','error');
            }else{
                this.check_all_btb = false;
                this.loader = true;
                this.invoiceList = [];
                this.fields.invoices = [];
                this.fields.btb_information = [];
                this.checkedInvoice = [];
                this.isCheckAll = false;
                this.fields.file_no = '';
                this.fields.unit_id = '';
                this.fields.unit_name = '';
                this.fields.bs_dt = '';//Bank Submit Date
                this.fields.rcv_amount_bdt = '';
                this.fields.cr_dt = '';//Certificate Receive Date
                this.fields.fc_dt = '';//Fund Credit Date
                this.fields.afn = '';//Audit Firm Name
                this.fields.status = '';//Responsible Person
                this.invoiceListDataModal = true;
                this.fields.total_invoice_value = 0;
                this.fields.total_rim_value = 0;
                this.fields.total_fread_value = 0;
                this.fields.total_insurance_value = 0;
                this.fields.total_net_fob_value = 0;
                this.fields.total_incentive_value = 0;
                this.fields.sc_lc_list = [{sc_lc_no:'',reference_code:'',sc_lc_date:'',sc_lc_value:''}];
                this.fields.bank_authorizer = '';
                this.fields.certificate = [{number:'',date:''}];
                try {
                    axios
                        .get(`/commercial/cash-incentive/invoice-list/${this.fields.file_id}/${this.fields.incentive_type}`)
                        .then((response) => {

                            if(Object.values(response.data.invoices).length > 0 && response.data.type == 'success')
                            {
                                this.invoiceList = Object.values(response.data.invoices);
                                this.tenor_days = response.data.tenor_days;
                                this.fields.btb_information = response.data.btb_information;
                                setTimeout(() => {
                                    this.loader = false;
                                }, 500);
                            }else{
                                $.notify(response.data.message,response.data.type);
                                this.invoiceListDataModal = false;
                                this.loader = false;
                            }

                        });
                } catch (e) {
                    console.log(e);
                }
            }

        },
        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedInvoice = [];
            if(this.isCheckAll && this.invoice_list.length > 0){ // Check all
                Object.values(this.invoice_list).forEach((item) => {
                    this.checkedInvoice.push(item.inv_no);
                });
            }
        },
        updateCheckAll(){
            if(this.checkedInvoice.length == this.invoice_list.length){

                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
        },
        confirmSelectedInvoice() {
            if (this.checkedInvoice.length > 0) {
                this.fields.invoices = [];
                Object.values(this.checkedInvoice).forEach((item) => {
                    let invoice_data = this.invoice_list.filter((invoice) => {
                        return invoice.inv_no == item;
                    })[0];
                    this.fields.invoices.push(invoice_data);
                });
                this.invoiceListDataModal = false;
                this.calculate_incentive_value();
                if (this.files.filter((file) => file.file_no == this.fields.file_id)[0]) {
                    let file_data = this.files.filter((file) => file.file_no == this.fields.file_id)[0];
                    this.fields.file_no = file_data.file_no;
                    this.fields.unit_id = file_data.unit_id;
                    this.fields.unit_name = file_data.unit_name;
                }
            } else {
                this.fields.invoices = [];
                $.notify("Please checked at least one invoice!", "error");
            }

        },
        removeInvoice(index) {
            const checked_invoice_array_index = this.checkedInvoice.indexOf(
                this.fields.invoices[index].inv_no
            );
            if (checked_invoice_array_index > -1) {
                // only splice array when item is found
                this.checkedInvoice.splice(checked_invoice_array_index, 1); // 2nd parameter means remove one item only
                this.fields.invoices.splice(index, 1);
                this.updateCheckAll();
                this.calculate_incentive_value();
            }
        },
        calculate_incentive_value()
        {
            let total_invoice_value = 0;
            let total_rim_value = 0;
            let total_fread_value = 0;
            let total_insurance_value = 0;
            let total_net_fob_value = 0;
            let total_incentive_value = 0;
            Object.values(this.fields.invoices).forEach((item) => {
                total_invoice_value += item.invoice_value > 0 ? parseFloat(item.invoice_value) : 0;
                total_rim_value += item.rim_value > 0 ? parseFloat(item.rim_value) : 0;
                let fread_amount = item.fread_amount ? parseFloat(item.fread_amount) : 0;
                let insurance_amount = item.insurance_amount ? parseFloat(item.insurance_amount) : 0;
                item.net_fob_value = parseFloat(( item.rim_value > 0 ? parseFloat(item.rim_value) : 0) - parseFloat(fread_amount + insurance_amount)).toFixed(2);
                item.incentive_value = parseFloat(item.net_fob_value * (parseFloat(this.fields.incentive_type)/100)).toFixed(2);
                total_fread_value += parseFloat(fread_amount);
                total_insurance_value += parseFloat(insurance_amount);
                total_net_fob_value += parseFloat(item.net_fob_value);
                total_incentive_value += parseFloat(item.incentive_value);
            });
            this.fields.total_invoice_value = parseFloat(total_invoice_value).toFixed(2);
            this.fields.total_rim_value = parseFloat(total_rim_value).toFixed(2);
            this.fields.total_fread_value = parseFloat(total_fread_value).toFixed(2);
            this.fields.total_insurance_value = parseFloat(total_insurance_value).toFixed(2);
            this.fields.total_net_fob_value = parseFloat(total_net_fob_value).toFixed(2);
            this.fields.total_incentive_value = parseFloat(total_incentive_value).toFixed(2);
        },
        save()
        {
            if(!this.fields.invoices.length)
            {
                $.notify('Please select invoice','error');
            }else{
                let rim_value_null = 0;
                Object.values(this.fields.invoices).forEach((item) => {
                    if(!item.rim_value || item.rim_value <= 0)
                    {
                        rim_value_null++;
                    }
                });
                if(rim_value_null === 0)
                {
                    let sc_lc_list = 0;
                    Object.values(this.fields.sc_lc_list).forEach((item) => {
                        if(!item.sc_lc_name && !item.sc_lc_date && !item.sc_lc_value)
                        {
                            sc_lc_list++;
                        }
                    });
                    if(sc_lc_list === 0)
                    {
                        this.btnLoader = true;
                        try {
                            axios
                                .post(`/commercial/cash-incentive/store`,this.fields)
                                .then((response) => {
                                    this.btnLoader = false;
                                    $.notify(response.data.message,response.data.type);
                                    if(response.data.type == 'success')
                                    {
                                        window.location.replace(window.location.origin + '/commercial/cash-incentive/percentage-list');
                                    }

                                });
                        } catch (e) {
                            console.log(e);
                        }
                    }else{
                        $.notify('Enter SC/LC Info!','error');
                    }
                }else{
                    $.notify('Rim value must be greater than 0!','error');
                }

            }

        },
        RemoveComma()
        {
            Object.values(this.fields.sc_lc_list).forEach((item) => {
                if(item.sc_lc_value)
                {
                    item.sc_lc_value = parseFloat(String(item.sc_lc_value).replace(/,/g, ""));
                }
            });
        },
        invoiceChecked()
        {
            this.checkedInvoice = [];
            if(this.start_serial && this.end_serial)
            {
                if(this.invoice_list.length > 0){
                    for(let i = (parseInt(this.start_serial) - 1); i < parseInt(this.end_serial); i++){
                        this.checkedInvoice.push(this.invoice_list[i].inv_no);
                    }
                }
            }
            this.updateCheckAll();
        },
        check_all_btb_data() {
            if (this.check_all_btb) {
                Object.values(this.filteredBTBData).forEach(function (val) {
                    val.check = true;
                });
            } else {
                Object.values(this.filteredBTBData).forEach(function (val) {
                    val.check = false;
                });
            }
        },
        check_all_btb_data_are_select_or_not(){
            let found_uncheck_btb = false;
            Object.values(this.filteredBTBData).forEach(function (val) {
                if (val.check == false) {
                    found_uncheck_btb = true;
                }
            });
            if (found_uncheck_btb) {
                this.check_all_btb = false;
            } else {
                this.check_all_btb = true;
            }
        },
    },

};
</script>
<style scoped>
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.sticky-head{
    position: sticky;
    top: 78px;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.sticky-head2{
    position: sticky;
    top: 0;
    background: #0796a5 !important;
    color: white;
    z-index: 2000 !important;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #0796a5 !important;
    color: white;
    z-index: 2000 !important;
}
.invoice_list td{
    font-size: 11px;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
  z-index: 99999;
}
.invoice_child tr>th:first-child {
  position: sticky;
  left: 0;
  z-index: 999;
  background: #0796a5 !important;
  color:white;
}
.invoice_child tr>th:nth-child(2) {
  position: sticky;
  left: 54px;
  z-index: 999;
  background: #0796a5 !important;
  color:white;
}


.invoice_child tr>td:first-child {
  position: sticky;
  left: 0;
  z-index: 999;
  background: #fff;
}
.invoice_child tr>td:nth-child(2) {
  position: sticky;
  left: 54px;
  z-index: 999;
  background: #fff;
}


</style>
