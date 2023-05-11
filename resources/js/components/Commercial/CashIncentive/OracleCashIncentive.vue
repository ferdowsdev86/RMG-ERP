<template>
    <div class="row">

        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <a href="/commercial/oracle-cash-incentive/entry" class="btn btn-primary btn-sm"><i class="las la-plus-circle"></i> Apply New</a>
                </div>
                <v-app>
                        <v-main>
                            <!-- <v-container> -->
                                    <v-row>
                                        <v-col>
                                            <!-- <v-card> -->

                                                <div class="panel-heading">
                                                    <v-card-title class="custom-header">

                                                            Oracle Cash Incentive List
                                                        <v-spacer></v-spacer>
                                                        <v-text-field class="search-modify"
                                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                        ></v-text-field>
                                                    </v-card-title>
                                                </div>


                                                <div class="panel-body approval-panel-body web-view">

                                                    <v-data-table
                                                    :headers="headers"
                                                    :options.sync="options"
                                                    :items="filteredData"
                                                    :items-per-page="10"
                                                    :search="search"
                                                    :server-items-length="totalDesserts"
                                                    :loading="loading"
                                                    class="elevation-2"
                                                    >

                                                    <template v-slot:header.file_no="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterFileInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterFileInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterFileInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>
                                                    <template v-slot:header.unit_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterUnitInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterUnitInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterUnitInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>

                                                    <template v-slot:header.bank_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterBankInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterBankInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterBankInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>

                                                    <template #item.index="{ item }">
                                                        {{ tableData.indexOf(item) +1 }}
                                                    </template>
                                                    <template v-slot:item.actions="{ item }">
                                                        <div class="btn-group">
                                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                                                <i class="las la-cog action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu">

                                                                <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    :href="`/commercial/cash-incentive/edit/${item.id}`"><i class="text-primary fa fa-edit bigger-120"></i> <span class="text-black">Edit</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="view(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                </a> -->
                                                                <template v-if="parseInt(item.incentive_type) == 1">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaOnePrcnt(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa 1%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaOnePrcnt2p(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa 1% 2P</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKhaOnePrcnt(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Kha 1%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKhaOnePrcnt2p(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Kha 1% 2P</span>
                                                                    </a>
                                                                </template>
                                                                <template v-if="parseInt(item.incentive_type) == 4">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaFourPrcnt(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa 4%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaFourPrcnt2p(item)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa 4% 2P</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormGhaFourPrcnt(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Gha 4%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormGhaFourPrcnt2p(item)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Gha 4% 2P</span>
                                                                    </a>
                                                                </template>
                                                                <a :href="`/commercial/oracle-cash-incentive/download-excel?id=${item.id}&&type=1`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Download Destination</span>
                                                                </a>
                                                                <a :href="`/commercial/oracle-cash-incentive/download-excel?id=${item.id}&&type=2`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Download Invoices</span>
                                                                </a>

                                                            </div>
                                                        </div>

                                                    </template>
                                                    </v-data-table>
                                                </div>

                                            <!-- </v-card> -->
                                        </v-col>

                                    </v-row>
                                    <!-- edit-modal -->

                            <!-- </v-container> -->
                        </v-main>
                        <!-- export button -->
                            <div class="table-footer-prepend d-flex pl-2 align-center">

                            </div>
                            <!-- export button -->
                    </v-app>


            </div>
        </div>

        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.code }} Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Code: </b>{{ viewData.code }}</td>
                                                        <td><b>File No.: </b>{{ viewData.file_no }}</td>
                                                        <td><b>Unit: </b>{{ viewData.unit_name }}</td>
                                                        <td><b>Bank: </b>{{ viewData.bank_name }}</td>
                                                        <td><b>Date: </b>{{ viewData.create_date }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12 py-0">
                                            <div class="card" style="margin-top:10px;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">
                                                        Incentive Child
                                                    </h5>
                                                    <div class="row py-0">

                                                        <div class="col-md-12 py-0">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                <tr>
                                                                        <td class="text-center sticky-head">Invoice No.</td>
                                                                        <td class="text-center sticky-head">Bank Submit Date</td>
                                                                        <td class="text-center sticky-head">Buyer</td>
                                                                        <td class="text-center sticky-head">Country</td>
                                                                        <td class="text-center sticky-head">Port</td>
                                                                        <td class="text-center sticky-head">Rim Value</td>
                                                                    </tr>

                                                                    <tr v-show="viewData.invoices.length" v-for="(invoice, i) in viewData.invoices" :key="i">
                                                                        <td class="text-center">
                                                                            {{ invoice.invoice_no }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.bank_sub_date }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.buyer_name }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.cnt_name }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ invoice.port_name }}
                                                                        </td>
                                                                        <td class="text-right">
                                                                            {{ parseFloat(invoice.rim_value).toFixed(2) }}
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-right font-weight-bold" colspan="5">Total Rim Value</td>
                                                                        <td class="text-right font-weight-bold">{{ parseFloat(viewData.total_rim_value).toFixed(2) }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-right font-weight-bold" colspan="5">Total Incentive Value</td>
                                                                        <td class="text-right font-weight-bold">{{ parseFloat(viewData.total_incentive_value).toFixed(2) }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <OracleFormKaaFourPercentModal v-if="viewOracleFormKaaFourPercentModal" :item="viewData" @hideModal="viewOracleFormKaaFourPercentModal = false" />
         <OracleFormKaaFourPercent2pModal v-if="viewOracleFormKaaFourPercent2pModal" :item="viewData" @hideModal="viewOracleFormKaaFourPercent2pModal = false" />
         <OracleFormGhaFourPercentModal v-if="viewOracleFormGhaFourPercentModal" :item="viewData" @hideModal="viewOracleFormGhaFourPercentModal = false" />
         <OracleFormGhaFourPercent2pModal v-if="viewOracleFormGhaFourPercent2pModal" :item="viewData" @hideModal="viewOracleFormGhaFourPercent2pModal = false" />

         <OracleFormKaaOnePercentModal v-if="viewOracleFormKaaOnePercentModal" :item="viewData" @hideModal="viewOracleFormKaaOnePercentModal = false" />
         <OracleFormKaaOnePercent2pModal v-if="viewOracleFormKaaOnePercent2pModal" :item="viewData" @hideModal="viewOracleFormKaaOnePercent2pModal = false" />
         <OracleFormKhaOnePercentModal v-if="viewOracleFormKhaOnePercentModal" :item="viewData" @hideModal="viewOracleFormKhaOnePercentModal = false" />
         <OracleFormKhaOnePercent2pModal v-if="viewOracleFormKhaOnePercent2pModal" :item="viewData" @hideModal="viewOracleFormKhaOnePercent2pModal = false" />

    </div><!-- /.page-content -->
</template>

<script>
import OracleFormKaaFourPercentModal from './OracleFormKaaFourPercentModal.vue';
import OracleFormKaaFourPercent2pModal from './OracleFormKaaFourPercent2pModal.vue';
import OracleFormGhaFourPercentModal from './OracleFormGhaFourPercentModal.vue';
import OracleFormGhaFourPercent2pModal from './OracleFormGhaFourPercent2pModal.vue';

import OracleFormKaaOnePercentModal from './OracleFormKaaOnePercentModal.vue';
import OracleFormKaaOnePercent2pModal from './OracleFormKaaOnePercent2pModal.vue';
import OracleFormKhaOnePercentModal from './OracleFormKhaOnePercentModal.vue';
import OracleFormKhaOnePercent2pModal from './OracleFormKhaOnePercent2pModal.vue';

export default {
name: "OracleCashIncentive",
components:{
    OracleFormKaaFourPercentModal,
    OracleFormKaaFourPercent2pModal,
    OracleFormGhaFourPercentModal,
    OracleFormGhaFourPercent2pModal,

    OracleFormKaaOnePercentModal,
    OracleFormKaaOnePercent2pModal,
    OracleFormKhaOnePercentModal,
    OracleFormKhaOnePercent2pModal,

},
data() {
    return {
        url: window.location.origin,
        loading: true,
        viewModal: false,
        viewOracleFormKaaFourPercentModal:false,//4%
        viewOracleFormKaaFourPercent2pModal:false,//4%
        viewOracleFormGhaFourPercentModal:false,//4%
        viewOracleFormGhaFourPercent2pModal:false,//4%

        viewOracleFormKaaOnePercentModal:false,//1%
        viewOracleFormKaaOnePercent2pModal:false,//1%
        viewOracleFormKhaOnePercentModal:false,//1%
        viewOracleFormKhaOnePercent2pModal:false,//1%
        totalDesserts: 0,
        options: {},
        filterFileInput: '',
        filterUnitInput: '',
        filterBankInput: '',
        search:"",
        headers: [
            { ntext: 'SL',align: 'center',sortable: false,value: 'index',width: '3%',divider: true,class: 'custom-header' },
            { text: 'Code', value: 'code', align: 'center', filterable: false ,divider: true},
            { text: 'File No', value: 'file_no', align: 'center', filterable: true ,divider: true},
            { text: 'Unit',  value: 'unit_name', align: 'center',filterable: true ,divider: true, },
            { text: 'Buyer',  value: 'b_shortname', align: 'center',filterable: true ,divider: true, },
            { text: 'Bank Sub Dt', value: 'bs_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Bank Cert Rcv Dt', value: 'bcr_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Bgmea Cert Rcv Dt', value: 'bgcr_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Rcv Amt BDT', value: 'rcv_amount_bdt', align: 'center', filterable: true ,divider: true, },
            { text: 'Bank Sub Dt', value: 'bs_dt', align: 'center', filterable: true ,divider: true, },
            { text: 'Rim Value', value: 'total_rim_value', align: 'right', divider: true, sortable: false},
            { text: 'Incentive Value', value: 'total_incentive_value', align: 'right', divider: true, sortable: false},
            { text: 'Incentive Per', value: 'incentive_type', align: 'center', divider: true},
            { text: 'Actions', value: 'actions',align: 'center', sortable: false ,divider: true},
        ],
        tableData:[],
        viewData:{},
        loader:false
    };
},

mounted() {
    // console.log('hi');
        // console.log(this.approvedlist);

},
// created() {
//     // this.tableData = this.dbdata;
//     this.getDataLoad()
// },
watch: {
    options: {
        handler () {
          this.getDataLoad()
        },
        deep: true,
    },
},
computed: {
    filteredData() {
        let conditions = [];

        if (this.filterUnitInput) {
            conditions.push(this.filterUnit);
        }
        if (this.filterBankInput) {
            conditions.push(this.filterBank);
        }
        if (this.filterFileInput) {
            conditions.push(this.filterFile);
        }

        if (conditions.length > 0) {
            return this.tableData.filter((data) => {
                return conditions.every((condition) => {
                    return condition(data);
                })
            })
        }

        return this.tableData;
    },

},
methods: {
    getDataLoad(){
        this.loading = true;
        let self = this;
        const { sortBy, sortDesc, page, itemsPerPage } = this.options;
        axios.get(this.url+'/commercial/oracle-cash-incentive/percentage-list-data',{
            params: {
                sortBy: sortBy[0],
                sortDesc: sortDesc[0],
                page: page,
                itemsPerPage: itemsPerPage,
            }
        })
        .then(response => {
            // console.log(response.data);
            self.tableData = response.data.data;
            self.totalDesserts = response.data.total;
            self.loading = false
        })
        .catch(error => {
            $('.app-loader').hide();
            $.notify("Something wrong, please try again!", 'error');
            console.log(error)
        })
    },


    filterUnit(item) {
        return item.unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
    },
    filterBank(item) {
        return item.bank_name.toLowerCase().includes(this.filterBankInput.toLowerCase());
    },
    filterFile(item) {
        return item.file_no.toLowerCase().includes(this.filterFileInput.toLowerCase());
    },


    view(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/show/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaFourPrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKaaFourPercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaFourPrcnt2p(item)
    {
         this.viewOracleFormKaaFourPercent2pModal = true;
         this.viewData = item;
    },
    viewFormGhaFourPrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormGhaFourPercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormGhaFourPrcnt2p(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormGhaFourPercent2pModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaOnePrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKaaOnePercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKaaOnePrcnt2p(item)
    {
        this.viewOracleFormKaaOnePercent2pModal = true;
        this.viewData = item;
    },
    viewFormKhaOnePrcnt(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKhaOnePercentModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    viewFormKhaOnePrcnt2p(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/commercial/oracle-cash-incentive/report-data/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewOracleFormKhaOnePercent2pModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },

}
};
</script>

<style scoped>
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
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
  width:100%;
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
  z-index: 99999;
}
</style>
