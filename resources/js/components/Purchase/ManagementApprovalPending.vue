<template>
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0"> Local Bills </h3>
            </div>
            <!-- Table -->
            <div class="card-body">
                <!-- Unit (Multiple) -->
                <!-- <div class="col-2 pb-0 pr-0">
                    <div class="form-group has-float-label select-search-group">
                        <v-select multiple v-model="fields.unit_ids" :options="attributes.unit"
                            label="hr_unit_short_name" :reduce="u => u.hr_unit_id" placeholder="Select Units" />
                        <label>Units</label>
                    </div>
                </div> -->

                <!-- Search Button -->
                <!-- <div class="col-2 pb-0">
                    <button class="btn btn-success" @click="searchDataHistory">
                        <i class="fa fa-search"></i> Search
                    </button>
                </div> -->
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
                <template v-else>
                    <div v-if="rspData.length" class="row">
                        <div class="col-lg-12">
                            <table class="table table-bordered table-sm mb-0">
                                <thead class="bg-primary text-center text-white sticky-head">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Unit</th>
                                        <th>Bill No</th>
                                        <th>PO No</th>
                                        <th>Supplier</th>
                                        <th>Bill Date</th>
                                        <th>Submitted by</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(dt, i) in rspData" :key="i">
                                        <td>{{ i+1 }}</td>
                                        <td class="text-center">{{ dt.unit }}</td>
                                        <td class="text-center">
                                            <a class="text-primary" @click="approveBill(dt)">{{ dt.bill_no }}</a>
                                        </td>
                                        <td class="text-center">{{ dt.po_no }}</td>
                                        <td>{{ dt.supplier }}</td>
                                        <td class="text-center">{{ dt.bill_date }}</td>
                                        <td>{{ dt.createdby }}</td>
                                        <td class="text-right">{{ dt.bill_amount }}</td>
                                    </tr>
                                    <tr v-if="rspData.length == 0">
                                        <td colspan="8" class="text-danger text-center">
                                            No Record Found
                                        </td>
                                    </tr>
                                </tbody>
                            </table>    
                        </div>
                    </div>
                </template>                
            </div>
        </div>

        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Approve</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-3 text-right">
                                        <b>Bill Approve &nbsp;&nbsp;: </b>
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-success">Approve </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input type="checkbox" v-model="fields.bill_approve" @change="approveChanged">
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-danger">Reject </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input type="checkbox" v-model="fields.bill_reject" @change="rejectChanged">
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="2" v-model="fields.comment" id="comment"></textarea>
                                            <label for="comment">Comment</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-danger btn-sm text-white" @click="confirmDialog = false"><i class="fa fa-times" aria-hidden="true"></i> Close</button>
                            <button  type="button" class="btn btn-success btn-sm text-white" @click="statusChange" :disabled="btnLoader">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "LocalBills",

    props: ["attrs"],

    data() {
        return {
            url: window.location.origin,
            loading: false,
            confirmDialog: false,
            btnLoader: false,

            fields: {
                bill_approve: false,
                bill_reject: false,
                comment: "",
                bill_id: ""
            },

            rspData: [],
            showHeader: false,

            header: {
                supplier: "",
                units: "",
                from: "",
                to: ""
            },

            totalSummary: {
                totalDebit: 0,
                totalCredit: 0
            }
        };
    },

    computed: {
        
    },

    created(){
        this.getList();
    },

    methods: {
        approveChanged() {
            if (this.fields.bill_approve) {
                this.fields.bill_reject = false;
            }
        },
        rejectChanged() {
            if (this.fields.bill_reject) {
                this.fields.bill_approve = false;
            }
        },
        statusChange(){
            if(this.btnLoader){
                return;
            }
            this.btnLoader =true;
            axios.post("/pms/management/local-bill-status/" + this.fields.bill_id, this.fields).then((response) => {
                this.btnLoader  = false;
                $.notify(response.data.message,response.data.type);
                if (response.data.type === 'success') {
                    this.getList();
                    this.fields = {
                        bill_approve: false,
                        bill_reject: false,
                        comment: "",
                        bill_id: ""
                    };
                    this.confirmDialog = false;
                }
            });
        },
        approveBill(dt){
            this.confirmDialog = true;
            this.fields.bill_id = dt.id;
        },
        getList() {
            this.loading = true;
            this.rspData = [];
            this.showHeader = false;

            axios
            .get('/pms/management/local-bills-data')
            .then(res => {
                this.loading = false;
                this.rspData = res.data;
                console.log(this.rspData);
                console.log(this.rspData.length);
            })
            .catch(() => {
                this.loading = false;
                $.notify("Failed to load data", "error");
            });
        }
    }
};
</script>

<style scoped>
.sticky-head {
    position: sticky;
    top: 0;
    z-index: 5;
}

.has-float-label label {
    font-size: 12px;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.text-right {
    text-align: right !important;
}
</style>