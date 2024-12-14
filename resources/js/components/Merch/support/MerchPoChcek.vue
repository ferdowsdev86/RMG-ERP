<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="text" name="po_id" class="form-control" id="po" v-model="fields.po_id" placeholder="PO No.">
                                <!-- <v-select v-model="fields.order_id" :options="attributes.order_list" label="order_code" :reduce="order => order.order_id" multiple placeholder="Choose Order..." id="order"> </v-select> -->
                                <label for="po">PO</label>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <button type="button" class="btn btn-outline-success btn-md" @click="getPO()"><i class="fa fa-search"></i>Submit</button>
                        </div>
                    </div>
                </div>
            </div>

            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="po_loading">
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
                                    <div class="col-12">
                                        <div class="table-responsive" id="printArea">
                                            <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="bg-info text-center" width="2%">SL.</th>
                                                            <th scope="col" class="bg-info" width="15%">ORDER</th>
                                                            <th scope="col" class="bg-info" width="10%">PO</th>
                                                            <th scope="col" class="bg-info" width="15%">REF PO</th>
                                                            <th scope="col" class="bg-info" width="15%">PO QTY</th>
                                                            <th scope="col" class="bg-info" width="15%">PO EX FTY</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="resultData.length > 0">
                                                            <template v-for="( data, k ) in this.resultData">
                                                                <tr>
                                                                    <th scope="row" class="text-center">{{ k + 1 }}</th>
                                                                    <td>{{ data.order_code }}</td>
                                                                    <td>{{ data.po_no }}</td>
                                                                    <td class="text-danger">{{ data.ref_po_no }}</td>
                                                                    <td>{{ data.po_qty }}</td>
                                                                    <td>{{ data.po_ex_fty }}</td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </tbody>
                                                <br>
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
</template>
<script>
    export default {
        name: "support_merch_po_check",
        data() {
            return {
                po_loading: false,
                loading: false,
                fields: {
                    po_id: [],
                },
                resultData: []
            };
        },
        methods: {
            getPO() {
                this.loading = true;
                axios
                    .post(`/merch/support/merch_po_check?po_id=${this.fields.po_id}`)
                    .then((response) => {
                        this.resultData = response.data;
                        this.loading = false;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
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
