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
                                        Export Entry List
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

                                <div class="panel-body">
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
                                                <b>Export Entry List</b>
                                            </h5>
                                        </div>
                                    </div>
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="15"
                                        :search="search"
                                        :class="
                                            tableClass ? 'v-data-table' : ''
                                        "
                                        class="elevation-2 table table-bordered masterTable"
                                    >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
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
                                                        v-if="
                                                            parseInt(
                                                                item.status
                                                            ) === 0
                                                        "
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
                                                            class="text-success fa fa-file-text bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >View</span
                                                        >
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="
                                                            showUploadFileModal(
                                                                item
                                                            )
                                                        "
                                                        ><i
                                                            class="text-warning fa fa-upload bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Upload File</span
                                                        >
                                                    </a>
                                                    <a
                                                        v-if="
                                                            parseInt(
                                                                item.status
                                                            ) === 0
                                                        "
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="
                                                            showLockConfirmModal(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        ><i
                                                            class="text-red fa fa-lock bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Lock</span
                                                        >
                                                    </a>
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
            v-if="dialog"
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
                            @click="dialog = false"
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
                                <div
                                    class="container-fluid pt-3"
                                    style="position: relative"
                                >
                                    <div class="row" v-if="loader">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div
                                                        class="pageload report-section-fixed"
                                                    >
                                                        <div
                                                            class="animationLoading"
                                                        >
                                                            <div
                                                                id="container-loader"
                                                            >
                                                                <div
                                                                    id="one"
                                                                ></div>
                                                                <div
                                                                    id="two"
                                                                ></div>
                                                                <div
                                                                    id="three"
                                                                ></div>
                                                            </div>
                                                            <div
                                                                id="four"
                                                            ></div>
                                                            <div
                                                                id="five"
                                                            ></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-else>
                                        <div class="col-md-9 px-0">
                                            <div
                                                class="card"
                                                style="z-index: 9 !important"
                                            >
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">
                                                        ELC Information
                                                    </h5>
                                                    <div class="row py-3">
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                            v-if="
                                                                modalType ===
                                                                'Add'
                                                            "
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        po_id
                                                                    "
                                                                    :filterable="
                                                                        false
                                                                    "
                                                                    @input="
                                                                        getPOData
                                                                    "
                                                                    :options="
                                                                        pos
                                                                    "
                                                                    label="po_no"
                                                                    :reduce="
                                                                        (po) =>
                                                                            po.po_id
                                                                    "
                                                                    @search="
                                                                        onPOSearch
                                                                    "
                                                                    id="po_no"
                                                                    placeholder="Search PO No. ..."
                                                                >
                                                                    <template
                                                                        slot="no-options"
                                                                    >
                                                                        Type to
                                                                        search
                                                                        PO No.
                                                                        ...
                                                                    </template>
                                                                </v-select>
                                                                <label
                                                                    for="po_no"
                                                                    >PO
                                                                    No.</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.po_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .po_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                            v-if="
                                                                modalType ===
                                                                'Add'
                                                            "
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.file_id
                                                                    "
                                                                    :filterable="
                                                                        false
                                                                    "
                                                                    @input="
                                                                        getFileData
                                                                    "
                                                                    :options="
                                                                        files
                                                                    "
                                                                    label="file_no"
                                                                    :reduce="
                                                                        (
                                                                            file
                                                                        ) =>
                                                                            file.id
                                                                    "
                                                                    @search="
                                                                        onSearch
                                                                    "
                                                                    id="file_no"
                                                                    placeholder="Search File No. ... ..."
                                                                >
                                                                    <template
                                                                        slot="no-options"
                                                                    >
                                                                        Type to
                                                                        search
                                                                        File No.
                                                                        ...
                                                                    </template>
                                                                </v-select>
                                                                <label
                                                                    for="file_no"
                                                                    >File
                                                                    No.</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.file_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .file_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                            v-else
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <input
                                                                    type="hidden"
                                                                    id="file_id"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.file_id
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <input
                                                                    type="text"
                                                                    id="file_no"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.file_no
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="file_no"
                                                                    >File
                                                                    No.</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.file_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .file_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="invoice_no"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.invoice_no
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="invoice_no"
                                                                    >Invoice
                                                                    No.</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.invoice_no
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .invoice_no[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <input
                                                                    type="date"
                                                                    id="invoice_date"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.invoice_date
                                                                    "
                                                                    autocomplete="off"
                                                                />
                                                                <label
                                                                    for="invoice_date"
                                                                    >Invoice
                                                                    Date</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.invoice_date
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .invoice_date[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="exp_no"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.exp_no
                                                                    "
                                                                    autocomplete="off"
                                                                />
                                                                <label
                                                                    for="exp_no"
                                                                    >Exp.
                                                                    No.</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.exp_no
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .exp_no[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="date"
                                                                    id="exp_date"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.exp_date
                                                                    "
                                                                    autocomplete="off"
                                                                />
                                                                <label
                                                                    for="exp_date"
                                                                    >Exp.
                                                                    Date</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.exp_date
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .exp_date[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="elc_no"
                                                                    class="form-control"
                                                                    :style="
                                                                        lc_list.length &&
                                                                        modalType ===
                                                                            'Add'
                                                                            ? 'background: #0db3c5;color:white;cursor:pointer;'
                                                                            : ''
                                                                    "
                                                                    @click="
                                                                        lcDataModal =
                                                                            modalType ===
                                                                            'Add'
                                                                                ? true
                                                                                : false
                                                                    "
                                                                    v-model="
                                                                        fields.elc_no
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="elc_no"
                                                                    >ELC
                                                                    No.</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.elc_no
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .elc_no[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="elc_date"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.elc_date
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="elc_date"
                                                                    >ELC
                                                                    Date</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.elc_date
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .elc_date[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-3 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="bank"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.bank
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="bank"
                                                                    >ELC Open
                                                                    Bank</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.bank
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .bank[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="hidden"
                                                                    id="buyer_id"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.buyer_id
                                                                    "
                                                                    autocomplete="off"
                                                                />
                                                                <input
                                                                    type="text"
                                                                    id="buyer"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.buyer
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="buyer"
                                                                    >Buyer</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.buyer
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .buyer[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-3 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="buyer_bank"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.buyer_bank
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="buyer_bank"
                                                                    >Buyer
                                                                    Bank</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.buyer_bank
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .buyer_bank[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.ship_mode_id
                                                                    "
                                                                    :options="
                                                                        ship_mode
                                                                    "
                                                                    label="shipping_mode_name"
                                                                    :reduce="
                                                                        (
                                                                            mode
                                                                        ) =>
                                                                            mode.id
                                                                    "
                                                                    id="ship_mode_id"
                                                                    placeholder="Select Mode"
                                                                >
                                                                </v-select>
                                                                <label
                                                                    for="ship_mode_id"
                                                                    >Shipping
                                                                    Mode</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.ship_mode_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .ship_mode_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="px-1 pt-0 pb-3"
                                                            :class="
                                                                modalType ===
                                                                'Add'
                                                                    ? 'col-md-2'
                                                                    : 'col-md-3'
                                                            "
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="port_of_loading"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.port_of_loading
                                                                    "
                                                                    autocomplete="off"
                                                                />
                                                                <label
                                                                    for="port_of_loading"
                                                                    >Port Of
                                                                    Loading</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.port_of_loading
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .port_of_loading[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.inco_term_id
                                                                    "
                                                                    :options="
                                                                        incoterms
                                                                    "
                                                                    label="name"
                                                                    :reduce="
                                                                        (
                                                                            incoterm
                                                                        ) =>
                                                                            incoterm.id
                                                                    "
                                                                    id="inco_term_id"
                                                                    placeholder="Select Incoterms"
                                                                >
                                                                </v-select>
                                                                <label
                                                                    for="inco_term_id"
                                                                    >Incoterms</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.inco_term_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .inco_term_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-2 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="item"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.item
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="item"
                                                                    >Item</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.item
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .item[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>

                                                        <div
                                                            class="px-1 pt-0 pb-3"
                                                            :class="
                                                                modalType ===
                                                                'Add'
                                                                    ? 'col-md-4'
                                                                    : 'col-md-5'
                                                            "
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="fabric_description"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.fabric_description
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="fabric_description"
                                                                    >Fabric
                                                                    Description</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.fabric_description
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .fabric_description[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-5 col-sm-6 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <input
                                                                    type="text"
                                                                    id="garment_description"
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.garment_description
                                                                    "
                                                                    autocomplete="off"
                                                                    readonly
                                                                />
                                                                <label
                                                                    for="garment_description"
                                                                    >Garment
                                                                    Description</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.garment_description
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .garment_description[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-4 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.country_id
                                                                    "
                                                                    @input="
                                                                        getBuyerNotifyParty
                                                                    "
                                                                    :options="
                                                                        countries
                                                                    "
                                                                    id="country_id"
                                                                    label="cnt_name"
                                                                    :reduce="
                                                                        (
                                                                            country
                                                                        ) =>
                                                                            country.cnt_id
                                                                    "
                                                                    placeholder="Select Country"
                                                                >
                                                                </v-select>
                                                                <label
                                                                    for="country_id"
                                                                    >Destination</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.country_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .country_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>

                                                        <div
                                                            class="col-md-3 col-sm-12 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.mr_port_id
                                                                    "
                                                                    :options="
                                                                        ports
                                                                    "
                                                                    id="mr_port_id"
                                                                    label="port_name"
                                                                    :reduce="
                                                                        (
                                                                            port
                                                                        ) =>
                                                                            port.id
                                                                    "
                                                                    placeholder="Select Port"
                                                                >
                                                                </v-select>
                                                                <label
                                                                    for="mr_port_id"
                                                                    >Port Of
                                                                    Discharge</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.mr_port_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .mr_port_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 pr-0">
                                            <div
                                                class="card"
                                                style="z-index: 9 !important"
                                            >
                                                <div
                                                    class="card-body bordered"
                                                    style="min-height: 234px"
                                                >
                                                    <h5 class="floating-title">
                                                        Notify Party & Delivery
                                                        Address
                                                    </h5>
                                                    <div class="row py-3">
                                                        <div
                                                            class="col-md-12 col-sm-12 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-required has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.notify_party_id
                                                                    "
                                                                    :options="
                                                                        parties
                                                                    "
                                                                    @input="
                                                                        getNotifyPartyContacts()
                                                                    "
                                                                    id="notify_party_id"
                                                                    label="name"
                                                                    :reduce="
                                                                        (
                                                                            party
                                                                        ) =>
                                                                            party.id
                                                                    "
                                                                    placeholder="Select Notify Party"
                                                                >
                                                                </v-select>
                                                                <label
                                                                    for="notify_party_id"
                                                                    >Notify
                                                                    Party</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.notify_party_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .notify_party_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-12 col-sm-12 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <v-select
                                                                    v-model="
                                                                        fields.notify_party_contact_id
                                                                    "
                                                                    multiple
                                                                    :options="
                                                                        contacts
                                                                    "
                                                                    id="notify_party_contact_id"
                                                                    label="name"
                                                                    :reduce="
                                                                        (
                                                                            party
                                                                        ) =>
                                                                            party.id
                                                                    "
                                                                    placeholder="Select Notify Party"
                                                                >
                                                                </v-select>
                                                                <label
                                                                    for="notify_party_contact_id"
                                                                    >Also Notify
                                                                    Party</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.notify_party_contact_id
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .notify_party_contact_id[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-md-12 col-sm-4 px-1 pt-0 pb-3"
                                                        >
                                                            <div
                                                                class="form-group has-float-label"
                                                            >
                                                                <textarea
                                                                    id="delivery_address"
                                                                    style="
                                                                        height: 65px !important;
                                                                        line-height: 17px;
                                                                    "
                                                                    class="form-control"
                                                                    v-model="
                                                                        fields.delivery_address
                                                                    "
                                                                    autocomplete="off"
                                                                ></textarea>
                                                                <label
                                                                    for="delivery_address"
                                                                    >Delivery
                                                                    Address</label
                                                                >
                                                                <small
                                                                    v-if="
                                                                        errors.delivery_address
                                                                    "
                                                                    class="text-danger"
                                                                    >{{
                                                                        errors
                                                                            .delivery_address[0]
                                                                    }}</small
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ===== -->
                                        <div class="col-md-12 px-0">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">
                                                        PO Information
                                                    </h5>
                                                    <div
                                                        class="row py-3 px-2"
                                                        style="
                                                            overflow-x: scroll;
                                                        "
                                                    >
                                                        <table
                                                            class="table table-sm table-bordered"
                                                            id="amendment_section"
                                                        >
                                                            <thead
                                                                class="bg-primary"
                                                            >
                                                                <tr>
                                                                    <th
                                                                        class="text-center"
                                                                    >
                                                                        PO No.
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                    >
                                                                        Order
                                                                        No.
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                    >
                                                                        Fob Date
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                        style="
                                                                            width: 80px;
                                                                        "
                                                                    >
                                                                        UPX $
                                                                    </th>
                                                                    <th></th>
                                                                    <th
                                                                        class="text-center"
                                                                        style="
                                                                            width: 100px;
                                                                        "
                                                                    >
                                                                        Order
                                                                        Qty
                                                                    </th>
                                                                    <th></th>
                                                                    <th
                                                                        class="text-center"
                                                                        style="
                                                                            width: 120px;
                                                                        "
                                                                    >
                                                                        Total
                                                                        Export
                                                                        Qty
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                        style="
                                                                            width: 100px;
                                                                        "
                                                                    >
                                                                        Invoice
                                                                        Qty
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                    >
                                                                        Cartons
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                    >
                                                                        Value $
                                                                    </th>
                                                                    <th
                                                                        class="text-center"
                                                                    >
                                                                        Action
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr
                                                                    v-for="(
                                                                        po_list,
                                                                        i
                                                                    ) in fields.po_list"
                                                                    :key="i"
                                                                >
                                                                    <td
                                                                        class="text-center"
                                                                    >
                                                                        {{
                                                                            po_list.po_no
                                                                        }}
                                                                    </td>
                                                                    <td
                                                                        class="text-center"
                                                                    >
                                                                        {{
                                                                            po_list.order_no
                                                                        }}
                                                                    </td>
                                                                    <td
                                                                        class="text-center"
                                                                    >
                                                                        {{
                                                                            po_list.fob_date
                                                                        }}
                                                                    </td>
                                                                    <td
                                                                        class="text-right"
                                                                    >
                                                                        <input
                                                                            type="text"
                                                                            @keyup="
                                                                                calculateValue(
                                                                                    i,
                                                                                    1
                                                                                )
                                                                            "
                                                                            class="form-control text-right"
                                                                            style="
                                                                                width: 80px;
                                                                            "
                                                                            v-model="
                                                                                po_list.upx
                                                                            "
                                                                        />
                                                                        <small
                                                                            v-if="
                                                                                errors[
                                                                                    `po_list.${i}.upx`
                                                                                ]
                                                                            "
                                                                            class="text-danger"
                                                                            >{{
                                                                                errors[
                                                                                    `po_list.${i}.upx`
                                                                                ][0]
                                                                            }}</small
                                                                        >
                                                                    </td>
                                                                    <td
                                                                        class="text-center"
                                                                    >
                                                                        {{
                                                                            po_list.upx
                                                                                ? po_list.upx_uom
                                                                                : ""
                                                                        }}
                                                                    </td>
                                                                    <td
                                                                        class="text-right"
                                                                    >
                                                                        <input
                                                                            type="text"
                                                                            class="form-control text-right"
                                                                            style="
                                                                                width: 100px;
                                                                            "
                                                                            v-model="
                                                                                po_list.po_qty
                                                                            "
                                                                        />
                                                                        <small
                                                                            v-if="
                                                                                errors[
                                                                                    `po_list.${i}.po_qty`
                                                                                ]
                                                                            "
                                                                            class="text-danger"
                                                                            >{{
                                                                                errors[
                                                                                    `po_list.${i}.po_qty`
                                                                                ][0]
                                                                            }}</small
                                                                        >
                                                                    </td>
                                                                    <td
                                                                        class="text-center"
                                                                    >
                                                                        {{
                                                                            po_list.po_qty
                                                                                ? po_list.order_uom
                                                                                : ""
                                                                        }}
                                                                    </td>
                                                                    <td
                                                                        class="text-right"
                                                                    >
                                                                        <input
                                                                            type="text"
                                                                            class="form-control text-right"
                                                                            style="
                                                                                width: 120px;
                                                                            "
                                                                            v-model="
                                                                                po_list.total_export_qty
                                                                            "
                                                                        />
                                                                    </td>
                                                                    <td
                                                                        class="text-right"
                                                                        :class="
                                                                            po_list.qty_changed ===
                                                                            true
                                                                                ? 'tooltip-wrapper'
                                                                                : ''
                                                                        "
                                                                    >
                                                                        <div
                                                                            class="toolTip"
                                                                        >
                                                                            {{
                                                                                po_list.qty_changed ===
                                                                                true
                                                                                    ? `Quantity changed from ${po_list.old_inv_qty} to ${po_list.invoice_qty}`
                                                                                    : ""
                                                                            }}
                                                                        </div>
                                                                        <input
                                                                            type="text"
                                                                            @keyup="
                                                                                calculateValue(
                                                                                    i,
                                                                                    1
                                                                                )
                                                                            "
                                                                            class="form-control text-right"
                                                                            style="
                                                                                width: 100px;
                                                                            "
                                                                            :style="
                                                                                po_list.qty_changed ===
                                                                                true
                                                                                    ? 'background:#ff6f00;color:white;'
                                                                                    : ''
                                                                            "
                                                                            v-model="
                                                                                po_list.invoice_qty
                                                                            "
                                                                        />
                                                                        <small
                                                                            v-if="
                                                                                errors[
                                                                                    `po_list.${i}.invoice_qty`
                                                                                ]
                                                                            "
                                                                            class="text-danger"
                                                                            >{{
                                                                                errors[
                                                                                    `po_list.${i}.invoice_qty`
                                                                                ][0]
                                                                            }}</small
                                                                        >
                                                                    </td>
                                                                    <td
                                                                        class="text-right"
                                                                    >
                                                                        <input
                                                                            type="text"
                                                                            class="form-control wd100 text-right"
                                                                            v-model="
                                                                                po_list.carton_qty
                                                                            "
                                                                        />
                                                                    </td>
                                                                    <td
                                                                        class="text-right"
                                                                    >
                                                                        <input
                                                                            type="text"
                                                                            class="form-control wd100 text-right"
                                                                            v-model="
                                                                                po_list.value
                                                                            "
                                                                            readonly
                                                                        />
                                                                        <small
                                                                            v-if="
                                                                                errors[
                                                                                    `po_list.${i}.value`
                                                                                ]
                                                                            "
                                                                            class="text-danger"
                                                                            >{{
                                                                                errors[
                                                                                    `po_list.${i}.value`
                                                                                ][0]
                                                                            }}</small
                                                                        >
                                                                    </td>
                                                                    <td
                                                                        class="text-center"
                                                                    >
                                                                        <button
                                                                            v-if="
                                                                                po_list.po_id
                                                                            "
                                                                            type="button"
                                                                            class="btn btn-xs btn-primary text-white mr-2"
                                                                            data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Edit"
                                                                            @click="
                                                                                editRow(
                                                                                    po_list,
                                                                                    i
                                                                                )
                                                                            "
                                                                        >
                                                                            <i
                                                                                class="ace-icon fa fa-pencil bigger-120"
                                                                            ></i>
                                                                        </button>
                                                                        <button
                                                                            v-if="
                                                                                po_list.po_id
                                                                            "
                                                                            type="button"
                                                                            data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Remove"
                                                                            data-original-title="Remove"
                                                                            class="btn btn-xs btn-danger"
                                                                            @click="
                                                                                removeRow(
                                                                                    i
                                                                                )
                                                                            "
                                                                        >
                                                                            <i
                                                                                class="ace-icon fa fa-trash"
                                                                            >
                                                                            </i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        colspan="5"
                                                                    >
                                                                        <button
                                                                            v-show="
                                                                                poList.length >
                                                                                0
                                                                            "
                                                                            type="button"
                                                                            class="btn btn-sm btn-success"
                                                                            title="Show PO List"
                                                                            @click="
                                                                                showSelectLCPOList
                                                                            "
                                                                        >
                                                                            <i
                                                                                class="fa fa-list"
                                                                            ></i>
                                                                        </button>
                                                                    </td>
                                                                    <td>
                                                                        <input
                                                                            type="text"
                                                                            class="form-control wd100 text-right"
                                                                            style="
                                                                                width: 80px;
                                                                            "
                                                                            v-model="
                                                                                fields.total_po_qty
                                                                            "
                                                                            readonly
                                                                        />
                                                                    </td>
                                                                    <td></td>
                                                                    <td>
                                                                        <input
                                                                            type="text"
                                                                            class="form-control text-right"
                                                                            style="
                                                                                width: 120px;
                                                                            "
                                                                            v-model="
                                                                                fields.total_export_qty
                                                                            "
                                                                            readonly
                                                                        />
                                                                    </td>
                                                                    <td>
                                                                        <input
                                                                            type="text"
                                                                            class="form-control wd100 text-right"
                                                                            v-model="
                                                                                fields.total_invoice_qty
                                                                            "
                                                                            readonly
                                                                        />
                                                                    </td>
                                                                    <td></td>
                                                                    <td>
                                                                        <input
                                                                            type="text"
                                                                            class="form-control wd100 text-right"
                                                                            v-model="
                                                                                fields.total_invoice_value
                                                                            "
                                                                            readonly
                                                                        />
                                                                    </td>
                                                                    <td></td>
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
                            <div class="modal-footer">
                                <button
                                    type="button"
                                    data-dismiss="modal"
                                    class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog = false"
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

        <!-- Edit PO Table Row Data Modal -->
        <div
            id="splTrack-modal"
            v-if="editRowDataModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="sizeLabel"
            class="modal fade show"
            style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            "
            aria-modal="true"
        >
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            Add PO No. {{ editRowData.po_no }} Information
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px">
                            <div class="container">
                                <div class="row pt-3">
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="po_no"
                                                class="form-control"
                                                v-model="editRowData.po_no"
                                                autocomplete="off"
                                                readonly
                                            />
                                            <label for="po_no">PO No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="order_no"
                                                class="form-control"
                                                v-model="editRowData.order_no"
                                                autocomplete="off"
                                                readonly
                                            />
                                            <label for="order_no"
                                                >Order No.</label
                                            >
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="isd" class="form-control" v-model="editRowData.isd" autocomplete="off" />
                                            <label for="isd">ISD</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="cbm"
                                                class="form-control text-right custom-bg"
                                                v-model="editRowData.cbm"
                                                autocomplete="off"
                                            />
                                            <label for="cbm">CBM</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cbm" class="form-control" v-model="editRowData.qty_dzn" autocomplete="off" />
                                            <label for="cbm">Qty Dozen</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="gross_weight"
                                                class="form-control text-right custom-bg"
                                                v-model="
                                                    editRowData.gross_weight
                                                "
                                                autocomplete="off"
                                            />
                                            <label for="gross_weight"
                                                >Gross Weight</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="net_weight"
                                                class="form-control text-right custom-bg"
                                                v-model="editRowData.net_weight"
                                                autocomplete="off"
                                            />
                                            <label for="net_weight"
                                                >Net Weight</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="n_n_weight"
                                                class="form-control text-right custom-bg"
                                                v-model="editRowData.n_n_weight"
                                                autocomplete="off"
                                            />
                                            <label for="n_n_weight"
                                                >N N Weight</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="ffc_code"
                                                class="form-control"
                                                v-model="editRowData.ffc_code"
                                                autocomplete="off"
                                            />
                                            <label for="ffc_code"
                                                >FFC Code</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="fob_date"
                                                class="form-control"
                                                v-model="editRowData.fob_date"
                                                autocomplete="off"
                                                readonly
                                            />
                                            <label for="fob_date"
                                                >Fob Date</label
                                            >
                                        </div>
                                    </div>
                                    <div
                                        class="col-md-3 col-sm-4 pt-0 pb-3"
                                        style="position: relative"
                                    >
                                        <div
                                            class="form-group has-float-label w-80px"
                                        >
                                            <input
                                                type="text"
                                                id="upx"
                                                @keyup="
                                                    calculateValue(
                                                        editRowData.index,
                                                        1
                                                    )
                                                "
                                                class="form-control text-right custom-bg"
                                                v-model="editRowData.upx"
                                                autocomplete="off"
                                            />

                                            <label for="upx">UPX $</label>
                                        </div>
                                        <span class="float-span">{{
                                            editRowData.upx_uom
                                        }}</span>
                                    </div>
                                    <div
                                        class="col-md-3 col-sm-4 pt-0 pb-3"
                                        style="position: relative"
                                    >
                                        <div
                                            class="form-group has-float-label w-80px"
                                        >
                                            <input
                                                type="text"
                                                id="order_qty"
                                                class="form-control text-right custom-bg"
                                                v-model="editRowData.po_qty"
                                                autocomplete="off"
                                            />
                                            <label for="order_qty"
                                                >Order Qty</label
                                            >
                                        </div>
                                        <span class="float-span">{{
                                            editRowData.order_uom
                                        }}</span>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="total_export_qty"
                                                class="form-control text-right custom-bg"
                                                v-model="
                                                    editRowData.total_export_qty
                                                "
                                                autocomplete="off"
                                            />
                                            <label for="total_export_qty"
                                                >Total Export Qty</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div
                                            class="form-group has-float-label"
                                            :class="
                                                editRowData.qty_changed === true
                                                    ? 'tooltip-wrapper'
                                                    : ''
                                            "
                                        >
                                            <div class="toolTip">
                                                {{
                                                    editRowData.qty_changed ===
                                                    true
                                                        ? `Quantity changed from ${editRowData.old_inv_qty} to ${editRowData.invoice_qty}`
                                                        : ""
                                                }}
                                            </div>
                                            <input
                                                :style="
                                                    editRowData.qty_changed ===
                                                    true
                                                        ? 'background:#ff6f00;color:white;'
                                                        : ''
                                                "
                                                type="text"
                                                id="invoice_qty"
                                                @keyup="
                                                    calculateValue(
                                                        editRowData.index,
                                                        1
                                                    )
                                                "
                                                class="form-control text-right"
                                                v-model="
                                                    editRowData.invoice_qty
                                                "
                                                autocomplete="off"
                                            />
                                            <label for="invoice_qty"
                                                >Invoice Qty</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="carton_qty"
                                                class="form-control text-right custom-bg"
                                                v-model="editRowData.carton_qty"
                                                autocomplete="off"
                                            />
                                            <label for="carton_qty"
                                                >Cartons</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="value"
                                                class="form-control text-right"
                                                v-model="editRowData.value"
                                                autocomplete="off"
                                            />
                                            <label for="value">Value $</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="gs_upx"
                                                class="form-control text-right"
                                                v-model="editRowData.gs_upx"
                                                autocomplete="off"
                                            />
                                            <label for="gs_upx">GS UPX $</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="gs_value"
                                                class="form-control text-right"
                                                v-model="editRowData.gs_value"
                                                autocomplete="off"
                                            />
                                            <label for="gs_value"
                                                >GS Value $</label
                                            >
                                        </div>
                                    </div>

                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="editRowData.type" id="type" :options="type" placeholder="Select Type">

                                            </v-select>
                                            <label for="type" >Type</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="hidden"
                                                id="clr_id"
                                                class="form-control"
                                                v-model="editRowData.clr_id"
                                                autocomplete="off"
                                                readonly
                                            />
                                            <input
                                                type="text"
                                                id="clr_code"
                                                class="form-control"
                                                v-model="editRowData.clr_code"
                                                autocomplete="off"
                                            />
                                            <label for="clr_code"
                                                >Color Code</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="size"
                                                class="form-control custom-bg"
                                                v-model="editRowData.size"
                                                autocomplete="off"
                                            />
                                            <label for="size">Size</label>
                                        </div>
                                    </div>
                                    <div
                                        class="col-md-6 col-sm-4 pt-0 pb-3 pr-3"
                                    >
                                        <div class="form-group has-float-label">
                                            <v-select
                                                v-model="editRowData.hs_code_id"
                                                multiple
                                                id="hs_code_id"
                                                :options="hs_codes"
                                                label="hs_code"
                                                :reduce="
                                                    (hs_code) => hs_code.id
                                                "
                                                placeholder="Type to search HS Code ..."
                                            >
                                            </v-select>
                                            <label for="hs_code_id"
                                                >HS Code</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="fabric_code"
                                                class="form-control"
                                                v-model="
                                                    editRowData.fabric_code
                                                "
                                                autocomplete="off"
                                            />
                                            <label for="fabric_code"
                                                >Fabric Code</label
                                            >
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="mon" class="form-control" v-model="editRowData.mon" autocomplete="off" />
                                            <label for="mon">Mon</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="cat_no"
                                                class="form-control"
                                                v-model="editRowData.cat_no"
                                                autocomplete="off"
                                            />
                                            <label for="cat_no">Cat No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="ware_id"
                                                class="form-control"
                                                v-model="editRowData.ware_id"
                                                autocomplete="off"
                                            />
                                            <label for="ware_id">Ware ID</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                v-model="editRowData.unit_id"
                                                id="unit_id"
                                                :options="units"
                                                label="hr_unit_short_name"
                                                :reduce="
                                                    (unit) => unit.hr_unit_id
                                                "
                                                placeholder="Select Unit"
                                            >
                                            </v-select>
                                            <label for="unit_id"
                                                >Production Unit</label
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px 30px;
                                text-align: right;
                            "
                        >
                            <button
                                type="button"
                                data-dismiss="modal"
                                class="btn btn-danger btn-sm text-white mr-2"
                                @click="editRowDataModal = false"
                            >
                                Close
                            </button>
                            <button
                                type="button"
                                id="splTrackDone"
                                class="btn btn-primary btn-sm text-white"
                                @click="updateRowData()"
                            >
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- LC List Modal -->
        <div
            id="splTrack-modal"
            v-if="lcDataModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="sizeLabel"
            class="modal fade show"
            style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            "
            aria-modal="true"
        >
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">ELC List</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px">
                            <div class="container p-o">
                                <table class="table table-bordered m-0">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-center"
                                                width="25px"
                                            >
                                                SL
                                            </th>
                                            <th>ELC No.</th>
                                            <th>ELC Date</th>
                                            <th>Buyer</th>
                                            <th>Bank</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!lc_list.length">
                                            <td
                                                colspan="6"
                                                class="text-center text-danger"
                                            >
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr
                                            v-show="lc_list.length"
                                            v-for="(lc, i) in lc_list"
                                            :key="i"
                                        >
                                            <td class="text-center">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="text-left">
                                                {{ lc.elc_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ lc.elc_date }}
                                            </td>
                                            <td class="text-center">
                                                {{ lc.buyer_name }}
                                            </td>
                                            <td class="text-center">
                                                {{ lc.bank_name }}
                                            </td>
                                            <td class="text-center">
                                                <input
                                                    type="radio"
                                                    name="elc_no"
                                                    v-model="checkedLC"
                                                    :value="lc.elc_id"
                                                    @click="showPOList(lc)"
                                                    :id="`elc_no_${lc.elc_id}`"
                                                />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div
                            style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            "
                        >
                            <button
                                type="button"
                                data-dismiss="modal"
                                class="btn btn-danger btn-sm text-white mr-2"
                                @click="lcDataModal = false"
                            >
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PO List Modal -->
        <div
            id="splTrack-modal"
            v-if="poListDataModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="sizeLabel"
            class="modal fade show"
            style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            "
            aria-modal="true"
        >
            <div
                role="document"
                class="modal-dialog modal-xl"
                style="width: 800px !important"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            ELC {{ fields.elc_no }} PO List
                        </h4>
                        <div class="icon-input">
                            <input
                                class="form-control float-right"
                                style="width: 250px"
                                type="text"
                                v-model="searchValue"
                                placeholder="Search..."
                            />
                            <i class="fa fa-search"></i>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div
                            class="modal-body"
                            style="
                                padding: 0px;
                                max-height: 450px;
                                overflow: scroll;
                            "
                        >
                            <div class="container p-o">
                                <table class="table table-bordered m-0">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-center"
                                                width="25px"
                                            >
                                                SL
                                            </th>
                                            <th class="text-center">PO No.</th>
                                            <th class="text-center">
                                                Order No.
                                            </th>
                                            <th class="text-center">
                                                Fob Date
                                            </th>
                                            <th class="text-center">UPX $</th>
                                            <th class="text-center"></th>
                                            <th class="text-center">
                                                Order Qty
                                            </th>
                                            <th class="text-center"></th>
                                            <th class="text-center">
                                                Total Export Qty
                                            </th>
                                            <th>Check</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!po_list.length">
                                            <td
                                                colspan="10"
                                                class="text-center text-danger"
                                            >
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr
                                            v-show="po_list.length"
                                            v-for="(po, i) in poList"
                                            :key="i"
                                        >
                                            <td class="text-center">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.po_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.order_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.fob_date }}
                                            </td>
                                            <td class="text-right">
                                                {{ po.upx }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.upx_uom }}
                                            </td>
                                            <td class="text-right">
                                                {{ po.po_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.order_uom }}
                                            </td>
                                            <td class="text-right">
                                                {{ po.total_export_qty }}
                                            </td>
                                            <td class="text-center">
                                                <input
                                                    type="checkbox"
                                                    v-model="checkedPO"
                                                    :value="po.po_id"
                                                    name="po_no"
                                                    :id="`po_no_${po.po_id}`"
                                                />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div
                            style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            "
                        >
                            <button
                                type="button"
                                data-dismiss="modal"
                                class="btn btn-danger btn-sm text-white mr-2"
                                @click="poListDataModal = false"
                            >
                                Close
                            </button>
                            <button
                                type="button"
                                id="splTrackDone"
                                class="btn btn-primary btn-sm text-white"
                                @click="confirmSelectedPo()"
                            >
                                Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- File Upload Modal -->
        <div
            id="splTrack-modal"
            v-if="uploadFileModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="sizeLabel"
            class="modal fade show"
            style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            "
            aria-modal="true"
        >
            <div
                role="document"
                class="modal-dialog modal-md"
                style="width: 800px !important"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            {{ upload_export_info.invoice_no }} File Upload
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body px-2" style="padding-top: 20px">
                            <div class="col-md-12 col-sm-12 pt-0 pb-3 px-1">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        v-model="upload_export_info.file_type"
                                        @input="type_wise_file_show()"
                                        id="file_type"
                                        :options="export_file_types"
                                        placeholder="Select File Type"
                                    >
                                    </v-select>
                                    <label for="file_type">File Type</label>
                                    <small
                                        v-if="errors.file_type"
                                        class="text-danger"
                                        >{{ errors.file_type[0] }}</small
                                    >
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 pt-0 pb-3 px-1">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <input
                                        type="file"
                                        class="form-control"
                                        style="height: 45px !important"
                                        @change="fileChange"
                                        id="upload_file"
                                    />
                                    <label for="upload_file"
                                        >{{
                                            upload_export_info.file_type
                                        }}
                                        File</label
                                    >
                                    <small class="text-danger"
                                        >You can only upload
                                        <strong style="font-size: 10px"
                                            >docx, doc, pdf, xlsx, csv, jpeg,
                                            jpg or png</strong
                                        >
                                        type file and size must <= 5 MB.</small
                                    >
                                    <small
                                        v-if="errors.file_type"
                                        class="text-danger"
                                        >{{ errors.file_type[0] }}</small
                                    >
                                </div>
                            </div>
                            <div
                                v-if="fileShow"
                                class="col-md-2 col-sm-2 pt-0 pb-3 px-1"
                                style="padding-left: 5px"
                            >
                                <div style="position: relative">
                                    <span v-html="file.icon"></span>
                                    <i
                                        @click="
                                            export_upload_file_delete(file.id)
                                        "
                                        class="fa fa-times-circle remove-icon"
                                        aria-hidden="true"
                                    ></i>
                                </div>
                            </div>
                        </div>
                        <div
                            style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            "
                        >
                            <button
                                type="button"
                                data-dismiss="modal"
                                class="btn btn-danger btn-sm text-white mr-2"
                                @click="uploadFileModal = false"
                            >
                                Close
                            </button>
                            <button
                                type="button"
                                id="splTrackDone"
                                class="btn btn-primary btn-sm text-white"
                                @click="uploadFile()"
                            >
                                Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <v-dialog v-model="showLockConfirm" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"
                    ><h6 class="delete_title">
                        Are you sure you want to lock invoice no.
                        {{ deleteItem.invoice_no }}?
                    </h6></v-card-title
                >
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button
                        text
                        @click="showLockConfirm = false"
                        class="btn btn-danger btn-sm text-white mr-5"
                    >
                        <i class="fa fa-times-circle"></i> Cancel
                    </button>
                    <button
                        text
                        @click="lockConfirm"
                        class="btn btn-primary btn-sm text-white"
                    >
                        <i class="fa fa-check-circle"></i>Yes
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>

        <ViewModal
            v-if="viewModal"
            :item="viewData"
            @hideModal="viewModal = false"
        />
    </div>
    <!-- /.page-content -->
</template>

<script>
import ViewModal from "./ViewModal.vue";
export default {
    name: "ExportEntry",
    components: {
        ViewModal,
    },
    data() {
        return {
            loader: true,
            filterLCNumberInput: "",
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            tableClass: false,
            viewModal: false,
            editModal: false,
            editRowDataModal: false,
            lcDataModal: false,
            poListDataModal: false,
            uploadFileModal: false,
            showLockConfirm: false,
            searchValue: "",
            fields: {},
            files: [],
            lc_list: [],
            banks: [],
            units: [],
            hs_codes: [],
            countries: [],
            ports: [],
            po_list: [],
            pos: [],
            po_id: "",
            checkedPO: [],
            parties: [],
            ship_mode: [],
            type: ["PQ", "FQ", "NQ"],
            incoterms: [],
            errors: {},
            tableData: [],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7%",
                    divider: true,
                    class: "custom-header font12",
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Invoice Date",
                    value: "invoice_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Exp. No.",
                    value: "exp_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Exp. Date",
                    value: "exp_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "ELC No.",
                    value: "elc_no",
                    align: "left",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "ELC Date",
                    value: "elc_date",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "ELC Bank",
                    value: "bank_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class: "font12",
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "20%",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class: "hidden-print font12",
                },
            ],
            viewData: {},
            editData: [],
            editIndex: "",
            editRowData: {},
            checkedLC: "",
            upload_export_info: {
                export_master_id: "",
                invoice_no: "",
                file_type: "",
                old_file_delete: false,
            },
            upload_file: "",
            export_file_types: [
                "Export Invoice",
                "Bill Of Exchange",
                "Shipping Order",
                "Bill Of Lading",
            ],
            fileShow: false,
            file: {
                id: "",
                icon: "",
                path: "",
            },
            deleteItem: {
                id: "",
                invoice_no: "",
                index: "",
            },
        };
    },
    props: ["attributes"],

    created() {
        this.tableData = this.attributes.export;
        this.banks = this.attributes.banks;
        this.units = this.attributes.units;
        this.hs_codes = this.attributes.hs_codes;
        this.countries = this.attributes.countries;
        this.incoterms = this.attributes.incoterms;
        this.ship_mode = this.attributes.ship_mode;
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
        poList() {
            let resultArray = this.po_list;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.po_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.order_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.fob_date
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
            this.files = [];
            this.lc_list = [];
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.checkedPO = [];
            this.parties = [];
            this.contacts = [];
            this.checkedLC = "";
            this.checkedParty = "";
            this.fields = {
                id: "",
                file_id: "",
                file_no: "",
                invoice_no: "",
                invoice_date: "",
                exp_no: "",
                exp_date: "",
                ship_mode_id: "",
                port_of_loading: "",
                inco_term_id: "",
                buyer_id: "",
                buyer: "",
                bank: "",
                buyer_bank: "",
                country_id: "",
                mr_port_id: "",
                elc_id: "",
                elc_no: "",
                elc_date: "",
                lc_open_bank_id: "",
                item: "",
                fabric_description: "",
                garment_description: "",
                notify_party_id: "",
                notify_party_contact_id: [],
                delivery_address: "",
                total_po_qty: "",
                total_export_qty: "",
                total_invoice_qty: "",
                total_invoice_value: "",
                po_list: [],
            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Export Entry Form`;
            this.errors = {};
            this.editIndex = "";
            this.loader = false;
        },

        calculateTotalValue() {
            let sum_value = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                sum_value += item.amount ? parseFloat(item.amount) : 0;
            });
            this.fields.total_amend_amount = sum_value;
        },
        onPOSearch(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/export/export-entry/po_list/${search}`)
                    .then((response) => {
                        this.pos = response.data;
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
        getPOData() {
            this.lc_list = [];
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.checkedPO = [];
            this.parties = [];
            this.contacts = [];
            this.checkedLC = "";
            this.checkedParty = "";
            this.fields.po_list = [];
            this.fields.invoice_no = "";
            this.fields.invoice_date = "";
            this.fields.file_id = "";
            this.fields.file_no = "";
            this.fields.exp_no = "";
            this.fields.exp_date = "";
            this.fields.ship_mode_id = "";
            this.fields.port_of_loading = "";
            this.fields.inco_term_id = "";
            this.fields.buyer_id = "";
            this.fields.buyer = "";
            this.fields.bank = "";
            this.fields.buyer_bank = "";
            this.fields.country_id = "";
            this.fields.mr_port_id = "";
            this.fields.elc_id = "";
            this.fields.elc_no = "";
            this.fields.elc_date = "";
            this.fields.lc_open_bank_id = "";
            this.fields.item = "";
            this.fields.fabric_description = "";
            this.fields.garment_description = "";
            this.fields.notify_party_id = "";
            this.fields.notify_party_contact_id = [];
            this.fields.notify_party_name = "";
            this.fields.notify_party_address = "";
            this.fields.delivery_address = "";
            this.fields.total_po_qty = "";
            this.fields.total_export_qty = "";
            this.fields.total_invoice_qty = "";
            this.fields.total_invoice_value = "";
            axios
                .get(
                    `/commercial/export/export-entry/po_information/${this.po_id}`
                )
                .then((response) => {
                    if (response.data.lc_list.length) {
                        this.fields.invoice_no = response.data.invoice_no;
                        this.fields.invoice_date = response.data.invoice_date;
                        this.fields.exp_date = response.data.exp_date;
                        this.lc_list = response.data.lc_list;
                        this.checkedLC = this.lc_list[0].elc_id;
                        this.files = [
                            {
                                id: this.lc_list[0].file_id,
                                file_no: this.lc_list[0].file_no,
                            },
                        ];
                        this.fields.file_id = this.lc_list[0].file_id;
                        this.fields.file_no = this.lc_list[0].file_no;
                        this.showPOList(this.lc_list[0]);
                        this.poListDataModal = false;
                        this.checkedPO.push(this.po_id);
                        this.confirmSelectedPo();
                    } else {
                        $.notify("No ELC Data Found", "error");
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        onSearch(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/export/export-entry/file_list/${search}`)
                    .then((response) => {
                        this.files = response.data;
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

        getFileData() {
            this.pos = [];
            this.po_id = "";
            this.lc_list = [];
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.checkedPO = [];
            this.parties = [];
            this.contacts = [];
            this.checkedLC = "";
            this.checkedParty = "";
            this.fields.po_list = [];
            this.fields.invoice_no = "";
            this.fields.invoice_date = "";
            this.fields.exp_no = "";
            this.fields.exp_date = "";
            this.fields.ship_mode_id = "";
            this.fields.port_of_loading = "";
            this.fields.inco_term_id = "";
            this.fields.buyer_id = "";
            this.fields.buyer = "";
            this.fields.bank = "";
            this.fields.buyer_bank = "";
            this.fields.country_id = "";
            this.fields.mr_port_id = "";
            this.fields.elc_id = "";
            this.fields.elc_no = "";
            this.fields.elc_date = "";
            this.fields.lc_open_bank_id = "";
            this.fields.item = "";
            this.fields.fabric_description = "";
            this.fields.garment_description = "";
            this.fields.notify_party_id = "";
            this.fields.notify_party_contact_id = [];
            this.fields.notify_party_name = "";
            this.fields.notify_party_address = "";
            this.fields.delivery_address = "";
            this.fields.total_po_qty = "";
            this.fields.total_export_qty = "";
            this.fields.total_invoice_qty = "";
            this.fields.total_invoice_value = "";
            axios
                .get(
                    `/commercial/export/export-entry/file_information/${this.fields.file_id}`
                )
                .then((response) => {
                    if (response.data.lc_list.length) {
                        this.fields.invoice_no = response.data.invoice_no;
                        this.fields.invoice_date = response.data.invoice_date;
                        this.fields.exp_date = response.data.exp_date;
                        this.lc_list = response.data.lc_list;
                        this.lcDataModal = true;
                    } else {
                        $.notify("No ELC Data Found", "error");
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },

        save() {
            axios
                .post("/commercial/export/export-entry/store", this.fields)
                .then((res) => {
                    if (res.data.status === true) {
                        this.filteredData.unshift(res.data.value);
                        $.notify(
                            res.data.message,
                            res.data.status === true ? "success" : "error"
                        );
                        this.dialog = false;
                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        editItem(data, k) {
            this.loader = true;
            this.lc_list = [];
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.checkedPO = [];
            this.parties = [];
            this.checkedLC = data.cm_sales_contract_id;
            this.fields = {
                id: data.id,
                file_id: data.file_id,
                file_no: data.file_no,
                invoice_no: data.invoice_no,
                invoice_date: data.invoice_date,
                exp_no: data.exp_no,
                exp_date: data.exp_date,
                ship_mode_id: data.ship_mode_id,
                port_of_loading: data.port_of_loading,
                inco_term_id: data.inco_term_id,
                buyer_id: parseInt(data.b_id),
                buyer: data.b_name,
                bank: data.bank_name,
                buyer_bank: data.buyer_bank_name,
                country_id: data.country_id,
                elc_id: data.cm_sales_contract_id,
                elc_no: data.elc_no,
                elc_date: data.elc_date,
                item: "",
                fabric_description: "",
                garment_description: "",
                notify_party_id: data.notify_party_id,
                notify_party_contact_id: [],
                mr_port_id: data.mr_port_id,
                delivery_address: data.delivery_address,
                total_po_qty: parseFloat(data.total_po_qty).toFixed(2),
                total_export_qty: parseFloat(data.total_export_qty).toFixed(2),
                total_invoice_qty: parseFloat(data.total_invoice_qty).toFixed(
                    2
                ),
                total_invoice_value: parseFloat(
                    data.total_invoice_value
                ).toFixed(2),
                po_list: [],
            };

            try {
                axios
                    .get("/commercial/export/export-entry/edit/" + data.id)
                    .then((response) => {
                        this.checkedPO = response.data.checked_po_list;
                        this.fields.notify_party_contact_id =
                            response.data.notify_party_contacts;
                        this.po_list = response.data.po_list;
                        this.confirmSelectedPo();
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }

            if (
                this.countries.filter(
                    (cnt) =>
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                )[0].ports.length > 0
            ) {
                this.ports = this.countries.filter((cnt) => {
                    return (
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                    );
                })[0].ports;
            }

            axios
                .get(
                    `/commercial/export/export-entry/notify-party-list/${this.fields.country_id}/${this.fields.buyer_id}`
                )
                .then((response) => {
                    if (response.data.status === true) {
                        this.parties = response.data.value;
                        this.getNotifyPartyContacts();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            this.fields.item = data.item;
            this.fields.fabric_description = data.fabric_description;
            this.fields.garment_description = data.garment_description;
            this.dialog = true;
            this.modalType = "Edit";
            this.modalTitle = `Edit Invoice No. ${data.invoice_no} Data`;
            this.errors = {};
            this.editIndex = k;
        },
        update() {
            axios
                .put(
                    "/commercial/export/export-entry/update/" + this.fields.id,
                    this.fields
                )
                .then((res) => {
                    if (res.data.status === true) {
                        var k = this.editIndex;
                        this.filteredData[k].exp_no = res.data.value.exp_no;
                        this.filteredData[k].exp_date = res.data.value.exp_date;
                        this.filteredData[k].elc_no = res.data.value.elc_no;
                        this.filteredData[k].elc_date = res.data.value.elc_date;
                        this.filteredData[k].ship_mode_id =
                            res.data.value.ship_mode_id;
                        this.filteredData[k].inco_term_id =
                            res.data.value.inco_term_id;
                        this.filteredData[k].country_id =
                            res.data.value.country_id;
                        this.filteredData[k].item = res.data.value.item;
                        this.filteredData[k].fabric_description =
                            res.data.value.fabric_description;
                        this.filteredData[k].garment_description =
                            res.data.value.garment_description;
                        this.filteredData[k].mr_port_id =
                            res.data.value.mr_port_id;
                        this.filteredData[k].total_po_qty =
                            res.data.value.total_po_qty;
                        this.filteredData[k].total_export_qty =
                            res.data.value.total_export_qty;
                        this.filteredData[k].total_invoice_qty =
                            res.data.value.total_invoice_qty;
                        this.filteredData[k].total_invoice_value =
                            res.data.value.total_invoice_value;
                        $.notify(
                            res.data.message,
                            res.data.status === true ? "success" : "error"
                        );
                        this.dialog = false;
                        this.editIndex = "";
                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        viewItem(data) {
            this.viewData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + data.id)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        editRow(po, index) {
            this.editRowData = {};
            this.editRowData = po;
            this.editRowData.index = index;
            this.editRowDataModal = true;
        },
        updateRowData() {
            const index = this.editRowData.index;
            this.fields.po_list[index].isd = this.editRowData.isd;
            this.fields.po_list[index].cbm = this.editRowData.cbm;
            this.fields.po_list[index].qty_dzn = this.editRowData.qty_dzn;
            this.fields.po_list[index].gross_weight =
                this.editRowData.gross_weight;
            this.fields.po_list[index].net_weight = this.editRowData.net_weight;
            this.fields.po_list[index].n_n_weight = this.editRowData.n_n_weight;
            this.fields.po_list[index].ffc_code = this.editRowData.ffc_code;
            this.fields.po_list[index].fob_date = this.editRowData.fob_date;
            this.fields.po_list[index].po_qty = this.editRowData.po_qty;
            this.fields.po_list[index].total_export_qty =
                this.editRowData.total_export_qty;
            this.fields.po_list[index].invoice_qty =
                this.editRowData.invoice_qty;
            this.fields.po_list[index].carton_qty = this.editRowData.carton_qty;
            this.fields.po_list[index].value = this.editRowData.value;
            this.fields.po_list[index].gs_upx = this.editRowData.gs_upx;
            this.fields.po_list[index].gs_value = this.editRowData.gs_value;
            this.fields.po_list[index].type = this.editRowData.type;
            this.fields.po_list[index].clr_code = this.editRowData.clr_code;
            this.fields.po_list[index].size = this.editRowData.size;
            this.fields.po_list[index].hs_code_id = this.editRowData.hs_code_id;
            this.fields.po_list[index].fabric_code =
                this.editRowData.fabric_code;
            this.fields.po_list[index].mon = this.editRowData.mon;
            this.fields.po_list[index].cat_no = this.editRowData.cat_no;
            this.fields.po_list[index].ware_id = this.editRowData.ware_id;
            this.fields.po_list[index].unit_id = this.editRowData.unit_id;
            this.calculateTotalValue();
            this.editRowDataModal = false;
        },
        removeRow(index) {
            const checked_po_array_index = this.checkedPO.indexOf(
                this.fields.po_list[index].po_id
            );
            if (checked_po_array_index > -1) {
                // only splice array when item is found
                this.checkedPO.splice(checked_po_array_index, 1); // 2nd parameter means remove one item only
                this.fields.po_list.splice(index, 1);
                this.calculateTotalValue();
            }
        },
        showPOList(lc) {
            this.searchValue = "";
            this.fields.elc_id = lc.elc_id;
            this.fields.elc_no = lc.elc_no;
            this.fields.elc_date = lc.elc_date;
            this.fields.buyer_id = lc.buyer_id;
            this.fields.buyer = lc.buyer_name;
            this.fields.bank = lc.bank_name;
            this.fields.buyer_bank = lc.buyer_bank_name;
            this.lcDataModal = false;
            this.po_list = [];
            if (
                this.lc_list.filter(
                    (lc) => parseInt(lc.elc_id) == parseInt(this.fields.elc_id)
                )[0].po_list.length > 0
            ) {
                this.po_list = this.lc_list.filter((lc) => {
                    return parseInt(lc.elc_id) == parseInt(this.fields.elc_id);
                })[0].po_list;

                this.poListDataModal = true;
            } else {
                $.notify("No PO Data Found!", "error");
                this.poListDataModal = false;
            }
        },
        showSelectLCPOList() {
            this.searchValue = "";
            if (this.fields.elc_id) {
                if (this.po_list.length > 0) {
                    this.poListDataModal = true;
                } else {
                    $.notify("No Po Data Found!", "error");
                }
            } else {
                $.notify("Please choose ELC!!", "error");
            }
        },
        confirmSelectedPo() {
            if (this.checkedPO.length > 0) {
                this.fields.po_list = [];
                Object.values(this.checkedPO).forEach((item) => {
                    let po_data = this.po_list.filter((po) => {
                        return parseInt(po.po_id) == parseInt(item);
                    })[0];
                    this.fields.po_list.push(po_data);
                });
                if (this.fields.po_list.length > 0) {
                    this.fields.item = this.fields.po_list[0].item;
                    this.fields.fabric_description =
                        this.fields.po_list[0].fabric_description;
                    this.fields.garment_description =
                        this.fields.po_list[0].garment_description;
                }

                this.calculateTotalValue();
                this.poListDataModal = false;
            } else {
                this.fields.po_list = [];
                $.notify("Please checked at least one PO!", "error");
            }
        },
        calculateTotalValue() {
            let total_po_qty = 0;
            let total_export_qty = 0;
            let total_invoice_qty = 0;
            let total_invoice_value = 0;
            if (this.fields.po_list.length > 0) {
                Object.values(this.fields.po_list).forEach((item) => {
                    total_po_qty += item.po_qty ? parseFloat(item.po_qty) : 0;
                    total_export_qty += item.total_export_qty
                        ? parseFloat(item.total_export_qty)
                        : 0;
                    total_invoice_qty += item.invoice_qty
                        ? parseFloat(item.invoice_qty)
                        : 0;
                    total_invoice_value += item.value
                        ? parseFloat(item.value)
                        : 0;
                });
            }

            this.fields.total_po_qty = total_po_qty.toFixed(2);
            this.fields.total_export_qty = total_export_qty.toFixed(2);
            this.fields.total_invoice_qty = total_invoice_qty.toFixed(2);
            this.fields.total_invoice_value = total_invoice_value.toFixed(2);
        },
        calculateValue(index, type) {
            let value = 0;
            if (type === 1) {
                if (this.fields.po_list[index].invoice_qty) {
                    if (
                        isNaN(
                            parseFloat(this.fields.po_list[index].invoice_qty)
                        ) ||
                        parseFloat(this.fields.po_list[index].invoice_qty) <= 0
                    ) {
                        this.fields.po_list[index].invoice_qty = 0;
                        $.notify(
                            "Invoice quantity must be greater than 0",
                            "error"
                        );
                    } else if (
                        parseFloat(this.fields.po_list[index].invoice_qty) >
                            0 &&
                        parseFloat(this.fields.po_list[index].invoice_qty) >
                            parseFloat(this.fields.po_list[index].po_qty)
                    ) {
                        this.fields.po_list[index].invoice_qty =
                            this.fields.po_list[index].po_qty;
                        $.notify(
                            "Invoice quantity must be less than or equal to order quantity",
                            "error"
                        );
                    }
                    value =
                        (this.fields.po_list[index].upx
                            ? parseFloat(this.fields.po_list[index].upx)
                            : 0) *
                        (this.fields.po_list[index].invoice_qty
                            ? parseFloat(this.fields.po_list[index].invoice_qty)
                            : 0);
                }

                this.fields.po_list[index].value = value.toFixed(2);
            } else {
                if (this.editRowData.invoice_qty) {
                    if (
                        isNaN(parseFloat(this.editRowData.invoice_qty)) ||
                        parseFloat(this.editRowData.invoice_qty) <= 0
                    ) {
                        this.editRowData.invoice_qty = 0;
                        $.notify(
                            "Invoice quantity must be greater than 0",
                            "error"
                        );
                    } else if (
                        parseFloat(this.editRowData.invoice_qty) > 0 &&
                        parseFloat(this.editRowData.invoice_qty) >
                            parseFloat(this.editRowData.po_qty)
                    ) {
                        this.editRowData.invoice_qty = this.editRowData.po_qty;
                        $.notify(
                            "Invoice quantity must be less than or equal to order quantity"
                        );
                    }
                    value =
                        (this.editRowData.upx
                            ? parseFloat(this.editRowData.upx)
                            : 0) *
                        (this.editRowData.invoice_qty
                            ? parseFloat(this.editRowData.invoice_qty)
                            : 0);
                }
                this.editRowData.value = value.toFixed(2);
            }
            this.calculateTotalValue();
        },
        getBuyerNotifyParty() {
            if (this.fields.buyer) {
                this.ports = [];
                this.parties = [];
                this.fields.mr_port_id = "";
                this.fields.notify_party_id = "";
                this.fields.notify_party_name = "";
                this.fields.notify_party_address = "";
                if (
                    this.countries.filter(
                        (cnt) =>
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                    )[0].ports.length > 0
                ) {
                    this.ports = this.countries.filter((cnt) => {
                        return (
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                        );
                    })[0].ports;
                }

                axios
                    .get(
                        `/commercial/export/export-entry/notify-party-list/${this.fields.country_id}/${this.fields.buyer_id}`
                    )
                    .then((response) => {
                        if (response.data.status === true) {
                            this.parties = response.data.value;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            } else {
                this.fields.country_id = "";
                $.notify("Please select ELC first", "error");
            }
        },
        getNotifyPartyContacts() {
            if (this.parties.length > 0) {
                console.log(this.fields.notify_party_id, this.parties);
                if (
                    this.parties.filter(
                        (party) =>
                            parseInt(party.id) ==
                            parseInt(this.fields.notify_party_id)
                    )[0].contacts.length > 0
                ) {
                    this.contacts = this.parties.filter((party) => {
                        return (
                            parseInt(party.id) ==
                            parseInt(this.fields.notify_party_id)
                        );
                    })[0].contacts;
                }
            }
        },
        showUploadFileModal(item) {
            this.upload_export_info = {
                export_master_id: "",
                invoice_no: "",
                file_type: "",
                old_file_delete: false,
            };
            this.upload_file = "";
            this.upload_export_info.export_master_id = item.id;
            this.upload_export_info.invoice_no = item.invoice_no;
            this.uploadFileModal = true;
        },
        fileChange(e) {
            this.upload_file = e.target.files[0];
        },
        uploadFile() {
            try {
                if (!this.upload_export_info.file_type) {
                    $.notify("Please select file type!", "error");
                } else if (!this.upload_file) {
                    $.notify("Please upload file!", "error");
                } else {
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };

                    let formData = new FormData();
                    formData.append("exp_file", this.upload_file);
                    formData.append(
                        "export_data",
                        JSON.stringify(this.upload_export_info)
                    );
                    axios
                        .post(
                            "/commercial/export/export-entry/file-upload",
                            formData,
                            config
                        )
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.uploadFileModal = false;
                            }
                            $.notify(response.data.message, response.data.type);
                        });
                }
            } catch (e) {
                console.log(e);
            }
        },
        type_wise_file_show() {
            if (
                this.upload_export_info.export_master_id &&
                this.upload_export_info.file_type
            ) {
                axios
                    .post(
                        "/commercial/export/export-entry/type-wise-file-show",
                        this.upload_export_info
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.fileShow = true;
                            this.file.id = response.data.export_file.id;
                            this.file.icon = response.data.export_file.icon;
                            this.file.path = response.data.export_file.path;
                        } else {
                            this.fileShow = false;
                            this.file = {
                                id: "",
                                icon: "",
                                path: "",
                            };
                        }
                    });
            }
        },
        export_upload_file_delete(id) {
            axios
                .get(`/commercial/export/export-entry/export-file-delete/${id}`)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.fileShow = false;
                        this.file = {
                            id: "",
                            icon: "",
                            path: "",
                        };
                    }
                    $.notify(response.data.message, response.data.type);
                });
        },
        showLockConfirmModal(item, index) {
            this.deleteItem = {
                id: "",
                invoice_no: "",
                index: "",
            };
            this.deleteItem.id = item.id;
            this.deleteItem.invoice_no = item.invoice_no;
            this.deleteItem.index = index;
            this.showLockConfirm = true;
        },
        lockConfirm() {
            try {
                axios
                    .get(
                        `/commercial/export/export-entry/export-file-lock/${this.deleteItem.id}`
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            var k = this.deleteItem.index;
                            this.filteredData[k].status = 1;
                            this.showLockConfirm = false;
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>

<style scoped>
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
    height: 16px !important;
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
    z-index: 99999;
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
.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}
.w-80px {
    width: 80px !important;
}
.icon-input {
    position: relative;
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
.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

/* This bridges the gap so you can mouse into the tooltip without it disappearing */
.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: 0;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 100%;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

/* CSS Triangles - see Trevor's post */
.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}
.custom-bg {
    background: #e9ecef;
}
</style>
