<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <p class="accordion-title"> 
                        <div class="row">
                            <div class="col pb-0">
                                <span class="header-title" > Daily Production </span>
                            </div>
                            <div class="col pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.unit_id" label="hr_unit_short_name" :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id" :filterable="false" :options="attributes.units" @input="onSearch" id="unit" placeholder="Type to search unit ...">
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div>
                            <div class="col pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.opr_id" label="opr_name" :reduce="opr_name => opr_name.opr_id" :filterable="false" :options="attributes.operation_types" @input="onSearch" id="operation-type" placeholder="Type to search operation ...">
                                    </v-select>
                                    <label for="operation-type"> Operation Type</label>
                                </div>
                            </div>
                            <div class="col pb-0">
                                <div class="form-group d-flex my-auto pt-2">
                                    <label>Status : </label>
                                    <div class="ml-3">
                                        <div class="form-check form-check-inline">
                                            <input v-model="fields.status" @input="onSearch" class="form-check-input" type="radio" id="in" value="In" :disabled="in_disable">
                                            <label class="form-check-label">In</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input v-model="fields.status" @input="onSearch" class="form-check-input" type="radio" id="out" value="Out">
                                            <label class="form-check-label">Out</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col pb-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" @input="onSearch" v-model="fields.production_date" class="form-control" id="incentive-date" required>
                                    <label for="incentive-date">Production Date</label>
                                </div>
                            </div>
                            <div class="col pb-0"></div>
                       </div>
                    </p>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.opr_id === null || fields.unit_id === null">
                            <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                            <h4 v-else-if="fields.opr_id === null" class="text-center text-red">Please Select Operation Type</h4>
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
                            <div v-else class="cost_making">
                                <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                    <thead>
                                        <tr>
                                            <th style="vertical-align: middle;" width="10%">Style</th>
                                            <th style="vertical-align: middle;" width="10%">Order No</th>
                                            <th style="vertical-align: middle;" width="10%">PO No</th>
                                            <th style="vertical-align: middle;" width="10%">Color Code</th>
                                            <th style="vertical-align: middle;" width="10%">Color Qty</th>
                                            <th style="vertical-align: middle;" width="10%">Production IN Qty</th>
                                            <th style="vertical-align: middle;" width="10%">Production OUT Qty</th>
                                            <!-- <th style="vertical-align: middle;" width="10%">Remain Qty</th> -->
                                        </tr>
                                    </thead>
                                    
                                    <template v-for="production in result_data">
                                        <tbody class="auto_fixed_sec">
                                            <tr class="type-active">
                                                <td colspan="2"> 
                                                    <h4 class="capilize">Floor: {{ production.floor_name }} - Line:  {{ production.line_name }}</h4> 
                                                </td>
                                                <td colspan="3">
                                                    <div class="add_item_new">
                                                        <button class="btn btn-sm btn-outline-success" @click="addItem('fabric')"><i class="ace-icon fa fa-plus f-16"></i> Add New PO</button>
                                                    </div>
                                                </td>
                                                <td colspan="2" class="text-left fwb">Line Target: {{ production.target_qty }}</td>
                                            </tr>
                                        </tbody>
                                        <tbody>
                                            <tr v-for="target in production.productions" class="type-active">
                                               <td>{{ target.stl_no }}</td> 
                                               <td>{{ target.order_code }}</td> 
                                               <td>{{ target.po_no }}</td> 
                                               <td>{{ target.clr_id }}</td> 
                                               <td>{{ target.clr_qty }}</td> 
                                               <td>
                                                    <input type="number" v-model="target.prod_qty" class="form-control" step="any" >
                                               </td> 
                                               <td>
                                                    <input type="number" v-model="target.prod_qty" class="form-control" step="any" >
                                               </td>
                                               <!-- <td>{{ (parseInt(target.clr_qty) - parseInt(target.prod_qty)) }}</td>  -->
                                            </tr>
                                            <!-- <tr v-else>
                                                <td colspan="7"> <h5 class="text-center">No Data Found!</h5></td>
                                            </tr> -->
                                        </tbody>
                                    </template>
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

export default {
    name: "DailyProductionManage",
    props: ['attributes'],
    data() {
        return {
            url: window.location.origin,
            loading: false,
            fields:{
                unit_id: null,
                opr_id: null,
                status: 'In',
                production_date: ''
            },
            in_disable: false,
            out_disable: false,
            result_data: []
        }
    },
    created(){
        this.fields.production_date = this.attributes.current_date;
    },
    methods:{
        onLoad(){
            this.fields.status = 'In';
            this.in_disable = false;
            this.out_disable = false;
        },
        onSearch(){
            this.onLoad();
            if(this.fields.opr_id !== null){
                if(this.fields.opr_id === '1'){
                    this.fields.status = 'Out';
                    this.in_disable = true;
                }
                this.dailyProductionLoad();
            }
        },
        dailyProductionLoad(){
            let flag = 0;
            if(this.fields.unit_id === null){
                flag = 1;
            }
            if(this.fields.opr_id === null){
                flag = 1;
            }
            if(this.fields.production_date === null){
                flag = 1;
            }
            if(flag === 0){
                this.result_data = [];
                this.loading = true;
                axios.get(this.url+'/production-tracking/daily-production/create', {
                    params: this.fields
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.result_data = response.data.value;
                        this.loading = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                });
            }else{
                $.notify('Please select required fields', 'error');
            }
            
        }
    }
}
</script>
<style scoped>
    .table-quick thead tr th {
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .auto_fixed_sec{
        position: sticky;
        top: 45px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        background: #f9f9f9;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .cost_making{
        height: calc(100vh - 305px);
        overflow: auto;
    }
</style>

