<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-3 border-right">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                id="unit"
                                class="select-data"
                                v-model="inputField.unit"
                                :options="Object.values(resultData.unit)"
                                label="hr_unit_short_name"
                                :reduce="
                                    (hr_unit_short_name) =>
                                        hr_unit_short_name.hr_unit_id
                                "
                                placeholder="Select Unit..."
                            ></v-select>
                            <label for="unit">Unit</label>
                        </div>
                        <div class="form-group has-required has-float-label">
                            <v-select
                                id="buyer"
                                class="select-data"
                                v-model="inputField.buyer"
                                :options="Object.values(resultData.buyer)"
                                label="b_name"
                                :reduce="(b_name) => b_name.b_id"
                                placeholder="Select Buyer..."
                            ></v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                        <div class="form-inline mb-3 mt-10">
                            <div
                                class="custom-control custom-radio custom-control-inline"
                            >
                                <input
                                    type="radio"
                                    id="form-week"
                                    class="date_type custom-control-input"
                                    v-model="inputField.date_type"
                                    value="week"
                                    checked
                                />
                                <label
                                    class="custom-control-label cursor-pointer"
                                    for="form-week"
                                >
                                    Week
                                </label>
                            </div>

                            <div
                                class="custom-control custom-radio custom-control-inline"
                            >
                                <input
                                    type="radio"
                                    id="form-range"
                                    class="date_type custom-control-input"
                                    v-model="inputField.date_type"
                                    value="range"
                                />
                                <label
                                    class="custom-control-label cursor-pointer"
                                    for="form-range"
                                >
                                    Range
                                </label>
                            </div>
                        </div>
                        <div
                            class="form-group has-required has-float-label"
                            v-if="inputField.date_type === 'week'"
                            >
                            <input
                                type="week"
                                id="week"
                                v-model="inputField.week"
                                placeholder="Enter week"
                                required="required"
                                autocomplete="off"
                                class="form-control"
                            />
                            <label for="week">Week</label>
                        </div>
                        <div
                            id="range-form"
                            v-if="inputField.date_type === 'range'"
                            >
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    v-model="inputField.from_date"
                                    @change="setFromDate"
                                    class="report_date datepicker form-control"
                                    id="from_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="from_date">From Date</label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    v-model="inputField.to_date"
                                    @change="setToDate"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group text-center pull-right">
                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="generate"
                                    >
                                        <i class="fa fa-search"></i> Generate
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9">
                        <div class="panel-heading p-0">
                            <div
                                class="d-flex justify-content-between"
                                style="align-items: center; padding-bottom: 5px"
                            >
                                <div>
                                    <h6>Po List</h6>
                                </div>
                                <div>
                                    <input
                                        v-model="filter_po_no"
                                        type="text"
                                        name="filter"
                                        id="filter_po_no"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Filter Po No"
                                    />
                                </div>
                            </div>
                        </div>
                        <div class="panel-body px-0">
                            <div class="table-responsive" style="height: 180px">
                                <table
                                    class="table table-sm table-bordered table-hover"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col">Po NO</th>
                                            <th scope="col">Order Code</th>
                                            <th scope="col">
                                                Po Delivery Date
                                            </th>
                                            <th scope="col">Po Qty</th>
                                            <th
                                                scope="col"
                                                style="width: 34px"
                                            ></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(
                                                po, index
                                            ) in filteredPoData"
                                            :key="index"
                                        >
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.order_code }}</td>
                                            <td>{{ po.po_ex_fty }}</td>
                                            <td>{{ po.po_qty }}</td>
                                            <td>
                                                <input
                                                    type="checkbox"
                                                    @input="
                                                        selectedPo(
                                                            po.po_id,
                                                            po,
                                                            $event
                                                        )
                                                    "
                                                    name="po_checkbox[]"
                                                />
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
        <div class="panel panel-info" v-if="inputField.input_po.length != 0">
            <div class="panel-heading">
                <h6>Po List</h6>
            </div>
            <div class="panel-body">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Po NO</th>
                            <th scope="col">Order Code</th>
                            <th scope="col">Po Delivery Date</th>
                            <th scope="col">Po Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(item, key) in inputField.input_po"
                            :key="key"
                        >
                            <td>{{ item.po_no }}</td>
                            <td>{{ item.order_code }}</td>
                            <td>{{ item.po_ex_fty }}</td>
                            <td>{{ item.po_qty }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Packing_list",
    data() {
        return {
            resultData: null,
            filter_po_no: "",
            inputField: {
                unit: null,
                buyer: null,
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                input_po: [],
            },
            po_data: [],
        };
    },

    props: ["data"],
    mounted() {},
    created() {
        this.resultData = this.data;
    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.po_data;
            if (this.filter_po_no && this.filter_po_no.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                    return value.po_no.search(this.filter_po_no) != -1;
                });
            }

            return filteredPo;
        },
    },
    methods: {
        setFromDate() {
            if (this.inputField.from_date) {
                this.inputField.to_date = this.inputField.from_date;
            }
        },
        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (
                    Date.parse(this.inputField.to_date) <
                    Date.parse(this.inputField.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        generate() {
            if (!this.inputField.unit) {
                $.notify("Unit is required", "error");
            } else if (!this.inputField.buyer) {
                $.notify("Buyer is required", "error");
            } else if (
                this.inputField.date_type == "week" &&
                this.inputField.week == ""
            ) {
                $.notify("Week is required", "error");
            } else if (
                this.inputField.date_type == "range" &&
                (this.inputField.from_date == "" ||
                    this.inputField.to_date == "")
            ) {
                if (this.inputField.from_date == "") {
                    $.notify("From Date is required", "error");
                } else if (this.inputField.to_date == "") {
                    $.notify("To Date is required", "error");
                }
            } else {
                axios
                    .get("/commercial/export/getPackingPoData", {
                        params: {
                            unit: this.inputField.unit,
                            buyer: this.inputField.buyer,
                            date_type: this.inputField.date_type,
                            week: this.inputField.week,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.po_data = response.data.value;
                        } else {
                            this.po_data = [];
                        }
                    });
            }
        },
        selectedPo(po_id, po, element) {
            if (element.target.checked) {
                this.inputField.input_po.push(po);
            } else {
                this.inputField.input_po.forEach((val, index) => {
                    if (val.po_no == po.po_no) {
                        this.inputField.input_po.splice(index, 1);
                    }
                });
            }
        },
    },
};
</script>
<style>
.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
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

#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results
    .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
