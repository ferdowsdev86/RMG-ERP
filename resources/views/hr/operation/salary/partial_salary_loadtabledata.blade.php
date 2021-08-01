<table class="table table-bordered">
                            <thead >
                                <tr  style="text-align:center;">
                                    <th>SL</th>
                                    <th>Unit</th>
                                    <th>Status</th>
                                    <th>Salary <br>From Date</th>
                                    <th>Salary <br> To Date</th>
                                    <th>OT Pay <br> Status</th>
                                    <th>OT <br>From Date</th>
                                    <th>OT<br> To Date</th>
                                    <th>Salary <br>Below</th>
                                    <th>Location</th>
                                    <th>Area</th>
                                    <th>Edit</th>


                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $sl=0;
                                @endphp
                                @foreach($process_paramiter as $process_paramiter)
                                <tr  class="delete-{{ $process_paramiter->id}}">
                                    <td style="text-align:center;">{{++$sl}}</td>
                    
                    <td class="unitdlt" data-id="{{ $process_paramiter->id}}" style="text-align:center;cursor: pointer;color:blue;" >
                        <u>{{ $process_paramiter->hr_unit_name}}</u>
                        
                        <br>
                       P( {{ $process_paramiter->Process_emp}})
                    </td>


                                    <td style="text-align:left;">{{ $process_paramiter->Employee_status}}</td>
                                    <td style="text-align:center;">{{ $process_paramiter->salary_from_date}}</td>
                                    <td style="text-align:center;">{{ $process_paramiter->salary_to_date}}</td>
                                    <td style="text-align:center;">{{ $process_paramiter->ot_give_status}}</td>
                                    <td style="text-align:center;">{{ $process_paramiter->ot_from_date}}</td>
                                    <td style="text-align:center;">{{ $process_paramiter->ot_to_date}}</td>
                                    <td style="text-align:Right;">{{ $process_paramiter->salary_below}}</td>
                                    <td style="text-align:left; width:100px;">{{ $process_paramiter->location_name}}</td>
                                    <td style="text-align:left;width:80px;">{{ $process_paramiter->area_name}}</td>
                                   <td> 
                                    <button class="btn btn-danger nextBtn btn-sm pull-right btn_delete" type="submit" id="btn_delete" data-id="{{ $process_paramiter->id}}"  value="delete"><i ></i>X</button> 

                                    <button class="btn btn-primary nextBtn btn-sm pull-right Process" type="submit" id="Process" data-id="{{ $process_paramiter->id}}"  value="Process"><i></i>Process</button>
                                  
                                </td>
                                </tr>

                                
                                @endforeach
                                <tr>
                                    <td colspan="6">
                                        <button class="btn btn-primary nextBtn btn-sm pull-right" type="submit" id="Approval" value="Submit"><i class="fa fa-save"></i> Submit For Approval</button>
                                    </td>
                                {{--     <td colspan="6">
                                        <button  onClick="find_salary_emp()"  class="btn btn-primary nextBtn btn-sm pull-right" type="submit"   id="Process" value="Submit"><i class="fa fa-save"></i> Generate Partial Salary </button>
                                    </td> --}}

                                </tr>
                            </tbody>
                        </table>





