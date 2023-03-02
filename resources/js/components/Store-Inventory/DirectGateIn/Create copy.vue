<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Payment Planning">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Create
                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body py-2" style="padding-top: 20px; margin-bottom: 80px">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-3 pb-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" v-model="inputField.challan_no" class="form-control" id="challan_no"
                                        autocomplete="off" placeholder="Enter Challan No" />
                                    <label for="challan_no">Challan No</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="inputField.receive_date" class="datepicker form-control"
                                        id="receive_date" autocomplete="off" />
                                    <label for="receive_date">Receive Date :</label>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="row">
                            <div class="col-3 pt-3 pb-0">
                                <div class="form-group has-required has-float-label">
                                    <v-select class="select-data" id="supplier" v-model="inputField.supplier_id"
                                        :options="supplier" label="sup_name" :reduce="(sup) => sup.sup_id"
                                        @input="getSupplierWisePi" placeholder="Choose Supplier...">
                                    </v-select>
                                    <label for="supplier">Supplier</label>
                                </div>
                            </div>
                            <div class="col-3 pt-3 pb-0">
                                <a type="button" class="btn btn-sm btn-outline-success" @click="addPiInfo">
                                    <i class="ace-icon fa fa-plus bigger-120"></i>
                                    Add New PI
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8 py-0">
                                <div class="row consignment-pi-table table-responsive" style="height: 340px; width: auto">
                                    <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                        <thead>
                                            <tr style="background: aliceblue">
                                                <th scope="col"></th>
                                                <th scope="col">PI. No.</th>
                                                <th scope="col">
                                                    Total PI Qty
                                                </th>
                                                <th scope="col">
                                                    Total Receive Qty
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(
                                                                pi_data, index
                                                            ) in inputField.pi" :key="index">
                                                <td>
                                                    <button class="btn btn-xs btn-outline-danger" @click="
                                                        removePiRow(index)
                                                    ">
                                                        <i class="ace-icon fa fa-trash">
                                                        </i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <a href="#" @click="
                                                        editPiInfo(
                                                            pi_data,
                                                            index
                                                        )
                                                    ">
                                                        {{ pi_data.pi_no }}
                                                    </a>
                                                </td>
                                                <td>
                                                    {{ pi_data.total_pi_qty }}
                                                </td>

                                                <td>
                                                    {{
                                                        pi_data.total_receive_qty
                                                    }}
                                                </td>
                                            </tr>
                                            <tr v-if="inputField.pi.length > 0" style="background: cadetblue">
                                                <th colspan="2">Total</th>
                                                <th>{{ totalPiQuantity }}</th>
                                                <th>
                                                    {{ totalReceiveQuantity }}
                                                </th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-4 py-0" style="border-left: 1px solid #eee">
                                <div class="photo-section text-center">
                                    <div class="camera-button">
                                        <button type="button" class="btn btn-sm- btn-outline-primary button is-rounded"
                                            :class="{
                                                'is-primary': !isCameraOpen,
                                                'is-danger': isCameraOpen,
                                            }" @click="toggleCamera">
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

                                    <div v-if="isCameraOpen" v-show="!isLoading" class="camera-box mt-1"
                                        :class="{ flash: isShotPhoto }">
                                        <div class="camera-shutter" :class="{ flash: isShotPhoto }"></div>

                                        <video v-show="!isPhotoTaken" ref="camera" width="100%" height="100%"
                                            autoplay></video>
                                    </div>

                                    <div v-if="isCameraOpen && !isLoading" class="camera-shoot">
                                        <button type="button" class="button" @click="takePhoto">
                                            <img :src="
                                                url +
                                                '/assets/img/camera--v2.png'
                                            " />
                                        </button>
                                    </div>
                                    <canvas id="photoTaken" ref="canvas" :width="450" :height="375.7"
                                        style="display: none"></canvas>
                                </div>

                                <div class="show-photo" v-if="imageData.length > 0">
                                    <div class="row">
                                        <div v-for="(img, k) in imageData" class="col-2 px-1 py-0">
                                            <a style="
                                                                vertical-align: 1px !important;
                                                                border: 1px solid red;
                                                                border-radius: 25px !important;
                                                                background: red !important;
                                                                color: #fff !important;
                                                                position: relative;
                                                                top: 20px;
                                                            " type="button" @click="deleteFile(img, k)"
                                                class="fa fa-times">
                                            </a>
                                            <img :src="img" style="
                                                                width: 100%;
                                                                height: 50px;
                                                                margin: 5px;
                                                            " />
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
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="store">
                            <i class="las la-check"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- PI modal -->
        <v-dialog v-model="pi_dialog" persistent max-width="80%">
            <v-card>
                <v-card-title class="modal-card-title">
                    <h6 class="font-weight-bold modal-h4 text-center">
                        {{ pi_dialog_header_title }}
                    </h6>
                </v-card-title>

                <v-card-text class="card-padding">
                    <!-- <v-container> -->
                    <div class="row mx-1" style="margin-top: 0px">
                        <div class="row" style="margin-top: 8px">
                            <div class="col">
                                <div class="form-group has-required has-float-label">
                                    <v-select class="select-data" id="pi_no" v-model="selected_pi_id" :options="pi"
                                        label="pi_no" :reduce="(pi) => pi.id" @input="getItemWisePiData"
                                        placeholder="Choose PI NO..." :disabled="pi_dialog_done_btn_for_edit">
                                    </v-select>
                                    <label for="pi_no">PI NO</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input type="number" id="total_pi_qty" v-model="item_wise_pi_data.total_pi_qty"
                                        class="form-control" autocomplete="off" readonly />
                                    <label for="total_pi_qty">Total PI Qty</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input type="number" id="total_receive_qty" v-model="
                                        item_wise_pi_data.total_receive_qty
                                    " class="form-control" autocomplete="off" readonly />
                                    <label for="total_receive_qty">Total Receive Qty</label>
                                </div>
                            </div>
                        </div>
                        <div class="row consignment-pi-table table-responsive pt-0" style="height: 350px; width: auto">
                            <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                <thead>
                                    <tr class="sticky-top" style="background: aliceblue">
                                        <th scope="col">
                                            <input v-if="
                                                Object.keys(
                                                    item_wise_pi_data
                                                ).length
                                            " type="checkbox" id="check" v-model="check_all_pi" :value="false" @change="
    check_all_pi_data(
        item_wise_pi_data
    )
" />
                                        </th>
                                        <th scope="col">Item</th>
                                        <th scope="col">Color</th>
                                        <th scope="col">Size</th>
                                        <th scope="col">Country</th>
                                        <th scope="col">Tape Color</th>
                                        <th scope="col">Length</th>
                                        <th scope="col">PC Nine</th>
                                        <th scope="col">Shade</th>
                                        <th scope="col">Brand</th>
                                        <th scope="col">Tex</th>
                                        <th scope="col">DESC.</th>
                                        <th scope="col">CONS.</th>
                                        <th scope="col">PI PRICE</th>
                                        <th scope="col">PI QTY</th>
                                        <th scope="col">UOM</th>
                                        <th scope="col">PI VALUE</th>
                                        <th scope="col" style="width: 110px">
                                            QTY
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(
                                                        pi_info_data, index
                                                    ) in item_wise_pi_data.pi_data" :key="index">
                                        <td>
                                            <input type="checkbox" id="check" v-model="pi_info_data.check" :value="false"
                                                @change="
                                                    calculatePiInfo(
                                                        item_wise_pi_data
                                                    )
                                                " />
                                        </td>
                                        <td>
                                            {{ pi_info_data.item_name }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.clr_name }}
                                        </td>
                                        <td>
                                            {{
                                                pi_info_data.mr_product_size_name
                                            }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.country_name }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.tape_color }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.size_length }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.pc_nine }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.shade_name }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.brand }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.tex_name }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.stl_description }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.construction }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.pi_unit_price }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.pi_qty }}
                                        </td>
                                        <td>
                                            {{
                                                pi_info_data.measurement_short_name
                                            }}
                                        </td>
                                        <td>
                                            {{ pi_info_data.pi_value }}
                                        </td>
                                        <td>
                                            <input type="number" @input="
                                                calculatePiInfo(
                                                    item_wise_pi_data
                                                )
                                            " v-model="pi_info_data.qty" class="p-0 form-control" autocomplete="off"
                                                style="
                                                                width: 60px;
                                                                text-align: center;
                                                            " :readonly="
                                                                pi_info_data.check
                                                                    ? false
                                                                    : true
                                                            " />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- </v-container> -->
                </v-card-text>
                <v-card-actions class="mt-5">
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="pi_dialog = false">
                        Close
                    </v-btn>
                    <v-btn color="blue darken-1" style="color: white" v-if="pi_dialog_done_btn_for_add"
                        @click="savePiInfo(item_wise_pi_data)">
                        Done
                    </v-btn>
                    <v-btn color="blue darken-1" style="color: white" v-if="pi_dialog_done_btn_for_edit"
                        @click="updatePiInfo(item_wise_pi_data)">
                        Done
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- PI modal -->
    </div>
</template>

<script>
export default {
    name: "bill_of_entry_submission_Create",
    data() {
        return {
            url: window.location.origin,
            loader: false,
            check_all_pi: false,
            supplier: [],
            pi: [],
            selected_pi_id: null,
            selected_pi_index_edit: null,
            item_wise_pi_data: {},
            pi_dialog: false,
            pi_dialog_header_title: "",
            pi_dialog_done_btn_for_add: false,
            pi_dialog_done_btn_for_edit: false,
            totalPiQuantity: null,
            totalReceiveQuantity: null,

            isCameraOpen: false,
            isPhotoTaken: false,
            isShotPhoto: false,
            isLoading: false,
            imageData: [],

            inputField: {
                supplier_id: null,
                receive_date: null,
                challan_no: "",
                images: [],
                pi: [],
            },
        };
    },
    created() {
        axios
            .get("/store_inventory/direct_gate_in/create")
            .then((response) => {
                this.supplier = Object.values(response.data.supplier);
            })
            .catch((error) => {
                this.errors = true;
            });
    },
    methods: {
        getSupplierWisePi() {
            if (this.inputField.supplier_id) {
                axios
                    .get(
                        "/store_inventory/direct_gate_in/get_supplier_wise_pi/" +
                        this.inputField.supplier_id
                    )
                    .then((response) => {
                        this.pi = Object.values(response.data.pi);
                    })
                    .catch((error) => {
                        this.errors = true;
                    });
            } else {
                this.inputField.pi = [];
                this.pi = [];
            }
        },
        addPiInfo() {
            if (this.inputField.supplier_id) {
                this.item_wise_pi_data = {};
                this.selected_pi_id = null;
                this.check_all_pi = false;
                this.pi_dialog_header_title = "Add New Item for PI";
                this.pi_dialog_done_btn_for_add = true;
                this.pi_dialog_done_btn_for_edit = false;
                this.pi_dialog = true;
            } else {
                $.notify("Please select Supplier First!", "error");
            }
        },
        editPiInfo(pi_information, index) {
            this.item_wise_pi_data = JSON.parse(JSON.stringify(pi_information));
            this.selected_pi_id = pi_information.pi_id;
            this.selected_pi_index_edit = index;
            let found_uncheck_item = false;
            Object.values(pi_information.pi_data).forEach(function (val) {
                if (!val.check) {
                    found_uncheck_item = true;
                }
            });

            this.check_all_pi = true;
            if (found_uncheck_item) {
                this.check_all_pi = false;
            }

            this.pi_dialog_header_title = "Edit Item for PI";
            this.pi_dialog_done_btn_for_add = false;
            this.pi_dialog_done_btn_for_edit = true;
            this.pi_dialog = true;
        },
        getItemWisePiData() {
            if (this.selected_pi_id) {
                axios
                    .get(
                        "/store_inventory/direct_gate_in/get_item_wise_pi_data/" +
                        this.selected_pi_id
                    )
                    .then((response) => {
                        this.check_all_pi = false;
                        this.item_wise_pi_data = response.data.pi_info;
                    })
                    .catch((error) => {
                        this.errors = true;
                    });
            } else {
                this.item_wise_pi_data = {};
                this.check_all_pi = false;
            }
        },
        check_all_pi_data(pi_information) {
            if (this.check_all_pi) {
                let total_pi_qty = 0;
                let total_receive_qty = 0;
                Object.values(pi_information.pi_data).forEach(function (val) {
                    val.check = true;
                    if (val.qty == null) {
                        val.qty = parseFloat(val.pi_qty ? val.pi_qty : 0);
                    }

                    total_pi_qty += val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    total_receive_qty += val.qty ? parseFloat(val.qty) : 0;
                });
                pi_information.total_pi_qty = total_pi_qty;
                pi_information.total_receive_qty = total_receive_qty;
            } else {
                Object.values(pi_information.pi_data).forEach(function (val) {
                    val.check = false;
                });
                pi_information.total_pi_qty = null;
                pi_information.total_receive_qty = null;
            }
        },
        calculatePiInfo(pi_information) {
            let total_pi_qty = 0;
            let total_receive_qty = 0;
            let found_uncheck_item = false;
            Object.values(pi_information.pi_data).forEach(function (val) {
                if (val.check) {
                    if (val.qty == null) {
                        val.qty = parseFloat(val.pi_qty ? val.pi_qty : 0);
                    }
                    total_pi_qty += val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    total_receive_qty += val.qty ? parseFloat(val.qty) : 0;
                } else {
                    found_uncheck_item = true;
                }
            });
            pi_information.total_pi_qty = total_pi_qty;
            pi_information.total_receive_qty = total_receive_qty;
            if (found_uncheck_item) {
                this.check_all_pi = false;
            } else {
                this.check_all_pi = true;
            }
        },
        savePiInfo(pi_information) {
            if (Object.keys(pi_information).length) {
                let found_check_item = false;
                Object.values(pi_information.pi_data).forEach(function (val) {
                    if (val.check) {
                        found_check_item = true;
                    }
                });
                if (found_check_item) {
                    if (this.inputField.pi.length == 0) {
                        this.inputField.pi.push(pi_information);
                        this.calculateTotal();
                        this.pi_dialog = false;
                    } else {
                        let already_exist = false;
                        this.inputField.pi.forEach(function (val) {
                            if (val.pi_id == pi_information.pi_id) {
                                already_exist = true;
                            }
                        });
                        if (already_exist) {
                            $.notify("This pi is already exist!", "error");
                        } else {
                            this.inputField.pi.push(pi_information);
                            this.calculateTotal();
                            this.pi_dialog = false;
                        }
                    }
                } else {
                    $.notify("Please select At least one Item!", "error");
                }
            } else {
                $.notify("Please select PI First!", "error");
            }
        },
        updatePiInfo(pi_information) {
            let found_check_item = false;
            Object.values(pi_information.pi_data).forEach(function (val) {
                if (val.check) {
                    found_check_item = true;
                }
            });
            if (found_check_item) {
                this.inputField.pi[this.selected_pi_index_edit] = JSON.parse(
                    JSON.stringify(pi_information)
                );
                this.calculateTotal();
                this.pi_dialog = false;
            } else {
                $.notify("Please select At least one Item!", "error");
            }
        },
        calculateTotal() {
            let total_pi_qty = 0;
            let total_receive_qty = 0;
            this.inputField.pi.forEach(function (val) {
                total_pi_qty += parseFloat(
                    val.total_pi_qty ? val.total_pi_qty : 0
                );
                total_receive_qty += parseFloat(
                    val.total_receive_qty ? val.total_receive_qty : 0
                );
            });
            this.totalPiQuantity = total_pi_qty;
            this.totalReceiveQuantity = total_receive_qty;
        },
        removePiRow(index) {
            this.inputField.pi.splice(index, 1);
            this.calculateTotal();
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
            if (this.inputField.challan_no.trim().length == 0) {
                $.notify("Challan No is required!", "error");
            } else if (this.inputField.supplier_id == null) {
                $.notify("Supplier is required!", "error");
            } else if (this.inputField.pi.length == 0) {
                $.notify("Please select at least one PI!", "error");
            } else {
                let self = this;
                this.inputField.images = this.imageData;
                axios
                    .post("/store_inventory/direct_gate_in", this.inputField)
                    .then(function (response) {
                        if (response.data.type === "success") {
                            if (this.isCameraOpen) {
                                this.isCameraOpen = false;
                                this.isPhotoTaken = false;
                                this.isShotPhoto = false;
                                this.stopCameraStream();
                            }
                            self.$emit("tableReset", response.data.value);
                            self.$emit("hideModal");
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            }
        },
    },
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>

<style scoped>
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
</style>
