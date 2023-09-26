<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Consignment List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ data.inv_no
                    }}</h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <form>
                            <div class="panel p-0">
                                <div class="panel-body p-0">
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
                                    <div class="container-fluid" v-else>

                                        <div class="row">
                                            <div class="col-md-11 px-0 pb-0 sticky-top1">
                                                <ul class="nav nav-pills mb-2 mt-2 px-0" id="pills-tab" role="tablist">
                                                    <li v-for="(color, k) in colors" :key="k" class="nav-item"
                                                        style="position:relative;margin-right: 20px;margin-bottom:10px;">
                                                        <a @click="color_index = k; calculateTotalYds()" data-toggle="tab"
                                                            class="color-active-tav nav-link" role="tab"
                                                            aria-controls="home" aria-selected="true" :href="'#tab_' + k"
                                                            :class="k === color_index ? 'active' : ''">
                                                            <i class="green ace-icon fa fa-list bigger-120"></i>
                                                            Color:
                                                            <span style="font-weight: 600;">{{ color.clr_name ?
                                                                color.clr_name :
                                                                k }}</span>
                                                        </a>
                                                        <button v-if="k !== 0 && k === (colors.length - 1)" type="button"
                                                            class="btn btn-danger btn-sm" @click="removeColor(k)"
                                                            :title="`Remove Color: ${k}`"
                                                            style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i
                                                                class="fa fa-close"></i></button>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-1 text-right sticky-top1 px-0 pb-0">
                                                <button v-if="parseInt(data.gi_type) != 1" type="button" class="btn btn-success btn-sm mt-3"
                                                    @click="addMoreColor" title="Add More Amend"><i
                                                        class="fa fa-plus-circle"></i></button>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="tabbable">
                                                    <div class="tab-content no-border">
                                                        <div v-for="(color, k) in colors" :key="k" :id="'tab_' + k"
                                                            class="tab-pane" :class="k === color_index ? ' in active' : ''">
                                                            <div class="panel-body p-0">
                                                                <div class="row sticky-top2" style="padding-top:10px;">
                                                                    <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <v-select v-model="color.clr_id"
                                                                                @input="setColorName" :id="`clr_id_${k}`"
                                                                                :options="data_colors" label="clr_name"
                                                                                :reduce="color => color.clr_id"
                                                                                placeholder="Select Color" :disabled="parseInt(data.gi_type) != 1 ? false : true">

                                                                            </v-select>
                                                                            <label :for="`clr_id_${k}`">Color</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <input v-model="color.total_roll"
                                                                                :disabled="color.clr_id && parseInt(data.gi_type) != 1 ? false : true"
                                                                                @input="addTotalRoll" :id="`clr_id_${k}`"
                                                                                class="form-control"
                                                                                placeholder="Enter Total Roll">
                                                                            <label :for="`clr_id_${k}`">Total Roll</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <input v-model="color.width" @input="setWidth"
                                                                                :id="`clr_id_${k}`" class="form-control" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                placeholder="Enter Width">
                                                                            <label :for="`width_${k}`">Width</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <table
                                                                        class="table table-bordered table-sm table-hovered">
                                                                        <thead>
                                                                            <tr class="sticky-top3">
                                                                                <th rowspan="2" scope="col"
                                                                                    class="text-center bg-primary vam"
                                                                                    style="width:20px;">
                                                                                    Sl&nbsp;NO
                                                                                </th>
                                                                                <!-- <th scope="col"
                                                                                    class="text-center bg-primary vam"
                                                                                    style="width:200px;">
                                                                                    Factory Roll No.
                                                                                </th> -->

                                                                                <th rowspan="2" scope="col"
                                                                                    class="text-center bg-primary vam">
                                                                                    Cutable Witdh
                                                                                </th>

                                                                                <th rowspan="2" scope="col"
                                                                                    class="text-center bg-primary vam">
                                                                                    Supplier Width
                                                                                </th>
                                                                                <th scope="col"
                                                                                    class="text-center bg-primary vam">
                                                                                    Supplier Roll No.
                                                                                </th>
                                                                                <th colspan="2" scope="col"
                                                                                    class="text-center bg-primary vam">
                                                                                    Supplier Length
                                                                                </th>
                                                                                <th rowspan="2" scope="col"
                                                                                    class="text-center bg-primary vam">
                                                                                    Lot No.
                                                                                </th>
                                                                                <!-- <th scope="col"
                                                                                    class="text-center bg-primary vam">
                                                                                    Barcode
                                                                                </th> -->
                                                                                <th scope="col" rowspan="2" v-if="parseInt(data.gi_type) != 1"
                                                                                    class="text-center bg-primary vam">
                                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                                </th>
                                                                            </tr>
                                                                            <tr style="position: sticky;top: 232px;">

                                                                                <th scope="col" class="text-center bg-primary vam">
                                                                                    <input v-model="filter_supplier_roll_no[k]" type="text" name="filter"
                                                                                                                 id="filter_supplier_roll_no" class="form-control bg-white" autocomplete="off" />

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
                                                                                <!-- <td class="text-center">
                                                                                    {{ roll.roll_no ?? '' }}
                                                                                </td> -->
                                                                                <td
                                                                                    :class="roll.cutable_width ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                        :id="`cut-width_${parseInt((k+1)+'000')+i}`"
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
                                                                                    <input type="text" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                        :id="`inv-width_${parseInt((k+1)+'000')+i}`"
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
                                                                                    :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                        :id="`sup-roll_${parseInt((k+1)+'000')+i}`"
                                                                                        :name="`supRoll${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                        class="form-control text-center bg-white"
                                                                                        v-model.trim="roll.sup_roll_no"
                                                                                        @keydown.enter="focusNext($event, roll, 3)"
                                                                                        @keydown.down="focusNext($event, roll, 3)"
                                                                                        @keydown.up="focusPrevious($event, roll, 3)"
                                                                                        @keydown.right="focusRight($event, roll, 3)"
                                                                                        @keydown.left="focusLeft($event, roll, 3)">
                                                                                </td>
                                                                                <td
                                                                                    :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                        :id="`inv-yds_${parseInt((k+1)+'000')+i}`"
                                                                                        :name="`invYds${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                        class="form-control text-center bg-white"
                                                                                        v-model.trim="roll.inv_yds"
                                                                                        @input="convertYdsToMtr(roll)"
                                                                                        @keydown.enter="focusNext($event, roll, 4)"
                                                                                        @keydown.down="focusNext($event, roll, 4)"
                                                                                        @keydown.up="focusPrevious($event, roll, 4)"
                                                                                        @keydown.right="focusRight($event, roll, 4)"
                                                                                        @keydown.left="focusLeft($event, roll, 4)">
                                                                                </td>
                                                                                <td
                                                                                    :class="roll.inv_mtr ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                        :id="`inv-mtr_${parseInt((k+1)+'000')+i}`"
                                                                                        :name="`invMtr${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                        class="form-control text-center bg-white"
                                                                                        v-model.trim="roll.inv_mtr"
                                                                                        @input="convertMtrToYds(roll)"
                                                                                        @keydown.enter="focusNext($event, roll, 5)"
                                                                                        @keydown.down="focusNext($event, roll, 5)"
                                                                                        @keydown.up="focusPrevious($event, roll, 5)"
                                                                                        @keydown.right="focusRight($event, roll, 5)"
                                                                                        @keydown.left="focusLeft($event, roll, 5)">
                                                                                </td>
                                                                                <td
                                                                                    :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.gi_type) != 1 ? false : true"
                                                                                        :id="`lot-no_${parseInt((k+1)+'000')+i}`"
                                                                                        :name="`lotNo${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                        class="form-control text-center bg-white"
                                                                                        v-model.trim="roll.lot_no"
                                                                                        @keydown.enter="focusNext($event, roll, 6)"
                                                                                        @keydown.down="focusNext($event, roll, 6)"
                                                                                        @keydown.up="focusPrevious($event, roll, 6)"
                                                                                        @keydown.right="focusRight($event, roll, 6)"
                                                                                        @keydown.left="focusLeft($event, roll, 6)">
                                                                                </td>
                                                                                <!-- <td v-if="roll.roll_no"
                                                                                    @click="printSlip(roll.roll_no)"
                                                                                    class="text-center">
                                                                                    <barcode :value="roll.roll_no" tag="svg"
                                                                                        :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                                    </barcode>
                                                                                </td>
                                                                                <td v-else></td> -->

                                                                                <td style="text-align: center;" v-if="parseInt(data.gi_type) != 1">
                                                                                    <a type="button"
                                                                                        class="btn btn-xs btn-outline-danger"
                                                                                        @click="removeRoll(i)">
                                                                                        <i class="ace-icon fa fa-trash">
                                                                                        </i>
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

                                        <!-- <div class="row mt-2" v-else>
                                            <template v-if="packageTabDisabled">
                                                <table class="table table-sm table-bordered">
                                                    <thead>
                                                        <tr class="sticky-top">
                                                            <th scope="col" class="text-center bg-primary">SL</th>
                                                            <th scope="col" class="text-center bg-primary">Color</th>
                                                            <th scope="col" class="text-center bg-primary">Price</th>
                                                            <th scope="col" class="text-center bg-primary">Qty</th>
                                                            <th scope="col" class="text-center bg-primary">Roll</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(color, i) in package_data" :key="i">
                                                            <td class="text-center">{{ i + 1 }}</td>
                                                            <td>{{ color.reference_clr_name }}</td>
                                                            <td class="text-right">{{ color.price }}</td>
                                                            <td class="text-center">{{ color.act_qty }}</td>
                                                            <td class="text-center">{{ color.roll_qty }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </template>
                                            <template v-else>
                                                <table class="table table-sm table-bordered">
                                                    <thead>
                                                        <tr class="sticky-top">
                                                            <th scope="col" class="text-center bg-primary">SL</th>
                                                            <th scope="col" class="text-center bg-primary">Color Group</th>
                                                            <th scope="col" class="text-center bg-primary">Total Roll</th>
                                                            <th scope="col" class="text-center bg-primary">Supplier Length
                                                                <br>
                                                                (Yds./Mtr.)
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">Total Color Qty
                                                            </th>
                                                            <th scope="col" class="text-center bg-primary">Color</th>
                                                            <th scope="col" class="text-center bg-primary">Item</th>
                                                            <th scope="col" class="text-center bg-primary">Article</th>
                                                            <th scope="col" class="text-center bg-primary">Price</th>
                                                            <th scope="col" class="text-center bg-primary">Challan Qty</th>
                                                            <th scope="col" class="text-center bg-primary">Width</th>
                                                            <th scope="col" class="text-center bg-primary">UOM</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-for="(color, i) in colors">
                                                            <tr v-for="(roll_color, j) in color.colors" :key="i + '_' + j">
                                                                <td v-if="j === 0" :rowspan="color.colors.length">{{ i + 1
                                                                }}
                                                                </td>
                                                                <td v-if="j === 0" :rowspan="color.colors.length">{{
                                                                    color.clr_name }}</td>
                                                                <td v-if="j === 0" :rowspan="color.colors.length">{{
                                                                    color.total_roll }}</td>
                                                                <td v-if="j === 0" :rowspan="color.colors.length">{{
                                                                    color.total_roll_qty }}</td>
                                                                <td v-if="j === 0" :rowspan="color.colors.length">{{
                                                                    color.total_inv_qty }}</td>
                                                                <td style="position:relative;padding-left:25px;">
                                                                    <a v-if="j === 0" data-toggle="tooltip"
                                                                        data-placement="top" title=""
                                                                        data-original-title="Add More Color"
                                                                        @click="addMoreRollColor(color)">
                                                                        <i
                                                                            class="fa fa-plus-circle text-success add-more-icon"></i>
                                                                    </a>
                                                                    <a v-if="j !== 0" data-toggle="tooltip"
                                                                        data-placement="top" title=""
                                                                        data-original-title="Remove"
                                                                        @click="removeRollColor(color, j)">
                                                                        <i
                                                                            class="fa fa-minus-circle text-danger add-more-icon"></i>
                                                                    </a>
                                                                    <v-select v-model="roll_color.itcp"
                                                                        :options="colorsList"
                                                                        @input="setRollColorData(color, j)"
                                                                        label="item_color_price" :reduce="clr => clr.itcp"
                                                                        placeholder="Choose Color..."
                                                                        :id="`item-color-${i}-${j}`"
                                                                        style="width:280px;background:white;">
                                                                    </v-select>
                                                                </td>
                                                                <td>{{ roll_color.item_name }}</td>
                                                                <td>{{ roll_color.article_name }}</td>
                                                                <td>{{ roll_color.price }}</td>
                                                                <td>{{ roll_color.qty }}</td>
                                                                <td>
                                                                    <input type="text" style="width:70px;"
                                                                        class="form-control"
                                                                        v-model="roll_color.cutable_width" name=""
                                                                        :id="`cutable_width_${i}_${j}`">
                                                                </td>
                                                                <td>{{ roll_color.pi_uom }}</td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </template>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-md-2 col-sm-4 px-1 py-0 mr-5"  style="display: flex;justify-content: space-between;">
                        <div class="form-group has-required has-float-label mb-0">
                            <input type="text" v-model="total_yds" id="total_inv_yds" style="width:100px;"
                                class="form-control text-center" readonly placeholder="0.00">
                            <label for="total_inv_yds">Total Qty Yds</label>
                        </div>
                        <div class="form-group has-required has-float-label mb-0">
                            <input type="text" v-model="total_mtr" id="total_inv_mtr" style="width:100px;"
                                class="form-control text-center" readonly placeholder="0.00">
                            <label for="total_inv_mtr">Total Qty Mtr</label>
                        </div>
                    </div>
                    <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="fa fa-window-close"></i> Close
                    </button>
                    <button class="btb btn-sm btn-success mr-2" v-if="!package_color && !packageTabDisabled" @click="saveRoll(2)">
                        <i v-if="draftBtnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else
                            class="fa fa-folder" aria-hidden="true"></i> Save As Draft
                    </button>
                    <button class="btb btn-sm btn-primary" v-if="!packageTabDisabled" @click="saveRollModal = true">
                        <i class="fa fa-floppy-o" aria-hidden="true"></i>
                        Save
                    </button>

                </div>
            </div>
        </div>

        <v-dialog v-model="saveRollModal" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center">
                    <h6 class="delete_title">Are you sure to save roll information?</h6>
                </v-card-title>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button text @click="saveRoll(1)" class="btn btn-success btn-sm text-white mr-5">
                        <i v-if="nextBtnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else
                            class="fa fa-check-circle"></i> Yes, Proceed
                    </button>
                    <button text @click="saveRollModal = false" class="btn btn-danger btn-sm text-white mr-5">
                        <i class="fa fa-times-circle"></i> Close
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- <v-dialog v-model="savePkgModal" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center">
                    <h6 class="delete_title">Are you sure to submit data?</h6>
                </v-card-title>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button text @click="savePkgBtn()" class="btn btn-success btn-sm text-white mr-5">
                        <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else
                            class="fa fa-check-circle"></i> Yes, Submit
                    </button>
                    <button text @click="savePkgModal = false" class="btn btn-danger btn-sm text-white mr-5">
                        <i class="fa fa-times-circle"></i> Close
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog> -->
    </div>
</template>

<script>
export default {
    name: "packing_entry",
    data() {
        return {
            data: null,
            loader:false,
            package_color: false,
            btnLoader: false,
            draftBtnLoader: false,
            nextBtnLoader: false,
            saveRollModal: false,
            savePkgModal: false,
            packageTabDisabled: false,
            package_data: [],
            data_colors: [],
            fields: {},
            color_index: 0,
            colors: [{ clr_id: '', clr_name: '', width: '', total_roll: 0, rolls: [] }],
            total_yds: 0,
            total_mtr:0,
            filter_supplier_roll_no: [],
            filter_supplier_length_yds: [],
            filter_supplier_length_mtr: [],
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
                    input_id_prefix: 'sup-roll',
                },
                {
                    column: 4,
                    input_id_prefix: 'inv-yds',
                },
                {
                    column: 5,
                    input_id_prefix: 'inv-mtr',
                },
                {
                    column: 6,
                    input_id_prefix: 'lot-no',
                },
            ]
        };
    },

    props: ["row_data"],

    mounted() {
    },
    created() {
        this.data = this.row_data;
        this.get_packing_data();
        if(parseInt(this.data.gi_type) == 1)
        {
            this.package_color = true;
            this.packageTabDisabled = true;
        }

    },
    computed: {
        colorsList() {
            let item_colors = this.fields.item_color_article_data;
            let select_colors = [];
            Object.values(this.colors).forEach((color) => {
                Object.values(color.colors).forEach((roll_color) => {
                    if (roll_color.itcp) {
                        select_colors.push(roll_color.itcp);
                    }
                });
            });

            return Object.values(item_colors).length > 0 ? item_colors.filter(item => !select_colors.includes(item.itcp)) : [];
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
        async get_packing_data() {
            this.loader = true;
            await axios
                .get(
                    "/commercial/import/local_chalan/packing/create",
                    {
                        params: {
                            import_id: this.data.id,
                        },
                    }
                )
                .then((response) => {
                    this.loader = false;
                    if (response.data.type === "success") {
                        this.fields = response.data;
                        this.data_colors = Object.values(response.data.colors);
                        this.data = response.data.import_master
                        // if(response.data.gate_in_detail_found)
                        // {
                        //     this.packageTabDisabled = true;
                        //     this.package_color = true;
                        //     this.package_data = response.data.package_data;
                        // }else{
                            this.package_roll_list();
                        // }


                    } else {
                        this.fields = {};
                    }
                });
        },
        async package_roll_list() {
            await axios
                .get(
                    "/commercial/import/local_chalan/package_roll_list",
                    {
                        params: {
                            import_id: this.data.id,
                        },
                    }
                )
                .then((response) => {

                    if (response.data.length > 0) {
                        this.colors = [];
                        this.colors = response.data;
                    }
                    this.color_index = 0;
                    this.package_color = parseInt(this.data.gi_type) == 1 ? true : false;
                    this.calculateTotalYds();

                });
        },

        addMoreColor() {
            this.color_index = this.colors.length;
            this.colors.push({ clr_id: '', clr_name: '', width: '', total_roll: 0, rolls: [] });
        },
        removeColor(index) {
            this.colors.splice(index, 1);
            this.color_index = 0;
        },
        addMoreRollColor(color) {
            color.colors.push({
                act_qty: '',
                article_id: '',
                article_name: '',
                clr_id: '',
                clr_name: '',
                cutable_witdh: '',
                item_name: '',
                mr_cat_item_id: '',
                mr_cat_item_mcat_id: '',
                pi_uom: '',
                pi_uom_id: '',
                qty: '',
                price: '',
                receive_qty: '',
                itcp: ''
            });
        },
        removeRollColor(color, index) {
            color.colors.splice(index, 1);
        },
        setRollColorData(color, index) {
            let color_data = this.fields.item_color_article_data.filter((clr) => {
                return (
                    clr.itcp === color.colors[index].itcp
                );
            })[0];

            color.colors[index].article_id = color_data.article_id;
            color.colors[index].article_name = color_data.article_name;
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

            let total_inv_qty = 0;
            if (color.colors.length > 0) {
                Object.values(color.colors).forEach((item) => {
                    total_inv_qty += item.qty ? parseFloat(item.qty) : 0;
                });
                color.total_inv_qty = parseFloat(total_inv_qty).toFixed(2);
            }

        },
        setColorName() {
            this.colors[this.color_index].clr_name = this.data_colors.filter((clr) => {
                return (
                    parseInt(clr.clr_id) == parseInt(this.colors[this.color_index].clr_id)
                );
            })[0].clr_name;
        },
        setWidth() {
            Object.values(this.colors[this.color_index].rolls).forEach((roll) => {
                roll.cutable_width = this.colors[this.color_index].width;
                roll.inv_width = this.colors[this.color_index].width;
                // roll.act_width = this.colors[this.color_index].width;
            });
        },
        addTotalRoll() {
            if (parseInt(this.colors[this.color_index].total_roll) > 0) {
                if (this.colors[this.color_index].rolls.length > 0) {
                    let total_roll = 0;
                    if (parseInt(this.colors[this.color_index].total_roll) > parseInt(this.colors[this.color_index].rolls.length)) {
                        total_roll = parseInt(this.colors[this.color_index].total_roll) - parseInt(this.colors[this.color_index].rolls.length);
                        for (let i = 1; i <= total_roll; i++) {
                            this.colors[this.color_index].rolls.push({ roll_no: '', cutable_width: '', inv_width: '', act_width: '', sup_roll_no: '', inv_yds: '', lot_no: '' });
                        }
                    }

                } else {

                    for (let i = 1; i <= parseInt(this.colors[this.color_index].total_roll); i++) {
                        this.colors[this.color_index].rolls.push({ roll_no: '', cutable_width: '', inv_width: '', act_width: '', sup_roll_no: '', inv_yds: '', lot_no: '' });
                    }
                }
            } else {
                $.notify('Total Roll Qty Must Be Greater Than 0', 'error');
            }
        },
        removeRoll(index) {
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
        calculateTotalYds() {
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

                console.log(`inputs_length=${inputs.length}\nindex=${index}\ncurrent_input=${current_input}\ncurrent_input_prefix=${current_input_prefix}\ncurrent_input_sl=${current_input_sl}\nnew_input_sl=${new_input_sl}\nnew_input=${new_input}`);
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
        saveRoll(type) {
            let formData = new FormData();
            let inputs = {}
            inputs.type = type;
            inputs.import_master_id = this.data.id;
            inputs.pkg_uom_id = this.data.pkg_uom_id;
            formData.append("inputs", JSON.stringify(inputs));
            // formData.append("item_color_article_data", JSON.stringify(this.fields.item_color_article_data));
            formData.append("colors", JSON.stringify(this.colors));
            if (type === 2) {
                this.draftBtnLoader = true;
                axios
                    .post("/commercial/import/local_chalan/package_roll_draft", formData)
                    .then((response) => {
                        this.draftBtnLoader = false;
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            this.package_roll_list();
                            this.package_color = false;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else {
                this.nextBtnLoader = true;
                axios
                    .post("/commercial/import/local_chalan/package_roll_store", formData)
                    .then((response) => {
                        this.nextBtnLoader = false;
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            this.saveRollModal = false;
                            this.get_packing_data();
                            this.package_roll_list();
                            this.package_color = true;
                            this.packageTabDisabled = true;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        savePkgBtn() {
            this.draftBtnLoader = false;
            this.nextBtnLoader = false;
            this.btnLoader = true;
            let formData = new FormData();
            let inputs = {};
            inputs.import_master_id = this.data.id;
            inputs.pi_data = this.fields.pi_data;
            inputs.item_color_article_data = this.fields.item_color_article_data;
            formData.append("inputs", JSON.stringify(inputs));
            formData.append("colors", JSON.stringify(this.colors));
            axios
                .post("/commercial/import/local_chalan/packing", formData)
                .then((response) => {
                    this.btnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.savePkgModal = false;
                        this.get_packing_data();
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },

    },
};
</script>

<style scoped>
.add-more-icon {
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}

.sticky-top1 {
    position: -webkit-sticky;
    position: sticky;
    top: 55px;
    z-index: 4;
    background: white;
}

.sticky-top2 {
    position: -webkit-sticky;
    position: sticky;
    top: 127px;
    z-index: 3;
    background: white;
}

.sticky-top3 {
    position: -webkit-sticky;
    position: sticky;
    top: 200px;
    z-index: 1;
}

.sticky-top4 {
    position: sticky;
    bottom: 0;
    left: 0;
    background: white;
    width: 100%;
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
.vam{
    vertical-align: middle !important;
}
</style>
