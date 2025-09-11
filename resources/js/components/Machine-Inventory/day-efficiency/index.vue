<template>
    <div>
        <button 
            type="button" 
            class="btn btn-sm btn-info" 
            style="position: absolute; right: 180px; top: 90px; cursor: pointer; z-index: 1;" 
            v-if="dataMode == 'generated' && generatedData.values.length > 0 && canAny(['Save Day Efficiency Data', 'Update Day Efficiency Data']) && displaySaveDataBtn" 
            @click="openSnapshotModal()">
            <i class="las la-save"></i> 
            Saved Data
        </button>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col pb-0">
                        <span class="header-title">Day Efficiency</span>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id" :filterable="true"
                                :options="Object.values(data.units)" id="unit" placeholder="Type to search unit ...">
                            </v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required">
                            <input type="date" v-model="fields.production_date" class="form-control" id="incentive-date"
                                required />
                            <label for="incentive-date">Production Date</label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.shift_id" label="label"
                                :reduce="item => item.value" :filterable="true"
                                :options="[{value: 1, label: 'Day'}, {value: 2, label: 'Night'}]" id="shift" placeholder="Select a Shift">
                            </v-select>
                            <label for="shift">Shift</label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group text-center" v-if="dataMode == 'snapshot' && snapshotData.details.length > 0 && canAny(['Update Day Efficiency Data'])">
                            <button type="button" class="btn btn-sm btn-info" @click="getListData(true)">
                                <i class="fa fa-cogs" aria-hidden="true"></i>
                                Regenerate
                            </button>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-sm btn-success" @click="getListData()">
                                <i class="fa fa-cogs" aria-hidden="true"></i>
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel panel-info">
            <div class="panel-body" style="overflow-x: auto;">
                <div v-if="loading" style="position: relative; width: 100%; height: 400px;">
                    <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
                        <div id="container-loader">
                            <div id="one"></div>
                            <div id="two"></div>
                            <div id="three"></div>
                        </div>
                        <div id="four"></div>
                        <div id="five"></div>
                        <div id="six"></div>
                        <div id="seven"></div>
                    </div>
                </div>
                <template v-else>
                    <div class="row" :class="dataMode == 'snapshot' ? 'snaphost-by-bg' : ''">
                        <div class="col-4">
                            <div class="btn-group column-hide-show" role="group" v-if="dataMode == 'generated'">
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
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in availableColumn" :key="column_index" style="padding-bottom: 0px; padding-top: 3px">
                                                <h6 :style="column.isDisabled ? 'text-decoration: line-through;' : ''">{{ column.name }}</h6>
                                                <div
                                                    class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" :disabled="column.isDisabled">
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
                        <template v-if="dataMode == 'snapshot'">
                            <div class="col-4">
                                <p style="text-align: center;">
                                    <b>Unit : {{ snapshotData.unit }}</b>
                                </p>
                                <p style="text-align: center;">
                                    <b>Date : {{ snapshotData.report_date }}</b>
                                </p>
                                <p class="text-center" v-show="false">Saved @: {{ snapshotData.saved_at }}</p>
                            </div>
                        </template>
                        <template v-else-if="dataMode == 'generated'">
                            <div class="col-4">
                                <p style="text-align: center;">
                                    <b>Unit : {{ generatedData.unit_name }}</b>
                                </p>
                                <p style="text-align: center;">
                                    <b>Date : {{ generatedData.production_date }}</b>
                                </p>
                            </div>
                        </template>
                        <template v-else>
                            <div class="col-4">
                                <p style="text-align: center;">
                                    <b>Unit : {{ input_field.unit_name }}</b>
                                </p>
                                <p style="text-align: center;">
                                    <b>Date : {{ input_field.production_date }}</b>
                                </p>
                            </div>
                        </template>
                        
                        <div class="col-4">
                            <div class="d-flex flex-row-reverse bd-highlight w-100">
                                <div class="bd-highlight">
                                    <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                    <!-- <a type="button" class="btn btn-success btn-sm"
                                        :href="'/ind_eng/day_efficiency_excel_data/' + fields.unit_id + '/' + fields.production_date"
                                        tabindex="0" style="color: white;" target="_blank" >
                                        <i class="fa fa-file-excel-o"></i>
                                    </a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <template v-if="dataMode == 'snapshot'">
                        <div class="col">
                            <SnapshotTable :data="snapshotData.details" :meta="{unit: snapshotData.unit, report_date: snapshotData.report_date, saved_at: snapshotData.saved_at, saved_by: snapshotData.saved_by}"></SnapshotTable>
                        </div>
                    </template>
                    <template v-else-if="dataMode == 'generated'">
                        <div class="table-responsive" style="height: calc(100vh - 250px) !important; " id="printArea">
                            <table class="table table-hover table-bordered table-sm day_efficiency_table" border="1">
                                <thead>
                                    <tr class="main_header_top" style="text-align: center;">
                                        <th scope="col" class="t_head" colspan="6" style="display: block;">Order Details</th>
                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Buyer')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product Category')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible||(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">
                                            Order Details
                                        </th>
                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'FOB')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible || (availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible||(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible">
                                            SMV
                                        </th>
                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Plan MP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan WH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible||(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible||(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible||(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">
                                            Plan
                                        </th>
                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'MO')).isVisible) + Number((availableColumn.find(({ name }) => name === 'HP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'IM')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible||(availableColumn.find(({ name }) => name === 'HP')).isVisible||(availableColumn.find(({ name }) => name === 'IM')).isVisible||(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible||(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                            Total Worker Present
                                        </th>
                                        <th scope="col" class="t_head"
                                        :colspan="
                                        Number((availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'WIP')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Running Days')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Day SAH')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible)
                                        "
                                            v-if="
                                                (availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'WIP')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Running Days')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible
                                                ">
                                            Productivity & Efficiency
                                        </th>
                                        <th scope="col" class="t_head"
                                        :colspan="
                                        Number((availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible)
                                        + Number((availableColumn.find(({ name }) => name === 'Remarks')).isVisible)
                                        " v-if="
                                                (availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible
                                                ||(availableColumn.find(({ name }) => name === 'Remarks')).isVisible
                                                "
                                        >Budgeted Profit/ Loss</th>
                                        <th scope="col" class="t_head">&nbsp;</th>
                                    </tr>
                                    <tr class="sticky-top sub_header" style="text-align: center;">
                                        <th scope="col" class="t_head" style="width: 50px !important; display: inline-block;">Floor</th>
                                        <th scope="col" class="t_head" style="width: 50px !important; display: inline-block; white-space: nowrap;">Line</th>
                                        <th scope="col" class="t_head" style="width: 250px !important; display: inline-block; white-space: nowrap;">Order No/Style</th>
                                        <th scope="col" class="t_head" style="width: 105px !important; display: inline-block; white-space: nowrap;">MBM Order No.</th>
                                        <th scope="col" class="t_head" style="width: 100px !important; display: inline-block; white-space: nowrap;">PO NO</th>
                                        <th scope="col" class="t_head" style="width: 190px; display: inline-block;">Color</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible" style=" white-space: nowrap;">Buyer</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">Product Category</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">FOB</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">Costing SMV</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Calculation">Sewing SMV</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">Plan MP</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">Plan Target</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">Plan WH</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible">Plan Man Hour</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">Plan SAH</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible">Costing SAH</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">Plan SAH</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">Plan Target Effi %</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">Plan Target Effi %</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">Precost CM ($)</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">MO</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">HP</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">IM</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">Total Manpower</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">Plan Vs Present MP</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">Day Working Hour</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">Input Qty (Pcs)</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">Total Output Qty (Pcs)</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">WIP</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">Sewing Start Date</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">Running Days</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">Man Hours Per(PO)</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">Total Day Man Hour</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">Day SAH</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">Efficiency %</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">Line Efficiency %</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">CPM ($)</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible">Line Cost as per CPM</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible">Line Earn as per CM</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible">Profit/Loss</th>
                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="generatedData.values.length == 0">
                                        <td colspan="36">No Data Found!</td>
                                    </tr>
                                    <template v-else>
                                        <template v-if="generatedData.values.length">
                                            <template v-for="(line_data, lk) in generatedData.values">
                                                <template v-for="(item, pk) in line_data">
                                                    <tr v-if="pk == 0" class="body_part" style="text-align: center;" :key="`${lk}_${pk}`">
                                                        <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                            {{ item.hr_floor_name }}
                                                        </th>
                                                        <th style="width: 50px; display: inline-block;" class="t_body">
                                                            {{ item.hr_line_name }}
                                                        </th>
                                                        <th style="width: 250px; display: inline-block;" class="t_body" v-html="item.stl_no"></th>
                                                        <th style="width: 105px; display: inline-block;" class="t_body">{{ item.order_code }}</th>
                                                        <th style="width: 100px; display: inline-block; min-height: 32px;" class="t_body"><span v-if="item._serial == 2" style="color: red;">*</span> {{ item.po_no }}</th>
                                                        <th style="width: 190px; display: inline-block; text-wrap: initial;" class="t_body">{{ item.color_name }}</th>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                        <td
                                                            style="font-weight: 700;"
                                                            :style="item._serial == 1 ? 'cursor: pointer; color: rgb(13, 181, 200)' : 'color: black;'"
                                                            class="t_body"
                                                            v-if="availableColumn.find(({ name }) => name === 'Sewing SMV')?.isVisible"
                                                            data-name="Production SMV | Sewing SMV | Calculation"
                                                            @click="item._serial == 1 && openSMVModal(item)"
                                                        >
                                                            {{ Number(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                        </td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">{{ numberFormat(item.number_worker, 0, '.', ',') }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">{{ item.hour }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" :data-number-of-worker="item.number_worker">
                                                            {{ item.plan_man_w_h }}
                                                        </td>
                                                        <!-- <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">
                                                            {{ item.costing_sah }}
                                                        </td> -->
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible">
                                                            {{ item.costing_sah }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                                            {{ item.plan_sah }}
                                                        </td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                            {{ item.plan_efficiency??0 + '%' }}
                                                        </td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">
                                                            {{ item.plan_target_efficiency??0 + '%' }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ parseFloat(item.cm) > 0 ? item.cm : 0 }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">{{ item.mo }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">{{ item.helper }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">{{ item.iron_man }}</td>
                                                        <td class="t_body" :rowspan="line_data.length" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">
                                                            <b>
                                                                {{
                                                                    (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                                        parseFloat(item.total_man_power))

                                                                }}
                                                            </b>
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                                            {{ item.plan_vs_present_manpower }}
                                                        </td>
                                                        <td class="t_body" :rowspan="line_data.length" :data-day-working-hour-centicimal="item.day_working_hour_centicimal" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                                            <b>
                                                                {{ floating2Point(parseFloat(item.day_working_hour??0)) }}
                                                            </b>
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                            {{ numberFormat(item.wip, 0, '.', ',') }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                        <td class="t_body"  v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ numberFormat(item.single_item_man_hrs), 2, '.', ','}}</td>
                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible"><b>{{ item.total_man_hrs }}</b></td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                                            {{ item.sah }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                                            {{ item.efficiency_percentage??0 }}%
                                                        </td>

                                                        <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                                            <b>{{ item.line_achieve_efficiency??0 }}%</b>
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                            {{ item.cpm }}
                                                        </td>
                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                                            class="t_body"
                                                            data-formula="day man hrs * cpm * 60"
                                                            :data-cpm="item.cpm"
                                                            :data-day-man-hrs="item.single_item_man_hrs">
                                                            
                                                            {{ item.line_cost_as_per_cm??'-' }}
                                                        </td>

                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                                            class="t_body"
                                                            data-formula="total production * plan cm"
                                                            :data-total-production="item.out_d_p_prod_qty"
                                                            :data-plan-cm="item.cm">
                                                            
                                                            {{ item.line_earn_as_per_cm??'-' }}
                                                        </td>

                                                        <td class="t_body"
                                                            v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                                            :style="`background: ${item.profit_loss} < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                                            
                                                            {{ item.profit_loss??'-' }}
                                                        </td>
                                                        <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                            item.remarks }}</td>
                                                    </tr>
                                                    <tr v-else class="body_part" style="text-align: center;">
                                                        <th class="t_body" scope="row" style="width: 50px; display: inline-block;">
                                                            {{ item.hr_floor_name }}
                                                        </th>
                                                        <th class="t_body" style="width: 50px; display: inline-block;">
                                                            {{ item.hr_line_name }}
                                                        </th>
                                                        <th class="t_body" style="width: 250px; display: inline-block;" v-html="item.stl_no"></th>
                                                        <th class="t_body" style="width: 105px; display: inline-block;">{{ item.order_code }}</th>
                                                        <th class="t_body" style="width: 100px; display: inline-block; min-height: 32px;"><span v-if="item._serial == 2" style="color: red;">*</span> {{ item.po_no }}</th>
                                                        <th class="t_body" style="width: 190px; display: inline-block; text-wrap: initial;">{{ item.color_name }}</th>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                        <td
                                                            style="font-weight: 700;"
                                                            :style="item._serial == 1 ? 'cursor: pointer; color: rgb(13, 181, 200)' : 'color: black;'"
                                                            class="t_body"
                                                            v-if="availableColumn.find(({ name }) => name === 'Sewing SMV')?.isVisible"
                                                            data-name="Production SMV | Sewing SMV | Calculation"
                                                            @click="item._serial == 1 && openSMVModal(item)"
                                                        >
                                                            {{ Number(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                        </td>

                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                                            {{ item.plan_sah }}
                                                        </td>
                                                        
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ parseFloat(item.cm) > 0 ? item.cm : 0 }}</td>
                                                        
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                                            {{ item.plan_vs_present_manpower }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                            {{ numberFormat(item.wip, 0, '.', ',') }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ numberFormat(item.single_item_man_hrs, 2, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                                            {{ item.sah }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                                            {{ item.efficiency_percentage??0 }}%
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                            {{ numberFormat(item.cpm, 2, '.', ',') }}
                                                        </td>

                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                                            class="t_body"
                                                            data-formula="day man hrs * cpm * 60"
                                                            :data-cpm="item.cpm"
                                                            :data-day-man-hrs="item.single_item_man_hrs">
                                                            
                                                            {{ item.line_cost_as_per_cm??'-' }}
                                                        </td>

                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                                            class="t_body"
                                                            data-formula="total production * plan cm"
                                                            :data-total-production="item.out_d_p_prod_qty"
                                                            :data-plan-cm="item.cm">
                                                            {{ item.line_earn_as_per_cm??'-' }}
                                                        </td>

                                                        <td class="t_body"
                                                            v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                                            :style="`background: ${(item.out_d_p_prod_qty * item.cm - item.single_item_man_hrs * item.cpm * 60).toFixed(2) < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                                            {{ item.profit_loss??'-' }}
                                                        </td>


                                                        <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                            item.remarks }}</td>
                                                    </tr>
                                                </template>
                                                
                                            </template>

                                            <tr v-if="generatedData.values.length" style="font-weight: 700; background: cornsilk; top: 32px; text-align: center;" class="body_part sticky-top sub_header">
                                                <th scope="row" style="width: 745px; display: inline-block; text-align: left;" class="t_body">Total</th>
                                                <td :colspan="isDownload ? '8' : '3'">&nbsp;</td>
                                                <td v-text="generatedData.summary.stl_smv"></td>
                                                <td v-text="generatedData.summary.production_smv"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible" v-text="totalNumberWorker2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible" v-text="numberFormat(generatedData.summary.plan_target_from_plan, 0, '.', ',')"></td>
                                                <!-- <td v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible" v-text="totalPlanTarget2(generatedData.values)"></td> -->
                                                <td v-text=""></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" v-text="totalPlanManHrs2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible" v-text="generatedData.summary.costing_sah"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible" v-text="_totalPlanSah2(generatedData.values)"></td>
                                                <!-- <td v-text="totalPlanEfficiency2(new_format.data) + '%'"></td> -->
                                                <td v-text="generatedData.summary.plan_efficiency + '%'"></td>
                                                <td v-text="totalCM2(generatedData.values)"></td>
                                                <td v-text="totalMO2(generatedData.values)"></td>
                                                <td v-text="totalHP2(generatedData.values)"></td>
                                                <td v-text="totalIM2(generatedData.values)"></td>
                                                <td v-text="totalManPower2(generatedData.values)"></td>
                                                <td v-text="totalPlanVsPresentManPower2(generatedData.values)"></td>
                                                <td title="hh:mm" v-text="totalDayWorkingHrs2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible" v-text="totalInputQty2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible" v-text="totalOutputQty2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible" v-text="totalWip2(generatedData.values)"></td>
                                                <td colspan="2"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible" v-text="totalDaySah2(generatedData.values)"></td>
                                                <td v-text="unitEfficiency2(generatedData.values)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Calculate based on only defined man hours row greater than 0"></td>
                                                <td v-text="unitAvgEfficiency2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">-</td>
                                                <!-- <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible" v-text="totalLineCostPerCpm2(generatedData.values)"></td> -->
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible" :title="'total day man hrs * cpm * 60 = '+totalDayManHour2(generatedData.values, false) +'*'+ '0.04' + '*' + '60'" :data-left-operand="totalDayManHour2(generatedData.values, false) +'*'+ generatedData.values[0][0].cpm + '*' + '60'" v-text="numberFormat(totalDayManHour2(generatedData.values, false) * generatedData.values[0][0].cpm * 60, 2, '.', ',')"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible" v-text="totalLineEarnPerCpm2(generatedData.values)"></td>
                                                <td v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" v-text="numberFormat(totalLineEarnPerCpm2(generatedData.values, false) - (totalDayManHour2(generatedData.values, false) * generatedData.values[0][0].cpm * 60), 2, '.', ',')"></td>
                                            </tr>
                                        </template>
                                        
                                    </template>

                                </tbody>
                            </table>
                        </div>
                        
                    </template>
                    <div v-else class="table-responsive" style="height: calc(100vh - 250px) !important; " id="printArea">
                        <table class="table table-hover table-bordered table-sm day_efficiency_table" border="1">
                            <thead>
                                <tr class="main_header_top" style="text-align: center;">
                                    <th scope="col" class="t_head" colspan="6" style="display: block;">Order Details</th>
                                    <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Buyer')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product Category')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible||(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">
                                        Order Details
                                    </th>
                                    <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'FOB')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible || (availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible||(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible">
                                        SMV
                                    </th>
                                    <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Plan MP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan WH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible||(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible||(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible||(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible||(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">
                                        Plan
                                    </th>
                                    <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'MO')).isVisible) + Number((availableColumn.find(({ name }) => name === 'HP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'IM')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible||(availableColumn.find(({ name }) => name === 'HP')).isVisible||(availableColumn.find(({ name }) => name === 'IM')).isVisible||(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible||(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                        Total Worker Present
                                    </th>
                                    <th scope="col" class="t_head"
                                    :colspan="
                                    Number((availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'WIP')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Running Days')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Day SAH')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible)
                                    "
                                        v-if="
                                            (availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'WIP')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Running Days')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible
                                            ">
                                        Productivity & Efficiency
                                    </th>
                                    <th scope="col" class="t_head"
                                    :colspan="
                                    Number((availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible)
                                    + Number((availableColumn.find(({ name }) => name === 'Remarks')).isVisible)
                                    " v-if="
                                            (availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible
                                            ||(availableColumn.find(({ name }) => name === 'Remarks')).isVisible
                                            "
                                    >Budgeted Profit/ Loss</th>
                                    <th scope="col" class="t_head">&nbsp;</th>
                                </tr>
                                <tr class="sticky-top sub_header" style="text-align: center;">
                                    <th scope="col" class="t_head" style="width: 50px !important; display: inline-block;">Floor</th>
                                    <th scope="col" class="t_head" style="width: 50px !important; display: inline-block; white-space: nowrap;">Line</th>
                                    <th scope="col" class="t_head" style="width: 250px !important; display: inline-block; white-space: nowrap;">Order No/Style</th>
                                    <th scope="col" class="t_head" style="width: 105px !important; display: inline-block; white-space: nowrap;">MBM Order No.</th>
                                    <th scope="col" class="t_head" style="width: 100px !important; display: inline-block; white-space: nowrap;">PO NO</th>
                                    <th scope="col" class="t_head" style="width: 190px; display: inline-block;">Color</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible" style="white-space: nowrap;">Buyer</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">Product Category</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">FOB</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">Costing SMV</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Calculation">Sewing SMV</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">Plan MP</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">Plan Target</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">Plan WH</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible">Plan Man Hour</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">Plan SAH</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible">Costing SAH</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">Plan SAH</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">Plan Target Effi %</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">Plan Target Effi %</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">Precost CM ($)</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">MO</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">HP</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">IM</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">Total Manpower</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">Plan Vs Present MP</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">Day Working Hour</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">Input Qty (Pcs)</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">Total Output Qty (Pcs)</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">WIP</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">Sewing Start Date</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">Running Days</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">Man Hours Per(PO)</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">Total Day Man Hour</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">Day SAH</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">Efficiency %</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">Line Efficiency %</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">CPM ($)</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible">Line Cost as per CPM</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible">Line Earn as per CM</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible">Profit/Loss</th>
                                    <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="input_field.data.length == 0">
                                    <td colspan="36">No Data Found!</td>
                                </tr>
                                <template v-else>
                                    <template v-if="new_format.data.length">
                                        <template v-for="(line_data, lk) in new_format.data">
                                            <template v-for="(item, pk) in line_data">
                                                <tr v-if="pk == 0" class="body_part" style="text-align: center;" :key="`${lk}_${pk}`">
                                                    <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                        {{ item.hr_floor_name }}
                                                    </th>
                                                    <th style="width: 50px; display: inline-block;" class="t_body">
                                                        {{ item.hr_line_name }}
                                                    </th>
                                                    <th style="width: 250px; display: inline-block;" class="t_body" v-html="item.stl_no"></th>
                                                    <th style="width: 105px; display: inline-block;" class="t_body">{{ item.order_code }}</th>
                                                    <th style="width: 100px; display: inline-block; min-height: 32px;" class="t_body"><span v-if="item._serial == 2" style="color: red;">*</span> {{ item.po_no }}</th>
                                                    <th style="width: 190px; display: inline-block; text-wrap: initial;" class="t_body">{{ item.color_name }}</th>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                    <td
                                                        style="font-weight: 700;"
                                                        :style="item._serial == 1 ? 'cursor: pointer; color: rgb(13, 181, 200)' : 'color: black;'"
                                                        class="t_body"
                                                        v-if="availableColumn.find(({ name }) => name === 'Sewing SMV')?.isVisible"
                                                        data-name="Production SMV | Sewing SMV | Calculation"
                                                        @click="item._serial == 1 && openSMVModal(item)"
                                                    >
                                                        {{ Number(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                    </td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">{{ numberFormat(item.number_worker, 0, '.', ',') }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">{{ item.hour }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" :data-number-of-worker="item.number_worker">
                                                        {{ item.plan_man_w_h }}
                                                    </td>
                                                    <!-- <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">
                                                        {{ item.costing_sah }}
                                                    </td> -->
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible">
                                                        {{ item.costing_sah }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                                        {{ item.plan_sah }}
                                                    </td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                        {{ item.plan_efficiency??0 + '%' }}
                                                    </td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">
                                                        {{ item.plan_target_efficiency??0 + '%' }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ parseFloat(item.cm) > 0 ? item.cm : 0 }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">{{ item.mo }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">{{ item.helper }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">{{ item.iron_man }}</td>
                                                    <td class="t_body" :rowspan="line_data.length" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">
                                                        <b>
                                                            {{
                                                                (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                                    parseFloat(item.total_man_power))

                                                            }}
                                                        </b>
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                                        {{ item.plan_vs_present_manpower }}
                                                    </td>
                                                    <td class="t_body" :rowspan="line_data.length" :data-day-working-hour-centicimal="item.day_working_hour_centicimal" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                                        <b>
                                                            {{ floating2Point(parseFloat(item.day_working_hour??0)) }}
                                                        </b>
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                        {{ numberFormat(item.wip, 0, '.', ',') }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                    <td class="t_body"  v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ numberFormat(item.single_item_man_hrs), 2, '.', ','}}</td>
                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible"><b>{{ item.total_man_hrs }}</b></td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                                        {{ item.sah }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                                        {{ item.efficiency_percentage??0 }}%
                                                    </td>

                                                    <td class="t_body" :rowspan="line_data.length" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                                        <b>{{ item.line_achieve_efficiency??0 }}%</b>
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                        {{ item.cpm }}
                                                    </td>
                                                    <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                                        class="t_body"
                                                        data-formula="day man hrs * cpm * 60"
                                                        :data-cpm="item.cpm"
                                                        :data-day-man-hrs="item.single_item_man_hrs">
                                                        
                                                        {{ item.line_cost_as_per_cm??'-' }}
                                                    </td>

                                                    <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                                        class="t_body"
                                                        data-formula="total production * plan cm"
                                                        :data-total-production="item.out_d_p_prod_qty"
                                                        :data-plan-cm="item.cm">
                                                        
                                                        {{ item.line_earn_as_per_cm??'-' }}
                                                    </td>

                                                    <td class="t_body"
                                                        v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                                        :style="`background: ${item.profit_loss} < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                                        
                                                        {{ item.profit_loss??'-' }}
                                                    </td>
                                                    <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                        item.remarks }}</td>
                                                </tr>
                                                <tr v-else class="body_part" style="text-align: center;">
                                                    <th class="t_body" scope="row" style="width: 50px; display: inline-block;">
                                                        {{ item.hr_floor_name }}
                                                    </th>
                                                    <th class="t_body" style="width: 50px; display: inline-block;">
                                                        {{ item.hr_line_name }}
                                                    </th>
                                                    <th class="t_body" style="width: 250px; display: inline-block;" v-html="item.stl_no"></th>
                                                    <th class="t_body" style="width: 105px; display: inline-block;">{{ item.order_code }}</th>
                                                    <th class="t_body" style="width: 100px; display: inline-block; min-height: 32px;"><span v-if="item._serial == 2" style="color: red;">*</span> {{ item.po_no }}</th>
                                                    <th class="t_body" style="width: 190px; display: inline-block; text-wrap: initial;">{{ item.color_name }}</th>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                    <!-- <td style="color: rgb(13, 181, 200); cursor: pointer; font-weight: 700;" 
                                                        class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" 
                                                        data-name="Production SMV | Sewing SMV | Calculation"
                                                        @click="item._serial == 1 ? openSMVModal(item) : javascript:void(0)">
                                                        {{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                    </td> -->
                                                    <td
                                                        style="font-weight: 700;"
                                                        :style="item._serial == 1 ? 'cursor: pointer; color: rgb(13, 181, 200)' : 'color: black;'"
                                                        class="t_body"
                                                        v-if="availableColumn.find(({ name }) => name === 'Sewing SMV')?.isVisible"
                                                        data-name="Production SMV | Sewing SMV | Calculation"
                                                        @click="item._serial == 1 && openSMVModal(item)"
                                                    >
                                                        {{ Number(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                    </td>

                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                                        {{ item.plan_sah }}
                                                    </td>
                                                    
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ parseFloat(item.cm) > 0 ? item.cm : 0 }}</td>
                                                    
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                                        {{ item.plan_vs_present_manpower }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                        {{ numberFormat(item.wip, 0, '.', ',') }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ numberFormat(item.single_item_man_hrs, 2, '.', ',') }}</td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                                        {{ item.sah }}
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                                        {{ item.efficiency_percentage??0 }}%
                                                    </td>
                                                    <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                        {{ numberFormat(item.cpm, 3, '.', ',') }}
                                                    </td>

                                                    <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                                        class="t_body"
                                                        data-formula="day man hrs * cpm * 60"
                                                        :data-cpm="item.cpm"
                                                        :data-day-man-hrs="item.single_item_man_hrs">
                                                        
                                                        {{ item.line_cost_as_per_cm??'-' }}
                                                    </td>

                                                    <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                                        class="t_body"
                                                        data-formula="total production * plan cm"
                                                        :data-total-production="item.out_d_p_prod_qty"
                                                        :data-plan-cm="item.cm">
                                                        {{ item.line_earn_as_per_cm??'-' }}
                                                    </td>

                                                    <td class="t_body"
                                                        v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                                        :style="`background: ${(item.out_d_p_prod_qty * item.cm - item.single_item_man_hrs * item.cpm * 60).toFixed(2) < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                                        {{ item.profit_loss??'-' }}
                                                    </td>


                                                    <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                        item.remarks }}</td>
                                                </tr>
                                            </template>
                                            
                                        </template>

                                        <tr v-if="new_format.data.length" style="font-weight: 700; background: cornsilk; top: 32px; text-align: center;" class="body_part sticky-top sub_header">
                                            <th scope="row" style="width: 745px; display: inline-block; text-align: left;" class="t_body">Total</th>
                                            <td :colspan="isDownload ? '8' : '3'">&nbsp;</td>
                                            <td v-text="new_format.summary.stl_smv"></td>
                                            <td v-text="new_format.summary.production_smv"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible" v-text="totalNumberWorker2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible" v-text="totalPlanTarget2(new_format.data)"></td>
                                            <td v-text=""></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" v-text="totalPlanManHrs2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Costing SAH*')).isVisible" v-text="new_format.summary.costing_sah"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible" v-text="_totalPlanSah2(new_format.data)"></td>
                                            <!-- <td v-text="totalPlanEfficiency2(new_format.data) + '%'"></td> -->
                                            <td v-text="new_format.summary.plan_efficiency + '%'"></td>
                                            <td v-text="totalCM2(new_format.data)"></td>
                                            <td v-text="totalMO2(new_format.data)"></td>
                                            <td v-text="totalHP2(new_format.data)"></td>
                                            <td v-text="totalIM2(new_format.data)"></td>
                                            <td v-text="totalManPower2(new_format.data)"></td>
                                            <td v-text="totalPlanVsPresentManPower2(new_format.data)"></td>
                                            <td title="hh:mm" v-text="totalDayWorkingHrs2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible" v-text="totalInputQty2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible" v-text="totalOutputQty2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible" v-text="totalWip2(new_format.data)"></td>
                                            <td colspan="2"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible" v-text="totalDaySah2(new_format.data)"></td>
                                            <td v-text="unitEfficiency2(new_format.data)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Calculate based on only defined man hours row greater than 0"></td>
                                            <td v-text="unitAvgEfficiency2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">-</td>
                                            <!-- <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible" v-text="totalLineCostPerCpm2(new_format.data)"></td> -->
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible" :title="'total day man hrs * cpm * 60 = '+totalDayManHour2(new_format.data, false) +'*'+ '0.04' + '*' + '60'" :data-left-operand="totalDayManHour2(new_format.data, false) +'*'+ new_format.data[0][0].cpm + '*' + '60'" v-text="numberFormat(totalDayManHour2(new_format.data, false) * new_format.data[0][0].cpm * 60, 2, '.', ',')"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible" v-text="totalLineEarnPerCpm2(new_format.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" v-text="numberFormat(totalLineEarnPerCpm2(new_format.data, false) - (totalDayManHour2(new_format.data, false) * new_format.data[0][0].cpm * 60), 2, '.', ',')"></td>
                                        </tr>
                                    </template>

                                    <!-- <template v-if="input_field.data.length > 0">
                                        <template v-for="(line_data, line_index) in input_field.data">
                                            <template v-for="(order_data, order_index) in line_data">
                                                <template v-for="(item, po_index) in order_data">
                                                    <tr v-if="order_index == 0 && po_index == 0" class="body_part" style="text-align: center;">
                                                        <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                            {{ item.hr_floor_name.split(" ")[0] }}
                                                        </th>
                                                        <th style="width: 50px; display: inline-block;" class="t_body">
                                                            {{ item.hr_line_name }}
                                                        </th>
                                                        <th style="width: 250px; display: inline-block;" class="t_body" v-html="item.stl_no"></th>
                                                        <th style="width: 105px; display: inline-block;" class="t_body">{{ item.order_code }}</th>
                                                        <th style="width: 100px; display: inline-block; min-height: 32px;" class="t_body">{{ item.po_no }}</th>
                                                        <th style="width: 190px; display: inline-block;" class="t_body">{{ item.color_name }}</th>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                        <td style="color: rgb(13, 181, 200); cursor: pointer; font-weight: 700;" 
                                                            class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" 
                                                            data-name="Production SMV | Sewing SMV | Caculation"
                                                            @click="openSMVModal(item)">
                                                            {{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">{{ numberFormat(item.number_worker, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">{{ item.hour }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" :data-number-of-worker="item.number_worker">
                                                            {{
                                                                numberFormat(parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                                    parseFloat(item.number_worker)) *
                                                                    (item.hour == null || isNaN(item.hour) ? 0 :
                                                                        parseFloat(item.hour))), 0, '.', ',')
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">
                                                            {{
                                                                numberFormat(parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                                    parseFloat(item.stl_smv)) *
                                                                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                                        parseFloat(item.plan_target))) / 60), 2, '.', ',')
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                                            {{
                                                                // numberFormat(parseFloat(item.plan_sah_star))
                                                                numberFormat(parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                                    parseFloat(item.production_smv)) *
                                                                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                                        parseFloat(item.plan_target))) / 60), 2, '.', ',')
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                            {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">
                                                            {{ getPlanEffi(item) }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ item.cm }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">{{ item.mo }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">{{ item.helper }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">{{ item.iron_man }}</td>
                                                        <td class="t_body" :rowspan="total_line_span_count(line_data)" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">
                                                            <b>
                                                                {{
                                                                    (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                                        parseFloat(item.total_man_power))

                                                                }}
                                                            </b>
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                                            {{
                                                                (item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                                    parseFloat(item.number_worker)) -
                                                                (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                                    parseFloat(item.total_man_power))
                                                            }}
                                                        </td>
                                                        <td class="t_body" :rowspan="total_line_span_count(line_data)" :data-day-working-hour-centicimal="item.day_working_hour_centicimal" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                                            <b>
                                                                {{ floating2Point(parseFloat(item.day_working_hour)) }}
                                                            </b>
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                            {{ numberFormat(item.wip, 0, '.', ',') }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                        <td class="t_body"  v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.single_item_man_hrs }}</td>
                                                        <td class="t_body" :rowspan="total_line_span_count(line_data)" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_man_hrs }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                                            {{
                                                                parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                                ? 0
                                                                : parseFloat(item.out_d_p_prod_qty)) * (item.production_smv == null || isNaN(item.production_smv)
                                                                    ? 0
                                                                    : parseFloat(item.production_smv))) / 60).toFixed(2)
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                                            {{ calculateEfficiency(item) }}%
                                                        </td>

                                                        <td class="t_body" :rowspan="total_line_span_count(line_data)" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                                            {{ avgEfficiency(line_data) }}%
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                            {{ item.cpm }}
                                                        </td>
                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                                            class="t_body"
                                                            data-formula="day man hrs * cpm * 60"
                                                            :data-cpm="item.cpm"
                                                            :data-day-man-hrs="item.single_item_man_hrs">
                                                            
                                                            {{ (item.single_item_man_hrs * item.cpm * 60).toFixed(2) }}
                                                        </td>

                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                                            class="t_body"
                                                            data-formula="total production * plan cm"
                                                            :data-total-production="item.out_d_p_prod_qty"
                                                            :data-plan-cm="item.cm">
                                                            
                                                            {{ (item.out_d_p_prod_qty * item.cm).toFixed(2) }}
                                                        </td>

                                                        <td class="t_body"
                                                            v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                                            :style="`background: ${(item.out_d_p_prod_qty * item.cm - item.single_item_man_hrs * item.cpm * 60).toFixed(2) < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                                            
                                                            {{ (item.out_d_p_prod_qty * item.cm - item.single_item_man_hrs * item.cpm * 60).toFixed(2) }}
                                                        </td>
                                                        <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                            item.remarks }}</td>
                                                    </tr>
                                                    <tr v-else class="body_part" style="text-align: center;">
                                                        <th class="t_body" scope="row" style="width: 50px; display: inline-block;">
                                                            {{ item.hr_floor_name.split(" ")[0] }}
                                                        </th>
                                                        <th class="t_body" style="width: 50px; display: inline-block;">
                                                            {{ item.hr_line_name }}
                                                        </th>
                                                        <th class="t_body" style="width: 250px; display: inline-block;" v-html="item.stl_no"></th>
                                                        <th class="t_body" style="width: 105px; display: inline-block;">{{ item.order_code }}</th>
                                                        <th class="t_body" style="width: 100px; display: inline-block; min-height: 32px;">{{ item.po_no }}</th>
                                                        <th class="t_body" style="width: 190px; display: inline-block;">{{ item.color_name }}</th>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                        <td style="color: rgb(13, 181, 200); cursor: pointer; font-weight: 700;" 
                                                            class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" 
                                                            data-name="Production SMV | Sewing SMV | Calculation"
                                                            @click="openSMVModal(item)">
                                                            {{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">{{ numberFormat(item.number_worker, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">{{ item.hour }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" :data-number-of-worker="item.number_worker">
                                                            {{
                                                                numberFormat(parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                                    parseFloat(item.number_worker)) *
                                                                    (item.hour == null || isNaN(item.hour) ? 0 :
                                                                        parseFloat(item.hour))), 0, '.', ',')
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">
                                                            {{
                                                                numberFormat(parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                                    parseFloat(item.stl_smv)) *
                                                                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                                        parseFloat(item.plan_target))) / 60), 2, '.', ',')
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                                            {{
                                                                numberFormat(parseFloat(((item.production_smv == null || isNaN(item.stl_smv) ? 0 :
                                                                    parseFloat(item.production_smv)) *
                                                                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                                        parseFloat(item.plan_target))) / 60), 2, '.', ',')
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                            {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">
                                                            {{ item.plan_efficiency_star + '%' }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ item.cm }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">{{ item.mo }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">{{ item.helper }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">{{ item.iron_man }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                                            {{
                                                                (item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                                    parseFloat(item.number_worker)) -
                                                                (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                                    parseFloat(item.total_man_power))
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">

                                                            {{ numberFormat(item.wip, 0, '.', ',') }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.single_item_man_hrs }}</td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                                            {{
                                                                parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                                ? 0
                                                                : parseFloat(item.out_d_p_prod_qty)) * (item.production_smv == null || isNaN(item.production_smv)
                                                                    ? 0
                                                                    : parseFloat(item.production_smv))) / 60).toFixed(2)
                                                            }}
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                                            {{ calculateEfficiency(item) }}%
                                                        </td>
                                                        <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                            {{ numberFormat(item.cpm, 2, '.', ',') }}
                                                        </td>

                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                                            class="t_body"
                                                            data-formula="day man hrs * cpm * 60"
                                                            :data-cpm="item.cpm"
                                                            :data-day-man-hrs="item.single_item_man_hrs">
                                                            
                                                            {{ (item.single_item_man_hrs * item.cpm * 60).toFixed(2) }}
                                                        </td>

                                                        <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                                            class="t_body"
                                                            data-formula="total production * plan cm"
                                                            :data-total-production="item.out_d_p_prod_qty"
                                                            :data-plan-cm="item.cm">
                                                            
                                                            {{ (item.out_d_p_prod_qty * item.cm).toFixed(2) }}
                                                        </td>

                                                        <td class="t_body"
                                                            v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                                            :style="`background: ${(item.out_d_p_prod_qty * item.cm - item.single_item_man_hrs * item.cpm * 60).toFixed(2) < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                                            
                                                            {{ (item.out_d_p_prod_qty * item.cm - item.single_item_man_hrs * item.cpm * 60).toFixed(2) }}
                                                        </td>


                                                        <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                            item.remarks }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </template>

                                        <tr v-if="input_field.data.length > 0" style="font-weight: 700; background: cornsilk; top: 32px; text-align: center;" class="body_part sticky-top sub_header">
                                            <th scope="row" style="width: 745px; display: inline-block; text-align: left;" class="t_body">Total</th>
                                            <td :colspan="isDownload ? '8' : '3'">&nbsp;</td>
                                            <td v-text="totalCostingSMV(input_field.data)"></td>
                                            <td v-text="totalSewingSMV(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible" v-text="summary.number_worker"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible" v-text="totalPlanTarget(input_field.data)"></td>
                                            <td v-text="totalPlanWorkingHour(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" v-text="summary.plan_man_hrs"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible" v-text="totalPlanSah(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible" v-text="totalPlanSah2(input_field.data)"></td>
                                            <td v-text="((totalPlanSah2(input_field.data, false) / summary.plan_man_hrs) * 100).toFixed(2) + '%'"></td>
                                            <td v-text="totalCM(input_field.data)"></td>
                                            <td v-text="totalMO(input_field.data)"></td>
                                            <td v-text="totalHP(input_field.data)"></td>
                                            <td v-text="totalIM(input_field.data)"></td>
                                            <td v-text="totalManPower(input_field.data)"></td>
                                            <td v-text="totalPlanVsPresentManPower(input_field.data)"></td>
                                            <td title="hh:mm" v-text="totalDayWorkingHrs(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible" v-text="totalInputQty(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible" v-text="totalOutputQty(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible" v-text="totalWip(input_field.data)"></td>
                                            <td colspan="2"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible" v-text="totalDaySah(input_field.data)"></td>
                                            <td v-text="unitEfficiency(input_field.data)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Calculate based on only defined man hours row greater than 0"></td>
                                            <td v-text="unitAvgEfficiency(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">-</td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible" v-text="totalLineCostPerCpm(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible" v-text="totalLineEarnPerCpm(input_field.data)"></td>
                                            <td v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" v-text="totalProfitLoss(input_field.data)"></td>
                                        </tr>
                                    </template> -->
                                    
                                </template>

                            </tbody>
                        </table>
                    </div>
             </template>
            </div>
        </div>
        <v-app>
            <v-dialog v-model="isSnapshotModalOpen" persistent max-width="800px">
                <v-card>
                    <v-card-title>
                        <h4 class="text-center">Saved Data For {{ this.fields.production_date }}</h4>

                        <v-spacer></v-spacer>

                        <button type="button" class="btn btn-danger btn-sm" @click="isSnapshotModalOpen = false, insertableDataset = null">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </button>
                    </v-card-title>
                    <v-card-text>
                        <v-container>
                            <template v-if="validationErrors != null && validationErrors.line_check != undefined && validationErrors.line_check.length > 0">
                                <ul>
                                    <li class="text-danger" v-for="error in validationErrors.line_check">{{ error }}</li>
                                </ul>
                            </template>
                            <template v-if="requestingForSnapshotData == 2">
                                <v-row v-if="insertableDataset != null && snapshotList.length == 0">
                                    <v-col><h6 style="font-size: 2em;">New data has been generated for Saveing. Are you wish to <button type="button" class="btn btn-sm btn-warning" @click="storeSnapShotData">Continue?</button> | <button type="button" class="btn btn-sm btn-danger" @click="insertableDataset = null">No</button></h6></v-col>
                                </v-row>

                                <v-row v-if="insertableDataset != null && snapshotList.length != 0 && canAny(['Update Day Efficiency Data'])">
                                    <v-col><h6 style="font-size: 2em;">Do you want to update the Day Efficiency Data? !!! Previous data will be replaced !!!<button type="button" class="btn btn-sm btn-warning" @click="storeSnapShotData">Yes!</button> | <button type="button" class="btn btn-sm btn-danger" @click="insertableDataset = null">No</button></h6></v-col>
                                </v-row>
                            </template>
                            <!-- <div v-if="requestingForSnapshotData == 1 || requestingForSnapshotData == 3" class="progress-wrapper">
                                <div class="progress-bar" :style="{ width: progress + '%' }"></div>
                            </div> -->
                            
                            <v-row>
                                <v-col>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Serial</th>
                                                <th>Unit</th>
                                                <th>Report Date</th>
                                                <th>Saved By</th>
                                                <th>Saved At</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="requestingForSnapshotData == 2 || requestingForSnapshotData == 4">
                                                <template v-if="snapshotList.length > 0">
                                                    <tr v-for="(snapshot, s) in snapshotList" :key="s">
                                                        <th>{{ s+1 }}</th>
                                                        <td>{{ snapshot.unit }}</td>
                                                        <td>{{ snapshot.report_date }}</td>
                                                        <td>{{ snapshot.saved_by }}</td>
                                                        <td>{{ snapshot.saved_at }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-success" @click="displaySavedDayEfficiencyData">
                                                                <i class="las la-book-open" style="font-size: 20px;"></i> 
                                                                View
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td colspan="6" class="text-center">No snapshot found for {{ fields.production_date }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-if="requestingForSnapshotData == 1">
                                                <tr>
                                                    <td colspan="6" class="text-center">Request to fetch saved data from the server <i class="las la-spinner"></i></td>
                                                </tr>
                                            </template>

                                            <template v-if="requestingForSnapshotData == 3">
                                                <tr>
                                                    <td colspan="6" class="text-center">Request sent to save data on server <i class="las la-spinner"></i></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-card-text>
                </v-card>
            </v-dialog>
            <v-dialog v-model="isSMVModalOpen" persistent max-width="800px">
                <v-card>
                    <v-card-title>
                        <h6 class="font-weight-bold modal-h4 text-center" v-if="activeStyle != null">
                            <span v-html="activeStyle.stl_no" style="font-weight: 700; font-size: 1em;"></span> ON Line: {{ activeStyle.hr_line_name }}
                        </h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="btn btn-danger btn-sm" @click="isSMVModalOpen = false, activeStyle = null, smvData = null">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </button>
                    </v-card-title>
                    <v-card-text>
                        <v-container>
                            <v-row>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Serial</th>
                                            <th>Date</th>
                                            <th>Category</th>
                                            <th>SMV</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(data, k) in smvData" :key="k">
                                            <td>{{ k + 1 }}</td>
                                            <td>
                                                <template v-if="data.mode == 'display'">
                                                    {{ data.date }}
                                                </template>
                                                <template v-else>
                                                    <input type="date" v-model="data.date" class="form-control" :id="`date_${k}`">
                                                </template>
                                            </td>
                                            <td>
                                                <template v-if="data.mode == 'display'">
                                                    {{ data.category??'general' }}
                                                </template>
                                                <template v-else>
                                                    <input type="text" v-model="data.category" class="form-control" :id="`category_${k}`">
                                                </template>
                                            </td>
                                            <td>
                                                
                                                <template v-if="data.mode == 'display'">
                                                    {{ data.smv??'general' }}
                                                </template>
                                                <template v-else>
                                                    <input type="text" v-model="data.smv" class="form-control" :id="`smv_${k}`">
                                                </template>
                                            </td>
                                            <td>
                                                <button class="btn btn-success btn-sm" v-if="data.mode == 'edit'" @click="saveSMVData(data)">
                                                    <i class="las la-save"></i>
                                                </button>
                                                <button class="btn btn-info btn-sm" v-if="data.mode == 'display'" @click="data.mode = 'edit'">
                                                    <i class="las la-edit"></i>
                                                </button>
                                                <button class="btn btn-warning btn-sm" v-if="data.mode == 'edit'" @click="data.mode = 'display'">
                                                    <i class="las la-undo-alt"></i>
                                                </button>
                                                <button class="btn btn-danger btn-sm" v-if="data.croosable == 1" @click="deleteRowFromSmvModal(k)"">
                                                    <i class="las la-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td>
                                                <button class="btn btn-success btn-sm" @click="addNewRowOnSmv">Add New</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </v-row>
                        </v-container>
                    </v-card-text>
                    <!-- <v-card-action>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" @click="storeSMVData()" style="color: white;">
                            <i class="fa fa-spinner fa-spin" v-if="btn_loader"></i>
                            <i class="fa fa-save" v-else></i>
                            Save
                        </v-btn>
                    </v-card-action> -->
                </v-card>
            </v-dialog>
            <!-- Worker Calculation modal -->
            <v-dialog v-model="worker_calculation_dialog" persistent max-width="800px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            {{ this.worker_input_field.hr_floor_name }} - {{ this.worker_input_field.hr_line_name }}
                        </h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="btn btn-danger btn-sm" @click="worker_calculation_dialog = false">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </button>

                    </v-card-title>
                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="worker_input_field.mo" class="form-control" id="mo"
                                            placeholder="Please Enter MO" />
                                        <label for="mo">MO :</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="worker_input_field.helper" class="form-control"
                                            id="helper" placeholder="Please Enter Helper" />
                                        <label for="helper">Helper :</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="worker_input_field.iron_man" class="form-control"
                                            id="iron_man" placeholder="Please Enter Iron Man" />
                                        <label for="iron_man">Iron Man :</label>
                                    </div>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered table-sm">
                                    <thead>
                                        <tr class="sticky-top">
                                            <th scope="col" class="t_head">N<sup>th</sup> Hour</th>
                                            <th scope="col" class="t_head">Workers</th>
                                            <th scope="col" class="t_head">Action</th>
                                            <th scope="col" class="t_head" style="width: 80px;">
                                                <button class="btn btn-xs btn-success" @click="add_man_hours()"
                                                    v-if="0 == worker_input_field.man_hrs.length">
                                                    <i class="ace-icon fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(man_hrs_data, man_hrs_index) in worker_input_field.man_hrs">
                                            <td scope="row">
                                                <input type="number" v-model="man_hrs_data.hour" class="form-control"
                                                    autocomplete="off" @input="hourChange(man_hrs_index)" />
                                            </td>
                                            <td scope="row">
                                                <input type="number" v-model="man_hrs_data.worker" class="form-control"
                                                    autocomplete="off" @input="hourChange(man_hrs_index)" />
                                            </td>
                                            <td>{{ man_hrs_data.calcTex }}</td>
                                            <td>
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <!-- v-if="worker_input_field.man_hrs.length != 1 && man_hrs_index != 0" -->
                                                        <button class="btn btn-xs btn-outline-danger"
                                                            @click="remove_man_hours(man_hrs_index)">
                                                            <i class="ace-icon fa fa-trash">
                                                            </i>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button class="btn btn-xs btn-outline-success"
                                                            @click="add_man_hours()"
                                                            v-if="(man_hrs_index + 1) == worker_input_field.man_hrs.length">
                                                            <i class="ace-icon fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text>
                            {{ totalManHrs }}
                        </v-btn>
                        <v-btn color="blue darken-1" @click="worker_calculation_data_store()" style="color: white;">
                            <i class="fa fa-spinner fa-spin" v-if="btn_loader"></i>
                            <i class="fa fa-save" v-else></i>
                            Save
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- Worker Calculation modal -->
            <!-- Remarks modal -->
            <v-dialog v-model="remarks_modal_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            {{ this.remarks_input_field.hr_floor_name }} - {{ this.remarks_input_field.hr_line_name }}
                        </h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="btn btn-danger btn-sm" @click="remarks_modal_dialog = false">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </button>

                    </v-card-title>
                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group has-float-label">
                                        <textarea id="remarks" v-model="remarks_input_field.remarks"
                                            placeholder="Enter Remarks..."
                                            style="border-radius: 6px; border: 1px solid #d7dbda;  border-color: #d7dbda; width: 100%; padding: 5px 12px;"
                                            autocomplete="off" rows="4"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" @click="remarks_data_store()" style="color: white;">
                            <i class="fa fa-spinner fa-spin" v-if="remarks_btn_loader"></i>
                            <i class="fa fa-save" v-else></i>
                            Save
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- Remarks Calculation modal -->
        </v-app>

        <SavedDayEffiDisplayModal 
            v-if="diaplaySavedDayEfficiencyDetailsDataModal" 
            :result_data="snapshotList[0]"
            @hideModal="diaplaySavedDayEfficiencyDetailsDataModal = false"
            ></SavedDayEffiDisplayModal>
    </div>
</template>

<script>
import { number } from 'echarts/core';
// import { data } from 'jquery';
import SavedDayEffiDisplayModal from './SavedDayEffiDisplayModal.vue';
import SnapshotTable from './SnapshotTable.vue';

export default {
    name: "IE_Day_Efficiency_List",

    data() {
        return {
            isSMVModalOpen: false,
            activeStyle: null,
            smvData: null,
            availableColumn: [
                { sl: 1, name: "Floor", isVisible: true, isDisabled: true },
                { sl: 2, name: "Sewing Line No", isVisible: true, isDisabled: true },
                { sl: 3, name: "Order No/Style", isVisible: true, isDisabled: true },
                { sl: 4, name: "MBM Order No.", isVisible: true, isDisabled: true },
                { sl: 5, name: "PO NO", isVisible: true, isDisabled: true },
                { sl: 6, name: "Color", isVisible: true, isDisabled: true },
                { sl: 7, name: "Buyer", isVisible: true, isDisabled: false },
                { sl: 8, name: "Product Category", isVisible: true, isDisabled: false },
                { sl: 9, name: "FOB", isVisible: true, isDisabled: false },
                { sl: 10, name: "Sewing SMV", isVisible: true, isDisabled: false },
                { sl: 11, name: "Costing SMV", isVisible: true, isDisabled: false },
                { sl: 12, name: "Plan MP", isVisible: true, isDisabled: false },
                { sl: 13, name: "Plan Target", isVisible: true, isDisabled: false },
                { sl: 14, name: "Plan WH", isVisible: true, isDisabled: false },
                { sl: 15, name: "Plan Man Hour", isVisible: true, isDisabled: false },
                { sl: 16, name: "Plan SAH", isVisible: false, isDisabled: false },
                { sl: 16, name: "Costing SAH*", isVisible: true, isDisabled: false },
                { sl: 16, name: "Plan SAH*", isVisible: true, isDisabled: false },
                { sl: 17, name: "Plan Target Effi %", isVisible: false, isDisabled: false },
                { sl: 17, name: "Plan Target Effi* %", isVisible: true, isDisabled: false },
                { sl: 18, name: "Product CM ($)", isVisible: true, isDisabled: false },
                { sl: 19, name: "MO", isVisible: true, isDisabled: false },
                { sl: 20, name: "HP", isVisible: true, isDisabled: false },
                { sl: 21, name: "IM", isVisible: true, isDisabled: false },
                { sl: 22, name: "Total Manpower", isVisible: true, isDisabled: false },
                { sl: 23, name: "Plan Vs Present MP", isVisible: true, isDisabled: false },
                { sl: 24, name: "Day Working Hour", isVisible: true, isDisabled: false },
                { sl: 25, name: "Input Qty (Pcs)", isVisible: true, isDisabled: false },
                { sl: 26, name: "Total Output Qty (Pcs)", isVisible: true, isDisabled: false },
                { sl: 27, name: "WIP", isVisible: true, isDisabled: false },
                { sl: 28, name: "Sewing Start Date", isVisible: true, isDisabled: false },
                { sl: 29, name: "Running Days", isVisible: true, isDisabled: false },
                { sl: 30, name: "Day Man Hour", isVisible: true, isDisabled: false },
                { sl: 31, name: "Day SAH", isVisible: true, isDisabled: false },
                { sl: 32, name: "Efficiency %", isVisible: true, isDisabled: false },
                { sl: 33, name: "Avg. Efficiency %", isVisible: true, isDisabled: false },
                { sl: 34, name: "CPM ($)", isVisible: true, isDisabled: false },
                { sl: 35, name: "Line Cost as per CPM", isVisible: true, isDisabled: false },
                { sl: 36, name: "Line Earn as per CM", isVisible: true, isDisabled: false },
                { sl: 37, name: "Profit/Loss", isVisible: true, isDisabled: false },
                { sl: 38, name: "Remarks", isVisible: true, isDisabled: false },
            ],
            btn_loader: false,
            remarks_btn_loader: false,
            yesterday: null,
            fields: {
                unit_id: null,
                production_date: null,
                shift_id: 1
            },
            input_field: {
                unit_name: null,
                production_date: null,
                unit_id: null,
                data: [],
            },
            worker_calculation_dialog: false,
            worker_input_field: {
                id: null,
                hr_floor_name: null,
                hr_line_name: null,
                mo: null,
                helper: null,
                iron_man: null,
                total_man_hrs: null,
                man_hrs: [],
            },
            remarks_modal_dialog: false,
            remarks_input_field: {
                id: null,
                hr_floor_name: null,
                hr_line_name: null,
                remarks: null,
            },
            isDownload: false,
            summary: {
                'number_worker': null,
                'plan_efficiency': null,
                'plan_sah': null,
                'plan_man_hrs': null,
                'plan_efficiency': null,
            },
            displaySaveDataBtn: false,
            insertableDataset: null,
            isSnapshotModalOpen: false,
            snapshotList: [],
            snapshotDetails: null,
            requestingForSnapshotData: 0, // 0 => not requested, 1 => request send, 2 => response receive, 3 => create request sent, 4 => receive create response
            // progress: 0,
            diaplaySavedDayEfficiencyDetailsDataModal: false,
            new_format: {
                data: [],
                prev_data: [],
                summary: {
                'number_worker': null,
                'plan_efficiency': null,
                'plan_sah': null,
                'plan_man_hrs': null,
                'plan_efficiency': null,
            }
            },
            dataMode: null,
            generatedData: {
                mode: null,
                unit_name: null,
                production_date: null,
                values: [],
                summary: {
                    number_worker: null,
                    plan_target: null,
                    plan_sah: null,
                    costing_sah: null,
                    plan_man_hrs: null,
                    plan_efficiency: null,
                    stl_smv: null,
                    production_smv: null
                }
            },
            snapshotData: {
                mode: null,
                unit_id: null,
                unit: null,
                report_date: null,
                serial: null,
                saved_by: null,
                saved_at: null,
                details: [],
            },
            loading: false,
            validationErrors: null,
        };
    },
    components: { SavedDayEffiDisplayModal, SnapshotTable },
    props: ["data"],
    mounted() {
        const date = new Date();
        const yesterday = new Date(date.getTime());
        yesterday.setDate(date.getDate() - 1);

        this.yesterday = yesterday.toISOString().slice(0, 10);
        this.fields.production_date = this.yesterday;
        this.fields.unit_id = this.data.auth_user_unit ? parseInt(this.data.auth_user_unit) : null;
        this.getListData();
    },
    watch: {
        'fields.unit_id': function(n, p) {
            this.displaySaveDataBtn = false;
        },
        'fields.production_date': function(n, p) {
            this.displaySaveDataBtn = false;
        }
    },
    created() {
    },
    computed: {
        totalManHrs() {
            let calc = this.worker_input_field.man_hrs.reduce((a, b) => parseFloat(a) + parseFloat(b.calcResMin), 0);
            let total = 0
            this.worker_input_field.man_hrs.map(hr => {
                total += hr.calcResMin
            });

            let calcInHr = parseFloat(total / 60);
            let splitedCalcInHr = calcInHr.toString().split('.');
            let remainingDicimalHrPart = calcInHr - parseInt(splitedCalcInHr[0]);
            let minPart = (parseFloat(remainingDicimalHrPart) * 60).toFixed(0);

            let _total = splitedCalcInHr[0] + '.' + minPart;
            // this.$parent.fields.lines_for_target[this.key].total_man_hrs = _total;

            return _total;
        }
    },
    methods: {
        async displaySavedDayEfficiencyData() {
            if (this.snapshotList.length > 0) {
                if (this.snapshotList[0].details == undefined) {
                    axios.get(`/ind_eng/day_efficiency/snapshots/${this.snapshotList[0].id}`)
                        .then(res => {
                            this.snapshotList[0].details = res.data.details

                            this.diaplaySavedDayEfficiencyDetailsDataModal = true;
                        })
                        .catch(err => {
                            console.log(err, err.response)
                        })
                } else {
                    this.diaplaySavedDayEfficiencyDetailsDataModal = true;
                }
            }
            // console.table(this.snapshotList[0].details)
        },
        async storeSnapShotData() {
            const concent = confirm("Are you sure?");
    
            if (concent) {
                this.requestingForSnapshotData = 3; // request create
                await axios.post("/ind_eng/day_efficiency/snapshots", {
                        'unit_id': this.fields.unit_id,
                        'shift_id': this.fields.shift_id,
                        'report_date': this.fields.production_date,
                        'details': this.insertableDataset
                    },
                    // {
                    //     onUploadProgress: (progressEvent) => {
                    //         this.progress = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                    //     }
                    // }
                    )
                    .then(res => {
                        if (res.status == 201) {
                            $.notify("Day Efficiency Data has been saved!", "success")
                            let data = res.data
                            this.snapshotList = [
                                {'id': data.id, 'unit': data.unit, 'report_date': data.report_date, 'saved_by': data.saved_by, 'saved_at': data.saved_at, 'details': data.details}
                            ]
                            this.insertableDataset = null;

                            this.requestingForSnapshotData = 4; // receive create response
                            // console.log(res.data)
                        }
                    })
                    .catch(err => {

                        this.requestingForSnapshotData = 4; // receive create response
                        
                        if (err && err.response && err.response.status == 422) {
                            $.notify(err.response.data.message, "error")
                        }
                        if (err && err.response && err.response.status == 400) {
                            $.notify(err.response.data.message, "error")
                        }
                        if (err && err.response && err.response.status == 500) {
                            $.notify(err.response.data.message, "error")
                        }
                    })
            }
        },

        async getSnapshotData() {
            this.validationErrors = null;
            this.requestingForSnapshotData = 1;
            await axios.get("/ind_eng/day_efficiency/snapshots", {
                    params: {
                        'unit_id': this.fields.unit_id,
                        'shift_id': this.fields.shift_id,
                        'report_date': this.fields.production_date
                    }
                })
                .then(res => {
                    if (res.status == 200) {
                        this.snapshotList = res.data

                        this.requestingForSnapshotData = 2;
                    }
                })
                .catch(err => {
                    if (err && err.response && err.response.status == 422) {
                        this.validationErrors = err.response.data.errors
                        $.notify(err.response.data.message, "error");
                    }
                })
        },

        async getSpecificSnapshot(id) {
            await axios.get(`/ind_eng/day_efficiency/snapshots/${id}`)
                .then(res => {
                    if (res.status == 200) {
                        this.snapshotDetails = res.data
                    }
                })
        },
        openSnapshotModal() {
            this.populateInsertableDataset();
            this.getSnapshotData();
            this.isSnapshotModalOpen = true;
        },
        populateInsertableDataset() {
            let data = this.generatedData.values;
            this.insertableDataset = [];
            data.map(item => {
                if (item.length > 0) {
                    item.map(_item => {
                        // console.log(this.generatedData.summary.plan_targets_by_lines)
                        // console.log(this.generatedData.summary.plan_targets_by_lines[_item.hr_line_id])
                        this.insertableDataset.push({
                            'type': 1,
                            'floor_id': _item.hr_floor_id,
                            'floor_name': _item.hr_floor_name,
                            'line_id': _item.hr_line_id,
                            'line_name': _item.hr_line_name,
                            'style_id': _item.stl_id,
                            'style_no': _item.stl_no,
                            'order_id': _item.order_id,
                            'order_code': _item.order_code,
                            'po_id': _item.po_id,
                            'po_no': _item.po_no,
                            'color_id': _item.clr_id,
                            'color_name': _item.color_name,
                            'buyer': _item.buyer,
                            'product_category': _item.prd_type_name,
                            'fob': _item.agent_fob,
                            'costing_smv': _item.stl_smv,
                            'sewing_smv': _item.production_smv,
                            'plan_manpower': _item.number_worker,
                            'plan_target': this.generatedData.summary.plan_targets_by_lines[_item.hr_line_id] ?? 0,
                            'plan_working_hour': _item.hour,
                            'plan_man_hour': _item.plan_man_w_h,
                            'costing_sah': _item.costing_sah,
                            'plan_sah': _item.plan_sah,
                            // 'plan_efficiency': _item.plan_efficiency,
                            'plan_target_efficiency': _item.plan_target_efficiency,
                            'precost_cm': _item.cm,
                            'manpower': _item.mo,
                            'helper': _item.helper,
                            'iron_man': _item.iron_man,
                            'total_manpower': _item.total_man_power,
                            'plan_vs_present_manpower': _item.plan_vs_present_manpower,
                            'day_working_hour': _item.day_working_hour,
                            'input_qty': _item.in_d_p_prod_qty,
                            'output_qty': _item.out_d_p_prod_qty,
                            'wip': _item.wip,
                            'sewing_start_date': _item.sewing_start_date,
                            'running_days': _item.running_days,
                            'man_hours_per_po': _item.single_item_man_hrs ,
                            'total_day_man_hrs': _item.total_man_hrs,
                            'day_sah': _item.sah,
                            'efficiency': _item.efficiency_percentage,
                            'line_efficiency': _item.line_achieve_efficiency,
                            'cpm': _item.cpm,
                            'line_cost_as_per_cm': _item.line_cost_as_per_cm,
                            'line_earn_as_per_cm': _item.line_earn_as_per_cm,
                            'profit_vs_loss': _item.profit_loss,
                            'remarks': _item.remarks
                        })
                    })
                }
            });

            // total column
            this.insertableDataset.push({
                'type': 2,
                'costing_smv': this.generatedData.summary.stl_smv,
                'sewing_smv': this.generatedData.summary.production_smv,
                'plan_manpower': this.totalNumberWorker2(this.generatedData.values, false),
                'plan_target': this.generatedData.summary.plan_target_from_plan,
                // 'plan_target': this.totalPlanTarget2(this.generatedData.values, false),
                // 'plan_working_hour': this.generatedData.summary.plan_man_hrs,
                'plan_man_hour': this.totalPlanManHrs2(this.generatedData.values, false),
                'costing_sah': this.generatedData.summary.costing_sah,
                'plan_sah': this._totalPlanSah2(this.generatedData.values, false),
                'plan_target_efficiency': this.generatedData.summary.plan_efficiency,
                'precost_cm': this.totalCM2(this.generatedData.values, false).toFixed(4),
                'manpower': this.totalMO2(this.generatedData.values, false),
                'helper': this.totalHP2(this.generatedData.values, false),
                'iron_man': this.totalIM2(this.generatedData.values, false),
                'total_manpower': this.totalManPower2(this.generatedData.values, false),
                'plan_vs_present_manpower': this.totalPlanVsPresentManPower2(this.generatedData.values, false),
                'day_working_hour': this.totalDayWorkingHrs2(this.generatedData.values, false),
                'input_qty': this.totalInputQty2(this.generatedData.values, false),
                'output_qty': this.totalOutputQty2(this.generatedData.values, false),
                'wip': this.totalWip2(this.generatedData.values, false),
                'man_hours_per_po': this.totalDayManHour2(this.generatedData.values, false),
                'total_day_man_hrs': this.totalDayManHour2(this.generatedData.values, false),
                'day_sah': this.totalDaySah2(this.generatedData.values, false).toFixed(2),
                'efficiency': this.unitEfficiency2(this.generatedData.values, false).toFixed(2),
                'line_efficiency': this.unitAvgEfficiency2(this.generatedData.values, false).toFixed(2),
                // 'line_cost_as_per_cm': this.totalLineCostPerCpm2(this.generatedData.values, false).toFixed(2),
                'line_cost_as_per_cm': (this.totalDayManHour2(this.generatedData.values, false) * this.generatedData.values[0][0].cpm * 60).toFixed(2),
                'line_earn_as_per_cm': this.totalLineEarnPerCpm2(this.generatedData.values, false).toFixed(2),
                // 'profit_vs_loss': this.totalProfitLoss2(this.generatedData.values, false).toFixed(2),
                'profit_vs_loss': (this.totalLineEarnPerCpm2(this.generatedData.values, false) - (this.totalDayManHour2(this.generatedData.values, false) * this.generatedData.values[0][0].cpm * 60)).toFixed(2)
            })
            // console.log(this.insertableDataset);
            // console.table(this.insertableDataset);
        },
        // populateInsertableDataset() {
        //     let data = this.new_format.data
        //     this.insertableDataset = [];
        //     data.map(item => {
        //         if (item.length > 0) {
        //             item.map(_item => {
        //                 // console.log(_item)
        //                 this.insertableDataset.push({
        //                     'type': 1,
        //                     'floor_id': _item.hr_floor_id,
        //                     'floor_name': _item.hr_floor_name,
        //                     'line_id': _item.hr_line_id,
        //                     'line_name': _item.hr_line_name,
        //                     'style_id': _item.stl_id,
        //                     'style_no': _item.stl_no,
        //                     'order_id': _item.order_id,
        //                     'order_code': _item.order_code,
        //                     'po_id': _item.po_id,
        //                     'po_no': _item.po_no,
        //                     'color_id': _item.clr_id,
        //                     'color_name': _item.color_name,
        //                     'buyer': _item.buyer,
        //                     'product_category': _item.prd_type_name,
        //                     'fob': _item.agent_fob,
        //                     'costing_smv': _item.stl_smv,
        //                     'sewing_smv': _item.production_smv,
        //                     'plan_manpower': _item.number_worker,
        //                     'plan_target': _item.plan_target,
        //                     'plan_working_hour': _item.hour,
        //                     'plan_man_hour': _item.plan_man_w_h,
        //                     'costing_sah': _item.costing_sah,
        //                     'plan_sah': _item.plan_sah,
        //                     // 'plan_efficiency': _item.plan_efficiency,
        //                     'plan_target_efficiency': _item.plan_target_efficiency,
        //                     'precost_cm': _item.cm,
        //                     'manpower': _item.mo,
        //                     'helper': _item.helper,
        //                     'iron_man': _item.iron_man,
        //                     'total_manpower': _item.total_man_power,
        //                     'plan_vs_present_manpower': _item.plan_vs_present_manpower,
        //                     'day_working_hour': _item.day_working_hour,
        //                     'input_qty': _item.in_d_p_prod_qty,
        //                     'output_qty': _item.out_d_p_prod_qty,
        //                     'wip': _item.wip,
        //                     'sewing_start_date': _item.sewing_start_date,
        //                     'running_days': _item.running_days,
        //                     'man_hours_per_po': _item.single_item_man_hrs ,
        //                     'total_day_man_hrs': _item.total_man_hrs,
        //                     'day_sah': _item.sah,
        //                     'efficiency': _item.efficiency_percentage,
        //                     'line_efficiency': _item.line_achieve_efficiency,
        //                     'cpm': _item.cpm,
        //                     'line_cost_as_per_cm': _item.line_cost_as_per_cm,
        //                     'line_earn_as_per_cm': _item.line_earn_as_per_cm,
        //                     'profit_vs_loss': _item.profit_loss,
        //                     'remarks': _item.remarks
        //                 })
        //             })
        //         }
        //     });

        //     // total column
        //     this.insertableDataset.push({
        //         'type': 2,
        //         'costing_smv': this.new_format.summary.stl_smv,
        //         'sewing_smv': this.new_format.summary.production_smv,
        //         'plan_manpower': this.totalNumberWorker2(this.new_format.data, false),
        //         'plan_target': this.totalPlanTarget2(this.new_format.data, false),
        //         // 'plan_working_hour': this.new_format.summary.plan_man_hrs,
        //         'plan_man_hour': this.totalPlanManHrs2(this.new_format.data, false),
        //         'costing_sah': this.new_format.summary.costing_sah,
        //         'plan_sah': this._totalPlanSah2(this.new_format.data, false),
        //         'plan_target_efficiency': this.new_format.summary.plan_efficiency,
        //         'precost_cm': this.totalCM2(this.new_format.data, false).toFixed(4),
        //         'manpower': this.totalMO2(this.new_format.data, false),
        //         'helper': this.totalHP2(this.new_format.data, false),
        //         'iron_man': this.totalIM2(this.new_format.data, false),
        //         'total_manpower': this.totalManPower2(this.new_format.data, false),
        //         'plan_vs_present_manpower': this.totalPlanVsPresentManPower2(this.new_format.data, false),
        //         'day_working_hour': this.totalDayWorkingHrs2(this.new_format.data, false),
        //         'input_qty': this.totalInputQty2(this.new_format.data, false),
        //         'output_qty': this.totalOutputQty2(this.new_format.data, false),
        //         'wip': this.totalWip2(this.new_format.data, false),
        //         'man_hours_per_po': this.totalDayManHour2(this.new_format.data, false),
        //         'total_day_man_hrs': this.totalDayManHour2(this.new_format.data, false),
        //         'day_sah': this.totalDaySah2(this.new_format.data, false).toFixed(2),
        //         'efficiency': this.unitEfficiency2(this.new_format.data, false).toFixed(2),
        //         'line_efficiency': this.unitAvgEfficiency2(this.new_format.data, false).toFixed(2),
        //         // 'line_cost_as_per_cm': this.totalLineCostPerCpm2(this.new_format.data, false).toFixed(2),
        //         'line_cost_as_per_cm': (this.totalDayManHour2(this.new_format.data, false) * this.new_format.data[0][0].cpm * 60).toFixed(2),
        //         'line_earn_as_per_cm': this.totalLineEarnPerCpm2(this.new_format.data, false).toFixed(2),
        //         // 'profit_vs_loss': this.totalProfitLoss2(this.new_format.data, false).toFixed(2),
        //         'profit_vs_loss': (this.totalLineEarnPerCpm2(this.new_format.data, false) - (this.totalDayManHour2(this.new_format.data, false) * this.new_format.data[0][0].cpm * 60)).toFixed(2)
        //     })
        //     // console.log(this.insertableDataset);
        //     // console.table(this.insertableDataset);
        // },
        getPlanEffi(item) {
            const smv = parseFloat(item.production_smv || 0);
            const target = parseFloat(item.plan_target || 0);
            const workers = parseFloat(item.number_worker || 0);
            const hours = parseFloat(item.hour || 0);

            if (workers === 0 || hours === 0) return '0.00%';

            const effi = ((smv * target) / 60) / (workers * hours) * 100;
            return this.numberFormat(effi, '.', ',') + '%';
        },
        deleteRowFromSmvModal(key) {
            this.smvData.splice(key, 1); // assuming smvData is an array
        },
        addNewRowOnSmv() {
            let lastRow = this.smvData.length > 0 ? Object.values(this.smvData).at(-1) : null;
            // console.log(lastRow)

            this.smvData.push({
                "mode": "edit",
                "croosable": 1,
                "date": this.fields.production_date,
                "category": "",
                "smv": lastRow != null ? lastRow.unit_wise_production_smv : this.activeStyle.production_smv,
                "line_id": lastRow != null ? lastRow.line_id : this.activeStyle.hr_line_id,
                "stl_id": lastRow != null ? lastRow.stl_id : this.activeStyle.stl_id,
                "unit_wise_production_smv": lastRow != null ? lastRow.unit_wise_production_smv : this.activeStyle.production_smv,
                "unit_wise_stl_smv": lastRow != null ? lastRow.unit_wise_stl_smv : this.activeStyle.stl_smv,
                // "grp_key": lastRow != null ? lastRow.stl_id : this.activeStyle.stl_id + '-' + lastRow != null ? lastRow.line_id : this.activeStyle.hr_line_id,
                "ie_style_smv_id": null,
                "ie_style_operation_id": null,
                "unit_id": lastRow != null ? lastRow.unit_id : this.fields.unit_id,
            })
        },
        saveSMVData(data) {
            // console.log(data);
            axios.post('/ind_eng/day_efficiency/style-line-date-wise-smv', data)
                .then(res => {
                    if (res.status == 201) {
                        data.mode = 'display';
                        data.croosable = 0;
                        data.ie_style_smv_id = res.data.data.ie_style_smv_id;
                        data.ie_style_operation_id = res.data.data.ie_style_operation_id;
                    }
                    if (res.status == 200) {
                        data.mode = 'display';
                    //     data.category = res.data.data.category;
                    //     data.smv = res.data.data.smv;
                    //     data.date = res.data.data.date;
                    }

                    $.notify(res.data.message, "success");
                })
                .catch(err => {
                    $.notify("Something went wrong", "error");
                    console.log(err)
                });
        },
        openSMVModal(item) {

            this.activeStyle = item;
            this.isSMVModalOpen = true;
            // console.log(item.stl_id, item.hr_line_id, this.fields.production_date, this.fields.unit_id);
            axios.get('/ind_eng/day_efficiency/style-line-date-wise-smv', {
                    params : {
                        stl_id: item.stl_id,
                        line_id: item.hr_line_id,
                        production_date: this.fields.production_date,
                        unit_id: this.fields.unit_id
                    }
                })
                .then(res => {
                    this.smvData = res.data;
                    if (res.data.length == 0) {
                        $.notify("No records found!", "info")
                    }
                })
                .catch(err => {
                    $.notify("Something went wrong", "error");
                    console.log(err)
                });

        },
        // totalPlanManPower(data, isNumberFormat = true) {
        //     let total = 0;
        //     data.map(a => {
        //         total += a[0] != undefined && a[0][0] != undefined ? parseInt(a[0][0].number_worker) : 0;
        //     });

        //     if (isNumberFormat) {
        //         return this.numberFormat(total, 0, '.', ',');
        //     }

        //     return total;
        // },

        excelDownload() {
            this.isDownload = true;
            setTimeout(function() {
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "Day-efficiency-report.xls";
                a.click();
            }, 200);

            setTimeout(function() { window.URL.revokeObjectURL(url); }, 300);

            let self = this;
            setTimeout(function() {
                self.isDownload = false;
            }, 500);
        },

        totalPlanManPower(data, isNumberFormat = true) {
            let totals = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.mo != undefined) {
                            totals[a.hr_line_id] = parseFloat(a.number_worker);
                        }
                    })

                })
            });

            var res = totals.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },
        // totalPlanTarget(data, isNumberFormat = true) {
        //     let total = 0;
        //     data.map(a => {
        //         total += a[0] != undefined && a[0][0] != undefined ? parseInt(a[0][0].plan_target) : 0;
        //     });

        //     if (isNumberFormat) {
        //         return this.numberFormat(total, 0, '.', ',');
        //     }

        //     return total;
        // },

        totalPlanTarget(data, isNumberFormat = true) {
            let totals = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.mo != undefined) {
                            totals[a.hr_line_id] = parseFloat(a.plan_target);
                        }
                    })

                })
            });

            var res = totals.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },
        // totalPlanManHour(data, isNumberFormat = true) {
        //     let total = 0;
        //     data.map(a => {
        //         total += a[0] != undefined && a[0][0] != undefined ? parseInt(a[0][0].number_worker) * parseInt(a[0][0].hour) : 0;
        //     });

        //     if (isNumberFormat) {
        //         return this.numberFormat(total, 0, '.', ',');
        //     }

        //     return total;
        // },
        totalPlanManHour(data, isNumberFormat = true) {
            let totals = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.number_worker != undefined) {
                            totals[a.hr_line_id] = parseFloat(a.number_worker) * parseFloat(a.hour);
                        }
                    })

                })
            });

            var res = totals.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },
        totalPlanSah(data, isNumberFormat = true) {
            let planSah = [];
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        planSah[c.stl_id] = {
                            'stl_smv': c.stl_smv,
                            'plan_target': c.plan_target,
                            'sah': (parseFloat(c.stl_smv) * parseFloat(c.plan_target)) / 60,
                        };
                    });
                });
            });
            // planSah = planSah.map(plan => {
            //     plan.sah = (parseFloat(plan.stl_smv) * parseFloat(plan.plan_target)) / 60;

            //     return plan;
            // })

            let total = planSah.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.sah); }, 0)

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalPlanSah2(data, isNumberFormat = true) {
            // let flattenData = data.map(item => {
            //     return item.flat(1).filter(item => parseFloat(item.plan_sah_star) > 0);
            // });
            let averagePerGroup = data.map(group => {
                const items = group.flat(1).filter(item => parseFloat(item.plan_sah_star) > 0);

                if (items.length > 0) {
                    const total = items.reduce((sum, item) => sum + parseFloat(item.plan_sah_star), 0);
                    const avg = (total / items.length).toFixed(2);

                    return {
                        line: items[0].hr_line_name || 'Unknown',
                        avg: parseFloat(avg)
                    };
                }

                return false; // filter out later
            })
            .filter(Boolean); // removes all `false`, `null`, `undefined`


            // console.log(averagePerGroup);

            let totalAverageSum = averagePerGroup.reduce((sum, val) => sum + val.avg, 0);
            if (isNumberFormat) {
                return this.numberFormat(totalAverageSum, 2, '.', ',');
            }

            // console.log(totalAverageSum);
            return totalAverageSum;
            // console.log(averagePerGroup);
            // let planSah = [];
            // data.map(a => {
            //     a.map(b => {
            //         b.map(c => {
            //             planSah[c.stl_id] = {
            //                 'stl_smv': c.stl_smv,
            //                 'plan_target': c.plan_target,
            //                 'sah': (parseFloat(c.production_smv) * parseFloat(c.plan_target)) / 60,
            //             };
            //         });
            //     });
            // });
            // // planSah = planSah.map(plan => {
            // //     plan.sah = (parseFloat(plan.stl_smv) * parseFloat(plan.plan_target)) / 60;

            // //     return plan;
            // // })

            // let total = planSah.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.sah); }, 0)

            // if (isNumberFormat) {
            //     return this.numberFormat(total, 2, '.', ',');
            // }

            // return total;
        },
        totalInputQty2(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    total += isNaN(parseInt(b.in_d_p_prod_qty)) ? 0 : parseInt(b.in_d_p_prod_qty);
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalInputQty(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        total += isNaN(parseInt(c.in_d_p_prod_qty)) ? 0 : parseInt(c.in_d_p_prod_qty);
                    });
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalOutputQty2(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    total += isNaN(parseInt(b.out_d_p_prod_qty)) ? 0 : parseInt(b.out_d_p_prod_qty);
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalOutputQty(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        total += isNaN(parseInt(c.out_d_p_prod_qty)) ? 0 : parseInt(c.out_d_p_prod_qty);
                    });
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalSewingSMV(data, isNumberFormat = true) {
            let totalSewingSMV = 0;
            let count = 0;

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.production_smv != undefined) {
                            count++;
                            totalSewingSMV += parseFloat(a.production_smv);
                        }
                    })

                })
            });

            if (isNumberFormat) {
                return this.numberFormat(totalSewingSMV / count, 2, '.', ',')
            }

            return totalSewingSMV / count;
        },

        totalCostingSMV(data, isNumberFormat = true) {
            let totalStlSMV = 0;
            let count = 0;

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.production_smv != undefined) {
                            count++;
                            totalStlSMV += parseFloat(a.stl_smv);
                        }
                    })

                })
            });

            if (isNumberFormat) {
                return this.numberFormat(totalStlSMV / count, 2, '.', ',')
            }

            return totalStlSMV / count;
        },

        totalPlanWorkingHour(data, isNumberFormat = true) {
            let hours = [];
            // let count = 0;

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.hour != undefined) {
                            // count++;
                            hours[a.hr_line_id] = parseFloat(a.hour);
                        }
                    })

                })
            });

            let count = 0;
            var res = hours.reduce((accumulator, currentValue) => {
                count++;
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res / count, 2, '.', ',')
            }

            return res / count;
        },

        totalPlanTargetEfficiency(data, isNumberFormat = true) {
            let res = this.totalPlanSah(data, false) / this.totalPlanManHour(data, false) * 100;

            if (isNumberFormat) {
                return this.numberFormat(res, 2, '.', ',') + '%';
            }

            return res;
        },

        totalCM2(data, isNumberFormat = true) {
            let cms = 0;

            // console.log(data);
            data.map(_data => {
                // console.log(_data)
                _data.map(d => {
                    // console.log(d)
                    if (d.cm != undefined) {
                        // console.log(parseFloat(d.cm)??0)
                        cms += isNaN(d.cm) || isNaN(parseFloat(d.cm)) ? 0 : parseFloat(d.cm);
                    }

                })
            });

            if (isNumberFormat) {
                return '$' + this.numberFormat(cms, 4, '.', ',')
            }

            return cms;
        },

        totalCM(data, isNumberFormat = true) {
            let cms = 0;

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.cm != undefined) {
                            cms += parseFloat(a.cm);
                        }
                    })

                })
            });

            if (isNumberFormat) {
                return '$' + this.numberFormat(cms, 4, '.', ',')
            }

            return cms;
        },
        totalPlanEfficiency2(data, isNumberFormat = true) {
            let sahs = this._totalPlanSah2(data, false);
            let manHrs = this.totalPlanManHrs2(data, false);

            let eff = manHrs > 0 ? (sahs / manHrs) * 100 : 0;

            if (isNumberFormat) {
                return this.numberFormat(eff, 2, '.', ',');
            }

            return eff;
        },

        _totalPlanSah2(data, isNumberFormat = true) {
            let sahs = [];

            data.map(_data => {
                _data.map(d => {
                    // console.log(d._serial + '<-serial = mo->' + d.mo)\
                        // console.log(d)
                    if (d.plan_sah != undefined) {
                        sahs[d.hr_line_id] = parseFloat(d.plan_sah);
                    }

                })
            });

            // console.log(workers)
            var res = sahs.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 2, '.', ',')
            }

            return res;
        },
        
        totalPlanManHrs2(data, isNumberFormat = true) {
            let manHrs = [];

            data.map(_data => {
                _data.map(d => {
                    // console.log(d._serial + '<-serial = mo->' + d.mo)\
                        // console.log(d)
                    if (d.plan_man_w_h != undefined) {
                        manHrs[d.hr_line_id] = parseFloat(d.plan_man_w_h);
                    }

                })
            });

            // console.log(workers)
            var res = manHrs.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalNumberWorker2(data, isNumberFormat = true) {
            let workers = [];

            data.map(_data => {
                _data.map(d => {
                    // console.log(d._serial + '<-serial = mo->' + d.mo)
                    if (d.number_worker != undefined) {
                        workers[d.hr_line_id] = parseFloat(d.number_worker);
                    }

                })
            });

            // console.log(workers)
            var res = workers.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalPlanTarget2(data, isNumberFormat = true) {
            let targets = [];

            data.map(_data => {
                _data.map(d => {
                    // console.log(d._serial + '<-serial = mo->' + d.mo)
                    if (d.plan_target != undefined) {
                        targets[d.hr_line_id] = parseFloat(d.plan_target);
                    }

                })
            });

            // console.log(targets)
            var res = targets.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalMO2(data, isNumberFormat = true) {
            let mos = [];

            data.map(_data => {
                _data.map(d => {
                    
                    if (d.mo != undefined) {
                        mos[d.hr_line_id] = parseFloat(d.mo);
                    }

                })
            });

            var res = mos.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalMO(data, isNumberFormat = true) {
            let mos = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.mo != undefined) {
                            mos[a.hr_line_id] = parseFloat(a.mo);
                        }
                    })

                })
            });

            var res = mos.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalHP2(data, isNumberFormat = true) {
            let helpers = [];

            data.map(_data => {
                _data.map(d => {
                    if (d.helper != undefined) {
                        helpers[d.hr_line_id] = parseFloat(d.helper);
                    }
                })
            });

            var res = helpers.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalHP2(data, isNumberFormat = true) {
            let helpers = [];

            data.map(_data => {
                _data.map(d => {
                    if (d.helper != undefined) {
                        helpers[d.hr_line_id] = parseFloat(d.helper);
                    }
                })
            });

            var res = helpers.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalHP(data, isNumberFormat = true) {
            let helpers = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.helper != undefined) {
                            helpers[a.hr_line_id] = parseFloat(a.helper);
                        }
                    })

                })
            });

            var res = helpers.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalIM2(data, isNumberFormat = true) {
            let ironMans = [];

            data.map(_data => {
                _data.map(d => {
                    if (d.iron_man != undefined) {
                        ironMans[d.hr_line_id] = parseFloat(d.iron_man);
                    }
                })
            });

            var res = ironMans.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalIM(data, isNumberFormat = true) {
            let ironMans = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.iron_man != undefined) {
                            ironMans[a.hr_line_id] = parseFloat(a.iron_man);
                        }
                    })

                })
            });

            var res = ironMans.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },
        
        totalManPower2(data, isNumberFormat = true) {
            const manPowers = [];

            data.forEach(lineData => {
                lineData.forEach(d => {
                    if (d.total_man_power != undefined) {
                        manPowers[d.hr_line_id] = parseFloat(d.total_man_power);
                    }
                    // if (d.total_man_power !== undefined && d.hr_line_id !== undefined) {
                    //     manPowers.push(Number(d.total_man_power));
                    // }
                });
            });
            // console.log(manPowers)

            const total = manPowers.reduce((sum, val) => sum + val, 0);

            return isNumberFormat
                ? this.numberFormat(total, 0, '.', ',')
                : total;
        },


        totalManPower(data, isNumberFormat = true) {
            let manPowers = [];

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.total_man_power != undefined) {
                            manPowers[a.hr_line_id] = a.total_man_power;
                        }
                    });

                });
            });

            var res = manPowers.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 0, '.', ',')
            }

            return res;
        },

        totalPlanVsPresentManPower2(data, isNumberFormat = true) {
            let numberOfWorkers = 0;
            let totalManPower = 0;

            data.map(_data => {
                _data.map(d => {
                    if (d.number_worker != undefined) {
                        numberOfWorkers += parseFloat(d.number_worker);
                    }
                    if (d.number_worker != undefined) {
                        totalManPower += parseFloat(d.total_man_power);
                    }

                });
            });

            if (isNumberFormat) {
                return this.numberFormat(numberOfWorkers / totalManPower, 2, '.', ',')
            }

            return numberOfWorkers / totalManPower;
        },

        totalPlanVsPresentManPower(data, isNumberFormat = true) {
            let numberOfWorkers = 0;
            let totalManPower = 0;

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.number_worker != undefined) {
                            numberOfWorkers += parseFloat(a.number_worker);
                        }
                        if (a.number_worker != undefined) {
                            totalManPower += parseFloat(a.total_man_power);
                        }
                    });

                });
            });

            if (isNumberFormat) {
                return this.numberFormat(numberOfWorkers / totalManPower, 2, '.', ',')
            }

            return numberOfWorkers / totalManPower;
        },

        totalDayWorkingHrs2(data, isNumberFormat = true) {
            // console.log(data)
            // console.log(this.totalDayManHour2(data, false) / this.totalManPower2(data, false));
            let x = this.totalManPower2(data, false) > 0 ? this.totalDayManHour2(data, false) / this.totalManPower2(data, false) : -0;
            if (isNumberFormat) {
                return this.numberFormat(x, 2, '.', ',')
            }
            return x;
            // let dayWorkingHours = [];
            // let count = 0;

            // data.map(_data => {
            //     _data.map(d => {
            //         if (d.day_working_hour_centicimal != undefined) {
            //             dayWorkingHours[d.hr_line_id] = parseFloat(d.day_working_hour_centicimal);
            //             // count++;
            //         }

            //     });
            // });

            // var res = dayWorkingHours.reduce((accumulator, currentValue) => {
            //     count++;
            //     return accumulator + currentValue
            // }, 0);
            // // console.log(count, res)

            // let x = (res / count);
            // // let y = String(x).split('.')
            // // let z = parseInt(y[0]) + '.' + parseInt(Math.ceil((parseFloat(x) - parseInt(y[0])) * 60))
            // // console.log(z)

            // if (isNumberFormat) {
            //     return this.numberFormat(x, 2, '.', ',')
            // }

            // return x;
        },

        totalDayWorkingHrs(data, isNumberFormat = true) {
            let dayWorkingHours = [];
            let count = 0;

            data.map(_data => {
                _data.map(d => {
                    d.map(a => {
                        if (a.day_working_hour_centicimal != undefined) {
                            dayWorkingHours[a.hr_line_id] = parseFloat(a.day_working_hour_centicimal);
                            // count++;
                        }
                    });

                });
            });

            var res = dayWorkingHours.reduce((accumulator, currentValue) => {
                count++;
                return accumulator + currentValue
            }, 0);
            // console.log(count, res)

            let x = (res / count);
            // let y = String(x).split('.')
            // let z = parseInt(y[0]) + '.' + parseInt(Math.ceil((parseFloat(x) - parseInt(y[0])) * 60))
            // console.log(z)

            if (isNumberFormat) {
                return this.numberFormat(x, 2, '.', ',')
            }

            return x;
        },

        unitEfficiency2(data, isNumberFormat = true) {
            let totalDaySah = this.totalDaySah2(data, false, true);
            let totalDayManHour = this.totalDayManHour2(data, false);
            // console.log("sah: " + totalDaySah, "man hr: " + totalDayManHour)
            let unitEfficiency = totalDaySah / totalDayManHour * 100;

            if (isNumberFormat) {
                return this.numberFormat(unitEfficiency, 2, '.', ',') + '%';
            }

            return unitEfficiency;
        },

        unitEfficiency(data, isNumberFormat = true) {
            let totalDaySah = this.totalDaySah(data, false, true);
            let totalDayManHour = this.totalDayManHour(data, false);
            // console.log("sah: " + totalDaySah, "man hr: " + totalDayManHour)
            let unitEfficiency = totalDaySah / totalDayManHour * 100;

            if (isNumberFormat) {
                return this.numberFormat(unitEfficiency, 2, '.', ',') + '%';
            }

            return unitEfficiency;
        },

        unitAvgEfficiency2(data, isNumberFormat = true) {
            return this.unitEfficiency2(data, isNumberFormat)
        },

        unitAvgEfficiency(data, isNumberFormat = true) {
            return this.unitEfficiency(data, isNumberFormat)
        },

        totalWip2(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    total += parseFloat(b.wip);
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },

        totalWip(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        total += parseFloat(c.wip);
                    });
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },

        // totalDayManHour(data, isNumberFormat = true) {
        //     let total = 0;
        //     data.map(a => {
        //         total += a[0] != undefined && a[0][0] != undefined ? parseInt(a[0][0].total_man_hrs) : 0;
        //     });

        //     if (isNumberFormat) {
        //         return this.numberFormat(total, 0, '.', ',');
        //     }

        //     return total;
        // },
        // totalDayManHour2(data, isNumberFormat = true) {
        //     let total = [];
        //     data.map(a => {
        //         a.map(b => {
        //             //if (parseInt(b.hr_line_id) != 406) {
        //             // console.log(parseFloat(b.total_man_hrs))
        //                 total[b.hr_line_id] = parseFloat(b.total_man_hrs) == NaN ? parseFloat(b.total_man_hrs) : 0;
        //             //}
        //         });
        //     });


        //     var res = total.reduce((accumulator, currentValue) => {
        //         return accumulator + currentValue
        //     }, 0);

        //     if (isNumberFormat) {
        //         return this.numberFormat(res, 2, '.', ',');
        //     }

        //     return res;
        // },

        totalDayManHour2(data, isNumberFormat = true) {
            const seenLines = new Set();
            let total = 0;

            data.forEach(a => {
                a.forEach(b => {
                    const lineId = b.hr_line_id;
                    const hrs = parseFloat(b.total_man_hrs);

                    if (!seenLines.has(lineId) && !isNaN(hrs)) {
                        seenLines.add(lineId);
                        total += hrs;
                    }
                });
            });

            return isNumberFormat
                ? this.numberFormat(total, 2, '.', ',')
                : total;
        },




        totalDayManHour(data, isNumberFormat = true) {
            let total = [];
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        if (parseInt(c.hr_line_id) != 406) {
                            total[c.hr_line_id] = parseFloat(c.total_man_hrs);
                        }
                    });
                });
            });


            var res = total.reduce((accumulator, currentValue) => {
                return accumulator + currentValue
            }, 0);

            if (isNumberFormat) {
                return this.numberFormat(res, 2, '.', ',');
            }

            return res;
        },

        // totalPOManHour: function (data) {
        //     console.log(data);
            // return data.reduce((i, val) => {
            //     return i + parseInt(val.single_item_man_hrs);
            // }, 0);
        // },

        // totalPOManHour(data, isNumberFormat = true) {
        //     let total = 0;
        //     data.map(a => {
        //         a.map(b => {
        //             b.map(c => {
        //                 total =  data.reduce((i, c) => {
        //                     return i + parseInt(c.single_item_man_hrs);
        //                 }, 0);
        //                 // if (parseInt(c.po_id) != 406) {
        //                 // console.log(c);
        //                     // total[c.po_id] = parseFloat(c.single_item_man_hrs);
        //                 // }
        //             });
        //         });
        //     });


            // var res = total.reduce((accumulator, currentValue) => {
            //     return accumulator + currentValue
            // }, 0);

            // if (isNumberFormat) {
            //     return this.numberFormat(res, 2, '.', ',');
            // }

        //     return total;
        // },
        totalDaySah2(data, isNumberFormat = true, forEfficiency = false) {
            let daySah = [];
            data.map(a => {
                a.map(b => {
                    if (parseInt(b.hr_line_id) != 406) {

                        if (b.out_d_p_prod_qty != null && parseInt(b.out_d_p_prod_qty) > 0) {
                            if (!forEfficiency) {
                                daySah.push({
                                    'hr_line_name': b.hr_line_name,
                                    'out_d_p_prod_qty': parseFloat(b.out_d_p_prod_qty),
                                    'stl_smv': parseFloat(b.production_smv),
                                    'sah': (parseFloat(b.out_d_p_prod_qty) * parseFloat(b.production_smv) || 0) / 60
                                });
                            } else {
                                if (b.total_man_hrs > 0) {
                                    daySah.push({
                                        'hr_line_name': b.hr_line_name,
                                        'out_d_p_prod_qty': parseFloat(b.out_d_p_prod_qty),
                                        'stl_smv': parseFloat(b.production_smv),
                                        'sah': (parseFloat(b.out_d_p_prod_qty) * parseFloat(b.production_smv) || 0) / 60
                                    });
                                }
                            }
                        }
                    }
                });
            });

            // console.log('ACHIEVE SAH');
            // console.log(daySah);

            let total = daySah.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.sah); }, 0)

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalDaySah(data, isNumberFormat = true, forEfficiency = false) {
            let daySah = [];
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        if (parseInt(c.hr_line_id) != 406) {

                            if (c.out_d_p_prod_qty != null && parseInt(c.out_d_p_prod_qty) > 0) {
                                if (!forEfficiency) {
                                    daySah.push({
                                        'hr_line_name': c.hr_line_name,
                                        'out_d_p_prod_qty': parseFloat(c.out_d_p_prod_qty),
                                        'stl_smv': parseFloat(c.production_smv),
                                        'sah': (parseFloat(c.out_d_p_prod_qty) * parseFloat(c.production_smv) || 0) / 60
                                    });
                                } else {
                                    if (c.total_man_hrs > 0) {
                                        daySah.push({
                                            'hr_line_name': c.hr_line_name,
                                            'out_d_p_prod_qty': parseFloat(c.out_d_p_prod_qty),
                                            'stl_smv': parseFloat(c.production_smv),
                                            'sah': (parseFloat(c.out_d_p_prod_qty) * parseFloat(c.production_smv) || 0) / 60
                                        });
                                    }
                                }
                            }
                        }
                    });
                });
            });

            // console.log('ACHIEVE SAH');
            // console.log(daySah);

            let total = daySah.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.sah); }, 0)

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalCpm(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        total += isNaN(parseFloat(c.cpm)) ? 0 : parseFloat(c.cpm);
                    });
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalLineCostPerCpm2(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    total += b.single_item_man_hrs * b.cpm * 60;
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalLineCostPerCpm(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        total += c.single_item_man_hrs * c.cpm * 60
                        // total += isNaN(parseFloat(c.line_cost_as_per_cpm)) ? 0 : parseFloat(c.line_cost_as_per_cpm);
                    });
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalLineEarnPerCpm2(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    total += b.out_d_p_prod_qty * b.cm;
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalLineEarnPerCpm(data, isNumberFormat = true) {
            let total = 0;
            data.map(a => {
                a.map(b => {
                    b.map(c => {
                        total += c.out_d_p_prod_qty * c.cm;
                        // total += parseFloat((c.out_d_p_prod_qty == null || isNaN(c.out_d_p_prod_qty) ? 0 : parseFloat(c.out_d_p_prod_qty)) * (c.cm == null || isNaN(c.cm) ? 0 : parseFloat(c.cm)));
                    });
                });
            });

            if (isNumberFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalProfitLoss2(data, isNumberFormat = true) {
            let deviation = this.totalLineEarnPerCpm2(data, false) - this.totalLineCostPerCpm2(data, false);

            if (isNumberFormat) {
                return this.numberFormat(deviation, 2, '.', ',');
            }

            return deviation;
        },
        totalProfitLoss(data, isNumberFormat = true) {
            let deviation = this.totalLineEarnPerCpm(data, false) - this.totalLineCostPerCpm(data, false);

            if (isNumberFormat) {
                return this.numberFormat(deviation, 2, '.', ',');
            }

            return deviation;
        },
        resetColumnHide() {
            this.availableColumn.map(item => {
                return item.isVisible = true
            })
        },
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        async getListData(explicitlyWantsGenerate = false) {
            let self = this;
            self.dataMode = null
            self.generatedData = {
                mode: null,
                unit_name: null,
                production_date: null,
                value: [],
                summary: {
                    number_worker: null,
                    plan_target: null,
                    plan_sah: null,
                    costing_sah: null,
                    plan_man_hrs: null,
                    plan_efficiency: null,
                    stl_smv: null,
                    production_smv: null
                }
            },
            self.snapshotData = {
                mode: null,
                unit_id: null,
                unit: null,
                report_date: null,
                serial: null,
                saved_by: null,
                saved_at: null,
                details: [],
            }
            self.displaySaveDataBtn = false;
            this.input_field.unit_name = null;
            this.input_field.production_date = null;
            this.input_field.data = [];
            this.fields.explicitlyWantsGenerate = explicitlyWantsGenerate;

            self.loading = true;
            if (this.fields.unit_id && this.fields.production_date) {
                await axios
                    .get(`/ind_eng/day_efficiency/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        if (response.data.data == undefined) {
                            self.input_field.unit_name = response.data.old_format.unit_name;
                            self.input_field.production_date = response.data.old_format.production_date;
                            self.input_field.unit_id = self.fields.unit_id;
                            self.input_field.data = response.data.old_format.value ? Object.values(response.data.old_format.value) : [];
                            self.summary = response.data.old_format.summary ?? {
                                'number_worker': null,
                                'plan_efficiency': null,
                                'plan_sah': null,
                                'plan_man_hrs': null,
                                'plan_efficiency': null,
                            };

                            self.new_format.data = response.data.new_format.value ? Object.values(response.data.new_format.value) : [];
                            self.new_format.prev_data = response.data.new_format.prev_value ? Object.values(response.data.new_format.prev_value) : [];
                            self.new_format.summary = response.data.new_format.summary ?? {
                                'number_worker': null,
                                'plan_efficiency': null,
                                'plan_sah': null,
                                'plan_man_hrs': null,
                                'plan_efficiency': null,
                            };

                            self.displaySaveDataBtn = true;
                        } 
                        if (response.data.data) {

                            if (response.data.data.mode == 'snapshot') {
                                self.input_field.unit_name = response.data.data.unit;
                                self.input_field.production_date = response.data.data.production_date;
                                self.input_field.unit_id = response.data.data.unit_id;
                                self.dataMode = response.data.data.mode;
                                self.snapshotData = response.data.data
                            }
                            if (response.data.data.mode == 'generated') {
                                self.input_field.unit_name = response.data.data.unit_name;
                                self.input_field.production_date = response.data.data.production_date;
                                self.input_field.unit_id = response.data.data.unit_id;
                                self.dataMode = response.data.data.mode;
                                self.generatedData = response.data.data

                                self.displaySaveDataBtn = true;
                            }
                        }

                        self.loading = false;
                    })
                    .catch(function (error) {
                        if (error && error.response && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, "error");
                        }
                        
                        self.loading = false;
                    });

            }
        },
        total_line_span_count(line_data) {
            let count = 0
            Object.values(line_data).forEach((val) => {
                count += parseInt(Object.values(val).length);
            });
            return count;
        },
        worker_calculation(item) {
            this.worker_input_field.id = item.id;
            this.worker_input_field.hr_floor_name = item.hr_floor_name;
            this.worker_input_field.hr_line_name = item.hr_line_name;
            let self = this;
            axios
                .get(`/ind_eng/day_efficiency_sewing_daily_line_targets/${item.id}`, {
                    params: {
                        pt_id: item.id,
                        line_id: parseInt(item.hr_line_id),
                        date: self.fields.production_date,
                        unit_id: parseInt(self.fields.unit_id),
                        shift_id: this.fields.shift_id,
                    }
                }) // item.id is pt_id
                .then((response) => {
                    this.worker_input_field.mo = response.data.value.mo;
                    this.worker_input_field.helper = response.data.value.helper;
                    this.worker_input_field.iron_man = response.data.value.iron_man;
                    this.worker_input_field.total_man_hrs = response.data.value.total_man_hrs;
                    this.worker_input_field.man_hrs = response.data.value.man_hrs ? Object.values(response.data.value.man_hrs) : [];
                    this.worker_calculation_dialog = true;
                });
        },
        remarks_modal(item) {
            this.remarks_input_field.id = item.id;
            this.remarks_input_field.hr_floor_name = item.hr_floor_name;
            this.remarks_input_field.hr_line_name = item.hr_line_name;
            this.remarks_input_field.remarks = item.remarks;
            this.remarks_modal_dialog = true;
        },
        add_man_hours() {
            this.worker_input_field.man_hrs.push({ hour: null, worker: null, calcTex: null, calcResHr: null, calcResMin: null });
        },
        remove_man_hours(index) {
            this.worker_input_field.man_hrs.splice(index, 1);
            let len = this.worker_input_field.man_hrs.length;

            for (let i = 0; i <= len - 1; i++) {
                this.hourChange(i)
            }
        },
        hourChange(k) {
            // let totalManPower = parseInt(this.worker_input_field.mo) + parseInt(this.worker_input_field.helper) + parseInt(this.worker_input_field.iron_man);
            // if (this.worker_input_field.man_hrs[k].worker > totalManPower) {
            //     this.worker_input_field.man_hrs[k].worker = totalManPower;
            // }
            let prevHrInMin = 0;
            let worker = parseFloat(this.worker_input_field.man_hrs[k].worker);
            if (k > 0) {
                let prevHr = parseFloat(this.worker_input_field.man_hrs[k - 1].hour);
                let splitedPrevHr = prevHr.toString().split('.');
                prevHrInMin = parseFloat(parseInt(splitedPrevHr[0]) * 60);
                if (splitedPrevHr[1] != undefined) {
                    if (splitedPrevHr[1].length == 1) splitedPrevHr[1] = parseFloat(splitedPrevHr[1]) * 10;
                    prevHrInMin += parseFloat(splitedPrevHr[1])
                }
            }

            let curHr = parseFloat(this.worker_input_field.man_hrs[k].hour);
            let splitedCurHr = curHr.toString().split('.');

            let curHrInMin = parseFloat((parseInt(splitedCurHr[0]) * 60));
            if (splitedCurHr[1] != undefined) {
                if (splitedCurHr[1].length == 1) splitedCurHr[1] = parseFloat(splitedCurHr[1]) * 10;
                curHrInMin += parseFloat(splitedCurHr[1])
            }

            let differenceInMin = curHrInMin - prevHrInMin;

            let differenceInHr = parseFloat(differenceInMin) / 60;
            let splitedDifferenceInHr = differenceInHr.toString().split('.');
            splitedDifferenceInHr[0]
            if (splitedDifferenceInHr[1] != undefined) {
                splitedDifferenceInHr[1] = Math.round(parseFloat(splitedDifferenceInHr[1]) * 60)
            }

            let difference = parseFloat(splitedDifferenceInHr[0] + '.' + splitedDifferenceInHr[1]).toFixed(2);

            let res = (differenceInMin * worker) / 60;
            let splitedRes = res.toString().split('.');

            let minPartIn100 = res - parseFloat(splitedRes[0]);

            if (splitedRes[1] != undefined && splitedRes[1].length == 1) {
                splitedRes[1] = parseFloat(splitedRes[1]) * 10;
            } else {
                splitedRes[1] = 0
            }

            this.worker_input_field.man_hrs[k].calcTex = `${difference} x ${worker} = ${splitedRes[0] + '.' + (minPartIn100 * 60).toFixed(0)}`
            this.worker_input_field.man_hrs[k].calcResHr = splitedRes[0] + '.' + splitedRes[1].toFixed(0);
            this.worker_input_field.man_hrs[k].calcResMin = differenceInMin * worker;

            let len = this.worker_input_field.man_hrs.length;
            if (k < len - 1) {
                for (let i = k + 1; i <= len - 1; i++) {
                    this.hourChange(i)
                }
            }

        },
        worker_calculation_data_store() {
            this.btn_loader = true;
            this.worker_input_field.total_man_hrs = this.totalManHrs;
            console.log(this.fields);
            axios
                .put("/ind_eng/day_efficiency/" + this.worker_input_field.id, {...this.worker_input_field, 
                    unit_id: this.fields.unit_id,
                    shift_id: this.fields.shift_id,
                    production_date: this.fields.production_date
                })
                .then((res) => {
                    if (res.data.type === 'success') {
                        this.btn_loader = false;
                        this.worker_calculation_dialog = false;
                        this.fields.production_date = this.input_field.production_date;
                        this.fields.unit_id = this.input_field.unit_id;
                        console.log(this.input_field)
                        console.log(this.fields)
                        this.getListData();
                    }
                    $.notify(res.data.message, res.data.type);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        remarks_data_store() {
            this.remarks_btn_loader = true;
            this.remarks_input_field.total_man_hrs = this.totalManHrs;
            axios
                .put("/ind_eng/day_efficiency_remarks_update/" + this.remarks_input_field.id, this.remarks_input_field)
                .then((res) => {
                    if (res.data.type === 'success') {
                        this.remarks_btn_loader = false;
                        this.remarks_modal_dialog = false;
                        this.fields.production_date = this.input_field.production_date;
                        this.fields.unit_id = this.input_field.unit_id;
                        this.getListData();
                    }
                    $.notify(res.data.message, res.data.type);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        calculateEfficiency(item, isNumberFormat = true)
        {
            let sah = parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                        ? 0
                        : parseFloat(item.out_d_p_prod_qty)) * (item.production_smv == null || isNaN(item.production_smv)
                            ? 0
                            : parseFloat(item.production_smv))) / 60)

            let efficiency = !isNaN(parseFloat(item.total_man_hrs)) && parseFloat(item.total_man_hrs) > 0 ? sah / parseFloat(item.total_man_hrs) * 100 : 0;

            if (isNumberFormat) {
                return parseFloat(this.numberFormat(efficiency, 2, '.', ','));
            }

            return efficiency;
        },
        avgEfficiency(line_data, isNumberFormat = true)
        {
            let lineAvgEfficiency = 0;
            let self = this
            for(let x = 0; x <= line_data.length - 1; x++) {
                for (let y = 0; y <= line_data[x].length - 1; y++) {
                    lineAvgEfficiency += this.calculateEfficiency(line_data[x][y])
                }
            }

            if (isNumberFormat) {
                return this.numberFormat(lineAvgEfficiency, 2, '.', ',')
            }

            return lineAvgEfficiency;
        },
        // roundUpToTwoDecimalPlaces(number) {
        //     const factor = 100; // 10^2 for two decimal places
        //     return Math.ceil(number * factor) / factor;
        // }
    },
};
</script>
<style scoped>
.t_head {
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.table-responsive {
    height: calc(100vh - 375px);
    text-align: center;
    white-space: nowrap;
}

.sticky-top {
    z-index: 1 !important;
}

.main_header_top>th:first-child {
    position: sticky;
    left: 0;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:first-child {
    position: sticky;
    left: 0;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(2) {
    position: sticky;
    left: 50px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(3) {
    position: sticky;
    left: 100px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(4) {
    position: sticky;
    left: 350px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(5) {
    position: sticky;
    left: 455px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(6) {
    position: sticky;
    left: 555px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.body_part>th:first-child {
    position: sticky;
    left: 0;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(2) {
    position: sticky;
    left: 50px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(3) {
    position: sticky;
    left: 100px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(4) {
    position: sticky;
    left: 350px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(5) {
    position: sticky;
    left: 455px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(6) {
    position: sticky;
    left: 555px;
    z-index: 0;
    background: white;
    color: black;
}

.day_efficiency_table tr:hover td:first-child,
.day_efficiency_table tr:hover td:nth-child(2),
.day_efficiency_table tr:hover td:nth-child(3),
.day_efficiency_table tr:hover td:nth-child(4),
.day_efficiency_table tr:hover td:nth-child(5),
.day_efficiency_table tr:hover td:nth-child(6) {
    background: #deefbc !important;
}


#per-page-dropdown:hover {
    background-color: #089bab !important;
    color: #ffffff !important;
}

.scroll {
    height: 140px;
    width: 100%;
    overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
    visibility: visible;
}

.scroll::-webkit-scrollbar-thumb {
    background-color: darkgrey;
    visibility: hidden;
}

.scroll::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}
.table .t_head:last-child,.table .t_body:last-child {
  width: 100%;
}

.progress-wrapper {
  width: 100%;
  height: 20px;
  background-color: #e0e0e0;
}
.progress-bar {
  height: 100%;
  background-color: #4caf50;
  transition: width 0.3s ease-in-out;
}

.snaphost-by-bg {
    position: relative;
    padding-left: 2em; /* Adjust for space for the icon */
}

.snaphost-by-bg::before {
    content: "\f030"; /* Unicode for `la-camera` icon */
    font-family: "Line Awesome Free"; /* Line Awesome font */
    font-weight: 900;
    position: absolute;
    right: 60px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 5em;
    color: rgba(0, 0, 0, 0.2); /* Light "background" feel */
    pointer-events: none; /* Let clicks go through */
}

</style>
