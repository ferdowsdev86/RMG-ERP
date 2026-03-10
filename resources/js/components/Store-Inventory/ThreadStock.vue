<template>
    <div class="panel">
        <div class="row">
            <div class="panel-body">
                <div class="col-md-12 text-right">
                    <!-- <template v-if="!editData">
                        <button type="button" class="btn btn-sm btn-primary" @click="editData = !editData"><i
                                class="fa fa-edit"></i>Edit</button>
                    </template>
                    <template v-else>
                        <button type="button" class="btn btn-sm btn-success" @click="save()" :disabled="btnDisable"><i
                                class="fa " :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i>Save</button>
                        <button type="button" class="btn btn-sm btn-danger" @click="editData = !editData"><i
                                class="fa fa-times"></i>Cancel</button>
                    </template> -->
                    <button type="button" class="btn btn-sm btn-success" @click="exportExcel">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </button>


                </div>
                <div class="col-md-12 report-section-fixed pt-0">
                    <table class="table table-bordered table-sm table-head w-100">
                        <thead>
                            <tr class="text-center">
                                <th class="bg-primary text-white">Sl</th>
                                <th class="bg-primary text-white">Unit</th>
                                <th class="bg-primary text-white">Buyer</th>
                                <th class="bg-primary text-white">Supplier</th>
                                <th class="bg-primary text-white">Order No</th>
                                <th class="bg-primary text-white">Shade</th>
                                <th class="bg-primary text-white">Brand</th>
                                <th class="bg-primary text-white">Tex</th>
                                <th class="bg-primary text-white">Length</th>
                                <th class="bg-primary text-white">Type</th>
                                <th class="bg-primary text-white">UOM</th>
                                <th class="bg-primary text-white">Stock</th>
                                <th class="bg-primary text-white">Booking</th>
                            </tr>
                            <tr>
                                <td></td>
                                <td><input type="text" v-model="search_params.unit_name" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.b_name" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.sup_name" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.order_code" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.shade_name" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.thread_brand" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.tex_name" class="form-control" /></td>
                                <td></td>
                                <td><input type="text" v-model="search_params.tex_type" class="form-control" /></td>
                                <td class="text-right"><button type="button" class="btn btn-sm btn-danger"
                                        @click="resetSearch()"><i class="fa fa-undo"></i></button></td>
                                <td class="text-right font-weight-bold"><b>{{stockList.reduce((total, { stock }) =>
                                        parseFloat(total)+parseFloat(stock||0),0) }}</b></td>
                                <td class="text-right font-weight-bold"><b>{{stockList.reduce((total, { booking_qty }) =>
                                    parseFloat(total)+parseFloat(booking_qty||0),0) }}</b></td>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="pageLoader">
                                <tr>
                                    <td colspan="13" class="text-center"><i
                                            class="fa fa-spinner fa-spin fa-2x text-primary"></i></td>
                                </tr>
                            </template>
                            <template v-else>
                                <template v-if="stockList.length > 0">
                                    <tr v-for="(stock, i) in stockList" :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-center">{{ stock.unit_name }}</td>
                                        <td class="text-center">{{ stock.b_name }}</td>
                                        <td class="text-center" style="max-width: 150px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;">{{ stock.sup_name }}</td>
                                        <td class="text-center">{{ stock.order_code }}</td>
                                        <td class="text-center">{{ stock.shade_name }}</td>
                                        <td class="text-center">{{ stock.thread_brand }}</td>
                                        <td class="text-center">{{ stock.tex_name }}</td>
                                        <td class="text-center">{{ stock.length }}M</td>
                                        <td class="text-center">{{ stock.tex_type }}</td>
                                        <td class="text-center">CONE</td>
                                        <td class="text-center">
                                            <template v-if="editData">
                                                <input type="text" class="form-control" v-model="stock.stock"
                                                    @input="stock.status = 2" :id="`stock_${i}`">
                                            </template>
                                            <template v-else>
                                                {{ stock.stock }}
                                            </template>
                                        </td>
                                        <td class="text-center text-primary cursor-pointer" @click="bookingInformation(stock.id)">{{ stock.booking_qty }}</td>
                                    </tr>
                                </template>
                            </template>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="bookingInfoModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 py-1 d-flex">
                            <a class="view prev_btn-job" @click="bookingInfoModal=false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Booking Information </h5>
                        </div>
                        <div class="col-md-6 py-1 text-right">
                             <button type="button" class="btn btn-sm btn-success" @click="excelDownload()">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="col-md-12" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th style="text-align: center;">Sl</th>
                                        <th style="text-align: center;">Booking No</th>
                                        <th style="text-align: center;">Order Code</th>
                                        <th style="text-align: center;">Booking By</th>
                                        <th style="text-align: center;">Booking Qty</th>
                                        <th style="text-align: center;">Shade</th>
                                        <th style="text-align: center;">Tex</th>
                                        <th style="text-align: center;">Brand</th>
                                        <th style="text-align: center;">Booking At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="modalLoader">
                                        <tr><td colspan="9" class="text-center">...Loading</td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(booking,i) in bookingData" :key="i" class="text-center">
                                            <td style="text-align: center;">{{ i+1 }}</td>
                                            <td style="text-align: center;">&nbsp;{{ booking.mr_booking_id }}</td>
                                            <td style="text-align: center;">{{ booking.order_code }}</td>
                                            <td style="text-align: center;">{{ booking.name }}</td>
                                            <td style="text-align: center;">{{ booking.booking_qty }}</td>
                                            <td style="text-align: center;">{{ booking.shade_name }}</td>
                                            <td style="text-align: center;">{{ booking.tex_name }} ({{ booking.length }}M)</td>
                                            <td style="text-align: center;">{{ booking.thread_brand }}</td>
                                            <td style="text-align: center;">{{ dateTime(booking.created_at)}}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="4" class="text-right" style="text-align: right;"><b>Total</b></th>
                                            <th class="text-center" style="text-align: center;"><b>{{ bookingData.reduce((total,{booking_qty}) => parseFloat(total)+parseFloat(booking_qty||0),0)  }}</b></th>
                                            <th colspan="4"></th>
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
import moment from "moment-timezone";
import * as XLSX from "xlsx";
export default {
    name: "ThreadStock",
    data() {
        return {
            pageLoader: false,
            tableData: [],
            search_params: {
                unit_name: null,
                b_name: null,
                sup_name: null,
                shade_name: null,
                tex_name: null,
                thread_brand: null,
                tex_type: null,
                order_code: null
            },
            editData: false,
            btnLoader: false,
            btnDisable: false,
            bookingData:[],
            modalLoader:false,
            bookingInfoModal:false
        }
    },
    computed: {
        stockList() {
            let stock = this.tableData.length > 0 ? this.tableData.filter(item => {
                const anyConditionNonEmpty = Object.values(this.search_params).some(
                    value => value && value.trim() !== ''
                );

                if (!anyConditionNonEmpty) return true;

                return Object.entries(this.search_params).every(([key, conditionValue]) => {
                    const itemValue = (item[key] || '').toString().toLowerCase();
                    return conditionValue
                        ? itemValue.includes(conditionValue.toLowerCase().trim())
                        : true;
                });
            }) : [];
            return stock;
        }
    },
    created() {
        this.getData();
    },
    methods: {
        resetSearch() {
            this.search_params = {
                unit_name: null,
                b_name: null,
                sup_name: null,
                shade_name: null,
                tex_name: null,
                thread_brand: null,
                tex_type: null,
                order_code: null
            };
        },
        async getData() {
            this.pageLoader = true;
            this.tableData = [];
            this.editData = false;
            await axios.get(`/store_inventory/thread-stock-report`)
                .then(response => {
                    this.tableData = response.data;
                })
                .finally(error => {
                    this.pageLoader = false;
                })
        },
        async bookingInformation(id) {
            this.modalLoader = true;
            this.bookingData = [];
            this.bookingInfoModal = true;
            await axios.get(`/store_inventory/thread-stock-report/booking-info/${id}`)
                .then(response => {
                    this.bookingData = response.data;
                })
                .finally(error => {
                    this.modalLoader = false;
                })
        },
        dateTime(value)
        {
            return value ? moment(value).tz('Asia/Dhaka').format('DD-MMM-YYYY h:mm A')  : null;
        },
        async save() {
            if (this.btnDisable) return;
            if (confirm("Are you sure to save this data?")) {
                this.btnDisable = this.btnLoader = true;
                axios.post(`/store_inventory/thread-stock-update`, this.tableData)
                    .then(response => {
                        this.btnDisable = this.btnLoader = false;
                        $.notify(response.data.message, response.data.status);
                        if (response.data.status === 'success') {
                            this.editData = false;
                            this.getData();
                        }

                    })
                    .finally(() => {
                        this.btnDisable = this.btnLoader = false;
                    });
            }
        },
        exportExcel() {
            if (this.stockList.length === 0) {
                $.notify("No data available for export", "error");
                return;
            }

            // Prepare Excel data
            const data = this.stockList.map((item, index) => ({
                Sl: index + 1,
                Unit: item.unit_name || "",
                Buyer: item.b_name || "",
                Supplier: item.sup_name || "",
                "Order No": item.order_code || "",
                Shade: item.shade_name || "",
                Brand: item.thread_brand || "",
                Tex: item.tex_name || "",
                Length: item.length ? `${item.length}M` : "",
                Type: item.tex_type || "",
                UOM: "CONE",
                Stock: item.stock || "",
                Booking: item.booking_qty || ""
            }));

            // Add total row at the end
            data.push({
                Sl: "",
                Unit: "",
                Buyer: "",
                Supplier: "",
                "Order No": "",
                Shade: "",
                Brand: "",
                Tex: "",
                Length: "",
                Type: "",
                UOM: "Total",
                Stock: this.stockList.reduce((t, { stock }) => t + parseFloat(stock || 0), 0),
                Booking: this.stockList.reduce((t, { booking_qty }) => t + parseFloat(booking_qty || 0), 0)
            });

            // Create worksheet and workbook
            const worksheet = XLSX.utils.json_to_sheet(data);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Thread Stock");

            // Auto column width
            const colWidths = Object.keys(data[0]).map(key => ({
                wch: Math.max(10, key.length + 2)
            }));
            worksheet["!cols"] = colWidths;

            // Generate Excel file
            const fileName = `ThreadStock_${new Date().toISOString().slice(0, 10)}.xlsx`;
            XLSX.writeFile(workbook, fileName);
        },
        excelDownload() {
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "thread-booking-info.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            }
    },
}
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.cursor-pointer{cursor: pointer;}
</style>
