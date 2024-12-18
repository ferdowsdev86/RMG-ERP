<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info px-1">
                <div class="row">
                    <div class="col-md-1 pb-0 pl-4 pr-0" v-if="!loader">
                        <div class="form-group m-0 has-float-label select-search-group">
                            <v-select
                                v-model="limit"
                                :options="per_page_data" @input="getData()"
                            ></v-select>
                            <label for="po_id">Show</label>
                        </div>
                    </div>
                    <div class="col-md-8 pb-0" v-if="!loader">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="query.challan_no"
                                    id="challan_no"
                                    :filterable="false"
                                    @search="onSearchInvoice"
                                    @keyup.enter="getData()"
                                    :options="challans"
                                    label="label"
                                    :reduce="(challan) => challan.value"
                                    placeholder="Choose Challan No. ..."
                                ></v-select>
                                <label for="challan_no">Challan No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="query.roll_no" 
                                @keyup.enter="getData()" />
                                <label for="buyer">Roll No.</label>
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

                        <div class="col-sm-4 col-md-2">
                            <div class="form-group m-0 text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-outline-success btn-sm mr-3" title="Search"
                                    @click="getData()"
                                >
                                    <i class="fa fa-search"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm" title="Reset"
                                    @click="reload()"
                                >
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>

                        </div>
                    </div>
                    <div class="col-md-3 pb-0 pr-4" v-if="!loader">
                        <div class="icon-input col-md-4 p-0 float-right">
                            <input autofocus ref="barcode" class="form-control float-right" style="width: 220px" type="text"
                                v-model="barcode" @input="getfabricRollDataBySearch" @keyup="getfabricRollDataBySearch" placeholder="Search By Barcode..." />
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
                                    <th class="sticky_head text-center">SL</th>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'unit')].value" @keyup.enter="getData(1)" placeholder="Unit" style="background-color: rgb(255, 255, 255);width: 50px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center" style="white-space: nowrap;">Challan No.</td>

                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'pi_no')].value" @keyup.enter="getData(1)" placeholder="PI No" style="background-color: rgb(255, 255, 255);width: 100%;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'package')].value" @keyup.enter="getData(1)" placeholder="Pkg" style="background-color: rgb(255, 255, 255);width: 50px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'clr_name')].value" @keyup.enter="getData(1)" placeholder="Color" style="background-color: rgb(255, 255, 255);width: 100%;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'art_name')].value" @keyup.enter="getData(1)" placeholder="Article Name" style="background-color: rgb(255, 255, 255);width: 100%;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'lot_no')].value" @keyup.enter="getData(1)" placeholder="Lot No." style="background-color: rgb(255, 255, 255);width:50px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'sup_roll_no')].value" @keyup.enter="getData(1)" placeholder="Sup Roll No." style="background-color: rgb(255, 255, 255);width:100px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center" style="width: 100px;">Roll No.</td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'act_yds')].value" @keyup.enter="getData" placeholder="Yds" style="background-color: rgb(255, 255, 255);width: 80px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'inv_width')].value" @keyup.enter="getData(1)" placeholder="Inv Width" style="background-color: rgb(255, 255, 255);width: 80px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'act_width')].value" @keyup.enter="getData(1)" placeholder="Act. Width" style="background-color: rgb(255, 255, 255);width: 80px;" class="form-control">
                                    </td>
                                    <td class="sticky_head text-center">Total Point</td>
                                    <td class="sticky_head text-center">Point/100sq.yds</td>
                                    <td class="sticky_head text-center">
                                        <v-select
                                            class="style-chooser"
                                            v-model="columns[columns.findIndex(item => item.key == 'inspection_status_label')].value"
                                            id="status"
                                            :filterable="false"
                                            :options="[{ 'label': 'Done', 'value': 1 }, { 'label': 'Pending', 'value':  2 }]"
                                            label="label"
                                            :reduce="(status) => status.value"
                                            @input="getData(1)"
                                            placeholder="Status"
                                            style="min-width: 90px;"
                                        ></v-select>
                                    </td>
                                    <td class="sticky_head text-center">
                                        <v-select
                                            class="style-chooser"
                                            v-model="columns[columns.findIndex(item => item.key == 'result_label')].value"
                                            id="result_label"
                                            :filterable="false"
                                            :options="[{ 'label': 'Pass', 'value': 1 }, { 'label': 'Fail', 'value':  0 }, { 'label': 'Pending', 'value':  2 }]"
                                            label="label"
                                            :reduce="(result_label) => result_label.value"
                                            @input="getData(1)"
                                            placeholder="Result"
                                            style="min-width: 90px;"
                                        ></v-select>
                                    </td>
                                    <td class="sticky_head text-center">Inspection Date</td>
                                    <td class="sticky_head text-center">Inspected By</td>
                                    <td class="sticky_head text-center">Action</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="!tableData.length">
                                    <tr><td colspan="13" class="text-center">No Records</td></tr>
                                </template>
                                <template v-if="tableData.length">
                                    <tr v-for="(item,i) in tableData" :key="i">
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center" style="white-space: nowrap;">{{ item.unit }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.challan_no }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.pi_no }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.package }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.clr_name }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.art_name }}</td>
                                        <td class="text-center">{{ item.lot_no }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.sup_roll_no }}</td>
                                        <td class="text-center text-primary px-2" style="white-space: nowrap;"><span  @click="showInspectionDetails(item)" style="cursor: pointer;">{{ item.roll_no }}</span></td>
                                        <td class="text-center px-2">{{ item.fabric_length ?? 0 }}</td>
                                        <td class="text-center px-2">{{ item.inv_width }}</td>
                                        <td class="text-center px-2">{{ item.act_width }}</td>
                                        <td class="text-center px-2">{{ item.total_point }}</td>
                                        <td class="text-center px-2">{{ item.avg_point }}%</td>
                                        <td class="text-center px-2"  style="white-space: nowrap;" :class="parseInt(item.inspection_status) === 1 ? 'bg-success text-white' : ''">{{ item.inspection_status_label }}</td>
                                        <td class="text-center px-2" :class="item.result_bg"  style="white-space: nowrap;">{{ item.result_label }}</td>
                                        <td class="text-center px-2" style="white-space: nowrap;">{{ item.inspection_date }}</td>
                                        <td class="text-center px-2"  style="white-space: nowrap;">{{ item.name }}</td>
                                        <td class="text-center px-2">
                                            <button type="button" class="btn btn-primary btn-sm edit-btn" @click="getfabricRollData(item.roll_no)"><i class="las la-edit"></i></button>
                                        </td>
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


        <!-- Start :: Roll List Modal -->
        <div id="right_modal_item" v-if="fabricEditModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index:999;">
            <div class="modal-dialog modal-lg" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="fabricEditModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ fabricInputs.roll }} Fabric Defect Form</h5>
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
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="height:40px;verticle-align:top;border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;text-align:center;" colspan="4">
                                                        <b style="font-size:16px;">{{ fabricInputs.hr_unit_name }}</b>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Challan No.</b></td>
                                                        <td>{{ fabricInputs.challan_no }}</td>
                                                        <td><b>Invoice No.</b></td>
                                                        <td>{{ fabricInputs.inv_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ fabricInputs.sup_name }}</td>
                                                        <td><b>Buyer</b></td>
                                                        <td>{{ fabricInputs.b_shortname }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td>{{ fabricInputs.stl_no }}</td>
                                                        <td><b>Fabric Construction</b></td>
                                                        <td>{{ fabricInputs.construction }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Order No.</b></td>
                                                        <td>{{ fabricInputs.order_code }}</td>
                                                        <td><b>PO No</b></td>
                                                        <td>{{ fabricInputs.po_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Fabric Content</b></td>
                                                        <td colspan="3">{{ fabricInputs.stl_description }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Color</b></td>
                                                        <td>{{ fabricInputs.clr_name }}</td>
                                                        <td><b>Lot No</b></td>
                                                        <td class="text-right">{{ fabricInputs.lot_no }}</td>
                                                        <td><b>Roll No.</b></td>
                                                        <td class="text-right">{{ fabricInputs.roll_no }}</td>
                                                        <td><b>Sup Roll No.</b></td>
                                                        <td class="text-right">{{ fabricInputs.sup_roll_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><b>Invoice</b></td>
                                                        <td colspan="3" class="text-right">{{ fabricInputs.inv_yds }} y</td>
                                                        <td colspan="3" class="text-right">{{ fabricInputs.inv_width }} width</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><b>Actual</b></td>
                                                        <td colspan="3" class="text-right">{{ fabricInputs.fabric_length }} y</td>
                                                        <td colspan="3" class="text-right">{{ fabricInputs.act_width }} width</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="row mx-1">
                                                <div class="col-md-3 px-1">
                                                    <div class="form-group m-0 has-float-label  has-required">
                                                        <input
                                                            type="date"
                                                            v-model="fabricInputs.inspection_date"
                                                            class="form-control"
                                                            id="inspection_date"
                                                        />
                                                        <label for="inspection_date">Inspection Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 px-1">
                                                    <div class="form-group m-0 has-float-label has-required">
                                                        <input
                                                            type="text"
                                                            v-model="fabricInputs.fabric_length"
                                                            class="form-control"
                                                            id="fabric_length"
                                                        />
                                                        <label for="fabric_length">Fabric Length</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 px-1">
                                                    <div class="form-group m-0 has-float-label has-required">
                                                        <input
                                                            type="text"
                                                            v-model="fabricInputs.fabric_width_first"
                                                            class="form-control"
                                                            id="fabric_width_first"
                                                        />
                                                        <label for="fabric_width_first">Width First</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 px-1">
                                                    <div class="form-group m-0 has-float-label has-required">
                                                        <input
                                                            type="text"
                                                            v-model="fabricInputs.fabric_width_middle"
                                                            class="form-control"
                                                            id="fabric_width_middle"
                                                        />
                                                        <label for="fabric_width_middle">Width Middle</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 px-1">
                                                    <div class="form-group m-0 has-float-label has-required">
                                                        <input
                                                            type="text"
                                                            v-model="fabricInputs.fabric_width_last"
                                                            class="form-control"
                                                            id="fabric_width_last"
                                                        />
                                                        <label for="fabric_width_last">Width Last</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Start :: Fabric Roll List -->
                                        <div class="col-md-12 pt-0"  style="min-height:60vh;">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td class="sticky_head text-left bg-primary text-white font-weight-bold" width="24%">Defect Point</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>0-3"</li><li>1p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>3-6"</li><li>2p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>6-9"</li><li>3p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>9-A"</li><li>4p</li></ul></td>
                                                    </tr>

                                                    <tr v-for="(fabric_defect,i) in fabricInputs.defect_points" :key="i">
                                                        <td class="text-left" style="padding: 20px 10px;">
                                                            {{ fabric_defect.defect_name }}
                                                        </td>
                                                        <td class="text-center" :class="parseInt(fabric_defect.first_point) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-outline-danger btn-sm" @click="fabric_defect.first_point--;calculate_first_point()" :disabled="parseInt(fabric_defect.first_point) === 0 ? true : false"><i class="fa fa-chevron-down"></i></button>
                                                                <!-- <input type="text" :id="`1p_${i}`" class="form-control text-center bg-white" v-model="fabric_defect.first_point" min="0" style="border:0;" readonly> -->
                                                                <span>{{ fabric_defect.first_point }}</span>
                                                                <button type="button" class="btn btn-outline-success btn-sm" @click="fabric_defect.first_point++;calculate_first_point()"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(fabric_defect.second_point) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-outline-danger btn-sm" @click="fabric_defect.second_point--;calculate_second_point()" :disabled="parseInt(fabric_defect.second_point) === 0 ? true : false"><i class="fa fa-chevron-down"></i></button>
                                                                <!-- <input type="text" :id="`2p_${i}`" class="form-control text-center bg-white" v-model="fabric_defect.second_point" min="0" style="border:0;" readonly> -->
                                                                <span>{{ fabric_defect.second_point }}</span>
                                                                <button type="button" class="btn btn-outline-success btn-sm" @click="fabric_defect.second_point++;calculate_second_point()"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(fabric_defect.third_point) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-outline-danger btn-sm" @click="fabric_defect.third_point--;calculate_third_point()" :disabled="parseInt(fabric_defect.third_point) === 0 ? true : false"><i class="fa fa-chevron-down"></i></button>
                                                                <!-- <input type="text" :id="`3p_${i}`" class="form-control text-center bg-white" v-model="fabric_defect.third_point" min="0" style="border:0;" readonly> -->
                                                                <span>{{ fabric_defect.third_point }}</span>
                                                                <button type="button" class="btn btn-outline-success btn-sm" @click="fabric_defect.third_point++;calculate_third_point()"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(fabric_defect.fourth_point) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-outline-danger btn-sm" @click="fabric_defect.fourth_point--;calculate_fourth_point()" :disabled="parseInt(fabric_defect.fourth_point) === 0 ? true : false"><i class="fa fa-chevron-down"></i></button>
                                                                <!-- <input type="text" :id="`4p_${i}`" class="form-control text-center bg-white" v-model="fabric_defect.fourth_point" min="0" style="border:0;" readonly> -->
                                                                <span>{{ fabric_defect.fourth_point }}</span>
                                                                <button type="button" class="btn btn-outline-success btn-sm" @click="fabric_defect.fourth_point++;calculate_fourth_point()"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Sub Total</b></td>
                                                        <td class="text-center">{{ fabricInputs.total_first_pt }}</td>
                                                        <td class="text-center">{{ fabricInputs.total_second_pt }}</td>
                                                        <td class="text-center">{{ fabricInputs.total_third_pt }}</td>
                                                        <td class="text-center">{{ fabricInputs.total_fourth_pt }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Point</b></td>
                                                        <td colspan="4" class="text-center">{{ fabricInputs.total_point }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Point/100sq.yds</b></td>
                                                        <td  class="text-center" colspan="4">{{ fabricInputs.avg_point }}%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- End :: Fabric Roll List -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="fabricEditModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                                <button :disabled="btnDisable" type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()">
                               <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i> <i v-else class="fa fa-check-circle"></i> Confirm &amp; Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Roll List Modal -->

         <!-- Start :: View Modal -->
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index:999;">
            <div class="modal-dialog modal-lg" role="document"  style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ fabricInputs.roll }} Fabric Defect Form</h5>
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
                                                        <td style="height:40px;vertical-align: top;border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;text-align:center;" colspan="4">
                                                        <b style="font-size:16px;">{{ viewData.hr_unit_name }}</b>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Challan No.</b></td>
                                                        <td>{{ viewData.challan_no }}</td>
                                                        <td><b>Invoice No.</b></td>
                                                        <td>{{ viewData.inv_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ viewData.sup_name }}</td>
                                                        <td><b>Buyer</b></td>
                                                        <td>{{ viewData.b_shortname }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td>{{ viewData.stl_no }}</td>
                                                        <td><b>Fabric Construction</b></td>
                                                        <td>{{ viewData.construction }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Order No.</b></td>
                                                        <td>{{ viewData.order_code }}</td>
                                                        <td><b>PO</b></td>
                                                        <td>{{ viewData.po_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Fabric Content</b></td>
                                                        <td colspan="3">{{ viewData.stl_description }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Color</b></td>
                                                        <td>{{ viewData.clr_name }}</td>
                                                        <td><b>Lot No</b></td>
                                                        <td class="text-right">{{ viewData.lot_no }}</td>
                                                        <td><b>Roll No.</b></td>
                                                        <td class="text-right">{{ viewData.roll_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><b>Invoice</b></td>
                                                        <td colspan="2" class="text-right">{{ viewData.inv_yds }} y</td>
                                                        <td colspan="2" class="text-right">{{ viewData.inv_width }}<i v-if="viewData.inv_width">"</i> width</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><b>Actual</b></td>
                                                        <td colspan="2" class="text-right">{{ viewData.act_yds != 0 ? viewData.act_yds : viewData.fabric_length }} y</td>
                                                        <td colspan="2" class="text-right">{{ viewData.act_width }}<i v-if="viewData.act_width">"</i> width</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Inspection Date</b></td>
                                                        <td class="text-right">{{ viewData.inspection_date }}</td>
                                                        <td><b>Fabric Length</b></td>
                                                        <td class="text-right">{{ viewData.fabric_length }}</td>
                                                        <td><b>Result</b></td>
                                                        <td class="text-right">{{ viewData.result_label }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Start :: Fabric Roll List -->
                                        <div class="col-md-12 pt-0"  style="min-height:60vh;">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td class="sticky_head text-left bg-primary text-white font-weight-bold" width="24%">Defect Point</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>0-3"</li><li>1p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>3-6"</li><li>2p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>6-9"</li><li>3p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="19%" style="padding:3px 0 !important;"><ul class="heading-list"><li>9-A"</li><li>4p</li></ul></td>
                                                    </tr>

                                                    <tr v-for="(fabric_defect,i) in viewData.defect_points" :key="i">
                                                        <td class="text-left">
                                                            {{ fabric_defect.defect_name }}
                                                        </td>
                                                        <td class="text-center">{{ parseInt(fabric_defect.first_point) !== 0 ? fabric_defect.first_point : '' }}</td>
                                                        <td class="text-center">{{ parseInt(fabric_defect.second_point) !== 0 ? fabric_defect.second_point : '' }}</td>
                                                        <td class="text-center">{{ parseInt(fabric_defect.third_point) !== 0 ? fabric_defect.third_point : '' }}</td>
                                                        <td class="text-center">{{ parseInt(fabric_defect.fourth_point) !== 0 ? fabric_defect.fourth_point : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Sub Total</b></td>
                                                        <td class="text-center">{{ parseInt(viewData.total_first_pt) !== 0 ? viewData.total_first_pt : '' }}</td>
                                                        <td class="text-center">{{ parseInt(viewData.total_second_pt) !== 0 ? viewData.total_second_pt : '' }}</td>
                                                        <td class="text-center">{{ parseInt(viewData.total_third_pt) !== 0 ? viewData.total_third_pt : '' }}</td>
                                                        <td class="text-center">{{ parseInt(viewData.total_fourth_pt) !== 0 ? viewData.total_fourth_pt : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Point</b></td>
                                                        <td colspan="4" class="text-center">{{ viewData.total_point }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Point/100sq.yds</b></td>
                                                        <td  class="text-center" colspan="4">{{ viewData.avg_point }}%</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td width="15%"><b>Comment</b></td>
                                                        <td><b>:</b> {{ viewData.comment }}</td>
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
import { http } from "@/http";

export default {
    name: "FourPointInspectionList",
    components:{
      Pagination
    },
    data() {
        return {
            url: window.location.origin,
            loader:true,
            formLoading:true,
            btnDisable:false,
            btnLoader:false,
            tableData:[],
            urldata:"",
            query: {
                challan_no: "",
                roll_no: "",
                from_date: "",
                to_date: "",
            },
            pagination: {
                current_page: 1
            },
            limit:15,
            per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],

            fabricEditModal:false,
            rollListModal:false,
            viewModal:false,
            fabricInputs: {},
            errors: {},
            editIndex:'',
            barcode:'',
            challans:[],
            lots:[],
            rolls:[],
            viewData:{},
            columns: [
                { 'key': 'unit', 'title': "Unit", 'value': null, },
                { 'key': 'pi_no', 'title': "PI NO.", 'value': null, },
                { 'key': 'package', 'title': "Package", 'value': null, },
                { 'key': 'clr_name', 'title': "Color", 'value': null, },
                { 'key': 'art_name', 'title': "Article", 'value': null, },
                { 'key': 'lot_no', 'title': "Lot No.", 'value': null, },
                { 'key': 'sup_roll_no', 'title': "Sup Roll No.", 'value': null, },
                { 'key': 'act_yds', 'title': "Yds", 'value': null, },
                { 'key': 'inv_width', 'title': "Inv Width", 'value': null, },
                { 'key': 'act_width', 'title': "Act. Width", 'value': null, },
                { 'key': 'inspection_status_label', 'title': "Status", 'value': null, },
                { 'key': 'result_label', 'title': "Result", 'value': null, }
            ],
        };
    },
    created() {
        this.getData();
    },

    methods: {
        getData(page = this.pagination.current_page) {
            this.loader = true;
            const query = $.param(this.query);
            let filterNotNull = this.columns.filter(item => item.value != null);
            let filter = {};
            filterNotNull.map(item => {
                filter[item.key] = item.value;
            });
            filter = $.param(filter);
            const limit = this.limit ? this.limit : "All"
            axios
                .get("/store_inventory/inspection/four-point-inspection-table-data?page=" + page + "&limit="+limit+"&"+ query+"&"+filter)
                .then(res => {
                    this.tableData = res.data.data;
                    if(res.data.meta)
                    {
                        this.pagination = res.data.meta;
                        this.urldata = "/store_inventory/inspection/four-point-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query+'&excel=download';
                    }else{
                        this.urldata = "/store_inventory/inspection/four-point-inspection-table-data?limit="+limit+"&"+ query+'&excel=download';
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
                roll_no: "",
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

        getfabricRollDataBySearch() {
            this.getfabricRollData(this.barcode);
        },

        getfabricRollData(barcode)
        {
            this.formLoading = true;
            this.fabricInputs = {};
            if(barcode.length >= 9)
            {
                axios
                .get(`/store_inventory/inspection/four-point-inspection/fabric-roll/${barcode}`)
                .then(res => {
                    if(res.data.type == 'success')
                    {
                        this.fabricInputs = res.data.inspection_fabrics;
                        this.fabricEditModal = true;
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
        save() {
            if(this.btnDisable)
            {
                return;
            }
            let flag = true;
            if(!this.fabricInputs.fabric_length) {
                flag = false;
                $.notify('Fabric length is required','error');
            }
            if(!this.fabricInputs.fabric_width_first) {
                flag = false;
                $.notify('Fabric first width is required','error');
            }
            if(!this.fabricInputs.fabric_width_middle) {
                flag = false;
                $.notify('Fabric middle width is required','error');
            }
            if(!this.fabricInputs.fabric_width_last) {
                flag = false;
                $.notify('Fabric last width is required','error');
            }
            if(!this.fabricInputs.inspection_date) {
                flag = false;
                $.notify('Inspection date is required','error');
            }
            if(!parseInt(this.fabricInputs.total_point) > 0) {
                flag = false;
                $.notify('Please add at least one defect point','error');
            }

            if(flag) {
                this.btnDisable = this.btnLoader =true;
                http
                .post(`/store_inventory/inspection/four-point-inspection/store`, this.fabricInputs)
                .then(res => {
                    this.btnDisable = this.btnLoader =false;
                    if(res.data.type == 'success') {
                        this.getData();
                        this.barcode = '';
                        this.fabricEditModal = false;
                        setTimeout(function () {
                            this.$refs.barcode.focus()
                        }, 400);
                    }

                    $.notify(res.data.message,res.data.type);
                })
                .catch(e => {
                    console.log(e);
                })
                .finally(() => {
                    this.btnDisable = this.btnLoader =false;
                });
            }
        },
        showInspectionDetails(fabric)
        {
            this.viewData = {};
            http
                .get(`/store_inventory/inspection/four-point-inspection/fabric-roll/${fabric.roll_no}`)
                .then((response) => {
                    this.viewData = response.data.inspection_fabrics;
                    this.viewModal = true;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });

        },

        calculate_first_point()
        {
            let total_first_pt = 0;
            Object.values(this.fabricInputs.defect_points).forEach((fabric) => {
                total_first_pt += fabric.first_point ? parseInt(fabric.first_point) : 0;
            });
            this.fabricInputs.total_first_pt = total_first_pt;
            this.calculate_total_point();
        },
        calculate_second_point()
        {
            let total_second_pt = 0;
            Object.values(this.fabricInputs.defect_points).forEach((fabric) => {
                total_second_pt += fabric.second_point ? parseInt(fabric.second_point) : 0;
            });
            this.fabricInputs.total_second_pt = total_second_pt * 2;
            this.calculate_total_point();
        },
        calculate_third_point()
        {
            let total_third_pt = 0;
            Object.values(this.fabricInputs.defect_points).forEach((fabric) => {
                total_third_pt += fabric.third_point ? parseInt(fabric.third_point) : 0;
            });
            this.fabricInputs.total_third_pt = total_third_pt * 3;
            this.calculate_total_point();
        },
        calculate_fourth_point()
        {
            let total_fourth_pt = 0;
            Object.values(this.fabricInputs.defect_points).forEach((fabric) => {
                total_fourth_pt += fabric.fourth_point ? parseInt(fabric.fourth_point) : 0;
            });
            this.fabricInputs.total_fourth_pt = total_fourth_pt * 4;
            this.calculate_total_point();
        },
        calculate_total_point()
        {
            let first_point                 = this.fabricInputs.total_first_pt ? parseInt(this.fabricInputs.total_first_pt) : 0;
            let second_point                = this.fabricInputs.total_second_pt ? parseInt(this.fabricInputs.total_second_pt) : 0;
            let third_point                 = this.fabricInputs.total_third_pt ? parseInt(this.fabricInputs.total_third_pt) : 0;
            let fourth_point                = this.fabricInputs.total_fourth_pt ? parseInt(this.fabricInputs.total_fourth_pt) : 0;
            let actual_yds                  = this.fabricInputs.act_yds ? parseFloat(this.fabricInputs.act_yds) : 0;
            let actual_width                = this.fabricInputs.act_width ? parseFloat(this.fabricInputs.act_width) : 0;
            let fabric_length               = this.fabricInputs.fabric_length ? parseFloat(this.fabricInputs.fabric_length) : 0;
            let fabric_width_first          = this.fabricInputs.fabric_width_first ? parseFloat(this.fabricInputs.fabric_width_first) : 0;
            let fabric_width_middle         = this.fabricInputs.fabric_width_middle ? parseFloat(this.fabricInputs.fabric_width_middle) : 0;
            let fabric_width_last           = this.fabricInputs.fabric_width_last ? parseFloat(this.fabricInputs.fabric_width_last) : 0;
            this.fabricInputs.fabric_width                = Math.min(fabric_width_first,fabric_width_middle,fabric_width_last);
            let fabric_length_x_width       = fabric_length > 0 && this.fabricInputs.fabric_width > 0 ?  fabric_length*this.fabricInputs.fabric_width : 0;
            this.fabricInputs.total_point   = first_point + second_point + third_point + fourth_point;
            this.fabricInputs.avg_point     = fabric_length_x_width > 0 ?  parseFloat((this.fabricInputs.total_point * 3600)/(fabric_length_x_width)).toFixed(2) : 0;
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
.edit-btn{
    width: 25px !important;
    height: 25px !important;
    padding: 0px !important;
    box-sizing: border-box !important;
}
</style>
