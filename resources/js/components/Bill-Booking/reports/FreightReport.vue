<template>
    <div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="card-title">Freight Bill Report</h4>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary rounded-pill mb-3 pull-right" @click="excelDownload"><i class="las la-file-excel"></i> Formated Excel</button>
                        <button type="button" class="btn btn-outline-success rounded-pill mb-3 pull-right mr-2" @click="download('xlsx')"><i class="lar la-file-excel"></i> Palin Excel</button>
                        <button type="button" class="btn btn-outline-info rounded-pill mb-3 pull-right mr-2" @click="download('csv')"><i class="las la-file-csv"></i> CSV</button>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12" id="excelSection">
                        <table class="table table-sm table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Unit</th>
                                    <th>Bill Type</th>
                                    <th>Mode</th>
                                    <th>Status</th>
                                    <th>Bill Date</th>
                                    <th>Invoice No</th>
                                    <th>Department</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(unitData, unitKey) in data.details">
                                    <template v-for="(billData, billKey) in unitData.details">
                                        <template v-for="(modeData, modeKey) in billData.details">
                                            <template v-for="(statusData, statusKey) in modeData.details">
                                                <template v-for="(detail, detailKey) in statusData.details">

                                                    <tr :key="`${unitKey}_${billKey}_${modeKey}_${statusKey}_${detailKey}`">
                                                        <td v-if="billKey === 0 && modeKey === 0 && statusKey === 0 && detailKey === 0" :rowspan="unitData.row_count+unitData.details.length+(unitData.details.reduce((total,billData) => parseInt(total)+parseInt(billData.details.reduce((total,modeData) => parseInt(total)+parseInt(modeData.details.length),0)),0))+unitData.details.reduce((total,billData) => parseInt(total) +  parseInt(billData.details.length),0)" style="writing-mode: sideways-lr; text-align: center;">
                                                            {{ unitData.key }}  
                                                        </td>
                                                        
                                                        <td v-if="modeKey === 0 && statusKey === 0 && detailKey === 0" :rowspan="billData.row_count+billData.details.length+billData.details.reduce((total,modeData) => parseInt(total)+parseInt(modeData.details.length),0)" style="writing-mode: sideways-lr; text-align: center;">
                                                            {{ billData.key }}
                                                        </td>

                                                        <td v-if="statusKey === 0 && detailKey === 0" :rowspan="modeData.row_count+modeData.details.length">
                                                            {{ modeData.key }}
                                                        </td>

                                                        <td v-if="detailKey === 0" :rowspan="statusData.row_count">
                                                            {{ statusData.key }}
                                                        </td>

                                                        <td>{{ statusData.details[0].bill_date }}</td>
                                                        <td>{{ statusData.details[0].invoice_no }}</td>
                                                        <td>{{ statusData.details[0].department }}</td>
                                                        <td class="text-right">{{ numberFormat(parseFloat(statusData.details[0].amount), 2, '.', ',') }}</td>
                                                    </tr>
                                                    
                                                </template>
                                                <tr style="background-color: rgb(0 0 0 / 0.050);">
                                                    <th class="text-left" style="text-align: left;" colspan="4"><b>Total ({{ statusData.key }})</b></th>
                                                    <td class="text-right"><b>{{ numberFormat(parseFloat(statusData.total), 2, '.', ',') }}</b></td>
                                                </tr>
                                                
                                            </template>
                                            <tr style="background-color: rgb(0 0 0 / 0.10);">
                                                <th class="text-left" style="text-align: left;" colspan="5">Total ({{ modeData.key }})</th>
                                                <td class="text-right"><b>{{ numberFormat(parseFloat(modeData.total), 2, '.', ',') }}</b></td>
                                            </tr>
                                        </template>

                                        <tr style="background-color: rgb(0 0 0 / 0.150);">
                                            <th class="text-left" style="text-align: left;" colspan="6">Total ({{ billData.key }})</th>
                                            <td class="text-right"><b>{{ numberFormat(parseFloat(billData.total), 2, '.', ',') }}</b></td>
                                        </tr>
                                    </template>

                                    <tr style="background-color: rgb(0 0 0 / 0.20);">
                                        <th class="text-left" style="text-align: left;" colspan="7">Total ({{ unitData.key }})</th>
                                        <td class="text-right"><b>{{ numberFormat(parseFloat(unitData.total), 2, '.', ',') }}</b></td>
                                    </tr>
                                </template>

                                <tr style="background-color: rgb(0 0 0 / 0.250);">
                                    <th class="text-left" style="text-align: left;" colspan="7">Grand Total</th>
                                    <td class="text-right"><b>{{ this.numberFormat(parseFloat(data.total), 2, '.' , ',') }}</b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</template>

<script>
    export default {
        name: "FreightReport",
        props: ['data'],
        data() {
            return {

            }
        },
        methods: {
            excelDownload() {
                var myBlob =  new Blob( [$("#excelSection").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "FreightReport.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            download($fileType) {
                this.$emit('download', $fileType);
            }
        }
    }
</script>