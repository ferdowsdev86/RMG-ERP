<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <p class="accordion-title">
                    <div class="row">
                        <div class="col-2 pb-0 pr-0">
                            <span class="header-title"> PO Wise Production Tracking </span>
                        </div>
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <input id="po" type="text" class="text form-control" placeholder="PO" v-model="fields.po_no" autocomplete="off">
                                <label for="po"> PO</label>
                            </div>
                        </div>

                        <div class="col-1 pb-0 pl-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="searchPoHistory()"><i
                                        class="fa fa-search"></i> </button>
                            </div>
                        </div>
                        <div class="col-7 pb-0 pl-0 align-self-end" v-if="prodData.length > 0">
                            <a target="_blank" :href="`${url}/production/po-production-tracking?po_no=${fields.po_no}&action=download&type=excel`" class="btn btn-sm btn-outline-primary rounded-pill mb-3 pull-right"><i class="las la-file-excel"></i> Excel</a>
                            <a target="_blank" :href="`${url}/production/po-production-tracking?po_no=${fields.po_no}&action=download&type=csv`" class="btn btn-sm btn-outline-info rounded-pill mb-3 mr-3 pull-right"><i class="las la-file-csv"></i> CSV</a>
                        </div>
                    </div>
                    </p>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.po_no === null">
                            <h4 class="text-center text-red">Please Select A PO No</h4>
                        </div>
                        <div v-else>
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
                            <div v-else class="">

                                <div class="cost_making">
                                    <table
                                        class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                        <thead>
                                            <tr>
                                                <th>Unit</th>
                                                <th>Date</th>
                                                <th>Line Name</th>
                                                <th>Operation</th>
                                                <th>Status</th>
                                                <th>Order</th>
                                                <th>Style</th>
                                                <th>PO</th>
                                                <th>Color</th>
                                                <th>Color Qty</th>
                                                <th>Prod. Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(unitWise, d) in prodData">
                                                <template v-for="(dateWise, u) in unitWise.values">
                                                    <template v-for="(lineWise, l) in dateWise.values">
                                                        <template v-for="(oprWise, o) in lineWise.values">
                                                            <template v-for="(statusWise, s) in oprWise.values">
                                                                <tr v-for="(prod, p) in statusWise.values">
                                                                    <td style="transform: rotate(270deg);" :style="`font-size: ${unitWise.row_count}; padding: 0;`" v-if="d == 0 && u == 0 && l == 0 && o == 0 && s == 0 && p == 0" :rowspan="unitWise.row_count">{{ prod.hr_unit_short_name }}</td>
                                                                    <td v-if="l == 0 && o == 0 && s == 0 && p == 0" :rowspan="dateWise.row_count">{{ prod.prod_date }}</td>
                                                                    <td v-if="o == 0 && s == 0 && p == 0" :rowspan="lineWise.row_count">{{ prod.hr_line_name }}</td>
                                                                    <td v-if="s == 0 && p == 0" :rowspan="oprWise.row_count">{{ prod.opr_name }}</td>
                                                                    <td v-if="p == 0" :rowspan="statusWise.row_count">{{ prod.status }}</td>
                                                                    <td>{{ prod.order_code }}</td>
                                                                    <td>{{ prod.stl_no }}</td>
                                                                    <td>{{ prod.po_no }}</td>
                                                                    <td>
                                                                        {{ prod.clr_name }}
                                                                        <small>{{ prod.clr_code ? `(${prod.clr_code})` : '' }}</small>
                                                                    </td>
                                                                    <td>{{ prod.po_qty }}</td>
                                                                    <td :style="prod.prod_qty == '0' ? 'color: crimson': 'color: black'">{{ prod.prod_qty }}</td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </template>
                                            </template>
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
</template>

<script>

export default {
    name: "PoWiseProductionTracking",
    data() {
        return {
            url: window.location.origin,
            lineLoadingLoader: false,
            loading: false,
            po_loading: false,
            fields: {
                po_id: null,
                po_no: null,
            },
            prodData: [],
        }
    },
    computed: {
        
    },
    created() {
        // this.fields.production_date = this.attributes.current_date;
    },
    methods: {
        searchPoHistory()
        {
            this.loading = true;
            axios.post(`${this.url}/production/po-production-tracking`, { po_no: this.fields.po_no })
                .then(res => {
                    this.loading = false;
                    this.prodData = res.data
                    console.log(this.prodData)
                })
        }
    }
}
</script>
<style scoped>.modal-open .apps-modal .modal-dialog {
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

@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}</style>

