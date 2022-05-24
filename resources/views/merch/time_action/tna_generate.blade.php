$list= " <span style='color: green; margin-bottom: 10px'>Time & Action</span>

                                <table class=\"table responsive \" style=\"width:100%;border:1px solid #ccc;font-size:12px;\"  cellpadding=\"2\" cellspacing=\"0\" border=\"1\" align=\"center\">
                                          <thead>
                                            <tr>
                                              <th style=\"text-align:center\">SL</th>
                                              <th style=\"text-align:center\">Activity</th>
                                              <th style=\"text-align:center\">Sys. Gen. Date </th>

                                            </tr>
                                          </thead>
                                <tbody>";
                            $offset=0;
                            foreach($library AS $lib){
                                 $i= $i+1;


                                // Offset day

                                      $libray2=DB::table('mr_tna_template_to_library AS l')
                                        ->select([
                                                  'l.id',
                                                  'l.offset_day'

                                              ])

                                      ->where('l.mr_tna_template_id', $request->tna_type)
                                      ->where('l.id','>', $lib->id)
                                      ->get();
                                      
                                      $offset2=$lib->offset_day;
                                      
                                       foreach($libray2 AS $lib2){
                                         $offset2+=$lib2->offset_day;
                                       }
                                


                                 if($lib->tna_temp_logic=="OK to Begin"){

                                      $offset=$lib->offset_day;

                                      $sg_date=date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($yy)));
                                      

                                  }

                                  if($lib->tna_temp_logic=="DCD or FOB"){

                                    $offset=$lib->offset_day;

                                      $sg_date=date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($GDD)));
                                      
                                    }

                                  $list.="<tr style=\"text-align:center\">
                                                <td>$i
                                                <input type='hidden' value='$lib->tlid' name='lib_id[]'>
                                                </td>
                                                <td>$lib->tna_lib_action </td>
                                                <td>$sg_date
                                                <input type='hidden' name='actualdate[]' value=''> <input type='hidden' name='actiondate[]' value='$sg_date'><input type='hidden' name='remark[]' value=''></td>
                                            </tr>";

                            }