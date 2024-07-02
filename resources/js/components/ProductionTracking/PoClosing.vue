<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="accordion-title">
                        <div class="row">
                            <div class="col-2 pb-0 pr-0">
                                <span class="header-title"> PO Closing </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.unit_id" label="label"
                                        :reduce="unit => unit.value"
                                        :filterable="false" :options="attributes.units" id="unit"
                                        @input="fields.page = 1"
                                        placeholder="Type to search unit ...">
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.buyer_id" label="label"
                                        :reduce="buyer => buyer.value"
                                        :filterable="false" :options="attributes.buyers" id="buyer"
                                        @input="fields.page = 1"
                                        placeholder="Type to search buyer ...">
                                    </v-select>
                                    <label for="buyer"> Buyer</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="text" class="form-control" id="po" v-model="fields.po_no" @input="fields.page = 1">
                                    <!-- <v-select v-model="fields.po_id" label="po_no"
                                        :reduce="po => po.po_id"
                                        :filterable="false" :options="pos" id="po"
                                        placeholder="Type to search po ...">
                                    </v-select> -->
                                    <label for="po"> PO</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="date" class="form-control" id="exfty" v-model="fields.ex_fty_from" @input="fields.page = 1">
                                    <label for="exfty"> Ex Factory (From)</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="date" class="form-control" id="exfty" v-model="fields.ex_fty_to" @input="fields.page = 1">
                                    <label for="exfty"> Ex Factory (To)</label>
                                </div>
                            </div>
                            <div class="col-1 pb-0">
                                <div class="custom-control custom-switch custom-switch-text custom-switch-color custom-control-inline">
                                    <div class="custom-switch-inner">
                                        <input type="checkbox" class="custom-control-input bg-success" v-model="fields.is_closed" id="isClose" checked="" @input="fields.page = 1">
                                        <label class="custom-control-label" for="isClose" data-on-label="Open" data-off-label="Close">
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-1 pb-0">
                                <button type="button" class="btn btn-sm btn-success" @click="getPo">PO List</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-head"></div>
                    <div class="panel-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>Serial</th>
                                    <th>Order</th>
                                    <th>Unit</th>
                                    <th>Buyer</th>
                                    <th>Style</th>
                                    <th>PO</th>
                                    <th>Color</th>
                                    <th>Country</th>
                                    <th>Ex Fty</th>
                                    <th>Closing Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <div class="animationLoading">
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
                                </template>
                                <template v-else>
                                    <template v-if="data.length > 0">
                                        <tr v-for="(d, k) in data" :key="k">
                                            <td>
                                                <input type="checkbox" v-model="d.is_closed" />
                                            </td>
                                            <td>{{ d.serial }}</td>
                                            <td>{{ d.order_code }}</td>
                                            <td>{{ d.unit }}</td>
                                            <td>{{ d.buyer }}</td>
                                            <td>{{ d.stl_no }}</td>
                                            <td>{{ d.po_no }}</td>
                                            <td>{{ d.color }}</td>
                                            <td>{{ d.country }}</td>
                                            <td>{{ d.po_ex_fty }}</td>
                                            <td>
                                                <template v-if="d.is_closed == false">
                                                    {{ d.closing_date ?? '-' }}
                                                </template>
                                                <template v-else>
                                                    <input type="date" name="closing_date" v-model="d.closing_date">
                                                </template>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="11" class="text-center">No record found!</td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                        <template v-if="closed.length > 0">
                            <button type="button" class="btn btn-sm btn-success pull-right" @click="save()">Save</button>
                        </template>
                        <pagination v-if="data.length > 0" v-model="fields.page" :records="meta.total" :per-page="meta.per_page" @paginate="getPo"/>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import axios from 'axios';
import Pagination from 'vue-pagination-2';
export default {
    name: "POClosing",
    props: ['attributes'],
    components: { Pagination },
    data() {
        return {
            url: window.location.origin,
            fields: {
                unit_id: null,
                po_no: null,
                buyer_id: null,
                ex_fty_from: null,
                ex_fty_to: null,
                is_closed: false,
                page: 1,
            },
            data: [],
            links: {},
            meta: {},
            loading: false,
        }
    },
    computed: {
        closed() {
            let closed = [];
            this.data.map(d => { 
                // if (d.is_closed == true) {
                    closed.push({
                        po_id: d.po_id,
                        is_closed: d.is_closed,
                        closing_date: d.closing_date
                    })
                // }
            })

            return closed;
        }
    },
    methods: {
        async getPo() {
            this.loading = true;
            await axios.get('po-closing/list', {
                params: Object.assign(this.fields)
            })
            .then(res => {
                let data = res.data.data;
                // data.map(function (d) {
                //     if (d.is_closed == true) {
                //         this.closed.push(d.po_id);
                //     }
                // });
                this.data = data;
                this.links = res.data.links;
                this.meta = res.data.meta
                this.loading = false;
            })
            .catch(err => {
                console.log(err)
                this.loading = false;
            })
        },

        async save() {
            this.loading = true;

            await axios.post('po-closing', {
                po_ids: this.closed
            })
            .then(res => {
                if (res.status == 200) {
                    $.notify(res.data.message, 'success');
                    
                    this.getPo();
                }
            })
            .catch(err => {
                if (err && err.response && err.response.data && err.response.data.message) {
                    $.notify(err.response.data.message, 'error');
                    this.loading = false;
                }
            })
        }
    }
}
</script>
<style scoped>

.custom-control-label::before {
    height: 34px !important;
    top: 0px !important;
    width: 70px !important;
    border-radius: 20px;
}
.custom-control-label::after {
    width: 25px !important;
    height: 25px !important;
    border-radius: 20px !important;
    top: 4px !important;
    left: 13px !important;
}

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

