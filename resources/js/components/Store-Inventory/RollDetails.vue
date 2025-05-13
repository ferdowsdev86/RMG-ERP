<template>
    <div>
        <button type="button" class="btn btn-sm btn-primary store_global_roll_btn" @click="modalVisible = true">Roll Details</button>
        <div id="roll-details-modal" v-if="modalVisible" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="max-width: calc(100%)">
                <div class="modal-content">
                    <div class="modal-header pb-0">
                        <div class="row mb-1">
                            <div class="col-sm-1 p-1">
                                <h4 class="modal-title modal-roll-info text-primary">
                                    Details &nbsp; 
                                    <button 
                                        v-if="canAny(['Check Rolls']), data.length > 0, !editMode" 
                                        type="button" 
                                        class="btn btn-sm pull-right" :class="editMode ? 'btn-success' : 'btn-info'" 
                                        style=""
                                        @click="editMode = !editMode">
                                        <i class="las" :class="editMode ? 'la-save' : 'la-edit'"></i>
                                    </button>
                                </h4>
                            </div>
                            <div class="col-sm-3 col-xx-6 p-1">
                                <div class="form-group has-float-label">
                                    <input style="border-radius: 4px;" type="text" class="form-control text-center" id="sup_roll_search" placeholder="Supplier Roll No" @keyup.enter="searchRollDetails" v-model="sup_roll_no" autocomplete="off">
                                    <label for="sup_roll_search">Sup Roll</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-xx-6 p-1">
                                <div class="form-group has-float-label">
                                    <input style="border-radius: 4px;" type="text" class="form-control text-center" id="erp_roll_search" placeholder="ERP Roll No" @keyup.enter="searchRollDetails" v-model="roll_no" autocomplete="off">
                                    <label for="erp_roll_search">ERP Roll</label>
                                </div>
                            </div>
                            <div class="col-sm-2 col-xx-6 p-1">
                                <div class="form-group has-float-label">
                                    <input style="border-radius: 4px;" type="text" class="form-control text-center" id="package_search" placeholder="Package" @keyup.enter="searchRollDetails" v-model="package" autocomplete="off">
                                    <label for="package_search">Package</label>
                                </div>
                            </div>
                            <div class="col-sm-2 col-xx-6 p-1">
                                <a class="btn btn-sm btn-primary" @click="searchRollDetails"><i class="fa fa-search"></i></a>&nbsp;
                                <button type="button" @click="closeModal" class="btn btn-danger btn-sm pull-right" style="position: absolute; top: 3px; right: 3px;"><i class="fa fa-close"></i>Close</button>
                            </div>
                        </div>

                        <!-- <div class="row">
                            <div class="col-md-2 p-0">
                                <h4 class="modal-title text-primary">Roll Details</h4>
                            </div>
                            
                            <template v-if="editMode">
                                <div class="col-md-2 p-0">
                                    <div class="form-group has-float-label">
                                        <v-select
                                            v-if="attributes != undefined && attributes.warehouses != undefined"
                                            v-model="fields.warehouse_id"
                                            :options="attributes.warehouses"
                                            label="label"
                                            :reduce="(item) => item.value"
                                            placeholder="Choose a Warehouse"
                                        ></v-select>
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group has-float-label">
                                        <v-select
                                                v-if="fields.warehouse_id != null && attributes != undefined && attributes.bins[fields.warehouse_id] != undefined"
                                            v-model="fields.bin_id"
                                            :options="attributes.bins[fields.warehouse_id]"
                                            label="label"
                                            :reduce="(item) => item.value"
                                            placeholder="Choose a Bin"
                                        ></v-select>
                                    </div>
                                </div>

                                <div class="col-md-2"></div>
                                <div class="col-md-2"></div>
                                
                            </template>
                                    
                            <button 
                                v-if="canAny(['Check Rolls']), data.length > 0" 
                                type="button" 
                                class="btn btn-sm pull-right" :class="editMode ? 'btn-success' : 'btn-info'" 
                                style="position: absolute; top: 15px; right: 130px;"
                                @click="saveCheckedRolls">
                                <i class="las" :class="editMode ? 'la-save' : 'la-edit'"></i>
                            </button>
                            <button type="button" @click="closeModal" class="btn btn-danger btn-sm pull-right" style="position: absolute; top: 15px; right: 28px;">Close</button>
                        </div> -->
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div v-if="editMode" class="row m-1">
                            <div class="col-sm-4 p-1">
                                <div class="form-group has-float-label">
                                    <v-select
                                        v-if="attributes != undefined && attributes.warehouses != undefined"
                                        v-model="fields.warehouse_id"
                                        :options="attributes.warehouses"
                                        label="label"
                                        :reduce="(item) => item.value"
                                        placeholder="Choose a Warehouse"
                                    ></v-select>
                                </div>
                            </div>
                            <div class="col-sm-4 p-1">
                                <div class="form-group has-float-label">
                                    <v-select
                                            v-if="fields.warehouse_id != null && attributes != undefined && attributes.bins[fields.warehouse_id] != undefined"
                                        v-model="fields.bin_id"
                                        :options="attributes.bins[fields.warehouse_id]"
                                        label="label"
                                        :reduce="(item) => item.value"
                                        placeholder="Choose a Bin"
                                    ></v-select>
                                </div>
                            </div>
                            <div class="col-sm-4 p-1">
                                <button 
                                    v-if="canAny(['Check Rolls']), data.length > 0" 
                                    type="button" 
                                    class="btn btn-sm" :class="editMode ? 'btn-success' : 'btn-info'"
                                    @click="saveCheckedRolls">
                                    <i class="las" :class="editMode ? 'la-save' : 'la-edit'"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="container-fluid1">
                            
                            <div class="row">
                                <div class="col-12 table-responsive" style="position: relative; background-color: white;">
                                    <table class="table table-bordered roll-details-table" style=" background-color: white;">
                                        <!-- <thead>
                                            <tr>
                                                <td colspan="22">
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <input style="border-radius: 4px;" type="text" class="form-control my-2 text-center" placeholder="Supplier Roll No" @keyup.enter="searchRollDetails" v-model="sup_roll_no">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input style="border-radius: 4px;" type="text" class="form-control my-2 text-center" placeholder="ERP Roll No" @keyup.enter="searchRollDetails" v-model="roll_no">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input style="border-radius: 4px;" type="text" class="form-control my-2 text-center" placeholder="Package" @keyup.enter="searchRollDetails" v-model="package">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="button" class="btn btn-sm btn-primary my-2" @click="searchRollDetails" value="Search">
                                                        </div>
                                                    </div>
                                                    
                                                </td>
                                               
                                            </tr>
                                        </thead> -->
                                        <template v-if="!loading && data.length > 0">
                                            <thead>
                                                <tr>
                                                    <th class="table-details-dark" v-if="editMode">&nbsp;</th>
                                                    <th class="table-details-dark">Unit</th>
                                                    <th class="table-details-dark">BIN</th>
                                                    <th class="table-details-dark" style="min-width: 100px;">ERP Roll/ <code>Sup Roll.</code></th>
                                                    <th nowrap class="table-details-dark">Challan&nbsp;No./ <code>Gate In</code> / <span style="color: #020787; font-size:9px">Pkg.</span></th>
                                                    <!-- <th>Gate IN</th> -->
                                                    <!-- <th>Cuttable Width</th> -->
                                                    <th class="table-details-dark">Wdt./ <code>C. W.</code></th>
                                                    <th class="table-details-dark" style="min-width: 140px;">Style/ <code>Article</code></th>
                                                    <th class="table-details-dark">Order</th>
                                                    <th class="table-details-dark" style="min-width: 100px;">Color</th>
                                                    <th class="table-details-dark">Shade/ <code>SG#</code></th>
                                                    <th class="table-details-dark">Inv. Mtr.</th>
                                                    <th class="table-details-dark">Inv. Qty.</th>
                                                    <th class="table-details-dark">Rem. Qty.</th>
                                                    <th class="table-details-dark" style="min-width: 100px;">Laysheet Rem. Qty.</th>
                                                    <th class="table-details-dark">Req. No.</th>
                                                    <th class="table-details-dark">Req. Date</th>
                                                    <th class="table-details-dark">Req. Type</th>
                                                    <th class="table-details-dark">Req.By</th>
                                                    <th class="table-details-dark">Iss. No.</th>
                                                    <th class="table-details-dark">Iss. Date</th>
                                                    <th class="table-details-dark">Iss. By</th>
                                                    <th class="table-details-dark">Roll Type</th>
                                                    <th class="table-details-dark">Laysheet</th>
                                                    <th class="table-details-dark">Stage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(d, k) in data" :key="`${k}_1`">
                                                    <td v-if="editMode">
                                                        <input style="width: 25px; height: 25px;" v-if="!d.checked_from_server" type="checkbox" v-model="d.checked" :name="`check_${k}`" :id="`check_${k}`">
                                                        <button v-if="d.checked_from_server" @click="uncheckedToServer(d)" type="button" class="btn btn-xs btn-danger" title="unchecked">
                                                            <i class="las la-times-circle"></i>
                                                        </button>
                                                    </td>
                                                    <td>
                                                        {{ d.unit }}
                                                    </td>
                                                    <td>
                                                        {{ d.bin_name }}
                                                    </td>
                                                    <td style="min-width: 100px;">
                                                        <span style="cursor: pointer;" @click="copyContent('roll_no', d)">{{ d.roll_no }}</span>
                                                        <br />
                                                        <small style="cursor: pointer; color: #dd769a;" @click="copyContent('sup_roll_no', d)">{{ d.sup_roll_no }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="nowrap" style="cursor: pointer;" @click="copyContent('challan_no', d)">{{ d.challan_no }} /</span>
                                                        <br />
                                                        <small style="cursor: pointer; color: #dd769a; display:inline-block;" @click="copyContent('gate_in_code', d)">{{ d.gate_in_code }}</small><small style="color: #020787; font-weight: 700; display:inline-block;"> / {{ d.package }}</small>
                                                    </td>
                                                    <td>
                                                        {{ d.act_width ?? d.inv_width }}<br /> <small style="color: #dd769a;">{{ d.cutable_width }}</small>
                                                    </td>
                                                    <td style="min-width: 140px;"><span style="cursor: pointer;" @click="copyContent('style', d)">{{ d.style }}</span> <br /> <code>{{ d.article }}</code></td>
                                                    <td title="Gate in order to assigned order">
                                                        <span v-if="d.order == d.gi_order" style="cursor: pointer;" @click="copyContent('order', d)">{{ d.order }}</span>
                                                        <template v-else>
                                                            <span style="cursor: pointer;" @click="copyContent('gi_order', d)">{{ d.gi_order }}</span>
                                                            
                                                            <span class="nowrap" style="cursor: pointer;" @click="copyContent('order', d)"><i class="las la-arrow-right"></i> {{ d.order }}</span>
                                                        </template>
                                                    </td>
                                                    <td style="min-width: 100px;" title="Gate in color to assigned color">
                                                        <!-- <span style="cursor: pointer;" @click="copyContent('after_color_grp', d)">{{ d.after_color_grp ?? '-' }}</span> -->
                                                        <span v-if="d.after_color_grp == d.gi_color" style="cursor: pointer;" @click="copyContent('after_color_grp', d)">{{ d.after_color_grp }}</span>
                                                        <template v-else>
                                                            <span class="nowrap" style="cursor: pointer;" @click="copyContent('gi_color', d)">{{ d.gi_color }}</span>
                                                            <i class="las la-arrow-right"></i>
                                                            <span class="nowrap" style="cursor: pointer;" @click="copyContent('after_color_grp', d)">{{ d.after_color_grp }}</span>
                                                        </template>
                                                    </td>
                                                    <td><span style="font-size: 15px;">{{ d.shade }}</span> / <br /> <code>{{ d.shrinkage_group }}</code></td>
                                                    <td>{{ d.inv_mtr }}</td>
                                                    <td>{{ d.inv_yds }}</td>
                                                    <td>{{ d.inv_remaining_qty }}</td>
                                                    <td>{{ d.laysheet_remaining_qty ?? '-' }}</td>
                                                
                                                    <td><span style="cursor: pointer;" @click="copyContent('requisition_no', d)">{{ d.requisition_no }}</span></td>
                                                    <td nowrap >{{ d.requisition_date }}</td>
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
                                                                <div class="iq-alert-text text-center">Write a "ERP Roll no", "Suplier Roll No" or "Package" into the above field and press `Enter`</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            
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
                editMode: false,
                modalVisible: false,
                roll_no: null,
                sup_roll_no: null,
                package: null,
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
                fields: {
                    warehouse_id: null,
                    bin_id: null,
                },
                attributes: {
                    warehouses: [],
                    bins: [],
                }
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
                
                await http.get(`store_inventory/get-roll-details?page=${this.page}&per_page=${this.per_page}&roll_no=${this.roll_no}&sup_roll_no=${this.sup_roll_no}&package=${this.package}`)
                            .then(res => {
                                this.loading = false;
                                this.attributes = res.data.attributes;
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

            async saveCheckedRolls() {
                if (this.editMode) {
                    // if (confirm("Are you sure you want to save?")) {
                        await http.post('store_inventory/save-checked-rolls', {
                                rolls: this.data,
                                fields: this.fields
                            })
                            .then(res => {
                                if (res.status == 200) {
                                    res.data.impacted_rolls.map(roll => {
                                        let index = this.data.findIndex(_data => _data.roll_no == roll)

                                        if (index != -1) {
                                            this.data[index].checked_from_server = true;
                                            this.data[index].checked = true;
                                        }
                                    });

                                    $.notify(res.data.message, res.data.status);
                                }
                            })
                            .catch(err => {
                                this.editMode = !this.editMode
                            })
                    // }
                }

                this.editMode = !this.editMode
            },

            async uncheckedToServer(d) {
                if (confirm("Are you sure you want to uncheck the roll?")) {
                    await http.post('store_inventory/save-unchecked-rolls', {
                            roll: d.roll_no
                        })
                        .then(res => {
                            if (res.status == 200) {
                                let index = this.data.findIndex(_data => _data.roll_no == d.roll_no)

                                if (index != -1) {
                                    this.data[index].checked_from_server = false;
                                    this.data[index].checked = false;
                                }

                                $.notify(res.data.message, res.data.status);
                            }
                        });
                }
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