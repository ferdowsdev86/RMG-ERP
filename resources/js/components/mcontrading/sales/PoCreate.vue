<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            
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
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.po_date"
                                    class="form-control" id="po-date" required>
                                <label for="po-date">PO Date</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="panel panel-info">
                <div class="panel-body p-1" style="min-height:250px;" >
                    <div class="row mx-1" style="overflow-x:scroll;">
                        <div class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                  <thead>
                                    <tr class="bg-primary sticky-top">
                                        
                                        <th width="12%" class="text-center bg-custom">
                                            Style <br>
                                            Order no
                                        </th>
                                        <th nowrap class="text-center bg-custom">
                                            Color Name <br>
                                            Color Qty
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
                                    
                                    <tr v-for="(item, index) in result_data" :key="index">
                                        
                                        <td class="bg-custom">
                                            <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a> <br>
                                            {{ item.mr_order_code }}
                                        </td>
                                        <td class="bg-custom">
                                            <span class="nowrap">
                                                {{
                                                  (attributes.color_list[item.clr_id] || '').length >= 10
                                                    ? (attributes.color_list[item.clr_id] || '').substring(0, 10) + '..'
                                                    : attributes.color_list[item.clr_id]
                                                }}
                                              </span>
                                              <br>
                                              {{ item.clr_qty }}
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.cutting_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_cutting }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.sewing_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_sewing }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.wash_send" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_wash_send }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.wash_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_wash_prod }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.finish_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_finish }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.packing_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_packing }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.ship_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_ship }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="result_data.length === 0">
                                      <td colspan="10"><h4 class="text-center">No records found, please add a new one.</h4></td>
                                    </tr>
                                  </tbody>
                                </table>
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
            </div> -->
            
        </div>
    </div>
</template>
<script>
import moment from 'moment'

export default {
    name: "MconPoCreate",
    components: {
        //
    },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            resultLoader: false,
            loader: false,
            fields: {
                unit_id:null,
                opr_id:null,
                po_date:null,
            },
        };
    },
    computed: {
        // 
    },
    created() {
        var now = moment(new Date());
        this.fields.po_date = moment(now).format('YYYY-MM-DD');
    },
    methods: {
        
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
    }
    
</style>
