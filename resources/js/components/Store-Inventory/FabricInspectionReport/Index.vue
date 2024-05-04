<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="query.challan_no"
                                    id="challan_no"
                                    :filterable="false"
                                    @search="onSearchInvoice"
                                    :options="challans"
                                    label="label"
                                    :reduce="(challan) => challan.value"
                                    placeholder="Choose Challan No. ..."
                                ></v-select>
                                <label for="challan_no">Challan No.</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input type="date" v-model="query.from_date" @change="setFromDate" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input type="date" v-model="query.to_date" @change="setToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                                <label for="to_date">To Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-4">
                            <div class="form-group m-0 text-center pull-right">
                                <button type="button" class="btn btn-success btn-sm mr-3" title="Search" @click="getData()">
                                    <i class="fa fa-search"></i>
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" title="Reset" @click="reload()">
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br />
        <div class="col-sm-12">
            <div class="panel panel-info px-1">
                <div class="row">
                    <div class="col-md-2 pb-0 pl-4" v-if="!loader">
                        <div class="form-group m-0 has-float-label select-search-group">
                            <v-select v-model="limit" :options="per_page_data" @input="getData()"></v-select>
                            <label for="po_id">Show</label>
                        </div>
                    </div>
                    <div class="col-md-6 pb-0" v-if="!loader"></div>
                    <div class="col-md-4 pb-0 pr-4" v-if="!loader">
                        <!-- <div class="icon-input col-md-4 p-0">
                            <input class="form-control float-right" autofocus ref="barcode" style="width: 250px;" type="text" v-model="barcode" @input="getfabricRollData" @keyup="getfabricRollData" placeholder="Search By Challan..." />
                            <i class="fa fa-barcode"></i>
                        </div> -->
                    </div>
                </div>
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
                <div v-else class="row mx-1" style="overflow-x: scroll;">
                    <div class="col-md-12 px-0">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th class="sticky_head text-center">SL</th>
                                    <td class="sticky_head text-center">Challan No.</td>
                                    <td class="sticky_head text-center">Color</td>
                                    <td class="sticky_head text-center">Lot No.</td>
                                    <td class="sticky_head text-center">Yds</td>
                                    <td class="sticky_head text-center">Inv Width</td>
                                    <td class="sticky_head text-center">Act. Width</td>
                                    <td class="sticky_head text-center">Total Point</td>
                                    <td class="sticky_head text-center">Point/100sq.yds</td>
                                    <td class="sticky_head text-center">Status</td>
                                    <td class="sticky_head text-center">Result</td>
                                    <td class="sticky_head text-center">Ispection Date</td>
                                    <td class="sticky_head text-center">Ispected By</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="!tableData.length">
                                    <tr>
                                        <td colspan="13" class="text-center">No Records</td>
                                    </tr>
                                </template>
                                <template v-if="tableData.length">
                                    <tr v-for="(item,i) in tableData" :key="i">
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">
                                            {{item.challan_no }}<br />
                                            <a style="padding: 0.15rem 0.2rem;" class="btn btn-primary" @click="showInspectionDetails(item)"><i class="las la-eye"></i></a>
                                            <a style="padding: 0.15rem 0.2rem;" class="btn btn-info" @click="getfabricRollData(item)"><i class="las la-edit"></i></a>
                                        </td>
                                        <td class="text-center">{{ item.clr_name }}</td>
                                        <td class="text-center">{{ item.lot_no }}</td>
                                        <td class="text-center">{{ item.act_yds }}</td>
                                        <td class="text-center">{{ item.inv_width }}</td>
                                        <td class="text-center">{{ item.act_width }}</td>
                                        <td class="text-center">{{ item.total_point }}</td>
                                        <td class="text-center">{{ item.avg_point }}%</td>
                                        <td class="text-center" :class="parseFloat(item.inspection_status) === 1 ? 'bg-success text-white' : ''">{{ item.inspection_status_label }}</td>
                                        <td class="text-center" :class="item.result_bg">{{ item.result_label }}</td>
                                        <td class="text-center">{{ item.inspection_date }}</td>
                                        <td class="text-center">{{ item.name }}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <pagination v-if="pagination.last_page > 1" :pagination="pagination" :offset="5" @paginate="getData()" />
                    </div>
                </div>
            </div>
        </div>
        <!-- Start :: Edit -->
        <div id="right_modal_item" v-if="fabricEditModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5); z-index: 999;">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="fabricEditModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Fabric Inspection Report ( Subsidiary )</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding-top: 0;">
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 10px 0 0 0;">
                                        <div class="container-fluid pt-3">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <table class="table table-bordered" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="height: 40px; verticle-align: top; border-top: 1px solid white; border-left: 1px solid white; border-right: 1px solid white; text-align: center;" colspan="4">
                                                                    <b style="font-size: 18px;">{{ fabricInputs.hr_unit_name }}</b>
                                                                    <h3>Fabric Inspection Report ( Subsidiary )</h3>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 10%;"><b>Buyer</b></td>
                                                                <td style="width: 40%;">{{ fabricInputs.b_shortname }}</td>

                                                                <td style="width: 25%;"><b>Date</b></td>
                                                                <td style="width: 25%;"><input type="date" class="form-control" v-model="fabricInputs.inspection_report_date" /></td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Style No.</b></td>
                                                                <td>{{ fabricInputs.stl_no }}</td>
                                                                <td><b>Supplier</b></td>
                                                                <td>{{ fabricInputs.sup_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Color</b></td>
                                                                <td>{{ fabricInputs.clr_name }}</td>
                                                                <td><b>Prepared By</b></td>
                                                                <td><input type="text" class="form-control" v-model="fabricInputs.prepared_by" placeholder="Prepared By" /></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <br />
                                                    <br />
                                                    <table class="table table-bordered" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <th class="sticky_head text-left bg-primary text-white font-weight-bold" width="20%" rowspan="2">Inspection Point</th>
                                                                <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" rowspan="2">Number of roll check</th>
                                                                <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" rowspan="2">Number of defective rolls</th>
                                                                <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" rowspan="2">Defect %</th>
                                                                <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" colspan="2">Result</th>
                                                            </tr>

                                                            <tr>
                                                                <th class="text-center bg-primary text-white font-weight-bold">Pass</th>
                                                                <th class="text-center bg-primary text-white font-weight-bold">Fail</th>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center" id="tableTD">Selvedge to selvedge & Center Shading</td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.selvedge_center_shading_roll_check" @change="calculation()" /></td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.selvedge_center_shading_defective_roll" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD">{{fabricInputs.selvedge_center_shading_defect_percent!=null?fabricInputs.selvedge_center_shading_defect_percent.toFixed(2): 0}}%</td>
                                                                <td class="text-center" id="tableTD">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.selvedge_center_shading_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                                <td class="text-center">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.selvedge_center_shading_defect_percent) > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center" id="tableTD">Running Shading</td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.running_shading_roll_check" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.running_shading_defective_roll" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD">{{fabricInputs.running_shading_defect_percent!=null?fabricInputs.running_shading_defect_percent.toFixed(2): 0}}%</td>
                                                                <td class="text-center" id="tableTD">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.running_shading_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                                <td class="text-center">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.running_shading_defect_percent) > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center" id="tableTD">Print/Check Bowing</td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.print_check_bowing_roll_check" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.print_check_bowing_defective_roll" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD">{{fabricInputs.print_check_bowing_defect_percent!=null?fabricInputs.print_check_bowing_defect_percent.toFixed(2): 0}}%</td>
                                                                <td class="text-center" id="tableTD">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.print_check_bowing_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                                <td class="text-center">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.print_check_bowing_defect_percent)  > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center" id="tableTD">Selvedge Wavy</td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.selvedge_wavy_roll_check" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD"><input type="number" class="form-control" v-model="fabricInputs.selvedge_wavy_defective_roll" @input="calculation()" /></td>
                                                                <td class="text-center" id="tableTD">{{fabricInputs.selvedge_wavy_defect_percent!=null?fabricInputs.selvedge_wavy_defect_percent.toFixed(2): 0}}%</td>
                                                                <td class="text-center" id="tableTD">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.selvedge_wavy_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                                <td class="text-center">
                                                                    <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;" id="checkStyle">
                                                                        <img v-if="parseFloat(fabricInputs.selvedge_wavy_defect_percent)  > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <br />
                                                    <br />
                                                    <br />
                                                    <div class="row">
                                                        <div class="col"><b>Note:</b> For the above inspections, more than 5% of defects will be considered failures.</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="fabricEditModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i class="fa fa-check-circle"></i> Confirm &amp; Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Edit Modal -->

        <!-- Start :: View Modal -->
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5); z-index: 999;">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Fabric Inspection Report ( Subsidiary )</h5>
                        <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printFunction()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                            <i class="las la-print"></i>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" id="printarea">
                                        <br />
                                        <div class="col-md-12 pt-0" style="min-height: 60vh;">
                                            <table class="table table-bordered" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="height: 40px; verticle-align: top; border-top: 1px solid white; border-left: 1px solid white; border-right: 1px solid white; text-align: center;" colspan="4">
                                                            <b style="font-size: 18px;">{{ viewData.hr_unit_name }}</b>
                                                            <h3>Fabric Inspection Report ( Subsidiary )</h3>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 10%;"><b>Buyer</b></td>
                                                        <td style="width: 40%;">{{ viewData.b_shortname }}</td>

                                                        <td style="width: 25%;"><b>Date</b></td>
                                                        <td style="width: 25%;">{{ viewData.inspection_report_date == null || viewData.inspection_report_date == 'null' ? 'n/a' : viewData.inspection_report_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td>{{ viewData.stl_no }}</td>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ viewData.sup_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Color</b></td>
                                                        <td>{{ viewData.clr_name }}</td>
                                                        <td><b>Prepared By</b></td>
                                                        <td>{{ viewData.prepared_by == null || viewData.prepared_by == 'null' ? 'n/a' : viewData.prepared_by }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br />
                                            <br />
                                            <table class="table table-bordered" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <th class="sticky_head text-left bg-primary text-white font-weight-bold" width="20%" rowspan="2">Inspection Point</th>
                                                        <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" rowspan="2">Number of roll check</th>
                                                        <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" rowspan="2">Number of defective rolls</th>
                                                        <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" rowspan="2">Defect %</th>
                                                        <th class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding: 3px 0 !important;" colspan="2">Result</th>
                                                    </tr>

                                                    <tr>
                                                        <th class="text-center bg-primary text-white font-weight-bold">Pass</th>
                                                        <th class="text-center bg-primary text-white font-weight-bold">Fail</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">Selvedge to selvedge & Center Shading</td>
                                                        <td class="text-center">{{ viewData.selvedge_center_shading_roll_check}}</td>
                                                        <td class="text-center">{{ viewData.selvedge_center_shading_defective_roll}}</td>
                                                        <td class="text-center">{{ !isNaN(viewData.selvedge_center_shading_defect_percent) ? viewData.selvedge_center_shading_defect_percent.toFixed(2): 0 }}%</td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.selvedge_center_shading_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.selvedge_center_shading_defect_percent) > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">Running Shading</td>
                                                        <td class="text-center">{{ viewData.running_shading_roll_check }}</td>
                                                        <td class="text-center">{{ viewData.running_shading_defective_roll }}</td>
                                                        <td class="text-center">{{ !isNaN(viewData.running_shading_defect_percent) ? viewData.running_shading_defect_percent.toFixed(2): 0 }}%</td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.running_shading_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.running_shading_defect_percent) > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">Print/Check Bowing</td>
                                                        <td class="text-center">{{ viewData.print_check_bowing_roll_check }}</td>
                                                        <td class="text-center">{{ viewData.print_check_bowing_defective_roll }}</td>
                                                        <td class="text-center">{{ !isNaN(viewData.print_check_bowing_defect_percent) ? viewData.print_check_bowing_defect_percent.toFixed(2): 0 }}%</td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.print_check_bowing_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.print_check_bowing_defect_percent) > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">Selvedge Wavy</td>
                                                        <td class="text-center">{{ viewData.selvedge_wavy_roll_check }}</td>
                                                        <td class="text-center">{{ viewData.selvedge_wavy_defective_roll }}</td>
                                                        <td class="text-center">{{ !isNaN(viewData.selvedge_wavy_defect_percent) ? viewData.selvedge_wavy_defect_percent.toFixed(2): 0 }}%</td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.selvedge_wavy_defect_percent) <= 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div style="width: 20px; height: 20px; border: 1px solid #000; margin-left: 45px;">
                                                                <img v-if="parseFloat(viewData.selvedge_wavy_defect_percent)  > 5" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width: 20px;" />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br />
                                            <br />
                                            <br />
                                            <div class="row">
                                                <div class="col"><b>Note:</b> For the above inspections, more than 5% of defects will be considered failures.</div>
                                            </div>

                                            <br />
                                            <br />
                                            <br />
                                            <br />
                                            <br />
                                            <br />
                                            <table class="table table-borderless custom-table" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td width="33%" class="text-center">
                                                            <div style="width: 70%; text-align: center; margin: 0 auto;">
                                                                <p style="margin: 0;"></p>
                                                                <p style="border-top: 1px solid #000; font-weight: bold;">Prepard By</p>
                                                            </div>
                                                        </td>
                                                        <td width="33%" class="text-center">
                                                            <div style="width: 70%; text-align: center; margin: 0 auto;">
                                                                <p style="margin: 0;"></p>
                                                                <p style="border-top: 1px solid #000; font-weight: bold;">Fabric Inspection Responsible</p>
                                                            </div>
                                                        </td>
                                                        <td width="33%" class="text-center">
                                                            <div style="width: 70%; text-align: center; margin: 0 auto;">
                                                                <p style="margin: 0;"></p>
                                                                <p style="border-top: 1px solid #000; font-weight: bold;">Merchandiser</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: View Modal -->
    </div>
</template>
<script>
    import Pagination from "../../Pagination.vue";
    export default {
        name: "FabricInspectionReport",
        components: {
            Pagination,
        },
        data() {
            return {
                url: window.location.origin,
                loader: true,
                formLoading: true,
                tableData: [],
                urldata: "",
                query: {
                    challan_no: "",
                    roll_no: "",
                    from_date: "",
                    to_date: "",
                },
                pagination: {
                    current_page: 1,
                },
                limit: 25,
                per_page_data: [5, 10, 15, 25, 50, 100, 1000, 10000, "All"],

                fabricEditModal: false,
                rollListModal: false,
                viewModal: false,
                fabricInputs: {
                    selvedge_wavy_roll_check: "",
                    selvedge_wavy_defective_roll: null,
                    selvedge_wavy_defect_percent: null,
                    print_check_bowing_roll_check: "",
                    print_check_bowing_defective_roll: null,
                    print_check_bowing_percent: null,
                    running_shading_roll_check: "",
                    running_shading_defective_roll: null,
                    running_shading_percent: null,
                    selvedge_center_shading_roll_check: "",
                    selvedge_center_shading_defective_roll: null,
                    selvedge_center_shading_defect_percent: null,
                },
                errors: {},
                editIndex: "",
                barcode: "",
                challans: [],
                lots: [],
                rolls: [],
                viewData: {},
                color_count: 0,
            };
        },
        created() {
            this.getData();
        },

        methods: {
            getData() {
                this.loader = true;
                const query = $.param(this.query);
                const limit = this.limit ? this.limit : "All";
                axios
                    .get("/store_inventory/inspection/fabric-inspection-subsidiary-table-data?page=" + this.pagination.current_page + "&limit=" + limit + "&" + query)
                    .then((res) => {
                        this.tableData = res.data.data;
                        if (res.data.meta) {
                            this.pagination = res.data.meta;
                            this.urldata = "/store_inventory/inspection/fabric-inspection-subsidiary-table-data?page=" + this.pagination.current_page + "&limit=" + limit + "&" + query + "&excel=download";
                        } else {
                            this.urldata = "/store_inventory/inspection/fabric-inspection-subsidiary-table-data?limit=" + limit + "&" + query + "&excel=download";
                            this.pagination = {};
                        }

                        this.loader = false;
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            reload() {
                this.query = {
                    challan_no: "",
                    from_date: "",
                    to_date: "",
                };
                (this.pagination = {
                    current_page: 1,
                }),
                    (this.limit = 25);
                this.getData();
            },
            setFromDate() {
                if (this.query.from_date) {
                    this.query.to_date = this.query.from_date;
                }
            },
            setToDate() {
                if (this.query.from_date === "") {
                    $.notify("From date is required", "error");
                } else if (this.query.from_date && this.query.to_date) {
                    if (Date.parse(this.query.to_date) < Date.parse(this.query.from_date)) {
                        $.notify("To date must be greater than or equal from date", "error");
                    }
                }
            },

            printFunction() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [
                        //base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/store_inventory/fabric-inspection-report.css",
                    ],
                });
                print.render(document.getElementById("printarea"));
            },

            getfabricRollData(fabric) {
                let self = this;
                this.formLoading = true;
                this.fabricInputs = {};
                axios
                    .get(`/store_inventory/inspection/fabric-inspection-subsidiary-by-challan?challan_no=${encodeURIComponent(fabric.challan_no)}&clr_id=${fabric.clr_id??''}`)
                    .then((res) => {
                        if (res.data.type == "success") {
                            self.color_count = res.data.color_count;
                            self.fabricInputs = res.data.inspection_fabrics;
                            if (parseInt(self.fabricInputs.selvedge_center_shading_roll_check || 0) <= 0) {
                                self.fabricInputs.selvedge_center_shading_roll_check = self.color_count;
                            }
                            if (parseInt(self.fabricInputs.running_shading_roll_check || 0) <= 0) {
                                self.fabricInputs.running_shading_roll_check = self.color_count;
                            }
                            if (parseInt(self.fabricInputs.print_check_bowing_roll_check || 0) <= 0) {
                                self.fabricInputs.print_check_bowing_roll_check = self.color_count;
                            }
                            if (parseInt(self.fabricInputs.selvedge_wavy_roll_check || 0) <= 0) {
                                self.fabricInputs.selvedge_wavy_roll_check = self.color_count;
                            }
                            console.log(self.fabricInputs);
                            self.calculation();
                            self.fabricEditModal = true;
                            self.formLoading = false;
                        } else {
                            $.notify(res.data.message, res.data.type);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            save() {
                let self = this;
                axios
                    .post(`/store_inventory/inspection/fabric-inspection-subsidiary/store`, self.fabricInputs)
                    .then((res) => {
                        if (res.data.type == "success") {
                            self.getData();
                            self.barcode = "";
                            self.fabricEditModal = false;
                        }
                        $.notify(res.data.message, res.data.type);
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            showInspectionDetails(fabric) {
                let self = this;
                this.viewData = {};
                axios
                    .get(`/store_inventory/inspection/fabric-inspection-subsidiary-by-challan?challan_no=${encodeURIComponent(fabric.challan_no)}&clr_id=${fabric.clr_id??''}`)
                    .then((response) => {
                        this.viewData = response.data.inspection_fabrics;

                        self.calculationView();
                        this.viewModal = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            },

            calculation() {
                if (this.fabricInputs.selvedge_wavy_defective_roll) {
                    this.fabricInputs.selvedge_wavy_defect_percent = (parseFloat(this.fabricInputs.selvedge_wavy_defective_roll) / parseFloat(this.fabricInputs.selvedge_wavy_roll_check)) * 100;
                    if (isNaN(this.fabricInputs.selvedge_wavy_defect_percent)) {
                        this.fabricInputs.selvedge_wavy_defect_percent = 0;
                    }
                } else {
                    this.fabricInputs.selvedge_wavy_defect_percent = 0;
                }

                if (this.fabricInputs.print_check_bowing_defective_roll) {
                    this.fabricInputs.print_check_bowing_defect_percent = (parseFloat(this.fabricInputs.print_check_bowing_defective_roll) / parseFloat(this.fabricInputs.print_check_bowing_roll_check)) * 100;
                    if (isNaN(this.fabricInputs.print_check_bowing_defect_percent)) {
                        this.fabricInputs.print_check_bowing_defect_percent = 0;
                    }
                } else {
                    this.fabricInputs.print_check_bowing_defect_percent = 0;
                }

                if (this.fabricInputs.running_shading_defective_roll) {
                    this.fabricInputs.running_shading_defect_percent = (parseFloat(this.fabricInputs.running_shading_defective_roll) / parseFloat(this.fabricInputs.running_shading_roll_check)) * 100;
                    if (isNaN(this.fabricInputs.running_shading_defect_percent)) {
                        this.fabricInputs.running_shading_defect_percent = 0;
                    }
                } else {
                    this.fabricInputs.running_shading_defect_percent = 0;
                }

                if (this.fabricInputs.selvedge_center_shading_defective_roll) {
                    this.fabricInputs.selvedge_center_shading_defect_percent = (parseFloat(this.fabricInputs.selvedge_center_shading_defective_roll) / parseFloat(this.fabricInputs.selvedge_center_shading_roll_check)) * 100;
                    if (isNaN(this.fabricInputs.selvedge_center_shading_defect_percent)) {
                        this.fabricInputs.selvedge_center_shading_defect_percent = 0;
                    }
                } else {
                    this.fabricInputs.selvedge_center_shading_defect_percent = 0;
                }
            },

            calculationView() {
                this.viewData.selvedge_wavy_defect_percent = (parseFloat(this.viewData.selvedge_wavy_defective_roll) / parseFloat(this.viewData.selvedge_wavy_roll_check)) * 100;
                if (isNaN(this.fabricInputs.selvedge_wavy_defect_percent)) {
                    this.fabricInputs.selvedge_wavy_defect_percent = 0;
                }

                this.viewData.print_check_bowing_defect_percent = (parseFloat(this.viewData.print_check_bowing_defective_roll) / parseFloat(this.viewData.print_check_bowing_roll_check)) * 100;
                if (isNaN(this.fabricInputs.print_check_bowing_defect_percent)) {
                    this.fabricInputs.print_check_bowing_defect_percent = 0;
                }

                this.viewData.running_shading_defect_percent = (parseFloat(this.viewData.running_shading_defective_roll) / parseFloat(this.viewData.running_shading_roll_check)) * 100;
                if (isNaN(this.fabricInputs.running_shading_defect_percent)) {
                    this.fabricInputs.running_shading_defect_percent = 0;
                }

                this.viewData.selvedge_center_shading_defect_percent = (parseFloat(this.viewData.selvedge_center_shading_defective_roll) / parseFloat(this.viewData.selvedge_center_shading_roll_check)) * 100;
                if (isNaN(this.fabricInputs.selvedge_center_shading_defect_percent)) {
                    this.fabricInputs.selvedge_center_shading_defect_percent = 0;
                }
            },

            onSearchInvoice(search, loading) {
                loading(true);
                axios
                    .get(`/store_inventory/reports/invoices?search_text=${search}`)
                    .then((response) => {
                        this.challans = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            },
        },
    };
</script>
<style scoped>
    .sticky_head {
        position: sticky;
        top: 0;
        background: #0796a5;
        color: white;
        z-index: 99;
    }
    .modal-header {
        position: sticky;
        top: 0;
        background-color: inherit;
        z-index: 999;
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
        width: 100%;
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
        z-index: 999;
    }
    .heading-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .heading-list li:first-child {
        border-bottom: 1px solid #dee2e6;
        color: white;
        font-weight: bold;
    }
    .heading-list li {
        color: white;
        font-weight: bold;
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
    .right-modal-width-100 {
        width: 83% !important;
    }
    @media screen and (max-width: 1080px) {
        .right-modal-width-100 {
            width: 100% !important;
        }
    }
    .btn-gp {
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .btn-gp span {
        width: 40px;
    }
</style>
