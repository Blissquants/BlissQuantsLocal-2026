
<?php
 include 'newsticker_read.php';
  date_default_timezone_set('Asia/Kolkata');
  $day=date('D');
  $current_date = date('H:i');
 //   echo $day;
?>
<div class="first">
                            <?php
                            
                            ?>
  <!--     <dl id="ticker-1" >
        <dt><?php echo $date.'-'.date('Y').' '.$time.' IST'; ?></dt>
                                     <dd><span class="dd1">Sensex: </span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat'   || $day == 'Sun')echo "color:grey"?><?php if($sensex_change<0)echo "color:#ff0000"?><?php if($sensex_change >0)echo "color:#07DA0F"?>"><?php echo $sensex."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(".$sensex_change."&nbsp;"; ?></span></dd>
                                        <dd><span class="dd1">Nifty: </span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($nifty_change<0)echo "color:#ff0000"?><?php if($nifty_change >0)echo "color:#07DA0F"?>"><?php echo $nifty1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(".$nifty_change."&nbsp;"; ?></span></dd>
                                        <dd><span class="dd1">Bank Nifty: </span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($banknifty_change<0)echo "color:#ff0000"?><?php if($banknifty_change >0)echo "color:#07DA0F"?>"><?php echo $banknifty."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$banknifty_change."&nbsp;"; ?></span></dd>
                                        <dd><span class="dd1">India VIX:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($indiavix_change<0)echo "color:#ff0000"?><?php if($indiavix_change >0)echo "color:#07DA0F"?>"><?php echo $indiavix."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$indiavix_change."&nbsp;"; ?></span></dd>
                                        <dd><span class="dd1">Nifty Energy:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftyenery_change<0)echo "color:#ff0000"?><?php if($niftyenery_change >0)echo "color:#07DA0F"?>"><?php echo $niftyenery."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftyenery_change."&nbsp;"; ?></span></dd>           
                                        <dd><span class="dd1">Nifty FMCG:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftyfmcg_change<0)echo "color:#ff0000"?><?php if($niftyfmcg_change >0)echo "color:#07DA0F"?>"><?php echo $niftyfmcg."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftyfmcg_change."&nbsp;"; ?></span></dd>           
                                        <dd><span class="dd1">Nifty IT:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftyit_change<0)echo "color:#ff0000"?><?php if($niftyit_change >0)echo "color:#07DA0F"?>"><?php echo $niftyit."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftyit_change."&nbsp;"; ?></span></dd>           
                                         <dd><span class="dd1">Nifty INFRA:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftyinfra_change<0)echo "color:#ff0000"?><?php if($niftyinfra_change >0)echo "color:#07DA0F"?>"><?php echo $niftyinfra."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftyinfra_change."&nbsp;"; ?></span></dd>           
                                          <dd><span class="dd1">Nifty MNC:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftymnc_change<0)echo "color:#ff0000"?><?php if($niftymnc_change >0)echo "color:#07DA0F"?>"><?php echo $niftymnc."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftymnc_change."&nbsp;"; ?></span></dd>           
                                           <dd><span class="dd1">Nifty PSU BANK:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftypsubank_change<0)echo "color:#ff0000"?><?php if($niftypsubank_change >0)echo "color:#07DA0F"?>"><?php echo $niftypsubank."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftypsubank_change."&nbsp;"; ?></span></dd>           
                                            <dd><span class="dd1">Nifty PHARMA:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftypharma_change<0)echo "color:#ff0000"?><?php if($niftypharma_change >0)echo "color:#07DA0F"?>"><?php echo $niftypharma."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftypharma_change."&nbsp;"; ?></span></dd>           
                                             <dd><span class="dd1">Nifty Realty:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftyrealty_change<0)echo "color:#ff0000"?><?php if($niftyrealty_change >0)echo "color:#07DA0F"?>"><?php echo $niftyrealty."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftyrealty_change."&nbsp;"; ?></span></dd>           
                                              <dd><span class="dd1">Nifty MIDCAP50:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($niftymidcap100_change<0)echo "color:#ff0000"?><?php if($niftymidcap100_change >0)echo "color:#07DA0F"?>"><?php echo $niftymidcap100."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (".$niftymidcap100_change."&nbsp;"; ?></span></dd>           
                  <!--  <dd><span class="dd1">Life time high:</span><?php echo $lifetimehigh; ?></dd>
                                                     <dd><span class="dd1">Life time low:  </span><?php echo $lifetimelow; ?></dd>
                                                      
                                                      
                                 
                                </dl>-->
			</div>
			<div>
                            <dl id="ticker-2">
                                <dd><span class="dd1">Gainers (≥+5%):</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?> color:#07DA0F"><?php echo $uppercircuit; ?></span></dd>
                              <dd><span class="dd1">Losers (≤-5%):</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?> color:#ff0000"><?php echo $lowercircuit; ?></span></dd>
                             <!-- <dd><span class="dd1">52 week High:  </span><span style="color:#07DA0F"><?php echo $wkhigh1; ?></span></dd>
                                                         <dd><span class="dd1">52 week low:  </span><span style="color:#ff0000"><?php echo $wklow1; ?></span></dd>-->
                                  <dd><span class="dd1">Security in ban period: </span><?php echo $securityban; ?></dd>
                                                        <dd><span class="dd1">Company result: </span><?php echo $company; ?></dd>
                                                        <dd><span class="dd1">Economic event:</span><?php echo $event; ?> </dd>       
                                                        <dt><?php echo $datetime; ?></dt>	
				</dl>
				<!--<dl id="ticker-2">
					<dt class="dt1">Analytics is knowledge is power.</dt>
                                        <dd><span class="dd">BlissQuants</span>analyzes financial data.</dd>

					<dt class="dt1">Without data, you’re just another person with an opinion.</dt>
						<dd><span class="dd">BlissQuants data</span>provides information and data.</dd>
	
					<dt class="dt1">Data is the new science.</dt>
						<dd><span class="dd">BlissQuants products </span>are scientific approach to find the solution. </dd>
                                        <dt class="dt1">Only data is meaningless, unless you apply it.</dt>
						<dd><span class="dd">BlissQuants Services </span>provide systems and processes to trade confidently. </dd>
				</dl> -->
			</div>