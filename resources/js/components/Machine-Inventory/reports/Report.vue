<template>
    <div>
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
        <div v-else class="row">
            <template v-if="fields.report_type === 'operator-skill-summary'">
                <OperatorSkillSummary :item="resultData" />
            </template>
            <template v-if="fields.report_type === 'pg-skill-matrix'">

                <PgSkillMatrix :item="resultData" />
            </template>
            <template v-else>
                <div class="col-sm-12">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div class="col-sm-3" style="width: 25%; float: left;">
                                        <button v-if="fields.report_type != 'day-efficiency'" type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                                            <i class="las la-print"></i>
                                        </button>

                                        <button v-if="fields.report_type === 'day-efficiency'" class="btn btn-sm btn-success" @click="dayEfficiencyExcelDownload"><i class="las la-file-excel"></i> Day Efficiency Download</button>

                                        <span type="button" v-if="fields.report_type === 'day-efficiency-new'" class="btn btn-sm btn-success" @click="dayEfficiencyNewExcelDownload"><i class="las la-file-excel"></i> Download</span>
                                        <!-- <button type="button" v-if="fields.report_type === 'day-efficiency'" class="btn btn-sm btn-primary" @click="excelDownload"><i class="las la-file-excel"></i> Day Efficiency Download</button> -->

                                        <button v-else @click="excelMonitoringReport" target="_blank"
                                            type="button"
                                            class="btn btn-sm btn-success hidden-print"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>

                                        <!-- <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a> -->
                                    </div>
                                    <div class="col-sm-6" style="width: 50%; float: left;">
                                        <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ capitalizeFirstWord(fields.report_type) }} Report</h4>
                                        <h5 style="text-align: center;" >
                                            Unit <b>: <span v-for="u in getData.input.unit"> {{ getData.unit[u].hr_unit_short_name }}, </span></b>
                                        </h5>
                                        <h5 style="text-align: center;" v-if="!lineWiseDesignation && !lineWiseOperation && fields.report_type != 'day-efficiency'">Total Employee <b>: {{ getData.totalEmployees }}</b></h5>
                                        <h5 style="text-align: center;" v-if="fields.report_type == 'day-efficiency' && getData.input.from_date != '' && getData.input.to_date != ''">From date <b>: {{ getData.input.from_date }}</b>, To date <b>: {{ getData.input.to_date }}</b></h5>
                                    </div>
                                    <div class="col-sm-3" style="width: 25%; float: left;"></div>
                                </div>
                            </div>

                            <div class="report-section-fixed" v-on:scroll="onScroll">
                                <table
                                    v-if="fields.report_type === 'skill-matrix'"
                                    class="table table-bordered table-hover table-head table-sm skill-report-table"
                                    style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;"
                                    border="1"
                                    cellpadding="5"
                                >
                                    <thead>
                                        <tr>
                                            <th :colspan="columnSequence.length" class="text-center text-white bg-primary left-fixed-header">Operator Detail</th>
                                            <th :colspan="getData.columnOprCount" class="text-center text-white bg-success">Operation Skill Detail</th>
                                            <th :colspan="getData.columnSumCount" class="text-center text-white bg-info">Operator Summary</th>
                                        </tr>
                                        <tr class="left-fixed-row">
                                            <th v-for="col in columnSequence" class="capitalize cursor-pointer text-center bg-primary text-white left-fixed" @click="sortBy(col.name)">
                                                <span v-html="columnName(col)"></span>
                                                <!-- <span class="dataTables_filter">
                                                    <i :class="sort.field === col.name && sort.desc?'las la-sort-amount-down':'las la-sort-amount-up'"></i>
                                                </span> -->
                                            </th>
                                            <th v-if="fields.report_type === 'skill-matrix'" v-for="(addcol,k) in getData.addColumnInfo" class="capitalize cursor-pointer text-center bg-success text-white">
                                                <span>{{ addcol }}</span>
                                            </th>
                                            <th v-if="fields.report_type === 'skill-matrix'" v-for="addcolsum in getData.addColumnSummary" class="capitalize cursor-pointer text-center bg-info text-white">
                                                <span v-html="columnSumName(addcolsum)"></span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(d) in sortedData">
                                            <td class="left-fixed" v-for="col in columnSequence">
                                                <p v-if="col.name === 'name' ||col.name === 'designation' ||col.name === 'department'||col.name === 'service_length'" class="">
                                                    <a
                                                        class="text-black"
                                                        v-if="col.name === 'name'"
                                                        :href="base_url+'/hr/recruitment/employee/show/'+d.id"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Employee Details"
                                                    >
                                                        {{ d[col.name] }}
                                                    </a>
                                                    <a v-else>
                                                        {{ d[col.name] }}
                                                    </a>
                                                </p>
                                                <p v-else>
                                                    {{ d[col.name] }}
                                                </p>
                                            </td>
                                            <td v-if="fields.report_type === 'skill-matrix'" v-for="(addcol,dk) in getData.addColumnInfo" class="capitalize">
                                                <span>
                                                    {{ d.skill_details[dk]?d.skill_details[dk].efficiency_level+' %':'' }}
                                                </span>
                                            </td>
                                            <td v-if="fields.report_type === 'skill-matrix'" v-for="adcolsum in getData.addColumnSummary">
                                                {{ d[adcolsum]?d[adcolsum]:'' }}
                                            </td>
                                        </tr>
                                        <tr v-if="resultData.length === 0">
                                            <td :colspan="parseInt(fields.columns.length) + parseInt(getData.columnOprCount) + parseInt(getData.columnSumCount)"><p class="text-center">No Data Found!</p></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <template v-else-if="fields.report_type === 'day-efficiency'">
                                    <template v-for="(data, u) in resultData">
                                        <template v-if="data.value.length > 0">
                                            <h3 style="text-align: center; margin: 20px 0;" v-if="data.value[0][0][0][0].hr_unit_id == 1">MBM</h3>
                                            <h3 style="text-align: center; margin: 20px 0;" v-if="data.value[0][0][0][0].hr_unit_id == 2">CEIL</h3>
                                            <h3 style="text-align: center; margin: 20px 0;" v-if="data.value[0][0][0][0].hr_unit_id == 3">AQL</h3>

                                            <table
                                                class="table table-bordered table-hover table-head table-sm day-efficiency-report-table"
                                                style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;"
                                                border="1"
                                                cellpadding="5"
                                            >
                                                <thead>
                                                    <tr class="main_header_top">
                                                        <th scope="col" class="t_head" colspan="7" style="display: block; width: 795px;">Order Details</th>
                                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Buyer')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product Category')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible||(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">
                                                            Order Details
                                                        </th>
                                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'FOB')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible || (availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible||(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible">
                                                            SMV
                                                        </th>
                                                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Plan MP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan WH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible||(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible||(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible||(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">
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
                                                        >Profit Margin</th>
                                                    </tr>
                                                    <tr class="sticky-top sub_header">
                                                        <th scope="col" class="t_head" style="width: 50px !important; display: inline-block;">Unit</th>
                                                        <th scope="col" class="t_head" style="width: 88px !important; left: 50px; display: inline-block;">Prod Date</th>
                                                        <th scope="col" class="t_head" style="width: 50px !important; left: 138px; display: inline-block;">Floor</th>
                                                        <th scope="col" class="t_head" style="width: 50px !important; left: 188px; display: inline-block;">Line</th>
                                                        <th scope="col" class="t_head" style="width: 217px !important; left: 238px; display: inline-block;">Order No/Style</th>
                                                        <th scope="col" class="t_head" style="width: 105px !important; left: 455px; display: inline-block;">MBM Order No.</th>
                                                        <th scope="col" class="t_head" style="width: 100px !important; left: 560px; display: inline-block;">PO NO</th>
                                                        <th scope="col" class="t_head" style="width: 135px !important; left: 660px; display: inline-block;">Color</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">Buyer</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">Product Category</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">FOB</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">Costing SMV</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Calculation">Sewing SMV</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">Plan MP</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">Plan Target</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">Plan WH</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible">Plan Man Hour</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">Plan SAH</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">Plan Target Effi %</th>
                                                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">Product CM ($)</th>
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
                                                    <tr v-if="data.value.length == 0">
                                                        <td colspan="36">No Data Found!</td>
                                                    </tr>

                                                    <template v-else>
                                                        <template v-for="(date_data, date_index) in data.value">
                                                            <template v-for="(line_data, line_index) in date_data">
                                                                <template v-for="(order_data, order_index) in line_data">
                                                                    <template v-for="(item, po_index) in order_data">
                                                                        <tr v-if="order_index == 0 && po_index == 0" class="body_part">
                                                                            <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 1">MBM</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 2">CEIL</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 3">AQL</span>
                                                                            </th>
                                                                            <th scope="row" style="width: 88px; left: 50px; display: inline-block;" class="t_body">
                                                                                {{ item.d_prod_date }}
                                                                            </th>
                                                                            <th scope="row" style="width: 50px; left: 138px; display: inline-block;" class="t_body">
                                                                                {{ item.hr_floor_name?.split(" ")[0] }}
                                                                            </th>
                                                                            <th style="width: 50px; left: 188px; display: inline-block;" class="t_body">
                                                                                {{ item.hr_line_name }}
                                                                            </th>
                                                                            <th style="width: 217px; left: 238px; display: inline-block;" class="t_body">{{ item.stl_no }}</th>
                                                                            <th style="width: 105px; left: 455px; display: inline-block;" class="t_body">{{ item.order_code }}</th>
                                                                            <th style="width: 100px; left: 560px; display: inline-block; min-height: 32px;" class="t_body">{{ item.po_no }}</th>
                                                                            <th style="width: 135px; left: 660px; display: inline-block;" class="t_body">{{ item.color_name }}</th>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                                            <td class="t_body" :style="parseInt(item.stl_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                                            <td class="t_body" :style="parseInt(item.production_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Caculation">{{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}</td>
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
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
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
                                                                            <!-- <td>{{ parseFloat(item.efficiency_percentage).toFixed(2) }}%</td> -->

                                                                            <td class="t_body" :rowspan="total_line_span_count(line_data)" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                                                                {{ avgEfficiency(line_data) }}%
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                                                {{ item.cpm }}
                                                                                <!-- {{
                                                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                                                            parseFloat(item.production_smv))).toFixed(2)
                                                                                }} -->
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible">{{ numberFormat(parseFloat(item.line_cost_as_per_cpm), 2, '.', ',') }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible">
                                                                                {{ numberFormat(parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))), 2, '.', ',')
                                                                                }}
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" :style="`background: ${item.profit_loss_bg}`">
                                                                                {{
                                                                                    numberFormat(parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)), 2, '.', ',')
                                                                                }}
                                                                            </td>
                                                                            <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                                                item.remarks }}</td>
                                                                        </tr>
                                                                        <tr v-else class="body_part">
                                                                            <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 1">MBM</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 2">CEIL</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 3">AQL</span>
                                                                            </th>
                                                                            <th class="t_body" scope="row" style="width: 88px; left: 50px; display: inline-block;">
                                                                                {{ item.d_prod_date }}
                                                                            </th>
                                                                            <th class="t_body" scope="row" style="width: 50px; left: 138px; display: inline-block;">
                                                                                {{ item.hr_floor_name?.split(" ")[0] }}
                                                                            </th>
                                                                            <th class="t_body" style="width: 50px; left: 188px; display: inline-block;">
                                                                                {{ item.hr_line_name }}
                                                                            </th>
                                                                            <th class="t_body" style="width: 217px; left: 238px; display: inline-block;">{{ item.stl_no }}</th>
                                                                            <th class="t_body" style="width: 105px; left: 455px; display: inline-block;">{{ item.order_code }}</th>
                                                                            <th class="t_body" style="width: 100px; left: 560px; display: inline-block; min-height: 32px;">{{ item.po_no }}</th>
                                                                            <th class="t_body" style="width: 135px; left: 660px; display: inline-block;">{{ item.color_name }}</th>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                                            <td class="t_body" :style="parseInt(item.stl_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                                            <td class="t_body" :style="parseInt(item.production_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Calculation">{{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}</td>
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
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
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
                                                                            <!-- <td class="t_body" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                                                                <b>
                                                                                    {{ floating2Point(parseFloat(item.day_working_hour)) }}
                                                                                </b>
                                                                            </td> -->
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">

                                                                                {{ numberFormat(item.wip, 0, '.', ',') }}
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.single_item_man_hrs }}</td>
                                                                            <!-- <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_man_hrs }}</td> -->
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
                                                                            <!-- <td :rowspan="total_line_span_count(line_data)">
                                                                                {{ avgEffeciency(line_data) }}%
                                                                            </td> -->
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                                                {{ numberFormat(item.cpm, 2, '.', ',') }}
                                                                                <!-- {{
                                                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                                                            parseFloat(item.production_smv))).toFixed(2)
                                                                                }} -->
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible">{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible">
                                                                                {{ numberFormat(parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))), 2, '.', ',')
                                                                                }}
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" :style="`background: ${item.profit_loss_bg}`">
                                                                                {{
                                                                                    numberFormat(parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)), 2, '.', ',')
                                                                                }}
                                                                            </td>

                                                                            <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                                                item.remarks }}</td>
                                                                        </tr>
                                                                    </template>
                                                                </template>
                                                            </template>

                                                            <tr v-if="date_data.length > 0" style="font-weight: 700; background: cornsilk; top: 32px;" class="body_part sticky-top sub_header">
                                                                <th scope="row" style="width: 795px; display: inline-block; text-align: left;" class="t_body">Total</th>
                                                                <!-- <td scope="row" class="t_head" style="width: 855px; display: inline-block;">Total</td> -->
                                                                <td colspan="3">&nbsp;</td>
                                                                <td v-text="totalCostingSMV(date_data)"></td>
                                                                <td v-text="totalSewingSMV(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible" v-text="totalPlanManPower(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible" v-text="totalPlanTarget(date_data)"></td>
                                                                <td v-text="totalPlanWorkingHour(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible" v-text="totalPlanManHour(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible" v-text="totalPlanSah(date_data)"></td>
                                                                <td v-text="totalPlanTargetEfficiency(date_data)"></td>
                                                                <td v-text="totalCM(date_data)"></td>
                                                                <td v-text="totalMO(date_data)"></td>
                                                                <td v-text="totalHP(date_data)"></td>
                                                                <td v-text="totalIM(date_data)"></td>
                                                                <td v-text="totalManPower(date_data)"></td>
                                                                <td v-text="totalPlanVsPresentManPower(date_data)"></td>
                                                                <td title="hh:mm" v-text="totalDayWorkingHrs(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible" v-text="totalInputQty(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible" v-text="totalOutputQty(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible" v-text="totalWip(date_data)"></td>
                                                                <td colspan="2"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible" v-text="totalDayManHour(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible" v-text="totalDaySah(date_data)"></td>
                                                                <td v-text="unitEfficiency(date_data)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Calculate based on only defined man hours row greater than 0"></td>
                                                                <td v-text="unitAvgEfficiency(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible" v-text="totalCpm(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible" v-text="totalLineCostPerCpm(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible" v-text="totalLineEarnPerCpm(date_data)"></td>
                                                                <td v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" v-text="totalProfitLoss(date_data)"></td>
                                                            </tr>
                                                        </template>
                                                    </template>

                                                </tbody>
                                            </table>
                                        </template>

                                    </template>
                                </template>
                                <template v-else-if="fields.report_type === 'day-efficiency-new'">
                                    <template v-for="(data, unit) in resultData">
                                        <h3 class="text-center mt-4 mb-2">{{  unit  }}</h3>
                                            <SnapshotTable2
                                                :data="data"
                                                :key="unit"></SnapshotTable2>
                                    </template>
                                </template>
                                <template v-else>
                                    <div class="row m-0" id="report-section-print">
                                        <div class="col-12" style="margin-bottom: 20px;" v-if="!lineWiseDesignation && !lineWiseOperation">
                                            <table class="table table-bordered table-hover table-head table-sm skill-report-table" style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
                                                <thead>
                                                    <!-- <tr>
                                                        <th class="bg-success text-white text-center" :colspan="4">Unit Wise Summary</th>
                                                    </tr> -->
                                                    <tr>
                                                        <th class="bg-info text-white text-center">Line</th>
                                                        <th class="bg-info text-white text-center">Designation</th>
                                                        <th class="bg-info text-white text-center">Person</th>
                                                        <th class="bg-info text-white text-center">Average Efficiency</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(designationWiseAllData,key1) in lineWiseAllData">
                                                        <template v-for="(employeeWiseAllData, key2 ,index) in designationWiseAllData">
                                                            <tr>
                                                                <td class="text-center" v-if="index===0" :rowspan="Object.values(designationWiseAllData).length">{{key1}}</td>
                                                                <td class="text-center">{{designationForReport[key2]}}</td>
                                                                <td class="text-center text-info" @click="emplyeeList(employeeWiseAllData)"> <b>{{employeeWiseAllData[0].total_person}}</b></td>
                                                                <td class="text-center">{{employeeWiseAllData[0].average}}%</td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-12" style="margin-bottom: 20px;" v-if="lineWiseDesignation || lineWiseOperation">
                                            <table class="table table-bordered table-hover table-head table-sm skill-report-table" style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
                                                <thead>
                                                    <tr>
                                                        <th class="bg-info text-white text-center">Line</th>
                                                        <th class="bg-info text-white text-center">Operation</th>
                                                        <th class="bg-info text-white text-center">Person</th>
                                                        <th class="bg-info text-white text-center">Average Efficiency</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(operationWiseAllData,key1) in designationWiseAllData">
                                                        <template v-for="(employeeWiseAllData,key2,index) in operationWiseAllData">
                                                            <tr>
                                                                <td class="text-center" v-if="index===0" :rowspan="Object.values(operationWiseAllData).length">{{key1}}</td>
                                                                <td class="text-center">{{key2}}</td>
                                                                <td class="text-center text-info" @click="emplyeefilterList(key1,key2)"><b>{{employeeWiseAllData[0].total_person}}</b></td>
                                                                <td class="text-center">{{employeeWiseAllData[0].average}}%</td>
                                                            </tr>
                                                        </template>

                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </template>
                            </div>




                            <!-- model -->
                            <div class="modal fade apps-modal" id="emplyeeModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content" style="height: auto; width: 75%; left: 8%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                                        <div class="content-area p-4">
                                            <h4 class="font-weight-bold text-center">Employees List</h4>
                                            <hr />
                                            <div class="item_section quick-bom-table">
                                                <div v-if="emplyee_loading" class="animationLoading">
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
                                                <div v-else>
                                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList" style="width: 100%;">
                                                        <thead>
                                                            <tr class="text-center active">
                                                                <th width="10" class="vertical-align bg-primary text-white">SL</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">Name</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">Id</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">Unit</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">Designation</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">DOJ</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">Contract No</th>
                                                                <th width="100" class="vertical-align bg-primary text-white">Avg. Efficiency</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody class="xyz-body">
                                                            <template v-for="(employee,key) in emplyee_information">
                                                            <tr>
                                                                <td class="text-center">{{key+1}}</td>
                                                                <td class="text-center">{{employee.name}}</td>
                                                                <td class="text-center">{{employee.employee_id}}</td>
                                                                <td class="text-center">{{employee.hr_unit_short_name}}</td>
                                                                <td class="text-center">{{designationForReport[employee.designation_id]}}</td>
                                                                <td class="text-center">{{employee.doj}}</td>
                                                                <td class="text-center">{{employee.contract_no}}</td>
                                                                <td class="text-center">{{employee.average_efficiency}}%</td>
                                                            </tr>
                                                        </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="row" style="margin-top: 20px !important;">
                                                <div class="col-sm-8"></div>
                                                <div class="col-sm-2"></div>
                                                <div class="col-sm-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <!-- id="exportTable" v-if="fields.report_type === 'day-efficiency'" -->
        <div id="exportTable" v-if="fields.report_type === 'day-efficiency'" class="table-responsive" style="height: calc(100vh - 250px) !important; " >
            <table  v-show="false">
                <thead>
                    <tr class="main_header_top">
                        <th scope="col" class="t_head" colspan="7" style="display: block; width: 795px;">Order Details</th>
                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Buyer')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product Category')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible||(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">
                            Order Details
                        </th>
                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'FOB')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible || (availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible||(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible">
                            SMV
                        </th>
                        <th scope="col" class="t_head" :colspan="Number((availableColumn.find(({ name }) => name === 'Plan MP')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan WH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible) + Number((availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible)" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible||(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible||(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible||(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible||(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">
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
                        >Profit Margin</th>
                    </tr>
                    <tr class="sticky-top sub_header">
                        <th scope="col" class="t_head" style="width: 50px !important; display: inline-block;">Unit</th>
                        <th scope="col" class="t_head" style="width: 88px !important; left: 50px; display: inline-block;">Prod Date</th>
                        <th scope="col" class="t_head" style="width: 50px !important; left: 138px; display: inline-block;">Floor</th>
                        <th scope="col" class="t_head" style="width: 50px !important; left: 188px; display: inline-block;">Line</th>
                        <th scope="col" class="t_head" style="width: 217px !important; left: 238px; display: inline-block;">Order No/Style</th>
                        <th scope="col" class="t_head" style="width: 105px !important; left: 455px; display: inline-block;">MBM Order No.</th>
                        <th scope="col" class="t_head" style="width: 100px !important; left: 560px; display: inline-block;">PO NO</th>
                        <th scope="col" class="t_head" style="width: 135px !important; left: 660px; display: inline-block;">Color</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">Buyer</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">Product Category</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">FOB</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">Costing SMV</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Calculation">Sewing SMV</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">Plan MP</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">Plan Target</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">Plan WH</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible">Plan Man Hour</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH')).isVisible">Plan SAH</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">Plan Target Effi %</th>
                        <th scope="col" class="t_head" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">Product CM ($)</th>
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
                    <template v-for="(data, u) in resultData">
                        <template v-if="data.value.length > 0">
                            <template v-for="(date_data, date_index) in data.value">
                                <template v-for="(line_data, line_index) in date_data">
                                    <template v-for="(order_data, order_index) in line_data">
                                        <template v-for="(item, po_index) in order_data">
                                            <tr v-if="order_index == 0 && po_index == 0" class="body_part">
                                                                            <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 1">MBM</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 2">CEIL</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 3">AQL</span>
                                                                            </th>
                                                                            <th scope="row" style="width: 88px; left: 50px; display: inline-block;" class="t_body">
                                                                                {{ item.d_prod_date }}
                                                                            </th>
                                                                            <th scope="row" style="width: 50px; left: 138px; display: inline-block;" class="t_body">
                                                                                {{ item.hr_floor_name?.split(" ")[0] }}
                                                                            </th>
                                                                            <th style="width: 50px; left: 188px; display: inline-block;" class="t_body">
                                                                                {{ item.hr_line_name }}
                                                                            </th>
                                                                            <th style="width: 217px; left: 238px; display: inline-block;" class="t_body">{{ item.stl_no }}</th>
                                                                            <th style="width: 105px; left: 455px; display: inline-block;" class="t_body">{{ item.order_code }}</th>
                                                                            <th style="width: 100px; left: 560px; display: inline-block; min-height: 32px;" class="t_body">{{ item.po_no }}</th>
                                                                            <th style="width: 135px; left: 660px; display: inline-block;" class="t_body">{{ item.color_name }}</th>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                                            <td class="t_body" :style="parseInt(item.stl_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                                            <td class="t_body" :style="parseInt(item.production_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Caculation">{{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}</td>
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
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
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
                                                                            <!-- <td>{{ parseFloat(item.efficiency_percentage).toFixed(2) }}%</td> -->

                                                                            <td class="t_body" :rowspan="total_line_span_count(line_data)" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                                                                {{ avgEfficiency(line_data) }}%
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                                                {{ item.cpm }}
                                                                                <!-- {{
                                                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                                                            parseFloat(item.production_smv))).toFixed(2)
                                                                                }} -->
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible">{{ numberFormat(parseFloat(item.line_cost_as_per_cpm), 2, '.', ',') }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible">
                                                                                {{ numberFormat(parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))), 2, '.', ',')
                                                                                }}
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" :style="`background: ${item.profit_loss_bg}`">
                                                                                {{
                                                                                    numberFormat(parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)), 2, '.', ',')
                                                                                }}
                                                                            </td>
                                                                            <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                                                item.remarks }}</td>
                                                                        </tr>
                                                                        <tr v-else class="body_part">
                                                                            <th scope="row" style="width: 50px; display: inline-block;" class="t_body">
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 1">MBM</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 2">CEIL</span>
                                                                                <span v-if="data.value[0][0][0][0].hr_unit_id == 3">AQL</span>
                                                                            </th>
                                                                            <th class="t_body" scope="row" style="width: 88px; left: 50px; display: inline-block;">
                                                                                {{ item.d_prod_date }}
                                                                            </th>
                                                                            <th class="t_body" scope="row" style="width: 50px; left: 138px; display: inline-block;">
                                                                                {{ item.hr_floor_name?.split(" ")[0] }}
                                                                            </th>
                                                                            <th class="t_body" style="width: 50px; left: 188px; display: inline-block;">
                                                                                {{ item.hr_line_name }}
                                                                            </th>
                                                                            <th class="t_body" style="width: 217px; left: 238px; display: inline-block;">{{ item.stl_no }}</th>
                                                                            <th class="t_body" style="width: 105px; left: 455px; display: inline-block;">{{ item.order_code }}</th>
                                                                            <th class="t_body" style="width: 100px; left: 560px; display: inline-block; min-height: 32px;">{{ item.po_no }}</th>
                                                                            <th class="t_body" style="width: 135px; left: 660px; display: inline-block;">{{ item.color_name }}</th>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.prd_type_name }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.agent_fob }}</td>
                                                                            <td class="t_body" :style="parseInt(item.stl_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.stl_smv) > 0 ? item.stl_smv : 'IE INCOMPLETE' }}</td>
                                                                            <td class="t_body" :style="parseInt(item.production_smv) == 0 ? 'color: crimson; font-size: 9px' : ''" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" data-name="Production SMV | Sewing SMV | Calculation">{{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}</td>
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
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi %')).isVisible">
                                                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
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
                                                                            <!-- <td class="t_body" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                                                                <b>
                                                                                    {{ floating2Point(parseFloat(item.day_working_hour)) }}
                                                                                </b>
                                                                            </td> -->
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.in_d_p_prod_qty, 0, '.', ',') }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.out_d_p_prod_qty, 0, '.', ',') }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">

                                                                                {{ numberFormat(item.wip, 0, '.', ',') }}
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.single_item_man_hrs }}</td>
                                                                            <!-- <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_man_hrs }}</td> -->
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
                                                                            <!-- <td :rowspan="total_line_span_count(line_data)">
                                                                                {{ avgEffeciency(line_data) }}%
                                                                            </td> -->
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                                                                {{ numberFormat(item.cpm, 2, '.', ',') }}
                                                                                <!-- {{
                                                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                                                            parseFloat(item.production_smv))).toFixed(2)
                                                                                }} -->
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible">{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible">
                                                                                {{ numberFormat(parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))), 2, '.', ',')
                                                                                }}
                                                                            </td>
                                                                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible" :style="`background: ${item.profit_loss_bg}`">
                                                                                {{
                                                                                    numberFormat(parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)), 2, '.', ',')
                                                                                }}
                                                                            </td>

                                                                            <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                                                                item.remarks }}</td>
                                                                        </tr>
                                        </template>
                                    </template>
                                </template>
                            </template>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</template>
<script>
    import SnapshotTable2 from "../day-efficiency/SnapshotTable2.vue";
    import * as XLSX from "xlsx";
    import moment from "moment";
    import OperatorSkillSummary from './OperatorSkillSummary';
    import PgSkillMatrix from './PgSkillMatrix';
    export default {
        name: "IE-Adv-Filter-Report",
        components:{OperatorSkillSummary,PgSkillMatrix, SnapshotTable2},
        data() {
            return {
                returnedUnits: [],
                base_url: window.location.origin,
                loader: true,
                emplyee_loading:false,
                resultData: [],
                emplyee_information:[],
                filterEmployeeData:[],
                designationForReport: [],
                lineWiseAllData: [],
                lineWiseUnit: [],
                lineWiseDesignation: [],
                lineWiseOperation: [],
                getData: [],
                sort: {
                    field: "",
                    format: "text",
                    desc: false,
                },
                dataCount: 0,
                dataLimit: 100,
                clientHeight: 0,
                urldata: "",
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
                    { sl: 16, name: "Plan SAH", isVisible: true, isDisabled: false },
                    { sl: 17, name: "Plan Target Effi %", isVisible: true, isDisabled: false },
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
            };
        },
        props: ["attributes", "fields", "availcolumn"],

        computed: {
            columnSequence() {
                $(".app-loader").hide();
                return _.orderBy(this.fields.columns, "sl", "asc");
            },
            sortedData: function () {
                if(this.fields.report_type !== 'operator-skill-summary')
                {
                    let self = this;
                    let field = self.sort.field;
                    if (field === "designation") {
                        field = "grade_sequence";
                    } else if (field === "unit") {
                        field = "unit_sequence";
                    } else if (field === "service_length") {
                        field = "service_count";
                    }
                    $(".app-loader").hide();
                    this.$nextTick(() => {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    try {
                        let resultArray = $.map(self.resultData, function (value, index) {
                            return [value];
                        });
                        $(".app-loader").hide();
                        return resultArray.sort((a, b) => {
                            let modifier = 1;
                            if (self.sort.desc) modifier = -1;
                            if (self.sort.format === "digit") {
                                if (self.sort.desc) {
                                    return a[field] - b[field];
                                } else {
                                    return b[field] - a[field];
                                }
                            } else {
                                if (a[field] < b[field]) return -1 * modifier;
                                if (a[field] > b[field]) return 1 * modifier;
                                return 0;
                            }
                        });
                    } catch (error) {
                        console.log(error);
                    }
                }

            },
        },

        methods: {
            dayEfficiencyExcelDownload() {
                const table = document.getElementById("exportTable");
                const worksheet = XLSX.utils.table_to_sheet(table);
                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
                XLSX.writeFile(workbook, "day-efficiency-report-by-date-range.xlsx");
            },
            dayEfficiencyNewExcelDownload() {
                let currentUrl = window.location.href;
                let explodedCurrentUrl = currentUrl.split("?");
                let baseUrl = explodedCurrentUrl[0];
                let params = explodedCurrentUrl[1] ? explodedCurrentUrl[1].split("&") : [];

                // Add export=excel param
                params.push("export=excel");

                // Build final URL
                let excelExportUrl = baseUrl + "?" + params.join("&");
                console.log(excelExportUrl);

                // Redirect (or use window.open if you want a new tab)
                // window.location.href = excelExportUrl;
                window.open(excelExportUrl, '_blank');
            },

            // excelDownload() {
            //     this.isDownload = true;
            //     setTimeout(function() {
            //         var myBlob =  new Blob( [$("#exportTable").html()] , {type:'application/vnd.ms-excel'});
            //         var url = window.URL.createObjectURL(myBlob);
            //         var a = document.createElement("a");
            //         document.body.appendChild(a);
            //         a.href = url;
            //         a.download = "day-efficiency-report-by-date-range.xls";
            //         a.click();
            //     }, 800);

            //     setTimeout(function() { window.URL.revokeObjectURL(url); }, 300);

            //     let self = this;
            //     setTimeout(function() {
            //         self.isDownload = false;
            //     }, 800);
            // },

            capitalizeFirstWord(text) {
                if (!text) return '';
                return text.charAt(0).toUpperCase() + text.slice(1);
            },
            excelMonitoringReport() {
                // // Clone your table
                // var table = $("#report-section").clone();

                // // Remove all inline styles, classes, and extra attributes
                // table.find("*").removeAttr("style").removeAttr("class");

                // // Keep only `rowspan` and `colspan` (others removed)
                // table.find("*").each(function() {
                //     $.each(this.attributes, function() {
                //         if (this.name !== "rowspan" && this.name !== "colspan") {
                //             $(this.ownerElement).removeAttr(this.name);
                //         }
                //     });
                // });

                var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "export.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            totalProfitLoss(data, isNumberFormat = true) {
                let deviation = this.totalLineEarnPerCpm(data, false) - this.totalLineCostPerCpm(data, false);

                if (isNumberFormat) {
                    return this.numberFormat(deviation, 2, '.', ',');
                }

                return deviation;
            },
            totalLineEarnPerCpm(data, isNumberFormat = true) {
                let total = 0;
                data.map(a => {
                    a.map(b => {
                        b.map(c => {
                            total += parseFloat((c.out_d_p_prod_qty == null || isNaN(c.out_d_p_prod_qty) ? 0 : parseFloat(c.out_d_p_prod_qty)) * (c.cm == null || isNaN(c.cm) ? 0 : parseFloat(c.cm)));
                        });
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
                            total += isNaN(parseFloat(c.line_cost_as_per_cpm)) ? 0 : parseFloat(c.line_cost_as_per_cpm);
                        });
                    });
                });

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
            unitAvgEfficiency(data, isNumberFormat = true) {
                // console.log(data)
                // let totalAvgEfficiency = 0;

                // data.map(item => {
                //     // console.log(this.avgEfficiency(item, false));
                //     totalAvgEfficiency += parseFloat(this.avgEfficiency(item, false));
                // })
                // // console.log("total: %d, length: %d", totalAvgEfficiency, data.length)

                // let unitAvgEff = totalAvgEfficiency / data.length;
                // // let avg = this.totalDaySah(data, false) / this.totalManPower(data, false);

                // if (isNumberFormat) {
                //     return this.numberFormat(unitAvgEff, 2, '.', ',') + '%';
                // }

                // return unitAvgEff;
                return this.unitEfficiency(data, isNumberFormat)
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
            totalDaySah(data, isNumberFormat = true, forEfficiency = false) {
                let daySah = [];
                data.map(a => {
                    a.map(b => {
                        b.map(c => {
                            if (parseInt(c.hr_line_id) != 406) {

                                if (c.out_d_p_prod_qty != null && parseInt(c.out_d_p_prod_qty) > 0) {
                                    if (!forEfficiency) {
                                        daySah.push({
                                            'out_d_p_prod_qty': parseFloat(c.out_d_p_prod_qty),
                                            'stl_smv': parseFloat(c.production_smv),
                                            'sah': (parseFloat(c.out_d_p_prod_qty) * parseFloat(c.production_smv) || 0) / 60
                                        });
                                    } else {
                                        if (c.total_man_hrs > 0) {
                                            daySah.push({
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

                let total = daySah.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.sah); }, 0)

                if (isNumberFormat) {
                    return this.numberFormat(total, 2, '.', ',');
                }

                return total;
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
                console.log(count, res)

                let x = (res / count);
                // let y = String(x).split('.')
                // let z = parseInt(y[0]) + '.' + parseInt(Math.ceil((parseFloat(x) - parseInt(y[0])) * 60))
                // console.log(z)

                if (isNumberFormat) {
                    return this.numberFormat(x, 2, '.', ',')
                }

                return x;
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
            totalPlanTargetEfficiency(data, isNumberFormat = true) {
                let res = this.totalPlanSah(data, false) / this.totalPlanManHour(data, false) * 100;

                if (isNumberFormat) {
                    return this.numberFormat(res, 2, '.', ',') + '%';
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
            total_line_span_count(line_data) {
                let count = 0
                Object.values(line_data).forEach((val) => {
                    count += parseInt(Object.values(val).length);
                });
                return count;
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
            reportPreview() {
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );

                let self = this;
                self.fields.export = "";
                self.reportShow = true;
                self.loader = true;

                axios
                    .get("/ie/reports/builder-data", {
                        params: self.fields,
                    })
                    .then((response) => {
                        self.resultData = [];
                        $('.app-loader').addClass('d-none');
                        // console.log(response.data)
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                self.getData = response.data;

                                self.lineWiseUnit = response.data.lineWiseReportUnit;
                                self.lineWiseDesignation = response.data.lineWiseReportDesignation;
                                self.lineWiseOperation = response.data.lineWiseReportOperation;
                                self.resultData = response.data.data;
                                self.designationForReport = response.data.designationForReport;
                                self.filterEmployeeData = response.data.filterEmployeeData;
                                self.lineWiseAllData = response.data.lineWiseAllData;
                                self.designationWiseAllData = response.data.designationWiseAllData;
                                self.loader = false;

                                self.dataCount = self.dataLimit;
                                // if (self.fields.report_type == "day-efficiency") {
                                //     console.log(Object.keys(response.data.data));
                                //     this.returnedUnits = Object.keys(response.data.data);
                                // }
                                if (self.fields.report_type !== "line-wise-summary" && self.fields.report_type !== "day-efficiency") {
                                    self.availableColumnChagne();
                                }
                            }, 1000);
                        } else {
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            availableColumnChagne() {
                $(".app-loader").show();
                let self = this;
                var query = $.param(self.fields);
                self.urldata = "/ie/reports/builder-data?" + query + "&export=excel";
            },
            columnName(text) {
                return text.name.replace(/(?:_)/g, " ");
            },
            columnSumName(text) {
                return text.replace(/(?:_)/g, " ");
            },
            sortBy: function (field) {
                if (this.fields.report_type === "employee") {
                    $(".app-loader").show();
                    if (["designation", "unit", "salary", "service_length"].includes(field)) {
                        this.sort.format = "digit";
                    } else {
                        this.sort.format = "text";
                    }

                    if (field == this.sort.field) {
                        this.sort.desc = !this.sort.desc;
                    } else {
                        this.sort.field = field;
                        this.sort.desc = true;
                    }
                }
            },
            onScroll: function (event) {},

            infinityScroll() {
                let self = this;
                if (self.getData.data.length > self.dataCount) {
                    setTimeout(function () {
                        let start = self.dataCount;
                        let end = start + self.dataLimit;
                        let data = self.getData.data.slice(start, end);
                        self.resultData = self.resultData.concat(data);
                        self.dataCount = self.resultData.length;
                    }, 400);
                } else {
                    console.log("No data found!");
                }
            },

            printReport() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/machine/print.css"],
                });
                if (this.fields.report_type === "skill-matrix" || this.fields.report_type === "day-efficiency") {
                    print.render(document.getElementById("report-section"));
                } else {
                    print.render(document.getElementById("report-section-print"));
                }
            },
            emplyeeList(emplyeeInfo)
            {
            this.emplyee_information = emplyeeInfo;
            $("#emplyeeModal").modal('show');
                },
            emplyeefilterList(line,operation){
                console.log(line,operation,this.filterEmployeeData);

                this.emplyee_information = Object.values(this.filterEmployeeData).filter((item) =>
                    {
                    if( (item.operation_name == operation)&&(item.line_no == line))
                    {
                        return item;
                    }

                    });
              console.log(this.emplyee_information,);
                  $("#emplyeeModal").modal('show');
                },

        },

        mounted() {
            this.loader = true;
            this.reportPreview();
        },
    };
</script>
<style scoped>
    .skill-report-table th span, .skill-report-table td span, .skill-report-table a.text-black, .skill-report-table p {
        font-size: 10px;
    }
    .skill-report-table th.left-fixed:nth-child(1), .skill-report-table td.left-fixed:nth-child(1) {
        left: 0;
    }
    .skill-report-table th.left-fixed:nth-child(2), .skill-report-table td.left-fixed:nth-child(2) {
        left: 105.7px;
    }
    .skill-report-table th.left-fixed:nth-child(3), .skill-report-table td.left-fixed:nth-child(3) {
        left: 212px;
    }
    .skill-report-table th.left-fixed:nth-child(4), .skill-report-table td.left-fixed:nth-child(4) {
        left: 317.5px;
    }
    .skill-report-table th.left-fixed:nth-child(5), .skill-report-table td.left-fixed:nth-child(5) {
        left: 423px;
    }
    .skill-report-table th.left-fixed:nth-child(6), .skill-report-table td.left-fixed:nth-child(6) {
        left: 529px;
    }
    .skill-report-table th.left-fixed:nth-child(7), .skill-report-table td.left-fixed:nth-child(7) {
        left: 634.5px;
    }
    .skill-report-table th.left-fixed:nth-child(8), .skill-report-table td.left-fixed:nth-child(8) {
        left: 741px;
    }
    .skill-report-table th.left-fixed:nth-child(9), .skill-report-table td.left-fixed:nth-child(9) {
        left: 846px;
    }
    .skill-report-table th.left-fixed:nth-child(10), .skill-report-table td.left-fixed:nth-child(10) {
        left: 952px;
    }
    .skill-report-table th.left-fixed:nth-child(11), .skill-report-table td.left-fixed:nth-child(11) {
        left: 1058px;
    }
    .skill-report-table th.left-fixed:nth-child(12), .skill-report-table td.left-fixed:nth-child(12) {
        left: 1163px;
    }
    .skill-report-table th.left-fixed:nth-child(13), .skill-report-table td.left-fixed:nth-child(13) {
        left: 1269px;
    }
    .skill-report-table th.left-fixed:nth-child(14), .skill-report-table td.left-fixed:nth-child(14) {
        left: 1375px;
    }
    .skill-report-table th.left-fixed:nth-child(15), .skill-report-table td.left-fixed:nth-child(15) {
        left: 1480px;
    }
    .skill-report-table th.left-fixed:nth-child(16), .skill-report-table td.left-fixed:nth-child(16) {
        left: 1586px;
    }
    .skill-report-table, .day-efficiency-report-table {
      table-layout: auto;
    }
    td.left-fixed {
        background: white;
    }
    th.left-fixed-header {
        position: sticky;
        left: 0;
        z-index: 999 !important;
    }
    td.left-fixed, th.left-fixed {
        position: sticky;
    }
    .skill-report-table th.left-fixed, .day-efficiency-report-table th.left-fixed {
        z-index: 999 !important;
    }
    .custom-control-label {
        min-width: 45px;
    }

    .report-section-fixed {
        height: calc(100vh - 185px);
        padding-bottom: 10px;
        overflow: auto;
        top: 0;
    }

    #report-section table thead tr th {
        /* min-width: 105.7px; */
        text-align: center;
        text-wrap: nowrap;
        position: sticky;
        top: 0;
        border-bottom: 1px solid #ccc;
    }
    .custom-control {
        padding-top: 4px;
    }

    .table-warning {
        background-color: #fff271;
    }
    .table-danger {
        background-color: #ff7775;
    }
    .table-success {
        background-color: #4ac223;
    }
    @media print {
        .text-block {
            white-space: nowrap !important;
            width: 80px !important;
        }
    }
    .text-block {
        white-space: nowrap;
        width: 80px;
    }
    .text-block-extra {
        width: 200px;
    }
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
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:first-child {
    position: sticky;
    left: 0;
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(2) {
    position: sticky;
    left: 88px;
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(3) {
    position: sticky;
    left: 138px;
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(4) {
    position: sticky;
    left: 188px;
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(5) {
    position: sticky;
    left: 405px;
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(6) {
    position: sticky;
    left: 510px;
    z-index: 2;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(7) {
    position: sticky;
    left: 610px;
    z-index: 2;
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
    left: 88px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(3) {
    position: sticky;
    left: 138px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(4) {
    position: sticky;
    left: 188px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(5) {
    position: sticky;
    left: 405px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(6) {
    position: sticky;
    left: 510px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(7) {
    position: sticky;
    left: 610px;
    z-index: 0;
    background: white;
    color: black;
}

.day_efficiency_table tr:hover td:first-child,
.day_efficiency_table tr:hover td:nth-child(2),
.day_efficiency_table tr:hover td:nth-child(3),
.day_efficiency_table tr:hover td:nth-child(4),
.day_efficiency_table tr:hover td:nth-child(5),
.day_efficiency_table tr:hover td:nth-child(6),
.day_efficiency_table tr:hover td:nth-child(7) {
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
table.table-head th {
    z-index: 0;
}
</style>
