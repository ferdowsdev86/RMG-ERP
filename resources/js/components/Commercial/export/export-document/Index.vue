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

                            <div class="panel-body" >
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
                                            <a
                                                @click="billOfDraftReport(item, tableData.indexOf(item))"
                                                type="button"
                                                class="btn btn-xs btn-success text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Of Draft"
                                                ><i class="fa fa-file-text"></i></a>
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

<FormModal v-if="FormModal" :item="formData" @hideModal="FormModal = false"  @getData="setData"/>
<BillOfDraftModal v-if="BillOfDraftModal" :item="billOfDraftData" @hideModal="BillOfDraftModal = false" />
    </div><!-- /.page-content -->
</template>

<script>
import FormModal from './FormModal';
import BillOfDraftModal from './BIllOfDraftModal';
export default {
    name: "CustomInfo",
    components: {
        FormModal,
        BillOfDraftModal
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
            BillOfDraftModal:false,
            tableData:[],
            formData:[],
            billOfDraftData:[],
            editIndex:"",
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
                    text: "Country",
                    value: "cnt_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class:"font12"
                },
                {
                    text: "IC receive Dt.",
                    value: "lc_receive_date",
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
                    width: "8%",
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

                this.FormModal = true;
                this.editIndex = k;
                this.formData = data;
            } catch (e){
                console.log(e)
            }
        },
        billOfDraftReport(data, k)
        {
            try{
                this.BillOfDraftModal = true;

                var export_master_id = data.id;


                axios.get('/commercial/export/export-document/bill-of-lading/'+export_master_id)
                .then((response) => {
                    if(response.data.type === 'success'){
                        this.billOfDraftData = response.data.export;
                        console.log(this.billOfDraftData)

                    }

                })

            } catch (e){
                console.log(e)
            }
        },
        setData(value){
            var k = this.editIndex;
            this.filteredData[k].cus_noting = value.cus_noting;
            this.filteredData[k].assessment_date = value.assessment_date;
            this.filteredData[k].examine_date = value.examine_date;
            this.filteredData[k].exp_release_date = value.exp_release_date;
            this.filteredData[k].ex_factory_date = value.ex_factory_date;
            this.filteredData[k].feeder_mode = value.feeder_mode;
            this.filteredData[k].shipping_bill_no = value.shipping_bill_no;
            this.filteredData[k].shipping_bill_date = value.shipping_bill_date;
            this.filteredData[k].shipping_discount = value.shipping_discount;
            this.filteredData[k].passbook_vol_no = value.passbook_vol_no;
            this.filteredData[k].passbook_page_no = value.passbook_page_no;
            this.filteredData[k].feeder_amount = value.feeder_amount;
            this.filteredData[k].lc_receive_date = value.lc_receive_date;
            this.filteredData[k].bl_no = value.bl_no;
            this.filteredData[k].bl_date = value.bl_date;
            this.filteredData[k].bl_release_date = value.bl_release_date;
            this.filteredData[k].bl_surrender_date = value.bl_surrender_date;
            this.filteredData[k].import_from_epz = value.import_from_epz;

        }

    }
};
</script>

<style scoped>

</style>
