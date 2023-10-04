<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Packing Edit
                    </h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal', '')">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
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
                    <div v-else>
                        <div class="px-3 d-flex flex-row-reverse" style="align-items: center; padding-bottom: 5px">
                            <div>
                                <vue-autosuggest v-model="query" :suggestions="filteredOptions" @focus="focusMe"
                                    @click="clickHandler" @input="onInputChange" @selected="onSelected"
                                    :get-suggestion-value="getSuggestionValue" :input-props="{
                                        id: 'autosuggest__input',
                                        class: 'form-control',
                                        placeholder: 'Add Po',
                                    }">
                                    <div slot-scope="{ suggestion }" style="
                                            display: flex;
                                            align-items: center;
                                        ">
                                        <div style="{ display: 'flex', color: 'navyblue'}">
                                            {{ suggestion.item.po_no }}
                                        </div>
                                    </div>
                                </vue-autosuggest>
                            </div>
                        </div>
                        <div class="px-3 w-100 table-responsive" style="max-height: calc(100vh - 250px)">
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

                                        <th scope="col">Po Delivery Date</th>
                                        <th scope="col">Po Qty</th>
                                        <th scope="col">Pre. Pck Qty</th>
                                        <th scope="col">
                                            Final Qty
                                            <i class="fa fa-plus"></i>
                                        </th>
                                        <th scope="col">Difference</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="po_data.length == 0">
                                        <td colspan="11" style="text-align: center">
                                            No Po Found
                                        </td>
                                    </tr>
                                    <tr v-for="(po, index) in po_data" :key="index">
                                        <td>{{ po.po_no }}</td>
                                        <td>{{ po.order_code }}</td>
                                        <td>{{ po.stl_no }}</td>
                                        <td>
                                            {{ po.po_delivery_country_name }}
                                        </td>
                                        <td>{{ po.color }}</td>

                                        <td>{{ po.po_ex_fty }}</td>
                                        <td>{{ po.po_qty }}</td>
                                        <td>{{ po.previous_packing_qty }}</td>
                                        <td v-if="po.lock_status == '1'" style="text-align: center"
                                            data-toggle="tooltip" data-placement="top"
                                            title="This PO ID has been locked by the commercial">
                                            <i class="fa fa-lock" aria-hidden="true"></i>
                                            <a href="#">
                                                {{ po.total_packing_qty }}
                                            </a>
                                        </td>
                                        <td v-else @click="getPoSizeqty(index)" style="text-align: center">
                                            <a href="#">
                                                {{ po.total_packing_qty }}
                                            </a>
                                        </td>
                                        <td>
                                            {{
                                            (po.total_packing_qty + po.previous_packing_qty) - po.po_qty
                                            }}
                                        </td>
                                        <td class="text-center" v-if="po.lock_status == '1'" data-toggle="tooltip"
                                            data-placement="top" title="This PO ID has been locked by the commercial">
                                            <button class="btn btn-xs btn-outline-danger">
                                                <i class="fa fa-lock" aria-hidden="true"></i>
                                            </button>
                                        </td>
                                        <td class="text-center" v-else>
                                            <button class="btn btn-xs btn-outline-danger" @click="removePoRow(index)">
                                                <i class="ace-icon fa fa-trash">
                                                </i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row m-0">
                            <div class="col p-0">
                                <div class="form-group text-center pull-right">
                                    <button type="button" class="btn btn-success" @click="update">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app>
            <!-- Po Size Qty  modal for Levies -->
            <v-dialog v-model="dialog" persistent max-width="900px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Po Size Qty
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div v-if="selected_po_index != null">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label">
                                            <input type="number" readonly="readonly" v-model="
                                                po_data[selected_po_index]
                                                    .carton_qty
                                            " class="form-control w-100" autocomplete="off" />
                                            <label for="carton_qty">Carton Qty</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="number" readonly="readonly" v-model="
                                                po_data[selected_po_index]
                                                    .net_weight
                                            " class="form-control w-100" autocomplete="off" />
                                            <label for="net_weight">Net Weight</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="number" v-model="
                                                po_data[selected_po_index]
                                                    .cbm
                                            " class="form-control w-100" autocomplete="off" />
                                            <label for="cbm">CBM</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="number" id="carton_weight" v-model="
                                                po_data[selected_po_index]
                                                    .carton_weight
                                            " class="form-control" autocomplete="off" />
                                            <label for="carton_weight">Carton Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label">
                                            <input type="number" readonly="readonly" v-model="
                                                po_data[selected_po_index]
                                                    .gross_weight
                                            " class="form-control w-100" autocomplete="off" />
                                            <label for="gross_weight">Gross Weight</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="number" readonly="readonly" v-model="
                                                po_data[selected_po_index]
                                                    .net_net_weight
                                            " class="form-control w-100" autocomplete="off" />
                                            <label for="net_net_weight">Net Net Weight</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="
                                                po_data[selected_po_index]
                                                    .carton_size
                                            " class="form-control w-100" autocomplete="off" />
                                            <label for="carton_size">Carton Size</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="number" id="other_weight" v-model="
                                                po_data[selected_po_index]
                                                    .other_weight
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
                                                <th scope="col" style="width: 82px">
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
                                            <tr v-for="(item, key) in po_data[
                                                selected_po_index
                                            ].po_size_qty" :key="key">
                                                <td>
                                                    {{
                                                        item.mr_product_pallete_name
                                                    }}
                                                </td>

                                                <td>{{ item.qty }}</td>
                                                <td>
                                                    {{
                                                        item.previous_packing_qty
                                                    }}
                                                </td>
                                                <td>
                                                    <input type="number" v-model="item.pcs_per_ctn"
                                                        @input="calculate_carton_and_packing_qty(item)"
                                                        style="width: 100%; border: 1px solid cadetblue; border-radius: 5px; text-align: center;" />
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
                                                    <input type="number" v-model="
                                                        item.packing_qty
                                                    " readonly="readonly" @change="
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
                                                                parseFloat(
                                                                    item.qty
                                                                ) +
                                                                parseFloat(
                                                                    item.qty
                                                                ) *
                                                                0.05
                                                                ? 'background:red'
                                                                : 'background:#e9ecef'
                                                        " />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="item.balance" readonly="readonly"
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
                                                        item.gross_weight
                                                    " @input="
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
                                                    <input type="number" v-model="
                                                        item.net_weight
                                                    " readonly="readonly" @input="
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
                                                    <input type="number" v-model="
                                                        item.total_weight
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
            <!-- Po Size Qty modal for Levies -->
            <!-- Po Size Qty  modal for all -->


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
                            <div class="container-fluid">
                                <div v-if="selected_po_index != null">
                                    <div class="row pt-3">
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="po_data[selected_po_index].carton_size" class="form-control w-100" autocomplete="off" />
                                                <label for="carton_size">Carton Size</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="po_data[selected_po_index].carton_qty" @input="calculate_size_wise_carton_qty()" class="form-control w-100" autocomplete="off" />
                                                <label for="carton_qty">Total Carton Qty</label>
                                            </div>
                                        </div>                                        
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="po_data[selected_po_index].cbm" @input="calculate_size_wise_cbm()" class="form-control w-100" autocomplete="off" />
                                                <label for="cbm">Total CBM</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="po_data[selected_po_index].net_weight" @input="calculate_size_wise_net_weight()" class="form-control w-100" autocomplete="off" />
                                                <label for="net_weight">Total Net Weight</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" @input="calculate_size_wise_gross_weight()" v-model="po_data[selected_po_index].gross_weight" class="form-control w-100" autocomplete="off" />
                                                <label for="gross_weight">Total Gross Weight</label>
                                            </div>
                                        </div>                                        
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="po_data[selected_po_index].net_net_weight" class="form-control w-100" autocomplete="off" />
                                                <label for="net_net_weight">Net Net Weight</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label" v-if="buyer_id=='51'">
                                                <input type="number" v-model="po_data[selected_po_index].lot_no" class="form-control" autocomplete="off" />
                                                <label for="lot_no">Lot No</label>
                                            </div>
                                        </div>                                        
                                    </div>
                                    <div class="row" v-if="buyer_id=='51' && po_data[selected_po_index].packing_type=='combine'">
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="po_data[selected_po_index].assort_carton_qty" @input="calculate_size_wise_carton_qty()" class="form-control" autocomplete="off" />
                                                <label for="assort_carton_qty">Total Assort Carton Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" @input="calculate_size_wise_cbm()" v-model="po_data[selected_po_index].assort_cbm" class="form-control" autocomplete="off" />
                                                <label for="assort_cbm">Total Assort CBM</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" @input="calculate_size_wise_net_weight()" v-model="po_data[selected_po_index].assort_net_weight" class="form-control" autocomplete="off"/>
                                                <label for="assort_net_weight">Total Assort Net Weight</label>
                                            </div>
                                        </div>
                                        <div class="col-3 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="number" @input="calculate_size_wise_gross_weight()" v-model="po_data[selected_po_index].assort_gross_weight" class="form-control" autocomplete="off" />
                                                <label for="assort_gross_weight">Total Assort Gross Weight</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="padding-left: 15px;" v-if="buyer_id=='51'">

                                        <div class="d-flex" style="justify-content: space-evenly; margin-top: 5px; width: 230px;">
                                            <div class="custom-control custom-radio">
                                                <input  name="packing_type" type="radio" id="assort" class="packing_type custom-control-input"
                                                    v-model="po_data[selected_po_index].packing_type" @change="check_packing_type()" value="assort" checked="true" />
                                                <label class="custom-control-label cursor-pointer" for="assort">
                                                    <b>Assort</b>
                                                </label>
                                            </div>
                                            <!-- @input="calculate_po_data()" -->
                                            <div class="custom-control custom-radio">
                                                <input  name="packing_type" type="radio" id="solid"  class="packing_type custom-control-input" v-model="po_data[selected_po_index].packing_type" @change="check_packing_type()" value="solid" />
                                                <label class="custom-control-label cursor-pointer" for="solid">
                                                    Solid
                                                </label>
                                            </div>
                                            <!-- @input="calculate_po_data()" -->
                                            <div class="custom-control custom-radio">
                                                <input name="packing_type" type="radio" id="combine" class="packing_type custom-control-input" v-model="po_data[selected_po_index].packing_type" @change="check_packing_type()" value="combine" />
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
                                                    <th scope="col" style="width: 82px">
                                                        Previous Packing Qty
                                                    </th>
                                                    <th scope="col" style="width: 100px">
                                                        Packing Qty
                                                    </th>
                                                    <th v-if="buyer_id=='51'&&(po_data[selected_po_index].packing_type=='assort'||po_data[selected_po_index].packing_type=='combine')" scope="col" style="width: 55px" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution">
                                                        <input type="number" @keyup.enter="Select_common_kits(po_data[selected_po_index].po_size_qty)" v-model="select_common_kits" style="width: 50px; border: 1px solid cadetblue; border-radius: 5px; text-align: center; background: white;" placeholder="Kits" data-toggle="tooltip" data-placement="bottom" title="Press Enter for Execution"/>
                                                    </th>
                                                    <th v-if="buyer_id=='51'" scope="col" class="p-0" style="width: 100px"> 
                                                        <table style="width: 100%; height: 65px;">
                                                            <tr>
                                                                <td style="width: 36.4px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'">
                                                                    Type
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'">
                                                                    Packing Qty
                                                                </td>
                                                                <td style="width: 100px;" class="p-0" data-toggle="tooltip" data-placement="bottom" title="xx/yy/zz" v-if="po_data[selected_po_index].packing_type=='solid' || po_data[selected_po_index].packing_type=='combine'">Carton Measurement</td>
                                                                <td style="width: 100px;" class="p-0">Carton Qty</td>
                                                                <td style="width: 100px;" class="p-0" scope="col">CBM</td>
                                                                <td style="width: 100px;" class="p-0" scope="col" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'">Per Ctn Net Weight</td>
                                                                <td style="width: 100px;" class="p-0">Net Weight</td>
                                                                <td style="width: 100px;" class="p-0" scope="col" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'">Per Ctn Gross Weight</td>
                                                                <td style="width: 100px;" class="p-0">Gross Weight</td>
                                                            </tr>
                                                        </table>
                                                    </th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="(item, key) in po_data[selected_po_index].po_size_qty">
                                                    <tr>
                                                        <td>
                                                            {{
                                                                item.mr_product_pallete_name
                                                            }}
                                                        </td>

                                                        <td>{{ item.qty }}</td>
                                                        <td>
                                                            {{
                                                                item.previous_packing_qty
                                                            }}
                                                        </td>
                                                        <td>
                                                            <input type="number" v-model="item.packing_qty" @input="calculatePoPackingQty(po_data[selected_po_index].po_size_qty);" style="width: 100%; border: 1px solid cadetblue; border-radius: 5px; text-align: center; height: 35px;" />
                                                        </td>
                                                        
                                                        <td v-if="buyer_id=='51'&&(po_data[selected_po_index].packing_type=='assort'||po_data[selected_po_index].packing_type=='combine')">
                                                            <!-- @input="calculate_total_po_info();" -->
                                                            <input type="number" v-model="item.kits" @input="calculatePoPackingKits(po_data[selected_po_index].po_size_qty)" style="width: 100%;border: 1px solid cadetblue; border-radius: 5px; text-align: center; height: 35px;"/>
                                                        </td>
                                                        <td v-if="buyer_id=='51'" class="p-0" scope="col" style="width: 100px">                                                    
                                                            <table >
                                                                <tr v-for="(car, c_key) in item.carton_info" :key="c_key">
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'">
                                                                        <button type="button" class="btn btn-success btn-sm" @click="item.carton_info.push({id: null, packing_type: null, packing_qty: null, carton_measurement: null,carton_qty: null, cbm: null, net_weight: null, gross_weight: null,per_ctn_net_weight: null, per_ctn_gross_weight: null})" v-if="c_key==0">
                                                                            <i class="fa fa-plus-circle" aria-hidden="true"></i>
                                                                        </button>                                                                
                                                                        <button type="button" class="btn btn-danger btn-sm" @click="item.carton_info.splice(c_key, 1);
                                                                        calculate_total_carton_qty(item); calculate_total_cbm(item);calculate_total_net_weight(item);calculate_total_gross_weight(item);" v-else>
                                                                            <i class="fa fa-minus-circle" aria-hidden="true"></i>
                                                                        </button>
                                                                        <!-- calculate_total_po_info()-->
                                                                    </td>
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'">
                                                                        <v-select @input="check_size_wise_packing_type(item, c_key)" style="width: 100px;" class="select-data " v-model="car.packing_type" :options="['Assort', 'Solid']" placeholder="Type" autocomplete="off">
                                                                        </v-select>
                                                                    </td>
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'">
                                                                        <input type="number" v-model="car.packing_qty"  style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'">
                                                                        <input type="text" v-model="car.carton_measurement" :readonly="car.packing_type=='Assort'&&po_data[selected_po_index].packing_type=='combine'" :style="car.packing_type=='Assort'&&po_data[selected_po_index].packing_type=='combine' ? 'background-color: #d4d4de; opacity: 1;':''" @input="calculate_cbm(item, c_key);" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                    <td style="width: 100px;"  class="p-0">
                                                                        <input type="number" v-model="car.carton_qty" @input="calculate_total_carton_qty(item);calculate_cbm(item, c_key);calculate_size_wise_per_ctn_net_weight_to_total_net_weight(car, item);calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(car, item);" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                    <td style="width: 100px;"  class="p-0">
                                                                        <input type="number" v-model="car.cbm" @input="calculate_total_cbm(item);calculate_total_po_info();" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                    <td style="width: 100px;"  class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'">
                                                                        <input type="number" v-model="car.per_ctn_net_weight" :readonly="car.packing_type=='Assort'&&po_data[selected_po_index].packing_type=='combine'" :style="car.packing_type=='Assort'&&po_data[selected_po_index].packing_type=='combine' ? 'background-color: #d4d4de; opacity: 1;':''" @input="calculate_size_wise_per_ctn_net_weight_to_total_net_weight(car, item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                    <td style="width: 100px;"  class="p-0">
                                                                        <input type="number" v-model="car.net_weight" @input="calculate_total_net_weight(item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                    <td style="width: 100px;"  class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'">
                                                                        <input type="number" v-model="car.per_ctn_gross_weight" @input="calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(car, item);" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;" :readonly="car.packing_type=='Assort'&&po_data[selected_po_index].packing_type=='combine'" :style="car.packing_type=='Assort'&&po_data[selected_po_index].packing_type=='combine' ? 'background-color: #d4d4de; opacity: 1;':''"/>
                                                                    </td>
                                                                    <td style="width: 100px;"  class="p-0">
                                                                        <input type="number" v-model="car.gross_weight" @input="calculate_total_gross_weight(item)" style="width: 100px;border: 1px solid cadetblue; border-radius: 5px;height: 35px; text-align: center;"/>
                                                                    </td>
                                                                </tr>
                                                            </table> 
                                                        </td>
                                                    </tr>
                                                    <tr v-if="buyer_id=='51'&&item.carton_info.length>1" style="background: #A2C579;">
                                                        <th scope="col">Total</th>
                                                        <th scope="col"></th>
                                                        <th scope="col" style="width: 82px">
                                                        </th>
                                                        <th scope="col" style="width: 100px">
                                                        </th>
                                                        <th v-if="buyer_id=='51'&&(po_data[selected_po_index].packing_type=='assort'||po_data[selected_po_index].packing_type=='combine')"></th>
                                                        <th v-if="buyer_id=='51'" class="p-0">
                                                            <table style="width: 100%;height: 28.4px;">
                                                                <tr>
                                                                    <td style="width: 36.4px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'"></td>
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'"></td>
                                                                    <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                    <td style="width: 100px;" class="p-0">{{ item.carton_qty }}</td>
                                                                    <td style="width: 100px;" class="p-0" scope="col">{{ item.cbm }}</td>
                                                                    <td style="width: 100px;" class="p-0" scope="col" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                    <td style="width: 100px;" class="p-0">{{ item.net_weight }}</td>
                                                                    <td style="width: 100px;" class="p-0" scope="col" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                    <td style="width: 100px;" class="p-0">{{ item.gross_weight }}</td>
                                                                </tr>
                                                            </table>
                                                        </th>
                                                    </tr>
                                                </template>
                                            </tbody>
                                            <tfoot>
                                                <tr style="background:#089eaf; color: white;position: sticky;bottom: 0;">
                                                    <th scope="col">Total</th>
                                                    <th scope="col">{{ Po_Total_Qty }}</th>
                                                    <th scope="col"></th>
                                                    <th scope="col" style="width: 100px">
                                                        {{ Po_Packing_Qty }}
                                                    </th>
                                                    <th scope="col" v-if="buyer_id=='51'&&(po_data[selected_po_index].packing_type=='assort'||po_data[selected_po_index].packing_type=='combine')">
                                                        {{ po_total_kits }}
                                                    </th>
                                                    <th v-if="buyer_id=='51'" class="p-0">
                                                        <table style="width: 100%;height: 28.4px;">
                                                            <tr>
                                                                <td style="width: 36.4px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0">{{ grand_total_carton_qty }}</td>
                                                                <td style="width: 100px;" class="p-0" scope="col">{{ grand_total_cbm }}</td>
                                                                <td style="width: 100px;" class="p-0" scope="col" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0">{{ grand_total_net_weight }}</td>
                                                                <td style="width: 100px;" class="p-0" scope="col" v-if="po_data[selected_po_index].packing_type=='solid'||po_data[selected_po_index].packing_type=='combine'"></td>
                                                                <td style="width: 100px;" class="p-0">{{ grand_total_gross_weight }}</td>
                                                            </tr>
                                                        </table>
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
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
            <!-- Po Size Qty modal for all -->
        </v-app>
    </div>
</template>

<script>
import { VueAutosuggest } from "vue-autosuggest";
export default {
    components: {
        VueAutosuggest,
    },
    name: "Packing_Edit",
    props: ["data"],
    data() {
        return {
            grand_total_carton_qty: null,
            grand_total_cbm: null,
            grand_total_net_weight: null,
            grand_total_gross_weight: null,
            po_total_kits: null,

            select_common_gender: null,
            select_common_kits: null,
            selected_po_index: null,
            dialog: false,
            all_dialog: false,
            base_url: window.location.origin,
            loader: true,
            po_data: [],
            packing_no: null,
            buyer_id: null,
            query: "",
            selected: "",
            suggestions: {
                data: [],
            },
            Po_Total_Qty: null,
            Po_Packing_Qty: null,
        };
    },
    created() {
        this.po_data = this.data.value;
        this.packing_no = this.data.packing_no;
        this.buyer_id = this.data.buyer_id;
        this.loader = false;
    },
    computed: {
        filteredOptions() {
            return [
                {
                    data: this.suggestions.data.filter((option) => {
                        return (
                            option.po_no
                                .toLowerCase()
                                .indexOf(this.query.toLowerCase()) > -1
                        );
                    }),
                },
            ];
        },
    },
    methods: {
        check_size_wise_packing_type(item, key) {
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'combine') {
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
        calculate_size_wise_net_weight(car, item) {
            if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_net_weight) > 0) {
                car.net_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_net_weight)).toFixed(2);
                this.calculate_total_net_weight(item);
            }
        },
        calculate_size_wise_gross_weight(car, item) {
            if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_gross_weight) > 0) {
                car.gross_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_gross_weight)).toFixed(2);
                this.calculate_total_gross_weight(item);
            }
        },
        calculate_po_data() {
            Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(item => {
                Object.entries(item.carton_info).forEach(([c_key, value]) => {
                    if (value.cbm == null || value.cbm == '' || value.cbm == '0') {
                        this.calculate_cbm(item, c_key);
                    }
                });
            });
        },
        calculate_size_wise_per_ctn_net_weight_to_total_net_weight(car, item) {
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'solid') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_net_weight) > 0) {
                    car.net_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_net_weight)).toFixed(2);
                    this.calculate_total_net_weight(item);
                }
            }
            if (car.packing_type == 'Solid' && this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'combine') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_net_weight) > 0) {
                    car.net_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_net_weight)).toFixed(2);
                    this.calculate_total_net_weight(item);
                }
            }
        },
        calculate_size_wise_per_ctn_gross_weight_to_total_gross_weight(car, item) {
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'solid') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_gross_weight) > 0) {
                    car.gross_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_gross_weight)).toFixed(2);
                    this.calculate_total_gross_weight(item);
                }
            }
            if (car.packing_type == 'Solid' && this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'combine') {
                if (parseFloat(car.carton_qty) > 0 && parseFloat(car.per_ctn_gross_weight) > 0) {
                    car.gross_weight = (parseFloat(car.carton_qty) * parseFloat(car.per_ctn_gross_weight)).toFixed(2);
                    this.calculate_total_gross_weight(item);
                }
            }
        },
        calculate_total_carton_qty(item) {
            let grand_total_carton_qty = 0;
            Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                let carton_qty = 0;
                Object.values(value.carton_info).forEach(el => {
                    carton_qty += el.carton_qty == null || el.carton_qty == '' ? 0 : parseFloat(el.carton_qty);
                });
                value.carton_qty = parseFloat(carton_qty).toFixed(2);

                grand_total_carton_qty += carton_qty;
            });
            this.grand_total_carton_qty = parseFloat(grand_total_carton_qty).toFixed(2);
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
            if (this.buyer_id == '51') {
                let grand_total_gross_weight = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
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
            if (this.buyer_id == '51') {
                let grand_total_net_weight = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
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
            Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                let cbm = 0;
                Object.values(value.carton_info).forEach(el => {
                    cbm += el.cbm == null || el.cbm == ''||isNaN(el.cbm) ? 0 : parseFloat(el.cbm);
                });
                value.cbm = parseFloat(cbm).toFixed(2);

                grand_total_cbm += cbm;
            });
            this.grand_total_cbm = parseFloat(grand_total_cbm).toFixed(2);
        },
        calculate_cbm(item, key) {
            let carton_measurement = item.carton_info[key].carton_measurement != null ? item.carton_info[key].carton_measurement.trim() : '';
            let carton_qty = item.carton_info[key].carton_qty != null ? item.carton_info[key].carton_qty : '';
            if (carton_measurement.length != 0 && carton_qty.length != 0 && this.po_data[this.selected_po_index].packing_type == 'solid') {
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
            if (item.carton_info[key].packing_type == 'Solid' && carton_measurement.length != 0 && carton_qty.length != 0 && this.po_data[this.selected_po_index].packing_type == 'combine') {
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
            if (this.po_data[this.selected_po_index].packing_type == 'assort' || this.po_data[this.selected_po_index].packing_type == 'combine') {
                this.calculate_size_wise_carton_qty();
                this.calculate_size_wise_cbm();
                this.calculate_size_wise_net_weight();
                this.calculate_size_wise_gross_weight();
            }
        },
        clickHandler(item) {
            // event fired when clicking on the input
        },
        onSelected(item) {
            this.selected = item.item;
            this.po_data.push(item.item);
        },
        onInputChange(text) {
            // event fired when the input changes
            if (text.trim().length != 0) {
                axios
                    .get("/production/packing/getPoAsSuggestion", {
                        params: {
                            po_no: text.trim(),
                            packing_no: this.packing_no,
                            buyer_id: this.buyer_id,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.suggestions.data = response.data.value;
                        } else {
                            this.suggestions.data = [];
                        }
                    });
            }
        },
        /**
         * This is what the <input/> value is set to when you are selecting a suggestion.
         */
        getSuggestionValue(suggestion) {
            return suggestion.item.name;
        },
        focusMe(e) {
            // console.log(e); // FocusEvent
        },
        removePoRow(index) {
            this.selected_po_index = null;
            this.po_data.splice(index, 1);
        },
        getPoSizeqty(index) {
            this.selected_po_index = index;
            var Po_Total_Qty = 0;
            var Po_Packing_Qty = 0;
            this.select_common_gender = null;
            this.select_common_kits = null;
            Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(function (val) {
                Po_Total_Qty += val.qty != null && val.qty != '' ? parseInt(val.qty) : 0;
                Po_Packing_Qty += val.packing_qty != null && val.packing_qty != '' ? parseInt(val.packing_qty) : 0;
            });
            this.Po_Total_Qty = Po_Total_Qty;
            this.Po_Packing_Qty = Po_Packing_Qty;
            // if (this.buyer_id == 68) {
            //     this.dialog = true;
            // } else {
            this.calculate_total_po_info();
            this.all_dialog = true;
            // }
        },
        calculate_size_wise_carton_qty() {
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'assort') {
                this.po_data[this.selected_po_index].assort_carton_qty = this.po_data[this.selected_po_index].carton_qty;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'assort') && (parseFloat(this.po_data[this.selected_po_index].assort_carton_qty) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_carton_qty = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let carton_qty = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.carton_qty = (((parseFloat(this.po_data[this.selected_po_index].assort_carton_qty)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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

            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'combine') && (parseFloat(this.po_data[this.selected_po_index].assort_carton_qty) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_carton_qty = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let carton_qty = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.values(value.carton_info).forEach(el => {
                            if (el.packing_type == 'Assort') {
                                el.carton_qty = (((parseFloat(this.po_data[this.selected_po_index].assort_carton_qty)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'assort') {
                this.po_data[this.selected_po_index].assort_cbm = this.po_data[this.selected_po_index].cbm;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'assort') && (parseFloat(this.po_data[this.selected_po_index].assort_cbm) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_cbm = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let cbm = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.cbm = (((parseFloat(this.po_data[this.selected_po_index].assort_cbm)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'combine') && (parseFloat(this.po_data[this.selected_po_index].assort_cbm) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_cbm = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let cbm = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.values(value.carton_info).forEach(el => {
                            if (el.packing_type == 'Assort') {
                                el.cbm = (((parseFloat(this.po_data[this.selected_po_index].assort_cbm)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
        calculate_size_wise_net_weight() {
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'assort') {
                this.po_data[this.selected_po_index].assort_net_weight = this.po_data[this.selected_po_index].net_weight;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'assort') && (parseFloat(this.po_data[this.selected_po_index].assort_net_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_net_weight = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let net_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.net_weight = (((parseFloat(this.po_data[this.selected_po_index].assort_net_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'combine') && (parseFloat(this.po_data[this.selected_po_index].assort_net_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_net_weight = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let net_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            if (el.packing_type == 'Assort') {
                                el.net_weight = (((parseFloat(this.po_data[this.selected_po_index].assort_net_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
        calculate_size_wise_gross_weight() {
            if (this.buyer_id == '51' && this.po_data[this.selected_po_index].packing_type == 'assort') {
                this.po_data[this.selected_po_index].assort_gross_weight = this.po_data[this.selected_po_index].gross_weight;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    Object.entries(value.carton_info).forEach(([c_key, el]) => {
                        if (c_key > 0) {
                            value.carton_info.splice(c_key, 1);
                        }
                    });
                });
            }
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'assort') && (parseFloat(this.po_data[this.selected_po_index].assort_gross_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_gross_weight = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let gross_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            el.gross_weight = (((parseFloat(this.po_data[this.selected_po_index].assort_gross_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
            if (this.buyer_id == '51' && (this.po_data[this.selected_po_index].packing_type == 'combine') && (parseFloat(this.po_data[this.selected_po_index].assort_gross_weight) > 0) && (parseFloat(this.po_total_kits) > 0)) {
                let grand_total_gross_weight = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(value => {
                    let gross_weight = 0;
                    if (parseFloat(value.kits) > 0 && parseFloat(value.packing_qty) > 0) {
                        Object.entries(value.carton_info).forEach(([c_key, el]) => {
                            if (el.packing_type == 'Assort') {
                                el.gross_weight = (((parseFloat(this.po_data[this.selected_po_index].assort_gross_weight)) / (parseFloat(this.po_total_kits))) * (parseFloat(value.kits))).toFixed(2);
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
        calculate_total_po_info() {

            if (this.buyer_id == '51') {
                let grand_total_carton_qty = 0;
                let grand_total_cbm = 0;
                let grand_total_net_weight = 0;
                let grand_total_gross_weight = 0;
                let po_total_kits = 0;
                Object.values(this.po_data[this.selected_po_index].po_size_qty).forEach(function (val) {
                    val.kits = val.kits == null || val.kits == '' || isNaN(val.kits) ? 0 : parseFloat(val.kits);
                    po_total_kits += val.kits;

                    let total_carton_qty = 0;
                    let total_cbm = 0;
                    let total_net_weight = 0;
                    let total_gross_weight = 0;

                    Object.values(val.carton_info).forEach(el => {
                        el.carton_qty = el.carton_qty == null || el.carton_qty == '' || isNaN(el.carton_qty) ? 0 : parseFloat(el.carton_qty);
                        total_carton_qty += parseFloat(el.carton_qty);
                        el.cbm = el.cbm == null || el.cbm == '' || isNaN(el.cbm) ? 0 : parseFloat(el.cbm);
                        total_cbm += parseFloat(el.cbm);
                        el.net_weight = el.net_weight == null || el.net_weight == '' || isNaN(el.net_weight) ? 0 : parseFloat(el.net_weight);
                        total_net_weight += parseFloat(el.net_weight);
                        el.gross_weight = el.gross_weight == null || el.gross_weight == '' || isNaN(el.gross_weight) ? 0 : parseFloat(el.gross_weight);
                        total_gross_weight += parseFloat(el.gross_weight);

                    });
                    val.carton_qty = parseFloat(total_carton_qty).toFixed(2);
                    grand_total_carton_qty += parseFloat(val.carton_qty);
                    val.cbm = parseFloat(total_cbm).toFixed(2);
                    grand_total_cbm += parseFloat(val.cbm);
                    val.net_weight = parseFloat(total_net_weight).toFixed(2);
                    grand_total_net_weight += parseFloat(val.net_weight);
                    val.gross_weight = parseFloat(total_gross_weight).toFixed(2);
                    grand_total_gross_weight += parseFloat(val.gross_weight);
                });
                this.po_total_kits = parseFloat(po_total_kits).toFixed(2);
                this.grand_total_carton_qty = parseFloat(grand_total_carton_qty).toFixed(2);
                this.grand_total_cbm = parseFloat(grand_total_cbm).toFixed(2);
                this.grand_total_net_weight = parseFloat(grand_total_net_weight).toFixed(2);
                this.grand_total_gross_weight = parseFloat(grand_total_gross_weight).toFixed(2);
            }
        },
        done() {
            let cbm = this.po_data[this.selected_po_index].cbm;
            let gross_weight = this.po_data[this.selected_po_index].gross_weight;
            let net_weight = this.po_data[this.selected_po_index].net_weight;
            let lot_no = this.po_data[this.selected_po_index].lot_no;
            let packing_type = this.po_data[this.selected_po_index].packing_type;
            let carton_qty = this.po_data[this.selected_po_index].carton_qty;
            let self = this;

            // let overed_qty = false;
            let kits_null_found = false;
            let carton_measurement_null_found = false;
            let carton_qty_null_found = false;
            let cbm_null_found = false;
            let net_weight_null_found = false;
            let gross_weight_null_found = false;
            Object.values(
                this.po_data[this.selected_po_index].po_size_qty
            ).forEach(function (val) {
                // if (val.packing_qty > parseFloat(val.qty) + parseFloat(val.qty) * 0.05) {
                //     overed_qty = true;
                // }

                if (self.buyer_id == '51' && (parseFloat(val.qty) > 0) && (packing_type == 'assort' || packing_type == 'combine') && (val.kits == null || val.kits == '')) {
                    kits_null_found = true
                }

                if (self.buyer_id == '51' && (parseFloat(val.qty) > 0)) {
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

            if (this.buyer_id == '51' && (isNaN(parseFloat(carton_qty)) || parseFloat(carton_qty) == 0)) {
                $.notify("Carton Qty is required", "error");
            } 
            // else if (this.buyer_id == '51' && (parseFloat(this.grand_total_carton_qty) != parseFloat(carton_qty))) {
            //     $.notify("Total Carton Qty and Size wise total Carton Qty are not matched", "error");
            // } 
            else if (this.buyer_id == '51' && (isNaN(parseFloat(cbm)) || parseFloat(cbm) == 0)) {
                $.notify("CBM is required", "error");
            } 
            // else if (this.buyer_id == '51' && (parseFloat(this.grand_total_cbm) != parseFloat(cbm))) {
            //     $.notify("Total CBM and Size wise total CBM are not matched", "error");
            // } 
            else if (this.buyer_id == '51' && (isNaN(parseFloat(gross_weight)) || parseFloat(gross_weight) == 0)) {
                $.notify("Gross Weight is required", "error");
            } 
            // else if (this.buyer_id == '51' && (parseFloat(this.grand_total_gross_weight) != parseFloat(gross_weight))) {
            //     $.notify("Total Gross Weight and Size wise total Gross Weight are not matched", "error");
            // }
             else if (this.buyer_id == '51' && (isNaN(parseFloat(net_weight)) || parseFloat(net_weight) == 0)) {
                $.notify("Net Weight is required", "error");
            } 
            // else if (this.buyer_id == '51' && (parseFloat(this.grand_total_net_weight) != parseFloat(net_weight))) {
            //     $.notify("Total Net Weight and Size wise total Net Weight are not matched", "error");
            // } 
            else if (this.buyer_id == '51' && (lot_no == null || lot_no.trim().length == 0)) {
                $.notify("Lot No is required", "error");
            } 
            // else if (this.buyer_id == '51' && kits_null_found) {
            //     $.notify("kits is required", "error");
            // }
            //  else if (this.buyer_id == '51' && carton_measurement_null_found) {
            //     $.notify("Size Wise Carton Measurement is required", "error");
            // } 
            // else if (this.buyer_id == '51' && carton_qty_null_found) {
            //     $.notify("Size Wise Carton Quantity is required", "error");
            // } 
            // else if (this.buyer_id == '51' && cbm_null_found) {
            //     $.notify("Size Wise CBM is required", "error");
            // } 
            // else if (this.buyer_id == '51' && net_weight_null_found) {
            //     $.notify("Size Wise Net Weight is required", "error");
            // }
            // else if (this.buyer_id == '51' && gross_weight_null_found) {
            //     $.notify("Size Wise Gross Weight is required", "error");
            // }


            // else if (overed_qty) {
            //     $.notify("Maximum Shift Qty 5%", "error");
            // } 
            else {
                let total_packing_qty = 0;

                Object.values(
                    this.po_data[this.selected_po_index].po_size_qty
                ).forEach((val) => {
                    if (val.packing_qty) {
                        total_packing_qty += parseFloat(val.packing_qty ?? 0);
                    }
                });

                this.po_data[this.selected_po_index].total_packing_qty =
                    total_packing_qty;
                this.selected_po_index = null;
                this.dialog = false;
                this.all_dialog = false;
            }
        },
        calculatePoPackingQty(po) {
            var Po_Packing_Qty = 0;
            Object.values(po).forEach(function (val) {
                Po_Packing_Qty += val.packing_qty != '' && val.packing_qty != null ? parseInt(val.packing_qty) : 0;
            });
            this.Po_Packing_Qty = Po_Packing_Qty;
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
                typeof this.po_data[this.selected_po_index].carton_weight ==
                "undefined" ||
                this.po_data[this.selected_po_index].carton_weight == ""
            ) {
                item.gross_weight = null;
                item.net_weight = null;
                item.net_net_weight = null;
                $.notify("Carton Weight is required", "error");
            } else if (
                typeof this.po_data[this.selected_po_index].other_weight ==
                "undefined" ||
                this.po_data[this.selected_po_index].other_weight == ""
            ) {
                item.gross_weight = null;
                item.net_weight = null;
                item.net_net_weight = null;
                $.notify("Other Weight is required", "error");
            } else {
                item.net_weight =
                    item.gross_weight -
                    this.po_data[this.selected_po_index].carton_weight;

                item.net_net_weight =
                    item.gross_weight -
                    this.po_data[this.selected_po_index].other_weight;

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
                this.po_data[this.selected_po_index].po_size_qty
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
            this.po_data[this.selected_po_index].carton_qty =
                total_carton_qty.toFixed(2);
            this.po_data[this.selected_po_index].gross_weight =
                total_gross_weight.toFixed(2);
            this.po_data[this.selected_po_index].net_weight =
                total_net_weight.toFixed(2);
            this.po_data[this.selected_po_index].net_net_weight =
                total_net_net_weight.toFixed(2);
        },
        update(e) {
            e.preventDefault();
            axios
                .put("/production/packing/entry/" + this.packing_no, {
                    po_data: this.po_data,
                })
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);

                        setTimeout(() => {
                            window.location.href = "/production/packing/list";
                        }, 50);
                    }
                });
        },
        Select_common_gender(po_data) {
            if (this.select_common_gender) {
                Object.values(po_data).forEach(val => {
                    val.gender = this.select_common_gender;
                });
            }
        },
        Select_common_kits(po_data) {           
            Object.values(po_data).forEach(val => {
                val.kits = this.select_common_kits;
            });
            this.calculatePoPackingKits(po_data);
            // this.calculate_total_po_info();            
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
    },
};
</script>

<style scoped>
.demo {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
        Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
}

input {
    /* width: 260px; */
    /* padding: 0.5rem; */
}

ul {
    width: 100%;
    color: rgba(30, 39, 46, 1);
    list-style: none;
    margin: 0;
    padding: 0.5rem 0 0.5rem 0;
}

li {
    margin: 0 0 0 0;
    border-radius: 5px;
    padding: 0.75rem 0 0.75rem 0.75rem;
    display: flex;
    align-items: center;
}

li:hover {
    cursor: pointer;
}

.autosuggest-container {
    display: flex;
    justify-content: center;
    width: 280px;
}

#autosuggest {
    width: 100%;
    display: block;
}

.autosuggest__results-item--highlighted {
    background-color: rgba(51, 217, 178, 0.2);
}

.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
    left: 574px;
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

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
    z-index: 10030 !important;
}
</style>
