<div class="panel panel-info">
            <div class="panel-body" style="overflow: auto">
                @if(isset($deliverables[0]))
                <table>
                    <tbody>
                        <tr>
                            @foreach($deliverables as $key => $deliverable)
                            @php
                            $months = listOfMonthsBetweenDates(date('Y-m-d', strtotime($deliverable->start_at)), date('Y-m-d', strtotime($deliverable->end_at)));$width = count($months)*100;
                            $width = ($width < 500 ? 500 : $width)
                            @endphp
                            <td style="width: {{ $width }}px;padding: 10px;vertical-align: top !important">
                                <table class="table table-bordered">
                                    <tr>
                                        <td colspan="{{ count($months) }}" class="text-center pb-0" style="">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h5 class="mt-2 text-dark"><strong>{{ $deliverable->name }}</strong></h5>
                                                    <h6>{{ date('D M jS, y', strtotime($deliverable->start_at)) }} - {{ date('D M jS, y', strtotime($deliverable->end_at)) }}</h6>
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                 <div class="row">
                                                    <div class="col-md-6" style="height:  75px;border-right: 2px solid #ccc !important">

                                                    </div>
                                                </div> 
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    @if(isset($months[0]))
                                    @foreach($months as $month)
                                    <td class="text-center" style="white-space:nowrap !important;width: 80px">
                                        <strong>{{ date("M 'y", strtotime($month)) }}</strong>
                                    </td>
                                    @endforeach
                                    @endif
                                </tr>

                                @if($deliverable->subDeliverables->count() > 0)
                                @foreach($deliverable->subDeliverables as $subDeliverable)
                                <tr>
                                    <td colspan="{{ count($months) }}">
                                        <h6 class="text-center"><strong>{{ $subDeliverable->name }}</strong></h6>
                                        <h6 class="text-center">{{ date('D M jS, y', strtotime($subDeliverable->start_at)) }} - {{ date('D M jS, y', strtotime($subDeliverable->end_at)) }}</h6>
                                        <div class="progress" style="height: 0.75rem !important;">
                                          <div class="progress-bar" style="width:{{ $subDeliverable->status_at }}%">{{ $subDeliverable->status_at }}%</div>
                                      </div>
                                  </td>
                              </tr>
                              @endforeach
                              @endif
                          </table>
                      </td>
                      @endforeach
                  </tr>
              </tbody>
          </table>
          @endif
      </div>
  </div>