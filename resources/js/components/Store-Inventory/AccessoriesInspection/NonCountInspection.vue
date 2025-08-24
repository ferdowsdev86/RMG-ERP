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
                        <div class="col-sm-4 col-md-3 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="query.acc_code" />
                                <label for="buyer">Accessories Code</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input
                                    type="date"
                                    v-model="query.from_date"
                                    @change="setFromDate"
                                    class="report_date datepicker form-control"
                                    id="from_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input
                                    type="date"
                                    v-model="query.to_date"
                                    @change="setToDate"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="to_date">To Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-3">
                            <div class="form-group m-0 text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-success btn-sm mr-3" title="Search"
                                    @click="getData()"
                                >
                                    <i class="fa fa-search"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm" title="Reset"
                                    @click="reload()"
                                >
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="col-sm-12">
            <div class="panel panel-info px-1">
                <div class="row">
                    <div class="col-md-2 pb-0 pl-4" v-if="!loader">
                        <div class="form-group m-0 has-float-label select-search-group">
                            <v-select
                                v-model="limit"
                                :options="per_page_data" @input="getData()"
                            ></v-select>
                            <label for="po_id">Show</label>
                        </div>
                    </div>
                    <div class="col-md-1 pb-0 pl-4">
                        <div class="btn-group column-hide-show" role="group" style="position:absolute; right:10px; top:10px;">
                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="lar la-eye-slash"></i>
                            </button>
                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px" @click.stop>
                                <div class="dropdown-item">
                                    <h6 class="bold">
                                        You can show or hide your specific column
                                    </h6>
                                </div>
                                <hr>
                                <div class="dropdown-item scroll" style="height: 300px;">
                                    <div class="row pt-2" style="height: 300px; overflow-y: scroll;">
                                        <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px">
                                            <h6 :style="column.isDisabled ? 'text-decoration: line-through;' : ''">{{ column.title }}</h6>
                                            <div
                                                class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible;" :id="column_index" :checked="column.isVisible" :disabled="column.isDisabled">
                                                <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="dropdown-item">
                                    <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">
                                        Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 pb-0" v-if="!loader">
                        <!-- <button
                            type="button"
                            class="btn btn-md btn-primary hidden-print mr-3"
                            @click="printReport"
                            data-toggle="tooltip"
                            data-placement="top"
                            title=""
                            data-original-title="Print Report"
                            style="font-size: 14px;"
                        >
                            <i class="las la-print"></i>
                        </button>

                        <a
                            :href="urldata"
                            target="_blank"
                            class="btn btn-md btn-info hidden-print mr-3"
                            id="excel"
                            data-toggle="tooltip"
                            data-placement="top"
                            title=""
                            data-original-title="Excel Download"
                            ><i class="fa fa-file-excel-o"></i
                        ></a> -->
                    </div>
                    <div class="col-md-4 pb-0 pr-4" v-if="!loader">
                        <div class="icon-input col-md-4 p-0 float-right">
                            <input autofocus ref="barcode" class="form-control float-right" style="width: 250px" type="text"
                                v-model="barcode" @input="getInspectionData" @keyup="getInspectionData" placeholder="Search By Barcode..." />
                            <i class="fa fa-barcode"></i>
                        </div>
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
                <div v-else class="row mx-1" style="overflow-x:scroll;">
                    <div class="col-md-12 px-0">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'serial') != -1 && columns[columns.findIndex(item => item.key == 'serial')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'serial')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'challan_no') != -1 && columns[columns.findIndex(item => item.key == 'challan_no')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'challan_no')].title }}
                                    </th>
                                    
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'unit') != -1 && columns[columns.findIndex(item => item.key == 'unit')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'unit')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'acc_code') != -1 && columns[columns.findIndex(item => item.key == 'acc_code')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'acc_code')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'buyer') != -1 && columns[columns.findIndex(item => item.key == 'buyer')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'buyer')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'supplier') != -1 && columns[columns.findIndex(item => item.key == 'supplier')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'supplier')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'item') != -1 && columns[columns.findIndex(item => item.key == 'item')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'item')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'received_qty') != -1 && columns[columns.findIndex(item => item.key == 'received_qty')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'received_qty')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'checked_qty') != -1 && columns[columns.findIndex(item => item.key == 'checked_qty')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'checked_qty')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'status') != -1 && columns[columns.findIndex(item => item.key == 'status')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'status')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'defect_qty') != -1 && columns[columns.findIndex(item => item.key == 'defect_qty')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'defect_qty')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'defect_percentage') != -1 && columns[columns.findIndex(item => item.key == 'defect_percentage')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'defect_percentage')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'result') != -1 && columns[columns.findIndex(item => item.key == 'result')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'result')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'inspection_date') != -1 && columns[columns.findIndex(item => item.key == 'inspection_date')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'inspection_date')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'inspected_by') != -1 && columns[columns.findIndex(item => item.key == 'inspected_by')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'inspected_by')].title }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="!tableData.length">
                                    <tr><td colspan="15" class="text-center">No Records</td></tr>
                                </template>
                                <template v-if="tableData.length">
                                    <tr v-for="(item,i) in tableData" :key="i">
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'serial') != -1 && columns[columns.findIndex(item => item.key == 'serial')].isVisible">{{ i+1 }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'challan_no') != -1 && columns[columns.findIndex(item => item.key == 'challan_no')].isVisible">{{ item.challan_no }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'unit') != -1 && columns[columns.findIndex(item => item.key == 'unit')].isVisible">{{ item.unit_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'acc_code') != -1 && columns[columns.findIndex(item => item.key == 'acc_code')].isVisible"><a class="text-primary" @click="showInspectionDetails(item)">{{ item.acc_code }}</a></td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'buyer') != -1 && columns[columns.findIndex(item => item.key == 'buyer')].isVisible">{{ item.buyer }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'supplier') != -1 && columns[columns.findIndex(item => item.key == 'supplier')].isVisible">{{ item.supplier }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'item') != -1 && columns[columns.findIndex(item => item.key == 'item')].isVisible">{{ item.item_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'received_qty') != -1 && columns[columns.findIndex(item => item.key == 'received_qty')].isVisible">{{ item.receive_qty }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'checked_qty') != -1 && columns[columns.findIndex(item => item.key == 'checked_qty')].isVisible">{{ item.checked_qty }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'status') != -1 && columns[columns.findIndex(item => item.key == 'status')].isVisible" :class="parseInt(item.status) === 1 ? 'bg-success text-white' : ''">{{ parseInt(item.status) === 1 ? 'Done' : '' }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'defect_qty') != -1 && columns[columns.findIndex(item => item.key == 'defect_qty')].isVisible">{{ item.total_defect_qty }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'defect_percentage') != -1 && columns[columns.findIndex(item => item.key == 'defect_percentage')].isVisible">{{ item.total_defect_percentage }}<span v-if="item.total_defect_percentage">%</span></td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'result') != -1 && columns[columns.findIndex(item => item.key == 'result')].isVisible" :class="item.result_bg">{{ item.result }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'inspection_date') != -1 && columns[columns.findIndex(item => item.key == 'inspection_date')].isVisible">{{ item.inspection_date }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'inspected_by') != -1 && columns[columns.findIndex(item => item.key == 'inspected_by')].isVisible">{{ item.name }}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <pagination v-if="pagination.last_page > 1" :pagination="pagination" :offset="5"
                        @paginate="getData()"
                        />
                    </div>
                </div>
            </div>
        </div>


        <!-- Start :: Inspection Modal -->
        <div id="right_modal_item" v-if="inspectionEditModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index:999;">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="inspectionEditModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Accessroies Non Countable Inspection Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" v-if="formLoading">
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
                                        <div class="col-md-12">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td style="height:40px;verticle-align:top;border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;text-align:center;" colspan="4">
                                                            <b style="font-size:16px;">{{ fields.hr_unit_short_name }}</b>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Buyer</b></td>
                                                        <td>{{ fields.buyer }}</td>
                                                        <td><b>Style Name</b></td>
                                                        <td>{{ fields.stl_no }}</td>
                                                        <td><b>Ispection Date</b></td>
                                                        <td>
                                                            <template v-if="fields.inspection_date_editing == false">
                                                                {{ fields.nc_inspection_date }}
                                                                <button type="button" class="btn btn-sm btn-info" v-if="fields.id && canAny(['Change Non Countable Inspection Date'])" @click="fields.inspection_date_editing = true">
                                                                    <i class="lar la-edit"></i>
                                                                </button>
                                                            </template>
                                                            <template v-else>
                                                                <span style="display: inline-flex;">
                                                                    <input type="date" class="form-control" v-model="fields.nc_inspection_date">
                                                                    <button type="button" class="btn btn-sm btn-success" v-if="fields.id && canAny(['Change Non Countable Inspection Date'])" @click="updateInspectionDate(fields)">
                                                                        <i class="lar la-save"></i>
                                                                    </button>
                                                                </span>
                                                            </template>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Order No.</b></td>
                                                        <td>{{ fields.order_code }}</td>
                                                        <td><b>Received Qty</b></td>
                                                        <td>{{ fields.receive_qty }}</td>
                                                        <td><b>Received Date</b></td>
                                                        <td>{{ fields.receive_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ fields.supplier }}</td>
                                                        <td><b>Item</b></td>
                                                        <td>{{ fields.item_name }}</td>
                                                        <td><b>Lot No</b></td>
                                                        <td></td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                             <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Inspection Result</b></td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Pass</b></div> <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;">
                                                                <img v-if="parseInt(fields.nc_inspection_result) == 1" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                             </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Fail</b></div>
                                                                <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;align-items:center;">
                                                                <img v-if="parseInt(fields.nc_inspection_result) == 2" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                             </div>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                       <td width="30%" style="padding:0;verticle-align:top;">
                                                            <div style="width:100%;margin:0 auto; ">
                                                                <div style="width:100%;text-align:center;font-size:14px;font-weight:bold;border-bottom:1 px solid #dee2e6;padding:5px;border-bottom:1px solid #dee2e6;">{{ fields.nc_inspection_stage }}% AQL</div>
                                                                <div style="width:100%;display: flex;flex-direction: column;padding:5px;">
                                                                    <div style="width:100%;">
                                                                        <p><b style="border-bottom:1px solid black;">1st Inspection: Check 10% Accessories</b></p>
                                                                    </div>
                                                                    <div style="width:100%;">
                                                                        <div style="width:10%;float:left;"></div>
                                                                        <div  style="width:90%;float:left;">
                                                                            A) Accept: 0% to 2%<br> B) Reject: 2.01% to above
                                                                        </div>
                                                                    </div>
                                                                    <div style="width:100%;">
                                                                        <div style="width:15%;float:left;"><b>Note: </b></div>
                                                                        <div  style="width:85%;float:left;">
                                                                           If fault rate is above 2% then 2nd inspection has to be carried out as below.
                                                                        </div>
                                                                    </div>
                                                                    <div style="clear:both;"></div>
                                                                </div>

                                                                <div style="width:100%;display: flex;flex-direction: column;padding:5px;">
                                                                    <div style="width:100%;">
                                                                        <p><b style="border-bottom:1px solid black;">2nd Inspection: Check 15% Accessories</b></p>
                                                                    </div>
                                                                    <div style="width:100%;">
                                                                        <div style="width:10%;float:left;"></div>
                                                                        <div  style="width:90%;float:left;">
                                                                            A) Accept: 0% to 2%<br> B) Reject: 2.01% to above
                                                                        </div>
                                                                    </div>
                                                                    <div style="width:100%;">
                                                                        <div style="width:15%;float:left;"><b>Note: </b></div>
                                                                        <div  style="width:85%;float:left;">
                                                                           If fault rate is above 2% then 3rd inspection has to be carried out as below.
                                                                        </div>
                                                                    </div>
                                                                    <div style="clear:both;"></div>
                                                                </div>

                                                                <div style="width:100%;display: flex;flex-direction: column;padding:5px;">
                                                                    <div style="width:100%;">
                                                                        <p><b style="border-bottom:1px solid black;">3rd Inspection: Check 100% Accessories</b></p>
                                                                    </div>
                                                                    <div style="width:100%;">
                                                                        <div style="width:10%;float:left;"></div>
                                                                        <div  style="width:90%;float:left;">
                                                                            A) Accept: 0% to 2%<br> B) Reject: 2.01% to above
                                                                        </div>
                                                                    </div>
                                                                    <div style="width:100%;">
                                                                        <div style="width:15%;float:left;"><b>Note: </b></div>
                                                                        <div  style="width:85%;float:left;">
                                                                           If found any problem out of AQL range then S/B contact with merchandiser, QM, RQSM.
                                                                        </div>
                                                                    </div>
                                                                    <div style="clear:both;"></div>
                                                                </div>
                                                                <div style="clear:both;"></div>
                                                            </div>
                                                       </td>
                                                       <td width="40%" style="border-top:1px solid white;border-left:1px solid white;border-bottom:1px solid white;padding-top: 0;">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">1) Compare with the Counter Sample</td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setSampleTestValue(1)" :class="parseInt(fields.sample_test_status) == 1 ? 'btn-success' : 'btn-secondary'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setSampleTestValue(2)" :class="parseInt(fields.sample_test_status) == 2 ? 'btn-danger' : 'btn-secondary'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setSampleTestValue(3)" :class="parseInt(fields.sample_test_status) == 3 ? 'btn-warning' : 'btn-secondary'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">2) Check with approval trims card</td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setTrimsCardTestValue(1)" :class="parseInt(fields.trim_card_test_status) == 1 ? 'btn-success' : 'btn-secondary'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setTrimsCardTestValue(2)" :class="parseInt(fields.trim_card_test_status) == 2 ? 'btn-danger' : 'btn-secondary'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setTrimsCardTestValue(3)" :class="parseInt(fields.trim_card_test_status) == 3 ? 'btn-warning' : 'btn-secondary'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">3) 2 person check in light box (D65, TL83, A Light, UV Light)</td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setLightBoxTestValue(1)" :class="parseInt(fields.light_box_test_status) == 1 ? 'btn-success' : 'btn-secondary'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setLightBoxTestValue(2)" :class="parseInt(fields.light_box_test_status) == 2 ? 'btn-danger' : 'btn-secondary'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setLightBoxTestValue(3)" :class="parseInt(fields.light_box_test_status) == 3 ? 'btn-warning' : 'btn-secondary'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            4) Matel Detector Pass
                                                                            <div style="width:100%;display:flex;justify-content:space-between;">
                                                                                <div style="width:30%;height:25px;text-align:center;border:1px solid #dee2e6;">1.0</div>
                                                                                <div style="width:65%;height:25px;text-align:center;border:1px solid #dee2e6;">{{ fields.buyer }} :1.2</div>
                                                                            </div>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setMetalDetectorTestValue(1)" :class="parseInt(fields.metal_detector_test_status) == 1 ? 'btn-success' : 'btn-secondary'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setMetalDetectorTestValue(2)" :class="parseInt(fields.metal_detector_test_status) == 2 ? 'btn-danger' : 'btn-secondary'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="setMetalDetectorTestValue(3)" :class="parseInt(fields.metal_detector_test_status) == 3 ? 'btn-warning' : 'btn-secondary'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            5) Nickel Test
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="seNickelDetectorTestValue(1)" :class="parseInt(fields.nickel_test_status) == 1 ? 'btn-success' : 'btn-secondary'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="seNickelDetectorTestValue(2)" :class="parseInt(fields.nickel_test_status) == 2 ? 'btn-danger' : 'btn-secondary'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" @click="seNickelDetectorTestValue(3)" :class="parseInt(fields.nickel_test_status) == 3 ? 'btn-warning' : 'btn-secondary'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>

                                                             <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>10% AQL Inspection</td>
                                                                        <td>
                                                                            <input type="radio" class="form-control" style="height:20px;" @change="setInspectionStage(10)" :checked="parseInt(fields.nc_inspection_stage) == 10 ? true : false">
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>15% AQL Inspection</td>
                                                                        <td>
                                                                            <input type="radio" class="form-control" style="height:20px;" @change="setInspectionStage(15)" :checked="parseInt(fields.nc_inspection_stage) == 15 ? true : false">
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>100% AQL Inspection</td>
                                                                        <td>
                                                                            <input type="radio" class="form-control" style="height:20px;" @change="setInspectionStage(100)" :checked="parseInt(fields.nc_inspection_stage) == 100 ? true : false">
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                       </td>
                                                       <td width="30%" style="vertical-align: top;padding: 0;">
                                                            <div style="width:100%;margin:0 auto; ">
                                                                <div style="width:100%;text-align:center;font-size:14px;font-weight:bold;border-bottom:1 px solid #dee2e6;padding:5px;border-bottom:1px solid #dee2e6;">Accessories Swatch</div>
                                                            </div>
                                                       </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Inspection Summary</b></td>
                                                        <td><b>Lot Qty: </b>{{ fields.receive_qty }} {{ fields.uom }}</td>
                                                        <td><b>Check Qty: </b>{{ fields.nc_checked_qty }} {{ fields.uom }}</td>
                                                        <td><b>Defect Qty: </b>{{ fields.nc_defect_qty }} {{ fields.uom }}</td>
                                                        <td><b>Defects (%): </b>{{ fields.nc_defect_percentage }} <span v-if="fields.nc_defect_percentage">%</span></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center sticky_head bg-primary text-white font-weight-bold">Action</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="40%" style="padding:3px 0 !important;">Finding / Comments</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="18%" style="padding:3px 0 !important;">Critical</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="18%" style="padding:3px 0 !important;">Major</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="18%" style="padding:3px 0 !important;">Minor</td>
                                                    </tr>

                                                    <tr v-for="(check_point,i) in fields.check_points" :key="i">
                                                        <td class="text-center">
                                                            <button v-if="parseInt(i) !== 0" type="button" data-toggle="tooltip"
                                                                data-placement="top" title="Remove"
                                                                data-original-title="Remove"
                                                                class="btn btn-xs btn-danger text-white" @click="
                                                                    removeRow(
                                                                        i
                                                                    )
                                                                ">
                                                                <i class="ace-icon fa fa-trash">
                                                                </i>
                                                            </button>
                                                        </td>
                                                        <td class="text-left" style="padding: 20px 10px;">
                                                            <input type="text" :id="`description_${i}`" @input="setPointDefaultValue(check_point)" class="form-control" v-model="check_point.description">
                                                        </td>
                                                        <td class="text-center" :class="parseInt(check_point.critical) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-danger btn-sm" @click="check_point.critical--;calculate_critical_point()" :disabled="!check_point.description ? true : ((parseInt(check_point.critical) === 0 || !check_point.critical) ? true : false)"><i class="fa fa-chevron-down"></i></button>
                                                                <span>{{ check_point.critical }}</span>
                                                                <button type="button" class="btn btn-success btn-sm" @click="check_point.critical++;calculate_critical_point()" :disabled="!check_point.description ? true : false"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(check_point.major) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-danger btn-sm" @click="check_point.major--;calculate_major_point()" :disabled="!check_point.description ? true : ((parseInt(check_point.major) === 0 || !check_point.major) ? true : false)"><i class="fa fa-chevron-down"></i></button>
                                                                <span>{{ check_point.major }}</span>
                                                                <button type="button" class="btn btn-success btn-sm" @click="check_point.major++;calculate_major_point()" :disabled="!check_point.description ? true : false"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(check_point.minor) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-danger btn-sm" @click="check_point.minor--;calculate_minor_point()" :disabled="!check_point.description ? true : ((parseInt(check_point.minor) === 0 || !check_point.minor) ? true : false)"><i class="fa fa-chevron-down"></i></button>
                                                                <span>{{ check_point.minor }}</span>
                                                                <button type="button" class="btn btn-success btn-sm" @click="check_point.minor++;calculate_minor_point()" :disabled="!check_point.description ? true : false"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center"><button type="button" data-toggle="tooltip"
                                                                data-placement="top" title="Add More"
                                                                data-original-title="Add More"
                                                                class="btn btn-xs btn-success text-white" @click="
                                                                    addRow()
                                                                ">
                                                                <i class="ace-icon fa fa-plus-circle">
                                                                </i>
                                                            </button></td>
                                                        <td>
                                                            <b>Total Defect(s)</b>
                                                        </td>
                                                        <td class="text-center">{{ fields.nc_total_critical_pt }}</td>
                                                        <td class="text-center">{{ fields.nc_total_major_pt }}</td>
                                                        <td class="text-center">{{ fields.nc_total_minor_pt }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>



                                        </div>
                                        <!-- End :: Fabric Roll List -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="inspectionEditModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()">
                                <i class="fa fa-check-circle"></i> Confirm &amp; Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Inspection Modal -->

         <!-- Start :: View Modal -->
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index:999;">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.acc_code }} Non Countable Inspection</h5>
                       <button
                                                    type="button"
                                                    class="btn btn-sm btn-primary hidden-print"
                                                    @click="printFunction()"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title=""
                                                    data-original-title="Print Report"
                                                    style="font-size: 14px"
                                                >
                                                    <i class="las la-print"></i>
                                                </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12" id="printarea">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%">
                                                            <img  :src="url+viewData.hr_unit_logo" alt="Checkmark" style="width:70px;float:left;">
                                                        </td>
                                                        <td  width="60%" style="text-align:center;">

                                                            <b style="font-size:16px;">{{ viewData.hr_unit_short_name }}</b><br>
                                                            <b style="font-size:12px;">Accessories Inspection Report</b>

                                                        </td>
                                                        <td width="20%"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Buyer</b></td>
                                                        <td>{{ viewData.buyer }}</td>
                                                        <td><b>Style Name</b></td>
                                                        <td>{{ viewData.stl_no }}</td>
                                                        <td><b>Ispection Date</b></td>
                                                        <td>{{ viewData.nc_inspection_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Order No.</b></td>
                                                        <td>{{ viewData.order_code }}</td>
                                                        <td><b>Received Qty</b></td>
                                                        <td>{{ viewData.receive_qty }}</td>
                                                        <td><b>Received Date</b></td>
                                                        <td>{{ viewData.receive_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ viewData.supplier }}</td>
                                                        <td><b>Item</b></td>
                                                        <td>{{ viewData.item_name }}</td>
                                                        <td><b>Lot No</b></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                             <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Inspection Result</b></td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Pass</b></div> <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;">
                                                                <img v-if="parseInt(viewData.nc_inspection_result) == 1" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                             </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Fail</b></div>
                                                                <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;align-items:center;">
                                                                <img v-if="parseInt(viewData.nc_inspection_result) == 2" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                             </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                             <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                       <td width="30%" style="padding:0;verticle-align:top;">
                                                            <table class="table table-borderless" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td colspan="2" class="border-bottom-black border-bootom-grey" style="text-align:center;font-size:14px;font-weight:bold;">{{ fields.nc_inspection_stage }}% AQL</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" style="border:1px solid white;"><b style="border-bottom:1px solid black;">1st Inspection: Check 10% Accessories</b></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="border:1px solid white;"></td>
                                                                        <td style="border:1px solid white;">
                                                                            A) Accept: 0% to 2%<br> B) Reject: 2.01% to above
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="verticle-align:top;border:1px solid white;"><b>Note: </b></td>
                                                                        <td style="border:1px solid white;">If fault rate is above 2% then 2nd inspection has to be carried out as below.</td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td colspan="2" style="border:1px solid white;"><b style="border-bottom:1px solid black;">2nd Inspection: Check 15% Accessories</b></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="border:1px solid white;"></td>
                                                                        <td style="border:1px solid white;">
                                                                            A) Accept: 0% to 2%<br> B) Reject: 2.01% to above
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="verticle-align:top;border:1px solid white;"><b>Note: </b></td>
                                                                        <td style="border:1px solid white;">If fault rate is above 2% then 3rd inspection has to be carried out as below.</td>

                                                                    <tr>
                                                                        <td colspan="2" style="border:1px solid white;"><b style="border-bottom:1px solid black;">3rd Inspection: Check 100% Accessories</b></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="border:1px solid white;"></td>
                                                                        <td style="border:1px solid white;">
                                                                            A) Accept: 0% to 2%<br> B) Reject: 2.01% to above
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="verticle-align:top;border:1px solid white;"><b>Note: </b></td>
                                                                        <td style="border:1px solid white;"> If found any problem out of AQL range then S/B contact with merchandiser, QM, RQSM.</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                       </td>
                                                       <td width="40%" style="border-top:1px solid white;border-left:1px solid white;border-bottom:1px solid white;padding-top: 0; padding-left:10px;padding-right:10px;">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">1) Compare with the Counter Sample</td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.sample_test_status) == 1 ? 'btn-success black-bg' : 'btn-secondary bg-white text-black'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.sample_test_status) == 2 ? 'btn-danger black-bg' : 'btn-secondary bg-white text-black'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.sample_test_status) == 3 ? 'btn-warning black-bg' : 'btn-secondary bg-white text-black'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">2) Check with approval trims card</td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.trim_card_test_status) == 1 ? 'btn-success black-bg' : 'btn-secondary bg-white text-black'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.trim_card_test_status) == 2 ? 'btn-dange black-bg' : 'btn-secondary bg-white text-black'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.trim_card_test_status) == 3 ? 'btn-warning black-bg' : 'btn-secondary bg-white text-black'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">3) 2 person check in light box (D65, TL83, A Light, UV Light)</td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.light_box_test_status) == 1 ? 'btn-success black-bg' : 'btn-secondary bg-white text-black'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.light_box_test_status) == 2 ? 'btn-danger black-bg' : 'btn-secondary bg-white text-black'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.light_box_test_status) == 3 ? 'btn-warning black-bg' : 'btn-secondary bg-white text-black'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            4) Matel Detector Pass
                                                                            <div style="width:100%;display:flex;justify-content:space-between;">
                                                                                <div class="border-black border-grey" style="width:30%;height:25px;text-align:center;display: flex;justify-content: center; align-items: center;">1.0</div>
                                                                                <div class="border-black border-grey" style="width:65%;height:25px;text-align:center;display: flex;justify-content: center; align-items: center;">{{ viewData.buyer }} :1.2</div>
                                                                            </div>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.metal_detector_test_status) == 1 ? 'btn-success black-bg' : 'btn-secondary bg-white text-black'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.metal_detector_test_status) == 2 ? 'btn-danger black-bg' : 'btn-secondary bg-white text-black'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.metal_detector_test_status) == 3 ? 'btn-warning black-bg' : 'btn-secondary bg-white text-black'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            5) Nickel Test
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.nickel_test_status) == 1 ? 'btn-success black-bg' : 'btn-secondary bg-white text-black'">OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.nickel_test_status) == 2 ? 'btn-danger black-bg' : 'btn-secondary bg-white text-black'">NOT OK</button>
                                                                        </td>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <button type="button" style="font-size:10px;height: 40px;width: 40px;" class="btn btn-sm" :class="parseInt(viewData.nickel_test_status) == 3 ? 'btn-warning black-bg' : 'btn-secondary bg-white text-black'">N/A</button>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <br>
                                                             <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>10% AQL Inspection</td>
                                                                        <td class="text-center">
                                                                            <div style="width:15px;height:15px;border:1px solid #000;margin: 0 auto;display: flex;justify-content: center; align-items: center;">
                                                                                <img v-if="parseInt(viewData.nc_inspection_stage) == 10" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:13px;">
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>15% AQL Inspection</td>
                                                                        <td class="text-center">
                                                                            <div style="width:15px;height:15px;border:1px solid #000;margin: 0 auto;display: flex;justify-content: center; align-items: center;">
                                                                                <img v-if="parseInt(viewData.nc_inspection_stage) == 15" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:13px;">
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>100% AQL Inspection</td>
                                                                        <td class="text-center">
                                                                            <div style="width:15px;height:15px;border:1px solid #000;margin: 0 auto;display: flex;justify-content: center; align-items: center;">
                                                                                <img v-if="parseInt(viewData.nc_inspection_stage) == 100" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:13px;">
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                       </td>
                                                       <td width="30%" style="vertical-align: top;padding: 0;">
                                                            <table class="table tabler-borderless">
                                                                <tr>
                                                                    <td  class="border-bottom-black border-bootom-grey" style="width:100%;text-align:center;font-size:14px;font-weight:bold;">Accessories Swatch</td>
                                                                </tr>
                                                            </table>
                                                       </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Inspection Summary</b></td>
                                                        <td><b>Lot Qty: </b>{{ viewData.receive_qty }} {{ viewData.uom }}</td>
                                                        <td><b>Check Qty: </b>{{ viewData.nc_checked_qty }} {{ viewData.uom }}</td>
                                                        <td><b>Defect Qty: </b>{{ viewData.nc_defect_qty }} {{ viewData.uom }}</td>
                                                        <td><b>Defects (%): </b>{{ viewData.nc_defect_percentage }} <span v-if="viewData.nc_defect_percentage">%</span></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center font-weight-bold" width="46%" style="padding:3px 0 !important;">Finding / Comments</td>
                                                        <td class="text-center font-weight-bold" width="18%" style="padding:3px 0 !important;">Critical</td>
                                                        <td class="text-center font-weight-bold" width="18%" style="padding:3px 0 !important;">Major</td>
                                                        <td class="text-center font-weight-bold" width="18%" style="padding:3px 0 !important;">Minor</td>
                                                    </tr>

                                                    <tr v-for="(check_point,i) in viewData.check_points" :key="i">

                                                        <td class="text-left" >{{ check_point.description }}</td>
                                                        <td class="text-center">{{ check_point.critical }}</td>
                                                        <td class="text-center" >{{ check_point.major }}</td>
                                                        <td class="text-center" >{{ check_point.minor }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td> <b>Total Defect(s)</b></td>
                                                        <td class="text-center">{{ viewData.nc_total_critical_pt }}</td>
                                                        <td class="text-center">{{ viewData.nc_total_major_pt }}</td>
                                                        <td class="text-center">{{ viewData.nc_total_minor_pt }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <br>
                                            <br>
                                            <table class="table table-borderless custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%" class="text-center">
                                                            <div style="width:70%;text-align:center;margin:0 auto;">
                                                                <p style="margin:0;"></p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">Store QS</p>
                                                            </div>
                                                        </td>
                                                        <td width="20%" class="text-center">
                                                            <div style="width:70%;text-align:center;margin:0 auto;">
                                                                <p style="margin:0;"></p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">Store Manager</p>
                                                            </div>
                                                        </td>
                                                        <td width="20%" class="text-center">
                                                            <div style="width:70%;text-align:center;margin:0 auto;">
                                                                <p style="margin:0;"></p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">Merchandise</p>
                                                            </div>
                                                        </td>
                                                        <td width="20%" class="text-center">
                                                            <div style="width:70%;text-align:center;margin:0 auto;">
                                                                <p style="margin:0;"></p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">QS/NOC Manager</p>
                                                            </div>
                                                        </td>
                                                        <td width="20%" class="text-center">
                                                            <div style="width:70%;text-align:center;margin:0 auto;">
                                                                <p style="margin:0;"></p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">GM (QA)</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- End :: Fabric Roll List -->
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
import Pagination from '../../Pagination.vue';
export default {
    name: "NonCountInspectionList",
    components:{
      Pagination
    },
    data() {
        return {
            url: window.location.origin,
            loader:true,
            formLoading:true,
            tableData:[],
            urldata:"",
            query: {
                challan_no: "",
                acc_code: "",
                from_date: "",
                to_date: "",
            },
            pagination: {
                current_page: 1
            },
            limit:25,
            per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],

            inspectionEditModal:false,
            viewModal:false,
            fields: {},
            errors: {},
            editIndex:'',
            barcode:'',
            challans:[],
            lots:[],
            rolls:[],
            viewData:{},
            sample_plan_list:[],
            columns: [
                { 'serial': 1, 'isVisible': true, 'isDisabled': false, 'key': 'serial', 'title': 'SL'},
                { 'serial': 2, 'isVisible': true, 'isDisabled': false, 'key': 'challan_no', 'title': 'Challan No.'},
                { 'serial': 3, 'isVisible': true, 'isDisabled': false, 'key': 'unit', 'title': 'Unit'},
                { 'serial': 4, 'isVisible': true, 'isDisabled': false, 'key': 'acc_code', 'title': 'Acc Code'},
                { 'serial': 5, 'isVisible': true, 'isDisabled': false, 'key': 'buyer', 'title': 'Buyer'},
                { 'serial': 6, 'isVisible': true, 'isDisabled': false, 'key': 'supplier', 'title': 'Supplier'},
                { 'serial': 7, 'isVisible': true, 'isDisabled': false, 'key': 'item', 'title': 'Item'},
                { 'serial': 8, 'isVisible': true, 'isDisabled': false, 'key': 'received_qty', 'title': 'Received Qty'},
                { 'serial': 9, 'isVisible': true, 'isDisabled': false, 'key': 'checked_qty', 'title': 'Checked Qty'},
                { 'serial': 10, 'isVisible': true, 'isDisabled': false, 'key': 'status', 'title': 'Status'},
                { 'serial': 11, 'isVisible': true, 'isDisabled': false, 'key': 'defect_qty', 'title': 'Defect Qty'},
                { 'serial': 12, 'isVisible': true, 'isDisabled': false, 'key': 'defect_percentage', 'title': 'Defect Percentage'},
                { 'serial': 13, 'isVisible': true, 'isDisabled': false, 'key': 'result', 'title': 'Result'},
                { 'serial': 14, 'isVisible': false, 'isDisabled': false, 'key': 'inspection_date', 'title': 'Inspection Date'},
                { 'serial': 15, 'isVisible': true, 'isDisabled': false, 'key': 'inspected_by', 'title': 'Inspected By'},
            ]
        };
    },
    created() {
        this.getData();
    },

    methods: {
        async updateInspectionDate(data) {
            await axios.patch(`/store_inventory/inspection/non-countable-inspection/${data.id}/update-inspection-date`, {
                'inspection_date': data.nc_inspection_date,
            })
                .then(res => {
                    if (res.status == 200) {
                        $.notify(res.data.message, res.data.status)
                        data.inspection_date_editing = false;
                    }
                })
                .catch(err => {
                    if (err && err.response && err.response.data) {
                        $.notify(err.response.data.message, 'error');
                    }
                });
        },
        resetColumnHide() {
            this.columns.map(item => {
                return item.isVisible = true
            });
        },
        getData() {
            this.loader = true;
            const query = $.param(this.query);
            const limit = this.limit ? this.limit : "All"
            axios
                .get("/store_inventory/inspection/non-countable-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query)
                .then(res => {
                    this.tableData = res.data.data;
                    if(res.data.meta)
                    {
                        this.pagination = res.data.meta;
                        this.urldata = "/store_inventory/inspection/non-countable-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query+'&excel=download';
                    }else{
                        this.urldata = "/store_inventory/inspection/non-countable-inspection-table-data?limit="+limit+"&"+ query+'&excel=download';
                        this.pagination = {};
                    }

                    this.loader = false;

                })
                .catch(e => {
                    console.log(e);
                });
        },
        reload() {
            this.query = {
                challan_no: "",
                acc_code: "",
                from_date: "",
                to_date: "",
            };
            this.pagination = {
                current_page: 1
            },
            this.limit = 25;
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
                if (
                    Date.parse(this.query.to_date) <
                    Date.parse(this.query.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/shipment-schedule.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },


        getInspectionData()
        {
            this.formLoading = true;
            this.fields = {};
            if(this.barcode.length >= 9)
            {
                axios
                .get(`/store_inventory/inspection/non-countable-inspection/${this.barcode}`)
                .then(res => {
                    if(res.data.type == 'success')
                    {
                        this.fields = res.data.inspection_data;
                        if(!this.fields.check_points.length)
                        {
                            this.fields.check_points.push({
                                id:'',
                                inspection_id: this.fields.inspection_id,
                                ins_acc_id: this.fields.id,
                                description:'',
                                critical:'',
                                major:'',
                                minor:'',
                            });
                        }
                        this.inspectionEditModal = true;
                        this.formLoading = false;
                    }else{
                        $.notify(res.data.message,res.data.type);
                    }

                })
                .catch(e => {
                    console.log(e);
                });
            }


        },
        addRow()
        {
            this.fields.check_points.push({
                id:'',
                inspection_id: this.fields.inspection_id,
                ins_acc_id: this.fields.id,
                description:'',
                critical:'',
                major:'',
                minor:'',
            });
        },
        removeRow(index) {
            if (this.fields.check_points.length > 1) {
                this.fields.check_points.splice(index, 1);
                this.calculate_critical_point();
                this.calculate_major_point();
                this.calculate_minor_point();
            }
        },
        save(){
            let self = this;
            let flag = true;
            if(!self.fields.sample_test_status && !self.fields.trim_card_test_status && !self.fields.light_box_test_status &&
                !self.fields.metal_detector_test_status && !self.fields.nickel_test_status
            ){
                flag = false;
                $.notify('Please check all the test!','error');
            }
            if(!self.fields.check_points[0].description){
                flag = false;
                $.notify('Please enter at least one comments!','error');
            }
            if(flag){
                axios
                .post(`/store_inventory/inspection/non-countable-inspection/store`,self.fields)
                .then(res => {
                    if(res.data.type == 'success')
                    {
                        self.getData();
                        self.barcode = '';
                        self.inspectionEditModal = false;
                        setTimeout(function () {
                            self.$refs.barcode.focus()
                        }, 400);
                    }
                    $.notify(res.data.message,res.data.type);
                })
                .catch(e => {
                    console.log(e);
                });
            }
        },
        showInspectionDetails(data)
        {
            this.viewData = {};
            this.sample_plan_list = [];
            axios
                .get(`/store_inventory/inspection/non-countable-inspection/${data.acc_code}`)
                .then((response) => {
                    this.viewData = response.data.inspection_data;
                    this.sample_plan_list = response.data.sample_plan_list;
                    this.viewModal = true;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });

        },

        setSampleTestValue(status)
        {
            this.fields.sample_test_status = status;
            this.setInspectionResult();
        },
        setTrimsCardTestValue(status)
        {
            this.fields.trim_card_test_status = status;
            this.setInspectionResult();
        },
        setLightBoxTestValue(status)
        {
            this.fields.light_box_test_status = status;
            this.setInspectionResult();
        },
        setMetalDetectorTestValue(status)
        {
            this.fields.metal_detector_test_status = status;
            this.setInspectionResult();
        },
        seNickelDetectorTestValue(status)
        {
            this.fields.nickel_test_status = status;
            this.setInspectionResult();
        },
        setInspectionResult()
        {
             if(this.fields.sample_test_status && this.fields.trim_card_test_status && this.fields.light_box_test_status &&
                this.fields.metal_detector_test_status && this.fields.nickel_test_status
            ){
                if(this.fields.sample_test_status !== 2 && this.fields.trim_card_test_status !== 2 && this.fields.light_box_test_status !== 2 &&
                    this.fields.metal_detector_test_status !== 2 && this.fields.nickel_test_status !== 2
                ){
                    this.fields.nc_inspection_result = 1;
                }else{
                    this.fields.nc_inspection_result = 2;
                }
            }else{
                this.fields.nc_inspection_result = '';
            }
        },
        setInspectionStage(stage)
        {
            this.fields.nc_inspection_stage = stage;
            this.fields.nc_checked_qty = Math.ceil(this.fields.receive_qty * (this.fields.nc_inspection_stage/100));
            this.fields.sample_test_status = '';
            this.fields.trim_card_test_status = '';
            this.fields.light_box_test_status = '';
            this.fields.metal_detector_test_status = '';
            this.fields.nickel_test_status = '';
        },
        setPointDefaultValue(check_point)
        {
            if(check_point.description)
            {
                check_point.critical = check_point.critical ? check_point.critical : 0;
                check_point.major = check_point.major ? check_point.major : 0;
                check_point.minor = check_point.minor ? check_point.minor : 0;
            }else{
                check_point.critical = 0;
                check_point.major = 0;
                check_point.minor = 0;
                this.calculate_critical_point();
                this.calculate_major_point();
                this.calculate_minor_point();
            }


        },
        calculate_critical_point()
        {
            let total_critical_pt = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                total_critical_pt += acc.critical ? parseInt(acc.critical) : 0;

            });
            this.fields.nc_total_critical_pt = total_critical_pt;
            this.calculate_total_point();
        },
        calculate_major_point()
        {
            let total_major_pt = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                total_major_pt += acc.major ? parseInt(acc.major) : 0;

            });
            this.fields.nc_total_major_pt = total_major_pt;
            this.calculate_total_point();
        },
        calculate_minor_point()
        {
            let total_minor_pt = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                total_minor_pt += acc.minor ? parseInt(acc.minor) : 0;

            });
            this.fields.nc_total_minor_pt = total_minor_pt;
            this.calculate_total_point();
        },

        calculate_total_point()
        {
            let critical_point  = this.fields.nc_total_critical_pt ? parseInt(this.fields.nc_total_critical_pt) : 0;
            let major_point     = this.fields.nc_total_major_pt ? parseInt(this.fields.nc_total_major_pt) : 0;
            let minor_point     = this.fields.nc_total_minor_pt ? parseInt(this.fields.nc_total_minor_pt) : 0;
            let total_piece     = critical_point + major_point + minor_point;
            this.fields.nc_defect_qty = total_piece;
            this.fields.nc_defect_percentage = total_piece > 0 ? parseFloat((total_piece / this.fields.nc_checked_qty) * 100).toFixed(2) : 0;

        },

        onSearchInvoice(search, loading) {
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/invoices?search_text=${search}`
                )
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
        printFunction()
        {
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store_inventory/non-countable.css",
                ],
            });
            print.render(document.getElementById("printarea"));
        },

    },
};
</script>
<style scoped>
.sticky_head{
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
  z-index: 999;
}
.heading-list{
    list-style:none;
    margin:0;
    padding:0;
}
.heading-list li:first-child {
    border-bottom:1px solid #dee2e6;
    color:white;
    font-weight:bold;
}
.heading-list li{
    color:white;
    font-weight:bold;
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
.right-modal-width-100{
    width:83% !important;
}
@media screen
  and (max-width: 1080px)  {
    .right-modal-width-100{
        width:100% !important;
    }

}
.btn-gp{
    display:flex;
    justify-content: center;
    align-items: center;
}
.btn-gp span{width:40px;}
.border-bootom-grey{
    border-bottom:1px solid #dee2e6;
}
.border-grey{
    border:1px solid #dee2e6;
}
</style>
