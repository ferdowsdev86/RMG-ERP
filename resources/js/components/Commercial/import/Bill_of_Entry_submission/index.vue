<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right py-0">
                <a class="btn btn-primary btn-sm" @click="create">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <!-- <template v-if="tableData.length <= 2">
                    <style>
                        .dropdown-menu.show {
                            position: absolute;
                            will-change: transform;
                            z-index: 11111;
                            display: flex;
                            top: 32px;
                            left: -70px;
                            transform: translate3d(-271px, -49px, 0px);
                        }
                    </style>
                </template> -->
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Submission List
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
                                    <template
                                        v-slot:header.lc_number="{ header }"
                                    >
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
                                                            filterIlcNbrInput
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
                                                    v-model="filterIlcNbrInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterIlcNbrInput = ''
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
                                                    @click="edit(item.id)"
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
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Latter Print"
                                                    @click="
                                                        viewLetterPrint(item)
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Letter Print</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        uploadPackingFile(item.id)
                                                    "
                                                    ><i
                                                        class="ace-icon fa fa-upload bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Upload</span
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
                            <h6>{{ dialog_title }} - Submission Files</h6>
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

                <CreateModal
                    v-if="createModal"
                    :data="createData"
                    @hideModal="createModal = false"
                />
                <!-- edit -->
                <!-- <EditModal
                    v-if="editModal"
                    :data="editData"
                    @hideModal="editModal = false"
                /> -->
                <!-- end edit -->
                <LetterPrintModal
                    v-if="letterPrintModal"
                    :item="viewLetterPrintData"
                    @hideModal="letterPrintModal = false"
                />
            </v-app>
        </div>
    </div>
</template>

<script>
import CreateModal from "./create";
// import EditModal from "./Edit";
import LetterPrintModal from "./letterPrint";

export default {
    name: "Bill_of_Entry_Submission_List",
    components: {
        CreateModal,
        // EditModal,
        LetterPrintModal,
    },
    data() {
        return {
            filterIlcNbrInput: "",
            search: "",
            dialog_title:"",
            inputField: { files: null, selected_packing_no: null },
            dialog: false,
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
                    text: "File No",
                    value: "file_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "unit",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "submission Date",
                    value: "submission_date",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Submission Code",
                    value: "bill_submission_code",
                    align: "center",
                    // width: "60px",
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
            // currencyList: [],
            tableData: [],
            createModal: false,
            createData: {},
            // editModal: false,
            // editData: {},
            viewLetterPrintData: [],
            letterPrintModal: false,
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];
            // if (this.filterIlcNbrInput) {
            //     conditions.push(this.filterIlcNbr);
            // }
            // if (this.filterItemNameInput) {
            //     conditions.push(this.filterItemName);
            // }
            // if (this.filterItemCodeInput) {
            //     conditions.push(this.filterItemCode);
            // }
            // if (this.filterDescriptionInput) {
            //     conditions.push(this.filterDescription);
            // }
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
        // filterIlcNbr(item) {
        //     return item.lc_number
        //         ?.toLowerCase()
        //         .includes(this.filterIlcNbrInput.toLowerCase());
        // },

        onFileChange(event) {
            this.inputField.files = event.target.files;
        },

        create() {
            axios
                .get("/commercial/import/bill-of-entry-submission/create")
                .then((response) => {
                    if (response.data.type === "success") {
                        this.createData = response.data;
                    } else {
                        this.createData = [];
                    }
                    this.createModal = true;
                });
        },
        // edit(planning_master_id) {
        //     let self = this;
        //     this.editData = [];
        //     try {
        //         axios
        //             .get(
        //                 "/commercial/bank/payment_planning/" +
        //                     planning_master_id +
        //                     "/edit"
        //             )
        //             .then((response) => {
        //                 if (response.data.type === "success") {
        //                     this.editData = response.data;
        //                     self.editModal = true;
        //                 }
        //             });
        //     } catch (e) {
        //         console.log(e);
        //     }
        // },
        // deletePlanning(planning_master_id, index) {
        //     if (confirm("are you sure?"))
        //         axios
        //             .delete(
        //                 "/commercial/bank/payment_planning/" +
        //                     planning_master_id
        //             )
        //             .then((resp) => {
        //                 $.notify(
        //                     "SuccessFully Planning Data delete",
        //                     "success"
        //                 );
        //                 this.tableData.splice(index, 1);
        //             })
        //             .catch((error) => {
        //                 console.log(error);
        //             });
        // },

        viewLetterPrint(data) {
            this.viewLetterPrintData = [];
            try {
                axios
                    .get("/commercial/import/bill-of-entry-submission/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewLetterPrintData = response.data;
                            this.letterPrintModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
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
        uploadPackingFile(id) {
            axios
                .get("/commercial/import/file_upload_data/" + id)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.files = response.data.value;
                    }
                });

            $("#files").val(null);

            this.dialog_title = 'Submission File';
            this.dialog = true;
        },
    },
};
</script>
<style></style>
