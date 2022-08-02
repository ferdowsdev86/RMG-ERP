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
                                Export Document List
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

                            <div class="panel-body" id="printArea">                                
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" :class="tableClass ? 'v-data-table' : ''" class="elevation-2 table table-bordered masterTable">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    

                                    <template
                                            v-slot:item.actions="{ item }">
                                                 <a
                                                @click="editItem(item, tableData.indexOf(item))"
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit Export Document"
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>                                            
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

<FormModal v-if="FormModal" :item="formData" @hideModal="FormModal = false"  />
    </div><!-- /.page-content -->
</template>

<script>
import FormModal from './FormModal';
export default {
    name: "CustomInfo",
    components: {
        FormModal
    },
    data() {
        return {
            
            fields:{
                id:"",
                file_id:"",
                invoice_no:"",
            },
            tableClass:false,
            FormModal:false,
            tableData:[],
            formData:[],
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
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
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
                    // width: "20%",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class:"hidden-print font12"
                },
            ]
        };
    },
    props: ['attributes'],

    created() {
        this.tableData = this.attributes.export;
        
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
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

        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        editItem(data, k)
        {
            try{
                // console.log(data);
                this.FormModal = true;
                // axios.get('btb/edit/'+data.id)
                // .then(response => {
                //         if(response.data.status === true){
                //             this.editData = response.data.data;
                //             this.editIndex = k;
                //             this.editModal = true;
                //         }
                //     })

                this.formData = data;
                console.log(this.formData)
            } catch (e){
                console.log(e)
            }
        },
        update(data)
        {   
            // axios.post('btb/update',data)
            // .then(res => {
            //     if(res.data.status === true)
            //     {
                    // var k = this.editIndex;
                    // this.filteredData[k].lc_date = data.value.lc_date;
                    // this.filteredData[k].lc_status = data.value.lc_status;
                    // this.filteredData[k].lc_currency = data.value.lc_currency;
                    // this.filteredData[k].lc_period = data.value.lc_period;
                    // this.filteredData[k].from_date_name = data.value.from_date_name;
                    // this.filteredData[k].interest = data.value.interest;
                    // this.filteredData[k].lc_type_name = data.value.lc_type_name;
                    // this.filteredData[k].supplier_period = data.value.supplier_period;
                    // this.filteredData[k].bbk_reference_no = data.value.bbk_reference_no;
                    // this.filteredData[k].close_date = data.value.close_date;
                    // this.editModal=false;
                    // $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    
                // }else{
                //     this.errors = res.data.errors;
                // }
            // })
            // .catch(err=>{
            //     console.log(err);
            // });
        },
        


    }
};
</script>

<style scoped>

</style>
