<template>
    <div>
        <div class="row" v-if="$parent.loader">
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

                        <table class="table table-borderless table-sm table-header" style="width:100%;margin: 0;">
                            <tbody>
                                <tr>
                                    <td style="width:20%;text-align:left;border: 1px solid white;" colspan="2">
                                        <button type="button" class="btn btn-sm btn-warning hidden-print"
                                            @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Print Report" style="font-size: 14px">
                                            <i class="las la-print"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </td>
                                    <td style="width:60%;text-align:center;border: 1px solid white;" colspan="16">
                                        <h4 style="font-weight: bold;text-align: center;text-transform: uppercase;margin: 0;">UD Accessories Import Summary</h4>

                                    </td>
                                    <td style="width:20%;text-align:left;border: 1px solid white;" colspan="4"></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="report-section-fixed" style="margin: 0;padding: 0;" v-on:scroll="onScroll">
                            <table class="table table-bordered table-sm content-table" border="1" style="width:100%;margin:0 0 15px 0;">

                                <tbody>
                                    <template v-if="item.local_import.length > 0">
                                        <tr class="table-warning sticky-head">
                                            <th colspan="9" style="text-align: center;font-weight: bold;font-size: 16px;border: 1px solid black;">Local Import</th>
                                        </tr>
                                        <tr class="bg-primary sticky-head2">
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;">SL No.</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">UD Number & Date</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">LC Number & Date</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;">LC Value</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Supplier Name & Address</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Goods Item Name</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Goods Quantity</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Units</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">File Number</th>
                                        </tr>
                                        <tr class="bg-primary sticky-head3">
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(1)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(2)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(3)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(4)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(5)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(6)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(7)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(8)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(9)</b></td>
                                        </tr>

                                        <template v-for="(file, fileIndex) in item.local_import">
                                            <template v-for="(ud, udIndex) in file.ud_list">
                                                <template v-for="(lc, lcIndex) in ud.lc_list">
                                                    <template v-for="(goods, goodsIndex) in lc.items">
                                                        <tr>
                                                            <!-- SL -->
                                                            <td
                                                                v-if="udIndex === 0 && lcIndex === 0 && goodsIndex === 0"
                                                                :rowspan="file.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ fileIndex+1 }}
                                                            </td>

                                                            <!-- UD -->
                                                            <td
                                                                v-if="lcIndex === 0 && goodsIndex === 0"
                                                                :rowspan="ud.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ ud.ud_no }}<br>
                                                                {{ ud.ud_date }}
                                                            </td>

                                                            <!-- LC -->
                                                            <td
                                                                v-if="goodsIndex === 0"
                                                                :rowspan="lc.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ lc.lc_number }}<br>
                                                                {{ lc.lc_date }}
                                                            </td>

                                                            <!-- LC Value -->
                                                            <td
                                                                v-if="goodsIndex === 0"
                                                                :rowspan="lc.rows"
                                                                style="font-size:9px;text-align:right;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ Number(lc.lc_value || 0).toFixed(2) }}
                                                            </td>

                                                            <!-- Supplier -->
                                                            <td
                                                                v-if="goodsIndex === 0"
                                                                :rowspan="lc.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ lc.supplier_name }}<br>
                                                                {{ lc.supplier_address }}
                                                            </td>

                                                            <!-- Goods -->
                                                            <td style="font-size:9px;vertical-align: top;border: 1px solid black;text-align: center;">
                                                                {{ goods.item_name }}
                                                            </td>

                                                            <td style="font-size:9px;text-align:right;vertical-align: top;border: 1px solid black;">
                                                                {{ Number(goods.goods_qty || 0) }}
                                                            </td>

                                                            <td style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;">
                                                                {{ goods.uom }}
                                                            </td>

                                                            <!-- File No -->
                                                            <td
                                                                v-if="udIndex === 0 && lcIndex === 0 && goodsIndex === 0"
                                                                :rowspan="file.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ file.file_no }}
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </template>

                                    </template>
                                    <template v-if="item.foreign_import.length > 0">
                                        <tr v-if="item.local_import.length > 0">
                                            <td colspan="9" style="height: 25px;border: 1px solid black;border-left: 1px solid white;border-right: 1px solid white;"></td>
                                        </tr>
                                        <tr class="table-success sticky-head">
                                            <th colspan="9" style="text-align: center;font-weight: bold;font-size: 16px;border: 1px solid black;">Foreign Import</th>
                                        </tr>
                                        <tr class="bg-primary sticky-head2">
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;">SL No.</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">UD Number & Date</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">LC Number & Date</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;">LC Value</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Supplier Name & Address</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Goods Item Name</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Goods Quantity</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Units</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">File Number</th>
                                        </tr>
                                        <tr class="bg-primary sticky-head3">
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(1)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(2)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(3)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(4)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(5)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(6)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(7)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(8)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(9)</b></td>
                                        </tr>

                                        <template v-for="(file, fileIndex) in item.foreign_import">
                                            <template v-for="(ud, udIndex) in file.ud_list">
                                                <template v-for="(lc, lcIndex) in ud.lc_list">
                                                    <template v-for="(goods, goodsIndex) in lc.items">
                                                        <tr>
                                                            <!-- SL -->
                                                            <td
                                                                v-if="udIndex === 0 && lcIndex === 0 && goodsIndex === 0"
                                                                :rowspan="file.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ fileIndex+1 }}
                                                            </td>

                                                            <!-- UD -->
                                                            <td
                                                                v-if="lcIndex === 0 && goodsIndex === 0"
                                                                :rowspan="ud.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ ud.ud_no }}<br>
                                                                {{ ud.ud_date }}
                                                            </td>

                                                            <!-- LC -->
                                                            <td
                                                                v-if="goodsIndex === 0"
                                                                :rowspan="lc.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ lc.lc_number }}<br>
                                                                {{ lc.lc_date }}
                                                            </td>

                                                            <!-- LC Value -->
                                                            <td
                                                                v-if="goodsIndex === 0"
                                                                :rowspan="lc.rows"
                                                                style="font-size:9px;text-align:right;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ Number(lc.lc_value || 0).toFixed(2) }}
                                                            </td>

                                                            <!-- Supplier -->
                                                            <td
                                                                v-if="goodsIndex === 0"
                                                                :rowspan="lc.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ lc.supplier_name }}<br>
                                                                {{ lc.supplier_address }}
                                                            </td>

                                                            <!-- Goods -->
                                                            <td style="font-size:9px;vertical-align: top;border: 1px solid black;text-align: center;">
                                                                {{ goods.item_name }}
                                                            </td>

                                                            <td style="font-size:9px;text-align:right;vertical-align: top;border: 1px solid black;">
                                                                {{ Number(goods.goods_qty || 0) }}
                                                            </td>

                                                            <td style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;">
                                                                {{ goods.uom }}
                                                            </td>

                                                            <!-- File No -->
                                                            <td
                                                                v-if="udIndex === 0 && lcIndex === 0 && goodsIndex === 0"
                                                                :rowspan="file.rows"
                                                                style="font-size:9px;text-align:center;vertical-align: top;border: 1px solid black;"
                                                            >
                                                                {{ file.file_no }}
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </template>

                                    </template>
                                    <template v-if="item.local_import.length > 0 || item.foreign_import.length > 0">
                                        <td colspan="9" style="height: 25px;border: 1px solid black;border-left: 1px solid white;border-right: 1px solid white;"></td>
                                        <tr class="table-info sticky-head">
                                            <th colspan="9" style="text-align: center;font-weight: bold;font-size: 16px;border: 1px solid black;">Summary</th>
                                        </tr>
                                         <tr class="bg-primary sticky-head2">
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Foreign LC Value</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Local LC Value</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;">Goods Item Name (Foreign)</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Quantity</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;">Goods Item Name (Local)</th>
                                            <th style="font-size:10px;text-align: center;border: 1px solid black;border-bottom: 1px solid white;white-space: nowrap;">Quantity</th>
                                            <td colspan="3" style="border: 1px solid black;border-bottom: 1px solid white;"></td>
                                        </tr>
                                        <tr class="bg-primary sticky-head3">
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(1)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(2)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(3)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(4)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(5)</b></td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;border-top: 1px solid white;"><b style="font-size:9px;">(6)</b></td>
                                            <td colspan="3" style="border: 1px solid black;border-top: 1px solid white;"></td>
                                        </tr>
                                        <tr v-for="n in item.max_rows" :key="n">
                                            <td style="font-size:9px;text-align: right;border: 1px solid black;vertical-align: top;" v-if="n===1" :rowspan="item.max_rows">{{ item.total_foreign_lc_value }}</td>
                                            <td style="font-size:9px;text-align: right;border: 1px solid black;vertical-align: top;" v-if="n===1" :rowspan="item.max_rows">{{ item.total_local_lc_value }}</td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;">{{ item.foreign_item[n-1]?.item_name ?? null}}</td>
                                            <td style="font-size:9px;text-align: right;border: 1px solid black;">{{ item.foreign_item[n-1]?.qty ?? null }}</td>
                                            <td style="font-size:9px;text-align: center;border: 1px solid black;">{{ item.local_item[n-1]?.item_name ?? null }}</td>
                                            <td style="font-size:9px;text-align: right;border: 1px solid black;">{{ item.local_item[n-1]?.qty ?? null }}</td>
                                            <td colspan="3" style="border: 1px solid black;"></td>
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
</template>

<script>
import * as XLSX from "xlsx-js-style";
export default {
    name:"UDAccessoriesImportSummary",
    props: ["item", "fields"],
    data() {
        return {
            base_url: window.location.origin,
            summary:false,
            columns:21
        };
    },
    computed:{

    },
    methods: {
        getImportTotalRows(importData) {
            if (!Array.isArray(importData)) return 0;

            return importData.reduce((total, file) => {
                return total + Number(file.rows || 0);
            }, 0);
        },
        onScroll: function (event) {

        },
        printReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/ud_report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },

        excelDownload() {
    const wb = XLSX.utils.book_new();
    const ws = {};

    const border = {
        top:    { style: "thin", color: { rgb: "000000" } },
        bottom: { style: "thin", color: { rgb: "000000" } },
        left:   { style: "thin", color: { rgb: "000000" } },
        right:  { style: "thin", color: { rgb: "000000" } },
    };

    const titleStyle = {
        alignment: { horizontal: "center", vertical: "top", wrapText: true },
        border,
        font: { bold: true, sz: 16 },
    };

    const headerStyle = {
        alignment: { horizontal: "center", vertical: "top", wrapText: true },
        border,
        font: { bold: true, sz: 10 },
    };

    const subHeaderStyle = {
        alignment: { horizontal: "center", vertical: "top", wrapText: true },
        border,
        font: { bold: true, sz: 9 },
    };

    const dataCellStyle = {
        alignment: { horizontal: "center", vertical: "top", wrapText: true },
        border,
        font: { bold: false, sz: 9 },
    };

    let aoa      = [];
    let merges   = [];
    let styleMap = []; // ✅ collect styles separately, apply after sheet_add_aoa

    const recordStyle = (r, c, style) => {
        styleMap.push({ r, c, style: JSON.parse(JSON.stringify(style)) });
    };

    const addRow = (row) => {
        aoa.push(row);
        return aoa.length - 1;
    };

    const applyStyleRow = (rowIndex, fromCol, toCol, style) => {
        for (let c = fromCol; c <= toCol; c++) {
            recordStyle(rowIndex, c, style);
        }
    };

    const addBlankRow = () => {
        const rowIndex = addRow(["", "", "", "", "", "", "", "", ""]);
        applyStyleRow(rowIndex, 0, 8, dataCellStyle);
    };

    const addImportSection = (title, importData, titleStyleObj) => {
        importData = Array.isArray(importData) ? importData : [];
        if (importData.length === 0) return;

        // ✅ Title — bold
        const titleRow = addRow([title, "", "", "", "", "", "", "", ""]);
        merges.push({ s: { r: titleRow, c: 0 }, e: { r: titleRow, c: 8 } });
        applyStyleRow(titleRow, 0, 8, titleStyleObj);

        // ✅ Header — bold
        const headerRow = addRow([
            "SL No.", "UD Number & Date", "LC Number & Date",
            "LC Value", "Supplier Name & Address",
            "Goods Item Name", "Goods Quantity", "Units", "File Number",
        ]);
        applyStyleRow(headerRow, 0, 8, headerStyle);

        // ✅ Sub-header — bold
        const subHeaderRow = addRow(["(1)", "(2)", "(3)", "(4)", "(5)", "(6)", "(7)", "(8)", "(9)"]);
        applyStyleRow(subHeaderRow, 0, 8, subHeaderStyle);

        importData.forEach((file, fileIndex) => {
            const fileStartRow = aoa.length;
            const udList = Array.isArray(file.ud_list) ? file.ud_list : [];

            udList.forEach((ud) => {
                const udStartRow = aoa.length;
                const lcList = Array.isArray(ud.lc_list) ? ud.lc_list : [];

                lcList.forEach((lc) => {
                    const lcStartRow = aoa.length;
                    const goodsList  = Array.isArray(lc.items) ? lc.items : [];

                    goodsList.forEach((goods) => {
                        const rowIndex = addRow([
                            "", "", "", "", "",
                            goods.item_name || "",
                            goods.goods_qty || "",
                            goods.uom       || "",
                            "",
                        ]);
                        applyStyleRow(rowIndex, 0, 8, dataCellStyle);
                    });

                    const lcEndRow = aoa.length - 1;

                    if (lcStartRow <= lcEndRow) {
                        aoa[lcStartRow][2] = `${lc.lc_number || ""}\n${lc.lc_date || ""}`;
                        aoa[lcStartRow][3] = lc.lc_value || "";
                        aoa[lcStartRow][4] = `${lc.supplier_name || ""}\n${lc.supplier_address || ""}`;

                        applyStyleRow(lcStartRow, 0, 8, dataCellStyle);

                        if (lcEndRow > lcStartRow) {
                            merges.push({ s: { r: lcStartRow, c: 2 }, e: { r: lcEndRow, c: 2 } });
                            merges.push({ s: { r: lcStartRow, c: 3 }, e: { r: lcEndRow, c: 3 } });
                            merges.push({ s: { r: lcStartRow, c: 4 }, e: { r: lcEndRow, c: 4 } });

                            for (let r = lcStartRow; r <= lcEndRow; r++) {
                                recordStyle(r, 2, dataCellStyle);
                                recordStyle(r, 3, dataCellStyle);
                                recordStyle(r, 4, dataCellStyle);
                            }
                        }
                    }
                });

                const udEndRow = aoa.length - 1;

                if (udStartRow <= udEndRow) {
                    aoa[udStartRow][1] = `${ud.ud_no || ""}\n${ud.ud_date || ""}`;
                    recordStyle(udStartRow, 1, dataCellStyle);

                    if (udEndRow > udStartRow) {
                        merges.push({ s: { r: udStartRow, c: 1 }, e: { r: udEndRow, c: 1 } });
                        for (let r = udStartRow; r <= udEndRow; r++) {
                            recordStyle(r, 1, dataCellStyle);
                        }
                    }
                }
            });

            const fileEndRow = aoa.length - 1;

            if (fileStartRow <= fileEndRow) {
                aoa[fileStartRow][0] = fileIndex + 1;
                aoa[fileStartRow][8] = file.file_no || "";

                recordStyle(fileStartRow, 0, dataCellStyle);
                recordStyle(fileStartRow, 8, dataCellStyle);

                if (fileEndRow > fileStartRow) {
                    merges.push({ s: { r: fileStartRow, c: 0 }, e: { r: fileEndRow, c: 0 } });
                    merges.push({ s: { r: fileStartRow, c: 8 }, e: { r: fileEndRow, c: 8 } });

                    for (let r = fileStartRow; r <= fileEndRow; r++) {
                        recordStyle(r, 0, dataCellStyle);
                        recordStyle(r, 8, dataCellStyle);
                    }
                }
            }
        });
    };

    const addSummarySection = (item) => {
        // ✅ Summary title — bold
        const titleRow = addRow(["Summary", "", "", "", "", "", "", "", ""]);
        merges.push({ s: { r: titleRow, c: 0 }, e: { r: titleRow, c: 8 } });
        applyStyleRow(titleRow, 0, 8, titleStyle);

        // ✅ Header — bold
        const headerRow = addRow([
            "Foreign LC Value", "Local LC Value",
            "Goods Item Name (Foreign)", "Quantity",
            "Goods Item Name (Local)", "Quantity",
            "", "", "",
        ]);
        applyStyleRow(headerRow, 0, 8, headerStyle);

        // ✅ Sub-header — bold
        const subHeaderRow = addRow(["(1)", "(2)", "(3)", "(4)", "(5)", "(6)", "", "", ""]);
        applyStyleRow(subHeaderRow, 0, 8, subHeaderStyle);

        const maxRows  = Number(item.max_rows || 1);
        const startRow = aoa.length;

        for (let i = 0; i < maxRows; i++) {
            const foreignItem = Array.isArray(item.foreign_item) ? item.foreign_item[i] || {} : {};
            const localItem   = Array.isArray(item.local_item)   ? item.local_item[i]   || {} : {};

            const rowIndex = addRow([
                i === 0 ? item.total_foreign_lc_value || "" : "",
                i === 0 ? item.total_local_lc_value   || "" : "",
                foreignItem.item_name || "",
                foreignItem.qty       || "",
                localItem.item_name   || "",
                localItem.qty         || "",
                "", "", "",
            ]);
            applyStyleRow(rowIndex, 0, 8, dataCellStyle);
        }

        const endRow = aoa.length - 1;

        if (endRow > startRow) {
            merges.push({ s: { r: startRow, c: 0 }, e: { r: endRow, c: 0 } });
            merges.push({ s: { r: startRow, c: 1 }, e: { r: endRow, c: 1 } });

            for (let r = startRow; r <= endRow; r++) {
                recordStyle(r, 0, dataCellStyle);
                recordStyle(r, 1, dataCellStyle);
            }
        }
    };

    const reportData = Array.isArray(this.item) ? this.item : [this.item];

    reportData.forEach((item, index) => {
        if (!item) return;

        const localImport   = Array.isArray(item.local_import)   ? item.local_import   : [];
        const foreignImport = Array.isArray(item.foreign_import) ? item.foreign_import : [];

        if (index > 0) addBlankRow();

        if (localImport.length > 0) {
            addImportSection("Local Import", localImport, titleStyle);
        }

        if (foreignImport.length > 0) {
            if (localImport.length > 0) addBlankRow();
            addImportSection("Foreign Import", foreignImport, titleStyle);
        }

        if (localImport.length > 0 || foreignImport.length > 0) {
            addBlankRow();
            addSummarySection(item);
        }
    });

    // ✅ Add AOA first, THEN apply styles
    XLSX.utils.sheet_add_aoa(ws, aoa, { origin: "A1" });

    // ✅ Apply all collected styles after sheet_add_aoa
    styleMap.forEach(({ r, c, style }) => {
        const ref = XLSX.utils.encode_cell({ r, c });
        if (!ws[ref]) ws[ref] = { t: "s", v: "" };
        ws[ref].s = style;
    });

    ws["!merges"] = merges;

    ws["!cols"] = [
        { wch: 8  },
        { wch: 24 },
        { wch: 26 },
        { wch: 16 },
        { wch: 40 },
        { wch: 28 },
        { wch: 16 },
        { wch: 12 },
        { wch: 18 },
    ];

    ws["!rows"] = aoa.map(() => ({ hpt: 28 }));

    XLSX.utils.book_append_sheet(wb, ws, "Import Report");
    XLSX.writeFile(wb, "ud_accessories_import_summary_report.xlsx");
},
    },
}
</script>

<style scoped>
.sticky-head{
    position: sticky;
    top: 0;
}
.sticky-head2{
    position: sticky;
    top: 38px;
}
.sticky-head3{
    position: sticky;
    top: 65px;
}
</style>
