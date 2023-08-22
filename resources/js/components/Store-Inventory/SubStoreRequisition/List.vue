<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Sub Store Requisition List
                                    </v-card-title>
                                </div>

                                <div class="panel-body approval-panel-body web-view horizontal-scroll">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Code</th>
                                                <th>Unit</th>
                                                <th>Floor and Line</th>
                                                <th>Production Qty.</th>
                                                <th>Items</th>
                                                <th>Consumption</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="data.length == 0">
                                                <td colspan="8" class="text-center">No Records Found</td>
                                            </template>
                                            
                                            <tr v-else>
                                                <tr v-for="(row, key) in data" :key="key" style="line-height: 40px;">
                                                    <td>{{ row.date }}</td>
                                                    <td>{{ row.code }}</td>
                                                    <td>{{ row.unit.short_name }}</td>
                                                    <td>{{ row.floor_n_line }}</td>
                                                    <td>{{ row.prod_qty }}</td>
                                                    <td>{{ row.items.reduce((a, i) => a + ', ' + i) }}</td>
                                                    <td>{{ row.consumption }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-success" @click="viewDetails(row)"><i data-v-5d1ea584="" class="fa fa-eye"></i> View
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getRequisitionHistory"/>
                                </div>
                            </v-col>
                        </v-row>
                    </v-main>
                </v-app>
                <!-- <div class="row">
                    <div class="col-sm-12" style="width: 50%; float: left">
                        <h4 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            ">
                            Sub Store Requisition List
                        </h4>
                    </div>
                </div>
                <div class="row">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Code</th>
                                <th>Unit</th>
                                <th>Floor and Line</th>
                                <th>Production Qty.</th>
                                <th>Items</th>
                                <th>Consumption</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="data.length == 0">
                                 <td colspan="8" class="text-center">No Records Found</td>
                            </template>
                            
                            <tr v-else>
                                <tr v-for="(row, key) in data" :key="key" style="line-height: 40px;">
                                    <td>{{ row.date }}</td>
                                    <td>{{ row.code }}</td>
                                    <td>{{ row.unit }}</td>
                                    <td>{{ row.floor_n_line }}</td>
                                    <td>{{ row.prod_qty }}</td>
                                    <td>{{ row.items.reduce((a, i) => a + ', ' + i) }}</td>
                                    <td>{{ row.consumption }}</td>
                                    <td>
                                        <button type="button" class="btn btn-success" @click="viewDetails(row)"><i data-v-5d1ea584="" class="fa fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            </tr>
                        </tbody>
                    </table>
                    <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getRequisitionHistory"/>
                </div> -->
            </div>
            <!--Modal start-->

            <!-- add item modal -->
            <div id="viewRequisitionModal" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;" aria-modal="true" role="dialog">
                
                    <div role="document" class="modal-dialog modal-dialog-right-full" style="width: 60vw; right: -180px;">
                        <div class="modal-content"  style="padding-right: 160px;">
                            <div class="modal-header">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal"
                                   data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder"
                                    id="modal-title-right">Requisition Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div  v-if="requisition == null" class="animationLoading">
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
                                <div v-else id="content-result" class="modal-content-result row px-2">
                                    <div class="col-md-12 p-4">
                                        <div id="PrintArea" class="panel-body">
                                            <div class="row">
                                                <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px; position: relative;">
                                                    <div style="position: absolute; top: 25px; left: 15px;" class="logo"><img :src="`${requisition.unit.logo}`" alt="MBM GARMENTS LTD." style="max-height: 70px;"></div>
                                                    <table class="table table-borderless">
                                                        <tbody>
                                                        <tr>
                                                            <td style="text-align: center;">
                                                                <h3 style="margin: 0px; text-align: center; font-weight: 600;">{{ requisition.unit.name }}</h3>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: center;">
                                                                <h6 style="margin: 0px; text-align: center; font-weight: 600;" class="size-5em">
                                                                    {{ requisition.unit.address }}
                                                                </h6>
                                                            </td>
                                                        </tr>
                                                        <!-- <tr>
                                                            <td style="text-align: center;">
                                                                <h6 style="margin: 0px; text-align: center; font-weight: 600;"> Email:
                                                                    support@mbmdhaka.com.com ; Tel : 09611-411411
                                                                </h6>
                                                            </td>
                                                        </tr> -->
                                                        </tbody>
                                                    </table>

                                                    <table class="table table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                    <h4 style="margin: 10px 0 0; text-align: center; font-weight: 600; text-decoration: underline;" class="size-8em">Production Requisition</h4>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div class="col-12">
                                                    <table class="table table-bordered" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td class="size-6em"><strong>Code:</strong></td>
                                                                <td class="size-6em">{{ requisition.code }}</td>
                                                                <td class="size-6em"><strong>Date:</strong></td>
                                                                <td class="size-6em">{{ requisition.date }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="size-6em"><b>Unit:</b></td>
                                                                <td class="size-6em">{{ requisition.unit.name }}</td>
                                                                <td class="size-6em"><b>Floor (Line):</b></td>
                                                                <td class="size-6em">{{ requisition.floor_n_line }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="size-6em"><b>Operation: </b></td>
                                                                <td class="size-6em">{{ requisition.operation }}</td>
                                                                <td class="size-6em"><b>Order Code: </b></td>
                                                                <td class="size-6em">{{ requisition.order }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="size-6em"><b>Prod Qty:</b></td>
                                                                <td class="size-6em">{{ requisition.prod_qty }}</td>
                                                                <td class="size-6em"><b>Created By:</b></td>
                                                                <td class="size-6em">{{ requisition.created_by }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                    <table class="table table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                    <h4 style="text-align: center; font-weight: 600; text-decoration: underline;" class="size-8em">Issued Items</h4>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <table class="table table-bordered" style="width: 100% !important;">
                                                        <thead>
                                                            <tr class="text-center">
                                                                <th class="text-left size-6em" width="10%">SL</th>
                                                                <th class="text-left size-6em" width="50%">Item</th>
                                                                <th class="text-right size-6em" width="20%">Consumption</th>
                                                                <th class="text-center size-6em" width="20%">Quantity</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(r, i) in requisition.details" :key="i">
                                                                <td class="text-left size-6em">{{ i + 1 }}</td>
                                                                <td class="text-left size-6em">{{ r.item }}</td>
                                                                <td class="text-right size-6em">{{ r.consumption }}</td>
                                                                <td class="text-center size-6em">{{ r.total_iss_qty }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <table class="table table-borderless mt-5 signature" style="width: 100% !important;">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center size-6em">{{ requisition.received_by }}</td>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center size-6em">{{ requisition.created_by }}</td>
                                                                <td class="text-center">&nbsp;</td>
                                                                <td class="text-center">&nbsp;</td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center size-6em" style="border-top: 1px solid #000;">Received By</th>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center size-6em" style="border-top: 1px solid #000;">Issued By</th>
                                                                <th class="text-center">&nbsp;</th>
                                                                <th class="text-center">&nbsp;</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                                    @click="$('#viewRequisitionModal').modal('hide');"><i class="las la-times"></i> Cancel
                                </a>
                                <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0">
                                    <i class="fa fa-print"></i> Print
                                </button>
                            </div>
                        </div>
                    </div>
            </div>

            
        </div>
        <div class="report-section" id="report-section-container">
            <template v-if="showReqitionables">
                <Requisitionables v-if="showReqitionables" :data="data.requisitionables" @save="save" />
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
            </template>
        </div>
    </div>
</template>
<script>
// import Requisitionables from "./Requisitionables.vue";
import Pagination from 'vue-pagination-2';

export default {
    name: "SubStoreRequisition",
    data() {
        return {
            fields: {
                unit_id: null,
                opr_id: 2,
                production_date: null,
                line_id: null,
            },
            data: [],
            links: {},
            meta: {
                per_page: 10,
                total: 0
            },
            requisition: null,
            page: 1,
            showReqitionables: false,
            loading: false,
            errors: [],
        };
    },
    props: ["attributes"],
    components: { Pagination },
    mounted() {
        this.getRequisitionHistory();
    },
    methods: {
        getRequisitionHistory() {
            axios
                .post('/store_inventory/requisition/sub-store-requisition-history', { 
                    unit_id: this.fields.unit_id,
                    opr_id: this.fields.opr_id,
                    production_date: this.fields.production_date
                })
                .then(response => {
                    this.data = response.data.data;
                    console.log(this.data)
                    this.links = response.data.link;
                    this.meta = response.data.meta;
                })
                .catch(error => {
                    if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");
                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
        },
        viewDetails(requisition) {

            $("#viewRequisitionModal").modal('show');

            this.$nextTick(() => {
                this.requisition = Object.assign({}, requisition);
            });
        },
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/odc-from-bank.css",
                    base_url + "/assets/css/print/store/issued-requisition.css",
                ],
            });

            print.render(document.getElementById("PrintArea"));
        },
    },
};
</script>
<style scoped>

.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.form-control {
    height: 28px;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
    margin-bottom: 20px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
</style>
