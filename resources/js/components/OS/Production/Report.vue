<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <!-- <router-link :to="{ name: 'os-order-list' }" tag="a" class="btn btn-sm btn-primary text-white"><i class="las la-list-ol"></i> Order List </router-link> -->
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <!-- order transfer -->
            <div class="panel">
                <div class="panel-body pb-0">
                    <div class="filter-option row">
                        <div class="col-sm-4 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.unit_id" label="unit_name"
                                    :reduce="unit_name => unit_name.id"
                                    :filterable="false" :options="attributes.unit_select_list" id="unit"
                                    placeholder="Type to search unit ..." @input="onChangeOperation">
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.opr_id" label="opr_name"
                                    :reduce="opr_name => opr_name.opr_id" :filterable="false"
                                    :options="attributes.operation_types" id="operation-type"
                                    placeholder="Type to search operation ..." @input="onChangeOperation">
                                </v-select>
                                <label for="operation-type"> Operation Type</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.from_date"
                                    class="form-control" id="incentive-date" required>
                                <label for="incentive-date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.to_date"
                                    class="form-control" id="incentive-date" required>
                                <label for="incentive-date">To Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pl-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="dailyProductionLoad"><i class="fa fa-search"></i> </button>
                            </div>
                        </div>  
                    </div>
                    
                </div>
            </div>

            <div v-if="resultLoader" class="panel panel-info">
                <div class="panel-body p-1" style="min-height:250px;" >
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
                    <div v-else class="row mx-1" style="overflow-x:scroll;">
                        <div class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                  <thead>
                                    <tr class="bg-primary sticky-top">
                                        <th width="2%" class="text-center">
                                            
                                        </th>
                                        <th nowrap width="12%" class="text-center">Prod Date</th>
                                        <th width="12%" class="text-center">Style</th>
                                        <th class="text-center">Order no</th>
                                        <th class="text-center">Clr Name</th>
                                        <th class="text-center">Clr Qty</th>
                                        <th class="text-center">Production Qty</th>
                                        <th class="text-center">Created by</th>
                                        <!-- <th v-for="col in dynamicColumns" :key="col.label" class="text-center" :style="col.editable?'width:110px':''">
                                          {{ col.label }}
                                        </th>
                                        <th class="text-center">Remaining</th> -->
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <!-- <template v-for="(dateWise, date) in result_data.data"> -->
                                        <!-- <tr>
                                            <td colspan="7"><h5>{{ result_data.total_qty }}</h5></td>
                                        </tr> -->
                                    <tr v-for="(item, index) in result_data.data" :key="index">
                                        <td>{{ index + 1 }}</td>
                                        <td nowrap>{{ item.prod_date }}</td>
                                        <td><a data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a></td>
                                        <td>{{ item.mr_order_code }}</td>
                                        <td>{{ attributes.color_list[item.clr_id] || '' }}</td>
                                        <td>{{ item.clr_qty }}</td>
                                        <td>{{ item.prod_qty }}</td>
                                        <td>{{ result_data.users[item.created_by] || null }}</td>
                                        <!-- <td v-for="col in dynamicColumns" :key="col.key">
                                          <template v-if="col.editable">
                                            {{ item.prod_qty }}
                                          </template>
                                          <template v-else>
                                            {{ item[col.key] }}
                                          </template>
                                        </td> -->

                                      <!-- <td>{{ item.clr_qty - (item[dynamicColumns[1]?.key]) }}</td> -->
                                    </tr> 
                                    <tr v-if="result_data.data.length > 0">
                                      <td colspan="5"><h4 class="text-center">Total</h4></td>
                                      <td><h4>{{ result_data.total_clr_qty }}</h4></td>
                                      <td><h4>{{ result_data.total_qty }}</h4></td>
                                      <td></td>
                                    </tr> 
                                    <!-- </template> -->
                                    <tr v-if="result_data.data.length === 0">
                                      <td colspan="8"><h4 class="text-center">No records found</h4></td>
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
</template>
<script>
import moment from 'moment'

export default {
    name: "OsProductionReport",
    components: {
        //
    },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            resultLoader: false,
            ordClrLoading: false,
            loader: false,
            total_order_qty: 0,
            selected_ord_clr: [],
            ordClrList: [],
            result_data: {
                data:[],
                users:[]
            },
            search_params:{
                style:'',
                order:'',
                color:'',
                delivery_date:'',
            },
            fields: {
                unit_id:null,
                opr_id:null,
                from_date:null,
                to_date:null,
            },
        };
    },
    computed: {
      dynamicColumns() {
        const map = {
          1: [
            { label: 'Cutting', key: 'prod_qty', editable: true },
            { label: 'Total Cutting', key: 'cutting_qty', editable: false },
          ],
          2: [
            { label: 'Cutting', key: 'cutting_qty', editable: false },
            { label: 'Sewing', key: 'prod_qty', editable: true },
            { label: 'Total Sewing', key: 'sewing_qty', editable: false },
          ],
          3: [
            { label: 'Sewing', key: 'sewing_qty', editable: false },
            { label: 'Finish', key: 'prod_qty', editable: true },
            { label: 'Total Finish', key: 'finish_qty', editable: false },
          ],
          4: [
            { label: 'Finish', key: 'finish_qty', editable: false },
            { label: 'Packing', key: 'prod_qty', editable: true },
            { label: 'Total Packing', key: 'packing_qty', editable: false },
          ],
          5: [
            { label: 'Packing', key: 'packing_qty', editable: false },
            { label: 'Shipped', key: 'prod_qty', editable: true },
            { label: 'Total Shipped', key: 'ship_qty', editable: false },
          ],
          9: [
            { label: 'Sewing', key: 'sewing_qty', editable: false },
            { label: 'Wash', key: 'prod_qty', editable: true },
            { label: 'Total Wash', key: 'wash_qty', editable: false },
          ],
        };

        return map[this.fields.opr_id] || [];
      }
    },
    created() {
        var now = moment(new Date());
        this.fields.from_date = moment(now).format('YYYY-MM-DD');
        this.fields.to_date = moment(now).format('YYYY-MM-DD');
        this.loadAttributes();
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/os-production-entry-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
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
            if (this.fields.from_date === null) {
                flag = 1;
            }
            if (this.fields.to_date === null) {
                flag = 1;
            }
            if (flag === 0) {
                this.result_data = [];
                this.loader = true;
                this.resultLoader = true;
                axios.get(this.base_url + '/os-production-report-data', {
                    params: self.fields
                })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.result_data = response.data.values;
                        this.loader = false;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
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
        addItem() {
            this.ordClrLoading = true;
            $("#right_modal_common").modal('show');
            this.loadNewItem();
        },
        loadNewItem() {
            // axios.get(this.base_url + '/os-production-load-order-color', {
            //     params: this.fields
            // })
            axios.post(this.base_url + '/os-production-load-order-color', { data: this.result_data, input: this.fields, search: this.search_params })
            .then(response => {
                if (response.data.type === 'success') {
                    this.ordClrList = response.data.values;
                    this.ordClrLoading = false;
                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch(error => {
                if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                    $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                    setTimeout(() => {
                        window.location.replace(`${window.location.origin}/login`);
                    }, 3000);
                }
            });
        },
        onChangeOperation() {
            this.resultLoader = false;
        },
        itemOnChange(item, event) {
            // console.log(item)
        },
        selectedOk() {
            this.result_data.push(...this.selected_ord_clr);
            this.selected_ord_clr = [];
            $("#right_modal_common").modal('hide');
        },
        saveProd() {
            $('.app-loader').show();
            axios.post(this.base_url + '/os-production-save', { data: this.result_data, input: this.fields })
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

                    if (error && error.response && error.response.status == 400 && error.response.data.data && error.response.data.data.length > 0) {
                        this.errorBag = error.response.data.data;
                        $.notify(error.response.data.message, "error");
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
    }
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>
<style scoped>
    .lh-add{
        line-height:20px;
    }
    ul.vs__dropdown-menu {
       z-index: 1111 !important;
    }
</style>
