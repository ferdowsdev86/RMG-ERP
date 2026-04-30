<template>
    <div class="panel panel-info">
        <div class="panel-head d-flex justify-content-between p-3 pb-2">
            <div style="font-weight: bold;font-size: 16px;">Vessel Sail Date Approval Pending List</div>
            <div v-if="invoice_list.length > 0">
                <button type="button" class="btn btn-sm btn-success mr-3" @click="excelDownload()"><i class="fa fa-file-excel-o"></i></button>
                <button type="button" class="btn btn-sm btn-outline-primary" :disabled="btnLoader" @click="save()"><i :class="btnLoader ? 'fa fa-spinner fa-spin' : 'fa fa-save'"></i>Approve</button>
            </div>
        </div>
        <div class="panel-body border-dashed"  id="printArea">
            <div class="report-section-fixed custom-scroll">
                <div class="fixed-a4-height" style="width:100%;margin: 0 auto;height: calc(80vh - 100px);overflow: scroll;">
                    <table class="table table-bordered table-sm w-100 m-0 invoice-table">
                        <thead>
                            <tr class="text-center sticky-head">
                                <th class="bg-primary text-white">SL</th>
                                <th class="bg-primary text-white">Contract Unit</th>
                                <th class="bg-primary text-white">Buyer</th>
                                <th class="bg-primary text-white">File No</th>
                                <th class="bg-primary text-white">Invoice No</th>
                                <th class="bg-primary text-white">ELC/Contract No</th>
                                <th class="bg-primary text-white">Country</th>
                                <th class="bg-primary text-white">Ex-Factory Date</th>
                                <th class="bg-primary text-white">Vessel Sail</th>
                                <th class="bg-primary text-white">Finance Vessel Sail</th>
                            </tr>
                            <tr class="sticky-head2">
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" v-model="inv_search.unit_name"
                                        placeholder="Search...">
                                </td>
                               
                                <td>
                                   <input type="text" class="form-control form-control-sm" v-model="inv_search.b_name"
                                        placeholder="Search...">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" v-model="inv_search.file_no"
                                        placeholder="Search...">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" v-model="inv_search.invoice_no"
                                        placeholder="Search...">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" v-model="inv_search.elc_no"
                                        placeholder="Search...">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" v-model="inv_search.cnt_name"
                                        placeholder="Search...">
                                </td>
                                <td></td>
                                <td class="text-center">
                                    <div class="btn-group column-hide-show" role="group">
                                        <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-calendar"></i>
                                        </a>
                                        <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                            <div class="dropdown-item">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                    </div>
                                                    <div class="col-md-9 text-right">
                                                        <input type="date" id="from" name="from" v-model="inv_search.from_vessel_sail_date">
                                                    </div>
                                                </div>
                                                <div class="row my-2">
                                                    <div class="col-md-3">
                                                        <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                    </div>
                                                    <div class="col-md-9 text-right">
                                                        <input type="date" id="to" name="to" v-model="inv_search.to_vessel_sail_date">
                                                    </div>
                                                </div>
                                                <button class="btn btn-sm btn-danger float-left" type="button" @click="inv_search.from_vessel_sail_date= null;inv_search.to_vessel_sail_date=null;">Clear</button>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                                <td class="text-end">
                                    <input type="date" v-model="global_date" @change="setFinanceVesselSail()" class="form-control" />
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loader">
                                <tr><td colspan="10" class="text-center"><i class="fa fa-spinner fa-spin text-primary"></i></td></tr>
                            </template>
                            <template v-else>
                                <template v-for="(inv,i) in invoiceList">
                                    <tr  :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-center">{{ inv.unit_name }}</td>
                                        <td class="text-center">{{ inv.b_name }}</td>
                                        <td class="text-center">{{ inv.file_no }}</td>
                                        <td class="text-center">{{ inv.invoice_no }}</td>
                                        <td class="text-center">{{ inv.elc_no }}</td>
                                        <td class="text-center">{{ inv.cnt_name }}</td>
                                        <td class="text-center">{{ inv.ex_factory_date }}</td>
                                        <td class="text-center">{{ inv.vessel_sail }}</td>
                                        <td class="text-center" :class="inv.finance_vessel_sail ? 'table-success' : 'table-danger'">
                                            <input type="date" class="form-control bg-white" v-model="inv.finance_vessel_sail" :id="`finance_vessel_sail_${i}`"  @keydown.prevent
                                                @paste.prevent
                                                @input.prevent>
                                        </td>
                                    </tr>
                                </template>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
import * as XLSX from "xlsx-js-style";
 export default {
    name: "VesselSailFinanceApprovalList",
    props: { },
    data() {
        return {
            loader:false,
            btnLoader:false,
            invoice_list:[],
            inv_search:{
                unit_name:null,
                b_name:null,
                file_no:null,
                invoice_no:null,
                elc_no:null,
                cnt_name:null,
                from_vessel_sail_date:null,
                to_vessel_sail_date:null,
            },
            global_date:null
        }
    },
    created()
    {
        this.fetchData();
    },
    computed:{
        invoiceList()
        {
            let list = this.invoice_list ?? [];
            if(list.length === 0) return [];
            list = list.filter(item => {
                return Object.entries(this.inv_search).every(([key, conditionValue]) => {
                    if (['from_vessel_sail_date','to_vessel_sail_date'].includes(key)) return true;
                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });

            if (this.inv_search.from_vessel_sail_date || this.inv_search.to_vessel_sail_date) {
                const from_vessel_sail_date = this.inv_search.from_vessel_sail_date ? new Date(this.inv_search.from_vessel_sail_date) : null;
                const to_vessel_sail_date = this.inv_search.to_vessel_sail_date ? new Date(this.inv_search.to_vessel_sail_date) : null;

                list = list.filter(item => {
                    const dates = (item.vessel_sail || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!from_vessel_sail_date || date >= from_vessel_sail_date) && (!to_vessel_sail_date || date <= to_vessel_sail_date));
                });
            }

            return list;
        },
    },
    methods:{
        setFinanceVesselSail()
        {
            this.invoiceList.forEach(inv => {
                inv.finance_vessel_sail = this.global_date;
            });
        },
        async fetchData()
        {
            this.loader = true;
             await axios.get(`/commercial/export/vessel-sail-finance-approval-list-dataTable`)
                .then((response) => {
                    this.loader = false;
                    this.invoice_list = response.data;
                })
                .catch((error) => {
                    this.loader = false;
                    console.log(error);
                });
        },
        async save()
        {
            if(this.btnLoader) return;
            if(confirm("Are you sure to approve this data"))
            {
                this.btnLoader = true;
                this.resetFilter();
                await axios.post(`/commercial/export/vessel-sail-finance-approve-data`,{invoices:this.invoice_list})
                .then((response) => {
                    this.btnLoader = false;
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
                        this.fetchData();
                    }
                })
                .catch((error) => {
                    this.btnLoader = false;
                    console.log(error);
                });
            }
        },
        resetFilter()
        {
            this.inv_search={
                unit_name:null,
                b_name:null,
                file_no:null,
                invoice_no:null,
                elc_no:null,
                cnt_name:null,
                from_vessel_sail_date:null,
                to_vessel_sail_date:null,
            };
        },
        excelDownload() {
            const headers = [
                "SL",
                "Contract Unit",
                "Buyer",
                "File No",
                "Invoice No",
                "ELC/Contract No",
                "Country",
                "Ex-Factory Date",
                "Vessel Sail"
            ];

            const rows = this.invoiceList.map((inv, i) => [
                i + 1,
                inv.unit_name || "",
                inv.b_name || "",
                inv.file_no || "",
                inv.invoice_no || "",
                inv.elc_no || "",
                inv.cnt_name || "",
                inv.ex_factory_date || "",
                inv.vessel_sail || ""
            ]);

            const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);

            const border = {
                top: { style: "thin" },
                bottom: { style: "thin" },
                left: { style: "thin" },
                right: { style: "thin" },
            };

            const headerStyle = {
                font: { bold: true, color: { rgb: "FFFFFF" } },
                fill: { fgColor: { rgb: "089BAB" } },
                alignment: { horizontal: "center", vertical: "center", wrapText: true },
                border,
            };

            const bodyStyle = {
                alignment: { horizontal: "center", vertical: "center", wrapText: true },
                border,
            };

            const range = XLSX.utils.decode_range(ws["!ref"]);

            for (let R = range.s.r; R <= range.e.r; R++) {
                for (let C = range.s.c; C <= range.e.c; C++) {
                    const cellRef = XLSX.utils.encode_cell({ r: R, c: C });

                    if (!ws[cellRef]) {
                        ws[cellRef] = { t: "s", v: "" };
                    }

                    ws[cellRef].s = R === 0 ? headerStyle : bodyStyle;
                }
            }

            ws["!cols"] = headers.map(() => ({ wch: 18 }));

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Invoice List");
            const date = moment().format('DD-MMM-YYYY');
            XLSX.writeFile(wb, `vessel-sail-approval-pending-invoice-list-${date}.xlsx`);
        }
    }
}
</script>
<style scoped>
.invoice-table th,
.invoice-table td{
    font-size: 11px !important;
    white-space: nowrap;
}
</style>