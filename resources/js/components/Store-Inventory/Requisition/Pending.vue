<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <!-- <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div> -->
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-sm datatable-custom-grid">
                            <thead>
                                <!-- <tr>
                                    <th colspan="19" style="text-align: center; font-size: 18px; font-weight: 600;">Challan Monitoring Report</th>
                                </tr> -->
                                <tr class="success">
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">SL.</th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">
                                        <input type="text" class="form-control" placeholder="unit" v-model="filters.unit" style="background-color: white; color: black">
                                        Unit
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">
                                        <input type="text" class="form-control" placeholder="challan" v-model="filters.challan_no" style="background-color: white; color: black">
                                        Challan No.
                                    </th>
                                    <!-- <th rowspan="2" style="text-align: center; ">Invoice No.</th> -->
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">
                                        <input type="text" class="form-control" placeholder="package" v-model="filters.package" style="background-color: white; color: black">
                                        Package
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">
                                        <input type="text" class="form-control" placeholder="order" v-model="filters.order" style="background-color: white; color: black">
                                        Order
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">
                                        <input type="text" class="form-control" placeholder="color" v-model="filters.aw_clr_name" style="background-color: white; color: black">
                                        Color
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab;color: white;">
                                        <input type="text" class="form-control" placeholder="article" v-model="filters.article" style="background-color: white; color: black">
                                        Article
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab; color: white;">Inv Yds.</th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab; color: white;">
                                        <!-- <v-select v-model="filters.req_status"
                                            :options="[{'value': null, 'label': 'Any'}, {'value': 'pending', 'label': 'Pending'}, {'value': 'partial', 'label': 'Partial'}, {'value': 'complete', 'label': 'Completed'}]"
                                            id="type"
                                            label="label"
                                            :reduce="(item) => item.value"
                                            placeholder="Select a Type">
                                            <template slot="no-options">Select a Type</template>
                                        </v-select> -->
                                        <input type="text" class="form-control" placeholder="requisition status" v-model="filters.req_status" style="background-color: white; color: black">
                                        Requisition
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab; color: white;">
                                        <!-- <v-select v-model="filters.iss_status"
                                            :options="[{'value': null, 'label': 'Any'}, {'value': 'pending', 'label': 'Pending'}, {'value': 'partial', 'label': 'Partial'}, {'value': 'complete', 'label': 'Completed'}]"
                                            id="type"
                                            label="label"
                                            :reduce="(item) => item.value"
                                            placeholder="Select a Type">
                                            <template slot="no-options">Select a Type</template>
                                        </v-select> -->
                                        <!-- <select class="form-control" v-model="filters.iss_status">
                                            <option :value="x.value" v-for="(x, k) in [{'value': null, 'label': 'Any'}, {'value': 'pending', 'label': 'Pending'}, {'value': 'partial', 'label': 'Partial'}, {'value': 'complete', 'label': 'Completed'}]">{{ x.label }}</option>
                                        </select> <br /> -->
                                        <input type="text" class="form-control" placeholder="issue status" v-model="filters.iss_status" style="background-color: white; color: black">
                                        Issue
                                    </th>
                                    <th rowspan="2" style="text-align: center; background-color: #089bab; color: white">Action</th>
                                    <!-- <th rowspan="2" style="text-align: center; background-color: #089bab; color: white;">Gate IN Yds.</th> -->
                                    <!-- <th colspan="4" style="text-align: center; background-color: #089bab; color: white;">Inventory</th> -->
                                    <!-- <th colspan="4" style="text-align: center; background-color: #089bab; color: white;">Requisition</th> -->
                                    <!-- <th colspan="2" style="text-align: center; background-color: #089bab; color: white;">Issue</th> -->
                                </tr>
                                <tr>
                                    <!-- <th style="text-align: center; background-color: #089bab; color: white;">Inv (%)</th> -->
                                    <!-- <th style="text-align: center; background-color: #089bab; color: white;">Inv @</th> -->
                                    <!-- <th style="text-align: center; background-color: #089bab; color: white;">Inv By</th> -->
                                    <!-- <th style="text-align: center; background-color: #089bab; color: white;">Req Qty</th>
                                    <th style="text-align: center; background-color: #089bab; color: white;">Req (%)</th>
                                    <th style="text-align: center; background-color: #089bab; color: white;">CAD Approved</th>
                                    <th style="text-align: center; background-color: #089bab; color: white;">CAD Approved By</th> -->
                                    <!-- <th style="text-align: center; background-color: #089bab; color: white;">Requisition</th> -->
                                    <!-- <th style="text-align: center; background-color: #089bab; color: white;">Iss Qty.</th>
                                    <th style="text-align: center; background-color: #089bab; color: white;">Iss (%)</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="resultData && resultData.length > 0">
                                    <tr v-for="(x, k) in resultData" :key="k">
                                        <td style="text-align: center; ">{{ (current_page * per_page) + k + 1 }}</td>
                                        <td style="text-align: center; ">{{ x.unit }}</td>
                                        <td style="text-align: center; ">{{ x.challan_no }}</td>
                                        <!-- <td style="text-align: center; ">{{ x.inv_no??'-' }}</td> -->
                                        <td style="text-align: center; ">{{ x.package }}</td>
                                        <td style="text-align: center; ">{{ x.order }}</td>
                                        <td style="text-align: center; ">{{ x.aw_clr_name }}</td>
                                        <td style="text-align: center; ">{{ x.article }}</td>
                                        <!-- <td style="text-align: center; ">{{ x.total_yds.toFixed(2) }}</td> -->
                                        <td style="text-align: center; ">{{ x.inventory.toFixed(2) }}</td>
                                        <!-- <td style="text-align: center; ">{{ x.inv_percent.toFixed(2) }}</td> -->
                                        <!-- <td style="text-align: center; ">{{ x.inv_created_at }}</td> -->
                                        <!-- <td style="text-align: center; ">{{ x.inv_created_by }}</td> -->
                                        <!-- <td style="text-align: center; ">{{ x.req_qty.toFixed(2) }}</td>
                                        <td style="text-align: center; ">{{ x.req_percent.toFixed(2) }}</td>
                                        <td style="text-align: center; ">{{ x.cad_approved }}</td>
                                        <td style="text-align: center; ">{{ x.cat_approved_by }}</td> -->
                                        <td style="text-align: center; "><span class="badge" :class="x.req_badge">{{ x.req_status }}</span></td>
                                        <!-- <td style="text-align: center; ">{{ x.issue_qty.toFixed(2) }}</td>
                                        <td style="text-align: center; ">{{ x.iss_percent.toFixed(2) }}</td> -->
                                        <td style="text-align: center; "><span class="badge" :class="x.iss_badge">{{ x.iss_status }}</span></td>
                                        <td><button type="button" class="btn btn-sm btn-success" @click="inspectionAction(x)"><i class="las la-file-download"></i> Shade Shrinkage</button></td>
                                    </tr>
                                </template>
                                
                                <tr v-else>
                                    <td colspan="18" class="text-center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="center" style="position: relative;">
                        <p style="position: absolute; top: 10px; left: 10px;">
                            <span>Per page {{ per_page }}</span>
                        </p>
                        <div class="pagination">
                            <span style="cursor: pointer;" href="javascript.void(0);" @click="prev">&laquo;</span>
                            <span style="cursor: pointer;" href="javascript.void(0);">{{ current_page + 1 }}</span>
                            <!-- <span style="cursor: pointer;" href="javascript.void(0);" @click="setCurrentPage(x)" v-for="(x, k) in total_page" :key="k" :class="x == current_page + 1 ? 'active' : ''">{{ x }}</span> -->
                            <span style="cursor: pointer;" href="javascript.void(0);" @click="next">&raquo;</span>
                            
                        </div>
                        <p style="position: absolute; top: 10px; right: 10px;">
                            <span>Showing Page {{ current_page + 1 }} of {{ total_page }} | Total Record {{ tableData.length }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
    // import DataTable from '../../DataTable.vue';
    export default {
        name: "StoreRequisitionPending",
        data() {
            return {
                loading: true,
                search: "",
                tableData: [],
                per_page: 30,
                total_page: 0,
                current_page: 0,
                filters: {
                    unit: '',
                    challan_no: '',
                    package: '',
                    aw_clr_name: '',
                    article: '',
                    order: '',
                    req_status: '',
                    iss_status: ''
                }
            };
        },
        props: ["attributes"],
        mounted() {
            // console.log('hi');
        },
        created() {
            this.tableData = this.attributes;
        },
        computed: {
            resultData: function() {
                // filter operations
                // if (this.filters.unit && this.filters.unit.length > 0) {
                //     this.tableData = this.tableData.filter(row => {
                //         return row.unit.includes(this.filters.unit);
                //     });
                // }
                let planData = JSON.parse(JSON.stringify(this.attributes));
                let x = [];

                if (this.filters.unit || this.filters.challan_no || this.filters.package ||
                    this.filters.aw_clr_name || this.filters.order || this.filters.article || this.filters.req_status || this.filters.iss_status) {

                    x = Object.values(planData).filter(item => {
                        // console.log(item);
                        
                        // Ensure the fields exist and can use `includes`
                        const matchesOrderFields = (
                            (!this.filters.unit || (item.unit && item.unit.includes(this.filters.unit))) &&
                            (!this.filters.challan_no || (item.challan_no && item.challan_no.includes(this.filters.challan_no))) &&
                            (!this.filters.package || (item.package && item.package.includes(this.filters.package))) &&
                            (!this.filters.aw_clr_name || (item.aw_clr_name && item.aw_clr_name.includes(this.filters.aw_clr_name))) &&
                            (!this.filters.order || (item.order && item.order.includes(this.filters.order))) &&
                            (!this.filters.article || (item.article && item.article.includes(this.filters.article))) &&
                            (!this.filters.req_status || (item.req_status && item.req_status.includes(this.filters.req_status))) &&
                            (!this.filters.iss_status || (item.iss_status && item.iss_status.includes(this.filters.iss_status)))
                        );

                        return matchesOrderFields;
                    });

                } else {
                    x = Object.values(planData);
                }


                // let x = Object.values(this.tableData).filter((item) => {
                //     const anyConditionNonEmpty = Object.values(this.filters).some(value => {
                //         if (value) {
                //             return value.trim() !== ''
                //         }
                //         return false;
                //     });
                //     if (!anyConditionNonEmpty) {
                //         // If all conditions are empty, return true for all items
                //         return true;
                //     }
                //     return Object.entries(this.filters).every(([key, conditionValue]) => {

                //         const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                //         // Check if condition is non-empty before filtering
                //         if (conditionValue && conditionValue.trim() === '') {
                //             return true;
                //         }
                //         return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                //     });
                // });
                // console.log(x);
                // return x;
                // this.tableData = x;
                const _data = _.chunk(x, this.per_page);
                this.total_page = _data.length;
                this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
                
                return _data[this.current_page];
            },
            // getMiddlePages: function() {
            //     let middlePage = parseInt(this.total_page) / 2
            //     let startPage;

            //     let lastPage = 0
            //     switch(this.current_page) {
            //         case 1:
            //             startPage = 1
            //             lastPage = 5
            //         case 2:
            //             start = 1
            //             lastPage
            //     }

            //     return total_page;
            // }
        },
        methods: {
            setCurrentPage(page) {
                this.current_page = page - 1
            },
            prev() {
                if (this.current_page - 1 >= 0) {
                    this.current_page = this.current_page - 1;
                }
            },
            next() {
                if (this.current_page + 1 <= this.total_page) {
                    this.current_page = this.current_page + 1;
                }
            },

            inspectionAction(item) {
                // console.log(item);
                let url = `${window.location.origin}/store_inventory/inspection/shade-shrinkages/create?unit_id=${item.unit_id}&challan_id[]=${item.gate_in_id}&article_id[]=${item.art_id}&color_id[]=${item.aw_clr_id}&action=download&type=2`;

                window.open(url, '_blank');
                // this.fabricInspectionModal = true;
                // this.fabricInspectionData = item;
            },
        },

    };
</script>

<style scoped>

.center {
  text-align: center;
}

.pagination {
  display: inline-block;
}

.pagination span {
  color: black;
  float: left;
  padding: 8px 16px;
  text-decoration: none;
  transition: background-color .3s;
  border: 1px solid #ddd;
  margin: 0 4px;
}

.pagination span.active {
  background-color: #4CAF50;
  color: white;
  border: 1px solid #4CAF50;
}

.pagination span:hover:not(.active) {background-color: #ddd;}

</style>