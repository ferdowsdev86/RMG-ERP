<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active mt-2">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">Cut Plan Statement</span>
                        </div>

                        <div class="col pb-0 pr-0">
                            <div
                                class="form-group has-float-label has-required select-search-group"
                            >
                                <v-select
                                    v-model="fields.stl_id"
                                    :filterable="false"
                                    @input="getOrderList"
                                    :options="style_list"
                                    label="stl_no"
                                    :reduce="(stl) => stl.stl_id"
                                    @search="onSearch"
                                    id="stl_no"
                                    placeholder="Search Style No. ..."
                                >
                                    <template slot="no-options">
                                        Type to search Style No. ...
                                    </template>
                                </v-select>
                                <label for="stl_no">Style No.</label>
                            </div>
                        </div>

                        <div class="col pb-0 pr-0">
                            <div
                                class="form-group m-0 has-float-label select-search-group"
                            >
                                <v-select
                                    v-model="fields.order_id"
                                    :options="orderList"
                                    label="order_code"
                                    :reduce="(order) => order.order_id"
                                    id="order_id"
                                    placeholder="Type to search po ..."
                                >
                                    <template slot="no-options">
                                        Type to search order ...
                                    </template>
                                </v-select>
                                <label for="order_id">MBM Order No.</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-success"
                                    @click="filter()"
                                >
                                    <i class="fa fa-search"></i> Generate
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.stl_id === null">
                            <h4 class="text-center text-red">
                                Select Style First
                            </h4>
                        </div>
                        <div v-else-if="po_loading">
                            <h4 class="text-center text-red">No Data Found</h4>
                        </div>
                        <div v-else>
                            <div
                                v-if="loading"
                                class="animationLoading"
                                id="report"
                            >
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
                                <div
                                    class="row"
                                    id="printArea"
                                    v-if="
                                        this.resultData.b_name
                                    "
                                >
                                    <div class="col-12 pt-0">
                                        <div class="w-100">
                                            <table
                                                class="table table-borderless mb-3"
                                            >
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            <h4
                                                                class="font-weight-bolder"
                                                            >
                                                                STATEMENT
                                                            </h4>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table
                                                class="table table-borderless"
                                            >
                                                <tbody>
                                                    <tr>
                                                        <td><b>BUYER:</b>
                                                            {{
                                                                this.resultData.b_name
                                                            }}
                                                        </td>
                                                        <td class="text-center">
                                                            <b>STYLE:</b>
                                                            {{
                                                                this.resultData.stl_no
                                                            }}
                                                        </td>
                                                        <td class="text-center">
                                                            <b>MBM ORDER NO:</b>
                                                            {{
                                                                this.resultData.order_code
                                                            }}
                                                        </td>
                                                        <td class="text-right">
                                                            <b>EXTRA %:</b>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="table-wrapper">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2">
                                                                <input type="checkbox" v-model="selectAll" @click="(selectAllRows($event))">
                                                            </th>
                                                            <th colspan="2">
                                                                Inseam
                                                            </th>
                                                            <th :colspan="val.colspan" :key="i" v-for="(val,i) in inseamList">{{ val.inseamNo }}</th>
                                                            <th>All</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2">
                                                                Size
                                                            </th>
                                                            <template v-for="(val,i) in inseamList">
                                                                <th :key="i" v-for="(size,i) in val.sizes">{{ size }}</th>
                                                            </template>
                                                            
                                                            <th>Total</th>
                                                            <th>Shade</th>
                                                            <th>Shrink</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(po, i) in poData">
                                                            <td>
                                                                <input type="checkbox" v-model="po.selected" @click="handleCheckboxClick($event, po.po_id)">
                                                            </td>
                                                            <th>{{ i + 1 }}</th>
                                                            <th class="text-center">
                                                                {{ po.po_no }}
                                                            </th>
                                                           
                                                            <td v-for="(size,j) in po.sizes" :key="i+'_'+j">{{ size.size_qty }}</td>
                                                            <td class="text-right">
                                                                {{Object.values(po.sizes).reduce((total,size) => parseInt(total) + parseInt(size.size_qty || 0),0)}}
                                                            </td>
                                                            <td class="text-right">
                                                                {{ getShadeValue(po.po_id) }}
                                                            </td>
                                                            <td class="text-right">
                                                                {{ getBundleCutValue(po.po_id) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <br />
                                            <table
                                                class="table table-borderless mb-3"
                                            >
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            <h4
                                                                class="font-weight-bolder"
                                                            >
                                                                DETAILS
                                                            </h4>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br />
                                            <!-- // Details Table -->
                                            <div class="table-wrapper">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="2">
                                                                Inseam
                                                            </th>
                                                            <th :colspan="val.colspan" :key="i" v-for="(val,i) in inseamList">{{ val.inseamNo }}</th>
                                                            <th>All</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2">
                                                                Size
                                                            </th>
                                                            <template v-for="(val,i) in inseamList">
                                                                <th :key="i" v-for="(size,i) in val.sizes">{{ size }}</th>
                                                            </template>
                                                            
                                                            <th>Total</th>
                                                            <th>Date</th>
                                                            <th>Line No.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(po, i) in clonedPoData">
                                                            <th>{{ i + 1 }}</th>
                                                            <th class="text-center">
                                                                {{ po.po_no }}
                                                            </th>
                                                           
                                                            <td v-for="(size,j) in po.sizes" :key="i+'_'+j">
                                                                <input type="number" class="form-control" @input="onChange($event, po.po_id)" style="width:50px" />
                                                            </td>

                                                            <td class="text-right">
                                                                {{Object.values(po.sizes).reduce((total,size) => parseInt(total) + parseInt(size.size_qty || 0),0)}}
                                                            </td>
                                                            <td class="text-right">
                                                                <input
                                                                    type="date"
                                                                    class="form-control"
                                                                />
                                                            </td>
                                                            <td class="text-right">
                                                                <select
                                                                    name=""
                                                                    id=""
                                                                    class="form-control"
                                                                    style="
                                                                        width: 100px;
                                                                    "
                                                                    placehoolder="Select Style"
                                                                >
                                                                    <option>
                                                                        Select One
                                                                    </option>
                                                                    <option
                                                                        value=""
                                                                    >
                                                                        Option 1
                                                                    </option>
                                                                    <option
                                                                        value=""
                                                                    >
                                                                        Option 2
                                                                    </option>
                                                                    <option
                                                                        value=""
                                                                    >
                                                                        Option 3
                                                                    </option>
                                                                    <option
                                                                        value=""
                                                                    >
                                                                        Option 4
                                                                    </option>
                                                                </select>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DefectProductionReport",
    props: ["attributes"],
    data() {
        return {
            url: window.location.origin,
            loading: false,
            po_loading: false,
            fields: {
                stl_id: null,
            },
            style_list: [],
            orderList: [],
            resultData: [],
            poData: [],
            clonedPoData: [],
            inseamList: [],
            poSizeList: [],
            bundleCut: [],
            sizeList: [],
            selectAll: false,
        };
    },
    computed: {
        getBundleCutValue() {
            return (poId) => {
                const bundle = this.bundleCut.find((value) => value.po_id == poId);
                if (bundle && bundle.body) {
                    const parts = bundle.body.split('(');
                    if (parts.length >= 2) {
                        const secondPart = parts[1].trim();
                        return secondPart.slice(0, -1);
                    } else {
                        return 0;
                    }
                } else {
                    return 0;
                }
            };
        },
        getShadeValue() {
            return (poId) => {
                const bundle = this.bundleCut.find((value) => value.po_id == poId);
                if (bundle && bundle.shade) {
                    return bundle.shade;
                }else{
                    return 0;
                }
            };
        },
    },
    created() {
        // this.fields.stl_id = selectedStyle.text;
    },
    methods: {
        onSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.style_list = [];
                    axios
                    .get(`/production/bundle-cut-style-list?search_text=${search}`)
                        .then((response) => {
                            this.style_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 800);
            }
        },
        getOrderList: function () {
            if (this.fields.stl_id) {
                this.orderList = [];
                axios
                    .get(
                        `/production/style-wise-order-list/${this.fields.stl_id}`
                    )
                    .then((response) => {
                        console.log(response);
                        this.orderList = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        filter() {
            const query = $.param(this.fields);
            console.log("this.fields", this.fields);
            if (this.fields.stl_id === null) {
                $.notify("Please Select Style", "error");
            } else if (this.fields.order_id === null) {
                $.notify("Please Select Order", "error");
            } else {
                this.loading = true;
                this.po_loading = false;

                axios
                    .get(
                        `/production/cut-plan-data/${this.fields.order_id}`
                    )
                    .then((response) => {
                        console.log("response", response);
                        if (response.data.type === "success") {
                            this.resultData = response.data.result;
                            this.poData = response.data.poList;
                            this.inseamList = response.data.inseamList;
                            this.poSizeList = response.data.poSizeList;
                            this.sizeList = response.data.sizeList;
                            this.dataList = response.data.dataList;
                            this.bundleCut = response.data.bundleCut;
                            this.loading = false;
                            console.log("poData", this.poData);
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
        selectAllRows(event) {
            if (event.target.checked === false) {
                this.clonedPoData = [];
                this.poData.forEach((po) => (po.selected = false));
            } else {
                this.clonedPoData = [...this.poData];
                this.poData.forEach((po) => (po.selected = true));
            }
        },
        handleCheckboxClick(event, poId) {
            const po = this.poData.find((po) => po.po_id === poId);
            if (po) {
                po.selected = !po.selected;
                this.clonedPoData = this.poData.filter((po) => po.selected);
            }
            if (event.target.checked === false) {
                this.selectAll = false;
            }
        },
        onChange(event, poId) {
        const inputValue = event.target.value;
            console.log(`poId: ${poId}`);
            console.log(`Input Value: ${inputValue}`);
        }
    },
};
</script>
<style scoped>
.table-wrapper {
    overflow: auto;
}
th {
    white-space: nowrap !important;
}
td {
    white-space: nowrap !important;
}
</style>
