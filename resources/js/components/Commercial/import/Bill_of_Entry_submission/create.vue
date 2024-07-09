<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">

                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Payment Planning">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Create
                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body py-2" style="padding-top: 20px">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-3">
                                <div class="form-group has-required has-float-label">
                                    <v-select id="unit" class="select-data" v-model="inputField.unit_id" :options="Object.values(resultData.unit)" label="hr_unit_short_name" :reduce="(hr_unit_short_name) => hr_unit_short_name.hr_unit_id" placeholder="Select Unit..."></v-select>
                                    <label for="unit">Unit</label>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group has-required has-float-label">
                                    <v-select id="bank_id" class="select-data" v-model="inputField.bank_id" :options="
                                        Object.values(banks)
                                    " label="bank_name" :reduce="(bank) => bank.id"
                                        placeholder="Select Bank ..."></v-select>
                                    <label for="bank_id">Bank</label>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group text-center pull-left">
                                    <button type="button" class="btn btn-success" @click="generate">
                                        <i class="fa fa-search"></i>
                                        Generate
                                    </button>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div style="display: flex; justify-content: space-between">
                            <div class="form-group has-float-label" style="width: 175px;">
                                <input type="date" v-model="inputField.submission_date" class="datepicker form-control"
                                    id="rcv_date" autocomplete="off" />
                                <label for="submission_date">Application Sub. Date :</label>
                            </div>

                            <div style="width: 400px; display: flex; justify-content: space-between">
                                <div class="form-group has-float-label" style="width: 175px;">
                                    <v-select
                                        id="unit"
                                        class="select-data"
                                        v-model="inputField.lc_status"
                                        @input="onLcStatusChange"
                                        :options="['Foreign', 'Local']"
                                        label="status"
                                        :reduce="(status) => status"
                                        placeholder="Select LC Type"></v-select>
                                    <label for="unit">LC Status</label>
                                </div>
                                <div class="form-group has-float-label" style="width: 175px;">
                                    <input v-model="filter_text" type="text" name="filter" id="filter_text"
                                    class="form-control mb-1" autocomplete="off" placeholder="Filter L/C or Inv or Bill or Values"
                                    style="width: auto !important" />
                                    <label for="unit">Serach</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col pull-right"></div>
                        </div>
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
                        <div v-else class="w-100 table-responsive" style="max-height: 380px; z-index: 0">
                            <table class="table table-sm table-bordered table-hover table-striped"
                                style="display: table">
                                <thead>
                                    <tr class="sticky-top" style="background: aliceblue">
                                        <th style="text-align: center">
                                            <input v-if="
                                                inputField.import_master
                                                    .length > 0 &&
                                                filter_text.trim().length ==
                                                0
                                            " v-model="import_select_all" id="import_select_all"
                                                name="import_select_all" @change="import_data_select_all"
                                                type="checkbox" style="vertical-align: middle" />
                                        </th>
                                        <th scope="col">File No.</th>
                                        <th scope="col">L/C No</th>
                                        <th scope="col">L/C Status</th>
                                        <th scope="col">Invoice No</th>
                                        <th scope="col" class="text-right">Value</th>
                                        <!-- <th scope="col">Currency</th> -->
                                        <th scope="col">Bill of Entry</th>
                                        <th scope="col">Bill of Entry date</th>
                                        <!-- <th scope="col">Bank Branch</th> -->
                                        <th scope="col">Supplier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="
                                        inputField.import_master.length == 0
                                    " style="text-align: center">
                                        <td colspan="10">No data Found!</td>
                                    </tr>
                                    <tr v-for="(
                                            imp_bill, index
                                        ) in filteredImportData" :key="index" :style="imp_bill.check === true ? 'background:#daffc1;' : ''">
                                        <td style="text-align: center">
                                            <input type="checkbox" v-model="imp_bill.check"
                                                @change="check_all_check_data" style="vertical-align: middle" />
                                        </td>
                                        <td>{{ imp_bill.file_no }}</td>
                                        <td>{{ imp_bill.lc_number }}</td>
                                        <td>{{ imp_bill.lc_status }}</td>
                                        <td>{{ imp_bill.inv_no }}</td>

                                        <td class="text-right">{{ currencyFormat(imp_bill.pkg_value, imp_bill.currency_name ?? 'USD') }}</td>
                                        <!-- <td>{{ imp_bill.currency_name }}({{ imp_bill.currency_symbol }})</td> -->
                                        <td>{{ imp_bill.entry_no }}</td>
                                        <td>{{ imp_bill.entry_date }}</td>
                                        <!-- <td>{{ imp_bill.branch_name }}</td> -->
                                        <td>{{ imp_bill.supplier_name }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="$emit('hideModal')">
                            <i class="las la-times"></i> Close
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            @click="store">
                            <i class="las la-check"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "bill_of_entry_submission_Create",
    props: ["data"],
    data() {
        return {
            filter_text: "",
            resultData: null,
            file: [],
            loader: false,
            import_select_all: false,
            inputField: {
                unit_id: null,
                bank_id: null,
                import_master: [],
                lc_status: null,
                submission_date: null
            },
            import_master: [],
            banks: [],
        };
    },
    created() {
        this.resultData = this.data;
        this.resultData.file = [];
        this.inputField.submission_date = new Date().toISOString().slice(0, 10);
        this.banks = this.data.banks.map(bank => {
            return {id: bank.id, bank_name: `${bank.bank_name} (${bank.bank_type == 2 ? 'F' : 'L'})`};
        });
        // this.inputField.import_master = Object.values(
        //     this.resultData.import_master
        // );
    },
    computed: {
        filteredImportData: function () {
            let filteredImport = this.inputField.import_master;
            if (this.filter_text && this.filter_text.lenght != 0) {
                filteredImport = filteredImport.filter((value) => {

                    this.check_all_check_data();
                    return (
                        value.lc_number.search(this.filter_text.trim()) !=
                        -1 ||
                        value.inv_no.search(this.filter_text.trim()) !=
                        -1 ||
                        value.entry_no.search(this.filter_text.trim()) != -1 ||
                        value.pkg_value.search(this.filter_text.trim()) != -1
                    );
                });
            }

            return filteredImport;
        },
    },

    methods: {
        onLcStatusChange() {
            if (this.import_master.length == 0) {
                return;
            } else {
                if (this.inputField.lc_status == null || this.inputField.lc_status.lenght == 0) {
                    this.inputField.import_master = this.import_master;
                } else {
                    this.inputField.import_master = this.import_master.filter((item) => item.lc_status == this.inputField.lc_status);
                }
            }
        },

        generate() {
            if (this.inputField.unit_id == null) {
                $.notify("Unit is required", "error");
            } else if (this.inputField.bank_id == null) {
                $.notify("Bank is required", "error");
            } else {
                this.loader = true;
                axios
                    .get(`/commercial/import/bill-of-entry-submission/get_import_data/${this.inputField.unit_id}/${this.inputField.bank_id}`)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.import_master = this.inputField.import_master = Object.values(
                                response.data.import_master
                            );
                        } else {
                            this.import_master = this.inputField.import_master = [];
                        }
                        this.loader = false;
                    })
                    .catch((error) => {
                        if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, 'error');
                        }
                    });
            }
        },
        import_data_select_all() {
            if (this.import_select_all) {
                this.inputField.import_master.forEach((val) => {
                    val.check = true;
                });
            } else {
                this.inputField.import_master.forEach((val) => {
                    val.check = false;
                });
            }
        },

        store() {
            if (this.inputField.unit_id == null) {
                $.notify("Unit is required", "error");
            } else if (this.inputField.bank_id == null) {
                $.notify("File is required", "error");
            } else {
                let check = false;
                Object.values(this.inputField.import_master).forEach((val) => {
                    if (val.check == true) {
                        check = true;
                    }
                });
                let importMaster = this.inputField.import_master;
                let checkedImportMaster = this.inputField.import_master.filter(item => item.check == true);
                this.inputField.import_master = checkedImportMaster;

                if (check) {
                    axios
                        .post(
                            "/commercial/import/bill-of-entry-submission",
                            this.inputField
                        )
                        .then(function (response) {
                            if (response.data.type === "success") {
                                setTimeout(function () {
                                    window.location.href =
                                        window.location.origin +
                                        "/commercial/import/bill-of-entry-submission";
                                }, 500);
                            }

                            $.notify(response.data.message, response.data.type);
                        })
                        .catch((error) => {
                            if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                                $.notify(error.response.data.message, 'error');
                            }
                        });
                } else {
                    this.inputField.import_master = importMaster
                    $.notify("Please Check at least one Invoice", "error");
                }
            }

        },
        check_all_check_data() {
            // this.import_select_all = true;
            Object.values(this.inputField.import_master).forEach((val) => {
                if (val.check == false) {
                    this.import_select_all = false;
                }
            });
        }
    },
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

.form-control {
    height: 35px !important;
    width: 100% !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}

/* .v-select.select-data.vs--single.vs--searchable {
    width: 95px;
} */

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

.sticky-footer {
    background: aliceblue;
    position: sticky;
    bottom: 0;
    box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 99;
}
</style>
