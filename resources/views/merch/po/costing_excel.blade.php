
                                        <table>
                                            <tr>
                                                <td align="center" colspan="21"
                                                    style=" font-weight: bold; font-size:15px; border:1px solid black; background:#d9d9d9;"><h4>Po Costing</h4></td>
                                            </tr>
                                        
                                            <tr>
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px;border:1px solid black;">Internal Order No :</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($orderInfo->order_code)?$order->order_code:null) }}</td>
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Order Quantity :</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; text-align: left; border:1px solid black;">{{ (!empty($orderInfo->order_qty)?$order->order_qty:null) }}</td>
                                        
                                            </tr>
                                            <tr>
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Buyer :</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{$orderInfo->b_name??''}}</td>
                                        
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Unit</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;"> {{ $orderInfo->hr_unit_name??'' }} </td>
                                        
                                            </tr>
                                            <tr>
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Delivery Date</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->order_delivery_date??'' }}</td>
                                        
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Style No</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->stl_no??'' }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Season No</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->se_name??'' }}</td>
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Po No</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->po_no??'' }}</td>
                                            </tr>
                                        
                                            <tr>
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Po Qty</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px;  text-align: left; border:1px solid black;">{{ $orderInfo->po_qty??'' }}</td>
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Po Ex FTY</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->po_ex_fty??'' }}</td>
                                            </tr>
                                        
                                            <tr>
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Country Name</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->cnt_name??'' }}</td>
                                        
                                                <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Color</th>
                                                <td colspan="2"
                                                    style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $orderInfo->clr_name??'' }}</td>
                                            </tr>
                                        
                                        </table>
                                        <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
                                            <thead>
                                                <tr class="text-center active">

                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Main Category</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Item</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Item Description</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Supplier</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Article No/Item Code</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Color/Shade</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Size/Width</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Thread Brand</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Consumption</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra (%)</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">UoM</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Terms</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">FOB</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">L/C</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Frieght</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Unit Price</th>
                                                    <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Total Price</th>
                                                    <th  style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Order Cost</th>
                                                    <th  style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Style Cost</th>
                                                    <th  style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Req. Qty</th>
                                                    <th  style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Total Value</th>
                                                </tr>
                                                
                                            </thead>

                                            @foreach($itemCategory as $itemCat)
                                            <tbody>
                                                
                                                @php $totalOrdPrice = 0;
                                               
                                                @endphp
                                                @if(count($groupBom) > 0 && isset($groupBom[$itemCat->mcat_id]))
                                                  @foreach($groupBom[$itemCat->mcat_id] as $itemBom)
                                                    @php
                                                      $itemOrdUnitPrice = 0;
                                                      $itemPrice = $itemBom->precost_unit_price;

                                                    @endphp
                                                    @if(isset($orderCosting[$itemBom->ord_bom_id]) && ($orderCosting[$itemBom->ord_bom_id]->mr_cat_item_id == $itemBom->mr_cat_item_id))
                                                      @php
                                                        $itemOrdUnitPrice = $orderCosting[$itemBom->ord_bom_id]->precost_unit_price??0;
                                                      @endphp
                                                    @endif

                                                    @php
                                                        
                                                          $totalOrdPrice += $itemOrdUnitPrice;
                                                    @endphp

                                                  <tr>
                                                      <td>{{ $itemCat->mcat_name }}</td>
                                                      
                                                      <td>
                                                          
                                                          {{ $getItem[$itemBom->mr_cat_item_id]->item_name??'' }}
                                                      </td>
                                                      <td>
                                                          {{ $itemBom->item_description }}
                                                      </td>
                                                      <td> {{ $getSupplier[$itemBom->mr_supplier_sup_id]->sup_name??'' }} </td>
                                                      <td> {{ $getArticle[$itemBom->mr_article_id]->art_name??'' }} </td>
                                                      <td> {{ $getColor[$itemBom->clr_id]->clr_name??'' }} </td>
                                                      <td> {{ $itemBom->size }} </td>
                                                      <td> {{ $itemBom->thread_brand }} </td>
                                                      
                                                      
                                                      <td>{{ $itemBom->consumption }}</td>
                                                      <td>{{ $itemBom->extra_percent }}</td>
                                                      <td> {{ $itemBom->uom }} </td>
                                                      <td>{{ $itemBom->bom_term }}</td>
                                                      <td>
                                                          {{ $itemBom->precost_fob??'0' }}
                                                      </td>
                                                      <td>
                                                          {{ $itemBom->precost_lc??'0' }}
                                                      </td>
                                                      <td>
                                                          {{ $itemBom->precost_freight??'0' }}
                                                      </td>
                                                      <td>
                                                          {{ $itemPrice??'0' }}
                                                      </td>
                                                      <td>
                                                        total price
                                                      </td>


                                                      <td>
                                                        
                                                          {{ number_format((float)$itemOrdUnitPrice, 6, '.', '') }}
                                                        
                                                      </td>
                                                      <td >
                                                          
                                                              {{ number_format((float)$itemBom->style_cost, 6, '.', '') }}
                                                          
                                                      </td>
                                                      <td>
                                                        <p id="perqty-{{ $itemBom->mcat_id}}_{{ $itemBom->mr_cat_item_id }}{{ $itemBom->sl }}" class="text-right fwb totalperqty">0</p>
                                                      </td>
                                                      <td>
                                                        <p id="pervalue-{{ $itemBom->mcat_id}}_{{ $itemBom->mr_cat_item_id }}{{ $itemBom->sl }}" class="text-right fwb totalpervalue">0</p>
                                                      </td>
                                                  </tr>
                                                  @endforeach
                                                  <tr class="table-default">
                                                    <td colspan="16"></td>
                                                    <td>
                                                      <p id="totalcosting-{{ $itemBom->mcat_id}}" class="text-right fwb categoryPrice {{ $itemCat->mcat_name }}">0</p>
                                                    </td>
                                                    <td class="table-warning">
                                                      <p class="text-right fwb">
                                                        {{ number_format((float)$totalOrdPrice, 6, '.', '') }}
                                                        {{ number_format((float)$itemBom->order_cost, 6, '.', '') }}
                                                      </p>
                                                    </td>
                                                    <td colspan="2"></td>
                                                  </tr>


                                                @endif

                                            </tbody>
                                            @endforeach
                                            <tbody>
                                              <tr class="table-default">
                                                  <td colspan="16"><h5 class="capilize">Total Sewing and Finishing Accessories Price</h5></td>
                                                  <td>
                                                    <p id="tsewing-finishing" class="text-right fwb">0</p>
                                                  </td>
                                                  <td></td>
                                                  <td colspan="2"></td>
                                              </tr>

                                              @foreach($specialOperation as $spo)
                                              <tr class="table-default">
                                                <td colspan="5"><p class="capilize">{{ $spo->opr_name }}</p></td>
                                                <td> 1 </td>
                                                <td> 0 </td>
                                                <td>
                                                  <select name="spuom[]" id="spuom-{{ $spo->id }}" class="form-control" >
                                                    @foreach($uom as $key => $um)
                                                      <option value="{{ $um }}" @if($um == $spo->uom) selected @endif>{{ $um }}</option>
                                                    @endforeach
                                                  </select>
                                                </td>
                                                <td colspan="4"></td>

                                                <td>
                                                  <input type="text" step="any" min="0" name="spunitprice[]" id="spunitprice-{{ $spo->id }}" class="form-control sp_price spunitprice action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="{{ $spo->unit_price??'0' }}">
                                                  <input type="hidden" name="op_id[]" value="{{ $spo->id }}">
                                                  <input type="hidden" name="opr_type[]" value="{{ $spo->opr_type }}">
                                                  <input type="hidden" name="mr_operation_opr_id[]" value="{{ $spo->mr_operation_opr_id }}">
                                                </td>
                                                <td>
                                                  <p id="sp-{{ $spo->id }}" class="text-right fwb categoryPrice sp_per_price">{{ number_format((float)($spo->unit_price??'0'), 6,'.','') }}</p>

                                                </td>
                                                <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)(isset($ordSPOperation[$spo->id])?($ordSPOperation[$spo->id]->unit_price):'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                <td colspan="2"></td>
                                              </tr>
                                              @endforeach
                                              <tr class="table-default">
                                                <td colspan="8"><p class="capilize">Testing Cost</p></td>
                                                <td> 1 </td>
                                                <td> 0 </td>
                                                <td>Piece</td>
                                                <td colspan="4"></td>
                                                <td>
                                                  {{ $otherCosting->testing_cost??'0' }}
                                                </td>
                                                <td>
                                                  <p id="testing-cost" class="text-right fwb categoryPrice sp_per_price">{{ number_format((float)($otherCosting->testing_cost??'0'), 6,'.','') }}</p>

                                                </td>
                                                <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)($ordOthCosting->testing_cost??'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                <td colspan="2"></td>
                                              </tr>
                                              <tr class="table-default">
                                                <td colspan="8"><p class="capilize">CM</p></td>
                                                <td> 1 </td>
                                                <td> 0 </td>
                                                <td>Piece</td>
                                                <td colspan="4"></td>
                                                <td>
                                                  {{ $otherCosting->cm??'0' }}
                                                </td>
                                                <td>
                                                  <p id="cm-cost" class="text-right fwb categoryPrice sp_per_price">{{ number_format((float)($otherCosting->cm??'0'), 6,'.','') }}</p>

                                                </td>
                                                <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)($ordOthCosting->cm??'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                <td colspan="2"></td>
                                              </tr>
                                              <tr class="table-default">
                                                <td colspan="11"><p class="capilize">Commercial Cost</p></td>
                                                <td colspan="4"></td>
                                                <td>
                                                  {{ $otherCosting->commercial_cost??'0' }}
                                                </td>
                                                <td>
                                                  <p id="commercial-cost" class="text-right fwb categoryPrice sp_per_price">{{ number_format((float)($otherCosting->commercial_cost??'0'), 6,'.','') }}</p>

                                                </td>
                                                <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)($ordOthCosting->commercial_cost??'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                <td colspan="2"></td>
                                              </tr>
                                              <tr class="table-default">
                                                  <td colspan="16"><h5 class="capilize">Net FOB</h5></td>
                                                  <td>
                                                    <p id="net-fob" class="text-right fwb">0</p>
                                                    <input type="hidden" id="net_fob" name="net_fob" value="0">
                                                  </td>
                                                  <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)($ordOthCosting->net_fob??'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                  <td colspan="2"></td>
                                              </tr>
                                              <tr class="table-default">
                                                <td colspan="8"><h5 class="capilize">Buyer FOB</h5></td>
                                                <td>
                                                  {{ $otherCosting->buyer_comission_percent??'0' }}
                                                </td>
                                                <td>%</td>
                                                <td></td>
                                                <td colspan="4"></td>
                                                <td>
                                                  <input type="text" step="any" min="0" id="buyer-commission-unitprice" class="form-control buyer-commission-unitprice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="0" readonly>
                                                  <input type="hidden" name="buyer_fob" value="0" id="buyer_fob">
                                                </td>
                                                <td>
                                                  <p id="buyer-fob" class="text-right fwb totalpercost">0</p>

                                                </td>
                                                <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)($ordOthCosting->buyer_fob ??'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                <td colspan="2"></td>
                                              </tr>
                                              <tr class="table-default">
                                                <td colspan="8"><h5 class="capilize">Agent FOB</h5></td>
                                                <td>
                                                  {{ $otherCosting->agent_comission_percent??'0' }}
                                                </td>
                                                <td>%</td>
                                                <td></td>
                                                <td colspan="4"></td>
                                                <td>
                                                  <input type="text" step="any" min="0" id="agent-commission-unitprice" class="form-control agent-commission-unitprice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="0" readonly>

                                                  <input type="hidden" step="any" min="0" name="agent_fob" id="agent_fob" class="form-control agent-commission-unitprice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="0">
                                                </td>
                                                <td>
                                                  <p id="agent-fob" class="text-right fwb totalpercost">0</p>

                                                </td>
                                                <td class="table-warning">
                                                  <p class="text-right fwb">
                                                    {{ number_format((float)($ordOthCosting->agent_fob??'0'), 6,'.','') }}
                                                  </p>
                                                </td>
                                                <td colspan="2"></td>
                                              </tr>

                                              <tr class="table-default">
                                                  <td colspan="16" class="tsticky-bottom"><h5 class="capilize ">Total FOB</h5></td>
                                                  <td class="tsticky-bottom">
                                                    <p id="totalfob" class="text-right fwb ">0</p>
                                                  </td>
                                                  <td class="tsticky-bottom table-warning">
                                                    <p class="text-right fwb">
                                                      {{ number_format((float)($ordOthCosting->agent_fob??'0'), 6,'.','') }}
                                                    </p>
                                                  </td>
                                                  <td colspan="2" class="tsticky-bottom"></td>
                                              </tr>
                                            </tbody>

                                        </table>

                                    