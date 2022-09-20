<template>
    <div class="row">
        <!--Add Ud Modal Start -->
        <div
            class="modal right fade"
            id="billOfDraftModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="right_modal_lg-group"
        >
            <div
                class="modal-dialog modal-lg right-modal-width"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <a
                            class="view prev_btn"
                            data-toggle="tooltip"
                            data-dismiss="modal"
                            data-placement="top"
                            title=""
                            data-original-title="Back to Report"
                            @click="$emit('hideModal')"
                        >
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h6
                            class="modal-title right-modal-title text-center"
                            id="modal-title-right-group"
                        >
                            Export Document
                        </h6>
                        <div
                            class="form-group has-float-label select-search-group"
                        >
                            <!-- search code will be added here-->
                        </div>

                        <button
                            type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Close"
                            @click="$emit('hideModal')"
                        >
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="modal-content-result content-result"
                            id="body_result_section"
                        >
                            <div class="panel" id="printArea">
                                <div v-if="item.b_id == 47" class="row">
                                    <div class="col">
                                        <img
                                            :src="shipping_logo"
                                            alt=""
                                            style="height: 50px; width: 300px"
                                        />
                                    </div>
                                </div>
                                <div class="panel-body pb-left-1 pb-right-1">
                                    <div class="row">
                                        <div class="col">
                                            <div class="row">
                                                <div
                                                    class="col b-1"
                                                    style="text-align: center"
                                                >
                                                    <h4>BILL OF LADING</h4>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col-5 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <p class="">
                                                                        <b
                                                                            >SHIPPER:</b
                                                                        >
                                                                        (FULL
                                                                        NAME &
                                                                        ADDRESS)
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <h6>
                                                                        {{
                                                                            item.hr_unit_name
                                                                        }}
                                                                    </h6>
                                                                    <p>
                                                                        {{
                                                                            item.hr_unit_address
                                                                        }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <p>
                                                                        <b
                                                                            >CONSIGNEE:
                                                                            (FULL
                                                                            NAME
                                                                            &
                                                                            ADDRESS)</b
                                                                        >
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <p
                                                                        v-if="
                                                                            item.b_id !=
                                                                            47
                                                                        "
                                                                    >
                                                                        TO THE
                                                                        ORDER
                                                                        OF:
                                                                    </p>
                                                                    <p
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.bank_name
                                                                        }}
                                                                    </p>
                                                                    <p
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.bank_branch_address
                                                                        }}
                                                                    </p>
                                                                    <p>
                                                                        BANGLADESH
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <p>
                                                                        NOTIFY
                                                                        PARTY:
                                                                        (FULL
                                                                        NAME &
                                                                        ADDRESS
                                                                        / TEL /
                                                                        FAX NO.)
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="row"
                                                                v-for="(
                                                                    notify, k
                                                                ) in item.notify_party"
                                                                :key="k"
                                                                :class="[
                                                                    k !=
                                                                    item
                                                                        .notify_party
                                                                        .length -
                                                                        1
                                                                        ? 'b-bottom-1'
                                                                        : '',
                                                                ]"
                                                            >
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <p
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            notify.address
                                                                        }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2"></div>
                                                <div class="col-5 b-left-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <template>
                                                                        <p
                                                                            v-if="
                                                                                item.b_id ==
                                                                                47
                                                                            "
                                                                            class=""
                                                                        >
                                                                            CARRIER
                                                                            BL
                                                                            NO:
                                                                            {{
                                                                                item.bl_no
                                                                            }}
                                                                        </p>
                                                                        <p
                                                                            v-else
                                                                            class=""
                                                                        >
                                                                            CARRIER
                                                                            BL
                                                                            NO:
                                                                        </p>
                                                                    </template>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="row print-height-30"
                                                            >
                                                                <div
                                                                    class="col b-bottom-1"
                                                                ></div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <p>
                                                                        EXPORT
                                                                        REFERENCES:
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <table>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>
                                                                                    INV
                                                                                    NO:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.invoice_no
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    INVOICE
                                                                                    DATE:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.invoice_date
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    EXP
                                                                                    NO:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.exp_no
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    EXP
                                                                                    DATE:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.exp_date
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    CONT
                                                                                    NO:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.lc_contract_no
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    CONT
                                                                                    DATE:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.contract_issue_date
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr
                                                                                v-if="
                                                                                    item.b_id !=
                                                                                    47
                                                                                "
                                                                            >
                                                                                <td>
                                                                                    SHIPPING
                                                                                    BILL
                                                                                    NO:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.shipping_bill_no
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr
                                                                                v-if="
                                                                                    item.b_id !=
                                                                                    47
                                                                                "
                                                                            >
                                                                                <td>
                                                                                    SHIPPING
                                                                                    BILL
                                                                                    DATE:
                                                                                </td>
                                                                                <td>
                                                                                    &nbsp;&nbsp;&nbsp;{{
                                                                                        item.shipping_bill_date
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="row print-height-15"
                                                            >
                                                                <div
                                                                    class="col b-bottom-1"
                                                                ></div>
                                                            </div>
                                                            <div
                                                                class="row"
                                                                v-for="(
                                                                    also_notify,
                                                                    k
                                                                ) in item.also_notify_party"
                                                                :key="k"
                                                            >
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <div
                                                                        class="row b-bottom-1"
                                                                    >
                                                                        <div
                                                                            class="col"
                                                                        >
                                                                            <p>
                                                                                ALSO
                                                                                NOTIFY
                                                                                PARTY
                                                                                {{
                                                                                    k +
                                                                                    1
                                                                                }}:
                                                                                (FULL
                                                                                NAME
                                                                                &
                                                                                ADDRESS
                                                                                /
                                                                                TEL
                                                                                /
                                                                                FAX
                                                                                NO.)
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="row"
                                                                        :class="[
                                                                            k !=
                                                                            item
                                                                                .also_notify_party
                                                                                .length -
                                                                                1
                                                                                ? 'b-bottom-1'
                                                                                : '',
                                                                        ]"
                                                                    >
                                                                        <div
                                                                            class="col"
                                                                        >
                                                                            <p
                                                                                class="text-uppercase"
                                                                            >
                                                                                {{
                                                                                    also_notify.address
                                                                                }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col-4 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        PRE-CARRIGE
                                                                        BY:
                                                                    </h6>
                                                                    <h6
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.feeder_vessel
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <h6>
                                                                        OCEAN
                                                                        VESSEL /
                                                                        VOYAGE
                                                                        NO:
                                                                    </h6>
                                                                    <h6
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.mother_vessel
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6>
                                                                        PORT OF
                                                                        DISCHARGE:
                                                                    </h6>
                                                                    <h6
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.port_name
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <h6>
                                                                        PLACE OF
                                                                        RECEIPT:
                                                                    </h6>
                                                                    <h6
                                                                        v-if="
                                                                            item.ship_mode_id ==
                                                                            2
                                                                        "
                                                                    >
                                                                        CHITTAGONG
                                                                    </h6>
                                                                    <h6
                                                                        v-else
                                                                        class="height-18-px p-height-14-px"
                                                                    ></h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <h6>
                                                                        PORT OF
                                                                        LOADING:
                                                                    </h6>
                                                                    <h6
                                                                        v-if="
                                                                            item.ship_mode_id ==
                                                                            2
                                                                        "
                                                                    >
                                                                        CHITTAGONG
                                                                    </h6>
                                                                    <h6
                                                                        v-else
                                                                        class="height-18-px p-height-13-px"
                                                                    ></h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6>
                                                                        PLACE OF
                                                                        DELIVERY:
                                                                    </h6>
                                                                    <h6
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.port_name
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-bottom-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        SPECIAL
                                                                        INSTRUCTION
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <template>
                                                                        <p
                                                                            v-if="
                                                                                item.b_id ==
                                                                                47
                                                                            "
                                                                            class="text-uppercase"
                                                                        ></p>
                                                                        <p
                                                                            v-else
                                                                            class="text-uppercase"
                                                                        >
                                                                            THIS
                                                                            B/L
                                                                            IS
                                                                            ISSUED
                                                                            FOR
                                                                            SHIPMENTS
                                                                            UNDER
                                                                            FCR
                                                                            NO.
                                                                            {{
                                                                                item.fcr_no
                                                                            }}
                                                                            ISSUED
                                                                            BY
                                                                            {{
                                                                                item.ship_company_name
                                                                            }}
                                                                        </p>
                                                                    </template>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col-4">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        SHIPPING
                                                                        MARK
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6>
                                                                        QUANTITY
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-5">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        DESCRIPTION
                                                                        OF GOODS
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        (KGS)
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        (CBM)
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                                style="min-height: 250px"
                                            >
                                                <div class="col-4 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div
                                                                v-if="
                                                                    item.b_id ==
                                                                    47
                                                                "
                                                                class="row"
                                                            >
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class="text-uppercase"
                                                                    >
                                                                        TO:
                                                                        {{
                                                                            item.dc_code
                                                                        }}
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        ORDER
                                                                        NO:
                                                                        {{
                                                                            item.po_no
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                                <br />
                                                            </div>
                                                            <div
                                                                v-if="
                                                                    item.b_id ==
                                                                    47
                                                                "
                                                                class="row"
                                                            >
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        SIZE:
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        COLOUR
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        NO. OF
                                                                        PCS IN
                                                                        CRTN
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        CRTN NO:
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        CRTN
                                                                        MSRMNT
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div
                                                                v-if="
                                                                    item.b_id !=
                                                                    47
                                                                "
                                                                class="row"
                                                            >
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        MAIN
                                                                        MARK:
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        LSCI
                                                                    </h6>
                                                                    <h6
                                                                        class="text-uppercase"
                                                                    >
                                                                        {{
                                                                            item.port_name
                                                                        }}
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        C/NO:
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        MADE IN
                                                                        BANGLADESH
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6>
                                                                        {{
                                                                            this
                                                                                .total_carton
                                                                        }}
                                                                        CTNS
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-5 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h5
                                                                        class=""
                                                                    >
                                                                        <b>{{
                                                                            item.garment_description
                                                                        }}</b>
                                                                    </h5>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col p-0"
                                                                >
                                                                    <table
                                                                        class="table table-borderless"
                                                                        style="
                                                                            width: 100%;
                                                                        "
                                                                    >
                                                                        <template>
                                                                            <thead
                                                                                v-if="
                                                                                    item.b_id ==
                                                                                    47
                                                                                "
                                                                            >
                                                                                <tr>
                                                                                    <th>
                                                                                        ORDER
                                                                                        NO
                                                                                    </th>
                                                                                    <th>
                                                                                        QTY
                                                                                    </th>
                                                                                    <th>
                                                                                        CARTONS
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <thead
                                                                                v-else
                                                                            >
                                                                                <tr>
                                                                                    <th>
                                                                                        MATERIAL
                                                                                    </th>
                                                                                    <th>
                                                                                        PO
                                                                                        NO
                                                                                    </th>
                                                                                    <th>
                                                                                        QTY
                                                                                    </th>
                                                                                    <th>
                                                                                        CARTONS
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody
                                                                                v-if="
                                                                                    item.b_id ==
                                                                                    47
                                                                                "
                                                                            >
                                                                                <tr
                                                                                    v-for="po in item.po_info"
                                                                                >
                                                                                    <td>
                                                                                        {{
                                                                                            po.po_no
                                                                                        }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{
                                                                                            po.po_qty
                                                                                        }}
                                                                                        PCS
                                                                                    </td>
                                                                                    <td>
                                                                                        {{
                                                                                            po.carton_qty
                                                                                        }}
                                                                                        CTNS
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                            <tbody
                                                                                v-else
                                                                            >
                                                                                <tr
                                                                                    v-for="po in item.po_info"
                                                                                >
                                                                                    <td>
                                                                                        {{
                                                                                            po.material
                                                                                        }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{
                                                                                            po.po_no
                                                                                        }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{
                                                                                            po.po_qty
                                                                                        }}
                                                                                        PCS
                                                                                    </td>
                                                                                    <td>
                                                                                        {{
                                                                                            po.carton_qty
                                                                                        }}
                                                                                        CTNS
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </template>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        FABRIC:
                                                                        {{
                                                                            item.fabric_description
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        Stuffing
                                                                        location:
                                                                    </h6>
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        {{
                                                                            item.staffing_location
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        HS CODE:
                                                                        {{
                                                                            item.hs_code
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div
                                                                v-if="
                                                                    item.b_id !=
                                                                    47
                                                                "
                                                                class="row"
                                                            >
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        CUSTOM
                                                                        CODE:
                                                                        301
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        {{
                                                                            this
                                                                                .net_net_weight
                                                                        }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col-4">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        CONTAINER
                                                                        NO
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6>
                                                                        SIZE
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        SEAL NO
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        QUANTITY
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col b-right-1"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        (KGS)
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div
                                                                    class="col"
                                                                >
                                                                    <h6
                                                                        class=""
                                                                    >
                                                                        (CBM)
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1 print-height-40"
                                            >
                                                <div class="col-4 b-right-1">
                                                    <div class="row">
                                                        <div class="col"></div>
                                                    </div>
                                                </div>
                                                <div class="col-2 b-right-1">
                                                    <div class="row">
                                                        <div class="col"></div>
                                                    </div>
                                                </div>
                                                <div class="col-2 b-right-1">
                                                    <div class="row">
                                                        <div class="col"></div>
                                                    </div>
                                                </div>
                                                <div class="col-2 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <h6>
                                                                {{
                                                                    this
                                                                        .total_qty
                                                                }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1 b-right-1">
                                                    <div class="row">
                                                        <div class="col">
                                                            <h6>
                                                                {{
                                                                    this
                                                                        .net_net_weight
                                                                }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="row">
                                                        <div class="col"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col">
                                                    <h6
                                                        class="text-center text-uppercase"
                                                    >
                                                        FREIGHT:
                                                        {{ item.feeder_mode }}
                                                    </h6>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col">
                                                    <h6 class="text-center">
                                                        ORIGINAL B/L ISSUE
                                                    </h6>
                                                    <h6 class="text-center">
                                                        3 (THREE)
                                                    </h6>
                                                </div>
                                            </div>
                                            <div
                                                class="row b-left-right-bottom-1"
                                            >
                                                <div class="col">
                                                    <h6 class="">
                                                        SHIPPED ON BOARD
                                                    </h6>
                                                    <h6 class="">
                                                        Date:
                                                        {{ item.vessel_sail }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.end panel body -->
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a
                            class="prev_btn btn btn-danger btn-sm"
                            data-toggle="tooltip"
                            data-dismiss="modal"
                            @click="$emit('hideModal')"
                            ><i class="las la-times"></i> Cancel
                        </a>
                        <button
                            type="button"
                            class="btn btn-primary btn-sm"
                            @click="printFunction()"
                            tabindex="0"
                        >
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!--Add Ud Modal End -->
    </div>
</template>

<script>
export default {
    name: "CustomInfoForm",
    data() {
        return {
            base_url: window.location.origin,
            filterFileNo: "",
            total_carton: "",
            net_net_weight: "",
            shipping_logo: "",
            cbm: "",
            total_qty: "",
            search: "",
        };
    },

    props: ["item"],

    mounted() {
        this.shipping_logo =
            window.location.origin +
            "/assets/commercial/images/shipping_logo/maersk_line_cropped.jpg";
        setTimeout(() => {
            this.calculateTotalCartons();
        }, 1000);
        $("#billOfDraftModal").modal("show");
    },
    created() {},
    computed: {},
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/bill-of-draft.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },
        calculateTotalCartons() {
            let sum_carton_value = 0;
            let sum_weight_value = 0;
            let sum_cbm_value = 0;
            let sum_qty = 0;
            if (typeof this.item.po_info !== "undefined") {
                Object.values(this.item.po_info).forEach((item) => {
                    sum_carton_value += item.carton_qty
                        ? parseInt(item.carton_qty)
                        : 0;
                });
                Object.values(this.item.po_info).forEach((item) => {
                    sum_weight_value += item.net_net_weight
                        ? parseFloat(item.net_net_weight)
                        : 0;
                });
                Object.values(this.item.po_info).forEach((item) => {
                    sum_cbm_value += item.cbm ? parseFloat(item.cbm) : 0;
                });
                Object.values(this.item.po_info).forEach((item) => {
                    sum_qty += item.po_qty ? parseFloat(item.po_qty) : 0;
                });
            }

            this.total_carton = sum_carton_value;
            this.net_net_weight = sum_weight_value;
            this.cbm = sum_cbm_value;
            this.total_qty = sum_qty;
        },
    },
};
</script>

<style scoped>
.b-1 {
    border: 1px solid #000;
}
.b-left-1 {
    border-left: 1px solid #000;
}

.b-right-1 {
    border-right: 1px solid #000 !important;
}
.b-bottom-1 {
    border-bottom: 1px solid #000 !important;
}
.b-right-bottom-1 {
    border-right: 1px solid #000 !important;
    border-bottom: 1px solid #000 !important;
}

.b-left-right-bottom-1 {
    border-left: 1px solid #000 !important;
    border-right: 1px solid #000 !important;
    border-bottom: 1px solid #000 !important;
}

.height-18-px {
    height: 18px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit; /* [1] */
    z-index: 1055; /* [2] */
}
</style>
