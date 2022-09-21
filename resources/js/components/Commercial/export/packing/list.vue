<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
                <a class="btn btn-primary btn-sm" :href="`entry`">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Packing List
                                    <v-spacer></v-spacer>
                                    <v-text-field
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
                                    :items-per-page="5"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:header.po_no="{ header }">
                                        {{ header.text }}
                                        <v-menu
                                            offset-y
                                            :close-on-content-click="false"
                                        >
                                            <template
                                                v-slot:activator="{ on, attrs }"
                                            >
                                                <v-btn
                                                    icon
                                                    v-bind="attrs"
                                                    v-on="on"
                                                >
                                                    <v-icon
                                                        small
                                                        :color="
                                                            filterPoNOInput
                                                                ? '#089bab'
                                                                : ''
                                                        "
                                                    >
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div
                                                style="
                                                    background-color: white;
                                                    width: 280px;
                                                "
                                            >
                                                <v-text-field
                                                    v-model="filterPoNOInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterPoNOInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a
                                                type="button"
                                                class="action-btn dropdown-toggle"
                                                data-toggle="dropdown"
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                title="Action"
                                            >
                                                <i
                                                    class="las la-cog action-icon-group"
                                                ></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        view(item.packing_no)
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-eye bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >View</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        edit(item.packing_no)
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-pencil bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Edit</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        uploadPackingFile(
                                                            item.packing_no
                                                        )
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-upload bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Upload</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        sentToCommercial(
                                                            item.packing_no
                                                        )
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-paper-plane bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Sent To
                                                        Commercial</span
                                                    >
                                                </a>

                                                <a
                                                    v-if="data.user.super_admin"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        deletePackingInfo(
                                                            item.packing_no,
                                                            tableData.indexOf(
                                                                item
                                                            )
                                                        )
                                                    "
                                                    ><i
                                                        class="fa fa-trash text-danger"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Delete</span
                                                    >
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>

                <!-- file upload modal -->

                <v-dialog v-model="dialog" persistent max-width="500px">
                    <v-card>
                        <v-card-title class="modal-card-title">
                            <h6>{{ dialog_title }} - Packing Files</h6>
                            <v-spacer></v-spacer>
                            <button
                                type="button"
                                class="close"
                                @click="
                                    inputField.files = null;
                                    dialog = false;
                                "
                            >
                                <i class="fa fa-times"></i>
                            </button>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="form-group file-zone">
                                    <label>Packing Upload</label>
                                    <input
                                        @change="onFileChange($event)"
                                        type="file"
                                        id="files"
                                        ref="files"
                                        multiple="multiple"
                                    />
                                </div>
                                <table
                                    class="table table-borderless"
                                    style="margin-bottom: 0 !important"
                                >
                                    <tbody>
                                        <tr
                                            v-for="(items, index) in files"
                                            :key="index"
                                        >
                                            <td
                                                v-for="(
                                                    filedata, filedataindex
                                                ) in items"
                                                :key="filedataindex"
                                            >
                                                <a
                                                    :href="
                                                        '/production/packing/downloadFile/' +
                                                        filedata.id
                                                    "
                                                    target="blank"
                                                    data-placement="bottom"
                                                    data-toggle="tooltip"
                                                    :title="filedata.filename"
                                                >
                                                    <i
                                                        style="color: cadetblue"
                                                        class="fa fa-file fa-2x"
                                                    ></i>
                                                </a>

                                                <a
                                                    style="
                                                        vertical-align: 5px !important;
                                                        border: 1px solid red;
                                                        border-radius: 25px !important;
                                                        background: red !important;
                                                        color: #fff !important;
                                                    "
                                                    type="button"
                                                    class="fa fa-times"
                                                    @click="
                                                        deleteFile(
                                                            filedata.id,
                                                            index,
                                                            filedataindex
                                                        )
                                                    "
                                                >
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>

                            <v-btn
                                color="cyan darken-1"
                                style="color: white"
                                @click="saveFile"
                            >
                                Save
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- file upload modal -->
                <!-- view -->
                <ViweModal
                    v-if="viewModal"
                    :data="packingData"
                    @hideModal="viewModal = false"
                />
                <!-- end view -->
                <!-- edit -->
                <EditModal
                    v-if="editModal"
                    :data="packingData"
                    @hideModal="editModal = false"
                />
                <!-- end edit -->
            </v-app>
        </div>
    </div>
</template>

<script>
import ViweModal from "./view";
import EditModal from "./edit";
export default {
    name: "Packing_List",
    components: {
        EditModal,
        ViweModal,
    },
    data() {
        return {
            editModal: false,
            viewModal: false,
            packingData: {},
            dialog: false,
            dialog_title: "",
            filterPoNOInput: "",
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Packing NO",
                    value: "packing_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Order Code",
                //     value: "order_code",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Style No",
                //     value: "stl_no",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Country",
                //     value: "po_delivery_country_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Color",
                //     value: "color",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Po Delivery Date",
                //     value: "po_ex_fty",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Po Qty",
                //     value: "po_qty",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Packing Qty",
                    value: "total_packing_qty",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            inputField: { files: null, selected_packing_no: null },
            files: [],
            tableData: [],
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data.value;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterPoNOInput) {
                conditions.push(this.filterPoNO);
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
        filterPoNO(item) {
            return item.po_no
                ?.toLowerCase()
                .includes(this.filterPoNOInput.toLowerCase());
        },
        deletePackingInfo(packing_no, index) {
            if (confirm("are you sure?"))
                axios
                    .delete("/production/packing/entry/" + packing_no)
                    .then((resp) => {
                        $.notify("SuccessFully Packing Info delete", "success");
                        this.tableData.splice(index, 1);
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },
        uploadPackingFile(packing_no) {
            axios
                .get("/production/packing/entry/" + packing_no)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.files = response.data.value;
                    }
                });

            $("#files").val(null);
            this.inputField.selected_packing_no = packing_no;
            this.dialog_title = packing_no;
            this.dialog = true;
        },
        sentToCommercial(packing_no) {
            if (confirm("Want to sent Commercial?")) {
                axios
                    .post(
                        "/production/packing/sent_to_commercial/" + packing_no
                    )
                    .then(function (response) {
                        if (response.data.type === "success") {
                            $.notify(response.data.message, response.data.type);
                        }
                    });
            }
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        saveFile(e) {
            if (this.inputField.files == null) {
                $.notify("insert file first!", "error");
            } else {
                let self = this;
                e.preventDefault();
                let formData = new FormData();

                for (var i = 0; i < this.inputField.files.length; i++) {
                    let file = this.inputField.files[i];

                    formData.append("files[" + i + "]", file);
                }
                formData.append(
                    "packing_no",
                    this.inputField.selected_packing_no
                );

                axios
                    .post("/production/packing/uploadFiles", formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.dialog = false;
                        }
                    })
                    .catch(function () {
                        console.log("FAILURE!!");
                    });
            }
        },
        deleteFile(po_file_id, row, col) {
            let self = this;
            if (confirm("Want to delete?")) {
                axios
                    .delete("/production/packing/deleteFile/" + po_file_id)
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.files[row].splice(col, 1);
                        }
                    })
                    .catch(function () {
                        console.log("FAILURE!!");
                    });
            }
        },
        edit(packing_no) {
            let self = this;
            this.packingData = [];
            try {
                axios
                    .get("/production/packing/edit/" + packing_no)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.packingData = response.data;
                            self.editModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        view(packing_no) {
            let self = this;
            this.packingData = [];
            try {
                axios
                    .get("/production/packing/view/" + packing_no)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.packingData = response.data;
                            self.viewModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style></style>
