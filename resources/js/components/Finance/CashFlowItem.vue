<template>
    <div>
        <div class="card">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> Cash Flow Items</h3>
                <div class="card-tool">
                    <button class="btn btn-primary" @click="create_new('', '')">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row" v-if="pageLoader">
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
                <div class="row" v-else>
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-aliceblue">
                                    <th class="py-1">Item Head</th>
                                    <th class="py-1">Code</th>
                                    <th class="py-1">Status</th>
                                    <th class="py-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(item, s) in rspData">
                                    <!-- Section Row -->
                                    <tr :key="'section-'+s">
                                        <td colspan="4" class="font-weight-bold">
                                            {{ item.section }}
                                            <a class="text-primary ml-3" @click="create_new(item.section, '')"> Create New Item</a>
                                        </td>
                                    </tr>
                                    <!-- Items Row -->
                                    <tr v-for="(dt, i) in Object.values(item.items)" :key="i">
                                        <td class="py-1">{{ dt.item_head }}</td>
                                        <td class="py-1 text-center">{{ dt.coa_code }}</td>
                                        <td class="py-1 text-center">
                                            {{ dt.status == 1 ? 'Active' : 'Not Active' }}
                                        </td>
                                        <td class="py-1 text-center">
                                            <a class="btn btn-primary btn-sm" @click="create_new('', dt)">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a class="btn btn-danger btn-sm" @click="do_trash(dt.id)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div
            v-if="createModal"
            id="right_modal_item_2"
            role="dialog"
            aria-labelledby="right_modal_item_2"
            class="modal right fade show"
            aria-modal="true"
            style="display: block; background: rgba(0, 0, 0, 0.5);"
        >
            <div class="modal-dialog modal-xl right-modal-width" role="document" style="width: 45% !important">
                <div class="modal-content">
                    <div class="modal-header align-items-center">
                        <h5 class="modal-title capitalize" id="modal-title-right">
                        <i class="fa fa-edit"></i> Create Cash Flow Items
                        </h5>
                        <a @click="createModal = false">
                        <i class="fa fa-times-circle text-danger fa-2x"></i>
                        </a>
                    </div>
                    <div class="modal-body pt-0">
                        <div class="modal-content-result content-result" id="body_result_section">
                            <div class="row" v-if="createModalLoader">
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
                            <template v-else>
                                <div class="row mt-4">                                    
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label">
                                            <input v-model="fields.section" class="form-control">
                                            <label>Section</label>
                                        </div>
                                    </div>                                    
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label">
                                            <label>Item Head</label>
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="fields.item_head"
                                            />
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <label>Projection for {{ attrs.projection_1 }}</label>
                                            <input
                                                class="form-control"
                                                type="number"
                                                v-model="fields.projection_1"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <label>Projection for {{ attrs.projection_2 }}</label>
                                            <input
                                                class="form-control"
                                                type="number"
                                                v-model="fields.projection_2"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <label>Projection for {{ attrs.projection_3 }}</label>
                                            <input
                                                class="form-control"
                                                type="number"
                                                v-model="fields.projection_3"
                                            />
                                        </div>
                                    </div> -->
                                </div>
                                <template>
                                    <div class="row mb-2" v-for="(dt, i) in multipleCoas" :key="i">
                                        <div class="col-md-7">
                                            <div class="form-group has-float-label mb-1">
                                                <v-select
                                                    :options="attrs.coa_ids"
                                                    label="name"
                                                    placeholder="Select Please"
                                                    :reduce="(coa) => coa.id"
                                                    v-model="dt.coa_id"
                                                ></v-select>
                                                <label>Ledger Code</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-float-label mb-1">
                                                <v-select
                                                    :options="types"
                                                    label="label"
                                                    placeholder="Select Please"
                                                    :reduce="(tp) => tp.key"
                                                    v-model="dt.dr_cr"
                                                ></v-select>
                                                <label>Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pl-0">
                                            <button class="btn btn-danger btn-sm" @click="removeCoas(i)" v-if="parseFloat(multipleCoas.length) > 1">
                                                <i class="fa fa-times-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-lg-12">
                                            <a class="text-primary" @click="moreCoas">
                                                <i class="fa fa-plus-circle"></i> Add More Ledger
                                            </a>
                                        </div>
                                    </div>

                                    <div class="row mb-2" v-for="(dt, i) in projections" :key="i">
                                        <div class="col-md-7">
                                            <div class="form-group has-float-label mb-1">
                                                <input 
                                                    type="month" class="form-control"
                                                    v-model="dt.month">
                                                <label>Month</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-float-label mb-1">
                                                <input 
                                                    type="number" class="form-control"
                                                    v-model="dt.amount">
                                                <label>Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pl-0">
                                            <button class="btn btn-danger btn-sm" @click="removeMonth(i)" v-if="parseFloat(projections.length) > 1">
                                                <i class="fa fa-times-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-lg-12">
                                            <a class="text-primary" @click="moreMonth">
                                                <i class="fa fa-plus-circle"></i> Add More Month
                                            </a>
                                        </div>
                                    </div>
                                </template>
                                <div class="row">
                                    <div class="col-md-12">
                                        <button
                                            class="btn btn-primary btn-sm btn-block"
                                            :disabled="dataSubmitLoader"
                                            @click="dataSubmit"
                                        >
                                            <i class="fa fa-spin fa-spinner" v-if="dataSubmitLoader"></i>
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "CashFlowItem",
    props: ['attrs'],
    data() {
        return {
            pageLoader: false,
            createModal: false,
            createModalLoader: false,
            dataSubmitLoader: false,
            rspData: [],
            types: [
                {label : 'Debit', key: 'Dr'},
                {label : 'Credit', key: 'Cr'}
            ],
            multipleCoas: [
                {coa_id: '', dr_cr: ''}
            ],
            projections: [
                {month: '', amount: ''}
            ],
            fields: {
                coa_id: [],
                section: '',
                item_head: '',
                status: '',
                projections: [],
                projection_1: '',
                projection_2: '',
                projection_3: '',
            },
            filter: {
                section: ''
            }
        }
    },
    created() {
        this.getData();
    },
    methods:{
        moreCoas(){
            this.multipleCoas.push(
                {coa_id: '', dr_cr: ''}
            );
        },
        removeCoas(index) {
            this.multipleCoas.splice(index, 1);
        },
        moreMonth(){
            this.projections.push(
                {month: '', amount: ''}
            );
        },
        removeMonth(index) {
            this.projections.splice(index, 1);
        },
        async create_new(section = null, dt = null) {
            console.log(dt);
            this.createModal = true;
            if(dt){
                this.multipleCoas = dt.coa_id.map(el => ({
                    coa_id: el.coa_id,
                    dr_cr: el.dr_cr
                })); 
                
                this.projections = dt.projections.map(el => ({
                    month: el.month,
                    amount: el.amount
                })); 
            } else {
                this.multipleCoas = [
                    {coa_id: '', dr_cr: ''}
                ];

                this.projections = [
                    {month: '', amount: ''}
                ];
            }
            this.fields = {
                id: dt ? dt.id : '',
                coa_id: [],
                section: section ? section : (dt ? dt.section : ''),
                item_head: dt ? dt.item_head : '',
                status: dt ? dt.status : '',
                projections: [],
                projection_1: dt ? dt.projection_1 : '',
                projection_2: dt ? dt.projection_2 : '',
                projection_3: dt ? dt.projection_3 : '',
            };
            console.log(this.fields);
        },
        do_trash(id){
            let conf = confirm('Are you sure to trash the record?');
            if(conf === false){
                return;
            }
            axios.get('/accounting/cash-flow-item-trash/'+id)
            .then(rsp => {
                this.getData();
            })
            .catch((error) => {
                console.log(error);
            });
        },
        getData(){
            this.pageLoader = true;
            axios.get('/accounting/cash-flow-item-data', {
                params: {
                    section: this.filter.section,
                }
            })
            .then(rsp => {
                this.rspData = rsp.data;
                this.pageLoader = false;
                console.log(this.rspData);
            })
            .catch((error) => {
                console.log(error);
            });
        },
        dataSubmit(){
            this.dataSubmitLoader = true;
            this.fields.coa_id = this.multipleCoas;
            this.fields.projections = this.projections;
            axios.post('/accounting/cash-flow-item-store', this.fields)
            .then(rsp => {
                console.log(rsp);                
                this.createModal = this.dataSubmitLoader = false;
                this.fields = {
                    coa_id: [],
                    section: '',
                    item_head: '',
                    status: ''
                };
                this.getData();
            })
            .catch((error) => {
                console.log(error);
            });
        }
    }
}
</script>