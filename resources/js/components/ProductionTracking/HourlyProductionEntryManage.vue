<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="accordion-title">
                        <div class="row">
                            <div class="col-2 pb-0 pr-0">
                                <span class="header-title"> Hourly Production </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                        :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                        :filterable="false" :options="attributes.units" @input="onSearch" id="unit"
                                        placeholder="Type to search unit ...">
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.opr_id" label="label"
                                        :reduce="item => item.value" :filterable="false"
                                        :options="[{'label': 'Cutting', 'value': 1}, {'label': 'Sewing', 'value': 2}, {'label': 'Finish', 'value': 3}]" @input="onSearch" id="operation-type"
                                        placeholder="Type to search operation ...">
                                    </v-select>
                                    <label for="operation-type"> Operation Type</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group my-auto pt-2">
                                    <!-- <label>Status : </label> -->
                                    <div class="ml-3 d-flex">
                                        <div v-if="attributes.save_flag == 1" class="form-check form-check-inline">
                                            <input v-model="fields.status" @input="onSearch" class="form-check-input"
                                                type="radio" id="Out" :value="'Out'">
                                            <label class="form-check-label" for="Out">
                                                <strong>{{ oprName }} Production</strong>
                                            </label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-1 pb-0 pr-0 pl-0">
                                <div class="form-group has-float-label">
                                    <v-select v-model="fields.hour" label="label"
                                        :reduce="item => item.value" :filterable="false"
                                        :options="hours" id="nth_hour"
                                        placeholder="Type to search operation ...">
                                    </v-select>
                                    <label for="nth_hour"> Nth Hour</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label" v-if="fields.opr_id == '1' || fields.opr_id == '2' || fields.opr_id == '3'">
                                    <v-select
                                        v-model="fields.floors" multiple
                                        :options="floors"
                                        label="label"
                                        :reduce="(item) => item.value"
                                        placeholder="Choose Floor"
                                    ></v-select>
                                </div>
                            </div>
                            
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" @input="onSearchDate" v-model="fields.production_date"
                                        class="form-control" id="incentive-date" required>
                                    <label for="incentive-date">Date</label>
                                </div>
                            </div>
                            <div class="col-1 pb-0 pl-0">
                                <div class="form-group text-center pull-right">
                                    <button type="button" class="btn btn-success" @click="dailyProductionLoad()"><i
                                            class="fa fa-search"></i> </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <form>
                    <div class="panel">
                        <div class="panel-body">
                            <div v-if="fields.opr_id === null || fields.unit_id === null">
                                <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                                <h4 v-else-if="fields.opr_id === null" class="text-center text-red">Please Select Operation Type
                                </h4>
                            </div>
                            <div v-else>
                                <div v-if="loading" class="animationLoading">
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
                                <div v-else class="">

                                    <div class="cost_making">


                                            <table
                                                class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                                <thead>
                                                    <tr>
                                                        <th style="vertical-align: middle; z-index: 2;" width="5%" colspan="2">Line
                                                        </th>
                                                        
                                                        <th v-if="fields.status == 'Out' && fields.opr_id == 2" style="vertical-align: middle;" width="8%">Floor Target</th>
                                                        <th v-if="fields.status == 'Out' && fields.opr_id == 2" style="vertical-align: middle;" width="8%">Plan Target</th>
                                                        
                                                        <th style="vertical-align: middle;" width="15%">OUT Qty</th>
                                                    </tr>
                                                </thead>

                                                <template v-for="(tar_data, fk) in result_data">
                                                    <tbody class="auto_fixed_sec">
                                                        <tr class="type-active" style="background: #e8e6d3;">
                                                            <td colspan="2">&nbsp;</td>
                                                            <td colspan="3">
                                                                <h4 class="capilize">Floor: {{ tar_data[0].floor_name }}</h4>
                                                            </td>
                                                        </tr>
                                                        <tr v-for="(line_data, lk) in tar_data">
                                                            <td colspan="2">{{ line_data.line_name }}</td>
                                                            <td>{{ line_data.target_qty }}</td>
                                                            <td>{{ line_data.plan_target }}</td>
                                                            <td>
                                                                <input type="text" class="form-control" v-model="result_data[fk][lk].hour_input.prod_qty">
                                                                <!-- {{ result_data[fk][lk].hour_input.prod_qty }} -->
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </template>
                                                <!-- <template v-else>
                                                <tr>
                                                    <td colspan="8">
                                                        <h4 class="text-center"> No Target Found!</h4>
                                                    </td>
                                                </tr>
                                                </template> -->
                                            </table>
                                    </div>
                                </div>
                                <input type="button" class="btn btn-sm btn-success" value="Save" @click="save()">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
<!-- <script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})
</script> -->

<script>
import HoulyOutputTable from './components/HourlyOutputTable.vue';

export default {
    name: "HourlyProductionEntryManage",
    props: ['attributes'],
    components: { HoulyOutputTable },
    data() {
        return {
            url: window.location.origin,
            lineLoadingLoader: false,
            poModal: false,
            selected_target: [],
            line_loading: [],
            show_line_target: {},
            loading: false,
            po_loading: false,
            fields: {
                unit_id: null,
                opr_id: null,
                status: 'Out',
                hour: 1,
                production_date: '',
                floors: []
            },
            hours: [
                {'label': '1st', 'value': 1},
                {'label': '2nd', 'value': 2},
                {'label': '3rd', 'value': 3},
                {'label': '4th', 'value': 4},
                {'label': '5th', 'value': 5},
                {'label': '6th', 'value': 6},
                {'label': '7th', 'value': 7},
                {'label': '8th', 'value': 8},
                {'label': '9th', 'value': 9},
                {'label': '10th', 'value': 10},
                {'label': '11th', 'value': 11},
                {'label': '12th', 'value': 12},
                {'label': '13th', 'value': 13},
                {'label': '14th', 'value': 14},
                {'label': '15th', 'value': 15},
            ],
            floors: [],
            in_disable: false,
            out_disable: false,
            show_in: false,
            show_out: false,
            result_data: [],
            //exported_po: [],
            outside_production: [],
            po_data: [],
            prev_item: [],
            selected_po: [],
            searchPo: "",
            searchPDD: "",
            searchStyle: "",
            searchOrder: "",
            po_id: "",
            po_size: [],
            currentIndex: '',
            productionData: '',
            totalOutputQty: '',
            displayHourlyOutputTable: false,
            hourlyOutputHeadingData: [],
            hourlyOutputData: [],
            hourlyModalData: {},
            hourOutputTotal: 0,
            hourlyTarget: 0,
            outputUpdateKeyMap: {},
            isLast: false,
            hourlyOutputLoading: false,
            autoSaveFlag: false, // on hourly modal close
            po_info: [],
            shade: '',
            shrinkage: '',
            targetFloorKey: null,
            targetLineKey: null,
            firstOperandQty: null,
            deletable: [],
            deleteConcentMessage: '',
            panelFlag: 1,
            print_po: {},
            shade_info: [],
            empty_shade: { shade: '', qty: '' },
            lineData: null,
            reqType: null,
            po_loading_in_table: false,
            outSidePoModal:false,
            outSidePoList:[],
            checkAllPo:false,
            outSidePoLoader:false,
            outSideSelectedPo:[],
            removedPo:[],
            removedDp:[],
            searchParams:{
                po:'',
                order:'',
                style:'',
                date:''
            }
        }
    },
    computed: {
        poList() {
            let resultArray = $.map(
                this.po_data,
                function (value, index) {
                    return [value];
                }
            );

            // if ((this.searchOrder && this.searchOrder.lenght != 0) ||
            //     (this.searchStyle && this.searchStyle.lenght != 0) || (this.searchPo && this.searchPo.lenght != 0) || (this.searchPDD && this.searchPDD.lenght != 0)) {
            //     resultArray = resultArray.filter((item) => {
            //         return ((item.order_code?.toLowerCase().includes(this.searchOrder.toLowerCase().trim())) && (item.stl_no?.toLowerCase().includes(this.searchStyle.toLowerCase().trim())) && (item.po_no?.toLowerCase().includes(this.searchPo.toLowerCase().trim())) && (item.po_ex_fty?.toLowerCase().includes(this.searchPDD.toLowerCase().trim()))
            //         );
            //     });
            // }
            return resultArray;
        },
        // displayHourlyOutputTable() {
        //     return this.hourlyOutputData.length > 0;
        // }

        oprName() {
            let oprs = [{"value": 1, 'label': 'Cutting'}, {"value": 2, 'label': 'Sewing'}, {"value": 3, 'label': 'Finish'}];
            let index = oprs.findIndex(x => x.value == this.fields.opr_id)

            if (index != -1) {
                return oprs[index].label;
            }

            return 'Sewing';
        }
    },
    created() {
        this.fields.production_date = this.attributes.current_date;
    },
    mounted() {
        this.fields.hour = this.attributes.nth_hour;
    },
    methods: {
        save() {
            axios.post(`${this.url}/production-tracking/hourly-production`, {
                    fields: this.fields,
                    data: this.result_data
                })
                .then(res => {
                    $.notify(res.data.message, 'success');
                })
                .catch(err => {
                    if (err && err.response && err.response.data && err.response.data.message) {
                        $.notify(err.response.data.message, 'error');
                    }
                })
        },
        searchOnServer() {

            let searchParams = {
                po: this.searchPo.length > 2 || this.searchPo.length == 0 ? this.searchPo : null,
                order: this.searchOrder.length > 2 || this.searchOrder.length == 0  ? this.searchOrder : null,
                style: this.searchStyle.length > 2 || this.searchStyle.length == 0  ? this.searchStyle : null,
                date: this.searchPDD.length > 2 || this.searchPDD.length == 0  ? this.searchPDD : null
            }
            this.reqType = null;
            if (this.searchPo.length > 2 || this.searchOrder.length > 2 || this.searchStyle.length > 2 || this.searchPDD.length > 0) { this.reqType = 'search'; }
            searchParams.req_type = this.reqType;

            this.po_loading_in_table = true;

            axios
                .post(this.url + '/production-tracking/daily-production-po', { data: this.lineData, input: this.fields, search: searchParams })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.po_loading = false;
                        this.po_loading_in_table = false;
                        // console.log(response.data.value);
                        this.po_data = response.data.value;
                        // this.closed_po = response.data.closed;
                        // this.exported_po = response.data.exported;
                        this.po_loading = false;
                    } else {
                        this.po_loading = false;
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {

                    this.po_loading_in_table = false;
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
        },

        notDeletable() {
            $.notify("Not delete-able", "warning");
        },
        syncDeletablePo(po) {
            let index = this.deletable.findIndex(del => {
                // console.log('inside findindex')
                // console.log(del.po_id == po.po_id)
                // console.log(del.line_id == po.pt_daily_line_target_id)
                return del.po_id == po.po_id && del.line_id == po.pt_daily_line_target_id
            })
            // console.log(index);
            if (index != -1) {
                this.deletable.splice(index, 1);
            } else {
                this.deletable.push({
                    'po_no': po.po_no,
                    'po_id': po.po_id,
                    'line_id': po.pt_daily_line_target_id
                });


            }

            let pos = "";
            this.deletable.map(del => {
                pos += "<br />" + del.po_no + ", ";
            });

            this.deleteConcentMessage = "Are you sure you want to delete the following PO: <br />" + pos.trimEnd();
            // console.log(this.deletable);
        },

        deletePos() {
            $("#delete-concent-modal").modal('show');
        },

        removeDpAction() {
            $("#delete-daily-production-concent-modal").modal('show');
        },


        removeDpCancel() {
            $("#delete-daily-production-concent-modal").modal('hide');
        },

        removeDpConfirm() {
            $("#delete-daily-production-concent-modal").modal('hide');

            this.loading = true;
            axios
                .post(this.url + '/production-tracking/daily-production/dps', {
                    daily_production_ids: this.removedDp
                })
                .then(response => {
                    this.loading = false;
                    // if (response.data.type === 'success') {
                        this.removedDp = [];
                        this.dailyProductionLoad();
                        $.notify(response.data.message, "success");
                        // this.result_data = response.data.value;
                        // // console.log(response.data.value);

                        // this.loadDisable();
                    // } else {
                        // $.notify(response.data.message, response.data.type);
                    // }
                })
                .catch(error => {
                    if (error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                });
        },

        cancelDelete() {
            $("#delete-concent-modal").modal('hide');
        },

        confirmDelete() {
            $("#delete-concent-modal").modal('hide');

            this.loading = true;
            axios
                .post(this.url + '/production-tracking/daily-production/delete-pos', {
                    pos: this.deletable,
                    unit_id: this.fields.unit_id,
                    opr_id: this.fields.opr_id,
                    status: this.fields.status,
                    production_date: this.fields.production_date
                })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.deletable = [];
                        this.dailyProductionLoad();
                        $.notify(response.data.message, response.data.type);
                        // this.result_data = response.data.value;
                        // // console.log(response.data.value);
                        // this.loading = false;
                        // this.loadDisable();
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                });
        },
        onLoad() {
            //this.fields.status = 'In';
            this.in_disable = false;
            this.out_disable = false;
        },
        onSearch() {
            this.result_data = [];
            setTimeout(() => {
                if (this.fields.opr_id !== null) {
                    if (this.fields.opr_id === '1') {
                        this.fields.status = 'Out';
                        this.in_disable = true;
                    } else {
                        this.in_disable = false;
                        this.out_disable = false;
                    }
                    // this.dailyProductionLoad();
                }
            }, 800);
            if (this.fields.unit_id != null && this.fields.opr_id == '1' || this.fields.opr_id == '2' || this.fields.opr_id == '3') {
                axios.post('/xhr-get-lines-by-unit-n-operation', { unit_id: this.fields.unit_id, opr_id: this.fields.opr_id })
                    .then(res => {
                        let data = Object.values(res.data);
                        data.unshift({'label': 'All Floor', 'value': 'all'})
                        this.floors = data;
                        if (this.fields.unit_id == 1 || this.fields.unit_id == 3) {
                            this.fields.floors = ['all']
                        }
                    })
                    .catch(err => {
                        console.log(err)
                    });
            }
        },
        onSearchDate() {
            this.result_data = [];
            // this.dailyProductionLoad();
        },
        loadDisable() {
            if (this.fields.status === 'In') {
                this.show_in = false;
                this.show_out = true;
            } else {
                this.show_in = true;
                this.show_out = false;
            }
        },
        dailyProductionLoad() {
            let flag = 0;
            let self = this;
            if (this.fields.unit_id === null) {
                flag = 1;
            }
            if (this.fields.opr_id === null) {
                flag = 1;
            }
            if (this.fields.production_date === null) {
                flag = 1;
            }
            if (flag === 0) {
                this.result_data = [];
                this.closed_po = [];
                this.exported_po = [];
                this.outside_production = [];
                this.loading = true;
                axios
                    .get(this.url + '/production-tracking/hourly-production/create', {
                        params: self.fields
                    })
                    .then(response => {
                        // if (response.data.type === 'success') {
                            
                            this.result_data = Object.values(response.data).reverse();
                            
                            // console.log(response.data.value);
                            this.loading = false;
                            this.loadDisable();
                        // } else {
                        //     $.notify(response.data.message, response.data.type);
                        // }
                    })
                    .catch(error => {
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            } else {
                $.notify('Please select required fields', 'error');
            }

        },
        okModal() {
            this.lineData = null;
            let self = this;
            let fk = this.prev_item.fk;
            let lk = this.prev_item.lk;
            let totalLength = this.selected_po.length;
            let prevRowCount = self.result_data[fk][lk].row_count;
            let totalRow = totalLength;

            if (prevRowCount === 2) {
                if (totalRow === 1) {
                    totalRow = totalLength + 3;
                } else {
                    totalRow = totalLength + 2;
                }
            } else if (prevRowCount === 1) {
                if (totalLength === 1) {
                    totalRow = totalLength + 1;
                } else {
                    totalRow = totalLength + 2;
                }
            } else {
                totalRow = totalLength + prevRowCount + 1;
            }
            if (totalLength > 0) {
                $.each(this.selected_po, function (index, val) {
                    if (val.pt_daily_line_target_id === null) {
                        val.pt_daily_line_target_id = self.result_data[fk][lk].id;
                    }
                    val.wpInQty = val.wp = parseFloat(val.clr_qty) - (parseFloat(val.in_qty) + parseFloat(val.out_qty));

                    self.result_data[fk][lk].value.push(val)
                });
                self.result_data[fk][lk].row_count = totalRow
            }
            $("#poModal").modal('hide');
        },
        calculateTotal(prd_data, pro) {
            let opr_id = this.fields.opr_id;
            let po_id = pro.po_id;
            let error = 0;
            let total_qty = 0;
            let col = 'in_qty'
            if (this.fields.status === 'Out') {
                col = 'out_qty'
            }

            let flag = 0; // 0 = cut
            if (this.fields.opr_id !== '1' && this.fields.status === 'Out') {
                flag = 1;
            }

            if (flag === 1 && pro.in_qty === 0) {
                $.notify("You can't exists In Quantity!", 'error');
                pro.out_qty = 0;
                return;
            }

            let po_qty = 0;
            if (flag === 1) {
                po_qty = this.poCalculation(po_id, col);
            }
            /*if(po_qty > pro.clr_qty){
                pro[col] = 0;
                po_qty = this.poCalculation(po_id, col);
                $.notify("You can't exists Color Quantity!", 'error');
            }*/
            $.each(this.result_data, function (index, floor_data) {
                $.each(floor_data, function (index, lineWise) {
                    $.each(lineWise.value, function (index, val) {
                        if (flag === 1 && (val.in_qty === 0)) {
                            val.out_qty = 0;
                            error = 1;
                        }
                        if (flag === 1) {
                            if (val.po_id === po_id) {
                                val.remaining_qty = val.clr_qty - po_qty;
                            }
                        } else if (opr_id === '1') {
                            val.remaining_qty = val.clr_qty - val[col];
                        }
                        if (val[col] !== '') {
                            total_qty += parseFloat(val[col]);
                        }

                    });
                });
            });

            prd_data[col] = total_qty;

        },
        poCalculation(po_id, col) {
            let po_qty = 0;
            $.each(this.result_data, function (index, floor_data) {
                $.each(floor_data, function (index, lineWise) {
                    $.each(lineWise.value, function (index, val) {
                        if (val.po_id === po_id) {
                            if (val[col] !== '') {
                                po_qty += parseFloat(val[col]);
                            }
                        }
                    });
                });
            });
            return po_qty;
        },
        saveProd() {
            $('.app-loader').show();
            if(this.fields.status === 'outside_Out')
            {
                axios.post(this.url + '/production-tracking/daily-outside-production', { data: this.outside_production, input: this.fields })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.status);
                    if (response.data.status === 'success') {
                        this.dailyProductionLoad();
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }

                    if (error && error.response && error.response.status == 422) {
                        let x = error.response.data.messages;

                        x.forEach(function (y) {
                            $.notify(y, "error");
                        });
                        // console.log(error.response.data.messages);
                    }
                });
            }else{
                axios.post(this.url + '/production-tracking/daily-production', { data: this.result_data, input: this.fields })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === 'success') {
                        this.dailyProductionLoad();
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }

                    if (error && error.response && error.response.status == 422) {
                        let x = error.response.data.messages;

                        x.forEach(function (y) {
                            $.notify(y, "error");
                        });
                        // console.log(error.response.data.messages);
                    }
                });
            }

        },
        checkLineLoading(prd_data, po_id, production_id, fkey, lkey, pokey) {
            this.show_line_target = {
                'fkey': fkey,
                'lkey': lkey,
                'pokey': pokey,
            };
            this.lineLoadingLoader = true;
            this.line_loading = [];
            // console.log(prd_data.line_loading_plan_target);
            this.selected_target = prd_data.line_loading_plan_target;
            $("#addNewItemModal").modal('show');
            axios.get(this.url + '/production-tracking/production-line-loading-check', {
                params: {
                    po_id: po_id,
                    production_id: production_id
                }
            })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.line_loading = response.data.value;
                        this.lineLoadingLoader = false;
                    } else {
                        $.notify(response.data.message, response.data.type)
                    }

                })

        },
        targetOkModal() {
            let total = 0;
            $.each(this.selected_target, function (index, val) {
                total += parseInt(val.plan_target);
            });
            let d = this.show_line_target;
            this.result_data[d.fkey][d.lkey].value[d.pokey].total_plan_target = total;
            this.result_data[d.fkey][d.lkey].value[d.pokey].line_loading_plan_target = this.selected_target;
            $("#addNewItemModal").modal('hide');
        },
        sizeQtyCalculation(prd_data, pro) {
            // console.log(this.fields.status);
            this.currentIndex = pro;
            this.po_size = pro.po_size;
            this.productionData = prd_data;

            this.totalQtyCalculate();
            $("#sizeQtyDialog").modal("show");
            // axios.post(this.url+'/production-tracking/daily-production-size-qty', {po_id:pro.po_id})
            //     .then(response => {
            //          console.log(response.data);
            //          this.po_size = response.data.poSizeKey;
            //         $("#sizeQtyDialog").modal("show");
            //     });
        },
        totalQtyCalculate() {
            this.totalOutputQty = Object.values(this.po_size).reduce((total, size) => parseInt(total) + parseInt(size.output_qty ? size.output_qty : 0), 0);
            this.fields.status == 'Out' ? this.currentIndex.out_qty = this.totalOutputQty : this.currentIndex.in_qty = this.totalOutputQty;
            // this.calculateTotal(this.productionData,this.currentIndex);
            this.currentIndex.po_status = this.fields.status == 'Out' ? this.currentIndex.out_qty > 0 ? '1' : '0' : this.currentIndex.in_qty > 0 ? '1' : '0';
            this.fields.status == 'Out' ? this.currentIndex.wp = this.currentIndex.wpInQty - this.totalOutputQty : this.currentIndex.wp = this.totalOutputQty - this.currentIndex.out_qty;
            this.productionData['in_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
            this.productionData['out_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);

        },
        sizeQtyStatus(prd_data, pro) {
            // console.log(prd_data, pro)
            this.currentIndex = pro;
            this.productionData = prd_data;
            // this.calculateTotal(this.productionData,this.currentIndex);
            pro.po_status = this.fields.status == 'Out' ? pro.out_qty > 0 ? '2' : '0' : pro.in_qty > 0 ? '2' : '0';
            this.fields.status == 'Out' ? pro.wp = pro.wpInQty - pro.out_qty : pro.wp = pro.in_qty - pro.out_qty;
            this.productionData['in_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
            this.productionData['out_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);

        },
        outStatus(status, data, lineId) {
            // console.log(status, data, lineId);
            if (confirm("Are you sure?")) {
                var statusMode = this.fields.status;
                var opr_id = this.fields.opr_id;
                var productionDate = this.fields.production_date;

                axios.post(this.url + '/production-tracking/out-status-change', { productionDate: productionDate, statusMode: statusMode, opr_id: opr_id, po_id: data.po_id, clr_id: data.clr_id, clr_qty: data.clr_qty, stl_id: data.stl_id, order_id: data.order_id, hr_unit_id: data.hr_unit_id, prod_unit_id: data.prod_unit_id, status: status, line_id: lineId })
                    .then(response => {
                        data.out_status = parseInt(status);
                    })
                    .catch(error => {
                        // console.log(error.response.status)
                        if (error && error.response && (error.response.status == 400)) {
                            $.notify(error.response.data, "error");
                        }
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            }
        },
        floorWiseTotalIn(tar_data) {
            return Object.values(tar_data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
        },
        floorWiseTotalOut(tar_data) {
            return Object.values(tar_data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
        },
        showHourlyOutput(data, floor, line, isLast, outputUpdateKeyMap, prevQty) {
            // console.log(data);
            // console.log(outputUpdateKeyMap)
            this.targetFloorKey = outputUpdateKeyMap.floor_key
            this.targetLineKey = outputUpdateKeyMap.line_key
            this.firstOperandQty = prevQty

            this.autoSaveFlag = false;
            if (data.id === '') {
                this.autoSaveFlag = true;
            }
            this.hourlyOutputLoading = true;
            // let obj = { data: this.result_data, input: this.fields };
            // console.log(data, floor, line, isLast)
            this.hourlyModalData.daily_production_id = data.id;
            this.hourlyModalData.production_date = this.fields.production_date;
            this.hourlyModalData.hr_line_id = line.id;

            this.floor = null;
            this.line = {};
            this.displayHourlyOutputTable = false;
            this.hourlyOutputData = [];
            this.isLast = isLast;
            let dailyProduction = {};
            let resultDataValues = Object.values(this.result_data);
            let mapTreminator = false;
            resultDataValues.map(resultData => {
                if (mapTreminator) {
                    return;
                }
                let resDataVal = Object.values(resultData);
                resDataVal.map((res, keys) => {
                    if (mapTreminator) {
                        return;
                    }
                    if (res.value.length > 0) {
                        let value = Object.values(res.value)
                        let index = value.findIndex(v => {
                            // console.log(v);
                            // console.log(data);
                            return v.po_id == data.po_id && v.pt_daily_line_target_id == data.pt_daily_line_target_id;
                        })

                        if (index != -1) {
                            dailyProduction = {
                                ...value[index],
                                prod_qty: resDataVal[keys].out_qty,
                                pt_daily_line_target_id: resDataVal[keys].id,
                                status: this.fields.status,
                                prod_date: resDataVal[keys].production_date,
                                prod_unit_id: resDataVal[keys].hr_unit_id,
                            }
                            mapTreminator = true;
                        }
                    }
                });
            })

            // console.log(dailyProduction);
            let dataToBeSent = { daily_production_id: data.id }
            if (data.id == null || data.id == "") {
                dataToBeSent = {
                    ...dataToBeSent,
                    daily_production: dailyProduction,
                    input: this.fields
                }
            }
            axios
                .post(this.url + '/production-tracking/hourly-production-outputs', dataToBeSent)
                .then(response => {
                    this.displayHourlyOutputTable = true;
                    if (response.data.type == 'success') {
                        this.hourlyModalData.daily_production_id = response.data.data.daily_production_id;
                        this.hourlyOutputData = response.data.value.hourly_outputs;
                        let hour = parseFloat(response.data.value.target.hour);
                        let targetQty = parseFloat(response.data.value.target.target_qty);
                        let targetPerHour = targetQty / hour;
                        this.hourlyTarget = Math.ceil(targetPerHour);
                        this.hourOutputTotal = response.data.data.daily_production.prod_qty;

                        // console.log('dfasdf');
                        // find selected unit index
                        let unitIndex = this.attributes.units.findIndex(unit => {
                            return unit.hr_unit_id == this.fields.unit_id
                        });
                        // console.log("unit index: " + unitIndex);

                        let operationIndex = this.attributes.operation_types.findIndex(operation => {
                            return operation.opr_id == this.fields.opr_id;
                        });

                        // console.log("operation index: " + operationIndex);
                        if (unitIndex != -1) {
                            this.hourlyOutputHeadingData.unit = this.attributes.units[unitIndex].hr_unit_name;
                        }

                        if (operationIndex != -1) {
                            this.hourlyOutputHeadingData.operation = this.attributes.operation_types[operationIndex].opr_name;
                        }

                        this.hourlyOutputHeadingData.current_date = this.attributes.current_date;
                        this.hourlyOutputHeadingData.production_date = this.fields.production_date;
                        this.hourlyOutputHeadingData.floor = this.attributes.floors[parseInt(response.data.value.target.hr_floor_id)];
                        this.hourlyOutputHeadingData.line = line.name;
                        this.hourlyOutputHeadingData.per_hour_target = this.hourlyTarget;
                        this.hourlyOutputHeadingData.stl_no = data.stl_no;
                        this.hourlyOutputHeadingData.order_code = data.order_code;
                        this.hourlyOutputHeadingData.po_no = data.po_no;
                        this.hourlyOutputHeadingData.clr_name = data.clr_name;
                        this.hourlyOutputHeadingData.clr_qty = data.clr_qty;
                        this.hourlyOutputHeadingData.in_qty = data.in_qty;
                        // console.log(this.hourlyOutputHeadingData);
                        // this.po_loading = false;
                        this.outputUpdateKeyMap = outputUpdateKeyMap;
                        this.hourlyOutputLoading = false;
                        $("#hourlyOutputModal").modal('show');
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    this.hourlyOutputLoading = false;
                    $("#hourlyOutputModal").modal('hide');
                    // console.log(error);
                    if (error && error.response && error.response.status == 500) {
                        $.notify(error.response.data.message);
                    }

                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
        },
        closeHourlyOutputModal() {

            this.displayHourlyOutputTable = false;
            let daily_production_id = this.hourlyModalData.daily_production_id;
            this.hourlyOutputData = [];
            this.hourlyTarget = 0;
            this.isLast = false;
            this.hourlyModalData = {}
            this.floor = null;
            this.line = {};
            this.hourlyOutputHeadingData = {};

            axios
                .get(`/production-tracking/daily-production/${daily_production_id}`)
                .then(response => {

                    // console.log("floor:"+this.targetFloorKey);
                    // console.log("line:" + this.targetLineKey);
                    // console.log("--------------");

                    let firstOperandQty = this.firstOperandQty;

                    let floor = parseInt(this.targetFloorKey);
                    let line = parseInt(this.targetLineKey);

                    let floorTotalRef = this.$refs[`floorTotal_${floor}`];
                    let lineTotalRef = this.$refs[`lineTotal_${line}`];

                    if (floorTotalRef != undefined && floorTotalRef.length > 0) {
                        let floorTotalValue = parseInt(floorTotalRef[0].getAttribute('data-ref-value'));
                        let floorTotalNewValue = floorTotalValue - firstOperandQty + parseInt(response.data.prod_qty);

                        floorTotalRef[0].innerHTML = floorTotalNewValue;
                        floorTotalRef[0].setAttribute('data-ref-value', floorTotalNewValue);
                    }

                    if (lineTotalRef != undefined && lineTotalRef.length > 0) {
                        let lineTotalValue = parseInt(lineTotalRef[0].getAttribute('data-ref-value'));
                        let lineTotalNewValue = lineTotalValue - firstOperandQty + parseInt(response.data.prod_qty);

                        lineTotalRef[0].innerHTML = lineTotalNewValue
                        lineTotalRef[0].setAttribute('data-ref-value', lineTotalNewValue)
                    }

                    // console.log(floorTotalRef[0].getAttribute('data-ref-value'));
                    // console.log(lineTotalRef[0].getAttribute('data-ref-value'));
                    // console.log(this.firstOperandQty)
                    // console.log("--------------");
                    // console.log(floorTotalNewValue);
                    // console.log(lineTotalNewValue);

                    this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].out_qty = response.data.prod_qty;
                    if (this.autoSaveFlag === true) {
                        this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].id = daily_production_id;
                    }

                    this.outputUpdateKeyMap = {};
                })
                .catch(error => {
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });

            /*if(this.autoSaveFlag === true){
                this.dailyProductionLoad();
            }else{
                this.displayHourlyOutputTable = false;
                let daily_production_id = this.hourlyModalData.daily_production_id;
                this.hourlyOutputData = [];
                this.hourlyTarget = 0;
                this.isLast = false;
                this.hourlyModalData = {}
                this.floor = null;
                this.line = {};
                this.hourlyOutputHeadingData = {};

                axios.get(`/production-tracking/daily-production/${daily_production_id}`)
                    .then(response => {
                        this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].out_qty = response.data.prod_qty;
                        this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].id = daily_production_id;

                        this.outputUpdateKeyMap = {};
                    });
            }*/


        },
        updateLineTotal(prd_data)
        {
            prd_data.out_qty = prd_data.value.reduce((total,val) => parseInt(total) + parseInt(val.out_qty||0),0);
        },
        checkAll()
        {
            this.checkAllPo = !this.checkAllPo;
            if(this.checkAllPo)
            {
                this.outSideSelectedPo = [...this.outSidePoList];
            }else{
                this.outSideSelectedPo = [];
            }
        },
        confirmSelectedPo()
        {
            if(this.outSideSelectedPo.length > 0)
            {
                this.outside_production = [...this.outside_production,...this.outSideSelectedPo];
                this.outSidePoModal = false;
            }else{
                $.notify('Please select at least one PO','error');
            }
        },
        showPOList()
        {
            this.checkAllPo = false;
            this.outSidePoLoader = false;
            this.outSidePoModal = true;
            this.outSidePoList = [];
            this.outSideSelectedPo = [];
            this.searchParams = {
                po:'',
                order:'',
                style:'',
                date:''
            };
        },
        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                    inputs[index + 1].focus();
            }
        },

        searchPO()
        {

            if(this.searchParams.po.length > 0 || this.searchParams.order.length > 0 || this.searchParams.style.length > 0)
            {
                this.outSidePoLoader = true;
                axios
                .post(this.url + '/production-tracking/daily-production-po', { input: this.fields, search: this.searchParams })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.outSidePoList = response.data.value;
                        if(this.outside_production.length > 0)
                        {
                            const poIds = this.outside_production.map(item => parseInt(item.po_id));
                            this.outSidePoList = this.outSidePoList.filter(item => !poIds.includes(parseInt(item.po_id)));
                        }
                        this.outSidePoLoader = false;
                    } else {
                        this.outSidePoLoader = false;
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {

                    this.outSidePoLoader = false;
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
            }
        }

    }
}
</script>
<style scoped>
.modal-open .apps-modal .modal-dialog {
    max-width: 89%;
    left: 140px;
}

.add-new-line {
    padding-top: 4px !important;
}

.prod-relative {
    position: relative;
}

.prod-relative button {
    position: absolute;
    left: -8px;
    top: 7px;
    color: #089bab;
    cursor: pointer;
}

.table-quick thead tr th {
    position: sticky;
    top: 0;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.auto_fixed_sec {
    position: sticky;
    top: 45px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    background: #f9f9f9;
    z-index: 2;
    border-bottom: 1px solid #ccc;
}

.cost_making {
    height: calc(100vh - 305px);
    overflow: auto;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.flex-space-between {
    display: flex;
    justify-content: space-between;
}

.flex-space-between>span {
    line-height: 31px;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: white;
    z-index: 999;
}
@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}</style>

