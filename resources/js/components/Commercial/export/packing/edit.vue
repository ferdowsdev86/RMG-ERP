<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back to List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Packing Edit
                    </h5>
                    <button
                        type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="close"
                        @click="$emit('hideModal', '')"
                    >
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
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
                    <div v-else>
                        <div
                            class="px-3 d-flex flex-row-reverse"
                            style="align-items: center; padding-bottom: 5px"
                        >
                            <div>
                                <vue-autosuggest
                                    v-model="query"
                                    :suggestions="filteredOptions"
                                    @focus="focusMe"
                                    @click="clickHandler"
                                    @input="onInputChange"
                                    @selected="onSelected"
                                    :get-suggestion-value="getSuggestionValue"
                                    :input-props="{
                                        id: 'autosuggest__input',
                                        class: 'form-control',
                                        placeholder: 'Add Po',
                                    }"
                                >
                                    <div
                                        slot-scope="{ suggestion }"
                                        style="
                                            display: flex;
                                            align-items: center;
                                        "
                                    >
                                        <div
                                            style="{ display: 'flex', color: 'navyblue'}"
                                        >
                                            {{ suggestion.item.po_no }}
                                        </div>
                                    </div>
                                </vue-autosuggest>
                            </div>
                        </div>
                        <div
                            class="px-3 w-100 table-responsive"
                            style="height: 385px"
                        >
                            <table
                                class="table table-sm table-bordered table-hover"
                                style="display: table"
                            >
                                <thead>
                                    <tr
                                        class="sticky-top"
                                        style="
                                            background: aliceblue;
                                            z-index: 0;
                                        "
                                    >
                                        <th scope="col">Po NO</th>
                                        <th scope="col">Order Code</th>
                                        <th scope="col" style="width: 95px">
                                            Style No
                                        </th>
                                        <th scope="col">Country</th>
                                        <th scope="col">Color</th>

                                        <th scope="col">Po Delivery Date</th>
                                        <th scope="col">Po Qty</th>
                                        <th scope="col">Pre. Pck Qty</th>
                                        <th scope="col">
                                            Final Qty
                                            <i class="fa fa-plus"></i>
                                        </th>
                                        <th scope="col">Difference</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="po_data.length == 0">
                                        <td
                                            colspan="11"
                                            style="text-align: center"
                                        >
                                            No Po Found
                                        </td>
                                    </tr>
                                    <tr
                                        v-for="(po, index) in po_data"
                                        :key="index"
                                    >
                                        <td>{{ po.po_no }}</td>
                                        <td>{{ po.order_code }}</td>
                                        <td>{{ po.stl_no }}</td>
                                        <td>
                                            {{ po.po_delivery_country_name }}
                                        </td>
                                        <td>{{ po.color }}</td>

                                        <td>{{ po.po_ex_fty }}</td>
                                        <td>{{ po.po_qty }}</td>
                                        <td>{{ po.previous_packing_qty }}</td>
                                        <td
                                            v-if="po.lock_status == '1'"
                                            style="text-align: center"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="This PO ID has been locked by the commercial"
                                        >
                                            <i
                                                class="fa fa-lock"
                                                aria-hidden="true"
                                            ></i>
                                            <a href="#">
                                                {{ po.total_packing_qty }}
                                            </a>
                                        </td>
                                        <td
                                            v-else
                                            @click="getPoSizeqty(index)"
                                            style="text-align: center"
                                        >
                                            <a href="#">
                                                {{ po.total_packing_qty }}
                                            </a>
                                        </td>
                                        <td>
                                            {{
                                                po.po_qty -
                                                (po.total_packing_qty +
                                                    po.previous_packing_qty)
                                            }}
                                        </td>
                                        <td
                                            class="text-center"
                                            v-if="po.lock_status == '1'"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="This PO ID has been locked by the commercial"
                                        >
                                            <button
                                                class="btn btn-xs btn-outline-danger"
                                            >
                                                <i
                                                    class="fa fa-lock"
                                                    aria-hidden="true"
                                                ></i>
                                            </button>
                                        </td>
                                        <td class="text-center" v-else>
                                            <button
                                                class="btn btn-xs btn-outline-danger"
                                                @click="removePoRow(index)"
                                            >
                                                <i class="ace-icon fa fa-trash">
                                                </i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row m-0">
                            <div class="col p-0">
                                <div class="form-group text-center pull-right">
                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="update"
                                    >
                                        Update
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app>
            <!-- Po Size Qty  modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Po Size Qty
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div v-if="selected_po_index != null">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="
                                                    po_data[selected_po_index]
                                                        .carton_qty
                                                "
                                                class="form-control w-100"
                                                autocomplete="off"
                                            />
                                            <label for="carton_qty"
                                                >Carton Qty</label
                                            >
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="
                                                    po_data[selected_po_index]
                                                        .cbm
                                                "
                                                class="form-control w-100"
                                                autocomplete="off"
                                            />
                                            <label for="cbm">CBM</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="
                                                    po_data[selected_po_index]
                                                        .net_weight
                                                "
                                                class="form-control w-100"
                                                autocomplete="off"
                                            />
                                            <label for="net_weight"
                                                >Net Weight</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                v-model="
                                                    po_data[selected_po_index]
                                                        .carton_size
                                                "
                                                class="form-control w-100"
                                                autocomplete="off"
                                            />
                                            <label for="carton_size"
                                                >Carton Size</label
                                            >
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="
                                                    po_data[selected_po_index]
                                                        .gross_weight
                                                "
                                                class="form-control w-100"
                                                autocomplete="off"
                                            />
                                            <label for="gross_weight"
                                                >Gross Weight</label
                                            >
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="
                                                    po_data[selected_po_index]
                                                        .net_net_weight
                                                "
                                                class="form-control w-100"
                                                autocomplete="off"
                                            />
                                            <label for="net_net_weight"
                                                >Net Net Weight</label
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="table-responsive"
                                    style="height: 245px"
                                >
                                    <table
                                        class="table table-sm table-bordered table-hover"
                                        style="display: table"
                                    >
                                        <thead>
                                            <tr>
                                                <th scope="col">Size</th>
                                                <th scope="col">Qty</th>
                                                <th
                                                    scope="col"
                                                    style="width: 82px"
                                                >
                                                    Previous Packing Qty
                                                </th>
                                                <th
                                                    scope="col"
                                                    style="width: 100px"
                                                >
                                                    Packing Qty
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(item, key) in po_data[
                                                    selected_po_index
                                                ].po_size_qty"
                                                :key="key"
                                            >
                                                <td>
                                                    {{
                                                        item.mr_product_pallete_name
                                                    }}
                                                </td>

                                                <td>{{ item.qty }}</td>
                                                <td>
                                                    {{
                                                        item.previous_packing_qty
                                                    }}
                                                </td>
                                                <td>
                                                    <input
                                                        type="number"
                                                        v-model="
                                                            item.packing_qty
                                                        "
                                                        style="
                                                            width: 100%;
                                                            border: 1px solid
                                                                cadetblue;
                                                            border-radius: 5px;
                                                            text-align: center;
                                                        "
                                                    />
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            @click="done"
                            style="color: white"
                        >
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- Po Size Qty modal -->
        </v-app>
    </div>
</template>

<script>
import { VueAutosuggest } from "vue-autosuggest";
export default {
    components: {
        VueAutosuggest,
    },
    name: "Packing_Edit",
    props: ["data"],
    data() {
        return {
            selected_po_index: null,
            dialog: false,
            base_url: window.location.origin,
            loader: true,
            po_data: [],
            packing_no: null,
            query: "",
            selected: "",
            suggestions: {
                data: [],
            },
        };
    },
    created() {
        this.po_data = this.data.value;
        this.packing_no = this.data.packing_no;
        this.loader = false;
    },
    computed: {
        filteredOptions() {
            return [
                {
                    data: this.suggestions.data.filter((option) => {
                        return (
                            option.po_no
                                .toLowerCase()
                                .indexOf(this.query.toLowerCase()) > -1
                        );
                    }),
                },
            ];
        },
    },
    methods: {
        clickHandler(item) {
            // event fired when clicking on the input
        },
        onSelected(item) {
            this.selected = item.item;
            this.po_data.push(item.item);
        },
        onInputChange(text) {
            // event fired when the input changes
            if (text.trim().length != 0) {
                axios
                    .get("/production/packing/getPoAsSuggestion", {
                        params: {
                            po_no: text.trim(),
                            packing_no: this.packing_no,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.suggestions.data = response.data.value;
                        } else {
                            this.suggestions.data = [];
                        }
                    });
            }
        },
        /**
         * This is what the <input/> value is set to when you are selecting a suggestion.
         */
        getSuggestionValue(suggestion) {
            return suggestion.item.name;
        },
        focusMe(e) {
            // console.log(e); // FocusEvent
        },
        removePoRow(index) {
            this.selected_po_index = null;
            this.po_data.splice(index, 1);
        },
        getPoSizeqty(index) {
            this.selected_po_index = index;
            this.dialog = true;
        },
        done() {
            let total_packing_qty = 0;

            Object.values(
                this.po_data[this.selected_po_index].po_size_qty
            ).forEach((val) => {
                if (val.packing_qty) {
                    total_packing_qty += parseFloat(val.packing_qty ?? 0);
                }
            });

            this.po_data[this.selected_po_index].total_packing_qty =
                total_packing_qty;
            this.selected_po_index = null;
            this.dialog = false;
        },
        update() {
            axios
                .put("/production/packing/entry/" + this.packing_no, {
                    po_data: this.po_data,
                })
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);

                        setTimeout(() => {
                            window.location.href = "/production/packing/list";
                        }, 50);
                    }
                });
        },
    },
};
</script>

<style scoped>
.demo {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
        Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
}

input {
    /* width: 260px; */
    /* padding: 0.5rem; */
}

ul {
    width: 100%;
    color: rgba(30, 39, 46, 1);
    list-style: none;
    margin: 0;
    padding: 0.5rem 0 0.5rem 0;
}
li {
    margin: 0 0 0 0;
    border-radius: 5px;
    padding: 0.75rem 0 0.75rem 0.75rem;
    display: flex;
    align-items: center;
}
li:hover {
    cursor: pointer;
}

.autosuggest-container {
    display: flex;
    justify-content: center;
    width: 280px;
}

#autosuggest {
    width: 100%;
    display: block;
}
.autosuggest__results-item--highlighted {
    background-color: rgba(51, 217, 178, 0.2);
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
    left: 574px;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}
.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
    z-index: 10030 !important;
}
</style>
