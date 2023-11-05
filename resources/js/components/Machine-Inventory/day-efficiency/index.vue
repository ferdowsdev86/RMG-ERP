<template>
    <div>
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
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="getListData()">
                                <i class="fa fa-cogs" aria-hidden="true"></i>
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-4"></div>
                    <div class="col-4">
                        <p style="text-align: center;">
                            <b>Unit : {{ input_field.unit_name }}</b>
                        </p>
                        <p style="text-align: center;">
                            <b>Date : {{ input_field.production_date }}</b>
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="d-flex flex-row-reverse bd-highlight w-100">
                            <div class="bd-highlight">
                                <a type="button" class="btn btn-success btn-sm"
                                    :href="'/ind_eng/day_efficiency_excel_data/' + fields.unit_id + '/' + fields.production_date"
                                    tabindex="0" style="color: white;" target="_blank" >
                                    <i class="fa fa-file-excel-o"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="height: calc(100vh - 250px) !important; ">
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head" colspan="8">Order Details</th>
                                <th scope="col" class="t_head" colspan="2">SMV</th>
                                <th scope="col" class="t_head" colspan="7">Plan</th>
                                <th scope="col" class="t_head" colspan="6">Total Worker Present</th>
                                <th scope="col" class="t_head" colspan="9">
                                    Productivity & Efficiency
                                </th>
                                <th scope="col" class="t_head" colspan="5">Profit Margin</th>
                            </tr>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head">Floor</th>
                                <th scope="col" class="t_head">Sewing Line No</th>
                                <th scope="col" class="t_head">Buyer</th>
                                <th scope="col" class="t_head">Order No/Style</th>
                                <th scope="col" class="t_head">Product Category</th>
                                <th scope="col" class="t_head">MBM Order No.</th>
                                <th scope="col" class="t_head">PO NO</th>
                                <th scope="col" class="t_head">Color</th>
                                <th scope="col" class="t_head">Sewing SMV</th>
                                <th scope="col" class="t_head">Costing SMV</th>
                                <th scope="col" class="t_head">Plan MP</th>
                                <th scope="col" class="t_head">Plan Target</th>
                                <th scope="col" class="t_head">Plan WH</th>
                                <th scope="col" class="t_head">Plan Man Hour</th>
                                <th scope="col" class="t_head">Plan SAH</th>
                                <th scope="col" class="t_head">Plan Target Effi %</th>
                                <th scope="col" class="t_head">Product CM ($)</th>
                                <th scope="col" class="t_head">MO</th>
                                <th scope="col" class="t_head">HP</th>
                                <th scope="col" class="t_head">IM</th>
                                <th scope="col" class="t_head">Total Manpower</th>
                                <th scope="col" class="t_head">Plan Vs Present MP</th>
                                <th scope="col" class="t_head">Day Working Hour</th>
                                <th scope="col" class="t_head">Input Qty (Pcs)</th>
                                <th scope="col" class="t_head">Total Output Qty (Pcs)</th>
                                <th scope="col" class="t_head">WIP</th>
                                <th scope="col" class="t_head">Sewing Start Date</th>
                                <th scope="col" class="t_head">Running Days</th>
                                <th scope="col" class="t_head">Day Man Hour</th>
                                <th scope="col" class="t_head">Day SAH</th>
                                <th scope="col" class="t_head">Efficiency %</th>
                                <th scope="col" class="t_head">Avg. Efficiency %</th>
                                <th scope="col" class="t_head">CPM ($)</th>
                                <th scope="col" class="t_head">Line Cost as per CPM</th>
                                <th scope="col" class="t_head">Line Earn as per CM</th>
                                <th scope="col" class="t_head">Profit/Loss</th>
                                <th scope="col" class="t_head">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="input_field.data.length == 0">
                                <td colspan="36">No Data Found!</td>
                            </tr>
                            <template v-for="(line_data, line_index) in input_field.data">
                                <template v-for="(order_data, order_index) in line_data">
                                    <template v-for="(item, po_index) in order_data">
                                        <tr v-if="order_index == 0 && po_index == 0">
                                            <th scope="row">
                                                {{ item.hr_floor_name }}
                                            </th>
                                            <th>
                                                {{ item.hr_line_name }}
                                            </th>
                                            <th>{{ item.buyer }}</th>
                                            <th>{{ item.stl_no }}</th>
                                            <th>{{ item.prd_type_name }}</th>
                                            <th>{{ item.order_code }}</th>
                                            <th>{{ item.po_no }}</th>
                                            <th>{{ item.color_name }}</th>
                                            <td>{{ item.stl_smv }}</td>
                                            <td>{{ item.production_smv }}</td>
                                            <td>{{ item.number_worker }}</td>
                                            <td>{{ item.plan_target }}</td>
                                            <td>{{ item.hour }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                        parseFloat(item.stl_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
                                            </td>
                                            <td>${{ item.cm }}</td>
                                            <td>{{ item.mo }}</td>
                                            <td>{{ item.helper }}</td>
                                            <td>{{ item.iron_man }}</td>
                                            <td :rowspan="total_line_span_count(line_data)" @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;">
                                                <b>
                                                    {{
                                                        (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                            parseFloat(item.total_man_power))

                                                    }}
                                                </b>
                                            </td>
                                            <td>
                                                {{
                                                    (item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) -
                                                    (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                        parseFloat(item.total_man_power))
                                                }}
                                            </td>
                                            <td @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;">
                                                <b>
                                                    {{ item.day_working_hour }}
                                                </b>
                                            </td>
                                            <td>{{ item.in_d_p_prod_qty }}</td>
                                            <td>{{ item.out_d_p_prod_qty }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.in_d_p_prod_qty == null || isNaN(item.in_d_p_prod_qty) ? 0
                                                        : parseFloat(item.in_d_p_prod_qty)) -
                                                        (item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ? 0 :
                                                            parseFloat(item.out_d_p_prod_qty))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.sewing_start_date }}</td>
                                            <td>{{ item.running_days }}</td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ?
                                                        0 : parseFloat(item.out_d_p_prod_qty)) *
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ calculateEfficiency(line_data,item) }}%</td>
                                            <!-- <td>{{ parseFloat(item.efficiency_percentage).toFixed(2) }}%</td> -->

                                            <td :rowspan="total_line_span_count(line_data)">
                                                {{ avgEffeciency(line_data) }}%
                                            </td>
                                            <td>
                                                {{ item.cpm }}
                                                <!-- {{
                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                            parseFloat(item.production_smv))).toFixed(2)
                                                }} -->
                                            </td>
                                            <td>{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                            <td>
                                                {{ parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)).toFixed(2)
                                                }}
                                            </td>
                                            <td @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;">{{
                                                item.remarks }}</td>
                                        </tr>
                                        <tr v-else>
                                            <th scope="row">
                                                {{ item.hr_floor_name }}
                                            </th>
                                            <th>
                                                {{ item.hr_line_name }}
                                            </th>
                                            <th>{{ item.buyer }}</th>
                                            <th>{{ item.stl_no }}</th>
                                            <th>{{ item.prd_type_name }}</th>
                                            <th>{{ item.order_code }}</th>
                                            <th>{{ item.po_no }}</th>
                                            <th>{{ item.color_name }}</th>
                                            <td>{{ item.stl_smv }}</td>
                                            <td>{{ item.production_smv }}</td>
                                            <td>{{ item.number_worker }}</td>
                                            <td>{{ item.plan_target }}</td>
                                            <td>{{ item.hour }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                        parseFloat(item.stl_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
                                            </td>
                                            <td>${{ item.cm }}</td>
                                            <td>{{ item.mo }}</td>
                                            <td>{{ item.helper }}</td>
                                            <td>{{ item.iron_man }}</td>

                                            <td>
                                                {{
                                                    (item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) -
                                                    (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                        parseFloat(item.total_man_power))
                                                }}
                                            </td>
                                            <td @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;">
                                                <b>
                                                    {{ item.day_working_hour }}
                                                </b>
                                            </td>
                                            <td>{{ item.in_d_p_prod_qty }}</td>
                                            <td>{{ item.out_d_p_prod_qty }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.in_d_p_prod_qty == null || isNaN(item.in_d_p_prod_qty) ? 0
                                                        : parseFloat(item.in_d_p_prod_qty)) -
                                                        (item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ? 0 :
                                                            parseFloat(item.out_d_p_prod_qty))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.sewing_start_date }}</td>
                                            <td>{{ item.running_days }}</td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ?
                                                        0 : parseFloat(item.out_d_p_prod_qty)) *
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ calculateEfficiency(line_data,item) }}%</td>
                                            <!-- <td :rowspan="total_line_span_count(line_data)">
                                                {{ avgEffeciency(line_data) }}%
                                            </td> -->
                                            <td>
                                                {{ item.cpm }}
                                                <!-- {{
                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                            parseFloat(item.production_smv))).toFixed(2)
                                                }} -->
                                            </td>
                                            <td>{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                            <td>
                                                {{ parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))).toFixed(2)
                                                }}
                                            </td>~
                                            <td>
                                                {{
                                                    parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)).toFixed(2)
                                                }}
                                            </td>
                                            <td @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;">{{
                                                item.remarks }}</td>
                                        </tr>
                                        <!-- <tr v-if="order_index == 0 && po_index == 0">
                                            <th scope="row" :rowspan="total_line_span_count(line_data)">
                                                {{ item.hr_floor_name }}
                                            </th>
                                            <td :rowspan="total_line_span_count(line_data)">
                                                {{ item.hr_line_name }}
                                            </td>
                                            <td :rowspan="order_data.length">{{ item.buyer }}</td>
                                            <td :rowspan="order_data.length">{{ item.stl_no }}</td>
                                            <td :rowspan="order_data.length">{{ item.prd_type_name }}</td>
                                            <td :rowspan="order_data.length">{{ item.order_code }}</td>
                                            <td>{{ item.po_no }}</td>
                                            <td>{{ item.color_name }}</td>
                                            <td :rowspan="order_data.length">{{ item.stl_smv }}</td>
                                            <td :rowspan="order_data.length">{{ item.production_smv }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">{{ item.number_worker }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">{{ item.plan_target }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">{{ item.hour }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">
                                                {{
                                                    parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td :rowspan="order_data.length">
                                                {{
                                                    parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                        parseFloat(item.stl_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td :rowspan="order_data.length">
                                                {{ parseFloat(((((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                    parseFloat(item.stl_smv)) *
                                                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                        parseFloat(item.plan_target))) / 60) /
                                                    ((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour)))) * 100).toFixed(2)
                                                }}%
                                            </td>
                                            <td :rowspan="order_data.length">${{ item.cm }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">{{ item.mo }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">{{ item.helper }}</td>
                                            <td :rowspan="total_line_span_count(line_data)">{{ item.iron_man }}</td>
                                            <td :rowspan="total_line_span_count(line_data)"
                                                @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;">
                                                <b>
                                                    {{
                                                        (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                            parseFloat(item.total_man_power))

                                                    }}
                                                </b>
                                            </td>
                                            <td :rowspan="total_line_span_count(line_data)">
                                                {{
                                                    (item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) -
                                                    (item.total_man_power == null || isNaN(item.total_man_power) ? 0 :
                                                        parseFloat(item.total_man_power))
                                                }}
                                            </td>
                                            <td :rowspan="total_line_span_count(line_data)"
                                                @click="worker_calculation(item)" style="color: #0db5c8; cursor: pointer;">
                                                <b>
                                                    {{ item.day_working_hour }}
                                                </b>
                                            </td>
                                            <td>{{ item.in_d_p_prod_qty }}</td>
                                            <td>{{ item.out_d_p_prod_qty }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.in_d_p_prod_qty == null || isNaN(item.in_d_p_prod_qty) ? 0
                                                        : parseFloat(item.in_d_p_prod_qty)) -
                                                        (item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ? 0 :
                                                            parseFloat(item.out_d_p_prod_qty))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.sewing_start_date }}</td>
                                            <td></td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ?
                                                        0 : parseFloat(item.out_d_p_prod_qty)) *
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ parseFloat(item.efficiency_percentage).toFixed(2) }}%</td>
                                            <td>
                                                {{
                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                            <td>
                                                {{ parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)).toFixed(2)
                                                }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr v-else-if="po_index == 0">
                                            <td :rowspan="order_data.length">{{ item.buyer }}</td>
                                            <td :rowspan="order_data.length">{{ item.stl_no }}</td>
                                            <td :rowspan="order_data.length">{{ item.prd_type_name }}</td>
                                            <td :rowspan="order_data.length">{{ item.order_code }}</td>
                                            <td>{{ item.po_no }}</td>
                                            <td>{{ item.color_name }}</td>
                                            <td :rowspan="order_data.length">{{ item.stl_smv }}</td>
                                            <td :rowspan="order_data.length">{{ item.production_smv }}</td>
                                            <td :rowspan="order_data.length">
                                                {{
                                                    parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                        parseFloat(item.stl_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td :rowspan="order_data.length">
                                                {{ parseFloat(((((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                    parseFloat(item.stl_smv)) *
                                                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                        parseFloat(item.plan_target))) / 60) /
                                                    ((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour)))) * 100).toFixed(2)
                                                }}%
                                            </td>
                                            <td :rowspan="order_data.length">${{ item.cm }}</td>
                                            <td>{{ item.in_d_p_prod_qty }}</td>
                                            <td>{{ item.out_d_p_prod_qty }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.in_d_p_prod_qty == null || isNaN(item.in_d_p_prod_qty) ? 0
                                                        : parseFloat(item.in_d_p_prod_qty)) -
                                                        (item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ? 0 :
                                                            parseFloat(item.out_d_p_prod_qty))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.sewing_start_date }}</td>
                                            <td></td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ?
                                                        0 : parseFloat(item.out_d_p_prod_qty)) *
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ parseFloat(item.efficiency_percentage).toFixed(2) }}%</td>
                                            <td>
                                                {{
                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                            <td>
                                                {{ parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)).toFixed(2)
                                                }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr v-else>
                                            <td>{{ item.po_no }}</td>
                                            <td>{{ item.color_name }}</td>
                                            <td>{{ item.in_d_p_prod_qty }}</td>
                                            <td>{{ item.out_d_p_prod_qty }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.in_d_p_prod_qty == null || isNaN(item.in_d_p_prod_qty) ? 0
                                                        : parseFloat(item.in_d_p_prod_qty)) -
                                                        (item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ? 0 :
                                                            parseFloat(item.out_d_p_prod_qty))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.sewing_start_date }}</td>
                                            <td></td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ?
                                                        0 : parseFloat(item.out_d_p_prod_qty)) *
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ parseFloat(item.efficiency_percentage).toFixed(2) }}%</td>
                                            <td>
                                                {{
                                                    parseFloat((item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm)) /
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ parseFloat(item.line_cost_as_per_cpm).toFixed(2) }}</td>
                                            <td>
                                                {{ parseFloat((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty)
                                                    ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                    * (item.cm == null || isNaN(item.cm) ? 0 : parseFloat(item.cm))).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(parseFloat((item.out_d_p_prod_qty == null ||
                                                        isNaN(item.out_d_p_prod_qty) ? 0 : parseFloat(item.out_d_p_prod_qty))
                                                        * (item.cm == null || isNaN(item.cm) ? 0 :
                                                            parseFloat(item.cm))) - parseFloat(item.line_cost_as_per_cpm)).toFixed(2)
                                                }}
                                            </td>
                                            <td></td>
                                        </tr> -->
                                    </template>
                                </template>
                            </template>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <v-app>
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
    </div>
</template>

<script>


export default {
    name: "IE_Day_Efficiency_List",

    data() {
        return {
            btn_loader: false,
            remarks_btn_loader: false,
            yesterday: null,
            fields: {
                unit_id: null,
                production_date: null,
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
        };
    },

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
        async getListData() {
            let self = this;
            this.input_field.unit_name = null;
            this.input_field.production_date = null;
            this.input_field.data = [];
            if (this.fields.unit_id && this.fields.production_date) {
                await axios
                    .get(`/ind_eng/day_efficiency/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.production_date = response.data.production_date;
                        self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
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
            axios
                .get("/ind_eng/day_efficiency_sewing_daily_line_targets/" + item.id)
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
            axios
                .put("/ind_eng/day_efficiency/" + this.worker_input_field.id, this.worker_input_field)
                .then((res) => {
                    if (res.data.type === 'success') {
                        this.btn_loader = false;
                        this.worker_calculation_dialog = false;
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
        calculateEfficiency(line_data,item)
        {
            let sah = parseFloat(((item.out_d_p_prod_qty == null || isNaN(item.out_d_p_prod_qty) ?
                                                        0 : parseFloat(item.out_d_p_prod_qty)) *
                                                        (item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                                                            parseFloat(item.stl_smv))) / 60).toFixed(2);
            // sah = sah > 0 ? this.roundUpToTwoDecimalPlaces(sah) : 0;
            // console.log(sah);
            let total_qty = line_data.flat(1).reduce((total, item) => parseInt(total) + parseInt(item['out_d_p_prod_qty'] || 0), 0);
            let avg_hour_per_pc = parseInt(total_qty) > 0 ? parseFloat(item.total_man_hrs) / parseInt(total_qty) : 0;
            let each_item_total_hours = parseFloat(avg_hour_per_pc) * parseInt(item['out_d_p_prod_qty'] || 0);
            let efficiency_percentage = each_item_total_hours > 0 ? parseFloat((sah / each_item_total_hours) * 100) : 0;

            item.efficiency_percentage = efficiency_percentage.toFixed(2);
            // console.log(`SAH: ${sah}\nman_hr: ${item.total_man_hrs}\nqty: ${item['out_d_p_prod_qty']}\ntotal_qty: ${total_qty}\navg_hour_per_pc: ${avg_hour_per_pc}\neach_item_total_hours: ${each_item_total_hours}\nperc: ${item.efficiency_percentage}\n\n`);
            return item.efficiency_percentage;
        },
        avgEffeciency(line_data)
        {
            let total_effeciency = line_data.flat(1).reduce((total, item) => parseFloat(total) + parseFloat(item['efficiency_percentage'] || 0), 0);
            // console.log(total_effeciency,line_data.flat(1).length);
            return line_data.flat(1).length > 0 ? (parseFloat(total_effeciency) / line_data.flat(1).length).toFixed(2) : 0;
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
.t_head {
    background: rgb(8, 155, 171);
}
.table-responsive {
    height: calc(100vh - 375px);
    text-align: center;
    white-space: nowrap;
}
.table-bordered th, .table-bordered td {
    border: 0px solid #dee2e6;
}
thead th {
    border: 1px solid #ccc !important;
}
.sticky-top {
    z-index: 0 !important;
}
.table-bordered thead th, .table-bordered thead td {
    border-bottom-width: 0px;
}

tbody th {
    background: #eee;
}

th.t_head {
    min-width: 96px;
}

th.t_head:nth-child(8), tbody th:nth-child(8) {
    position: sticky;
    left: 782px;
}
th.t_head:nth-child(7), tbody th:nth-child(7) {
    position: sticky;
    left: 686px;
}
th.t_head:nth-child(6), tbody th:nth-child(6) {
    position: sticky;
    left: 585px;
}
th.t_head:nth-child(5), tbody th:nth-child(5) {
    position: sticky;
    left: 465px;
}
th.t_head:nth-child(4), tbody th:nth-child(4) {
    min-width: 171px;
    position: sticky;
    left: 294px;
}
th.t_head:nth-child(3), tbody th:nth-child(3) {
    position: sticky;
    left: 198px;
}
th.t_head:nth-child(2), tbody th:nth-child(2) {
    width: 101.85px;
    position: sticky;
    left: 96px;
}
th.t_head:nth-child(1), tbody th:nth-child(1) {
    width: 96px;
    position: sticky;
    left: 0px;
    z-index: 9999;
}
</style>
