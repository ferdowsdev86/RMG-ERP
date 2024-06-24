<template>
    <div class="row">

        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <a href="/commercial/cash-incentive/entry" class="btn btn-primary btn-sm"><i class="las la-plus-circle"></i> Apply New</a>
                </div>
                <v-app>
                        <v-main>
                            <!-- <v-container> -->
                                    <v-row>
                                        <v-col>
                                            <!-- <v-card> -->

                                                <div class="panel-heading">
                                                    <v-card-title class="custom-header">

                                                            Cash Incentive List
                                                        <v-spacer></v-spacer>
                                                        <v-text-field class="search-modify"
                                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                        ></v-text-field>
                                                    </v-card-title>
                                                </div>


                                                <div class="panel-body approval-panel-body web-view">

                                                    <v-data-table
                                                    :headers="headers"
                                                    :options.sync="options"
                                                    :items="filteredData"
                                                    :items-per-page="10"
                                                    :search="search"
                                                    :server-items-length="totalDesserts"
                                                    :loading="loading"
                                                    class="elevation-2"
                                                    >

                                                    <template v-slot:header.file_no="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterFileInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterFileInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterFileInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>
                                                    <template v-slot:header.unit_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterUnitInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterUnitInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterUnitInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>

                                                    <template v-slot:header.bank_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterBankInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterBankInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterBankInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>

                                                    <template #item.index="{ item }">
                                                        {{ tableData.indexOf(item) +1 }}
                                                    </template>
                                                    <template v-slot:item.actions="{ item }">
                                                        <div class="btn-group">
                                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                                                <i class="las la-cog action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu">

                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    :href="`/commercial/cash-incentive/edit/${item.id}`"><i class="text-primary fa fa-edit bigger-120"></i> <span class="text-black">Edit</span>
                                                                </a>
                                                                <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="view(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                </a> -->
                                                                <template v-if="[0.5,1].includes(parseFloat(item.incentive_type))">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaOnePrcnt(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{ item.incentive_type }}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaOnePrcnt2p(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{item.incentive_type}}% 2P</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKhaOnePrcnt(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Kha {{item.incentive_type}}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKhaOnePrcnt2p(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Kha {{item.incentive_type}}% 2P</span>
                                                                    </a>
                                                                </template>
                                                                <template v-if="[3,4].includes(parseInt(item.incentive_type))">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaFourPrcnt(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{ item.incentive_type }}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaFourPrcnt2p(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{ item.incentive_type }}% 2P</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormGhaFourPrcnt(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Gha {{ item.incentive_type }}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormGhaFourPrcnt2p(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Gha {{ item.incentive_type }}% 2P</span>
                                                                    </a>
                                                                </template>
                                                                <a :href="`/commercial/cash-incentive/download-excel?id=${item.id}&&type=1`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Download Destination</span>
                                                                </a>
                                                                <a :href="`/commercial/cash-incentive/download-excel?id=${item.id}&&type=2`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Download Invoices</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(item,1)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">BTB Certificate</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(item,2)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">PRC Certificate</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(item,3)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">BGMEA Letter</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(item,4)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">Bank Forwarding</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="lineForwardingReport(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Line Forwarding Report</span>
                                                                </a>
                                                                <a :href="`/commercial/cash-incentive/others-report?id=${item.id}&&report_type=MATERIAL&&excel=download`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Materials Excel</span>
                                                                </a>
                                                            </div>
                                                        </div>

                                                    </template>
                                                    </v-data-table>
                                                </div>

                                            <!-- </v-card> -->
                                        </v-col>

                                    </v-row>
                                    <!-- edit-modal -->

                            <!-- </v-container> -->
                        </v-main>
                        <!-- export button -->
                            <div class="table-footer-prepend d-flex pl-2 align-center">

                            </div>
                            <!-- export button -->
                    </v-app>


            </div>
        </div>

        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.code }} Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Code: </b>{{ viewData.code }}</td>
                                                        <td><b>Receive Amount BDT:</b>{{ viewData.rcv_amount_bdt }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>File No.: </b>{{ viewData.file_no }}</td>
                                                        <td><b>Bank Submit Date:</b>{{ viewData.bs_dt }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Unit: </b>{{ viewData.unit_name }}</td>
                                                        <td><b>Bank Certi. Rcv. Date:</b>{{ viewData.bcr_dt }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Bank: </b>{{ viewData.bank }}</td>
                                                        <td><b>Bgmea Certi. Rcv. Date:</b>{{viewData.bgcr_dt}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Buyer: </b>{{ viewData.b_shortname }}</td>
                                                        <td><b>Audit Party Certi. Date:</b>{{ viewData.apc_dt }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Audit Credit Date:</b>{{ viewData.ac_dt }}</td>
                                                        <td><b>Responsible Person:</b>{{ viewData.res_person }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12 py-0">
                                            <div class="card" style="margin-top:10px;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">
                                                        Incentive Child
                                                    </h5>
                                                    <div class="row py-0">

                                                        <div class="col-md-12 py-0">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="text-center sticky-head">SL</td>
                                                                        <td class="text-center sticky-head">Invoice No.</td>
                                                                        <td class="text-center sticky-head">Buyer</td>
                                                                        <td class="text-center sticky-head">Bank</td>
                                                                        <td class="text-center sticky-head">Country</td>
                                                                        <td class="text-center sticky-head">Ex. Fty</td>
                                                                        <td class="text-center sticky-head">Vsl Sail</td>
                                                                        <td class="text-center sticky-head">RDT</td>
                                                                        <td class="text-center sticky-head">Rim Value</td>
                                                                        <td class="text-center sticky-head">Freight Charge</td>
                                                                        <td class="text-center sticky-head">Insurance Amount</td>
                                                                        <td class="text-center sticky-head">Net FOB Value</td>
                                                                        <td class="text-center sticky-head">Incentive Value</td>
                                                                    </tr>

                                                                    <tr v-show="viewData.invoices.length" v-for="(invoice, i) in viewData.invoices" :key="i">
                                                                        <td class="text-center">
                                                                            {{ i+1 }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.invno }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.byr }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.bnk }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.dest }}
                                                                        </td>
                                                                        <td class="text-center">{{ invoice.ex_fty }}</td>
                                                                        <td class="text-center">{{ invoice.vsl_sail }}</td>
                                                                        <td class="text-center">{{ invoice.rdt }}</td>
                                                                        <td class="text-right">{{ invoice.rim_value }}</td>
                                                                        <td class="text-right">
                                                                            {{ invoice.actual_fread_amo }}
                                                                        </td>
                                                                        <td class="text-right">
                                                                            {{ invoice.insurance_charge }}
                                                                        </td>
                                                                        <td class="text-right">
                                                                            {{ invoice.net_fob_value }}
                                                                        </td>
                                                                        <td class="text-right">
                                                                            {{ invoice.incentive_value }}
                                                                        </td>

                                                                    </tr>
                                                                    <tr class="sticky-footer" v-show="viewData.invoices.length > 0">
                                                                        <td class="sticky-footer text-right font-weight-bold" colspan="8">Total</td>
                                                                        <td class="sticky-footer text-right font-weight-bold">{{ viewData.total_rim_value > 0 ? viewData.total_rim_value : '' }}</td>
                                                                        <td class="sticky-footer text-right font-weight-bold">{{ viewData.total_fread_value > 0 ? viewData.total_fread_value : '' }}</td>
                                                                        <td class="sticky-footer text-right font-weight-bold">{{ viewData.total_insurance_value > 0 ? viewData.total_insurance_value : '' }}</td>
                                                                        <td class="sticky-footer text-right font-weight-bold">{{ viewData.total_net_fob_value > 0 ? viewData.total_net_fob_value : '' }}</td>
                                                                        <td class="sticky-footer text-right font-weight-bold">{{ viewData.total_incentive_value > 0 ? viewData.total_incentive_value : '' }}</td>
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
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="othersReportModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-6 d-flex">
                                <a class="view prev_btn-job" @click="othersReportModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.code+' '+viewData.type }} Details</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button"
                                        class="btn btn-sm btn-primary hidden-print mr-3"
                                        @click="printReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px;">
                                        <i class="las la-print"></i>
                                    </button>
                                     <a v-if="viewData.type === 'BTB' || viewData.type === 'PRC'" :href="`/commercial/cash-incentive/others-report?id=${viewData.id}&&report_type=${viewData.type}&&excel=download`"
                                     target="_blank" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top" title=""
                                      data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                    </a>
                            </div>
                        </div>


                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" id="printArea" style="padding: 10px 0 0 0;width:100%;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12" v-if="viewData.type === 'BTB'">
                                            <table class="table table-borderless table-sm" style="width:100%;">
                                                <tbody>
                                                    <tr><td colspan="7" style="text-align:center;"><h4 style="font-weight:bold;">BANK CERTIFICATE REGARDING B/B DC OPENED UNDER EXPORT CONTRACT/LC NO:</h4></td></tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="5" style="height:20px;border-bottom:1px solid black;"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>LC/Contract No.</b></td>
                                                        <td style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>Date</b></td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>Value</b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr v-for="(sc,i) in viewData.sales_contracts" :key="i">
                                                        <td></td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">{{ sc.sc_lc_no }}</td>
                                                        <td style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">{{ sc.contract_date }}</td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">$ {{ sc.contract_value }}</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr><td colspan="7" style="text-align:right;height:40px;">{{ viewData.sc_code }}</td></tr>
                                                    <tr><td colspan="7" style="text-align:justify;">This is to certify that we have opened the following Back-to-Back LC combinedly against the above Export LC(s) on account of our customer {{ viewData.unit_name }}, {{ viewData.unit_address }}.</td></tr>
                                                    <tr>
                                                        <td colspan="7" style="height:20px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border: 1px solid black;text-align:center;"><b>SL NO</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>BACK TO BACK NO.</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>BACK TO BACK DATE</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>SUPPLIER</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>F/L</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>VALUE</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>ITEM NAME</b></td>
                                                    </tr>
                                                    <tr v-for="(btb,i) in viewData.btb_list" :key="i">
                                                        <td style="text-align:center;border: 1px solid black;">{{ i+1 }}</td>
                                                        <td style="border: 1px solid black;">{{ btb.lc_number }}</td>
                                                        <td style="border: 1px solid black;text-align:center;">{{ btb.lc_date }}</td>
                                                        <td style="border: 1px solid black;">{{ btb.sup_name }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ btb.lc_status.substring(0, 1) }}</td>
                                                        <td style="text-align:right;border: 1px solid black;">$ {{ parseFloat(btb.total_amend_amount).toFixed(2) }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ btb.item }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="5" style="text-align:center;border: 1px solid black;"><b>Total Value</b></td>
                                                        <td style="text-align:right;border: 1px solid black;"><b>$ {{ viewData.import_value }}</b></td>
                                                        <td style="border: 1px solid black;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="7" style="height:150px;vertical-align:bottom;">
                                                            <b>AUTHORISED SIGNATURE</b>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12" v-if="viewData.type === 'PRC'">
                                            <table class="table table-borderless table-sm" style="width:100%;">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="6" style="text-align:center;">
                                                            <h4 style="font-weight:bold;text-decoration: underline;">PROCEEDS REALIZATION CERTIFICATE</h4>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="6" style="height:20px;"></td>
                                                    </tr>

                                                    <template v-if="[0.5,1].includes(parseFloat(viewData.incentive_type))">
                                                        <tr>
                                                            <td colspan="6" style="text-align:center;">
                                                                <h5 style="font-weight:bold;">
                                                                    (FOR USE WITH APPLICATION FOR  {{parseFloat(viewData.incentive_type)}}% SPECIAL CASH ASSISTANCE PURPOSE ONLY).
                                                                </h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6">
                                                                We certify that we have received USD ${{ viewData.total_rim_value }} ({{ viewData.total_rim_value_in_words }}) on account of {{ viewData.unit_name }} , having their factory at {{viewData.unit_address}} and Exporters Registration No.  <span v-if="parseInt(viewData.unit_id) === 1">260326210032219</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 2">260326210105919</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 3">260326210128919</span>  being the proceeds of export against
                                                                EXP Form numbers  as mentioned below and Export Contract {{viewData.sales_contract_text}} ({{viewData.sc_code}})

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                This is also certify that our records reveal that there is no discount allowed to them against repatriation of export proceds as per
                                                                <b v-if="parseInt(viewData.incentive_type) == 1">F.E. Circular No. 01/2020 dated 07.01.2020 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                                <b v-else>F.E. Circular No. 05/2024 dated 12.02.2024 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                The transaction has been/will be reported to the foreign exchange policy department, Bangladesh Bank, Dhaka in schudule A-1/0-1 summary statement S-1 for the month of as under of realization.
                                                            </td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="6" style="text-align:center;">
                                                                <h5 style="font-weight:bold;">
                                                                    (FOR USE WITH APPLICATION FOR  NEW MARKET EXPLORATION CASH ASSISTANCE PURPOSE ONLY).
                                                                </h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6">
                                                                We certify that we have received USD ${{ viewData.total_rim_value }} ({{ viewData.total_rim_value_in_words }}) on account of {{ viewData.unit_name }} , having their factory at {{viewData.unit_address}} and Exporters Registration No.  <span v-if="parseInt(viewData.unit_id) === 1">260326210032219</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 2">260326210105919</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 3">260326210128919</span>  being the proceeds of export against
                                                                EXP Form numbers as mentioned below and Export Contract {{viewData.sales_contract_text}} ({{viewData.sc_code}})

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                This is also certify that our records reveal that there is no discount allowed to them against repatriation of export proceds as per
                                                                <b v-if="parseInt(viewData.incentive_type) == 4">F.E. Circular No. 21/2010 dated 09.11.2010 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                                <b v-else>F.E. Circular No. 05/2024 dated 12.02.2024 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                The transaction has been/will be reported to the foreign exchange policy department, Bangladesh Bank, Dhaka in schudule A-1/0-1 summary statement S-1 for the month of as under of realization.
                                                            </td>
                                                        </tr>
                                                    </template>

                                                    <tr>
                                                        <td colspan="6" style="height:20px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border: 1px solid black;text-align:center;"><b>EXP No.</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Our  Bill Ref.</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Bill AmountIn USD</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Realised Amount In USD</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Date of Realization</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Report Month</b></td>
                                                    </tr>
                                                    <tr v-for="(exp,i) in viewData.invoices" :key="i">
                                                        <td style="border: 1px solid black;text-align:center;">{{ exp.export_number }}</td>
                                                        <td style="border: 1px solid black;text-align:center;">{{ exp.bill_no }}</td>
                                                        <td style="border: 1px solid black;text-align:right;">${{ exp.invoice_value }}</td>
                                                        <td style="text-align:right;border: 1px solid black;">${{ exp.rim_value }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ exp.rcvdt }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ exp.report_month }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="text-align:center;border: 1px solid black;"></td>
                                                        <td style="text-align:right;border: 1px solid black;"><b>USD ${{ viewData.total_invoice_value }}</b></td>
                                                        <td style="text-align:right;border: 1px solid black;"><b>USD ${{ viewData.total_rim_value }}</b></td>
                                                        <td colspan="2" style="border: 1px solid black;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="height:150px;vertical-align:bottom;">
                                                            <b>AUTHORISED SIGNATURE</b>
                                                        </td>
                                                        <td colspan="3" style="height:150px;vertical-align:bottom;text-align: right;">
                                                            <b>AUTHORISED SIGNATURE</b>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12" v-if="viewData.type === 'BGMEA LETTER'">
                                            <div class="col">
                                                <div class="row">
                                                    <div class="col">
                                                        <div style="
                                                                    text-align: right !important;
                                                                ">
                                                            <img class="" :src="location+viewData.hr_unit_logo" alt="Image Not Found"
                                                                style="height: 100px" />
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row fixed-a4-height">
                                                    <div class="col">
                                                        <p>{{ viewData.sc_code }}</p>
                                                        <br>
                                                        <p>
                                                            বরাবর,<br>
                                                            মহাসচিব (বিজিএমইএ)<br>
                                                            বিজিএমইএ কমপ্লেক্স, ৭/৭এ, ব্লক # এইচ ১, সেক্টর # ১৭,<br>
                                                            উত্তরা, ধাকা-১২৩০।
                                                        </p>
                                                        <br>
                                                        <p v-if="[0.5,1].includes(parseFloat(viewData.incentive_type))" style="text-align:justify;">
                                                            বিষয়ঃ  {{ parseInt(viewData.incentive_type) == 1 ? '১' : '০.৫' }}% বিশেষ নগদ সহায়তা গ্রহনের জন্য সুপারিশ পত্রের আবেদন।
                                                            <br><br>
                                                            জনাব,<br><br>
                                                            বিনীত নিবেদন এই যে, বিশ্ব মন্দা মকাবেলায় বাংলাদেশ ব্যাংকের সার্কুলার নং-{{[1].includes(parseInt(viewData.incentive_type)) ? '২৯ তারিখ ২০-০৯-২০২১' : '০৫ তারিখ ১২-০২-২০২৪'}} অনুযায়ী
                                                            মোট রপ্তানীর আওতায় ({{[1].includes(parseInt(viewData.incentive_type)) ? '২০২০-২০২১' : '২০২৩-২০২৪'}} অর্থবছর থেকে জাহাজীকৃত পন্যের ক্ষেত্রে) বিশ্ব মন্দা মোকাবেলায় সরকারী সহায়তা পাইবার জন্য আপনার দপ্তরে বাংলাদেশ ব্যাংকের নির্ধারিত ফরম
                                                            পূরণ করে দাখিল করা হইল।<br><br>
                                                            অতএব, মহোদয় নিকট আবেদন এই যে, উপরোক্ত তথ্যাদি বিবেচনা করিয়া {{ viewData.unit_name }} কে Contract No. {{ viewData.sales_contract_text }}
                                                            ({{ viewData.sc_code }}) {{ viewData.erp_code }} (File#{{ viewData.file_no+'/'+viewData.b_shortname }}) এর বিপরীতে বিশ্ব মন্দা মোকাবেলায় সরকারী
                                                            সহায়তা পাইবার জন্য আপনার দপ্তরে দাখিল কৃত বাংলাদেশ ব্যাংকের নির্ধারিত ফরমে বিজিএমইএ সনদপত্র প্রদান করার বাবস্থা করিতে আপনার অশেষ মর্জি হয়।
                                                        </p>
                                                        <p v-else  style="text-align:justify;">
                                                            বিষয়ঃ {{ parseInt(viewData.incentive_type) == 4 ? '৪' : '৩' }}% বাজার সম্প্রসারণ সহায়তা গ্রহনের জন্য সুপারিশ পত্রের আবেদন।
                                                            <br><br>
                                                            জনাব,<br><br>
                                                            বিনীত নিবেদন এই যে, বিশ্ব মন্দা মকাবেলায় বাংলাদেশ ব্যাংকের সার্কুলার নং-{{[4].includes(parseInt(viewData.incentive_type)) ? '২১ তারিখ ০৯-১১-২০১১' : '০৫ তারিখ ১২-০২-২০২৪'}} অনুযায়ী
                                                            নতুন বাজারে রপ্তানীর আওতায় সরকারী সহায়তা পাইবার জন্য আপনার দপ্তরে বাংলাদেশ ব্যাংকের নির্ধারিত ফরম
                                                            পূরণ করে দাখিল করা হইল।<br><br>
                                                            অতএব, মহোদয় নিকট আবেদন এই যে, উপরোক্ত তথ্যাদি বিবেচনা করিয়া {{ viewData.unit_name }} কে Contract No. {{ viewData.sales_contract_text }}
                                                            ({{ viewData.sc_code }}) {{ viewData.erp_code }} (File#{{ viewData.file_no+'/'+viewData.b_shortname }}) এর বিপরীতে বিশ্ব মন্দা মোকাবেলায় সরকারী
                                                            সহায়তা পাইবার জন্য আপনার দপ্তরে দাখিল কৃত বাংলাদেশ ব্যাংকের নির্ধারিত ফরমে বিজিএমইএ সনদপত্র প্রদান করার বাবস্থা করিতে আপনার অশেষ মর্জি হয়।
                                                        </p>
                                                        <br>
                                                        <p>
                                                            নিবেদক,<br>
                                                            {{ viewData.unit_name_bn }}
                                                        </p>
                                                        <br>
                                                        <img class="" :src="location+'/assets/images/abu-zaheed-signature.png'" alt="Image Not Found"
                                                                style="height: 35px" />
                                                        <p>
                                                            আবু জাহেদ<br>
                                                            সিনিয়র ম্যানেজার কমার্শিয়াল
                                                            <br><br>
                                                            {{parseInt(viewData.incentive_type) == 1 ? 'সংযুক্তিঃ ফরম "খ"' : 'সংযুক্তিঃ ফরম "ঘ"' }} ।
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="content-footer-part">
                                                    <div class="row bb-2" style="font-style: italic">
                                                        <p style="font-family: 'Italianno', cursive; color: #d0a446; font-weight: bolder;">
                                                            {{ viewData.unit_name }}
                                                        </p>
                                                    </div>
                                                    <div class="row footer-address-section">
                                                        <div class="col br-2">
                                                            <p>
                                                                <span style="font-weight: 700;">Factory:</span> {{ viewData.unit_address }}
                                                            </p>
                                                            <p>
                                                                {{ viewData.hr_unit_telephone }}
                                                            </p>
                                                            <p>
                                                                Email:mbmcomm@mbmdhaka.com
                                                            </p>
                                                        </div>
                                                        <div class="col">
                                                            <p>
                                                                <span style="font-weight: 700;">Corporate Office:</span> Plot:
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
                                            </div>

                                        </div>

                                        <div class="col-md-12" v-if="viewData.type === 'BANK FORWARDING'">
                                            <div class="col">
                                                <div class="row">
                                                    <div class="col">
                                                        <div style="height: 100px">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row fixed-a4-height">
                                                    <div class="col">
                                                        <p style="margin:0px;">{{ viewData.sc_code }}</p>
                                                        <br>
                                                        <p>
                                                            The Manager<br>
                                                            {{ viewData.lean_bank }}<br>
                                                        </p>
                                                        <p style="margin:0;text-transform:capitalize;" v-html="viewData.lean_bank_address"></p>
                                                        <br>
                                                        <p v-if="[0.5,1].includes(parseFloat(viewData.incentive_type))" style="text-align:justify;">
                                                            <b style="text-decoration:underline;">Sub : Special Exploration assistance ({{ viewData.incentive_type }}%) (Unit: {{ viewData.unit_name }})</b>
                                                            <br>
                                                            <br>
                                                            Dear Sir,<br><br>
                                                            With reference to the FE Circular No. {{[1,4].includes(parseInt(viewData.incentive_type)) ? '39,01 dated 10th October 19,7th January 2020' : '05 dated 12th February, 2024'}} issued by
                                                            the foreign Currency Regulations Department of Bangladesh Bank Head Office, Dhaka on above,
                                                            we enclose the certified true Copies of the following documents for Export File No.
                                                            {{ viewData.file_no+'/'+viewData.b_shortname }} (Contract No. {{ viewData.sales_contract_text }} ({{ viewData.sc_code }})
                                                            {{ viewData.erp_code }}) support of our Claim for <b>US$ {{ viewData.total_incentive_value }}</b>
                                                        </p>
                                                        <p v-else  style="text-align:justify;">
                                                            <b style="text-decoration:underline;">Sub : New Market Exploration assistance ({{ viewData.incentive_type }}%) (Unit: {{ viewData.unit_name }})</b>
                                                            <br>
                                                            <br>
                                                            Dear Sir, <br><br>
                                                            With reference to the FE Circular No. {{[1,4].includes(parseInt(viewData.incentive_type)) ? '21 dated 09th November, 2010' : '05 dated 12th February, 2024'}} issued by the foreign
                                                            Currency Regulations Department of Bangladesh Bank Head Office, Dhaka on above, we enclose
                                                            the certified true Copies of the following documents for Export File No. {{ viewData.file_no+'/'+viewData.b_shortname }}
                                                            (Contract No. {{ viewData.sales_contract_text }} ({{ viewData.sc_code }}) {{ viewData.erp_code }}) support of our Claim for US$ {{ viewData.total_incentive_value }}
                                                        </p>
                                                        <p>
                                                            <ol style="margin-left:30px;margin-top:10px;">
                                                                <li>Application Form-A duly completed by us.</li>
                                                                <li>Export Registration Certificate.</li>
                                                                <li>Certificate from BGMEA.</li>
                                                                <li>PRC from Bank.</li>
                                                                <li>Import & Local L/C value Certificate.</li>
                                                                <li>L/C documents for Import.</li>
                                                                <li>L/C documents for local Purchases.</li>
                                                                <li>L/C documents for Export.</li>
                                                                <li>Commercial Invoice for Export.</li>
                                                                <li>Packing list.</li>
                                                                <li>Bill of Lading.</li>
                                                                <li>Export Bill of Entry</li>
                                                            </ol>
                                                        </p>
                                                        <p>
                                                            You are requested kindly to take necessary action in this regard and Settle our above
                                                            claim at the earliest.
                                                            <br><br>
                                                            Thanking You<br>
                                                            Yours faithfully,<br><br>
                                                            For {{ viewData.unit_name }},

                                                        </p>
                                                        <br>
                                                        <br>
                                                        <br>
                                                        <p style="width:200px;border-top:1px solid black;"></p>
                                                        <p>
                                                            {{ viewData.bank_authorizer_name }}<br>
                                                            {{ viewData.bank_authorizer_designation }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="row footer-address-section">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="othersReportModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="lineForwardingReportModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex">
                                <a class="view prev_btn-job" @click="lineForwardingReportModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.code }} - Line Forwarding</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button"
                                        class="btn btn-sm btn-primary hidden-print mr-3"
                                        @click="printLineForwardingReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px;">
                                        <i class="las la-print"></i>
                                    </button>
                                     <a :href="`/commercial/cash-incentive/line-forwarding-report?id=${viewData.id}&&excel=download`"
                                     target="_blank" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top" title=""
                                      data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                    </a>
                            </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" id="printLineForwardingArea" style="padding: 10px 0 0 0;width:100%;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12" style="width:100%;text-align:center;">
                                            <b style="font-size:18px;text-transform:uppercase;">Line Forwarding</b><br>
                                            <b>File No.: {{ viewData.file_no }}</b>
                                        </div>
                                        <table class="table table-bordered table-sm" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <td style="text-align:center;font-weight:bold;">SL</td>
                                                    <td style="text-align:center;font-weight:bold;">Invoice No.</td>
                                                    <td style="text-align:center;font-weight:bold;">Invoice Dt.</td>
                                                    <td style="text-align:center;font-weight:bold;">Shipping mode</td>
                                                    <td style="text-align:center;font-weight:bold;">Forwarder</td>
                                                    <td style="text-align:center;font-weight:bold;">BL No.</td>
                                                    <td style="text-align:center;font-weight:bold;">ELC No.</td>
                                                    <td style="text-align:center;font-weight:bold;">VSL Sail</td>
                                                    <td style="text-align:center;font-weight:bold;">Shipping Company</td>
                                                    <td style="text-align:center;font-weight:bold;">Container No.</td>
                                                    <td style="text-align:center;font-weight:bold;">SB No</td>
                                                    <td style="text-align:center;font-weight:bold;">SB Date</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(invoice, i) in viewData.invoices" :key="i">
                                                    <td style="text-align:center;">{{ i+1 }}</td>
                                                    <td style="text-align:center;">{{ invoice.invoice_no }}</td>
                                                    <td style="text-align:center;">{{ invoice.invdt }}</td>
                                                    <td style="text-align:center;">{{ invoice.shipping_mode }}</td>
                                                    <td>{{ invoice.forwarder_name }}</td>
                                                    <td>{{ invoice.bl_no }}</td>
                                                    <td>{{ invoice.elc_no }}</td>
                                                    <td style="text-align:center;">{{ invoice.vslsail }}</td>
                                                    <td>{{ invoice.ship_company_name }}</td>
                                                    <td>{{ invoice.container_no }}</td>
                                                    <td>{{ invoice.ship_bill_no }}</td>
                                                    <td>{{ invoice.ship_bill_date }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="lineForwardingReportModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <OracleFormKaaFourPercentModal v-if="viewOracleFormKaaFourPercentModal" :item="viewData" @hideModal="viewOracleFormKaaFourPercentModal = false" />
         <OracleFormKaaFourPercent2pModal v-if="viewOracleFormKaaFourPercent2pModal" :item="viewData" @hideModal="viewOracleFormKaaFourPercent2pModal = false" />
         <OracleFormGhaFourPercentModal v-if="viewOracleFormGhaFourPercentModal" :item="viewData" @hideModal="viewOracleFormGhaFourPercentModal = false" />
         <OracleFormGhaFourPercent2pModal v-if="viewOracleFormGhaFourPercent2pModal" :item="viewData" @hideModal="viewOracleFormGhaFourPercent2pModal = false" />

         <OracleFormKaaOnePercentModal v-if="viewOracleFormKaaOnePercentModal" :item="viewData" @hideModal="viewOracleFormKaaOnePercentModal = false" />
         <OracleFormKaaOnePercent2pModal v-if="viewOracleFormKaaOnePercent2pModal" :item="viewData" @hideModal="viewOracleFormKaaOnePercent2pModal = false" />
         <OracleFormKhaOnePercentModal v-if="viewOracleFormKhaOnePercentModal" :item="viewData" @hideModal="viewOracleFormKhaOnePercentModal = false" />
         <OracleFormKhaOnePercent2pModal v-if="viewOracleFormKhaOnePercent2pModal" :item="viewData" @hideModal="viewOracleFormKhaOnePercent2pModal = false" />

    </div><!-- /.page-content -->
</template>

<script>
import OracleFormKaaFourPercentModal from './OracleFormKaaFourPercentModal.vue';
import OracleFormKaaFourPercent2pModal from './OracleFormKaaFourPercent2pModal.vue';
import OracleFormGhaFourPercentModal from './OracleFormGhaFourPercentModal.vue';
import OracleFormGhaFourPercent2pModal from './OracleFormGhaFourPercent2pModal.vue';

import OracleFormKaaOnePercentModal from './OracleFormKaaOnePercentModal.vue';
import OracleFormKaaOnePercent2pModal from './OracleFormKaaOnePercent2pModal.vue';
import OracleFormKhaOnePercentModal from './OracleFormKhaOnePercentModal.vue';
import OracleFormKhaOnePercent2pModal from './OracleFormKhaOnePercent2pModal.vue';

export default {
name: "OracleCashIncentive",
components:{
    OracleFormKaaFourPercentModal,
    OracleFormKaaFourPercent2pModal,
    OracleFormGhaFourPercentModal,
    OracleFormGhaFourPercent2pModal,

    OracleFormKaaOnePercentModal,
    OracleFormKaaOnePercent2pModal,
    OracleFormKhaOnePercentModal,
    OracleFormKhaOnePercent2pModal,

},
data() {
    return {
        url: window.location.origin,
        loading: true,
        viewModal: false,
        othersReportModal: false,
        lineForwardingReportModal: false,
        viewOracleFormKaaFourPercentModal:false,//4%
        viewOracleFormKaaFourPercent2pModal:false,//4%
        viewOracleFormGhaFourPercentModal:false,//4%
        viewOracleFormGhaFourPercent2pModal:false,//4%
        viewOracleFormKaaOnePercentModal:false,//1%
        viewOracleFormKaaOnePercent2pModal:false,//1%
        viewOracleFormKhaOnePercentModal:false,//1%
        viewOracleFormKhaOnePercent2pModal:false,//1%
        totalDesserts: 0,
        options: {},
        filterFileInput: '',
        filterUnitInput: '',
        filterBankInput: '',
        search:"",
        location:'',
        headers: [
            { ntext: 'SL',align: 'center',sortable: false,value: 'index',width: '3%',divider: true,class: 'custom-header' },
            { text: 'Code', value: 'code', align: 'center', filterable: false ,divider: true},
            { text: 'File No', value: 'file_no', align: 'center', filterable: true ,divider: true},
            { text: 'Unit',  value: 'unit_name', align: 'center',filterable: true ,divider: true, },
            { text: 'Buyer',  value: 'b_shortname', align: 'center',filterable: true ,divider: true, },
            { text: 'Bank Sub Dt', value: 'bs_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Bank Cert Rcv Dt', value: 'bcr_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Bgmea Cert Rcv Dt', value: 'bgcr_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Rcv Amt BDT', value: 'rcv_amount_bdt', align: 'center', filterable: true ,divider: true, },
            { text: 'Bank Sub Dt', value: 'bs_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Rim Value', value: 'total_rim_value', align: 'right', divider: true, sortable: false},
            { text: 'Incentive Value', value: 'total_incentive_value', align: 'right', divider: true, sortable: false},
            { text: 'Incentive Per', value: 'incentive_type', align: 'center', divider: true},
            { text: 'Actions', value: 'actions',align: 'center', sortable: false ,divider: true},
        ],
        tableData:[],
        viewData:{
            total_rim_value:0,
            total_fread_value:0,
            total_insurance_value:0,
            total_net_fob_value:0,
            total_incentive_value:0,
        },
        loader:false
    };
},

mounted() {
    this.location =  window.location.origin;
    // console.log('hi');
        // console.log(this.approvedlist);

},
// created() {
//     // this.tableData = this.dbdata;
//     this.getDataLoad()
// },
watch: {
    options: {
        handler () {
          this.getDataLoad()
        },
        deep: true,
    },
},
computed: {
    filteredData() {
        let conditions = [];

        if (this.filterUnitInput) {
            conditions.push(this.filterUnit);
        }
        if (this.filterBankInput) {
            conditions.push(this.filterBank);
        }
        if (this.filterFileInput) {
            conditions.push(this.filterFile);
        }

        if (conditions.length > 0) {
            return this.tableData.filter((data) => {
                return conditions.every((condition) => {
                    return condition(data);
                })
            })
        }

        return this.tableData;
    },

},
methods: {
    getDataLoad(){
        this.loading = true;
        let self = this;
        const { sortBy, sortDesc, page, itemsPerPage } = this.options;
        axios.get(this.url+'/commercial/cash-incentive/percentage-list-data',{
            params: {
                sortBy: sortBy[0],
                sortDesc: sortDesc[0],
                page: page,
                itemsPerPage: itemsPerPage,
            }
        })
        .then(response => {
            // console.log(response.data);
            self.tableData = response.data.data;
            self.totalDesserts = response.data.total;
            self.loading = false
        })
        .catch(error => {
            $('.app-loader').hide();
            $.notify("Something wrong, please try again!", 'error');
            console.log(error)
        })
    },


    filterUnit(item) {
        return item.unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
    },
    filterBank(item) {
        return item.bank_name.toLowerCase().includes(this.filterBankInput.toLowerCase());
    },
    filterFile(item) {
        return item.file_no.toLowerCase().includes(this.filterFileInput.toLowerCase());
    },


    view(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/show/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    let total_rim_value = 0;
                    let total_fread_value = 0;
                    let total_insurance_value = 0;
                    let total_net_fob_value = 0;
                    let total_incentive_value = 0;
                    Object.values(this.viewData.invoices).forEach((item) => {
                        total_rim_value += item.rim_value > 0 ? parseFloat(item.rim_value) : 0;
                        let actual_fread_amo = item.actual_fread_amo ? parseFloat(item.actual_fread_amo) : 0;
                        let insurance_charge = item.insurance_charge ? parseFloat(item.insurance_charge) : 0;
                        item.net_fob_value = ( item.rim_value > 0 ? parseFloat(item.rim_value) : 0) - parseFloat(actual_fread_amo + insurance_charge);
                        item.incentive_value = parseFloat(item.net_fob_value * (parseInt(this.viewData.incentive_type)/100)).toFixed(2);
                        total_fread_value += parseFloat(actual_fread_amo);
                        total_insurance_value += parseFloat(insurance_charge);
                        total_net_fob_value += parseFloat(item.net_fob_value);
                        total_incentive_value += parseFloat(item.incentive_value);
                    });
                    this.viewData.total_rim_value = parseFloat(total_rim_value).toFixed(2);
                    this.viewData.total_fread_value = parseFloat(total_fread_value).toFixed(2);
                    this.viewData.total_insurance_value = parseFloat(total_insurance_value).toFixed(2);
                    this.viewData.total_net_fob_value = parseFloat(total_net_fob_value).toFixed(2);
                    this.viewData.total_incentive_value = parseFloat(total_incentive_value).toFixed(2);
                    this.viewModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewOthersReport(item,type){ //1=BTB,2=PRC
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/others-report?id=${item.id}&&type=${type}&&excel=`)
                .then((response) => {
                    this.viewData = response.data;
                    let report_type ='';
                    if(type == 1)
                    {
                        report_type = 'BTB';
                    }else if(type == 2)
                    {
                        report_type = 'PRC';
                    }else if(type == 3)
                    {
                        report_type = 'BGMEA LETTER';
                    }else if(type == 4)
                    {
                        report_type = 'BANK FORWARDING';
                    }
                    this.viewData.type = report_type;
                    this.othersReportModal = true;

                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaFourPrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKaaFourPercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaFourPrcnt2p(item)
    {
         this.viewOracleFormKaaFourPercent2pModal = true;
         this.viewData = item;
    },
    viewFormGhaFourPrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormGhaFourPercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormGhaFourPrcnt2p(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormGhaFourPercent2pModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaOnePrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKaaOnePercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaOnePrcnt2p(item)
    {
        this.viewOracleFormKaaOnePercent2pModal = true;
        this.viewData = item;
    },
    viewFormKhaOnePrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKhaOnePercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKhaOnePrcnt2p(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKhaOnePercent2pModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    lineForwardingReport(item)
    {
        this.viewData = {};
        try {
            axios
                .get(`/commercial/cash-incentive/line-forwarding-report?id=${item.id}&&excel=`)
                .then((response) => {
                    this.viewData = response.data;
                    this.lineForwardingReportModal = true;

                });
        } catch (e) {
            console.log(e);
        }
    },
    printReport(){
        var base_url = window.location.origin;
        const reports = ['BGMEA LETTER','BANK FORWARDING'];
        if(reports.includes(this.viewData.type))
        {
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/incentive-report.css",
                    base_url + "/assets/css/print/commercial/footer.css",
                ],
            });
        }else{
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/cash-incentive.css",
                ],
            });
        }

        print.render(document.getElementById("printArea"));
    },
    printLineForwardingReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/import-monitoring.css",
                ],
            });

            print.render(document.getElementById("printLineForwardingArea"));
        },
}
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
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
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
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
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

</style>
