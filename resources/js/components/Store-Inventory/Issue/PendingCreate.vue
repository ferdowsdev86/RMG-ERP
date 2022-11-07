<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-xs-12 col-sm-4 pr0'>
                                <div class="form-group has-float-label mb-0">
                                    <input type="text" class="form-control" autofocus id="bar_code" @input="addItem()" v-model="fields.bar_code" placeholder="Bar Code">
                                    <label for="bar_code">Bar Code </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2 pl-0 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" class="form-control" id="unit" placeholder="Unit name" :value="attributes.requisition.unit_name" readonly>
                                    <input type="hidden" v-model="fields.requisition_id">
                                    <label for="unit">Unit </label>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" class="form-control" id="department" placeholder="department name" :value="attributes.requisition.department_name" readonly>
                                    <label for="department">Department </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="date" class="form-control" id="serviceDate" placeholder="Issue Date" v-model="fields.issue_date" required>
                                    <label for="serviceDate">Issue Date</label>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div> 

                <div class="item_section issue-item-section">
                    <table class="table table-bordered table-hover table-fixed table-head issue-table-section table-quick" id="itemList">
                        <thead>
                            <tr class="text-center active">
                                <th width="15" class="vertical-align">SL</th>
                                <th class="vertical-align">Item</th>
                                <th class="vertical-align">Color</th>
                                <th class="vertical-align">UOM</th>
                                <th class="vertical-align">Order Qty</th>
                                <th class="vertical-align">Consumption</th>
                                <th class="vertical-align">Required Qty</th>
                                <th class="vertical-align">Total Issue Qty</th>
                                <th class="vertical-align">Available Qty</th>
                                <th class="vertical-align">Issue Qty</th>
                            </tr>
                            
                        </thead>
                        
                        <tbody class="issue-xyz-body">
                            <tr v-for="(item, k) in attributes.requisition" :key="k" class="text-center active">
                                
                        </tbody>
                    </table>
                </div>  
                
                 
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "StoreInvIssueCreate",
    data() {
        return {
            url: window.location.origin,
            fields:{
                
            }
        };
    },
    props: ['attributes'],
    computed: {
        
    },
    
    methods: {
        
    },
    mounted() {
        
    }
};

</script>


<style>

    .border-panel{
        border-radius: 7px;
        border: 1px solid #ccc;
    }
    #autosuggest__input {
      outline: none;
      position: relative;
      display: block;
      border: 1px solid #616161;
      padding: 10px;
      width: 100%;
      box-sizing: border-box;
      -webkit-box-sizing: border-box;
      -moz-box-sizing: border-box;
    }

    #autosuggest__input.autosuggest__input-open {
      border-bottom-left-radius: 0;
      border-bottom-right-radius: 0;
    }

    .autosuggest__results-container {
      position: relative;
      width: 100%;
    }

    .autosuggest__results {
      font-weight: 300;
      margin: 0;
      position: absolute;
      z-index: 10000001;
      width: 100%;
      border: 1px solid #e0e0e0;
      border-bottom-left-radius: 4px;
      border-bottom-right-radius: 4px;
      background: white;
      padding: 0px;
    }

    .autosuggest__results ul {
      list-style: none;
      padding-left: 0;
      margin: 0;
    }

    .autosuggest__results .autosuggest__results-item {
      cursor: pointer;
      padding: 15px;
    }

    #autosuggest ul:nth-child(1) > .autosuggest__results_title {
      border-top: none;
    }

    .autosuggest__results .autosuggest__results_title {
      color: gray;
      font-size: 11px;
      margin-left: 0;
      padding: 15px 13px 5px;
      border-top: 1px solid lightgray;
    }

    .autosuggest__results .autosuggest__results-item:active,
    .autosuggest__results .autosuggest__results-item:hover,
    .autosuggest__results .autosuggest__results-item:focus,
    .autosuggest__results
      .autosuggest__results-item.autosuggest__results-item--highlighted {
      background-color: #F6F6F6;
    }
    .issue-item-section{
        height: calc(45vh);
        padding-bottom: 10px;
        overflow: auto;
        top: 0;
    }
    .issue-item-section{
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 15px;
    }
    .issue-table-section {
        margin-bottom: 0;
    }
    .table-quick thead tr th {
        border-right: 1px solid #ccc;
    }

</style>