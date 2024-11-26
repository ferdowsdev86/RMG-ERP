<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">
                        <!-- Right Side Start:: Report Type & Table Column Selection -->
                        <div class="col-sm-3 px-1">
                            <!-- Start :: Brand Select Box -->
                            <div
                                class="form-group m-0 has-float-label select-search-group"
                            >
                                <v-select
                                    v-model="search_params.unit"
                                    multiple
                                    id="unit"
                                    :options="units"
                                    label="hr_unit_short_name"
                                    :reduce="(unit) => unit.hr_unit_id"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit">Unit</label>
                            </div>
                            <!-- End :: Brand Select Box -->
                        </div>
                        <!-- Right Side Start:: Report Type & Table Column Selection -->
                        <div class="col-sm-3 px-1">
                            <!-- Start :: Brand Select Box -->
                            <div
                                class="form-group m-0 has-float-label select-search-group"
                            >
                                <v-select
                                    v-model="search_params.buyer"
                                    multiple
                                    :options="attributes.buyers"
                                    label="b_name"
                                    :reduce="(buyer) => buyer.b_id"
                                    placeholder="Choose Buyer..."
                                ></v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                            <!-- End :: Brand Select Box -->
                        </div>
                        <div class="col-sm-3 px-1">
                            <!-- Start :: Brand Select Box -->
                            <div
                                class="form-group m-0 has-float-label select-search-group"
                            >
                                <v-select
                                    v-model="search_params.brand"
                                    multiple
                                    :options="attributes.brands"
                                    label="br_name"
                                    :reduce="(brand) => brand.br_id"
                                    placeholder="Choose Brand..."
                                ></v-select>
                                <label for="brand">Brand</label>
                            </div>
                            <!-- End :: Brand Select Box -->
                        </div>

                        <div class="col-sm-3 px-1">
                            <!-- Start :: Style Select Box -->
                            <div
                                class="form-group m-0 has-float-label select-search-group"
                            >
                                <v-select
                                    v-model="search_params.style"
                                    multiple
                                    :options="attributes.styles"
                                    label="stl_no"
                                    :reduce="(style) => style.stl_id"
                                    placeholder="Choose Style..."
                                ></v-select>
                                <label for="style">Style</label>
                            </div>
                            <!-- End :: Style Select Box -->
                        </div>
                        <div class="col-sm-3 px-1">
                            <!-- Start :: Order Select Box -->
                            <div
                                class="form-group m-0 has-float-label select-search-group"
                            >
                                <v-select
                                    v-model="search_params.order"
                                    multiple
                                    :options="attributes.orders"
                                    label="order_code"
                                    :reduce="(order) => order.order_id"
                                    placeholder="Choose Order..."
                                ></v-select>
                                <label for="order">Order</label>
                            </div>
                            <!-- End :: Order Select Box -->
                        </div>
                        <div class="col-sm-3 px-1">
                            <!-- Start :: PO Number Input Box -->
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="search_params.po_no"
                                    multiple
                                    :options="attributes.po_list"
                                    label="po_no"
                                    :reduce="(po) => po.po_id"
                                    placeholder="Choose PO..."
                                ></v-select>
                                <label for="po_no">PO No.</label>
                            </div>
                            <!-- End :: PO Number Input Box -->
                        </div>
                        <div class="col-sm-4 px-1">
                            <!-- Start :: Order Delivery Date -->
                            <div>
                                <div class="row" id="range-form">
                                    <div class="col">
                                        <div
                                            class="form-group m-0 has-float-label"
                                        >
                                            <input
                                                type="date"
                                                v-model="
                                                    search_params.from_date
                                                "
                                                @change="setFromDate"
                                                class="report_date datepicker form-control"
                                                id="from_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="from_date"
                                                >From Delivery Date</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div
                                            class="form-group m-0 has-float-label"
                                        >
                                            <input
                                                type="date"
                                                v-model="search_params.to_date"
                                                @change="setToDate"
                                                class="report_date datepicker form-control"
                                                id="to_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="to_date"
                                                >To Delivery Date</label
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End :: Order Delivery Date -->
                        </div>
                        <div class="col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="search_params.request_status" label="value" :reduce="comment=>comment.key"
                                    :options="requesting"
                                    placeholder="Choose Status..."
                                ></v-select>
                                <label for="requesting">Request status</label>
                            </div>
                        </div>
                        <div class="col-md-12 px-1 pull-right">
                            <div class="form-group m-0 text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-success"
                                    @click="filter()"
                                >
                                    <i class="fa fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br />
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0" style="min-height: 250px">
                    <div class="row" v-if="loader">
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
                    <div v-else class="row mx-1" style="overflow-x: scroll">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm c-table">
                                <thead class="bg-primary">
                                    <tr>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            <i
                                                class="ace-icon fa fa-download bigger-120"
                                            ></i>
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            Order unit
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            Prod unit
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            File No.
                                        </th>
                                        <th  class="capitalize cursor-pointer text-center">
                                            Export Invoice No.
                                        </th>
                                        <!-- <th  class="capitalize cursor-pointer text-center">
                                            Export SC/LC No.
                                        </th> -->
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            Sales Contract No.
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            order no
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            buyer
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            brand
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            style
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            po no
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            country
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            po qty
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            color name
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            color qty
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            final inspection date
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            po ex fty
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            Actual ex fty
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            tod
                                        </th>
                                        <th class="capitalize cursor-pointer text-center"
                                        >
                                            cm
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            wash
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            fob
                                        </th>
                                        <th
                                            class="capitalize cursor-pointer text-center"
                                        >
                                            smv
                                        </th>
                                        <th class="capitalize cursor-pointer text-center">Unit Price</th>
                                        <th class="capitalize cursor-pointer text-center">Remarks</th>
                                        <th class="capitalize cursor-pointer text-center">D8 With Pack_Hold</th>
                                        <th class="capitalize cursor-pointer text-center">Shipment Priority</th>
                                        <th class="capitalize cursor-pointer text-center">Seller</th>
                                        <th class="capitalize cursor-pointer text-center">Pre Recycled</th>
                                        <th class="capitalize cursor-pointer text-center">Carton Qty</th>
                                        <th class="capitalize cursor-pointer text-center">Carton Size</th>
                                        <th class="capitalize cursor-pointer text-center">Month</th>
                                        <th class="capitalize cursor-pointer text-center">Year</th>
                                        <th class="capitalize cursor-pointer text-center">DC&nbsp;Code&nbsp;/&nbsp;Plant</th>
                                        <th class="capitalize cursor-pointer text-center">Mill&nbsp;Name</th>
                                        <th class="capitalize cursor-pointer text-center">Article</th>
                                        <th class="capitalize cursor-pointer text-center">Mill&nbsp;Country</th>
                                        <th class="capitalize cursor-pointer text-center">Season&nbsp;Code</th>
                                        <th class="capitalize cursor-pointer text-center">RFID&nbsp;Requirement</th>
                                        <th class="capitalize cursor-pointer text-center">Hanger&nbsp;Status</th>
                                        <th class="capitalize cursor-pointer text-center">Ship&nbsp;Mode</th>
                                        <th class="capitalize cursor-pointer text-center">Inco&nbsp;Term</th>
                                        <th class="capitalize cursor-pointer text-center">Tier&nbsp;Position</th>
                                        <th class="capitalize cursor-pointer text-center">Vendor&nbsp;Code</th>
                                        <th class="capitalize cursor-pointer text-center">Ex-fty&nbsp;date<br>(7&nbsp;days&nbsp;earlier)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="!tableData.length">
                                        <tr>
                                            <td
                                                colspan="22"
                                                class="text-center"
                                            >
                                                No Records
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-if="tableData.length">
                                        <tr
                                            v-for="(item, i) in tableData"
                                            :key="i"
                                        >
                                            <td>
                                                <a
                                                    :href="
                                                        item.file_exists
                                                            ? '/commercial/export/po-download/' +
                                                              item.po_id
                                                            : '#'
                                                    "
                                                    type="button"
                                                    target="_blank"
                                                    class="btn btn-xs text-white article-update"
                                                    :class="
                                                        item.file_exists
                                                            ? 'btn-success'
                                                            : 'btn-secondary'
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-download bigger-120"
                                                        title="Download Buyer PO"
                                                    ></i
                                                ></a>
                                                <a
                                                    :href="
                                                        item.lsa_status == 'LSA'
                                                            ? '/merch/po-sheet/' +
                                                              item.po_id
                                                            : '#'
                                                    "
                                                    v-tooltip="'Download LSA PO'"
                                                    type="button"
                                                    target="_blank"
                                                    class="btn btn-xs text-white article-update"
                                                    :class="
                                                        item.lsa_status == 'LSA'
                                                            ? 'btn-warning'
                                                            : 'btn-secondary'
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-download bigger-120"
                                                        title="Download LSA PO"
                                                    ></i
                                                ></a>
                                                <a
                                                    @click="
                                                        returnModal(
                                                            item.po_id,
                                                            i
                                                        )
                                                    "
                                                    data-toggle="tooltip"
                                                    data-placement="bottom"
                                                    title="Return to Merchandiser"
                                                    type="button"
                                                    class="btn btn-xs mt-1 article-update"
                                                    :class="
                                                        item.po_status == 2
                                                            ? 'btn-secondary'
                                                            : 'btn-info'
                                                    "
                                                    :disabled="
                                                        item.po_status == 2
                                                            ? true
                                                            : false
                                                    "
                                                    ><i
                                                        class="fa fa-arrow-circle-left"
                                                    ></i
                                                ></a>
                                            </td>
                                            <td class="text-center">
                                                {{ item.unit }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.prod_unit }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.file_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.invoice_no }}
                                            </td>
                                            <!-- <td class="text-center">
                                                {{ item.elc_no }}
                                            </td> -->
                                            <td class="text-center">
                                                {{ item.sales_contract_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.order_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.buyer }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.brand }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.style }}
                                            </td>
                                            <td
                                                class="text-center"
                                                :class="
                                                    item.po_status == 2
                                                        ? 'bg-warning'
                                                        : ''
                                                "
                                            >
                                                {{ item.po_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.country }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.po_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.color_name }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.color_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.final_inspection_date }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.po_ex_fty }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.ex_factory_date }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.tod }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.cm }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.wash }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.fob }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.smv }}
                                            </td>
                                            <td class="text-center">{{item.unit_price_po }}</td>
                                            <td class="text-center">
                                               {{ item.comments }}
                                            </td>
                                            <td class="text-center" :style="item.priority_flag == '1'?'background-color:green':''">
                                               {{ item.priority_flag == '1'?'Yes':'No' }}
                                            </td>
                                            <td class="text-center" :style="item.ship_priority_flag == '1'?'background-color:green':''">
                                               {{ item.ship_priority_flag == '1'?'HOT':'Regular' }}
                                            </td>
                                            <td class="text-center">
                                               {{ item.seller }}
                                            </td>
                                            <td class="text-center" :style="item.re_cycle_flag == '1'?'background-color:green':''">
                                               {{ item.re_cycle_flag == '1'?'Pre Recycled':'No' }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.carton_qty }}

                                            </td>
                                            <td class="text-center">{{ item.carton_size }}</td>
                                            <td class="text-center">{{ item.order_month }}</td>
                                            <td class="text-center">{{ item.order_year }}</td>
                                            <td class="text-center">{{item.dc_code_plant }}</td>
                                            <td class="text-center">{{item.sup_name }}</td>
                                            <td class="text-center">{{item.article}}</td>
                                            <td class="text-center">{{item.cnt_name}}</td>
                                            <td class="text-center">{{item.season_code }}</td>
                                            <td class="text-center">{{ item.rfid_requirement == 1 ? 'Yes' : (item.rfid_requirement == 0 ? 'No' : item.rfid_requirement) }}</td>
                                            <td class="text-center">{{item.hanger_status == 1 ? 'Yes' : 'No' }}</td>
                                            <td class="text-center">{{item.ship_mode }}</td>
                                            <td class="text-center">{{item.inco_term }}</td>
                                            <td class="text-center"></td>
                                            <td class="text-center">{{item.vendor_code }}</td>
                                            <td class="text-center">{{ item.priority_flag == '0'?item.ex_fty_date:'' }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app>
            <!-- Return modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6>Return to Merchandiser</h6>
                        <v-spacer></v-spacer>
                        <button
                            type="button"
                            class="close"
                            @click="dialog = false"
                        >
                            <i class="fa fa-times"></i>
                        </button>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <textarea
                                    rows="3"
                                    v-model="inputField.comment"
                                    class="form-control"
                                    autocomplete="off"
                                    style="height: auto !important"
                                ></textarea>
                                <label for="comment">Comment</label>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>

                        <v-btn
                            color="cyan darken-1"
                            style="color: white"
                            @click="returnToMerch"
                        >
                            Return
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- Return modal -->
        </v-app>
    </div>
</template>

<script>
export default {
    name: "POList",
    data() {
        return {
            loader: false,
            dialog: false,
            tableData: [],
            selectedIndex: "",
            requesting:[
                {'key':1,'value':'Yes'},
                {'key':0,'value':'No'},
            ],
            inputField: {
                comment: "",
                selected_po_id: null,
            },
            showAttributes: {
                unit: { show: false },
                buyer: { show: false },
            },
            search_params: {
                unit: [],
                buyer: [],
                brand: [],
                style: [],
                order: [],
                po_no: [],
                from_date: "",
                to_date: "",
                request_status: '',
            },
            units: [],
        };
    },
    props: ["attributes"],
    directives: {
    tooltip: {
      bind(el, binding) {
        // Create a tooltip element
        const tooltip = document.createElement('div');
        tooltip.className = 'custom-tooltip';
        tooltip.textContent = binding.value;
        
        // Set the initial styles for the tooltip
        tooltip.style.position = 'absolute';
        tooltip.style.backgroundColor = '#333';
        tooltip.style.color = '#fff';
        tooltip.style.padding = '5px 10px';
        tooltip.style.borderRadius = '4px';
        tooltip.style.fontSize = '12px';
        tooltip.style.whiteSpace = 'nowrap';
        tooltip.style.opacity = '0';
        tooltip.style.transition = 'opacity 0.3s';
        tooltip.style.pointerEvents = 'none';

        // Append the tooltip to the body
        document.body.appendChild(tooltip);

        // Position the tooltip on mouseover
        el.addEventListener('mouseenter', (event) => {
          tooltip.style.opacity = '1';
          const rect = el.getBoundingClientRect();
          tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
          tooltip.style.left = `${rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)}px`;
        });

        // Hide the tooltip on mouseout
        el.addEventListener('mouseleave', () => {
          tooltip.style.opacity = '0';
        });

        // Clean up on unbind
        el._tooltip = tooltip;
      },
      unbind(el) {
        document.body.removeChild(el._tooltip);
      }
    }
  },
    created() {
        this.units = this.attributes.unit_list;
    },
    methods: {
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },
        setFromDate() {
            if (this.search_params.from_date) {
                this.search_params.to_date = this.search_params.from_date;
            }
        },
        setToDate() {
            if (this.search_params.from_date === "") {
                $.notify("From date is required", "error");
            } else if (
                this.search_params.from_date &&
                this.search_params.to_date
            ) {
                if (
                    Date.parse(this.search_params.to_date) <
                    Date.parse(this.search_params.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        filter() {
            this.loader = true;
            this.tableData = [];
            axios
                .post("/commercial/export/po-list/data", this.search_params)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.tableData = response.data.value;
                        this.loader = false;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        returnModal(po_id, index) {
            this.selectedIndex = index;
            this.inputField.selected_po_id = po_id;
            if (confirm("Are you sure?")) {
                this.dialog = true;
            }
        },
        returnToMerch() {
            if (("return", this.inputField.comment.trim() == "")) {
                $.notify("Provide a valid Reason", "error");
            } else {
                try {
                    axios
                        .post(
                            "/commercial/export/po/return_to_merch",
                            this.inputField
                        )
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type == "success") {
                                this.tableData[this.selectedIndex].po_status = 2;
                                // this.tableData.splice(this.selectedIndex, 1);
                                this.dialog = false;
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }
        },
    },
};
</script>

<style scoped>
.form-control {
    height: 40px !important;
}
.c-table td{
    white-space:nowrap;
}
.custom-tooltip {
  position: absolute;
  z-index: 1000;
}
</style>
