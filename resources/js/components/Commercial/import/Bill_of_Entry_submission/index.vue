<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right py-0">
                <a class="btn btn-primary btn-sm" @click="create">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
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
                                                        uploadPackingFile(item,tableData.indexOf(item))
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
                                    dialog = false;
                                "
                            >
                                <i class="fa fa-times"></i>
                            </button>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="form-group has-float-label" 
                                   >
                                    <input type="file" class="form-control"  
                                     style="line-height: 17px; margin-bottom: 0px;"
                                     v-on:change="uploadFile" 
                                    :id="'file_path'" autocomplete="off" required/>
                                    <label :for="'file_path'">File</label>
                               </div>
                                <a v-if="path"
                                        type="button"
                                        class="btn btn-xs text-white article-update btn-success hidden-print"
                                      
                                        :href="'/storage/Commercial/Submission/'+ path"
                                        download
                                        ><i class="ace-icon fa fa-download bigger-120"></i
                                    ></a>
                                    <p v-else>No file exist</p>
           

                                <table
                                    class="table table-borderless"
                                    style="margin-bottom: 0 !important"
                                >
                                    <tbody>
                                    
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
                <EditModal
                    v-if="editModal"
                    :data="editData"
                    @hideModal="editModal = false"
                />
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
import EditModal from "./edit";
import LetterPrintModal from "./letterPrint";

export default {
    name: "Bill_of_Entry_Submission_List",
    components: {
        CreateModal,
        EditModal,
        LetterPrintModal,
    },
    data() {
        return {
            filterIlcNbrInput: "",
            search: "",
            dialog_title:"",
            path:"",
            dialog: false,
            index:"",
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
                    text: "Submission Code",
                    value: "bill_submission_code",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "unit_name",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bank",
                    value: "bank_name",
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
            editModal: false,
            editData: {},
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

        uploadFile(e) {
            this.file1 = e.target.files[0];
            console.log(this.file1);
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
        edit(id) {
            let self = this;
            this.editData = [];
            try {
                axios
                    .get(
                        "/commercial/import/bill-of-entry-submission/" +
                            id +
                            "/edit"
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.editData = response.data;
                            self.editModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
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
          
        },
        uploadPackingFile(data,k) {
            this.index = k;
            this.dialog_title = data.bill_submission_code;
            this.path = data.path;
            this.dialog = true;
        },
        saveFile()
        {
          const config = {
          headers: {
            "content-type": "multipart/form-data",
            },
            };
            let formData = new FormData();
        formData.append("file1", this.file1);
        formData.append("fields", JSON.stringify(this.dialog_title));
        axios.post("/commercial/import/bill-of-entry-submission/file_upload_data", formData, config).then((response) => {
           
                    console.log(response.data);
                        if(response.data.status === true)
                        {

                    this.filteredData[this.index].path =response.data.value.path;
                    this.dialog = false;

                    this.index = '';
                    this.dialog_title = '';
                    this.path = '';

                        }
            
                       
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
                  
        },
    },
};
</script>
<style></style>
