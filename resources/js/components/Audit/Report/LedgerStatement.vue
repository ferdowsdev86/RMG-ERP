<template>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Supplier Ledger Statement</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-2">
                    <label for="type" class="custom-input-label"><strong>Unit</strong></label>
                </div>
                <div class="col-lg-2">
                    <div class="form-group" id="cost_centers">
                        <select name="cost_centre" id="cost_center_id" class="form-control"></select>
                        <label class="custom-input-label"><strong>Cost Center</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group" id="sub_cost_centers">
                        <select name="sub_cost_center_id" id="sub_cost_center_id" class="form-control"></select>
                        <label for="sub_cost_center_id" class="custom-input-label"><strong>Sub Cost Center</strong></label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group" id="chart_of_account_custom_search">                        
                        <label for="chart_of_account_id" class="custom-input-label"><strong>Ledger Account</strong></label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group" id="get_ledger_suppliers">
                        <select class='form-control' name="supplier_id" id='supplier_id'></select>
                        <label class="custom-input-label"><strong>Supplier</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <input type="date" name="from" id="from" class="form-control">
                        <label for="from" class="custom-input-label"><strong>Start Date</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <input type="date" name="to" id="to" class="form-control">
                        <label for="to" class="custom-input-label"><strong>End Date</strong></label>
                    </div>
                </div>
                <div class="col-lg-5">
                    
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "AuditLedgerStatement",
    data() {
        return {
            loader: false,
        }
    },
    created() {
        this.loadAttributes();
    },
    methods: {
        async loadAttributes(){
            await axios.get("/audit/report/get-attributes")
            .then((res) => {

            })
            .catch((err) => {
                console.log(err);
            });
        }
    }
}
</script>