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
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.opr_id" label="opr_name"
                                    :reduce="opr_name => opr_name.opr_id" :filterable="false"
                                    :options="attributes.operation_types" id="operation-type"
                                    placeholder="Type to search operation ..." @input="onChangeOperation">
                                </v-select>
                                <label for="operation-type"> Operation Type</label>
                            </div>
                        </div>
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.production_date"
                                    class="form-control" @input="onChangeOperation" id="incentive-date" required>
                                <label for="incentive-date">Date</label>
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
                                        <button class="btn btn-xs btn-danger" @click="addItem">
                                          <i class="ace-icon fa fa-plus f-16 lh-add"></i>
                                        </button>
                                        </th>
                                        <th width="12%" class="text-center bg-custom">Style</th>
                                        <th nowrap class="text-center bg-custom">Order no</th>
                                        <th nowrap class="text-center bg-custom">Color Name</th>
                                        <th nowrap class="text-center bg-custom">Color Qty</th>
                                        <th v-for="col in dynamicColumns" :key="col.label" class="text-center bg-custom" :style="col.editable?'width:110px':''">
                                          {{ col.label }}
                                        </th>
                                        <th class="text-center bg-custom">Remaining</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    
                                    <tr v-for="(item, index) in result_data" :key="index">
                                        <td class="bg-custom">{{ index + 1 }}</td>
                                        <td class="bg-custom"><a data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a></td>
                                        <td class="bg-custom">{{ item.mr_order_code }}</td>
                                        <td class="bg-custom">{{ attributes.color_list[item.clr_id] || '' }}</td>
                                        <td class="bg-custom">{{ item.clr_qty }}</td>

                                        <td class="bg-custom" v-for="col in dynamicColumns" :key="col.key">
                                          <template v-if="col.editable">
                                            <input type="number" v-model.number="item.prod_qty" class="form-control" style="width:110px">
                                          </template>
                                          <template v-else>
                                            {{ item[col.key] }}
                                          </template>
                                        </td>

                                      <td class="bg-custom">{{ item.clr_qty - (item[dynamicColumns[1]?.key]) }}</td>
                                    </tr>
                                    <tr v-if="result_data.length === 0">
                                      <td colspan="10"><h4 class="text-center">No records found, please add a new one.</h4></td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                            
                        </div>
                        <!-- modal -->
                        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
                          <div class="modal-dialog modal-lg right-modal-width" role="document" >
                            <div class="modal-content">
                                <div class="modal-header">
                                    <div class="row w-100">
                                        <div class="col-md-4 d-flex">
                                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                            <i class="las la-chevron-left"></i>
                                            </a>
                                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Order Color info </h5>
                                        </div>
                                        <div class="col-4 p-0 text-center">
                                            
                                        </div>
                                        <div class="col-md-4 d-flex justify-content-end">
                                            <div>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-body" style="padding-top: 0;">
                                    <div class="h-min-400 modal-content-result" id="content-result-common">
                                        <div class="panel">
                                            <div class="panel-body pl-0 pr-0">
                                                <div v-if="ordClrLoading" class="animationLoading">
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
                                                    
                                                    <div class="row">
                                                        <div class="col-md-3 col-sm-6 mb-2">
                                                            <div class="form-group has-float-label select-search-group">
                                                                <input id="searchStyle" type="text" class="text form-control "
                                                                    placeholder="Style" v-model="search_params.style"
                                                                    autocomplete="off">
                                                                <label for="searchStyle">Style: </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 col-sm-6 mb-2">
                                                            <div class="form-group has-float-label select-search-group">
                                                                <input id="orderSearch" type="text" class="text form-control "
                                                                    placeholder="Order" v-model="search_params.order"
                                                                    autocomplete="off">
                                                                <label for="orderSearch">Order: </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 col-sm-6 mb-2">
                                                            <div class="form-group has-float-label select-search-group">
                                                                <input id="pddSearch" type="text" class="text form-control"
                                                                    placeholder="Delivery Date" v-model="search_params.delivery_date"
                                                                    autocomplete="off">
                                                                <label for="pddSearch">Delivery Date: </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 col-sm-6 mb-2">
                                                            <button type="button" class="btn btn-success" @click="loadNewItem"><i class="fa fa-search"></i> Search</button>
                                                        </div>
                                                    </div>
                                                    <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                                            <thead>
                                                                <tr class="bg-primary text-center sticky-top active">
                                                                    <th class="bg-custom">Action</th>
                                                                    <th class="bg-custom">Style</th>
                                                                    <th class="bg-custom">Order No </th>
                                                                    <!-- <th nowrap style= "width:6% !important">Order Delivery</th> -->
                                                                    <th class="bg-custom" nowrap>Order Qty</th>
                                                                    <th class="bg-custom" nowrap>Color Name</th>
                                                                    <th class="bg-custom" nowrap>Color Qty</th>
                                                                    <th class="bg-custom">Cutting</th>
                                                                    <th class="bg-custom">Sewing</th>
                                                                    <th class="bg-custom">Wash Send</th>
                                                                    <th class="bg-custom">Wash Prod</th>
                                                                    <th class="bg-custom">Finish</th>
                                                                    <th class="bg-custom">Packing</th>
                                                                    <th class="bg-custom">Ship</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="xyz-body">
                                                                <tr v-for="(item, f) in ordClrList" :key="f" class="">
                                                                    <td class="bg-custom">
                                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                            <input :disabled="item.is_disable" type="checkbox" class="custom-control-input" :id="'item-' + item.ord_clr_id" v-model="selected_ord_clr" :value="item"
                                                                                @change="itemOnChange(item, $event)">
                                                                            <label class="custom-control-label control-labelbox"
                                                                                :for="'item-' + item.ord_clr_id"></label>
                                                                        </div>
                                                                    </td>
                                                                    <td class="bg-custom" nowrap>
                                                                        <a data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a>
                                                                    </td>
                                                                    <td class="bg-custom">{{ item.mr_order_code }}</td>
                                                                    <!-- <td>{{ item.delivery_date }}</td> -->
                                                                    <td class="bg-custom">{{ item.order_qty }}</td>
                                                                    <td class="bg-custom">{{ attributes.color_list[item.clr_id] || null }}</td>
                                                                    <td class="bg-custom">{{ item.clr_qty }}</td>
                                                                    
                                                                    <td class="bg-custom">{{ item.cutting_qty }}</td>
                                                                    <td class="bg-custom">{{ item.sewing_qty }}</td>
                                                                    <td class="bg-custom">{{ item.wash_send }}</td>
                                                                    <td class="bg-custom">{{ item.wash_qty }}</td>
                                                                    <td class="bg-custom">{{ item.finish_qty }}</td>
                                                                    <td class="bg-custom">{{ item.packing_qty }}</td>
                                                                    <td class="bg-custom">{{ item.ship_qty }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer" v-if="selected_ord_clr.length > 0">
                                    <div class="inner_buttons">
                                        <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                                        <i class="las la-check"></i> Done
                                        </button>
                                        <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="action_but_section pb-2">
                        <div v-if="result_data.length > 0">
                            <button type="button" class="btn btn-outline-primary pull-right" @click="saveProd">
                                <i class="fa fa-save"></i> Save
                            </button>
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
    name: "OsProductionEntry",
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
            result_data: [],
            search_params:{
                style:'',
                order:'',
                color:'',
                delivery_date:'',
            },
            fields: {
                unit_id:null,
                opr_id:null,
                production_date:null,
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
          8: [
            { label: 'Sewing', key: 'sewing_qty', editable: false },
            { label: 'Wash Send', key: 'prod_qty', editable: true },
            { label: 'Total Wash Send', key: 'wash_send', editable: false },
          ],
          9: [
            { label: 'Wash Send', key: 'wash_send', editable: false },
            { label: 'Wash Prod', key: 'prod_qty', editable: true },
            { label: 'Total Wash', key: 'wash_qty', editable: false },
          ],
        };

        return map[this.fields.opr_id] || [];
      }
    },
    created() {
        var now = moment(new Date());
        this.fields.production_date = moment(now).format('YYYY-MM-DD');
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
            if (this.fields.production_date === null) {
                flag = 1;
            }
            if (flag === 0) {
                this.result_data = [];
                this.loader = true;
                this.resultLoader = true;
                axios.get(this.base_url + '/os-production-entry-load', {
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
    .bg-custom {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
        text-align: center;
    }
    @media (max-width: 479px) {
        .right-modal-width {
            width: 93% !important;
        }
    }
    
</style>
