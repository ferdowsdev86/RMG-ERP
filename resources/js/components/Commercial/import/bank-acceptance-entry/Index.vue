<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem">
                        <i class="las la-plus-circle"></i> Add New
                    </button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Bank Acceptance Entry List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body" id="printArea">
                                    <div class="col-md-12 report-header">
                                        <div
                                            style="
                                                text-align: center;
                                                width: 100%;
                                            "
                                        >
                                            <h5
                                                style="
                                                    margin: 0;
                                                    font-size: 16px;
                                                "
                                            >
                                                <b
                                                    >Bank Acceptance Entry
                                                    List</b
                                                >
                                            </h5>
                                        </div>
                                    </div>
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="15"
                                        :search="search"
                                        class="elevation-2 table table-bordered"
                                    >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template #item.lc_number="{ item }">
                                            <td
                                                :class="
                                                    item.dad_status == 1
                                                        ? 'bg-success'
                                                        : ''
                                                "
                                            >
                                                <a
                                                    :style="
                                                        item.dad_status == 1
                                                            ? 'color: black'
                                                            : 'color: #1976d2'
                                                    "
                                                    @click="
                                                        get_bill_payment(
                                                            item,
                                                            tableData.indexOf(
                                                                item
                                                            )
                                                        )
                                                    "
                                                    >{{ item.lc_number }}</a
                                                >
                                            </td>
                                        </template>
                                        <template
                                            v-slot:item.actions="{ item }"
                                            class="hidden-print"
                                        >
                                            <div class="btn-group">
                                                <a
                                                    type="button"
                                                    class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown"
                                                    aria-haspopup="true"
                                                    aria-expanded="false"
                                                    title="Action"
                                                >
                                                    <i
                                                        class="las la-cog action-icon-group"
                                                    ></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="
                                                            editItem(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        ><i
                                                            class="ace-icon fa fa-pencil bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Edit</span
                                                        >
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="viewItem(item)"
                                                        ><i
                                                            class="text-warning fa fa-eye bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >View</span
                                                        >
                                                    </a>
                                                    <!-- <a
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="
                                                            deleteItem(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        ><i
                                                            class="fa fa-trash text-danger"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Delete</span
                                                        >
                                                    </a> -->
                                                </div>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div
            id="right_modal_item"
            v-if="bankAcceptanceModal"
            role="dialog"
            aria-labelledby="right_modal_item"
            class="modal right fade show"
            aria-modal="true"
            style="display: block; background: rgba(0, 0, 0, 0.5)"
        >
            <div
                class="modal-dialog modal-lg right-modal-width"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <a
                            class="view prev_btn-job"
                            @click="bankAcceptanceModal = false"
                            data-toggle="tooltip"
                            data-dismiss="modal"
                            data-placement="top"
                            title=""
                            data-original-title="Back to BTB List"
                        >
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5
                            class="modal-title right-modal-title text-center capitalize"
                            id="modal-title-right"
                        >
                            {{ modalTitle }}
                        </h5>
                        <button
                            type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <div class="form-group has-required has-float-label">
                                                <v-select
                                                    v-model="fields.btb_master_id"
                                                    :filterable="false"
                                                    @input="setLCData"
                                                    :options="lcList"
                                                    label="lc_number"
                                                    :reduce="(lc) => lc.id"
                                                    @search="onSearchLC"
                                                    id="lc_number"
                                                    placeholder="Type to search ILC No ..."
                                                >
                                                    <template slot="no-options">
                                                        Type to search ILC No.
                                                        ...
                                                    </template>
                                                </v-select>
                                                <label for="bank_id">ILC Number</label
                                                >
                                                <small
                                                    v-if="errors.btb_master_id"
                                                    class="text-danger"
                                                    >{{
                                                        errors.btb_master_id[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <div
                                                class="form-group has-required has-float-label"
                                            >
                                                <input
                                                    type="text"
                                                    id="bank_id"
                                                    class="form-control"
                                                    v-model="fields.bank"
                                                    readonly
                                                    autocomplete="off"
                                                />
                                                <label for="bank_id"
                                                    >Bank</label
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div
                                        class="row mx-1"
                                        style="overflow-y: scroll"
                                    >
                                        <table
                                            class="table table-bordered table-sm"
                                        >
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th class="text-center">
                                                        File NO.
                                                    </th>
                                                    <th class="text-center">
                                                        Supplier
                                                    </th>
                                                    <th class="text-center">
                                                        B/L Number
                                                    </th>
                                                    <th class="text-center">
                                                        B/L Date
                                                    </th>
                                                    <th class="text-center">
                                                        Value
                                                    </th>
                                                    <th class="text-center">
                                                        <i class="ace-icon fa fa-trash text-white">
                                                                            </i>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template
                                                    v-if="
                                                        fields.invoice_list.length > 0
                                                    "
                                                >
                                                    <tr
                                                        v-for="(
                                                            bill, i
                                                        ) in fields.invoice_list"
                                                        :key="i"
                                                    >
                                                        <td class="text-center">
                                                            {{ bill.file_no }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ bill.sup_name }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ bill.bl_no }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{
                                                                bill.bl_date
                                                            }}
                                                        </td>
                                                        <td class="text-right">
                                                            $ {{ bill.value }}
                                                        </td>
                                                        <td class="text-center">
                                                             <button type="button" data-toggle="tooltip"
                                                                            data-placement="top" title="Remove"
                                                                            data-original-title="Remove"
                                                                            class="btn btn-xs btn-danger" @click="
                                                                                removeInvoice(
                                                                                    i
                                                                                )
                                                                            ">
                                                                            <i class="ace-icon fa fa-trash">
                                                                            </i>
                                                                        </button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td
                                                            colspan="6"
                                                            class="text-center"
                                                        >
                                                            No Records
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr v-show="invoice_list.length > 0">
                                                    <td>
                                                        <button  type="button"
                                                            class="btn btn-sm btn-success"
                                                            title="Show PO List" @click="invoiceModal = true">
                                                            <i class="fa fa-list"></i>
                                                        </button>
                                                    </td>
                                                    <td class="text-right" colspan="3"><b>Total</b></td>
                                                    <td class="text-right"><b>$ {{ fields.value }}</b></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div class="row py-3">
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="bill_ex_rec_date"
                                                    >Bill Ex. Rec. Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="bill_ex_rec_date"
                                                    class="form-control"
                                                    v-model="
                                                        fields.bill_ex_rec_date
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.bill_ex_rec_date
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .bill_ex_rec_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="discre_date"
                                                    >Discre. Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="discre_date"
                                                    class="form-control"
                                                    v-model="fields.discre_date"
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="errors.discre_date"
                                                    class="text-danger"
                                                    >{{
                                                        errors.discre_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="discre_acp_date"
                                                    >Discre. Acpt. Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="discre_acp_date"
                                                    class="form-control"
                                                    v-model="
                                                        fields.discre_acp_date
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.discre_acp_date
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .discre_acp_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="acceptance_date"
                                                    >Acceptance Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="acceptance_date"
                                                    class="form-control"
                                                    v-model="
                                                        fields.acceptance_date
                                                    "
                                                    @change="dueDate"
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.acceptance_date
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .acceptance_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="negotiation_date"
                                                    >Negotitation Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="negotiation_date"
                                                    class="form-control"
                                                    v-model="
                                                        fields.negotiation_date
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.negotiation_date
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .negotiation_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="days">Days</label>
                                                <input
                                                    type="text"
                                                    id="days"
                                                    class="form-control text-right"
                                                    v-model="fields.days"
                                                    autocomplete="off"
                                                    readonly
                                                />
                                                <small
                                                    v-if="errors.days"
                                                    class="text-danger"
                                                    >{{ errors.days[0] }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="due_date"
                                                    >Due Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="due_date"
                                                    class="form-control"
                                                    v-model="fields.due_date"
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="errors.due_date"
                                                    class="text-danger"
                                                    >{{
                                                        errors.due_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="supplier_due_date"
                                                    >Supplier Due Date</label
                                                >
                                                <input
                                                    type="date"
                                                    id="supplier_due_date"
                                                    class="form-control"
                                                    v-model="
                                                        fields.supplier_due_date
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.supplier_due_date
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .supplier_due_date[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="exchange_rate"
                                                    >Exchange Rate</label
                                                >
                                                <input
                                                    type="text"
                                                    id="exchange_rate"
                                                    class="form-control text-right"
                                                    v-model="
                                                        fields.exchange_rate
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="errors.exchange_rate"
                                                    class="text-danger"
                                                    >{{
                                                        errors.exchange_rate[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="bank_bill_no"
                                                    >Bank Bill</label
                                                >
                                                <input
                                                    type="text"
                                                    id="bank_bill_no"
                                                    class="form-control text-right"
                                                    v-model="
                                                        fields.bank_bill_no
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="errors.bank_bill_no"
                                                    class="text-danger"
                                                    >{{
                                                        errors.bank_bill_no[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="acceptance_comm"
                                                    >Acceptance
                                                    Commission</label
                                                >
                                                <input
                                                    type="text"
                                                    id="acceptance_comm"
                                                    class="form-control"
                                                    v-model="
                                                        fields.acceptance_comm
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.acceptance_comm
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .acceptance_comm[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <v-select
                                                    v-model="
                                                        fields.bank_frd_receive
                                                    "
                                                    :options="yes_no"
                                                >
                                                </v-select>
                                                <label for="bank_frd_receive"
                                                    >Bank FRD Receive</label
                                                >
                                                <small
                                                    v-if="
                                                        errors.bank_frd_receive
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .bank_frd_receive[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <v-select
                                                    v-model="
                                                        fields.libor_rate_present
                                                    "
                                                    :options="yes_no"
                                                >
                                                </v-select>
                                                <label for="libor_rate_present"
                                                    >Libor Rate Present</label
                                                >
                                                <small
                                                    v-if="
                                                        errors.libor_rate_present
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .libor_rate_present[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="libor_rate"
                                                    >Libor Rate</label
                                                >
                                                <input
                                                    type="text"
                                                    id="libor_rate"
                                                    class="form-control text-right"
                                                    v-model="fields.libor_rate"
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="errors.libor_rate"
                                                    class="text-danger"
                                                    >{{
                                                        errors.libor_rate[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <v-select
                                                    v-model="
                                                        fields.due_provided_by
                                                    "
                                                    :options="bank_calculate"
                                                >
                                                </v-select>
                                                <label for="due_provided_by"
                                                    >Due Date Provided By
                                                    Bank/Calculate</label
                                                >
                                                <small
                                                    v-if="
                                                        errors.due_provided_by
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .due_provided_by[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="mix_period"
                                                    >Mix Period</label
                                                >
                                                <input
                                                    type="text"
                                                    id="mix_period"
                                                    class="form-control text-right"
                                                    v-model="fields.mix_period"
                                                    autocomplete="off"
                                                    readonly
                                                />
                                                <small
                                                    v-if="errors.mix_period"
                                                    class="text-danger"
                                                    >{{
                                                        errors.mix_period[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <label for="bill_ex_drawn_by"
                                                    >Bill Ex Drawn By</label
                                                >
                                                <input
                                                    type="text"
                                                    id="bill_ex_drawn_by"
                                                    class="form-control"
                                                    v-model="
                                                        fields.bill_ex_drawn_by
                                                    "
                                                    autocomplete="off"
                                                />
                                                <small
                                                    v-if="
                                                        errors.bill_ex_drawn_by
                                                    "
                                                    class="text-danger"
                                                    >{{
                                                        errors
                                                            .bill_ex_drawn_by[0]
                                                    }}</small
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button
                                    type="button"
                                    data-dismiss="modal"
                                    class="btn btn-danger btn-sm text-white mr-2"
                                    @click="bankAcceptanceModal = false"
                                >
                                    <i class="las la-times"></i> Close
                                </button>
                                <button
                                    type="button"
                                    id="splTrackDone"
                                    class="btn btn-primary btn-sm text-white"
                                    @click="
                                        modalType === 'Add' ? save() : update()
                                    "
                                >
                                    <i class="las la-check"></i>
                                    {{
                                        modalType === "Add" ? "Save" : "Update"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <div id="splTrack-modal" v-if="invoiceModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-primary">
                                B/L List
                            </h4>
                        </div>

                        <div class="col-md-4 col-sm-4 p-0" >
                            <div class="form-group has-float-label">
                                <v-select v-model="checkedInvoice" multiple  :options="invoiceList" label="bl_no" :reduce="
                                        (bill) => bill.id"  id="cm_imp_data_entry_id" placeholder="Search B/L No. ...">
                                </v-select>
                                <label for="cm_imp_data_entry_id">B/L No.</label>
                            </div>
                        </div>
                        <div class="col-md-4"></div>
                        <div class="icon-input col-md-4 p-0">
                            <input class="form-control float-right" style="width: 250px" type="text"
                                v-model="searchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                            height: 50vh;overflow: scroll;
                            ">
                            <div class="container p-o">
                                <table class="table table-bordered table-sm">

                                    <tbody>
                                        <tr class="bg-primary">
                                            <td class="text-center">
                                                File NO.
                                            </td>
                                            <td class="text-center">
                                                Supplier
                                            </td>
                                            <td class="text-center">
                                                B/L Number
                                            </td>
                                            <td class="text-center">
                                                B/L Date
                                            </td>
                                            <td class="text-center">
                                                Value
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" v-model="isCheckAll" @click='checkAll()'>
                                            </td>
                                        </tr>
                                        <template v-if="invoiceList.length > 0">
                                            <tr v-for="(bill, i) in invoiceList" :key="i">
                                                <td class="text-center">
                                                    {{ bill.file_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.sup_name }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.bl_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{
                                                                bill.bl_date
                                                            }}
                                                </td>
                                                <td class="text-right">
                                                    {{ bill.value }}
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" v-model="checkedInvoice" :value="bill.id"
                                             :id="`bill_${bill.id}`" @change="updateCheckAll()" />
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    No Records
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="invoiceModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="confirmSelectedInvoice()">
                                Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"
                    ><h6 class="delete_title">
                        Are you sure you want to delete <br />
                        {{ fields.lc_number }}?
                    </h6></v-card-title
                >
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button
                        text
                        @click="dialogDelete = false"
                        class="btn btn-danger btn-sm text-white mr-5"
                    >
                        <i class="fa fa-times-circle"></i> Cancel
                    </button>
                    <button
                        text
                        @click="deleteConfirm"
                        class="btn btn-primary btn-sm text-white"
                    >
                        <i class="fa fa-check-circle"></i>Yes
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->


        <!-- Start :: DAD ENTRY Modal -->
        <div id="splTrack-modal" v-if="bill_payment_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-md" style="width: 600px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0 bg-primary">
                            <h4 class="modal-title text-white">
                            Bill Payment -  {{ inputPaymentBillField.bank_bill_no }}
                            </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body">
                            <div class="container p-o">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="date"
                                                v-model="inputPaymentBillField.date"
                                                class="datepicker form-control"
                                                id="date"
                                                autocomplete="off"
                                                :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="date">Date :</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.exchange_rate"
                                                class="form-control"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="ex_rate">Ex Rate</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.days_of_int"
                                                class="form-control"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_days">Days Of Int</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.interest_rate"
                                                class="form-control" @input="dadAmountCalculation"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_rate">Int Rate</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.value"
                                                class="form-control"
                                                autocomplete="off"
                                                readonly
                                            />
                                            <label for="amount">Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.interest_amount"
                                                class="form-control"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_rate">Int Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                v-model="inputPaymentBillField.dad_amount"
                                                class="form-control"
                                                type="text"
                                                id="flexCheckDefault" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="flexCheckDefault"> Dad Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-float-label has-required">
                                            <v-select
                                                class="select-data"
                                                v-model="
                                                    inputPaymentBillField.currency_id
                                                "
                                                :options="resultData.currencyList"
                                                label="currency_name"
                                                :reduce="
                                                    (currency_name) => currency_name.id
                                                "
                                                placeholder="Currency"
                                                :disabled="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            ></v-select>

                                            <label for="currency_id">Currency</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="bill_payment_dialog = false">
                                Close
                            </button>
                            <button v-if="parseInt(inputPaymentBillField.dad_status) !== 1" type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="billPaymentStore()">
                                <i v-if="saveBtnLoading" class="fa fa-spinner fa-spin"></i> Save
                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: DAD ENTRY Modal -->

        <ViewModal
            v-if="viewModal"
            :item="viewData"
            @hideModal="viewModal = false"
        />
        <EditModal
            v-if="editModal"
            :item="editData"
            :errors="errors"
            @update="update"
            @hideModal="editModal = false"
        />
    </div>
    <!-- /.page-content -->
</template>

<script>
import moment from "moment";
import ViewModal from "./ViewModal";
import EditModal from "./EditModal";
export default {
    name: "BankAcceptanceEntry",
    components: {
        ViewModal,
        EditModal,
    },
    data() {
        return {
            disable_payment_entry: false,
            filterLCNumberInput: "",
            bill_payment_dialog: false,
            dialogDelete: false,
            dialog: false,
            bankAcceptanceModal: false,
            saveBtnLoading:false,
            invoiceModal: false,
            modalType: "Add",
            modalTitle: "",
            viewModal: false,
            editModal: false,
            disabled: true,
            fields: {},
            yes_no: ["Yes", "No"],
            bank_calculate: ["Bank", "Calculate"],
            lcList: [],
            invoice_list: [],
            errors: {},
            search: "",
            selected_bill_payment_index: null,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },


                {
                    text: "Code",
                    value: "code",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bank",
                    value: "bank_name",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "L/C Number",
                    value: "lc_number",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "B/L No.",
                    value: "bl_no",
                    align: "left",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Acceptance Date",
                    value: "acceptance_date",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Due Date",
                    value: "due_date",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier Due Date",
                    value: "supplier_due_date",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "value",
                    align: "right",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            resultData: [],
            viewData: {},
            editData: {},
            editIndex: "",
            inputPaymentBillField: {
                id: "",
                date: null,
                currency_id: null,
                exchange_rate:"",
                days_of_int:"",
                interest_rate:"",
                interest_amount:"",
                value:"",
                dad_amount:""
            },
            checkedInvoice:[],
            isCheckAll:false,
            searchValue:"",
        };
    },
    props: ["attributes"],

    created() {
        this.tableData = this.attributes.bank_acceptance;
        this.resultData = this.attributes;
        this.editIndex = "";
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },
        invoiceList() {
            let resultArray = this.invoice_list;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.file_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.sup_name
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.bl_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.bl_date
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
    },

    methods: {
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        addItem() {
            this.modalType = "Add",
            this.modalTitle = "Bank Acceptance Entry Form",
            this.disabled = true;
            this.lcList = [];
            this.invoice_list = [];
            this.checkedInvoice = [];
            this.errors = {};
            this.viewData = [];
            this.editData = [];
            this.editIndex = "";
            this.fields = {
                btb_master_id: "",
                bill_ex_rec_date: "",
                acceptance_date: "",
                negotiation_date: "",
                bank_bill_no: "",
                discre_date: "",
                discre_acp_date: "",
                days: "",
                due_date: "",
                exchange_rate: "",
                acceptance_comm: "",
                due_provided_by: "",
                supplier_due_date: "",
                bank_frd_receive: "",
                libor_rate_present: "",
                libor_rate: "",
                mix_period: "",
                bill_ex_drawn_by: "",
                invoice_list:[],
                value:0
            };
            this.bankAcceptanceModal = true;
        },

        save() {
            if (this.fields.invoice_list.length > 0) {
                axios
                    .post(
                        "/commercial/import/bank-acceptance-entry",
                        this.fields
                    )
                    .then((res) => {
                        if (res.data.status === true) {
                            Object.values(res.data.value).forEach((item) => {
                                this.filteredData.unshift(item);
                            });

                            $.notify(
                                res.data.message,
                                res.data.status === true ? "success" : "error"
                            );
                            this.bankAcceptanceModal = false;
                        } else {
                            this.errors = res.data.errors;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else {
                $.notify("Please checked at least one B/L No.", "error");
            }
        },
        editItem(data, k) {
            this.editData = data;
            this.editIndex = k;
            this.editModal = true;
            this.errors = {};
        },
        update(data) {
            var k = this.editIndex;
            this.filteredData[k].bill_ex_rec_date = data.value.bill_ex_rec_date;
            this.filteredData[k].acceptance_date = data.value.acceptance_date;
            this.filteredData[k].negotiation_date = data.value.negotiation_date;
            this.filteredData[k].bank_bill_no = data.value.bank_bill_no;
            this.filteredData[k].discre_date = data.value.discre_date;
            this.filteredData[k].discre_acp_date = data.value.discre_acp_date;
            this.filteredData[k].days = data.value.days;
            this.filteredData[k].due_date = data.value.due_date;
            this.filteredData[k].supplier_due_date =
                data.value.supplier_due_date;
            this.editModal = false;
        },
        viewItem(data) {
            this.viewData = [];
            this.viewData = data;
            this.viewModal = true;
        },

        deleteItem(data, k) {
            this.dialogDelete = true;
            this.fields.id = data.id;
            this.fields.lc_number = data.lc_number;
            this.fields.index = k;
        },
        deleteConfirm() {
            try {
                axios
                    .delete(
                        "/commercial/import/bank-acceptance-entry/" +
                            this.fields.id
                    )
                    .then((response) => {
                        if (response.data.status === true) {
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(
                            response.data.message,
                            response.data.status === true ? "success" : "error"
                        );
                    });
            } catch (e) {
                console.log(e);
            }
        },

        onSearchLC(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/import/search-lc-list/${search}`)
                    .then((response) => {
                        this.lcList = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }
        },
        setLCData() {
            this.fields.invoice_list = [];
            this.fields.bank = "";
            this.invoice_list = [];
            this.checkedInvoice = [];
            this.fields.bank = "";
            this.fields.days = "";
            this.fields.mix_period = "";
            if (this.lcList.length) {
                if (this.fields.btb_master_id) {

                    this.fields.bank = this.lcList.filter(
                        (item) =>
                            parseInt(item.id) ===
                            parseInt(this.fields.btb_master_id)
                    )[0].bank_name;
                    this.fields.days = this.lcList.filter(
                        (item) =>
                            parseInt(item.id) ===
                            parseInt(this.fields.btb_master_id)
                    )[0].lc_period;
                    this.fields.mix_period = this.lcList.filter(
                        (item) =>
                            parseInt(item.id) ===
                            parseInt(this.fields.btb_master_id)
                    )[0].supplier_period;

                    axios
                    .get(`/commercial/import/search-lc-invoice-list/${this.fields.btb_master_id}`)
                    .then((response) => {
                        this.invoice_list = response.data;
                        if(this.invoice_list.length > 0)
                        {
                            this.invoiceModal = true;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });

                }
            }

        },
        dueDate()
        {
            if(this.fields.acceptance_date && this.fields.days)
            {
                this.fields.due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.supplierDueDate();
            }else{
                this.fields.due_date ='';
                this.fields.supplier_due_date ='';
            }
        },
        supplierDueDate()
        {
            if(this.fields.due_date)
            {
                this.fields.supplier_due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.mix_period ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
                // this.fields.supplier_due_date = moment(this.fields.due_date).subtract(parseInt(this.fields.mix_period ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
            }
        },
        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedInvoice = [];
            if(this.isCheckAll && this.invoice_list.length > 0){ // Check all
                Object.values(this.invoice_list).forEach((item) => {
                    this.checkedInvoice.push(item.id);
                });
            }
        },
        updateCheckAll(){
            console.log(this.checkedInvoice.length,this.fields.invoice_list.length);
            if(this.checkedInvoice.length == this.invoice_list.length){

                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
        },
        confirmSelectedInvoice()
        {
            if (this.checkedInvoice.length > 0) {
                this.fields.invoice_list = [];
                this.fields.value = 0;
                let value = 0;
                Object.values(this.checkedInvoice).forEach((item) => {
                    console.log(item);
                    let invoice = this.invoice_list.filter((bill) => {
                        console.log(bill,item);
                        return parseInt(bill.id) == parseInt(item);
                    })[0];
                    value += parseFloat(invoice.value);
                    this.fields.invoice_list.push(invoice);
                });
                this.fields.value = value.toFixed(2);
                this.invoiceModal = false;
            } else {
                this.fields.invoice_list = [];
                $.notify("Please checked at least one B/L!", "error");
            }
        },
        removeInvoice(index) {
             const checked_inv_array_index = this.checkedInvoice.indexOf(
                this.fields.invoice_list[index].id
            );
            if (checked_inv_array_index > -1) {
                // only splice array when item is found
                this.checkedInvoice.splice(checked_inv_array_index, 1); // 2nd parameter means remove one item only
                this.fields.invoice_list.splice(index, 1);
            }
        },
        get_bill_payment(item, index) {
            this.saveBtnLoading = false;
            this.inputPaymentBillField =  {
                id: item.id,
                bank_bill_no:item.bank_bill_no,
                date: item.dad_date ? item.dad_date : null,
                exchange_rate:item.exchange_rate,
                days_of_int: item.days_of_int ? item.days_of_int : parseInt(item.days),
                interest_rate: item.interest_rate ? item.interest_rate : 0,
                interest_amount: item.interest_amount ? item.interest_amount : 0,
                value:item.value,
                dad_amount: item.dad_amount ? item.dad_amount : item.value,
                index:index,
                currency_id: item.currency_id ? parseInt(item.currency_id) : 1,
                dad_status:item.dad_status ? parseInt(item.dad_status) : 0
            };
            this.bill_payment_dialog = true;
        },
        dadAmountCalculation()
        {
            this.inputPaymentBillField.interest_rate = this.inputPaymentBillField.interest_rate ? parseFloat(this.inputPaymentBillField.interest_rate) : 0;
            this.inputPaymentBillField.interest_amount = (((parseFloat(this.inputPaymentBillField.value) * parseInt(this.inputPaymentBillField.days_of_int) * this.inputPaymentBillField.interest_rate)/360)/100).toFixed(2);
            this.inputPaymentBillField.dad_amount = (parseFloat(this.inputPaymentBillField.value) + parseFloat(this.inputPaymentBillField.interest_amount)).toFixed(2);
        },
        billPaymentStore() {
            if(parseFloat(this.inputPaymentBillField.dad_amount) > 0)
            {
                if(this.inputPaymentBillField.date)
                {
                    this.saveBtnLoading = true;
                    axios
                        .post(
                            "/commercial/import/bill_payment_store",
                            this.inputPaymentBillField
                        )
                        .then((res) => {
                            this.saveBtnLoading = false;
                            $.notify(res.data.message, res.data.type);
                            if (res.data.type === "success") {
                                this.tableData[this.inputPaymentBillField.index].dad_status = 1;
                                this.bill_payment_dialog = false;
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                        });
                }else{
                    $.notify('Date is requried!', 'error');
                }
            }else{
                $.notify('Dad amount must be greater than 0!', 'error');
            }

        },
    },
};
</script>

<style scoped>
.vs__dropdown-menu {
    overflow: visible;
    z-index: 2000;
    position: relative;
}

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}
.consignment-pi-table {
    padding-top: 15px;
    padding-left: 15px;
    padding-right: 15px;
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
.report-header {
    display: none;
}
.wd100 {
    width: 100px !important;
}
.form-control {
    height: 35px !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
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
#amendment_section td {
    vertical-align: middle !important;
}
#amendment_section th,
#charge_section td {
    vertical-align: baseline !important;
}
.cancel_section {
    border: 1px solid #eee;
}
.cursor-pointer {
    cursor: pointer;
}
.font12 {
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.form-group {
    margin-bottom: 0px !important;
}
</style>
