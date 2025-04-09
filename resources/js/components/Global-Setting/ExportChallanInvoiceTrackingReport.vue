<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2 col-sm-4">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 col-sm-4">
                            <div class="form-group has-float-label">
                                <label>Delivery Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="from_date" type="date"
                                            v-model="fields.from_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 130px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="to_date" type="date"
                                            v-model="fields.to_date"
                                            style="height: 28px !important;margin-top: 5px;width: 130px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div  class="text-right col-md-2 col-sm-4">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-outline-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-outline-danger" @click="refreshTable()"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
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
                            <div v-else class="row">
                                <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                    <div class="row">
                                        <div class="col-md-7 pt-0">
                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                <li v-for="(item, k) in tabs" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                    <a @click="activeTab = item" data-toggle="tab" class="amend-active-tav nav-link font-weight-bold" role="tab" aria-controls="home" aria-selected="true"
                                                        :href="'#tab_' + item" :class="item === activeTab ? 'active' : ''">
                                                        <!-- <i class="fa" :class="item === 'import' ? 'fa-arrow-circle-down text-success' : 'fa-arrow-circle-up text-danger'" aria-hidden="true"></i> -->
                                                        {{ item === 'challan' ? 'Export Challan List' : (item === 'invoice' ? 'Export Invoice List' : 'Discripancy List') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-5" style="display: flex;justify-content: space-around;">
                                            <!-- <span class="text-primary"><b>Total Challan:{{  challanTotalQty }} (Pcs)</b></span>
                                            <span class="text-success"><b>Total Invoice:{{  invoiceTotalQty }} (Pcs)</b></span>
                                            <span class="text-danger"><b>Total Discripancy:{{  Math.abs(parseFloat(challanTotalQty) - parseFloat(invoiceTotalQty)) }} (Pcs)</b></span> -->
                                        </div>
                                        <div class="col-md-12 pt-0">
                                            <div class="tabbable">
                                                <div class="tab-content no-border">
                                                    <div v-for="(item, k) in tabs" :key="k" :id="'tab_' + item" class="tab-pane" :class="item === activeTab ? ' in active' : ''">
                                                        <div class="panel-body p-0"  :id="`report-section_${item}`">
                                                            <div style="width: 100%;text-align: center;position: relative;">
                                                                <h4 class="unit_name" style="margin: 0;font-weight: bold;">{{ report_data.unit_id == -1 ? 'All Unit' : (report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_short_name : null) }}</h4>
                                                                <h5 class="report_name" style="text-transform: capitalize;margin: 0;font-weight: bold;">{{ activeTab }} List</h5>
                                                                <h6 class="date_range" style="text-transform: capitalize;margin: 0;font-weight: bold;">Date: {{  dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date) }}</h6>
                                                                <button type="button" :id="item+'_print_btn'" class="btn btn-sm btn-outline-warning mr-2 hidden-print" style="position: absolute;top: 0;right: 45px;" @click="printReport()" title="Print"><i class="fa fa-print"></i></button>
                                                                <button type="button" :id="item+'_excel_btn'" class="btn btn-sm btn-outline-success hidden-print" style="position: absolute;top: 0;right: 10px;" @click="excelDownload()" title="Excel Download"><i class="fa fa-file-excel-o"></i></button>
                                                            </div>
                                                            <div class="report-section-fixed pb-0">


                                                                <table class="table table-bordered table-sm custom-table" border="1"  style="width: 100%;">
                                                                    <thead>
                                                                        <tr class="sticky-head bg-primary">
                                                                            <th>SL</th>
                                                                            <th>Contract Unit</th>
                                                                            <th>Production Unit</th>
                                                                            <th>Buyer</th>
                                                                            <th>Style</th>
                                                                            <th>Order Code</th>
                                                                            <th>PO No</th>
                                                                            <th>Country</th>
                                                                            <th>Color</th>
                                                                            <th>Po Ex-Fty</th>
                                                                            <th>Po Qty</th>
                                                                            <template v-if="item === 'challan' || item === 'discripancy'">
                                                                                <th>Challan No</th>
                                                                                <th>Challan Date</th>
                                                                                <th>Challan Qty</th>
                                                                                <th v-if="item === 'discripancy'">Challan <br>Invoice No.</th>
                                                                                <th>Invoice No.</th>
                                                                                <th v-if="item === 'discripancy'">Invoice Ex-Fty</th>
                                                                                <th v-if="item === 'discripancy'">Invoice Qty</th>
                                                                                <th v-if="item === 'discripancy'">Remaining Qty</th>
                                                                                <th>HUB</th>
                                                                            </template>
                                                                            <template v-else>
                                                                                <th>Invoice No.</th>
                                                                                <th>Invoice Ex-Fty</th>
                                                                                <th>Invoice Qty</th>
                                                                                <th>HUB Invoice No</th>
                                                                                <th>Challan No</th>
                                                                                <th>Challan Date</th>
                                                                                <th>Challan Qty</th>
                                                                            </template>

                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <template v-if="['invoice','challan'].includes(item)">
                                                                            <tr v-if="item === 'challan'" class="sticky-head2 hidden-print">
                                                                                <td></td>
                                                                                <td>
                                                                                    <v-select v-model="challan_search.order_unit_id"
                                                                                        :options="Object.values(unitList)" label="hr_unit_short_name" :reduce="(u) => u.hr_unit_id" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="challan_search.prod_unit_id"
                                                                                        :options="Object.values(unitList)" label="hr_unit_short_name" :reduce="(u) => u.hr_unit_id" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="challan_search.mr_buyer_b_id"
                                                                                        :options="Object.values(buyerList)" label="name" :reduce="(u) => u.id" style="width: 150px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.stl_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.order_code">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.po_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.cnt_name">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.clr_name">
                                                                                </td>
                                                                                <td colspan="2"></td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.challan_no">
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <div class="btn-group column-hide-show" role="group">
                                                                                        <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                            <i class="fa fa-calendar"></i>
                                                                                        </a>
                                                                                        <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                                            <div class="dropdown-item p-0">
                                                                                                <div class="row">
                                                                                                    <div class="col-md-6 pl-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="challan_search.challan_start">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-6 pl-1 pr-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="challan_search.challan_end">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-12 p-0 text-right">
                                                                                                        <button class="btn btn-sm btn-danger" type="button" @click="challan_search.challan_start=null;challan_search.challan_end=null;">Clear</button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="challan_search.invoice">
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="challan_search.is_hub"
                                                                                        :options="Object.values(hub)" label="key" :reduce="(acc) => acc.value" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                </v-select>
                                                                                </td>
                                                                            </tr>
                                                                            <tr v-if="item === 'invoice'" class="sticky-head2 hidden-print">
                                                                                <td></td>
                                                                                <td>
                                                                                    <v-select v-model="invoice_search.order_unit_id"
                                                                                        :options="Object.values(unitList)" label="hr_unit_short_name" :reduce="(u) => u.hr_unit_id" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="invoice_search.prod_unit_id"
                                                                                        :options="Object.values(unitList)" label="hr_unit_short_name" :reduce="(u) => u.hr_unit_id" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="invoice_search.mr_buyer_b_id"
                                                                                        :options="Object.values(buyerList)" label="name" :reduce="(u) => u.id" style="width: 150px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.stl_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.order_code">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.po_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.cnt_name">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.clr_name">
                                                                                </td>
                                                                                <td colspan="2"></td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.invoice_no">
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <div class="btn-group column-hide-show" role="group">
                                                                                        <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                            <i class="fa fa-calendar"></i>
                                                                                        </a>
                                                                                        <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                                            <div class="dropdown-item p-0">
                                                                                                <div class="row">
                                                                                                    <div class="col-md-6 pl-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="invoice_search.ex_factory_start">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-6 pl-1 pr-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="invoice_search.ex_factory_end">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-12 p-0 text-right">
                                                                                                        <button class="btn btn-sm btn-danger" type="button" @click="invoice_search.ex_factory_start=null;invoice_search.ex_factory_end=null;">Clear</button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.hub_invoice_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="invoice_search.challan_no">
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <div class="btn-group column-hide-show" role="group">
                                                                                        <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                            <i class="fa fa-calendar"></i>
                                                                                        </a>
                                                                                        <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                                            <div class="dropdown-item p-0">
                                                                                                <div class="row">
                                                                                                    <div class="col-md-6 pl-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="invoice_search.challan_start">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-6 pl-1 pr-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="invoice_search.challan_end">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-12 p-0 text-right">
                                                                                                        <button class="btn btn-sm btn-danger" type="button" @click="invoice_search.challan_start=null;invoice_search.challan_end=null;">Clear</button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td></td>
                                                                                <!-- <td colspan="2"></td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <v-select v-model="invoice_search.invoice_hub"
                                                                                        :options="Object.values(hub)" label="key" :reduce="(acc) => acc.value" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td> -->

                                                                            </tr>
                                                                            <template v-for="(chunk,i) in (item === 'challan' ? challanRecords : invoiceRecords)">
                                                                                <tr v-for="(po,j) in chunk" :key="i+'_'+j">
                                                                                    <td style="text-align: center;">{{ parseInt((i*200))+parseInt(j+1) }}</td>
                                                                                    <td style="text-align: center;">{{  po.order_unit_id ? units.find(u => parseInt(u.hr_unit_id) === parseInt(po.order_unit_id))?.hr_unit_short_name : null }}</td>
                                                                                    <td style="text-align: center;">{{  po.prod_unit_id ? units.find(u => parseInt(u.hr_unit_id) === parseInt(po.prod_unit_id))?.hr_unit_short_name : null }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ buyers[po.mr_buyer_b_id] }}</td>
                                                                                    <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ po.order_code }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ po.cnt_name }}</td>
                                                                                    <td style="text-align: left;white-space: nowrap;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="po.clr_name">{{ po.clr_name }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ dateFormat(po.po_ex_fty) }}</td>
                                                                                    <td style="text-align: center;">{{ po.po_qty }}</td>
                                                                                    <template v-if="item === 'challan'">
                                                                                        <td style="text-align: center;white-space: nowrap;">{{  po.challan_no }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{  dateFormat(po.challan_date) }}</td>
                                                                                        <td style="text-align: center;">{{  po.shipped_qty }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{   po.invoice }}</td>
                                                                                        <!-- <td style="text-align: center;white-space: nowrap;">{{  dateFormat(po.ex_factory_date) }}</td>
                                                                                        <td style="text-align: center;">{{  po.inv_qty }}</td> -->
                                                                                        <td style="text-align: center;">
                                                                                            <span class="badge badge-success" v-if="parseInt(po.is_hub) === 1">Yes</span>
                                                                                            <span class="badge badge-danger" v-else>No</span>
                                                                                        </td>

                                                                                    </template>
                                                                                    <template v-else>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{ po.invoice_no }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(po.ex_factory_date) }}</td>
                                                                                        <td style="text-align: center;">{{  po.inv_qty }}</td>

                                                                                        <td style="text-align: center;white-space: nowrap;">{{ po.hub_invoice_no }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{ po.challan_no }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(po.challan_date) }}</td>
                                                                                        <td style="text-align: center;">{{  po.shipped_qty }}</td>
                                                                                        <!-- <td style="text-align: center;">
                                                                                            <span class="badge badge-success" v-if="parseInt(po.invoice_hub) === 1">Yes</span>
                                                                                            <span class="badge badge-danger" v-else>No</span>
                                                                                        </td> -->

                                                                                    </template>
                                                                                </tr>
                                                                            </template>

                                                                            <tr class="sticky-footer bg-primary">
                                                                                <td colspan="13" class="text-right"><strong>Total</strong></td>
                                                                                <template v-if="item === 'challan'">
                                                                                    <td style="text-align: center;"><strong>{{ challanTotalQty }}</strong></td>
                                                                                    <td colspan="2"></td>
                                                                                    <!-- <td style="text-align: center;"><strong>{{ challanInvTotalQty }}</strong></td> -->
                                                                                </template>
                                                                                <template v-else-if="item === 'invoice'">
                                                                                    <td style="text-align: center;"><strong>{{ invoiceTotalQty }}</strong></td>
                                                                                    <td colspan="4"></td>
                                                                                    <!-- <td style="text-align: center;"><strong>{{ invoiceChallnTotalQty }}</strong></td> -->
                                                                                </template>

                                                                                <!-- <td></td>
                                                                                <td v-if="item === 'invoice'"></td> -->
                                                                            </tr>
                                                                        </template>
                                                                        <template v-else>
                                                                            <tr class="sticky-head2 hidden-print">
                                                                                <td></td>
                                                                                <td>
                                                                                    <v-select v-model="discripancy_search.order_unit_id"
                                                                                        :options="Object.values(unitList)" label="hr_unit_short_name" :reduce="(u) => u.hr_unit_id" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="discripancy_search.prod_unit_id"
                                                                                        :options="Object.values(unitList)" label="hr_unit_short_name" :reduce="(u) => u.hr_unit_id" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <v-select v-model="discripancy_search.mr_buyer_b_id"
                                                                                        :options="Object.values(buyerList)" label="name" :reduce="(u) => u.id" style="width: 150px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.stl_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.order_code">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.po_no">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.cnt_name">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.clr_name">
                                                                                </td>
                                                                                <td colspan="2"></td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.challan_no">
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <div class="btn-group column-hide-show" role="group">
                                                                                        <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                            <i class="fa fa-calendar"></i>
                                                                                        </a>
                                                                                        <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                                            <div class="dropdown-item p-0">
                                                                                                <div class="row">
                                                                                                    <div class="col-md-6 pl-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="discripancy_search.challan_start">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-6 pl-1 pr-0">
                                                                                                        <div class="form-group has-float-label">
                                                                                                            <input type="date" :max="fields.to_date" class="form-control" v-model="discripancy_search.challan_end">
                                                                                                            <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-12 p-0 text-right">
                                                                                                        <button class="btn btn-sm btn-danger" type="button" @click="discripancy_search.challan_start=null;discripancy_search.challan_end=null;">Clear</button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.invoice">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" class="form-control" v-model="discripancy_search.invoice_no">
                                                                                </td>
                                                                                <td colspan="3"></td>
                                                                                <td>
                                                                                    <v-select v-model="discripancy_search.is_hub"
                                                                                        :options="Object.values(hub)" label="key" :reduce="(acc) => acc.value" style="width: 100px;"
                                                                                        placeholder="Select Please...">
                                                                                </v-select>
                                                                                </td>
                                                                            </tr>
                                                                            <template v-for="(chunk,i) in discripancyRecords">
                                                                                <tr v-for="(po,j) in chunk" :key="i+'_'+j">
                                                                                    <td style="text-align: center;">{{ parseInt((i*200))+parseInt(j+1) }}</td>
                                                                                    <td style="text-align: center;">{{  po.order_unit_id ? units.find(u => parseInt(u.hr_unit_id) === parseInt(po.order_unit_id))?.hr_unit_short_name : null }}</td>
                                                                                    <td style="text-align: center;">{{  po.prod_unit_id ? units.find(u => parseInt(u.hr_unit_id) === parseInt(po.prod_unit_id))?.hr_unit_short_name : null }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ buyers[po.mr_buyer_b_id] }}</td>
                                                                                    <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ po.order_code }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ po.cnt_name }}</td>
                                                                                    <td style="text-align: left;white-space: nowrap;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="po.clr_name">{{ po.clr_name }}</td>
                                                                                    <td style="text-align: center;white-space: nowrap;">{{ dateFormat(po.po_ex_fty) }}</td>
                                                                                    <td style="text-align: center;">{{ po.po_qty }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{  po.challan_no }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{  dateFormat(po.challan_date) }}</td>
                                                                                        <td style="text-align: center;">{{  po.shipped_qty }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{   po.invoice }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{   po.invoice_no }}</td>
                                                                                        <td style="text-align: center;white-space: nowrap;">{{  dateFormat(po.ex_factory_date) }}</td>
                                                                                        <td style="text-align: center;">{{  po.export_qty }}</td>
                                                                                        <td style="text-align: center;">{{  po.remaining_qty }}</td>
                                                                                        <td style="text-align: center;">
                                                                                            <span class="badge badge-success" v-if="parseInt(po.is_hub) === 1">Yes</span>
                                                                                            <span class="badge badge-danger" v-else>No</span>
                                                                                        </td>

                                                                                </tr>
                                                                            </template>

                                                                            <tr class="sticky-footer bg-primary">
                                                                                <td colspan="13" class="text-right"><strong>Total</strong></td>
                                                                                <td style="text-align: center;"><strong>{{ discripancyChallanTotalQty }}</strong></td>
                                                                                <td colspan="3"></td>
                                                                                <td style="text-align: center;"><strong>{{ discripancyExportTotalQty }}</strong></td>
                                                                                <td style="text-align: center;"><strong>{{ remainingTotalQty }}</strong></td>
                                                                                <td></td>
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
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { template } from 'lodash';
import moment from 'moment';
export default {
    name: 'ExportChallanInvoiceTrackingReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_id:null,
                from_date:null,
                to_date:null,
            },
            activeTab: 'challan',
            tabs: ['challan', 'invoice','discripancy'],
            hub:[{key:'Yes',value:1},{key:'No',value:2}],
            challan_search:{
                order_unit_id:'',
                prod_unit_id:'',
                mr_buyer_b_id:'',
                po_no:'',
                stl_no:'',
                order_code:'',
                cnt_name:'',
                clr_name:'',
                challan_no:'',
                invoice:'',
                is_hub:'',
                challan_start:'',
                challan_end:''
            },
            discripancy_search:{
                order_unit_id:'',
                prod_unit_id:'',
                mr_buyer_b_id:'',
                po_no:'',
                stl_no:'',
                order_code:'',
                cnt_name:'',
                clr_name:'',
                challan_no:'',
                invoice:'',
                invoice_no:'',
                is_hub:'',
                challan_start:'',
                challan_end:''
            },
            invoice_search:{
                order_unit_id:'',
                prod_unit_id:'',
                mr_buyer_b_id:'',
                po_no:'',
                stl_no:'',
                order_code:'',
                cnt_name:'',
                clr_name:'',
                challan_no:'',
                invoice_no:'',
                hub_invoice_no:'',
                ex_factory_start:'',
                ex_factory_end:'',
                challan_start:'',
                challan_end:''
            }
        };
    },
    props: ['units','default_unit','buyers'],
    mounted() {
        this.defaultValueSet();
        this.getData();
    },
    computed: {
        unitList()
        {
            return this.units.filter(u => parseInt(u.hr_unit_id) !== -1);
        },
        buyerList()
        {
            return Object.entries(this.buyers).map(([id, name]) => ({ id, name }));
        },
        challanRecords() {
            // let challan_po_list = Object.values(this.report_data.challan_po_list).filter(item => {
            //     return Object.entries(this.challan_search).every(([key, conditionValue]) => {
            //         if (typeof conditionValue !== "string") {
            //             conditionValue = conditionValue ? conditionValue.toString() : ""; // Convert to string safely
            //         }
            //         if (!conditionValue.trim()) return true; // Skip empty conditions
            //         return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
            //     });
            // });
            let list = JSON.parse(JSON.stringify(Object.values(this.report_data.challan_po_list)));
            list = list.filter(item => {
                return Object.entries(this.challan_search).every(([key, conditionValue]) => {
                    if ([ 'challan_date', 'challan_start', 'challan_end'].includes(key)) return true;

                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            if (this.challan_search.challan_start || this.challan_search.challan_end) {
                const start = this.challan_search.challan_start ? new Date(this.challan_search.challan_start) : null;
                const end = this.challan_search.challan_end ? new Date(this.challan_search.challan_end) : null;

                list = list.filter(item => {
                    const dates = (item.challan_date || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return _.chunk(list, 200);
        },
        invoiceRecords() {
            // let export_invoice_po_list = Object.values(this.report_data.export_invoice_po_list).filter(item => {
            //     return Object.entries(this.invoice_search).every(([key, conditionValue]) => {
            //         if (typeof conditionValue !== "string") {
            //             conditionValue = conditionValue ? conditionValue.toString() : ""; // Convert to string safely
            //         }
            //         if (!conditionValue.trim()) return true; // Skip empty conditions
            //         return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
            //     });
            // });
            let list = JSON.parse(JSON.stringify(Object.values(this.report_data.export_invoice_po_list)));
            list = list.filter(item => {
                return Object.entries(this.invoice_search).every(([key, conditionValue]) => {
                    if (['ex_factory_date', 'challan_date', 'ex_factory_start', 'ex_factory_end', 'challan_start', 'challan_end'].includes(key)) return true;

                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            if (this.invoice_search.ex_factory_start || this.invoice_search.ex_factory_end) {
                const start = this.invoice_search.ex_factory_start ? new Date(this.invoice_search.ex_factory_start) : null;
                const end = this.invoice_search.ex_factory_end ? new Date(this.invoice_search.ex_factory_end) : null;

                list = list.filter(item => {
                    const exDate = new Date(item.ex_factory_date);
                    return (!start || exDate >= start) && (!end || exDate <= end);
                });
            }
            if (this.invoice_search.challan_start || this.invoice_search.challan_end) {
                const start = this.invoice_search.challan_start ? new Date(this.invoice_search.challan_start) : null;
                const end = this.invoice_search.challan_end ? new Date(this.invoice_search.challan_end) : null;

                list = list.filter(item => {
                    const dates = (item.challan_date || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return _.chunk(list, 200);

        },
        discripancyRecords() {
            // let remainig_for_shipment = Object.values(this.report_data.remainig_for_shipment).filter(item => {
            //     return Object.entries(this.discripancy_search).every(([key, conditionValue]) => {
            //         if (typeof conditionValue !== "string") {
            //             conditionValue = conditionValue ? conditionValue.toString() : ""; // Convert to string safely
            //         }
            //         if (!conditionValue.trim()) return true; // Skip empty conditions
            //         return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
            //     });
            // });
            // return _.chunk(remainig_for_shipment, 200);

            let list = JSON.parse(JSON.stringify(Object.values(this.report_data.remainig_for_shipment)));
            list = list.filter(item => {
                return Object.entries(this.discripancy_search).every(([key, conditionValue]) => {
                    if ([ 'challan_date', 'challan_start', 'challan_end'].includes(key)) return true;

                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            if (this.discripancy_search.challan_start || this.discripancy_search.challan_end) {
                const start = this.discripancy_search.challan_start ? new Date(this.discripancy_search.challan_start) : null;
                const end = this.discripancy_search.challan_end ? new Date(this.discripancy_search.challan_end) : null;

                list = list.filter(item => {
                    const dates = (item.challan_date || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return _.chunk(list, 200);

        },
        challanTotalQty()
        {
            return this.challanRecords.flatMap(item => item).length > 0 ? this.challanRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.shipped_qty||0), 0) : 0;
        },
        // challanInvTotalQty()
        // {
        //     return this.challanRecords.flatMap(item => item).length > 0 ? this.challanRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.inv_qty||0), 0) : 0;
        // },
        invoiceTotalQty()
        {
            return this.invoiceRecords.flatMap(item => item).length > 0 ? this.invoiceRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.inv_qty||0), 0) : 0;
        },
        discripancyChallanTotalQty()
        {
            return this.discripancyRecords.flatMap(item => item).length > 0 ? this.discripancyRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.shipped_qty||0), 0) : 0;
        },
        discripancyExportTotalQty()
        {
            return this.discripancyRecords.flatMap(item => item).length > 0 ? this.discripancyRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.export_qty||0), 0) : 0;
        },
        remainingTotalQty()
        {
            return this.discripancyRecords.flatMap(item => item).length > 0 ? this.discripancyRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.remaining_qty||0), 0) : 0;
        },
        // invoiceChallnTotalQty()
        // {
        //     return this.invoiceRecords.flatMap(item => item).length > 0 ? this.invoiceRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.shipped_qty||0), 0) : 0;
        // },

    },
    methods: {
        stringUnderscoreReplace(value)
        {
            return value.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());
        },
        defaultValueSet()
        {
            this.fields.unit_id = this.default_unit;
            this.fields.from_date = moment().subtract(1, 'months').startOf('month').format('YYYY-MM-DD');
            this.fields.to_date = moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD');
        },
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                from_date:null,
                to_date:null,
            };
            this.defaultValueSet();
            this.report_data = {};
            this.challan_search = {
                    order_unit_id:'',
                    prod_unit_id:'',
                    mr_buyer_b_id:'',
                    po_no:'',
                    stl_no:'',
                    order_code:'',
                    cnt_name:'',
                    clr_name:'',
                    challan_no:'',
                    invoice:'',
                    is_hub:'',
                    challan_start:'',
                challan_end:''
                };
                this.invoice_search = {
                    order_unit_id:'',
                    prod_unit_id:'',
                    mr_buyer_b_id:'',
                    po_no:'',
                    stl_no:'',
                    order_code:'',
                    cnt_name:'',
                    clr_name:'',
                    challan_no:'',
                    invoice_no:'',
                    hub_invoice_no:'',
                    ex_factory_start:'',
                ex_factory_end:'',
                challan_start:'',
                challan_end:''
                };
                this.discripancy_search={
                    order_unit_id:'',
                    prod_unit_id:'',
                    mr_buyer_b_id:'',
                    po_no:'',
                    stl_no:'',
                    order_code:'',
                    cnt_name:'',
                    clr_name:'',
                    challan_no:'',
                    invoice:'',
                    invoice_no:'',
                    is_hub:'',
                    challan_start:'',
                challan_end:''
                };
        },
        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },
        async getData() {

            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }
            if(!this.fields.from_date)
            {
                flag = true;
                $.notify('From date is required!','error');
            }
            if(!this.fields.to_date)
            {
                flag = true;
                $.notify('To date is required!','error');
            }

            if(!flag)
            {
                this.challan_search = {
                    order_unit_id:'',
                    prod_unit_id:'',
                    mr_buyer_b_id:'',
                    po_no:'',
                    stl_no:'',
                    order_code:'',
                    cnt_name:'',
                    clr_name:'',
                    challan_no:'',
                    invoice:'',
                    is_hub:'',
                    challan_start:'',
                challan_end:''
                };
                this.invoice_search = {
                    order_unit_id:'',
                    prod_unit_id:'',
                    mr_buyer_b_id:'',
                    po_no:'',
                    stl_no:'',
                    order_code:'',
                    cnt_name:'',
                    clr_name:'',
                    challan_no:'',
                    invoice_no:'',
                    hub_invoice_no:'',
                    ex_factory_start:'',
                ex_factory_end:'',
                challan_start:'',
                challan_end:''
                };
                this.discripancy_search={
                    order_unit_id:'',
                    prod_unit_id:'',
                    mr_buyer_b_id:'',
                    po_no:'',
                    stl_no:'',
                    order_code:'',
                    cnt_name:'',
                    clr_name:'',
                    challan_no:'',
                    invoice:'',
                    invoice_no:'',
                    is_hub:'',
                    challan_start:'',
                challan_end:''
                };
                this.loader = true;
                this.report_data = {};
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
                await axios
                    .get('/export-challan-invoice-tracking-report-data', {params:this.fields})
                    .then((res) => {
                        this.loader = false;
                        this.report_data = res.data;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        dateFormat(date)
        {
            return date ? date.split(",")
            .map(date => moment(date.trim(), "YYYY-MM-DD").format("DD-MMM-YYYY"))
            .join(", ") : null;
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            this.$nextTick(() => {
                let reportSection = document.querySelector(`#report-section_${this.activeTab}`);

                if (!reportSection) {
                    console.error("Report section not found for:", this.activeTab);
                    return;
                }

                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/print/commercial/dynamic-report.css"],
                });

                print.render(reportSection);
            });
        },
        excelDownload() {
            this.$nextTick(() => {
                let reportSection = document.querySelector(`#report-section_${this.activeTab}`);

                if (!reportSection) {
                    console.error("Report section not found for:", this.activeTab);
                    return;
                }

                // Clone the report section to avoid modifying the original
                let clonedReport = reportSection.cloneNode(true);

                // Remove all rows with class 'sticky-head2'
                clonedReport.querySelectorAll(".sticky-head2").forEach(row => row.remove());

                // Convert the cleaned-up HTML to a Blob
                var myBlob = new Blob([clonedReport.innerHTML], { type: "application/vnd.ms-excel" });
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download =
                    (this.report_data.unit_id
                        ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-')
                        : '') + '-' + this.activeTab + "-report.xls";
                a.click();
                setTimeout(() => window.URL.revokeObjectURL(url), 0);
            });
        },


        // excelDownload() {
        //     this.$nextTick(() => {
        //         let reportSection = document.querySelector(`#report-section_${this.activeTab}`);

        //         if (!reportSection) {
        //             console.error("Report section not found for:", this.activeTab);
        //             return;
        //         }

        //         var myBlob = new Blob([reportSection.innerHTML], { type: "application/vnd.ms-excel" });
        //         var url = window.URL.createObjectURL(myBlob);
        //         var a = document.createElement("a");
        //         document.body.appendChild(a);
        //         a.href = url;
        //         a.download =
        //             (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '') +
        //             '-' + this.activeTab + "-weight-report.xls";
        //         a.click();
        //         setTimeout(() => window.URL.revokeObjectURL(url), 0);
        //     });
        // },
        addNewLine(invoices)
        {
            // Split the invoices string by ', '
            let parts = invoices.split(', ');

            // Define the threshold for new line insertion
            // let threshold = containsMBLorHBL ? 2 : 3;
            let threshold = 2;

            // Join the parts array, adding a newline after every threshold element
            let result = parts.reduce((acc, cur, index) => {
            // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ', ';
            }

            return acc;
            }, '');

            return result;
        }
    },

};
</script>

<style scoped>
.show-print{
    display: none;
}
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:48px;
    color: #000;
    background: #fff;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}

th, td{
    vertical-align: middle !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 285px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
</style>
