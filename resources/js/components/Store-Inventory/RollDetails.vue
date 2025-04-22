<template>
    <div>
        <button type="button" class="btn btn-sm btn-primary" @click="modalVisible = true">Roll Details</button>
        <div id="roll-details-modal" v-if="modalVisible" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="max-width: 1600px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Roll Details</h4>
                        <button type="button" @click="closeModal" class="btn btn-danger btn-sm pull-right" style="position: absolute; top: 15px; right: 28px;">Close</button>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid">
                        
                            <div class="row">
                                <div class="col-12" style="position: relative;">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <td colspan="22">
                                                    <input style="border-radius: 4px;" type="text" class="form-control my-2 text-center" placeholder="Roll No" @keyup.enter="searchRollDetails" v-model="roll_no">
                                                </td>
                                            </tr>
                                        </thead>
                                        <template v-if="data.length > 0">
                                            <thead>
                                                <tr>
                                                    <th>Unit</th>
                                                    <th style="min-width: 100px;">ERP Roll/ <code>Sup Roll.</code></th>
                                                    <th>Challan No./ <code>Gate In</code> / <span style="color: #020787;">Pkg.</span></th>
                                                    <!-- <th>Gate IN</th> -->
                                                    <!-- <th>Cuttable Width</th> -->
                                                    <th>Wdt./ <code>C. W.</code></th>
                                                    <th style="min-width: 140px;">Style/ <code>Article</code></th>
                                                    <th>Order</th>
                                                    <th style="min-width: 100px;">Color</th>
                                                    <th>Shade/ <code>SG#</code></th>
                                                    <th>Inv. Qty.</th>
                                                    <th>Rem. Qty.</th>
                                                    <th style="min-width: 100px;">Laysheet Rem. Qty.</th>
                                                    <th>Req. No.</th>
                                                    <th>Req. Date</th>
                                                    <th>Req. Type</th>
                                                    <th>Req.By</th>
                                                    <th>Iss. No.</th>
                                                    <th>Iss. Date</th>
                                                    <th>Iss. By</th>
                                                    <th>Roll Type</th>
                                                    <th>Laysheet</th>
                                                    <th>Stage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(d, k) in data" :key="`${k}_1`">
                                                    <td>{{ d.unit }}</td>
                                                    <td style="min-width: 100px;">
                                                        <span style="cursor: pointer;" @click="copyContent('roll_no', d)">{{ d.roll_no }} /</span>
                                                        <br />
                                                        <small style="cursor: pointer; color: #dd769a;" @click="copyContent('sup_roll_no', d)">{{ d.sup_roll_no }}</small>
                                                    </td>
                                                    <td>
                                                        <span style="cursor: pointer;" @click="copyContent('challan_no', d)">{{ d.challan_no }} /</span>
                                                        <br />
                                                        <small style="cursor: pointer; color: #dd769a;" @click="copyContent('gate_in_code', d)">{{ d.gate_in_code }}</small> / <small style="color: #020787; font-weight: 700;">{{ d.package }}</small>
                                                    </td>
                                                    <!-- <td></td> -->
                                                    <br>{{ d.act_width ?? d.inv_width }} / <br /> <small style="color: #dd769a;">{{ d.cutable_width }}</small></td>
                                                    <td style="min-width: 140px;"><span style="cursor: pointer;" @click="copyContent('style', d)">{{ d.style }}</span> <br /> <code>{{ d.article }}</code></td>
                                                    <td title="Gate in order to assigned order">
                                                        <span v-if="d.order == d.gi_order" style="cursor: pointer;" @click="copyContent('order', d)">{{ d.order }}</span>
                                                        <template v-else>
                                                            <span style="cursor: pointer;" @click="copyContent('gi_order', d)">{{ d.gi_order }}</span>
                                                            <i class="las la-arrow-right"></i>
                                                            <span style="cursor: pointer;" @click="copyContent('order', d)">{{ d.order }}</span>
                                                        </template>
                                                    </td>
                                                    <td style="min-width: 100px;" title="Gate in color to assigned color">
                                                        <!-- <span style="cursor: pointer;" @click="copyContent('after_color_grp', d)">{{ d.after_color_grp ?? '-' }}</span> -->
                                                        <span v-if="d.after_color_grp == d.gi_color" style="cursor: pointer;" @click="copyContent('after_color_grp', d)">{{ d.after_color_grp }}</span>
                                                        <template v-else>
                                                            <span style="cursor: pointer;" @click="copyContent('gi_color', d)">{{ d.gi_color }}</span>
                                                            <i class="las la-arrow-right"></i>
                                                            <span style="cursor: pointer;" @click="copyContent('after_color_grp', d)">{{ d.after_color_grp }}</span>
                                                        </template>
                                                    </td>
                                                    <td><span style="font-size: 24px;">{{ d.shade }}</span> / <br /> <code>{{ d.shrinkage_group }}</code></td>
                                                    <td>{{ d.inv_qty }}</td>
                                                    <td>{{ d.inv_remaining_qty }}</td>
                                                    <td>{{ d.laysheet_remaining_qty ?? '-' }}</td>
                                                
                                                    <td><span style="cursor: pointer;" @click="copyContent('requisition_no', d)">{{ d.requisition_no }}</span></td>
                                                    <td>{{ d.requisition_date }}</td>
                                                    <td>{{ d.requisition_type }}</td>
                                                    <td>{{ d.requisition_by }}</td>
                                                    <td><span style="cursor: pointer;" @click="copyContent('issue_no', d)">{{ d.issue_no }}</span></td>
                                                    <td>{{ d.issue_date }}</td>
                                                    <td>{{ d.issue_by }}</td>
                                                    <td>{{ d.roll_type_name }}</td>
                                                    <td>
                                                        <button v-if="d.lay_infos.length > 0" class="btn btn-info btn-sm" @click="layInfoDialog = true; layInfos = d.lay_infos">Details</button>
                                                    </td>
                                                    <td>
                                                        {{ d.roll_stage }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                            
                                        </template>
                                        <template v-else>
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
                                                <div class="alert bg-white alert-warning mt-2 mr-2 ml-2 mb-2" role="alert" style="border-radius: 4px;">
                                                    <div class="iq-alert-text text-center">Write a roll no into the above field and press `Enter`</div>
                                                </div>
                                            </div>
                                        </template>
                                    </table>

                                    <pagination v-if="this.data.length > 0" v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="searchRollDetails"/>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <v-dialog v-model="layInfoDialog" width="auto">
            <v-card
                max-width="400"
                prepend-icon="mdi-update"
                text="Your application will relaunch automatically after the update is complete."
                title="Update in progress">
                {{ layInfo }}
                <template v-slot:actions>
                <v-btn
                    class="ms-auto"
                    text="Ok"
                    @click="layInfo = null"
                ></v-btn>
                </template>
            </v-card>
        </v-dialog> -->

        <div id="roll-lay-info" v-if="layInfoDialog" role="dialog" aria-labelledby="roll-lay-info" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="max-width: 1600px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Lay Info</h4>
                        <button type="button" @click="layInfo = []; layInfoDialog = false" class="btn btn-danger btn-sm pull-right" style="position: absolute; top: 15px; right: 28px;">Close</button>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Roll No</th>
                                    <th>Lay Date</th>
                                    <th>Marker#</th>
                                    <th>Cut#</th>
                                    <th>Lay</th>
                                    <th>Used</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(x, k) in layInfos">
                                    <td>{{ x.roll_no }}</td>
                                    <td>{{ x.laysheet_date }}</td>
                                    <td>{{ x.marker_no }}</td>
                                    <td>{{ x.cut_no }}</td>
                                    <td>{{ x.lay }}</td>
                                    <td>{{ x.used_qty }}</td>
                                </tr>
                            </tbody>
                        </table>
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
        name: "RollDetails",
        components: { Pagination },
        data() {
            return {
                modalVisible: false,
                roll_no: null,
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
                layInfos: [],
                layInfoDialog: false,
            }
        },
        watch: {
            'roll_no': function (p, n) {
                this.page = 1;
            }
        },
        methods: {
            async searchRollDetails() {
                this.loading = true;
                this.rollDetails = null;
                
                await http.get(`store_inventory/get-roll-details?page=${this.page}&per_page=${this.per_page}&roll_no=${this.roll_no}`)
                            .then(res => {
                                this.loading = false;
                                this.data = res.data.data.data;
                                this.links = res.data.data.links;
                                let meta = res.data.data.meta;
                                meta.per_page = parseFloat(meta.per_page);
                                this.meta = meta;
                            })
                            .finally(() => {
                                this.loading = false;
                            });
            },

            copyContent(key, data) {
                console.log(data[key])
                navigator.clipboard.writeText(data[key]);

                $.notify(`${key.charAt(0).toUpperCase() + key.slice(1).replaceAll('_', ' ')} '${data[key]}' copy successful!`, 'success');
            },

            closeModal() {
                this.modalVisible = false;
                this.roll_no = null;
                // this.rollDetails = null;
                this.data = [];
                this.links = {};
                this.meta = {};
                this.loading = false;
            }
        }
    }
</script>