<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                        <v-col>
                            <!-- <v-card> -->

                            <div class="panel-heading">
                            <v-card-title class="custom-header">
                                Export Invoice List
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
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2 table table-bordered masterTable">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }" class="hidden-print">
                                        <button type="button" class="btn btn-sm btn-primary"
                                            @click="showPploadFileModal(item,tableData.indexOf(item))" title="Challan Upload"><i class="text-white fa fa-upload"></i>
                                        </button>
                                        <a v-if="item.file" download target="_blank" :href="`/storage/${item.file}`" class="btn btn-sm btn-success" title="Challan Download"><i class="text-white fa fa-download"></i></a>
                                    </template>
                                </v-data-table>
                            </div>

                            <!-- </v-card> -->
                        </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>



        <!-- File Upload Modal -->
        <div id="splTrack-modal" v-if="uploadFileModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-md" style="width: 800px !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ upload_export_info.invoice_no }} Challan Upload</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body px-2" style="padding-top: 20px;">
                            <div class="col-md-12 col-sm-12 pt-0 pb-3 px-1">
                                <div class="form-group has-required has-float-label">
                                    <input type="file" class="form-control" style="height: 45px !important;" @change="fileChange" id="upload_file">
                                    <label for="upload_file" >Challan</label>
                                    <small class="text-danger">You can only upload <strong style="font-size: 10px;">docx, doc, pdf, xlsx, csv, jpeg, jpg or png</strong> type file and size must <= 5 MB.</small>
                                    <small v-if="errors.file_type" class="text-danger">{{ errors.file_type[0] }}</small>
                                </div>
                            </div> 
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="uploadFileModal = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="uploadFile()">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- /.page-content -->


</template>

<script>
export default {
    name: "ExportInvoice",
    data() {
        return {
            loader:true,
            filterInvoiceNumberInput: "",
            uploadFileModal:false,
            tableData:[],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7%",
                    divider: true,
                    class: "custom-header font12",
                },

                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Invoice Date",
                    value: "invoice_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Exp. No.",
                    value: "exp_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Exp. Date",
                    value: "exp_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "ELC No.",
                    value: "elc_no",
                    align: "left",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "ELC Date",
                    value: "elc_date",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "ELC Bank",
                    value: "bank_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class:"font12"
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "130px",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class:"hidden-print font12"
                },
            ],

            upload_export_info:{
                export_master_id:'',
                invoice_no:'',
                file_type:'Challan',
                old_file_delete:false,
            },
            upload_file:"",
            errors:{}
        };
    },
    props: ['attributes'],

    created() {
        this.tableData = this.attributes.export;
        
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterInvoiceNumberInput) {
                conditions.push(this.filterInvoiceNo);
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

        filterInvoiceNo(item) {
            return item.invoice_no
                ?.toLowerCase()
                .includes(this.filterInvoiceNoInput.toLowerCase());
        },
   
        showPploadFileModal(item,index){
            this.upload_export_info = {
                export_master_id:'',
                invoice_no:'',
                file_type:'Challan',
                old_file_delete:false,
                index:''
            };
            this.upload_file = "";
            this.upload_export_info.export_master_id = item.id;
            this.upload_export_info.invoice_no = item.invoice_no;
            this.upload_export_info.index = index;
            this.uploadFileModal = true;
        },
        fileChange(e)
        {
            this.upload_file = e.target.files[0];
        },
        uploadFile()
        {
            try {
                if(!this.upload_file)
                {
                    $.notify('Please upload file!', 'error');
                }else{
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };

                    let formData = new FormData();
                    formData.append("exp_file", this.upload_file);
                    formData.append("export_data", JSON.stringify(this.upload_export_info));
                    axios.post("/production/export-invoice/challan-upload", formData, config).then((response) => {
                        if (response.data.type === "success") {
                            const k = this.upload_export_info.index;
                            this.filteredData[k].file = response.data.value.file;
                            this.uploadFileModal = false;
                        }
                        $.notify(response.data.message, response.data.type);
                    });
                }
                
            } catch (e) {
                console.log(e);
            }
        }

    }
};
</script>

<style scoped>

</style>
