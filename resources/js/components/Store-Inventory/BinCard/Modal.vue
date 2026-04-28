<template>
    <div>
        <div style="left: inherit;" class="modal right show" id="summary_modal_details" tabindex="-1" role="dialog" aria-labelledby="summary_modal_details" data-backdrop="false" aria-hidden="true">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a @click="$emit('close-bin-card')"class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                BIN CARD
                                </h5>
                            </div>
                            <div class="col-7 p-0 text-center">
                                <button type="button" style="float: right; margin-top: 5px;" class="btn btn-sm btn-outline-success" @click="downloadBinCardExcel">
                                    <i style="font-size: 30px;" class="las la-file-excel"></i>
                                </button>
                                <!-- <p style="margin-top: 15px; font-weight: 700; color: crimson; text-align: right;">Total number of result: {{ summaryModalData.data.length }}</p> -->
                            </div>
                            <div class="col-md-1 d-flex justify-content-end">
                                <div>
                                    <button @click="$emit('close-bin-card')" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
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
                                                                <th style="text-align: center;" colspan="14">{{ responseData.summary.unit_name }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th style="text-align: center;" colspan="14">{{ responseData.summary.unit_address }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th style="text-align: center;" colspan="16">Bin Card</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="2">Bin No.</th>
                                                                <th colspan="4">{{ responseData.summary.bin }}</th>
                                                                <th colspan="4">&nbsp;</th>
                                                                <th colspan="2">Color</th>
                                                                <th colspan="4">{{ responseData.summary.color }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="2">Buyer Name</th>
                                                                <th colspan="4">{{ responseData.summary.buyer }}</th>
                                                                <th colspan="4">&nbsp;</th>
                                                                <th colspan="2">Supplier Name</th>
                                                                <th colspan="4">{{ responseData.summary.supplier }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="2">Style</th>
                                                                <th colspan="4">{{ responseData.summary.style }}</th>
                                                                <th colspan="4">&nbsp;</th>
                                                                <th colspan="2">Article</th>
                                                                <th colspan="4">{{ responseData.summary.article }}</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan='16'>&nbsp;</th>
                                                            </tr>
                                                            <tr>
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
                                                                <th>Pkg</th>
                                                                <th>Uom</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(item, i) in responseData.details">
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
            }
        },
        mounted() {
            $('#summary_modal_details').show();
            this.getBinCard();
        },
        methods: {
            async getBinCard() {
                this.loading = true;
                await axios(`${this.url}/store_inventory/bin_card/get_bin_card`, {
                    params: {
                        order_id: this.data.order_id,
                        clr_id: this.data.clr_id,
                        art_id: this.data.art_id,
                        item_id: this.data.item_id,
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
                        order_id: this.data.order_id,
                        clr_id: this.data.clr_id,
                        art_id: this.data.art_id,
                        item_id: this.data.item_id,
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