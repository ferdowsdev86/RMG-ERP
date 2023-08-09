<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body pb-0">
                <div class="panel panel-info border-panel mb-0">
                    <div class="panel-body pb-0">
                            
                        <div class="row mb-1" style="background-color: #eeeeee; border-radius: 5px;">
                            <div class="col-9">
                                <p><b>Buyer Name :</b>&nbsp;{{ data.buyer_name }}</p>
                                <p><b>STYLE : </b> &nbsp;{{ data.stl_no }} </p>
                                <p><b>PO.NO : </b>&nbsp; {{ data.po_no }}</p>
                                <p></p>
                            </div>
                            <div class="col-3 text-right">
                                <p><b>Date of Requisition :</b> &nbsp; {{ data.requisition_date }}</p>
                                <p><b>REQ#NO :</b> &nbsp;{{ data.requisition_no }}</p>
                            </div>
                        </div>
                            

                    </div>
                </div>

            </div>
            <div class="panel">
                <div class="panel-body ">
                    <div class="item_section issue-item-section">
                        <table class="table table-bordered table-hover table-fixed table-head issue-table-section table-quick" id="itemList">
                            <thead>
                                <tr class="text-center active">
                                    <th class="vertical-align">SL</th>
                                    <th class="vertical-align">Item</th>
                                    <th class="vertical-align">Description</th>
                                    <th class="vertical-align">UOM</th>
                                    <th class="vertical-align">Available Qty</th>
                                    <th class="vertical-align">Requisition Qty</th>
                                    <th class="vertical-align" width="15%">Issue Qty</th>
                                    <th v-if="fields.item_type === '1'" class="vertical-align" width="15%">Barcode</th>
                                    <th v-if="fields.item_type === '1'" class="vertical-align">Roll</th>
                                </tr>
                            </thead>

                            <tbody class="issue-xyz-body">
                                <tr v-for="(item, k) in fields.details" :key="k" class="text-center active">
                                    <td>{{ ++k }}</td>
                                    <td>{{ item.item_name }}</td>
                                    <td>
                                        <p v-if="item.item_type === '1' || item.color_name !== ''">
                                            Color: {{ item.color_name }}
                                        </p>
                                        <p v-if="item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper'">
                                            Tape Color: {{ item.tape_color_name }}
                                            <br>
                                            Size: {{ item.size_length }}
                                        </p>
                                        
                                    </td>
                                    <td>{{ item.uom_name }}</td>
                                    <td>{{ item.available_qty }}</td>
                                    <td>{{ item.req_qty }}</td>
                                    <td>
                                        <input type="number" class="form-control" v-model="item.qty" @input="changeQty(item)">
                                    </td>
                                    <td v-if="fields.item_type === '1'" >
                                        <input type="number" class="form-control" v-model="item.roll" @input="rollEntry(item)" @focus="$event.target.select()" autofocus>
                                    </td>
                                    <td v-if="fields.item_type === '1'" >
                                        <p>{{ item.roll_count }}</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-6 pr-0"></div>
                        <div class="col-3 pr-0">
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.issue_date" required>
                                <label for="issueDate"> Issue Date</label>
                            </div>
                        </div>
                        <div class="col-3 pr-0">
                            <div class="submit-invoice text-right">
                                <button type="button" class="btn btn-outline-success " @click="formSubmit()"> <i class="fa fa-save"></i> Save</button> 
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
    name: "IStoreInvIssueCreate",
    data() {
        return {
            url: window.location.origin,
            item_details:[],
            fields:{},
            last_roll: [],
        };
    },
    props: ['data'],
    computed: {

    },
    created(){
        this.fields = this.data;
        this.fields.issue_date = this.currentDate();
    },
    methods: {
        rollEntry(item){
            
            if(item.roll.length === 10){
                if(item.roll_lock === 1){
                    $.notify("Issue quantity cannot exists Requisition quantity", "error");
                    item.roll = '';
                    return false;
                }
                if(this.last_roll.includes(item.roll)){
                    $.notify("This roll already include", "error");
                    item.roll = '';
                }else{
                    axios.get(this.url + "/store_inventory/store-issue-get-roll", {
                        params: {
                            roll: item.roll
                        },
                    })
                    .then((response) => {
                        if(response.data.type === 'success'){
                            if(item.qty_inv_seg === ''){
                                item.qty_inv_seg = [response.data.value];
                            }else{
                                item.qty_inv_seg.push(response.data.value);
                            }
                            item.qty += parseFloat(response.data.value.remaining_qty);
                            $.notify('Added quantity', response.data.type);
                            item.roll = '';
                            item.roll_count += parseFloat(1);
                            this.last_roll.push(response.data.value.roll);
                            if(item.qty > item.req_qty){
                                item.roll_lock = 1;
                            }
                        }else{
                            item.roll = '';
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    }).finally(() => {

                    });
                }
                
            }
        },
        changeQty(item){
            let flag = 0;
            let msg = '';
            if(parseFloat(item.qty) > parseFloat(item.available_qty)){
                flag = 1;
                msg = 'Issue quantity cannot exists Available quantity';
            }
            if(parseFloat(item.qty) > parseFloat(item.req_qty)){
                flag = 1;
                msg = 'Issue quantity cannot exists Requisition quantity';
            }
            if(flag === 1){
                $.notify(msg, 'error');
                item.qty = 0;
            }

        },
        formSubmit() {
            $('.app-loader').show();
            axios.post(this.url+'/store_inventory/store-issue', this.fields)
            .then(response => {
                $('.app-loader').hide();
                $.notify(response.data.message, response.data.type);
                if(response.data.type === 'success'){
                    window.location.href = response.data.url;
                }
            })
            .catch(error => {
                $('.app-loader').hide();
                $.notify("Something wrong, please try again!", 'error');
                console.log(error)
            })
        },
        currentDate() {
            const current = new Date();
            const month = ("0" + (current.getMonth()+1)).slice(-2);
            const day = ("0" + (current.getDate()+1)).slice(-2);
            const date = current.getFullYear()+'-'+month+'-'+day;
            return date;
        }
    },
    mounted() {

    }
};

</script>


<style scoped>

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
