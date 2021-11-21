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
                 MBM Group 
            </li>
        </ul>
    </div>

    <hr>
    {{-- <p class="search-title">Search results of Salecontract</p> --}}
    <div class="panel-body">
        <!-- <h4 class="center">MBM Group</h4> -->
        
    	<div class="row choice_2_div" id="choice_2_div" name="choice_2_div">
	        <div class="row" style="align-items: center;">
				<div class="col-xs-6 col-sm-4 pricing-box">
					<div class="widget-box widget-color-green2 search_unit" style="min-height: 160px;">
						<div class="widget-header">
								<h5 class="widget-title bigger lighter">Total Unit</h5>
						</div>

						<div class="widget-body">
							<div class="widget-main center">
								<span class="infobox-data-number" style="margin: 25px;font-size: 44px;"> {{$total_unit}}</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xs-6 col-sm-4 pricing-box">
					<div class="widget-box widget-color-green2 search_buyer" style="min-height: 160px;">
						<div class="widget-header">
								<h5 class="widget-title bigger lighter">Total Buyer</h5>
						</div>

						<div class="widget-body">
							<div class="widget-main center">
								<span class="infobox-data-number" style="margin: 25px;font-size: 44px;"> {{$total_buyer}}</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>