<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <p class="accordion-title">
                    <div class="row">
                        <div class="col-2 pb-0 pr-0">
                            <span class="header-title"> Production MTD Report </span>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group mb-0 has-float-label has-required">
                                <input type="date" v-model="fields.production_date" class="form-control" id="production-date" required />
                                <label for="production-date">Production Date</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select id="unit" class="select-data" v-model="fields.unit_id"
                                    :options="Object.values(attributes.units)" label="label"
                                    :reduce="(item) => item.value"
                                    placeholder="Select Unit..."></v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select id="b_id" class="select-data" v-model="fields.buyer_id"
                                    :options="Object.values(attributes.buyers)" label="label"
                                    :reduce="(item) => item.value"
                                    placeholder="Select buyer..."></v-select>
                                <label for="b_id">Buyer</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_ids" :options="styleList"  @search="onStyleSearch" label="stl_no" :reduce="style=>style.stl_id" id="style_id" placeholder="Type to search style ..." multiple>
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="style_id">Style</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.order_ids" :filterable="true" :options="orderList" label="order_code" :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.po_id" :filterable="true" :options="poList" label="label" :reduce="(item) => item.value" id="po_id" @search="onPoSearch" placeholder="Search Po No. ...">
                                    <template slot="no-options">
                                        Type to search Po No. ...
                                    </template>
                                </v-select>
                                <label for="po_id">PO</label>
                            </div>
                        </div>

                        <div class="col pb-0 pl-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="submit()"><i
                                        class="fa fa-search"></i> </button>
                            </div>
                        </div>
                        <div class="col pb-0 pl-0 align-self-end" v-if="prodData != null">
                            <a @click="downloadProductionReport" class="btn btn-sm btn-outline-primary rounded-pill mb-3 pull-right"><i class="las la-file-excel"></i> Excel</a>
                        </div>
                    </div>
                    </p>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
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
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm text-center">
                                        <thead class="thead-light">
                                            <tr>
                                                <th rowspan="2">SL</th>
                                                <th rowspan="2">Buyer</th>
                                                <th rowspan="2">Style</th>
                                                <th rowspan="2">Season</th>
                                                <th rowspan="2">Order</th>
                                                <th rowspan="2">PO</th>
                                                <th rowspan="2">Color</th>
                                                <th rowspan="2">PO Qty</th>
                                                <th rowspan="2">PO Ex Fty</th>

                                                <th colspan="2">Cutting</th>
                                                <th colspan="4">Sewing</th>
                                                <th colspan="4">Wash</th>
                                                <th colspan="4">Finishing</th>
                                                <th colspan="2">Shipment</th>
                                            </tr>

                                            <tr>
                                                <th>Today</th>
                                                <th>MTD</th>

                                                <th>In Today</th>
                                                <th>In MTD</th>
                                                <th>Out Today</th>
                                                <th>Out MTD</th>

                                                <th>In Today</th>
                                                <th>In MTD</th>
                                                <th>Out Today</th>
                                                <th>Out MTD</th>

                                                <th>In Today</th>
                                                <th>In MTD</th>
                                                <th>Out Today</th>
                                                <th>Out MTD</th>

                                                <th>Today</th>
                                                <th>MTD</th>
                                            </tr>
                                        </thead>
                                        <template v-if="prodData != null">
                                            <tbody>
                                                <tr v-for="row in prodData.details" :key="row.sl">
                                                    <td>{{ row.sl }}</td>
                                                    <td>{{ row.buyer }}</td>
                                                    <td>{{ row.style }}</td>
                                                    <td>{{ row.season }}</td>
                                                    <td>{{ row.order }}</td>
                                                    <td>{{ row.po_no }}</td>
                                                    <td>{{ row.color }}</td>
                                                    <td class="text-right">{{ row.po_qty }}</td>
                                                    <td class="text-right">{{ row.po_ex_fty }}</td>

                                                    <td class="text-right">{{ row.cutting_today }}</td>
                                                    <td class="text-right">{{ row.cutting_mtd }}</td>

                                                    <td class="text-right">{{ row.sewing_in_today }}</td>
                                                    <td class="text-right">{{ row.sewing_in_mtd }}</td>
                                                    <td class="text-right">{{ row.sewing_out_today }}</td>
                                                    <td class="text-right">{{ row.sewing_out_mtd }}</td>

                                                    <td class="text-right">{{ row.wash_in_today }}</td>
                                                    <td class="text-right">{{ row.wash_in_mtd }}</td>
                                                    <td class="text-right">{{ row.wash_out_today }}</td>
                                                    <td class="text-right">{{ row.wash_out_mtd }}</td>

                                                    <td class="text-right">{{ row.finish_in_today }}</td>
                                                    <td class="text-right">{{ row.finish_in_mtd }}</td>
                                                    <td class="text-right">{{ row.finish_out_today }}</td>
                                                    <td class="text-right">{{ row.finish_out_mtd }}</td>

                                                    <td class="text-right">{{ row.shipment_today  }}</td>
                                                    <td class="text-right">{{ row.shipment_mtd  }}</td>
                                                </tr>
                                            </tbody>

                                            <tfoot v-if="prodData.summary">
                                                <tr class="font-weight-bold bg-light">
                                                    <td colspan="7">Total</td>

                                                    <td class="text-right">{{ prodData.summary.total_po_qty }}</td>
                                                    <td class="text-right">&nbsp;</td>

                                                    <td class="text-right">{{ prodData.summary.total_cutting_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_cutting_mtd }}</td>

                                                    <td class="text-right">{{ prodData.summary.total_sewing_in_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_sewing_in_mtd }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_sewing_out_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_sewing_out_mtd }}</td>

                                                    <td class="text-right">{{ prodData.summary.total_wash_in_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_wash_in_mtd }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_wash_out_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_wash_out_mtd }}</td>

                                                    <td class="text-right">{{ prodData.summary.total_finish_in_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_finish_in_mtd }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_finish_out_today }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_finish_out_mtd }}</td>

                                                    <td class="text-right">{{ prodData.summary.total_shipment_today  }}</td>
                                                    <td class="text-right">{{ prodData.summary.total_shipment_mtd  }}</td>
                                                </tr>
                                            </tfoot>
                                        </template>
                                        <template v-else>
                                            <tbody>
                                                <tr>
                                                    <td colspan="21" class="text-center">Please select your input and Submit!</td>
                                                </tr>
                                            </tbody>
                                        </template>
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
    props: [ 'attributes' ],
    data() {
        return {
            url: window.location.origin,
            lineLoadingLoader: false,
            loading: false,
            po_loading: false,
            fields: {
                unit_id: null,
                production_date: null,
                buyer_id: null,
                stl_ids: [],
                order_ids: [],
                po_ids: [],
                po_id: null,
            },
            prodData: null,
            styleList: [],
            orderList: [],
            poList: [],
        }
    },
    computed: {
        
    },
    created() {
        // this.fields.production_date = this.attributes.current_date;
    },
    methods: {
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    // this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            let prevStyleList = [];
                            this.fields.stl_ids.forEach((itm) => {
                                console.log("searching for: " + itm)
                                let idx = this.styleList.findIndex(item => item.stl_id == itm);
                                console.log("got the index: " + idx)

                                if (idx != -1) {
                                    prevStyleList.push(this.styleList[idx]);
                                }
                            });
                            console.log(prevStyleList)
                            console.log([
                                ...prevStyleList,
                                ...response.data
                            ]);

                            this.styleList = [
                                ...prevStyleList,
                                ...response.data
                            ].filter((item, index, self) =>
                                index === self.findIndex(itm => itm.stl_id === item.stl_id)
                            );

                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    // this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            let prevOrderList = [];
                            this.fields.order_ids.forEach((itm) => {
                                let idx = this.orderList.findIndex(item => item.order_id == itm);

                                if (idx != -1) {
                                    prevOrderList.push(this.orderList[idx]);
                                }
                            })
                            this.orderList = [
                                ...prevOrderList,
                                ...response.data
                            ].filter((item, index, self) =>
                                index === self.findIndex(itm => itm.order_id === item.order_id)
                            );
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onPoSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    // this.order_list = [];
                    axios.get(`/production/po-list-select?search_text=${search}`)
                        .then((response) => {
                            let prevPoList = [];
                            this.fields.po_ids.forEach((itm) => {
                                let idx = this.poList.findIndex(item => item.value == itm);

                                if (idx != -1) {
                                    prevPoList.push(this.prevPoList[idx]);
                                }
                            })
                            this.poList = [
                                ...prevPoList,
                                ...response.data
                            ].filter((item, index, self) =>
                                index === self.findIndex(itm => itm.value === item.value)
                            );
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        submit()
        {
            this.loading = true;
            axios.post(`${this.url}/production/production-mtd-report`, this.fields)
                .then(res => {
                    console.log(res.data)
                    this.loading = false;
                    this.prodData = res.data
                    console.log(this.prodData)
                })
        },
        downloadProductionReport() {
            axios.post('/production/production-mtd-report-excel', this.fields, {
                responseType: 'blob'
            })
            .then(response => {
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');

                link.href = url;
                link.setAttribute('download', 'production_summary_report.xlsx');
                document.body.appendChild(link);
                link.click();

                link.remove();
                window.URL.revokeObjectURL(url);
            })
            .catch(error => {
                console.log(error);
                this.errors = true;
            });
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

