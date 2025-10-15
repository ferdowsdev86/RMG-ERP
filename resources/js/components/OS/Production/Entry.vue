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
                        <div class="col-sm-3 col-xx-5 pb-0 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.unit_id" label="shortcode"
                                    :reduce="unit_name => unit_name.id"
                                    :filterable="true" :options="attributes.unit_select_list" id="unit"
                                    placeholder="Select unit ..." @input="onChangeOperation">
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-3 col-xx-5 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.production_date"
                                    class="form-control" @input="onChangeOperation" id="incentive-date" required>
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 col-xx-3 pb-0 pl-0">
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
                        <div v-if="!isMobile" class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                  <thead>
                                    <tr class="bg-primary sticky-top">
                                        
                                        <th width="12%" class="text-center bg-custom">
                                            Style
                                            <br>Order no
                                        </th>
                                        <th nowrap class="text-center bg-custom">
                                            Color, PO <br>
                                            Name(Qty)
                                        </th>
                                        <th class="text-center bg-custom">Cutting Qty</th>
                                        <th class="text-center bg-custom">Sewing Qty</th>
                                        <th class="text-center bg-custom">Wash Send</th>
                                        <th class="text-center bg-custom">Wash Receive</th>
                                        <th class="text-center bg-custom">Finish Qty</th>
                                        <th class="text-center bg-custom">Packing Qty</th>
                                        <th class="text-center bg-custom">Ship Qty</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    
                                    <tr v-for="(item, index) in result_data" :key="index" :class="item.dirty?'table-warning':''">
                                        
                                        <td nowrap class="bg-custom">
                                            <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a>
                                            <br>
                                            {{ item.os_order_code }}({{ item.type }})
                                        </td>
                                        <td class="bg-custom">
                                            <span class="nowrap">
                                                <!-- {{
                                                  (attributes.color_list[item.clr_id] || '').length >= 10
                                                    ? (attributes.color_list[item.clr_id] || '').substring(0, 10) + '..'
                                                    : attributes.color_list[item.clr_id]
                                                }} -->
                                                {{ item.clr_id }}
                                                ({{ item.clr_qty }})
                                              </span>
                                              <br>
                                              <span class="text-success">{{ item.po_no }}</span>
                                              
                                              <p class="nowrap">{{ item.odd }}</p>
                                        </td>
                                        <td>
                                            <div v-if="['C', 'C2P', 'C2S'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.cutting_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_cutting }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                        <td>
                                            <div v-if="['S', 'C2P', 'C2S'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.sewing_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_sewing }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                        <td>
                                            <div v-if="['S', 'W', 'C2P', 'C2S'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.wash_send" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_wash_send }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                        <td>
                                            <div v-if="['W', 'F', 'C2P', 'F2P'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.wash_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_wash_prod }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                        <td>
                                            <div v-if="['F', 'C2P', 'F2P'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.finish_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_finish }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                        <td>
                                            <div  v-if="['P', 'C2P', 'F2P'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.packing_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_packing }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                        <td>
                                            <div  v-if="['P', 'C2P', 'F2P'].includes(item.type)" class="input-group mb-3 input-group-adjust">
                                              <input @input="markDirty(item)" v-model="item.ship_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text fwb">{{ item.total_ship }}</span>
                                            </div>
                                            <span class='text-center' v-else>-</span>
                                        </td>
                                    </tr>
                                    <tr v-if="result_data.length === 0">
                                      <td colspan="10"><h4 class="text-center">No records found.</h4></td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                            
                        </div>
                        <div v-if="isMobile" class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                  <thead>
                                    <tr class="bg-primary sticky-top">
                                        
                                        <th width="12%" class="text-center bg-custom">
                                            Style <br>
                                            Order
                                        </th>
                                        <th nowrap class="text-center bg-custom">
                                            Color, PO <br>
                                            Name(Qty)
                                        </th>
                                        <th class="text-center bg-custom">Cutting</th>
                                        <th class="text-center bg-custom">Sewing</th>
                                        <th class="text-center bg-custom">Finish</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    
                                    <tr v-for="(item, index) in result_data" :key="index" @click="onClickModalProd(item)">
                                        <td class="bg-custom">
                                            <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a>
                                            {{ item.os_order_code }}({{ item.type }})
                                        </td>
                                        <td class="bg-custom">
                                            <span class="nowrap">
                                                <!-- {{
                                                  (attributes.color_list[item.clr_id] || '').length >= 10
                                                    ? (attributes.color_list[item.clr_id] || '').substring(0, 10) + '..'
                                                    : attributes.color_list[item.clr_id]
                                                }} -->
                                                {{ item.clr_id }}
                                              </span>
                                              <br>
                                              <span class="text-success">{{ item.po_no }}</span>
                                              ({{ item.clr_qty }})
                                              <p class="nowrap">{{ item.odd }}</p>
                                        </td>
                                        <td class='text-center'>
                                            <span class="nowrap">{{ item.cutting_qty }} | {{ item.total_cutting}}</span>
                                        </td>
                                        <td class='text-center'>
                                            <span class="nowrap">{{ item.sewing_qty }} | {{ item.total_sewing }}</span>
                                        </td>
                                        
                                        <td class='text-center'>
                                            <span class="nowrap">{{ item.finish_qty }} | {{ item.total_finish }}</span>
                                        </td>
                                    </tr>
                                    <tr v-if="result_data.length === 0">
                                      <td colspan="5"><h4 class="text-center">No records found.</h4></td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="!isMobile" class="panel-footer">
                    <div class="action_but_section pb-2">
                        <div v-if="result_data.length > 0">
                            <button type="button" class="btn btn-outline-primary pull-right" @click="saveProd">
                                <i class="fa fa-save"></i> Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal for mobile prod entry -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Production Entry - {{ fields.production_date }}</h5>
                            </div>
                            
                            <!-- <div class="col-md-4 d-flex justify-content-end">
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div> -->
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400 modal-content-result" id="content-result-common">
                            <div class="panel">
                                <div class="panel-body pl-0 pr-0 pt-0">
                                    <h5 class="text-left">Style: {{ prod_entry.style }}, &nbsp; Qty: {{ prod_entry.clr_qty }}</h5>
                                    <h5 class="text-left">
                                        Color: 
                                        {{ prod_entry.clr_id }}
                                        <!-- {{ (attributes.color_list[prod_entry.clr_id] || '') }} -->
                                    </h5>
                                    <h5 class="text-left">PO: {{ prod_entry.po_no }}</h5>
                                    <div class="table-responsive" >
                                        <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                            <tbody>
                                                <tr :class="prod_entry.dirty?'table-warning':''">
                                                    <td colspan="2">
                                                        <p class="text-center">{{ prod_entry.dirty?'Modified':'No change' }}</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Cutting</th>
                                                    <td>
                                                        <div v-if="['C', 'C2P', 'C2S'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.cutting_qty" type="number" class="form-control entry-control" @click="(e) => e.target.select()"  @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_cutting }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Sewing </th>
                                                    <td>
                                                        <div v-if="['S', 'C2P', 'C2S'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.sewing_qty" type="number" class="form-control entry-control" @click="(e) => e.target.select()" @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_sewing }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Wash Send </th>
                                                    <td>
                                                        <div v-if="['S', 'W', 'C2P', 'C2S'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.wash_send" type="number" class="form-control entry-control" @click="(e) => e.target.select()" @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_wash_send }}</span>
                                                        </div>
                                                        <span class='text-center' v-else>-</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Wash Receive </th>
                                                    <td>
                                                        <div v-if="['W', 'F', 'C2P', 'F2P'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.wash_qty" type="number" class="form-control entry-control" @click="(e) => e.target.select()" @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_wash_prod }}</span>
                                                        </div>
                                                        <span class='text-center' v-else>-</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Finish </th>
                                                    <td>
                                                        <div v-if="['F', 'C2P', 'F2P'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.finish_qty" type="number" class="form-control entry-control" @click="(e) => e.target.select()" @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_finish }}</span>
                                                        </div>
                                                        <span class='text-center' v-else>-</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Packing </th>
                                                    <td>
                                                        <div v-if="['P', 'C2P', 'F2P'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.packing_qty" type="number" class="form-control entry-control" @click="(e) => e.target.select()" @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_packing }}</span>
                                                        </div>
                                                        <span class='text-center' v-else>-</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="" class="modal-th"> Ship </th>
                                                    <td>
                                                        <div v-if="['P', 'C2P', 'F2P'].includes(prod_entry.type)" class="input-group">
                                                          <input v-model="prod_entry.ship_qty" type="number" class="form-control entry-control" @click="(e) => e.target.select()" @input="markDirty(prod_entry)">
                                                          <span class="input-group-text fwb">{{ prod_entry.total_ship }}</span>
                                                        </div>
                                                        <span class='text-center' v-else>-</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="border:0" class="modal-th">&nbsp; </th>
                                                    <td style="border:0">
                                                        <button v-if="prod_entry.dirty" type="button" class="btn btn-outline-primary pull-right" @click="saveProd">
                                                            <i class="fa fa-save"></i> Save
                                                        </button>
                                                    </td>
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
            isMobile: window.innerWidth < 768,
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
            prod_entry: {}
        };
    },
    computed: {
        // 
    },
    created() {
        var now = moment(new Date());
        // this.fields.production_date = moment(now).format('YYYY-MM-DD');
        this.fields.production_date = null;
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
        handleResize() {
            this.isMobile = window.innerWidth < 768;
        },
        
        dailyProductionLoad() {
            let flag = 0;
            let self = this;
            if (this.fields.unit_id === null) {
                flag = 1;
            }
            if (this.fields.production_date === null) {
                flag = 1;
            }
            if (flag === 0) {
                this.result_data = [];
                this.loader = true;
                this.resultLoader = true;
                axios.get(this.base_url + '/os-daily-production-entry', {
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
        
        onChangeOperation() {
            this.resultLoader = false;
        },
        onClickModalProd(item) {
            this.prod_entry = item;
            $("#right_modal_common").modal('show');
        },
        markDirty(row) {
            row.dirty = true;
        },
        async saveProd() {
            $('.app-loader').show();
            // send only modified rows
            const changedRows = this.result_data.filter(r => r.dirty);
            if (changedRows.length === 0) {
                $('.app-loader').hide();
                $.notify("No changes to save", "warning");
                return;
            }
            await axios.post(this.base_url + '/os-daily-production-save', { data: changedRows, input: this.fields })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === 'success') {
                        $("#right_modal_common").modal('hide');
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
    },
    mounted() {
        window.addEventListener("resize", this.handleResize);
    }
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>
<style scoped>
    .entry-control {
        height: 40px;
        line-height: 40px;
    }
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
    }
    .input-group-adjust{
        width: auto;
    }
    @media (max-width: 479px) {
        .right-modal-width {
            width: 93% !important;
        }
        .input-group-adjust{
            width: 105px;
        }
        .col-xx-6 {
            position: relative;
            width: 50%;
            float: left;
        }
        .col-xx-4 {
            position: relative;
            width: 33.33%;
            float: left;
        }
        .col-xx-5 {
            position: relative;
            width: 41.66%;
            float: left;
        }
        .col-xx-3 {
            position: relative;
            width: 16.66%;
            float: left;
        }
        .input-group input{
            border-radius: 0;
        }
        .entry-control {
            height: 35px;
            line-height: 35px;
        }
        .bg-custom {
            font-size: 12px;
        }
    }
    .modal-th{
        width: 120px;
        padding: 10px;
        font-size: 12px;
    }
</style>
