<template>
    <div class="row">
        <div class="col-md-12">


            <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <br/>
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm c-table" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                        {{ column.title }}

                                                        <template v-if="column.orderable">
                                                            <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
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
                                                            <component :is="column.componentName" :value="row[column.key]" />
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row,  options.responseData.indexOf(row))"><i
                                                                            class="text-primary fa fa-pencil bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="billOfDraftReport(row,  options.responseData.indexOf(row))"><i
                                                                            class="text-success fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">Bill Of Draft</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="showBenificiaryAttestation(row.id)"><i
                                                                            class="text-primary fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">Beneficiary's Attestation</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="showMenaCoc(row.id)"><i
                                                                            class="text-warning fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">MENA COC</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="dhlForwardingView(row.id)"><i
                                                                            class="text-info fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">DHL Forwarding</span>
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
        <DHLForwarding v-if="dhlForwarding" :item="dhlForwardingData" @hideModal="dhlForwarding = false" />
<FormModal v-if="FormModal" :item="formData" @hideModal="FormModal = false"  @getData="setData"/>
<BillOfDraftModal v-if="BillOfDraftModal" :item="billOfDraftData" @hideModal="BillOfDraftModal = false" />

<BenificiaryAttestationModal v-if="benisiciaryAttestationData" :data="benisiciaryAttestationData" @hideModal="benisiciaryAttestationData = null" />
<MenaCocModal v-if="menaCocData" :data="menaCocData" @hideModal="menaCocData = null" />
    </div><!-- /.page-content -->
</template>

<script>
import FormModal from './FormModal';
import BillOfDraftModal from './BIllOfDraftModal';
import BenificiaryAttestationModal from './BenificiaryAttestationModal';
import MenaCocModal from './MenaCocModal';
import DHLForwarding from './DHLForwarding';
export default {
    name: "CustomInfo",
    components: {
        FormModal,
        BillOfDraftModal,
        BenificiaryAttestationModal,
        MenaCocModal,DHLForwarding
    },
    data() {
        return {

            fields:{
                id:"",
                file_id:"",
                invoice_no:"",
            },
            tableClass:false,
            FormModal:false,
            BillOfDraftModal:false,
            dhlForwarding:false,
            tableData:[],
            formData:[],
            billOfDraftData:[],
            dhlForwardingData:{},
            editIndex:"",
            search: "",
            delayTimeout:null,

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/export/export-document/invoice-list",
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
                        textAlign:'center'
                    },
                    {
                        title: "File No.",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "b_shortname",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Invoice No.",
                        type: "text",
                        key: "invoice_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "SC/LC No",
                        type: "text",
                        key: "elc_no",
                        isVisible: true,
                        orderable: false,
                        textAlign:'left'
                    },
                    {
                        title: "Country",
                        type: "text",
                        key: "cnt_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Custom Noting",
                        type: "text",
                        key: "cus_noting_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Assessment Date",
                        type: "text",
                        key: "assessment_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Examine Date",
                        type: "text",
                        key: "examine_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Exp Release Date",
                        type: "text",
                        key: "exp_release_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Ex-Factory Date",
                        type: "text",
                        key: "ex_factory_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Feeder Mode",
                        type: "text",
                        key: "feeder_mode",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Shipping Bill No.",
                        type: "text",
                        key: "shipping_bill_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Shipping Bill Date",
                        type: "text",
                        key: "shipping_bill_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Shipping Discount",
                        type: "text",
                        key: "shipping_discount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Passbook Vol No",
                        type: "text",
                        key: "passbook_vol_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Passbook Page No",
                        type: "text",
                        key: "passbook_page_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Feeder Amount",
                        type: "text",
                        key: "feeder_amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "LC Receive Date",
                        type: "text",
                        key: "lc_receive_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL No",
                        type: "text",
                        key: "bl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "BL Date",
                        type: "text",
                        key: "bl_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL Release Date",
                        type: "text",
                        key: "bl_release_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL Surrender Date",
                        type: "text",
                        key: "bl_surrender_dt",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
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
                filter: {},

            },
            benisiciaryAttestationData: null,
            menaCocData: null,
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
            clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    this.getListData();
                }, 800);
        },
        "options.filter.lc_code": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
    },
    created() {
        // this.tableData = this.attributes.export;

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
    },

    methods: {
        //Start::DataTable

        showBenificiaryAttestation(exportId) {
            axios.get(`/commercial/export/export-document/benificiary-attestation/${exportId}`)
                .then(response => {
                    if (response.status == 200) {
                        this.benisiciaryAttestationData = response.data;
                    }
                })
                .catch(error => {
                    $.notify("Something went wrong!");
                })
        },

        showMenaCoc(exportId) {
            axios.get(`/commercial/export/export-document/mena-coc/${exportId}`)
                .then(response => {
                    if (response.status == 200) {
                        this.menaCocData = response.data;
                    }
                })
                .catch(error => {
                    $.notify("Something went wrong!");
                })
        },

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


        editItem(data, k)
        {
            try{

                this.FormModal = true;
                this.editIndex = k;
                this.formData = data;
            } catch (e){
                console.log(e)
            }
        },
        billOfDraftReport(data, k)
        {
            try{
                this.BillOfDraftModal = true;

                var export_master_id = data.id;


                axios.get('/commercial/export/export-document/bill-of-lading/'+export_master_id)
                .then((response) => {
                    if(response.data.type === 'success'){
                        this.billOfDraftData = response.data.export;
                        console.log(this.billOfDraftData)

                    }

                })

            } catch (e){
                console.log(e)
            }
        },
        setData(value){
            var k = this.editIndex;
            this.getListData();
            // this.filteredData[k].cus_noting = value.cus_noting;
            // this.filteredData[k].assessment_date = value.assessment_date;
            // this.filteredData[k].examine_date = value.examine_date;
            // this.filteredData[k].exp_release_date = value.exp_release_date;
            // this.filteredData[k].ex_factory_date = value.ex_factory_date;
            // this.filteredData[k].feeder_mode = value.feeder_mode;
            // this.filteredData[k].shipping_bill_no = value.shipping_bill_no;
            // this.filteredData[k].shipping_bill_date = value.shipping_bill_date;
            // this.filteredData[k].shipping_discount = value.shipping_discount;
            // this.filteredData[k].passbook_vol_no = value.passbook_vol_no;
            // this.filteredData[k].passbook_page_no = value.passbook_page_no;
            // this.filteredData[k].feeder_amount = value.feeder_amount;
            // this.filteredData[k].lc_receive_date = value.lc_receive_date;
            // this.filteredData[k].bl_no = value.bl_no;
            // this.filteredData[k].bl_date = value.bl_date;
            // this.filteredData[k].bl_release_date = value.bl_release_date;
            // this.filteredData[k].bl_surrender_date = value.bl_surrender_date;
            // this.filteredData[k].import_from_epz = value.import_from_epz;

        },
        dhlForwardingView(id)
        {
            this.dhlForwardingData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + id)
                    .then((response) => {
                        this.dhlForwardingData = response.data;
                        this.dhlForwarding = true;
                    });
            } catch (e) {
                console.log(e);
            }
        }

    }
};
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.c-table td{
    white-space:nowrap;
}
.custom-input-div{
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
.sticky-head{
    position:sticky;
    top:0;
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
.c-table{

}

table.c-table thead th{
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span{
    position: absolute;
    right: 0;
}
</style>
