<template>
    <div>
        <div v-if="attentionMsg" class="text-danger" style="position: absolute; top: 84px; right: 40px; font-weight: 700; display: inline-flex;">
            <span class="bell fa fa-bell"></span>
            <span>
                {{ attentionMsg }}
            </span>
        </div>
        <div class="panel panel-info">
            <div class="panel-body">
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        <div class="col-7">
                                            <!-- <h6>{{ attributes.title }}</h6> -->
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="color: #0baabc; font-size: 14px;">Challan</th>
                                                        <th style="color: #0baabc; font-size: 14px;">Color</th>
                                                        <th style="color: #0baabc; font-size: 14px;">Article</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ attributes.title_table.invoice }}</td>
                                                        <td>{{ attributes.title_table.color }}</td>
                                                        <td>{{ attributes.title_table.article }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-5">
                                            <!-- <div class="row">

                                            </div> -->
                                            <div class="row">
                                                <div class="col-4" style="position: relative; padding-bottom: 0;">
                                                    <button v-if="canAny(['Clear Shade Shrinkage'])" class="btn btn-sm btn-outline-danger" @click="clearShadeShrinkage"><i class="las la-eraser"></i> Clear Shade Shrinkage</button>
                                                    <button v-if="checkedCount > 0" @click="openShadeShrinkageSaveAsFileModal = true" type="button" class="btn btn-info"><i class="las la-save"></i> Save as File</button>
                                                    <button v-if="hasBinRollSSBlank || hasBinRollSS" type="button" class="btn btn-danger btn-sm" @click="enableSSInput">Enable Bin Roll SS</button>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn bg-success btn-sm" @click="additional_info_modal()">
                                                        <i class="fa fa-clipboard" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                                <div class="col-4" style="padding-bottom: 0; margin-bottom: 15px;">
                                                    <div class="form-group has-float-label select-search-group" style="background:red">
                                                        <v-select @input="shrinkageGroupOnChange" v-model="shrinkage_sheet" :options="shrinkage_sheets" label="name" :reduce="(sheet) => sheet.id" id="shrinkage_sheet" placeholder=""> </v-select>
                                                        <label for="shrinkage_sheet">Sheet </label>
                                                    </div>
                                                    <br>
                                                    <div v-if="canAny(['Color Change on Shade Shrinkage'])" class="form-group has-float-label select-search-group" style="background:#24SSOVS037; margin-top: -5px;">
                                                        <v-select @input="shrinkageColorGroupOnChange" v-model="shrinkage_color" :options="attributes.color" label="label" :reduce="(color) => color.value" id="shrinkage_color" placeholder=""> </v-select>
                                                        <label for="shrinkage_color">Color </label>
                                                    </div>
                                                </div>

                                                <div class="col-3" style="position: relative; padding-bottom: 0;">
                                                    <div class="form-group has-float-label ">
                                                        <input style="height: 40px;" type="number" v-model="number_of_wash" class="form-control text-center" id="number_of_wash"
                                                            autocomplete="off" placeholder="Number OF Wash" readonly />
                                                        <label for="number_of_wash">No OF Wash</label>
                                                    </div>
                                                    <button style="position: absolute; right: 0; top: 12px; padding: 8px; border-top-left-radius: 0; border-bottom-left-radius: 0;" type="button" class="btn btn-primary mx-1" @click="no_of_wash_generate(1)" v-if="false"><i
                                                            class="fa fa-arrow-up" aria-hidden="true"></i></button>
                                                    <button style="position: absolute; left: 0; top: 12px; padding: 8px; border-top-right-radius: 0; border-bottom-right-radius: 0;" type="button" class="btn btn-primary" @click="no_of_wash_generate(-1)"><i
                                                            class="fa fa-arrow-down" aria-hidden="true"></i></button>
                                                </div>
                                                <div class="col-8" style="padding-top: 0px;">
                                                    <button target="_blank" type="button" class="btn btn-sm btn-danger text-white" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="MBM Shrinkage Report" @click="downloadPdf(currentUrl, 3)" :href="`${currentUrl}&action=download&type=3`"> <i class="las la-file-excel"></i></button>

                                                    <button target="_blank" type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="MBM Shrinkage Report" @click="downloadExcel(currentUrl, 2)" :href="`${currentUrl}&action=download&type=2`"> <i class="las la-file-excel"></i></button>

                                                    <button target="_blank" type="button" class="btn btn-sm btn-success text-white" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Shrinkage Report" @click="downloadExcel(currentUrl, 1)" :href="`${currentUrl}&action=download&type=1`"> <i class="las la-file-excel"></i></button>

                                                    <button target="_blank" type="button" class="btn btn-sm btn-warning text-white" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="CEIL Shrinkage Report" @click="downloadExcel(currentUrl, 4)" :href="`${currentUrl}&action=download&type=4`"> <i class="las la-file-excel"></i></button>

                                                    <a @click="allPrint = true" class="btn btn-sm btn-secondary hidden-print text-white" id="slip" data-toggle="tooltip" data-placement="bottom" title="Slip Print" data-original-title="Slip Print">
                                                        <i class="fa fa-barcode" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                                <div class="col-4" style="padding-top: 0px;">
                                                    <button type="button" class="btn btn-primary btn-sm" :disabled="loader" @click="save" tabindex="0">
                                                        <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>
                                                        Save
                                                    </button>
                                                    <template v-if="canAny(['Shade Shrinkage Email Dispatchability'])">
                                                        <button @click="openMailDispatchModal" type="button" class="btn btn-sm btn-info"><i v-if="sending" class="las la-spinner"></i><i v-else class="las la-envelope"></i> Dispatch Email</button> <br><small style="color:red">Already Dispatch {{ dispatchCount }} times</small>
                                                    </template>
                                                    
                                                    <!-- <button v-if="canAny(['Clear Shade Shrinkage'])" class="btn btn-sm btn-outline-danger" @click="clearShadeShrinkage"><i class="las la-eraser"></i> Clear Shade Shrinkage</button> -->
                                                </div>
                                            </div>
                                        </div>
                                    </v-card-title>
                                </div>
                                <div class="panel-body" style="padding: 15px 5px;">
                                    <div v-if="colorList && colorList.length > 0">
                                        <ul style="display: inline-block; list-style-type: none">
                                            <template v-for="(c, k) in  colorList">
                                                <button :style="c.is_active ? 'background: green; color: white' : ''" :disable="c.is_active" style="border: 1px solid gray; padding: 5px 8px; text-align: center; display: inline-block; border-radius: 4px; margin-right: 4px; margin-bottom: 4px; cursor: pointer;" @click="getRollByColor(c)">{{ c.label }}</button>
                                            </template>

                                        </ul>
                                    </div>
                                    <div class="row" style="margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;">
                                        <div class="col" style="padding: 7px;">
                                            <h4 @click="expand_summary = !expand_summary" style="cursor: pointer;">
                                                <i class="las" :class="expand_summary ? 'la-minus-square text-danger' : 'la-plus-square text-success'" style="font-size: 18px; margin-right: 5px; background: #ececec;"></i>
                                                Summary
                                            </h4>
                                        </div>
                                    </div>

                                    <div class="row" v-if="expand_summary">
                                        <div class="col-6 p-1">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Order</th>
                                                        <th>Code</th>
                                                        <th>Rolls</th>
                                                        <th>Yds</th>
                                                        <th>Act Width</th>
                                                        <th>Shrinkage</th>
                                                        <th>Shade</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(x, k) in orderSummary">
                                                        <td>{{ x.order_code }}</td>
                                                        <td>
                                                            <template v-if="x.color_code.length > 0">
                                                                <template v-for="_x in x.color_code">
                                                                    {{ _x == null ? '(blank), ' : _x + ', ' }}
                                                                </template>
                                                            </template>
                                                            <template v-else>
                                                                (blank)
                                                            </template>
                                                        </td>
                                                        <td>{{ x.rolls_count }}</td>
                                                        <td>{{ x.yds }}</td>
                                                        <td>
                                                            <template v-if="x.act_width.length > 0">
                                                                <template v-for="_x in x.act_width">
                                                                    {{ _x == null ? '(blank), ' : _x + ', ' }}
                                                                </template>
                                                            </template>
                                                            <template v-else>
                                                                (blank)
                                                            </template>
                                                        </td>
                                                        <td>
                                                            <template v-if="x.shrinkages.length > 0">
                                                                <template v-for="_x in x.shrinkages">
                                                                    {{ _x == null ? '(blank), ' : _x + ', ' }}
                                                                </template>
                                                            </template>
                                                            <template v-else>
                                                                (blank)
                                                            </template>
                                                        </td>
                                                        <td>
                                                            <template v-if="x.shades.length > 0">
                                                                <template v-for="_x in x.shades">
                                                                    {{ _x == null ? '(blank), ' : _x + ', ' }}
                                                                </template>
                                                            </template>
                                                            <template v-else>
                                                                (blank)
                                                            </template>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-1"></div>
                                        <div class="col-5 p-1">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50px;">Sh#</th>
                                                        <th class="text-center">Length</th>
                                                        <th class="text-center">Width</th>
                                                        <th class="text-center">Total Roll</th>
                                                        <th class="text-center">Total Yds</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(x, k) in shrinkageGroupSummary" :key="k">
                                                        <th>{{ x.group }}</th>
                                                        <td class="text-center">{{ x.length }}</td>
                                                        <td class="text-center">{{ x.width }}</td>
                                                        <td class="text-center">{{ x.total_roll  }}</td>
                                                        <td class="text-center">{{ x.total_yds }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <form>
                                        <table class="table table-sm table-bordered table-hover roll_table" style="display: grid; overflow: auto;" :style="filteredInspectionData && filteredInspectionData.length > 7 ? 'height: 70vh' : 'auto'">
                                            <thead class="sticky-top">
                                                <tr>
                                                    <th scope="col" rowspan="2" class="text-center bg-primary first_column fixed-column" style="min-width: 60px; max-width: 60px;position: sticky;left: 0px;top: 0;" :style="!additional_info_dialog?'z-index: 1;' : ''">
                                                        <input type="checkbox" name="check_all" id="check_all" v-model="checkAllRolls">
                                                    </th>

                                                    <th scope="col" rowspan="2" class="text-center bg-primary first_column fixed-column" style="min-width: 60px; max-width: 60px;position: sticky;left: 60px;top: 0;" :style="!additional_info_dialog?'z-index: 1;' : ''">
                                                        Sl&nbsp;NO
                                                    </th>

                                                    <th scope="col" rowspan="2" class="text-center fixed-column" style="min-width: 148px; max-width: 148px; background-color: #0db5c8;position: sticky;left: 120px;z-index: 1;top: 0;">
                                                        <v-select v-model="filter.roll" :options="filters.rolls" label="label" :reduce="(sheet) => sheet.value" id="roll_list" placeholder="Select a roll" autocomplete="off">
                                                            <template v-slot:option="option">
                                                                <i class="las la-toilet-paper"></i>
                                                                {{ option.label }}
                                                            </template>
                                                        </v-select>

                                                        <!-- <input v-model="filter_roll_no" type="text" name="filter" id="filter_roll_no" class="form-control" autocomplete="off" placeholder="Roll No." :readonly="Object.keys(inspection_data).length == 0"
                                                            style="background: aliceblue; " /> -->
                                                    </th>
                                                    <th scope="col" colspan="3" class="text-center bg-primary third_column fixed-column" style="min-width: 240px; max-width: 240px;position: sticky;top: 0;z-index: 1;left: 268px;">
                                                        Supplier
                                                    </th>
                                                    <th scope="col" rowspan="2" class="text-center fixed-column" style="min-width: 200px;max-width: 200px; position: relative; background-color: #0cb1c4;position: sticky;top: 0;z-index: 0;">
                                                        <!-- <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input bg-success" id="checkall" v-model="checkAll" @click="checkAllForBulkColorAssign">
                                                            <label class="custom-control-label" for="checkall">Check all</label>
                                                        </div> -->
                                                        <div>
                                                            <v-select id="after-clr-id_bulk" name="after-clr-id_bulk"  v-model="blukColor"
                                                            :options="Object.values(attributes.color)" label="label"
                                                            :reduce="(clr) => clr.value" placeholder="After Color" @input="changeBulkColor" autocomplete="off"></v-select>
                                                        </div>
                                                        <div class="custom-control custom-checkbox d-inline">
                                                            <input type="checkbox" class="custom-control-input bg-success" id="checkall" v-model="checkAll" @click="checkAllForBulkColorAssign">
                                                            <label class="custom-control-label" for="checkall">&nbsp;</label>
                                                        </div><span style="color: white;">| &nbsp; After Color |</span> <a @click="unSetCheck('color')" class="text-red">UNSET</a>
                                                    </th>
                                                    <th scope="col" rowspan="2" class="text-center fixed-column" style="min-width: 200px;max-width: 200px; position: relative; background-color: #0cb1c4;position: sticky;top: 0;z-index: 0;">
                                                        <div>
                                                            <v-select id="article-id_bulk" name="article-id_bulk" v-model="blukArticle" :options="Object.values(attributes.articles)" label="label" :style="{ width: '100%' }"
                                                            :reduce="(art) => art.value" placeholder="Article" @input="changeBulkArticle" autocomplete="off"></v-select>
                                                        </div>
                                                        <div class="custom-control custom-checkbox d-inline">
                                                            <input type="checkbox" class="custom-control-input bg-success" id="checkall-article" v-model="checkAllArticle" @click="checkAllForBulkArticleAssign">
                                                            <label class="custom-control-label" for="checkall-article">&nbsp;</label>
                                                        </div><span style="color: white;">| &nbsp; Article |</span> <a @click="unSetCheck('article')" class="text-red">UNSET</a>
                                                    </th>

                                                    <th scope="col" rowspan="2" class="text-center" style="min-width: 150px;max-width: 150px;background-color: #0cb1c4;">
                                                        <span class="text-white">Actual Width</span>
                                                        <v-select v-model="filter.act_width" :options="Object.values(filters.act_width)" label="label" :reduce="(sheet) => sheet.value" id="act_width" placeholder="Select an actual width" autocomplete="off"></v-select>
                                                    </th>
                                                    <th scope="col" rowspan="2" class="text-center" style="min-width: 150px;max-width: 150px;background-color: #0cb1c4;">
                                                        <span class="text-white">Shrinkage Group</span>
                                                        <v-select v-model="filter.shrinkage_group" :options="Object.values(filters.shrinkage_group)" label="label" :reduce="(sheet) => sheet.value" id="shrinkage_group_list" placeholder="Select a shrinkage group" autocomplete="off"></v-select>
                                                        <!-- <input v-model="filter_shrinkage_group" type="text" name="filter"
                                                            id="filter_shrinkage_group" class="form-control" autocomplete="off"
                                                            placeholder="Shrinkage" :readonly="Object.keys(inspection_data).length == 0"
                                                            style="background: aliceblue;width: 100px; margin-left: auto; margin-right: auto;" /> -->
                                                    </th>
                                                    <th scope="col" rowspan="2" class="text-center" style="min-width: 150px;max-width: 150px; background-color: #0cb1c4;">
                                                        <span class="text-white">Shade</span>
                                                        <v-select v-model="filter.shade" :options="filters.shade" label="label" :reduce="(sheet) => sheet.value" id="shade_list" placeholder="Select a shade" autocomplete="off"></v-select>
                                                        <!-- <input v-model="filter_shade" type="text" name="filter" id="filter_shade" class="form-control" autocomplete="off" placeholder="Shade"
                                                            :readonly="Object.keys(inspection_data).length == 0"
                                                            style="background: aliceblue;margin-left: auto; margin-right: auto; " /> -->
                                                    </th>
                                                    <th v-for="wash_index in number_of_wash" :key="wash_index" scope="col" colspan="12"
                                                        class="text-center " style="min-width: 150px;max-width: 150px;"
                                                        :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'">
                                                        <span class="text-white">Wash {{ wash_index }}</span>
                                                    </th>

                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style="min-width: 150px;max-width: 150px;">
                                                        Shrinkage Avg.&nbsp;Len
                                                    </th>
                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style="min-width: 150px;max-width: 150px;">
                                                        Shrinkage Avg.&nbsp;Width
                                                    </th>

                                                    <th scope="col" rowspan="2" class="text-center fixed-column" style="min-width: 148px; max-width: 148px; background-color: #0db5c8;position: sticky;z-index: 1;top: 0;">
                                                        <!-- <v-select v-model="filter.roll" :options="filters.rolls" label="label" :reduce="(sheet) => sheet.value" id="roll_list" placeholder="Select a roll" autocomplete="off">
                                                            <template v-slot:option="option">
                                                                <i class="las la-toilet-paper"></i>
                                                                {{ option.label }}
                                                            </template>
                                                        </v-select> -->

                                                        <!-- <input v-model="filter_roll_no" type="text" name="filter" id="filter_roll_no" class="form-control" autocomplete="off" placeholder="Roll No." :readonly="Object.keys(inspection_data).length == 0"
                                                            style="background: aliceblue; " /> -->
                                                    <!-- </th>
                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style="min-width: 150px;max-width: 150px;"> -->
                                                        <v-select v-model="filter.remarks" :options="filters.remarks" label="label" :reduce="(item) => item" id="remarks" placeholder="Select a remarks" autocomplete="off">
                                                            <template v-slot:option="option">
                                                                <i class="las la-toilet-paper"></i>
                                                                {{ option.label }}
                                                            </template>
                                                        </v-select>
                                                        <!-- Remarks -->
                                                    </th>
                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style="min-width: 150px;max-width: 150px;">Bin</th>
                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style="min-width: 150px;max-width: 150px;">Barcode</th>
                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style="min-width: 170px;max-width: 170px;">Files</th>

                                                </tr>
                                                <tr>
                                                    <th scope="col" class="text-center bg-primary sup_roll_column" style=" min-width: 80px; max-width: 80px;position: sticky;left: 268px;top: 23.5px;">
                                                        <input v-model="filter_sup_roll_no" type="text" name="filter"
                                                            id="filter_sup_roll_no" class="form-control" autocomplete="off"
                                                            placeholder="Sup Roll" :readonly="Object.keys(inspection_data).length == 0" style="background: aliceblue;" />
                                                    </th>
                                                    <th scope="col" class="text-center bg-primary sup_len" style=" min-width: 80px; max-width: 80px;position: sticky;left: 348px;top: 23.5px;">
                                                        <input v-model="filter_inv_yds" type="text" name="filter" id="filter_inv_yds" class="form-control" autocomplete="off" placeholder="Len (Yds.)" :readonly="Object.keys(inspection_data).length == 0" style="background: aliceblue;" />
                                                    </th>

                                                    <th scope="col" rowspan="2" class="text-center bg-primary" style=" min-width: 80px; max-width: 80px;position: sticky;left: 428px;top: 23.5px;">
                                                        Supplier Len&nbsp;(Mtr.)
                                                    </th>


                                                    <template v-for="(wash_index,m) in number_of_wash">
                                                        <th scope="col" class="text-center" :key="m+'_1'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="position: static; min-width: 120px;max-width: 120px;">
                                                            <input type="number" :id="'common-before-wash-length'"
                                                                @input="common_before_wash_length_calc(wash_index - 1)"
                                                                :name="'common-before-wash-length'"
                                                                class="form-control text-center bg-white"
                                                                placeholder="Before Wash Length"
                                                                v-model="common_before_wash_length[wash_index - 1]"
                                                                autocomplete="off">
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_2'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;position: static;">
                                                            <v-select v-model="filter.length_1" :options="Object.values(filters.length_1)" label="label" :reduce="(sheet) => sheet.value" id="length_1" placeholder="Select a length" autocomplete="off"></v-select>
                                                            <!-- <input v-model="filter_length_1" type="text" name="filter"
                                                            id="filter_length_1" class="form-control" autocomplete="off"
                                                            placeholder="Length 1" :readonly="Object.keys(inspection_data).length == 0" style="background: aliceblue;" /> -->
                                                            <!-- <span class="text-white">Length 1</span> -->
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_3'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;position: static;">
                                                            <span class="text-white">Length 2</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_4'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;position: static;">
                                                            <span class="text-white">Length 3</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_5'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'" style="min-width: 120px;max-width: 120px;">
                                                            <input type="number" :id="'common-before-wash-width'"
                                                                @input="common_before_wash_width_calc(wash_index - 1)"
                                                                :name="'common-before-wash-width'"
                                                                class="form-control text-center bg-white"
                                                                placeholder="Before Wash Width"
                                                                v-model="common_before_wash_width[wash_index - 1]" autocomplete="off">
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_6'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <v-select v-model="filter.width_1" :options="Object.values(filters.width_1)" label="label" :reduce="(sheet) => sheet.value" id="length_1" placeholder="Select a width" autocomplete="off"></v-select>
                                                            <!-- <input v-model="filter_width_1" type="text" name="filter"
                                                            id="filter_width_1" class="form-control" autocomplete="off"
                                                            placeholder="Width 1" :readonly="Object.keys(inspection_data).length == 0" style="background: aliceblue;" /> -->
                                                            <!-- <span class="text-white">Width 1</span> -->
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_7'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <span class="text-white">Width 2</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_8'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <span class="text-white">Width 3</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_9'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <span class="text-white">Avg&nbsp;Len</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_10'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <span class="text-white">Avg&nbsp;Width</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_11'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <span class="text-white">Shrinkage&nbsp;Len</span>
                                                        </th>
                                                        <th scope="col" class="text-center" :key="m+'_12'"
                                                            :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                            style="min-width: 120px;max-width: 120px;">
                                                            <span class="text-white">Shrinkage&nbsp;Width</span>
                                                        </th>
                                                    </template>
                                                </tr>

                                            </thead>
                                            <tbody>

                                                <tr v-for="(row, index) in filteredInspectionData" :key="index">
                                                    <td class="text-center" style="min-width: 60px; max-width: 60px; position: sticky; left: 0; z-index: 2;" :style="row.is_disabled ? 'background: #5dc34b' : 'background: white'">
                                                        <input type="checkbox" name="check" :id="`check_${index}`" v-model="row.checked">
                                                    </td>
                                                    <td class="text-center" style="min-width: 60px; max-width: 60px; position: sticky; left: 60px; z-index: 2;" :style="row.is_disabled ? 'background: #5dc34b' : 'background: white'">
                                                        {{ row.serial }}
                                                    </td>
                                                    <td class="text-center" style="min-width: 148px; max-width: 148px; position: sticky; left: 120px; z-index: 2;" :style="row.is_disabled ? 'background: #5dc34b' : 'background: white'">
                                                        {{ row.roll_no ?? '' }}
                                                    </td>
                                                    <td class="text-center" style="min-width: 80px; max-width: 80px; position: sticky; left: 268px; z-index: 2;" :style="row.is_disabled ? 'background: #5dc34b' : 'background: white'">
                                                        {{ row.sup_roll_no ?? '' }}
                                                    </td>
                                                    <td class="text-center" style="min-width: 80px; max-width: 80px; position: sticky; left: 348px; z-index: 2;" :style="row.is_disabled ? 'background: #5dc34b' : 'background: white'">
                                                        {{ row.inv_yds }}
                                                    </td>
                                                    <td class="text-center" style="min-width: 80px; max-width: 80px; position: sticky; left: 428px; z-index: 2;" :style="row.is_disabled ? 'background: #5dc34b' : 'background: white'">
                                                        {{ row.inv_mtr }}
                                                    </td>
                                                    <td class="text-center" :class="row.after_clr_id ? '' : 'table-danger'" style="min-width: 200px;max-width: 200px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: white'">
                                                        <div class="" style="display: inline-flex; justify-content: space-between;">
                                                            <input :disabled="row.is_disabled" type="checkbox" :id="`check_${index}`" :name="`check_${index}`" style="margin-right: 12px; width: 20px;" v-model="checkedRolesForBulkAssignColor" :value="row.id" />
                                                            <v-select :disabled="row.is_disabled" :id="`after-clr-id_${index}`" :name="`after-clr-id_${index}`"
                                                                :style="{ width: '150px' }" v-model="row.aw_clr_id"
                                                                :options="Object.values(attributes.color)" label="label"
                                                                :reduce="(clr) => clr.value" placeholder="After Color"></v-select>
                                                        </div>
                                                    </td>
                                                    <td class="text-center" :class="row.art_id ? '' : 'table-danger'" style="min-width: 200px;max-width: 200px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: white'">
                                                        <div style="display: inline-flex; justify-content: space-between;">
                                                            <input :disabled="row.is_disabled" type="checkbox" :id="`check1_${index}`" :name="`check1_${index}`" style="margin-right: 12px; width: 20px;" v-model="checkedRolesForBulkAssignArticle" :value="row.id" />
                                                        <v-select :disabled="row.is_disabled" :id="`art-id_${index}`" :name="`art-id_${index}`"
                                                            :style="{ width: '150px' }" v-model="row.art_id"
                                                            :options="Object.values(attributes.articles)" label="label"
                                                            :reduce="(art) => art.value" placeholder="Article"></v-select>
                                                        </div>

                                                    </td>

                                                    <td :class="row.act_width ? '' : 'table-danger'" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                        <input :disabled="row.is_disabled" type="text" :id="`actual-width_${index}`" :name="`actual-width_${index}`"
                                                            @keydown.up="focusPrevious($event, row, 1)"
                                                            @keydown.enter="focusNext($event, row, 1)"
                                                            @keydown.down="focusNext($event, row, 1)"
                                                            @keydown.right="focusRight($event, row, 1)"
                                                            @keydown.left="focusLeft($event, row, 1)"
                                                            class="form-control text-center bg-white" v-model="row.act_width"
                                                            @input="row.act_width = $event.target.value"
                                                            >
                                                    </td>
                                                    <td :class="row.shrinkage_group ? '' : 'table-danger'" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                        <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`shrinkage-group_${index}`"
                                                            :name="`shrinkage-group_${index}`"
                                                            @keydown.up="focusPrevious($event, row, 2)"
                                                            @keydown.enter="focusNext($event, row, 2)"
                                                            @keydown.down="focusNext($event, row, 2)"
                                                            @keydown.right="focusRight($event, row, 2)"
                                                            @keydown.left="focusLeft($event, row, 2)"
                                                            class="form-control text-center bg-white"

                                                            v-model="row.shrinkage_group">
                                                    </td>
                                                    <td :class="row.shade ? '' : 'table-danger'" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled_shade ? 'background: #8bdb7d' : 'background: inherit'">
                                                        <input :disabled="row.is_disabled_shade" type="text" :id="`shade_${index}`" :name="`shade_${index}`"
                                                            @keydown.up="focusPrevious($event, row, 3)"
                                                            @keydown.enter="focusNext($event, row, 3)"
                                                            @keydown.down="focusNext($event, row, 3)"
                                                            @keydown.right="focusRight($event, row, 3, '-0')"
                                                            @keydown.left="focusLeft($event, row, 3)"
                                                            class="form-control text-center bg-white"
                                                            @input="row.shade = $event.target.value"
                                                            v-model="row.shade">
                                                    </td>
                                                    <template v-for="(wash, w_i) in row.wash_data">

                                                        <td :class="wash.before_wash_length ? '' : 'table-danger'" :key="index+'_'+w_i+'_1'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`before-wash-length-${w_i}_${index}`"
                                                                @input="wash.before_wash_length = $event.target.value;calculate_avg_length(row, w_i);"
                                                                :name="`before-wash-length-${w_i}_${index}`"
                                                                @keydown.up="focusPrevious($event, row, 4)"
                                                                @keydown.enter="focusNext($event, row, 4)"
                                                                @keydown.down="focusNext($event, row, 4)"
                                                                @keydown.right="focusRight($event, row, 4, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 4)"
                                                                class="form-control text-center bg-white"

                                                                v-model="wash.before_wash_length">

                                                        </td>
                                                        <td :class="wash.length_1 ? '' : 'table-danger'" :key="index+'_'+w_i+'_2'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`length-1-${w_i}_${index}`"
                                                                :name="`length-1-${w_i}_${index}`" @input="wash.length_1 = $event.target.value;length_1_input(row, w_i);"
                                                                @keydown.up="focusPrevious($event, row, 5)"
                                                                @keydown.enter="focusNext($event, row, 5)"
                                                                @keydown.down="focusNext($event, row, 5)"
                                                                @keydown.right="focusRight($event, row, 5, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 5, '-' + w_i)"
                                                                class="form-control text-center bg-white" v-model="wash.length_1">
                                                        </td>
                                                        <td :class="wash.length_2 ? '' : 'table-danger'" :key="index+'_'+w_i+'_3'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`length-2-${w_i}_${index}`"
                                                                :name="`length-2-${w_i}_${index}`"
                                                                @input="wash.length_2 = $event.target.value;calculate_avg_length(row, w_i);"
                                                                @keydown.up="focusPrevious($event, row, 6)"
                                                                @keydown.enter="focusNext($event, row, 6)"
                                                                @keydown.down="focusNext($event, row, 6)"
                                                                @keydown.right="focusRight($event, row, 6, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 6, '-' + w_i)"
                                                                class="form-control text-center bg-white" v-model="wash.length_2">
                                                        </td>
                                                        <td :class="wash.length_3 ? '' : 'table-danger'" :key="index+'_'+w_i+'_4'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`length-3-${w_i}_${index}`"
                                                                :name="`length-3-${w_i}_${index}`"
                                                                @keydown.up="focusPrevious($event, row, 7)"
                                                                @keydown.enter="focusNext($event, row, 7)"
                                                                @keydown.down="focusNext($event, row, 7)"
                                                                @keydown.right="focusRight($event, row, 7, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 7, '-' + w_i)"
                                                                @input="wash.length_3 = $event.target.value;calculate_avg_length(row, w_i);"
                                                                class="form-control text-center bg-white" v-model="wash.length_3">
                                                        </td>
                                                        <td :class="wash.before_wash_width ? '' : 'table-danger'" :key="index+'_'+w_i+'_5'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`before-wash-width-${w_i}_${index}`"
                                                                @input="wash.before_wash_width = $event.target.value;calculate_avg_width(row, w_i);"
                                                                :name="`before-wash-width-${w_i}_${index}`"
                                                                @keydown.up="focusPrevious($event, row, 8)"
                                                                @keydown.enter="focusNext($event, row, 8)"
                                                                @keydown.down="focusNext($event, row, 8)"
                                                                @keydown.right="focusRight($event, row, 8, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 8, '-' + w_i)"
                                                                class="form-control text-center bg-white"
                                                                v-model="wash.before_wash_width">
                                                        </td>
                                                        <td :class="wash.width_1 ? '' : 'table-danger'" :key="index+'_'+w_i+'_6'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`width-1-${w_i}_${index}`"
                                                                :name="`width-1-${w_i}_${index}`" @input="wash.width_1 = $event.target.value;width_1_input(row, w_i);"
                                                                @keydown.up="focusPrevious($event, row, 9)"
                                                                @keydown.enter="focusNext($event, row, 9)"
                                                                @keydown.down="focusNext($event, row, 9)"
                                                                @keydown.right="focusRight($event, row, 9, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 9, '-' + w_i)"
                                                                class="form-control text-center bg-white" v-model="wash.width_1">
                                                        </td>
                                                        <td :class="wash.width_2 ? '' : 'table-danger'" :key="index+'_'+w_i+'_7'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`width-2-${w_i}_${index}`"
                                                                :name="`width-2-${w_i}_${index}`"
                                                                @keydown.up="focusPrevious($event, row, 10)"
                                                                @keydown.enter="focusNext($event, row, 10)"
                                                                @keydown.down="focusNext($event, row, 10)"
                                                                @keydown.right="focusRight($event, row, 10, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 10, '-' + w_i)"
                                                                @input="wash.width_2 = $event.target.value;calculate_avg_width(row, w_i);"
                                                                class="form-control text-center bg-white"
                                                                v-model="wash.width_2">
                                                        </td>
                                                        <td :class="wash.width_3 ? '' : 'table-danger'" :key="index+'_'+w_i+'_8'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                            <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`width-3-${w_i}_${index}`"
                                                                :name="`width-3-${w_i}_${index}`"
                                                                @keydown.up="focusPrevious($event, row, 11)"
                                                                @keydown.enter="focusNext($event, row, 11)"
                                                                @keydown.down="focusNext($event, row, 11)"
                                                                @keydown.right="focusRight($event, row, 11, '-' + w_i)"
                                                                @keydown.left="focusLeft($event, row, 11, '-' + w_i)"
                                                                @input="wash.width_3 = $event.target.value;calculate_avg_width(row, w_i);"
                                                                class="form-control text-center bg-white"
                                                                v-model="wash.width_3">
                                                        </td>
                                                        <td class="text-center" :class="wash.avg_length ? '' : 'table-danger'" :key="index+'_'+w_i+'_9'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                            {{ wash.avg_length }}
                                                        </td>
                                                        <td class="text-center" :class="wash.avg_width ? '' : 'table-danger'" :key="index+'_'+w_i+'_10'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                            {{ wash.avg_width }}
                                                        </td>
                                                        <td class="text-center" :class="wash.shrinkage_length ? '' : 'table-danger'" :key="index+'_'+w_i+'_11'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                            {{ wash.shrinkage_length }}
                                                        </td>
                                                        <td class="text-center" :class="wash.shrinkage_width ? '' : 'table-danger'" :key="index+'_'+w_i+'_12'" style="min-width: 120px;max-width: 120px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                            {{ wash.shrinkage_width }}
                                                        </td>
                                                    </template>

                                                    <td class="text-center" :class="row.avg_shrinkage_length ? '' : 'table-danger'" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                        {{ row.avg_shrinkage_length }}
                                                    </td>
                                                    <td class="text-center" :class="row.avg_shrinkage_width ? '' : 'table-danger'" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                        {{ row.avg_shrinkage_width }}
                                                    </td>

                                                    <td :class="row.remarks ? '' : 'table-danger'" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled_shrinkage_group ? 'background: #8bdb7d' : 'background: inherit'">
                                                        <input :disabled="row.is_disabled_shrinkage_group" type="text" :id="`remarks_${index}`" :name="`remarks_${index}`"
                                                            @keydown.up="focusPrevious($event, row, 12)"
                                                            @keydown.enter="focusNext($event, row, 12)"
                                                            @keydown.down="focusNext($event, row, 12)"
                                                            @keydown.right="focusRight($event, row, 12)"
                                                            @keydown.left="focusLeft($event, row, 12)"
                                                            class="form-control text-center bg-white"
                                                            @input="row.remarks = $event.target.value;"
                                                            v-model="row.remarks">
                                                    </td>
                                                    <td class="text-center" style="min-width: 150px; max-width: 150px;">{{ row.bin_name ?? '-' }}</td>
                                                    <td @click="printSlipSingle(row.roll_no, row, [row.ref_clr_name, row.clr_name, row.aw_clr_addt_name])" class="text-center" style="min-width: 150px;max-width: 150px;" :style="row.is_disabled ? 'background: #8bdb7d' : 'background: inherit'">
                                                        <barcode :value="row.roll_no" tag="svg"
                                                            :options="{ height: 15, width: 0.8, displayValue: false, }">
                                                        </barcode>
                                                    </td>
                                                    <td style="min-width: 170px;max-width: 170px; text-align: center;">{{ row.files }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </form>

                                    <div class="modal-footer">
                                        <span>Total Page {{ total_page }}</span>
                                        <span>Showing Page {{ parseInt(current_page) + 1 }}</span>
                                        <button class="btn btn-sm" :class="current_page === 0 ? 'btn-secondary' : 'btn-info'"  @click="current_page--" :disabled="current_page === 0">Prev</button>
                                        <button class="btn btn-sm" :class="current_page === (parseInt(total_page) - 1) ? 'btn-secondary' : 'btn-info'" @click="current_page++" :disabled="current_page === (parseInt(total_page) - 1)">Next</button>
                                    </div>

                                </div>
                            </v-col>
                        </v-row>
                    </v-main>
                </v-app>
            </div>
        </div>

        <div class="modal fade bd-example-modal-lg show" v-if="additional_info_dialog" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000078;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ attributes.title_table.invoice }} -- {{ attributes.title_table.color }} -- {{ attributes.title_table.article }}
                        </h5>
                        <button type="button" class="btn-close text-danger" data-bs-dismiss="modal" aria-label="Close" @click="additional_info_dialog = false">
                            <i class="las la-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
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
                        <div class="row pt-2" style="position: relative; height: 40px;">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="position: absolute; left: 15px; top: 0;" @click="additional_info_dialog = false">Close</button>
                            <button type="button" class="btn btn-primary pull-right" style="position: absolute; right: 15px; top: 0;" @click="additional_info_update_or_create()">
                                <i v-if="additionalInfoBtnLoader === true" class="fa fa-spinner fa-spin"></i>
                                <i v-else class="fa fa-save"></i>
                                Save
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div v-if="isMailModalOpen" class="modal fade bd-example-modal-lg show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000078;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title">Mail Dispatch</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="isMailModalOpen = false"><i class="las la-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row">
                            <label class="control-label col-sm-3 align-self-center mb-0" style="font-weight: 700;" for="measurement_date">Measurement Date</label>
                            <div class="col-sm-9">
                                <input v-model="measurement_date" type="date" id="measurement_date" class="form-control" placeholder="measurement date">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-sm-3 align-self-center mb-0" style="font-weight: 700;">Wash/ Non-wash</label>
                            <div class="col-sm-9">
                                <div class="form-check form-check-inline form-group">
                                    <input 
                                        type="radio"
                                        id="wash"
                                        value="1"
                                        v-model="is_wash"
                                        class="form-check-input text-primary me-2"
                                    >
                                    <label class="form-check-label" for="customRadio-1"> Wash </label>
                                </div>
                                <div class="form-check form-check-inline form-group">
                                    <input 
                                        type="radio"
                                        id="non_wash"
                                        value="0"
                                        v-model="is_wash"
                                        class="form-check-input text-success me-2"
                                    >
                                    <label class="form-check-label" for="customRadio-2"> Non-wash </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-2">
                                <button type="button" class="btn btn-success" @click="dispatchEmail()">Confirm</button>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <ShrinkageFileSaveDialog v-if="openShadeShrinkageSaveAsFileModal" :attributes="shadeShrinkageSavingAttributes" />

        <slip_print :data="slip_data" v-if="printDialogSingle" class="slippart" style="display: none;"></slip_print>
        <!-- <all-roll-slip-print :item="{rolls:filteredInspectionData}" :gate_in_data="gate_in_data" :gi_type="''" v-if="allPrint" class="slippart" style="display: none;" /> -->
        <all-roll-slip-print-new :item="{rolls:filteredInspectionData}" :gate_in_data="gate_in_data" :gi_type="''" v-if="allPrint" class="slippart" style="display: none;" />
    </div>

</template>

<script>
    import { http } from '@/http';
    import ShrinkageFileSaveDialog from './ShrinkageFileSaveDialog.vue';
    import Pagination from 'vue-pagination-2';
    import slip_print from "./../InitialInventory/SlipPrint.vue";
    import { defaultsDeep } from 'lodash';

    export default {
        name: "ShadeShrinkageCreate",
        props: ['attributes'],
        components: {
            ShrinkageFileSaveDialog,
            Pagination,
            slip_print
        },
        data() {
            return {
                sending: false,
                dispatchCount: this.attributes.email_dispatch_count,
                checkAllRolls: false,
                openShadeShrinkageSaveAsFileModal: false,
                shadeShrinkageSavingAttributes: {
                    title: 'Saving the Shade Shrinkage as File',
                    download: null,
                    disabledSaveBtn: false,
                },
                printDialog: false,
                printDialogSingle: false,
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
                shrinkage_sheet: 0,
                shrinkage_color:'',
                shrinkage_sheets:[
                    {'id':'0','name':'All Cotton & Spandex'},
                    {'id':'1','name':'Bi-stretch'},
                ],
                loader: true,
                btnLoader: false,
                inspection_data: [],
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

                    {
                        column: 13,
                        input_name_prefix: 'files',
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
                filter_length_1: null,
                filter_width_1: null,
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
                // currentUrl: null,
                shrinkage_group: null,
                shrinkage_group_data: null,
                params: {},
                links: {},
                meta: {},
                page: 1,
                filters: {
                   shade: null,
                   rolls: null,
                   shrinkage_group: null,
                   length_1: null,
                   width_1: null,
                   act_width: null,
                   remarks: null,
                },
                filter: {
                    roll: null,
                    shrinkage_group: null,
                    shade: null,
                    aw_clr_addt_name: null,
                    art_name: null,
                    act_width: null
                },
                colorList: null,
                expand_summary: true,
                attentionMsg: null,
                isBinRollSSBlankFieldEnabled: false,
                isBinRollSSFieldEnabled: false,
                measurement_date: null,
                is_wash: 0,
                isMailModalOpen: false,
                rolls: [],
            };
        },
        mounted(){

            let remarks = this.attributes.inspection_data.map(data => {
                return data.remarks == null ? '(blank)' : data.remarks
            })

            const washTypes = [...new Set(this.attributes.inspection_data.map(item => item.wash_type))];
            // console.log(washTypes);

            if (washTypes.length > 1) {
                this.attentionMsg = "This shrinkage sheet contains multiple Shrinkage Sheet data. It is allowed only either all cotton or bi stretch.";
            }

            this.filters.remarks = remarks.filter((item, index) => remarks.indexOf(item) === index);


            let rolls = this.tableData.map(data => {
                return data.roll_no;
            })

            // get params from url
            let paramGrp = window.location.search.replace('?','').split('&');

            // this.inspection_data = this.attributes.inspection_data.data;
            this.inspection_data = this.attributes.inspection_data;

            // this.links = this.attributes.inspection_data.links;
            // this.meta = this.attributes.inspection_data.meta;

            this.loader = false;

            const rollsBuyer = [...new Set(this.inspection_data.map(item => item.b_id))];
            const rollsUnit = [...new Set(this.inspection_data.map(item => item.unit_id))];

            if (
                rollsBuyer.length === 1 &&
                rollsUnit.length === 1 &&
                (parseInt(rollsBuyer[0]) === 68 || parseInt(rollsBuyer[0]) === 44) &&
                parseInt(rollsUnit[0]) === 2
            ) {
                this.shrinkage_sheets = [
                    {'id':'1','name':'Bi-stretch'},
                ];
            }

            this.shrinkage_sheet = this.inspection_data[0].wash_type;
            this.shrinkage_group = this.attributes.shrinkage_group;
            this.shrinkage_group_data = this.attributes.shrinkage_group;

            let number_of_wash = 1

            this.attributes.inspection_data.map(d => {
                if (d.wash_data.length > number_of_wash) {
                    this.number_of_wash = d.wash_data.length
                }
            })

            this.gate_in_data = this.attributes.gate_in_data;

            this.colorList = this.attributes.color_tab_title ?? null;
            // this.currentUrl = window.location.href;
            // this.number_of_wash = number_of_wash;


            const params = new URLSearchParams(window.location.search)

            if (params.has('rolls')) {
                const rolls = params.get('rolls').split(',')
                this.rolls = rolls;
            }

        },
        created() {

            this.filters = this.attributes.filters;
            // this.invoice_no = this.item.inv_no;
            // this.clr_name = this.item.ref_clr_name;
            // this.item.shrinkage_sheet = this.item.shrinkage_sheet == ''?'0':this.item.shrinkage_sheet;
            // this.getFabricRollData();
        },
        computed: {
            hasBinRollSSBlank() {
                return this.canAny(['Shade Shrinkage On Bin Roll [If Blank]'])
            },
            hasBinRollSS() {
                return this.canAny(['Shade Shrinkage On Bin Roll'])
            },

            currentUrl() {
                // console.log(window.location.search.replace('?', '').split("&")[0].split("=")[1]);
                let x = window.location.href.split('?')[0];

                let gis = [];
                let clrs = [];
                let arts = [];
                // let rolls = [];
                this.inspection_data.map(x => {
                    gis[x.gate_in_id] = x.gate_in_id;
                    clrs[x.aw_clr_id] = x.aw_clr_id;
                    arts[x.art_id] = x.art_id;
                    // rolls[x.roll_no] = x.roll_no;
                })

                let _gis = [], _clrs = [], _arts = [];
                gis.map(x => { _gis.push(x) });
                clrs.map(x => { _clrs.push(x) });
                arts.map(x => { _arts.push(x) });
                // rolls.map(x => { _rolls.push(x) });
                // console.log(rolls);

                let params = {
                    challan_id: _gis,
                    color_id: _clrs,
                    article_id: _arts,
                    // rolls: this.attributes.rolls,
                }
                if (this.rolls.length > 0) {
                    params.rolls = this.rolls;
                }
                // console.log(params)

                this.params = params;


                return `${x}?${$.param({
                    unit_id: window.location.search.replace('?', '').split("&")[0].split("=")[1],
                    challan_id: _gis,
                    color_id: _clrs,
                    article_id: _arts,
                    rolls: this.rolls
                })}`;
            },

            roll_list() {
                let rolls = this.inspection_data.map(data => {
                    return data.roll_no;
                })

                return rolls;
            },

            orderSummary: function () {
                let orders = [];
                let colors = [];
                let rollCount = [];
                let yds = [];
                let shrinkages = [];
                let shades = [];
                let actWidth = [];
                if (this.filteredInspectionDataWithPagination != undefined) {
                    this.filteredInspectionDataWithPagination.map((roll) => {
                        if (roll.order_code) {
                            let key = roll.order_code.length == 0 ? '(blank)' : roll.order_code;
                            if (!orders.includes(key)) {
                                orders.push(key)
                            }

                            if (colors[key] != undefined) {
                                if (!colors[key].includes(roll.aw_clr_name)) {
                                    colors[key].push(roll.aw_clr_name)
                                }

                                // colors[roll.order_code].push(roll.aw_clr_name)
                            } else {
                                colors[key] = [];
                                colors[key].push(roll.aw_clr_name)
                            }

                            // colors[key] = colors[key] != undefined ? ', ' + roll.aw_clr_name : roll.aw_clr_name;

                            rollCount[key] = rollCount[key] != undefined ? rollCount[key] + 1 : 1;

                            yds[key] = yds[key] != undefined ? yds[key] + parseFloat(roll.inv_yds) : parseFloat(roll.inv_yds);

                            if (actWidth[key] != undefined) {
                                if (!actWidth[key].includes(roll.act_width)) {
                                    actWidth[key].push(roll.act_width)
                                }

                                // shrinkages[roll.order_code].push(roll.shrinkage_group)
                            } else {
                                actWidth[key] = [];
                                actWidth[key].push(roll.act_width)
                            }

                            if (shrinkages[key] != undefined) {
                                if (!shrinkages[key].includes(roll.shrinkage_group)) {
                                    shrinkages[key].push(roll.shrinkage_group)
                                }

                                // shrinkages[roll.order_code].push(roll.shrinkage_group)
                            } else {
                                shrinkages[key] = [];
                                shrinkages[key].push(roll.shrinkage_group)
                            }

                            if (shades[key] != undefined) {
                                if (!shades[key].includes(roll.shade)) {
                                    shades[key].push(roll.shade)
                                }

                                // shades[roll.order_code].push(roll.shade)
                            } else {
                                shades[key] = [];
                                shades[key].push(roll.shade)
                            }
                        }
                    });

                    let orderSummary = [];
                    orders.map(function (ord) {
                        orderSummary.push({
                            'order_code': ord,
                            'color_code': colors[ord],
                            'rolls_count': rollCount[ord],
                            'yds': yds[ord]?.toFixed(2),
                            'act_width': actWidth[ord],
                            'shrinkages': shrinkages[ord],
                            'shades': shades[ord],
                        });
                    });

                    return orderSummary;
                }

                return [];
            },
            shrinkageGroupSummary: function() {
                if (this.filteredInspectionDataWithPagination != undefined) {
                    let buyer = this.filteredInspectionDataWithPagination[0]?.b_id;
                    // console.log(buyer);
                    let shrinkageGrps = [];
                    let shrinkageCounts = [];
                    let totalYds = [];
                    let washTypes = []
                    this.filteredInspectionDataWithPagination.map((roll) => {
                        if (!washTypes.includes(roll.wash_type)) {
                            washTypes.push(roll.wash_type)
                        }
                        if (!shrinkageGrps.includes(roll.shrinkage_group)) {
                            shrinkageGrps.push(roll.shrinkage_group)
                        }

                        shrinkageCounts[roll.shrinkage_group] = shrinkageCounts[roll.shrinkage_group] != undefined ? shrinkageCounts[roll.shrinkage_group] + 1 : 1;

                        totalYds[roll.shrinkage_group] = totalYds[roll.shrinkage_group] != undefined ? totalYds[roll.shrinkage_group] + parseFloat(roll.inv_yds) : parseFloat(roll.inv_yds);
                    });

                    // console.log(washTypes[0], buyer);
                    let ssSummary = [];


                    if (this.shrinkage_group != undefined) {

                        let shrinkage_group = null;

                        if (this.number_of_wash == 1) {
                            shrinkage_group = this.shrinkage_group.filter(ss => {
                                return ss.stage == 'one'
                            })
                        } else {
                            shrinkage_group = this.shrinkage_group.filter(ss => {
                                return ss.stage == 'many'
                            })
                        }
                        // console.log(shrinkage_group)

                        if ((buyer == '68' || buyer == '44' || buyer == '206' || buyer == '218') && washTypes[0] == '1') {
                            let _buyer = '68';
                            shrinkage_group = shrinkage_group.filter(ss => {
                                return ss.buyer_id == _buyer
                            })
                        } else {
                            shrinkage_group = shrinkage_group.filter(ss => {
                                return ss.buyer_id == '0'
                            })
                        }

                        // console.log(shrinkage_group)

                        let x = shrinkage_group.filter((ss) => {
                            // console.log(ss);

                            for (let i = 0; i <= shrinkageGrps.length - 1; i++) {
                                if (shrinkageGrps[i] != null) {
                                    if (ss.group == shrinkageGrps[i]) {
                                        return true;
                                    }
                                }

                                continue;
                            }
                        });

                        x.map(function (y) {
                            ssSummary.push({
                                'group': y.group,
                                'length': y.min_length_percentage + ' to ' + y.max_length_percentage,
                                'width': y.min_width_percentage + ' to ' + y.max_width_percentage,
                                'total_roll': shrinkageCounts[y.group],
                                'total_yds': totalYds[y.group]
                            });
                        });

                        ssSummary.push({
                            'group': '(blank)',
                            'length': '-',
                            'width': '-',
                            'total_roll': shrinkageCounts[null],
                            'total_yds': totalYds[null]?.toFixed(2)
                        })
                    }

                    return ssSummary;
                }

                return [];
            },

            filteredInspectionData: function () {
                let filteredInspection = this.inspection_data;

                // console.log(this.filter.roll)
                // if (this.filter.roll != null) {
                //     console.log(this.filter.roll.replace(/\s/g, ""))
                // }
                if (this.filter != null && this.filter.roll && this.filter.roll != null && this.filter.roll && this.filter.roll.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter.roll.replace(/\s/g, "")
                            );
                    });
                }
                if (this.filter_sup_roll_no && this.filter_sup_roll_no.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.sup_roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter_sup_roll_no.trim().toLowerCase()
                            );
                    });
                }
                if (this.filter_length_1 && this.filter_length_1.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return parseFloat(value.wash_data[0].length_1) === parseFloat(this.filter_length_1);
                    });
                }
                if (this.filter_width_1 && this.filter_width_1.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return parseFloat(value.wash_data[0].width_1) === parseFloat(this.filter_width_1);
                    });
                }
                if (this.filter_inv_yds && this.filter_inv_yds.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.inv_yds
                            ?.toLowerCase()
                            .includes(
                                this.filter_inv_yds.trim().toLowerCase()
                            );
                    });
                }
                if (this.filter != null && this.filter.shrinkage_group != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.shrinkage_group == '') {
                            if (value.shrinkage_group == null) {
                                return true;
                            }

                        } else {
                            return value.shrinkage_group?.toLowerCase().includes(this.filter.shrinkage_group.replace(/\s/g, ""));
                        }

                    });
                }
                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.shade != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.shade == '') {
                            if (value.shade == null) {
                                return true;
                            }

                        } else {
                            return value.shade?.toLowerCase().includes(this.filter.shade?.toLowerCase().replace(/\s/g, ""));
                        }
                    });
                }

                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.act_width != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.act_width == '') {
                            if (value.act_width == null) {
                                return true;
                            }

                        } else {
                            return value.act_width?.toLowerCase().includes(this.filter.act_width.replace(/\s/g, ""));
                        }
                    });
                }
                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.length_1 != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.length_1 == '') {
                            if (value.length_1 == null) {
                                return true;
                            }

                        } else {
                            return value.length_1?.toLowerCase().includes(this.filter.length_1.replace(/\s/g, ""));
                        }
                    });
                }
                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.width_1 != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.width_1 == '') {
                            if (value.width_1 == null) {
                                return true;
                            }

                        } else {
                            return value.width_1?.toLowerCase().includes(this.filter.width_1.replace(/\s/g, ""));
                        }
                    });
                }
                if (this.filter != null && this.filter.remarks && this.filter.remarks != null && this.filter.remarks && this.filter.remarks.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        // console.log(value.remarks);

                        if (this.filter.remarks == '(blank)') {
                            return value.remarks == null;
                        } else {
                            return value.remarks?.toLowerCase().includes(this.filter.remarks.replace(/\s/g, ""));
                        }
                    });
                }
                // return filteredInspection;
                const inspection_data = _.chunk(filteredInspection,30);
                this.total_page = inspection_data.length;
                this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
                return inspection_data[this.current_page];
            },

            filteredInspectionDataWithPagination: function () {
                let filteredInspection = this.inspection_data;

                // console.log(this.filter.roll)
                // if (this.filter.roll != null) {
                //     console.log(this.filter.roll.replace(/\s/g, ""))
                // }
                if (this.filter != null && this.filter.roll && this.filter.roll != null && this.filter.roll && this.filter.roll.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter.roll.replace(/\s/g, "")
                            );
                    });
                }
                if (this.filter_sup_roll_no && this.filter_sup_roll_no.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.sup_roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter_sup_roll_no.trim().toLowerCase()
                            );
                    });
                }
                if (this.filter_length_1 && this.filter_length_1.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return parseFloat(value.wash_data[0].length_1) === parseFloat(this.filter_length_1);
                    });
                }
                if (this.filter_width_1 && this.filter_width_1.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return parseFloat(value.wash_data[0].width_1) === parseFloat(this.filter_width_1);
                    });
                }
                if (this.filter_inv_yds && this.filter_inv_yds.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.inv_yds
                            ?.toLowerCase()
                            .includes(
                                this.filter_inv_yds.trim().toLowerCase()
                            );
                    });
                }
                if (this.filter != null && this.filter.shrinkage_group != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.shrinkage_group == '') {
                            if (value.shrinkage_group == null) {
                                return true;
                            }

                        } else {
                            return value.shrinkage_group?.toLowerCase().includes(this.filter.shrinkage_group.replace(/\s/g, ""));
                        }

                    });
                }
                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.shade != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.shade == '') {
                            if (value.shade == null) {
                                return true;
                            }

                        } else {
                            return value.shade?.toLowerCase().includes(this.filter.shade?.toLowerCase().replace(/\s/g, ""));
                        }
                    });
                }
                if (this.filter != null && this.filter.act_width != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.act_width == '') {
                            if (value.act_width == null) {
                                return true;
                            }

                        } else {
                            return value.act_width?.toLowerCase().includes(this.filter.act_width.replace(/\s/g, ""));
                        }
                    });
                }
                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.length_1 != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.length_1 == '') {
                            if (value.length_1 == null) {
                                return true;
                            }

                        } else {
                            return value.length_1?.toLowerCase().includes(this.filter.length_1.replace(/\s/g, ""));
                        }
                    });
                }
                // console.log(this.filter != null && this.filter.shade && this.filter.shade != null && this.filter.shade.trim().length != 0);
                if (this.filter != null && this.filter.width_1 != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.width_1 == '') {
                            if (value.width_1 == null) {
                                return true;
                            }

                        } else {
                            return value.width_1?.toLowerCase().includes(this.filter.width_1.replace(/\s/g, ""));
                        }
                    });
                }

                return filteredInspection;
                // const inspection_data = _.chunk(filteredInspection,30);
                // this.total_page = inspection_data.length;
                // this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
                // return inspection_data[this.current_page];
            },

            checkedCount() {
                return this.inspection_data.filter(roll => roll.checked).length
            }
        },
        watch: {
            checkAllRolls(p, n) {
                // console.log("checked all");
                let filteredInspection = this.attributes.inspection_data;

                // console.log(this.filter.roll)
                // if (this.filter.roll != null) {
                //     console.log(this.filter.roll.replace(/\s/g, ""))
                // }
                if (this.filter != null && this.filter.roll && this.filter.roll != null && this.filter.roll && this.filter.roll.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter.roll.replace(/\s/g, "")
                            );
                    });
                }
                if (this.filter_sup_roll_no && this.filter_sup_roll_no.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.sup_roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter_sup_roll_no.trim().toLowerCase()
                            );
                    });
                }
                if (this.filter_length_1 && this.filter_length_1.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return parseFloat(value.wash_data[0].length_1) === parseFloat(this.filter_length_1);
                    });
                }
                if (this.filter_width_1 && this.filter_width_1.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return parseFloat(value.wash_data[0].width_1) === parseFloat(this.filter_width_1);
                    });
                }
                if (this.filter_inv_yds && this.filter_inv_yds.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        return value.inv_yds
                            ?.toLowerCase()
                            .includes(
                                this.filter_inv_yds.trim().toLowerCase()
                            );
                    });
                }
                if (this.filter != null && this.filter.shrinkage_group != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.shrinkage_group == '') {
                            if (value.shrinkage_group == null) {
                                return true;
                            }

                        } else {
                            return value.shrinkage_group?.toLowerCase().includes(this.filter.shrinkage_group.replace(/\s/g, ""));
                        }

                    });
                }
                if (this.filter != null && this.filter.shade != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.shade == '') {
                            if (value.shade == null) {
                                return true;
                            }

                        } else {
                            return value.shade?.toLowerCase().includes(this.filter.shade?.toLowerCase().replace(/\s/g, ""));
                        }
                    });
                }
                if (this.filter != null && this.filter.act_width != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.act_width == '') {
                            if (value.act_width == null) {
                                return true;
                            }

                        } else {
                            return value.act_width?.toLowerCase().includes(this.filter.act_width.replace(/\s/g, ""));
                        }
                    });
                }
                if (this.filter != null && this.filter.length_1 != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.length_1 == '') {
                            if (value.length_1 == null) {
                                return true;
                            }

                        } else {
                            return value.length_1?.toLowerCase().includes(this.filter.length_1.replace(/\s/g, ""));
                        }
                    });
                }
                if (this.filter != null && this.filter.width_1 != null) {
                    filteredInspection = filteredInspection.filter((value) => {
                        if (this.filter.width_1 == '') {
                            if (value.width_1 == null) {
                                return true;
                            }

                        } else {
                            return value.width_1?.toLowerCase().includes(this.filter.width_1.replace(/\s/g, ""));
                        }
                    });
                }
                if (this.filter != null && this.filter.remarks && this.filter.remarks != null && this.filter.remarks && this.filter.remarks.trim().length != 0) {
                    filteredInspection = filteredInspection.filter((value) => {
                        // console.log(value.remarks);

                        if (this.filter.remarks == '(blank)') {
                            return value.remarks == null;
                        } else {
                            return value.remarks?.toLowerCase().includes(this.filter.remarks.replace(/\s/g, ""));
                        }
                    });
                }

                let filteredRolls = filteredInspection.map(data => {
                    return data.roll_no;
                })
                // console.log(filteredInspection.length, filteredRolls)

                this.inspection_data.map(data => {
                    if (filteredRolls.includes(data.roll_no)) {
                        data.checked = this.checkAllRolls
                    }
                });
            }
        },
        methods: {
            // Download Excel
            async downloadExcel(currentUrl, type = 2) {
                await this.downloadFile(currentUrl, type, 'excel');
            },

            // Download PDF
            async downloadPdf(currentUrl, type = 2) {
                await this.downloadFile(currentUrl, type, 'pdf');
            },

            // Reusable common method
            // async downloadFile(currentUrl, type, fileFormat) {
            //     try {
            //         $.notify("Requesting for download...", "info");
            //         console.log(`Downloading ${fileFormat.toUpperCase()} with type:`, type);

            //         // Parse the long original GET URL
            //         const urlObj = new URL(currentUrl);
            //         const params = new URLSearchParams(urlObj.search);

            //         const search = window.location.search;

            //         // --- Extract unit_id using regex ---
            //         const unitMatch = search.match(/unit_id=([^&]+)/);
            //         const unit_id = unitMatch ? unitMatch[1] : 1;

            //         // Build POST data
            //         const postData = {
            //             unit_id: unit_id || 1,
            //             challan_id: params.getAll('challan_id[]'),
            //             color_id: params.getAll('color_id[]'),
            //             article_id: params.getAll('article_id[]'),
            //             rolls: params.getAll('rolls[]'),
            //             action: 'download',
            //             type: type,
            //             format: fileFormat   // 'excel' or 'pdf'
            //         };

            //         // Make POST request
            //         const response = await axios.post(
            //             urlObj.origin + urlObj.pathname,   // same endpoint as before
            //             postData,
            //             {
            //             responseType: 'blob',            // Important for files
            //             headers: {
            //                 'Content-Type': 'application/json',
            //             }
            //             }
            //         );

            //         // Set file extension and MIME type
            //         let fileExtension = 'xlsx';
            //         let mimeType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

            //         if (fileFormat === 'pdf') {
            //             fileExtension = 'pdf';
            //             mimeType = 'application/pdf';
            //         }

            //         // Create downloadable blob
            //         const blob = new Blob([response.data], { type: mimeType });

            //         const downloadUrl = window.URL.createObjectURL(blob);
            //         const link = document.createElement('a');
            //         link.href = downloadUrl;
            //         link.setAttribute('download', `shade_shrinkage_report_type${type}.${fileExtension}`);
            //         document.body.appendChild(link);
            //         $.notify("Download started!", "success")
            //         link.click();
            //         link.remove();
            //         window.URL.revokeObjectURL(downloadUrl);

            //     } catch (error) {
            //         console.error(`Failed to download ${fileFormat.toUpperCase()}:`, error);
            //         alert(`Failed to download the ${fileFormat.toUpperCase()} file. Please try again.`);
            //     }
            // },
            async downloadFile(currentUrl, type, fileFormat) {
                try {
                    $.notify("Requesting for download...", "info");

                    // ---------------------------------------
                    // 1. Extract the base URL + GET parameters
                    // ---------------------------------------
                    const urlObj = new URL(currentUrl);
                    const params = new URLSearchParams(urlObj.search);

                    // ---------------------------------------
                    // 2. Extract unit_id from REAL browser URL
                    // ---------------------------------------
                    const search = window.location.search;
                    const unitMatch = search.match(/unit_id=([^&]+)/);
                    const unit_id = unitMatch ? unitMatch[1] : 1;

                    // ---------------------------------------
                    // 3. Build POST payload from GET params
                    // ---------------------------------------
                    const postData = {
                        unit_id: unit_id,
                        challan_id: params.getAll("challan_id[]"),
                        color_id: params.getAll("color_id[]"),
                        article_id: params.getAll("article_id[]"),
                        rolls: params.getAll("rolls[]"),
                        action: "download",
                        type: type,
                        format: fileFormat
                    };

                    console.log("POST PAYLOAD:", postData);

                    // ---------------------------------------
                    // 4. Send POST request (expecting file)
                    // ---------------------------------------
                    const response = await axios.post(
                        urlObj.origin + urlObj.pathname,
                        postData,
                        {
                            responseType: "blob",
                            headers: {
                                "Content-Type": "application/json",
                            }
                        }
                    );

                    // ---------------------------------------
                    // 5. Determine MIME type
                    // ---------------------------------------
                    let defaultExtension = fileFormat === "pdf" ? "pdf" : "xlsx";
                    let defaultMime = fileFormat === "pdf"
                        ? "application/pdf"
                        : "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";

                    // ---------------------------------------
                    // 6. Extract filename from Laravel header
                    // ---------------------------------------
                    // let serverFilename = `download.${defaultExtension}`;
                    let cd =
                        response.headers["content-disposition"] ||
                        response.headers["Content-Disposition"] || 
                        response.headers["content-description"]; // fallback if server misconfigured

                    let serverFilename = `download.${defaultExtension}`;

                    if (cd) {
                        let match = cd.match(/filename="?([^"]+)"?/);
                        if (match && match[1]) {
                            serverFilename = match[1];
                        }
                    }

                    // ---------------------------------------
                    // 7. Download file
                    // ---------------------------------------
                    const blob = new Blob([response.data], { type: defaultMime });
                    const downloadUrl = window.URL.createObjectURL(blob);

                    const link = document.createElement("a");
                    link.href = downloadUrl;
                    link.setAttribute("download", serverFilename);

                    document.body.appendChild(link);
                    $.notify("Download started!", "success");
                    link.click();
                    link.remove();

                    window.URL.revokeObjectURL(downloadUrl);

                } catch (error) {
                    console.error("Download error:", error);
                    alert(`Failed to download the ${fileFormat.toUpperCase()} file. Please try again.`);
                }
            },
            openMailDispatchModal() {
                this.isMailModalOpen = true;
            },
            dispatchEmail() {
                if (confirm("Are you sure, you want to dispatch the email?")) {
                    this.sending = true;
                    axios.get(`${this.currentUrl}&action=dispatch-email&type=4`, {
                        params: {
                                'action':'dispatch-email',
                                'type': 4,
                                'measurement_date': this.measurement_date,
                                'is_wash': this.is_wash
                            }
                        })
                        .then(res => {
                            this.sending = false;
                            if (res.status == 200) {
                                this.dispatchCount = parseInt(this.dispatchCount) + 1;
                                $.notify(res.data.message, res.data.status);
                            }

                            this.isMailModalOpen = false;
                        })
                        .catch(err => {
                            this.sending = false;
                            if (err.response.status == 400) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                }
            },
            enableSSInput() {
                if (this.hasBinRollSSBlank) {
                    this.isBinRollSSBlankFieldEnabled = true;
                    let status = "enabled";
                    this.inspection_data.map(item => {
                        // if (item.original_shade == null || item.original_shade.length == 0) {
                            status = item.is_disabled_shade ? 'enabled' : 'disabled';
                            item.is_disabled_shade = !item.is_disabled_shade;
                            // item.is_disabled = item.is_disabled ? 'true' : 'false';
                            // console.log(item.is_disabled);
                        // }
                        if(item.is_disabled){
                            item.is_disabled = false;
                        }else{
                            item.is_disabled = true;
                        }
                        // if (item.original_shrinkage_group == null || item.original_shrinkage_group.length > 0) {
                            // status = item.is_disabled_shrinkage_group ? 'enabled' : 'disabled';
                            item.is_disabled_shrinkage_group = !item.is_disabled_shrinkage_group
                        // }
                        // console.log(item.original_shade == null)
                    });

                    $.notify("Shade and Shrinkage Group Field with blank data " + status + ".", "success")
                }

                // if (this.hasBinRollSS) {
                //     this.isBinRollSSFieldEnabled = true;

                //     let status = "enabled";
                //     this.inspection_data.map(item => {
                //         if (item.original_shade != null && item.original_shade.length > 0) {
                //             status = item.is_disabled_shade ? 'enabled' : 'disabled';
                //             item.is_disabled_shade = !item.is_disabled_shade
                //         }

                //         if (item.original_shrinkage_group != null || item.original_shrinkage_group.length > 0) {
                //             status = item.is_disabled_shrinkage_group ? 'enabled' : 'disabled';
                //             item.is_disabled_shrinkage_group = !item.is_disabled_shrinkage_group
                //         }
                //         // console.log(item.original_shade == null)
                //     });

                //     $.notify("Shade and Shrinkage Group Field with blank data " + status + ".", "success")
                // }
            },

            clearShadeShrinkage() {
                if (confirm("Are you sure you want to clear shade shrinkage?")) {
                    this.inspection_data.map((row) => {
                        // console.log(row)
                        row.shade = ''
                        row.shrinkage_group = ''
                        row.avg_shrinkage_length = ''
                        row.avg_shrinkage_width = ''
                        row.wash_data[0].avg_length = ''
                        row.wash_data[0].avg_width = ''

                        row.wash_data[0].before_wash_length = ''
                        row.wash_data[0].before_wash_width = ''
                        row.wash_data[0].length_1 = ''
                        row.wash_data[0].length_2 = ''
                        row.wash_data[0].length_3 = ''
                        row.wash_data[0].width_1 = ''
                        row.wash_data[0].width_2 = ''
                        row.wash_data[0].width_3 = ''
                        row.wash_data[0].shrinkage_length = ''
                        row.wash_data[0].shrinkage_width = ''
                    });

                    $.notify("Shade shrinkage data has been cleared!", "success");
                }
            },
            closePrint() {
                this.allPrint = false;
            },
            async getRollByColor(color) {
                $('.app-loader').show();
                // console.log(color.value)
                await http.get(`${window.location.href}&active_color=${color.value}`)
                    .then(res => {
                        if (res.status == 200) {
                            // console.log(res.data);
                            this.inspection_data = res.data.inspection_data;
                            this.shrinkage_sheet = res.data.inspection_data[0].shrinkage_sheet;

                            this.shrinkage_group = res.data.shrinkage_group;
                            this.shrinkage_group_data = res.data.shrinkage_group;

                            let number_of_wash = 1

                            res.data.inspection_data.map(d => {
                                if (d.wash_data.length > number_of_wash) {
                                    this.number_of_wash = d.wash_data.length
                                }
                            })
                            // this.gate_in_data = this.data.gate_in_data;

                            this.colorList = res.data.color_tab_title;

                            this.filters = res.data.filters;
                        }
                        $('.app-loader').hide();
                    });
            },

            async filterRolls() {
                // console.log({'filter': this.filter}, $.param({'filter': this.filter}))
                await http.get(`${window.location.href}&=${$.param({'filter': this.filter})}`)
                            .then(res => {
                                if (res.status == 200) {
                                    this.inspection_data = res.data.data
                                    // this.meta = res.data.meta;
                                    // this.links = res.data.links;
                                }
                            })
            },

            async saveShadeShrinkageFile(fileName) {
                alert('s');
                $('.app-loader').show();
                this.shadeShrinkageSavingAttributes.disabledSaveBtn = true;
                await http.post(`store_inventory/inspection/shade-shrinkages/save-as-file?filename=${fileName}&${$.param(this.attributes.file_settings)}`, { inspection_data: this.inspection_data, shrinkage_color: this.shrinkage_color, shrinkage_sheet: this.shrinkage_sheet })
                        .then(res => {
                            $('.app-loader').hide();
                            if (res.status == 201) {
                                this.shadeShrinkageSavingAttributes.disabledSaveBtn = false;
                                this.shadeShrinkageSavingAttributes.download = res.data.downloadable;

                                $.notify(res.data.message, 'success')
                            }
                         })
                        // .catch(err => { console.log(err) })
            },

            changeBulkColor() {
                let inspectionData = Object.values(this.inspection_data);
                this.checkedRolesForBulkAssignColor.forEach(rollId => {
                    let index = inspectionData.findIndex(data => {
                        return data.id == rollId
                    })

                    if (index != -1) {
                        inspectionData[index].aw_clr_id = this.blukColor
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
                        if(!roll.is_disabled && !(this.checkedRolesForBulkAssignColor).includes(roll.id)) {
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
                        if(!roll.is_disabled && !(this.checkedRolesForBulkAssignArticle).includes(roll.id)) {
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

                // Construct query parameters
                const gateInUrlParams = this.attributes.gca.map(item => `gate_in_id[]=${item.gate_in_id}`).join("&");
                const refClrUrlParams = this.attributes.gca.map(item => `ref_clr_id[]=${item.ref_clr_id}`).join("&");
                const artUrlParams = this.attributes.gca.map(item => `art_id[]=${item.art_id}`).join("&");

                axios
                    .get(
                        `/store_inventory/inspection/fabric-inspection-additional-info-get?${gateInUrlParams}&${refClrUrlParams}&${artUrlParams}`,
                        // {
                        //     params: {
                        //         reference_clr_id: this.inspection_data[0].aw_clr_id,
                        //         gate_in_id: this.inspection_data[0].gate_in_id,
                        //         art_id: this.inspection_data[0].art_id
                        //     },
                        // }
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
                const gateInUrlParams = this.attributes.gca.map(item => `gate_in_id[]=${item.gate_in_id}`).join("&");
                const refClrUrlParams = this.attributes.gca.map(item => `ref_clr_id[]=${item.ref_clr_id}`).join("&");
                const artUrlParams = this.attributes.gca.map(item => `art_id[]=${item.art_id}`).join("&");
                axios
                    .post(
                        `/store_inventory/inspection/fabric-inspection-additional-info-update?${gateInUrlParams}&${refClrUrlParams}&${artUrlParams}`,
                        {
                            // gate_in_id: this.inspection_data[0].gate_in_id,
                            // ref_clr_name: this.inspection_data[0].aw_clr_name,
                            // reference_clr_id: this.inspection_data[0].aw_clr_id,
                            // reference_clr_code: this.inspection_data[0].aw_clr_code,
                            // art_id: this.inspection_data[0].art_id,
                            // stl_id: this.inspection_data[0].stl_id,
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
                // console.log('saving');
                // console.log(index);
                Object.values(this.inspection_data).forEach(item => {
                    // console.log(item);
                    if (!item.is_disabled) {
                        item.wash_data[index].before_wash_length = this.common_before_wash_length[index];
                        this.calculate_avg_length(item, index);
                    }
                });
            },
            common_before_wash_width_calc(index) {
                Object.values(this.inspection_data).forEach(item => {
                    if (!item.is_disabled) {
                        item.wash_data[index].before_wash_width = this.common_before_wash_width[index];
                        this.calculate_avg_width(item, index);
                    }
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
                                // challan_no: this.inspection_data[0].challan_no,
                                // gate_in_id: this.inspection_data[0].gate_in_id,
                                // ref_clr_name: this.item.after_clr_group_name,
                                // reference_clr_id: this.inspection_data[0].aw_clr_id,
                                // reference_clr_code: this.item.after_clr_group_code,
                                // stl_id: this.inspection_data[0].stl_id,
                                // art_id: this.inspection_data[0].art_id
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
                            let index = gateIdDetails.findIndex(x => x.art_id == this.inspection_data[0].art_id)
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
                        $.notify('No more focusable row are exist !', 'error');
                    }
                }
            },
            focusNext(event, roll, column) {
                // console.log(event, roll, column, event.target.form)
                const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
                // console.log(inputs)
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
                        $.notify('No more focusable row are exist !', 'error');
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
                        $.notify('No more focusable column are exist !', 'error');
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
                        $.notify('No more focusable column are exist !', 'error');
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
                avg = parseFloat(avg / 3).toFixed(1);
                row.wash_data[index].avg_length = avg;

                let shrinkageGroup = 0;
                shrinkageGroup = (((parseFloat(avg) - parseFloat(row.wash_data[index].before_wash_length ? row.wash_data[index].before_wash_length : 0)) / parseFloat(row.wash_data[index].before_wash_length ? row.wash_data[index].before_wash_length : 0)) * 100);
                row.wash_data[index].shrinkage_length = parseFloat(shrinkageGroup).toFixed(1) + ' %';

                let avg_shrinkage_length = 0;
                Object.values(row.wash_data).forEach(val => {
                    avg_shrinkage_length += parseFloat(val.shrinkage_length || 0);
                });
                row.avg_shrinkage_length = parseFloat(avg_shrinkage_length / this.number_of_wash).toFixed(1) + ' %';
                this.calculate_shrinkage_group(row);
            },
            width_1_input(row, index) {
                row.wash_data[index].width_2 = row.wash_data[index].width_3 = row.wash_data[index].width_1;
                this.calculate_avg_width(row, index);
            },
            calculate_avg_width(row, index) {
                let avg = 0;
                avg = parseFloat(row.wash_data[index].width_1 ? row.wash_data[index].width_1 : 0) + parseFloat(row.wash_data[index].width_2 ? row.wash_data[index].width_2 : 0) + parseFloat(row.wash_data[index].width_3 ? row.wash_data[index].width_3 : 0);
                avg = parseFloat(avg / 3).toFixed(1);
                row.wash_data[index].avg_width = avg;

                let shrinkageGroup = 0;
                shrinkageGroup = (((parseFloat(avg) - parseFloat(row.wash_data[index].before_wash_width ? row.wash_data[index].before_wash_width : 0)) / parseFloat(row.wash_data[index].before_wash_width ? row.wash_data[index].before_wash_width : 0)) * 100);
                row.wash_data[index].shrinkage_width = parseFloat(shrinkageGroup).toFixed(1) + ' %';

                let avg_shrinkage_width = 0;
                Object.values(row.wash_data).forEach(val => {
                    avg_shrinkage_width += parseFloat(val.shrinkage_width || 0);
                });
                row.avg_shrinkage_width = parseFloat(avg_shrinkage_width / this.number_of_wash).toFixed(1) + ' %';
                this.calculate_shrinkage_group(row);
            },
            calculate_shrinkage_group(row) {
                // console.log('shrinkage', row)
                if (row.avg_shrinkage_length != null && row.avg_shrinkage_width != null) {
                    let avg_shrinkage_length = parseFloat(row.avg_shrinkage_length);
                    let avg_shrinkage_width = parseFloat(row.avg_shrinkage_width);

                    // let shrinkage_group;
                    // if (this.number_of_wash == 1) {
                    //     shrinkage_group = Object.values(this.shrinkage_group).filter(stage => stage.stage == "one");
                    // } else {
                    //     shrinkage_group = Object.values(this.shrinkage_group).filter(stage => stage.stage == "many");
                    // }
                    let filteredShrinkageGroup = Object.values(this.shrinkage_group).filter(stage =>
                        this.number_of_wash == 1 ? stage.stage == "one" : stage.stage == "many"
                    );
// console.log(filteredShrinkageGroup.length)

                    if (this.inspection_data.length > 0) {
                        const buyer = this.inspection_data[0].b_id;
                        const shrinkage_sheet = this.shrinkage_sheet;

                        if((buyer == '68' || buyer == '44' || buyer == '206' || buyer == '218') && shrinkage_sheet == '1'){
                            let _buyer = '68';
                            // console.log('bi-stretch');
                            filteredShrinkageGroup = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == _buyer);
                        } else {
                            // console.log('all cotton');
                            filteredShrinkageGroup = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "0");
                        }
                    }
                    // console.log(this.shrinkage_sheet)

                    // if(this.inspection_data.length > 0 && buyer == '68' && shrinkage_sheet == '1'){
                    //     console.log('bi-stretch');
                    //     this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "68");
                    // } else {
                    //     console.log('all cotton');
                    //     this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "0");
                    // }
                    // console.log("length: " + filteredShrinkageGroup.length)
                    // console.log(filteredShrinkageGroup)
                    // console.log(shrinkage_group);
                    /*if(this.item.b_id == '68' && this.item.shrinkage_sheet == '1'){
                        shrinkage_group = Object.values(shrinkage_group).filter(stage => stage.buyer_id == "68");
                    }else{
                        shrinkage_group = Object.values(shrinkage_group).filter(stage => stage.buyer_id == "0");
                    }*/
                    // console.log(shrinkage_group);
                    // console.log(avg_shrinkage_length,avg_shrinkage_width,shrinkage_group);
                    row.shrinkage_group = null;
                    Object.values(filteredShrinkageGroup).forEach(val => {
                        if (((val.min_length_percentage <= avg_shrinkage_length && val.max_length_percentage >= avg_shrinkage_length) || (val.max_length_percentage <= avg_shrinkage_length && val.min_length_percentage >= avg_shrinkage_length)) && ((val.min_width_percentage <= avg_shrinkage_width && val.max_width_percentage >= avg_shrinkage_width) || (val.max_width_percentage <= avg_shrinkage_width && val.min_width_percentage >= avg_shrinkage_width))) {
                            row.shrinkage_group = val.group;
                            // console.log(val.group);
                        }
                    });
                }
            },
            save(event) {

                // console.log('saving');
                $(".app-loader").show();
                event.preventDefault();
                let self = this;
                let counter = 0;
                // Object.values(self.inspection_data).forEach((item) => {
                //     if (!item.order_id) {
                //         counter++;
                //     }
                // });
                if (parseInt(this.inspection_data[0].unit_id) == 2 && this.inspection_data[0].wash_data.length > 1) {
                    $.notify("You can not save multiple wash data.", "error");
                    $(".app-loader").hide();
                    counter = 1;
                }
                // console.log(parseInt(this.inspection_data[0].unit_id) == 2, this.inspection_data[0].wash_data.length > 1)
                // // counter = 1;
                if (counter === 0) {

                    self.btnLoader = true;
                    http.post("/store_inventory/inspection/shade-shrinkages/save-shade-shrinkage", { inspection_data: this.inspection_data, shrinkage_sheet: this.shrinkage_sheet,shrinkage_color: this.shrinkage_color })
                        .then(function (response) {
                            $(".app-loader").hide();
                            $.notify(response.data.message, response.data.type);
                            self.btnLoader = false;
                            // self.$emit('hideModal');
                            if (response.data.type === "success") {
                                setTimeout(function () {
                                    window.location.reload();
                                }, 700);
                            }
                        })
                        .catch(err => {
                            $(".app-loader").hide();
                            self.btnLoader = false;
                        });

                }
                //  else {
                //     $(".app-loader").hide();
                //     $.notify('Please select order', 'error');
                // }

            },
            filterShrinkageGroup(type) {
                console.log(this.shrinkage_sheet);
                if(this.inspection_data.length > 0 && (this.inspection_data[0].b_id == '68' || this.inspection_data[0].b_id == '44') && this.shrinkage_sheet == '1') {
                    let _buyer = '68';
                    this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == _buyer);
                } else {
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
            shrinkageColorGroupOnChange(){
                //
            },
            printSlipSingle(roll_no, roll, color) {
                let clr = color[0];

                if (color[2].length > 0) {
                    clr += ' (' + color[2] + ')';
                }
                this.printDialogSingle = false;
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
                    this.slip_data.color = clr;
                    this.slip_data.gate_in_data = Object.assign({}, this.gate_in_data);
                    // console.log(this.slip_data);
                    // console.log(this.slip_data, roll);
                    this.printDialogSingle = true;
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
        }
    }
</script>

<style scoped>
    /* .vs__dropdown-option {
        color: black !important;
    } */

    .table th {
        padding: 10px;
        vertical-align: middle;
    }

    .table th, .table td {
        padding: 2px;
    }

    .table td input[type="text"] {
        border-radius: 4px;
    }


    #vs2__listbox .vs__dropdown-menu {
        padding-left: 0px !important;
    }

    /* .v-overlay.v-overlay--active.theme--dark {
        z-index: 1021;
    } */

    .bell {
        display:block;
        width: 40px;
        height: 40px;
        font-size: 27px;
        /* margin:50px auto 0; */
        color: inherit;
        -webkit-animation: ring 4s .7s ease-in-out infinite;
        -webkit-transform-origin: 50% 4px;
        -moz-animation: ring 4s .7s ease-in-out infinite;
        -moz-transform-origin: 50% 4px;
        animation: ring 4s .7s ease-in-out infinite;
        transform-origin: 50% 4px;
    }

    @-webkit-keyframes ring {
        0% { -webkit-transform: rotateZ(0); }
        1% { -webkit-transform: rotateZ(30deg); }
        3% { -webkit-transform: rotateZ(-28deg); }
        5% { -webkit-transform: rotateZ(34deg); }
        7% { -webkit-transform: rotateZ(-32deg); }
        9% { -webkit-transform: rotateZ(30deg); }
        11% { -webkit-transform: rotateZ(-28deg); }
        13% { -webkit-transform: rotateZ(26deg); }
        15% { -webkit-transform: rotateZ(-24deg); }
        17% { -webkit-transform: rotateZ(22deg); }
        19% { -webkit-transform: rotateZ(-20deg); }
        21% { -webkit-transform: rotateZ(18deg); }
        23% { -webkit-transform: rotateZ(-16deg); }
        25% { -webkit-transform: rotateZ(14deg); }
        27% { -webkit-transform: rotateZ(-12deg); }
        29% { -webkit-transform: rotateZ(10deg); }
        31% { -webkit-transform: rotateZ(-8deg); }
        33% { -webkit-transform: rotateZ(6deg); }
        35% { -webkit-transform: rotateZ(-4deg); }
        37% { -webkit-transform: rotateZ(2deg); }
        39% { -webkit-transform: rotateZ(-1deg); }
        41% { -webkit-transform: rotateZ(1deg); }

        43% { -webkit-transform: rotateZ(0); }
        100% { -webkit-transform: rotateZ(0); }
    }

    @-moz-keyframes ring {
        0% { -moz-transform: rotate(0); }
        1% { -moz-transform: rotate(30deg); }
        3% { -moz-transform: rotate(-28deg); }
        5% { -moz-transform: rotate(34deg); }
        7% { -moz-transform: rotate(-32deg); }
        9% { -moz-transform: rotate(30deg); }
        11% { -moz-transform: rotate(-28deg); }
        13% { -moz-transform: rotate(26deg); }
        15% { -moz-transform: rotate(-24deg); }
        17% { -moz-transform: rotate(22deg); }
        19% { -moz-transform: rotate(-20deg); }
        21% { -moz-transform: rotate(18deg); }
        23% { -moz-transform: rotate(-16deg); }
        25% { -moz-transform: rotate(14deg); }
        27% { -moz-transform: rotate(-12deg); }
        29% { -moz-transform: rotate(10deg); }
        31% { -moz-transform: rotate(-8deg); }
        33% { -moz-transform: rotate(6deg); }
        35% { -moz-transform: rotate(-4deg); }
        37% { -moz-transform: rotate(2deg); }
        39% { -moz-transform: rotate(-1deg); }
        41% { -moz-transform: rotate(1deg); }

        43% { -moz-transform: rotate(0); }
        100% { -moz-transform: rotate(0); }
    }

    @keyframes ring {
        0% { transform: rotate(0); }
        1% { transform: rotate(30deg); }
        3% { transform: rotate(-28deg); }
        5% { transform: rotate(34deg); }
        7% { transform: rotate(-32deg); }
        9% { transform: rotate(30deg); }
        11% { transform: rotate(-28deg); }
        13% { transform: rotate(26deg); }
        15% { transform: rotate(-24deg); }
        17% { transform: rotate(22deg); }
        19% { transform: rotate(-20deg); }
        21% { transform: rotate(18deg); }
        23% { transform: rotate(-16deg); }
        25% { transform: rotate(14deg); }
        27% { transform: rotate(-12deg); }
        29% { transform: rotate(10deg); }
        31% { transform: rotate(-8deg); }
        33% { transform: rotate(6deg); }
        35% { transform: rotate(-4deg); }
        37% { transform: rotate(2deg); }
        39% { transform: rotate(-1deg); }
        41% { transform: rotate(1deg); }

        43% { transform: rotate(0); }
        100% { transform: rotate(0); }
    }
</style>
