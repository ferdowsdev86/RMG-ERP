<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="col-12">
                        <app-datatable :options="options" :dataUrl="dataUrl" :pagination="false" />

                        <pagination v-if="options.responseData.length > 0" v-model="options.request.page" :records="options.meta.total" :per-page="options.meta.per_page" @paginate="getListData(dataUrl)"/>
                    </div>
                    <v-app>
                        <!-- start pi modal -->
                        <v-dialog v-model="dialog" persistent max-width="800px">
                            <v-card>
                                <v-card-title class="modal-card-title" style="padding: 2px 24px 2px !important;">
                                    <div class="d-flex justify-content-between"
                                        style="align-items: center; padding-bottom: 2px; width: 100%; font-family: 'Times New Roman', serif;">
                                        <h3 style="color: #25a7b5; font-weight: bold; font-family: 'Times New Roman', serif;">
                                            Initial Inventory
                                        </h3>
                                    </div>
                                </v-card-title>

                                <v-card-text class="card-padding">
                                    <v-container class="px-0">
                                        <div class="row border">
                                            <div class="col-12">
                                                <table class="table table-sm table-bordered table-hover"
                                                    style="display: table; margin-bottom: 0rem;">
                                                    <thead></thead>
                                                    <tbody>
                                                        <tr>
                                                            <th scope="col">
                                                                Invoice No
                                                            </th>
                                                            <td>
                                                                {{ fields.inv_no }}
                                                            </td>
                                                            <th scope="col">
                                                                Gate In No
                                                            </th>
                                                            <td>
                                                                {{ fields.gate_in_code }}
                                                            </td>
                                                            <th scope="col">
                                                                Challan No
                                                            </th>
                                                            <td>
                                                                {{ fields.challan_no }}
                                                            </td>
                                                        </tr>
                                                        <tr>

                                                            <th scope="col">
                                                                PKG Qty
                                                            </th>
                                                            <td>
                                                                <input type="text" v-model="fields.package" class="form-control" id="pkg_qty"/>
                                                            </td>
                                                            <th scope="col">
                                                                PKG Uom
                                                            </th>
                                                            <td>
                                                                <v-select class="select-data" id="pkg_uom" v-model="fields.pkg_uom_id" :options="Object.values(uoms)" label="measurement_short_name"
                                                                    :reduce="(uom) => uom.id" >
                                                                </v-select>
                                                            </td>
                                                            <th scope="col">
                                                                Value
                                                            </th>
                                                            <td>
                                                                {{ fields.pkg_value }}
                                                            </td>
                                                        </tr>
                                                        <tr>

                                                            <th scope="col">
                                                                Ship Mode
                                                            </th>
                                                            <td>
                                                                {{ fields.shipping_mode_name }}
                                                            </td>
                                                            <th scope="col">
                                                                BL No
                                                            </th>
                                                            <td>
                                                                {{ fields.transp_doc_no1 }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-12">
                                                <div class="w-100 table-responsive" style="max-height: 385px;">
                                                    <table class="table table-sm table-bordered table-hover"
                                                        style="display: table; margin-bottom: 0rem;">
                                                        <thead>
                                                            <tr class="sticky-top" style="background: aliceblue;">
                                                                <th scope="col" class="text-center">
                                                                    PI NO
                                                                </th>
                                                                <th scope="col" class="text-center">
                                                                    Item
                                                                </th>
                                                                <th scope="col" class="text-center">
                                                                    Color
                                                                </th>
                                                                <th scope="col" class="text-center">
                                                                    Article
                                                                </th>
                                                                <th scope="col" class="text-center">
                                                                    Challan Qty
                                                                </th>
                                                                <th scope="col" class="text-center" style="width:120px;"
                                                                    v-if="parseInt(fields.mr_cat_id) === 1">
                                                                    Receive Qty
                                                                </th>
                                                                <th scope="col" class="text-center" style="width: 105px;"
                                                                    v-if="parseInt(fields.mr_cat_id) === 1">
                                                                    Width
                                                                </th>
                                                                <th scope="col" class="text-center">
                                                                    UOM
                                                                </th>
                                                                <th v-if="parseInt(fields.mr_cat_id) === 1" scope="col"
                                                                    class="text-center" style="width: 105px;">
                                                                    Roll Qty
                                                                </th>
                                                                <th scope="col" style="width: 105px;" class="text-center"
                                                                    v-else>
                                                                    Qty
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <tr v-for="(item, j) in fields.pi_data" :key="j">
                                                                <td class="text-center">{{ item.pi_no }}</td>
                                                                <td class="text-center">{{ item.item_name }}</td>
                                                                <td class="text-center"> {{ item.clr_name }}</td>
                                                                <td class="text-center"> {{ item.article_name }}</td>
                                                                <td class="text-center"> {{ item.qty }}</td>
                                                                <td :class="item.act_qty ? 'table-warning' : 'table-danger'"
                                                                    v-if="parseInt(fields.mr_cat_id) === 1">
                                                                    <input type="text" v-model="item.act_qty"
                                                                        class="form-control text-center bg-white"
                                                                        autocomplete="off"
                                                                        style="text-align: center;width:120px;" />
                                                                </td>
                                                                <td :class="item.cutable_width ? 'table-warning' : 'table-danger'"
                                                                    v-if="parseInt(fields.mr_cat_id) === 1">
                                                                    <input type="number" v-model="item.cutable_width"
                                                                        class="form-control text-center bg-white" id="width"
                                                                        style="text-align: center;" />
                                                                </td>
                                                                <td class="text-center">{{ item.pi_uom }}</td>
                                                                <td
                                                                    :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                    <input type="text" v-model="item.receive_qty"
                                                                        class="form-control text-center bg-white"
                                                                        autocomplete="off" style="text-align: center;" />
                                                                </td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" style="justify-content: space-around;">
                                            <div class="col-4" v-for="(
                                                                                    file, file_key
                                                                                ) in fields.files" :key="file_key">
                                                <img class="" :src="url + file.file" alt="Image Not Found"
                                                    style="max-height: 150px;" />
                                            </div>
                                        </div>
                                    </v-container>

                                </v-card-text>
                                <v-card-actions>
                                    <v-spacer></v-spacer>
                                    <v-btn color="blue darken-1" text @click="dialog = false">
                                        Close
                                    </v-btn>
                                    <v-btn color="blue darken-1" style="color: white;" @click="save">
                                        Save
                                    </v-btn>
                                </v-card-actions>
                            </v-card>
                        </v-dialog>
                        <!-- end pi modal -->

                        <div id="splTrack-modal" v-if="saveRollModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                            class="modal fade show" style="
                                display: block;
                                padding-left: 0px;
                                background: rgba(0, 0, 0, 0.5);
                                overflow: scroll;z-index: 99999 !important;
                            " aria-modal="true">
                            <div role="document" class="modal-dialog modal-lg">
                                <div class="modal-content text-center" style="width: 500px;margin: 150px auto;">
                                    <h5 class="delete_title font-weight-bold" style="margin:10px auto;font-size: 16px;">Are you sure to save roll information and go to next screen?</h5>
                                    <div style="padding: 5px 30px;text-align: center; ">
                                        <button text @click="saveRoll(1)" class="btn btn-success btn-sm text-white mr-5">
                                            <i v-if="nextBtnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-check-circle"></i> Yes, Proceed
                                        </button>
                                        <button text @click="saveRollModal = false" class="btn btn-danger btn-sm text-white mr-5">
                                            <i class="fa fa-times-circle"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="splTrack-modal" v-if="savePkgModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                            class="modal fade show" style="
                                display: block;
                                padding-left: 0px;
                                background: rgba(0, 0, 0, 0.5);
                                overflow: scroll;z-index: 99999 !important;
                            " aria-modal="true">
                            <div role="document" class="modal-dialog modal-lg">
                                <div class="modal-content text-center" style="width: 500px;margin: 150px auto;">
                                    <h5 class="delete_title font-weight-bold" style="margin:10px auto;font-size: 16px;">Are you sure to submit data?</h5>
                                    <div style="padding: 5px 30px;text-align: center; ">
                                        <button text @click="savePkgBtn()" class="btn btn-success btn-sm text-white mr-5">
                                            <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-check-circle"></i> Yes, Submit
                                        </button>
                                        <button text @click="savePkgModal = false" class="btn btn-danger btn-sm text-white mr-5">
                                            <i class="fa fa-times-circle"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div id="splTrack-modal" v-if="proceedScreenModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                            class="modal fade show" style="
                                display: block;
                                padding-left: 0px;
                                background: rgba(0, 0, 0, 0.5);
                                overflow: scroll;z-index: 99999 !important;
                            " aria-modal="true">
                            <div role="document" class="modal-dialog modal-lg">
                                <div class="modal-content text-center" style="width: 500px;margin: 150px auto;">
                                    <h5 class="delete_title font-weight-bold" style="margin:10px auto;font-size: 16px;"><i class="las la-desktop" style="font-size:16px;"></i> Choose Entry Screen</h5>
                                    <div style="padding: 5px 30px;text-align: center; display:flex;justify-content: space-between;">
                                        <button text @click="proceedScreen='head_cut';manual_package_data();" class="btn btn-success btn-sm text-white mr-5">
                                            <i class="las la-sign-in-alt" style="font-size:15px;"></i> Head Cut
                                        </button>
                                        <button text @click="proceedScreen='manual_pack';manual_package_data();" class="btn btn-warning btn-sm text-white mr-5">
                                            <i class="las la-sign-in-alt" style="font-size:15px;"></i> Manual
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="splTrack-modal" v-if="color_roll_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                            class="modal fade show" style="
                                display: block;
                                padding-left: 0px;
                                background: rgba(0, 0, 0, 0.5);
                                overflow: scroll;z-index: 99999 !important;
                            " aria-modal="true">
                            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important;margin: 50px auto;left: 0;">
                                <div class="modal-content" style="height: auto !important;">
                                    <div class="modal-header row m-0 bg-primary">
                                            <h4 class="modal-title text-white">Roll List</h4>
                                    </div>
                                    <form id="sampleModal">
                                        <div class="modal-body" style="
                                                padding: 0px;
                                            height: 60vh;overflow: scroll;
                                            ">
                                            <div class="container p-o">
                                                <table class="table table-bordered table-sm table-hovered">
                                                    <thead>
                                                        <tr class="sticky-head"  style="z-index: 9999;">
                                                            <th scope="col" class="text-center bg-primary" style="width:50px !important;">SL NO </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.roll_no" placeholder="Factory Roll No.">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.cutable_width" placeholder="Cutable Witdh">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.inv_width" placeholder="Supplier Width">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.act_width" placeholder="Actual Width">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.sup_roll_no" placeholder="Supplier Roll No.">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.inv_yds" placeholder="Length Yds">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.inv_mtr" placeholder="Length Mtr">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">
                                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.lot_no" placeholder="Lot No.">
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary" style="z-index: 9999;">Barcode</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(roll, i) in colorRollList" :key="i">
                                                            <td class="text-center">{{ i + 1 }}</td>
                                                            <td class="text-center">{{ roll.roll_no ?? '' }}</td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.cutable_width" class="form-control text-center" :id="`cutable_width_${roll.id}`">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.inv_width" class="form-control text-center" :id="`inv_width_${roll.id}`">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.act_width" class="form-control text-center" :id="`act_width_${roll.id}`">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.sup_roll_no" class="form-control text-center" :id="`sup_roll_no_${roll.id}`">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.inv_yds" class="form-control text-center" :id="`inv_yds_${roll.id}`">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.inv_mtr" class="form-control text-center" :id="`inv_mtr_${roll.id}`">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" v-model="roll.lot_no" class="form-control text-center" :id="`lot_no_${roll.id}`">
                                                            </td>
                                                            <td v-if="roll.roll_no" @click="printSlip(roll)" class="text-center" >
                                                                <barcode :value="roll.roll_no" tag="svg"
                                                                    :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                </barcode>
                                                            </td>
                                                            <td v-else></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                                            <table class="table table-borderless m-0 c-table table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td width="70%"></td>
                                                        <td width="30%">
                                                           <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                                @click="color_roll_dialog = false">
                                                                Close
                                                            </button>
                                                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                                @click="updateColorRollData()">
                                                                Update
                                                            </button>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- start item, color and article modal -->
                        <div id="right_modal_item" v-if="fab_dialog" role="dialog" aria-labelledby="right_modal_item"
                                    class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
                            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <a class="view prev_btn-job" @click="fab_dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                            data-placement="top" title="" data-original-title="Freight Certificate">
                                            <i class="las la-chevron-left"></i>
                                        </a>
                                        <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">Initial Inventory</h5>
                                        <button type="button" class="close" @click="fab_dialog = false" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form style="position: relative;">
                                        <div class="modal-body">
                                            <div class="modal-content-result content-result" id="body_result_section">
                                                <div class="panel">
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
                                                    <div class="panel-body p-0" v-else>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <table class="table table-sm table-bordered table-hover"
                                                                    style="display: table; margin-bottom: 0rem;">
                                                                    <thead></thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <th scope="col">
                                                                                Invoice No
                                                                            </th>
                                                                            <td>
                                                                                {{ fields.inv_no }}
                                                                            </td>
                                                                            <th scope="col">
                                                                                Gate In No
                                                                            </th>
                                                                            <td>
                                                                                {{ fields.gate_in_code }}
                                                                            </td>
                                                                            <th scope="col">
                                                                                Challan No
                                                                            </th>
                                                                            <td>
                                                                                {{ fields.challan_no }}
                                                                            </td>


                                                                            <th scope="col">
                                                                                PKG Qty
                                                                            </th>
                                                                            <td>
                                                                                <input type="text" v-model="fields.package" class="form-control" id="pkg_qty"/>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="col">
                                                                                PKG Uom
                                                                            </th>
                                                                            <td>
                                                                                <v-select class="select-data" id="pkg_uom" v-model="fields.pkg_uom_id" :options="Object.values(uoms)" label="measurement_short_name"
                                                                                    :reduce="(uom) => uom.id" >
                                                                                </v-select>
                                                                            </td>
                                                                            <th scope="col">
                                                                                Value
                                                                            </th>
                                                                            <td>
                                                                                {{ fields.pkg_value }}
                                                                            </td>
                                                                            <th scope="col">
                                                                                Ship Mode
                                                                            </th>
                                                                            <td>
                                                                                {{ fields.shipping_mode_name }}
                                                                            </td>
                                                                            <th scope="col">
                                                                                BL No
                                                                            </th>
                                                                            <td>
                                                                                {{ fields.transp_doc_no1 }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-9">
                                                                <ul class="nav nav-pills mb-3 pl-0" id="pills-tab" role="tablist">

                                                                    <li class="nav-item" role="presentation">
                                                                        <button class="nav-link" :class="fields.pi_or_color_wise === 'package' ? 'active' : ''" id="pills-package-tab" data-toggle="pill"
                                                                            data-target="#pills-package" type="button" role="tab"
                                                                            aria-controls="pills-pi" aria-selected="true"
                                                                            @click="fields.pi_or_color_wise = 'package';package_rolls(fields.id)"><i class="las la-box"></i> Package</button>
                                                                    </li>
                                                                    <li class="nav-item" role="presentation">
                                                                        <button class="nav-link" :class="fields.pi_or_color_wise === 'head_cut' ? 'active' : ''" id="pills-package-tab" data-toggle="pill"
                                                                            data-target="#pills-head_cut" type="button" role="tab"
                                                                            aria-controls="pills-pi" aria-selected="true"
                                                                            @click="fields.pi_or_color_wise = 'head_cut';package_rolls(fields.id)"><i class="las la-cut"></i> Head Cut</button>
                                                                    </li>
                                                                    <li class="nav-item" role="presentation">
                                                                        <button class="nav-link" :class="fields.pi_or_color_wise === 'color_wise' ? 'active' : ''" id="pills-color-wise-tab"
                                                                            data-toggle="pill" data-target="#pills-color-wise" type="button"
                                                                            role="tab" aria-controls="pills-color-wise" aria-selected="false"
                                                                            @click="fields.pi_or_color_wise = 'color_wise'"><i class="las la-palette"></i> Color Wise</button>
                                                                    </li>
                                                                    <li class="nav-item" role="presentation">
                                                                        <button class="nav-link" :class="fields.pi_or_color_wise === 'pi_wise' ? 'active' : ''" id="pills-pi-tab" data-toggle="pill"
                                                                            data-target="#pills-pi" type="button" role="tab"
                                                                            aria-controls="pills-pi" aria-selected="true"
                                                                            @click="fields.pi_or_color_wise = 'pi_wise'"><i class="las la-file-invoice"></i> PI Wise</button>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-3 pt-5 pb-0">
                                                                <div class="form-inline mb-0 px-4 pb-0 float-right" v-if="fields.pi_or_color_wise === 'package' && package_color && !packageTabDisabled">
                                                                    <label><b>Package Type</b></label>
                                                                    <div class="custom-control custom-radio custom-control-inline ml-3">
                                                                        <input :checked="fields.package_type === 'auto' ? true : false" type="radio" name="package_type" id="auto_package_type" class="custom-control-input" @click="setPackageType('auto')" value="auto"/>
                                                                        <label class="custom-control-label cursor-pointer" for="auto_package_type">Auto</label>
                                                                    </div>
                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                        <input :checked="fields.package_type === 'manual' ? true : false" type="radio" name="package_type" id="manual_package_type" class="custom-control-input" @click="setPackageType('manual')" value="manual" />
                                                                        <label class="custom-control-label cursor-pointer" for="manual_package_type">Manual</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 pb-0" style="border-top: 1px solid #eee;"></div>
                                                            <div class="col-12 pt-0">
                                                                <div class="tab-content" id="pills-tabContent">

                                                                    <!--Start :: Package Tab -->
                                                                    <div class="tab-pane fade" :class="fields.pi_or_color_wise === 'package' ? 'show active' : ''" id="pills-package" role="tabpanel"
                                                                        aria-labelledby="pills-package-tab">

                                                                        <div class="row mt-0 mx-5" v-if="!package_color">
                                                                            <div class="col-md-11 px-0 sticky-top1">
                                                                                <ul class="nav nav-pills mb-2 mt-2 px-0" id="pills-tab" role="tablist">
                                                                                    <li v-for="(color, k) in colors" :key="k" class="nav-item m-0" style="position:relative;margin-right: 20px;margin-bottom:10px;">
                                                                                        <a @click="color_index = k;calculateTotalYds()" data-toggle="tab" class="color-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                                                            :href="'#tab_' + k" :class="k === color_index ? 'active' : ''">
                                                                                            <i class="green ace-icon fa fa-list bigger-120"></i>
                                                                                            Color:
                                                                                            <span style="font-weight: 600;">{{ color.clr_name ? color.clr_name : k }}</span>
                                                                                        </a>
                                                                                        <button v-if="k !== 0 && k === (colors.length - 1) && fields.is_transfered == '0'" type="button" class="btn btn-danger btn-sm" @click="removeColor(k)" :title="`Remove Color: ${k}`" style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i class="fa fa-close"></i></button>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            <div class="col-md-1 mt-0 text-right sticky-top1">
                                                                                <button v-if="fields.is_transfered == '0'" type="button" class="btn btn-success btn-sm mt-1" @click="addMoreColor" title="Add More Amend"><i class="fa fa-plus-circle"></i></button>
                                                                            </div>
                                                                            <hr/>
                                                                            <div class="col-md-12 pt-5">
                                                                                <div class="tabbable">
                                                                                    <div class="tab-content no-border">
                                                                                        <div v-for="(color, k) in colors" :key="k" :id="'tab_' + k" class="tab-pane" :class="k === color_index ? ' in active' : ''">
                                                                                            <div class="panel-body p-0">
                                                                                                <div class="row sticky-top2 pt-0">
                                                                                                    <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                                                                                        <div class="form-group has-required has-float-label">
                                                                                                            <v-select v-model="color.clr_id" @input="setColorName" :id="`clr_id_${k}`" :options="data.colors" label="label" :reduce="color=>color.clr_id" placeholder="Select Color">

                                                                                                            </v-select>
                                                                                                            <label :for="`clr_id_${k}`">Color</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                                                                                        <div class="form-group has-required has-float-label">
                                                                                                            <input v-model="color.total_roll" :disabled="color.clr_id ? false : true" @input="addTotalRoll" :id="`clr_id_${k}`" class="form-control" placeholder="Enter Total Roll">
                                                                                                            <label :for="`clr_id_${k}`">Total Roll</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                                                                                        <div class="form-group has-required has-float-label">
                                                                                                            <input v-model="color.width" @input="setWidth" :id="`clr_id_${k}`" class="form-control" placeholder="Enter Width">
                                                                                                            <label :for="`width_${k}`">Width</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <table class="table table-bordered table-sm table-hovered">
                                                                                                        <thead>
                                                                                                            <tr class="sticky-top3">
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    style="width:20px;">
                                                                                                                    Sl&nbsp;NO
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Factory Roll No.
                                                                                                                </th>

                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Cutable Witdh
                                                                                                                </th>

                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Supplier Width
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Actual Width
                                                                                                                </th>
                                                                                                                <th scope="col" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Supplier Roll No.
                                                                                                                </th>
                                                                                                                <th scope="col" colspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Supplier Length
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Lot No.
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Barcode
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"><i class="ace-icon fa fa-trash"> </i></th>
                                                                                                            </tr>
                                                                                                            <tr style="position: sticky;top: 219px;">
                                                                                                                <th scope="col" class="text-center bg-primary vam">
                                                                                                                    <input v-model="filter_supplier_roll_no[k]" type="text" name="filter"
                                                                                                                     id="filter_supplier_roll_no" placeholder="Supplier Roll No." class="form-control bg-white" autocomplete="off" />
                                                                                                                </th>
                                                                                                                <th scope="col" class="text-center bg-primary vam">

                                                                                                                    <input v-model="filter_supplier_length_yds[k]" type="text" name="filter"
                                                                                                                     id="filter_supplier_length_yds" placeholder="Yards" class="form-control bg-white" autocomplete="off" />
                                                                                                                </th>
                                                                                                                <th scope="col" class="text-center bg-primary vam">
                                                                                                                    <input v-model="filter_supplier_length_mtr[k]" type="text" name="filter"
                                                                                                                     id="filter_supplier_length_mtr" placeholder="Meter" class="form-control bg-white" autocomplete="off" />
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody>
                                                                                                            <tr v-for="(roll, i) in get_roll_item"
                                                                                                                :key="color.clr_name + '_' + i">
                                                                                                                <td class="text-center">
                                                                                                                    {{ i + 1 }}
                                                                                                                </td>
                                                                                                                <td class="text-center">
                                                                                                                    {{ roll.roll_no ?? '' }}
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.cutable_width ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`cut-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`cutWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.cutable_width"
                                                                                                                        @keydown.enter="focusNext($event, roll, 1)"
                                                                                                                        @keydown.down="focusNext($event, roll, 1)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 1)"
                                                                                                                        @keydown.right="focusRight($event, roll, 1)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 1)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.inv_width ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`inv-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`invWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.inv_width"
                                                                                                                        @keydown.enter="focusNext($event, roll, 2)"
                                                                                                                        @keydown.down="focusNext($event, roll, 2)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 2)"
                                                                                                                        @keydown.right="focusRight($event, roll, 2)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 2)">
                                                                                                                </td>

                                                                                                                <td
                                                                                                                    :class="roll.act_width ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`act-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`actWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.act_width"
                                                                                                                        @keydown.enter="focusNext($event, roll, 3)"
                                                                                                                        @keydown.down="focusNext($event, roll, 3)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 3)"
                                                                                                                        @keydown.right="focusRight($event, roll, 3)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 3)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`sup-roll_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`supRoll${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.sup_roll_no"
                                                                                                                        @keydown.enter="focusNext($event, roll, 4)"
                                                                                                                        @keydown.down="focusNext($event, roll, 4)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 4)"
                                                                                                                        @keydown.right="focusRight($event, roll, 4)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 4)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`inv-yds_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`invYds${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.inv_yds" @input="convertYdsToMtr(roll)"
                                                                                                                        @keydown.enter="focusNext($event, roll, 5)"
                                                                                                                        @keydown.down="focusNext($event, roll, 5)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 5)"
                                                                                                                        @keydown.right="focusRight($event, roll, 5)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 5)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.inv_mtr ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`inv-mtr_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`invMtr${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.inv_mtr" @input="convertMtrToYds(roll)"
                                                                                                                        @keydown.enter="focusNext($event, roll, 6)"
                                                                                                                        @keydown.down="focusNext($event, roll, 6)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 6)"
                                                                                                                        @keydown.right="focusRight($event, roll, 6)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 6)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`lot-no_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`lotNo${color.clr_id}_${parseInt((k+1)+'000')+i}`"

                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.lot_no"
                                                                                                                        @keydown.enter="focusNext($event, roll, 7)"
                                                                                                                        @keydown.down="focusNext($event, roll, 7)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 7)"
                                                                                                                        @keydown.right="focusRight($event, roll, 7)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 7)">
                                                                                                                </td>
                                                                                                                <td v-if="roll.roll_no" @click="printSlip(roll)"
                                                                                                                    class="text-center">
                                                                                                                    <barcode :value="roll.roll_no" tag="svg"
                                                                                                                        :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                                                                    </barcode>
                                                                                                                </td>
                                                                                                                <td v-else></td>

                                                                                                                <td style="text-align: center;">
                                                                                                                    <a type="button" class="btn btn-xs btn-outline-danger"
                                                                                                                        @click="removeRoll(i)">
                                                                                                                        <i class="ace-icon fa fa-trash"> </i>
                                                                                                                    </a>
                                                                                                                </td>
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

                                                                        <div class="row mt-0" v-else>
                                                                            <template v-if="packageTabDisabled">
                                                                                <div class="col-md-6" style="text-transform: capitalize;">
                                                                                    <b>Package Type: </b>{{ fields.package_type }}
                                                                                </div>
                                                                                <div class="col-md-6 text-right" style="text-transform: capitalize;">
                                                                                    <b>Send To: </b>{{ fields.send_status }}
                                                                                </div>
                                                                                <template v-if="parseInt(fields.package_status) == 1">
                                                                                    <div class="col-md-12 pt-0">
                                                                                        <table class="table table-sm table-bordered">
                                                                                            <thead>
                                                                                                <tr class="sticky-top">
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">SL</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">Color</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">Price</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" colspan="2">Qty</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">Roll</th>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <th scope="col" class="text-center bg-primary vam">Yds.</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam">Mtr.</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <tr v-for="(color,i) in package_data" :key="i">
                                                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                                                    <td class="text-center">{{ color.reference_clr_name }}</td>
                                                                                                    <td class="text-right">{{ color.price }}</td>
                                                                                                    <td class="text-center">{{ color.act_qty }}</td>
                                                                                                    <td class="text-center">{{ color.act_qty_mtr }}</td>
                                                                                                    <td class="text-center">{{ color.roll_qty }}</td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <div class="col-md-12">
                                                                                        <table class="table table-sm table-bordered">
                                                                                            <thead>
                                                                                                <tr class="sticky-top">
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">SL</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">Color</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">Roll</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" colspan="2">Qty</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">{{package_data[0].order_style == 1 ? 'Order' : 'Style'}}</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" rowspan="2">{{package_data[0].order_style == 1 ? 'Order' : 'Style'}} Roll</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam" colspan="2">{{package_data[0].order_style == 1 ? 'Order' : 'Style'}} Qty</th>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <th scope="col" class="text-center bg-primary vam">Yds.</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam">Mtr.</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam">Yds.</th>
                                                                                                    <th scope="col" class="text-center bg-primary vam">Mtr.</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <template v-for="(color,i) in package_data">
                                                                                                    <template v-if="color.orders.length > 0">
                                                                                                        <tr v-for="(order,j) in color.orders" :key="i+'_'+j">
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ i+1 }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.reference_clr_name }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.roll_qty }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.act_qty }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.act_qty_mtr }}</td>
                                                                                                            <td class="text-center">{{ order.order_code }}</td>
                                                                                                            <td class="text-center">{{ order.total_roll }}</td>
                                                                                                            <td class="text-center">{{ order.receive_qty }}</td>
                                                                                                            <td class="text-center">{{ order.receive_qty_mtr }}</td>
                                                                                                        </tr>
                                                                                                    </template>
                                                                                                    <template v-else>
                                                                                                        <tr v-for="(style,j) in color.styles" :key="i+'_'+j">
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ i+1 }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.reference_clr_name }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.roll_qty }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.act_qty }}</td>
                                                                                                            <td class="text-center" v-if="j==0" :rowspan="color.row">{{ color.act_qty_mtr }}</td>
                                                                                                            <td class="text-center">{{ style.stl_no }}</td>
                                                                                                            <td class="text-center">{{ style.total_roll }}</td>
                                                                                                            <td class="text-center">{{ style.receive_qty }}</td>
                                                                                                            <td class="text-center">{{ style.receive_qty_mtr }}</td>
                                                                                                        </tr>
                                                                                                    </template>

                                                                                                </template>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </template>

                                                                            </template>
                                                                            <template v-else>
                                                                                <div class="col-md-12 py-0">
                                                                                    <div class="form-inline mb-0 px-4 pb-0 float-right">
                                                                                        <label><b>Send To</b></label>
                                                                                        <div class="custom-control custom-radio custom-control-inline ml-3">
                                                                                            <input type="radio" name="send_to" id="send_to_inspection" class="custom-control-input" v-model="fields.send_status" value="inspection"/>
                                                                                            <label class="custom-control-label cursor-pointer" for="send_to_inspection">Inspection</label>
                                                                                        </div>
                                                                                        <div class="custom-control custom-radio custom-control-inline">
                                                                                            <input type="radio" name="send_to" id="send_to_inventory" class="custom-control-input" v-model="fields.send_status" value="inventory" />
                                                                                            <label class="custom-control-label cursor-pointer" for="send_to_inventory">Inventory</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Start :: Auto Color Roll Distribution  -->
                                                                                <template v-if="fields.package_type === 'auto'">
                                                                                    <div class="col-md-12">
                                                                                        <table class="table table-sm table-bordered">
                                                                                            <thead>
                                                                                                <tr class="sticky-top">
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">SL</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Color Group</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Total Roll</th>
                                                                                                    <th scope="col" class="text-center bg-primary" colspan="2" style="white-space: nowrap;">Supplier Length</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Total Color Qty</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Already Rcv. Roll Qty.</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Already Rcv. Roll Yds.</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Color</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Item</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Article</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Price</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Challan Qty</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">Width</th>
                                                                                                    <th scope="col" class="text-center bg-primary" rowspan="2">UOM</th>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <th scope="col" class="text-center bg-primary">Yds.</th>
                                                                                                    <th scope="col" class="text-center bg-primary">Mtr.</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                            <template v-for="(color,i) in colors">
                                                                                                <tr v-for="(roll_color,j) in color.colors" :key="i+'_'+j">
                                                                                                    <td class="text-center" v-if="j === 0" :rowspan="color.colors.length">{{ i+1 }}</td>
                                                                                                    <td class="text-center" v-if="j === 0" :rowspan="color.colors.length">{{ color.clr_name }}</td>
                                                                                                    <td class="text-center" v-if="j === 0" :rowspan="color.colors.length">
                                                                                                    <a href="javascript::void();" @click="showColorRollModal(color,i)">{{ color.total_roll }}</a>
                                                                                                    </td>
                                                                                                    <td class="text-center" v-if="j === 0" :rowspan="color.colors.length">{{ color.total_roll_qty }}</td>
                                                                                                    <td class="text-center" v-if="j === 0" :rowspan="color.colors.length">{{ color.total_roll_qty_mtr }}</td>
                                                                                                    <td class="text-center" v-if="j === 0" :rowspan="color.colors.length">{{ color.total_inv_qty }}</td>
                                                                                                    <td class="text-center">{{ roll_color.existing_roll_count }}</td>
                                                                                                    <td class="text-center">{{ roll_color.existing_roll_yds }}</td>
                                                                                                    <td style="position:relative;padding-left:25px;width: 360px;">
                                                                                                        <a v-if="j === 0" data-toggle="tooltip" data-placement="top"
                                                                                                        title="" data-original-title="Add More Color"
                                                                                                        @click="addMoreRollColor(color)">
                                                                                                            <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                                                                                        </a>
                                                                                                        <a v-if="j !== 0" data-toggle="tooltip" data-placement="top"
                                                                                                        title="" data-original-title="Remove" @click="removeRollColor(color,j)">
                                                                                                            <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                                                                                        </a>
                                                                                                        <v-select v-model="roll_color.itcp"
                                                                                                        :options="roll_color.itcp ? fields.item_color_article_data.filter(item => item.itcp == roll_color.itcp) : (colorsList.length > 0 ? (colorsList.filter(item => parseInt(item.clr_id) === parseInt(color.clr_id)).length > 0 ?
                                                                                                        colorsList.filter(item => parseInt(item.clr_id) === parseInt(color.clr_id)) : colorsList) : [])"
                                                                                                                @input="setRollColorData(color,j)"
                                                                                                                label="item_color_price" :reduce="clr => clr.itcp"
                                                                                                                placeholder="Choose Color..." :id="`item-color-${i}-${j}`"
                                                                                                                style="width:330px;background:white;">
                                                                                                        </v-select>
                                                                                                    </td>
                                                                                                    <td class="text-center">{{ roll_color.item_name }}</td>
                                                                                                    <td class="text-center">{{ roll_color.article_name }}</td>
                                                                                                    <td class="text-right">{{ roll_color.price }}</td>
                                                                                                    <td style="width: 120px;">
                                                                                                        <input type="text" id="challan_qty" name="challan_qty" class="form-control text-center bg-white" style="width: 120px;" v-model="roll_color.qty" :readonly="options.responseData[inputField.selected_index].direct_status == '1' ? false : true" @input="qty_insert(color)">
                                                                                                    </td>
                                                                                                    <td style="width:70px;">
                                                                                                        <input type="text" style="width:70px;" class="form-control" v-model="roll_color.cutable_width" name="" :id="`cutable_width_${i}_${j}`">
                                                                                                    </td>
                                                                                                    <td class="text-center">{{ roll_color.pi_uom }}</td>
                                                                                                </tr>
                                                                                            </template>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </template>
                                                                                <!-- End :: Auto Color Roll Distribution  -->

                                                                            </template>
                                                                        </div>
                                                                    </div>
                                                                    <!--End :: Package Tab -->

                                                                    <!--Start :: Head Cut Tab -->
                                                                    <div class="tab-pane fade" :class="fields.pi_or_color_wise === 'head_cut' ? 'show active' : ''" id="pills-package" role="tabpanel"
                                                                        aria-labelledby="pills-package-tab">
                                                                        <div class="row" v-if="colorLoader">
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
                                                                        <div class="row mt-0 mx-5" v-else>
                                                                            <div class="col-md-12 pt-0 px-0 sticky-top1">
                                                                                <ul class="nav nav-pills mb-2 mt-2 px-0" id="pills-tab" role="tablist">
                                                                                    <li v-for="(color, k) in colors" :key="k" class="nav-item m-0" style="position:relative;margin-right: 20px;margin-bottom:10px;">
                                                                                        <a @click="color_index = k;calculateTotalYds()" data-toggle="tab" class="color-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                                                            :href="'#tab_' + k" :class="k === color_index ? 'active' : ''">
                                                                                            <i class="green ace-icon fa fa-list bigger-120"></i>
                                                                                            Color:
                                                                                            <span style="font-weight: 600;">{{ color.clr_name ? color.clr_name : k }}</span>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            <hr/>
                                                                            <div class="col-md-12 pt-5">
                                                                                <div class="tabbable">
                                                                                    <div class="tab-content no-border">
                                                                                        <div v-for="(color, k) in colors" :key="k" :id="'tab_' + k" class="tab-pane" :class="k === color_index ? ' in active' : ''">
                                                                                            <div class="panel-body p-0">
                                                                                                <div class="row">
                                                                                                    <table class="table table-bordered table-sm table-hovered">
                                                                                                        <thead>
                                                                                                            <tr class="sticky-top4">
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam" style="width:20px;">Sl&nbsp;NO</th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam" style="white-space: nowrap;"
                                                                                                                    >
                                                                                                                    Factory Roll No.
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam" style="white-space: nowrap;">
                                                                                                                    Style
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam" style="white-space: nowrap;">
                                                                                                                    Order
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam" style="white-space: nowrap;">
                                                                                                                    PO
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam" style="white-space: nowrap;">
                                                                                                                    Article
                                                                                                                </th>

                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Cutable Witdh
                                                                                                                </th>

                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Supplier Width
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Actual Width
                                                                                                                </th>
                                                                                                                <th scope="col" class="text-center bg-primary vam">Supplier Roll No.</th>
                                                                                                                <th scope="col" colspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Supplier Length
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam"
                                                                                                                    >
                                                                                                                    Lot No.
                                                                                                                </th>
                                                                                                                <th scope="col" rowspan="2" class="text-center bg-primary vam">
                                                                                                                    <a class="btn btn-warning btn-sm" @click="printAllSlip"><i class="las la-print text-white"></i></a>
                                                                                                                    <a  :href="'/store_inventory/initial_inventory/head-cut/export/excel/' + color.gi_id + '/' + color.clr_id" class="btn btn-success btn-sm text-white">
                                                                                                                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                                                                                                                    </a>
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                            <tr style="position: sticky;top: 88px;">
                                                                                                                <th scope="col" class="text-center bg-primary vam">
                                                                                                                    <input v-model="filter_supplier_roll_no[k]" type="text" name="filter"
                                                                                                                     id="filter_supplier_roll_no" placeholder="Supplier Roll No." class="form-control bg-white" autocomplete="off" />
                                                                                                                </th>
                                                                                                                <th scope="col" class="text-center bg-primary vam">

                                                                                                                    <input v-model="filter_supplier_length_yds[k]" type="text" name="filter"
                                                                                                                     id="filter_supplier_length_yds" placeholder="Yards" class="form-control bg-white" autocomplete="off" />
                                                                                                                </th>
                                                                                                                <th scope="col" class="text-center bg-primary vam">
                                                                                                                    <input v-model="filter_supplier_length_mtr[k]" type="text" name="filter"
                                                                                                                     id="filter_supplier_length_mtr" placeholder="Meter" class="form-control bg-white" autocomplete="off" />
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody>
                                                                                                            <tr v-for="(roll, i) in get_roll_item" :key="color.clr_name + '_' + i" :class="parseInt(roll.barcode_status) == 1 ? 'bg-success' : ''">
                                                                                                                <td class="text-center">
                                                                                                                    {{ i + 1 }}
                                                                                                                </td>
                                                                                                                <td class="text-center">
                                                                                                                    {{ roll.roll_no ?? '' }}
                                                                                                                </td>
                                                                                                                <td class="text-center">
                                                                                                                    {{ roll.stl_no ?? '-' }}
                                                                                                                </td>
                                                                                                                <td class="text-center">
                                                                                                                    {{ roll.order ?? '-' }}
                                                                                                                </td>
                                                                                                                <td class="text-center">
                                                                                                                    {{ roll.po ?? '-' }}
                                                                                                                </td>
                                                                                                                <td class="text-center">
                                                                                                                    {{ roll.article ?? '-' }}
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.cutable_width ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`cut-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`cutWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.cutable_width" :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        @keydown.enter="focusNext($event, roll, 1)"
                                                                                                                        @keydown.down="focusNext($event, roll, 1)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 1)"
                                                                                                                        @keydown.right="focusRight($event, roll, 1)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 1)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.inv_width ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`inv-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`invWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.inv_width" :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        @keydown.enter="focusNext($event, roll, 2)"
                                                                                                                        @keydown.down="focusNext($event, roll, 2)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 2)"
                                                                                                                        @keydown.right="focusRight($event, roll, 2)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 2)">
                                                                                                                </td>

                                                                                                                <td
                                                                                                                    :class="roll.act_width ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`act-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`actWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.act_width" :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        @keydown.enter="focusNext($event, roll, 3)"
                                                                                                                        @keydown.down="focusNext($event, roll, 3)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 3)"
                                                                                                                        @keydown.right="focusRight($event, roll, 3)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 3)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`sup-roll_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`supRoll${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.sup_roll_no" :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        @keydown.enter="focusNext($event, roll, 3)"
                                                                                                                        @keydown.down="focusNext($event, roll, 3)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 3)"
                                                                                                                        @keydown.right="focusRight($event, roll, 4)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 4)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`inv-yds_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`invYds${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white" :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        v-model.trim="roll.inv_yds" @input="convertYdsToMtr(roll)"
                                                                                                                        @keydown.enter="focusNext($event, roll, 5)"
                                                                                                                        @keydown.down="focusNext($event, roll, 5)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 5)"
                                                                                                                        @keydown.right="focusRight($event, roll, 5)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 5)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.inv_mtr ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`inv-mtr_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`invMtr${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        class="form-control text-center bg-white" :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        v-model.trim="roll.inv_mtr" @input="convertMtrToYds(roll)"
                                                                                                                        @keydown.enter="focusNext($event, roll, 6)"
                                                                                                                        @keydown.down="focusNext($event, roll, 6)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 6)"
                                                                                                                        @keydown.right="focusRight($event, roll, 6)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 6)">
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                                                                    <input type="text" :id="`lot-no_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :name="`lotNo${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                        :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                                        class="form-control text-center bg-white"
                                                                                                                        v-model.trim="roll.lot_no"
                                                                                                                        @keydown.enter="focusNext($event, roll, 7)"
                                                                                                                        @keydown.down="focusNext($event, roll, 7)"
                                                                                                                        @keydown.up="focusPrevious($event, roll, 7)"
                                                                                                                        @keydown.right="focusRight($event, roll, 7)"
                                                                                                                        @keydown.left="focusLeft($event, roll, 7)">
                                                                                                                </td>
                                                                                                                <td v-if="roll.roll_no" @click="printSlipChangeStatus(roll)"
                                                                                                                    class="text-center">
                                                                                                                    <barcode :value="roll.roll_no" tag="svg"
                                                                                                                        :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                                                                    </barcode>
                                                                                                                </td>
                                                                                                                <td v-else></td>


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
                                                                    <!--End :: Head Cut Tab -->

                                                                    <!--Start :: Color Tab -->
                                                                     <div class="tab-pane fade" :class="fields.pi_or_color_wise === 'color_wise' ? 'show active' : ''" id="pills-color-wise" role="tabpanel"
                                                                        aria-labelledby="pills-color-wise-tab">
                                                                        <div class="w-100 table-responsive" style="max-height: 385px;">
                                                                            <table class="table table-sm table-bordered table-hover"
                                                                                style="display: table; margin-bottom: 0rem;">
                                                                                <thead>
                                                                                    <tr class="sticky-top" style="background: aliceblue;">
                                                                                        <th scope="col" class="text-center">
                                                                                            Item
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Color
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Article
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Price
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Challan Qty
                                                                                        </th>
                                                                                        <th scope="col" class="text-center" style="width:120px;"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            Receive Qty
                                                                                        </th>
                                                                                        <th scope="col" class="text-center"
                                                                                            style="width: 105px;"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            Width
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            UOM
                                                                                        </th>
                                                                                        <th v-if="parseInt(fields.mr_cat_id) === 1" scope="col"
                                                                                            class="text-center" style="width: 105px;">
                                                                                            Roll Qty
                                                                                        </th>
                                                                                        <th scope="col" style="width: 105px;"
                                                                                            class="text-center" v-else>
                                                                                            Qty
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr v-for="(item, j) in fields.item_color_article_data"
                                                                                        :key="j">
                                                                                        <td class="text-center">{{ item.item_name }}</td>
                                                                                        <td class="text-center"> {{ item.clr_name }} <span v-if="item.reference_clr_name">({{ item.reference_clr_name }})</span></td>
                                                                                        <td class="text-center"> {{ item.article_name }}</td>
                                                                                        <td class="text-right"> {{ item.pi_price }}</td>
                                                                                        <td class="text-center"> {{ item.qty }}</td>
                                                                                        <td :class="item.act_qty ? 'table-warning' : 'table-danger'"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            <input type="text" :disabled="parseInt(fields.gi_type) === 2 ? true : false" v-model="item.act_qty"
                                                                                                class="form-control text-center" :class="parseInt(fields.gi_type) === 2 ? '' : 'bg-white'"
                                                                                                autocomplete="off"
                                                                                                style="text-align: center;width:120px;" />
                                                                                        </td>
                                                                                        <td :class="item.cutable_witdh ? 'table-warning' : 'table-danger'"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            <input type="number" v-model="item.cutable_witdh"
                                                                                                class="form-control text-center bg-white"
                                                                                                id="width" style="text-align: center;" />
                                                                                        </td>
                                                                                        <td class="text-center">{{ item.pi_uom }}</td>
                                                                                        <td
                                                                                            :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                                            <input type="text" :disabled="parseInt(fields.gi_type) === 2 ? true : false" v-model="item.receive_qty"
                                                                                                class="form-control text-center" :class="parseInt(fields.gi_type) === 2 ? '' : 'bg-white'"
                                                                                                autocomplete="off"
                                                                                                style="text-align: center;" />
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <!--End :: Color Tab -->

                                                                    <!--Start :: PI Tab -->
                                                                    <div class="tab-pane fade" :class="fields.pi_or_color_wise === 'pi_wise' ? 'show active' : ''" id="pills-pi" role="tabpanel"
                                                                        aria-labelledby="pills-pi-tab">
                                                                        <div class="w-100 table-responsive" style="max-height: 385px;">
                                                                            <table class="table table-sm table-bordered table-hover"
                                                                                style="display: table; margin-bottom: 0rem;">
                                                                                <thead>
                                                                                    <tr class="sticky-top" style="background: aliceblue;">
                                                                                        <th scope="col" class="text-center">
                                                                                            PI NO
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Item
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Color
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Article
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            Challan Qty
                                                                                        </th>
                                                                                        <th scope="col" class="text-center" style="width:120px;"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            Receive Qty
                                                                                        </th>
                                                                                        <th scope="col" class="text-center"
                                                                                            style="width: 105px;"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            Width
                                                                                        </th>
                                                                                        <th scope="col" class="text-center">
                                                                                            UOM
                                                                                        </th>
                                                                                        <th v-if="parseInt(fields.mr_cat_id) === 1" scope="col"
                                                                                            class="text-center" style="width: 105px;">
                                                                                            Roll Qty
                                                                                        </th>
                                                                                        <th scope="col" style="width: 105px;"
                                                                                            class="text-center" v-else>
                                                                                            Qty
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>

                                                                                    <tr v-for="(item, j) in fields.pi_data" :key="j">
                                                                                        <td class="text-center">{{ item.pi_no }}</td>
                                                                                        <td class="text-center">{{ item.item_name }}</td>
                                                                                        <td class="text-center"> {{ item.clr_name }}</td>
                                                                                        <td class="text-center"> {{ item.article_name }}</td>
                                                                                        <td class="text-center"> {{ item.qty }}</td>
                                                                                        <td :class="item.act_qty ? 'table-warning' : 'table-danger'"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            <input type="text" :disabled="parseInt(fields.gi_type) === 2 ? true : false" v-model="item.act_qty"
                                                                                                class="form-control text-center" :class="parseInt(fields.gi_type) === 2 ? '' : 'bg-white'"
                                                                                                autocomplete="off"
                                                                                                style="text-align: center;width:120px;" />
                                                                                        </td>
                                                                                        <td :class="item.cutable_witdh ? 'table-warning' : 'table-danger'"
                                                                                            v-if="parseInt(fields.mr_cat_id) === 1">
                                                                                            <input type="number" v-model="item.cutable_witdh"
                                                                                                class="form-control text-center bg-white"
                                                                                                id="width" style="text-align: center;" />
                                                                                        </td>
                                                                                        <td class="text-center">{{ item.pi_uom }}</td>
                                                                                        <td
                                                                                            :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                                            <input type="text"  :disabled="parseInt(fields.gi_type) === 2 ? true : false" v-model="item.receive_qty"
                                                                                                class="form-control text-center" :class="parseInt(fields.gi_type) === 2 ? '' : 'bg-white'"
                                                                                                autocomplete="off"
                                                                                                style="text-align: center;" />
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <!--End :: PI Tab -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row" style="justify-content: space-around;">
                                                            <div class="col-4" v-for="(file, file_key) in fields.files" :key="file_key">
                                                                <img class="" :src="url + file.file" alt="Image Not Found" style="max-height: 150px;" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-md-2 col-sm-4 px-1 py-0 mr-5" style="display: flex;justify-content: space-between;" v-if="!package_color && (['head_cut','package'].includes(fields.pi_or_color_wise))">
                                                <div class="form-group has-required has-float-label mb-0">
                                                    <input type="text" v-model="total_yds" id="total_inv_yds" style="width:100px;" class="form-control text-center" readonly placeholder="0.00">
                                                    <label for="total_inv_yds">Total Qty Yds.</label>
                                                </div>
                                                <div class="form-group has-required has-float-label mb-0">
                                                    <input type="text" v-model="total_mtr" id="total_inv_yds" style="width:100px;" class="form-control text-center" readonly placeholder="0.00">
                                                    <label for="total_inv_yds">Total Qty Mtr.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-sm-4 px-1 py-0 mr-5" style="display: flex;justify-content: space-between;" v-if="(['head_cut'].includes(fields.pi_or_color_wise))">
                                                <div class="form-group has-required has-float-label mb-0">
                                                    <input type="text" v-model="total_yds" id="total_inv_yds" style="width:100px;" class="form-control text-center" readonly placeholder="0.00">
                                                    <label for="total_inv_yds">Total Qty Yds.</label>
                                                </div>
                                                <div class="form-group has-required has-float-label mb-0">
                                                    <input type="text" v-model="total_mtr" id="total_inv_yds" style="width:100px;" class="form-control text-center" readonly placeholder="0.00">
                                                    <label for="total_inv_yds">Total Qty Mtr.</label>
                                                </div>
                                            </div>
                                            <v-btn color="red darken-1" style="color: white;margin-right:10px;" @click="fab_dialog = false">
                                                <i class="fa fa-times-circle-o" aria-hidden="true"></i> Close
                                            </v-btn>
                                            <template v-if="package_color === false">
                                                <template v-if="fields.is_transfered == '1'"> <!-- If the gate in is generated from transfered -->
                                                    <button type="button" class="btn btn-success" @click="saveRoll(3)"><i v-if="transferBtnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-floppy-o" aria-hidden="true"></i> Save</button>
                                                    <button type="button" class="btn btn-info" @click="saveTransferRolls"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i> Next</button>
                                                </template>
                                                <template v-else>
                                                    <v-btn color="green darken-1" v-if="fields.pi_or_color_wise === 'package'" style="color: white;margin-right:10px;" @click="saveRoll(2)">
                                                        <i v-if="draftBtnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-floppy-o" aria-hidden="true"></i> Save As Draft
                                                    </v-btn>
                                                    <v-btn color="blue darken-1" style="color: white;" @click="fields.pi_or_color_wise === 'package' ? saveRollModal = true : save()">

                                                            <i v-if="fields.pi_or_color_wise === 'package'" class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                                                            <i v-else class="fa fa-floppy-o" aria-hidden="true"></i>

                                                        {{ fields.pi_or_color_wise === 'package' ? 'Next' : 'Save' }}
                                                    </v-btn>
                                                </template>

                                            </template>
                                            <template v-else>
                                                <template v-if="parseInt(fields.receive_status) !== 1">
                                                    <template v-if="fields.pi_or_color_wise === 'head_cut'">
                                                        <v-btn color="blue darken-1" style="color: white;" @click="updateRollData">
                                                            <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-floppy-o" aria-hidden="true"></i> Update
                                                        </v-btn>
                                                    </template>
                                                    <template v-else>
                                                        <v-btn color="blue darken-1" style="color: white;" @click="fields.pi_or_color_wise === 'package' ? savePkgModal = true : save()">
                                                        <i class="fa fa-floppy-o" aria-hidden="true"></i> Save
                                                        </v-btn>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <template v-if="fields.pi_or_color_wise === 'head_cut'">
                                                        <v-btn color="blue darken-1" style="color: white;" @click="updateRollData">
                                                            <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-floppy-o" aria-hidden="true"></i> Update
                                                        </v-btn>
                                                    </template>
                                                </template>

                                            </template>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- end item, color and article modal -->
                    </v-app>
                </div>

            </div>
            <ManualPackageEntry v-if="manualPackageEntry" :fields="fields" :color_list="data.colors" @hideModal="manualPackageEntry = false" @rollModel="roll_entry_modal" @setExistingRollCountAndYds="setExistingRollCountAndYds" />
            <ManualPackageEdit v-if="manualPackageEdit" :fields="fields" :color_list="data.colors"  @hideModal="manualPackageEdit = false" @rollModel="roll_entry_modal" />
            <RollEntryModal v-if="rollEntryModal" :data="rollEntryData" :fields="fields" :inspection="inspection_data" :gate_data="gate_in_data" @hideModal="rollEntryModal = false" />
            <AccEntryModal v-if="accEntryModal" :data="accEntryData" @hideModal="accEntryModal = false" />
            <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display: none;"></slip_print>
            <AllSlipPrint :item="colors[color_index]" :gate_in_data="fields" :gi_type="2" v-if="allPrint" class="slippart" style="display: none;" />
            <!-- <AccEntryModal v-if="accEntryModal" :data="accEntryData" :item="accEntrySelectedItem" @hideModal="accEntryModal = false" /> -->
        </div>
    </div>
</template>

<script>
import RollEntryModal from "./RollEntryModal";
import AccEntryModal from "./AccEntryModal";
import slip_print from "./SlipPrint.vue";
import ManualPackageEntry from "./ManualPackageEntry.vue";
import ManualPackageEdit from "./ManualPackageEdit.vue";
import AllSlipPrint from "./AllSlipPrint.vue";
import { http } from "@/http";
import Pagination from 'vue-pagination-2';

export default {
    name: "Initial_inventory_List",
    components: {
        RollEntryModal,
        AccEntryModal,
        slip_print,
        ManualPackageEntry,
        ManualPackageEdit,
        AllSlipPrint,
        Pagination
    },
    data() {
        return {
            url: window.location.origin,
            data:[],
            pageLoader: false,
            grn_btn_disable: false,
            grn_btn_loader: false,
            grn_id:null,
            allPrint: false,
            colorLoader: false,
            color_roll_dialog: false,
            loader: false,
            totalDesserts: 0,
            dialog: false,
            fab_dialog: false,
            rollEntryModal: false,
            package_color:false,
            proceedScreenModal:false,
            proceedScreen:'',
            rollEntryData: {},
            rollEntrySelectedItem: null,
            accEntryModal: false,
            accEntryData: {},
            accEntrySelectedItem: null,
            btnLoader:false,
            draftBtnLoader:false,
            transferBtnLoader: false,
            nextBtnLoader:false,
            saveRollModal:false,
            savePkgModal:false,
            packageTabDisabled:false,
            manualPackageEntry:false,
            manualPackageEdit:false,
            tableData: [],
            inspection_data:{},
            gate_in_data:{},
            package_data:[],
            inputField: {
                gate_in_id: null,
                pi_data: [],
                file_data: [],
                selected_index: null,
                mr_cat_id: "",
                import_master_id: null,
                package: null,
                pkg_uom_id: null,
                width: null,
            },
            fields: {},
            color_index:0,
            colors:[{clr_id:'',clr_name:'',width:'',total_roll:0,rolls:[]}],
            total_yds:0,
            total_mtr:0,
            errors: {},
            dataUrl: "/store_inventory/initial_inventory/list",
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable: false
                    },
                    {
                        title: 'Unit',
                        type: 'text',
                        key: 'unit',
                        isFilter: false,
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        isFilter: true,
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Gate In No',
                        type: 'component',
                        key: 'gate_in_code',
                        isVisible: true,
                        orderable: false,
                        isFilter: true,
                        rowValues: true,
                        componentName: 'gate-in-action'
                    },
                    {
                        title: 'Challan No',
                        type: 'text',
                        key: 'challan_no',
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'PKG Qty',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        isFilter: true,
                        orderable: true
                    },
                    // {
                    //     title: 'Roll Qty',
                    //     type: 'text',
                    //     key: 'roll_count',
                    //     isVisible: true,
                    //     isFilter: false,
                    //     orderable: false,
                    // },
                    {
                        title: 'PKG Uom',
                        type: 'custom-html',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable: false,
                        render: row => this.data.uom[row.pkg_uom_id],
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'fab_value',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        isFilter: true,
                        orderable: true
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'custom-html',
                        key: 'mr_supplier_id',
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        render: row => this.data.supplier[row.mr_supplier_id]
                    },
                    {
                        title: "Received Qty",
                        type: "custom-html",
                        key: "gate_in_id",
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                        render: row => row.mr_cat_id == 1 ? this.data.received_by_gate_in_id[row.gate_in_id] : this.data.acc_received_by_gate_in_id[row.gate_in_id]
                    },
                    {
                        title: 'Transfered',
                        type: 'text',
                        key: 'transfered',
                        isFilter: false,
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'action',
                        isVisible: true,
                        componentName: 'roll-action'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    page: 1
                },
                exports: {
                    csv: window.location.origin + '/store_inventory/initial_inventory/export-csv',
                    excel: window.location.origin + '/store_inventory/initial_inventory/export-excel',
                    pdf: window.location.origin + '/store_inventory/initial_inventory/pdf',
                    print: window.location.origin + '/store_inventory/initial_inventory/print',
                },
                filter: {},
            },
            tableData: [
                {
                    column: 0,
                    input_id_prefix: null,
                },
                {
                    column: 1,
                    input_id_prefix: 'cut-width',
                },
                {
                    column: 2,
                    input_id_prefix: 'inv-width',
                },
                {
                    column: 3,
                    input_id_prefix: 'act-width',
                },
                {
                    column: 4,
                    input_id_prefix: 'sup-roll',
                },
                {
                    column: 5,
                    input_id_prefix: 'inv-yds',
                },
                {
                    column: 6,
                    input_id_prefix: 'inv-mtr',
                },
                {
                    column: 7,
                    input_id_prefix: 'lot-no',
                },
            ],
            uoms: [],
            color_rolls:[],
            btb_filter:{
                roll_no:null,
                cutable_width:null,
                inv_width:null,
                act_width:null,
                sup_roll_no:null,
                inv_yds:null,
                inv_mtr:null,
                lot_no:null,
            },
            slip_data:{},
            printDialog: false,
            filter_supplier_roll_no: [],
            filter_supplier_length_yds: [],
            filter_supplier_length_mtr: [],
        };
    },
    // props: ['data'],
    created() {
        this.loadAttributes();
        //this.tableData = this.data;
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function () {
            this.getListData()
        },
    },
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
        // this.getListData()
    },
    computed:{
        colorsList()
        {
            let item_colors = this.fields.item_color_article_data;
            let select_colors = [];
            Object.values(this.colors).forEach((color) => {
                Object.values(color.colors).forEach((roll_color) => {
                    if(roll_color.itcp)
                    {
                        select_colors.push(roll_color.itcp);
                    }
                });
            });

            return item_colors!=null && Object.values(item_colors).length > 0 ? item_colors.filter(item => !select_colors.includes(item.itcp)) : [];
        },
        colorRollList() {
            let resultArray = this.color_rolls;
            if (this.btb_filter.sup_roll_no && this.btb_filter.sup_roll_no.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.sup_roll_no
                            ?.toLowerCase()
                            .includes(this.btb_filter.sup_roll_no.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.roll_no && this.btb_filter.roll_no.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.roll_no
                            ?.toLowerCase()
                            .includes(this.btb_filter.roll_no.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.cutable_width && this.btb_filter.cutable_width.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.cutable_width
                            ?.toLowerCase()
                            .includes(this.btb_filter.cutable_width.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.inv_width && this.btb_filter.inv_width.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.inv_width
                            ?.toLowerCase()
                            .includes(this.btb_filter.inv_width.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.act_width && this.btb_filter.act_width.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.act_width
                            ?.toLowerCase()
                            .includes(this.btb_filter.act_width.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.inv_yds && this.btb_filter.inv_yds.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.inv_yds
                            ?.toLowerCase()
                            .includes(this.btb_filter.inv_yds.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.inv_mtr && this.btb_filter.inv_mtr.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.inv_mtr
                            ?.toLowerCase()
                            .includes(this.btb_filter.inv_mtr.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.lot_no && this.btb_filter.lot_no.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.lot_no
                            ?.toLowerCase()
                            .includes(this.btb_filter.lot_no.toLowerCase().trim())
                    );
                });
            }

            return resultArray;
        },
        get_roll_item() {

            let filtered_rolls = this.colors[this.color_index].rolls;
            if(filtered_rolls.length > 0)
            {
                if (this.filter_supplier_roll_no[this.color_index] && this.filter_supplier_roll_no[this.color_index].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.sup_roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_roll_no[this.color_index].trim().toLowerCase().trim()
                            );
                    });
                }
                if (this.filter_supplier_length_yds[this.color_index] && this.filter_supplier_length_yds[this.color_index].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.inv_yds
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_length_yds[this.color_index].trim().toLowerCase().trim()
                            );
                    });
                }
                if (this.filter_supplier_length_mtr[this.color_index] && this.filter_supplier_length_mtr[this.color_index].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.inv_mtr
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_length_mtr[this.color_index].trim().toLowerCase().trim()
                            );
                    });
                }

            }
            this.calculateTotalYds();
            return filtered_rolls;

        },
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/store_inventory/initial_inventory/initial-inventory-accessories-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.data = response.data.values;
                    this.pageLoader = false;
                    this.getListData();
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        setExistingRollCountAndYds(orderId, allOrder, [a, b]) {
            let existing_roll_count = 0,
                existing_roll_yds = 0;

            allOrder.map(o => {
                if (o.order_id == orderId) {
                    existing_roll_count = o.existing_roll_count
                    existing_roll_yds = o.existing_roll_yds
                }
            })

            this.fields.manual_colors[a].colors[b].existing_roll_count = existing_roll_count
            this.fields.manual_colors[a].colors[b].existing_roll_yds = existing_roll_yds
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.url + "/store_inventory/initial_inventory/list", { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = Object.values(res.data.data || {})
                    this.options.links = res.data.links || {}
                    this.options.meta = res.data.meta || {}
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        async getListDataReset(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            this.options.request.export = null;
            await axios.get(url ?? this.url + "/store_inventory/initial_inventory/list", { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = Object.values(res.data.data || {})
                    this.options.links = res.data.links || {}
                    this.options.meta = res.data.meta || {}
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        addMoreColor(){
            this.color_index = this.colors.length;
            this.colors.push({clr_id:'',clr_name:'',width:'',total_roll:0,rolls:[]});
        },
        removeColor(index){
            this.colors.splice(index, 1);
            this.color_index = 0;
        },
        addMoreRollColor(color){
            color.colors.push({act_qty:'',
                    article_id:'',
                    article_name:'',
                    clr_id:'',
                    clr_name:'',
                    cutable_witdh:'',
                    item_name:'',
                    mr_cat_item_id:'',
                    mr_cat_item_mcat_id:'',
                    pi_uom:'',
                    pi_uom_id:'',
                    qty:'',price:'',
                    receive_qty:'',itcp:'',existing_roll_count:'',existing_roll_yds:''});
        },
        removeRollColor(color,index){
            color.colors.splice(index, 1);
        },
        setRollColorData(color,index)
        {
            let color_data = this.fields.item_color_article_data.filter((clr) => {
                    return (
                        clr.itcp === color.colors[index].itcp
                    );
            })[0];
            if(color_data)
            {
                color.colors[index].article_id = color_data.article_id ? color_data.article_id : '';
                color.colors[index].article_name = color_data.article_name ? color_data.article_name : '';
                color.colors[index].clr_id = color_data.clr_id;
                color.colors[index].clr_name = color_data.clr_name;
                color.colors[index].cutable_width = color.width;
                color.colors[index].item_name = color_data.item_name;
                color.colors[index].mr_cat_item_id = color_data.mr_cat_item_id;
                color.colors[index].mr_cat_item_mcat_id = color_data.mr_cat_item_mcat_id;
                color.colors[index].pi_uom = color_data.pi_uom;
                color.colors[index].pi_uom_id = color_data.pi_uom_id;
                color.colors[index].qty = color_data.qty;
                color.colors[index].price = color_data.pi_price;
                color.colors[index].receive_qty = color_data.receive_qty;
                color.colors[index].existing_roll_count = color_data.existing_roll_count;
                color.colors[index].existing_roll_yds = color_data.existing_roll_yds;
            }


            let total_inv_qty = 0;
            if(color.colors.length > 0)
            {
                Object.values(color.colors).forEach((item) => {
                    total_inv_qty += item.qty ? parseFloat(item.qty) : 0;
                });
                color.total_inv_qty = parseFloat(total_inv_qty).toFixed(2);
            }

        },
        setColorName(){
            let color = this.data.colors.filter((clr) => {
                return (
                    parseInt(clr.clr_id) == parseInt( this.colors[this.color_index].clr_id)
                );
            })[0];

            this.colors[this.color_index].clr_name = color.clr_name + '(' + color.clr_addt_name + ')';
        },
        setWidth()
        {
                Object.values(this.colors[this.color_index].rolls).forEach((roll) => {
                    roll.cutable_width = this.colors[this.color_index].width;
                    roll.inv_width = this.colors[this.color_index].width;
                    // roll.act_width = this.colors[this.color_index].width;
                });
        },
        addTotalRoll()
        {
            if(parseInt(this.colors[this.color_index].total_roll) > 0)
            {
                if(this.colors[this.color_index].rolls.length > 0)
                {
                    let total_roll = 0;
                    if(parseInt(this.colors[this.color_index].total_roll) > parseInt(this.colors[this.color_index].rolls.length))
                    {
                        total_roll = parseInt(this.colors[this.color_index].total_roll) - parseInt(this.colors[this.color_index].rolls.length);
                        for (let i = 1; i <= total_roll; i++) {
                            this.colors[this.color_index].rolls.push({roll_no:'',cutable_width:'',inv_width:'',act_width:'',sup_roll_no:'',inv_yds:'',lot_no:''});
                        }
                    }

                }else{

                    for (let i = 1; i <= parseInt(this.colors[this.color_index].total_roll); i++) {
                        this.colors[this.color_index].rolls.push({roll_no:'',cutable_width:'',inv_width:'',act_width:'',sup_roll_no:'',inv_yds:'',lot_no:''});
                    }
                }
            }else{
                $.notify('Total Roll Qty Must Be Greater Than 0','error');
            }
        },
        removeRoll(index){
            this.colors[this.color_index].rolls.splice(index, 1);
            this.colors[this.color_index].total_roll = parseInt(this.colors[this.color_index].total_roll) - 1;
            this.calculateTotalYds();
        },
        convertYdsToMtr(roll){
            roll.inv_mtr = roll.inv_yds > 0 ? parseFloat(roll.inv_yds  * 0.9144).toFixed(2) : 0;
            this.calculateTotalYds();
        },
        convertMtrToYds(roll){
            roll.inv_yds = roll.inv_mtr > 0 ? parseFloat(roll.inv_mtr * 1.093613).toFixed(2) : 0;
            this.calculateTotalYds();
        },
        calculateTotalYds()
        {
            let total_yds = 0;
            let total_mtr = 0;
            Object.values(this.colors[this.color_index].rolls).forEach((roll) => {
                // roll.inv_mtr = !roll.inv_mtr || roll.inv_mtr < 0 ? (roll.inv_yds > 0 ? parseFloat(roll.inv_yds  * 0.9144).toFixed(2) : 0) : 0;
                total_yds += roll.inv_yds ? parseFloat(roll.inv_yds) : 0;
                total_mtr += roll.inv_mtr ? parseFloat(roll.inv_mtr) : 0;
            });
            this.total_yds = parseFloat(total_yds).toFixed(2);
            this.total_mtr = parseFloat(total_mtr).toFixed(2);
        },
        focusPrevious(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {

                const current_input = event.target.name
                const current_input_prefix = current_input.split('_')[0]
                const current_input_sl = current_input.split('_')[1]
                const new_input_sl = (parseInt(current_input_sl) - 1)
                const new_input = current_input_prefix + '_' + new_input_sl
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more row are exist !', 'error');
                }
            }
        },
        focusNext(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {
                const current_input = event.target.name
                const current_input_prefix = current_input.split('_')[0]
                const current_input_sl = current_input.split('_')[1]
                const new_input_sl = (parseInt(current_input_sl) + 1)
                const new_input = current_input_prefix + '_' + new_input_sl
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more roll are exist !', 'error');
                }

            }
        },
        focusRight(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));

            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {
                const current_input = event.target.id
                const current_input_prefix = current_input.split('_')[0];
                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column + 1) {
                        new_input = val.input_id_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementById(new_input);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        focusLeft(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.id

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column - 1) {
                        new_input = val.input_id_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementById(new_input);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        color_wise_insertion(item) {

            this.btnLoader = false;
            this.fields = {};
            this.package_color = false;
            this.packageTabDisabled = false;
            this.filter_supplier_roll_no = [];
            this.filter_supplier_length_yds = [];
            this.filter_supplier_length_mtr = [];
            this.total_yds= 0;
            this.total_mtr= 0;
            http
                .get(`${this.url}/store_inventory/initial_inventory/get_pi_info/${item.id}/${item.gate_in_id}`)
                .then((response) => {
                    // console.log(response.data);
                    if (response.data.type == "success") {

                        this.uoms = response.data.uoms;
                        this.fields = response.data.item_data;
                        this.inputField.selected_index = this.options.responseData.indexOf(item);
                        this.fields.pkg_uom_id = item.pkg_uom_id;

                        if(this.fields.package_type === 'manual' && parseInt(this.fields.receive_status) === 2)
                        {
                            this.proceedScreenModal = true;
                        }else{
                            if(response.data.gate_in_detail_found)
                            {
                                this.packageTabDisabled = true;
                                this.package_data = response.data.package_data;
                            }else{
                                this.packageTabDisabled = false;
                            }

                            if (item.mr_cat_id.split(',').includes('1')) {
                                this.loader = true;
                                this.fields.pi_or_color_wise = 'package';
                                this.fab_dialog = true;
                                this.package_rolls(this.fields.id);

                                setTimeout(() => {
                                    this.loader = false;
                                }, 1000);

                            } else {
                                this.fields.pi_or_color_wise = '';
                                this.dialog = true;
                            }
                        }

                    }
                });
        },
        save() {

            if(this.fields.pi_or_color_wise !== 'package')
            {
                let selected_uom = Object.values(this.uoms).filter(uom => uom.id == this.fields.pkg_uom_id);
                axios
                .post("/store_inventory/initial_inventory", this.fields)
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);
                        this.options.responseData[
                            this.inputField.selected_index
                        ].gate_in_status = 2;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].package = this.fields.package;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom = selected_uom.length>0 ? selected_uom[0].measurement_short_name : null;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom_id = this.fields.pkg_uom_id;
                        this.dialog = false;
                        this.fab_dialog = false;
                        if (this.fields.id) {
                            if (parseInt(this.fields.mr_cat_id) === 1) {
                                this.roll_entry_modal(this.fields.id);
                            } else {
                                this.acc_entry_modal(this.fields.id);
                            }

                        }

                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }

        },
        saveTransferRolls() {
            axios.post('/store_inventory/initial_inventory/transfer_data_next', {gate_in: this.fields.id })
                .then(res => {
                    $.notify(res.data.message, 'success');
                    this.fields.inspection_id = res.data.data;
                    this.fields.gi_type = 2;
                    this.package_rolls(this.fields.id);
                    this.package_color = true;
                })
                .catch(err => {
                    if (err && err.response && err.response.data && err.response.data.message) {
                        $.notify(err.response.data.message, 'error');
                    }
                })
        },
        saveRoll(type)
        {
            let selected_uom = Object.values(this.uoms).filter(uom => uom.id == this.fields.pkg_uom_id);
            let formData = new FormData();
            this.fields.type = type;
            formData.append("inputs", JSON.stringify(this.fields));
            formData.append("colors", JSON.stringify(this.colors));
            if (type === 3) {
                // console.log(this.fields, this.colors)
                this.transferBtnLoader = true;
                axios.post("/store_inventory/initial_inventory/transfer_data_save", { type: type, gate_in: this.fields.id, colors: this.colors })
                    .then((response) => {
                        this.transferBtnLoader = false;
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            this.options.responseData[
                                this.inputField.selected_index
                            ].package = this.fields.package;
                            this.options.responseData[
                                this.inputField.selected_index
                            ].pkg_uom = selected_uom.length>0 ? selected_uom[0].measurement_short_name : null;
                            this.options.responseData[
                                this.inputField.selected_index
                            ].pkg_uom_id = this.fields.pkg_uom_id;

                            this.package_rolls(this.fields.id);
                            this.package_color = false;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else if(type === 2) {
                this.draftBtnLoader = true;
                axios
                .post("/store_inventory/initial_inventory/package_roll_draft", formData)
                .then((response) => {
                    this.draftBtnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.options.responseData[
                            this.inputField.selected_index
                        ].package = this.fields.package;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom = selected_uom.length>0 ? selected_uom[0].measurement_short_name : null;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom_id = this.fields.pkg_uom_id;

                        this.package_rolls(this.fields.id);
                        this.package_color = false;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            } else {
                this.nextBtnLoader = true;
                axios
                .post("/store_inventory/initial_inventory/package_roll_store", formData)
                .then((response) => {
                    this.nextBtnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.options.responseData[
                            this.inputField.selected_index
                        ].package = this.fields.package;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom = selected_uom.length>0 ? selected_uom[0].measurement_short_name : null;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom_id = this.fields.pkg_uom_id;

                        this.saveRollModal = false;
                        this.fields.inspection_id = response.data.inspection_id;
                        this.fields.gi_type = 2;
                        this.package_rolls(this.fields.id);
                        this.package_color = true;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }

        },
        savePkgBtn(){
            let selected_uom = Object.values(this.uoms).filter(uom => uom.id == this.fields.pkg_uom_id);
            this.draftBtnLoader = false;
            this.nextBtnLoader = false;
            this.btnLoader = true;
            let formData = new FormData();
            formData.append("inputs", JSON.stringify(this.fields));
            formData.append("colors", JSON.stringify(this.colors));

            axios
                .post("/store_inventory/initial_inventory/package_store", formData)
                .then((response) => {
                    this.btnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.options.responseData[
                            this.inputField.selected_index
                        ].package = this.fields.package;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom = selected_uom.length>0 ? selected_uom[0].measurement_short_name : null;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].pkg_uom_id = this.fields.pkg_uom_id;

                        this.savePkgModal = false;
                        this.fab_dialog = false;
                        this.roll_entry_modal(this.fields.id);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        updateRollData(){
            $('.app-loader').show();
            this.btnLoader = true;
            axios
                .post("/store_inventory/initial_inventory/head_cut_roll_data_update", this.colors)
                .then((response) => {
                    $('.app-loader').hide();
                    this.btnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.package_rolls(this.fields.id)
                    }
                })
                .catch((err) => {
                    $('.app-loader').hide();
                    console.log(err);
                });
        },
        package_rolls(gi_id)
        {
            this.filter_supplier_roll_no = [];
            this.filter_supplier_length_yds = [];
            this.filter_supplier_length_mtr = [];
            this.total_yds= 0;
            this.total_mtr= 0;
            this.colorLoader = true;
            let type = this.fields.pi_or_color_wise === 'package' ? 1 : 2;
            axios
                .get(this.url + `/store_inventory/initial_inventory/package_roll_list/${gi_id}?type=${type}`)
                .then((response) => {

                    if(response.data.length > 0)
                    {
                        this.colors = [];
                        this.colors = response.data;
                        this.color_index = 0;
                        this.package_color = parseInt(this.fields.gi_type) === 2 ? true : false;
                        this.calculateTotalYds();
                        if(this.colors.length > 0 && parseInt(type) === 1)
                        {
                            if(this.colors.length > 1)
                            {
                                let itcp = [];
                                this.colors.forEach((clr) => {
                                    clr.colors = [];
                                    let total_inv_qty = 0;
                                    this.fields.item_color_article_data.forEach((item) => {
                                        if((item.color_name.toLowerCase() == clr.clr_name.toLowerCase()) || (item.additional_color_name?.toLowerCase()  == clr.clr_name.toLowerCase()))
                                        {
                                            if(!itcp.includes(item.itcp))
                                            {
                                                clr.colors.push({
                                                    act_qty: "",
                                                    article_id: item.article_id ?? '',
                                                    article_name: item.article_name ?? '',
                                                    clr_id: item.clr_id,
                                                    clr_name: item.clr_name,
                                                    cutable_witdh: item.width,
                                                    item_name: item.item_name,
                                                    mr_cat_item_id: item.mr_cat_item_id,
                                                    mr_cat_item_mcat_id: item.mr_cat_item_mcat_id,
                                                    pi_uom: item.pi_uom,
                                                    pi_uom_id: item.pi_uom_id,
                                                    qty: item.qty,
                                                    price: item.pi_price,
                                                    receive_qty: item.receive_qty,
                                                    itcp: item.itcp
                                                });
                                                itcp.push(item.itcp);
                                                total_inv_qty += item.qty ? parseFloat(item.qty) : 0;
                                            }

                                        }
                                    });
                                    clr.total_inv_qty = parseFloat(total_inv_qty).toFixed(2);
                                    if(clr.colors.length === 0)
                                    {
                                        clr.colors.push({
                                                act_qty: "",
                                                article_id: "",
                                                article_name: "",
                                                clr_id: "",
                                                clr_name: "",
                                                cutable_witdh: "",
                                                item_name: "",
                                                mr_cat_item_id: "",
                                                mr_cat_item_mcat_id: "",
                                                pi_uom: "",
                                                pi_uom_id: "",
                                                qty: "",
                                                price: "",
                                                receive_qty: "",
                                                itcp: ""
                                            });
                                    }
                                });
                            }else{
                                this.colors.forEach((clr) => {
                                    clr.colors = [];
                                    let total_inv_qty = 0;
                                    this.fields.item_color_article_data.forEach((item) => {

                                        clr.colors.push({
                                            act_qty: "",
                                            article_id: item.article_id ?? '',
                                            article_name: item.article_name ?? '',
                                            clr_id: item.clr_id,
                                            clr_name: item.clr_name,
                                            cutable_witdh: item.width,
                                            item_name: item.item_name,
                                            mr_cat_item_id: item.mr_cat_item_id,
                                            mr_cat_item_mcat_id: item.mr_cat_item_mcat_id,
                                            pi_uom: item.pi_uom,
                                            pi_uom_id: item.pi_uom_id,
                                            qty: item.qty,
                                            price: item.pi_price,
                                            receive_qty: item.receive_qty,
                                            itcp: item.itcp,
                                            existing_roll_count: item.existing_roll_count,
                                            existing_roll_yds: item.existing_roll_yds
                                        });
                                        total_inv_qty += item.qty ? parseFloat(item.qty) : 0;

                                    });
                                    clr.total_inv_qty = parseFloat(total_inv_qty).toFixed(2);
                                    if(clr.colors.length === 0)
                                    {
                                        clr.colors.push({
                                                act_qty: "",
                                                article_id: "",
                                                article_name: "",
                                                clr_id: "",
                                                clr_name: "",
                                                cutable_witdh: "",
                                                item_name: "",
                                                mr_cat_item_id: "",
                                                mr_cat_item_mcat_id: "",
                                                pi_uom: "",
                                                pi_uom_id: "",
                                                qty: "",
                                                price: "",
                                                receive_qty: "",
                                                itcp: "",
                                                existing_roll_count: 0,
                                                existing_roll_yds: 0
                                            });
                                    }
                                });
                            }
                        }
                    }else{
                        this.colors = [{clr_id:'',clr_name:'',width:'',total_roll:0,rolls:[]}];
                    }
                    this.colorLoader = false;
                });
        },

        manual_package_data()
        {
            this.proceedScreenModal = false;
            if(this.proceedScreen === 'manual_pack')
            {
                axios
                .get(this.url + "/store_inventory/initial_inventory/manual_package_data/" + this.fields.id)
                .then((response) => {
                    if(response.data.length > 0)
                    {
                        let inputField = {
                            gi_id:this.fields.id,
                            package_type: this.fields.package_type,
                            inv_no: this.fields.inv_no,
                            hr_unit_short_name: this.fields.hr_unit_short_name,
                            sup_name: this.fields.sup_name,
                            send_status: this.fields.send_status,
                            pi_data: this.fields.pi_data,
                            package: this.fields.package,
                            pkg_uom_id: this.fields.pkg_uom_id,
                            order_list: this.fields.order_list,
                            manual_colors: response.data
                        };
                        this.fab_dialog = false;
                        this.fields = inputField;
                        this.manualPackageEdit = true;
                    }
                });
            }else{
                this.fields.pi_or_color_wise = 'head_cut';
                this.fab_dialog = true;
                this.package_rolls(this.fields.id)
            }

        },
        roll_entry_modal(gate_in_id) {
            this.rollEntryData = {};
            this.inspection_data = {};
            this.fields.id = gate_in_id;
            axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/get_roll_info/" +
                    gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.rollEntryModal = true;
                        this.rollEntryData = response.data.roll_data;
                        this.inspection_data = response.data.inspection_master;
                        this.gate_in_data = response.data.gate_in_data;
                        // this.rollEntrySelectedItem = item;
                    }
                });
        },
        acc_entry_modal(gate_in_id) {
            axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/get_acc_info/" +
                    gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.accEntryModal = true;
                        this.accEntryData = response.data.items;
                        // this.accEntrySelectedItem = item;
                    }
                });
        },
        grn_modal(gate_in_id,challan_no)
        {
            if(this.grn_btn_disable) return;
            if (confirm(`Are you sure for Challan No. ${challan_no} GRN?`)) {
                this.grn_btn_disable = this.grn_btn_loader = true;
                this.grn_id = gate_in_id;
                axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/store_grn_data/" +
                    gate_in_id
                )
                .then((response) => {
                    this.grn_btn_disable = this.grn_btn_loader = false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status == "success") {
                        this.grn_id = null;
                        this.getListData();
                    }
                });
            }
        },
        qty_insert(color) {
            let total_qty = 0;
            Object.values(color.colors).forEach(item => {
                total_qty += parseFloat(item.qty || 0);
            });
            color.total_inv_qty=total_qty;
        },
        setPackageType(type)
        {

            if(type === 'manual')
            {
                this.fields.package_type = type;
                this.manual_colors = [];
                this.manual_colors = JSON.parse(JSON.stringify(this.colors));
                Object.values(this.manual_colors).forEach((item) => {
                    item.colors = [
                        {
                            clr_id:'',
                            clr_name:'',
                            receive_qty:'',
                            total_roll:'',
                            row:1,
                            orders:[{
                                order_id:'',
                                receive_qty:'',
                                total_roll:'',
                                rolls:[]
                            }],
                            existing_roll_count: 0,
                            existing_roll_yds: 0,
                        }
                    ];
                });
                let inputField = {
                    gi_id:this.fields.id,
                    package_type: this.fields.package_type,
                    send_status: this.fields.send_status,
                    pi_data: this.fields.pi_data,
                    package: this.fields.package,
                    inv_no: this.fields.inv_no,
                    hr_unit_short_name: this.fields.hr_unit_short_name,
                    sup_name: this.fields.sup_name,
                    pkg_uom_id: this.fields.pkg_uom_id,
                    order_list: this.fields.order_list,
                    manual_colors: this.manual_colors
                };
                this.fab_dialog = false;
                this.fields = inputField;
                this.colors = [];
                this.manualPackageEntry = true;
            }else{
                this.fields.package_type = type;
            }
        },
        showColorRollModal(color,index){
            this.color_rolls = [];
            this.color_index = index;
            this.color_rolls = color.rolls;
            this.color_roll_dialog = true;
        },
        updateColorRollData()
        {
            let total_qty = 0;
            Object.values(this.color_rolls).forEach((roll) => {
                total_qty += parseFloat(roll.inv_yds) > 0 ? parseFloat(roll.inv_yds) : 0;
            })
            this.colors[this.color_index].rolls = [];
            this.colors[this.color_index].rolls = this.color_rolls;
            this.colors[this.color_index].total_roll_qty = total_qty;
            this.color_roll_dialog = false;
            this.color_rolls = [];
        },
        printSlip(roll)
        {
            this.printDialog = false;
            setTimeout(() => {
                this.slip_data.roll = roll;
                this.slip_data.roll_no = roll.roll_no;
                this.slip_data.inv_yds = roll.inv_yds;
                this.slip_data.sup_roll_no = roll.sup_roll_no;
                this.slip_data.article = '';
                this.slip_data.color = '';
                this.slip_data.gate_in_data = {
                    hr_unit_short_name:this.fields.hr_unit_short_name,
                    sup_name:this.fields.sup_name,
                    inv_no:this.fields.inv_no,
                    package:this.fields.package,
                };
                this.printDialog = true;
            }, 10);
        },
        printSlipChangeStatus(roll)
        {
            this.printDialog = false;
            axios.post(
                    "/store_inventory/initial_inventory/update_barcode_status",
                    roll
                )
                .then(function (response) {
                    roll.barcode_status = 1;
                });
            setTimeout(() => {
                this.slip_data.roll = roll;
                this.slip_data.roll_no = roll.roll_no;
                this.slip_data.inv_yds = roll.inv_yds;
                this.slip_data.inv_mtr = roll.inv_mtr;
                this.slip_data.sup_roll_no = roll.sup_roll_no;
                this.slip_data.article = '';
                this.slip_data.color = this.colors[this.color_index].clr_name;
                this.slip_data.gate_in_data = {
                    hr_unit_short_name:this.fields.hr_unit_short_name,
                    sup_name:this.fields.sup_name,
                    inv_no:this.fields.inv_no,
                    package:this.fields.package,
                };
                this.printDialog = true;
            }, 10);
        },
        printAllSlip() {
            this.colors[this.color_index].rolls.forEach((roll)=>{
                            roll.barcode_status = 1;
                        });
            let rolls = this.colors[this.color_index].rolls;
            axios
                .post("/store_inventory/initial_inventory/update_barcode_status",{rolls:rolls})
                .then((response) => {
                    if(response.data.type === 'success')
                    {
                        this.allPrint = true
                        setTimeout(() => {
                            this.allPrint = false;
                        }, 10);
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });


        }
    },
};
</script>
<style>
.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}

.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}
.add-more-icon {
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}
.sticky-top1 {
    position: -webkit-sticky;
    position: sticky;
    top: 60px;
    z-index: 4;
    background: white;
}
.sticky-top2 {
    position: -webkit-sticky;
    position: sticky;
    top: 130px;
    z-index: 99;
    background: white;
}
.sticky-top3 {
    position: -webkit-sticky;
    position: sticky;
    top: 190px;
    z-index: 1;
}
.sticky-top4 {
    position: -webkit-sticky;
    position: sticky;
    top: 60px;
    z-index: 2;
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
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.vam{
    vertical-align: middle !important;
}
</style>
