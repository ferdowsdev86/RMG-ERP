<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-5">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <div class="btn-group column-hide-show" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="lar la-eye-slash"></i>
                                </button>
                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                    <div class="dropdown-item">
                                        <h6 class="bold">
                                            You can show or hide your specific column
                                        </h6>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in options.columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                <h6>{{ column.title }}</h6>
                                                <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                    <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item">
                                        <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button>
                                    </div>
                                </div>
                            </div>
                            <button @click="exportData('excel')" type="button" class="btn btn-outline-success btn-sm">Excel</button>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm"> <i class="la la-refresh"></i> Refresh </a>
                        </div>
                        <div class="col-sm-12 col-md-7 d-flex justify-content-end">
                            <div class="form-group">
                                <button type="button" @click="createModal = true" class="btn btn-primary btn-sm mr-3"><i class="las la-plus-circle"></i> Add New</button>
                            </div>
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                            </div>
                        </div>
                    </div>
                    <br />
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table class="table table-bordered table-sm" id="app-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                    <template v-if="index == 1">
                                                        <input type="text" name="filter" id="filter_category" v-model="options.filter.ref_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100px;" />
                                                    </template>
                                                    <template v-else-if="index == 2">
                                                         <v-select v-model="options.filter.unit_id"
                                                                :options="Object.values(attributes.units)"
                                                                label="name"
                                                                :reduce="(item) => item.id" id="unit_id"
                                                                placeholder="Unit"
                                                                style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                            </v-select>
                                                    </template>
                                                    <template v-else-if="index == 3">
                                                         <v-select v-model="options.filter.buyer_id"
                                                                :options="Object.values(attributes.buyers)"
                                                                label="name"
                                                                :reduce="(item) => item.id" id="buyer_id"
                                                                placeholder="Buyer"
                                                                style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                            </v-select>
                                                    </template>
                                                    <template v-else-if="index == 4">
                                                         <v-select v-model="options.filter.bank_id"
                                                                :options="Object.values(attributes.banks)"
                                                                label="name"
                                                                :reduce="(item) => item.id" id="bank_id"
                                                                placeholder="Bank"
                                                                style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                            </v-select>
                                                    </template>
                                                    <template v-else-if="index == 5">
                                                         <v-select v-model="options.filter.file_id"
                                                                :options="Object.values(attributes.files)"
                                                                label="name"
                                                                :reduce="(item) => item.id" id="file_id"
                                                                placeholder="File No."
                                                                style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                            </v-select>
                                                    </template>
                                                    <template v-else-if="index == 6">
                                                         <v-select v-model="options.filter.type"
                                                                :options="types"
                                                                label="name"
                                                                :reduce="(item) => item.value" id="type"
                                                                placeholder="Type"
                                                                style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                            </v-select>
                                                    </template>
                                                    <template v-else-if="index == 11">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                {{ column.title }} <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item">
                                                                    <div class="row">
                                                                        <div class="col-md-3">
                                                                            <label for="from_date" class="text-dark" style="font-weight: bold;">From:</label>
                                                                        </div>
                                                                        <div class="col-md-9 text-right">
                                                                            <input type="date" id="from_date" name="from" v-model="options.filter.from_date">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row my-2">
                                                                        <div class="col-md-3">
                                                                            <label for="to_date" class="text-dark" style="font-weight: bold;">To:</label>
                                                                        </div>
                                                                        <div class="col-md-9 text-right">
                                                                            <input type="date" id="to_date" name="to" v-model="options.filter.to_date">
                                                                        </div>
                                                                    </div>
                                                                    <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                    <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                     <template v-else-if="index == 12">
                                                        <input type="text" name="filter" id="filter_category" v-model="options.filter.invoice_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100%;" />
                                                    </template>
                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.status) === 7 ? 'background: #d6ffd6;' : ''">

                                                <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ parseInt(options.meta.from) + parseInt(row_index+1) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'invoices'">
                                                            <span v-html="addNewLine(row.invoices)"></span>
                                                        </template>
                                                        <template v-else-if="column.key === 'unit_id'">
                                                            {{ attributes.units[row.unit_id]?.name ?? '' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'buyer_id'">
                                                            {{ attributes.buyers[row.buyer_id]?.name ?? '' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'bank_id'">
                                                            {{ attributes.banks[row.bank_id]?.name ?? '' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'file_id'">
                                                            {{ attributes.files[row.file_id]?.name ?? '' }}
                                                        </template>
                                                    
                                                        <template v-else-if="column.key === 'type'">
                                                            <span class="badge badge-danger" v-if="row.type == 2">Discounting</span>
                                                            <span class="badge badge-success" v-else-if="row.type == 3">RF</span>
                                                        </template>
                                                    
                                                        <template v-else>
                                                            {{ row[column.key] }}
                                                        </template>
                                                    </template>
                                                    <template v-else-if="column.type === 'link'">
                                                        <a :href="column.url">{{ row[column.key] }}</a>
                                                    </template>
                                                    <template v-else-if="column.type === 'object'">
                                                        {{ column.modifier(row[column.key], row) }}
                                                    </template>

                                                    <template v-else-if="column.type === 'action'">
                                                        <div class="btn-group">
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">

                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="view(row)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                </a>

                                                            </div>
                                                        </div>
                                                        <!-- </center> -->
                                                    </template>
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
                                                    </template>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row row-pagination pt-3" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        <CreateModal
            v-if="createModal"
            @hideModal="createModal = false"
        />

        <DetailsModal
            v-if="viewModal"
            :id="view_id"
            @hideModal="viewModal = false"
        />
    </div>
</template>

<script>
import CreateModal from "./Create";
import DetailsModal from "./Details";

export default {
    name: "Discounting_List",
    components: {
        CreateModal,
        DetailsModal
    },
    data() {
        return {
            btnLoader:false,
            createModal: false,
            editModal: false,
            viewModal:false,
            createData: {},
            editData: {},
            view_id:{},
            viewLetterPrintData: [],
            letterPrintModal: false,
            types:[
                {name:'Discounting', value:2},
                {name:'RF', value:3},
            ],
            search: "",
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10,15, 20, 25, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/bank/discounting-datatable",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "ERP Code",
                        type: "text",
                        key: "ref_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "unit_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "buyer_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: "bank_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "File No.",
                        type: "text",
                        key: "file_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Type",
                        type: "text",
                        key: "type",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Total Value ($)",
                        type: "text",
                        key: "total_discount_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Interest Rate (%)",
                        type: "text",
                        key: "interest_rate",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Total Bank Charge ($)",
                        type: "text",
                        key: "total_bank_charge",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Total Prepaid Interest ($)",
                        type: "text",
                        key: "total_prepaid_interest",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: "discount_date",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Invoices",
                        type: "text",
                        key: "invoices",
                        isVisible: true,
                        orderable: true,
                        textAlign: "justify",
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign:'center'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 15,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
                exports: {
                    csv: "",
                    excel: "",
                    pdf: "",
                    print: "",
                },
                filter: {
                    ref_no: "",
                    unit_id: "",
                    buyer_id:"",
                    bank_id: '',
                    file_id: '',
                    from_date: '',
                    to_date: '',
                    type:'',
                    invoice_no:''
                },
            },
        };
    },

    props: ["attributes"],

   mounted() {
        this.getListData();
    },
    watch:{
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
        "options.filter.ref_no": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "options.filter.bank_id": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.type": function () {
            this.getListData();
        },
        "options.filter.invoice_no": function () {
            this.getListData();
        },
    },
    methods: {
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                .then((res) => {
                    this.options.responseData = res.data.data;
                    this.options.links = res.data.links;
                    this.options.meta = res.data.meta;
                    this.options.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData();
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        resetColumnHide() {
            this.options.columns.map((item) => {
                return (item.isVisible = true);
            });
        },
        async exportData(type) {
            this.options.exports.excel = type === 'excel';
            this.options.exports.csv = type === 'csv';
            await axios.get("/commercial/bank/discounting/datatable", { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                .then((response) => {
                    if (response.data.download) {
                        window.open(response.data.download, '_blank');
                        this.options.exports.excel = "";
                        this.options.exports.csv = "";
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                        this.options.filter[keyIndex] = "";
                }
            }
            this.getListData();
        },
        orderable(column) {
            if (this.defaultOrder === "") {
                this.defaultOrder = "desc";
                this.setOrderable(column.key, this.defaultOrder);
            } else if (this.defaultOrder === "desc") {
                this.defaultOrder = "asc";
                this.setOrderable(column.key, this.defaultOrder);
            } else {
                this.defaultOrder = "";
                this.setOrderable(column.key, this.defaultOrder);
            }
        },
        //End::DataTable

        view(row)
        {
            this.view_id = row.id;
            this.viewModal = true;
        },
        addNewLine(item)
        {
            let parts = item.split(', ').map(p => p.trim()).filter(p => p); // clean parts

            if (parts.length === 1) {
                return parts[0]; // just return the single item without any comma or line break
            }

            let threshold = 6;
            let result = '';

            parts.forEach((part, index) => {
                result += part;

                const isLast = index === parts.length - 1;
                const nextIsNewline = (index + 1) % threshold === 0 && !isLast;

                if (!isLast) {
                    result += nextIsNewline ? '<br>' : ', ';
                }
            });

            return result;
        },
    },
};
</script>
<style scoped>
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}

.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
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
    #amendment_section td {
        font-size: 11px;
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
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .table-title {
        background-color: #089bab;
        color: #ffffff;
    }

    .per_page {
        border: 1px solid #089bab;
    }

    .has-search {
        margin-bottom: -5px !important;
    }

    .has-search .form-control-feedback {
        position: absolute;
        width: 25px;
        height: 25px;
        pointer-events: none;
        color: #aaa;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 5px;
        margin-left: 2px;
        border-radius: 50%;
    }

    .has-search .form-control-clear {
        position: relative;
        /*z-index: 2;*/
        display: block;
        width: 27.375rem;
        height: 0;
        text-align: center;
        pointer-events: none;
        color: #aaa;
    }

    .search-input {
        border-radius: 5px !important;
        padding-left: 30px !important;
    }

    #per-page-dropdown:hover {
        background-color: #089bab !important;
        color: #ffffff !important;
    }

    .scroll {
        height: 140px;
        width: 100%;
        overflow-y: auto;
    }

    .scroll:active::-webkit-scrollbar-thumb,
    .scroll:focus::-webkit-scrollbar-thumb,
    .scroll:hover::-webkit-scrollbar-thumb {
        visibility: visible;
    }

    .scroll::-webkit-scrollbar-thumb {
        background-color: darkgrey;
        visibility: hidden;
    }

    .scroll::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    .row-pagination {
        margin-top: 0px;
    }

    .dropdown-button-menu {
        left: -50px !important;
    }

    /*Scrollable and fixed column table*/
    .table-container {
        width: 100%;
        height: 550px;
        overflow: scroll;
    }

    table#app-table th,
    table#app-table td {
        white-space: nowrap;
    }

    table#app-table tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    table#app-table td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }

    table#app-table tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    .custom-label-warning {
        background: orange !important;
        color: #fff !important;
    }
    .custom-label-success {
        background: #2fa360 !important;
        color: #fff !important;
    }
    .c-table {
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    table.c-table th {
        white-space: nowrap !important;
    }
    table.c-table td {
        white-space: nowrap !important;
    }
    span.pull-right.cursor-pointer {
        position: absolute;
        right: 0;
    }
    th.text-center.table-title {
        vertical-align: middle;
    }
    table th input {
        width: 100%;
    }
    .dropdown-menu {
    margin: 0.4rem 0 0;
    padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
    border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
    padding-right: 10px;
    margin: 0;
}
.dropdown-menu span.text-black {
    line-height: 35px;
    font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
    position: absolute;
    right: 0;
    top: 20%;
}
a.dropdown-item.btn:hover {
    background: #f1f1f1;
}
</style>
