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
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th colspan="19" style="text-align: center; font-size: 18px; font-weight: 600; border: 1px solid black;">Challan Monitoring Report</th>
                                </tr>
                                <tr class="success">
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">SL.</th>
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">
                                        <input type="text" class="form-control" placeholder="unit" v-model="filters.unit">
                                        Unit
                                    </th>
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">
                                        <input type="text" class="form-control" placeholder="challan" v-model="filters.challan_no">
                                        Challan No.
                                    </th>
                                    <!-- <th rowspan="2" style="text-align: center; border: 1px solid black;">Invoice No.</th> -->
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">
                                        <input type="text" class="form-control" placeholder="package" v-model="filters.package">
                                        Package
                                    </th>
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">
                                        <input type="text" class="form-control" placeholder="order" v-model="filters.order">
                                        Order
                                    </th>
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">
                                        <input type="text" class="form-control" placeholder="color" v-model="filters.aw_clr_name">
                                        Color
                                    </th>
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">
                                        <input type="text" class="form-control" placeholder="article" v-model="filters.article">
                                        Article
                                    </th>
                                    <th rowspan="2" style="text-align: center; border: 1px solid black;">Gate IN Yds.</th>
                                    <th colspan="4" style="text-align: center; border: 1px solid black;">Inventory</th>
                                    <th colspan="4" style="text-align: center; border: 1px solid black;">Requisition</th>
                                    <th colspan="2" style="text-align: center; border: 1px solid black;">Issue</th>
                                </tr>
                                <tr>
                                    <th style="text-align: center; border: 1px solid black;">Inv Yds.</th>
                                    <th style="text-align: center; border: 1px solid black;">Inv (%)</th>
                                    <th style="text-align: center; border: 1px solid black;">Inv @</th>
                                    <th style="text-align: center; border: 1px solid black;">Inv By</th>
                                    <th style="text-align: center; border: 1px solid black;">Req Qty</th>
                                    <th style="text-align: center; border: 1px solid black;">Req (%)</th>
                                    <th style="text-align: center; border: 1px solid black;">CAD Approved</th>
                                    <th style="text-align: center; border: 1px solid black;">CAD Approved By</th>
                                    <th style="text-align: center; border: 1px solid black;">Iss Qty.</th>
                                    <th style="text-align: center; border: 1px solid black;">Iss (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="resultData && resultData.length > 0">
                                    <tr v-for="(x, k) in resultData" :key="k">
                                        <td style="text-align: center; border: 1px solid black;">{{ (current_page * per_page) + k + 1 }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.unit }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.challan_no }}</td>
                                        <!-- <td style="text-align: center; border: 1px solid black;">{{ x.inv_no??'-' }}</td> -->
                                        <td style="text-align: center; border: 1px solid black;">{{ x.package }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.order }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.aw_clr_name }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.article }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.total_yds.toFixed(2) }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.inventory.toFixed(2) }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.inv_percent.toFixed(2) }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.inv_created_at }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.inv_created_by }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.req_qty.toFixed(2) }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.req_percent.toFixed(2) }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.cad_approved }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.cat_approved_by }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.issue_qty.toFixed(2) }}</td>
                                        <td style="text-align: center; border: 1px solid black;">{{ x.iss_percent.toFixed(2) }}</td>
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
                    order:''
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
                    this.filters.aw_clr_name || this.filters.order || this.filters.article) {

                    x = Object.values(planData).filter(item => {
                        // console.log(item);
                        
                        // Ensure the fields exist and can use `includes`
                        const matchesOrderFields = (
                            (!this.filters.unit || (item.unit && item.unit.includes(this.filters.unit))) &&
                            (!this.filters.challan_no || (item.challan_no && item.challan_no.includes(this.filters.challan_no))) &&
                            (!this.filters.package || (item.package && item.package.includes(this.filters.package))) &&
                            (!this.filters.aw_clr_name || (item.aw_clr_name && item.aw_clr_name.includes(this.filters.aw_clr_name))) &&
                            (!this.filters.order || (item.order && item.order.includes(this.filters.order))) &&
                            (!this.filters.article || (item.article && item.article.includes(this.filters.article)))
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