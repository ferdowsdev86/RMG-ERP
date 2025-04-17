<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel" style="position: relative;">
                    <div style="position: absolute; top: 15px; right: 15px; z-index: 100;">
                        <button type="button" class="btn btn-sm btn-success" @click="download"><i class="las la-file-excel"></i></button>
                    </div>
                    <div class="panel-body" id="report-section" style="z-index: -1;">
                        <div class="headline">
                            <div class="row">
                                <h1>Export VAT Report</h1>
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th colspan="9" class="text-center">
                                                <h1>{{ data.unit_title }}</h1>
                                                <h4>{{ data.bin_number }}</h4>
                                                <h4>{{ data.unit_address }}</h4>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="text-center"><h3>Sub From (For Note No- 1,2,3,4,5,6,7,10,11,12,13,14,15,16,17,19,20,21 and 22)</h3></td colspan=>
                                        </tr>
                                        <tr>
                                            <td colspan="9"  class="text-center"><h2>SUB FORM (For Note 1)</h2></td colspan=>
                                        </tr>
                                        <tr>
                                            <th class="text-right">Serial</th>
                                            <th class="text-center">UNIT</th>
                                            <th>Commercial Description of Goods/ Service</th>
                                            <th>Goods/ Service Code</th>
                                            <th>Goods/ Service Name</th>
                                            <th>Value (a)</th>
                                            <th>SD (b)</th>
                                            <th>VAT (c)</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="data.data.length > 0">
                                            <tr v-for="(d, k) in data.data" :key="k">
                                                <td class="text-right" v-text="d.serial"></td>
                                                <td v-text="d.unit"></td>
                                                <td v-text="d.garment_description" style="text-transform: uppercase;"></td>
                                                <td v-text="d.hs_code"></td>
                                                <td v-text="d.name"></td>
                                                <td v-text="d.value" class="text-right"></td>
                                                <td v-text="d.sd"></td>
                                                <td v-text="d.vat"></td>
                                                <td v-text="d.notes"></td>
                                            </tr>
                                            <tr>
                                                <th colspan="5" class="text-right" style="text-transform: uppercase;">grand total</th>
                                                <th v-text="'$' + numberFormat(data.item_total, 2, '.', ',')" class="text-right"></th>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="9" class="text-center">No Record Found!</td colspan=>
                                            </tr>
                                        </template>
                                        <tr></tr>
                                    </tbody>
                                </table>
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
    name: "ExportVatReport",
    props: ['data', 'fields', 'excelDownloadLink'],
    methods: {
        download() {
            console.log('downloading...');
            window.open(this.getReportUrl(), '_blank');
        },
        getReportUrl() {
            const query = $.param(this.fields);
            return (
            "/commercial/reports/builder/data?" +
            query +
            "&global_search=" +
            encodeURIComponent(this.searchValue || '') +
            "&export=excel"
            );
        }

    }
}
</script>

<style>

</style>