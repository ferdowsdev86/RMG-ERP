<template>
    <div class="table-responsive" style="height: calc(100vh - 250px) !important; overflow: auto" id="printArea">
        
        <table class="table table-hover table-bordered  table-head table-sm day_efficiency_table" border="1" style="margin-top: 10px; width: max-content; border-collapse: collapse;">
            <thead>
                <tr class="main_header_top" style="text-align: center;">
                    <th scope="col" class="t_head" colspan="6">Order Details</th>
                    <th scope="col" class="t_head" colspan="2">Order Details</th>
                    <th scope="col" class="t_head" colspan="3">SMV</th>
                    <th scope="col" class="t_head" colspan="7">Plan</th>
                    <th scope="col" class="t_head" colspan="6">Total Worker Present</th>
                    <th scope="col" class="t_head" colspan="10">Productivity & Efficiency</th>
                    <th scope="col" class="t_head" colspan="5">Budgeted Profit/ Loss</th>
                </tr>
                <tr class="sticky-top sub_header" style="text-align: center;">
                    <th scope="col" class="t_head" style="white-space: nowrap;">Unit</th>
                    <th scope="col" class="t_head" style="white-space: nowrap;">Production Date</th>
                    
                    <th scope="col" class="t_head" style="white-space: nowrap;">Floor</th>
                    <th scope="col" class="t_head" style="white-space: nowrap;">Line</th>
                    <th scope="col" class="t_head" style="white-space: nowrap;">Order No/Style</th>
                    <th scope="col" class="t_head" style="white-space: nowrap;">MBM Order No.</th>
                    <th scope="col" class="t_head" style="white-space: nowrap;">PO NO</th>
                    <th scope="col" class="t_head" style="white-space: nowrap;">Color</th>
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
                <tr v-if="data.length == 0">
                    <td colspan="36">No Data Found!</td>
                </tr>
                <template v-else>
                    <template v-for="(_data, _d) in data">
                        <tr v-for="(item, i) in _data.details" class="body_part" :class="item.type == 2 ? 'sticky-top sub_header' : ''" style="text-align: center; top: 32px;" :style="item.type == 2 ? 'background: cornsilk': ''" :key="`${_d}_${i}`">
                            <template v-if="item.type == 2">
                                <th class="text-left" style="background: cornsilk;" colspan="8">Total of {{ _data.report_date }}</th>

                                <th class="text-left" style="background: cornsilk;" colspan="3"></th>
                            </template>
                            <template v-if="item.type == 1">
                                <th scope="row" style="" class="t_body">
                                    {{ _data.unit }}
                                </th>
                                <th scope="row" style="" class="t_body">
                                    {{ _data.report_date }}
                                </th>
                                
                                <th scope="row" style="" class="t_body">
                                    {{ item.floor_name }}
                                </th>
                                <th style="" class="t_body">
                                    {{ item.line_name }}
                                </th>
                                <th style="" class="t_body" v-html="item.style_no"></th>
                                <th style="" class="t_body">{{ item.order_code }}</th>
                                <th style=" min-height: 32px;" class="t_body">{{ item.po_no }}</th>
                                <th style="" class="t_body">{{ item.color_name }}</th>
                                <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.product_category }}</td>
                                <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.fob }}</td>
                            </template>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.costing_smv) > 0 ? item.costing_smv : 'IE INCOMPLETE' }}</td>
                            <td style="color: rgb(13, 181, 200); cursor: pointer; font-weight: 700;" 
                                class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" 
                                data-name="Production SMV | Sewing SMV | Caculation">
                                {{ parseInt(item.sewing_smv) > 0 ? item.sewing_smv : 'IE INCOMPLETE' }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">{{ numberFormat(item.plan_manpower, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">{{ item.plan_working_hour }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible">
                                {{ item.plan_man_hour }}
                            </td>

                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                {{ item.plan_sah }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">
                                {{ item.plan_target_efficiency }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ item.precost_cm }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">{{ item.manpower }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">{{ item.helper }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">{{ item.iron_man }}</td>
                            <td class="t_body" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">
                                <b>
                                    {{ item.total_manpower }}
                                </b>
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                {{ item.plan_vs_present_manpower }}
                            </td>
                            <td class="t_body" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                <b>
                                    {{ floating2Point(parseFloat(item.day_working_hour)) }}
                                </b>
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.input_qty, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.output_qty ?? 0, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                {{ numberFormat(item.wip, 0, '.', ',') }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                            <td class="t_body"  v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_day_man_hrs }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_day_man_hrs }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                {{ item.day_sah }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                {{ item.line_efficiency }}%
                            </td>

                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                {{ item.efficiency }}%
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                {{ item.cpm }}
                            </td>
                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                class="t_body"
                                data-formula="day man hrs * cpm * 60">
                                
                                {{ item.line_cost_as_per_cm }}
                            </td>

                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                class="t_body"
                                data-formula="total production * plan cm">
                                
                                {{ item.line_earn_as_per_cm }}
                            </td>

                            <td class="t_body"
                                v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                :style="`background: ${item.profit_vs_loss < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                
                                {{ item.profit_vs_loss }}
                            </td>
                            <td class="t_body" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                item.remarks }}</td>
                        </tr>
                    </template>
                    
                    <!-- <template v-for="(_date, _d) in data">
                        <tr v-for="(item, d) in _data.details" class="body_part" style="text-align: center;" :style="item.type == 2 ? 'background: cornsilk': ''" :key="`${_d}_${d}`">
                            <template v-if="item.type == 2">
                                <th class="text-left" colspan="11">Total</th>
                            </template>
                            <template v-if="item.type == 1">
                                <th scope="row" style="" class="t_body">
                                    {{ _data.unit }}
                                </th>
                                <th scope="row" style="" class="t_body">
                                    {{ _data.report_date }}
                                </th>
                                
                                <th scope="row" style="" class="t_body">
                                    {{ item.floor_name }}
                                </th>
                                <th style="" class="t_body">
                                    {{ item.line_name }}
                                </th>
                                <th style="" class="t_body" v-html="item.style_no"></th>
                                <th style="" class="t_body">{{ item.order_code }}</th>
                                <th style=" min-height: 32px;" class="t_body">{{ item.po_no }}</th>
                                <th style="" class="t_body">{{ item.color_name }}</th>
                                <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Buyer')).isVisible">{{ item.buyer }}</td>
                                <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product Category')).isVisible">{{ item.product_category }}</td>
                                <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'FOB')).isVisible">{{ item.fob }}</td>
                            </template>
                            
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Costing SMV')).isVisible" data-name="Costing SMV | Style SMV">{{ parseInt(item.costing_smv) > 0 ? item.costing_smv : 'IE INCOMPLETE' }}</td>
                            <td style="color: rgb(13, 181, 200); cursor: pointer; font-weight: 700;" 
                                class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing SMV')).isVisible" 
                                data-name="Production SMV | Sewing SMV | Caculation">
                                {{ parseInt(item.sewing_smv) > 0 ? item.sewing_smv : 'IE INCOMPLETE' }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan MP')).isVisible">{{ numberFormat(item.plan_manpower, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target')).isVisible">{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan WH')).isVisible">{{ item.plan_working_hour }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Man Hour')).isVisible">
                                {{ item.plan_man_hour }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan SAH*')).isVisible">
                                {{ item.plan_sah }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Target Effi* %')).isVisible">
                                {{ item.plan_target_efficiency }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Product CM ($)')).isVisible">${{ item.precost_cm }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'MO')).isVisible">{{ item.manpower }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'HP')).isVisible">{{ item.helper }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'IM')).isVisible">{{ item.iron_man }}</td>
                            <td class="t_body" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Total Manpower')).isVisible">
                                <b>
                                    {{ item.total_manpower }}
                                </b>
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Plan Vs Present MP')).isVisible">
                                {{ item.plan_vs_present_manpower }}
                            </td>
                            <td class="t_body" style="color: #0db5c8; cursor: pointer;" v-if="(availableColumn.find(({ name }) => name === 'Day Working Hour')).isVisible">
                                <b>
                                    {{ floating2Point(parseFloat(item.day_working_hour)) }}
                                </b>
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Input Qty (Pcs)')).isVisible">{{ numberFormat(item.input_qty, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Total Output Qty (Pcs)')).isVisible">{{ numberFormat(item.output_qty ?? 0, 0, '.', ',') }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                {{ numberFormat(item.wip, 0, '.', ',') }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Sewing Start Date')).isVisible">{{ item.sewing_start_date }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Running Days')).isVisible">{{ item.running_days }}</td>
                            <td class="t_body"  v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_day_man_hrs }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day Man Hour')).isVisible">{{ item.total_day_man_hrs }}</td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Day SAH')).isVisible">
                                {{ item.day_sah }}
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Efficiency %')).isVisible">
                                {{ item.line_efficiency }}%
                            </td>

                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'Avg. Efficiency %')).isVisible">
                                {{ item.efficiency }}%
                            </td>
                            <td class="t_body" v-if="(availableColumn.find(({ name }) => name === 'CPM ($)')).isVisible">
                                {{ item.cpm }}
                            </td>
                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Cost as per CPM')).isVisible"
                                class="t_body"
                                data-formula="day man hrs * cpm * 60">
                                
                                {{ item.line_cost_as_per_cm }}
                            </td>

                            <td v-if="(availableColumn.find(({ name }) => name === 'Line Earn as per CM')).isVisible"
                                class="t_body"
                                data-formula="total production * plan cm">
                                
                                {{ item.line_earn_as_per_cm }}
                            </td>

                            <td class="t_body"
                                v-if="(availableColumn.find(({ name }) => name === 'Profit/Loss')).isVisible"
                                :style="`background: ${item.profit_vs_loss < 0 ? '#ef4f4f' : '#c9f0da'}`">
                                
                                {{ item.profit_vs_loss }}
                            </td>
                            <td class="t_body" @click="remarks_modal(item)" style="color: #0db5c8; cursor: pointer; background: #e2f4f8;" v-if="(availableColumn.find(({ name }) => name === 'Remarks')).isVisible">{{
                                item.remarks }}</td>
                        </tr>
                    </template> -->
                    
                </template>

            </tbody>
        </table>
                        
    </div>
</template>

<script>
export default {
    name:'SnapshotTable2',
    props:[ 'data' ],
    data() {
        return {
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
        }
    },
    methods: {
        resetColumnHide() {
            this.availableColumn.map(item => {
                return item.isVisible = true
            })
        },
    }
}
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
    left: 40px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(3) {
    position: sticky;
    left: 150px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.sub_header>th:nth-child(4) {
    position: sticky;
    left: 230px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(5) {
    position: sticky;
    left: 265px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(6) {
    position: sticky;
    left: 438px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(7) {
    position: sticky;
    left: 539px;
    z-index: 0;
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}
.sub_header>th:nth-child(8) {
    position: sticky;
    left: 626px;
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
    left: 40px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(3) {
    position: sticky;
    left: 150px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(4) {
    position: sticky;
    left: 230px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(5) {
    position: sticky;
    left: 265px;
    z-index: 0;
    background: white;
    color: black;
}
 .body_part>th:nth-child(6) {
    position: sticky;
    left: 438px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(7) {
    position: sticky;
    left: 539px;
    z-index: 0;
    background: white;
    color: black;
}

 .body_part>th:nth-child(8) {
    position: sticky;
    left: 626px;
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

</style>
