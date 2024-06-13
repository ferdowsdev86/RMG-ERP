<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list"> 
                <DataTable
                    :dataUrl="dataUrl"
                    :columns="columns"
                    ref="inside"
                    :exports="exports"
                />
            </div>
        </div>
        <div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
            <div class="modal-dialog modal-lg navbar-modal" role="document" >
                <div class="modal-content">
                    <div class="modal-header fixed-head">
                        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result row px-2" id="content-result"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog"
            aria-labelledby="right_modal_item">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                            title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right">{{ modalTitle }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result" id="content-result" v-html="modalContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import DataTable from '../DataTable.vue';
export default {
    name: "styleList",
    components: {
        DataTable
    },
    props: [
        'units', 'super_admin'
    ],
    data() {
        return {
            dialogDelete: false,
            modalContent: '',
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/merch/sales_contract/sales_contract_get_data_new",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "Export LC / Contract No",
                    type: "text",
                    key: "lc_contract_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "File No",
                    type: "text",
                    key: "file",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "unit",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '70px',
                },
                {
                    title: "Quantity",
                    type: "text",
                    key: "contract_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "Value",
                    type: "text",
                    key: "contract_value",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "Issue Date",
                    type: "text",
                    key: "contract_issue_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "Latest Amendment",
                    type: "text",
                    key: "latest_amend_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Amendment date",
                    type: "text",
                    key: "amend_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "BTB Value",
                    type: "text",
                    key: "btb_value",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: "70px",
                },
                {
                    title: "Value Used",
                    type: "text",
                    key: "percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '170px',
                },
                {
                    title: "Status",
                    type: "custom-html",
                    key: "id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '170px',
                    render: this.renderStatus
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '42px',
                    actions: [
                        {
                            label: "Approve and Send to Commercial",
                            icon: "fa-send",
                            action: this.sendCommercial,
                            disabled: row => !this.approve_and_Send_to_commercial && row.buyer_status == '1',
                        },
                        {
                            label: "New Sales Contract",
                            icon: "fa-plus",
                            url: row => `merch/sales_contract/sales_contract_entry`,
                            disabled: row => false
                        },
                        {
                            label: "Contract Edit/Amend",
                            icon: "fa-edit",
                            url: row => `merch/sales_contract/amendment/${row.id}`,
                            disabled: row => false
                        },
                        {
                            label: "Sales Contract View",
                            icon: "fa-eye",
                            url: row => `merch/sales_contract/sales_contract_view/${row.id}`,
                            disabled: row => false
                        },
                        {
                            label: "BTB List",
                            icon: "fa-list",
                            action: this.showBTBList,
                            disabled: row => false
                        },
                        {
                            label: "Export List",
                            icon: "fa-list",
                            action: this.showExportList,
                            disabled: row => false
                        },
                        { 
                            label: "Delete Contract",
                            icon: "fa-trash",
                            action: this.deleteContract,
                            disabled: row => !this.super_admin
                        },
                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
    created() {
        const unitColumn = this.columns.find(column => column.key === 'unit');
        if (unitColumn) {
            unitColumn.options = Object.keys(this.units).map(key => ({ value: key, label: this.units[key] }));
        }
        console.log("this.super_admin", this.super_admin);
    },
    computed: { },
    methods: {
        sendCommercial(row, k) {
            const userConfirmed = window.confirm('Are you sure you want to remove this sales contract?');
            if (userConfirmed) {
                axios.get(`/merch/sales_contract/transfer_to_commercial/${row.id}`)
                    .then(response => {
                        const data = response.data;
                        if (data.type === 'success') {
                            $.notify(data.message, data.type);
                            this.$refs.inside.refreshTable();
                        } else {
                            $.notify('Something Error! Please try again');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }
        },
        deleteContract(row, k) {
            const userConfirmed = window.confirm('Are you sure you want to remove this sales contract?');
            if (userConfirmed) {
                axios.get(`/merch/sales_contract/sales_contract_delete/${row.id}`)
                    .then(response => {
                        const data = response.data;
                        if (data.status === 'success') {
                            $.notify(data.message, data.status);
                            this.$refs.inside.refreshTable();
                        } else {
                            $.notify('Something Error! Please try again');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }
        },
        showBTBList(row, k) {
        this.loading = true;
        axios.get(`/merch/sales_contract/btb_list/${row.id}`)
            .then(response => {
            const data = response.data;
            let html = `<table class="table table-bordered table-sm">
                <thead>
                <tr>
                    <th class="bg-primary text-center">SL</th>
                    <th class="bg-primary text-center">File No.</th>
                    <th class="bg-primary text-center">LC No.</th>
                    <th class="bg-primary text-center">LC Date</th>
                    <th class="bg-primary text-center">Supplier</th>
                    <th class="bg-primary text-center">Bank</th>
                    <th class="bg-primary text-center">LC Type</th>
                </tr>
                </thead>
                <tbody>`;
            
            if (data.items.length > 0) {
                data.items.forEach((value, index) => {
                html += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${value.file_no}</td>
                    <td class="text-center">${value.lc_number}</td>
                    <td class="text-center">${value.lc_date}</td>
                    <td class="text-center">${value.sup_name}</td>
                    <td class="text-center">${value.bank_name}</td>
                    <td class="text-center">${value.lc_status}</td>
                </tr>`;
                });
            } else {
                html += `<tr><td colspan="7" class="text-center">No Data Found</td></tr>`;
            }

            html += `</tbody></table>`;
            this.modalContent = html;
            this.modalTitle = `${data.lc_no} BTB List`;
            this.loading = false;

            // Open the modal
            $('#right_modal_item').modal({
                keyboard: false,
                backdrop: 'static'
            });
            })
            .catch(error => {
            console.error(error);
            this.loading = false;
            });
        },
        showExportList(row, k) {
        this.loading = true;
        axios.get(`/merch/sales_contract/export_list/${row.id}`)
          .then(response => {
            const data = response.data;
            let html = `<table class="table table-bordered table-sm">
              <thead>
                <tr>
                  <th class="bg-primary text-center">SL</th>
                  <th class="bg-primary text-center">File No.</th>
                  <th class="bg-primary text-center">Invoice No.</th>
                  <th class="bg-primary text-center">Invoice Date</th>
                  <th class="bg-primary text-center">Exp No.</th>
                  <th class="bg-primary text-center">Exp Date</th>
                  <th class="bg-primary text-center">Buyer</th>
                </tr>
              </thead>
              <tbody>`;
            
            if (data.items.length > 0) {
              data.items.forEach((value, index) => {
                html += `<tr>
                  <td class="text-center">${index + 1}</td>
                  <td>${value.file_no}</td>
                  <td class="text-center">${value.invoice_no}</td>
                  <td class="text-center">${value.invoice_date}</td>
                  <td class="text-center">${value.exp_no}</td>
                  <td class="text-center">${value.exp_date}</td>
                  <td class="text-center">${value.b_name}</td>
                </tr>`;
              });
            } else {
              html += `<tr><td colspan="7" class="text-center">No Data Found</td></tr>`;
            }
  
            html += `</tbody></table>`;
            this.modalContent = html;
            this.modalTitle = `${data.lc_no} Export List`;
            this.loading = false;
  
            // Open the modal
            $('#right_modal_item').modal({
              keyboard: false,
              backdrop: 'static'
            });
          })
          .catch(error => {
            console.error(error);
            this.loading = false;
          });
      },
        async orderList(row) {
            const url = `/merch/style/style-wise-order-list/${row.stl_id}`;
            if(url !== ''){
                $('#right_modal_item').modal('show');
                $('#modal-title-right').html("Order List");
                $("#right_modal_item #content-result").html(loaderContent);
                $.ajax({
                    type: "GET",
                    data: { view_type: "Order List" },
                    url: url,
                    success: function(response)
                    {
                        if(response !== 'error'){
                        $('#right_modal_item #content-result').html(response);
                        $('.filter').select2({
                            dropdownParent: $('#right_modal_item')
                        });
                        }else{
                        $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
                        }
                    },
                    error: function (reject) {
                        console.log(reject);
                    }
                });
            }
        },
        renderStatus(row) {
            let styleStatus = "Pending";
            let backgroundColor = "bg-primary";
            if (row.lock_status == "0") {
                styleStatus = "Pending";
                backgroundColor = "bg-primary";
            } else if (row.lock_status == "1") {
                styleStatus = "Approved";
                backgroundColor = "bg-success";
            } else if (row.lock_status == "2") {
                styleStatus = "Return";
                backgroundColor = "bg-info";
            } else if (row.lock_status == "3") {
                styleStatus = "Rejected";
                backgroundColor = "bg-danger";
            } else if (row.lock_status == "4") {
                styleStatus = "Approval Process";
                backgroundColor = "custom-label-warning";
            }
            return `<span class="label ${backgroundColor}">${styleStatus}</span>`;
        },
        showUnlockStyleModal(data, k) {
            $('#styleID').text(data.stl_id);
            $('#unlock_style_id').val(data.stl_id);
            $('.unlock-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });
        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
</style>