<?php
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);

$loadnamanya="";
if (!empty($_REQUEST["lihat"]))
{
$cekid=$_REQUEST["lihat"];

$muatgambar="box/photoexp/".@lihatisikolomtertentu("data_pioneerweb","username",@$cekid,"dataidutama_pioneer").".jpg";
  if (file_exists($muatgambar))
    {$muatgambar=$lokasiweb.$muatgambar;}
  else
    { $muatgambar="box/photoexp/".@$cekid.".jpg";
      if (($muatgambar!="")&&(file_exists($muatgambar)))
      {$muatgambar=$lokasiweb.$muatgambar;}
      else
      {$muatgambar=$lokasiweb."box/nonewsimage.jpg";}
    }
$loadnamanya=@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$cekid,"nama_lengkap_pioneer");
$ceklvlakuns=@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$cekid,"level_akun");
}
else
{ ?> <script>
jQuery(document).ready(function() {
//window.location.href='<?php echo $lokasiweb; ?>';
})
</script>
  <?php };
$muateigoxrank=@explode("||",muateigo("about"));
   ?>
<style type="text/css">
  input[type="range"] {
    width: auto !important;
  --s: 50px; /* control the size*/
  
  --_c: #7b7b7b 50%,#fff220 0;
  height: var(--s);
  aspect-ratio: attr(max type(<integer>));
  padding-inline: calc(var(--s)/4);
  box-sizing: border-box;
  mask: 
    url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><path d='M50 5 L79 95 L2 40 L98 40 L21 95 Z'/></svg>") 0/var(--s),
    conic-gradient(#000 0 0) exclude,
    conic-gradient(#000 0 0) no-clip;
  appearance: none;
  cursor: pointer;
}
input[type="range" i]::-webkit-slider-thumb{
  width: 1px;
  border-image: 
    conic-gradient(at calc(50% + var(--s)/4),var(--_c))
    fill 0//var(--s) calc(10*var(--s));
  appearance: none;
}
input[type="range"]::-moz-range-thumb {
  width: 1px;
  border-image: 
    conic-gradient(at calc(50% + var(--s)/4),var(--_c))
    fill 0//var(--s) calc(10*var(--s));
  appearance: none;
}
input[type="range"]:focus-visible {
  outline: 2px solid #000;
}

@supports not (d:attr(d type(*))) {
  input[type="range"] {
    aspect-ratio: 5; 
  }
}
</style>

<div class="overlay home medium-size"> <div class="bg bg-services" data-stellar-background-ratio="0.5"></div>
<div class="container vmiddle"> <div class="row text-center"> <h1 class="judulberanimasiwhite"><?php echo $muateigo1[11]; ?></h1> </div> </div> </div> <!-- /.home -->

<section class="elementor-section elementor-top-section elementor-element elementor-element-baa22c3 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="baa22c3" data-element_type="section">
<div class="elementor-container elementor-column-gap-wider">
<div style="width: 100% !important;" class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-8d406a2" data-id="8d406a2" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-1ef7bc0 the7-e-tabs-nav-justify-fullwidth the7-e-tabs-view-horizontal icon-align-left elementor-widget elementor-widget-the7-tabs" data-id="1ef7bc0" data-element_type="widget" data-settings="{&quot;accordion_breakpoint&quot;:&quot;tablet&quot;}" data-widget_type="the7-tabs.default">
<div class="elementor-widget-container" style="width: 98vw !important;padding:45px 20px !important;min-height:100px;<?php echo @$overvalue1; ?>">

<?php 
if ($loadnamanya=="")
{ ?>
<script type="text/javascript">
  function cariindonganggotanya() {
jQuery.post('<?php echo $lokasiweb; ?>?docommand=dicaridicari', jQuery('#mencariprodukku').serialize(), function(hasilnya){
jQuery("#hasilemangkibao").html(hasilnya);
return false;
})
return false;
}
</script>
<form id="mencariprodukku" name="mencariprodukku" style="width: 92vw !important;margin:0 auto !important;" onsubmit="return cariindonganggotanya(); return false;">
<?php
if (@count(@explode("Chrome",@$_SERVER['HTTP_USER_AGENT']))>1)
{ $agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if (((((count($agenrahasiasaghaitx)<2)&&(count($agenrahasiasaghaitx2)<2))&&(@$_REQUEST["launchfor"]==""))||((@$_REQUEST["launchfor"]!="")||(@$_REQUEST["launchfor"]=="mobile")))||((count($agenrahasiasaghaitxiphone)>1)&&(count($agenrahasiasaghaitx2iphone)>1)))
{ ?>
<script src="<?php echo $lokasiweb; ?>speechRecognition.js"></script>
<button type="button" id="startaix" class="calactdanger" onclick="mulaiindong();" style="border:0;padding:8px !important;"><i title='Search Text By Voice' class='fas fa-microphone' style='cursor:pointer;'></i></button>
<?php }; }; ?>
<input type="text" placeholder="<?php echo $muateigo1[26]; ?> <?php echo @ucwords(@expimpd($muateigoform[2],"_"," ")); ?> / <?php echo @ucwords(@expimpd($muateigoform[4],"_"," ")); ?> / <?php echo @ucwords(@expimpd($muateigoform[6],"_"," ")); ?>" value="" name="searchingboxes" id="searchingboxes" required style="width:70%;margin-right: 7px;">
 <button type="submit" class="calactdanger" style="border:0;padding:8px !important;"><i title='Search Text' class='fas fa-search' style='cursor:pointer;'></i></button>

</form>
<br/><br/><div id="judulnofir"></div>

 <?php  echo "<div id='hasilemangkibao' style='width:100%;min-height:100px;text-align:center;margin-top:8px;'></div>";  }
else
  { $tabletarget="data_pioneerweb"; $loadfromiddata=$cekid;

    $PNG_WEB_DIR = 'loadqr/';
    $PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR."../loadqr/".'tempfordown'.DIRECTORY_SEPARATOR;
    //html PNG location prefix
    

    include $PNG_WEB_DIR."qrlib.php";    
    
    //ofcourse we need rights to create temp dir
    if (!@file_exists($PNG_TEMP_DIR))
        {@mkdir($PNG_TEMP_DIR);}

$getidnya=@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$_REQUEST["lihat"],"username");
$tujuannama=md5(md5($getidnya).md5("darilistanggota"));
    $filename = $PNG_TEMP_DIR.$tujuannama.'.png';
if (file_exists($filename))
{@unlink($filename);}

    $errorCorrectionLevel = 'H';
    $matrixPointSize = 5;//maksimal 10

       $printout=" Klik ".$lokasiweb."?".(@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":"")."page=anggota&lihat=".$getidnya;
        QRcode::png($printout, $filename, $errorCorrectionLevel, $matrixPointSize, 2);    

   ?>

<div class="contentboxsforall" style="width:100%;min-height: 100px;margin-top: 55px !important;display: block !important;">
<div class="blocklist">
<table class="forformdata" cellpadding="0" cellspacing="0">
<tr><td>
<img src="<?php echo $muatgambar; ?>" decoding="async" style="width: 100% !important;height: auto;margin: 0 auto;"/>
</td></tr>
<tr><td style="height: auto !important;">
<?php
$source1indo="dataidutama_pioneer||status_akun||username||password_untuk_login||nama_lengkap||gender||email||nomor_telpon||alamat_domisili||nomor_rt_/_rw||nomor_rw||alamat_kelurahan_domisili||alamat_kecamatan_domisili||alamat_kota_domisili||kode_pos_domisili||Provinsi||level_akun||dibuatsaat";
$iloopform=0; $formsource=@explode("||",@$source1); $formsource2=@$muateigoform; $sourceukuran=@explode("||",@$sourceukuran1); $setformdisp="";
if ($formsource!="")
{ for ($iloopform=4;$iloopform<5;$iloopform++)
{
$datalevelup=@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"level_akun");
?>
<br/>
<?php
if ($formsource[$iloopform]=="id_wallet")
{
 }
 else
  { ?>
<b ><?php echo @ucwords(@expimpd($formsource2[$iloopform],"_"," ")); ?></b><?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?><br/>
  <?php }

?>

<?php
}
}
?>
</td></tr>
<tr><td><a href="<?php echo $lokasiweb."loadqr/downqr.php?dinasty=".$tujuannama; ?>" class="calactdanger" style="text-align: center !important;padding:2px 4px !important;">Download QR Member</a></td></tr>

</table>
</div>
<div class="blocklistbig">
<table class="forformdata" cellpadding="0" cellspacing="0" style="border:0 !important;margin-top: -23px !important;">

<?php
$iloopform=0; $formsource=@explode("||",@$source1); $formsource2=@$muateigoform; $sourceukuran=@explode("||",@$sourceukuran1); $setformdisp="";
$iloopformend=@intval(@count($formsource))-2;
if ($formsource!="")
{ for ($iloopform=5;$iloopform<6;$iloopform++)
{
if ($formsource[$iloopform]=="email_pioneer")
{continue;}

$datalevelup=@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"level_akun");
?>
<tr><td>
<?php
if (($formsource[$iloopform]=="id_wallet")||($formsource[$iloopform]=="alamat_rw_domisili"))
{
 }
 else
  { ?>
<br/>
<b ><?php echo @ucwords(@expimpd($formsource2[$iloopform],"_"," ")).($formsource[$iloopform]==="alamat_rt_domisili"?" / ".@ucwords(@expimpd($formsource2[($iloopform+1)],"_"," ")):""); ?></b> <br/><?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]).($formsource[$iloopform]==="alamat_rt_domisili"?" / ".@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"alamat_rw_domisili"):""); ?>
  <?php }

?>
</td></tr>
<?php
}

for ($iloopform=13;$iloopform<14;$iloopform++)
{
?>
<tr><td>
<?php
$datalevelup=@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"level_akun");
?>
<br/>
<?php
if ($formsource[$iloopform]=="id_wallet")
{
 }
 else
  { ?>
<b ><?php echo @ucwords(@expimpd($formsource2[$iloopform],"_"," ")); ?></b><br/><?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?><br/>
  <?php }

?>
</td></tr>
<?php
}

}
?>
<tr><td><br/><b><?php echo $muateigo1[27]; ?></b><br/><?php echo $resident2[@$datalevelup]; ?></td></tr>
</table>
</div>
</div>
<?php if (@$datalevelup=="vendor") { ?>
<br/>
<h2 class="elementor-heading-title elementor-size-default" style="text-align: center;width: 97% !important;margin:36px 0 27px 0 !important;"><?php echo $muateigo1[28]; ?></h2>
<br/><br/>

<style>
.saghacordion{ -webkit-transition:all .5s ease-in-out !important;-moz-transition:all .5s ease-in-out  !important;cursor:pointer !important; }
.motomobiblocker h3 {text-align: left !important;padding-left:18px !important;}
.catmobieicon {display: block !important;position: absolute !important;margin:2px 0 9px -18px !important;}
.hideonmobileload {display: none !important;}
</style>
<script type="text/javascript">

function doopenpile(datapile="") {

jQuery(".saghacordion .catmobieicon").removeClass("fa-minus");
jQuery(".saghacordion .catmobieicon").addClass("fa-plus");
jQuery(".saghacordion .markernya").addClass("hideonmobileload");
jQuery(".saghacordion .boxuntuktombollihat").removeClass("hideonmobileload");

if (datapile!="") {
jQuery(".boxpileof"+datapile+" .boxuntuktombollihat").addClass("hideonmobileload");
jQuery(".boxpileof"+datapile+" .markernya").removeClass("hideonmobileload");
jQuery(".boxpileof"+datapile+" .catmobieicon").addClass("fa-minus");
jQuery(".boxpileof"+datapile+" .catmobieicon").removeClass("fa-plus");
}

}
</script>

<style type="text/css">
  #fullmarkets {display: inline-block;margin-left:7px !important;width: 100% !important;}
  .kolak {background:#fff;box-shadow:0 0 15px 0.5px rgba(10,143, 238, 0.3) !important;border-radius:10px !important;margin:9px 15px 19px 9px !important;padding-bottom:9px;display:inline-flex;position: relative !important;}
.kolak img { border-radius:10px 10px 0 0 !important; width:100%;}  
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
<input type="text" id="marketfocus" style="opacity: 0;position: absolute;z-index: -1;width: 1px;height: 1px;" readonly/>
<div id="fullmarketseach" style="display: none;text-align: left;" class="row"></div>
<div id="boxunited" class="contentboxsforall" style="width:100%;min-height: 100px;margin-top: 5px !important;">
<div id="fullmarkets" class="row">
<?php 
$querysql="select a.*,b.*, c.* from coredatas a join data_pioneerweb b join data_supportpioneer c on a.coresupplyby LIKE CONCAT('', c.kodekeagenan ,'')  and b.dataidutama_pioneer=c.dataidutama_pioneer where c.dataidutama_pioneer='".@$loadfromiddata."' and c.aktived='aktif' and b.level_akun='vendor' group by a.coreurut  order by a.waktuupdate desc";
$hasil = queryuniverse($querysql);
$jml=queryuniverse($querysql,"num");
if (($hasil)&&($jml))
{while($tampilkanperkolomdata=mysqli_fetch_array($hasil))
{
$hargaidr=$tampilkanperkolomdata['corepriceinrupiah'];
if ($hargaidr>0)
{$hargaidrmargin=(($hargaidr*$marginprofile)/100); $hargapajak=(($hargaidr*$bajaklaut)/100);
$hargaidr=$hargaidr+$hargaidrmargin+$hargapajak; }
$querysqlpbbpayek="select * from savfmyxhomiez where terajanaterajana like '%".$tampilkanperkolomdata['coreid']."%'  and ".(@$versez==="mainz"?"usewallmainfor":"usewallfor")."!='-' order by angrytime desc ";
$jmlpayek=@intval(@queryuniverse($querysqlpbbpayek,"num")); $jmlsold=$jmlpayek;
$jmlpayek=@$tampilkanperkolomdata['corestockcount']-$jmlpayek;
if ($jmlpayek<0)
  {$jmlpayek=0;}


$querysqlpbbpayek="select * from savfmyxhomiez where terajanaterajana like '%".$tampilkanperkolomdata['coreid']."%'  and ".(@$versez==="mainz"?"usewallmainfor":"usewallfor")."!='-' order by angrytime desc ";
$offrecords="";$offrecordscount=0;
if (@intval(@queryuniverse($querysqlpbbpayek,"num"))>1) 
{
$offrecords=$querysqlpbbpayek;
$offrecords2 = queryuniverse($offrecords);
$offrecords3=queryuniverse($offrecords,"num");
if (($offrecords)&&($offrecords3))
{while($offrecords4=mysqli_fetch_array($offrecords2))
{
$offrecords=@$offrecords4['terajanaterajana'];
$proidx="";
$lihatisicart=$offrecords;
 $lihatisicart=@explode("|*-*|", @$lihatisicart);
@sort($lihatisicart);
for($iloop=0;$iloop<=count($lihatisicart);$iloop++)
{ 
$proidx=@expimpd(@$lihatisicart[$iloop],"**","","0x");
if (@$lihatisicart[$iloop]!=$tampilkanperkolomdata['coreid'])
{continue;}
$jmlsold=$jmlsold+@intval(@expimpd(@$lihatisicart[$iloop],"**","","1x"));
};
};
}
}
else
{
$offrecords=@lihatisikolomtertentu("","","","terajanaterajana",$querysqlpbbpayek);
$proidx="";
$lihatisicart=$offrecords;
 $lihatisicart=@explode("|*-*|", @$lihatisicart);
@sort($lihatisicart);
for($iloop=0;$iloop<=count($lihatisicart);$iloop++)
{ 
$proidx=@expimpd(@$lihatisicart[$iloop],"**","","0x");
if (@$proidx!=$tampilkanperkolomdata['coreid'])
{continue;}
$jmlsold=$jmlsold+@intval(@expimpd(@$lihatisicart[$iloop],"**","","1x"));
};
}
$jmlpayek=@$tampilkanperkolomdata['corestockcount']-$jmlsold;
if ($jmlpayek<0)
  {$jmlpayek=0;}
 ?>
<div class="kolak call<?php echo $tampilkanperkolomdata["corecategory"]; ?>">
 <div>
  <div> 
   <img src="<?php 
if (file_exists("dataslide/".$tampilkanperkolomdata["coreid"].".jpg"))
{echo "../dataslide/".$tampilkanperkolomdata["coreid"].".jpg";}
else
{echo "../box/nonewsimage.jpg";}; ?>" id="gambaran<?php echo $tampilkanperkolomdata["coreid"]; ?>" style="min-height: 123px !important;" alt="<?php echo $tampilkanperkolomdata["corename"]; ?>" /> </div> <!-- Post Content-->
<div style="padding:5px 7px !important;">
 <h2 class="title"> <a id="titleforurl<?php echo $tampilkanperkolomdata["coreid"]; ?>" gojek="<?php echo strtolower($tampilkanperkolomdata["corename"]); ?>" onclick="opendetailsmarkets('<?php echo $tampilkanperkolomdata["coreid"]; ?>');" title="<?php echo $tampilkanperkolomdata["corename"]; ?>"><?php echo $tampilkanperkolomdata["corename"]; ?></a></h2> 

<div id="categordetailed<?php echo $tampilkanperkolomdata["coreid"]; ?>" style="display: none;position: absolute;"><?php echo $tampilkanperkolomdata["corecategory"]; ?></div>
<div id="fulldetailed<?php echo $tampilkanperkolomdata["coreid"]; ?>" style="display: none;position: absolute;">
<?php echo $tampilkanperkolomdata["corename"]; ?><br/><span style="color:#EC4B3C;"><?php echo @dohitunganpi(@$hargaidr); ?> Pi<br/> ( <?php echo $muateigoat[9]; ?>: <?php echo @intval(@$jmlpayek); ?> ) <br/> ( <?php echo $muateigoat[10]; ?>: <?php echo @intval(@$jmlsold); ?> ) </span><br/>

<?php
if ($gerdeweedysaghakey1!="")
{
$querysqlpbb="select * from savfmyxhomiez where kornerkick='".@$gerdeweedysaghakey1."' and ".(@$versez==="mainz"?"usewallmainfor":"usewallfor")."!='-' order by angrytime desc ";
$querysqlpbb=$querysqlpbb2=@lihatisikolomtertentu("","","","terajanaterajana",$querysqlpbb);
$printedresuldo='<div class="buttonsof'.$tampilkanperkolomdata["corecategory"].'"><a href="'.$lokasiweb.'digicontractken.php?toroll='.$gerdeweedysaghakey1.'&defz='.$tampilkanperkolomdata['coreid'].'&destytag='.@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",$gerdeweedysaghakey1,"username").'" style="float:left;margin-left:7px;margin-bottom:7px;"><input type="button" class="btn btn-success btnx" value="'.$muateigoat[7].'"/></a>'."<input type=\"button\" style=\"float:left;margin-left:7px;margin-bottom:7px;\" class=\"btn btn-info btnx\" value=\"".$muateigoat[8]."\" onclick=\"doaddtocart('".$tampilkanperkolomdata['coreid']."','1','".@dohitunganpi(@$hargaidr)."');\"/></div>".'<br/>';

if ($jmlpayek>0)
  {$querysqlpbb=($querysqlpbb===""?$printedresuldo:((($tampilkanperkolomdata["corecategory"]==="kendaraan")||($tampilkanperkolomdata["corecategory"]==="rumah"))?"":$printedresuldo)); }
else
{$querysqlpbb="";}
//$querysqlpbb=$printedresuldo;

}
else
{}
?>
</div><div id="fulldetailed2<?php echo $tampilkanperkolomdata["coreid"]; ?>" style="display: none;position: absolute;">
<div style="width: 100%;"><b><?php echo ucwords($muateigo1[67]); ?></b><br/>

<iframe id="speakfull<?php echo $tampilkanperkolomdata["coreid"]; ?>" frameborder="0" style="overflow-x:hidden !important;overflow-y:auto !important;border:0 !important;width:100% !important;height: 300px !important;"></iframe>

<br/><br/>
<b><?php echo ucwords($muateigo1[68]); ?></b><br/>
<?php echo (@$tampilkanperkolomdata["coresubcats"]==="baru"?ucwords($muateigo1[69]):ucwords($muateigo1[70])); ?>
<br/><br/>
<b><?php echo ucwords($muateigoform2[9]); ?></b><br/>
<?php
$getagens=@lihatisikolomtertentu("","","","namzusahaz","select a.*,b.* from data_pioneerweb a join data_supportpioneer b  on a.dataidutama_pioneer=b.dataidutama_pioneer where b.aktived='aktif' and kodekeagenan='".@$tampilkanperkolomdata["coresupplyby"]."'");
 echo ($getagens===""?$namapt:$getagens." - ".@lihatisikolomtertentu("","","","nama_lengkap_pioneer","select a.*,b.* from data_pioneerweb a join data_supportpioneer b  on a.dataidutama_pioneer=b.dataidutama_pioneer where b.aktived='aktif' and kodekeagenan='".@$tampilkanperkolomdata["coresupplyby"]."'")); ?></div><br/>

<b><?php echo ucwords($muateigoxrank[13]); ?></b><br/>
<?php $proidx=$tampilkanperkolomdata["coreid"]; echo gettherating($proidx,$muateigoxrank[14],$muateigoxrank[15]); ?>
 <input type="button" value="<?php echo $muateigo1[(count($muateigo1)-8)]; ?>" style="" class="btn btn-warning btnx" onclick="opendetailsmarkets();"/>

</div>

<div ><span class="timestamp"><i class="fa fa-edit"></i> <?php echo @dohitunganpi(@$hargaidr); ?> Pi</span><br/>
<br/>
<?php echo '<input type="button" value="'.$muateigoat[6].'" style="padding:5px 6px !important;height:auto !important;width:auto !important;line-height:15px !important;margin-right:9px !important;" class="btn btn-warning" onclick="'."opendetailsmarkets('".$tampilkanperkolomdata["coreid"]."');".'"> '; ?>
</div>
 </div>
  </div> 
</div>
<?php } }
else
{echo $muateigo1[(count($muateigo1)-7)];} ?>
</div>
</div>
<?php }; ?>
  <?php
   }; ?>


</div>
</div>


</div>
</div>
</div>
</section>