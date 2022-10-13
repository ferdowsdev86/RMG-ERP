<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="panel panel-info">
                            <div class="panel-body pb-0">
                                <div class="row">

                                    <div class="col-sm-3 px-1">
                                        <!-- Start :: Brand Select Box -->
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select
                                                v-model="query.unit"
                                                multiple id="unit"
                                                :options="attributes.units"
                                                label="hr_unit_short_name"
                                                :reduce="(unit) => unit.hr_unit_id"
                                                placeholder="Choose Unit..."
                                            ></v-select>
                                            <label for="unit">Unit</label>
                                        </div>
                                        <!-- End :: Brand Select Box -->
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select
                                                v-model="query.buyer"
                                                multiple
                                                :options="attributes.buyers"
                                                label="b_name"
                                                :reduce="(buyer) => buyer.b_id"
                                                placeholder="Choose Buyer..."
                                            ></v-select>
                                            <label for="buyer">Buyer</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <!-- Start :: Brand Select Box -->
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select
                                                v-model="query.brand"
                                                multiple
                                                :options="attributes.brands"
                                                label="br_name"
                                                :reduce="(brand) => brand.br_id"
                                                placeholder="Choose Brand..."
                                            ></v-select>
                                            <label for="brand">Brand</label>
                                        </div>
                                        <!-- End :: Brand Select Box -->
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <!-- Start :: Style Select Box -->
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select
                                                v-model="query.style"
                                                multiple
                                                :options="attributes.styles"
                                                label="stl_no"
                                                :reduce="(style) => style.stl_id"
                                                placeholder="Choose Style..."
                                            ></v-select>
                                            <label for="style">Style</label>
                                        </div>
                                        <!-- End :: Style Select Box -->
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <!-- Start :: Order Select Box -->
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select
                                                v-model="query.order" multiple
                                                :options="attributes.orders"
                                                label="order_code"
                                                :reduce="(order) => order.order_id"
                                                placeholder="Choose Order..."
                                            ></v-select>
                                            <label for="order">Order</label>
                                        </div>
                                        <!-- End :: Order Select Box -->
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <!-- Start :: PO Number Input Box -->
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select
                                                v-model="query.po_id" multiple
                                                :options="attributes.po_list"
                                                label="po_no"
                                                :reduce="(po) => po.po_id"
                                                placeholder="Choose PO..."
                                            ></v-select>
                                            <label for="po_id">PO No.</label>
                                        </div>
                                        <!-- End :: PO Number Input Box -->
                                    </div>
                                    <div class="col-md-4 px-1">
                                        <div class="row">
                                            <div class="col-md-4 pl-3 pt-1">
                                                <div class="form-inline m-0">
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input
                                                            type="radio"
                                                            id="form-week"
                                                            class="date_type custom-control-input"
                                                            v-model="query.date_type"
                                                            value="week"
                                                            checked/>
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-week">
                                                            Week
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input
                                                            type="radio"
                                                            id="form-range"
                                                            class="date_type custom-control-input"
                                                            v-model="query.date_type"
                                                            value="range"
                                                        />
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-range"
                                                        >
                                                            Range
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8 p-0">
                                                <div class="col-md-12 px-0" v-if="query.date_type === 'week'">
                                                    <div class="form-group m-0 has-float-label"
                                                        >
                                                        <input type="week" id="week"
                                                            v-model="query.week"
                                                            placeholder="Enter week"
                                                            required="required"
                                                            autocomplete="off"
                                                            class="form-control"
                                                        />
                                                        <label for="week">Week</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 px-0" id="range-form" v-if="query.date_type === 'range'">
                                                    <div class="row">
                                                        <div class="col-md-6">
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
                                                                <label for="from_date">From Delivery Date</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pl-2">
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
                                                                <label for="to_date">To Delivery Date</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                            </div>
                                        
                                        </div>
                                        
                                        
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="form-group m-0 text-center pull-right">
                                            <button
                                                type="button"
                                                class="btn btn-success mr-3" title="Search"
                                                @click="getData()"
                                            >
                                                <i class="fa fa-search"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-danger" title="Reset"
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
                </div>
            </div>
        </div>
        <br>
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row">
                    <div class="col-md-6" v-if="!loader">
                         <div class="col-md-2 px-1">
                            <!-- Start :: PO Number Input Box -->
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="limit"
                                    :options="per_page_data" @input="getData()"
                                ></v-select>
                                <label for="po_id">Show</label>
                            </div>
                            <!-- End :: PO Number Input Box -->
                        </div>
                    </div>
                    <div class="col-md-6" v-if="!loader">
                        <button
                            type="button"
                            class="btn btn-md btn-primary hidden-print mr-3"
                            @click="printReport"
                            data-toggle="tooltip"
                            data-placement="top"
                            title=""
                            data-original-title="Print Report"
                            style="font-size: 14px; position: absolute; top: 12px; right: 80px"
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
                            style="position: absolute; right: 28px; top: 12px"
                            ><i class="fa fa-file-excel-o"></i
                        ></a>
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
                                    <td class="sticky_head text-center">Challan No.</td>
                                    <td class="sticky_head text-center">Color</td>
                                    <td class="sticky_head text-center">Lot No.</td>
                                    <td class="sticky_head text-center">Roll</td>
                                    <td class="sticky_head text-center">Yds</td>
                                    <td class="sticky_head text-center">Inv Width</td>
                                    <td class="sticky_head text-center">Act. Width</td>
                                    <td class="sticky_head text-center">Total Point</td>
                                    <td class="sticky_head text-center">Point/100sq.yds</td>
                                    <td class="sticky_head text-center">Status</td>
                                    <td class="sticky_head text-center">Ispection Date</td>
                                    <td class="sticky_head text-center">Ispected By</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="!tableData.length">
                                    <tr><td colspan="13" class="text-center">No Records</td></tr>
                                </template>
                                <template v-if="tableData.length">
                                    <tr v-for="(item,i) in tableData" :key="i">
                                        <!-- <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ item.chllan_no }}</td>
                                        <td class="text-center">{{ item.clr_name }}</td>
                                        <td class="text-center">{{ item. }}</td>
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ i+1 }}</td> -->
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
         <div id="right_modal_item" v-if="rollListModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="rollListModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ inspection_master.challan_no }} Fabric Inspection</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" v-if="loading">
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
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr><td style="height:40px;verticle-align:top;border:0;text-align:center;" colspan="4"><b style="font-size:16px;">{{ inspection_master.unit_name }}</b></td></tr>
                                                    <tr>
                                                        <td><b>Challan No.</b></td>
                                                        <td><b>: </b>{{ inspection_master.challan_no }}</td>
                                                        <td><b>Invoice No.</b></td>
                                                        <td><b>: </b>{{ inspection_master.invoice_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Mill</b></td>
                                                        <td><b>: </b>{{ inspection_master.supplier }}</td>
                                                        <td><b>Buyer</b></td>
                                                        <td><b>: </b>{{ inspection_master.buyer }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td><b>: </b>{{ inspection_master.style }}</td>
                                                        <td><b>Fabric Construction</b></td>
                                                        <td><b>: </b>{{ inspection_master.fabric_construction }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Fabric Content</b></td>
                                                        <td><b>: </b>{{ inspection_master.fabric_content }}</td>
                                                        <td><b>Finishing Width</b></td>
                                                        <td><b>: </b>{{ inspection_master.finishing_width }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Finishing Weight</b></td>
                                                        <td><b>: </b>{{ inspection_master.finishing_weight }}</td>
                                                        <td><b>Total Rolls</b></td>
                                                        <td><b>: </b>{{ inspection_master.total_rolls }} Rolls</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Yds</b></td>
                                                        <td><b>: </b>{{ inspection_master.total_yds }} {{ inspection_master.uom }}</td>
                                                        <td><b>Sample Roll</b></td>
                                                        <td><b>: </b>{{ inspection_master.sample_roll }} Rolls, {{ inspection_master.sample_yds }} {{ inspection_master.uom }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Start :: Fabric Roll List -->
                                        <div class="col-md-12 table-responsive pt-0" style="height:60vh;">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr class="bg-primary text-white">
                                                        <td class="sticky_head text-center">Sl</td>
                                                        <td class="sticky_head text-center">Color</td>
                                                        <td class="sticky_head text-center">Lot No.</td>
                                                        <td class="sticky_head text-center">Roll</td>
                                                        <td class="sticky_head text-center">Yds</td>
                                                        <td class="sticky_head text-center">Inv Width</td>
                                                        <td class="sticky_head text-center">Act. Width</td>
                                                        <td class="sticky_head text-center">Total Point</td>
                                                        <td class="sticky_head text-center">Point/100sq.yds</td>
                                                        <td class="sticky_head text-center">Status</td>
                                                        <td class="sticky_head text-center">Res. Person</td>
                                                        <td class="sticky_head text-center">Action</td>
                                                    </tr>

                                                    <tr v-for="(fabric,i) in inspection_master.fabric_roll_list" :key="i">
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td class="text-center">{{ fabric.clr_name }}</td>
                                                        <td class="text-center">{{ fabric.lot_no }}</td>
                                                        <td class="text-center">{{ fabric.roll_no }}</td>
                                                        <td class="text-center">{{ fabric.act_yds }}</td>
                                                        <td class="text-center">{{ fabric.inv_width }}</td>
                                                        <td class="text-center">{{ fabric.act_width }}</td>
                                                        <td class="text-center">{{ fabric.total_point }}</td>
                                                        <td class="text-center">{{ fabric.avg_point }}</td>
                                                        <td class="text-center">{{ fabric.lock_status_text }}</td>
                                                        <td class="text-center">{{ fabric.name }}</td>
                                                        <td class="text-center">
                                                            <template  v-if="parseInt(fabric.lock_status) !== 2">
                                                                <template>
                                                                    
                                                                </template>
                                                                <button v-if="parseInt(fabric.lock_by) !== 2" type="button" class="btn btn-xs btn-primary text-white"
                                                                @click="editFabricRollData(fabric,i)" title="Edit Data"><i class="fa fa-edit"></i></button>
                                                            </template>
                                                            
                                                            <button v-if="parseInt(fabric.lock_status) !== 0" type="button" class="btn btn-xs btn-warning text-white"
                                                                @click="viewFabricRollData(fabric,i)" title="Edit Data"><i class="fa fa-eye"></i></button>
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
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="rollListModal = false"><i class="las la-times"></i> Close</button>
                                <!-- <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }} -->
                            </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Roll List Modal -->

        <!-- Start :: Roll List Modal -->
         <div id="right_modal_item" v-if="fabricEditModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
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
                                    <div class="row" v-if="loading">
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
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td width="30%"><b>Color</b></td>
                                                        <td width="70%" colspan="2">{{ fabricInputs.clr_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Lot No</b></td>
                                                        <td colspan="2" class="text-center">{{ fabricInputs.lot_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Roll</b></td>
                                                        <td colspan="2" class="text-center">{{ fabricInputs.roll_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Invoice</b></td>
                                                        <td class="text-right">{{ fabricInputs.inv_yds }} y</td>
                                                        <td class="text-right">{{ fabricInputs.inv_width }} width</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Actual</b></td>
                                                        <td class="text-right">{{ fabricInputs.act_yds }} y</td>
                                                        <td class="text-right">{{ fabricInputs.act_width }} width</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Start :: Fabric Roll List -->
                                        <div class="col-md-12 pt-0"  style="min-height:60vh;">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td class="sticky_head text-left bg-primary text-white font-weight-bold" width="40%">Defect Point</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>0-3"</li><li>1p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>3-6"</li><li>2p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>6-9"</li><li>3p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>9-A"</li><li>4p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold">Action</td>
                                                    </tr>

                                                    <tr v-for="(fabric_defect,i) in fabricInputs.defects" :key="i">
                                                        <td class="text-center">
                                                            <v-select :id="`defect_point_id_${i}`"  class="select-data" v-model="fabric_defect.defect_point_id"
                                                            :options="defect_points"
                                                            label="name" :reduce="(df) => df.id"
                                                            placeholder="Choose Defect Point ..."
                                                        ></v-select>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`1p_${i}`" class="form-control text-center" v-model="fabric_defect.first_point" min="0" @keyup="sum_first_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`2p_${i}`" class="form-control text-center" v-model="fabric_defect.second_point" min="0" @keyup="sum_second_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`3p_${i}`" class="form-control text-center" v-model="fabric_defect.third_point" min="0" @keyup="sum_third_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`4p_${i}`" class="form-control text-center" v-model="fabric_defect.fourth_point" min="0" @keyup="sum_fourth_point(fabric_defect)">
                                                        </td>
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
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Point</b></td>
                                                        <td colspan="4" class="text-center">{{ inspection_master.total_point }}</td>
                                                        <td class="text-center" rowspan="2">
                                                            <button type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Add More"
                                                            data-original-title="Add More"
                                                            class="btn btn-xs btn-success text-white" @click="
                                                                addRow()
                                                            ">
                                                            <i class="ace-icon fa fa-plus-circle">
                                                            </i>
                                                        </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Point/100sq.yds</b></td>
                                                        <td  class="text-center" colspan="4">{{ inspection_master.avg_point }}%</td>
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
                                 <button type="button" id="splTrackDone" class="btn btn-warning btn-sm text-white" @click="save(1)">
                                <i class="fa fa-file-o"></i> Save To Draft</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save(2)">
                                <i class="fa fa-check-circle"></i> Confirm &amp; Save</button>
                               
                            
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Roll List Modal -->

    </div>
</template>
<script>
import Pagination from '../../Pagination.vue';
export default {
    name: "FourPointInspectionList",
    components:{
      Pagination
    },
    props:['attributes'],
    data() {
        return {
            url: window.location.origin,
            loader:true,
            tableData:[],
            urldata:"",
            query: {
                challan_no: [],
                roll_no: [],
                lot_no: [],
                from_date: "",
                to_date: "",
            },
            pagination: {
                current_page: 1
            },
            limit:25,
            per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],

            fabricEditModal:false,
            fabricInputs: {},
            errors: {},
            editIndex:'',
            defect_points:[]
        };
    },
    created() {
        this.getData();
    },

    methods: {
        getData() {
            this.loader = true;
            const query = $.param(this.query);
            const limit = this.limit ? this.limit : "All"
            axios
                .get("/store_inventory/inspection/four-point-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query)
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
                challan_no: [],
                roll_no: [],
                lot_no: [],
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


        editFabricRollData(fabric,index)
        {
            this.editFabricIndex = index;
            this.fabricInputs = fabric;
            this.fabricEditModal = true;

        },
        viewFabricRollData(fabric,index)
        {
            this.editFabricIndex = index;
            this.fabricInputs = fabric;
            this.fabricEditModal = true;

        },
        addRow()
        {
            const fabric = this.fabricInputs.defects[0];
            this.fabricInputs.defects.push({
                    id: '',
                    inspection_id: fabric.inspection_id, 
                    ins_fab_id: fabric.ins_fab_id, 
                    defect_point_id: '', 
                    first_point: 0, 
                    second_point: 0, 
                    third_point: 0, 
                    fourth_point: 0
                });
        },
        removeRow(index) {
            if (this.fabricInputs.defects.length > 1) {
                this.fabricInputs.defects.splice(index, 1);
            }
        },
        sum_first_point(fabric_defect)
        {

        },
        sum_second_point(fabric_defect)
        {

        },
        sum_third_point(fabric_defect)
        {

        },
        sum_fourth_point(fabric_defect)
        {

        },


    },
};
</script>
<style>
.sticky_head{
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
  z-index: 999999999;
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
</style>
