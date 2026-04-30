<template>
    <div>
        <div style="left: inherit;" class="modal right show" id="summary_modal_details" tabindex="-1" role="dialog" aria-labelledby="summary_modal_details" data-backdrop="false" aria-hidden="true">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="bin-card-header">
                                <div class="bin-card-title">
                                    <a
                                        @click="$emit('close-bin-card')"
                                        class="view prev_btn-job back-btn"
                                        data-toggle="tooltip"
                                        data-dismiss="modal"
                                        data-placement="top"
                                        title="Back to Report"
                                    >
                                        <i class="las la-chevron-left"></i>
                                    </a>

                                    <h5 class="modal-title right-modal-title capitalize">
                                        BIN CARD
                                    </h5>
                                </div>

                                <div class="bin-card-actions">
                                    <div class="filter-box" v-if="mode == 'edit' && checkedRolls && responseData != null">
                                        <div class="form-group has-float-label m-0">
                                            <v-select
                                                id="warehouse"
                                                v-model="fields.warehouse_id"
                                                :options="responseData.warehouses"
                                                label="label"
                                                :reduce="item => item.value"
                                                @input="getBins(fields.warehouse_id)"
                                                placeholder="Select a Warehouse"
                                                required
                                            ></v-select>
                                            <label for="warehouse">Warehouse</label>
                                        </div>
                                    </div>

                                    <div class="filter-box">
                                        <div class="form-group has-float-label m-0" v-if="mode == 'edit' && checkedRolls && binList.length > 0">
                                            <v-select
                                                id="bin"
                                                v-model="fields.bin_id"
                                                :options="binList"
                                                label="label"
                                                :reduce="item => item.value"
                                                placeholder="Select Bin"
                                            ></v-select>
                                            <label for="bin">Bin</label>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <button class="btn btn-sm btn-success action-btn" v-if="mode == 'edit' && checkedRolls && fields.warehouse_id != null && fields.bin_id != null" @click="setWarehouseNBin">
                                            SAVE
                                        </button>
                                    </div>

                                    <button class="btn btn-sm btn-info action-btn" @click="toggleMode">
                                        {{ mode == 'display' ? 'Edit' : 'Display' }}
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-success excel-btn"
                                        @click="downloadBinCardExcel"
                                    >
                                        <i class="las la-file-excel"></i>
                                    </button>
                                    <div>
                                        <button @click="$emit('close-bin-card')" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                            <div class="modal-content-result" id="content-result-common">
                                <div v-if="loading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                </div>
                                <div v-else class="item_section">
                                    <div class="panel">
                                        <div class="panel-body pl-0 pr-0 pt-1" style="position: relative;">
                                            <div class="table-responsive">
                                                <div class="cost_making" id="printArea">
                                                    <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1" id="summary-roll-table">
                                                        <thead>
                                                            <tr>
                                                                <th colspan="2" rowspan="2">
                                                                    <img style="width: 100px; height: auto; border-radius: none;" :src="`https://erp.mbm.group/${responseData.summary.unit_logo}`" />
                                                                </th>
                                                                <th style="text-align: center;" colspan="15">{{ responseData.summary.unit_name }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th style="text-align: center;" colspan="15">{{ responseData.summary.unit_address }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th style="text-align: center;" colspan="17">Bin Card</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="2">Bin No.</th>
                                                                <th colspan="15">{{ responseData.summary.bin }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="2">Buyer Name</th>
                                                                <th colspan="4">{{ responseData.summary.buyer }}</th>
                                                                <th colspan="2">&nbsp;</th>
                                                                <th colspan="2">Supplier Name</th>
                                                                <th colspan="7">{{ responseData.summary.supplier }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="2">Style</th>
                                                                <th colspan="15">{{ responseData.summary.style }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan='17'>&nbsp;</th>
                                                            </tr>
                                                            <tr>
                                                                <th v-if="mode == 'edit'">
                                                                    <input type="checkbox" v-model="isAllSelected">
                                                                </th>
                                                                <th>SL</th>
                                                                <th>Challan</th>
                                                                <th>Item</th>
                                                                <th>Buyer</th>
                                                                <th>ERP Order</th>
                                                                <th>ERP Roll</th>
                                                                <th>Supp Roll</th>
                                                                <th>Shade</th>
                                                                <th>SG#</th>
                                                                <th>Actual Width</th>
                                                                <th>Received Qty</th>
                                                                <th>Issue Qty</th>
                                                                <th>Balance Qty</th>
                                                                <th>Color</th>
                                                                <th>Article</th>
                                                                <th>Pkg</th>
                                                                <th>Uom</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(item, i) in responseData.details">
                                                                <td v-if="mode == 'edit'">
                                                                    <input type="checkbox" v-model="item.checked" />
                                                                </td>
                                                                <td>{{ i + 1 }}</td>
                                                                <td>{{ item.challan_no }}</td>
                                                                <td>{{ item.item_name }}</td>
                                                                <td>{{ item.b_shortname }}</td>
                                                                <td>{{ item.order_code ?? 'N/a' }}</td>
                                                                <td>{{ item.roll_no }}</td>
                                                                <td>{{ item.sup_roll_no }}</td>
                                                                <td>{{ item.shade }}</td>
                                                                <td>{{ item.shrinkage_group }}</td>
                                                                <td>{{ item.act_width }}</td>
                                                                <td>{{ item.receive_qty }}</td>
                                                                <td>{{ item.issue_qty }}</td>
                                                                <td>{{ item.balance_qty }}</td>
                                                                <td>{{ item.color }}</td>
                                                                <td>{{ item.article }}</td>
                                                                <td>{{ item.package }}</td>
                                                                <td>{{ item.uom }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
    import * as XLSX from 'xlsx'

    export default {
        name: 'BinCardModal',
        props: [ 'data' ],
        data() {
            return {
                url: window.location.origin,
                loading: true,
                responseData: null,
                mode: 'display',
                isAllSelected: false,
                fields: {
                    warehouse_id: null,
                    bin_id: null,
                },
                binList: []
            }
        },
        mounted() {
            $('#summary_modal_details').show();
            this.getBinCard();
        },
        computed: {
            checkedRolls() {
                return this.responseData.details.filter(item => item.checked == true);
                // return []
            }
        },
        watch: {
            isAllSelected: function(p, n) {
                this.responseData.details.map(item => item.checked = this.isAllSelected)
            }
        },
        methods: {
            async setWarehouseNBin() {
                try {
                    this.loading = true;

                    const _checkedRolls = this.checkedRolls.map(item => item.roll_no);

                    if (!_checkedRolls.length) {
                        $.notify('Please select at least one roll.', 'warn');
                        return;
                    }

                    if (!this.fields.warehouse_id) {
                        $.notify('Please select warehouse.', 'warn');
                        return;
                    }

                    const res = await axios.post(`${this.url}/store_inventory/bin_card/set_warehouse_n_bin`, {
                        rolls: _checkedRolls,
                        warehouse_id: this.fields.warehouse_id,
                        bin_id: this.fields.bin_id || null
                    });

                    if (res.status === 200) {
                        const updatedRolls = res.data.rolls || _checkedRolls;

                        updatedRolls.forEach((rollNo) => {
                            const idx = this.responseData.details.findIndex(item => item.roll_no == rollNo);

                            if (idx !== -1) {
                                this.responseData.details.splice(idx, 1);
                            }
                        });

                        // this.checkedRolls = [];

                        $.notify(res.data.message || 'Warehouse and bin updated successfully.', 'success');
                    }
                } catch (err) {
                    console.log(err)
                    const message = err?.response?.data?.message || 'Something went wrong.';
                    const status = err?.response?.data?.status || 'error';

                    $.notify(message, status);
                } finally {
                    this.loading = false;
                }
            },
            // async setWarehouseNBin() {
            //     this.loading = true
            //     let checkedRolls = this.checkedRolls.map(item => item.roll_no)
            //     await axios.post(`${this.url}/store_inventory/bin_card/set_warehouse_n_bin`, {
            //         rolls: checkedRolls,
            //         warehouse_id: this.fields.warehouse_id,
            //         bin_id: this.fields.bin_id
            //     }).then(res => {
            //         if (res.status == 200) {
            //             if (data.warehouse_id != this.fields.warehouse_id || (data.warehouse_id == this.fields.warehouse_id && data.bin_id != this.fields.bin_id)) {
            //                 res.data.rolls.forEach((roll) => {
            //                     let idx = this.responseData.findIndex(item => item.roll_no == roll)

            //                     if (idx != -1) {
            //                         this.responseData.splice(idx, 1)
            //                     }
            //                 });
            //             }
                        
                        
            //         }
            //     }).catch(err => {
            //         if (err && err.response && err.response.data && err.response.data.message) {
            //             $.notify(err.response.data.message, err.response.data.status);
            //         }
            //     })
            // },
            toggleMode() {
                if (this.mode == 'display') {
                    this.mode = 'edit';
                } else {
                    this.mode = 'display';
                }
            },
            async getBins(warehouse_id) {
                await axios.get(`${this.url}/store_inventory/bin_card/get_bins`, { params: {
                    'warehouse_id': warehouse_id,
                } })
                .then(res => {
                    this.binList = res.data
                });
            },
            async getBinCard() {
                this.loading = true;
                await axios(`${this.url}/store_inventory/bin_card/get_bin_card`, {
                    params: {
                        // order_id: this.data.order_id,
                        // clr_id: this.data.clr_id,
                        // art_id: this.data.art_id,
                        // item_id: this.data.item_id,
                        unit_id: this.data.unit_id,
                        warehouse_id: this.data.warehouse_id,
                        bin_id: this.data.bin_id
                    }
                })
                .then(res => {
                    this.responseData = res.data;
                })
                .finally(() => {
                    this.loading = false;
                })
            },
            async downloadBinCardExcel() {
                try {
                    const params = {
                        // order_id: this.data.order_id,
                        // clr_id: this.data.clr_id,
                        // art_id: this.data.art_id,
                        // item_id: this.data.item_id,
                        unit_id: this.data.unit_id,
                        warehouse_id: this.data.warehouse_id,
                        bin_id: this.data.bin_id
                    };

                    const response = await axios.get(`${this.url}/store_inventory/bin_card/get_bin_card_excel`, {
                        params,
                        responseType: 'blob',
                    });

                    const blob = new Blob([response.data], {
                        type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    });

                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'bin_card.xlsx';
                    document.body.appendChild(link);
                    link.click();

                    link.remove();
                    window.URL.revokeObjectURL(url);

                } catch (error) {
                    console.error(error);
                    alert('Failed to download Excel file');
                }
            },
            pdfDownload() {},
            printContent() {},
        }
    }
</script>

<style scoped>
.bin-card-header {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 8px 12px;
    border-bottom: 1px solid #e5e5e5;
    background: #fff;
    flex-wrap: nowrap;
}

.bin-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 0 0 auto;
    min-width: 180px;
}

.back-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #333;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
}

.back-btn:hover {
    background: #0aa9ba;
    color: #fff;
}

.back-btn i {
    font-size: 22px;
}

.bin-card-title h5 {
    margin: 0;
    font-weight: 700;
    white-space: nowrap;
}

.bin-card-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex: 1;
    min-width: 0;
}

.filter-box {
    width: 230px;
    min-width: 180px;
}

.bin-card-actions .form-group {
    margin-bottom: 0;
}

.action-btn {
    height: 34px;
    white-space: nowrap;
}

.excel-btn {
    width: 42px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.excel-btn i {
    font-size: 24px;
}

/* v-select height adjustment */
.bin-card-actions .vs__dropdown-toggle {
    min-height: 34px;
    height: 34px;
}

.bin-card-actions .vs__selected,
.bin-card-actions .vs__search {
    margin-top: 0;
}

/* Responsive */
@media (max-width: 991px) {
    .bin-card-header {
        flex-wrap: wrap;
    }

    .bin-card-actions {
        justify-content: flex-start;
        flex-wrap: wrap;
        width: 100%;
    }

    .filter-box {
        flex: 1 1 220px;
    }
}
</style>