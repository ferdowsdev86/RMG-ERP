<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    
                    <div class="row mt-2">
                        <div class="col pb-0">
                            <span class="header-title"> Production State Journal </span>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                    :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id" :filterable="false"
                                    :options="attributes.units" id="unit"
                                    placeholder="Type to search unit ...">
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>
                        <!-- <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.opr_id" label="opr_name" :reduce="opr_name => opr_name.opr_id"
                                    :filterable="false" :options="attributes.operation_types"
                                    id="operation-type" placeholder="Type to search operation ...">
                                </v-select>
                                <label for="operation-type"> Operation Type</label>
                            </div>
                        </div> -->
                       
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.production_date"
                                    class="form-control" id="incentive-date" required>
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="gatherProductionFinancialData()"><i class="fa fa-search"></i> Generate</button>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <hr>
            <div class="accordion-details">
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
                                    
                                    <div class="iq-card iq-card-block iq-card-stretch iq-card-height iq-user-profile-block">
                                        <!---->
                                        <div class="card-body iq-card-body ">
                                            <!----><!---->
                                            <div class="user-details-block">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Operation</th>
                                                            <th>To</th>
                                                            <th class="text-right">Quantity</th>
                                                            <th class="text-right">Value</th>
                                                            <th class="text-right">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th>Cutting</th>
                                                            <th>Sewing</th>
                                                            <td class="text-right">{{ data.cutting ? data.cutting.prod_qty : 0 }}</td>
                                                            <td class="text-right">{{ currencyAsUsd(data.cutting ? data.cutting.cost : 0.0) }}</td>
                                                            <td class="text-right">
                                                                <button v-if="data.cutting && data.cutting.prod_qty > 0" type="button" class="btn btn-outline-primary pull-right" @click="generateJournal('cutting', data.cutting)"><i class="las la-plus-square"></i> Create Journal</button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th rowspan="2"> Sewing </th>
                                                            <th>Finishing</th>
                                                            <td class="text-right">
                                                                {{ data.sewing && data.sewing.details && data.sewing.details.nonwash && data.sewing.details.nonwash.prod_qty ? data.sewing.details.nonwash.prod_qty : 0 }}
                                                                <!-- <tbody class="pull-right">
                                                                    <tr>
                                                                        <th>{{ data.sewing && data.sewing.details && data.sewing.details.nonwash && data.sewing.details.nonwash.prod_qty ? data.sewing.details.nonwash.prod_qty : 0 }}</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>{{ data.sewing && data.sewing.details && data.sewing.details.wash && data.sewing.details.wash.prod_qty ? data.sewing.details.wash.prod_qty : 0 }}</th>
                                                                    </tr>
                                                                </tbody> -->
                                                                
                                                            </td>
                                                            <td class="text-right">
                                                                {{ currencyAsUsd(data.sewing && data.sewing.details && data.sewing.details.nonwash && data.sewing.details.nonwash.cost ? data.sewing.details.nonwash.cost : 0.0) }}
                                                                <!-- <tbody class="pull-right">
                                                                    <tr>
                                                                        <th>{{ data.sewing && data.sewing.details && data.sewing.details.nonwash && data.sewing.details.nonwash.cost ? data.sewing.details.nonwash.cost : 0.0 }}</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>{{ data.sewing && data.sewing.details && data.sewing.details.wash && data.sewing.details.wash.cost ? data.sewing.details.wash.cost : 0.0 }}</th>
                                                                    </tr> 
                                                                </tbody> -->
                                                            </td>
                                                            <td rowspan="2" class="text-right">
                                                                <button v-if="data.sewing && data.sewing.prod_qty > 0" type="button" class="btn btn-outline-primary pull-right" @click="generateJournal('sewing', data.sewing)"><i class="las la-plus-square"></i> Create Journal</button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Wash</th>
                                                            <td class="text-right">{{ data.sewing && data.sewing.details && data.sewing.details.wash && data.sewing.details.wash.prod_qty ? data.sewing.details.wash.prod_qty : 0 }}</td>
                                                            <td class="text-right">{{ currencyAsUsd(data.sewing && data.sewing.details && data.sewing.details.wash && data.sewing.details.wash.cost ? data.sewing.details.wash.cost : 0.0) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Wash</th>
                                                            <th>Finishing</th>
                                                            <td class="text-right">{{ data.wash ? data.wash.prod_qty : 0 }}</td>
                                                            <td class="text-right">{{ currencyAsUsd(data.wash ? data.wash.cost : 0.0) }}</td>
                                                            <td class="text-right">
                                                                <button v-if="data.wash && data.wash.prod_qty > 0" type="button" class="btn btn-outline-primary pull-right" @click="generateJournal('wash', data.wash)"><i class="las la-plus-square"></i> Create Journal</button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Finishing</th>
                                                            <th>Packing</th>
                                                            <td class="text-right">{{ data.finishing ? data.finishing.prod_qty : 0 }}</td>
                                                            <td class="text-right">{{ currencyAsUsd(data.finishing ? data.finishing.cost : 0.0) }}</td>
                                                            <td class="text-right">
                                                                <button v-if="data.finishing && data.finishing.prod_qty > 0" type="button" class="btn btn-outline-primary pull-right" @click="generateJournal('finishing', data.finishing)"><i class="las la-plus-square"></i> Create Journal</button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Packing</th>
                                                            <th>FOQ</th>
                                                            <td class="text-right">{{ data.packing ? data.packing.prod_qty : 0 }}</td>
                                                            <td class="text-right">{{ currencyAsUsd(data.packing ? data.packing.cost : 0.0) }}</td>
                                                            <td class="text-right">
                                                                <button v-if="data.packing && data.packing.prod_qty > 0" type="button" class="btn btn-outline-primary pull-right" @click="generateJournal('packing', data.packing)"><i class="las la-plus-square"></i> Create Journal</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <!-- <div class="text-center" style="width: 131px; margin: 0 auto;">
                                                    <button type="button" class="btn btn-outline-primary pull-right" @click="generateJournal">Create Journal</button>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <hr>
                                <!-- <div class="action_but_section">
                                    <div>
                                        <button type="button" class="btn btn-outline-primary pull-right" @click="generateJournal">
                                            <i class="fa fa-save"></i> Create Journal </button>
                                    </div>
                                </div> -->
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
    name: "ProductionStateJournal",
    props: ['attributes'],
    data() {
        return {
            url: window.location.origin,
            loading: false,
            fields: {
                unit_id: null,
                // opr_id: null,
                production_date: ''
            },
            data: {
                // prod_qty: 0,
                // cost: 0.00,
            },
        }
    },
    computed: {
        //
    },
    created() {
        this.fields.production_date = this.attributes.current_date;
    },
    methods: {
        currencyAsTaka(number) {
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'BDT', 
	currencySign: 'accounting' }).format(number);
        },
        currencyAsUsd(number) {
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', 
	currencySign: 'accounting' }).format(number);
        },
        gatherProductionFinancialData() {

            let self = this;
            
            this.loading = true;
            axios.post(this.url + '/production/production-state-journal/gather-production-financial-data', self.fields)
                .then(response => {
                    if (response.data.type === 'success') {
                        // this.result_data = response.data.value;
                        // console.log(response.data.value);
                        // console.log(this.result_data, 'result_data');
                        this.loading = false;
                        this.data = response.data.value;
                        // this.loadDisable();
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                });
        },
       
        generateJournal(opr, oprData) {
            console.log(oprData);
            this.loading = true;
            axios.post(this.url + '/production/production-state-journal/generate-journal', {
                ...this.fields, 
                // ...{data: this.data}, 
                ...{'operation': opr, 'operation_data': oprData}})
                .then(response => {
                    
                    if (response.data.success == true) {
                        this.loading = false;
                        $.notify(response.data.message, 'success');
                        // this.dailyProductionLoad();
                    }
                })
                .catch(error => {

                    this.loading = false;
                    console.log(error)
                });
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
    z-index: 1;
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

.flex-space-between > span {
    line-height: 31px;
}
</style>

