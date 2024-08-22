<template>
    <div>
        <button type="button" class="btn btn-sm btn-primary" @click="modalVisible = true">Roll Details</button>
        <div id="roll-details-modal" v-if="modalVisible" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Roll Details</h4>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid">
                        
                            <div class="row">
                                <div class="col-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <td colspan="3">
                                                    <input style="border-radius: 4px;" type="text" class="form-control my-2 text-center" placeholder="Roll No" @keyup.enter="searchRollDetails" v-model="roll_no">
                                                </td>
                                            </tr>
                                        </thead>
                                        <template v-if="rollDetails">
                                            <thead>
                                                <tr>
                                                    <th>Title</th>
                                                    <th>Value</th>
                                                    <th>Copy</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-if="rollDetails.gi_child_id == null">
                                                    <td colspan="3">
                                                        <div class="alert alert-warning" role="alert">
                                                            <div class="iq-alert-text text-center"><b>Color Save Reamiinig on Package entry of Initial Inventory</b></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Challan No</th>
                                                    <td>{{ rollDetails.challan_no }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('challan_no')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Gate In Code</th>
                                                    <td>{{ rollDetails.gate_in_code }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('gate_in_code')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Supplier Roll</th>
                                                    <td>{{ rollDetails.sup_roll_no }}</td>
                                                    <td>-</td>
                                                </tr>
                                                <tr>
                                                    <th>ERP Roll</th>
                                                    <td>{{ rollDetails.roll_no }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('roll_no')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Shrinkage Group</th>
                                                    <td>{{ rollDetails.shrinkage_group ?? '-' }}</td>
                                                    <td>-</td>
                                                </tr>
                                                <tr>
                                                    <th>Shade</th>
                                                    <td>{{ rollDetails.shade ?? '-' }}</td>
                                                    <td>-</td>
                                                </tr>
                                                <tr>
                                                    <th>Yards</th>
                                                    <td>{{ rollDetails.act_yds ?? rollDetails.inv_yds }}</td>
                                                    <td>-</td>
                                                </tr>
                                                <tr>
                                                    <th>Style</th>
                                                    <td>{{ rollDetails.style }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('style')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Order</th>
                                                    <td>{{ rollDetails.order }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('order')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>PO</th>
                                                    <td>{{ rollDetails.po }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('po')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Article</th>
                                                    <td>{{ rollDetails.article }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('article')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Color</th>
                                                    <td>{{ rollDetails.after_clr_group_name ?? '-' }}</td>
                                                    <td><button class="btn btn-sm btn-info" @click="copyContent('after_clr_group_name')"><i class="las la-copy"></i></button></td>
                                                </tr>
                                                <tr>
                                                    <th>Inv Qty.</th>
                                                    <td>{{ rollDetails.inv_qty }}</td>
                                                    <td>-</td>
                                                </tr>
                                                <tr>
                                                    <th>Rem. Qty.</th>
                                                    <td>{{ rollDetails.inv_remaining_qty }}</td>
                                                    <td>-</td>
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
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="closeModal" class="btn btn-danger btn-sm">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { http } from '@/http';

    export default {
        name: "RollDetails",
        data() {
            return {
                modalVisible: false,
                roll_no: null,
                rollDetails: null,
                loading: false,
            }
        },
        methods: {
            async searchRollDetails() {
                this.loading = true;
                this.rollDetails = null;
                
                await http.get(`store_inventory/get-roll-details?roll_no=${this.roll_no}`)
                            .then(res => {
                                this.loading = false;
                                this.rollDetails = res.data.roll
                            })
                            .finally(() => {
                                this.loading = false;
                            });
            },

            copyContent(key) {
                navigator.clipboard.writeText(this.rollDetails[key]);

                $.notify(`${key.charAt(0).toUpperCase() + key.slice(1).replaceAll('_', ' ')} '${this.rollDetails[key]}' copy successful!`, 'success');
            },

            closeModal() {
                this.modalVisible = false;
                this.roll_no = null;
                this.rollDetails = null;
                this.loading = false;
            }
        }
    }
</script>