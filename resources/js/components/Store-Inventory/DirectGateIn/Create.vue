<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <div class="row modal-title ">
                        <div class="col-3 pb-0">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to list">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h4 class="d-inline fz-12 capitalize"> {{ data.title }}</h4>
                        </div>
                        <div class="col-5 pb-0">
                            <div v-if="allRecords?.length > 0" class="form-group has-float-label ">
                                <input
                                    v-model="global_search"
                                    type="text"
                                    name="global_search"
                                    id="global_search"
                                    placeholder="filter by unit, buyer, supplier, booking, pi, styles, shipping mode and pi category"
                                    class="form-control"
                                    @keyup.enter="applyFilters"
                                    style="z-index: 2;"
                                />
                                <label for="global_search">Global Search</label>
                            </div>
                        </div>
                        <div class="col-4 pb-0">
                            <a :href="url+'/merch/manual-pi'" target="_blank" class="btn btn-sm btn-outline-success">Manual PI</a> &nbsp; 
                            <a :href="url+'/merch/order-booking/create'" target="_blank" class="btn btn-sm btn-outline-primary">Create Booking</a>
                            <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>

                </div>
                <div class="modal-body py-2" style="padding-top: 20px;">
                    <div class="container-fluid">
                        <div class="row">

                            <div class="col-3 pb-0 pr-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" v-model="inputField.supplier_name" @keyup.enter="getSupplierWisePi(2)" class="form-control" id="supplier" autocomplete="off" placeholder="Enter Supplier Name" :disabled="data.title == 'edit'" />
                                    <label for="supplier">Supplier</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0 pr-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" v-model="inputField.courier_no" @keyup.enter="getSupplierWisePi(2)" class="form-control" id="CourierNo" autocomplete="off" placeholder="Courier No / BL / AWB" :disabled="data.title == 'edit'"/>
                                    <label for="CourierNo">Courier No / BL / AWB</label>
                                </div>
                            </div>

                            <div class="col-3 pb-0 pr-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" v-model="inputField.challan_no" class="form-control" id="challan_no"
                                        autocomplete="off" placeholder="Enter Challan No" />
                                    <label for="challan_no">Challan No</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <v-select class="select-data" id="item" v-model="inputField.item"
                                        :options="[{ key: 1, value: 'Fabric' }, { key: 2, value: 'Accessories' }]"
                                        label="value" :reduce="(item) => item.key" placeholder="Choose Item...">
                                    </v-select>
                                    <label for="item">Item</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="inputField.receive_date" class="datepicker form-control"
                                        id="receive_date" autocomplete="off" readonly />
                                    <label for="receive_date">Receive Date :</label>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="row">
                            <div class="split-container col-12 py-0">
                                <div class="top-pane">
                                    <div class=" table-responsive load-section-fixed">
                                        <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                            <thead>
                                                <tr style="background: aliceblue;" class="sticky-top">
                                                    <th scope="col" style="vertical-align: middle;">
                                                        Action
                                                        <!-- <input  type="checkbox" id="check" v-model="check_all_pi" :value="false" @change="check_all_pi_data()" /> -->
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.pi_no" type="text" name="filter" id="filter_pi_no" class="form-control" autocomplete="off" placeholder="PI. No." :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.pi_no.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.unit_name" type="text" name="filter" id="filter_unit" class="form-control" autocomplete="off" placeholder="Unit" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.unit_name.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.buyer_name" type="text" name="filter" id="filter_buyer" class="form-control" autocomplete="off" placeholder="Buyer" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.buyer_name.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.sup_name" type="text" name="filter" id="filter_sup_name" class="form-control" autocomplete="off" placeholder="Supplier" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.sup_name.length == 0" />
                                                    </th>
                                                    
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.booking_no" type="text" name="filter" id="filter_booking_no" class="form-control" autocomplete="off" placeholder="Booking. No." :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.booking_no.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.pi_category" type="text" name="filter" id="filter_category" class="form-control" autocomplete="off" placeholder="Category" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.pi_category.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.pi_type" type="text" name="filter" id="filter_pi_type" class="form-control" autocomplete="off" placeholder="PI Type" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.pi_type.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.total_qty" type="text" name="filter" id="filter_total_qty" class="form-control" autocomplete="off" placeholder="Total PI Qty" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.total_qty.length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input @keyup.enter="applyFilters" v-model="columnFilters.sender" type="text" name="filter" id="filter_send_by" class="form-control" autocomplete="off" placeholder="Send By" :readonly="Object.keys(displayedRecords).length == 0 && columnFilters.sender.length == 0" />
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-if="pi_loader">
                                                    <td colspan="11">
                                                        <div class="row">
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
                                                    </td>
                                                </tr>

                                                <tr v-else v-for="(pi_data, index) in displayedRecords" :key="index">
                                                    <!-- {{ directGateInData }} -->
                                                    <td  >
                                                        <button class="btn btn-xs btn-outline-success" @click="directGateInDataGet(pi_data)">
                                                            <i class="ace-icon fa fa-plus"></i>Add
                                                        </button>
                                                        <!-- <input type="checkbox" id="check" v-model="pi_data.check" :value="false" @change="check_all_pi_data_are_select_or_not()" /> -->
                                                    </td>
                                                    <td>
                                                        <a :href="url+'/merch/proforma_invoice/pi_report/'+pi_data.id" class="text-success" target="_blank">{{ pi_data.pi_no }}</a>
                                                    </td>
                                                    <td>
                                                        {{ pi_data.unit_name }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.buyer_name }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            pi_data.sup_name.length > 15 ? pi_data.sup_name.slice(0, 15) + '…' : pi_data.sup_name
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.booking_no }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.pi_category }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.foc_type_name }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.total_qty }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.sender }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="resize-handle" @mousedown="startResize"></div>
                                <div class="bottom-pane">
                                    <div class=" table-responsive">
                                        <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                            <thead>
                                                <tr>
                                                    <td colspan="12" style="background: #f0f8ff;border: 1px solid #dee2e6;text-align: left;"><h3>Selected PI</h3></td>
                                                </tr>
                                                <tr style="background: aliceblue;" class="sticky-top">
                                                    <th scope="col" style="vertical-align: middle;">
                                                        Action
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_pi_no" class="form-control" autocomplete="off" placeholder="PI. No." :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_unit" class="form-control" autocomplete="off" placeholder="Unit" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_buyer" class="form-control" autocomplete="off" placeholder="Buyer" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_sup_name" class="form-control" autocomplete="off" placeholder="Supplier" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_booking_no" class="form-control" autocomplete="off" placeholder="Booking. No." :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_category" class="form-control" autocomplete="off" placeholder="Category" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_pi_type" class="form-control" autocomplete="off" placeholder="PI Type" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_total_qty" class="form-control" autocomplete="off" placeholder="Total PI Qty" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                    <th scope="col" style="vertical-align: middle;">
                                                        <input type="text" name="filter" id="filter_send_by" class="form-control" autocomplete="off" placeholder="Send By" :readonly="Object.keys(displayedRecords).length == 0" />
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr v-for="(pi_data, index) in directGateInData" :key="index">
                                                    <!-- {{ directGateInData }} -->
                                                    <td >
                                                        <!-- <input type="checkbox" id="check" v-model="pi_data.check" :value="false" @change="check_all_pi_data_are_select_or_not()" /> -->
                                                        <button class="btn btn-xs btn-outline-danger"
                                                            @click="remove_item(index)">
                                                            <i class="ace-icon fa fa-trash"></i>Remove
                                                        </button>
                                                    </td>

                                                    <td >
                                                        {{ pi_data.pi_no }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.unit_name }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.buyer_name }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            pi_data.sup_name.length > 15 ? pi_data.sup_name.slice(0, 15) + '…' : pi_data.sup_name
                                                        }}
                                                    </td>
                                                    
                                                    <td>
                                                        {{ pi_data.booking_no }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.pi_category }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.foc_type_name }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.total_qty }}
                                                    </td>
                                                    <td>
                                                        {{ pi_data.sender }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 hide" style="border-left: 1px solid #eee">
                                
                                <div class="photo-section text-center">
                                    <div class="camera-button" style="margin-top: 80px;">
                                        <button type="button" class="btn btn-sm- btn-outline-primary button is-rounded" :class="{'is-primary': !isCameraOpen, 'is-danger': isCameraOpen,}" @click="toggleCamera">
                                            <span v-if="!isCameraOpen">Open Camera</span>
                                            <span v-else>Close Camera</span>
                                        </button>
                                    </div>

                                    <div v-show="isCameraOpen && isLoading" class="camera-loading">
                                        <div class="row">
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
                                    </div>

                                    <div v-if="isCameraOpen" v-show="!isLoading" class="camera-box mt-1" :class="{ flash: isShotPhoto }">
                                        <div class="camera-shutter" :class="{ flash: isShotPhoto }"></div>

                                        <video v-show="!isPhotoTaken" ref="camera" width="100%" height="100%" autoplay></video>
                                    </div>

                                    <div v-if="isCameraOpen && !isLoading" class="camera-shoot">
                                        <button type="button" class="button" @click="takePhoto">
                                            <img :src="url + '/assets/img/camera--v2.png'" />
                                        </button>
                                    </div>
                                    <canvas id="photoTaken" ref="canvas" :width="450" :height="375.7"
                                        style="display: none"></canvas>
                                </div>

                                <div class="show-photo" v-if="imageData.length > 0">
                                    <div class="row">
                                        <div v-for="(img, k) in imageData" class="col-2 px-1 py-0">
                                            <a style="vertical-align: 1px !important; border: 1px solid red; border-radius: 25px !important; background: red !important; color: #fff !important; position: relative; top: 20px;" type="button" @click="deleteFile(img, k)" class="fa fa-times">
                                            </a>
                                            <img :src="img" style="width: 100%; height: 50px; margin: 5px;" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="$emit('hideModal')">
                            <i class="las la-times"></i> Close
                        </button>
                        <button v-if="data.title == 'create'" type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            :disabled="btn_loader"
                            @click="store"
                        >
                            <i v-if="btn_loader" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="las la-check"></i>
                            {{ btn_loader ? 'Loading ...' : 'Save' }}
                        </button>
                        <button v-else type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            :disabled="btn_loader"
                            @click="update"
                        >
                            <i v-if="btn_loader" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="las la-check"></i>
                            {{ btn_loader ? 'Loading ...' : 'Update' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DirectGateInCreate",
    data() {
        return {
            btn_loader: false,
            pi_loader: false,
            columnFilters: {
                pi_no: "",
                unit_name: "",
                buyer_name: "",
                sup_name: "",
                booking_no: "",
                pi_category: "",
                pi_type: "",
                total_qty: "",
                sender: "",
            },
            global_search: "",

            url: window.location.origin,
            loader: false,
            check_all_pi: false,
            supplier: [],
            isToggled: false,
            isCameraOpen: false,
            isPhotoTaken: false,
            isShotPhoto: false,
            isLoading: false,
            imageData: [],
            directGateInData:[],
            inputField: {
                id: null,
                supplier_id: null,
                supplier_name: '',
                item: null,
                receive_date: null,
                challan_no: null,
                images: [],
                pi: [],
                token: '',
            },
            // load
            hasActiveFilters: false,
            allRecords: [], // Will be frozen after fetch
            filteredRecords: [],
            displayedRecords: [], // Subset of records to render
            chunkSize: 20,
            currentIndex: 0,
            filterTrigger: 0
        };
    },
    props:['data'],
    created() {
        if(this.data.title == 'create') {
            this.inputField.receive_date = new Date()
                    .toISOString()
                    .slice(0, 10);
            this.generateUniqueToken();
        } else {
            const d = this.data?.data;
            this.inputField.supplier_name = d?.sup_name ?? '';
            this.inputField.challan_no   = d?.challan_no ?? '';
            this.inputField.item         = Number(d?.item ?? null);
            this.inputField.receive_date = d?.receive_date ?? null;
            this.inputField.id           = d?.id ?? null;

            // load PI / Booking list
            this.getSupplierWisePi(2);
        }
    },
    computed: {
        filteredPiData() {
            this.filterTrigger;

            let filtered = this.allRecords;
            this.hasActiveFilters = false;

            // GLOBAL SEARCH
            if (this.global_search.trim()) {
                this.hasActiveFilters = true;
                const q = this.global_search.toLowerCase();
                filtered = filtered.filter(v =>
                    v.search_string?.toLowerCase().includes(q)
                );
            }

            // COLUMN FILTERS
            Object.entries(this.columnFilters).forEach(([key, value]) => {
                if (value && value.trim()) {
                    this.hasActiveFilters = true;
                    const q = value.toLowerCase();
                    filtered = filtered.filter(v =>
                        String(v[key] ?? '')
                            .toLowerCase()
                            .includes(q)
                    );
                }
            });

            this.filteredRecords = filtered;
            return filtered;
        }
    },
    methods: {
        generateUniqueToken() {
          this.inputField.token = this.formUniqueToken();
        },
        applyFilters() {
            this.filterTrigger++;
            this.filteredRecords = this.filteredPiData;
            this.resetChunk();
        },
        searchStyle(array, query) {
            // console.log(array, query)

            return array.find(arr => 
                arr.toLowerCase().includes(query.toLowerCase())
            );
            // return array.filter(arr => {
            //     console.log(arr.toLowerCase(), '|', query.toLowerCase(), '|', arr.toLowerCase().includes(query.toLowerCase()))
            //     return arr.toLowerCase().includes(query.toLowerCase())
            // });
        },
        getSupplierWisePi(type) {
            this.pi_loader = true;
            let supplier_name = '';
            let courier_no = '';

            if(this.inputField.supplier_name !== ''){
                supplier_name = this.inputField.supplier_name.trim();
            }
            // alert(this.inputField.courier_no);
            if(this.inputField.courier_no !== undefined){
                courier_no = this.inputField.courier_no.trim();
            }


            if ((type == 1 && supplier_name.length >= 3) || (type == 2 && supplier_name.length > 0) ||
            (type == 1 && courier_no.length >= 3) || (type == 2 && courier_no.length > 0)) {
                axios
                    .get(
                        "/store_inventory/direct_gate_in/get_supplier_wise_booking_pi/", {
                        params: { 
                            supplier_name: supplier_name, 
                            courier_no: courier_no,
                            for_form: this.data.title
                        }
                    }
                    )
                    .then((response) => {
                        this.pi_loader = false;
                        this.check_all_pi = false;
                        // this.inputField.pi = Object.values(response.data.pi);
                        this.allRecords = Object.values(response.data.pi);
                        this.resetChunk();
                        if (this.data.title === 'edit' && this.data?.data?.child_data) {
                            const selectedKeys = this.data.data.child_data.map(row =>
                                row.unique_key
                            );

                            this.directGateInData = this.allRecords.filter(r =>
                                selectedKeys.includes(r.unique_key)
                            );
                        }
                    })
                    .catch((error) => {
                        this.errors = true;
                    });
            } else {
                this.pi_loader = false;
                this.inputField.pi = [];
            }
        },
        loadChunk() {
            const source = this.hasActiveFilters
                ? this.filteredRecords
                : this.allRecords;

            const start = this.currentIndex;
            const end = Math.min(start + this.chunkSize, source.length);

            this.displayedRecords.push(...source.slice(start, end));
            this.currentIndex = end;
            this.isLoading = false;
        },

        resetChunk() {
            this.displayedRecords = [];
            this.currentIndex = 0;
            this.loadChunk();
        },
        handleScroll() {
            const el = this.$el.querySelector('.load-section-fixed');
            if (!el) return;

            if (el.scrollTop + el.clientHeight >= el.scrollHeight - 100) {
                const source = this.hasActiveFilters
                    ? this.filteredRecords
                    : this.allRecords;

                if (this.currentIndex < source.length) {
                    this.isLoading = true;
                    requestAnimationFrame(() => this.loadChunk());
                }
            }
        },
        check_all_pi_data() {
            if (this.check_all_pi) {
                let total_qty = 0;
                let total_receive_qty = 0;
                Object.values(this.filteredPiData).forEach(function (val) {
                    val.check = true;
                });
            } else {
                Object.values(this.filteredPiData).forEach(function (val) {
                    val.check = false;
                });
            }
        },
        check_all_pi_data_are_select_or_not() {

            let found_uncheck_pi = false;
            Object.values(this.filteredPiData).forEach(function (val) {
                if (val.check == false) {
                    found_uncheck_pi = true;
                }
            });
            if (found_uncheck_pi) {
                this.check_all_pi = false;
            } else {
                this.check_all_pi = true;
            }
        },
        directGateInDataGet(row){
            console.log(row);
            let exists = this.directGateInData.some(item => item.unique_key === row.unique_key);
            if (exists) {
                $.notify("This PI/booking is already added!", "error");
                // alert("This PI is already added!");
            } else {
                this.directGateInData.push(row);
            }

            // this.directGateInData.push(row);
            // this.check_all_pi_data_are_select_or_not();
        },
        remove_item(index) {
            this.directGateInData.splice(index, 1);
            // this.check_all_pi_data_are_select_or_not();
        },
        calculatePiInfo(pi_information) {
            let total_qty = 0;
            let total_receive_qty = 0;
            let found_uncheck_item = false;
            Object.values(pi_information.pi_data).forEach(function (val) {
                if (val.check) {
                    if (val.qty == null) {
                        val.qty = parseFloat(val.pi_qty ? val.pi_qty : 0);
                    }
                    total_qty += val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    total_receive_qty += val.qty ? parseFloat(val.qty) : 0;
                } else {
                    found_uncheck_item = true;
                }
            });
            pi_information.total_qty = total_qty;
            pi_information.total_receive_qty = total_receive_qty;
            if (found_uncheck_item) {
                this.check_all_pi = false;
            } else {
                this.check_all_pi = true;
            }
        },

        modalClose() {
            this.isCameraOpen = false;
            this.isPhotoTaken = false;
            this.isShotPhoto = false;
            this.isLoading = false;
            this.imageData = [];
            this.dialog = false;
        },
        toggleCamera() {
            if (this.isCameraOpen) {
                this.isCameraOpen = false;
                this.isPhotoTaken = false;
                this.isShotPhoto = false;
                this.stopCameraStream();
            } else {
                this.isCameraOpen = true;
                this.createCameraElement();
            }
        },

        createCameraElement() {
            this.isLoading = true;

            const constraints = (window.constraints = {
                audio: false,
                video: {
                    exact: "environment",
                },
            });

            navigator.mediaDevices
                .getUserMedia(constraints)
                .then((stream) => {
                    this.isLoading = false;
                    this.$refs.camera.srcObject = stream;
                })
                .catch((error) => {
                    this.isLoading = false;
                    alert(
                        "May the browser didn't support or there is some errors."
                    );
                });
        },

        stopCameraStream() {
            let tracks = this.$refs.camera.srcObject.getTracks();

            tracks.forEach((track) => {
                track.stop();
            });
        },

        takePhoto() {
            let self = this;
            if (!self.isPhotoTaken) {
                self.isShotPhoto = true;

                const FLASH_TIMEOUT = 50;

                setTimeout(() => {
                    self.isShotPhoto = false;
                }, FLASH_TIMEOUT);
            }

            // self.isPhotoTaken = !self.isPhotoTaken;

            const context = self.$refs.canvas.getContext("2d");
            context.drawImage(self.$refs.camera, 0, 0, 450, 337.5);

            const canvas = document
                .getElementById("photoTaken")
                .toDataURL("image/jpeg")
                .replace("image/jpeg", "image/octet-stream");
            self.imageData.push(canvas);
        },
        deleteFile(item, k) {
            this.imageData.splice(k, 1);
        },
        store() {
            this.btn_loader = true;
            this.inputField.pi = this.directGateInData;
            if (this.inputField.challan_no.trim().length == 0) {
                this.btn_loader = false;
                $.notify("Challan No is required!", "error");
            } else if (this.inputField.item == null) {
                this.btn_loader = false;
                $.notify("Item is required!", "error");
            } else if (Object.values(this.inputField.pi).length == 0) {
                this.btn_loader = false;
                $.notify("PI Not Found!", "error");
            } else {
                if (this.inputField.pi) {
                    let self = this;
                    this.inputField.supplier_id =  this.inputField.pi[0].mr_supplier_sup_id;
                    this.inputField.mr_buyer_b_id =  this.inputField.pi[0].mr_buyer_b_id;
                    this.inputField.unit_id =  this.inputField.pi[0].unit_id;
                    this.inputField.images = this.imageData;
                    axios
                        .post(
                            "/store_inventory/direct_gate_in",
                            this.inputField
                        )
                        .then(function (response) {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                if (self.isCameraOpen) {
                                    self.isCameraOpen = false;
                                    self.isPhotoTaken = false;
                                    self.isShotPhoto = false;
                                    self.stopCameraStream();
                                }
                                self.$emit("tableReset", response.data.value);
                                self.$emit("hideModal");
                                this.directGateInData = [];
                                this.generateUniqueToken();
                            }
                            self.btn_loader = false;
                            
                        });
                } else {
                    this.btn_loader = false;
                    $.notify("Please select at least one PI!", "error");
                }
            }
        },
        update() {
            this.btn_loader = true;
            this.inputField.pi = this.directGateInData;
            if (this.inputField.challan_no.trim().length == 0) {
                this.btn_loader = false;
                $.notify("Challan No is required!", "error");
            } else if (this.inputField.item == null) {
                this.btn_loader = false;
                $.notify("Item is required!", "error");
            } else if (Object.values(this.inputField.pi).length == 0) {
                this.btn_loader = false;
                $.notify("PI Not Found!", "error");
            } else {
                if (this.inputField.pi) {
                    let self = this;
                    
                    axios.post(`/store_inventory/direct_gate_in/update/${this.inputField.id}`, this.inputField)
                        .then(function (response) {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                if (self.isCameraOpen) {
                                    self.isCameraOpen = false;
                                    self.isPhotoTaken = false;
                                    self.isShotPhoto = false;
                                    self.stopCameraStream();
                                }
                                self.$emit("tableReset", response.data.value);
                                self.$emit("hideModal");
                                this.directGateInData = [];
                            }
                            self.btn_loader = false;
                            
                        });
                } else {
                    this.btn_loader = false;
                    $.notify("Please select at least one PI!", "error");
                }
            }
        },
        store_old() {
            this.btn_loader = true;
            if (this.inputField.challan_no.trim().length == 0) {
                this.btn_loader = false;
                $.notify("Challan No is required!", "error");
            } else if (this.inputField.item == null) {
                this.btn_loader = false;
                $.notify("Item is required!", "error");
            }
            else if (Object.values(this.inputField.pi).length == 0) {
                this.btn_loader = false;
                $.notify("PI Not Found!", "error");
            } else {
                let found_check_pi = false;

                Object.values(this.inputField.pi).every(v => {

                    if (v.check == true) {
                        found_check_pi = true;
                        return false;
                    }
                    return true;
                });
                if (found_check_pi) {

                    let filtered_pi = Object.values(this.inputField.pi).filter((pi) => {
                        return pi.check == true;
                    });
                    let first_pi_sup_id = filtered_pi[0].sup_id;

                    let found_unmatched_pi = false;
                    Object.values(filtered_pi).every(pi_val => {

                        if (pi_val.sup_id != first_pi_sup_id) {
                            found_unmatched_pi = true;
                            return false;
                        }
                        return true;
                    });
                    if (found_unmatched_pi) {
                        this.btn_loader = false;
                        $.notify("Please select Same Supplier PI!", "error");
                    } else {
                        let self = this;
                        this.inputField.supplier_id = first_pi_sup_id;
                        this.inputField.images = this.imageData;
                        axios
                            .post(
                                "/store_inventory/direct_gate_in",
                                this.inputField
                            )
                            .then(function (response) {
                                if (response.data.type === "success") {
                                    if (self.isCameraOpen) {
                                        self.isCameraOpen = false;
                                        self.isPhotoTaken = false;
                                        self.isShotPhoto = false;
                                        self.stopCameraStream();
                                    }
                                    self.$emit("tableReset", response.data.value);
                                    self.$emit("hideModal");
                                }
                                self.btn_loader = false;
                                $.notify(response.data.message, response.data.type);
                            });
                    }
                } else {
                    this.btn_loader = false;
                    $.notify("Please select at least one PI!", "error");
                }
            }
        },
        startResize(e) {
            const container = this.$el.querySelector('.split-container');
            const topPane = container.querySelector('.top-pane');
            const bottomPane = container.querySelector('.bottom-pane');

            const startY = e.clientY;
            const startTopHeight = topPane.offsetHeight;
            const totalHeight = container.offsetHeight;

            const onMove = (ev) => {
                const diff = ev.clientY - startY;
                const newTop = Math.min(
                    totalHeight - 100,
                    Math.max(100, startTopHeight + diff)
                );

                topPane.style.height = newTop + 'px';
                bottomPane.style.height = (totalHeight - newTop - 6) + 'px';
            };

            const onUp = () => {
                document.removeEventListener('mousemove', onMove);
                document.removeEventListener('mouseup', onUp);
            };

            document.addEventListener('mousemove', onMove);
            document.addEventListener('mouseup', onUp);
        }
    },
    mounted() {
        this.$el
            .querySelector('.load-section-fixed')
            .addEventListener('scroll', this.handleScroll);
    },
    beforeDestroy() {
        this.$el
            .querySelector('.load-section-fixed')
            ?.removeEventListener('scroll', this.handleScroll);
    },
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>

<style scoped>
.right-modal-width {
    width: 95% !important;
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
}

.form-control {
    height: 35px !important;
    width: 100% !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}

/* .v-select.select-data.vs--single.vs--searchable {
    width: 95px;
} */

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}

/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}

.sticky-footer {
    background: aliceblue;
    position: sticky;
    bottom: 0;
    box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 99;
}
.toggle {
        position: relative;
        width: 60px;
        height: 30px;
    }

    .toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 30px;
    }

    .slider::before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: #089bab;
    }

    input:checked + .slider::before {
        transform: translateX(28px);
    }
    .col-3 {
        flex: 0 0 20%;
        max-width: 25%;
    }
    .split-container {
        display: grid;
        grid-template-rows: 1fr 6px 1fr;
        height: calc(100vh - 180px);
        min-height: 300px;
    }

    .top-pane,
    .bottom-pane {
        overflow: auto;
    }

    .resize-handle {
        cursor: row-resize;
        background: #ccc;
        position: relative;
    }

    .resize-handle::after {
        content: "";
        position: absolute;
        left: 50%;
        top: 1px;
        width: 40px;
        height: 4px;
        background: #888;
        border-radius: 2px;
        transform: translateX(-50%);
    }
    .top-pane,
    .bottom-pane {
        height: 100%;
        overflow: hidden;
    }

    .top-pane .table-responsive,
    .bottom-pane .table-responsive {
        height: 100%;
        overflow: auto;
    }
</style>
