<template>
    <div>

        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <!-- <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printBtbCirtificate()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button> -->

                                    <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div class="col">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th colspan="19" style="text-align: center; font-size: 18px; font-weight: 600; border: 1px solid black;">Challan Monitoring Report</th>
                                            </tr>
                                            <tr class="success">
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">SL.</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Unit</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Challan No.</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Invoice No.</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Package</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Order</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Color</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Article</th>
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
                                            <template v-if="resultData.length > 0">
                                                <tr v-for="(x, k) in (!isDownload ? resultData : data)" :key="k">
                                                    <td style="text-align: center; border: 1px solid black;">{{ (current_page * per_page) + k + 1 }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.unit }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.challan_no }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.inv_no??'-' }}</td>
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

                                    <!-- <ul style="display: inline-flex; list-style-type: none;">
                                        <li style="cursor: pointer; margin-left: 5px;" @click="prev"><i style="border: 1px solid #ccc;" class="las la-chevron-left"></i></li>
                                        <li style="cursor: pointer; margin-left: 5px;"><span style="border: 1px solid #ccc; padding: 6px 12px;">{{ current_page + 1 }}</span></li>
                                        <li style="cursor: pointer;" @click="next"><i style="border: 1px solid #ccc;" class="las la-chevron-right"></i></li>
                                        <li class="text-center">Display page {{ current_page + 1 }} of {{ total_page }}</li>
                                    </ul> -->
                                </div>
                            </div>
                        </div>


                        <div v-if="!isDownload" class="center">
                            <div class="pagination">
                                <span style="cursor: pointer;" href="javascript.void(0);" @click="prev">&laquo;</span>
                                <span style="cursor: pointer;" href="javascript.void(0);" @click="setCurrentPage(x)" v-for="(x, k) in total_page" :key="k" :class="x == current_page + 1 ? 'active' : ''">{{ x }}</span>
                                <span style="cursor: pointer;" href="javascript.void(0);" @click="next">&raquo;</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: "ChallanMonitoringReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            per_page: 30,
            total_page: 0,
            current_page: 0,
            isDownload: false,
        };
    },
    props: ["data", "fields"],

    created() {},

    computed: {
        resultData: function() {
            const _data = _.chunk(this.data, this.per_page);
            this.total_page = _data.length;
            this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
            return _data[this.current_page];
        } 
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
        excelDownload() {
            this.isDownload = true;
            setTimeout(function() { 
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "Challan-monitoring-report.xls";
                a.click();
            }, 200);
            
            setTimeout(function() { window.URL.revokeObjectURL(url); }, 500);

            let self = this;
            setTimeout(function() {
                self.isDownload = false;
            }, 1000);
        },
        onScroll: function (event) {},
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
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
