<template>
    <div>
        <!-- Multiple Bundle Cut -->
        <div class="top-nav-btn top-nav-adjust">
            <button type="button" class="btn btn-primary btn-sm text-white" @click="emitMultipleBundleCut"><i
                    class="las la-plus"></i> Multiple Bundle Statement</button>
        </div>
        <div class="panel">
            <div class="panel-body">
                <DataTable :dataUrl="dataUrl" :columns="columns" ref="inside" :exports="exports" />
            </div>
        </div>

        <template>

            <div v-if="showMultipleBundleCutModal" id="right_modal_item" role="dialog"
                aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true"
                style="display: block">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                    <div v-if="loader" class="modal-content">
                        <div class="row">
                            <div class="col">
                                <div class="panel">
                                    <div class="panel-body pt-5">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Multiple Bundle Statement</h5>
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="showMultipleBundleCutModal = false">
                                <i class="fa fa-times-circle"></i> Close
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="sampleModal">
                                <div class="container-fluid">

                                    <div class="row">
                                        <div class="col-lg-2">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :options="units" label="name"
                                                    :reduce="unit => unit.id" :id="'unit_id'"
                                                    placeholder="Unit ..." :disabled="selectedIds.length > 0"></v-select>
                                                <label :for="'unit_id'">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.order" :filterable="false"
                                                    :options="orderList" label="order_code" :reduce="(order) => order"
                                                    @search="onOrderSearch" @input="onChangeOrd"
                                                    placeholder="Search order No. ..." :disabled="selectedIds.length > 0">
                                                </v-select>
                                                <label>Order No</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3" v-if="parseFloat(order_clr_list.length) > 0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.clr_id" :options="order_clr_list"
                                                    label="clr_name" :reduce="(clr) => clr" id="filter-clr-id"
                                                    placeholder="Select Color ..." :disabled="selectedIds.length > 0">
                                                    <template slot="no-options">
                                                        Type to search color ...
                                                    </template>
                                                </v-select>
                                                <label for="filter-clr-id">PO Color </label>
                                            </div>
                                        </div>
                                        <!-- <div class="col-lg-2" v-if="parseFloat(style_clr_list.length) > 0">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.stl_clr_id" :options="style_clr_list"
                                                    label="clr_name" :reduce="(clr) => clr" id="filter-stl-clr-id"
                                                    placeholder="Select style Color ..." append-to-body>
                                                    <template slot="no-options">
                                                        Type to search style color ...
                                                    </template>
                                                </v-select>
                                                <label for="filter-stl-clr-id">Style Color </label>
                                            </div>
                                        </div> -->
                                        <div class="col-lg-2">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.line_id" :options="lineList" label="name"
                                                    :reduce="line => line.id" id="filter-line-id"
                                                    placeholder="Select Line Name" :disabled="selectedIds.length > 0">
                                                    <template #no-options>
                                                        Type to search Line Name ...
                                                    </template>
                                                </v-select>
                                                <label for="filter-line-id">Line Name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <button type="button" class="btn btn-sm btn-primary"
                                                @click.prevent="searchMultipleBundleCut" :disabled="selectedIds.length > 0">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                        <div class="col-lg-2 text-right">
                                            <button type="button" class="btn btn-sm btn-success"
                                                v-if="selectedIds.length > 0" @click.prevent="selectedView">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                        </div>
                                    </div>
                                    <hr class="mt-4 mb-6" />
                                    <div class="row">
                                        <div class="px-3 w-100 table-responsive"
                                            style="max-height: calc(100vh - 345px); z-index: 99;">
                                            <table class="table table-sm table-bordered table-hover"
                                                style="display: table">
                                                <thead>
                                                    <tr class="sticky-top" style="background: aliceblue;">
                                                        <th scope="col" style="width:40px; text-align:center;">
                                                            <div class="d-flex justify-content-center align-items-center">
                                                                <input 
                                                                type="checkbox" 
                                                                v-model="selectAll"
                                                                @change="toggleSelectAll"
                                                                />
                                                            </div>
                                                        </th>
                                                        <th scope="col">SL.</th>
                                                        <th scope="col">Code</th>
                                                        <th scope="col">Unit</th>
                                                        <th scope="col">Buyer</th>
                                                        <th scope="col">Order</th>
                                                        <th scope="col">Color</th>
                                                        <th scope="col">Cut No</th>
                                                        <th scope="col">Date</th>
                                                        <th scope="col">Line</th>
                                                        <th scope="col">Qty</th>
                                                        <th scope="col">Created By</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, index) in dataList" :key="item.id">
                                                        <td style="width:40px; text-align:center;">
                                                            <input 
                                                                type="checkbox"
                                                                :value="formatItem(item)"
                                                                v-model="selectedIds"
                                                            />
                                                        </td>
                                                        <td>{{ index + 1 }}</td>
                                                        <td>{{ `ST-${item.id}` }}</td>
                                                        <td>{{ item.hr_unit_short_name }}</td>
                                                        <td>{{ item.b_shortname }}</td>
                                                        <td>
                                                            <span v-for="(order, i) in JSON.parse(item.order_data)"
                                                                :key="i">
                                                                {{ order.order_code }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span v-for="(clr, i) in JSON.parse(item.clr_data)"
                                                                :key="i">
                                                                {{ clr.clr_name }} - {{ clr.clr_addt_name }}
                                                            </span>
                                                        </td>
                                                        <td>{{ item.cut_no }}</td>
                                                        <td>{{ item.statement_date }}</td>
                                                        <td>{{ item.hr_line_name }}</td>
                                                        <td>{{ item.total_qty }}</td>
                                                        <td>{{ item.name }}</td>
                                                    </tr>
                                                    <tr v-if="!dataList.length">
                                                        <td colspan="12" class="text-center text-muted">No data found
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <MultipleStView v-if="multipleStModal" :statement="multiple_statement" @hideModal="multipleStModal = false" />
        <!-- End Multiple Bundle Cut -->
        <StatementView v-if="statementModal" :statement="single_statement" @hideModal="statementModal = false" />
    </div>
</template>

<script>
import StatementView from './StView.vue';
import DataTable from '../../DataTable.vue';
import MultipleStView from './MultipleStView.vue';
export default {
    name: 'BundleStatement',
    components: {
        StatementView, DataTable, MultipleStView
    },
    data() {
        return {
            base_url: window.location.origin,
            multipleStModal: false,
            showMultipleBundleCutModal: false,
            statementModal: false,
            selectAll: false,
            unitList: [],
            orderList: [],
            order_clr_list: [],
            style_clr_list: [],
            dataList: [],
            lineList: [],
            selectedIds: [],
            dataUrl: "/production/bundle-statement-data",
            fields: {
                unit_id: "",
                order_id: "",
                style_id: "",
                clr_id: "",
                stl_clr_id: "",
                article_id: "",
                line_id: "",
                order: {},
            },
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '40px',
                },
                {
                    title: "Code",
                    type: "custom-html",
                    key: "code",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '60px',
                    render: this.renderStNo,
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.attributes.unit_list[row.unit_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Order No",
                    type: "text",
                    key: "order_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '110px',
                },
                {
                    title: "Color",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Cut No",
                    type: "text",
                    key: "cut_marker",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "St. Date",
                    type: "date",
                    key: "statement_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '110px',
                },
                {
                    title: "Line",
                    type: "text",
                    key: "line_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Qty",
                    type: "text",
                    key: "total_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "Created By",
                    type: "text",
                    key: "created_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '70px',
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '50px',
                    actions: [
                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.st_view,
                            disabled: () => false
                        },
                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            single_statement: {},
            multiple_statement: {}
        };
    },
    props: ['attributes'],
    mounted() {
        //
    },
    created() {
        this.loadHeaderItem();
        this.units = Object.entries(this.attributes.unit_list).map(([id, name]) => ({ id: parseInt(id), name }));
    },
    watch: {
        // get line
        'fields.unit_id'(newUnitId) {
            if (newUnitId) {
                this.fetchLinesByUnit(newUnitId);
            } else {
                this.lineList = [];
            }
        },
        selectedIds(newVal) {
            this.selectAll = newVal.length === this.dataList.length && this.dataList.length > 0;
        }
    },

    methods: {
        loadHeaderItem() {
            const unitOptions = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }
        },
        renderStNo(row) {
            return `<a class="add-new" data-type="StatementView"
             data-toggle="tooltip" data-placement="top" title="Statement View">
                 ${row.code}
            </a>`;
        },
        st_view(row) {
            this.single_statement = row;
            this.statementModal = true;
        },
        emitMultipleBundleCut() {
            this.showMultipleBundleCutModal = true;
        },
        onChangeOrd() {
            //console.log(this.fields.order);
            this.order_clr_list = [];
            this.style_clr_list = [];
            let stl_id = this.fields.order.mr_style_stl_id;
            axios.get('/merch/search/style-wise-color-info/' + stl_id).then((rsp) => {
                //console.log(rsp);
                if (rsp.data.po_colors.length > 0) {
                    this.order_clr_list = rsp.data.po_colors;
                } else if (rsp.data.stl_colors.length > 0) {
                    this.style_clr_list = rsp.data.stl_colors;
                }
            })
                .catch((error) => {
                    console.log(error);
                });
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.orderList = [];
                    axios.get(`/merch/search/buyer-order-info-list?search_text=${search}`)
                        .then((rsp) => {
                            this.orderList = rsp.data;
                            // console.log(this.orderList);
                        })
                        .catch((error) => {
                            console.log(error);
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        searchMultipleBundleCut(event) {
            if (event) event.preventDefault();
            this.showMultipleBundleCutModal = true;
            // console.log('searchMultipleBundleCut', this.fields);
            $('.app-loader').show();

            axios.get(`/production/order-color-wise-statement-list?order_id=${this.fields.order.order_id}&color_id=${this.fields.clr_id.clr_id}&unit_id=${this.fields.unit_id}&line_id=${this.fields.line_id}`)
                .then((rsp) => {
                    // console.log(rsp);
                    this.dataList = rsp.data;
                    $('.app-loader').hide();
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        selectedView() {
            // `selectedIds` already contains all checked IDs
            // console.log('Selected IDs:', this.selectedIds);
            $('.app-loader').show();

            axios.post('/production/multiple-statement-list-view', { selected: this.selectedIds }, {
                headers: {
                    'Content-Type': 'application/json'
                }
            })
                .then(res => {
                    // console.log(res.data)
                    this.multiple_statement = res.data.statements;
                    this.multipleStModal = true;
                     $('.app-loader').hide();
                })
                .catch(err => console.error(err));
        },
        closeMultipleBundleCutModal() {
            this.showMultipleBundleCutModal = false;
        },
        fetchLinesByUnit(unitId) {
            axios.get(`/production/get-lines/${unitId}`)
                .then(res => {
                    // console.log(res.data);
                    this.lineList = res.data; // each has {id, name}
                })
                .catch(err => {
                    console.error("Error fetching lines:", err);
                });
        },
        formatItem(item) {
            return {
                statement_id: item.id,
                cpm_id: item.cpm_id,
                hr_unit_id: item.unit_id,
                unit_name: item.hr_unit_short_name,
                buyer_id: item.b_id,
                buyer_name: item.b_shortname,
                order_data: item.order_data,
                clr_data: item.clr_data,
                cut_no: item.cut_no,
                statement_date: item.statement_date,
                hr_line_name: item.hr_line_name,
                line_id: item.line_id,
                total_qty: item.total_qty,
                created_by: item.created_by,
                name: item.name,
                clr_qty: item.clr_qty,
                stl_id: item.stl_id,
                style_name: item.stl_no,
                excess_cut_prctg: item.excess_cut_prctg,
                stl_description: item.stl_description,
                order_qty: item.order_qty,
                hr_unit_logo: item.hr_unit_logo,
                st_sg: item.st_sg,
                se_name: item.se_name,
            };
        },
        toggleSelectAll() {
            if (this.selectAll) {
            this.selectedIds = this.dataList.map(item => this.formatItem(item));
            } else {
            this.selectedIds = [];
            }
        }
    }
}
</script>

<style scoped>
.top-nav-adjust {
    margin-top: -56px;
}
.table th,
.table td {
  text-align: center;
  vertical-align: middle;
  white-space: nowrap; /* prevents wrapping */
  padding: 6px 8px;
}

.table thead th {
  position: sticky;
  top: 0;
  background: aliceblue;
  z-index: 10;
  height: 40px; /* fixed height */
}

.table th:first-child,
.table td:first-child {
  width: 40px;   /* checkbox column */
  min-width: 40px;
  max-width: 40px;
}
</style>
