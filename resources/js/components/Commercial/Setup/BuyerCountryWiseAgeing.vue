<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-6">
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
                                    class="btn btn-danger btn-sm  ml-2"> <i class="la la-refresh"></i> </a>
                            </div>

                            <div class="col-sm-12 col-md-6 d-flex justify-content-end">
                                <button class="btn btn-primary btn-sm" @click="addItem"><i
                                        class="las la-plus-circle"></i></button>
                                <div class="form-group has-search ml-3">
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
                                                    <th class="text-center table-title"
                                                        v-for="(column, index) in options.columns"
                                                        v-if="column.isVisible" :key="index">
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

        
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header py-0">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize"
                                id="modal-title-right"> {{ modalTitle }} </h5>
                        </div>
                         <div class="col-md-2 text-center">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="fields.from_date" class="form-control">
                                <label for="">Effective From</label>
                            </div>
                        </div>
                         <div class="col-md-5 text-right">
                            <button type="button" class="btn btn-success btn-sm text-white mr-3" @click="buyerModal = true"><i class="fa fa-check-circle"></i> Choose Buyer</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                :disabled="btnLoader" @click="modalType === 'Add' ? save() : update()"><i v-if="btnLoader"
                                    class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                        </div>
                        
                    </div>
                    <div class="modal-body pb-4">
                        <div class="row">
                            <div class="col-md-3 d-flex" style="flex-direction: column;height: calc(100vh - 50px);overflow-y: scroll;">
                                <button type="button" class="btn btn-sm rounded-0 border-0" :class="activeBuyerIndex === i ? 'btn-primary' : 'btn-outline-primary'" @click="activeBuyerIndex = i"  v-for="(buyer,i) in fields.buyers">{{ buyer.buyer_name }}</button>
                            </div>
                            <div class="col-md-9" style="height: calc(100vh - 50px);overflow-y: scroll;">
                                <table class="table table-sm table-bordered w-100" v-if="fields.buyers.length">
                                    <thead class="bg-primary">
                                        <tr class="text-center table-sticky-head">
                                            <th>SL</th>
                                            <th>Country</th>
                                            <th>Shipping Mode</th>
                                            <th>Ageing</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(cnt,j) in fields.buyers[activeBuyerIndex].countries">
                                            <tr v-for="(sm,k) in cnt.shipping_modes" :key="`${j}_${k}`"
                                                class="text-center">
                                                <td v-if="k===0" :rowspan="cnt.shipping_modes.length"
                                                    :style="`vertical-align: ${cnt.shipping_modes.length > 1 ? 'top' : 'middle'}`">
                                                    {{ j+1 }}</td>
                                                <td v-if="k===0" :rowspan="cnt.shipping_modes.length"
                                                    style="position:relative;"
                                                    :style="`vertical-align: ${cnt.shipping_modes.length > 1 ? 'top' : 'middle'}`">
                                                    <button v-if="k==0"
                                                        style="position: absolute;left: 5px;top: 5px;margin-right: 10px;"
                                                        class="btn btn-sm btn-outline-danger"
                                                        @click="fields.buyers[activeBuyerIndex].countries.splice(j,1)"><i
                                                            class="fa fa-minus-circle"></i></button>
                                                    <v-select v-model="cnt.country_id"
                                                        :options="Object.values(countries)" label="name"
                                                        :reduce="(b) => b.id" style="width: 100%;margin-left: 35px;"
                                                        :id="`country_id_${j}`" placeholder="Select Please">
                                                    </v-select>
                                                </td>
                                                <td style="position:relative;">
                                                    <button v-if="k===0"
                                                        style="position: absolute;left: 5px;top: 5px;margin-right: 10px;"
                                                        class="btn btn-sm btn-outline-success"
                                                        @click="cnt.shipping_modes.push({id:null,ship_mode_id:null,ageing:null})"><i
                                                            class="fa fa-plus-circle"></i></button>
                                                    <button v-if="k!==0"
                                                        style="position: absolute;left: 5px;top: 5px;margin-right: 10px;"
                                                        class="btn btn-sm btn-outline-danger"
                                                        @click="cnt.shipping_modes.splice(k,1)"><i
                                                            class="fa fa-minus-circle"></i></button>
                                                    <v-select v-model="sm.ship_mode_id"
                                                        :options="Object.values(shipping_modes)" label="name"
                                                        :reduce="(b) => b.id" style="width: 100%;margin-left: 35px;"
                                                        :id="`ship_mode_id_${j}_${k}`" placeholder="Select Please">
                                                    </v-select>
                                                </td>
                                                <td>
                                                    <input type="text" v-model="sm.ageing" :id="`ageing_${j}_${k}`"
                                                        class="form-control text-center">
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-success"
                                                    @click="addMoreCountries()"><i
                                                        class="fa fa-plus-square"></i></button>
                                            </td>
                                            <td colspan="3"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
       
        <div id="right_modal_item" v-if="buyerModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header py-0">
                        <div class="col-md-7 d-flex">
                            <a class="view prev_btn-job" @click="buyerModal = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize"
                                id="modal-title-right">Choose Buyer </h5>
                        </div>
                        <div class="col-md-5 text-right">
                            <button type="button" class="btn btn-sm" :class="checkAll ? 'btn-success' : 'btn-outline-success'" @click="selectAll()">{{ checkAll ? 'Uncheck' : 'Check' }} All</button>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap justify-content-center mb-3">
                                <button class="btn btn-sm btn-outline-dark m-1"
                                    :class="{'btn-dark text-white': selectedLetter === null}"
                                    @click="selectedLetter = null">
                                    All
                                </button>
                                <button v-for="(letter, index) in alphabet" :key="index" class="btn btn-sm m-1"
                                    :class="{'btn-success': selectedLetter === letter, 'btn-outline-success': selectedLetter !== letter}"
                                    @click="filterByLetter(letter)">
                                    {{ letter }}
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap justify-content-start">
                                <div v-for="buyer in filteredBuyers" :key="buyer.id"
                                    class="buyer-box m-2 p-2 border rounded text-center"
                                    :class="{'selected': isSelected(buyer.id)}" style="width: 130px; cursor: pointer;"
                                    @click="toggleBuyer(buyer)">
                                    {{ buyer.name }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    name:'DailyBankLcCharge',
    data() {
        return {
            btnLoader:false,
            dialog: false,
            buyerModal: false,
            countryModal: false,
            viewModal: false,
            activeBuyerIndex:0,
            modalType:'Add',
            modalTitle:'',
            fields:{},
            buyers:[],
            countries:[],
            shipping_modes:[],
            viewData:[],
            editIndex:'',

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/setup/buyer-country-wise-ageing/datatable",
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
                        title: "Date",
                        type: "text",
                        key: "from_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "buyer",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Country",
                        type: "text",
                        key: "country",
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
            selectedLetter: null,
            alphabet: "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split(""),
            checkAll:false
        };
    },
    computed: {
        buyerList() {
        return Object.values(this.buyers);
        },
        filteredBuyers() {
        if (!this.selectedLetter) return this.buyerList;
        return this.buyerList.filter(buyer => buyer.name.toUpperCase().startsWith(this.selectedLetter));
        }
    },
    created() {
        this.loadAttributes()
    },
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

    methods: {
        filterByLetter(letter) {
        this.selectedLetter = letter;
        },
        isSelected(buyerId) {
        return this.fields.buyers.some(b => Number(b.buyer_id) === Number(buyerId));
        },
        selectAll()
        {
            this.checkAll = !this.checkAll;
            
            if(this.checkAll)
            {
                Object.values(this.buyers).forEach(buyer => {
                    this.fields.buyers.push({
                        buyer_id: buyer.id,
                        buyer_name: buyer.name,
                        expand: true,
                        countries: [
                            {
                            country_id: null,
                            shipping_modes: [
                                {
                                    id:null,
                                    ship_mode_id: null,
                                    ageing: null
                                }
                            ]
                            }
                        ]
                    });
                });
                
            }else{
                this.fields.buyers = [];
            }
            this.activeBuyerIndex = 0;
            
        },
        toggleBuyer(buyer) {
            const exists = this.isSelected(buyer.id);
            if (exists) {
                // Remove buyer
                this.fields.buyers = this.fields.buyers.filter(b => Number(b.buyer_id) !== Number(buyer.id));
                this.activeBuyerIndex = this.fields.buyers.length-1;
            } else {
                // Add buyer
                this.fields.buyers.push({
                    buyer_id: buyer.id,
                    buyer_name: buyer.name,
                    expand: true,
                    countries: [
                        {
                        country_id: null,
                        shipping_modes: [
                            {
                                id:null,
                                ship_mode_id: null,
                                ageing: null
                            }
                        ]
                        }
                    ]
                });
            }
        },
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
        async loadAttributes()
        {
            await axios.get('/commercial/setup/buyer-country-wise-ageing/attributes')
            .then(res => {
                const data = res.data;
                this.buyers = data.buyers;
                this.countries = data.countries;
                this.shipping_modes = data.shipping_modes;

            })
            .catch(err=>{
                console.log(err);
            });
        },
        addItem(){
            this.activeBuyerIndex = 0;
            this.fields = {
                from_date:"",
                rand_code:'',
                buyers:[]
                // buyers:[{buyer_id:null,expand:true,countries:[{country_id:null,shipping_modes:[{ship_mode_id:null,ageing:null}]}]}],
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Buyer Country Wisee Entry`;
            this.editIndex = '';
            this.fields.from_date = moment().format('YYYY-MM-DD');
            this.fields.rand_code = this.generateRandomCode(25);
        },
        generateRandomCode(length = 25) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let code = '';
            for (let i = 0; i < length; i++) {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return code;
        },
        addMore()
        {
            this.fields.buyers.push({buyer_id:null,buyer_name:null,expand:true,countries:[{country_id:null,shipping_modes:[{id:null,ship_mode_id:null,ageing:null}]}]});
        },
        addMoreCountries()
        {
            this.fields.buyers[this.activeBuyerIndex].countries.push({country_id:null,shipping_modes:[{id:null,ship_mode_id:null,ageing:null}]});
        },
        removeBuyer(index)
        {
            if(confirm("Are you sure to remove the buyer?"))
            {
                this.fields.buyers.splice(index,1);
            }
        },
        async editItem(data){
            this.fields = {};
            await axios.get(`/commercial/setup/buyer-country-wise-ageing/details/${data.rand_code}`)
            .then(res => {
                this.fields = res.data;
                this.dialog = true;
                this.modalType = 'Edit';
                this.modalTitle = `Buyer Country Wisee Entry Edit`;

            })
            .catch(err=>{
                console.log(err);
            });
        },

        save(){

            this.btnLoader = true;
            axios.post('/commercial/setup/buyer-country-wise-ageing',this.fields)
            .then(res => {
                this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.dialog=false;
                    this.getListData();
                }

            })
            .catch(err=>{
                this.btnLoader = false;
                console.log(err);
            });
        },
        update(){

            this.btnLoader = true;
            axios.put(`/commercial/setup/buyer-country-wise-ageing/${this.fields.rand_code}`,this.fields)
            .then(res => {
                this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.dialog=false;
                    this.getListData();
                }

            })
            .catch(err=>{
                this.btnLoader = false;
                console.log(err);
            });
        },



    }
}
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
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
  width:100%;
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
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
{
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
.form-group{
    margin-bottom: 0px !important;
}
.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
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
.border-dashed {
    border: 1px dashed #e8e5dd !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #e8e5dd !important;
}

.border-top-dashed{
  border-top: 1px dashed #e8e5dd !important;
}

.buyer-box {
  transition: all 0.2s ease;
}
.buyer-box:hover {
  background: #f0f0f0;
}
.buyer-box.selected {
  background: #2d995b;
  color: white;
  border-color: #2a9055;
  font-weight: bold;
}
.table-sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    z-index: 999;
}
</style>
