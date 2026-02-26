<template>
    <div>
        <div class="accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <p class="accordion-title">
                    <div class="row">
                        <!-- Unit -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name"
                                    :reduce="(unit) => unit.hr_unit_id" id="hr_unit_id" placeholder="Select Please">
                                </v-select>
                                <label for="hr_unit_id">Unit</label>
                            </div>
                        </div>

                        <!-- Buyer -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select v-model="fields.b_id" :options="attributes.buyer" label="b_shortname"
                                    :reduce="(buyer) => buyer.b_id" id="buyer_id" placeholder="Select Please">
                                </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label select-search-group">
                                <input type="text" v-model="fields.style" class="form-control" placeholder="Search style ...">
                                <label for="buyer_id">Style</label>
                            </div>
                        </div>
                        <!-- Buyer -->
                        <div class="col-3 pb-0 pr-0">
                            <div class="form-group mb-0 has-float-label">
                              <v-select v-model="fields.requisition_type" :options="requistionType" placeholder="Choose..." label="key" :reduce="(type) => type.value" required id="requisition_type">
                              </v-select>
                              <label for="requisition_type">Sample Category</label>
                            </div>
                        </div>
                        <!-- Requisition -->
                        <div class="col-3 pb-0">
                            <div class="form-group mb-0 has-float-label">
                                <v-select 
                                    @search="searchSampleReq"
                                    v-model="fields.selectedReq" 
                                    :options="reqList" 
                                    label="req_no" 
                                    placeholder="Choose Requisition..." 
                                ></v-select>
                                <label for="req_id">Requisition No.</label>
                            </div>
                        </div>
                        <!-- From Date -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.from_srf" class="form-control" id="from_date">
                                <label for="from_date">From SRF Dt</label>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.to_srf" class="form-control" id="to_date">
                                <label for="to_date">To SRF Dt</label>
                            </div>
                        </div>
                        <!-- From Date -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.from_date" class="form-control" id="from_date">
                                <label for="from_date">From Submission Dt</label>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.to_date" class="form-control" id="to_date">
                                <label for="to_date">To Submission Dt</label>
                            </div>
                        </div>
                        <!-- From Date -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.from_pcd" class="form-control" id="from_pcd">
                                <label for="from_pcd">From PCD</label>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.to_pcd" class="form-control" id="to_pcd">
                                <label for="to_pcd">To PCD</label>
                            </div>
                        </div>
                    </div>
                    </p>
                    <div class="row">
                        <!-- Search Button -->
                        <div class="col text-right">
                            <div class="pb-0 pl-0">
                                <div class="form-group">
                                    <button type="button" class="btn btn-success" @click="searchDataHistory">
                                        <i class="fa fa-search"></i>
                                    </button>
                                    &nbsp;
                                    <button v-if="prodData.length > 0" type="button" class="btn btn-md btn-primary" @click="exportExcel">
                                        <i class="fa fa-file-excel-o"></i> Export Excel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <!-- MAIN LOADER (full data fetch) -->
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
                    <div v-else class="panel-body pt-0">
                        <div v-if="prodData.length > 0" class="text-center my-2">
                            <div class="table-container">
                                <table class="table table-bordered table-sm sticky-table">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th class="nowrap">Unit</th>
                                            <th class="nowrap">Buyer</th>
                                            <th class="nowrap">Style</th>
                                            <th class="nowrap">Requisition Category</th>
                                            <th class="nowrap">Requisition no</th>
                                            <th class="nowrap">SRF Date</th>
                                            <th class="nowrap">PCD</th>
                                            <th class="nowrap">Buyer Submission Date</th>
                                            <th class="nowrap">Start Date</th>
                                            <th class="nowrap">Quantity</th>
                                            <th class="nowrap">Cutting</th>
                                            <th class="nowrap">Sewing</th>
                                            <th class="nowrap">Wash Send</th>
                                            <th class="nowrap">Wash Receive</th>
                                            <th class="nowrap">Wash Balance</th>
                                            <th class="nowrap">Finishing</th>
                                            <th class="nowrap">Buyer Submission</th>
                                            <th class="nowrap">Total Reject</th>
                                            <th class="nowrap">Balance</th>
                                            <th class="nowrap">Creator</th>
                                            <th class="nowrap">Status</th>
                                            <th class="nowrap">Remarks</th>
                                        </tr>
                                    </thead>
                                    <!-- Total Summary Row - Now part of thead for better stickiness -->
                                    <thead v-if="totalSummary.totalQuantity > 0" class="summary-header">
                                        <tr class="text-center bg-light summary-row">
                                            <th colspan="9" class="text-right font-weight-bold">Total:</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalQuantity }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalCuttingQty }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalProductionQty }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalWashSendQty }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalWashReceivedQty }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalWashSendQty - totalSummary.totalWashReceivedQty }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalFinishingQty }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalSubmission }}</th>
                                            <th class="font-weight-bold">{{ totalSummary.totalReject }}</th>
                                            <th :class="totalSummary.totalBalance < 0 ? 'negative-balance' : ''"
                                                class="font-weight-bold">
                                                {{ totalSummary.totalBalance }}
                                            </th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody class="scrollable-body">
                                        <tr v-for="(data, i) in prodData" :key="i" :class="getRowClass(data)">
                                            <td class="nowrap">{{ data.unit ? data.unit : '-' }}</td>
                                            <td class="nowrap">{{ data.buyer ? data.buyer : '-' }}</td>
                                            <td class="nowrap">{{ data.style_no ? data.style_no : '-' }}</td>
                                            <td class="nowrap">{{ data.requisition_type ? data.requisition_type : '-' }}</td>
                                            <td class="nowrap">{{ data.req_no ? data.req_no : '-' }}</td>
                                            <td class="nowrap">{{ data.requisition_date ? data.requisition_date : '-' }}</td>
                                            <td class="nowrap">{{ data.pcd ? data.pcd : '-' }}</td>
                                            <td class="nowrap">{{ data.required_date ? data.required_date : '-' }}</td>
                                            <td class="nowrap">{{ data.sample_start_date ? data.sample_start_date : '-' }}</td>
                                            <td class="nowrap">
                                                <a data-toggle="tooltip" data-placement="top" title="TNA" data-original-title="TNA" @click="tnaData(data)" class="text-primary">{{ data.quantity ? data.quantity : '-' }}</a>
                                            </td>
                                            <td class="nowrap clickable"
                                                @click="openStageModal('Cutting', data.cutting_stage_details)">
                                                {{ data.cutting_qty || '-' }}
                                            </td>
                                            <td class="nowrap clickable"
                                                @click="openStageModal('Sewing', data.sew_complete_stage_details)">
                                                {{ data.production_qty || '-' }}
                                            </td>
                                            <td class="nowrap clickable"
                                                @click="openStageModal('Wash Send', data.wash_send_stage_details)">
                                                {{ data.wash_send_qty || '-' }}
                                            </td>
                                            <td class="nowrap clickable"
                                                @click="openStageModal('Wash Receive', data.wash_receive_stage_details)">
                                                {{ data.wash_receive_qty || '-' }}
                                            </td>
                                            <td :class="getWashBalanceClass(data)"
                                                class="nowrap clickable"
                                                @click="openStageModal('Wash Balance', data)">
                                                {{ (data.wash_send_qty - data.wash_receive_qty) || '-' }}
                                            </td>
                                            <td class="nowrap clickable"
                                                @click="openStageModal('Finishing', data.finishing_stage_details)">
                                                {{ data.finishing_qty || '-' }}
                                            </td>
                                            <td class="nowrap">{{ data.delivery_qty ? data.delivery_qty : '-' }}</td>
                                            <td>{{ data.reject_qty || '-' }}</td>
                                            <td :class="balanceClass(data)">
                                                {{
                                                    (Number(data.quantity) || 0) -
                                                    ((Number(data.delivery_qty) || 0) + (Number(data.reject_qty) || 0))
                                                }}
                                            </td>
                                            <td class="nowrap">{{ data.employee }}</td>
                                            <td nowrap>
                                                <span :class="data.pcd_failed?'text-red':''">{{ data.pcd_failed }}</span>
                                            </td>
                                            <td nowrap>
                                                <span v-if="data.latest_remark">
                                                    {{ data.latest_remark }} ({{ data.latest_remark_stage }} Stage)
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stage Details Modal -->
        <div class="modal fade" id="stageModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">{{ stageModal.title }} Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            ×
                        </button>
                    </div>
                    <div class="modal-body">
                        <table v-if="stageModal.title !== 'Wash Balance'" class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th class="text-center">Stage</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Remarks</th>
                                    <th class="text-center">Action By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, i) in stageModal.data" :key="i">
                                    <td class="text-center">{{ row.stage }}</td>
                                    <td class="text-center">{{ row.action_date }}</td>
                                    <td class="text-center">{{ row.qty }}</td>
                                    <td class="text-center">{{ row.remarks }}</td>
                                    <td class="text-center">{{ row.user }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <table v-else class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th class="text-center">Sent Date</th>
                                    <th class="text-center">Sent Qty</th>
                                    <th class="text-center">Receive Date</th>
                                    <th class="text-center">Receive Qty</th>
                                    <th class="text-center">Remaining Qty</th>
                                    <th class="text-center">Pending Days</th>
                                    <th class="text-center">Sent By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, index) in stageModal.data" :key="index">
                                    <td class="text-center">{{ index + 1 }}</td>
                                    <td class="text-center">{{ row.sent_date }}</td>
                                    <td class="text-center">{{ row.sent_qty }}</td>
                                    <td class="text-center">{{ row.receive_date || '-' }}</td>
                                    <td class="text-center">{{ row.receive_qty }}</td>
                                    <td :class="row.remaining_qty === 0 ? '' : 'text-danger font-weight-bold'">
                                        {{ row.remaining_qty }}
                                    </td>
                                    <td :class="row.pending_days > 2 && row.remaining_qty > 0 ? 'text-danger font-weight-bold' : ''">
                                        {{ row.pending_days }}
                                    </td>
                                    <td class="text-center">{{ row.sent_user }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- tna -->
        <TnaModal v-if="tnaModal" :req="tna_data" @hideModal="tnaModal = false" />
    </div>
</template>

<script>
import * as XLSX from "xlsx";
import TnaModal from './TnaModal'
export default {
    name: "SampleTrackingReport",
    data() {
        return {
            url: window.location.origin,
            loading: false,
            fields: {
                unit_id: null,
                b_id: null,
                from_date: null,
                to_date: null,
                from_pcd: null,
                to_pcd: null,
                from_srf: null,
                to_srf: null,
                style: null,
                selectedReq: null
            },
            tna_data:{},
            tnaModal:false,
            prodData: [],
            reqList: [],
            stageModal: {
                title: '',
                data: []
            },
            totalSummary: {
                totalQuantity: 0,
                totalProductionQty: 0,
                totalSubmission: 0,
                totalReject: 0,
                totalBalance: 0,
                totalCuttingQty: 0,
                totalWashSendQty: 0,
                totalWashReceivedQty: 0,
                totalFinishingQty: 0
            },
            requistionType: [
                { key: "Development Sample", value: "Development Sample" },
                { key: "Bulk Sample", value: "Bulk Sample" },
                { key: "Studio Sample", value: "Studio Sample" },
            ],
        }
    },
    props: ['attributes'],
    components: {
        TnaModal
    },
    computed: {
        //
    },
    methods: {
        searchDataHistory() {
           /* if (!this.fields.unit_id) {
                $.notify("Please select Unit", "error");
                return;
            }*/

            // Optional date validation
            if (this.fields.from_date && this.fields.to_date) {
                if (this.fields.from_date > this.fields.to_date) {
                    $.notify("From Date cannot be greater than To Date", "error");
                    return;
                }
            }

            this.loading = true;
            this.prodData = [];
            this.reqList = [];
            this.totalSummary = {
                totalQuantity: 0,
                totalProductionQty: 0,
                totalSubmission: 0,
                totalReject: 0,
                totalBalance: 0,
                totalCuttingQty: 0,
                totalWashSendQty: 0,
                totalWashReceivedQty: 0,
                totalFinishingQty: 0
            };

            axios.post(`${this.url}/merch/sample/sample_tracking_report_data`, this.fields)
                .then(res => {
                    this.loading = false;
                    this.prodData = res.data.data || [];
                    this.calculateTotals();
                })
                .catch(err => {
                    this.loading = false;
                    console.error(err);
                    $.notify("Failed to fetch data", "error");
                });
        },
        searchSampleReq(search) {
            if (search.length > 2) {
                this.reqList = [];
                axios
                    .get(`${this.url}/merch/sample/sample-requisition`, { params: { query: search } })
                    .then(response => {
                        this.reqList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching Req numbers:', error);
                    });
            }
        },
        calculateTotals() {
            let totalQuantity = 0;
            let totalProductionQty = 0;
            let totalSubmission = 0;
            let totalReject = 0;
            let totalBalance = 0;
            let totalCuttingQty = 0;
            let totalWashSendQty = 0;
            let totalWashReceivedQty = 0;
            let totalFinishingQty = 0;

            this.prodData.forEach(row => {
                const quantity = parseFloat(row.quantity) || 0;
                const deliveryQty = parseFloat(row.delivery_qty) || 0;
                const prodQty = parseFloat(row.production_qty) || 0;
                const cuttingQty = parseFloat(row.cutting_qty) || 0;
                const washSendQty = parseFloat(row.wash_send_qty) || 0;
                const washReceivedQty = parseFloat(row.wash_receive_qty) || 0;
                const finishingQty = parseFloat(row.finishing_qty) || 0;
                const rejectQty = parseFloat(row.reject_qty) || 0;
                const balance = quantity - deliveryQty;

                totalQuantity += quantity;
                totalProductionQty += prodQty;
                totalSubmission += deliveryQty;
                totalBalance += balance;
                totalCuttingQty += cuttingQty;
                totalWashSendQty += washSendQty;
                totalWashReceivedQty += washReceivedQty;
                totalFinishingQty += finishingQty;
                totalReject += rejectQty;
            });

            this.totalSummary = {
                totalQuantity: totalQuantity,
                totalProductionQty: totalProductionQty,
                totalReject: totalReject,
                totalSubmission: totalSubmission,
                totalBalance: totalBalance,
                totalCuttingQty: totalCuttingQty,
                totalWashSendQty: totalWashSendQty,
                totalWashReceivedQty: totalWashReceivedQty,
                totalFinishingQty: totalFinishingQty
            };
        },

        balanceClass(row) {
            if (!row.quantity || !row.delivery_qty) return '';

            const balance = row.quantity - (row.delivery_qty + row.reject_qty);
            return balance < 0 ? 'negative-balance' : '';
        },

        // New method to determine row class based on conditions
        getRowClass(data) {
            const washBalance = (data.wash_send_qty - data.wash_receive_qty) || 0;
            const buyerSubmission = Number(data.delivery_qty) || 0;
            const buyerSubmissionDate = data.required_date;

            // Only apply rule when wash balance > 0 AND buyer submission = 0
            if (washBalance > 0 || buyerSubmission === 0) {

                if (buyerSubmissionDate) {
                    const today = new Date();
                    const submissionDate = new Date(buyerSubmissionDate);

                    // Reset time for accurate date comparison
                    today.setHours(0, 0, 0, 0);
                    submissionDate.setHours(0, 0, 0, 0);

                    const diffTime = submissionDate - today;
                    const diffDays = diffTime / (1000 * 60 * 60 * 24);

                    // If date already passed
                    if (diffDays < 0) {
                        return 'row-danger';
                    }

                    // If date is within next 2 days (0, 1, or 2 days)
                    if (diffDays <= 2) {
                        return 'row-warning';
                    }

                    // More than 2 days → no color
                    return '';
                } else {
                    // No submission date → warning
                    return 'row-warning';
                }
            }

            return '';
        },

        // New method to determine Wash Balance cell class
        getWashBalanceClass(data) {
            const washBalance = (data.wash_send_qty - data.wash_receive_qty) || 0;
            
            // If wash balance is 0, no warning needed
            if (washBalance === 0) {
                return '';
            }

            // Parse wash send stage details to check pending days
            try {
                const sendData = JSON.parse(data.wash_send_stage_details || "[]");
                const receiveData = JSON.parse(data.wash_receive_stage_details || "[]");
                const today = new Date();

                // Check if any wash send has pending days > 2 and remaining qty > 0
                const hasWarning = sendData.some((send, index) => {
                    const receive = receiveData[index] || null;
                    const sentQty = Number(send.qty) || 0;
                    const receiveQty = receive ? Number(receive.qty) : 0;
                    const remainingQty = sentQty - receiveQty;

                    if (remainingQty > 0) {
                        const sentDate = new Date(send.action_date);
                        const diffTime = today - sentDate;
                        const pendingDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                        
                        return pendingDays > 2;
                    }
                    return false;
                });

                return hasWarning ? 'wash-balance-warning' : '';
            } catch (e) {
                console.error('Error parsing wash stage details:', e);
                return '';
            }
        },

        exportExcel() {
            if (!this.prodData.length) {
                $.notify("No data to export", "error");
                return;
            }

            const excelData = [];

            // ========================================
            // HEADER ROW
            // ========================================
            excelData.push([
                'Unit',
                'Buyer',
                'Style',
                'Requisition Category',
                'Requisition No',
                'SRF Date',
                'PCD',
                'Buyer Submission Date',
                'Start Date',
                'Quantity',
                'Cutting',
                'Sewing',
                'Wash Send',
                'Wash Receive',
                'Wash Balance',
                'Finishing',
                'Buyer Submission',
                'Reject',
                'Balance',
                'Creator',
                'Status',
                'Remarks',
                'Alert Status' // New column for Excel
            ]);

            // ========================================
            // DATA ROWS (Numeric columns stay numbers)
            // ========================================
            this.prodData.forEach(row => {
                const balance = (Number(row.quantity) || 0) -
                    ((Number(row.delivery_qty) || 0) + (Number(row.reject_qty) || 0));
                
                // Determine alert status for Excel
                const washBalance = (row.wash_send_qty - row.wash_receive_qty) || 0;
                const buyerSubmission = Number(row.delivery_qty) || 0;
                let alertStatus = '';
                
                if (washBalance > 0 && buyerSubmission === 0) {
                    if (row.required_date) {
                        const today = new Date();
                        const submissionDate = new Date(row.required_date);
                        today.setHours(0, 0, 0, 0);
                        submissionDate.setHours(0, 0, 0, 0);
                        
                        if (submissionDate < today) {
                            alertStatus = 'Overdue - Red';
                        } else {
                            alertStatus = 'Pending - Yellow';
                        }
                    } else {
                        alertStatus = 'Pending - Yellow';
                    }
                }

                excelData.push([
                    row.unit || '',
                    row.buyer || '',
                    row.style_no || '',
                    row.requisition_type || '',
                    row.req_no || '',
                    row.requisition_date || '',
                    row.pcd || '',
                    row.required_date || '',
                    row.sample_start_date || '',
                    row.quantity || '',
                    row.cutting_qty || '',
                    row.production_qty || '',
                    row.wash_send_qty || '',
                    row.wash_receive_qty || '',
                    (row.wash_send_qty - row.wash_receive_qty) || '',
                    row.finishing_qty || '',
                    row.delivery_qty || '',
                    row.reject_qty || '',
                    { v: Number(balance), t: "n" },
                    row.employee || '',
                    row.pcd_failed || '',
                    row.latest_remark || '',
                    alertStatus
                ]);
            });

            // ========================================
            // TOTAL ROW (numeric)
            // ========================================
            excelData.push([]);

            excelData.push([
                '', '', '', '', '',
                '', '', '', 'Total:',
                this.totalSummary.totalQuantity,
                this.totalSummary.totalCuttingQty,
                this.totalSummary.totalProductionQty,
                this.totalSummary.totalWashSendQty,
                this.totalSummary.totalWashReceivedQty,
                this.totalSummary.totalWashSendQty - this.totalSummary.totalWashReceivedQty,
                this.totalSummary.totalFinishingQty,
                this.totalSummary.totalSubmission,
                this.totalSummary.totalReject,
                this.totalSummary.totalBalance, '','', '', ''
            ]);

            // ========================================
            // CREATE SHEET PROPERLY (supports {v,t})
            // ========================================
            const ws = XLSX.utils.json_to_sheet([], { skipHeader: true });
            XLSX.utils.sheet_add_aoa(ws, excelData, { origin: "A1" });

            // ========================================
            // APPLY HEADER STYLING (bg-success + white text)
            // ========================================
            const headerRowIndex = 0;
            const headerLength = excelData[0].length;

            for (let col = 0; col < headerLength; col++) {
                const cellRef = XLSX.utils.encode_cell({ r: headerRowIndex, c: col });

                if (ws[cellRef]) {
                    ws[cellRef].s = {
                        fill: {
                            patternType: "solid",
                            fgColor: { rgb: "28A745" }   // bg-success
                        },
                        font: {
                            bold: true,
                            color: { rgb: "FFFFFF" }    // white text
                        }
                    };
                }
            }

            // ========================================
            // NEGATIVE BALANCE STYLING IN DATA ROWS
            // ========================================
            this.prodData.forEach((row, index) => {
                const excelRowIndex = index + 1; // +1 to skip header

                const balance = Number(row.quantity) - Number(row.delivery_qty);

                if (balance < 0) {
                    const cellRef = XLSX.utils.encode_cell({ r: excelRowIndex, c: 18 }); // Balance column index

                    if (ws[cellRef]) {
                        ws[cellRef].s = {
                            font: {
                                bold: true,
                                color: { rgb: "FF0000" }
                            }
                        };
                    }
                }
            });

            // ========================================
            // TOTAL ROW BOLD + RED IF NEGATIVE
            // ========================================
            const totalRowIndex = excelData.length - 1;
            const totalCols = [9, 10, 11, 12, 13, 14, 15, 16, 17, 18];

            totalCols.forEach(col => {
                const cellRef = XLSX.utils.encode_cell({ r: totalRowIndex, c: col });

                if (ws[cellRef]) {
                    ws[cellRef].s = { font: { bold: true } };

                    if (col === 18 && Number(this.totalSummary.totalBalance) < 0) {
                        ws[cellRef].s.font.color = { rgb: "FF0000" };
                    }
                }
            });

            // ========================================
            // EXPORT FILE
            // ========================================
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Sample Tracking Report");
            XLSX.writeFile(wb, "sample_tracking_report.xlsx");
        },

        openStageModal(title, stageDetails) {
            this.stageModal.title = title;
            if (title === 'Wash Balance') {

                const sendData = JSON.parse(stageDetails.wash_send_stage_details || "[]");
                const receiveData = JSON.parse(stageDetails.wash_receive_stage_details || "[]");

                const today = new Date();

                this.stageModal.data = sendData.map((send, index) => {

                    const receive = receiveData[index] || null;

                    const sentQty = Number(send.qty) || 0;
                    const receiveQty = receive ? Number(receive.qty) : 0;
                    const remainingQty = sentQty - receiveQty;

                    let pendingDays = '-';

                    if (remainingQty > 0) {
                        const sentDate = new Date(send.action_date);
                        const diffTime = today - sentDate;
                        pendingDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                    }

                    return {
                        sent_date: send.action_date,
                        sent_qty: sentQty,
                        receive_date: receive ? receive.action_date : null,
                        receive_qty: receiveQty,
                        remaining_qty: remainingQty,
                        pending_days: pendingDays,
                        sent_user: send.user || '-'
                    };
                });

            } else {
                if (!stageDetails || stageDetails === '[]') {
                    return;
                }

                let parsedData = [];

                try {
                    parsedData = typeof stageDetails === 'string'
                        ? JSON.parse(stageDetails)
                        : stageDetails;
                } catch (e) {
                    return;
                }

                if (!parsedData.length) return;
                this.stageModal.data = parsedData;
            }

            $('#stageModal').modal('show');
        },
        tnaData(req) {
          this.tna_data = req;
          this.tnaModal = true;
        },
        
    },

    watch: {
        prodData: {
            handler() {
                this.calculateTotals();
            },
            deep: true
        }
    },

    mounted() {

    }
}
</script>

<style scoped>
.negative-balance {
    color: red;
    font-weight: bold;
}

/* New class for Wash Balance warning */
.wash-balance-warning {
    color: #dc3545;
    font-weight: bold;
    background-color: rgba(220, 53, 69, 0.1);
}

.wash-balance-warning:hover {
    background-color: rgba(220, 53, 69, 0.2);
}

/* Row color classes */
.row-danger {
    background-color: #f8d7da !important;  /* Light red */
}

.row-danger td {
    background-color: #f8d7da !important;
}

.row-warning {
    background-color: #fff3cd !important;  /* Light yellow */
}

.row-warning td {
    background-color: #fff3cd !important;
}

.row-danger .clickable:hover,
.row-warning .clickable:hover {
    background-color: inherit !important;
    opacity: 0.9;
}

.table-container {
    position: relative;
    height: calc(100vh - 320px); /* Adjust this value based on your header height */
    overflow: auto;
    border: 1px solid #dee2e6;
}

.sticky-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.sticky-table thead {
    position: sticky;
    top: 0;
    z-index: 20;
}

.sticky-table thead tr:first-child th {
    position: sticky;
    top: 0;
    z-index: 21;
    border-bottom: 1px solid #dee2e6;
}

.sticky-table thead.summary-header {
    top: 41px; /* Height of the first header row */
}

.sticky-table thead.summary-header th {
    position: sticky;
    top: 41px; /* Height of the first header row */
    background-color: #f8f9fa !important;
    z-index: 19;
    border-bottom: 1px solid #dee2e6;
    padding: 8px;
}

.sticky-table tbody.scrollable-body {
    /* Body content will scroll naturally */
}

.clickable {
    cursor: pointer;
    font-weight: 600;
}

.clickable:hover {
    text-decoration: underline;
    color: #007bff;
}

.nowrap {
    white-space: nowrap;
}

/* Ensure table cells have proper borders */
.sticky-table th,
.sticky-table td {
    border: 1px solid #dee2e6;
    padding: 8px;
    vertical-align: middle;
}

/* Make sure the summary row stays visible when scrolling */
.summary-row th {
    background-color: #f8f9fa !important;
    font-weight: bold;
    color: #212529;
}

/* Optional: Add shadow to indicate scrollable area */
.table-container::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.table-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 1px;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>