<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content" style="position: relative;">
                <div class="modal-header">
                    <div class="row">
                        <div class="col d-flex">
                            <a class="view prev_btn-job"  @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="ml-3 font-weight-bold modal-head-mobile">TOP SHEET</h5>
                        </div>
                        <!-- <div class="col"> -->
                        <!-- <button class="btn btn-sm btn-danger pull-right" style="position: absolute; right: 30px;" @click="downloadTopSheet">
                            <i style="font-size: 24px;" class="las la-file-pdf"></i>
                        </button> -->
                        <button 
                            class="btn btn-sm btn-danger pull-right" 
                            style="position: absolute; right: 30px;" 
                            :disabled="downloading"
                            @click="download">
                            <i v-if="downloading" style="font-size: 24px;" class="las la-spinner"></i>
                            <i v-else style="font-size: 24px;" class="las la-file-pdf"></i> Download
                        </button>
                        <!-- <button type="button" class="btn btn-danger-subtle mb-3" style="position: absolute; right: 30px;" ><i style="font-size: 24px;" class="las la-file-pdf" @click="download"></i> Download</button> -->
                        <!-- </div> -->
                        <!-- <div class="col text-right">
                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                                @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div> -->
                    </div>
                </div>
                <div class="modal-body" id="printarea">
                    <div class="row px-3" v-if="result_data == null">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading">
                                            <div id="container-loader">
                                                <div id="one"></div>
                                                <div id="two"></div>
                                                <div id="three"></div>
                                            </div>
                                            <div id="four"></div>
                                            <div id="five"></div>
                                            <div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row px-3" v-else>
                        <div class="col-sm-12 p-0" v-for="(unitData, uk) in result_data" :key="uk">
                            <div class="row pt-2">
                                <h3 style="margin: 0 auto;">{{ uk == 0 ? 'MBM' : uk == 1 ? 'CEIL' : uk == 2 ? 'AQL' : '-'  }} TOP SHEET DATA</h3>
                            </div>
                            <div class="panel">
                                <div class="panel-body p-0" id="report-section">
                                    <div class="col-md-12 px-2 py-0" id="report-section-fixed">
                                        <TopSheetData :download_link="download_link" :details_data="unitData" :snap_total="unitData.snap_total" :uk="uk" :key="uk" :ref="`tsd_${uk}`"></TopSheetData>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { http } from '@/http';
import TopSheetData from './TopSheetDetails.vue';
export default {
    name:'TopSheetModal',
    props:['top_sheet_req_data', 'download_link'],
    components: { TopSheetData },
    data() {
        return {
            result_data: null,
            downloading: false,
        }
    },
    computed:{
        //
    },
    created() {
        this.getTopSheetData();
    },
    methods: {
        // async takeSnapshot() {
        //     // Ensure result_data is populated (e.g., after getTopSheetData)
        //     if (!this.result_data || this.result_data.length === 0) {
        //         console.error('No result data available for snapshot');
        //         return;
        //     }

        //     // Use indices from result_data as keys for refs
        //     const indices = this.result_data.map((_, index) => index);
        //     const childRefs = indices.map(index => this.$refs[`tsd_${index}`]?.[0]); // Safely access ref
        //     const elements = childRefs.map(child => child?.getGraphElement()).filter(element => element);

        //     if (elements.length === 0) {
        //         console.error('No elements found');
        //         return;
        //     }

        //     // Capture snapshots concurrently
        //     const snapshotPromises = elements.map(element => html2canvas(element, { scale: 2 }));
        //     const canvases = await Promise.all(snapshotPromises);

        //     const snapshots = {};
        //     canvases.forEach((canvas, index) => {
        //         snapshots[`snapshot_${index}`] = canvas.toDataURL('image/png');
        //     });

        //     const formData = new FormData();
        //     formData.append('production_date', '2025-07-12');
        //     // Dynamically set unit_id based on result_data length or fetched unit IDs
        //     this.result_data.forEach((item, index) => {
        //         formData.append('unit_id[]', index + 1); // Assuming unit IDs are 1, 2, 3 based on index + 1
        //     });
        //     Object.entries(snapshots).forEach(([key, value]) => {
        //         formData.append('snapshot[]', value); // Append multiple snapshots
        //     });

        //     try {
        //         const response = await fetch('/ind_eng/top_sheet_pdf_download', {
        //         method: 'POST',
        //         body: formData,
        //         headers: {
        //             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        //         },
        //         });

        //         if (!response.ok) {
        //         throw new Error('Failed to generate PDF');
        //         }

        //         const blob = await response.blob();
        //         const url = window.URL.createObjectURL(blob);
        //         const a = document.createElement('a');
        //         a.href = url;
        //         a.download = 'snapshot-' + new Date().toISOString().slice(0, 10) + '.pdf';
        //         document.body.appendChild(a);
        //         a.click();
        //         document.body.removeChild(a);
        //         window.URL.revokeObjectURL(url);
        //     } catch (error) {
        //         console.error('Error:', error);
        //     }
        // },
        async download() {
            this.downloading = true;
            if (!this.result_data || this.result_data.length === 0) {
                this.downloading = false;
                console.error('No result data available for snapshot');
                return;
            }

            const indices = this.result_data.map((_, index) => index);
            const childRefs = indices.map(index => this.$refs[`tsd_${index}`]?.[0]);
            const elements = childRefs.map(child => child?.getGraphElement()).filter(element => element);

            if (elements.length === 0) {
                console.error('No elements found');
                this.downloading = false;
                return;
            }

            const snapshotPromises = elements.map(element => html2canvas(element, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff', // Ensures a white background for PDF
            })); // Reduced scale
            const canvases = await Promise.all(snapshotPromises);

            const snapshots = {};
            canvases.forEach((canvas, index) => {
                // Optionally reduce quality further
                snapshots[`snapshot_${index}`] = canvas.toDataURL('image/png', 1); // Quality 0.7 (70%)
            });

            const formData = new FormData();
            formData.append('production_date', this.top_sheet_req_data.production_date);
            this.top_sheet_req_data.unit_id.forEach((item, index) => {
                formData.append('unit_id[]', item); // Assuming unit IDs are 1, 2, 3
            });
            Object.entries(snapshots).forEach(([key, value]) => {
                formData.append('snapshot[]', value);
            });

            try {
                const response = await fetch('/ind_eng/top_sheet_pdf_download', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                });

                if (!response.ok) {
                    this.downloading = false;
                    throw new Error('Failed to generate PDF');
                }

                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'Top-Sheet-Report-' + new Date().toISOString().slice(0, 10) + '.pdf';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);

                this.downloading = false;
            } catch (error) {
                this.downloading = false;
                console.error('Error:', error);
            }
        },
        downloadTopSheet() {
            window.open(this.download_link, '_blank');
        },
        async getTopSheetData() {
            await axios.get(`/ind_eng/top_sheet_data?${$.param(this.top_sheet_req_data)}`)
                        .then(res => {
                            // console.log(res.data);
                            this.result_data = Object.values(res.data).map(item => {
                                // console.log(item)
                                item.data = item.value ? Object.values(item.value) : [];
                                item.summary = item.summary;
                                item.snap_total = item.snapshot_total;
                                return item;
                            });
                        })
                        .catch(error => {
                            if (error && error.response && error.response.status == 400) {
                                if (error.response.data.message) {
                                    alert(error.response.data.message);
                                    this.$emit('hideModal')
                                }
                            }
                        });
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },

        excelDownload() {
            var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "production-details.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.sticky-head{
    position: sticky;
    top:63px;
    z-index: 999;
}
.sticky-header2{
    position: sticky;
    top:115px;
    z-index: 999;
    background: white;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #d9ffd5;
}
.report-section-fixed {
    height: calc(100vh - 190px);
    overflow: auto;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}

@media (max-width: 768px) {
    .sticky-header2{
        position: sticky;
        z-index: 999;
        background: white;
        top:auto;
    }
    .modal-header{
        position: relative!important;
    }
    .table-responsive {
        max-height: 70%;
    }
    .sticky-head {
        position: sticky;
        top:auto;
    }
    .modal-head-mobile{
        font-size: small;
    }
}
</style>
