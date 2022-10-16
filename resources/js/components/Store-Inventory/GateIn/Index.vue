<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <!-- <div class="col-md-12 text-right">
                    <button
                        class="btn btn-primary btn-sm"
                        @click="addMachineLibrary"
                    >
                        <i class="las la-plus-circle"></i> Add New
                    </button>
                </div> -->
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Gate In List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            autofocus
                                            class="search-modify"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table

                                        :headers="headers"
                                        :items="filteredData"
                                        :options.sync="options"
                                        :items-per-page="10"
                                        :search="search"
                                        :server-items-length="totalDesserts"
                                        :loading="loading"
                                        class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template #item.package="{ item }">
                                            <a
                                                style="color: #3490dc"
                                                @click="receive_qty(item)"
                                                >{{ item.package }}</a
                                            >
                                        </template>
                                        <template #item.receipt="{ item }">
                                            <button
                                                :disabled="
                                                    item.challan_no == null
                                                        ? true
                                                        : false
                                                "
                                                @click="printSlip(item)"
                                                type="button"
                                                class="btn btn-sm"
                                                :class="
                                                    item.challan_no == null
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
                                            >
                                                <i class="fa fa-print f-25"></i>
                                            </button>
                                        </template>
                                        <!-- <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <a
                                                class="btn btn-xs btn-info text-white"
                                                @click="
                                                    editMachineLibrary(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            <a
                                                class="btn btn-xs btn-danger text-white"
                                                @click="
                                                    deleteMachineLibrary(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i class="fa fa-trash"></i
                                            ></a>
                                        </template> -->
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- receive  modal -->
                    <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6 class="font-weight-bold modal-h4 text-center">
                                    Receive Quantity - {{inputField.invoice_no}}
                                </h6>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group has-float-label has-required">
                                                <input type="text"
                                                    v-model="inputField.challan_no"
                                                    class="form-control"
                                                    id="challan_no"
                                                    autocomplete="off"
                                                    placeholder="Enter Challan No"
                                                />

                                                <label for="challan_no"
                                                    >Challan No</label
                                                >
                                            </div>
                                            <div class="form-group has-float-label">
                                                <input
                                                    type="date"
                                                    v-model="
                                                        inputField.receive_date
                                                    "
                                                    class="datepicker form-control"
                                                    id="receive_date"
                                                    autocomplete="off"
                                                />
                                                <label for="receive_date"
                                                    >Receive Date :</label
                                                >
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="number"
                                                    v-model="inputField.package"
                                                    class="form-control"
                                                    id="package"
                                                    autocomplete="off"
                                                    readonly="readonly"
                                                />

                                                <label for="package"
                                                    >Package Qty</label
                                                >
                                            </div>
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="text"
                                                    v-model="inputField.pkg_uom"
                                                    class="form-control"
                                                    id="pkg_uom"
                                                    autocomplete="off"
                                                    readonly="readonly"
                                                />

                                                <label for="pkg_uom"
                                                    >Package UOM</label
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col">
                                            <div class="photo-section text-center">
                                                <div class="camera-button">
                                                  <button type="button" class=" btn btn-sm- btn-outline-primary button is-rounded" :class="{ 'is-primary' : !isCameraOpen, 'is-danger' : isCameraOpen}" @click="toggleCamera">
                                                    <span v-if="!isCameraOpen">Open Camera</span>
                                                    <span v-else>Close Camera</span>
                                                </button>
                                              </div>

                                              <div v-show="isCameraOpen && isLoading" class="camera-loading">
                                                <ul class="loader-circle">
                                                  <li></li>
                                                  <li></li>
                                                  <li></li>
                                                </ul>
                                              </div>

                                              <div v-if="isCameraOpen" v-show="!isLoading" class="camera-box mt-1" :class="{ 'flash' : isShotPhoto }">

                                                <div class="camera-shutter" :class="{'flash' : isShotPhoto}"></div>

                                                <video v-show="!isPhotoTaken" ref="camera" :width="450" :height="337.5" autoplay></video>


                                              </div>

                                              <div v-if="isCameraOpen && !isLoading" class="camera-shoot">
                                                <button type="button" class="button" @click="takePhoto">
                                                  <img :src="url+'/assets/img/camera--v2.png'">
                                                </button>
                                              </div>
                                              <canvas id="photoTaken" ref="canvas" :width="450" :height="337.5" style="display:none"></canvas>
                                            </div>

                                            <div class="show-photo" v-if="imageData.length > 0">
                                                <div class="row">
                                                  <div v-for="(img,k) in imageData" class="col p-0">
                                                    <a style="vertical-align: 1px !important;border:1px solid red; border-radius:25px !important; background: red !important; color:#fff !important" type="button" @click="deleteFile(img, k)" class="fa fa-times">
                                                    </a>
                                                    <img :src="img" style="width:auto; height:50px; margin:5px;">

                                                  </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="modalClose" >
                                    Close
                                </v-btn>
                                <v-btn
                                    color="blue darken-1"
                                    @click="store_receive_qty"
                                    style="color: white"
                                >
                                    Done
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end receive modal -->
                </v-app>
            </div>
        </div>
        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display:none;"></slip_print>

    </div>
</template>
<script>
import slip_print from "./SlipPrint.vue";
export default {
    name: "GateInList",
    components: {
        slip_print,
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            imageData:[],
            // filterNameInput: "",
            // filterPhoneInput: "",
            // filterShortCodeInput: "",
            // filterEmailInput: "",
            // filterTypeInput: "",
            // bankModal: false,
            // tags: [],
            dialog: false,
            printDialog: false,
            selectedItem: null,
            isCameraOpen: false,
            isPhotoTaken: false,
            isShotPhoto: false,
            isLoading: false,
            link: '#',
            inputField: {
                package: 0,
                pkg_uom: "",
                challan_no: "",
                receive_date: null,
                invoice_no: "",
                gate_in_id:null,
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    //   width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                // {
                //     text: "File No",
                //     value: "file_no",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "ILC No",
                    value: "lc_number",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Invoice No",
                    value: "imp_code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Gate In No",
                    value: "gate_in_code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PKG Qty",
                    value: "package",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PKG Uom",
                    value: "pkg_uom",
                    align: "center",
                    // width: "60px",
                    filterable: false,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "pkg_value",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Country",
                //     value: "cnt_name",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Port",
                //     value: "port_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Ship Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Ship. Co",
                //     value: "shipping_company_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: false,
                //     divider: true,
                // },
                // {
                //     text: "Freight",
                //     value: "freight",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "BL No",
                    value: "transp_doc_no1",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BL Date",
                    value: "transp_doc_date",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Bill Of Entry Bank Sub Date",
                //     value: "control_bank_sub_date",
                //     align: "center",
                //     width: "105px",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Receipt",
                    value: "receipt",
                    //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
                // {
                //     text: "Actions",
                //     value: "actions",
                //     //   width: "25%",
                //     align: "center",
                //     sortable: false,
                //     divider: true,
                // },
            ],
            tableData: [],
            errors: {},
            slip_data: {},
        };
    },
    props: ["data"],
    created() {
        this.tableData = this.data;
    },
    watch: {
        options: {
            handler() {
                this.getDataLoad();
            },
            deep: true,
        },
        search() {
            this.getDataLoad();
        },
    },
    computed: {
        filteredData() {
            // let conditions = [];

            // if (this.filterNameInput) {
            //     conditions.push(this.filterName);
            // }
            // if (this.filterPhoneInput) {
            //     conditions.push(this.filterPhone);
            // }
            // if (this.filterShortCodeInput) {
            //     conditions.push(this.filterShortCode);
            // }
            // if (this.filterEmailInput) {
            //     conditions.push(this.filterEmail);
            // }
            // if (this.filterTypeInput) {
            //     conditions.push(this.filterType);
            // }
            // if (conditions.length > 0) {
            //     return this.tableData.filter((data) => {
            //         return conditions.every((condition) => {
            //             return condition(data);
            //         });
            //     });
            // }
            return this.tableData;
        },
    },
    methods: {
        getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get(this.url + "/store_inventory/gate_in/list", {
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
                    console.log(typeof self.tableData);
                    // Object.values(self.tableData).forEach(([key, value]) => {
                    //     console.log(key,value);
                    // });
                    Object.values(self.tableData).forEach(
                        (val, index) => {
                            //console.log(val.store_receive_status == 2);
                            if (val.store_receive_status == 2) {
                                val.challan_no = null;
                                val.gate_in_code = null;
                                val.gate_in_id = null;
                            }
                        }
                    );
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        receive_qty(item) {
            this.inputField.receive_date = new Date()
                .toISOString()
                .slice(0, 10);

            this.selectedItem = item;
            this.inputField.gate_in_id = item.gate_in_id;
            this.inputField.challan_no = item.challan_no ? item.challan_no : "";
            this.inputField.package = item.package;
            this.inputField.pkg_uom = item.pkg_uom;
            this.inputField.invoice_no = item.imp_code;

            this.dialog = true;
        },
        store_receive_qty() {

            let self = this;
            try {
                if (this.inputField.challan_no.trim().length == 0) {
                    $.notify("Challan No is required!", "error");
                } else {
                    this.inputField.images = this.imageData;
                    axios.put(this.url+"/store_inventory/gate_in/" + this.selectedItem.id, this.inputField)
                        .then(function (response) {
                            // console.log(response.data);
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                Object.values(self.tableData).forEach(
                                    (val, index) => {
                                        if (val.id == self.selectedItem.id) {
                                            val.challan_no =
                                                self.inputField.challan_no;
                                            val.gate_in_code = response.data.gate_in_code;
                                            val.gate_in_id = response.data.gate_in_id;
                                        }
                                    }
                                );
                                self.modalClose();
                            }
                        });
                }
            } catch (e) {
                console.log(e);
            }
        },
        printSlip(item){
            this.printDialog=false;
            axios
                .get(this.url + "/store_inventory/gate_in/slip_data/"+item.id)
                .then((response) => {
                    this.slip_data.challan_no=item.challan_no;
                    this.slip_data.gate_in_code=item.gate_in_code;
                    this.printDialog=true;
                    this.tableData.splice(this.tableData.indexOf(item), 1);
                });
        },
        modalClose(){
            this.isCameraOpen = false;
            this.isPhotoTaken = false;
            this.isShotPhoto = false;
            this.isLoading = false;
            this.imageData = [];
            this.dialog = false;
        },
        toggleCamera() {
          if(this.isCameraOpen) {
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
            video: true
          });


          navigator.mediaDevices
            .getUserMedia(constraints)
            .then(stream => {
              this.isLoading = false;
              this.$refs.camera.srcObject = stream;
            })
            .catch(error => {
              this.isLoading = false;
              alert("May the browser didn't support or there is some errors.");
            });
        },

        stopCameraStream() {
          let tracks = this.$refs.camera.srcObject.getTracks();

          tracks.forEach(track => {
            track.stop();
          });
        },

        takePhoto() {
            let self = this;
            if(!self.isPhotoTaken) {
                self.isShotPhoto = true;

                const FLASH_TIMEOUT = 50;

                setTimeout(() => {
                  self.isShotPhoto = false;
                }, FLASH_TIMEOUT);
            }

            // self.isPhotoTaken = !self.isPhotoTaken;

            const context = self.$refs.canvas.getContext('2d');
            context.drawImage(self.$refs.camera, 0, 0, 450, 337.5);

            const canvas = document.getElementById("photoTaken").toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
            self.imageData.push(canvas);
        },
        deleteFile(item, k){
            this.imageData.splice(k, 1);
        }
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
