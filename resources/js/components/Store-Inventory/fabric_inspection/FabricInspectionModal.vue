<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width w-100" role="document" style="width:100% !important;">
            <div class="modal-content" style="overflow-y: hidden; overflow-x: hidden;">
                <div class="modal-header" style="position: sticky; top: 0; background-color: inherit; z-index: 1055;">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 pr-0" style="display: flex;align-items: start;">
                                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                        data-placement="top" title="" data-original-title="Back to BTB List">
                                        <i class="las la-chevron-right"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ invoice_no }}
                                        - {{ clr_name }} -
                                        <span style="font-size: 1.2em;" v-if="currentArticleName !== 'undefined'">
                                            {{ currentArticleName }}
                                        </span>
                                    </h5>
                                </div>
                                <div class="col-md-1 pr-0">
                                    <button type="button" class="btn bg-success btn-sm" @click="additional_info_modal()">
                                        <i class="fa fa-clipboard" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div class="col-sm-2 pr-0">
                                    <div class="form-group has-float-label select-search-group" style="background:red">
                                        <v-select @input="shrinkageGroupOnChange" v-model="item.shrinkage_sheet" :options="shrinkage_sheets" label="name" :reduce="(sheet) => sheet.id" id="shrinkage_sheet" placeholder=""> </v-select>
                                        <label for="shrinkage_sheet">Sheet </label>
                                    </div>
                                </div>
                                <div class="col-md-3 pr-0" style="display: flex;justify-content: center;align-items: start;">
                                    <div class="form-group has-float-label ">
                                        <input type="number" v-model="number_of_wash" class="form-control text-center" id="number_of_wash"
                                            autocomplete="off" placeholder="Number OF Wash" readonly />
                                        <label for="number_of_wash">No OF Wash</label>
                                    </div>
                                    <button type="button" class="btn btn-primary mx-1" @click="no_of_wash_generate(1)"><i
                                            class="fa fa-arrow-up" aria-hidden="true"></i></button>
                                    <button type="button" class="btn btn-primary" @click="no_of_wash_generate(-1)"><i
                                            class="fa fa-arrow-down" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2" style="padding-right:0px;padding-left:5px;">
                            <div class="pull-right mb-1 pl-1">
                                <a @click="printAllSlip" class="btn btn-sm btn-secondary hidden-print" id="slip" data-toggle="tooltip" data-placement="bottom" title="Slip Print" data-original-title="Slip Print">
                                    <i class="fa fa-barcode" aria-hidden="true"></i>
                                </a>
                            </div>
                            <div class="pull-right mb-1 pl-1">
                                <a :href="'/store_inventory/inspection/fabric-inspection-excel?gate_in_id=' + item.gate_in_id + '&ref_clr_name=' + item.after_clr_group_name + '&reference_clr_id=' + item.after_clr_group_id + '&reference_clr_code=' + item.after_clr_group_code + '&type=4'+'&stl_id='+item.stl_id"
                                    target="_blank" class="btn btn-sm btn-warning hidden-print" id="excel"
                                    data-toggle="tooltip" data-placement="bottom" title="Cutting Edge Shrinkage Report"
                                    data-original-title="Cutting Edge Shrinkage Excel Download">
                                    <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                                </a>
                            </div>
                            <div class="pull-right mb-1 pl-1">
                                <a :href="'/store_inventory/inspection/fabric-inspection-excel?gate_in_id=' + item.gate_in_id + '&ref_clr_name=' + item.after_clr_group_name + '&reference_clr_id=' + item.after_clr_group_id + '&reference_clr_code=' + item.after_clr_group_code + '&type=1'+'&stl_id='+item.stl_id"
                                    target="_blank" class="btn btn-sm btn-success hidden-print" id="excel"
                                    data-toggle="tooltip" data-placement="bottom" title="Shrinkage Report"
                                    data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a>
                            </div>
                            <div class="pull-right mb-1 pl-1">
                                <a :href="'/store_inventory/inspection/fabric-inspection-excel?gate_in_id=' + item.gate_in_id + '&ref_clr_name=' + item.after_clr_group_name + '&reference_clr_id=' + item.after_clr_group_id + '&reference_clr_code=' + item.after_clr_group_code + '&type=2'+'&stl_id='+item.stl_id"
                                    target="_blank" class="btn btn-sm btn-info hidden-print" id="excel"
                                    data-toggle="tooltip" data-placement="bottom" title="MBM Shrinkage Report"
                                    data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a>
                            </div>
                            <div class="pull-right mb-1">
                                <a :href="'/store_inventory/inspection/fabric-inspection-excel?gate_in_id=' + item.gate_in_id + '&ref_clr_name=' + item.after_clr_group_name + '&reference_clr_id=' + item.after_clr_group_id + '&reference_clr_code=' + item.after_clr_group_code + '&type=3'+'&stl_id='+item.stl_id"
                                    target="_blank" class="btn btn-sm btn-danger hidden-print" id="excel"
                                    data-toggle="tooltip" data-placement="bottom" title="MBM Shrinkage Report"
                                    data-original-title="Excel Download">
                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <a class="prev_btn btn btn-danger btn-sm mr-3" data-toggle="tooltip" data-dismiss="modal"
                                @click="$emit('hideModal')"><i class="las la-times"></i> Close
                            </a>
                            <button type="button" class="btn btn-primary btn-sm" :disabled="loader" @click="save" tabindex="0">
                                <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>
                                Save
                            </button>
                        </div>
                    </div>


                </div>
                <div class="modal-body p-0">
                    <div v-if="loader">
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
                    <div v-else class="w-100 table-responsive" style="max-height: calc(100vh - 150px);">
                        <form>
                            <table class="table table-sm table-bordered table-hover roll_table" style="display: table;">
                                <thead class="sticky-top">
                                    <tr>
                                        <th scope="col" rowspan="2" class="text-center bg-primary first_column" style="width:20px;">
                                            Sl&nbsp;NO
                                        </th>
                                        
                                        <th scope="col" rowspan="2" class="text-center bg-primary second_column" style="width: 110px;">
                                            <input v-model="filter_roll_no" type="text" name="filter" id="filter_roll_no" class="form-control" autocomplete="off" placeholder="Roll No." :readonly="Object.keys(inspection_data).length == 0"
                                                style="background: aliceblue; " />
                                        </th>
                                        <th scope="col" colspan="2" class="text-center bg-primary third_column">
                                            Supplier
                                        </th>
                                        

                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Supplier Len&nbsp;(Mtr.)
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center" style="width: 110px; position: relative; background-color: #0cb1c4;">
                                            <!-- <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input bg-success" id="checkall" v-model="checkAll" @click="checkAllForBulkColorAssign">
                                                <label class="custom-control-label" for="checkall">Check all</label>
                                            </div> -->
                                            <div>
                                                <v-select id="after-clr-id_bulk" name="after-clr-id_bulk"  v-model="blukColor"
                                                :options="Object.values(color)" label="clr_name"
                                                :reduce="(clr) => clr.clr_id" placeholder="After Color" @input="changeBulkColor"></v-select>
                                            </div>
                                            <div class="custom-control custom-checkbox d-inline">
                                                <input type="checkbox" class="custom-control-input bg-success" id="checkall" v-model="checkAll" @click="checkAllForBulkColorAssign">
                                                <label class="custom-control-label" for="checkall">&nbsp;</label>
                                            </div>| &nbsp; After Color | <a @click="unSetCheck('color')" class="text-red">UNSET</a>
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center" style="width: 110px; position: relative; background-color: #0cb1c4;">
                                            <div>
                                                <v-select id="article-id_bulk" name="article-id_bulk" v-model="blukArticle" :options="Object.values(articles)" label="art_name" :style="{ width: '100%' }" 
                                                :reduce="(art) => art.id" placeholder="Article" @input="changeBulkArticle" style="width:110px"></v-select>
                                            </div>
                                            <div class="custom-control custom-checkbox d-inline">
                                                <input type="checkbox" class="custom-control-input bg-success" id="checkall-article" v-model="checkAllArticle" @click="checkAllForBulkArticleAssign">
                                                <label class="custom-control-label" for="checkall-article">&nbsp;</label>
                                            </div>| &nbsp; Article | <a @click="unSetCheck('article')" class="text-red">UNSET</a>
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary order_column">
                                            Style | Order
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            PO No
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            PI No
                                        </th>


                                        <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Style No
                                        </th> -->

                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Actual Width
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            <input v-model="filter_shrinkage_group" type="text" name="filter"
                                                id="filter_shrinkage_group" class="form-control" autocomplete="off"
                                                placeholder="Shrinkage" :readonly="Object.keys(inspection_data).length == 0"
                                                style="background: aliceblue;width: 100px; margin-left: auto; margin-right: auto;" />
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            <input v-model="filter_shade" type="text" name="filter" id="filter_shade" class="form-control" autocomplete="off" placeholder="Shade"
                                                :readonly="Object.keys(inspection_data).length == 0"
                                                style="background: aliceblue;width: 100px;margin-left: auto; margin-right: auto; " />
                                        </th>
                                        <th v-for="wash_index in number_of_wash" :key="wash_index" scope="col" colspan="12"
                                            class="text-center " style="width: 110px;"
                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'">
                                            Wash {{ wash_index }}
                                        </th>
                                        
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Avg.&nbsp;Len
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Avg.&nbsp;Width
                                        </th>

                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Remarks
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">Barcode</th>

                                    </tr>
                                    <tr>
                                        <th scope="col" class="text-center bg-primary sup_roll_column" style="width: 110px;">
                                            <input v-model="filter_sup_roll_no" type="text" name="filter"
                                                id="filter_sup_roll_no" class="form-control" autocomplete="off"
                                                placeholder="Sup Roll" :readonly="Object.keys(inspection_data).length == 0"
                                                style="background: aliceblue; width: 80px;" />
                                        </th>
                                        <th scope="col" class="text-center bg-primary sup_len" style="width: 110px;">
                                            <input v-model="filter_inv_yds" type="text" name="filter" id="filter_inv_yds" class="form-control" autocomplete="off" placeholder="Len (Yds.)" :readonly="Object.keys(inspection_data).length == 0"
                                                style="background: aliceblue;width: 100px; " />
                                        </th>

                                        
                                        <template v-for="(wash_index,m) in number_of_wash">
                                            <th scope="col" class="text-center" :key="m+'_1'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="position: static;">
                                                <input type="number" :id="'common-before-wash-length'"
                                                    @input="common_before_wash_length_calc(wash_index - 1)"
                                                    :name="'common-before-wash-length'"
                                                    class="form-control text-center bg-white"
                                                    placeholder="Before Wash Length"
                                                    v-model="common_before_wash_length[wash_index - 1]"
                                                    style="width: 150px;">
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_2'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;position: static;">
                                                Length 1
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_3'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;position: static;">
                                                Length 2
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_4'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;position: static;">
                                                Length 3
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_5'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'">
                                                <input type="number" :id="'common-before-wash-width'"
                                                    @input="common_before_wash_width_calc(wash_index - 1)"
                                                    :name="'common-before-wash-width'"
                                                    class="form-control text-center bg-white"
                                                    placeholder="Before Wash Width"
                                                    v-model="common_before_wash_width[wash_index - 1]"
                                                    style="width: 150px;">
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_6'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Width 1
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_7'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Width 2
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_8'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Width 3
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_9'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Avg&nbsp;Len
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_10'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Avg&nbsp;Width
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_11'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Shrinkage&nbsp;Len
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_12'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Shrinkage&nbsp;Width
                                            </th>
                                        </template>
                                    </tr>

                                </thead>
                                <tbody>

                                    <tr v-for="(row, index) in filteredInspectionData" :key="index">
                                        <td class="text-center">
                                            {{ index + 1 }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.roll_no ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.sup_roll_no ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.inv_yds }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.inv_mtr }}
                                        </td>
                                        <td class="text-center" :class="row.after_clr_id ? '' : 'table-danger'" >
                                            <div class="" style="display: inline-flex; justify-content: space-between;">
                                                <input type="checkbox" :id="`check_${index}`" :name="`check_${index}`" style="margin-right: 12px; width: 20px;" v-model="checkedRolesForBulkAssignColor" :value="row.id" />
                                                <v-select :id="`after-clr-id_${index}`" :name="`after-clr-id_${index}`"
                                                    :style="{ width: '150px' }" v-model="row.after_clr_id"
                                                    :options="Object.values(color)" label="clr_name"
                                                    :reduce="(clr) => clr.clr_id" placeholder="After Color"></v-select>
                                            </div>
                                        </td>
                                        <td class="text-center" :class="row.art_id ? '' : 'table-danger'" >
                                            <div style="display: inline-flex; justify-content: space-between;">
                                                <input type="checkbox" :id="`check1_${index}`" :name="`check1_${index}`" style="margin-right: 12px; width: 20px;" v-model="checkedRolesForBulkAssignArticle" :value="row.id" />
                                            <v-select :id="`art-id_${index}`" :name="`art-id_${index}`"
                                                :style="{ width: '150px' }" v-model="row.art_id"
                                                :options="Object.values(articles)" label="art_name"
                                                :reduce="(art) => art.id" placeholder="Article"></v-select>
                                            </div>
                                            
                                        </td>
                                        <td class="text-center">
                                            <v-select :id="`order-id_${index}`" :name="`order-id_${index}`"
                                                :style="{ width: '300px' }" v-model="row.order_id"
                                                :options="Object.values(order_list)" @input="setStyle(row)"
                                                label="style_order" :reduce="(order) => order.order_id"
                                                placeholder="Order No"></v-select>
                                        </td>

                                        <td class="text-center">
                                            <v-select :id="`po-id_${index}`" :name="`po-id_${index}`"
                                                :style="{ width: '300px' }" v-model="row.po_id"
                                                :options="Object.values(po_list)" label="po_no" :reduce="(po) => po.po_id"
                                                placeholder="PO No"></v-select>
                                        </td>
                                        <td class="text-center">
                                            <v-select :id="`pi-id_${index}`" :name="`pi-id_${index}`"
                                                :style="{ width: '400px' }" v-model="row.gi_child_id"
                                                :options="Object.values(pi_list)" label="pi_no" :reduce="(pi) => pi.id"
                                                placeholder="PI No"></v-select>
                                        </td>
                                        <!-- <td class="text-center">
                                            {{ row.stl_no }}
                                        </td> -->

                                        <td :class="row.act_width ? '' : 'table-danger'">
                                            <input type="text" :id="`actual-width_${index}`" :name="`actual-width_${index}`"
                                                @keydown.up="focusPrevious($event, row, 1)"
                                                @keydown.enter="focusNext($event, row, 1)"
                                                @keydown.down="focusNext($event, row, 1)"
                                                @keydown.right="focusRight($event, row, 1)"
                                                @keydown.left="focusLeft($event, row, 1)"
                                                class="form-control text-center bg-white" v-model="row.act_width"
                                                @input="row.act_width = $event.target.value"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.shrinkage_group ? '' : 'table-danger'">
                                            <input type="text" :id="`shrinkage-group_${index}`"
                                                :name="`shrinkage-group_${index}`"
                                                @keydown.up="focusPrevious($event, row, 2)"
                                                @keydown.enter="focusNext($event, row, 2)"
                                                @keydown.down="focusNext($event, row, 2)"
                                                @keydown.right="focusRight($event, row, 2)"
                                                @keydown.left="focusLeft($event, row, 2)"
                                                class="form-control text-center bg-white"

                                                v-model="row.shrinkage_group"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.shade ? '' : 'table-danger'">
                                            <input type="text" :id="`shade_${index}`" :name="`shade_${index}`"
                                                @keydown.up="focusPrevious($event, row, 3)"
                                                @keydown.enter="focusNext($event, row, 3)"
                                                @keydown.down="focusNext($event, row, 3)"
                                                @keydown.right="focusRight($event, row, 3, '-0')"
                                                @keydown.left="focusLeft($event, row, 3)"
                                                class="form-control text-center bg-white"
                                                @input="row.shade = $event.target.value"
                                                v-model="row.shade"
                                                style="width: 110px;">
                                        </td>
                                        <template v-for="(wash, w_i) in row.wash_data">

                                            <td :class="wash.before_wash_length ? '' : 'table-danger'" :key="index+'_'+w_i+'_1'">
                                                <input type="text" :id="`before-wash-length-${w_i}_${index}`"
                                                    @input="wash.before_wash_length = $event.target.value;calculate_avg_length(row, w_i);"
                                                    :name="`before-wash-length-${w_i}_${index}`"
                                                    @keydown.up="focusPrevious($event, row, 4)"
                                                    @keydown.enter="focusNext($event, row, 4)"
                                                    @keydown.down="focusNext($event, row, 4)"
                                                    @keydown.right="focusRight($event, row, 4, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 4)"
                                                    class="form-control text-center bg-white"

                                                    v-model="wash.before_wash_length" style="width: 150px;">

                                            </td>
                                            <td :class="wash.length_1 ? '' : 'table-danger'" :key="index+'_'+w_i+'_2'">
                                                <input type="text" :id="`length-1-${w_i}_${index}`"
                                                    :name="`length-1-${w_i}_${index}`" @input="wash.length_1 = $event.target.value;length_1_input(row, w_i);"
                                                    @keydown.up="focusPrevious($event, row, 5)"
                                                    @keydown.enter="focusNext($event, row, 5)"
                                                    @keydown.down="focusNext($event, row, 5)"
                                                    @keydown.right="focusRight($event, row, 5, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 5, '-' + w_i)"
                                                    class="form-control text-center bg-white" v-model="wash.length_1"
                                                    style="width: 110px;">
                                            </td>
                                            <td :class="wash.length_2 ? '' : 'table-danger'" :key="index+'_'+w_i+'_3'">
                                                <input type="text" :id="`length-2-${w_i}_${index}`"
                                                    :name="`length-2-${w_i}_${index}`"
                                                    @input="wash.length_2 = $event.target.value;calculate_avg_length(row, w_i);"
                                                    @keydown.up="focusPrevious($event, row, 6)"
                                                    @keydown.enter="focusNext($event, row, 6)"
                                                    @keydown.down="focusNext($event, row, 6)"
                                                    @keydown.right="focusRight($event, row, 6, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 6, '-' + w_i)"
                                                    class="form-control text-center bg-white" v-model="wash.length_2"
                                                    style="width: 110px;">
                                            </td>
                                            <td :class="wash.length_3 ? '' : 'table-danger'" :key="index+'_'+w_i+'_4'">
                                                <input type="text" :id="`length-3-${w_i}_${index}`"
                                                    :name="`length-3-${w_i}_${index}`"
                                                    @keydown.up="focusPrevious($event, row, 7)"
                                                    @keydown.enter="focusNext($event, row, 7)"
                                                    @keydown.down="focusNext($event, row, 7)"
                                                    @keydown.right="focusRight($event, row, 7, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 7, '-' + w_i)"
                                                    @input="wash.length_3 = $event.target.value;calculate_avg_length(row, w_i);"
                                                    class="form-control text-center bg-white" v-model="wash.length_3"
                                                    style="width: 110px;">
                                            </td>
                                            <td :class="wash.before_wash_width ? '' : 'table-danger'" :key="index+'_'+w_i+'_5'">
                                                <input type="text" :id="`before-wash-width-${w_i}_${index}`"
                                                    @input="wash.before_wash_width = $event.target.value;calculate_avg_width(row, w_i);"
                                                    :name="`before-wash-width-${w_i}_${index}`"
                                                    @keydown.up="focusPrevious($event, row, 8)"
                                                    @keydown.enter="focusNext($event, row, 8)"
                                                    @keydown.down="focusNext($event, row, 8)"
                                                    @keydown.right="focusRight($event, row, 8, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 8, '-' + w_i)"
                                                    class="form-control text-center bg-white"
                                                    v-model="wash.before_wash_width" style="width: 150px;">
                                            </td>
                                            <td :class="wash.width_1 ? '' : 'table-danger'" :key="index+'_'+w_i+'_6'">
                                                <input type="text" :id="`width-1-${w_i}_${index}`"
                                                    :name="`width-1-${w_i}_${index}`" @input="wash.width_1 = $event.target.value;width_1_input(row, w_i);"
                                                    @keydown.up="focusPrevious($event, row, 9)"
                                                    @keydown.enter="focusNext($event, row, 9)"
                                                    @keydown.down="focusNext($event, row, 9)"
                                                    @keydown.right="focusRight($event, row, 9, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 9, '-' + w_i)"
                                                    class="form-control text-center bg-white" v-model="wash.width_1"
                                                    style="width: 110px;">
                                            </td>
                                            <td :class="wash.width_2 ? '' : 'table-danger'" :key="index+'_'+w_i+'_7'">
                                                <input type="text" :id="`width-2-${w_i}_${index}`"
                                                    :name="`width-2-${w_i}_${index}`"
                                                    @keydown.up="focusPrevious($event, row, 10)"
                                                    @keydown.enter="focusNext($event, row, 10)"
                                                    @keydown.down="focusNext($event, row, 10)"
                                                    @keydown.right="focusRight($event, row, 10, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 10, '-' + w_i)"
                                                    @input="wash.width_2 = $event.target.value;calculate_avg_width(row, w_i);"
                                                    class="form-control text-center bg-white"
                                                     v-model="wash.width_2"
                                                    style="width: 110px;">
                                            </td>
                                            <td :class="wash.width_3 ? '' : 'table-danger'" :key="index+'_'+w_i+'_8'">
                                                <input type="text" :id="`width-3-${w_i}_${index}`"
                                                    :name="`width-3-${w_i}_${index}`"
                                                    @keydown.up="focusPrevious($event, row, 11)"
                                                    @keydown.enter="focusNext($event, row, 11)"
                                                    @keydown.down="focusNext($event, row, 11)"
                                                    @keydown.right="focusRight($event, row, 11, '-' + w_i)"
                                                    @keydown.left="focusLeft($event, row, 11, '-' + w_i)"
                                                    @input="wash.width_3 = $event.target.value;calculate_avg_width(row, w_i);"
                                                    class="form-control text-center bg-white"
                                                     v-model="wash.width_3"
                                                    style="width: 110px;">
                                            </td>
                                            <td class="text-center" :class="wash.avg_length ? '' : 'table-danger'" :key="index+'_'+w_i+'_9'">
                                                {{ wash.avg_length }}
                                            </td>
                                            <td class="text-center" :class="wash.avg_width ? '' : 'table-danger'" :key="index+'_'+w_i+'_10'">
                                                {{ wash.avg_width }}
                                            </td>
                                            <td class="text-center" :class="wash.shrinkage_length ? '' : 'table-danger'" :key="index+'_'+w_i+'_11'">
                                                {{ wash.shrinkage_length }}
                                            </td>
                                            <td class="text-center" :class="wash.shrinkage_width ? '' : 'table-danger'" :key="index+'_'+w_i+'_12'">
                                                {{ wash.shrinkage_width }}
                                            </td>
                                        </template>
                                        
                                        <td class="text-center" :class="row.avg_shrinkage_length ? '' : 'table-danger'">
                                            {{ row.avg_shrinkage_length }}
                                        </td>
                                        <td class="text-center" :class="row.avg_shrinkage_width ? '' : 'table-danger'">
                                            {{ row.avg_shrinkage_width }}
                                        </td>

                                        <td :class="row.remarks ? '' : 'table-danger'">
                                            <input type="text" :id="`remarks_${index}`" :name="`remarks_${index}`"
                                                @keydown.up="focusPrevious($event, row, 12)"
                                                @keydown.enter="focusNext($event, row, 12)"
                                                @keydown.down="focusNext($event, row, 12)"
                                                @keydown.right="focusRight($event, row, 12)"
                                                @keydown.left="focusLeft($event, row, 12)"
                                                class="form-control text-center bg-white"
                                                @input="row.remarks = $event.target.value;"
                                                 v-model="row.remarks"
                                                style="width: 110px;">
                                        </td>
                                        <td @click="printSlip(row.roll_no, row, row.ref_clr_name ? row.ref_clr_name : '' + row.clr_name ? row.clr_name : '');" class="text-center">
                                            <barcode :value="row.roll_no" tag="svg"
                                                :options="{ height: 15, width: 0.8, displayValue: false, }">
                                            </barcode>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <span>Total Page {{ total_page }}</span>
                    <span>Showing Page {{ parseInt(current_page) + 1 }}</span>
                    <button class="btn btn-sm" :class="current_page === 0 ? 'btn-secondary' : 'btn-info'"  @click="current_page--" :disabled="current_page === 0">Prev</button>
                    <button class="btn btn-sm" :class="current_page === (parseInt(total_page) - 1) ? 'btn-secondary' : 'btn-info'" @click="current_page++" :disabled="current_page === (parseInt(total_page) - 1)">Next</button>
                </div>
            </div>
        </div>
        <v-app>
            <v-dialog v-model="additional_info_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center" style="font-size: 12px;">
                            {{ invoice_no }} - {{ clr_name }} -
                            <span style="font-size: 12px;" v-if="(typeof pi_list[0]) !== 'undefined'">
                                {{ pi_list[0].art_name }}
                            </span>
                        </h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="btn bg-danger btn-sm" @click="additional_info_dialog = false">
                            <i class="las la-times"></i>
                        </button>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row pt-2">
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="additional_info_input.garments_qty" class="form-control" id="garments_qty"
                                            autocomplete="off" />
                                        <label for="garments_qty">Garments Qty</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="additional_info_input.group_qty" class="form-control" id="group_qty"
                                            autocomplete="off" />
                                        <label for="group_qty">Group Qty</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="additional_info_input.ex_factory_dt" class="form-control" id="ex_factory_dt"
                                            autocomplete="off" />
                                        <label for="ex_factory_dt">EX Factory DT</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="additional_info_input.season" class="form-control" id="season"
                                            autocomplete="off" />
                                        <label for="season">Season</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="additional_info_input.pc9_or_style" class="form-control" id="pc9_or_style"
                                            autocomplete="off" />
                                        <label for="pc9_or_style">PC9/Style</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="additional_info_input.wash_detail" class="form-control" id="wash_detail"
                                            autocomplete="off" />
                                        <label for="wash_detail">Wash Detail</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="additional_info_input.fabric_content" class="form-control" id="fabric_content"
                                            autocomplete="off" />
                                        <label for="fabric_content">Fabric Content</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="additional_info_input.fabric_stretchability" class="form-control" id="fabric_stretchability"
                                            autocomplete="off" />
                                        <label for="fabric_stretchability">Fabric Stretchability</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="additional_info_input.fabric_weight" class="form-control" id="fabric_weight"
                                            autocomplete="off" />
                                        <label for="fabric_weight">Fabric Weight</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 py-0">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="additional_info_input.measurement_complete_dt" class="form-control" id="measurement_complete_dt"
                                            autocomplete="off" />
                                        <label for="measurement_complete_dt">Measurement Complete DT</label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn class="btn btn-danger text-light btn-sm" @click="additional_info_dialog = false">
                            <i class="las la-times"></i> Close
                        </v-btn>
                        <v-btn class="btn btn-primary text-light btn-sm" @click="additional_info_update_or_create()">
                            <i v-if="additionalInfoBtnLoader === true" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="fa fa-save"></i>
                            Save
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-app>
        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display: none;"></slip_print>
        <all-roll-slip-print :item="{rolls:filteredInspectionData}" :gate_in_data="gate_in_data" :gi_type="''" v-if="allPrint" class="slippart" style="display: none;" />
    </div>
</template>

<script>
import slip_print from "./../InitialInventory/SlipPrint.vue";
export default {
    name: "fabric_inspection",
    components: {
        slip_print,
    },
    data() {
        return {
            printDialog: false,
            allPrint: false,
            additionalInfoBtnLoader: false,
            additional_info_dialog: false,
            additional_info_input: {
                garments_qty: null,
                group_qty: null,
                ex_factory_dt: null,
                season: null,
                pc9_or_style: null,
                wash_detail: null,
                fabric_content: null,
                fabric_stretchability: null,
                fabric_weight: null,
                measurement_complete_dt: null,
            },
            number_of_wash: 1,
            // shrinkage_sheet: 0,
            shrinkage_sheets:[
                // {'id':'0','name':'100%Cotton'},
                // {'id':'1','name':'Spandex'},
                {'id':'0','name':'All Cotton & Spandex'},
                {'id':'1','name':'Bi-stretch'},
            ],
            loader: true,
            btnLoader: false,
            inspection_data: null,
            invoice_no: null,
            clr_name: null,
            color: [],
            articles: [],
            order_list: [],
            po_list: [],
            pi_list: [],
            tableData: [
                {
                    column: 0,
                    input_name_prefix: null,
                },
                {
                    column: 1,
                    input_name_prefix: 'actual-width',
                },
                {
                    column: 2,
                    input_name_prefix: 'shrinkage-group',
                },
                {
                    column: 3,
                    input_name_prefix: 'shade',
                },
                {
                    column: 4,
                    input_name_prefix: 'before-wash-length',
                },
                {
                    column: 5,
                    input_name_prefix: 'length-1',
                },
                {
                    column: 6,
                    input_name_prefix: 'length-2',
                },
                {
                    column: 7,
                    input_name_prefix: 'length-3',
                },
                {
                    column: 8,
                    input_name_prefix: 'before-wash-width',
                },
                {
                    column: 9,
                    input_name_prefix: 'width-1',
                },
                {
                    column: 10,
                    input_name_prefix: 'width-2',
                },
                {
                    column: 11,
                    input_name_prefix: 'width-3',
                },

                {
                    column: 12,
                    input_name_prefix: 'remarks',
                },
            ],
            common_before_wash_length: [],
            common_before_wash_width: [],
            shrinkage_group: [],
            shrinkage_group_data: [],
            filter_roll_no: null,
            filter_sup_roll_no: null,
            filter_inv_yds: null,
            filter_shrinkage_group: null,
            filter_shade: null,
            total_page:0,
            current_page:0,
            slip_data: {},
            gate_in_data: {},
            checkAll: false,
            checkAllArticle: false,
            checkedRolesForBulkAssignColor: [],
            checkedRolesForBulkAssignArticle: [],
            blukColor: null,
            blukArticle: null,
            currentArticleName: null,
        };
    },
    props: ["item"],

    mounted() {
    },
    created() {
        this.invoice_no = this.item.inv_no;
        this.clr_name = this.item.ref_clr_name;
        this.item.shrinkage_sheet = this.item.shrinkage_sheet == ''?'0':this.item.shrinkage_sheet;
        this.getFabricRollData();
    },
    computed: {
        filteredInspectionData: function () {
            let filteredInspection = this.inspection_data;

            if (this.filter_roll_no && this.filter_roll_no.trim().lenght != 0) {
                filteredInspection = filteredInspection.filter((value) => {
                    return value.roll_no
                        ?.toLowerCase()
                        .includes(
                            this.filter_roll_no.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_sup_roll_no && this.filter_sup_roll_no.trim().lenght != 0) {
                filteredInspection = filteredInspection.filter((value) => {
                    return value.sup_roll_no
                        ?.toLowerCase()
                        .includes(
                            this.filter_sup_roll_no.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_inv_yds && this.filter_inv_yds.trim().lenght != 0) {
                filteredInspection = filteredInspection.filter((value) => {
                    return value.inv_yds
                        ?.toLowerCase()
                        .includes(
                            this.filter_inv_yds.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_shrinkage_group && this.filter_shrinkage_group.trim().lenght != 0) {
                filteredInspection = filteredInspection.filter((value) => {
                    return value.shrinkage_group
                        ?.toLowerCase()
                        .includes(
                            this.filter_shrinkage_group.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_shade && this.filter_shade.trim().lenght != 0) {
                filteredInspection = filteredInspection.filter((value) => {
                    return value.shade
                        ?.toLowerCase()
                        .includes(
                            this.filter_shade.trim().toLowerCase().trim()
                        );
                });
            }
            const inspection_data = _.chunk(filteredInspection,30);
            this.total_page = inspection_data.length;
            this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
            return inspection_data[this.current_page];
        },
    },
    methods: {
        changeBulkColor() {
            let inspectionData = Object.values(this.inspection_data);
            this.checkedRolesForBulkAssignColor.forEach(rollId => {
                let index = inspectionData.findIndex(data => {
                    return data.id == rollId
                })

                if (index != -1) {
                    inspectionData[index].after_clr_id = this.blukColor
                }
            })
            this.inspection_data = inspectionData;
        },
        checkAllForBulkColorAssign() {
            this.isCheckAll = !this.isCheckAll;
            this.checkedRolesForBulkAssignColor = [];
            if(this.isCheckAll)
            {
                Object.values(this.inspection_data).forEach((roll) => {
                    if(!(this.checkedRolesForBulkAssignColor).includes(roll.id)) {
                        this.checkedRolesForBulkAssignColor.push(roll.id);
                    }
                });
            }
        },
        changeBulkArticle() {
            let inspectionData = Object.values(this.inspection_data);
            this.checkedRolesForBulkAssignArticle.forEach(rollId => {
                let index = inspectionData.findIndex(data => {
                    return data.id == rollId
                })

                if (index != -1) {
                    inspectionData[index].art_id = this.blukArticle
                }
            })
            this.inspection_data = inspectionData;
        },
        checkAllForBulkArticleAssign() {
            this.isCheckAllArticle = !this.isCheckAllArticle;
            this.checkedRolesForBulkAssignArticle = [];
            if(this.isCheckAllArticle)
            {
                Object.values(this.inspection_data).forEach((roll) => {
                    if(!(this.checkedRolesForBulkAssignArticle).includes(roll.id)) {
                        this.checkedRolesForBulkAssignArticle.push(roll.id);
                    }
                });
            }
        },
        additional_info_modal() {
            this.additionalInfoBtnLoader = false;

            this.additional_info_input.garments_qty = null;
            this.additional_info_input.group_qty = null;
            this.additional_info_input.ex_factory_dt = null;
            this.additional_info_input.season = null;
            this.additional_info_input.pc9_or_style = null;
            this.additional_info_input.wash_detail = null;
            this.additional_info_input.fabric_content = null;
            this.additional_info_input.fabric_stretchability = null;
            this.additional_info_input.fabric_weight = null;
            this.additional_info_input.measurement_complete_dt = null;
            axios
                .get(
                    "/store_inventory/inspection/fabric-inspection-additional-info-get",
                    {
                        params: {
                            gate_in_id: this.item.gate_in_id,
                            ref_clr_name: this.item.ref_clr_name,
                            reference_clr_id: this.item.reference_clr_id,
                            reference_clr_code: this.item.reference_clr_code,
                            stl_id: this.item.stl_id,
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success" && response.data.value) {
                        this.additional_info_input.garments_qty = response.data.value.garments_qty;
                        this.additional_info_input.group_qty = response.data.value.group_qty;
                        this.additional_info_input.ex_factory_dt = response.data.value.ex_factory_dt;
                        this.additional_info_input.season = response.data.value.season;
                        this.additional_info_input.pc9_or_style = response.data.value.pc9_or_style;
                        this.additional_info_input.wash_detail = response.data.value.wash_detail;
                        this.additional_info_input.fabric_content = response.data.value.fabric_content;
                        this.additional_info_input.fabric_stretchability = response.data.value.fabric_stretchability;
                        this.additional_info_input.fabric_weight = response.data.value.fabric_weight;
                        this.additional_info_input.measurement_complete_dt = response.data.value.measurement_complete_dt;
                    }
                    this.additional_info_dialog = true;
                });
        },
        additional_info_update_or_create() {
            this.additionalInfoBtnLoader = true;
            axios
                .post(
                    "/store_inventory/inspection/fabric-inspection-additional-info-update",
                    {
                        gate_in_id: this.item.gate_in_id,
                        ref_clr_name: this.item.after_clr_group_name,
                        reference_clr_id: this.item.after_clr_group_id,
                        reference_clr_code: this.item.after_clr_group_code,
                        stl_id: this.item.stl_id,
                        additional_info_input: this.additional_info_input,
                    },
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);
                        this.additionalInfoBtnLoader = false;
                        this.additional_info_dialog = false;
                    }
                });
        },
        no_of_wash_generate(number) {
            this.number_of_wash = this.number_of_wash + number;
            if (this.number_of_wash == '0') {
                this.number_of_wash = 1;
            }
            let pre_wash_count = Object.values(this.inspection_data[0].wash_data).length;

            if (this.number_of_wash < pre_wash_count) {
                let def_bet_pre_to_new = pre_wash_count - this.number_of_wash;
                Object.values(this.inspection_data).forEach(ins_data => {
                    // Object.values(ins_data).forEach(ins => {
                        for (let i = 0; i < def_bet_pre_to_new; i++) {
                            ins_data.wash_data.pop()
                        }
                    // });
                });
            }

            if (this.number_of_wash > pre_wash_count) {
                let def_bet_pre_to_new = this.number_of_wash - pre_wash_count;
                Object.values(this.inspection_data).forEach(ins_data => {
                    // Object.values(ins_data).forEach(ins => {
                        for (let i = 0; i < def_bet_pre_to_new; i++) {
                            ins_data.wash_data.push({
                                id: null,
                                before_wash_length: '50',
                                length_1: null,
                                length_2: null,
                                length_3: null,
                                before_wash_width: '50',
                                width_1: null,
                                width_2: null,
                                width_3: null,
                                avg_length: null,
                                avg_width: null,
                                shrinkage_length: null,
                                shrinkage_width: null,
                            });
                        }
                    // });
                });
            }
        },
        common_before_wash_length_calc(index) {
            Object.values(this.inspection_data).forEach(item => {
                item.wash_data[index].before_wash_length = this.common_before_wash_length[index];
                this.calculate_avg_length(item, index);
            });
        },
        common_before_wash_width_calc(index) {
            Object.values(this.inspection_data).forEach(item => {
                item.wash_data[index].before_wash_width = this.common_before_wash_width[index];
                this.calculate_avg_width(item, index);
            });
        },
        setStyle(row) {
            let order_data = this.order_list.filter(order => parseInt(order.order_id) === parseInt(row.order_id))[0];
            row.stl_id = order_data.stl_id;
        },
        getFabricRollData() {
            this.color = [],
            this.articles = [],
            this.order_list = [],
            this.po_list = [],
            this.pi_list = [],
            axios
                .get(
                    "/store_inventory/inspection/fabric-inspection-entry",
                    {
                        params: {
                            // challan_no: this.item.challan_no,
                            gate_in_id: this.item.gate_in_id,
                            ref_clr_name: this.item.after_clr_group_name,
                            reference_clr_id: this.item.after_clr_group_id,
                            reference_clr_code: this.item.after_clr_group_code,
                            stl_id: this.item.stl_id,
                            art_id: this.item.art_id
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.total_page = _.chunk(response.data.inspection_data,30).length;
                        this.current_page = 0;
                        this.inspection_data = response.data.inspection_data;
                        this.color = response.data.color;
                        this.articles = response.data.articles;
                        this.order_list = response.data.order_list;
                        this.po_list = response.data.po_list;
                        this.pi_list = response.data.gate_id_details;
                        this.gate_in_data = response.data.gate_in_data;
                        this.shrinkage_group_data = response.data.shrinkage_group;
                        this.filterShrinkageGroup('load');
                        this.loader = false;

                        let gateIdDetails = response.data.gate_id_details;
                        let index = gateIdDetails.findIndex(x => x.art_id == this.item.art_id)
                        if (index != -1) {
                            this.currentArticleName = gateIdDetails[index].art_name;
                        }
                        if (Object.values(this.inspection_data).length > 0) {
                            this.number_of_wash = Object.values(this.inspection_data[0].wash_data).length;
                        }
                    }
                });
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
                    $.notify('No more row are exist !', 'error');
                }
            }
        },
        focusRight(event, roll, column, dynamic_column = '') {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.name

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column + 1) {
                        new_input = val.input_name_prefix + dynamic_column;
                    }
                });
                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        focusLeft(event, roll, column, dynamic_column = '') {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.name

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column - 1) {
                        new_input = val.input_name_prefix + dynamic_column;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;

                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        length_1_input(row, index) {
            row.wash_data[index].length_2 = row.wash_data[index].length_3 = row.wash_data[index].length_1;
            this.calculate_avg_length(row, index);
        },
        calculate_avg_length(row, index) {
            let avg = 0;
            avg = parseFloat(row.wash_data[index].length_1 ? row.wash_data[index].length_1 : 0) + parseFloat(row.wash_data[index].length_2 ? row.wash_data[index].length_2 : 0) + parseFloat(row.wash_data[index].length_3 ? row.wash_data[index].length_3 : 0);
            avg = parseFloat(avg / 3).toFixed(2);
            row.wash_data[index].avg_length = avg;

            let shrinkageGroup = 0;
            shrinkageGroup = (((parseFloat(avg) - parseFloat(row.wash_data[index].before_wash_length ? row.wash_data[index].before_wash_length : 0)) / parseFloat(row.wash_data[index].before_wash_length ? row.wash_data[index].before_wash_length : 0)) * 100);
            row.wash_data[index].shrinkage_length = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            let avg_shrinkage_length = 0;
            Object.values(row.wash_data).forEach(val => {
                avg_shrinkage_length += parseFloat(val.shrinkage_length || 0);
            });
            row.avg_shrinkage_length = parseFloat(avg_shrinkage_length / this.number_of_wash).toFixed(2) + ' %';
            this.calculate_shrinkage_group(row);
        },
        width_1_input(row, index) {
            row.wash_data[index].width_2 = row.wash_data[index].width_3 = row.wash_data[index].width_1;
            this.calculate_avg_width(row, index);
        },
        calculate_avg_width(row, index) {
            let avg = 0;
            avg = parseFloat(row.wash_data[index].width_1 ? row.wash_data[index].width_1 : 0) + parseFloat(row.wash_data[index].width_2 ? row.wash_data[index].width_2 : 0) + parseFloat(row.wash_data[index].width_3 ? row.wash_data[index].width_3 : 0);
            avg = parseFloat(avg / 3).toFixed(2);
            row.wash_data[index].avg_width = avg;

            let shrinkageGroup = 0;
            shrinkageGroup = (((parseFloat(avg) - parseFloat(row.wash_data[index].before_wash_width ? row.wash_data[index].before_wash_width : 0)) / parseFloat(row.wash_data[index].before_wash_width ? row.wash_data[index].before_wash_width : 0)) * 100);
            row.wash_data[index].shrinkage_width = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            let avg_shrinkage_width = 0;
            Object.values(row.wash_data).forEach(val => {
                avg_shrinkage_width += parseFloat(val.shrinkage_width || 0);
            });
            row.avg_shrinkage_width = parseFloat(avg_shrinkage_width / this.number_of_wash).toFixed(2) + ' %';
            this.calculate_shrinkage_group(row);
        },
        calculate_shrinkage_group(row) {

            if (row.avg_shrinkage_length != null && row.avg_shrinkage_width != null) {
                let avg_shrinkage_length = parseFloat(row.avg_shrinkage_length);
                let avg_shrinkage_width = parseFloat(row.avg_shrinkage_width);

                let shrinkage_group;
                if (this.number_of_wash == 1) {
                    shrinkage_group = Object.values(this.shrinkage_group).filter(stage => stage.stage == "one");
                } else {
                    shrinkage_group = Object.values(this.shrinkage_group).filter(stage => stage.stage == "many");
                }
                // console.log(shrinkage_group);
                /*if(this.item.b_id == '68' && this.item.shrinkage_sheet == '1'){
                    shrinkage_group = Object.values(shrinkage_group).filter(stage => stage.buyer_id == "68");
                }else{
                    shrinkage_group = Object.values(shrinkage_group).filter(stage => stage.buyer_id == "0");
                }*/
                // console.log(shrinkage_group);
                // console.log(avg_shrinkage_length,avg_shrinkage_width,shrinkage_group);
                Object.values(shrinkage_group).forEach(val => {
                    if (((val.min_length_percentage <= avg_shrinkage_length && val.max_length_percentage >= avg_shrinkage_length) || (val.max_length_percentage <= avg_shrinkage_length && val.min_length_percentage >= avg_shrinkage_length)) && ((val.min_width_percentage <= avg_shrinkage_width && val.max_width_percentage >= avg_shrinkage_width) || (val.max_width_percentage <= avg_shrinkage_width && val.min_width_percentage >= avg_shrinkage_width))) {
                        row.shrinkage_group = val.group;
                        // console.log(val.group);
                    }
                });
            }
        },
        save(event) {
            $(".app-loader").show();
            event.preventDefault();
            let self = this;
            let counter = 0;
            Object.values(self.inspection_data).forEach((item) => {
                if (!item.order_id) {
                    counter++;
                }
            });
            if (counter === 0) {
                
                self.btnLoader = true;
                axios.post("/store_inventory/inspection/fabric-inspection-bulk-store", { inspection_data: this.inspection_data, shrinkage_sheet: this.item.shrinkage_sheet, gate_id:this.item.gate_id })
                    .then(function (response) {
                        $(".app-loader").hide();
                        $.notify(response.data.message, response.data.type);
                        self.btnLoader = false;
                        // self.$emit('hideModal');
                        // if (response.data.type === "success") {
                        //     setTimeout(function () {
                        //         window.location.href =
                        //             window.location.origin +
                        //             "/store_inventory/inspection/fabric-inspection";
                        //     }, 500);
                        // }


                    });
            } else {
                $(".app-loader").hide();
                $.notify('Please select order', 'error');
            }

        },
        filterShrinkageGroup(type){
            if(this.item.b_id == '68' && this.item.shrinkage_sheet == '1'){
                this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "68");
            }else{
                this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "0");
            }
            if(type == 'change'){
                $('.app-loader').show();
                Object.values(this.inspection_data).forEach(row => {
                    if (row.avg_shrinkage_length != null && row.avg_shrinkage_width != null) {
                        this.calculate_shrinkage_group(row);
                    }
                });
                $('.app-loader').hide();
            }
        },
        shrinkageGroupOnChange(){
            // $('.app-loader').show();
            this.filterShrinkageGroup('change');
            // $('.app-loader').hide();
        },
        printSlip(roll_no, roll, color) {
            this.printDialog = false;
            roll.barcode_status = '1';
            // roll.article = article;
            // roll.composition = this.pi_list[0].composition;
            // this.updateBarcodeStatus(roll);
            setTimeout(() => {
                this.slip_data.roll = roll;
                this.slip_data.roll_no = roll_no;
                this.slip_data.inv_yds = roll.inv_yds;
                this.slip_data.inv_mtr = roll.inv_mtr;
                this.slip_data.sup_roll_no = roll.sup_roll_no;
                this.slip_data.article = roll.article;
                this.slip_data.color = color;
                this.slip_data.gate_in_data = this.gate_in_data;
                // console.log(this.slip_data, roll);
                this.printDialog = true;
            }, 10);
        },
        unSetCheck(type){
            if(type == 'color'){
                // this.checkAll = false;
                this.blukColor = null;
                this.checkedRolesForBulkAssignColor = [];
            }else{
                // this.checkAllArticle = false;
                this.blukArticle = null;
                this.checkedRolesForBulkAssignArticle = [];
            }
        },
        printAllSlip() {
            this.allPrint = true;
            setTimeout(() => {
                this.allPrint = false;
            }, 10);
        }
    },
};
</script>

<style scoped>
.table-bordered thead th {
    border-bottom-width: 0px !important;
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

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}

.first_column,
tr>td:first-child {
    position: sticky;
    left: 0;
    z-index: 999;
    background: white;
}

.second_column,
tr>td:nth-child(2) {
    position: sticky;
    left: 42px;
    z-index: 999;
    background: white;
}

.third_column,
tr>td:nth-child(3) {
    position: sticky;
    left: 132px;
    z-index: 999;
    background: white;
}
.sup_roll_column{
    position: sticky;
    left: 132px;
    z-index: 999;
    background: white;
}

.sup_len,
tr>td:nth-child(4) {
    position: sticky;
    left: 213px;
    z-index: 999;
    background: white;
}

.roll_table tr:hover td:first-child,
.roll_table tr:hover td:nth-child(2),
.roll_table tr:hover td:nth-child(3),
.roll_table tr:hover td:nth-child(4),
.roll_table tr:hover td:nth-child(5) {
    background: #deefbc !important;
}

/* .roll_table tr:nth-child(odd) td {
   background: white;
}

.roll_table tr:nth-child(even) td {
   background: white;
} */
</style>
