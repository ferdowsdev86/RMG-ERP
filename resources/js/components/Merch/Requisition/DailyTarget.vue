<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add
                        New</button>
                </div>
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button"
                                        class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                            :key="show_per_page_index" class="dropdown-item"
                                            @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable"
                                    class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input"
                                        v-model.trim="options.request.search" autofocus
                                        placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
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
                                                    <th nowrap class="text-center table-title"
                                                        v-for="(column, index) in options.columns"
                                                        v-if="column.isVisible" :key="index">
                                                        <template v-if="column.isFilter">
                                                            <input type="text" v-model="options.filter[column.key]" class="bg-white filter-input" autocomplete="off" :placeholder="column.title" >
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                            <template v-if="column.orderable">
                                                                <span class="pull-right cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </template>

                                                        
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData"
                                                    :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign}`"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            {{ row[column.key] }}
                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'component'">
                                                            <component :is="column.componentName"
                                                                :value="row[column.key]" />
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown"
                                                                    aria-haspopup="true" aria-expanded="true"
                                                                    title="Action" @click.prevent="closeAction">
                                                                    <i
                                                                        class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row)"><i
                                                                            class="ace-icon fa fa-pencil bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="deleteItem(row)"><i
                                                                            class="text-danger fa fa-trash bigger-120"></i>
                                                                        <span class="text-black">Delete</span>
                                                                    </a>

                                                                </div>
                                                            </div>
                                                            <!-- </center> -->
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                                            <span :class="column.className"
                                                                v-html="column.modifier(row[column.key], row)"></span>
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
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                    <i class="las la-angle-double-left"></i> First </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                    title="Previous">
                                                    <i class="las la-angle-left"></i>
                                                </a>
                                            </li>

                                            <template
                                                v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                <li class="page-item"
                                                    :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                    <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                        {{ pagination.label }}
                                                    </a>
                                                </li>
                                            </template>

                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" title="Next"
                                                    @click.prevent="getListData(options.links.next)">
                                                    <i class="las la-angle-right"></i>
                                                </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.last)">
                                                    Last <i class="las la-angle-double-right"></i> </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>


                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show"
            style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white"
                            id="modal-title-right"> {{
                            modalTitle }} </h5>
                        <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.unit_id" :options="attributes.unit"
                                                    label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id"
                                                    id="hr_unit_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="hr_unit_id">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group has-required has-float-label">
                                                <input type="date" id="target_date" class="form-control text-right"
                                                    v-model="fields.target_date" autocomplete="off" />
                                                <label for="target_date">Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="number" min="0" id="target" class="form-control text-right"
                                                    v-model="fields.target" autocomplete="off" />
                                                <label for="target">Target</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="number" min="0" id="manpower"
                                                    class="form-control text-right" v-model="fields.manpower"
                                                    autocomplete="off" />
                                                <label for="manpower">Man Power</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="number" min="0" id="working_hour"
                                                    class="form-control text-right" v-model="fields.working_hr"
                                                    autocomplete="off" />
                                                <label for="working_hour">Working Hour</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button type="button" data-dismiss="modal"
                                                class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i
                                                    class="las la-times"></i> Close</button>
                                            <button type="button" id="splTrackDone"
                                                class="btn btn-primary btn-sm text-white" @click="save()"><i
                                                    v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else
                                                    class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update'
                                                }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>
export default {
    name: 'DailyBankLcCharge',
    data() {
        return {
            btnLoader: false,
            dialog: false,
            viewModal: false,
            modalType: 'Add',
            modalTitle: '',
            fields: {},
            lc_list: [],
            viewData: [],
            editIndex: '',
            url: window.location.origin,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/sample/daily-target-data",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: "target_date",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "unit",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Target",
                        type: "text",
                        key: "target",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Man Power",
                        type: "text",
                        key: "manpower",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Woring Hour",
                        type: "text",
                        key: "working_hr",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: 'center'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 20,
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
                filter: {},
            },
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();

    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.target_date": function () {
            this.getListData();
        },
        "options.filter.unit": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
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
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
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
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request),
            };

            if (type === "print") {
                this.printFunction(url + "&q=" + JSON.stringify(params));
            } else {
                window.open(url + "&q=" + JSON.stringify(params), "_blank");
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === "status") {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = "";
                    }
                }
            }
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
        openDropDown(row_index) {
            this.closeAction();
            this.$nextTick(function () {
                let e = event;
                $("#open-dropdown-" + row_index).css({ left: e.pageX - 0, top: e.pageY - 300 });
            });

            document.getElementById("open-dropdown-" + row_index).classList.toggle("show");
        },
        closeAction() {
            let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        //End::DataTable

        addItem() {
            this.fields = {
                id: "",
                unit_id: "",
                target: "",
                manpower: "",
                working_hr: "",
                target_date: ""
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Daily Target Add`;
            this.editIndex = '';
        },
        editItem(data) {
            this.fields = {...data};
            this.fields.unit_id = parseInt(data.unit_id);
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Daily Target Edit`;
        },

        save() {

            // Validate required fields
            if (!this.fields.unit_id) {
                return $.notify('Unit is required', 'error');
            }

            if (!this.fields.target_date) {
                return $.notify('Date is required', 'error');
            }

            if (!this.fields.target || parseFloat(this.fields.target) < 0) {
                return $.notify('Target is required', 'error');
            }

            if (!this.fields.manpower || parseFloat(this.fields.manpower) < 0) {
                return $.notify('Manpower is required', 'error');
            }

            if (!this.fields.working_hr || parseFloat(this.fields.working_hr) < 0) {
                return $.notify('Working hour is required', 'error');
            }

            this.btnLoader = true;

            axios.post(this.url + '/merch/sample/daily-target-update', this.fields)
                .then(res => {
                    this.btnLoader = false;
                    $.notify(res.data.message, res.data.status);

                    if (res.data.status === 'success') {
                        this.dialog = false;
                        this.getListData();
                    }
                })
                .catch(err => {
                    this.btnLoader = false;
                    console.log(err);
                    $.notify('Something went wrong', 'error');
                });
        },

        deleteItem(data) {
            if (confirm(`Are you sure to delete this data`)) {
                axios.delete( this.url + '/merch/sample/daily-target-delete/' + data.id)
                    .then(res => {
                        $.notify(res.data.message, res.data.status);
                        this.getListData();
                    })
                    .catch(err => {
                        console.log(err);
                    });
            }
        }

    }
}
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
    z-index: 99999;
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

.v-data-table>.v-data-table__wrapper>table>tbody>tr>td,
.v-data-table>.v-data-table__wrapper>table>tfoot>tr>td,
.v-data-table>.v-data-table__wrapper>table>thead>tr>td {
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

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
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
</style>
