<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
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
        <div v-else>
            <div class="panel">
                <div class="panel-body">

                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                        @add-new="addNew"
                    >
                    <template #header_btn="{ emitAddNew }"> <!-- Access slot prop -->
                        <button class="btn btn-primary btn-sm" @click="emitAddNew"> <!-- Use emitAddNew -->
                            <i class="las la-plus-circle"></i> Add New
                        </button>
                    </template>
                </DataTable>
                </div>
            </div>

        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-7 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="dialog=false;" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }} </h5>
                            </div>
                            <div class="col-md-5 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog=false;"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    :disabled="btnDisable" @click="save()"><i v-if="btnLoader"
                                        class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                    {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">

                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group has-float-label has-required">
                                                <label for="month_year" class="control-label">Month Year</label>
                                                <input type="month" v-model="fields.month_year" :disabled="fields.id ? true  :false" class="form-control" id="month_year" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-float-label select-search-group has-required">
                                                <label for="unit"> Unit </label>
                                                <div class="custom-input-div">
                                                    <template v-for="(unit,i) in unitList">
                                                        <input type="radio" :id="`unit_${i}`" :disabled="fields.id ? true  :false" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                            v-model="fields.unit_id" :value="unit.hr_unit_id"  :key="`unit_${i}`">
                                                        {{ unit.hr_unit_short_name }}
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-if="loading" class="animationLoading row">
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
                                    <div class="row" v-else>
                                        <div class="col-md-12">
                                            <div class="report-section-fixed pb-0 pl-40">
                                                <table v-if="Object.keys(fields.ledger_data).length" class="table table-bordered table-sm custom-table" border="1"
                                                    style="width:100%;">
                                                    <thead>
                                                        <tr class="sticky-head">
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;"
                                                                colspan="2">Account Description</th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Carry Forward Amount (BDT)
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Exc. / Inc.
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Ledger Amount (BDT)
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Custom Amount (BDT)
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Remaining Amount (BDT)
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Final Report Amount (BDT)
                                                            </th>
                                                        </tr>

                                                    </thead>
                                                    <tbody>
                                                        <template v-for="(ledger,i) in Object.values(fields.ledger_data.shipment_ledger_data.ledgers)">
                                                            <tr :key="i+'_r'" v-if="parseFloat(ledger.total_amount) > 0">
                                                                <td>{{ ledger.code }}</td>
                                                                <td>{{ ledger.name }}</td>
                                                                <td style="text-align: right;">
                                                                    {{ numberFormat(ledger.previous_amount) }}
                                                                </td>
                                                                <td class="text-center">
                                                                        <label class="switch">
                                                                            <input type="checkbox" :id="`shipment_ledger_prev_amount_toggle_${i}`" @click="toggleCheckbox(ledger)"
                                                                                :checked="parseInt(ledger.calculation) === 2 ? true : false">
                                                                            <div class="slider round"></div>
                                                                        </label>
                                                                    </td>
                                                                <td style="text-align: right;">
                                                                    {{ numberFormat(ledger.total_amount) }}
                                                                </td>
                                                                <td>
                                                                    <input type="text" placeholder="0" @input="shipmentLedgerRowCalculation(ledger)" v-model="ledger.adjust_amount" :id="`shipment_ledger_adjusted_amount_${i}`" class="form-control text-right">
                                                                </td>
                                                                <td style="text-align: right;">{{ numberFormat(ledger.remaining_amount) }}</td>
                                                                <td style="text-align: right;">{{ numberFormat(ledger.final_amount) }}</td>
                                                            </tr>
                                                        </template>
                                                        <tr>
                                                            <td colspan="2"><b>Total Revenue</b></td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(Object.values(fields.ledger_data.shipment_ledger_data.ledgers).reduce((total,{previous_amount}) => parseFloat(total)+parseFloat(previous_amount||0),0)) }}
                                                            </td>
                                                            <td></td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(fields.ledger_data.shipment_ledger_data.total_amount) }}</td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(fields.ledger_data.shipment_ledger_data.adjust_amount) }}</td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(fields.ledger_data.shipment_ledger_data.remaining_amount) }}
                                                            </td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(Object.values(fields.ledger_data.shipment_ledger_data.ledgers).reduce((total,{final_amount}) => parseFloat(total)+parseFloat(final_amount||0),0)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="8"
                                                                style="height: 10px;">
                                                            </td>
                                                        </tr>
                                                        <tr v-if="fields?.ledger_data?.hasOwnProperty('discount_ledger_data')
">
                                                            <td>{{ fields.ledger_data.discount_ledger_data.code }}</td>
                                                            <td>{{ fields.ledger_data.discount_ledger_data.name }}</td>
                                                            <td style="text-align: right;">
                                                                {{ numberFormat(fields.ledger_data.discount_ledger_data.previous_amount) }}
                                                            </td>
                                                            <td class="text-center">
                                                                    <label class="switch">
                                                                        <input type="checkbox" :id="`shipment_ledger_prev_amount_toggle_${i}`" @click="toggleCheckbox(fields.ledger_data.discount_ledger_data)"
                                                                            :checked="parseInt(fields.ledger_data.discount_ledger_data.calculation) === 2 ? true : false">
                                                                        <div class="slider round"></div>
                                                                    </label>
                                                                </td>
                                                            <td style="text-align: right;">
                                                                {{ numberFormat(fields.ledger_data.discount_ledger_data.total_amount) }}
                                                            </td>
                                                            <td>
                                                                <input type="text" placeholder="0" @input="shipmentLedgerRowCalculation(fields.ledger_data.discount_ledger_data)" v-model="fields.ledger_data.discount_ledger_data.adjust_amount" :id="`shipment_ledger_adjusted_amount_${i}`" class="form-control text-right">
                                                            </td>
                                                            <td style="text-align: right;">{{ numberFormat(fields.ledger_data.discount_ledger_data.remaining_amount) }}</td>
                                                            <td style="text-align: right;">{{ numberFormat(fields.ledger_data.discount_ledger_data.final_amount) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="8"
                                                                style="height: 10px;">
                                                            </td>
                                                        </tr>

                                                        <template v-for="(ledger,i) in Object.values(fields.ledger_data.cost_ledger_data.ledgers)">
                                                            <tr :key="i+'_r'" v-if="parseFloat(ledger.total_amount) > 0">
                                                                <td>{{ ledger.code }}</td>
                                                                <td>{{ ledger.name }}</td>
                                                                <td style="text-align: right;">
                                                                    {{ numberFormat(ledger.previous_amount) }}
                                                                </td>
                                                                <td class="text-center">
                                                                        <label class="switch">
                                                                            <input type="checkbox" :id="`cost_sales_ledger_prev_amount_toggle_${i}`" @click="toggleCheckbox(ledger)"
                                                                                :checked="parseInt(ledger.calculation) === 2 ? true : false">
                                                                            <div class="slider round"></div>
                                                                        </label>
                                                                    </td>
                                                                <td style="text-align: right;">
                                                                    {{ numberFormat(ledger.total_amount) }}
                                                                </td>
                                                                <td>
                                                                    <input type="text" placeholder="0" @input="costLedgerRowCalculation(ledger)" v-model="ledger.adjust_amount" :id="`cost_sales_ledger_adjusted_amount_${i}`" class="form-control text-right">
                                                                </td>
                                                                <td style="text-align: right;">{{ numberFormat(ledger.remaining_amount) }}</td>
                                                                <td style="text-align: right;">{{ numberFormat(ledger.final_amount) }}</td>
                                                            </tr>
                                                        </template>
                                                        <tr>
                                                            <td colspan="2"><b>Cost Of Sales</b></td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(Object.values(fields.ledger_data.cost_ledger_data.ledgers).reduce((total,{previous_amount}) => parseFloat(total)+parseFloat(previous_amount||0),0)) }}
                                                            </td>
                                                            <td></td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(fields.ledger_data.cost_ledger_data.total_amount) }}</td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(fields.ledger_data.cost_ledger_data.adjust_amount) }}</td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(fields.ledger_data.cost_ledger_data.remaining_amount) }}</td>
                                                            <td  style="text-align: right;font-weight:bold;">
                                                                {{ numberFormat(Object.values(fields.ledger_data.cost_ledger_data.ledgers).reduce((total,{final_amount}) => parseFloat(total)+parseFloat(final_amount||0),0)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="8"
                                                                style="height: 10px;">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="8"
                                                                style="font-size:16px;background: #ffe2c2;">
                                                                <b style="text-transform: capitalize;position: relative;font-size:16px;">
                                                                            <i class="fa hidden-print cursor-pointer fs-18"
                                                                            :class="expand_all ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                            @click="expandAllGroup()"></i> Head Wise Expense
                                                                        </b>
                                                                </td>
                                                        </tr>
                                                        <template v-for="(group,i) in fields.ledger_data.expense_ledger_data">
                                                                <tr v-for="(ledger,k) in group.ledgers" :key="i+'_1_'+k" v-if="group.expand">
                                                                    <td :class="ledger.account_group_id ? 'text-primary ledger-text' : ''">{{ ledger.code }}</td>
                                                                    <td :class="ledger.account_group_id ? 'text-primary ledger-text' : ''">{{ ledger.name }}</td>
                                                                    <td style="text-align: right;">
                                                                        {{ numberFormat(ledger.previous_amount) }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <label class="switch">
                                                                            <input type="checkbox"  :id="`expense_ledger_prev_amount_toggle_${i}_${k}`" @click="toggleCheckbox(ledger)"
                                                                                :checked="parseInt(ledger.calculation) === 2 ? true : false">
                                                                            <div class="slider round"></div>
                                                                        </label>
                                                                    </td>
                                                                    <td style="text-align: right;white-space: nowrap;">
                                                                        {{ numberFormat(ledger.total_expense) }}</td>
                                                                    <td style="text-align: right;white-space: nowrap;">
                                                                        <!-- <template v-if="(['501010201','501010301','5020101','5020201']).includes(ledger.code)">
                                                                            {{ ledger.adjust_amount }}
                                                                        </template>
                                                                        <template v-else> -->
                                                                            <template v-if="ledger.code === '501010377'">
                                                                                <input type="text" placeholder="0" @input="electricMeterLedgerRowCalculation(ledger,group)" v-model="ledger.adjust_amount" :id="`expense_ledger_adjusted_amount_${i}_${k}`" class="form-control text-right">
                                                                            </template>
                                                                            <template v-else>
                                                                                <input type="text" placeholder="0" @input="expenseLedgerRowCalculation(ledger,group)" v-model="ledger.adjust_amount" :id="`expense_ledger_adjusted_amount_${i}_${k}`" class="form-control text-right">
                                                                            </template>

                                                                        <!-- </template> -->
                                                                    </td>
                                                                    <td style="text-align: right;white-space: nowrap;">{{ numberFormat(ledger.remaining_amount) }}</td>
                                                                    <td style="text-align: right;">{{ numberFormat(ledger.final_amount) }}</td>
                                                                </tr>
                                                                <tr :key="i+'_2'">
                                                                    <td colspan="2" style="text-transform: capitalize;">
                                                                        <b style="text-transform: capitalize;position: relative;">
                                                                            <i class="fa hidden-print cursor-pointer fs-18"
                                                                            :class="group.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                            @click="group.expand = !group.expand"></i> {{ group.name }} <span v-if="parseInt(group.id) === 29" class="text-danger">(Not Include In Total Expense)</span>
                                                                        </b>
                                                                    </td>
                                                                    <td  style="text-align: right;font-weight:bold;">
                                                                        {{ numberFormat(Object.values(group.ledgers).reduce((total,{previous_amount}) => parseFloat(total)+parseFloat(previous_amount||0),0)) }}
                                                                    </td>
                                                                    <td></td>
                                                                    <td style="text-align: right;white-space: nowrap;">
                                                                        <b>{{ numberFormat(group.total_expense) }}</b></td>
                                                                    <td style="text-align: right;white-space: nowrap;">
                                                                        <b>{{ numberFormat(group.adjust_amount) }}</b></td>
                                                                    <td style="text-align: right;white-space: nowrap;">
                                                                        <b>{{ numberFormat(group.remaining_amount) }}</b></td>

                                                                    <td  style="text-align: right;font-weight:bold;">
                                                                        {{ numberFormat(Object.values(group.ledgers).reduce((total,{final_amount}) => parseFloat(total)+parseFloat(final_amount||0),0)) }}
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
import moment from 'moment-timezone';
export default {
    name: "ProfitLossLedgerUpdate",
    components: {
        DataTable
    },
    data() {
        return {
            attributes:[],
            pageLoader: false,
            dialog: false,
            btnLoader:false,
            btnDisable:false,
            loading: false,
            modalType:'Add',
            modalTitle:'',
            fields: {},
            dataUrl: "/accounting/monthly-update-profit-loss-report-datatable",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "Month",
                    type: "text",
                    key: "month",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Year",
                    type: "text",
                    key: "year",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Unit",
                    type: "text",
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.units.find(u => parseInt(u.hr_unit_id) === parseInt(row.unit_id))?.hr_unit_name
                },


                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '42px',
                    actions: [
                        {
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.editItem,
                            disabled: row => false
                        },
                        // {
                        //     label: "View",
                        //     icon: "fa-eye",
                        //     action: this.viewItem,
                        //     disabled: row => false
                        // },

                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },

            top: '0px',
            left: '0px',
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>',
            search_params: {
                unit: null,
                associate_id: null,
                name: null,
                department:null,
                designation:null,
            },
            unitList:[],
            expand_all:false
        };
    },
    props:['units'],
    created() {
        this.unitList = this.units;
    },
    watch:{
        'fields.month_year': function (val) {
            if(!this.fields.id)
            {
                this.ledger_list();
            }

        },
        'fields.unit_id': function (val) {
            if(!this.fields.id)
            {
                this.ledger_list();
            }
        }
    },
    computed: {
        mkt_emplyoee()
        {
            if (this.marketing_employees.length > 0) {
                const employeeData = Array.from(this.marketing_employees).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return employeeData;
            }
            return [];
        }
    },
    methods: {
        toggleCheckbox(ledger) {
            ledger.calculation = ledger.calculation === '1' ? '2' : '1';
            const final_amount = parseFloat(ledger.adjust_amount||0) + (parseInt(ledger.calculation) === 2 ? parseFloat(ledger.previous_amount||0) : 0);
            ledger.final_amount = final_amount.toFixed(2);
        },

        expandAllGroup()
        {
            this.expand_all = !this.expand_all;
            this.fields.ledger_data.expense_ledger_data.forEach(item => {
                item.expand = this.expand_all;
            });
        },
        shipmentLedgerRowCalculation(ledger)
        {
            ledger.adjust_amount = ledger.adjust_amount > 0 ?  parseFloat(ledger.adjust_amount.toString().replace(/,/g, "")) : ledger.adjust_amount;
            if(parseFloat(ledger.adjust_amount) === -1)
            {
                ledger.remaining_amount = null;
                ledger.final_amount = -1;
            }else{
                 ledger.remaining_amount = parseFloat(ledger.total_amount - ledger.adjust_amount).toFixed(2);

                const final_amount = parseFloat(ledger.adjust_amount) + (parseInt(ledger.calculation) === 2 ? parseFloat(ledger.previous_amount||0) : 0);
                ledger.final_amount = final_amount.toFixed(2);
                
                this.fields.ledger_data.shipment_ledger_data.adjust_amount = (Object.values(this.fields.ledger_data.shipment_ledger_data.ledgers).reduce((total,{adjust_amount}) => parseFloat(total)+parseFloat(adjust_amount||0),0)).toFixed(2);
                this.fields.ledger_data.shipment_ledger_data.remaining_amount = (Object.values(this.fields.ledger_data.shipment_ledger_data.ledgers).reduce((total,{remaining_amount}) => parseFloat(total)+parseFloat(remaining_amount||0),0)).toFixed(2);
            }
           
        },
        costLedgerRowCalculation(ledger)
        {
            ledger.adjust_amount = ledger.adjust_amount > 0 ? parseFloat(ledger.adjust_amount.toString().replace(/,/g, "")) : ledger.adjust_amount;
            if(parseFloat(ledger.adjust_amount) === -1)
            {
                ledger.remaining_amount = null;
                ledger.final_amount = -1;
            }else{
                ledger.remaining_amount = parseFloat(ledger.total_amount-ledger.adjust_amount).toFixed(2);

                const final_amount = parseFloat(ledger.adjust_amount) + (parseInt(ledger.calculation) === 2 ? parseFloat(ledger.previous_amount||0) : 0);
                ledger.final_amount = final_amount.toFixed(2);
                this.fields.ledger_data.cost_ledger_data.adjust_amount = (Object.values(this.fields.ledger_data.cost_ledger_data.ledgers).reduce((total,{adjust_amount}) => parseFloat(total)+parseFloat(adjust_amount||0),0)).toFixed(2);
                this.fields.ledger_data.cost_ledger_data.remaining_amount = (Object.values(this.fields.ledger_data.cost_ledger_data.ledgers).reduce((total,{remaining_amount}) => parseFloat(total)+parseFloat(remaining_amount||0),0)).toFixed(2);
            }
        },
        expenseLedgerRowCalculation(ledger,group)
        {
            ledger.adjust_amount = ledger.adjust_amount > 0 ? parseFloat(ledger.adjust_amount.toString().replace(/,/g, "")) : ledger.adjust_amount;
            if(parseFloat(ledger.adjust_amount) === -1)
            {
                ledger.remaining_amount = null;
                ledger.final_amount = -1;
            }else{
                ledger.remaining_amount = parseFloat(ledger.total_expense - ledger.adjust_amount).toFixed(2);
                const final_amount = parseFloat(ledger.adjust_amount) + (parseInt(ledger.calculation) === 2 ? parseFloat(ledger.previous_amount||0) : 0);
                ledger.final_amount = final_amount.toFixed(2);
                group.adjust_amount = (Object.values(group.ledgers).reduce((total,{adjust_amount}) => parseFloat(total)+parseFloat(adjust_amount||0),0)).toFixed(2);
                group.remaining_amount = (Object.values(group.ledgers).reduce((total,{remaining_amount}) => parseFloat(total)+parseFloat(remaining_amount||0),0)).toFixed(2);
            }
        },
        electricMeterLedgerRowCalculation(ledger,group)
        {
            ledger.adjust_amount = parseFloat(ledger.adjust_amount.toString().replace(/,/g, ""));
            ledger.final_amount = ledger.adjust_amount;
            // if(parseFloat(ledger.adjust_amount) > parseFloat(ledger.total_expense))
            // {
            //     ledger.adjust_amount = ledger.remaining_amount = ledger.final_amount = null;
            //     $.notify("custom amount must be less than or equal ledger amount","error");
            // }else{
            //     ledger.remaining_amount = parseFloat(ledger.total_expense - ledger.adjust_amount).toFixed(2);
            //     const final_amount = parseFloat(ledger.adjust_amount) + (parseInt(ledger.calculation) === 2 ? parseFloat(ledger.previous_amount||0) : 0);
            //     ledger.final_amount = final_amount.toFixed(2);
            // }
            group.adjust_amount = (Object.values(group.ledgers).reduce((total,{adjust_amount}) => parseFloat(total)+parseFloat(adjust_amount||0),0)).toFixed(2);
            group.remaining_amount = (Object.values(group.ledgers).reduce((total,{remaining_amount}) => parseFloat(total)+parseFloat(remaining_amount||0),0)).toFixed(2);
        },
        async ledger_list()
        {
            if(this.fields.month_year && this.fields.unit_id)
            {
                this.loading = true;
                this.fields.ledger_data={ };
                await axios
                    .get('/accounting/ledger-data-monthly-update-profit-loss?month_year='+this.fields.month_year+'&unit_id='+this.fields.unit_id)
                    .then((res) => {
                        this.loading = false;
                        this.fields.ledger_data = {
                            shipment_ledger_data: res.data.shipment_ledger_data || [],
                            discount_ledger_data: res.data.discount_transaction || null,
                            cost_ledger_data: res.data.cost_ledger_data || [],
                            expense_ledger_data: res.data.expense_ledger_data || [],
                        };
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        resetSearch()
        {
            this.search_params = {
                unit: null,
                associate_id: null,
                name: null,
                department:null,
                designation:null,
            };
        },
        stringUnderscoreReplace(value)
        {
            return value.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());
        },

        addNew()
        {
            this.fields = {
                id:"",
                month_year:moment().subtract(1, 'months').format('YYYY-MM'),
                unit_id:null,
                ledger_data:{}
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Monthly Profit & Loss Report Ledger Amount Update';
        },
        async save()
        {
            if(this.btnDisable) return;
            this.fields.ledger_data.expense_ledger_data.forEach(item => {
                item.expand = false;
            });
            this.btnLoader = this.btnDisable = true;

            await axios
                .post('/accounting/monthly-update-profit-loss-store',this.fields)
                .then((res) => {
                    this.btnLoader = this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.dialog = false;
                        this.$refs.inside.getListData();
                    }
                })
                .catch((err) => {
                    this.btnLoader = this.btnDisable = false;
                    console.log(err);
                });
        },
        async editItem(row)
        {
            this.loading = true;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Monthly Profit & Loss Report Ledger Amount Update';
            this.fields = {
                id:row.id,
                month_year:row.month_year,
                unit_id:row.unit_id,
                ledger_data:{}
            };
            await axios
                    .get('/accounting/monthly-update-profit-loss-report/edit/'+row.id)
                    .then((res) => {
                        this.loading = false;
                        this.fields.ledger_data = res.data.ledger_data;
                    })
                    .catch((err) => {
                        console.log(err);
                    });

        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    .custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-2{
    position: sticky;
    top: 31px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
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
.has-search .form-control {
    padding-left: 2.375rem;
}

.has-search .form-control-feedback {
    position: absolute;
    z-index: 2;
    display: block;
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.375rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
    margin: 0;
    vertical-align: middle;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>
