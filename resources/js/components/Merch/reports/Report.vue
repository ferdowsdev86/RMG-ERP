<template>
    <div>
        <!-- Start :: Po Cutting Sheet Report -->
        <div v-if="fields.report_type === 'po_cutting_sheet'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>

                                        <a
                                            :href="urldata"
                                            target="_blank"
                                            class="btn btn-sm btn-info hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            ><i class="fa fa-file-excel-o"></i
                                        ></a>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                    </div>
                                </div>
                                <br />
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="
                                                font-size: 16px;
                                                font-weight: 500;
                                            "
                                        >
                                            Buyer :
                                            <span
                                                v-if="
                                                    Object.keys(
                                                        resultData.buyer_name
                                                    ).length === 0
                                                "
                                                style="
                                                    font-size: 16px;
                                                    font-weight: 500;
                                                "
                                            >
                                                ALL Buyer
                                            </span>
                                            <span v-else>
                                                <span
                                                    v-for="(
                                                        item, index
                                                    ) in resultData.buyer_name"
                                                    :key="index"
                                                    style="
                                                        font-size: 16px;
                                                        font-weight: 500;
                                                    "
                                                    >{{ item }}
                                                    <span
                                                        v-if="
                                                            index !=
                                                            Object.keys(
                                                                resultData.buyer_name
                                                            ).length -
                                                                1
                                                        "
                                                        style="
                                                            font-size: 16px;
                                                            font-weight: 500;
                                                        "
                                                        >,
                                                    </span>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col" style="text-align: end">
                                        <div
                                            v-if="fields.delivery_date"
                                            style="
                                                font-size: 16px;
                                                font-weight: 500;
                                            "
                                        >
                                            Delivery Date :
                                            {{ fields.delivery_date }}
                                        </div>
                                        <div
                                            v-else
                                            style="
                                                font-size: 16px;
                                                font-weight: 500;
                                            "
                                        >
                                            Delivery Date : ALL
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div
                                            v-if="resultData.style"
                                            style="
                                                font-size: 16px;
                                                font-weight: 500;
                                            "
                                        >
                                            Style Description :
                                            {{
                                                resultData.style[
                                                    "stl_description"
                                                ]
                                            }}
                                        </div>
                                    </div>
                                    <div class="col" style="text-align: end">
                                        <div
                                            style="
                                                font-size: 16px;
                                                font-weight: 500;
                                            "
                                        >
                                            Style :
                                            <span
                                                v-if="!resultData.style"
                                                style="
                                                    font-size: 16px;
                                                    font-weight: 500;
                                                "
                                            >
                                                All Style
                                            </span>
                                            <span
                                                v-else
                                                style="
                                                    font-size: 16px;
                                                    font-weight: 500;
                                                "
                                            >
                                                {{ resultData.style["stl_no"] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="report-section-fixed"
                                v-on:scroll="onScroll"
                            >
                                <div v-html="getData.view"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Po Cutting Sheet Report -->



        <!-- Start :: Capacity Utilization Report ()-->
        <div v-else-if="fields.report_type === 'capacity_utilization' || fields.report_type === 'capacity_utilization_prod_unit_base'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div
                            class="panel-body table-responsive"
                            id="report-section"
                        >
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <!-- <button
                                            type="button"
                                            class="btn btn-sm btn-info hidden-print"
                                            @click="excelDownload()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </button> -->

                                        <a
                                            :href="urldata"
                                            target="_blank"
                                            class="btn btn-sm btn-info hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            ><i class="fa fa-file-excel-o"></i
                                        ></a>
                                        <a
                                            :href="urldata + '&export_type=pdf'"
                                            target="_blank"
                                            class="btn btn-sm btn-danger hidden-print"
                                            id="pdf"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="PDF Download"
                                            ><i class="fa fa-file-pdf-o"></i>
                                        </a>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4 v-if="fields.report_type == 'capacity_utilization_prod_unit_base'" style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;"
                                        >Capacity Utilization Report </h4>
                                        <h4 v-else style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;"
                                        >Capacity Utilization Base On Contract Report </h4>
                                    </div>
                                </div>
                                <h6
                                    style="
                                        font-weight: bold;
                                        text-align: center;
                                        text-transform: capitalize;
                                    "
                                >
                                    ( For {{ resultData.from_month_year }} To
                                    {{ resultData.to_month_year }} )
                                </h6>
                            </div>

                            <table class="table table-bordered table-hover table-head w-100"
                                style="
                                    width: 100%;
                                    border: 1px solid #fff !important;
                                    margin-bottom: 0;
                                    font-size: 14px;
                                    text-align: center !important;
                                "
                                cellpadding="5">
                                <template
                                    v-for="(
                                        unitData, u
                                    ) in resultData.report_main_unit">
                                    <tr class="text-center">
                                        <th
                                            class="table-customization text-left"
                                            width="15%"
                                            rowspan="2"
                                        >
                                            {{ u }}
                                        </th>
                                        <th
                                            class="empty-cell"
                                            width="1%"
                                            rowspan="2"
                                        ></th>

                                        <th
                                            colspan="3"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                            class="table-customization cursor-pointer p-0 line-height-15 tr-right-border"
                                        >
                                            <p>{{ m }}</p>
                                        </th>

                                        <th
                                            class="empty-cell"
                                            rowspan="2"
                                            width="1%"
                                        ></th>
                                        <th
                                            class="table-customization cursor-pointer"
                                            width="15%"
                                            rowspan="2"
                                        >
                                            Total
                                        </th>
                                    </tr>
                                    <tr class="text-center">
                                        <template
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                        >
                                            <th
                                                class="table-customization cursor-pointer p-0 line-height-15"
                                            >
                                                Res.
                                            </th>
                                            <th
                                                class="table-customization cursor-pointer p-0 line-height-15"
                                            >
                                                Act.
                                            </th>
                                            <th
                                                class="table-customization cursor-pointer p-0 line-height-15 tr-right-border"
                                            >
                                                Var.
                                            </th>
                                        </template>
                                    </tr>

                                    <tr v-for="(d, b) in unitData"
                                        :key="b"
                                        class="text-center" v-if="resultData.trackData[u][b].value === 'y'">
                                        <td class="text-left">{{ b }}</td>
                                        <td class="empty-cell"></td>
                                        <template v-for="(bm, bmkey) in d">
                                            <td
                                                class="cursor-pointer td-fields-text"
                                                @click="
                                                    showReservationReportModal(
                                                        u,
                                                        [bm.b_id],
                                                        bm.month
                                                    )
                                                "
                                            >
                                                <a class="min-width-td text-blue5">{{
                                                    bm.r_qty
                                                }}</a>
                                            </td>
                                            <td class="cursor-pointer td-fields-text" :class="bm.qty_status > 0?'table-warning-custom':''"
                                                @click="
                                                    showOrderDetailsReportModal(
                                                        u,
                                                        [bm.b_id],
                                                        bm.month
                                                    )
                                                "
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                :data-original-title="
                                                    'SAH: ' + bm.o_sah
                                                "
                                            >
                                                <a class="min-width-td" :class="bm.qty_status > 0?'text-warning-custom':'text-black'">{{ bm.o_qty }}</a>
                                            </td>
                                            <td class="cursor-pointer td-fields-text tr-right-border">
                                                <p v-if="parseInt(bm.per_divi) > 5">
                                                    <a
                                                    v-if="bm.d_qty < 0"
                                                    class="min-width-td"
                                                    :class="
                                                        !attributes.reqMonth.includes(
                                                            bm.month
                                                        )
                                                            ? 'text-red'
                                                            : 'text-blue5'
                                                    ">
                                                        ({{ Math.abs(bm.d_qty) }})
                                                    </a>
                                                    <a class="min-width-td text-blue5" v-else>
                                                        {{ bm.d_qty }}
                                                    </a>
                                                </p>
                                            </td>
                                        </template>

                                        <td class="empty-cell"></td>
                                        <td
                                            class="cursor-pointer"
                                            @click="
                                                showOrderDetailsReportModal(u, [
                                                    d[0].b_id,
                                                ])
                                            "
                                        >
                                            {{
                                                resultData.byrTotal[u][b]?resultData.byrTotal[u][b].bTotal:0
                                            }}
                                        </td>
                                    </tr>
                                    <tr v-if="resultData.untrackData[u]['others'].length > 0">
                                        <td class="text-left" @click="delailsInfoShow(u, resultData.trackData[u])">
                                            <a class="fwb text-indigo5">Others</a>
                                        </td>
                                        <td class="empty-cell"></td>
                                        <template v-for="(bm, bmkey) in resultData.untrackData[u]['others']">
                                            <td class="cursor-pointer td-fields-text">
                                                <a class="min-width-td text-indigo5">{{
                                                    bm.r_qty
                                                }}</a>
                                            </td>
                                            <td class="cursor-pointer td-fields-text">
                                                <a class="min-width-td text-black">{{
                                                    bm.o_qty
                                                }}</a>
                                            </td>
                                            <td class="cursor-pointer td-fields-text tr-right-border">
                                                <p v-if="parseInt(bm.per_divi) > 5">
                                                    <a v-if="bm.d_qty < 0"
                                                    class="min-width-td"
                                                    :class="
                                                        !attributes.reqMonth.includes(
                                                            bm.month
                                                        )
                                                            ? 'text-red'
                                                            : 'text-blue5'
                                                    ">
                                                        ({{ Math.abs(bm.d_qty) }})
                                                    </a>
                                                    <a class="min-width-td text-indigo5" v-else>
                                                        {{ bm.d_qty }}
                                                    </a>
                                                </p>
                                            </td>
                                        </template>

                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            {{ resultData.untrackData[u]['order_qty'] }}
                                        </td>
                                    </tr>
                                    <tr class="table-success text-center">
                                        <td class="text-left uppercase">
                                            Total
                                        </td>
                                        <td class="empty-cell"></td>
                                        <template
                                            v-for="m in resultData.months"
                                        >
                                            <td
                                                class="cursor-pointer"
                                                @click="
                                                    showReservationReportModal(
                                                        u,
                                                        [],
                                                        m
                                                    )
                                                "
                                            >
                                                <a
                                                    class="cursor-pointer font-weight-bold  text-blue5"
                                                >
                                                    {{
                                                        resultData.reserveNdevi[
                                                            u
                                                        ] !== null &&
                                                        typeof resultData
                                                            .reserveNdevi[u][
                                                            m
                                                        ] !== "undefined"
                                                            ? resultData
                                                                  .reserveNdevi[
                                                                  u
                                                              ][m].r_qty
                                                            : 0
                                                    }}
                                                </a>
                                            </td>
                                            <td class="cursor-pointer" :class="resultData.byrmnthtot[u][m].o_change > 0?'table-warning-custom':''"
                                                @click="
                                                    showOrderDetailsReportData(
                                                        u,
                                                        unitData,
                                                        m
                                                    )
                                                ">
                                                <a class="fwb text-black">
                                                    {{
                                                        resultData.byrmnthtot[u][m]
                                                            .o_qty
                                                    }}
                                                </a>

                                            </td>
                                            <td
                                                class="cursor-pointer tr-right-border"
                                            >
                                                <p
                                                    v-if="
                                                        parseInt(
                                                            resultData
                                                                .reserveNdevi[
                                                                u
                                                            ] != null &&
                                                                typeof resultData
                                                                    .reserveNdevi[
                                                                    u
                                                                ][m] !==
                                                                    'undefined'
                                                                ? resultData
                                                                      .reserveNdevi[
                                                                      u
                                                                  ][m].d_qty
                                                                : 0
                                                        ) < 0
                                                    "
                                                    :class="
                                                        !attributes.reqMonth.includes(
                                                            m
                                                        )
                                                            ? 'text-red'
                                                            : 'text-blue5'
                                                    "
                                                >
                                                    ({{
                                                        Math.abs(
                                                            resultData
                                                                .reserveNdevi[
                                                                u
                                                            ] != null &&
                                                                typeof resultData
                                                                    .reserveNdevi[
                                                                    u
                                                                ][m] !==
                                                                    "undefined"
                                                                ? resultData
                                                                      .reserveNdevi[
                                                                      u
                                                                  ][m].d_qty
                                                                : 0
                                                        )
                                                    }})
                                                </p>
                                                <p v-else class="text-blue5">
                                                    {{
                                                        resultData.reserveNdevi[
                                                            u
                                                        ] != null &&
                                                        typeof resultData
                                                            .reserveNdevi[u][
                                                            m
                                                        ] !== "undefined"
                                                            ? resultData
                                                                  .reserveNdevi[
                                                                  u
                                                              ][m].d_qty
                                                            : 0
                                                    }}
                                                </p>
                                            </td>
                                        </template>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <span
                                                v-html="
                                                    combainTotal(
                                                        resultData.byrTotal[u]
                                                    )
                                                "
                                                @click="
                                                    showOrderDetailsReportData(
                                                        u,
                                                        unitData
                                                    )
                                                "
                                            ></span>

                                        </td>
                                    </tr>
                                    <tr class="table-primary text-center">
                                        <td class="text-left">Act. SAH</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                            @click="
                                                showOrderDetailsReportData(
                                                    u,
                                                    unitData,
                                                    m
                                                )
                                            ">
                                            <a class="fwb text-black">{{
                                                resultData.byrmnthtot[u][m]
                                                    .o_sah
                                            }}</a>
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <span
                                                v-html="
                                                    sahTotal(
                                                        resultData.byrTotal[u]
                                                    )
                                                "
                                                @click="
                                                    showOrderDetailsReportData(
                                                        u,
                                                        unitData
                                                    )
                                                "
                                            ></span>
                                        </td>
                                    </tr>

                                    <tr class="table-secondary text-center">
                                        <td class="text-left ">
                                            Cap.SAH
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey">
                                            <a class="fwb text-black">{{
                                                resultData.reserveNdevi[u] !=
                                                    null &&
                                                typeof resultData.reserveNdevi[
                                                    u
                                                ][m] !== "undefined"
                                                    ? resultData.reserveNdevi[
                                                          u
                                                      ][m].c_qty
                                                    : 0
                                            }}</a>

                                        </td>
                                        <td class="empty-cell"></td>
                                        <td>
                                            {{
                                                resultData.reserveNdeviSum[u]
                                                    ? resultData
                                                          .reserveNdeviSum[u]
                                                          .c_sum_qty
                                                    : 0
                                            }}
                                        </td>
                                    </tr>
                                    <tr class="table-warning text-center">
                                        <td class="text-left">CAPACITY(%)</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                        >
                                            <span
                                                v-if="
                                                    resultData.reserveNdevi[
                                                        u
                                                    ] !== null &&
                                                    typeof resultData
                                                        .reserveNdevi[u][m] !==
                                                        'undefined'
                                                "
                                                :title="
                                                    resultData.reserveNdevi[u][
                                                        m
                                                    ].over_booked === true
                                                        ? 'Over Booked'
                                                        : ''
                                                "
                                                :class="
                                                    resultData.reserveNdevi[u][
                                                        m
                                                    ].over_booked === true
                                                        ? 'font-weight-bold text-danger'
                                                        : 'text-black'
                                                "
                                            >
                                                {{
                                                    resultData.reserveNdevi[u][
                                                        m
                                                    ].booking_percentage
                                                }}%</span
                                            >
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <span
                                                v-if="
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ]
                                                "
                                                :title="
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ].over_booked === true
                                                        ? 'Over Booked'
                                                        : ''
                                                "
                                                :class="
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ].over_booked === true
                                                        ? 'font-weight-bold text-danger'
                                                        : 'text-black'
                                                "
                                            >
                                                {{
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ].booking_percentage
                                                }}%</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="22" class="empty-cell">
                                            <br />
                                        </td>
                                    </tr>
                                </template>
                                <template>
                                    <tr class="table-success text-center">
                                        <td class="text-left uppercase">
                                            G. Total
                                        </td>
                                        <td class="empty-cell"></td>
                                        <template v-for="m in resultData.months">
                                            <td class="cursor-pointer">
                                                <a @click="showReservationReportModal(['MBM', 'CEIL', 'AQL'],[],m)" class="cursor-pointer font-weight-bold  text-blue5" v-html="unitBuyerWiseSum(resultData.reserveNdevi, m, 'r_qty')">

                                                </a>
                                            </td>
                                            <td class="cursor-pointer">
                                                <a @click="showOrderDetailsAllReportData(m)" class="fwb text-black" v-html="unitBuyerWiseSum(resultData.reserveNdevi, m, 'o_qty')"></a>

                                            </td>
                                            <td class="cursor-pointer tr-right-border">
                                                <p v-html="unitWiseDivi(resultData.reserveNdevi, m, 'd_qty', attributes.reqMonth)"></p>
                                            </td>
                                        </template>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <a class="fwb text-black" v-html="unitWiseSum(resultData.reserveNdevi,'o_qty')">

                                            </a>
                                        </td>
                                    </tr>
                                    <tr class="table-primary text-center">
                                        <td class="text-left">G. Act. SAH</td>
                                        <td class="empty-cell"></td>
                                        <td @click="showOrderDetailsAllReportData(m)"
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                            >
                                            <a class="fwb text-black" v-html="unitBuyerWiseSum(resultData.byrmnthtot, m, 'o_sah')"></a>
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <a class="fwb text-black" v-html="unitWiseSum(resultData.byrmnthtot,'o_sah')">

                                            </a>
                                        </td>
                                    </tr>

                                    <tr class="table-secondary text-center">
                                        <td class="text-left ">
                                           G. Cap.SAH
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td @click="showOrderDetailsAllReportData(m)" colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey">
                                            <a class="fwb text-black" v-html="unitBuyerWiseSum(resultData.reserveNdevi, m, 'c_qty')">

                                            </a>

                                        </td>
                                        <td class="empty-cell"></td>
                                        <td>
                                            <a class="fwb text-black" v-html="unitWiseSum(resultData.reserveNdevi,'c_qty')">

                                            </a>
                                        </td>
                                    </tr>
                                    <tr class="table-warning text-center">
                                        <td class="text-left">G.CAPACITY(%)</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey">
                                            <p v-html="unitBuyerWisePercent(resultData.byrmnthtot, 'o_sah',resultData.reserveNdevi, 'c_qty', m)"></p>
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <p v-html="unitWisePercent(resultData.byrmnthtot, 'o_sah',resultData.reserveNdevi, 'c_qty')"></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="22" class="empty-cell">
                                            <br />
                                        </td>
                                    </tr>
                                </template>

                                <template
                                    v-for="(
                                        unitData, u
                                    ) in resultData.report_other_unit">
                                    <tr class="text-center">
                                        <th
                                            class="table-customization text-left"
                                            width="15%"
                                            rowspan="2"
                                        >
                                            {{ u }}
                                        </th>
                                        <th
                                            class="empty-cell"
                                            width="1%"
                                            rowspan="2"
                                        ></th>

                                        <th
                                            colspan="3"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                            class="table-customization cursor-pointer p-0 line-height-15 tr-right-border"
                                        >
                                            <p>{{ m }}</p>
                                        </th>

                                        <th
                                            class="empty-cell"
                                            rowspan="2"
                                            width="1%"
                                        ></th>
                                        <th
                                            class="table-customization cursor-pointer"
                                            width="15%"
                                            rowspan="2"
                                        >
                                            Total
                                        </th>
                                    </tr>
                                    <tr class="text-center">
                                        <template
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                        >
                                            <th
                                                class="table-customization cursor-pointer p-0 line-height-15"
                                            >
                                                Res.
                                            </th>
                                            <th
                                                class="table-customization cursor-pointer p-0 line-height-15"
                                            >
                                                Act.
                                            </th>
                                            <th
                                                class="table-customization cursor-pointer p-0 line-height-15 tr-right-border"
                                            >
                                                Var.
                                            </th>
                                        </template>
                                    </tr>

                                    <tr v-for="(d, b) in unitData"
                                        :key="b"
                                        class="text-center">
                                        <td class="text-left">{{ b }}</td>
                                        <td class="empty-cell"></td>
                                        <template v-for="(bm, bmkey) in d">
                                            <td
                                                class="cursor-pointer td-fields-text"
                                                @click="
                                                    showReservationReportModal(
                                                        u,
                                                        [bm.b_id],
                                                        bm.month
                                                    )
                                                "
                                            >
                                                <a class="min-width-td text-blue5">{{
                                                    bm.r_qty
                                                }}</a>
                                            </td>
                                            <td
                                                class="cursor-pointer td-fields-text"
                                                @click="
                                                    showOrderDetailsReportModal(
                                                        u,
                                                        [bm.b_id],
                                                        bm.month
                                                    )
                                                "
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                :data-original-title="
                                                    'SAH: ' + bm.o_sah
                                                "
                                            >
                                                <a class="min-width-td text-black">{{
                                                    bm.o_qty
                                                }}</a>
                                            </td>
                                            <td class="cursor-pointer td-fields-text tr-right-border">
                                                <p v-if="parseInt(bm.per_divi) > 5">
                                                    <a
                                                    v-if="bm.d_qty < 0"
                                                    class="min-width-td"
                                                    :class="
                                                        !attributes.reqMonth.includes(
                                                            bm.month
                                                        )
                                                            ? 'text-red'
                                                            : 'text-blue5'
                                                    ">
                                                        ({{ Math.abs(bm.d_qty) }})
                                                    </a>
                                                    <a class="min-width-td text-blue5" v-else>
                                                        {{ bm.d_qty }}
                                                    </a>
                                                </p>
                                            </td>
                                        </template>

                                        <td class="empty-cell"></td>
                                        <td
                                            class="cursor-pointer"
                                            @click="
                                                showOrderDetailsReportModal(u, [
                                                    d[0].b_id,
                                                ])
                                            "
                                        >
                                            {{
                                                resultData.byrTotal[u][b]?resultData.byrTotal[u][b].bTotal:0
                                            }}
                                        </td>
                                    </tr>

                                    <tr class="table-success text-center">
                                        <td class="text-left uppercase">
                                            Total
                                        </td>
                                        <td class="empty-cell"></td>
                                        <template
                                            v-for="m in resultData.months"
                                        >
                                            <td
                                                class="cursor-pointer"
                                                @click="
                                                    showReservationReportModal(
                                                        u,
                                                        [],
                                                        m
                                                    )
                                                "
                                            >
                                                <a
                                                    class="cursor-pointer font-weight-bold  text-blue5"
                                                >
                                                    {{
                                                        resultData.reserveNdevi[
                                                            u
                                                        ] !== null &&
                                                        typeof resultData
                                                            .reserveNdevi[u][
                                                            m
                                                        ] !== "undefined"
                                                            ? resultData
                                                                  .reserveNdevi[
                                                                  u
                                                              ][m].r_qty
                                                            : 0
                                                    }}
                                                </a>
                                            </td>
                                            <td
                                                class="cursor-pointer"
                                                @click="
                                                    showOrderDetailsReportData(
                                                        u,
                                                        unitData,
                                                        m
                                                    )
                                                ">
                                                <a class="fwb text-black">{{
                                                    resultData.byrmnthtot[u][m]
                                                        .o_qty
                                                }}</a>

                                            </td>
                                            <td
                                                class="cursor-pointer tr-right-border"
                                            >
                                                <p
                                                    v-if="
                                                        parseInt(
                                                            resultData
                                                                .reserveNdevi[
                                                                u
                                                            ] != null &&
                                                                typeof resultData
                                                                    .reserveNdevi[
                                                                    u
                                                                ][m] !==
                                                                    'undefined'
                                                                ? resultData
                                                                      .reserveNdevi[
                                                                      u
                                                                  ][m].d_qty
                                                                : 0
                                                        ) < 0
                                                    "
                                                    :class="
                                                        !attributes.reqMonth.includes(
                                                            m
                                                        )
                                                            ? 'text-red'
                                                            : 'text-blue5'
                                                    "
                                                >
                                                    ({{
                                                        Math.abs(
                                                            resultData
                                                                .reserveNdevi[
                                                                u
                                                            ] != null &&
                                                                typeof resultData
                                                                    .reserveNdevi[
                                                                    u
                                                                ][m] !==
                                                                    "undefined"
                                                                ? resultData
                                                                      .reserveNdevi[
                                                                      u
                                                                  ][m].d_qty
                                                                : 0
                                                        )
                                                    }})
                                                </p>
                                                <p v-else class="text-blue5">
                                                    {{
                                                        resultData.reserveNdevi[
                                                            u
                                                        ] != null &&
                                                        typeof resultData
                                                            .reserveNdevi[u][
                                                            m
                                                        ] !== "undefined"
                                                            ? resultData
                                                                  .reserveNdevi[
                                                                  u
                                                              ][m].d_qty
                                                            : 0
                                                    }}
                                                </p>
                                            </td>
                                        </template>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <span
                                                v-html="
                                                    combainTotal(
                                                        resultData.byrTotal[u]
                                                    )
                                                "
                                                @click="
                                                    showOrderDetailsReportData(
                                                        u,
                                                        unitData
                                                    )
                                                "
                                            ></span>

                                        </td>
                                    </tr>
                                    <tr class="table-primary text-center">
                                        <td class="text-left">Act. SAH</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                            @click="
                                                showOrderDetailsReportData(
                                                    u,
                                                    unitData,
                                                    m
                                                )
                                            ">
                                            <a class="fwb text-black">{{
                                                resultData.byrmnthtot[u][m]
                                                    .o_sah
                                            }}</a>
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <span
                                                v-html="
                                                    sahTotal(
                                                        resultData.byrTotal[u]
                                                    )
                                                "
                                                @click="
                                                    showOrderDetailsReportData(
                                                        u,
                                                        unitData
                                                    )
                                                "
                                            ></span>
                                        </td>
                                    </tr>

                                    <tr class="table-secondary text-center">
                                        <td class="text-left ">
                                            Cap.SAH
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey">
                                            <a class="fwb text-black">{{
                                                resultData.reserveNdevi[u] !=
                                                    null &&
                                                typeof resultData.reserveNdevi[
                                                    u
                                                ][m] !== "undefined"
                                                    ? resultData.reserveNdevi[
                                                          u
                                                      ][m].c_qty
                                                    : 0
                                            }}</a>

                                        </td>
                                        <td class="empty-cell"></td>
                                        <td>
                                            {{
                                                resultData.reserveNdeviSum[u]
                                                    ? resultData
                                                          .reserveNdeviSum[u]
                                                          .c_sum_qty
                                                    : 0
                                            }}
                                        </td>
                                    </tr>
                                    <tr class="table-warning text-center">
                                        <td class="text-left">CAPACITY(%)</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            colspan="3"
                                            class="cursor-pointer tr-right-border"
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                        >
                                            <span
                                                v-if="
                                                    resultData.reserveNdevi[
                                                        u
                                                    ] !== null &&
                                                    typeof resultData
                                                        .reserveNdevi[u][m] !==
                                                        'undefined'
                                                "
                                                :title="
                                                    resultData.reserveNdevi[u][
                                                        m
                                                    ].over_booked === true
                                                        ? 'Over Booked'
                                                        : ''
                                                "
                                                :class="
                                                    resultData.reserveNdevi[u][
                                                        m
                                                    ].over_booked === true
                                                        ? 'font-weight-bold text-danger'
                                                        : 'text-black'
                                                "
                                            >
                                                {{
                                                    resultData.reserveNdevi[u][
                                                        m
                                                    ].booking_percentage
                                                }}%</span
                                            >
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td class="cursor-pointer">
                                            <span
                                                v-if="
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ]
                                                "
                                                :title="
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ].over_booked === true
                                                        ? 'Over Booked'
                                                        : ''
                                                "
                                                :class="
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ].over_booked === true
                                                        ? 'font-weight-bold text-danger'
                                                        : 'text-black'
                                                "
                                            >
                                                {{
                                                    resultData.reserveNdeviSum[
                                                        u
                                                    ].booking_percentage
                                                }}%</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="22" class="empty-cell">
                                            <br />
                                        </td>
                                    </tr>
                                </template>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Capacity Utilization Report -->
        <!-- Start ::Style Reconciliation Report -->
        <div v-else-if="fields.report_type === 'style_reconciliation'">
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
            <div v-else >
                    <StyleReconciliations
                        :data="getData"
                        :fields="fields"
                        :attributes="attributes"
                    ></StyleReconciliations>
            </div>
        </div>
        <!-- End ::Style Reconciliation Report -->
        <!-- Start ::PI Details Report -->
        <!-- <div v-else-if="fields.report_type === 'pi_details'">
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
            <div v-else >
                    <PIDetails
                        :data="getData"
                        :fields="fields"
                        :attributes="attributes"
                    ></PIDetails>
            </div>
        </div> -->
         <!-- End ::PI Details Report -->


        <!-- Start :: Load VS Capacity Report-->
        <div v-else-if="fields.report_type === 'load_vs_capacity'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-info hidden-print"
                                            @click="excelDownload()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6 text-left">
                                                <b>Unit: </b>
                                                <b v-if="resultData.LvCunit">{{
                                                    resultData.LvCunit
                                                }}</b>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <b>Year: </b
                                                ><b v-if="fields.year">{{
                                                    fields.year
                                                }}</b>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="report-section-fixed"
                                v-on:scroll="onScroll"
                            >
                                <table
                                    class="table table-bordered table-hover table-head"
                                    style="
                                        width: 100%;
                                        border: 1px solid #fff !important;
                                        margin-bottom: 0;
                                        font-size: 14px;
                                        text-align: center !important;
                                    "
                                    border="1"
                                    cellpadding="5"
                                >
                                    <template
                                        v-if="
                                            Object.keys(resultData.buyers)
                                                .length > 0
                                        "
                                    >
                                        <tr
                                            style="
                                                border: 1px solid white !important;
                                            "
                                        >
                                            <td
                                                :colspan="
                                                    Object.keys(
                                                        resultData.buyers
                                                    ).length + 3
                                                "
                                                style="border: 0 !important"
                                            ></td>
                                            <td
                                                style="
                                                    border: 0 !important;
                                                    background: #e3342f !important;
                                                "
                                            ></td>
                                            <td
                                                colspan="2"
                                                style="
                                                    border: 0 !important;
                                                    padding: 2px !important;
                                                "
                                            >
                                                <b>Over Placed</b>
                                            </td>
                                        </tr>
                                        <tr
                                            style="
                                                border: 1px solid white !important;
                                            "
                                        >
                                            <td
                                                :colspan="
                                                    Object.keys(
                                                        resultData.buyers
                                                    ).length + 5
                                                "
                                                style="border: 0 !important"
                                            ></td>
                                        </tr>
                                    </template>
                                    <tr>
                                        <th
                                            width="40"
                                            style="
                                                font-weight: bold;
                                                background: #c7eed8;
                                            "
                                        >
                                            Month-Year
                                        </th>
                                        <th
                                            width="30"
                                            style="background: #c7eed8"
                                        >
                                            Reserv-Planed
                                        </th>
                                        <!-- dynamic buyers -->
                                        <th
                                            v-for="(
                                                buyer, k
                                            ) in resultData.buyers"
                                            :key="k"
                                            style="
                                                font-weight: bold;
                                                background: #c7eed8;
                                                width: 64px;
                                                text-align: center;
                                            "
                                        >
                                            {{ buyer }}
                                        </th>
                                        <th
                                            style="
                                                background: #c7eed8;
                                                text-align: center;
                                                width: 75px;
                                            "
                                        >
                                            G.Total <br />Quantity
                                        </th>
                                        <th
                                            style="
                                                background: #c7eed8;
                                                text-align: center;
                                                width: 75px;
                                            "
                                        >
                                            Total <br />Capacity
                                        </th>
                                        <th
                                            style="
                                                background: #c7eed8;
                                                text-align: center;
                                                width: 75px;
                                            "
                                        >
                                            Capacity <br />Utilised
                                        </th>
                                        <th
                                            style="
                                                background: #c7eed8;
                                                text-align: center;
                                                width: 75px;
                                                text-align: center;
                                            "
                                        >
                                            Total <br />SAH
                                        </th>
                                    </tr>

                                    <!-- now show monthly amount  -->
                                    <template
                                        v-for="(
                                            reservation, yearmonth
                                        ) in resultData.data"
                                    >
                                        <template
                                            v-if="
                                                typeof yearmonth !== 'undefined'
                                            "
                                        >
                                            <tr>
                                                <td
                                                    v-html="
                                                        yearMonth(yearmonth)
                                                    "
                                                    rowspan="3"
                                                    style="font-weight: bold"
                                                ></td>
                                                <td style="font-weight: bold">
                                                    Reserve&nbsp;:
                                                </td>
                                                <td
                                                    v-for="(
                                                        buyer, byr
                                                    ) in resultData.buyers"
                                                    :key="byr"
                                                    style="text-align: center"
                                                >
                                                    <div
                                                        v-if="
                                                            reservation[buyer]
                                                        "
                                                    >
                                                        {{
                                                            reservation[buyer]
                                                                .total_res_qty
                                                        }}
                                                    </div>
                                                    <div v-else>0</div>
                                                </td>
                                                <td
                                                    style="
                                                        font-weight: bold;
                                                        color: red;
                                                        text-align: center;
                                                    "
                                                >
                                                    <div
                                                        v-if="
                                                            resultData.totalRes[
                                                                yearmonth
                                                            ]
                                                        "
                                                    >
                                                        {{
                                                            resultData.totalRes[
                                                                yearmonth
                                                            ].totalQty
                                                        }}
                                                    </div>
                                                    <div v-else>0</div>
                                                </td>
                                                <td
                                                    rowspan="3"
                                                    style="
                                                        text-align: center;
                                                        font-weight: bold;
                                                    "
                                                >
                                                    <div
                                                        v-if="
                                                            resultData
                                                                .total_capacity
                                                                .quantity
                                                        "
                                                    >
                                                        {{
                                                            resultData
                                                                .total_capacity
                                                                .quantity
                                                        }}
                                                    </div>
                                                    <div v-else>0</div>
                                                </td>
                                                <td
                                                    v-html="
                                                        capacityUtilised(
                                                            yearmonth
                                                        )
                                                    "
                                                    rowspan="3"
                                                    style="
                                                        text-align: center;
                                                        font-weight: bold;
                                                    "
                                                ></td>
                                                <td
                                                    style="
                                                        font-weight: bold;
                                                        color: red;
                                                        text-align: center;
                                                    "
                                                >
                                                    <div
                                                        v-if="
                                                            resultData.totalRes[
                                                                yearmonth
                                                            ]
                                                        "
                                                    >
                                                        {{
                                                            parseFloat(
                                                                resultData
                                                                    .totalRes[
                                                                    yearmonth
                                                                ].totalsah
                                                            ).toFixed(2)
                                                        }}
                                                    </div>
                                                    <div v-else>0</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold">
                                                    Placed&nbsp;:
                                                </td>
                                                <td
                                                    v-for="(
                                                        buyer, byr
                                                    ) in resultData.buyers"
                                                    :key="byr"
                                                    style="text-align: center"
                                                >
                                                    <div
                                                        v-html="
                                                            buyOrder(
                                                                buyer,
                                                                yearmonth
                                                            )
                                                        "
                                                    ></div>
                                                </td>
                                                <td
                                                    style="
                                                        font-weight: bold;
                                                        color: red;
                                                        text-align: center;
                                                    "
                                                >
                                                    <div
                                                        v-if="
                                                            resultData.totalRes[
                                                                yearmonth
                                                            ]
                                                        "
                                                    >
                                                        <div
                                                            v-html="
                                                                totalBuyOrder(
                                                                    yearmonth
                                                                )
                                                            "
                                                        ></div>
                                                    </div>
                                                </td>

                                                <td
                                                    style="
                                                        font-weight: bold;
                                                        color: red;
                                                        text-align: center;
                                                    "
                                                >
                                                    <div
                                                        v-html="
                                                            totalOrderSah(
                                                                yearmonth
                                                            )
                                                        "
                                                    ></div>
                                                </td>
                                            </tr>

                                            <tr
                                                style="
                                                    background-color: #dedede;
                                                "
                                            >
                                                <td
                                                    style="
                                                        font-weight: bold;
                                                        color: black;
                                                        border: 1px solid #ccc;
                                                    "
                                                >
                                                    Balance&nbsp;:
                                                </td>
                                                <template
                                                    v-for="(
                                                        buyer, byr
                                                    ) in resultData.buyers"
                                                >
                                                    <td
                                                        v-if="
                                                            reservation[buyer]
                                                        "
                                                        :style="
                                                            balanceStyleCSS(
                                                                reservation,
                                                                buyer,
                                                                yearmonth
                                                            )
                                                        "
                                                        v-html="
                                                            balanceData(
                                                                reservation,
                                                                buyer,
                                                                yearmonth
                                                            )
                                                        "
                                                    ></td>
                                                    <td
                                                        v-else
                                                        style="
                                                            text-align: center;
                                                            color: black;
                                                            font-weight: bold;
                                                        "
                                                    ></td>
                                                </template>

                                                <td
                                                    v-if="
                                                        resultData.totalRes[
                                                            yearmonth
                                                        ]
                                                    "
                                                    :style="
                                                        balanceCSS(yearmonth)
                                                    "
                                                    v-html="
                                                        xbalanceData(yearmonth)
                                                    "
                                                ></td>
                                                <td
                                                    v-else
                                                    style="
                                                        font-weight: bold;
                                                        color: black;
                                                        text-align: center;
                                                    "
                                                ></td>

                                                <td
                                                    v-if="
                                                        resultData.totalRes[
                                                            yearmonth
                                                        ]
                                                    "
                                                    :style="
                                                        SahBalanceCSS(yearmonth)
                                                    "
                                                    v-html="
                                                        SahBalanceData(
                                                            yearmonth
                                                        )
                                                    "
                                                ></td>
                                                <td
                                                    v-else
                                                    style="
                                                        font-weight: bold;
                                                        color: black;
                                                        text-align: center;
                                                    "
                                                ></td>
                                            </tr>
                                        </template>
                                    </template>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Load VS Capacity Report -->
        <!-- Start :: Sample Report (Fuad)-->
        <div v-else-if="fields.report_type === 'sample'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-info hidden-print"
                                            @click="excelDownload()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="report-section-fixed"
                                v-on:scroll="onScroll"
                            >
                                <div v-html="getData.view"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Sample Report -->

        <!-- Start :: Order PO Details Report (Arman)-->
        <div v-else-if="fields.report_type === 'order_po_details'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <a
                                            @click="orderPoDetailsExcel"
                                            class="btn btn-sm btn-info hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            ><i class="fa fa-file-excel-o"></i>
                                        </a>
                                        <a
                                            :href="
                                                urldata +
                                                '&po_export=po_wise_excel'
                                            "
                                            target="_blank"
                                            class="btn btn-sm btn-success hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Po Wise Excel"
                                            ><i class="fa fa-file-excel-o"></i>
                                        </a>
                                        <button v-if="fields.report_type === 'order_po_details'"
                                            type="button"
                                            class="btn btn-sm btn-warning hidden-print"
                                            @click="showOrderPODetails = !showOrderPODetails"

                                            style="font-size: 14px"
                                        >
                                            {{!showOrderPODetails ? 'Show Details' : 'Show Summary'}}
                                        </button>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                    </div>

                                    <div class="col-sm-12 mb-3">
                                        <table border="1" width="100%" class="p-3">
                                            <tbody>
                                                <tr>
                                                    <td style="width: 17%"><b class="td-title-head">Total Order Qty</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_order),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Total Export Qty</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_export_po),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Total Current Export Qty</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_this_export_po),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Total CM</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{
                                                        getData.total_cm > 0
                                                            ? numberFormat(
                                                                  getData.total_cm,0)
                                                            : "0"
                                                    }}</span></td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 17%"><b class="td-title-head">Total Fob</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;">
                                                        <span class="amount">
                                                            {{
                                                            getData.total_fob > 0
                                                                ? numberFormat(Math.round(
                                                                      getData.total_fob),0)
                                                                : "0"
                                                            }}
                                                        </span>
                                                    </td>
                                                    
                                                    <td style="width: 17%"><b class="td-title-head">Total Export Value</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_export_po_value),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Total Current Export Value</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_this_export_po_value),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Total Wash</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{
                                                        getData.total_wash > 0
                                                            ? numberFormat(
                                                                  getData.total_wash,0)
                                                            : "0"
                                                    }}</span></td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 17%"><b class="td-title-head">Total PO Qty</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_po),0) }}</span></td>
                                                    
                                                    <td style="width: 17%"><b class="td-title-head">Total Hub Qty</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_hub_export_po),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Yet not Export Qty</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_po - getData.total_export_po),0) }}</span></td>
                                                    <td style="width: 17%">&nbsp;</td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;">&nbsp; <span class="amount">&nbsp;</span></td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 17%"><b class="td-title-head">Total PO Value</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_po_value),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Total Hub Value</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_hub_export_po_value),0) }}</span></td>
                                                    <td style="width: 17%"><b class="td-title-head">Yet not Export Value</b></td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;"> <span class="amount">{{ numberFormat(Math.round(getData.total_po_value - getData.total_export_po_value),0) }}</span></td>
                                                    <td style="width: 17%">&nbsp;</td>
                                                    <td style="width:8%; text-align:right; padding-right:5px;">&nbsp; <span class="amount">&nbsp;</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="report-section-fixed"
                                v-on:scroll="onScroll"
                            >
                                <template v-if="!showOrderPODetails">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr class="sticky-head text-center">
                                                <th>Buyer</th>
                                                <th>Total Style</th>
                                                <th>Total Order</th>
                                                <th>Order Qty</th>
                                                <th>CM</th>
                                                <th>Total CM</th>
                                                <th>Wash CM</th>
                                                <th>Total Wash CM</th>
                                                <th>Total FOB</th>
                                                <th>Total FOB Value</th>
                                                <th>Total PO</th>
                                                <th>Total PO Qty</th>
                                                <th>Total Export PO Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(orderPODetailsSummary).length > 0">
                                                <template v-for="(unit,u) in Object.values(orderPODetailsSummary)">
                                                    <tr :key="u" style="background:#e7ffdd;">
                                                        <td class="text-center"><b>{{ unit.name }}</b></td>
                                                        <td class="text-center"><b>{{ unit.total_style }}</b></td>
                                                        <td class="text-center"><b>{{ unit.total_order }}</b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.order_qty,0) }}</b></td>
                                                        <td class="text-right"><b></b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.total_cm,4) }}</b></td>
                                                        <td class="text-right"><b></b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.total_wash_cm,2) }}</b></td>
                                                        <td class="text-right"><b></b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.total_fob,2) }}</b></td>
                                                        <td class="text-center"><b>{{ numberFormat(unit.total_po,2) }}</b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.po_qty,2) }}</b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.export_po_qty,2) }}</b></td>
                                                    </tr>
                                                    <tr v-for="(buyer,b) in unit.buyers" :key="u+'_'+b">
                                                        <td class="text-center">{{ buyer.name }}</td>
                                                        <td class="text-center">{{ buyer.total_style }}</td>
                                                        <td class="text-center">{{ buyer.total_order }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.order_qty,0) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.cm,4) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.total_cm,4) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.wash_cm,2) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.total_wash_cm,2) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.fob,2) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.total_fob,2) }}</td>
                                                        <td class="text-center">{{ numberFormat(buyer.total_po,0) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.po_qty,0) }}</td>
                                                        <td class="text-right">{{ numberFormat(buyer.export_po_qty,0) }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </template>
                                <template v-else>

                                    <table
                                        class="table table-bordered table-hover table-head table-sm"
                                        border="1"
                                        cellpadding="5" id="example"
                                    >
                                        <thead>
                                            <tr class="sticky-head text-center">
                                                <th style="white-space:nowrap;font-size:11px;">Contract Unit</th>
                                                <th style="white-space:nowrap;font-size:11px;">Production Unit</th>
                                            <th style="white-space:nowrap;font-size:11px;">Order No</th>
                                            <th style="white-space:nowrap;font-size:11px;">Order Type</th>
                                            <th style="white-space:nowrap;font-size:11px;">File No</th>
                                            <th style="white-space:nowrap;font-size:11px;">Sales Contract No</th>
                                            <th style="white-space:nowrap;font-size:11px;">Month</th>
                                            <th style="white-space:nowrap;font-size:11px;">Year</th>
                                            <th style="white-space:nowrap;font-size:11px;">Buyer</th>
                                            <th style="white-space:nowrap;font-size:11px;">Brand</th>
                                            <th style="white-space:nowrap;font-size:11px;">Style</th>
                                            <th style="white-space:nowrap;font-size:11px;">Season</th>
                                            <th style="white-space:nowrap;font-size:11px;">Order Quantity</th>
                                            <th style="white-space:nowrap;font-size:11px;">Order Value</th>
                                            <th style="white-space:nowrap;font-size:11px;">Ex-Factory Date</th>
                                            <th style="white-space:nowrap;font-size:11px;">Pcd Date</th>
                                            <th style="white-space:nowrap;font-size:11px;">CM</th>
                                            <th style="white-space:nowrap;font-size:11px;">SMV</th>
                                            <th style="white-space:nowrap;font-size:11px;">SAH</th>
                                            <th style="white-space:nowrap;font-size:11px;">Wash CM</th>
                                            <th style="white-space:nowrap;font-size:11px;">Wash Type</th>
                                            <th style="white-space:nowrap;font-size:11px;">Total FOB</th>
                                            <th style="white-space:nowrap;font-size:11px;">Po Number</th>
                                            <th style="white-space:nowrap;font-size:11px;">Po Color</th>
                                            <th style="white-space:nowrap;font-size:11px;">Country</th>
                                            <th style="white-space:nowrap;font-size:11px;">Po Description</th>
                                            <th style="white-space:nowrap;font-size:11px;">Po Ex-Factory Date</th>
                                            <th style="white-space:nowrap;font-size:11px;">Po Quantity</th>
                                            <th style="white-space:nowrap;font-size:11px;">Po Value</th>
                                            <th style="white-space:nowrap;font-size:11px;">Export Quantity</th>
                                            <th style="white-space:nowrap;font-size:11px;">Export Value</th>
                                            <th style="white-space:nowrap;font-size:11px;">Total Po</th>
                                            <template v-if="fields.headline_type == 2">
                                                <th nowrap v-for="size in getData.data.sizes">
                                                    {{ size }}
                                                </th>
                                            </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="resultData.length === 0">
                                                <td colspan="21">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(buyer, bkey) in resultData">
                                                    <tr :key="bkey+'_buyer_'" style="background:#e7ffdd;font-size:11px;" class="sticky-head2">
                                                        <td colspan="31"><b>{{bkey}}</b></td>
                                                    </tr>
                                                    <template v-for="(item, itemIndex) in buyer">
                                                        <template v-if="item.poList.length === 0">
                                                            <tr :key="bkey+'_'+itemIndex" style="font-size:11px;">
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.contract_unit }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.production_unit }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.order_no }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.order_type }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.file_no }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.sales_contract_no }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.month }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ item.year }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.buyer }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.brand }}
                                                                </td>
                                                                <td style="vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.style }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.season }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.order_qty }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ parseFloat(item.order_qty*item.orderFob).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{
                                                                        item.ex_factory_date
                                                                    }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.pcd_date }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ item.cm }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ item.smv }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ item.sah }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.wash_cm }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    <p
                                                                        v-if="
                                                                            item.wash_type
                                                                        "
                                                                        @click="
                                                                            washTypeData(
                                                                                item
                                                                            )
                                                                        "
                                                                        class="text-success"
                                                                        style="
                                                                            cursor: pointer;
                                                                        "
                                                                    >
                                                                        {{
                                                                            item.wash_type
                                                                        }}
                                                                    </p>
                                                                    <p v-else></p>
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.orderFob }}
                                                                </td>

                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ "-" }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ "-" }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ "-" }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ "-" }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ "-" }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.total_po }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    -
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ item.total_export_po }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    -
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" class="d-none hidden_button" v-if="
                                                                fields.report_type ===
                                                                    'order_po_details'" v-html="item.button">

                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template>
                                                            <tr v-for="(po, index) in item.poList" :key="po.id+'_'+index+'_'+itemIndex+'_'+bkey" style="font-size:11px;">
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0" :rowspan="item.poList.length > 0 ? item.poList.length : 1">
                                                                    {{ item.contract_unit }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0" :rowspan="item.poList.length > 0 ? item.poList.length : 1">
                                                                    {{ item.production_unit }}
                                                                </td>
                                                                <td  style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0" :rowspan="item.poList.length > 0 ? item.poList.length : 1">
                                                                    {{ item.order_no }}
                                                                </td>
                                                                <td  style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0" :rowspan="item.poList.length > 0 ? item.poList.length : 1">
                                                                    {{ item.order_type }}
                                                                </td>
                                                                <td  style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0" :rowspan="item.poList.length > 0 ? item.poList.length : 1">
                                                                    {{ item.file_no }}
                                                                </td>
                                                                <td  style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0" :rowspan="item.poList.length > 0 ? item.poList.length : 1">
                                                                    {{ item.sales_contract_no }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.month }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.year }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.buyer }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.brand }}
                                                                </td>
                                                                <td
                                                                    style="vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.style }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.season }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.order_qty }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ parseFloat(item.order_qty*item.orderFob).toFixed(2) }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{
                                                                        item.ex_factory_date
                                                                    }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.pcd_date }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.cm }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.smv }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.sah }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.wash_cm }}
                                                                </td>
                                                                <td
                                                                    style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    <p
                                                                        v-if="
                                                                            item.wash_type
                                                                        "
                                                                        @click="
                                                                            washTypeData(
                                                                                item
                                                                            )
                                                                        "
                                                                        class="text-success"
                                                                        style="text-align:center;
                                                                            cursor: pointer;
                                                                        "
                                                                    >
                                                                        {{
                                                                            item.wash_type
                                                                        }}
                                                                    </p>
                                                                    <p v-else></p>
                                                                </td>
                                                                <td
                                                                style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.orderFob }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ po.po_no }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ po.clr_name }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ po.country }}
                                                                </td>
                                                                <td style="vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ po.item_description }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">
                                                                    {{ po.po_ex_fty }}
                                                                </td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ po.po_qty }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ parseFloat(po.po_qty*po.selling_fob).toFixed(2) }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ po.export_qty == null?0:po.export_qty }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;">{{ parseFloat(po.export_qty*po.export_price).toFixed(2) }}</td>
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;"
                                                                    v-if="index == 0"
                                                                    :rowspan="
                                                                        item.poList
                                                                            .length > 0
                                                                            ? item
                                                                                .poList
                                                                                .length
                                                                            : 1
                                                                    "
                                                                >
                                                                    {{ item.total_po }}
                                                                </td>
                                                                
                                                                <td style="text-align:center;vertical-align:top;white-space:nowrap;font-size:11px;" class="d-none hidden_button" v-if="
                                                                fields.report_type ===
                                                                    'order_po_details'
                                                                        " v-html="item.button">

                                                                </td>
                                                                <template v-if="fields.headline_type == 2">
                                                                    <td nowrap v-for="size in getData.data.sizes">
                                                                        {{ getData.data.po_sizes?.[po.id]?.[size] ?? '' }}
                                                                    </td>
                                                                </template>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <tr :key="bkey+'_buyer_total'" style="font-size:11px;">
                                                        <td colspan="12"><b>{{bkey}} Total</b></td>
                                                        <td class="text-center"><b>{{numberFormat(buyer.reduce((total,{order_qty}) => parseFloat(total) + parseFloat(order_qty||0),0),0)}}</b></td>
                                                        <td colspan="3"></td>
                                                        <td class="text-center"><b>{{numberFormat(buyer.reduce((total,{cm}) => parseFloat(total) + parseFloat(cm||0),0),4)}}</b></td>
                                                        <td colspan="2"></td>
                                                        <td class="text-center"><b>{{numberFormat(buyer.reduce((total,{wsh_cm}) => parseFloat(total) + parseFloat(wsh_cm||0),0),2)}}</b></td>
                                                        <td></td>
                                                        <td class="text-center"><b>{{numberFormat(buyer.reduce((total,{total_fob}) => parseFloat(total) + parseFloat(total_fob||0),0),2)}}</b></td>
                                                        <td colspan="5"></td>
                                                        <td class="text-center"><b>{{numberFormat(buyer.reduce((total,{total_po}) => parseFloat(total) + parseFloat(total_po||0),0),0)}}</b></td>
                                                        <td></td>
                                                        <td class="text-center"><b>{{numberFormat(buyer.reduce((total,{total_export_po}) => parseFloat(total) + parseFloat(total_export_po||0),0),0)}}</b></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Order Po Details Report -->

        <!-- Start :: TNA Report -->
        <div v-else-if="fields.report_type === 'tna'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-info hidden-print"
                                            @click="excelDownload()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="report-section-fixed"
                                v-on:scroll="onScroll"
                            >
                                <table
                                    class="table table-bordered table-hover table-head"
                                    border="1"
                                    cellpadding="5"
                                >
                                    <template
                                        v-if="fields.tna_type === 'Style'"
                                    >
                                        <thead>
                                            <th
                                                class="text-center"
                                                v-if="
                                                    fields.tna_type === 'Style'
                                                "
                                            >
                                                SL
                                            </th>
                                            <th
                                                class="text-center"
                                                v-if="
                                                    fields.tna_type === 'Style'
                                                "
                                            >
                                                Buyer
                                            </th>
                                            <th
                                                class="text-center"
                                                v-if="
                                                    fields.tna_type === 'Style'
                                                "
                                            >
                                                Style
                                            </th>
                                            <th
                                                class="text-center"
                                                v-if="
                                                    fields.tna_type === 'Style'
                                                "
                                            >
                                                Style TNA
                                            </th>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-if="
                                                    resultData.length === 0 &&
                                                    fields.tna_type === 'Style'
                                                "
                                            >
                                                <td colspan="20">
                                                    <p
                                                        class="text-center text-danger"
                                                    >
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in resultData"
                                                    :key="index"
                                                >
                                                    <td
                                                        class="text-center"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Style'
                                                        "
                                                    >
                                                        {{ index + 1 }}
                                                    </td>
                                                    <td
                                                        class="text-center"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Style'
                                                        "
                                                    >
                                                        {{ item.b_name }}
                                                    </td>
                                                    <td
                                                        class="text-center text-primary"
                                                        style="cursor: pointer"
                                                        @click="
                                                            showTrafficLightReport(
                                                                item
                                                            )
                                                        "
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Style'
                                                        "
                                                    >
                                                        {{ item.stl_no }}
                                                    </td>
                                                    <td
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Style'
                                                        "
                                                    >
                                                        <template
                                                            v-for="style_action in item.tna_actions"
                                                        >
                                                            <template
                                                                v-for="action in style_action"
                                                            >
                                                                <button
                                                                    class="btn mr-3 my-3"
                                                                    v-if="
                                                                        fields.tna_type ===
                                                                        'Style'
                                                                    "
                                                                    @click="
                                                                        tnaAction(
                                                                            {
                                                                                data: action,
                                                                                destination: 1,
                                                                            }
                                                                        )
                                                                    "
                                                                    data-toggle="tooltip"
                                                                    data-placement="top"
                                                                    :title="
                                                                        action.status
                                                                    "
                                                                    :class="
                                                                        action.btn_type
                                                                    "
                                                                    :key="
                                                                        action.id
                                                                    "
                                                                >
                                                                    {{
                                                                        action.tna_library_name
                                                                    }}
                                                                </button>
                                                            </template>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </template>

                                    <template
                                        v-if="fields.tna_type === 'Order'"
                                    >
                                        <thead>
                                            <th class="text-center">SL</th>
                                            <th class="text-center">Buyer</th>
                                            <th class="text-center">Style</th>
                                            <th class="text-center">Order</th>
                                            <th class="text-center">
                                                Delivery Date
                                            </th>
                                            <th class="text-center">
                                                Order TNA
                                            </th>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-if="
                                                    resultData.length === 0 &&
                                                    fields.tna_type === 'Order'
                                                "
                                            >
                                                <td colspan="20">
                                                    <p
                                                        class="text-center text-danger"
                                                    >
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in resultData"
                                                    :key="index"
                                                >
                                                    <td
                                                        class="text-center"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Order'
                                                        "
                                                    >
                                                        {{ index + 1 }}
                                                    </td>
                                                    <td
                                                        class="text-center"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Order'
                                                        "
                                                    >
                                                        {{ item.b_name }}
                                                    </td>
                                                    <td
                                                        class="text-center"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Order'
                                                        "
                                                    >
                                                        {{ item.stl_no }}
                                                    </td>
                                                    <td
                                                        class="text-center text-primary"
                                                        style="cursor: pointer"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Order'
                                                        "
                                                        @click="
                                                            showTrafficLightReport(
                                                                item
                                                            )
                                                        "
                                                    >
                                                        {{ item.order_code }}
                                                    </td>
                                                    <td
                                                        class="text-center"
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Order'
                                                        "
                                                    >
                                                        {{
                                                            item.order_delivery_date
                                                        }}
                                                    </td>
                                                    <td
                                                        v-if="
                                                            fields.tna_type ===
                                                            'Order'
                                                        "
                                                    >
                                                        <template
                                                            v-for="order_action in item.tna_actions"
                                                        >
                                                            <template
                                                                v-for="action in order_action"
                                                            >
                                                                <button
                                                                    class="btn mr-3 my-3"
                                                                    v-if="
                                                                        fields.tna_type ===
                                                                        'Order'
                                                                    "
                                                                    @click="
                                                                        tnaAction(
                                                                            {
                                                                                data: action,
                                                                                destination: 1,
                                                                            }
                                                                        )
                                                                    "
                                                                    data-toggle="tooltip"
                                                                    data-placement="top"
                                                                    :title="
                                                                        action.status
                                                                    "
                                                                    :class="
                                                                        action.btn_type
                                                                    "
                                                                    :key="
                                                                        action.id
                                                                    "
                                                                >
                                                                    {{
                                                                        action.tna_library_name
                                                                    }}
                                                                </button>
                                                            </template>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </template>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: TNA Report -->
        <!-- Start :: BOM Monitoring Report -->
        <div v-else-if="fields.report_type === 'bom_monitoring'">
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
            <div v-else class="row">
                <div class="col-sm-12">
                    <OrderMonitoringReport
                        v-if="getData.input.monitoring_type = 'ORDER'"
                        :resultData="resultData"
                    />
                </div>
            </div>
        </div>
        <!-- End :: BOM Monitoring Report -->

        <!-- Start :: BOM Monitoring Details Report -->
        <div v-else-if="fields.report_type === 'bom_monitoring_detail_report'">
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
            <div v-else class="row">
                <div class="col-sm-12">

                    <BomMonitoringDetailReport :resultData="resultData"/>
                </div>
            </div>
        </div>
        <!-- End :: BOM Monitoring Report -->

        <!-- Start :: Raw Material Monitoring Details Report -->
        <div v-else-if="fields.report_type === 'raw_material_monitoring'">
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
            <div v-else class="row">
                <div class="col-sm-12">

                    <MaterialTransaction :resultData="resultData"/>
                </div>
            </div>
        </div>
        <!-- End :: BOM Monitoring Report -->

        <!-- Start :: Planning Report -->
        <div v-else-if="fields.report_type === 'planning_report'">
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
            <div v-else class="row">
                <div class="col-sm-12">
                    <PlanningReport :resultData="resultData"/>
                </div>
            </div>
        </div>
        <!-- End :: BOM Monitoring Report -->

        <!-- Start :: Shipment Plan Report ()-->
        <div v-else-if="fields.report_type === 'shipment_plan'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body table-responsive" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div class="col-sm-3"
                                        style="width: 25%; float: left">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction('landscape')"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>

                                        <!-- <a
                                            :href="urldata"
                                            target="_blank"
                                            class="btn btn-sm btn-info hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            ><i class="fa fa-file-excel-o"></i
                                        ></a> -->
                                        <!-- <a
                                            :href="urldata + '&export_type=pdf'"
                                            target="_blank"
                                            class="btn btn-sm btn-danger hidden-print"
                                            id="pdf"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="PDF Download"
                                            ><i class="fa fa-file-pdf-o"></i>
                                        </a> -->
                                    </div>
                                    <div class="col-sm-6" style="width: 50%; float: left">
                                        <h4 v-if="resultData.unit.length == 0" style="margin: 4px 10px;font-weight: bold;text-align: center;text-transform: capitalize;">

                                            Group {{ reportName }}
                                        </h4>
                                        <h4 v-else style="margin: 4px 10px;font-weight: bold;text-align: center;text-transform: capitalize;">
                                            <span v-for="unitN in resultData.unit" style="font-size:15px;"> {{ unitN }}, </span> - {{ reportName }}
                                        </h4>
                                        <h4 v-if="fields.date_type === 'month'" style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                            Month Of {{ resultData.monthName }}
                                        </h4>
                                        <h4 v-else style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                            For {{ fields.from_date }} To {{ fields.to_date }}
                                        </h4>

                                    </div>
                                    <div class="col-3">
                                        <p v-if="resultData.unit.length == 0" style="margin: 4px 10px;font-weight: bold;text-transform: capitalize;">
                                            Total Qty : {{ resultData.totalQty }}
                                        </p>
                                        <p v-if="resultData.unit.length == 0" style="margin: 4px 10px;font-weight: bold;text-transform: capitalize;">
                                            Total FOB : ${{ resultData.totalFob }}
                                        </p>
                                    </div>
                                </div>

                            </div>

                            <table class="table table-bordered table-hover table-head example-test" border="1" cellpadding="5" id="example">
                                <thead>
                                    <tr class="active bg-active">
                                        <th>Buyer</th>
                                        <th>Style</th>
                                        <th>Product Type</th>
                                        <th>Total Qty</th>
                                        <th v-for="(col, key) in resultData.weeks_name" :key="key" class="capitalize cursor-pointer text-center">
                                            <!-- Week {{ key+1 }}
                                            <br> -->
                                            <!-- {{ col.s_date }} -
                                            <br>
                                            {{ col.e_date }} -->
                                            {{ col.name }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(b_data, k) in resultData.values">
                                        <tr>
                                            <td v-if="b_data.status === 'y'" :rowspan="b_data.count">{{ b_data.b_name }}</td>
                                            <td v-else rowspan="2">{{ b_data.b_name }}</td>
                                        </tr>
                                        <tr v-for="(d, k) in b_data.items" v-if="b_data.status === 'y'">
                                            <td>{{ d.stl_no }}</td>
                                            <td>{{ d.prod_name }}</td>
                                            <td ><a @click="orderDetailsInfo(d.total_ord_ids, b_data.b_id, 'sin_date','total')" class="text-blue5">{{ d.total_qty }}</a></td>
                                            <template v-for="(w_qty, k) in d.weeks">
                                                <td>
                                                    <a v-if="w_qty > 0" @click="orderDetailsInfo(d.weeks_ord_ids[k], b_data.b_id, 'sin_date','single')" class="text-indigo5">{{ w_qty }}</a>
                                                    <p v-else>{{ w_qty }}</p>
                                                </td>
                                            </template>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Click to expand the row" v-if="b_data.status === 'n'"><b class="text-indigo5" @click="onClickPlanStyle(b_data, 'y')">Total {{ b_data.item_count }} Style</b></a>
                                                <a v-else data-toggle="tooltip" data-placement="top" title="" data-original-title="Click for the collapse of the row"><b class="text-indigo5" @click="onClickPlanStyle(b_data, 'n')">Total {{ b_data.item_count }} Style</b></a>

                                            </td>
                                            <td>
                                                <!-- <b>{{ b_data.b_qty }}</b> -->
                                                <b class="text-blue5"><a @click="orderDetailsInfo(resultData.weeks, b_data.b_id, 'multi_date','total')" class="text-blue5">{{ b_data.b_qty }}</a></b>

                                            </td>
                                            <template v-for="(w_sum,wk) in resultData.weeks">
                                                <td>
                                                    <b v-if="b_data.weeks[wk] > 0" class="text-blue5"><a @click="orderDetailsInfo(resultData.weeks_name[wk], b_data.b_id, 'multi_date','single')" class="text-blue5">{{ b_data.weeks[wk] }}</a></b>
                                                    <b v-else>{{ b_data.weeks[wk] }}</b>
                                                </td>
                                            </template>
                                        </tr>
                                    </template>

                                    <tr v-if="resultData.values.length === 0">
                                        <td colspan="4">
                                            <p class="text-center">
                                                No Data Found!
                                            </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Shipment Plan Report -->

        <!-- Start :: Shipment Plan Report ()-->
        <div v-else-if="fields.report_type === 'cutting_to_ship'">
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
            <div v-else class="row">
                <div class="col-sm-12" id="printarea">
                    <div class="panel">
                        <div class="panel-body table-responsive" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div class="col-sm-3"
                                        style="width: 25%; float: left">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printFunction()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>

                                        <a
                                            :href="urldata"
                                            target="_blank"
                                            class="btn btn-sm btn-info hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            ><i class="fa fa-file-excel-o"></i
                                        ></a>
                                        <!-- <a
                                            :href="urldata + '&export_type=pdf'"
                                            target="_blank"
                                            class="btn btn-sm btn-danger hidden-print"
                                            id="pdf"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="PDF Download"
                                            ><i class="fa fa-file-pdf-o"></i>
                                        </a> -->
                                    </div>
                                    <div class="col-sm-6" style="width: 50%; float: left">
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                    </div>
                                </div>
                                <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                    {{ parseInt(resultData.category) === 1 ? 'Order Delivery ': 'PO Ex-Fty ' }} Date: {{ fields.from_date }} To {{ fields.to_date }}
                                </h6>
                            </div>

                            <table class="table table-bordered table-hover table-sm example-test" border="1" cellpadding="5" id="example">
                                <thead>
                                        <th class="sticky-head bg-primary" style="text-align:center;" nowrap>Prod Unit</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Buyer</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Style</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Product</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Season</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Order No.</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Order Delivery Date</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Order Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Total&nbsp;PO Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">No&nbsp;of PO</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '1'">Man Hours</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '1'">Pr SMV</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">PO No.</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">PO Ex-Fty Date</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">Man Hours</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">Pr SMV</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">PO Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Cutting</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Sewing</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Wash</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Finishing</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Packing</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Ship</th>
                                </thead>
                                <tbody>

                                    <template v-if="resultData.master_data.length > 0">
                                        <template v-if="parseInt(resultData.category) === 1">
                                            <template v-for="(order,i) in resultData.master_data">
                                                <tr :key="i" :style="order.bg_color">
                                                    <td style="text-align:center;">{{ order.unit }}</td>
                                                    <td style="text-align:center;">{{ order.buyer }}</td>
                                                    <td>{{ order.stl_no }}</td>
                                                    <td>{{ order.product_type }}</td>
                                                    <td>{{ order.season_name }}</td>
                                                    <td style="text-align:center;">{{ order.order_no }}</td>
                                                    <td style="text-align:center;">{{ order.order_delivery_date }}</td>
                                                    <td style="text-align:center;">{{ order.order_qty }}</td>
                                                    <td style="text-align:center;">{{ order.po_qty }}</td>
                                                    <td style="text-align:center;">{{ order.po_count }}</td>
                                                    <td style="text-align:center;" >{{ order.single_order_man_hrs }}</td>
                                                    <td style="text-align:center;" >{{ order.order_production_smv }}</td>

                                                    <td style="text-align:center;">{{ order.order_cutting > 0 ? order.order_cutting : 0 }}</td>
                                                    <td style="text-align:center;">{{ order.order_sewing > 0 ? order.order_sewing : 0 }}</td>
                                                    <td style="text-align:center;">{{ order.order_wash > 0 ? order.order_wash : 0 }}</td>
                                                    <td style="text-align:center;">{{ order.order_finishing > 0 ? order.order_finishing : 0 }}</td>
                                                    <td style="text-align:center;">{{ order.order_packing > 0 ? order.order_packing : 0 }}</td>
                                                    <td style="text-align:center;">{{ order.order_ship_qty > 0 ? order.order_ship_qty : 0 }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <template v-for="(order,i) in resultData.master_data">
                                                <tr v-for="(po,j) in order.po_list" :key="i+'_'+j">
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.unit }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.buyer }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;">{{ order.stl_no }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;">{{ order.product_type }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;">{{ order.season_name }}</td>

                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_no }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_delivery_date }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_qty }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.po_qty }}</td>
                                                    <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.po_count }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color" nowrap>{{ po.po_no }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        {{ po.po_ex_fty }}
                                                        <!-- <br>BF1-{{ po.before_one_day }}<br>PD-{{ po.po_packing_date }} -->
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.single_item_man_hrs }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.production_smv }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_qty }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_cutting > 0 ? po.po_cutting : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_sewing > 0 ? po.po_sewing : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_wash > 0 ? po.po_wash : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_finishing > 0 ? po.po_finishing : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_packing > 0 ? po.po_packing : 0 }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_ship_qty > 0 ? po.po_ship_qty : 0 }}</td>
                                                </tr>
                                            </template>
                                        </template>

                                    </template>
                                    <template v-else>
                                        <tr><td style="text-align:center;" :colspan="resultData.category === '1' ? 15 : 16">No Data Found</td></tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Shipment Plan Report -->

         <!-- Start :: Order TO Ship Report (Arman)-->
         <div v-else-if="fields.report_type === 'order_to_ship'">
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
            <div v-else class="row">
                <div class="col-sm-12">
                    <OrderToShipReport :resultData="resultData"/>
                </div>
            </div>
        </div>
        <!-- End :: Order TO Ship Report -->

        <!-- Start :: Sales Turnover -->
         <!-- Start :: Export Monitoring Report -->
         <div v-else-if="fields.report_type === 'sales_turnover'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <table  class="table table-borderless">
                                    <tbody>
                                        <tr>
                                                <td style="border:1px solid white;">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td colspan="2" style="text-align:center;border:1px solid white;">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td style="border:1px solid white;"></td>
                                            </tr>
                                            <tr>
                                                <td width="25%" style="border:1px solid white;font-weight:bold;">Run Time: {{resultData.run_time}}</td>
                                                <td width="25%" style="border:1px solid white;font-weight:bold;text-align:center;">Total Qty: {{resultData.total_qty}}</td>
                                                <td width="25%" style="border:1px solid white;font-weight:bold;text-align:center;">Total Invoice Value: {{resultData.total_invoice_value}}</td>
                                                <td width="25%" style="border:1px solid white;font-weight:bold;text-align:right;">Total Ram: {{resultData.total_ram_value}}</td>
                                            </tr>
                                    </tbody>
                                </table>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered" style="width:100%;margin:0 !important;">
                                        <tbody style="white-space:nowrap;">
                                            <tr>
                                                <td class="sticky-head" style="text-align:center;"><b>SL</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>UNIT</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>FILE NO</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>INVOICE NO</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>INVOICE DATE</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>ELC NO</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>EX FACTORY DATE</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>VSL SAIL DATE</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>SHIPPING MODE</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>ITEM</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>QTY</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>CTN</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>INVOICE VALUE</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>RAM</b></td>
                                                <td class="sticky-head" style="text-align:center;"><b>RDT</b></td>
                                            </tr>
                                            <tr v-if="Object.values(resultData.export).length === 0">
                                                <td colspan="17" style="text-align:center;color:red;">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>

                                                <template v-for="(data, k) in Object.values(resultData.export)">
                                                    <tr :key="k" >
                                                        <td style="text-align:center;">{{k+1}}</td>
                                                        <td style="text-align:center;">{{data.unit}}</td>
                                                        <td style="text-align:center;">{{data.buyer}}</td>
                                                        <td style="text-align:center;">{{data.bank}}</td>
                                                        <td style="text-align:center;">{{data.file_no}}</td>
                                                        <td style="text-align:center;color:#089baa;font-weight:bold;cursor:pointer;" @click="showInvoicePO(data)" title="Show Invoice PO List">{{data.invoice_no}}</td>
                                                        <td style="text-align:center;">{{data.invoice_date}}</td>
                                                        <td style="text-align:center;">{{data.elc_no}}</td>
                                                        <td style="text-align:center;">{{data.ex_factory_date}}</td>
                                                        <td style="text-align:center;">{{data.vessel_sail}}</td>
                                                        <td style="text-align:center;">{{data.shipping_mode}}</td>
                                                        <td style="text-align:center;">{{data.item}}</td>
                                                        <td style="text-align:center;">{{data.qty}}</td>
                                                        <td style="text-align:center;">{{data.pkg}}</td>
                                                        <td style="text-align:center;">{{data.value}}</td>
                                                        <td style="text-align:center;">{{data.ram}}</td>
                                                        <td style="text-align:center;">{{data.rdt}}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Export Monitoring Report -->

        <!-- End :: Sales Turnover -->

        <!-- Start :: Dynamic Report Builder (Arman)-->
        <div v-else>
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
            <div v-else class="row">
                <div
                    class="pr-0"
                    :class="availableColumnSection === true ? 'col-md-2' : ''"
                    v-if="availableColumnSection"
                >

                    <div class="panel" style="height: 98%">
                        <div class="panel-body">
                            <div class="form-group mb-2 report-section-fixed">
                                <label for="" class="m-0 fwb"
                                    ><h5>Available Column</h5></label
                                >
                                <hr class="mt-2" />
                                <div
                                    class="custom-control custom-checkbox custom-checkbox-color-check"
                                    v-for="column in availcolumn"
                                    :key="column.sl"
                                >
                                    <input
                                        type="checkbox"
                                        v-model="fields.columns"
                                        :value="column"
                                        :id="column.sl"
                                        checked="checked"
                                        class="custom-control-input bg-primary sta"
                                        @change="availableColumnChagne"
                                    />
                                    <label
                                        :for="column.sl"
                                        class="custom-control-label capitalize"
                                        v-html="columnName(column)"
                                    ></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    :class="
                        availableColumnSection === true
                            ? 'col-md-10'
                            : 'col-md-12'
                    "
                >
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-success hidden-print"
                                            @click="
                                                availableColumnSection =
                                                    !availableColumnSection
                                            "
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Available Column"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-bars"></i>
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            onclick="printDiv('report-section')"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <button v-if="fields.report_type === 'order_consumption_monitoring'" type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelDownloadConsumption()" data-toggle="tooltip" data-placement="top"
                                            title="Download Details" data-original-title="Excel Download"
                                            style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                        <!-- <button v-else-if="fields.report_type === 'production'" type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelDownloadHtml('production-report')" data-toggle="tooltip" data-placement="top"
                                            title="Download Details" data-original-title="Excel Download"
                                            style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button> -->
                                        <a v-else :href="urldata+'&show_details='+showDetails"
                                            target="_blank"
                                            class="btn btn-sm btn-info hidden-print"
                                            id="excel"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            ><i class="fa fa-file-excel-o"></i
                                        ></a>
                                        <button v-if="fields.report_type === 'order_details'"
                                            type="button"
                                            class="btn btn-sm btn-warning hidden-print"
                                            @click="showDetails = !showDetails"

                                            style="font-size: 14px"
                                        >
                                            {{!showDetails ? 'Show Details' : 'Show Summary'}}
                                        </button>
                                    </div>
                                    <div
                                        class="col-sm-6"
                                        style="width: 50%; float: left"
                                    >
                                        <h4
                                            style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            {{ reportName }} Report
                                        </h4>
                                        <!-- <h5
                                            v-if="
                                                fields.report_type ===
                                                'order_details'
                                            "
                                            style="text-align: center"
                                        >
                                            Total Order
                                            <b>: {{ getData.total_order }}</b>
                                        </h5> -->
                                    </div>
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    >
                                        <div
                                            class="col-sm-12 mb-3 hidden-print"
                                            v-if="
                                                fields.report_type ===
                                                    'style_details' ||
                                                fields.report_type ===
                                                    'production_status' ||
                                                fields.report_type ===
                                                    'order_details' ||
                                                fields.report_type ===
                                                    'shipment_schedule'
                                            "
                                        >
                                            <div
                                                class="icon-input hidden-print"
                                            v-if="showDetails">
                                                <input
                                                    class="form-control float-right hidden-print"
                                                    style="width: 250px"
                                                    type="text"
                                                    v-model="searchValue"
                                                    @input="
                                                        setSearchBoxTextToUrlParam
                                                    "
                                                />
                                                <i
                                                    class="fa fa-search hidden-print"
                                                ></i>
                                            </div>

                                            <!-- <input type="text" v-model="searchValue" @input="setSearchBoxTextToUrlParam" class="form-control float-right" style="width:250px;" /> -->
                                        </div>
                                    </div>
                                    <div
                                        class="col-md-12"
                                        v-if="
                                            fields.report_type ===
                                            'shipment_schedule'
                                        "
                                    >
                                        <div class="row">
                                            <div class="col-md-4 text-left">
                                                <b>Unit: </b>
                                                <b v-if="getData.unit">{{
                                                    getData.unit
                                                }}</b>
                                                <b v-else>ALL Unit</b>
                                            </div>
                                            <div
                                                v-if="
                                                    getData.input.date_type ===
                                                    'month'
                                                "
                                                class="col-md-4 text-center"
                                            >
                                                <b>Month: </b
                                                ><b v-if="getData.month">{{
                                                    getData.month
                                                }}</b
                                                ><b v-else>ALL Month</b>
                                            </div>
                                            <div
                                                v-else
                                                class="col-md-4 text-center"
                                            >
                                                <template
                                                    v-if="
                                                        getData.input
                                                            .from_date &&
                                                        getData.input.to_date
                                                    "
                                                >
                                                    <b>From: </b
                                                    ><b
                                                        v-if="
                                                            getData.input
                                                                .from_date
                                                        "
                                                        >{{
                                                            getData.input
                                                                .from_date
                                                        }}
                                                        , </b
                                                    ><b v-else>
                                                        &nbsp;&nbsp;&nbsp;&nbsp;,
                                                    </b>
                                                    <b>To: </b
                                                    ><b
                                                        v-if="
                                                            getData.input
                                                                .to_date
                                                        "
                                                        >{{
                                                            getData.input
                                                                .to_date
                                                        }}</b
                                                    ><b v-else
                                                        >&nbsp;&nbsp;&nbsp;&nbsp;</b
                                                    >
                                                </template>
                                            </div>
                                            <div
                                                v-if="
                                                    getData.input.date_type ===
                                                    'month'
                                                "
                                                class="col-md-4 text-right"
                                            >
                                                <b>Year: </b
                                                ><b v-if="getData.year">{{
                                                    getData.year
                                                }}</b
                                                ><b v-else>ALL</b>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="col-md-12"
                                        v-if="
                                            fields.report_type ===
                                                'order_details' ||
                                            fields.report_type ===
                                                'order_consumption_monitoring' ||
                                            fields.report_type ===
                                                'shipment_schedule' ||
                                            fields.report_type ===
                                                'style_details'
                                        "
                                    >
                                        <table class="table table-borderless" v-if="fields.report_type !== 'order_consumption_monitoring'"
                                            <tr>
                                                <td style="text-align: left" v-if="
                                                        fields.report_type ===
                                                        'order_details' || fields.report_type === 'order_consumption_monitoring'
                                                    ">
                                                    <b>Total Order Qty: </b> {{ numberFormat(getData.total_order,0) }}
                                                </td>
                                                <td style="text-align: left" v-if="
                                                        fields.report_type ===
                                                        'shipment_schedule'
                                                    ">
                                                    <b>Total PO Qty: </b> {{ numberFormat(getData.total_po_qty,0) }}
                                                </td>
                                                <td :style="
                                                        fields.report_type ===
                                                        'style_details'
                                                            ? 'text-align: left;'
                                                            : 'text-align: center;'
                                                    ">
                                                     <template v-if="fields.report_type  !== 'order_consumption_monitoring'">
                                                    <b>Total CM: </b> {{
                                                        getData.total_cm > 0
                                                            ? numberFormat(
                                                                  getData.total_cm
                                                              )
                                                            : "0"
                                                    }}</template>
                                                </td>
                                                <td style="text-align: center">
                                                    <template v-if="fields.report_type  !== 'order_consumption_monitoring'">
                                                        <b>Total Wash: </b> {{
                                                        getData.total_wash > 0
                                                            ? numberFormat(
                                                                  getData.total_wash
                                                              )
                                                            : "0"
                                                    }}
                                                    </template>

                                                </td>
                                                <td style="text-align: right">
                                                    <template v-if="fields.report_type  !== 'order_consumption_monitoring'">
                                                    <b>Total Fob: </b>{{getData.total_fob > 0 ? numberFormat(getData.total_fob): "0"
                                                    }}
                                                    </template>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="report-section-fixed" v-on:scroll="onScroll" id="areaSection">
                                <template v-if="!showDetails && fields.report_type === 'order_details'">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr class="sticky-head text-center">
                                                <th class="bg-primary text-white" rowspan="2">Buyer</th>
                                                <th class="bg-primary text-white" rowspan="2">Total Style</th>
                                                <th class="bg-primary text-white" rowspan="2">Product Type</th>
                                                <th class="bg-primary text-white" colspan="2">Order</th>
                                                <th class="bg-primary text-white" rowspan="2">Avg SMV</th>
                                                <th class="bg-primary text-white" rowspan="2">Avg EPM</th>
                                                <th class="bg-primary text-white" rowspan="2">CM</th>
                                                <th class="bg-primary text-white" rowspan="2">Total CM</th>
                                                <th class="bg-primary text-white" rowspan="2">Wash CM</th>
                                                <th class="bg-primary text-white" rowspan="2">Total Wash CM</th>
                                                <th class="bg-primary text-white" rowspan="2">Total FOB</th>
                                                <th class="bg-primary text-white" rowspan="2">Total FOB Value</th>
                                            </tr>
                                            <tr class="sticky-head2 text-center">
                                                <th class="bg-primary text-white">Order Qty</th>
                                                <th class="bg-primary text-white">SAH</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(orderDetailsSummary).length > 0">
                                                <template v-for="(unit,u) in Object.values(orderDetailsSummary)">
                                                    <tr :key="u" style="background:#e7ffdd;">
                                                        <td><b>{{unit.name}}</b></td>
                                                        <td class="text-center"><b>{{unit.total_style}}</b></td>
                                                        <td></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.order_qty,0) }}</b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.sah,0) }}</b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.avg_smv,2) }}</b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.avg_epm,4) }}</b></td>
                                                        <td class="text-right"><b></b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.total_cm,4) }}</b></td>
                                                        <td class="text-right"><b></b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.total_wash_cm,2) }}</b></td>
                                                        <td class="text-right"><b></b></td>
                                                        <td class="text-right"><b>{{ numberFormat(unit.total_fob,2) }}</b></td>
                                                    </tr>
                                                    <template v-for="(buyer,b) in Object.values(unit.buyers)">
                                                        <tr v-for="(product,p) in Object.values(buyer.product_types)" :key="u+'_'+b+'_'+p">
                                                            <td style="vertical-align:top;" class="text-center">{{ buyer.name }}</td>
                                                            <td style="vertical-align:top;" class="text-center">{{ buyer.total_style }}</td>
                                                            <td class="text-center">{{ product.name }}</td>
                                                            <td class="text-right">{{ numberFormat(product.order_qty,0) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.sah,0) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.avg_smv,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.avg_epm,4) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.cm,4) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.total_cm,4) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.wash_cm,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.total_wash_cm,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.fob,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(product.total_fob,2) }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </template>
                                <template v-if="fields.report_type === 'order_consumption_monitoring'">
                                    <table class="table table-bordered table-hover table-head example-test table-sm"
                                        style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0 !important;
                                            font-size: 12px;
                                            text-align: left;
                                        " border="1" id="example">
                                        <thead>
                                            <tr class="capitalize cursor-pointer text-center bg-primary text-white">
                                                <th class="bg-primary text-white" colspan="6" style="text-align: center;">Order Details</th>
                                                <th class="bg-primary text-white" colspan="4" style="text-align: center;">Booking</th>
                                                <th class="bg-primary text-white" colspan="4" style="text-align: center;">CAD</th>
                                                <th class="bg-primary text-white" colspan="9" style="text-align: center;">Store</th>
                                                <th class="bg-primary text-white" colspan="3" style="text-align: center;">Achieve</th>
                                            </tr>

                                            <tr class="">
                                                <th v-for="(col, key) in columnSequence" :key="key" class="capitalize cursor-pointer text-center bg-primary text-white">
                                                    <div style="white-space:nowrap; text-wrap: nowrap; display:flex; padding: 5px 10px;" :style="col.name=='color_name'?'width:100px;':''">
                                                        {{ columnNameNoSpace(col) }} &nbsp;

                                                    </div>

                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template>
                                                <template v-for="(buyer, bkey) in sortedData">
                                                    <tr :key="bkey+'_buyer_'" style="background:#e7ffdd;font-size:11px;" class="sticky-head2">
                                                        <td :colspan="columnSequence.length"><b>{{buyer[0]?.buyer}}</b></td>
                                                    </tr>
                                                    <template v-for="(d,key) in buyer">
                                                        <tr :key="bkey+'_'+key" class="text-center">
                                                            <td nowrap :rowspan="d.clr_length"><a @click="orderHistory(d)" style="cursor: pointer" class="text-success">{{ d.order_no }}</a></td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.style }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.gmt_qty }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.c_cons }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.order_req_qty }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.ex_fty }}</td>

                                                            <td nowrap :rowspan="d.clr_length">{{ d.b_qty }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.b_cons }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.f_qty }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.width }}</td>

                                                            <td nowrap :rowspan="d.clr_length">{{ d.bulk_cons }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.req_qty }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.act_width }}</td>
                                                            <td nowrap :rowspan="d.clr_length">{{ d.marker_type }}</td>
                                                            <template v-if="d.clr_length == 1" v-for="dr in d.clr_data">
                                                                <td nowrap class="text-left">{{ dr.clr_name }}</td>
                                                                <td nowrap>{{ dr.clr_qty }}</td>
                                                                <td nowrap>{{ dr.recv_qty }}</td>
                                                                <td nowrap>{{ dr.issue_req_qty }}</td>
                                                                <td nowrap>{{ dr.iss_cons }}</td>
                                                                <td nowrap>{{ dr.iss_qty }}</td>
                                                                <td nowrap>{{ dr.return }}</td>
                                                                <td nowrap>{{ dr.balance }}</td>
                                                                <td nowrap>
                                                                    <span class="badge " :class="dr.cut_complete == 'Closed'?'badge-danger':dr.cut_complete == 'Running'?'badge-primary':'badge-warning'">{{ dr.cut_complete }}</span>
                                                                </td>

                                                                <td nowrap>{{ dr.achieve_cons }}</td>
                                                                <td nowrap>{{ dr.fab_req_qty }}</td>
                                                                <td nowrap>
                                                                    <span :class="dr.achieve_saved_access <= 0?'text-success':'text-red'">
                                                                        {{ Math.abs(dr.achieve_saved_access) }}
                                                                    </span>
                                                                </td>
                                                            </template>
                                                        </tr>
                                                        <tr v-if="d.clr_length > 1" v-for="dr in d.clr_data" class="text-center">
                                                            <td nowrap class="text-left">{{ dr.clr_name }}</td>
                                                            <td nowrap>{{ dr.clr_qty }}</td>
                                                            <td nowrap>{{ dr.recv_qty }}</td>
                                                            <td nowrap>{{ dr.issue_req_qty }}</td>
                                                            <td nowrap>{{ dr.iss_cons }}</td>
                                                            <td nowrap>{{ dr.iss_qty }}</td>
                                                            <td nowrap>{{ dr.return }}</td>
                                                            <td nowrap>{{ dr.balance }}</td>
                                                            <td nowrap>
                                                                <span class="badge " :class="dr.cut_complete == 'Closed'?'badge-danger':dr.cut_complete == 'Running'?'badge-primary':'badge-warning'">{{ dr.cut_complete }}</span>
                                                            </td>

                                                            <td nowrap>{{ dr.achieve_cons }}</td>
                                                            <td nowrap>{{ dr.fab_req_qty }}</td>
                                                            <td nowrap>
                                                                <span :class="dr.achieve_saved_access <= 0?'text-success':'text-red'">
                                                                    {{ Math.abs(dr.achieve_saved_access) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="bkey+'_buyer_total'">
                                                        <td v-for="(col, key2) in columnSequence" style="white-space:nowrap;" :key="bkey+'_buyer_total_footer_'+key2" :style="numeric_columns.includes(col.name) ? 'text-align:right;' : (center_columns.includes(col.name) ? 'text-align:center;' : 'text-align:left;') ">

                                                            <p style="font-size:11px;" v-if="col.name === 'order_no'"><b>{{buyer[0]?.buyer}} Total</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'order_qty'"><b>{{numberFormat(buyer.reduce((total,{order_qty}) => parseFloat(total) + parseFloat(order_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'cm'"><b>{{numberFormat(buyer.reduce((total,{cm}) => parseFloat(total) + parseFloat(cm||0),0),2)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'wash_cm'"><b>{{numberFormat(buyer.reduce((total,{wash_cm}) => parseFloat(total) + parseFloat((wash_cm === 'N/A' ? 0 : wash_cm)||0),0),2)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'total_fob'"><b>{{numberFormat(buyer.reduce((total,{total_fob}) => parseFloat(total) + parseFloat(total_fob||0),0),2)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'recv_qty'"><b>{{numberFormat(buyer.reduce((total,{recv_qty}) => parseFloat(total) + parseFloat(recv_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'f_qty'"><b>{{numberFormat(buyer.reduce((total,{f_qty}) => parseFloat(total) + parseFloat(f_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'iss_qty'"><b>{{numberFormat(buyer.reduce((total,{iss_qty}) => parseFloat(total) + parseFloat(iss_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'req_qty'"><b>{{numberFormat(buyer.reduce((total,{req_qty}) => parseFloat(total) + parseFloat(req_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'return'"><b>{{numberFormat(buyer.reduce((total,item) => parseFloat(total) + parseFloat(item.return||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'balance'"><b>{{numberFormat(buyer.reduce((total,{balance}) => parseFloat(total) + parseFloat(balance||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else></p>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>

                                            <tr v-if="resultData.length === 0">
                                                <td
                                                    :colspan="fields.columns.length"
                                                >
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </template>
                                <template v-else>
                                    <table
                                        class="table table-bordered table-hover table-head example-test table-sm"
                                        style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0 !important;
                                            font-size: 12px;
                                            text-align: left;
                                        " border="1" id="example">
                                        <thead>
                                            <!-- <tr v-if="fields.report_type === 'order_consumption_monitoring'" class="capitalize cursor-pointer text-center bg-primary text-white">
                                                <th class="bg-primary text-white" colspan="6" style="text-align: center;">Order Details</th>
                                                <th class="bg-primary text-white" colspan="4" style="text-align: center;">Booking</th>
                                                <th class="bg-primary text-white" colspan="4" style="text-align: center;">CAD</th>
                                                <th class="bg-primary text-white" colspan="7" style="text-align: center;">Store</th>
                                                <th class="bg-primary text-white" colspan="3" style="text-align: center;">Achieve</th>
                                            </tr> -->

                                            <tr class="">
                                                <th v-for="(col, key) in columnSequence" :key="key" class="capitalize cursor-pointer text-center bg-primary text-white" @click="sortBy(col.name)">
                                                    <div style="white-space:nowrap; text-wrap: nowrap; display:flex; padding: 5px 10px;">
                                                        {{ columnNameNoSpace(col) }} &nbsp;
                                                        <span class="dataTables_filter"  v-if="fields.report_type !== 'order_details' && fields.report_type !== 'order_consumption_monitoring'">
                                                        <i
                                                            :class="
                                                                sort.field ===
                                                                    col.name &&
                                                                sort.desc
                                                                    ? 'las la-sort-amount-down'
                                                                    : 'las la-sort-amount-up'
                                                            "
                                                        ></i>
                                                        </span>
                                                    </div>

                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <template  v-if="fields.report_type === 'order_details' || fields.report_type ===
                                                'order_consumption_monitoring'">
                                                <template v-for="(buyer, bkey) in sortedData">
                                                    <tr :key="bkey+'_buyer_'" style="background:#e7ffdd;font-size:11px;" class="sticky-head2"><td :colspan="columnSequence.length"><b>{{buyer[0]?.buyer}}</b></td></tr>
                                                    <template v-for="(d,key) in buyer">
                                                        <tr :key="bkey+'_'+key">
                                                            <td v-for="(col, key2) in columnSequence" :key="bkey+'_'+key+'_'+key2" style="white-space: nowrap;" :style="numeric_columns.includes(col.name) ? 'text-align:right;' : (center_columns.includes(col.name) ? 'text-align:center;' : 'text-align:left;') ">
                                                                <p v-if="col.name === 'wash_type'" @click="washTypeData(d)" style="cursor: pointer;font-size:11px;" class="text-success">{{ d[col.name] }}</p>
                                                                <p v-else-if="col.name === 'order_no'" @click="orderHistory(d)" style="cursor: pointer;font-size:11px;" class="text-success">{{ d[col.name] }}</p>
                                                                <p v-else-if="col.name === 'saved_access'" :class="parseFloat(d[col.name]||0) >= 0 ? 'text-success' : 'text-danger'">
                                                                    {{ d[col.name] }}
                                                                </p>
                                                                <p v-else-if="col.name === 'return'" :class="parseFloat(d[col.name]||0) >= 0 ? 'text-dark' : 'text-danger'">
                                                                    <template v-if="parseFloat(d.return_diff) > 0">
                                                                        <span style="float: left;margin-right:20px;" class="text-danger">{{ d.return_diff }}</span>
                                                                        <span style="float:right;">{{ d.return }}</span>
                                                                    </template>
                                                                    <template v-else>
                                                                        <!-- {{ d.return || d.act_return_qty }} -->
                                                                          {{ d.return }}
                                                                    </template>
                                                                </p>
                                                                <p v-else-if="col.name === 'bulk_cons'" :class="parseFloat(d[col.name]||0) > parseFloat(d['pi_cons']||0) ? 'text-danger' : ''">
                                                                    {{ d[col.name] }}
                                                                </p>
                                                                <p v-else-if="col.name === 'iss_qty'">
                                                                    <a v-if="d.iss_qty > 0" @click="onClickIssueHistory(d)" class="text-success" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Issue History">
                                                                        {{ d.iss_qty }}
                                                                    </a>
                                                                    <a v-else> 0 </a>
                                                                </p>
                                                                <p v-else-if="col.name === 'achieve_cons'">
                                                                    <a v-if="parseFloat(d.achieve_cons) > 0" @click="onClickAchieveConsHistory(d)" class="text-success" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Achieve Consumption History">
                                                                        {{ d.achieve_cons }}
                                                                    </a>
                                                                    <a v-else> 0 </a>
                                                                </p>
                                                                <p style="font-size:11px;" v-else>{{ d[col.name] }}</p>
                                                            </td>
                                                            <td class="d-none hidden_button"  v-html="d['button']"></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="bkey+'_buyer_total'">
                                                        <td v-for="(col, key2) in columnSequence" style="white-space:nowrap;" :key="bkey+'_buyer_total_footer_'+key2" :style="numeric_columns.includes(col.name) ? 'text-align:right;' : (center_columns.includes(col.name) ? 'text-align:center;' : 'text-align:left;') ">

                                                            <p style="font-size:11px;" v-if="col.name === 'order_no'"><b>{{buyer[0]?.buyer}} Total</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'order_qty'"><b>{{numberFormat(buyer.reduce((total,{order_qty}) => parseFloat(total) + parseFloat(order_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'cm'"><b>{{numberFormat(buyer.reduce((total,{cm}) => parseFloat(total) + parseFloat(cm||0),0),2)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'wash_cm'"><b>{{numberFormat(buyer.reduce((total,{wash_cm}) => parseFloat(total) + parseFloat((wash_cm === 'N/A' ? 0 : wash_cm)||0),0),2)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'total_fob'"><b>{{numberFormat(buyer.reduce((total,{total_fob}) => parseFloat(total) + parseFloat(total_fob||0),0),2)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'recv_qty'"><b>{{numberFormat(buyer.reduce((total,{recv_qty}) => parseFloat(total) + parseFloat(recv_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'f_qty'"><b>{{numberFormat(buyer.reduce((total,{f_qty}) => parseFloat(total) + parseFloat(f_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'iss_qty'"><b>{{numberFormat(buyer.reduce((total,{iss_qty}) => parseFloat(total) + parseFloat(iss_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'req_qty'"><b>{{numberFormat(buyer.reduce((total,{req_qty}) => parseFloat(total) + parseFloat(req_qty||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'return'"><b>{{numberFormat(buyer.reduce((total,item) => parseFloat(total) + parseFloat(item.return||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else-if="col.name === 'balance'"><b>{{numberFormat(buyer.reduce((total,{balance}) => parseFloat(total) + parseFloat(balance||0),0),0)}}</b></p>
                                                            <p style="font-size:11px;" v-else></p>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>

                                            <template v-else-if="fields.production">
                                                <template v-for="(data) in sortedData">
                                                    <template v-for="(d, key) in data">
                                                        <tr :key="key">
                                                            <td nowrap v-for="(
                                                                col, key2
                                                            ) in columnSequence" :key="key2">

                                                                <template>
                                                                    <a v-if="col.name === 'pi_no'" target="_blank" style="white-space:nowrap; text-wrap: nowrap; display:flex;cursor: pointer;" class="text-success" :href="base_url+'/merch/proforma_invoice/pi_report/'+d.pi_id">
                                                                        {{ d[col.name] }}
                                                                    </a>
                                                                    <a v-else-if="col.name === 'booking_no'" target="_blank" style="white-space:nowrap; text-wrap: nowrap; display:flex;cursor: pointer;" class="text-success" :href="base_url+'/merch/order_po_booking/booking_report/'+d.booking_no">
                                                                        {{ d[col.name] }}
                                                                    </a>
                                                                    <a v-else-if="col.name === 'order_code'" target="_blank" style="cursor: pointer" class="text-success" :href="base_url+'/merch/orders/costingView/'+d.order_id+'/view'">
                                                                        {{ d[col.name] }}
                                                                    </a>
                                                                    <p v-else-if="col.name === 'pi_date' || col.name === 'stl_no'" style="white-space:nowrap; text-wrap: nowrap; display:flex;">
                                                                        {{ d[col.name] }}
                                                                    </p>
                                                                    <a v-else-if="col.name === 'supplier'" class="text-black" data-toggle="tooltip" data-placement="top" title="" :data-original-title="d.supplier_full" style="white-space:nowrap; text-wrap: nowrap; display:flex;">
                                                                        {{ d[col.name] }}
                                                                    </a>

                                                                    <p v-else>
                                                                        {{ d[col.name] }}
                                                                    </p>
                                                                </template>

                                                            </td>
                                                            <td class="d-none hidden_button" v-if="
                                                                    fields.report_type ===
                                                                        'order_details' ||
                                                                    fields.report_type ===
                                                                        'shipment_schedule' ||
                                                                    fields.report_type ===
                                                                        'style_details'
                                                                " v-html="d['button']">

                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <template v-for="(d, key) in sortedData">
                                                    <tr :key="key">
                                                        <td nowrap v-for="(
                                                            col, key2
                                                        ) in columnSequence" :key="key2">
                                                            <template v-if="
                                                                fields.report_type ===
                                                                    'order_details' ||
                                                                fields.report_type ===
                                                                    'shipment_schedule' ||
                                                                fields.report_type ===
                                                                    'style_details'
                                                            ">
                                                                <p v-if="
                                                                    col.name ===
                                                                    'wash_type'
                                                                " @click="washTypeData(d)" style="cursor: pointer"
                                                                    class="text-success">
                                                                    {{ d[col.name] }}
                                                                </p>
                                                                <p v-else-if="col.name === 'order_no'" @click="orderHistory(d)"
                                                                    style="cursor: pointer" class="text-success">
                                                                    {{ d[col.name] }}
                                                                </p>
                                                                <p v-else>
                                                                    {{ d[col.name] }}
                                                                </p>

                                                            </template>
                                                            <template v-else>
                                                                <a v-if="col.name === 'pi_no'" target="_blank" style="white-space:nowrap; text-wrap: nowrap; display:flex;cursor: pointer;" class="text-success" :href="base_url+'/merch/proforma_invoice/pi_report/'+d.pi_id">
                                                                    {{ d[col.name] }}
                                                                </a>
                                                                <a v-else-if="col.name === 'booking_no'" target="_blank" style="white-space:nowrap; text-wrap: nowrap; display:flex;cursor: pointer;" class="text-success" :href="base_url+'/merch/order_po_booking/booking_report/'+d.booking_no">
                                                                    {{ d[col.name] }}
                                                                </a>
                                                                <a v-else-if="col.name === 'order_code'" target="_blank" style="cursor: pointer" class="text-success" :href="base_url+'/merch/orders/costingView/'+d.order_id+'/view'">
                                                                    {{ d[col.name] }}
                                                                </a>
                                                                <p v-else-if="col.name === 'pi_date' || col.name === 'stl_no'" style="white-space:nowrap; text-wrap: nowrap; display:flex;">
                                                                    {{ d[col.name] }}
                                                                </p>
                                                                <a v-else-if="col.name === 'supplier'" class="text-black" data-toggle="tooltip" data-placement="top" title="" :data-original-title="d.supplier_full" style="white-space:nowrap; text-wrap: nowrap; display:flex;">
                                                                    {{ d[col.name] }}
                                                                </a>

                                                                <p v-else>
                                                                    {{ d[col.name] }}
                                                                </p>
                                                            </template>

                                                        </td>
                                                        <td class="d-none hidden_button" v-if="
                                                                fields.report_type ===
                                                                    'order_details' ||
                                                                fields.report_type ===
                                                                    'shipment_schedule' ||
                                                                fields.report_type ===
                                                                    'style_details'
                                                            " v-html="d['button']">
                                                            <!-- <template v-if="fields.report_type ==='style_details'" v-html="d['button']">
                                                            {{d['button']}}
                                                        </template> -->
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr v-if="resultData.length === 0">
                                                <td
                                                    :colspan="fields.columns.length"
                                                >
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dropdown-menu text-left" id="dialog-box" style="position: absolute; transform: translate3d(-24px, 25px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start"></div>

        <div
            id="splTrack-modal"
            v-if="washTypeModal"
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
                            {{ washTypeModalTitle }}
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px">
                            <div class="container">
                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr
                                            v-for="(wash, i) in washType"
                                            :key="i"
                                        >
                                            <td>{{ wash.name }}</td>
                                            <td>
                                                <ol
                                                    style="
                                                        margin: 0;
                                                        padding: 0 15px;
                                                    "
                                                >
                                                    <li
                                                        v-for="(
                                                            w, k
                                                        ) in wash.types"
                                                        :key="k"
                                                    >
                                                        {{ w }}
                                                    </li>
                                                </ol>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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
                                @click="washTypeModal = false"
                            >
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Dynamic Report Builder-->

        <div  class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp; </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result" id="content-result">

                    </div>
                </div>
                </div>
            </div>
        </div>
        <div  class="modal right fade" id="right_modal_child" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title-child text-center" id="modal-title-right">&nbsp; PO List</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result" id="content-result-child">

                    </div>
                </div>
                </div>
            </div>
        </div>
        <!-- issue details modal -->
        <div class="modal fade apps-modal" id="issueModal" tabindex="-1" role="dialog" aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" style="z-index: 5555;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 70%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-left">
                            Issue History
                        </h4>
                    </div>
                    <div class="modal-body-content" id="printId">
                        <div class="row1">
                            <div class="col">
                                <div v-if="issue_modal.loader">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else class="panel panel-info">
                                    <div class="panel-body p-0">
                                        <table class="table table-striped table-bordered">
                                          <thead class="table-dark">
                                             <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Order&nbsp;No</th>
                                                <th scope="col">Item</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Actual&nbsp;Cons.</th>
                                                <th scope="col">Req.&nbsp;Qty</th>
                                                <th scope="col">Issue Inventory</th>
                                                <th scope="col">Issue Stock</th>
                                                <th scope="col">&nbsp;&nbsp;Issue&nbsp;Date&nbsp;&nbsp;</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                            <template v-for="(lists,key) in issue_modal.info">
                                                <tr class="sticky-top" style="top:50px;height: 35px; z-index: 0;">
                                                    <th scope="col" colspan="9" style="background-color: #c6e0f5;">
                                                        {{ key }}
                                                    </th>
                                                </tr>
                                                <tr v-for="(d,j) in lists">
                                                    <td>{{ ++j }}</td>
                                                    <td>{{ d.order_no }}</td>
                                                    <td>{{ d.item_name }}</td>
                                                    <td>{{ d.description }}</td>
                                                    <td>{{ d.approved_consumption }}</td>
                                                    <td>{{ d.req_qty }}</td>
                                                    <td>{{ d.qty }}</td>
                                                    <td>{{ d.stock }}</td>
                                                    <td>{{ d.issue_date }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="6"><h4 class="text-center">Total</h4></td>
                                                    <td colspan="2"><h4 class="text-center">{{ issue_modal.qty }}</h4></td>
                                                    <td></td>
                                                </tr>
                                            </template>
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
        <!-- Achieve Consumption details modal -->
        <div class="modal fade apps-modal" id="achieveModal" tabindex="-1" role="dialog" aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 70%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-left">
                            Achieve Consumption History
                        </h4>
                    </div>
                    <div class="modal-body-content" id="printId">
                        <div class="row1">
                            <div class="col">
                                <div class="panel panel-info">
                                    <div class="panel-body p-0">
                                        <table class="table table-sm table-bordered">
                                          <thead>
                                             <tr>
                                                <th scope=" bg-primary">SL</th>
                                                <th scope=" bg-primary">Order No</th>
                                                <th scope=" bg-primary">Color</th>
                                                <th scope=" bg-primary">Order Qty</th>
                                                <th scope=" bg-primary">Width</th>
                                                <th scope=" bg-primary">Bulk Cons.</th>
                                                <th scope=" bg-primary">Fabric Rcv. Qty (Yds)</th>
                                                <th scope=" bg-primary">Bulk Cons. (Net)</th>
                                                <th scope=" bg-primary">Wastage Cons.</th>
                                                <th scope=" bg-primary">Achieve Cons.</th>
                                                <th scope=" bg-primary">Fabric Req. Qty (Yds)</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                            <tr v-for="(d,j) in Object.values(achieve_consumption_data)">
                                                    <td class="text-center">{{ j+1 }}</td>
                                                    <td class="text-center">{{ d.order_code }}</td>
                                                    <td class="text-center">{{ d.clr_name }}</td>
                                                    <td class="text-center">{{ d.clr_qty }}</td>
                                                    <td class="text-center">{{ d.width }}</td>
                                                    <td class="text-center">{{ d.bulk_consumption }}</td>
                                                    <td class="text-center">{{ d.fabric_rcv_qty }}</td>
                                                    <td class="text-center">{{ d.net_consumption }}</td>
                                                    <td class="text-center">{{ d.wastage_consumption }}</td>
                                                    <td class="text-center">{{ d.achieve_consumption}}</td>
                                                    <td class="text-center">{{ d.fabric_req_qty }}</td>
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
        <TrafficLightModal
            v-if="trafficLightModal"
            :tnaData="tnaData"
            :tnaReportType="tnaReportType"
            @tnaAction="tnaAction"
            @hideModal="trafficLightModal = false"
        ></TrafficLightModal>
        <TnaFormModal
            v-if="TnaActionFormModal"
            :tnaActionData="tnaActionData"
            @hideModal="TnaActionFormModal = false"
        ></TnaFormModal>
        <OrderDetailsModal
            v-if="orderDetailsModal"
            :serach_params="order_details_search_params"
            @hideModal="orderDetailsModal = false"
        />
        <ReservationModal
            v-if="reservationModal"
            :params="reservation_search_params"
            @hideModal="reservationModal = false"
        />
        <InvoicePOList
            v-if="invoicePoModal"
            :item="invoice_data"
            @hideModal="invoicePoModal = false"
        />
        <OrderSummaryModal
            v-if="orderSummaryFlag"
            :item="invoice_data"
            @hideModal="orderSummaryFlag = false"
        />

    </div>
</template>
<script>
// $(document).ready(function() {

// });
 $(document).on('contextmenu', '#example tr', function (event) {
    return false;
});

$(document).on('click', 'body', function (event) {
    if(event.target.id !== 'dialog-box'){
        $("#dialog-box").removeClass('show')
    }
});

$(document).on('contextmenu', '#example tr', function (e) {

// // Get the rows id value
let htmldata = $(this).find('.hidden_button').html();
// var id = $(this).parents('tr').attr('id');
// var id = $(this).attr('id');
// e.pageX+=5;
// e.pageY+=10;
// var pos = { my: "left top", at: "left bottom", of: e }

// $("#dialog").dialog("option", "position",pos).dialog("open");
$("#dialog-box").html(htmldata);
// $("#dialog-box").toggleClass('show').position({ my: "left top", at: "left bottom", of: e});

$("#dialog-box").css({"left":e.pageX, 'top':e.pageY-160});
$("#dialog-box").toggleClass('show');
return false;
});
$(document).on('click', '.style-order', function() {

    var id = $(this).data('stlid');
    var stlno = $(this).data('stlno');
      $('#right_modal_item').modal('show');
      $('#modal-title-right').html(stlno+' Order List');
      $("#right_modal_item #content-result").html(loaderContent);
      $.ajax({
          type: "GET",
          url: window.location.origin+"/merch/style/style-wise-order-list/"+id,
          success: function(response)
          {
            if(response !== 'error'){
              $('#right_modal_item #content-result').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_item')
              });
            }else{
              $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
});

$(document).on('click', '.add-new-child', function() {
    var id = $(this).data('orderid');

    let  url = window.location.origin+'/merch/orders/order-wise-po-list/'+id;

    if(url !== ''){
      $('#right_modal_child').modal('show');
      $('#modal-title-right-child').html('PO List');
      $("#right_modal_child #content-result-child").html(loaderContent);
      $.ajax({
          type: "GET",
          url: url,
          success: function(response)
          {
            if(response !== 'error'){
              $('#right_modal_child #content-result-child').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_child')
              });
            }else{
              $('#right_modal_child #content-result-child').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});

$(document).on('click', '.order-new', function() {
    let type = $(this).data('type');

    var url = '';
    var id = $(this).data('orderid');
    if(type === 'Order View'){
      url = '/merch/orders/'+id;
    }else if(type === 'PO List'){
      url = '/merch/orders/order-wise-po-list/'+id;
    }else if(type === 'Booking Report'){
      url = '/merch/orders/order-wise-booking-list/'+id;
    }
    if(url !== ''){
      $('#right_modal_item').modal('show');
      $('#modal-title-right').html(type);
      $("#right_modal_item #content-result").html(loaderContent);
      $.ajax({
          type: "GET",
          data: { view_type: type },
          url: window.location.origin+url,
          success: function(response)
          {
            // console.log(response);
            if(response !== 'error'){
              $('#right_modal_item #content-result').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_item')
              });
            }else{
              $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});
import moment from "moment";
import TrafficLightModal from "./TrafficLightModal.vue";
import TnaFormModal from "./TnaFormModal.vue";
import OrderDetailsModal from "./OrderDetailsModal.vue";
import ReservationModal from "./ReservationModal.vue";
import OrderMonitoringReport from "./OrderMonitoringReport.vue";
import BomMonitoringDetailReport from "./BomMonitoringDetailReport.vue";
import MaterialTransaction from "./MaterialTransaction.vue";
import PlanningReport from "./PlanningReport.vue";
import OrderToShipReport from "./OrderToShipReport.vue";
import InvoicePOList from "./InvoicePOList.vue";
import OrderSummaryModal from "./OrderSummaryModal.vue";
import StyleReconciliations from "./StyleReconciliation.vue";
// import PIDetails from "./PIDetails.vue";

// import ContextMenu from '../../ContextMenu/ContextMenu.vue';
// import ContextMenuItem from '../../ContextMenu/ContextMenuItem';
export default {
    name: "filterReport",
    components: {
        TrafficLightModal,
        TnaFormModal,
        OrderDetailsModal,
        ReservationModal,
        OrderMonitoringReport,
        BomMonitoringDetailReport,
        MaterialTransaction,
        PlanningReport,
        OrderToShipReport,
        InvoicePOList,
        OrderSummaryModal,
        StyleReconciliations,
        // PIDetails,
        // ContextMenu,
        // ContextMenuItem,
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            styleOrder: true,
            styleOrderData: "",
            availableColumnSection: false,
            trafficLightModal: false,
            tnaReportType: "",
            TnaActionFormModal: false,
            orderDetailsModal: false,
            reservationModal: false,
            washTypeModal: false,
            washTypeModalTitle: false,
            invoicePoModal: false,
            achieveConsumptionModal:false,
            achieve_consumption_data:[],
            invoice_data:{},
            tnaData: [],
            tnaActionData: [],
            tnaDetails: [],
            resultData: [],
            getData: [],
            getReportData: [],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            dataCount: 0,
            dataLimit: 100,
            clientHeight: 0,
            urldata: "",
            staticReports: [
                "po_cutting_sheet",
                "capacity_utilization",
                "load_vs_capacity",
                "order_po_details",
                "tna",
                "sample",
                "bom_monitoring",
                "bom_monitoring_detail_report",
                "raw_material_monitoring",
                "shipment_plan",
                "cutting_to_ship",
                "order_to_ship",
                "sales_turnover"
            ],
            order_details_search_params: {},
            reservation_search_params: {},
            washType: [],
            orderSummaryFlag:false,
            center_columns:['unit','order_no','file_no','sales_contract_no','month','year','buyer','brand','product_type','season','pcd_date','ex_factory_date',
            'wash_type','lsa_status','total_receive','iss_qty','b_qty','gmt_qty','b_cons','f_qty','bulk_cons','recv_qty','booking_width',
            'received_width','saved_access','balance','return','req_qty','order_req_qty','width','act_width','marker_type','fab_req_qty','achieve_saved_access'],
            numeric_columns:['order_qty','cm','wash_cm','total_fob','smv','sah','costing_cons','booking_cons','pi_cons','bulk_cons','iss_cons','c_cons','achieve_cons'],
            showDetails:false,
            showOrderPODetails:false,
            orderDetailsSummary:{},
            orderPODetailsSummary:{},
            issue_modal:{
                loader:false,
                info:[],
                qty:0,
            }
        };
    },
    props: ["attributes", "fields", "availcolumn"],

    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        sortedData: function () {
            let self = this;
            let field = self.sort.field;
            // if (field === "designation") {
            //   field = "grade_sequence";
            // } else if (field === "unit") {
            //   field = "unit_sequence";
            // } else if (field === "service_length") {
            //   field = "service_count";
            // }
            $(".app-loader").hide();
            this.$nextTick(() => {
                $('[data-toggle="tooltip"]').tooltip();
            });
            try {
                let resultArray = $.map(
                    self.resultData,
                    function (value, index) {
                        return [value];
                    }
                );
                // this.orderDetailsSummary = {};
                if (this.searchValue != "" && this.searchValue) {
                    if (this.fields.report_type === "style_details") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.brand
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.product_type
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.garment_type
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.season
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.wsh)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.fob)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.smv)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.year
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.gender
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                    if (this.fields.report_type === "production_status") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.unit
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.month
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.year
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.order_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style_description
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.po_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.ex_factory_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.po_quantity)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_cutting)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_sewing)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_wash_send)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_wash_receive)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_finishing)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_packing)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_ship)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                    if (this.fields.report_type === "order_details") {
                        const filteredData = {};

                        for (const buyer in resultArray) {
                            const orders = resultArray[buyer].filter(order => {
                                return Object.values(order).some(orderValue => String(orderValue).includes(this.searchValue));
                            });
                            if (orders.length > 0) {
                                filteredData[buyer] = orders;
                            }
                        }

                        resultArray = filteredData;

                        // for (const buyer in resultArray) {
                        //     this.orderDetailsSummary[buyer] = resultArray[buyer].reduce((acc, item) => {
                        //     const productType = item.product_type;

                        //     if (!acc[productType]) {
                        //         acc[productType] = { total_cm: 0, total_wash_cm: 0, months: new Set(), years: new Set() };
                        //     }

                        //     acc[productType].total_cm += parseFloat(item.cm);
                        //     acc[productType].total_wash_cm += parseFloat(item.wash_cm);
                        //     acc[productType].months.add(item.month);
                        //     acc[productType].years.add(item.year);

                        //     return acc;
                        //     }, {});

                        //     for (const productType in  this.orderDetailsSummary[buyer]) {
                        //      this.orderDetailsSummary[buyer][productType].months = Array.from( this.orderDetailsSummary[buyer][productType].months).join(', ');
                        //      this.orderDetailsSummary[buyer][productType].years = Array.from( this.orderDetailsSummary[buyer][productType].years).join(', ');
                        //     }
                        // }

                        // resultArray = resultArray.filter((item) => {
                        //     return (
                        //         item.unit
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.order_no
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.file_no
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.month
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.year
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.buyer
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.brand
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.style
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.season
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         JSON.stringify(item.order_qty)
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.pcd_date
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         item.ex_factory_date
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         JSON.stringify(item.smv)
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         JSON.stringify(item.cm)
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         JSON.stringify(item.wash_cm)
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         JSON.stringify(item.total_fob)
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             ) ||
                        //         JSON.stringify(item.sah)
                        //             ?.toLowerCase()
                        //             .includes(
                        //                 this.searchValue.toLowerCase().trim()
                        //             )
                        //     );
                        // });
                    }
                    if (this.fields.report_type === "order_consumption_monitoring") {
                        const filteredData = {};

                        for (const buyer in resultArray) {
                            const orders = resultArray[buyer].filter(order => {
                                return Object.values(order).some(orderValue => String(orderValue).includes(this.searchValue));
                            });
                            if (orders.length > 0) {
                                filteredData[buyer] = orders;
                            }
                        }

                        resultArray = filteredData;
                    }
                    if (this.fields.report_type === "shipment_schedule") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.unit
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.order_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer_style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.po_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.country
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.po_qty)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.color_name
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.color_qty
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.final_inspection_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.tod
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.wsh)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.fob)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.smv)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                }
                $(".app-loader").hide();
                if (this.fields.report_type === "order_details" || this.fields.report_type === "order_consumption_monitoring") {
                    return resultArray;
                }else{
                    return resultArray.sort((a, b) => {
                    let modifier = 1;
                    if (self.sort.desc) modifier = -1;
                    if (self.sort.format === "digit") {
                        if (self.sort.desc) {
                            return a[field] - b[field];
                        } else {
                            return b[field] - a[field];
                        }
                    } else {
                        if (a[field] < b[field]) return -1 * modifier;
                        if (a[field] > b[field]) return 1 * modifier;
                        return 0;
                    }
                });
                }

            } catch (error) {
                console.log(error);
            }
        },
        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
        // orderPODetailsSummaryData()
        // {
        //     this.orderPODetailsSummary = {};
        //     if(Object.values(this.resultData).length > 0)
        //     {

        //         const data =  Object.values(this.resultData);
        //         for (const buyer in data) {
        //             if(data[buyer].length > 0)
        //             {
        //                 const b_name = data[buyer][0].buyer;
        //                 const units = new Set();
        //                 const months = new Set();
        //                 const years = new Set();
        //                 const wash_type =  new Set();
        //                 let [total_order_qty,total_cm,total_wash_cm,total_fob,total_order,total_po_qty,total_po] = [0,0,0,0,0,0,0];

        //                 data[buyer].forEach(item => {
        //                         units.add(item.unit);
        //                         months.add(item.month);
        //                         years.add(item.year);
        //                         if(item.wash_type)
        //                         {
        //                             wash_type.add(item.wash_type);
        //                         }
        //                         total_order++;
        //                         total_cm += parseFloat(item.cm||0);
        //                         total_wash_cm += parseFloat(item.wsh_cm||0);
        //                         total_order_qty += parseFloat(item.order_qty);
        //                         total_fob += parseFloat(item.total_fob||0);
        //                         total_po_qty += parseFloat(item.total_po||0);
        //                         total_po += item.poList.length;


        //                     });

        //                     this.orderPODetailsSummary[b_name] = {
        //                         units: Array.from(units).join(', '),
        //                         total_order: data[buyer].length,
        //                         months: Array.from(months).join(', '),
        //                         years: Array.from(years).join(', '),
        //                         wash_type: Array.from(wash_type).join(', '),
        //                         total_order_qty,
        //                         total_cm,
        //                         total_wash_cm,
        //                         total_fob,
        //                         total_order,
        //                         total_po_qty,
        //                         total_po
        //                     };
        //             }
        //         }
        //     }
        //     return this.orderPODetailsSummary;
        // },
        // orderDetailsSummaryData()
        // {
        //     $(".app-loader").hide();
        //     this.orderDetailsSummary = {};
        //     const data = Object.values(this.resultData);
        //     const unitOrder = ["MBM", "CEIL", "AQL","GSL"];
        //     if(Object.values(this.resultData).length > 0)
        //     {
        //         for (const buyer in data) {
        //             if(data[buyer].length > 0)
        //             {
        //                 const b_name = data[buyer][0].buyer;
        //                 const units = new Set();
        //                 const styles = new Set();
        //                 // const months = new Set();
        //                 // const years = new Set();
        //                 const productTypes = {};

        //                 data[buyer].forEach(item => {
        //                         units.add(item.unit);
        //                         styles.add(item.style);
        //                         // months.add(item.month);
        //                         // years.add(item.year);

        //                         const productType = item.product_type;

        //                         if (!productTypes[productType]) {
        //                             productTypes[productType] = {
        //                                 name:'',
        //                                 total_qty:0,
        //                                 cm: 0,
        //                                 wash_cm: 0,
        //                                 fob:0,
        //                                 total_cm: 0,
        //                                 total_wash_cm: 0,
        //                                 total_fob:0,
        //                                 sah:0,
        //                                 smv:0,
        //                                 epm:0,
        //                                 // total_epm:0,
        //                                 count:0,
        //                                 // wash_type: new Set()
        //                             };
        //                         }

        //                         productTypes[productType].name            = productType;
        //                         productTypes[productType].total_qty       += parseFloat(item.order_qty);
        //                         productTypes[productType].cm              += parseFloat(item.cm);
        //                         productTypes[productType].wash_cm         += parseFloat(item.wash_cm);
        //                         productTypes[productType].fob             += parseFloat(item.total_fob);
        //                         productTypes[productType].total_cm        += parseFloat(item.total_order_cm);
        //                         productTypes[productType].total_wash_cm   += parseFloat(item.total_order_wash);
        //                         productTypes[productType].total_fob       += parseFloat(item.total_order_fob);
        //                         productTypes[productType].sah += parseFloat(item.sah||0);
        //                         productTypes[productType].smv += parseFloat(item.smv||0);
        //                         productTypes[productType].epm += parseFloat(item.epm||0);
        //                         // productTypes[productType].total_epm += parseFloat(item.epm||0);
        //                         // productTypes[productType].order_cpm += parseFloat(item.total_order_cpm||0);
        //                         productTypes[productType].count += 1;
        //                         // if(item.wash_type)
        //                         // {
        //                         //     productTypes[productType].wash_type.add(item.wash_type);
        //                         // }


        //                     });
        //                     for (const type in productTypes) {
        //                         // productTypes[type].wash_type = Array.from(productTypes[type].wash_type).join(', ');
        //                         productTypes[type].avg_smv = productTypes[type].smv / productTypes[type].count;
        //                         productTypes[type].avg_epm = productTypes[type].epm / productTypes[type].count;
        //                         // productTypes[type].avg_order_cpm = productTypes[type].order_cpm / productTypes[type].count;
        //                         delete productTypes[type].smv; // Remove the temporary total_smv field
        //                         delete productTypes[type].count; // Remove the temporary count field
        //                     }
        //                     const sortedUnits = Array.from(units).sort((a, b) => unitOrder.indexOf(a) - unitOrder.indexOf(b));
        //                     this.orderDetailsSummary[b_name] = {
        //                         units: sortedUnits.join(', '),
        //                         total_order: data[buyer].length,
        //                         total_styles: styles.size,
        //                         // months: Array.from(months).join(', '),
        //                         // years: Array.from(years).join(', '),
        //                         product_types: productTypes
        //                     };
        //             }
        //         }
        //     }
        //     return this.orderDetailsSummary;
        // }
    },
    created() {
        if(this.fields.report_type === "order_details")
        {
            this.showDetails = false;
        }else if(this.fields.report_type === "order_po_details")
        {
            this.showOrderPODetails = false;
        }else{
            this.showDetails = true;
        }
    },
    methods: {
        rightClickMenu(id){
            console.log('h')
        },
        orderPoDetailsExcel() {
            var location = 'data:application/vnd.ms-excel;base64,';
            var excelTemplate = '<html>' +
                '<head>' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/>' +
                '</head>' +
                '<body>' +
                document.getElementById("report-section").innerHTML +
                '</body>' +
                '</html>';

            // Convert to Base64 with UTF-8 encoding
            function utf8ToBase64(str) {
                return window.btoa(unescape(encodeURIComponent(str)));
            }

            var base64ExcelTemplate = utf8ToBase64(excelTemplate);

            // Create a download link
            var downloadLink = document.createElement("a");
            downloadLink.href = location + base64ExcelTemplate;
            downloadLink.download = "order_po_details.xls"; // Set the file name

            // Append the link to the document body (required for Firefox)
            document.body.appendChild(downloadLink);

            // Trigger the download
            downloadLink.click();

            // Remove the link after triggering the download
            document.body.removeChild(downloadLink);
        },
        reportPreview() {
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );

            let self = this;
            self.fields.export = "";
            self.reportShow = true;
            self.loader = true;

            axios.get("/merch/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            if(self.getData.input.report_type === 'order_details')
                            {
                                self.orderDetailsSummary = {};
                                self.resultData = response.data.data.buyer_wise_data;
                                self.orderDetailsSummary =  response.data.data.unit_wise_data;
                            }else if(self.getData.input.report_type === 'order_po_details'){
                                self.orderPODetailsSummary = {};
                                self.resultData = response.data.data.buyer_wise_data;
                                self.orderPODetailsSummary =  response.data.data.unit_wise_data;
                            }else if(self.getData.input.report_type === 'style_reconciliation'){
                                self.loader = false;
                                this.getReportData = response.data.data;
                                self.getData = response.data.data;
                                console.log(self.getData);
                            }
                            // else if(self.getData.input.report_type === 'pi_details'){
                            //     self.loader = false;
                            //     this.getReportData = response.data.data;
                            //     self.getData = response.data.data;
                            //     console.log(self.getData);
                            // }
                            else{
                                self.resultData = response.data.data;
                            }

                            // console.log(self.resultData);
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            self.availableColumnChagne();
                            // if (self.staticReports.includes(self.getData.input.report_type)) {
                                //Check report name exist
                                $(".app-loader").hide();
                            // }
                        }, 1000);
                        setTimeout(
                            () => $('[data-toggle="tooltip"]').tooltip(),
                            1500
                        );
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        availableColumnChagne() {
            $(".app-loader").show();
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/merch/reports/builder/data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue) +
                "&export=excel";
        },
        columnNameNoSpace(text){
            if(text.name === 'month_year'){
                return 'mon_yr';
            }else if(text.name === 'cm'){
                return 'CM';
            }else if(text.name === 'smv'){
                return 'SMV';
            }else if(text.name === 'cad_review'){
                return 'CAD Review';
            }else if(text.name === 'cm_smv'){
                return 'CM/SMV';
            }else if(text.name === 'order_qty' && this.fields.report_type === 'pcd_incorrect'){
                return 'QTY';
            }else if(text.name === 'total_fob' && this.fields.report_type === 'pcd_incorrect'){
                return 'FOB';
            }else if(text.name === 'wash_cm' && this.fields.report_type === 'pcd_incorrect'){
                return 'W_CM';
            }else if(text.name === 'wash_type' && this.fields.report_type === 'pcd_incorrect'){
                return 'W_Type';
            }else if(text.name === 'style'){
                return 'Style Number';
            }else if(text.name === 'saved_access' || text.name === 'achieve_saved_access'){
                return 'Sav./Acc.';
            }else if(text.name === 'gmt_qty'){
                return 'Gmt. Qty';
            }else if(text.name === 'c_cons'){
                return 'C. Cons.';
            }else if(text.name === 'order_req_qty' || text.name === 'req_qty'){
                return 'Req. Qty';
            }else if(text.name === 'b_qty'){
                return 'B. Gmt Qty';
            }else if(text.name === 'b_cons'){
                return 'B. Cons.';
            }else if(text.name === 'f_qty'){
                return 'F. Qty';
            }else if(text.name === 'recv_qty'){
                return 'Rcv. Qty';
            }else if(text.name === 'iss_cons'){
                return 'Iss. Cons.';
            }else if(text.name === 'iss_qty'){
                return 'Iss. Qty';
            }else if(text.name === 'act_width'){
                return 'Width';
            }else if(text.name === 'achieve_cons'){
                return 'Ach. Cons.';
            }else if(text.name === 'pc_nine'){
                return 'PC-9';
            }else if(text.name === 'fab_req_qty' || text.name === 'issue_req_qty'){
                return 'Req. Qty';
            }else{
                return text.name.replace(/(?:_)/g, " ");
            }
        },
        columnName(text) {
            if(text.name === 'month_year'){
                return 'mon_yr';
            // }else if(text.name === 'pcd_date'){
            //     return 'pcd_date';
            // }else if(text.name === 'ex_factory_date'){
            //     return 'ex_factory_date';
            }else if(text.name === 'cm'){
                return 'CM';
            }else if(text.name === 'smv'){
                return 'SMV';
            }else if(text.name === 'pc_nine'){
                return 'PC-9';
            }else if(text.name === 'cad_review'){
                return 'CAD Review';
            }else if(text.name === 'cm_smv'){
                return 'CM/SMV';
            }else if(text.name === 'order_qty' && this.fields.report_type === 'pcd_incorrect'){
                return 'QTY';
            }else if(text.name === 'total_fob' && this.fields.report_type === 'pcd_incorrect'){
                return 'FOB';
            }else if(text.name === 'wash_cm' && this.fields.report_type === 'pcd_incorrect'){
                return 'W_CM';
            }else if(text.name === 'wash_type' && this.fields.report_type === 'pcd_incorrect'){
                return 'W_Type';
            }else if(text.name === 'style'){
                return 'Style&nbsp;Number';
            }else{
                return text.name.replace(/(?:_)/g, "&nbsp;");
            }
        },
        sortBy: function (field) {
            $(".app-loader").show();
            if (this.fields.report_type === "style_details") {
                if (["year", "smv"].includes(field)) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "production_status") {
                if (
                    [
                        "year",
                        "po_no",
                        "ex_factory_date",
                        "po_quantity",
                        "total_cutting",
                        "total_sewing",
                        "total_wash_send",
                        "total_wash_receive",
                        "total_finishing",
                        "total_packing",
                        "total_ship",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "order_details") {
                if (
                    [
                        "year",
                        "order_qty",
                        "pcd_date",
                        "ex_factory_date",
                        "smv",
                        "cm",
                        "wash_cm",
                        "total_fob",
                        "sah",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (field == this.sort.field) {
                this.sort.desc = !this.sort.desc;
            } else {
                this.sort.field = field;
                this.sort.desc = true;
            }
        },
        onScroll: function (event) {
            // let content = event.target;
            // let st = content.scrollTop;
            // let sh = content.scrollHeight;
            // let ch = content.clientHeight;
            // let scrollHeight = Math.ceil(st + ch);
            // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
            //     this.clientHeight = scrollHeight;
            //     this.infinityScroll();
            // }
        },

        //start Capacity Utilization
        combainTotal(item) {
            var combainTotal = 0;

            Object.values(item).forEach((val) => {
                combainTotal += parseInt(val.bTotal);
            });

            return combainTotal;
        },
        sahTotal(item) {
            var sahTotal = 0;

            Object.values(item).forEach((val) => {
                sahTotal += parseInt(val.sahTotal);
            });

            return sahTotal;
        },
        totalReserve(item) {
            var total = 0;
            $.map(item, function (value) {
                total += value.r_qty ? parseFloat(value.r_qty) : 0;
            });

            return total;
        },
        totalDiviation(item) {
            var total = 0;
            $.map(item, function (value) {
                total += value.d_qty ? parseFloat(value.d_qty) : 0;
            });
            if (parseFloat(total) < 0) {
                return '<p class="red-bold">' + Math.abs(total) + "</p>";
            } else {
                return "<p>" + total + "</p>";
            }
        },
        totalCapacity(item) {
            var totalCapacity = 0;
            if (typeof item !== "undefined") {
                Object.values(item).forEach((val) => {
                    totalCapacity += parseInt(val) ?? 0;
                });
            }

            return totalCapacity;
        },
        totalUtlpercentage(item) {
            var totalUtlpercentage = 0;

            var combainTotal = this.combainTotal(
                this.resultData.byrTotal[item]
            );
            var totalCapacity = this.totalCapacity(
                this.resultData.capacityReserv1[item]
            );

            if (totalCapacity != 0) {
                totalUtlpercentage = (
                    (combainTotal / totalCapacity) *
                    100
                ).toFixed(2);
            }
            return totalUtlpercentage + " %";
        },

        showOrderDetailsReportModal(unit, buyer_ids, month_year = null) {
            // console.log(unit,buyer_ids,month_year);
            this.order_details_search_params = {
                unit: unit,
                buyer: buyer_ids,
                month_year: month_year,
                from_month: this.fields.from_month,
                to_month: this.fields.to_month,
                unit_category: this.fields.unit_category
            };
            this.orderDetailsModal = true;
        },
        showReservationReportModal(unit, buyer_ids, month_year = null) {
            // console.log(unit,buyer_ids,month_year);
            this.reservationModal = false;
            this.reservation_search_params = {
                unit: unit,
                buyer: buyer_ids,
                month_year: month_year,
                filter_unit: this.fields.unit
            };
            setTimeout(() => (this.reservationModal = true), 400);
        },
        showOrderDetailsReportData(unit, unitData, month_year = null) {
            var buyer_ids = [];
            Object.values(unitData).forEach((val) => {
                buyer_ids.push(val[0].b_id);
            });
            this.showOrderDetailsReportModal(unit, buyer_ids, month_year);
        },
        showOrderDetailsAllReportData(month_year = null) {
            let data = this.resultData.report_main_unit;
            let buyer_ids = [];
            let unit = [];
            $.each(data, function(unitKey, unitData) {
                unit.push(unitKey);
                Object.values(unitData).forEach((val) => {
                    buyer_ids.push(val[0].b_id);
                });
            });
            this.showOrderDetailsReportModal(unit, buyer_ids, month_year);
        },
        delailsInfoShow(u, data){
            $.each(data, function(b, item){
                item.value = 'y';
            });

            this.resultData.untrackData[u]['others'] = [];
        },
        //end Capacity Utilization
        //start Load Vs Capacity
        yearMonth(yearmonth) {
            var ym;
            var year = yearmonth.slice(0, 4);
            var month = yearmonth.slice(4) - 1;

            const format = new Intl.DateTimeFormat("en", { month: "short" });
            const month1 = format.format(new Date(year, month, 1));
            ym = month1 + "-" + year;
            return ym;
        },
        yrmn(yearmonth) {
            var year = yearmonth.slice(0, 4);
            var month = parseInt(yearmonth.slice(4));
            return year + month;
        },
        capacityUtilised(yearmonth) {
            var capacity_utilised = 0;

            var total_capacity = this.resultData.total_capacity.quantity ?? 0;
            if (total_capacity != 0) {
                var yermon = this.yrmn(yearmonth);
                var total_buy_order_placed = 0;
                Object.values(this.resultData.buyers).forEach((val) => {
                    if (typeof this.resultData.order[yermon] !== "undefined") {
                        var buy_order =
                            typeof this.resultData.order[yermon][val] !==
                            "undefined"
                                ? this.resultData.order[yermon][val]
                                      .order_qty ?? 0
                                : 0;
                        total_buy_order_placed += parseInt(buy_order);
                    }
                });
                capacity_utilised = (
                    (total_buy_order_placed / total_capacity) *
                    100
                ).toFixed(2);
            }
            return capacity_utilised + " %";
        },
        buyOrder(buyer, yearmonth) {
            var yermon = this.yrmn(yearmonth);
            var buy_order = 0;
            if (typeof this.resultData.order[yermon] !== "undefined") {
                buy_order =
                    typeof this.resultData.order[yermon][buyer] !== "undefined"
                        ? this.resultData.order[yermon][buyer].order_qty ?? 0
                        : 0;
            }
            return buy_order;
        },
        totalBuyOrder(yearmonth) {
            var yermon = this.yrmn(yearmonth);

            var total_buy_order = 0;
            Object.values(this.resultData.buyers).forEach((val) => {
                if (typeof this.resultData.order[yermon] !== "undefined") {
                    var buy_order =
                        typeof this.resultData.order[yermon][val] !==
                        "undefined"
                            ? this.resultData.order[yermon][val].order_qty ?? 0
                            : 0;
                    total_buy_order += parseInt(buy_order);
                }
            });
            return total_buy_order;
        },
        totalOrderSah(yearmonth) {
            var yermon = this.yrmn(yearmonth);

            var total_order_sah = "";
            if (this.resultData.totalOrder[yermon]) {
                total_order_sah =
                    this.resultData.totalOrder[yermon].totalOrderSah ?? "";
            }
            return parseFloat(total_order_sah).toFixed(2);
        },
        cssgenerator(balance) {
            var css = "text-align:center;";
            css += "font-weight: bold;";
            if (balance >= 0) {
                css += "color: black;";
            } else {
                css += "background: #e3342f;";
                css += "color: white;";
            }
            return css;
        },
        balanceReplace(balance) {
            var bal = balance.toString();
            bal = bal.replace("-", "");
            return bal;
        },
        balanceCalculation(reservation, buyer, yearmonth) {
            var total_res_qty = 0;
            var buy_order = 0;
            var balance = 0;
            if (reservation[buyer]) {
                total_res_qty = reservation[buyer].total_res_qty ?? 0;
            }
            var yermon = this.yrmn(yearmonth);
            if (typeof this.resultData.order[yermon] !== "undefined") {
                buy_order =
                    typeof this.resultData.order[yermon][buyer] !== "undefined"
                        ? this.resultData.order[yermon][buyer].order_qty ?? 0
                        : 0;
            }
            balance = total_res_qty - buy_order;
            return balance;
        },
        balanceStyleCSS(reservation, buyer, yearmonth) {
            var balance = this.balanceCalculation(
                reservation,
                buyer,
                yearmonth
            );
            return this.cssgenerator(balance);
        },
        balanceData(reservation, buyer, yearmonth) {
            var balance = this.balanceCalculation(
                reservation,
                buyer,
                yearmonth
            );
            return this.balanceReplace(balance);
        },
        xbalanceCalculation(yearmonth) {
            var balance = 0;
            var totalQty = 0;
            if (this.resultData.totalRes[yearmonth]) {
                totalQty = this.resultData.totalRes[yearmonth].totalQty ?? 0;
            }
            var total_buy_order = this.totalBuyOrder(yearmonth);
            balance = totalQty - total_buy_order;
            return balance;
        },
        balanceCSS(yearmonth) {
            var balance = this.xbalanceCalculation(yearmonth);
            return this.cssgenerator(balance);
        },
        xbalanceData(yearmonth) {
            var balance = this.xbalanceCalculation(yearmonth);
            return this.balanceReplace(balance);
        },
        SahBalanceCalculation(yearmonth) {
            var balance = 0;
            var totalsah = 0;
            if (this.resultData.totalRes[yearmonth]) {
                totalsah = this.resultData.totalRes[yearmonth].totalsah ?? 0;
            }
            var totalOrderSah = this.totalOrderSah(yearmonth);
            balance = totalsah - totalOrderSah;
            return parseFloat(balance).toFixed(2);
        },
        SahBalanceCSS(yearmonth) {
            var balance = this.SahBalanceCalculation(yearmonth);
            return this.cssgenerator(balance);
        },
        SahBalanceData(yearmonth) {
            var balance = parseFloat(
                this.SahBalanceCalculation(yearmonth)
            ).toFixed(2);
            return this.balanceReplace(balance);
        },
        //end Load Vs Capacity
        //start sample
        // sampleRowCount(sample){
        //     var rowspan = 0;
        //     Object.values(sample).forEach((val) => {
        //         rowspan+=Object.keys(val).length;
        //     });
        //     if(rowspan===0){
        //         rowspan=1;
        //     }
        //     console.log(rowspan);
        //     return rowspan;

        // },
        //end sample
        printFunction(type=null) {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            var base_url = window.location.origin;
            if(type !== null){
                var css = "@page { size: landscape; }";
            }else{
                var css = "";
            }
            var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

            var myStylesLocation =
                base_url + "/assets/css/print/merch/reports.css";

            $.ajax({
                url: bootstrap,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            $.ajax({
                url: myStylesLocation,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write(
                '<style type="text/css">' + css + "</style>"
            );

            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },


        excelDownload() {
            // step-1
            // var result =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printarea").html());
            // var link = document.createElement("a");
            // document.body.appendChild(link);
            // link.download = "download.xls"; //You need to change file_name here.
            // link.href = result;
            // link.click();
            // step-2
            // var myWindow = window.open(
            //     "data:application/vnd.ms-excel," + $("#printarea").html()
            // );
            // myWindow.document.title = "mywindow";
            // e.preventDefault();
            // step-3
            // var url =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printarea").html());
            // location.href = url;
            // return false;

            // step-4
            var tab_text =
                '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            tab_text =
                tab_text +
                "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
            tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
            tab_text =
                tab_text +
                "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
            tab_text =
                tab_text +
                "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
            tab_text = tab_text + "<table border='1px'>";
            var exportTable = $("#printarea").clone();
            exportTable.find("input").each(function (index, elem) {
                $(elem).remove();
            });
            tab_text = tab_text + exportTable.html();
            tab_text = tab_text + "</table></body></html>";
            var fileName =
                name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

            //Save the file
            var blob = new Blob([tab_text], {
                type: "application/vnd.ms-excel;charset=utf-8",
            });

            var link = window.URL.createObjectURL(blob);
            window.location = link;
        },
        excelDownloadConsumption(){
            var myBlob =  new Blob( [$("#areaSection").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "oroder-consumption-monitoring.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excelDownloadHtml(reportName){
            var myBlob =  new Blob( [$("#areaSection").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = reportName+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        showTrafficLightReport(item) {
            // console.log(item);
            let stl_id = "";
            let order_id = "";
            if (this.fields.tna_type === "Style") {
                stl_id = item.stl_id;
            } else if (this.fields.tna_type === "Order") {
                order_id = item.order_id;
            } else {
                //
            }

            this.trafficLightModal = false;
            this.tnaData = [];
            axios
                .post("builder/tna_traffic_light_report_data", {
                    stl_id: stl_id,
                    order_id: order_id,
                    tna_type: this.fields.tna_type,
                    tna_buyer: this.fields.tna_buyer,
                    tna_template: this.fields.tna_template,
                })
                .then((response) => {
                    this.tnaData = response.data;
                    this.tnaReportType = this.fields.tna_type;
                    this.trafficLightModal = true;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        tnaAction(data) {
            this.tnaReportType = this.fields.tna_type;
            this.tnaActionData = [];
            this.TnaActionFormModal = true;
            this.tnaActionData = data;
        },
        storeActionData(data) {
            let flag = false;
            if (data.status) {
                if (data.status === "Yes") {
                    if (data.complete_date) {
                        flag = true;
                    } else {
                        $.notify(
                            "Complete date field value is required",
                            "error"
                        );
                    }
                } else {
                    if (data.new_date) {
                        if (data.comment) {
                            flag = true;
                        } else {
                            $.notify(
                                "Comment field value is required",
                                "error"
                            );
                        }
                    } else {
                        $.notify("New date field value is required", "error");
                    }
                }
            } else {
                $.notify("Action Complete field value is required", "error");
            }

            if (flag === true) {
                axios
                    .post("builder/store-tna-action-data", { data: data })
                    .then((response) => {
                        $.notify(response.data.msg, response.data.status);
                        if (response.data.status === "success") {
                            this.reportPreview();
                            if (data.destination === 2) {
                                this.showTrafficLightReport(data);
                            }
                            this.TnaActionFormModal = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        setSearchBoxTextToUrlParam() {
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/merch/reports/builder/data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue) +
                "&export=excel";
        },
        washTypeData(wash) {
            if (wash.wash_type_data.length) {
                if (this.fields.report_type === "order_details") {
                    this.washTypeModalTitle = `${wash.style}, ${wash.order_no} Wash Type`;
                }
                if (this.fields.report_type === "shipment_schedule") {
                    this.washTypeModalTitle = `${wash.buyer_style}, ${wash.order_no}, ${wash.po_no} Wash Type`;
                }
                if (this.fields.report_type === "order_po_details") {
                    this.washTypeModalTitle = `${wash.style}, ${wash.order_no} Wash Type`;
                }
                if (this.fields.report_type === "style_details") {
                    this.washTypeModalTitle = `${wash.style} Wash Type`;
                }
                this.washType = [];
                this.washType = wash.wash_type_data;
                this.washTypeModal = true;
            }
        },
        unitBuyerWiseSum(data, month, col){
            let total = 0;
            $.each(data, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    total += val[month][col]
                }
            });
            return total;
        },
        unitWiseSum(data, col){
            let total = 0;
            $.each(data, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index)){
                    $.each(val, function(a, v){
                        total += v[col]
                    });
                }
            });
            return total;
        },
        unitBuyerWisePercent(firstData, firstCol, secData, secCol, month){
            let firstTotal = 0;
            let secTotal = 0;
            let percent = 0;
            $.each(firstData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    firstTotal += val[month][firstCol]
                }
            });

            $.each(secData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    secTotal += val[month][secCol]
                }
            });
            if(firstTotal > 0 && secTotal > 0){
                percent = Math.round(((firstTotal/secTotal) * 100));
            }
            if(percent > 100){
                return '<p class="text-red">'+percent+'%</p>';

            }else{
                return '<p class="text-blue5">'+percent+'%</p>';
            }
        },
        unitWisePercent(firstData, firstCol, secData, secCol){
            let firstTotal = 0;
            let secTotal = 0;
            let percent = 0;
            $.each(firstData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index)){
                    $.each(val, function(a, v){
                        firstTotal += v[firstCol]
                    });

                }
            });

            $.each(secData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index)){
                    $.each(val, function(a, v){
                        secTotal += v[secCol]
                    });
                }
            });
            if(firstTotal > 0 && secTotal > 0){
                percent = Math.round(((firstTotal/secTotal) * 100));
            }
            if(percent > 100){
                return '<p class="text-red">'+percent+'%</p>';

            }else{
                return '<p class="text-blue5">'+percent+'%</p>';
            }
        },
        unitWiseDivi(data, month, col, checkMonth){
            let total = 0;
            $.each(data, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    total += val[month][col]
                }
            });
            if(total < 0){
                total = '('+Math.abs(total)+')';
            }
            if(!checkMonth.includes(month)){
                return '<p class="text-red">'+total+'</p>';

            }else{
                return '<p class="text-blue5">'+total+'</p>';
            }
        },

        showUnlockStyleModal(stl_id)
        {

        },
        orderDetailsInfo(ids, b_id, cat, type){
            // console.log(ids,b_id, cat, type)
            let s_date = '';
            let e_date = '';
            if(cat == 'multi_date'){
                if(type == 'total'){
                    s_date = this.resultData.from_date;
                    e_date = this.resultData.to_date;
                }else{
                    s_date = ids.s_date;
                    e_date = ids.e_date;
                }
                ord_ids: [];
            }
            $('#right_modal_item').modal('show');
            $("#right_modal_item #content-result").html(loaderContent);

            axios.get('/merch/style/order-ids-wise-order-list', {
                    params: {
                        ord_ids: ids,
                        unit: this.fields.unit,
                        product_type: this.fields.product_type,
                        s_date: s_date,
                        e_date: e_date,
                        b_id: b_id,
                        category: cat
                    }
                })
            .then((response) => {
                console.log(response);
                $("#right_modal_item #content-result").html(response.data);
            })
            .catch((error) => {
                console.log(error);
            });
        },
        onClickPlanStyle(data, value){
            data.status = value;
        },
        printMonitoringReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/sales-turnover.css",
                ],
            });

            print.render(document.getElementById("printExportMonitoringArea"));
        },
        showInvoicePO(data)
        {
            this.invoice_data = {};
            this.invoicePoModal = true;
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + data.id)
                    .then((response) => {
                        this.invoice_data = {...response.data,ram:data.ram,rdt:data.rdt,file_no:data.file_no};
                    });
            } catch (e) {
                console.log(e);
            }
        },
        orderHistory(data){
            data.activeTab = 'production_count';
            this.invoice_data = data;
            this.orderSummaryFlag = true;
        },
        onClickIssueHistory(value){
            this.issue_modal.loader = true;
            $("#issueModal").modal('show');
            let self = this;
            axios.get("/merch/reports/item-wise-issue", {
                params: {
                    order_id: value.order_id,
                    item_id: value.item_id
                },
            })
            .then((response) => {
                // console.log(response.data)
                if (response.data.type === "success") {
                    self.issue_modal.info = response.data.values;
                    self.issue_modal.qty = value.iss_qty;
                    self.issue_modal.loader = false;
                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            });
        },
        numberFormat(value,decimal)
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
        },
        onClickAchieveConsHistory(order)
        {
            this.achieve_consumption_data = order.achieve_cons_data;
             $("#achieveModal").modal('show');
        }
    },
    mounted() {
        this.loader = true;
        this.reportPreview();
        this.$nextTick(function () {

        });

    }

};

</script>
<style scoped>
.table-warning-custom{
    text-align: center;
    background: #ffff99;
}
.text-warning-custom{
    color:#686c43;
}
.empty-cell {
    border: none;
    background: white;
    padding: 5px;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
    .hidden-print {
        display: none !important;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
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
.cursor-pointer {
    cursor: pointer;
}
.line-height-15 {
    line-height: 15px;
}
.bt-1 {
    border-top: 1px solid #ccc;
}
.min-width-td {
    min-width: 50px;
    display: block;
}
.td-fields-text {
    padding: 3px 4px !important;
}
.table-customization {
    color: #fff;
    background: linear-gradient(to right, #089bab 0, #0db5c8 100%);
}
.red-bold {
    color: red;
    font-weight: bold;
}
.tr-right-border {
    border-right: 2px solid #29b0ce5e;
}
.table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
    border-color: #e0d994;
}
.text-blue5{
    color: #0066ff;
}
.text-indigo5{
    color: #843ee1;
}
.width_date{
  width:100px;
  display:inline-block;
}
@page {
    size: landscape;
}
.sticky-head{
    position: sticky;
    top:0;
    background: white;
}
.sticky-head2{
    position: sticky;
    top:28px;
    background:#e7ffdd;
    z-index:999;
}
#example td,#example td p,#example td b,#example th span,#example th div,
#example th{font-size: 10px !important;}
.td-title-head {
    margin-left: 5px;
}
</style>
