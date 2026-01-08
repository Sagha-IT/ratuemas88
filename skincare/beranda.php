<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("beranda"));
?>
<div style="display:none !important;" class="reminder-marquee"> <p class="microsoft marquee"> <?php echo $muateigo2[0].": ";
$querysql="select * from tbl_berita where jenis!='berita' order by dibuatsaat desc";
$isipengumuman="";
$hasil = queryuniverse($querysql);
$jml=queryuniverse($querysql,"num");
if (($hasil)&&($jml))
{while($tampilkanperkolomdata=mysqli_fetch_array($hasil))
{ $isipengumuman.='<span>'.$tampilkanperkolomdata["judul_berita"]."</span> - "; } echo substr($isipengumuman,0,-3);}
else
{echo $muateigo1[(count($muateigo1)-7)];}
?>
</p> </div> <!-- HOME -->
 <!-- CONTENT -->

<?php
 $muateigox2=@explode("||",muateigo("beranda"));
?>
 
<div class="content">


<div class="highlight">

<div style="min-height:459px !important;" class="container text-center">
<style type="text/css">
  .btnx {padding:5px 6px !important;height:auto !important;width:auto !important;line-height:15px !important;}
</style>


<script type="text/javascript">
var currentycatload="";
function reloadkolaknya(getnexcat="all") {
jQuery("#searchingboxes").val("");
jQuery("#fullmarketseach").hide("slow");jQuery("#fullmarketseach").html("");
if (getnexcat!="")
{ jQuery("#boxunited").html("<img src='<?php $lokasiweb; ?>loadingbarberblue.gif'/>");
  jQuery("#boxunited").load("<?php echo $lokasiweb ?>?docommand=SaGhafortheworld&variablex="+getnexcat);
jQuery("#boxunited").show("slow");jQuery("#boxcategorify").hide("slow");}
else
{jQuery("#boxunited").html("");jQuery("#boxunited").hide("slow");jQuery("#boxcategorify").show("slow");}
}
function recatkolak(catcall="") {
reloadkolaknya(catcall);
}
function loadsomemorenow(doitnow=""){
jQuery("#nexdatafornext"+doitnow).load("<?php echo $lokasiweb ?>?docommand=SaGhafortheworld2&nextchap="+doitnow);
}

</script>
<style type="text/css">
  #fullmarkets {display: inline-block;margin-left:7px !important;width: 100% !important;}
  .kolak {background:#fff;box-shadow:0 0 15px 0.5px rgba(10,143, 238, 0.3) !important;border-radius:10px !important;margin:9px 15px 19px 9px !important;padding-bottom:9px;display:inline-flex;position: relative !important;}
.kolak img { border-radius:10px 10px 0 0 !important; width:100% !important;}  
@media (min-width:601px){
  .kolak {width:30% !important;}
  .kolak * {font-size: 92% !important;}
  .kolak h2.title {font-size: 121% !important;}
.kolak div { width:100% !important;height:auto !important; }
.kolak img { height:189px !important; }  
}
@media (min-width:0px) and (max-width:600px){
  .kolak {width:40% !important;}
  .kolak * {font-size: 88% !important;}
  .kolak h2.title {font-size: 115% !important;}
.kolak div { width:100% !important;height:auto !important; }
 .kolak img { height:153px !important; } 
}
</style>



<script>
function opendetailsmarkets(dataids="")
{ if (dataids!="")
{ jQuery("#marketfocus").focus();
jQuery("#fullmarketseach").html('<div class="col-sm-4">'+"<img src='"+jQuery("#gambaran"+dataids).attr("src")+"' style='width:98.5%;height: auto;margin:0 1px 8px 0;' align='left'/></div>"+'<div class="col-sm-8"><div style="padding-top:9px !important;">'+jQuery("#fulldetailed"+dataids).html()+'<br/> <input type="button" value="<?php echo $muateigo1[(count($muateigo1)-8)]; ?>" style="" class="btn btn-warning btnx" onclick="opendetailsmarkets();"/></div></div><div class="col-sm-12">'+jQuery("#fulldetailed2"+dataids).html()+'<br/></div>'); jQuery("#fullmarketseach #speakfull"+dataids).attr("src","<?php $lokasiweb; ?>?docommand=loadusingGT&loadfrom="+dataids);jQuery("#fullmarketseach").show("slow");jQuery("#boxunited").hide("slow");
jQuery("#marketfocus").blur();
}
else
{jQuery("#fullmarketseach").hide("slow");jQuery("#boxunited").show("slow");jQuery("#fullmarketseach").html("");}
}
</script>

<script type="text/javascript">
  function cariindonganggotanya() {
jQuery.post('<?php echo $lokasiweb; ?>?docommand=SaGhafortheworld', jQuery('#mencariprodukku').serialize(), function(hasilnya){
jQuery("#marketfocus").focus();
if (hasilnya!="")
{  jQuery("#boxunited").html("<img src='<?php $lokasiweb; ?>loadingbarberblue.gif'/>");
  jQuery("#boxunited").html(hasilnya);
}
jQuery("#fullmarketseach").hide("slow");jQuery("#boxunited").show("slow");jQuery("#fullmarketseach").html("");
jQuery("#marketfocus").blur();
return false;
})
return false;
}
jQuery(document).ready(function(){
  reloadkolaknya();
})


</script>
<form id="mencariprodukku" name="mencariprodukku" style="width: 92vw !important;margin:0 auto !important;" onsubmit="return cariindonganggotanya(); return false;">
<?php
if (@count(@explode("Chrome",@$_SERVER['HTTP_USER_AGENT']))>1)
{ $agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco!="mobilep1")
{ ?>
<script src="<?php echo $lokasiweb; ?>speechRecognition.js"></script>
<button type="button" id="startaix" class="calactdanger" onclick="mulaiindong();" style="border:0;padding:8px !important;"><i title='Search Text By Voice' class='fas fa-microphone' style='cursor:pointer;'></i></button>
<?php }; }; ?>
<input type="text" placeholder="<?php echo @ucwords(@expimpd($muateigo2[(count($muateigo2)-1)],"_"," ")); ?>" value="" name="searchingboxes" id="searchingboxes" required style="width:54%;margin-right: 7px;">
 <button type="submit" class="calactdanger" style="border:0;padding:8px !important;"><i title='Search Text' class='fas fa-search' style='cursor:pointer;'></i></button>
<button type="button" class="calact" style="border:0;padding:8px !important;" onclick="reloadkolaknya();"><i title='Search Text' class='fas fa-recycle' style='cursor:pointer;'></i></button>
</form>
<br/><br/><div id="judulnofir"></div>


<input type="text" id="marketfocus" style="opacity: 0;position: absolute;z-index: -1;width: 1px;height: 1px;" readonly/>
<div id="fullmarketseach" style="display: none;text-align: left;" class="row"></div>
<div id="boxunited" style="min-height:450px !important;">

</div>
</div> <!-- CONTAINER -->


<div style="width:100%;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
