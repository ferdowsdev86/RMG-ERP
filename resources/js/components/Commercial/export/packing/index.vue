<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-3">
                        <div class="form-group has-required has-float-label">
                            <v-select id="unit" class="select-data" v-model="inputField.unit"
                                :options="Object.values(resultData.unit)" label="hr_unit_short_name" :reduce="(hr_unit_short_name) => hr_unit_short_name.hr_unit_id" @input="po_data=[]" placeholder="Select Unit..."></v-select>
                            <label for="unit">Unit</label>
                        </div>
                        <div class="form-group has-float-label">
                            <v-select class="select-data" v-model="inputField.packing_type" :options="[
                                { label: 'Initial', value: 1 },
                                { label: 'Shortage', value: 2 },
                                { label: 'All', value: 3 },
                            ]" label="label" :reduce="(label) => label.value"
                                placeholder="Choose Packing Type..."></v-select>

                            <label for="packing_type">Packing Type</label>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group has-required has-float-label">
                            <v-select id="buyer" class="select-data" v-model="inputField.buyer"
                                :options="Object.values(resultData.buyer)" label="b_name"
                                :reduce="(b_name) => b_name.b_id" @input="po_data=[]" placeholder="Select Buyer..."></v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex" style="
                                justify-content: space-evenly;
                                margin-top: 5px;
                            ">
                            <div class="custom-control custom-radio">
                                <input type="radio" id="form-week" class="date_type custom-control-input"
                                    v-model="inputField.date_type" value="week" checked />
                                <label class="custom-control-label cursor-pointer" for="form-week">
                                    Week
                                </label>
                            </div>

                            <div class="custom-control custom-radio">
                                <input type="radio" id="form-range" class="date_type custom-control-input"
                                    v-model="inputField.date_type" value="range" />
                                <label class="custom-control-label cursor-pointer" for="form-range">
                                    Range
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group has-required has-float-label" v-if="inputField.date_type === 'week'">
                            <input type="week" id="week" v-model="inputField.week" placeholder="Enter week"
                                required="required" autocomplete="off" class="form-control" />
                            <label for="week">Week</label>
                        </div>
                        <div id="range-form" v-if="inputField.date_type === 'range'">
                            <div class="row">
                                <div class="col-6" style="padding-right: 2px">
                                    <div class="form-group has-required has-float-label">
                                        <input type="date" v-model="inputField.from_date" @change="setFromDate"
                                            class="report_date datepicker form-control" id="from_date"
                                            placeholder="Y-m-d" autocomplete="off" />
                                        <label for="from_date">From Date</label>
                                    </div>
                                </div>
                                <div class="col-6" style="padding-left: 2px">
                                    <div class="form-group has-required has-float-label">
                                        <input type="date" v-model="inputField.to_date" @change="setToDate"
                                            class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d"
                                            autocomplete="off" />
                                        <label for="to_date">To Date</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row m-0">
                            <div class="col p-0">
                                <div class="form-group text-center pull-right">
                                    <button type="button" class="btn btn-success" @click="generate">
                                        <i class="fa fa-search"></i> Generate
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-12">
                        <div class="panel-heading p-0">
                            <div class="d-flex justify-content-between"
                                style="align-items: center; padding-bottom: 5px">
                                <div>
                                    <h6>Po List</h6>
                                </div>
                                <div>
                                    <input v-model="filter_po_no" type="text" name="filter" id="filter_po_no"
                                        class="form-control" autocomplete="off" placeholder="Filter Po No" />
                                </div>
                            </div>
                        </div>
                        <div class="panel-body px-0">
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
                            <div v-else class="table-responsive" style="max-height: calc(100vh - 450px)">
                                <table class="table table-sm table-bordered table-hover" style="display: table">
                                    <thead>
                                        <tr class="sticky-top" style="
                                                background: aliceblue;
                                                z-index: 0;
                                            ">
                                            <th scope="col">Po NO</th>
                                            <th scope="col">Order Code</th>
                                            <th scope="col" style="width: 95px">
                                                Style No
                                            </th>
                                            <th scope="col">Country</th>
                                            <th scope="col">Color</th>

                                            <th scope="col">
                                                Po Delivery Date
                                            </th>
                                            <th scope="col">Po Qty</th>
                                            <th>Pre Packing Qty</th>
                                            <th scope="col">
                                                Final Qty
                                                <i class="fa fa-plus"></i>
                                            </th>
                                            <th scope="col">Difference</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="po_data.length == 0">
                                            <td colspan="10" style="text-align: center">
                                                No PO Found
                                            </td>
                                        </tr>
                                        <tr v-for="(
                                                po, index
                                            ) in filteredPoData" :key="index">
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.order_code }}</td>
                                            <td>{{ po.stl_no }}</td>
                                            <td>
                                                {{
                                                    po.po_delivery_country_name
                                                }}
                                            </td>
                                            <td>{{ po.color }}</td>

                                            <td>{{ po.po_ex_fty }}</td>
                                            <td>{{ po.po_qty }}</td>
                                            <td>{{ po.pre_packing_qty }}</td>
                                            <td @click="
                                                getPoSizeqty(
                                                    po.po_id,
                                                    index,
                                                    po.pre_packing_qty
                                                )
                                            " style="text-align: center">
                                                <a href="#">
                                                    {{ po.total_packing_qty }}
                                                </a>
                                            </td>
                                            <td>
                                                {{
                                                    po.total_packing_qty + po.pre_packing_qty - po.po_qty
                                                }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row m-0" v-if="
                    Object.keys(inputField.final_size_qty_and_carton_info)
                        .length != 0
                ">
                    <div class="col p-0">
                        <div class="form-group text-center pull-right">
                            <button type="button" :disabled="btn_disable" class="btn btn-success" @click="store">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app>
            <!-- size qty modal for all -->
            <div v-if="all_dialog"  id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="all_dialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Po Size Qty">
                                <i class="las la-chevron-right"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                Po Size Qty
                            </h5>
                            <button type="button" class="btn btn-danger btn-sm" @click="all_dialog = false" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="modal-body py-2" style="padding-top: 20px;">
                            <div class="container-fluid" v-if="selected_po_id != null">
                                <div class="row pt-3" v-if="inputField.po_carton_info[selected_po_id]">
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="inputField.po_carton_info[selected_po_id].carton_size" class="form-control" autocomplete="off" />
                                            <label for="carton_size">Carton Size</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" v-model="inputField.po_carton_info[selected_po_id].carton_qty" @input="calculate_size_wise_carton_qty()" class="form-control" autocomplete="off" />
                                            <label for="carton_qty">Total Carton Qty</label>
                                        </div>
                                    </div>                                    
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" @input="calculate_size_wise_cbm()" v-model="inputField.po_carton_info[selected_po_id].cbm" class="form-control" autocomplete="off" />
                                            <label for="cbm">Total CBM</label>
                                        </div>
                                    </div>                                   
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" @input="calculate_size_wise_net_weight()" v-model="inputField.po_carton_info[selected_po_id].net_weight" class="form-control" autocomplete="off"/>
                                            <label for="net_weight">Total Net Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" @input="calculate_size_wise_gross_weight()" v-model="inputField.po_carton_info[selected_po_id].gross_weight" class="form-control" autocomplete="off" />
                                            <label for="gross_weight">Total Gross Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].net_net_weight
                                            " class="form-control" autocomplete="off" />
                                            <label for="net_net_weight">Net Net Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label" v-if="inputField.buyer=='51'">
                                            <input type="text" v-model="inputField.po_carton_info[selected_po_id].lot_no" class="form-control" autocomplete="off" />
                                            <label for="lot_no">Lot No</label>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row" v-if="inputField.buyer=='51' && packing_type_name=='combine'">
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" v-model="inputField.po_carton_info[selected_po_id].assort_carton_qty" @input="calculate_size_wise_carton_qty()" class="form-control" autocomplete="off" />
                                            <label for="assort_carton_qty">Total Assort Carton Qty</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" @input="calculate_size_wise_cbm()" v-model="inputField.po_carton_info[selected_po_id].assort_cbm" class="form-control" autocomplete="off" />
                                            <label for="assort_cbm">Total Assort CBM</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" @input="calculate_size_wise_net_weight()" v-model="inputField.po_carton_info[selected_po_id].assort_net_weight" class="form-control" autocomplete="off"/>
                                            <label for="assort_net_weight">Total Assort Net Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-3 py-0">
                                        <div class="form-group has-float-label">
                                            <input type="number" @input="calculate_size_wise_gross_weight()" v-model="inputField.po_carton_info[selected_po_id].assort_gross_weight" class="form-control" autocomplete="off" />
                                            <label for="assort_gross_weight">Total Assort Gross Weight</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="padding-left: 15px;" v-if="inputField.buyer=='51'">

                                    <div class="d-flex" style="justify-content: space-evenly; margin-top: 5px; width: 230px;">
                                        <div class="custom-control custom-radio">
                                            <input @change="check_packing_type()"  name="packing_type" type="radio" id="assort" class="packing_type custom-control-input"
                                                v-model="inputField.po_carton_info[selected_po_id].packing_type" value="assort" checked="true" />
                                            <label class="custom-control-label cursor-pointer" for="assort">
                                                <b>Assort</b>
                                            </label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input @change="check_packing_type()"  name="packing_type" type="radio" id="solid" class="packing_type custom-control-input"
                                                v-model="inputField.po_carton_info[selected_po_id].packing_type" value="solid" />
                                            <label class="custom-control-label cursor-pointer" for="solid">
                                                Solid
                                            </label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input @change="check_packing_type()" name="packing_type" type="radio" id="combine" class="packing_type custom-control-input"
                                                v-model="inputField.po_carton_info[selected_po_id].packing_type" value="combine" />
                                            <label class="custom-control-label cursor-pointer" for="combine">
                                                Combine
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="table-responsive" style="height: calc(100vh - 322px);">
                                    <table class="table table-sm table-bordered table-hover m-0" style="display: table; text-align: center;">
                                        <thead>
                                            <tr class="sticky-top" style="background:#089eaf; color: white;">
                                                <th scope="col">Size</th>
                                                <th scope="col">Qty</th>
                                                <th v-if="previous_packing_qty_column" scope="col" style="width: 82px">
                                                    Previous Packing Qty
                                                </th>
                                                <th scope="col" style="width: 100px">
                                                    <input type="number" @keyup.enter="Select_common_Packing_qty(inputField.po_size_qty[selected_po_id])" v-model="select_common_packing_qty" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="Packing Qty" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                </th>                                                
                                                <th v-if="inputField.buyer=='51'&& kits_column" scope="col" style="width: 55px" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution" class="p-1">                                                    
                                                    <input type="number" @keyup.enter="Select_common_kits(inputField.po_size_qty[selected_po_id])" v-model="select_common_kits" style="width: 50px;border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="Kits" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                </th>
                                                <th v-if="inputField.buyer=='51'" scope="col" class="p-0" style="width: 100px"> 
                                                    <table style="width: 100%; height: 50px;">
                                                        <tr>
                                                            <td style="width: 36.4px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                                Type
                                                            </td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                                Packing Qty
                                                            </td>
                                                            <td style="width: 100px;" class="p-1" data-toggle="tooltip" data-placement="bottom" title="xx/yy/zz" v-if="packing_type_name=='solid' || packing_type_name=='combine'">
                                                                <input type="text" @keyup.enter="Select_common_Measurement(inputField.po_size_qty[selected_po_id])" v-model="select_common_carton_measurement" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="Carton Measurement" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                            </td>
                                                            <td style="width: 100px;" class="p-1">
                                                                <input v-if="packing_type_name=='solid'||packing_type_name=='combine'" type="number" @keyup.enter="Select_common_carton_qty(inputField.po_size_qty[selected_po_id])" v-model="select_common_carton_qty" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="Carton Qty" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                                <span v-else>Carton Qty</span>
                                                            </td>
                                                            <td style="width: 100px;" class="p-0" scope="col">CBM</td>
                                                            <td style="width: 100px;" class="p-1" v-if="packing_type_name=='solid'||packing_type_name=='combine'">
                                                                <input type="number" @keyup.enter="Select_common_car_per_net_weight(inputField.po_size_qty[selected_po_id])" v-model="select_common_carton_per_net_weight" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="Per Ctn Net Weight" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                            </td>
                                                            <td style="width: 100px;" class="p-0">Net Weight</td>
                                                            <td style="width: 100px;" class="p-1" v-if="packing_type_name=='solid'||packing_type_name=='combine'">
                                                                <input type="number" @keyup.enter="Select_common_car_per_gross_weight(inputField.po_size_qty[selected_po_id])" v-model="select_common_carton_per_gross_weight" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="per ctn Gross Weight" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                            </td>
                                                            <td style="width: 100px;" class="p-0">Gross Weight</td>
                                                        </tr>
                                                    </table>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(item, key) in inputField.po_size_qty[selected_po_id]">
                                                <tr>
                                                    <td>
                                                        {{
                                                            item.mr_product_pallete_name
                                                        }}
                                                    </td>

                                                    <td>{{ item.qty }}</td>
                                                    <td v-if="previous_packing_qty_column">
                                                        {{ item.previous_packing_qty }}
                                                    </td>
                                                    <td class="p-0">
                                                        <input type="number" v-model="item.packing_qty" @input="calculatePoPackingQty(inputField.po_size_qty[selected_po_id])" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center;height: 35px;" />
                                                    </td>
                                                    <td class="p-0" v-if="inputField.buyer=='51'&& kits_column">
                                                        <input type="number" v-model="item.kits" @input="calculatePoPackingKits(inputField.po_size_qty[selected_po_id])" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center;height: 35px;" />
                                                    </td>
                                                    <td v-if="inputField.buyer=='51'" class="p-0" scope="col" style="width: 100px">                                                    
                                                        <table >
                                                            <tr v-for="(car, c_key) in item.carton_info" :key="c_key">
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'">
                                                                    <button type="button" class="btn btn-success btn-sm" @click="item.carton_info.push({ packing_type: null, packing_qty: null, carton_measurement: null, carton_qty: null, cbm: null, net_weight: null, gross_weight: null, per_ctn_net_weight: null, per_ctn_gross_weight: null });" v-if="c_key==0">
                                                                        <i class="fa fa-plus-circle" aria-hidden="true"></i>
                                                                    </button>                                                                
                                                                    <button type="button" class="btn btn-danger btn-sm" @click="item.carton_info.splice(c_key, 1);
                                                                    calculate_total_carton_qty(item); calculate_total_cbm(item);calculate_total_net_weight(item);calculate_total_gross_weight(item);" v-else>
                                                                        <i class="fa fa-minus-circle" aria-hidden="true"></i>
                                                                    </button>                                                                
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                                    <v-select @input="check_size_wise_packing_type(item, c_key)" style="width: 100px;" class="select-data " v-model="car.packing_type" :options="['Assort', 'Solid']" placeholder="Type" autocomplete="off">
                                                                    </v-select>
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                                    <input type="number" v-model="car.packing_qty"  style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'">
                                                                    <input type="text" :readonly="car.packing_type=='Assort'&&packing_type_name=='combine'" :style="car.packing_type=='Assort'&&packing_type_name=='combine' ? 'background-color: #d4d4de; opacity: 1;':''" v-model="car.carton_measurement" @input="calculate_cbm(item, c_key)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;"  class="p-0">
                                                                    <input type="number" v-model="car.carton_qty" @input="calculate_total_carton_qty(item);calculate_cbm(item, c_key);calculate_size_wise_per_ctn_net_weight_to_total_net_weight(car, item);calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(car, item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;"  class="p-0">
                                                                    <input type="number" v-model="car.cbm" @input="calculate_total_cbm(item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;"  class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'">
                                                                    <input type="number" v-model="car.per_ctn_net_weight" :readonly="car.packing_type=='Assort'&&packing_type_name=='combine'" :style="car.packing_type=='Assort'&&packing_type_name=='combine' ? 'background-color: #d4d4de; opacity: 1;':''" @input="calculate_size_wise_per_ctn_net_weight_to_total_net_weight(car, item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;"  class="p-0">
                                                                    <input type="number" v-model="car.net_weight" @input="calculate_total_net_weight(item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;"  class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'">
                                                                    <input type="number" v-model="car.per_ctn_gross_weight" :readonly="car.packing_type=='Assort'&&packing_type_name=='combine'" :style="car.packing_type=='Assort'&&packing_type_name=='combine' ? 'background-color: #d4d4de; opacity: 1;':''" @input="calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(car, item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                                <td style="width: 100px;"  class="p-0">
                                                                    <input type="number" v-model="car.gross_weight" @input="calculate_total_gross_weight(item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                </td>
                                                            </tr>
                                                        </table> 
                                                    </td>
                                                </tr>
                                                <tr v-if="inputField.buyer == '51' && item.carton_info.length > 1 && (cbm_column || net_weight_column || gross_weight_column)" style="background: #A2C579;">
                                                    <th scope="col">Total</th>
                                                    <th scope="col"></th>
                                                    <th v-if="previous_packing_qty_column" scope="col" style="width: 82px">
                                                    </th>
                                                    <th scope="col" style="width: 100px">
                                                    </th>
                                                    <th v-if="inputField.buyer=='51'&& kits_column"></th>
                                                    <th v-if="inputField.buyer=='51'" class="p-0">
                                                        <table style="width: 100%;height: 28.4px;">
                                                            <tr>
                                                                <td style="width: 36.4px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0">{{ item.carton_qty }}</td>
                                                                <td style="width: 100px;" class="p-0" scope="col">{{ item.cbm }}</td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0">{{ item.net_weight }}</td>
                                                                <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0">{{ item.gross_weight }}</td>
                                                            </tr>
                                                        </table>
                                                    </th>
                                                </tr>
                                            </template>
                                            
                                        </tbody>
                                        <tfoot>
                                            <tr style="background:#089eaf;position: sticky;bottom: 0; color: white;">
                                                <th scope="col">Total</th>
                                                <th scope="col">{{ Po_Total_Qty }}</th>
                                                <th v-if="previous_packing_qty_column" scope="col" style="width: 82px">
                                                </th>
                                                <th scope="col" style="width: 100px">
                                                    {{ Po_Packing_Qty }}
                                                </th>
                                                <th v-if="inputField.buyer=='51'&& kits_column">{{ po_total_kits }}</th>
                                                <th v-if="inputField.buyer=='51'" class="p-0">
                                                    <table style="width: 100%;height: 28.4px;">
                                                        <tr>
                                                            <td style="width: 36.4px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                            </td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='combine'">
                                                            </td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                            <td style="width: 100px;" class="p-0">
                                                                {{ grand_total_carton_qty }}
                                                            </td>
                                                            <td style="width: 100px;" class="p-0">
                                                                {{ grand_total_cbm }}
                                                            </td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                            <td style="width: 100px;" class="p-0">
                                                                {{ grand_total_net_weight }}
                                                            </td>
                                                            <td style="width: 100px;" class="p-0" v-if="packing_type_name=='solid'||packing_type_name=='combine'"></td>
                                                            <td style="width: 100px;" class="p-0">
                                                                {{ grand_total_gross_weight }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="all_dialog = false">
                                <i class="las la-times"></i> Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="done">
                                <i class="las la-check"></i> Done
                            </button>
                        </div>
                    </div>
                </div>
            </div>



            
            <!-- size qty modal for all -->
            <!-- size qty modal for Levies -->
            <v-dialog v-model="dialog" persistent max-width="900px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Po Size Qty
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row" v-if="
                                selected_po_id != null &&
                                inputField.po_carton_info[selected_po_id]
                            ">
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input type="number" readonly="readonly" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].carton_qty
                                        " class="form-control" autocomplete="off" />
                                        <label for="carton_qty">Carton Qty</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="number" readonly="readonly" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].net_weight
                                        " class="form-control" autocomplete="off" />
                                        <label for="net_weight">Net Weight</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].cbm
                                        " class="form-control" autocomplete="off" />
                                        <label for="cbm">CBM</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input type="number" id="carton_weight" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].carton_weight
                                        " class="form-control" autocomplete="off" />
                                        <label for="carton_weight">Carton Weight</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input type="number" readonly="readonly" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].gross_weight
                                        " class="form-control" autocomplete="off" />
                                        <label for="gross_weight">Gross Weight</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].net_net_weight
                                        " readonly="readonly" class="form-control" autocomplete="off" />
                                        <label for="net_net_weight">Net Net Weight</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].carton_size
                                        " class="form-control" autocomplete="off" />
                                        <label for="carton_size">Carton Size</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input type="number" id="other_weight" v-model="
                                            inputField.po_carton_info[
                                                selected_po_id
                                            ].other_weight
                                        " class="form-control" autocomplete="off" />
                                        <label for="other_weight">Other Weight</label>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive" style="height: 245px">
                                <table class="table table-sm table-bordered table-hover" style="display: table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Size</th>
                                            <th scope="col">Qty</th>
                                            <th v-if="
                                                previous_packing_qty_column
                                            " scope="col" style="width: 82px">
                                                Previous Packing Qty
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Pcs/Ctn
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Carton
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Packing Qty
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Balance
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Gross Weight
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Net Weight
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Net Net Weight
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Total Weight
                                            </th>
                                            <th scope="col" style="width: 100px">
                                                Total Net Weight
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, key) in inputField
                                        .po_size_qty[selected_po_id]" :key="key">
                                            <td>
                                                {{
                                                    item.mr_product_pallete_name
                                                }}
                                            </td>

                                            <td>{{ item.qty }}</td>
                                            <td v-if="
                                                previous_packing_qty_column
                                            ">
                                                {{ item.previous_packing_qty }}
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.pcs_per_ctn" @input="
                                                    calculate_carton_and_packing_qty(
                                                        item
                                                    )
                                                " style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.carton" @input="
                                                    calculate_packing_qty_and_balance(
                                                        item
                                                    )
                                                " style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.packing_qty" readonly="readonly"
                                                    @change="
                                                        calculate_total_weight_and_net_total_weight(
                                                            item
                                                        )
                                                    " style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    " :style="
                                                        item.packing_qty >
                                                            parseFloat(item.qty) +
                                                            parseFloat(
                                                                item.qty
                                                            ) *
                                                            0.05
                                                            ? 'background:red'
                                                            : 'background:#e9ecef'
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.balance" readonly="readonly" style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.gross_weight" @input="
                                                    calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
                                                        item
                                                    )
                                                " style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.net_weight" readonly="readonly"
                                                    @input="
                                                        calculate_total_weight_and_net_total_weight(
                                                            item
                                                        )
                                                    " style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="
                                                    item.net_net_weight
                                                " readonly="readonly" style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="item.total_weight" readonly="readonly"
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    " />
                                            </td>
                                            <td>
                                                <input type="number" v-model="
                                                    item.total_net_weight
                                                " readonly="readonly" style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    " />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialog = false">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="done" style="color: white">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- size qty modal for Levies -->
        </v-app>
    </div>
</template>

<script>
export default {
    name: "Packing_list",
    data() {
        return {
            select_common_packing_qty: null,
            grand_total_carton_qty: null,
            grand_total_cbm: null,
            grand_total_net_weight: null,
            grand_total_gross_weight: null,
            kits_column: true,
            cbm_column: true,
            net_weight_column: true,
            gross_weight_column: true,
            select_common_gender: null,
            select_common_kits: null,
            select_common_carton_qty: null,
            select_common_carton_measurement: null,
            select_common_carton_per_net_weight: null,
            select_common_carton_per_gross_weight: null,
            loader: false,
            selected_buyer_id: null,
            resultData: null,
            filter_po_no: "",
            packing_type_name:'assort',
            inputField: {
                unit: null,
                buyer: null,
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                packing_type: 1,
                po_size_qty: {},
                po_carton_info: {},
                final_size_qty_and_carton_info: {},
            },
            selectedModel: [],
            dialog: false,
            all_dialog: false,
            po_data: [],
            selected_po_id: null,
            selected_po_index: null,
            previous_packing_qty_column: false,
            Po_Total_Qty: null,
            Po_Packing_Qty: null,
            po_total_kits: null,
            btn_disable: false,
        };
    },

    props: ["data"],
    mounted() { },
    created() {
        this.resultData = this.data;
        this.inputField.packing_type = 1;

        // current week number calculation
        let currentDate = new Date();
        let startDate = new Date(currentDate.getFullYear(), 0, 1);
        let days = Math.floor(
            (currentDate - startDate) / (24 * 60 * 60 * 1000)
        );
        let weekNumber = Math.ceil(days / 7);

        this.inputField.week = currentDate.getFullYear() + "-W" + weekNumber;
    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.po_data;
            if (this.filter_po_no && this.filter_po_no.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                    return value.po_no.search(this.filter_po_no) != -1;
                });
            }

            return filteredPo;
        },
    },
    methods: {
        check_size_wise_packing_type(item, key) {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                if (item.carton_info[key].packing_type == 'Assort') {
                    item.carton_info[key].carton_measurement = null;
                    item.carton_info[key].per_ctn_gross_weight = null;
                    item.carton_info[key].per_ctn_net_weight = null;
                    this.calculate_size_wise_carton_qty();
                    this.calculate_size_wise_cbm();
                    this.calculate_size_wise_gross_weight();
                    this.calculate_size_wise_net_weight();
                }
            }
        },
        calculate_size_wise_per_ctn_net_weight_to_total_net_weight(car, item) {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'solid') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_net_weight) > 0) {
                    car.net_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_net_weight)).toFixed(2);
                    this.calculate_total_net_weight(item);
                }
            }
            if (car.packing_type == 'Solid' && this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_net_weight) > 0) {
                    car.net_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_net_weight)).toFixed(2);
                    this.calculate_total_net_weight(item);
                }
            }
        },
        calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(car, item) {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'solid') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_gross_weight) > 0) {
                    car.gross_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_gross_weight)).toFixed(2);
                    this.calculate_total_gross_weight(item);
                }
            }
            if (car.packing_type == 'Solid' && this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_gross_weight) > 0) {
                    car.gross_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_gross_weight)).toFixed(2);
                    this.calculate_total_gross_weight(item);
                }
            }
        },
        calculate_total_gross_weight(item) {
            let total_gross_weight = 0;
            item.carton_info.forEach(element => {
                total_gross_weight += isNaN(element.gross_weight) || element.gross_weight == null || element.gross_weight == '' ? 0 : parseFloat(element.gross_weight);
            });
            item.gross_weight = total_gross_weight.toFixed(2);
            this.calculate_grand_gross_weight();
        },
        calculate_grand_gross_weight() {
            if (this.inputField.buyer == '51') {
                let grand_total_gross_weight = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let gross_weight = 0;
                    Object.values(value.carton_info).forEach(el => {
                        gross_weight += el.gross_weight == null || el.gross_weight == '' || isNaN(el.gross_weight) ? 0 : parseFloat(el.gross_weight);
                    });
                    value.gross_weight = parseFloat(gross_weight).toFixed(2);

                    grand_total_gross_weight += gross_weight;
                });
                this.grand_total_gross_weight = parseFloat(grand_total_gross_weight).toFixed(2);
            }
        },
        calculate_total_net_weight(item) {
            let total_net_weight = 0;
            item.carton_info.forEach(element => {
                total_net_weight += isNaN(element.net_weight) || element.net_weight == null || element.net_weight == '' ? 0 : parseFloat(element.net_weight);
            });
            item.net_weight = total_net_weight.toFixed(2);
            this.calculate_grand_net_weight();
        },
        calculate_grand_net_weight() {
            if (this.inputField.buyer == '51') {
                let grand_total_net_weight = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let net_weight = 0;
                    Object.values(value.carton_info).forEach(el => {
                        net_weight += el.net_weight == null || el.net_weight == '' || isNaN(el.net_weight) ? 0 : parseFloat(el.net_weight);
                    });
                    value.net_weight = parseFloat(net_weight).toFixed(2);

                    grand_total_net_weight += net_weight;
                });
                this.grand_total_net_weight = parseFloat(grand_total_net_weight).toFixed(2);
            }
        },
        calculate_total_cbm(item) {
            let total_cbm = 0;
            item.carton_info.forEach(element => {
                total_cbm += isNaN(element.cbm) || element.cbm == null || element.cbm == '' ? 0 : parseFloat(element.cbm);
            });
            item.cbm = total_cbm.toFixed(2);
            this.calculate_grand_total_cbm();
        },
        calculate_grand_total_cbm() {
            let grand_total_cbm = 0;
            Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                let cbm = 0;
                Object.values(value.carton_info).forEach(el => {
                    cbm += el.cbm == null || el.cbm == ''||isNaN(el.cbm) ? 0 : parseFloat(el.cbm);
                });
                value.cbm = parseFloat(cbm).toFixed(2);

                grand_total_cbm += cbm;
            });
            this.grand_total_cbm = parseFloat(grand_total_cbm).toFixed(2);
        },
        calculate_total_carton_qty(item) {
            let grand_total_carton_qty = 0;
            Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                let carton_qty = 0;
                Object.values(value.carton_info).forEach(el => {
                    carton_qty += el.carton_qty == null || el.carton_qty == '' ? 0 : parseFloat(el.carton_qty);
                });
                value.carton_qty = parseFloat(carton_qty).toFixed(2);

                grand_total_carton_qty += carton_qty;
            });
            this.grand_total_carton_qty = parseFloat(grand_total_carton_qty).toFixed(2);
        },
        calculate_grand_total_carton_qty() {
            let grand_total_carton_qty = 0;
            Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                let carton_qty = 0;
                Object.values(value.carton_info).forEach(el => {
                    carton_qty += el.carton_qty == null || el.carton_qty == '' ? 0 : parseFloat(el.carton_qty);
                });
                value.carton_qty = parseFloat(carton_qty).toFixed(2);

                grand_total_carton_qty += carton_qty;
            });
            this.grand_total_carton_qty = parseFloat(grand_total_carton_qty).toFixed(2);
        },
        calculate_cbm(item, key) {
            let carton_measurement = item.carton_info[key].carton_measurement != null ? item.carton_info[key].carton_measurement.trim() : '';
            let carton_qty = item.carton_info[key].carton_qty != null ? item.carton_info[key].carton_qty.trim() : '';
            if (carton_measurement.length != 0 && carton_qty.length != 0 && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'solid') {
                let measurement_array = carton_measurement.split("/");
                if (measurement_array.length == 3) {
                    if (isNaN(carton_qty)) {
                        $.notify("Carton Qty must be a number", "error");
                    } else if (isNaN(measurement_array[0]) || isNaN(measurement_array[1]) || isNaN(measurement_array[2])) {
                        $.notify("Please Follow this pattern xx/yy/zz", "error");
                    } else {
                        item.carton_info[key].cbm = ((parseFloat(measurement_array[0]) / 100) * (parseFloat(measurement_array[1]) / 100) * (parseFloat(measurement_array[2]) / 100) * parseFloat(carton_qty)).toFixed(2);
                        this.calculate_total_cbm(item);
                    }
                }
            }
            if (item.carton_info[key].packing_type == 'Solid' && carton_measurement.length != 0 && carton_qty.length != 0 && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                let measurement_array = carton_measurement.split("/");
                if (measurement_array.length == 3) {
                    if (isNaN(carton_qty)) {
                        $.notify("Carton Qty must be a number", "error");
                    } else if (isNaN(measurement_array[0]) || isNaN(measurement_array[1]) || isNaN(measurement_array[2])) {
                        $.notify("Please Follow this pattern xx/yy/zz", "error");
                    } else {
                        item.carton_info[key].cbm = ((parseFloat(measurement_array[0]) / 100) * (parseFloat(measurement_array[1]) / 100) * (parseFloat(measurement_array[2]) / 100) * parseFloat(carton_qty)).toFixed(2);
                        this.calculate_total_cbm(item);
                    }
                }
            }
        },
        check_packing_type() {
            this.kits_column = false;
            this.cbm_column = false;
            this.net_weight_column = false;
            this.gross_weight_column = false;
            this.packing_type_name=this.inputField.po_carton_info[this.selected_po_id].packing_type;
            if (this.packing_type_name == 'assort' || this.packing_type_name == 'combine') {
                this.kits_column = true;
                this.cbm_column = true;
                this.net_weight_column = true;
                this.gross_weight_column = true;
                this.calculate_size_wise_carton_qty();
                this.calculate_size_wise_cbm();
                this.calculate_size_wise_net_weight();
                this.calculate_size_wise_gross_weight();
            }

            if (this.packing_type_name == 'solid' || this.packing_type_name == 'combine') {
                this.cbm_column = true;
                this.net_weight_column = true;
                this.gross_weight_column = true;
            }
        },
        setFromDate() {
            if (this.inputField.from_date) {
                this.inputField.to_date = this.inputField.from_date;
            }
        },
        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (
                    Date.parse(this.inputField.to_date) <
                    Date.parse(this.inputField.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        generate() {
            this.inputField.final_size_qty_and_carton_info = {};
            if (!this.inputField.unit) {
                $.notify("Unit is required", "error");
            } else if (!this.inputField.buyer) {
                $.notify("Buyer is required", "error");
            } else if (
                this.inputField.date_type == "week" &&
                this.inputField.week == ""
            ) {
                $.notify("Week is required", "error");
            } else if (
                this.inputField.date_type == "range" &&
                (this.inputField.from_date == "" ||
                    this.inputField.to_date == "")
            ) {
                if (this.inputField.from_date == "") {
                    $.notify("From Date is required", "error");
                } else if (this.inputField.to_date == "") {
                    $.notify("To Date is required", "error");
                }
            } else {
                this.selected_buyer_id = this.inputField.buyer;
                this.loader = true;
                if (this.inputField.packing_type == null) {
                    this.inputField.packing_type = 1;
                }
                axios
                    .get("/production/packing/getPackingPoData", {
                        params: {
                            unit: this.inputField.unit,
                            buyer: this.inputField.buyer,
                            date_type: this.inputField.date_type,
                            week: this.inputField.week,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                            packing_type: this.inputField.packing_type,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.po_data = response.data.value;
                        } else {
                            this.po_data = [];
                        }
                        this.loader = false;
                    });
            }
        },
        getPoSizeqty(po_id, index, total_packing_qty) {
            this.selected_po_id = po_id;
            this.selected_po_index = index;
            this.select_common_gender = null;
            this.select_common_kits = null;
            this.select_common_carton_per_net_weight = null;
            this.select_common_carton_qty = null;
            this.select_common_carton_per_gross_weight = null;
            this.select_common_carton_measurement = null;
            Object.values(this.po_data).find((value, index) => {
                if (value.po_id == po_id) {
                    this.selected_po_index = index;
                }
            });

            this.previous_packing_qty_column = true;

            if (total_packing_qty == 0) {
                this.previous_packing_qty_column = false;
            }

            if (typeof this.inputField.po_size_qty[po_id] == "undefined") {
                let self = this;
                axios
                    .get("/production/packing/entry/" + po_id + "/edit")
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.inputField.po_size_qty[po_id] =
                                response.data.value;

                            var Po_Total_Qty = 0;
                            var Po_Packing_Qty = 0;
                            var po_total_kits = 0;
                            Object.values(
                                this.inputField.po_size_qty[po_id]
                            ).forEach(function (val) {
                                val.packing_qty = val.qty - val.previous_packing_qty;
                                Po_Total_Qty += val.qty != null && val.qty != '' ? parseInt(val.qty) : 0;
                                Po_Packing_Qty += val.packing_qty != null && val.packing_qty != '' ? parseInt(val.packing_qty) : 0;
                                po_total_kits += val.kits != null && val.kits != '' ? parseInt(val.kits) : 0;
                            });
                            this.Po_Total_Qty = Po_Total_Qty;
                            this.Po_Packing_Qty = Po_Packing_Qty;
                            this.po_total_kits = po_total_kits;
                            this.selectedModel = Object.values(
                                response.data.value
                            );
                            // packing_qty
                            this.inputField.po_carton_info[po_id] = {
                                carton_size: this.po_data[index].carton_size,
                                carton_qty: this.po_data[index].carton_qty,
                                cbm: this.po_data[index].cbm,
                                net_weight: this.po_data[index].net_weight,
                                gross_weight: this.po_data[index].gross_weight,
                                net_net_weight:
                                    this.po_data[index].net_net_weight,
                                lot_no:
                                    this.po_data[index].lot_no,
                                packing_type:
                                    this.po_data[index].packing_type,
                                assort_carton_qty:
                                    this.po_data[index].assort_carton_qty,
                                assort_cbm:
                                    this.po_data[index].assort_cbm,
                                assort_net_weight:
                                    this.po_data[index].assort_net_weight,
                                assort_gross_weight:
                                    this.po_data[index].assort_gross_weight,
                            };
                            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[po_id].packing_type == 'assort') {
                                this.inputField.po_carton_info[po_id].assort_carton_qty = this.inputField.po_carton_info[po_id].carton_qty;
                                this.inputField.po_carton_info[po_id].assort_cbm = this.inputField.po_carton_info[po_id].cbm;
                                this.inputField.po_carton_info[po_id].assort_net_weight = this.inputField.po_carton_info[po_id].net_weight;
                                this.inputField.po_carton_info[po_id].assort_gross_weight = this.inputField.po_carton_info[po_id].gross_weight;
                            }
                            if (this.inputField.buyer != '51') {
                                this.inputField.po_carton_info[po_id].lot_no = null;
                                this.inputField.po_carton_info[po_id].packing_type = null;
                                this.inputField.po_carton_info[po_id].assort_carton_qty = null;
                                this.inputField.po_carton_info[po_id].assort_cbm = null;
                                this.inputField.po_carton_info[po_id].assort_net_weight = null;
                                this.inputField.po_carton_info[po_id].assort_gross_weight = null;
                            }
                            this.calculate_size_wise_carton_qty();
                            this.calculate_size_wise_cbm();
                            this.calculate_size_wise_gross_weight();
                            this.calculate_size_wise_net_weight();
                            this.all_dialog = true;
                        }
                    });
            } else {
                var Po_Total_Qty = 0;
                var Po_Packing_Qty = 0;
                var po_total_kits = 0;
                Object.values(
                    this.inputField.po_size_qty[po_id]
                ).forEach(function (val) {
                    Po_Total_Qty += val.qty != null && val.qty != '' ? parseInt(val.qty) : 0;
                    Po_Packing_Qty += val.packing_qty != null && val.packing_qty != '' ? parseInt(val.packing_qty) : 0;
                    po_total_kits += val.kits != null && val.kits != '' ? parseInt(val.kits) : 0;
                });
                this.Po_Total_Qty = Po_Total_Qty;
                this.Po_Packing_Qty = Po_Packing_Qty;
                this.po_total_kits = po_total_kits;
                this.all_dialog = true;
            }
        },
        calculate_size_wise_carton_qty() {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') {
                this.inputField.po_carton_info[this.selected_po_id].assort_carton_qty = this.inputField.po_carton_info[this.selected_po_id].carton_qty;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_carton_qty) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_carton_qty = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let carton_qty = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.carton_qty = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_carton_qty)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            carton_qty += parseFloat(el.carton_qty);

                            // this.calculate_size_wise_net_weight(el, value);
                            // this.calculate_size_wise_gross_weight(el, value);
                        });
                        value.carton_qty = parseFloat(carton_qty).toFixed(2);
                    } else {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            carton_qty += el.carton_qty == null || el.carton_qty == '' || isNaN(el.carton_qty) ? 0 : parseFloat(el.carton_qty);

                        });
                        value.carton_qty = parseFloat(carton_qty).toFixed(2);

                    }
                    grand_total_carton_qty += carton_qty;
                });
                this.grand_total_carton_qty = parseFloat(grand_total_carton_qty).toFixed(2);
            }

            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_carton_qty) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_carton_qty = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let carton_qty = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.values(value.carton_info).forEach(el => {
                            if (el.packing_type == 'Assort') {
                                el.carton_qty = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_carton_qty)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            }
                            carton_qty += el.carton_qty == null || el.carton_qty == '' || isNaN(el.carton_qty) ? 0 : parseFloat(el.carton_qty);
                            // this.calculate_size_wise_net_weight(el, value);
                            // this.calculate_size_wise_gross_weight(el, value);
                        });
                        value.carton_qty = parseFloat(carton_qty).toFixed(2);
                    } else {
                        Object.values(value.carton_info).forEach(el => {
                            carton_qty += el.carton_qty == null || el.carton_qty == '' || isNaN(el.carton_qty) ? 0 : parseFloat(el.carton_qty);
                        });
                        value.carton_qty = parseFloat(carton_qty).toFixed(2);

                    }
                    grand_total_carton_qty += carton_qty;
                });
                this.grand_total_carton_qty = parseFloat(grand_total_carton_qty).toFixed(2);
            }
        },
        calculate_size_wise_cbm() {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') {
                this.inputField.po_carton_info[this.selected_po_id].assort_cbm = this.inputField.po_carton_info[this.selected_po_id].cbm;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_cbm) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_cbm = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let cbm = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.cbm = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_cbm)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            cbm += parseFloat(el.cbm);

                        });
                        value.cbm = parseFloat(cbm).toFixed(2);
                    } else {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.cbm = el.cbm == null || el.cbm == '' || isNaN(el.cbm) ? 0 : parseFloat(el.cbm);
                            cbm += parseFloat(el.cbm);

                        });
                        value.cbm = parseFloat(cbm).toFixed(2);
                    }
                    grand_total_cbm += cbm;
                });
                this.grand_total_cbm = parseFloat(grand_total_cbm).toFixed(2);
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_cbm) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_cbm = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let cbm = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.values(value.carton_info).forEach(el => {
                            if (el.packing_type == 'Assort') {
                                el.cbm = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_cbm)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            }
                            cbm += el.cbm == null || el.cbm == '' || isNaN(el.cbm) ? 0 : parseFloat(el.cbm);
                        });
                        value.cbm = parseFloat(cbm).toFixed(2);
                    } else {
                        Object.values(value.carton_info).forEach(el => {
                            el.cbm = el.cbm == null || el.cbm == '' || isNaN(el.cbm) ? 0 : parseFloat(el.cbm);
                            cbm += parseFloat(el.cbm);
                        });
                        value.cbm = parseFloat(cbm).toFixed(2);
                    }
                    grand_total_cbm += cbm;
                });
                this.grand_total_cbm = parseFloat(grand_total_cbm).toFixed(2);
            }
        },
        calculate_size_wise_gross_weight() {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') {
                this.inputField.po_carton_info[this.selected_po_id].assort_gross_weight = this.inputField.po_carton_info[this.selected_po_id].gross_weight;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_gross_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_gross_weight = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let gross_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.gross_weight = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_gross_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            gross_weight += parseFloat(el.gross_weight);

                        });
                        value.gross_weight = parseFloat(gross_weight).toFixed(2);
                    } else {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.gross_weight = el.gross_weight == null || el.gross_weight == '' || isNaN(el.cbm) ? 0 : parseFloat(el.gross_weight);
                            gross_weight += parseFloat(el.gross_weight);

                        });
                        value.gross_weight = parseFloat(gross_weight).toFixed(2);
                    }
                    grand_total_gross_weight += gross_weight;
                });
                this.grand_total_gross_weight = parseFloat(grand_total_gross_weight).toFixed(2);
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_gross_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_gross_weight = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let gross_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            if (el.packing_type == 'Assort') {
                                el.gross_weight = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_gross_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            }
                            gross_weight += el.gross_weight==null||isNaN(el.gross_weight) ? 0 : parseFloat(el.gross_weight);
                        });
                        value.gross_weight = parseFloat(gross_weight).toFixed(2);
                    } else {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.gross_weight = el.gross_weight == null || el.gross_weight == '' || isNaN(el.cbm) ? 0 : parseFloat(el.gross_weight);
                            gross_weight += parseFloat(el.gross_weight);

                        });
                        value.gross_weight = parseFloat(gross_weight).toFixed(2);
                    }
                    grand_total_gross_weight += gross_weight;
                });
                this.grand_total_gross_weight = parseFloat(grand_total_gross_weight).toFixed(2);
            }
        },
        calculate_size_wise_net_weight() {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') {
                this.inputField.po_carton_info[this.selected_po_id].assort_net_weight = this.inputField.po_carton_info[this.selected_po_id].net_weight;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'assort') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_net_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_net_weight = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let net_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.net_weight = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_net_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            net_weight += parseFloat(el.net_weight);

                        });
                        value.net_weight = parseFloat(net_weight).toFixed(2);
                    } else {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.net_weight = el.net_weight == null || el.net_weight == '' || isNaN(el.cbm) ? 0 : parseFloat(el.net_weight);
                            net_weight += parseFloat(el.net_weight);

                        });
                        value.net_weight = parseFloat(net_weight).toFixed(2);
                    }
                    grand_total_net_weight += net_weight;
                });
                this.grand_total_net_weight = parseFloat(grand_total_net_weight).toFixed(2);
            }
            if (this.inputField.buyer == '51' && (this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') && (parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_net_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_net_weight = 0;
                Object.values(this.inputField.po_size_qty[this.selected_po_id]).forEach(value => {
                    let net_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            if (el.packing_type == 'Assort') {
                                el.net_weight = (((parseFloat(this.inputField.po_carton_info[this.selected_po_id].assort_net_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
                            }
                            net_weight +=  el.net_weight==null||isNaN(el.net_weight) ? 0 : parseFloat(el.net_weight);

                        });
                        value.net_weight = parseFloat(net_weight).toFixed(2);
                    } else {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.net_weight = el.net_weight == null || el.net_weight == '' || isNaN(el.cbm) ? 0 : parseFloat(el.net_weight);
                            net_weight += parseFloat(el.net_weight);

                        });
                        value.net_weight = parseFloat(net_weight).toFixed(2);
                    }
                    grand_total_net_weight += net_weight;
                });
                this.grand_total_net_weight = parseFloat(grand_total_net_weight).toFixed(2);
            }
        },
        done() {
            let cbm = this.inputField.po_carton_info[this.selected_po_id].cbm;
            let gross_weight = this.inputField.po_carton_info[this.selected_po_id].gross_weight;
            let net_weight = this.inputField.po_carton_info[this.selected_po_id].net_weight;
            let lot_no = this.inputField.po_carton_info[this.selected_po_id].lot_no;
            let packing_type = this.inputField.po_carton_info[this.selected_po_id].packing_type;
            let carton_qty = this.inputField.po_carton_info[this.selected_po_id].carton_qty;
            let self = this;

            // let overed_qty = false;
            let kits_null_found = false;
            let carton_measurement_null_found = false;
            let carton_qty_null_found = false;
            let cbm_null_found = false;
            let net_weight_null_found = false;
            let gross_weight_null_found = false;
            Object.values(
                this.inputField.po_size_qty[this.selected_po_id]
            ).forEach(function (val) {
                // if (
                //     val.packing_qty >
                //     parseFloat(val.qty) + parseFloat(val.qty) * 0.05
                // ) {
                //     overed_qty = true;
                // }
                if (self.inputField.buyer == '51' && (parseFloat(val.qty) > 0) && (packing_type == 'assort' || packing_type == 'combine') && (val.kits == null || val.kits == '')) {
                    kits_null_found = true
                }

                if (self.inputField.buyer == '51' && (parseFloat(val.qty) > 0)) {
                    Object.values(val.carton_info).forEach(function (car_val) {
                        if ((car_val.carton_measurement == null || car_val.carton_measurement.trim().length == '')) {
                            carton_measurement_null_found = true;
                        }
                        if ((car_val.carton_qty == null || car_val.carton_qty == '' || parseFloat(car_val.carton_qty) == 0)) {
                            carton_qty_null_found = true;
                        }
                        if ((car_val.cbm == null || car_val.cbm == '' || parseFloat(car_val.cbm) == 0)) {
                            cbm_null_found = true
                        }
                        if ((car_val.net_weight == null || car_val.net_weight == '' || parseFloat(car_val.net_weight) == 0)) {
                            net_weight_null_found = true
                        }
                        if ((car_val.gross_weight == null || car_val.gross_weight == '' || parseFloat(car_val.gross_weight) == 0)) {
                            gross_weight_null_found = true
                        }
                    });
                }
            });

            if (this.inputField.buyer == '51' && (isNaN(parseFloat(carton_qty)) || parseFloat(carton_qty) == 0)) {
                $.notify("Carton Qty is required", "error");
            } 
            // else if (this.inputField.buyer == '51' && (parseFloat(this.grand_total_carton_qty) != parseFloat(carton_qty))) {
            //     $.notify("Total Carton Qty and Size wise total Carton Qty are not matched", "error");
            // } 
            else if (this.inputField.buyer == '51' && (isNaN(parseFloat(cbm)) || parseFloat(cbm) == 0)) {
                $.notify("CBM is required", "error");
            } 
            // else if (this.inputField.buyer == '51' && (parseFloat(this.grand_total_cbm) != parseFloat(cbm))) {
            //     $.notify("Total CBM and Size wise total CBM are not matched", "error");
            // } 
            else if (this.inputField.buyer == '51' && (isNaN(parseFloat(gross_weight)) || parseFloat(gross_weight) == 0)) {
                $.notify("Gross Weight is required", "error");
            } 
            // else if (this.inputField.buyer == '51' && (parseFloat(this.grand_total_gross_weight) != parseFloat(gross_weight))) {
            //     $.notify("Total Gross Weight and Size wise total Gross Weight are not matched", "error");
            // } 
            else if (this.inputField.buyer == '51' && (isNaN(parseFloat(net_weight)) || parseFloat(net_weight) == 0)) {
                $.notify("Net Weight is required", "error");
            } 
            // else if (this.inputField.buyer == '51' && (parseFloat(this.grand_total_net_weight) != parseFloat(net_weight))) {
            //     $.notify("Total Net Weight and Size wise total Net Weight are not matched", "error");
            // } 
            else if (this.inputField.buyer == '51' && (lot_no == null || lot_no.trim().length == 0)) {
                $.notify("Lot No is required", "error");
            } 
            // else if (this.inputField.buyer == '51' && (packing_type == 'assort' || packing_type == 'combine') && kits_null_found) {
            //     $.notify("kits is required", "error");
            // } 
            // else if (this.inputField.buyer == '51' && carton_measurement_null_found) {
            //     $.notify("Size Wise Carton Measurement is required", "error");
            // } else if (this.inputField.buyer == '51' && carton_qty_null_found) {
            //     $.notify("Size Wise Carton Quantity is required", "error");
            // } else if (this.inputField.buyer == '51' && cbm_null_found) {
            //     $.notify("Size Wise CBM is required", "error");
            // } else if (this.inputField.buyer == '51' && net_weight_null_found) {
            //     $.notify("Size Wise Net Weight is required", "error");
            // }
            // else if (this.inputField.buyer == '51' && gross_weight_null_found) {
            //     $.notify("Size Wise Gross Weight is required", "error");
            // }
            // else if (overed_qty) {
            //     $.notify("Maximum Shift Qty 5%", "error");
            // } 
            else {
                this.inputField.final_size_qty_and_carton_info[
                    this.selected_po_id
                ] = {
                    carton_information:
                        this.inputField.po_carton_info[this.selected_po_id],
                    size_information:
                        this.inputField.po_size_qty[this.selected_po_id],
                };
                let total_packing_qty = 0;
                this.inputField.po_size_qty[this.selected_po_id].forEach(
                    function (val) {
                        if (val.packing_qty) {
                            total_packing_qty += parseFloat(
                                val.packing_qty ?? 0
                            );
                        }
                    }
                );

                this.po_data[this.selected_po_index].total_packing_qty =
                    total_packing_qty;

                this.all_dialog = false;
                this.dialog = false;
            }
        },
        calculatePoPackingQty(po) {
            var Po_Packing_Qty = 0;
            Object.values(po).forEach(function (val) {
                Po_Packing_Qty += val.packing_qty != '' && val.packing_qty != null ? parseInt(val.packing_qty) : 0;
            });
            this.Po_Packing_Qty = Po_Packing_Qty;
        },
        calculatePoPackingKits(po) {
            var po_total_kits = 0;
            Object.values(po).forEach(function (val) {
                po_total_kits += val.kits != '' && val.kits != null ? parseInt(val.kits) : 0;
            });
            this.po_total_kits = po_total_kits;
            this.calculate_size_wise_carton_qty();
            this.calculate_size_wise_cbm();
            this.calculate_size_wise_gross_weight();
            this.calculate_size_wise_net_weight();
        },
        calculate_carton_and_packing_qty(item) {
            item.carton = Math.floor(item.qty / item.pcs_per_ctn);
            this.calculate_packing_qty_and_balance(item);
            this.calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
                item
            );
            this.calculate_total();
        },
        calculate_packing_qty_and_balance(item) {
            item.packing_qty = item.carton * item.pcs_per_ctn;
            item.balance = item.qty - item.packing_qty;
            this.calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
                item
            );
            this.calculate_total();
        },
        calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
            item
        ) {
            if (
                typeof this.inputField.po_carton_info[this.selected_po_id]
                    .carton_weight == "undefined" ||
                this.inputField.po_carton_info[this.selected_po_id]
                    .carton_weight == ""
            ) {
                item.gross_weight = null;
                item.net_weight = null;
                item.net_net_weight = null;
                $.notify("Carton Weight is required", "error");
            } else if (
                typeof this.inputField.po_carton_info[this.selected_po_id]
                    .other_weight == "undefined" ||
                this.inputField.po_carton_info[this.selected_po_id]
                    .other_weight == ""
            ) {
                item.gross_weight = null;
                item.net_weight = null;
                item.net_net_weight = null;
                $.notify("Other Weight is required", "error");
            } else {
                item.net_weight =
                    item.gross_weight -
                    this.inputField.po_carton_info[this.selected_po_id]
                        .carton_weight;

                item.net_net_weight =
                    item.gross_weight -
                    this.inputField.po_carton_info[this.selected_po_id]
                        .other_weight;

                this.calculate_total_weight_and_net_total_weight(item);
                this.calculate_total();
            }
        },
        calculate_total_weight_and_net_total_weight(item) {
            item.total_net_weight = (
                item.packing_qty * item.net_weight
            ).toFixed(2);
            item.total_weight = (item.packing_qty * item.gross_weight).toFixed(
                2
            );
        },
        calculate_total() {
            let total_carton_qty = 0;
            let total_gross_weight = 0;
            let total_net_weight = 0;
            let total_net_net_weight = 0;

            Object.values(
                this.inputField.po_size_qty[this.selected_po_id]
            ).forEach(function (val) {
                if (val.carton) {
                    total_carton_qty += parseFloat(val.carton ?? 0);
                }
                if (val.gross_weight) {
                    total_gross_weight += parseFloat(val.gross_weight ?? 0);
                }
                if (val.net_weight) {
                    total_net_weight += parseFloat(val.net_weight ?? 0);
                }
                if (val.net_net_weight) {
                    total_net_net_weight += parseFloat(val.net_net_weight ?? 0);
                }
            });
            this.inputField.po_carton_info[this.selected_po_id].carton_qty =
                total_carton_qty.toFixed(2);
            this.inputField.po_carton_info[this.selected_po_id].gross_weight =
                total_gross_weight.toFixed(2);
            this.inputField.po_carton_info[this.selected_po_id].net_weight =
                total_net_weight.toFixed(2);
            this.inputField.po_carton_info[this.selected_po_id].net_net_weight =
                total_net_net_weight.toFixed(2);
        },
        store(e) {
            try {
                e.preventDefault();
                this.btn_disable = true;
                axios
                    .post("/production/packing/entry", {
                        field: this.inputField.final_size_qty_and_carton_info,
                    })
                    .then(function (response) {
                        if (response.data.type === "success") {
                            $.notify(response.data.message, response.data.type);

                            setTimeout(() => {
                                window.location.href =
                                    "/production/packing/list";
                            }, 50);
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        Select_common_gender(po_data) {
            if (this.select_common_gender) {
                po_data.forEach(val => {
                    val.gender = this.select_common_gender;
                });
            }
        },
        Select_common_kits(po_data) {
            po_data.forEach(val => {
                val.kits = this.select_common_kits;
            });
            this.calculatePoPackingKits(po_data);
        },
        Select_common_Packing_qty(po_data) {
            po_data.forEach(val => {
                val.packing_qty = this.select_common_packing_qty;
            });
            this.calculatePoPackingQty(po_data);
        },
        Select_common_Measurement(po_data) {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'solid') {
                po_data.forEach(item => {
                    Object.entries(item.carton_info).forEach(([key, value]) => {
                        value.carton_measurement = this.select_common_carton_measurement;
                        this.calculate_cbm(item, key);
                    });
                });
            }
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                po_data.forEach(item => {
                    Object.entries(item.carton_info).forEach(([key, value]) => {
                        if(value.packing_type =='Solid'){
                            value.carton_measurement = this.select_common_carton_measurement;
                            this.calculate_cbm(item, key);
                        }
                    });
                });
            }
        },
        Select_common_car_per_net_weight(po_data) {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'solid') {
                po_data.forEach(item => {
                    Object.entries(item.carton_info).forEach(([key, value]) => {

                        value.per_ctn_net_weight = this.select_common_carton_per_net_weight;
                        this.calculate_size_wise_per_ctn_net_weight_to_total_net_weight(value, item);
                    });
                });
            }
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                po_data.forEach(item => {
                    Object.entries(item.carton_info).forEach(([key, value]) => {
                        if(value.packing_type=='Solid'){
                            value.per_ctn_net_weight = this.select_common_carton_per_net_weight;
                            this.calculate_size_wise_per_ctn_net_weight_to_total_net_weight(value, item);
                        }
                    });
                });
            }
        },
        Select_common_car_per_gross_weight(po_data) {
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'solid') {
                po_data.forEach(item => {
                    Object.entries(item.carton_info).forEach(([key, value]) => {

                        value.per_ctn_gross_weight = this.select_common_carton_per_gross_weight;
                        this.calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(value, item);
                    });
                });
            }
            if (this.inputField.buyer == '51' && this.inputField.po_carton_info[this.selected_po_id].packing_type == 'combine') {
                po_data.forEach(item => {
                    Object.entries(item.carton_info).forEach(([key, value]) => {
                        if(value.packing_type=='Solid'){
                            value.per_ctn_gross_weight = this.select_common_carton_per_gross_weight;
                            this.calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(value, item);
                        }
                    });
                });
            }
        },
        Select_common_carton_qty(po_data) {
            po_data.forEach(item => {
                Object.entries(item.carton_info).forEach(([key, value]) => {

                    value.carton_qty = this.select_common_carton_qty;
                    this.calculate_total_carton_qty(item);
                    this.calculate_cbm(item, key);
                    this.calculate_size_wise_per_ctn_net_weight_to_total_net_weight(value, item);
                    this.calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(value, item)
                });
            });
        },
    },
};
</script>
<style>
.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}

/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}

#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1)>.autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}

.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
