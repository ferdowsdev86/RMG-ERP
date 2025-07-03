<template>
    <div v-if="canAny(['CPM View', 'CPM Create', 'CPM Update'])">
        <button type="button" class="btn btn-sm btn-primary store_global_roll_btn" style="position: absolute; top: 22px; z-index: 99; left: 50%;" @click="modalVisible = true">Factory CPMs</button>
        <div id="roll-details-modal" v-if="modalVisible" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header pb-0">
                        <div class="row mb-1">
                            <div class="col-sm-3 p-1">
                                <h4 class="modal-title modal-roll-info text-primary">
                                    CPMs By Month
                                </h4>
                            </div>
                            <div class="col-sm-6 col-xx-5 p-1">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="month" name="month" id="plan_month_year" class="form-control" v-model="fields.month"> 
                                    <label for="plan_month_year">Production Month</label>
                                </div>
                            </div>
                            
                            <div class="col-sm-2 col-xx-6 p-1">
                                <a class="btn btn-sm btn-primary" @click="searchCPMs"><i class="fa fa-search"></i></a>&nbsp;
                                <button v-if="canAny('CPM Create')" type="button" @click="newForm" class="btn btn-info btn-sm pull-right" style="position: absolute; top: 4px; right: -50px;">Create New</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        
                        <div class="container-fluid1">
                            
                            <div class="row">
                                <div class="col-12 table-responsive" style="position: relative; background-color: white;">
                                    <table class="table table-bordered roll-details-table" style=" background-color: white;">
                                        <template v-if="!loading && data.length > 0">
                                            <thead>
                                                <tr>
                                                    <th class="table-details-dark">Unit</th>
                                                    <th class="table-details-dark">Year Month</th>
                                                    <th class="table-details-dark" style="min-width: 100px;">CPM</th>
                                                    <th class="table-details-dark">Acrion</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(d, k) in data" :key="`${k}_1`">
                                                    <td>
                                                        <template v-if="d.mode == 'create'">
                                                            <v-select v-model="d.unit_id" label="label"
                                                                :reduce="item => item.value" :filterable="true"
                                                                :options="[{'label': 'MBM', 'value': 1},{'label': 'CEIL', 'value': 2},{'label': 'AQL', 'value': 3}]" id="unit" placeholder="Type to search unit ...">
                                                            </v-select>
                                                        </template>
                                                        <template v-else>
                                                            {{ d.unit }}
                                                        </template>
                                                    </td>
                                                    <td>
                                                        <template v-if="d.mode == 'create'">
                                                            <input type="month" name="month" id="plan_month_year" class="form-control" v-model="d.year_month">
                                                        </template>
                                                        <template v-else>
                                                            {{ d.year_month }}
                                                        </template>
                                                        
                                                    </td>
                                                    <td style="min-width: 100px;">
                                                        <template v-if="d.mode == 'edit' || d.mode == 'create'">
                                                            <input type="text" v-model="d.cpm" class="form-control">
                                                        </template>
                                                        <template v-else>
                                                            {{ d.cpm }}
                                                        </template>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-info" v-if="d.mode=='display'" @click="enableEdit(d)">
                                                            <i class="las la-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-success" v-else @click="d.mode == 'edit' ? saveCpm(d): createCpm(d)">
                                                            <i class="las la-save"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            
                                        </template>
                                        <template v-else>
                                            <tbody>
                                                <tr>
                                                    <td colspan="24">
                                                        <div v-if="loading" class="animationLoading" style="width: 100%;">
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
                                                            <div class="alert bg-white alert-warning mt-2 mr-2 ml-2 mb-2" role="alert" style="border-radius: 4px; width: 100%;">
                                                                <div class="iq-alert-text text-center">No CPM Record found</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            
                                        </template>
                                    </table>

                                    <pagination v-if="this.data.length > 0" v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="searchCPMs"/>
                                    <button type="button" @click="closeModal" class="btn btn-danger btn-sm pull-right"><i class="fa fa-close"></i>Close</button>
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
    import { http } from '@/http';
    import Pagination from 'vue-pagination-2';

    export default {
        name: "CPM",
        components: { Pagination },
        data() {
            return {
                editMode: false,
                modalVisible: false,
                
                // rollDetails: null,
                data: [],
                links: {},
                meta: {
                    total: 0,
                    per_page: 10
                },
                page: 1,
                per_page: 10,
                loading: false,
                fields: {
                    month: null
                },
            }
        },
        watch: {
            'fields.month': function (p, n) {
                this.page = 1;
            }
        },
        mounted() {
            this.searchCPMs()
        },
        methods: {
            newForm() {
                this.data.unshift({
                    "mode": 'create',
                    "unit_id": null,
                    "year_month": null,
                    "cpm": null,
                })
            },
            enableEdit(cpm) {
                cpm.mode = 'edit';
            },
            async searchCPMs() {
                this.loading = true;
                
                await http.get(`ind_eng/cpms-list?page=${this.page}&per_page=${this.per_page}&year_month=${this.fields.month}`)
                            .then(res => {
                                this.loading = false;
                                this.data = res.data.data;
                                this.links = res.data.links;
                                let meta = res.data.meta;
                                meta.per_page = parseFloat(meta.per_page);
                                this.meta = meta;
                            })
                            .finally(() => {
                                this.loading = false;
                            });
            },

            async saveCpm(cpm) {
                await http.put(`ind_eng/cpms/${cpm.id}`, cpm)
                            .then(res => {
                                let idx = this.data.findIndex(d => d.id == cpm.id)
                                this.data[idx].mode = 'display'
                                $.notify("Updated successfully!", "success")
                            })
                            .catch(err => {
                                $.notify("Something went wrong!", "error")
                            });
            },

            async createCpm(cpm) {
                await http.post(`ind_eng/cpms`, cpm)
                            .then(res => {
                                let idx = this.data.findIndex(d => d.month_year == cpm.month_year && d.unit_id == cpm.unit_id)
                                this.data[idx].mode = 'display'
                                // this.data[0].mode = display,
                                this.data[idx].id = res.data.id
                                this.data[idx].unit = cpm.unit_id == 1 ? 'MBM' : cpm.unit_id == 2 ? 'CEIL' : cpm.unit_id == 3 ? 'AQL' : '-';
                                // cpm.mode = display;
                                $.notify("Created successfully!", "success")
                            })
                            .catch(err => {
                                $.notify("Something went wrong!", "error")
                            });
            },

            closeModal() {
                this.modalVisible = false;
                // this.roll_no = null;
                // this.rollDetails = null;
                // this.data = [];
                // this.links = {};
                // this.meta = {};
                this.loading = false;
            }
        }
    }
</script>
<style scoped>
    .table-details-dark{
        background: #6d859d;
        color: #fff;
        vertical-align: middle;
        padding: 5px;
        position: sticky;
        top: 0;
    }
    @media (max-width: 479px) {
        .col-xx-6 {
            position: relative;
            width: 50%;
            float: left;
        }
        .store_global_roll_btn{
            top: 61px;
            position: absolute;
            right: 10px;
        }
        .roll-details-table td {
            padding: 3px 3px;
        }
    }
    @media (max-width:767px) {
        .modal-roll-info{
            font-size:9px;
        }
    }
    @media(max-width:1399px) {
        .modal-roll-info{
            font-size:9px;
        }
    }
</style>