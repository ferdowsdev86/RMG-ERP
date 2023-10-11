<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">Direct Stock Report (Month wise)</span>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="month" v-model="fields.store_month" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.product_id"
                                    label="product_type"
                                    :reduce="product => product.product_id"
                                    :filterable="false"
                                    :options="attributes.product_types"
                                    id="product_type_id"
                                    placeholder="product type ......"
                                >
                                </v-select>
                                <label for="product_type_id">Product Type</label>
                            </div>
                        </div>
                     
                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-cogs" aria-hidden="true"></i>Generate</button>
                                &nbsp;&nbsp; &nbsp;&nbsp; 
                                <a  :href="urldata" target="_blank" class="btn btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                    <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.product_id === null || fields.store_month === null">
                            <h4 v-if="fields.store_month === null" class="text-center text-red">Please Select Month</h4>
                            <h4 v-if="fields.product_id === null" class="text-center text-red">Please Select Type</h4>
                        </div>
                        <div v-else-if="po_loading">
                            <h4 class="text-center text-red">No Data Found</h4>
                        </div>
                        <div v-else>
                            <div v-if="loading" class="animationLoading" id="report">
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
                            <div class="row" id="printArea">
                                <!-- <div class="col-12"  > <a :href="urldata" target="_blank" class="btn btn-xs btn-success hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a></div> -->
                                <!-- <div class="col-12" v-html="renderHtml"></div> -->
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
        name: "DirectStoreReport",
        props: ["attributes"],
        data() {
            return {
                url: window.location.origin,
                loading: false,
                po_loading: false,
                fields: {
                    product_id: null,
                    store_month: ""
                },
                tableData: [],
                headerData: [],
                floors: [],
                urldata: "",
                renderHtml: "",
            };
        },
        computed: {},
        created() {
             this.fields.store_month = this.attributes.current_date;
        },
        methods: {
            filter() {
                const query = $.param(this.fields);
                if (this.fields.product_id === null) {
                    $.notify("Please Select Product Type", "error");
                } 
                else {
                    this.loading = true;
                    this.po_loading = false;

                    axios
                        .post(this.url + "/direct-inventory/direct_stock_excel_report", this.fields)
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.renderHtml = response.data.value;
                                var query = $.param(this.fields);
                                console.log(query,this.fields);
                               this.urldata = this.url+"/direct-inventory/stock_report?product_id=" + this.fields.product_id + "&store_month=" + this.fields.store_month+"&stl_ids="+this.fields.stl_ids+"&po_ids="+this.fields.po_ids; 
                            
                                this.loading = false;
                            } else {
                                $.notify(response.data.message, response.data.type);
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
                }
            },
        },
    };
</script>
<style scoped>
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
        z-index: 1;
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
</style>
