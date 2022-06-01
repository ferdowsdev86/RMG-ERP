<template>
<div id="splTrack-modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
    style="display: block; padding-left: 0px;" aria-modal="true">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">{{ title }}</h4>
            </div>
            <form id="sampleModal">
                <div class="modal-body" style="padding: 0px 15px;">
                    <template v-if="library_id === 2 || library_id === 3 || library_id === 4 || library_id === 10 || library_id === 11">
                        <template v-if="library_id === 4">
                            <table class="table table-borderless pb-0 mb-0" v-if="tnaActionData.data.action_data">
                                <tbody>
                                    <tr v-for="(action,i) in tnaActionData.data.action_data" :key="i">
                                        <td class="text-left" width="35%"><b>{{action.action_key}}</b></td>
                                        <td class="text-left" width="5%"><b>:</b></td>
                                        <td class="text-left" width="60%">{{action.action_value}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </template>
                        <table class="table table-borderless pt-0 mt-0">
                            <tbody>
                                <tr v-if="action_date">
                                    <td class="text-left" width="35%"><b>Complete Date</b></td>
                                    <td class="text-left" width="5%"><b>:</b></td>
                                    <td class="text-left" width="60%">{{ action_date }}</td>
                                </tr>
                                <tr v-if="tnaActionData.data.action_completed_by">
                                    <td class="text-left" width="35%"><b>Completed By</b></td>
                                    <td class="text-left" width="5%"><b>:</b></td>
                                    <td class="text-left" width="60%">{{ tnaActionData.data.action_completed_by }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="text-center py-3 col-md-12">
                            <h3 v-if="action_date" class="text-success capitalize">{{ title }} DONE</h3>
                            <h3 class="text-danger capitalize" v-else>{{ title }} NOT DONE</h3>
                        </div>
                        
                    </template>
                    <template v-else>
                        <template v-if="action_date">
                             <template v-if="library_id === 5 || library_id === 6 || library_id === 7">
                                <div class="text-center py-3 col-md-12">
                                    
                                    <table class="table table-borderless pb-0 mb-0" v-if="tnaActionData.data.action_data">
                                        <tbody>
                                            <tr v-for="(action,i) in tnaActionData.data.action_data" :key="i">
                                                <td class="text-left" width="35%"><b>{{action.action_key}}</b></td>
                                                <td class="text-left" width="5%"><b>:</b></td>
                                                <td class="text-left" width="60%">{{action.action_value}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-borderless pt-0 mt-0">
                                        <tbody>
                                            <tr v-if="tnaActionData.data.stage_date">
                                                <td class="text-left" width="35%"><b>Target Date</b></td>
                                                <td class="text-left" width="5%"><b>:</b></td>
                                                <td class="text-left" width="60%">{{ tnaActionData.data.stage_date }}</td>
                                            </tr>
                                            <tr v-if="tnaActionData.data.new_date">
                                                <td class="text-left" width="35%"><b>Changed Target Date</b></td>
                                                <td class="text-left" width="5%"><b>:</b></td>
                                                <td class="text-left" width="60%">{{ tnaActionData.data.new_date }}</td>
                                            </tr>
                                            <tr v-if="action_date">
                                                <td class="text-left" width="35%"><b>Complete Date</b></td>
                                                <td class="text-left" width="5%"><b>:</b></td>
                                                <td class="text-left" width="60%">{{ action_date }}</td>
                                            </tr>
                                            <tr v-if="tnaActionData.data.action_completed_by">
                                                <td class="text-left" width="35%"><b>Completed By</b></td>
                                                <td class="text-left" width="5%"><b>:</b></td>
                                                <td class="text-left" width="60%">{{ tnaActionData.data.action_completed_by }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <h3 :class="parseInt(tnaActionData.data.action_status) === 1 ? 'text-success' : 'text-danger'" class="capitalize">{{ title }} {{tnaActionData.data.action_status_text}}</h3>
                                </div>
                            </template>
                        </template>
                        <template v-else>
                            <div class="row">
                                <div class="col-md-12 pt-3">
                                    <div class="form-group col-md-12 has-float-label has-required">
                                        <input type="date" v-model="form.target_date"
                                            class="report_date datepicker form-control" id="target_date"
                                            placeholder="Y-m-d" autocomplete="off" readonly />
                                        <label for="target_date">Target Date</label>
                                    </div>
                                    <div class="form-group col-md-12 has-float-label select-search-group required">
                                        <v-select v-model="form.status" :options="['Yes', 'Change Target Date']"
                                            placeholder="Select Please"></v-select>
                                        <label for="type capitalize">{{ title }} Complete?</label>
                                    </div>
                                    <div class="form-group col-md-12 has-float-label has-required" v-if="form.status === 'Change Target Date'">
                                        <input type="date" v-model="form.new_date"
                                            class="report_date datepicker form-control" id="new_target_date"
                                            placeholder="Y-m-d" autocomplete="off" />
                                        <label for="new_target_date">New Target Date</label>
                                    </div>
                                    <div class="form-group col-md-12 has-float-label has-required" v-if="form.status === 'Change Target Date'">
                                        <textarea type="text" v-model="form.comment"
                                            class="form-control" id="comment" autocomplete="off"></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                    <div class="form-group col-md-12 has-float-label has-required" v-if="form.status === 'Yes'">
                                        <input type="date" v-model="form.complete_date"
                                            class="report_date datepicker form-control" id="complete"
                                            placeholder="Y-m-d" autocomplete="off" />
                                        <label for="complete">Complete Date</label>
                                    </div>
                                    <div class="form-group col-md-12 has-float-label" v-if="form.status === 'Yes'">
                                        <div class="row">
                                            <template v-for="(action,i) in form.action_data">
                                                <div class="col-md-12" :key="i">
                                                    <div class="row">
                                                        <div class="col-md-5 mt-3">
                                                            <input type="text" v-model="action.action_key"
                                                                class="form-control" autocomplete="off" />
                                                            <label for="">Title</label>
                                                        </div>
                                                        <div class="col-md-5 mt-3">
                                                            <input type="text" v-model="action.action_value"
                                                                class="form-control" autocomplete="off" />
                                                            <label for="">Value</label>
                                                        </div>
                                                        <div class="col-md-2 text-center mt-3" v-if="i !== 0">
                                                            <button type="button" class="btn btn-danger" @click="removeAction(i)"> <i class="las la-minus-circle"></i> </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <div class="col-md-12 pt-3">
                                                <button type="button" class="btn btn-success" @click="addMore"> <i class="las la-plus-circle"></i> </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </template>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm mr-2" @click="$emit('hideModal','')">Close</button> 
                    <template v-if="library_id !== 2 && library_id !== 3 && library_id !== 4  && library_id !== 10 && library_id !== 11">
                        <button type="button" v-if="!action_date" id="splTrackDone" class="btn btn-primary btn-sm" @click="$emit('storeActionData',form)">Save</button>
                    </template>
                </div>
            </form>
        </div>
    </div>
</div>
</template>

<script>
import moment from "moment";
export default {
    name: 'TnaFormModal',
    props:['tnaActionData'],
    data(){
      return {
          form: {
              stl_id:'',
              order_id:'',
              action_id:'',
              status:'',
              target_date:'',
              new_date:'',
              complete_date:'',
              comment:'',
              action_data:[
                  {action_key:'',action_value:''},
              ],
              destination:''
          },
          styleCode:'',
          orderCode:'',
          counter: 1,
          title:'',
          action_date:'',
          library_id:'',
          
      }
    },
    methods: {
        addMore()
        {
            this.form.action_data.push({action_key:'',action_value:''});
        },
        removeAction(index)
        {
            this.form.action_data.splice(index, 1);
        }
    },
    mounted(){
        this.title = this.tnaActionData.data.tna_library_name;
        this.styleCode = this.tnaActionData.data.stl_no;
        this.orderCode = this.tnaActionData.data.order_code ?? '';
        this.form.target_date = this.tnaActionData.data.new_date ?? this.tnaActionData.data.stage_date;
        this.action_date = this.tnaActionData.data.action_date;
        this.form.action_id = this.tnaActionData.data.action_id;
        this.form.stl_id = this.tnaActionData.data.stl_id;
        this.form.order_id = this.tnaActionData.data.order_id ?? '';
        this.form.destination = this.tnaActionData.destination;
        this.library_id = parseInt(this.tnaActionData.data.library_id);
        // console.log(this.tnaActionData);
    }
}
</script>

<style>

</style>