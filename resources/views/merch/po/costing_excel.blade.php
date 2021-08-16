
                                        <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
                                            <thead>
                                                <tr class="text-center active">

                                                    <th  class="vertical-align">Item Description</th>
                                                    <th  class="vertical-align">Color</th>
                                                    <th  class="vertical-align">Size / Width</th>
                                                    <th  class="vertical-align">Supplier</th>
                                                    <th  class="vertical-align">Article</th>

                                                    
                                                    <th  class="vertical-align p-1" >Consum- ption</th>
                                                    <th  class="vertical-align">Extra (%)</th>
                                                    <th  class="vertical-align">UOM</th>

                                                    <th  class="vertical-align">Terms</th>
                                                    <th  class="vertical-align">FOB</th>
                                                    <th  class="vertical-align">L/C</th>
                                                    <th  class="vertical-align">Freight</th>
                                                    <th  class="vertical-align">Unit Price</th>
                                                    <th  class="vertical-align">Total Price</th>
                                                    <th  class="vertical-align">Order Cost</th>
                                                    <th  class="vertical-align">Style Cost</th>
                                                    <th  class="vertical-align">Req. Qty</th>
                                                    <th  class="vertical-align">Total Value</th>
                                                </tr>
                                            </thead>

                                            @foreach($itemCategory as $itemCat)
                                            <tbody>
                                                <tr class="table-active">
                                                    <td colspan="18"><h5 class="capilize">{{ $itemCat->mcat_name }}</h5></td>
                                                </tr>
                                                @php $totalOrdPrice = 0;
                                               
                                                @endphp
                                                @if(count($groupBom) > 0 && isset($groupBom[$itemCat->mcat_id]))
                                                  @foreach($groupBom[$itemCat->mcat_id] as $itemBom)
                                                    @php
                                                      $itemOrdUnitPrice = 0;
                                                      $itemPrice = $itemBom->precost_unit_price;

                                                      $stylePrice = $itemBom->style_unit_price;*/
                                                    @endphp
                                                    @if(isset($orderCosting[$itemBom->ord_bom_id]) && ($orderCosting[$itemBom->ord_bom_id]->mr_cat_item_id == $itemBom->mr_cat_item_id))
                                                      @php
                                                        $itemOrdUnitPrice = $orderCosting[$itemBom->ord_bom_id]->precost_unit_price??0;
                                                      @endphp
                                                    @endif

                                                    @php
                                                       
                                                          $totalOrdPrice += $itemOrdUnitPrice;
                                                    @endphp

                                                  <tr id="itemRow-{{ $itemBom->mcat_id}}_{{ $itemBom->mr_cat_item_id }}{{ $itemBom->sl }}">
                                                      <td>
                                                          
                                                          {{ $getItem[$itemBom->mr_cat_item_id]->item_name??'' }}
                                                          
                                                          <br>
                                                          {{ $itemBom->item_description }}
                                                      </td>
                                                      <td> {{ $getColor[$itemBom->clr_id]->clr_name??'' }} </td>
                                                      <td> {{ $itemBom->size }} </td>
                                                      <td> {{ $getSupplier[$itemBom->mr_supplier_sup_id]->sup_name??'' }} </td>
                                                      <td> {{ $getArticle[$itemBom->mr_article_id]->art_name??'' }} </td>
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
                                                        <p id="percosting-{{ $itemBom->mcat_id}}_{{ $itemBom->mr_cat_item_id }}{{ $itemBom->sl }}" class="text-right fwb totalpercost">0</p>
                                                        <input type="hidden" step="any" min="0" name="pertotal[]" id="pertotal-{{ $itemBom->mcat_id}}_{{ $itemBom->mr_cat_item_id }}{{ $itemBom->sl }}" data-catid="{{ $itemBom->mcat_id}}" class="form-control pertotalcosting catTotalCost-{{ $itemBom->mcat_id}}" autocomplete="off" value="0">
                                                      </td>


                                                      <td class="table-warning">
                                                        <p class="text-right fwb">
                                                          {{ number_format((float)$itemOrdUnitPrice, 6, '.', '') }}
                                                        </p>
                                                      </td>
                                                      <td >
                                                          <p class="text-right fwb">
                                                              {{ number_format((float)$itemBom->style_cost, 6, '.', '') }}
                                                          </p>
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
                                                    <td colspan="13"><h5 class="capilize">Total {{ $itemCat->mcat_name }} Price</h5></td>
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
                                                  <td colspan="13"><h5 class="capilize">Total Sewing and Finishing Accessories Price</h5></td>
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
                                                <td colspan="5"><p class="capilize">Testing Cost</p></td>
                                                <td> 1 </td>
                                                <td> 0 </td>
                                                <td>Piece</td>
                                                <td colspan="4"></td>
                                                <td>
                                                  <input type="text" step="any" min="0" name="testing_cost" id="tcunitprice" class="form-control sp_price tcunitprice action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="{{ $otherCosting->testing_cost??'0' }}">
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
                                                <td colspan="5"><p class="capilize">CM</p></td>
                                                <td> 1 </td>
                                                <td> 0 </td>
                                                <td>Piece</td>
                                                <td colspan="4"></td>
                                                <td>
                                                  <input type="text" step="any" min="0" name="cm" id="cmunitprice" class="form-control sp_price cmunitprice action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="{{ $otherCosting->cm??'0' }}">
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
                                                <td colspan="8"><p class="capilize">Commercial Cost</p></td>
                                                <td colspan="4"></td>
                                                <td>
                                                  <input type="text" step="any" min="0" name="commercial_cost" id="commercialunitprice" class="form-control sp_price commercialunitprice action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="{{ $otherCosting->commercial_cost??'0' }}">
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
                                                  <td colspan="13"><h5 class="capilize">Net FOB</h5></td>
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
                                                <td colspan="5"><h5 class="capilize">Buyer FOB</h5></td>
                                                <td>
                                                  <input type="text" step="any" min="0" name="buyer_comission_percent" id="buyer-commission-percent" class="form-control commission buyer-commission-percent" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="{{ $otherCosting->buyer_comission_percent??'0' }}">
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
                                                <td colspan="5"><h5 class="capilize">Agent FOB</h5></td>
                                                <td>
                                                  <input type="text" step="any" min="0" name="agent_comission_percent" id="agent-commission-percent" class="form-control commission agent-commission-percent" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"  value="{{ $otherCosting->agent_comission_percent??'0' }}">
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
                                                  <td colspan="13" class="tsticky-bottom"><h5 class="capilize ">Total FOB</h5></td>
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

                                    