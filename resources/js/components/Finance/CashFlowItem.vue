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
            style="display: block; background: rgba(0, 0, 0, 0.5)"
        >
            <div class="modal-dialog modal-xl right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header align-items-center">
                        <h5 class="modal-title capitalize" id="modal-title-right">
                        <i class="fa fa-edit"></i> Create Voucher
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
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input v-model="fields.section" class="form-control">
                                            <label>Section</label>
                                        </div>
                                    </div>                                    
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <label>Item Head</label>
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="fields.item_head"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group has-float-label">
                                            <v-select multiple
                                                :options="attrs.coa_ids"
                                                label="name"
                                                placeholder="Select Please"
                                                :reduce="(coa) => coa.id"
                                                v-model="fields.coa_id"
                                            ></v-select>
                                            <label>Ledger Code</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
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
            fields: {
                coa_id: [],
                section: '',
                item_head: '',
                status: ''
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
        async create_new(section = null, dt = null) {
            console.log(dt);
            this.createModal = true;
            this.fields = {
                id: dt ? dt.id : '',
                coa_id: dt ? dt.coa_ids : [],
                section: section ? section : (dt ? dt.section : ''),
                item_head: dt ? dt.item_head : '',
                status: dt ? dt.status : ''
            };
            console.log(this.fields);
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