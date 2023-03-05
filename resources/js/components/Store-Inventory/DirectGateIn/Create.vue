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
                        </div>
                        <div class="row">
                            <div class="col-8 py-0">
                                <div class="row consignment-pi-table table-responsive" style="height: 340px; width: auto">
                                    <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                        <thead>
                                            <tr style="background: aliceblue">
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-if="
                                                        Object.keys(
                                                            inputField.pi
                                                        ).length > 0
                                                    " type="checkbox" id="check" v-model="check_all_pi" :value="false"
                                                        @change="
                                                            check_all_pi_data()
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="filter_pi_no" type="text" name="filter"
                                                        id="filter_pi_no" class="form-control" autocomplete="off"
                                                        placeholder="PI. No." :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="filter_unit" type="text" name="filter" id="filter_unit"
                                                        class="form-control" autocomplete="off" placeholder="Unit"
                                                        :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="filter_buyer" type="text" name="filter"
                                                        id="filter_buyer" class="form-control" autocomplete="off"
                                                        placeholder="Buyer" :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="filter_mode" type="text" name="filter" id="filter_mode"
                                                        class="form-control" autocomplete="off" placeholder="Mode"
                                                        :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="
                                                        filter_booking_no
                                                    " type="text" name="filter" id="filter_booking_no"
                                                        class="form-control" autocomplete="off" placeholder="Booking. No."
                                                        :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="
                                                        filter_category
                                                    " type="text" name="filter" id="filter_category"
                                                        class="form-control" autocomplete="off" placeholder="Category"
                                                        :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="
                                                        filter_total_pi_qty
                                                    " type="text" name="filter" id="filter_total_pi_qty"
                                                        class="form-control" autocomplete="off" placeholder="Total PI Qty"
                                                        :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                                <th scope="col" style="
                                                                                vertical-align: middle;
                                                                            ">
                                                    <input v-model="filter_send_by" type="text" name="filter"
                                                        id="filter_send_by" class="form-control" autocomplete="off"
                                                        placeholder="Send By" :readonly="
                                                            Object.keys(
                                                                inputField.pi
                                                            ).length == 0
                                                        " />
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(
                                                                            pi_data, index
                                                                        ) in filteredPiData" :key="index">
                                                <td>
                                                    <input type="checkbox" id="check" v-model="pi_data.check" :value="false"
                                                        @change="
                                                            check_all_pi_data_are_select_or_not()
                                                        " />
                                                </td>
                                                <td>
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
                                                        pi_data.shipping_mode_name
                                                    }}
                                                </td>
                                                <td>
                                                    {{ pi_data.booking_no }}
                                                </td>

                                                <td>
                                                    {{ pi_data.pi_category }}
                                                </td>
                                                <td>
                                                    {{ pi_data.total_pi_qty }}
                                                </td>
                                                <td>
                                                    {{ pi_data.sender }}
                                                </td>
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
    </div>
</template>

<script>
export default {
    name: "bill_of_entry_submission_Create",
    data() {
        return {
            filter_pi_no: "",
            filter_unit: "",
            filter_buyer: "",
            filter_mode: "",
            filter_booking_no: "",
            filter_category: "",
            filter_total_pi_qty: "",
            filter_send_by: "",

            url: window.location.origin,
            loader: false,
            check_all_pi: false,
            supplier: [],

            isCameraOpen: false,
            isPhotoTaken: false,
            isShotPhoto: false,
            isLoading: false,
            imageData: [],

            inputField: {
                supplier_id: null,
                item: null,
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
                this.inputField.receive_date = new Date()
                    .toISOString()
                    .slice(0, 10);
            })
            .catch((error) => {
                this.errors = true;
            });
    },
    computed: {
        filteredPiData: function () {
            let filteredPi = this.inputField.pi;
            if (this.filter_pi_no && this.filter_pi_no.trim().lenght != 0) {
                filteredPi = filteredPi.filter((value) => {
                    return value.pi_no
                        ?.toLowerCase()
                        .includes(
                            this.filter_pi_no.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_unit && this.filter_unit.trim().lenght != 0) {
                filteredPi = filteredPi.filter((value) => {
                    return value.unit_name
                        ?.toLowerCase()
                        .includes(this.filter_unit.trim().toLowerCase().trim());
                });
            }
            if (this.filter_buyer && this.filter_buyer.trim().lenght != 0) {
                filteredPi = filteredPi.filter((value) => {
                    return value.buyer_name
                        ?.toLowerCase()
                        .includes(
                            this.filter_buyer.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_mode && this.filter_mode.trim().lenght != 0) {
                filteredPi = filteredPi.filter((value) => {
                    return value.shipping_mode_name
                        ?.toLowerCase()
                        .includes(this.filter_mode.trim().toLowerCase().trim());
                });
            }
            if (
                this.filter_booking_no &&
                this.filter_booking_no.trim().lenght != 0
            ) {
                filteredPi = filteredPi.filter((value) => {
                    return value.booking_no
                        ?.toLowerCase()
                        .includes(
                            this.filter_booking_no.trim().toLowerCase().trim()
                        );
                });
            }
            if (
                this.filter_category &&
                this.filter_category.trim().lenght != 0
            ) {
                filteredPi = filteredPi.filter((value) => {
                    return value.pi_category
                        ?.toLowerCase()
                        .includes(
                            this.filter_category.trim().toLowerCase().trim()
                        );
                });
            }
            if (
                this.filter_total_pi_qty &&
                this.filter_total_pi_qty.trim().lenght != 0
            ) {
                filteredPi = filteredPi.filter((value) => {
                    return value.total_pi_qty
                        ?.toLowerCase()
                        .includes(
                            this.filter_total_pi_qty.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_send_by && this.filter_send_by.trim().lenght != 0) {
                filteredPi = filteredPi.filter((value) => {
                    return value.sender
                        ?.toLowerCase()
                        .includes(
                            this.filter_send_by.trim().toLowerCase().trim()
                        );
                });
            }

            return filteredPi;
        },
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
                        this.check_all_pi = false;
                        this.inputField.pi = Object.values(response.data.pi);
                    })
                    .catch((error) => {
                        this.errors = true;
                    });
            } else {
                this.inputField.pi = [];
            }
        },
        check_all_pi_data() {
            if (this.check_all_pi) {
                let total_pi_qty = 0;
                let total_receive_qty = 0;
                Object.values(this.inputField.pi).forEach(function (val) {
                    val.check = true;
                });
            } else {
                Object.values(this.inputField.pi).forEach(function (val) {
                    val.check = false;
                });
            }
        },
        check_all_pi_data_are_select_or_not() {
            let found_uncheck_pi = false;
            Object.values(this.inputField.pi).forEach(function (val) {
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
            } else if (this.inputField.item == null) {
                $.notify("Item is required!", "error");
            } else if (this.inputField.supplier_id == null) {
                $.notify("Supplier is required!", "error");
            } else if (Object.values(this.inputField.pi).length == 0) {
                $.notify("PI Not Found!", "error");
            } else {
                let found_check_pi = false;
                Object.values(this.inputField.pi).forEach(function (val) {
                    if (val.check == true) {
                        found_check_pi = true;
                    }
                });
                if (found_check_pi) {
                    let self = this;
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
                            $.notify(response.data.message, response.data.type);
                        });
                } else {
                    $.notify("Please select at least one PI!", "error");
                }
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
