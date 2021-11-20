<style type="text/css">

    @media only screen and (max-width: 1280px){
        .pricing-box{width: 33.33%; padding-right: 7px;}
    
    }
    @media only screen and (max-width: 767px){
        .pricing-box{width: 50%;}
    }
    @media only screen and (max-width: 579px) {
        .pricing-box{width: 100%;}
        
    }
</style>
<div class="panel panel-info col-sm-12 col-xs-12">
   <br>
	<div class="breadcrumbs ace-save-state" id="breadcrumbs">
        <ul class="breadcrumb">
           <li>
                <i class="ace-icon fa fa-angle-double-right"></i>
                 <a href="#" class="search_all" > MBM Group </a>
            </li>
            <li>
                <a href="#" class="search_unit">All Units</a>
            </li>
        </ul>
    </div>

    <hr>
    <p class="search-title">Search results of  {{ $showTitle }}</p>
	<div class="row">
		<div class="col-sm-12">
			<button class="btn btn-xs btn-info pull-right" style="border-radius: 2px;" id="print_button" onclick="printMe({{ json_encode($showTitle) }})" data-tooltip="Print" data-tootip-location="top"><i class="fa fa-print bigger-120"></i></button>
		</div>
	</div>
    <div class="panel-body">
        <!-- <h4 class="center">MBM Group</h4> -->
        
    	<div class="row choice_2_div" id="choice_2_div" name="choice_2_div">
	        <div class="row" style="align-items: center;">
	        	@foreach($total_units as $unit)
					<div class="col-xs-6 col-sm-3 pricing-box">
						<div class="widget-box widget-color-green2 search_units_sc" data-unit_id="{{$unit->hr_unit_id}}" style="min-height: 160px;">
							<div class="widget-header">
									{{-- <h5 class="widget-title bigger lighter">{{$unit->hr_unit_short_name}}</h5> --}}
                                    <h5 class="widget-title smaller" title="{{ strlen($unit->hr_unit_name)>28?$unit->hr_unit_name:'' }}"> {{ strlen($unit->hr_unit_name)>28?substr($unit->hr_unit_name,0,28).'...':$unit->hr_unit_name  }} 
                                    </h5>
							</div>

							<div class="widget-body" <?php if($unit->total_sc[0]->total_sc != 0) echo "style=\"background-color: azure;\"";?>>
								<div class="widget-main">
									<div class="profile-info-row row-sum">
                                        <div class="profile-info-name" >Salescontract </div>

                                        <div class="profile-info-value">
                                            <span> {{$unit->total_sc[0]->total_sc}}</span>
                                        </div>
                                    </div>
                                    <div class="profile-info-row row-sum">
                                        <div class="profile-info-name">Total Value </div>

                                        <div class="profile-info-value">
                                            @if(!empty($unit->total_sc[0]->total_value))
                                                <span> {{$unit->total_sc[0]->total_value}}</span>
                                            @else
                                                <span> 0 </span>
                                            @endif
                                        </div>
                                    </div>
								</div>
							</div>
						</div>
					</div>
	        	@endforeach
			</div>
		</div>
	</div>
</div>
<div id="printOutputSection" style="display: none;"></div>

<script type="text/javascript">
	function printMe(title){
		var parse = '<?php echo json_encode($total_units); ?>';
		var data = JSON.parse(parse);
		// console.log(title, data);
		$.ajax({
			url: '{{url('commercial/query/print_all_units')}}',
			type: 'get',
			data: {
				title: title,
				data: data
			},
			success:function(res) {
				// console.log(res);
				$('#printOutputSection').html(res);
                var divToPrint=document.getElementById('printOutputSection');
                var newWin=window.open('','Print-Window');
                newWin.document.open();
                newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
                newWin.document.close();
                setTimeout(function(){newWin.close();},10);
			},
			error:function(res){

			}
		});
	}
</script>