<template>
    <div class="row">
        
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addCapacity"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                    <div class="panel-heading">
                                        <v-card-title class="custom-header">
                                            Factory Capacity List
                                            <v-spacer></v-spacer>
                                            <v-text-field class="search-modify"
                                                v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                            ></v-text-field>
                                        </v-card-title>
                                    </div>

                                    <div class="panel-body ">

                                        <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="5"
                                        :search="search"
                                        class="elevation-2"
                                        >

                                            <template v-slot:header.team_name="{ header }">
                                                {{ header.text }}
                                                <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="filterTeamNameInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px">
                                                    <v-text-field
                                                    v-model="filterTeamNameInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                    @click="filterTeamNameInput = ''"
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn>
                                                </div>
                                                </v-menu>
                                            </template>

                                            <template v-slot:header.buyer.b_name="{ header }">
                                                {{ header.text }}
                                                <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="filterBuyerNameInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px">
                                                    <v-text-field
                                                    v-model="filterBuyerNameInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                    @click="filterBuyerNameInput = ''"
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn>
                                                </div>
                                                </v-menu>
                                            </template>

                                            <template #item.index="{ item }">
                                                {{ tableData.indexOf(item) +1 }}
                                            </template>
                                            <template v-slot:item.actions="{ item }">
                                                    <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editTeam(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                    <a  class='btn btn-xs btn-danger text-white' @click="deleteItem(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                            </template>
                                        </v-data-table>
                                    </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ modalTitle }}</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="form-group col-md-12 py-0">
                                        <small class="required-indicator-color">*indicates required field</small>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <v-select v-model="fields.hr_unit_id" :options="units" id="unit" label="hr_unit_name" :reduce="unit=>unit.hr_unit_id" placeholder="Select Unit"></v-select>
                                        <label for="unit" >Unit</label>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <v-select v-model="fields.month" :options="months" id="month" label="value" :reduce="month=>month.key" placeholder="Select Month"></v-select>
                                        <label for="month" >Month</label>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <input type="text" v-model="fields.year" id="year" />
                                        <label for="year" >Year</label>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <input type="text" v-model="fields.working_hour" id="working_hour" />
                                        <label for="working_hour" >Working Hour</label>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <input type="text" v-model="fields.working_day" id="working_day" />
                                        <label for="working_day" >Working Day</label>
                                    </div>
                                    
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <input type="text" v-model="fields.manpower" id="manpower" />
                                        <label for="manpower" >Manpower</label>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <input type="text" v-model="fields.effecienty" id="effecienty" />
                                        <label for="effecienty" >Effeciency</label>
                                    </div>
                                    <div class="form-group col-md-12 has-required has-float-label">
                                        <input type="text" v-model="fields.avg_smv" id="avg_smv" />
                                        <label for="avg_smv" >Avg. SMV</label>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- edit-modal -->
        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center">Are you sure you want to delete?</v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "FactoryCapacity",
    data() {
        return {
            filterTeamNameInput: '',
            filterBuyerNameInput: '',
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields:{
                id:"",
                hr_unit_id:"",
                month:"",
                year:"",
                working_hour:"",
                working_day:"",
                manpower:"",
                effecienty:"",
                avg_smv:""
            },
            search:"",
            headers: [
                { text: 'SL', align: 'center',sortable: false,value: 'index',width: '10%',divider: true,class: 'custom-header'},
                { text: 'Team Name', value: 'team_name', align: 'center', width: '25%',filterable: true ,divider: true},
                { text: 'Buyer', value: 'buyer.b_name', align: 'center', width: '25%',filterable: true ,divider: true},
                { text: 'Status', value: 'status_text', align: 'center', width: '15%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '25%',align: 'center', sortable: false ,divider: true},
            ],
            tableData:[],
            units:[],
            months:[],
        };
    },
    props: ['capacity'],
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
        this.tableData = this.teams;
        this.units = this.capacity.units;
        this.months = this.capacity.months;
        this.fields.year = this.capacity.year;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterTeamNameInput) {
                conditions.push(this.filterTeamName);
            }
            if (this.filterBuyerNameInput) {
                conditions.push(this.filterBuyerName);
            }
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    })
                })
            }
            return this.tableData;
        }
    },

    methods: {
        filterBuyerName(item) {
            return item.buyer.b_name?.toLowerCase().includes(this.filterBuyerNameInput.toLowerCase());
        },
        filterTeamName(item) {
            return item.team_name?.toLowerCase().includes(this.filterTeamNameInput.toLowerCase());
        },
        save(){
                // this.fields.alternative_name = this.tags
            try{
                axios.post('/merch/setup/team', this.fields)
                .then(response => {
                        if(response.data.status === 'success'){
                            this.dialog = false;
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                id:"",
                                team_name:"",
                                buyer_id:"",
                                team_users:[{id:'',mr_team_id:'',user_id:'',serial:'',team_lead:'2',status:''}]
                            };
                            
                        }
                        $.notify(response.data.msg, response.data.status);
                    })
            } catch (e){
                console.log(e)
            }
        },
        addCapacity(){
            this.fields = {
                id:"",
                team_name:"",
                buyer_id:"",
                team_users:[{id:'',mr_team_id:'',user_id:'',serial:'',team_lead:'2',status:''}]
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Add New Team`;
        },
        editTeam(data, k){
            this.fields.id = data.id;
            this.fields.team_name = data.team_name;
            this.fields.buyer_id = data.buyer.b_id;
            this.fields.team_users = data.users;
            this.fields.index = k;
            this.getUserList();
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Edit ${data.team_name}`;
        },
        update(){
            try{
                axios.patch('/merch/setup/team/'+this.fields.id, this.fields)
                .then(response => {
                        if(response.data.status === 'success'){
                            var k = this.fields.index;
                            this.filteredData[k].team_name = response.data.value.team_name;
                            this.filteredData[k].buyer.b_name = response.data.value.buyer.b_name;
                            this.fields={
                                id:"",
                                team_name:"",
                                buyer_id:"",
                                team_users:[{id:'',mr_team_id:'',user_id:'',serial:'',team_lead:'2',status:''}]
                            };
                            this.dialog = false;
                        }
                        $.notify(response.data.msg, response.data.status);
                        
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteItem(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.team_name = data.team_name;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/merch/setup/team/'+this.fields.id)
                .then(response => {
                        if(response.data.status === 'success'){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.msg, response.data.status);
                    })
            } catch (e){
                console.log(e)
            }
        },
        addMoreUser()
        {
            this.fields.team_users.push({id:'',mr_team_id:'',user_id:'',serial:'',team_lead:'2',status:''});
        },
        removeUser(index)
        {
            this.fields.team_users.splice(index, 1);
        },
        getUserList(){
            this.users = [];
            axios.get('/merch/setup/buyer_wise_user_list/'+this.fields.buyer_id)
            .then(response => { 
                this.users = response.data;
            })
            .catch(error => {
                console.log(error);
                this.errors = true;
            });
        }
    }
};
</script>

<style scoped>
.form-control{
    height: 40px !important;
}
</style>