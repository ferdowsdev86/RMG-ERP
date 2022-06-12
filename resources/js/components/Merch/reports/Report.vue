<template>
    <div>
        <!-- Start :: Po Cutting Sheet Report (Fuad)-->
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
                                <table
                                    class="table table-bordered table-hover table-head"
                                    style="
                                        width: 100%;
                                        border: 0 !important;
                                        margin-bottom: 0;
                                        font-size: 14px;
                                        text-align: center !important;
                                    "
                                    border="1"
                                    cellpadding="5"
                                >
                                    <thead>
                                        <tr>
                                            <th>PO NO</th>
                                            <th>Color</th>
                                            <th class="delivery_date">
                                                Delivery Date
                                            </th>
                                            <th>Contract No</th>

                                            <th
                                                v-for="(
                                                    item, index
                                                ) in resultData.sizes"
                                                :key="index"
                                            >
                                                {{ item }}
                                            </th>
                                            <th>Grand Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-if="
                                                Object.keys(resultData.po)
                                                    .length === 0
                                            "
                                        >
                                            <td colspan="5">
                                                <p class="text-center">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>

                                        <template v-else>
                                            <template
                                                v-for="(
                                                    item1, index1
                                                ) in resultData.po_no"
                                            >
                                                <tr>
                                                    <td class="p-0">
                                                        {{ item1 }}
                                                    </td>
                                                    <td class="p-0">
                                                        <div
                                                            class="border row m-0 w-100"
                                                            v-for="(
                                                                item2, index2
                                                            ) in resultData.po[
                                                                index1
                                                            ]"
                                                            :key="index2"
                                                        >
                                                            {{
                                                                resultData
                                                                    .colors[
                                                                    index2
                                                                ]["clr_name"]
                                                            }}
                                                        </div>
                                                    </td>
                                                    <td class="p-0">
                                                        <div
                                                            v-for="(
                                                                item2, index2
                                                            ) in resultData.po[
                                                                index1
                                                            ]"
                                                            :key="index2"
                                                        >
                                                            <div
                                                                v-for="(
                                                                    item3,
                                                                    index3
                                                                ) in resultData
                                                                    .po[index1][
                                                                    index2
                                                                ]"
                                                                :key="index3"
                                                            >
                                                                <div
                                                                    class="row border m-0 delivery_date"
                                                                >
                                                                    {{ index3 }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="p-0">
                                                        <div
                                                            v-for="(
                                                                item2, index2
                                                            ) in resultData.po[
                                                                index1
                                                            ]"
                                                            :key="index2"
                                                        >
                                                            <div
                                                                v-for="(
                                                                    item3,
                                                                    index3
                                                                ) in resultData
                                                                    .po[index1][
                                                                    index2
                                                                ]"
                                                                :key="index3"
                                                            >
                                                                <div
                                                                    class="row border m-0"
                                                                >
                                                                    <p>
                                                                        k-00099
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td
                                                        class="p-0"
                                                        v-for="(
                                                            size, sizeIndex
                                                        ) in resultData.sizes"
                                                        :key="sizeIndex"
                                                    >
                                                        <div
                                                            v-for="(
                                                                item2, index2
                                                            ) in resultData.po[
                                                                index1
                                                            ]"
                                                            :key="index2"
                                                        >
                                                            <div
                                                                v-for="(
                                                                    item3,
                                                                    index3
                                                                ) in resultData
                                                                    .po[index1][
                                                                    index2
                                                                ]"
                                                                :key="index3"
                                                            >
                                                                <div
                                                                    class="row border m-0"
                                                                >
                                                                    <p
                                                                        v-html="
                                                                            sizeWiseQty(
                                                                                item3,
                                                                                size
                                                                            )
                                                                        "
                                                                    ></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="p-0">
                                                        <div
                                                            v-for="(
                                                                item2, index2
                                                            ) in resultData.po[
                                                                index1
                                                            ]"
                                                            :key="index2"
                                                        >
                                                            <div
                                                                v-for="(
                                                                    item3,
                                                                    index3
                                                                ) in resultData
                                                                    .po[index1][
                                                                    index2
                                                                ]"
                                                                :key="index3"
                                                            >
                                                                <div
                                                                    class="row border m-0"
                                                                >
                                                                    <p
                                                                        v-html="
                                                                            dateWiseTatalQty(
                                                                                resultData
                                                                                    .po[
                                                                                    index1
                                                                                ][
                                                                                    index2
                                                                                ][
                                                                                    index3
                                                                                ]
                                                                            )
                                                                        "
                                                                    ></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td
                                                        colspan="4"
                                                        style="
                                                            background: yellow;
                                                        "
                                                    >
                                                        Grand Total
                                                    </td>
                                                    <td
                                                        class="p-0"
                                                        v-for="(
                                                            size, sizeIndex
                                                        ) in resultData.sizes"
                                                        :key="sizeIndex"
                                                        style="
                                                            background: yellow;
                                                        "
                                                    >
                                                        <p
                                                            v-html="
                                                                columnWiseGrandTotal(
                                                                    resultData
                                                                        .po[
                                                                        index1
                                                                    ],
                                                                    size
                                                                )
                                                            "
                                                        ></p>
                                                    </td>
                                                    <td
                                                        style="
                                                            background: yellow;
                                                        "
                                                    >
                                                        <p
                                                            v-html="
                                                                rowWiseGrandTotal(
                                                                    resultData
                                                                        .po[
                                                                        index1
                                                                    ]
                                                                )
                                                            "
                                                        ></p>
                                                    </td>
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
        <!-- End :: Po Cutting Sheet Report -->

        <!-- Start :: Capacity Utilization Report (Fuad)-->
        <div v-else-if="fields.report_type === 'capacity_utilization'">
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
                                <h6
                                    style="
                                        font-weight: bold;
                                        text-align: center;
                                        text-transform: capitalize;
                                    "
                                >
                                    ( Next 4 months )
                                </h6>
                            </div>

                            <table
                                class="table table-bordered table-hover table-head"
                                style="
                                    width: 100%;
                                    border: 1px solid #fff !important;
                                    margin-bottom: 0;
                                    font-size: 14px;
                                    text-align: center !important;
                                "
                                cellpadding="5"
                            >
                                <template
                                    v-for="(
                                        unitData, u
                                    ) in resultData.mornthbyr"
                                >
                                    <tr class="text-center">
                                        <th
                                            class="table-success text-left"
                                            width="15%"
                                        >
                                            {{ u }}
                                        </th>
                                        <th class="empty-cell" width="1%"></th>

                                        <th
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                            class="table-success"
                                        >
                                            {{ m }}
                                        </th>

                                        <th class="empty-cell" width="1%"></th>
                                        <th class="table-success" width="15%">
                                            Total / 4 Months
                                        </th>
                                    </tr>
                                    <tr
                                        v-for="(d, b) in unitData"
                                        :key="b"
                                        class="text-center"
                                    >
                                        <td class="text-left">{{ b }}</td>
                                        <td class="empty-cell"></td>

                                        <td
                                            v-for="(bm, bmkey) in d"
                                            :key="bmkey"
                                        >
                                            {{ bm.o_qty }}
                                        </td>

                                        <td class="empty-cell"></td>
                                        <td>
                                            {{
                                                resultData.byrTotal[u][b].bTotal
                                            }}
                                        </td>
                                    </tr>
                                    <tr class="table-warning text-center">
                                        <td class="text-left">TOTAL PLACED</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                        >
                                            {{
                                                resultData.byrmnthtot[u][m]
                                                    .o_qty
                                            }}
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td
                                            v-html="
                                                combainTotal(
                                                    resultData.byrTotal[u]
                                                )
                                            "
                                        ></td>
                                    </tr>
                                    <tr class="text-center table-info">
                                        <td class="text-left">
                                            TOTAL CAPACITY
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td
                                            v-if="
                                                resultData.capacityReserv1[u]
                                                    .capacityQty
                                            "
                                        >
                                            {{
                                                resultData.capacityReserv1[u]
                                                    .capacityQty
                                            }}
                                        </td>
                                        <td v-else>0</td>
                                        <td
                                            v-if="
                                                resultData.capacityReserv1[u]
                                                    .capacityQty1
                                            "
                                        >
                                            {{
                                                resultData.capacityReserv1[u]
                                                    .capacityQty1
                                            }}
                                        </td>
                                        <td v-else>0</td>
                                        <td
                                            v-if="
                                                resultData.capacityReserv1[u]
                                                    .capacityQty2
                                            "
                                        >
                                            {{
                                                resultData.capacityReserv1[u]
                                                    .capacityQty2
                                            }}
                                        </td>
                                        <td v-else>0</td>
                                        <td
                                            v-if="
                                                resultData.capacityReserv1[u]
                                                    .capacityQty3
                                            "
                                        >
                                            {{
                                                resultData.capacityReserv1[u]
                                                    .capacityQty3
                                            }}
                                        </td>
                                        <td v-else>0</td>
                                        <td class="empty-cell"></td>
                                        <td
                                            v-html="
                                                totalCapacity(
                                                    resultData.capacityReserv1[
                                                        u
                                                    ]
                                                )
                                            "
                                        ></td>
                                    </tr>
                                    <tr
                                        class="text-center text-dark table-yellow bg-yellow"
                                    >
                                        <td class="text-left">
                                            CAPACITY UTILISED
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td
                                            v-for="(
                                                m, mkey
                                            ) in resultData.months"
                                            :key="mkey"
                                        >
                                            {{
                                                resultData.capUtilize[u][m][
                                                    "capUtz"
                                                ]
                                            }}
                                            %
                                        </td>
                                        <td class="empty-cell"></td>
                                        <td v-html="totalUtlpercentage(u)"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="empty-cell">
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

        <!-- Start :: Load VS Capacity Report (Fuad)-->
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
                                        <tr>
                                            <td
                                                v-html="yearMonth(yearmonth)"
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
                                                <div v-if="reservation[buyer]">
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
                                                    capacityUtilised(yearmonth)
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
                                                        resultData.totalRes[
                                                            yearmonth
                                                        ].totalsah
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
                                                        totalOrderSah(yearmonth)
                                                    "
                                                ></div>
                                            </td>
                                        </tr>

                                        <tr style="background-color: #dedede">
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
                                                    v-if="reservation[buyer]"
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
                                                :style="balanceCSS(yearmonth)"
                                                v-html="xbalanceData(yearmonth)"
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
                                                    SahBalanceData(yearmonth)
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
                                <div v-html="getData.view">

                                </div>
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
                                        <h5
                                            v-if="
                                                fields.report_type ===
                                                'order_po_details'
                                            "
                                            style="text-align: center"
                                        >
                                            Total Order
                                            <b>: {{ getData.total_order }}</b>
                                        </h5>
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
                                    <thead>
                                        <th>Order No</th>
                                        <th>File No</th>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Buyer</th>
                                        <th>Brand</th>
                                        <th>Style</th>
                                        <th>Style Ref 2</th>
                                        <th>Season</th>
                                        <th>Order Quantity</th>
                                        <th>Ex-Factory Date</th>
                                        <th>Pcd Date</th>
                                        <th>CM</th>
                                        <th>Wash CM</th>
                                        <th>Total FOB</th>
                                        <th>Po Number</th>
                                        <th>Po Color</th>
                                        <th>Po Ex-Factory Date</th>
                                        <th>Po Quantity</th>
                                        <th>Total Po</th>
                                    </thead>
                                    <tbody>
                                        <tr v-if="resultData.length === 0">
                                            <td colspan="20">
                                                <p class="text-center">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>
                                        <template v-else>
                                            <template
                                                v-for="(
                                                    item, itemIndex
                                                ) in resultData"
                                            >
                                                <template
                                                    v-if="
                                                        item.poList.length === 0
                                                    "
                                                >
                                                    <tr>
                                                        <td>
                                                            {{ item.order_no }}
                                                        </td>
                                                        <td>
                                                            {{ item.file_no }}
                                                        </td>
                                                        <td>
                                                            {{ item.month }}
                                                        </td>
                                                        <td>{{ item.year }}</td>
                                                        <td>
                                                            {{ item.buyer }}
                                                        </td>
                                                        <td>
                                                            {{ item.brand }}
                                                        </td>
                                                        <td>
                                                            {{ item.style }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                item.style_ref_2
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{ item.season }}
                                                        </td>
                                                        <td>
                                                            {{ item.order_qty }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                item.ex_factory_date
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{ item.pcd_date }}
                                                        </td>
                                                        <td>{{ item.cm }}</td>
                                                        <td>
                                                            {{ item.wash_cm }}
                                                        </td>
                                                        <td>
                                                            {{ item.orderFob }}
                                                        </td>
                                                        <td>0</td>
                                                        <td>0</td>
                                                        <td>0</td>
                                                        <td>0</td>
                                                        <td>
                                                            {{ item.total_po }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template>
                                                    <tr
                                                        v-for="(
                                                            po, index
                                                        ) in item.poList"
                                                        :key="po.id"
                                                    >
                                                        <td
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
                                                            {{ item.order_no }}
                                                        </td>
                                                        <td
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
                                                            {{ item.file_no }}
                                                        </td>
                                                        <td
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
                                                            {{ item.month }}
                                                        </td>
                                                        <td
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
                                                            {{ item.year }}
                                                        </td>
                                                        <td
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
                                                            {{ item.buyer }}
                                                        </td>
                                                        <td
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
                                                            {{ item.brand }}
                                                        </td>
                                                        <td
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
                                                            {{ item.style }}
                                                        </td>
                                                        <td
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
                                                            {{
                                                                item.style_ref_2
                                                            }}
                                                        </td>
                                                        <td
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
                                                            {{ item.season }}
                                                        </td>
                                                        <td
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
                                                            {{ item.order_qty }}
                                                        </td>
                                                        <td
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
                                                            {{
                                                                item.ex_factory_date
                                                            }}
                                                        </td>
                                                        <td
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
                                                            {{ item.pcd_date }}
                                                        </td>
                                                        <td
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
                                                            {{ item.cm }}
                                                        </td>
                                                        <td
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
                                                            {{ item.wash_cm }}
                                                        </td>
                                                        <td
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
                                                            {{ item.orderFob }}
                                                        </td>
                                                        <td>{{ po.po_no }}</td>
                                                        <td>
                                                            {{ po.clr_name }}
                                                        </td>
                                                        <td>
                                                            {{ po.po_ex_fty }}
                                                        </td>
                                                        <td>{{ po.po_qty }}</td>
                                                        <td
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
                                                    </tr>
                                                </template>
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
        <!-- End :: Order Po Details Report -->

        <!-- Start :: TNA Report (Arman)-->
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
                                        <h5
                                            v-if="
                                                fields.report_type ===
                                                'order_details'
                                            "
                                            style="text-align: center"
                                        >
                                            Total Order
                                            <b>: {{ getData.total_order }}</b>
                                        </h5>
                                    </div>
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    ></div>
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
                                        class="col-sm-12 mb-3"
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
                                        <div class="icon-input">
                                            <input
                                                class="form-control float-right"
                                                style="width: 250px"
                                                type="text"
                                                v-model="searchValue"
                                                @input="
                                                    setSearchBoxTextToUrlParam
                                                "
                                            />
                                            <i class="fa fa-search"></i>
                                        </div>

                                        <!-- <input type="text" v-model="searchValue" @input="setSearchBoxTextToUrlParam" class="form-control float-right" style="width:250px;" /> -->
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
                                        border: 0 !important;
                                        margin-bottom: 0;
                                        font-size: 14px;
                                        text-align: left;
                                    "
                                    border="1"
                                    cellpadding="5"
                                >
                                    <thead>
                                        <tr>
                                            <th
                                                v-for="(
                                                    col, key
                                                ) in columnSequence"
                                                :key="key"
                                                class="capitalize cursor-pointer text-center"
                                                @click="sortBy(col.name)"
                                            >
                                                <span
                                                    v-html="columnName(col)"
                                                ></span>
                                                <span class="dataTables_filter">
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
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(d, key) in sortedData"
                                            :key="key"
                                        >
                                            <td
                                                v-for="(
                                                    col, key2
                                                ) in columnSequence"
                                                :key="key2"
                                            >
                                                <p>
                                                    {{ d[col.name] }}
                                                </p>
                                            </td>
                                        </tr>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Dynamic Report Builder-->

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
            @storeActionData="storeActionData"
            @hideModal="TnaActionFormModal = false"
        ></TnaFormModal>
    </div>
</template>
<script>
import moment from "moment";
import TrafficLightModal from "./TrafficLightModal.vue";
import TnaFormModal from "./TnaFormModal.vue";
export default {
    name: "filterReport",
    components: {
        TrafficLightModal,
        TnaFormModal,
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            availableColumnSection: false,
            trafficLightModal: false,
            tnaReportType: "",
            TnaActionFormModal: false,
            tnaData: [],
            tnaActionData: [],
            tnaDetails: [],
            resultData: [],
            getData: [],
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
            ],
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
                                item.file_no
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
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.brand
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.season
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.order_qty)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.pcd_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.ex_factory_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.smv)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.wash_cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_fob)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.sah)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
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
            } catch (error) {
                console.log(error);
            }
        },
        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
    },

    methods: {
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

            axios
                .get("/merch/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            console.log(self.getData.view);
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            self.availableColumnChagne();
                            if (
                                self.staticReports.includes(
                                    self.getData.input.report_type
                                )
                            ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }
                        }, 1000);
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
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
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

        //start po cutting sheet
        sizeWiseQty(item, size) {
            var total = 0;

            Object.values(item).forEach((val) => {
                if (size == val["mr_product_pallete_name"]) {
                    total += parseInt(val["qty"]);
                }
            });

            return total;
        },
        dateWiseTatalQty(item) {
            var total = 0;
            Object.values(item).forEach((val) => {
                if (val["mr_product_pallete_name"] != null) {
                    total += parseInt(val["qty"]);
                }
            });
            return total;
        },
        columnWiseGrandTotal(item, size) {
            var grandTotal = 0;

            Object.values(item).forEach((val) => {
                Object.values(val).forEach((val1) => {
                    Object.values(val1).forEach((val2) => {
                        if (val2["mr_product_pallete_name"] == size) {
                            grandTotal += parseInt(val2["qty"]);
                        }
                    });
                });
            });

            return grandTotal;
        },
        rowWiseGrandTotal(item) {
            var grandTotal = 0;

            Object.values(item).forEach((val) => {
                Object.values(val).forEach((val1) => {
                    Object.values(val1).forEach((val2) => {
                        if (val2["mr_product_pallete_name"] != null) {
                            grandTotal += parseInt(val2["qty"]);
                        }
                    });
                });
            });
            return grandTotal;
        },
        //end po cutting sheet
        //start Capacity Utilization
        combainTotal(item) {
            var combainTotal = 0;

            Object.values(item).forEach((val) => {
                combainTotal += parseInt(val.bTotal);
            });

            return combainTotal;
        },
        totalCapacity(item) {
            var totalCapacity = 0;
            Object.values(item).forEach((val) => {
                totalCapacity += parseInt(val);
            });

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
            return totalUtlpercentage;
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
                    if (this.resultData.order[yermon][val]) {
                        var buy_order =
                            this.resultData.order[yermon][val].order_qty ?? 0;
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
            if (this.resultData.order[yermon][buyer]) {
                buy_order = this.resultData.order[yermon][buyer].order_qty ?? 0;
            }
            return buy_order;
        },
        totalBuyOrder(yearmonth) {
            var yermon = this.yrmn(yearmonth);

            var total_buy_order = 0;
            Object.values(this.resultData.buyers).forEach((val) => {
                if (this.resultData.order[yermon][val]) {
                    var buy_order =
                        this.resultData.order[yermon][val].order_qty ?? 0;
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
            return total_order_sah;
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
            if (this.resultData.order[yermon][buyer]) {
                buy_order = this.resultData.order[yermon][buyer].order_qty ?? 0;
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
            return balance;
        },
        SahBalanceCSS(yearmonth) {
            var balance = this.SahBalanceCalculation(yearmonth);
            return this.cssgenerator(balance);
        },
        SahBalanceData(yearmonth) {
            var balance = this.SahBalanceCalculation(yearmonth).toFixed(2);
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
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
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
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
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
    },
    mounted() {
        this.loader = true;
        this.reportPreview();
    },
};
</script>
<style scoped>
.empty-cell {
    border: none;
    background: white;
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
</style>
