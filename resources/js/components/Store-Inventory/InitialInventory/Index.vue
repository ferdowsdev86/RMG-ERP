<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-12">
                    <app-datatable :options="options" />
                </div>
                <v-app>
                    <!-- start pi modal -->
                    <v-dialog v-model="dialog" persistent max-width="800px">
                        <v-card>
                            <v-card-title class="modal-card-title" style="padding: 2px 24px 2px !important;">
                                <div class="d-flex justify-content-between"
                                    style="align-items: center; padding-bottom: 2px; width: 100%; font-family: 'Times New Roman', serif;">
                                    <h3 style="color: #25a7b5; font-weight: bold; font-family: 'Times New Roman', serif;">
                                        Initial Inventory
                                    </h3>
                                </div>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container class="px-0">
                                    <div class="row border">
                                        <div class="col-12">
                                            <table class="table table-sm table-bordered table-hover"
                                                style="display: table; margin-bottom: 0rem;">
                                                <thead></thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="col">
                                                            Invoice No
                                                        </th>
                                                        <td>
                                                            {{ fields.inv_no }}
                                                        </td>
                                                        <th scope="col">
                                                            Gate In No
                                                        </th>
                                                        <td>
                                                            {{ fields.gate_in_code }}
                                                        </td>
                                                        <th scope="col">
                                                            Challan No
                                                        </th>
                                                        <td>
                                                            {{ fields.challan_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>

                                                        <th scope="col">
                                                            PKG Qty
                                                        </th>
                                                        <td>
                                                            {{ fields.package }}
                                                        </td>
                                                        <th scope="col">
                                                            PKG Uom
                                                        </th>
                                                        <td>
                                                            {{ fields.pkg_uom }}
                                                        </td>
                                                        <th scope="col">
                                                            Value
                                                        </th>
                                                        <td>
                                                            {{ fields.pkg_value }}
                                                        </td>
                                                    </tr>
                                                    <tr>

                                                        <th scope="col">
                                                            Ship Mode
                                                        </th>
                                                        <td>
                                                            {{ fields.shipping_mode_name }}
                                                        </td>
                                                        <th scope="col">
                                                            BL No
                                                        </th>
                                                        <td>
                                                            {{ fields.transp_doc_no1 }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-12">
                                            <div class="w-100 table-responsive" style="max-height: 385px;">
                                                <table class="table table-sm table-bordered table-hover"
                                                    style="display: table; margin-bottom: 0rem;">
                                                    <thead>
                                                        <tr class="sticky-top" style="background: aliceblue;">
                                                            <th scope="col" class="text-center">
                                                                PI NO
                                                            </th>
                                                            <th scope="col" class="text-center">
                                                                Item
                                                            </th>
                                                            <th scope="col" class="text-center">
                                                                Color
                                                            </th>
                                                            <th scope="col" class="text-center">
                                                                Article
                                                            </th>
                                                            <th scope="col" class="text-center">
                                                                Challan Qty
                                                            </th>
                                                            <th scope="col" class="text-center" style="width:120px;"
                                                                v-if="parseInt(fields.mr_cat_id) === 1">
                                                                Receive Qty
                                                            </th>
                                                            <th scope="col" class="text-center" style="width: 105px;"
                                                                v-if="parseInt(fields.mr_cat_id) === 1">
                                                                Width
                                                            </th>
                                                            <th scope="col" class="text-center">
                                                                UOM
                                                            </th>
                                                            <th v-if="parseInt(fields.mr_cat_id) === 1" scope="col"
                                                                class="text-center" style="width: 105px;">
                                                                Roll Qty
                                                            </th>
                                                            <th scope="col" style="width: 105px;" class="text-center"
                                                                v-else>
                                                                Qty
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <tr v-for="(item, j) in fields.pi_data" :key="j">
                                                            <td class="text-center">{{ item.pi_no }}</td>
                                                            <td class="text-center">{{ item.item_name }}</td>
                                                            <td class="text-center"> {{ item.clr_name }}</td>
                                                            <td class="text-center"> {{ item.article_name }}</td>
                                                            <td class="text-center"> {{ item.qty }}</td>
                                                            <td :class="item.act_qty ? 'table-warning' : 'table-danger'"
                                                                v-if="parseInt(fields.mr_cat_id) === 1">
                                                                <input type="text" v-model="item.act_qty"
                                                                    class="form-control text-center bg-white"
                                                                    autocomplete="off"
                                                                    style="text-align: center;width:120px;" />
                                                            </td>
                                                            <td :class="item.cutable_witdh ? 'table-warning' : 'table-danger'"
                                                                v-if="parseInt(fields.mr_cat_id) === 1">
                                                                <input type="number" v-model="item.cutable_witdh"
                                                                    class="form-control text-center bg-white" id="width"
                                                                    style="text-align: center;" />
                                                            </td>
                                                            <td class="text-center">{{ item.pi_uom }}</td>
                                                            <td
                                                                :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                <input type="text" v-model="item.receive_qty"
                                                                    class="form-control text-center bg-white"
                                                                    autocomplete="off" style="text-align: center;" />
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row" style="justify-content: space-around;">
                                        <div class="col-4" v-for="(
                                                                                file, file_key
                                                                            ) in fields.files" :key="file_key">
                                            <img class="" :src="url + file.file" alt="Image Not Found"
                                                style="max-height: 150px;" />
                                        </div>
                                    </div>
                                </v-container>

                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="dialog = false">
                                    Close
                                </v-btn>
                                <v-btn color="blue darken-1" style="color: white;" @click="save">
                                    Save
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end pi modal -->

                    <!-- start item, color and article modal -->
                    <v-dialog v-model="fab_dialog" persistent max-width="800px">
                        <v-card>
                            <v-card-title class="modal-card-title" style="padding: 2px 24px 2px !important;">
                                <div class="d-flex justify-content-between"
                                    style="align-items: center; padding-bottom: 2px; width: 100%; font-family: 'Times New Roman', serif;">
                                    <h3 style="color: #25a7b5; font-weight: bold; font-family: 'Times New Roman', serif;">
                                        Initial Inventory
                                    </h3>
                                </div>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container class="px-0">
                                    <div class="row border">
                                        <div class="col-12">
                                            <table class="table table-sm table-bordered table-hover"
                                                style="display: table; margin-bottom: 0rem;">
                                                <thead></thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="col">
                                                            Invoice No
                                                        </th>
                                                        <td>
                                                            {{ fields.inv_no }}
                                                        </td>
                                                        <th scope="col">
                                                            Gate In No
                                                        </th>
                                                        <td>
                                                            {{ fields.gate_in_code }}
                                                        </td>
                                                        <th scope="col">
                                                            Challan No
                                                        </th>
                                                        <td>
                                                            {{ fields.challan_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>

                                                        <th scope="col">
                                                            PKG Qty
                                                        </th>
                                                        <td>
                                                            {{ fields.package }}
                                                        </td>
                                                        <th scope="col">
                                                            PKG Uom
                                                        </th>
                                                        <td>
                                                            {{ fields.pkg_uom }}
                                                        </td>
                                                        <th scope="col">
                                                            Value
                                                        </th>
                                                        <td>
                                                            {{ fields.pkg_value }}
                                                        </td>
                                                    </tr>
                                                    <tr>

                                                        <th scope="col">
                                                            Ship Mode
                                                        </th>
                                                        <td>
                                                            {{ fields.shipping_mode_name }}
                                                        </td>
                                                        <th scope="col">
                                                            BL No
                                                        </th>
                                                        <td>
                                                            {{ fields.transp_doc_no1 }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-12">
                                            <ul class="nav nav-pills mb-3 pl-0" id="pills-tab" role="tablist">
                                                <!-- <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="pills-color-wise-tab"
                                                        data-toggle="pill" data-target="#pills-color-wise" type="button"
                                                        role="tab" aria-controls="pills-color-wise" aria-selected="false"
                                                        @click="fields.pi_or_color_wise = 'color_wise'">Color Wise</button>
                                                </li> -->
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="pills-pi-tab" data-toggle="pill"
                                                        data-target="#pills-pi" type="button" role="tab"
                                                        aria-controls="pills-pi" aria-selected="true"
                                                        @click="fields.pi_or_color_wise = 'pi_wise'">PI Wise</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content" id="pills-tabContent">
                                                <!-- <div class="tab-pane fade show active" id="pills-color-wise" role="tabpanel"
                                                    aria-labelledby="pills-color-wise-tab">
                                                    <div class="w-100 table-responsive" style="max-height: 385px;">
                                                        <table class="table table-sm table-bordered table-hover"
                                                            style="display: table; margin-bottom: 0rem;">
                                                            <thead>
                                                                <tr class="sticky-top" style="background: aliceblue;">
                                                                    <th scope="col" class="text-center">
                                                                        Item
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Color
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Article
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Challan Qty
                                                                    </th>
                                                                    <th scope="col" class="text-center" style="width:120px;"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        Receive Qty
                                                                    </th>
                                                                    <th scope="col" class="text-center"
                                                                        style="width: 105px;"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        Width
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        UOM
                                                                    </th>
                                                                    <th v-if="parseInt(fields.mr_cat_id) === 1" scope="col"
                                                                        class="text-center" style="width: 105px;">
                                                                        Roll Qty
                                                                    </th>
                                                                    <th scope="col" style="width: 105px;"
                                                                        class="text-center" v-else>
                                                                        Qty
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>

                                                                <tr v-for="(item, j) in fields.item_color_article_data"
                                                                    :key="j">
                                                                    <td class="text-center">{{ item.item_name }}</td>
                                                                    <td class="text-center"> {{ item.clr_name }}</td>
                                                                    <td class="text-center"> {{ item.article_name }}</td>
                                                                    <td class="text-center"> {{ item.qty }}</td>
                                                                    <td :class="item.act_qty ? 'table-warning' : 'table-danger'"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        <input type="text" v-model="item.act_qty"
                                                                            class="form-control text-center bg-white"
                                                                            autocomplete="off"
                                                                            style="text-align: center;width:120px;" />
                                                                    </td>
                                                                    <td :class="item.cutable_witdh ? 'table-warning' : 'table-danger'"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        <input type="number" v-model="item.cutable_witdh"
                                                                            class="form-control text-center bg-white"
                                                                            id="width" style="text-align: center;" />
                                                                    </td>
                                                                    <td class="text-center">{{ item.pi_uom }}</td>
                                                                    <td
                                                                        :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" v-model="item.receive_qty"
                                                                            class="form-control text-center bg-white"
                                                                            autocomplete="off"
                                                                            style="text-align: center;" />
                                                                    </td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div> -->
                                                <div class="tab-pane fade show active" id="pills-pi" role="tabpanel"
                                                    aria-labelledby="pills-pi-tab">
                                                    <div class="w-100 table-responsive" style="max-height: 385px;">
                                                        <table class="table table-sm table-bordered table-hover"
                                                            style="display: table; margin-bottom: 0rem;">
                                                            <thead>
                                                                <tr class="sticky-top" style="background: aliceblue;">
                                                                    <th scope="col" class="text-center">
                                                                        PI NO
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Item
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Color
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Article
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        Challan Qty
                                                                    </th>
                                                                    <th scope="col" class="text-center" style="width:120px;"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        Receive Qty
                                                                    </th>
                                                                    <th scope="col" class="text-center"
                                                                        style="width: 105px;"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        Width
                                                                    </th>
                                                                    <th scope="col" class="text-center">
                                                                        UOM
                                                                    </th>
                                                                    <th v-if="parseInt(fields.mr_cat_id) === 1" scope="col"
                                                                        class="text-center" style="width: 105px;">
                                                                        Roll Qty
                                                                    </th>
                                                                    <th scope="col" style="width: 105px;"
                                                                        class="text-center" v-else>
                                                                        Qty
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>

                                                                <tr v-for="(item, j) in fields.pi_data" :key="j">
                                                                    <td class="text-center">{{ item.pi_no }}</td>
                                                                    <td class="text-center">{{ item.item_name }}</td>
                                                                    <td class="text-center"> {{ item.clr_name }}</td>
                                                                    <td class="text-center"> {{ item.article_name }}</td>
                                                                    <td class="text-center"> {{ item.qty }}</td>
                                                                    <td :class="item.act_qty ? 'table-warning' : 'table-danger'"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        <input type="text" v-model="item.act_qty"
                                                                            class="form-control text-center bg-white"
                                                                            autocomplete="off"
                                                                            style="text-align: center;width:120px;" />
                                                                    </td>
                                                                    <td :class="item.cutable_witdh ? 'table-warning' : 'table-danger'"
                                                                        v-if="parseInt(fields.mr_cat_id) === 1">
                                                                        <input type="number" v-model="item.cutable_witdh"
                                                                            class="form-control text-center bg-white"
                                                                            id="width" style="text-align: center;" />
                                                                    </td>
                                                                    <td class="text-center">{{ item.pi_uom }}</td>
                                                                    <td
                                                                        :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" v-model="item.receive_qty"
                                                                            class="form-control text-center bg-white"
                                                                            autocomplete="off"
                                                                            style="text-align: center;" />
                                                                    </td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row" style="justify-content: space-around;">
                                        <div class="col-4" v-for="(
                                                                                file, file_key
                                                                            ) in fields.files" :key="file_key">
                                            <img class="" :src="url + file.file" alt="Image Not Found"
                                                style="max-height: 150px;" />
                                        </div>
                                    </div>
                                </v-container>

                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="fab_dialog = false">
                                    Close
                                </v-btn>
                                <v-btn color="blue darken-1" style="color: white;" @click="save">
                                    Save
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end item, color and article modal -->
                </v-app>
            </div>
        </div>
        <RollEntryModal v-if="rollEntryModal" :data="rollEntryData" :fields="fields" @hideModal="rollEntryModal = false" />
        <AccEntryModal v-if="accEntryModal" :data="accEntryData" @hideModal="accEntryModal = false" />
        <!-- <AccEntryModal v-if="accEntryModal" :data="accEntryData" :item="accEntrySelectedItem" @hideModal="accEntryModal = false" /> -->
    </div>
</template>

<script>
import RollEntryModal from "./RollEntryModal";
import AccEntryModal from "./AccEntryModal";

export default {
    name: "Initial_inventory_List",
    components: {
        RollEntryModal,
        AccEntryModal,
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            dialog: false,
            fab_dialog: false,
            rollEntryModal: false,
            rollEntryData: {},
            rollEntrySelectedItem: null,
            accEntryModal: false,
            accEntryData: {},
            accEntrySelectedItem: null,
            tableData: [],
            inputField: {
                gate_in_id: null,
                pi_data: [],
                file_data: [],
                selected_index: null,
                mr_cat_id: "",
                import_master_id: null,
                package: null,
                pkg_uom_id: null,
                width: null,
            },
            fields: {},
            errors: {},
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable: false
                    },
                    {
                        title: 'ILC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        /*key: 'imp_code',*/
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Gate In No',
                        type: 'component',
                        key: 'gate_in_code',
                        isVisible: true,
                        orderable: false,
                        rowValues: true,
                        componentName: 'gate-in-action'
                    },
                    {
                        title: 'Challan No',
                        type: 'text',
                        key: 'challan_no',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'PKG Qty',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'PKG Uom',
                        type: 'text',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'pkg_value',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Ship Mode',
                        type: 'text',
                        key: 'shipping_mode_name',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'action',
                        isVisible: true,
                        componentName: 'roll-action'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: window.location.origin + '/store_inventory/initial_inventory/export-csv',
                    excel: window.location.origin + '/store_inventory/initial_inventory/export-excel',
                    pdf: window.location.origin + '/store_inventory/initial_inventory/pdf',
                    print: window.location.origin + '/store_inventory/initial_inventory/print',
                },
                filter: {},
            },
        };
    },
    props: [],
    created() {
        //this.tableData = this.data;
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function () {
            this.getListData()
        },
    },
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
        this.getListData()
    },
    methods: {
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.url + "/store_inventory/initial_inventory/list", { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = res.data.data
                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        /*getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get(this.url + "/store_inventory/initial_inventory/list", {
                    params: {
                        search: self.search,
                        columns: self.headers,
                        sortBy: sortBy[0],
                        sortDesc: sortDesc[0],
                        page: page,
                        itemsPerPage: itemsPerPage,
                    },
                })
                .then((response) => {
                    // console.log(response.data);
                    self.tableData = response.data.data;
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                    if(self.search.trim().length === 9 && self.tableData.length === 1){
                        let item = self.tableData[0];
                        this.color_wise_insertion(item);
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },*/
        color_wise_insertion(item) {
            this.fields = {};
            axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/get_pi_info/" +
                    item.id +
                    "/" +
                    item.gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.fields = response.data.item_data;
                        this.inputField.selected_index = this.options.responseData.indexOf(item);
                        if (item.mr_cat_id.split(',').includes('1')) {
                            this.fields.pi_or_color_wise = 'pi_wise';
                            this.fab_dialog = true;
                        } else {
                            this.fields.pi_or_color_wise = null;
                            this.dialog = true;
                        }
                    }
                });
        },
        save() {
            axios
                .post("/store_inventory/initial_inventory", this.fields)
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);
                        this.options.responseData[
                            this.inputField.selected_index
                        ].gate_in_status = 2;
                        this.options.responseData[
                            this.inputField.selected_index
                        ].width = this.inputField.width;
                        this.dialog = false;
                        this.fab_dialog = false;
                        if (this.fields.id) {
                            if (parseInt(this.fields.mr_cat_id) === 1) {
                                this.roll_entry_modal(this.fields.id);
                            } else {
                                this.acc_entry_modal(this.fields.id);
                            }

                        }

                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        roll_entry_modal(gate_in_id) {
            this.rollEntryData = {};
            this.fields.id = gate_in_id;
            axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/get_roll_info/" +
                    gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.rollEntryModal = true;
                        this.rollEntryData = response.data.roll_data;
                        // this.rollEntrySelectedItem = item;
                    }
                });
        },
        acc_entry_modal(gate_in_id) {
            axios
                .get(
                    this.url +
                    "/store_inventory/initial_inventory/get_acc_info/" +
                    gate_in_id
                )
                .then((response) => {
                    if (response.data.type == "success") {
                        this.accEntryModal = true;
                        this.accEntryData = response.data.items;
                        // this.accEntrySelectedItem = item;
                    }
                });
        },

        // filterName(item) {
        //     return item.bank_name
        //         ?.toLowerCase()
        //         .includes(this.filterNameInput.toLowerCase());
        // },
        // filterShortCode(item) {
        //     return item.short_code
        //         ?.toLowerCase()
        //         .includes(this.filterShortCodeInput.toLowerCase());
        // },
        // filterType(item) {
        //     return item.type
        //         ?.toLowerCase()
        //         .includes(this.filterTypeInput.toLowerCase());
        // },
    },
};
</script>
<style>
.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}

.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}
</style>
