
<?php
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);

ceksikurus();
?>
<?php if (@$gerdeweedysaghakey1!="")
{ ?> <script>
jQuery(document).ready(function() {
window.location.href='<?php echo $lokasiweb; ?>?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
})
</script>
    <?php };
  ?>
<style type="text/css">
    .lingkarankecil2 {
      background: #9D359B; 
      border-radius:80% !important;
      padding:1px 7px !important;
      border:1px solid #fff !important;
      width: auto !important;
      text-align: center !important;
      height:auto !important;cursor: pointer;
      display: inline-flex !important;color:#fff;
    }
    .lingkarankecil2:hover, .lingkarankecil2act {
      border:1px solid #F8AD42;color:#F8AD42;
      width: auto !important;
    }
  </style>
<script>
var globalusernamesz="";

function menuopencost(datato="onboardlistdonation")
{
 jQuery(".tohidesbox").hide();
 jQuery("#todoopen"+datato).show();   
 if (datato=="scannner")
 {
    jQuery(".sidelogos").hide();
    jQuery("#scanboxs").load("<?php echo $lokasiweb; ?>botscn.php");
 }
 else
 {
    jQuery("#subbox"+datato).load("<?php echo $lokasiweb; ?>"+datato+".php?opfromkey=<?php echo @$gerdeweedysaghakey1; ?>&thnan=<?php echo date("Y"); ?>&blnan=<?php echo date("m"); ?>");
    jQuery(".sidelogos").show();

 }
}    

</script>

<div id="cartbuttons" style="background:rgba(7,144,241, 0.8);padding:5px 7px 3px 3px;border-radius:9px;width:41px;min-height: 9px;position: fixed;z-index: 999;bottom:0;cursor: pointer;margin:0px 0 33.3vh 3px;" onclick="seekeranjangzsof('now');">


<img class="iconkhususpibro" src="<?php echo $lokasiweb; ?>/scannerbutton.png" style="display:none !important;width:91%;height: auto;margin: 4px 0 4px 4px;" onclick="menuopencost('scannner');" />
<?php
if (@$gerdeweedysaghakey1!="")
{ ?>
<img src="<?php echo $lokasiweb; ?>box/smd_logo.png" style="width:98%;height: auto;margin: 4px 0 3px 3px;" onclick="menuopencost('onboardlistdonation');" />
 <a href="<?php echo $lokasiweb; ?>?metode=logoutmarketplaces" ><img src="<?php echo $lokasiweb; ?>/logout-button.png" style="width:92%;height: auto;margin: 4px 0 4px 4px;" /></a>
<?php }
else
{ 
 ?><a href="<?php echo $lokasiweb."donasi/"; ?>"><img src="<?php echo $lokasiweb; ?>/login-button.png" style="width:92%;height: auto;margin: 4px 0 4px 4px;" /></a>

<img src="<?php echo $lokasiweb; ?>/regis-button.png" style="display:none !important;width:92%;height: auto;margin: 4px 0 4px 4px;" onclick="menuopencost('dafboxer');" />

<?php } ?>

</div>
<?php
if ((!empty($gerdeweedysaghakey1))&&(!empty($gerdeweedysaghakey3))&&(!empty($gerdeweedysaghakey2)))
{ $langs=$namapt;}
else
{ $langs="Fill The Google Form Below";} ?>
<div class="overlay home medium-size"> <div class="bg bg-services" data-stellar-background-ratio="0.5"></div>
<div class="container vmiddle"> <div class="row text-center"> <h1 class="judulberanimasiwhite"><?php echo $langs; ?></h1> </div> </div> </div> <!-- /.home --> <!-- CONTENT --> <div class="content"> 
<div class="container">
<div class="row">

<div style="display:none;" class="tohidesbox" id="todoopenscannner">
<div id="scanboxs">
</div>
</div>

<?php if (@$gerdeweedysaghakey1=="")
{ ?>

<div class="col-lg-11">

<iframe src="https://docs.google.com/forms/d/e/1FAIpQLSecRCfrFIIXN0UehkICcN6ho7D3VhsbXNYgSeL4BJl6m09_ew/viewform" style="width:100% !important; height:100vh !important;border:0 !important;overflow-y: auto !important;overflow-x: hidden !important;"></iframe>
</div>
<?php 
}
else
{ ?> 

<div  style="display:none;" class="tohidesbox" id="todoopenonboardlistdonation">
<div id="subboxonboardlistdonation">

</div>
</div>


<script>
jQuery(document).ready(function() {

menuopencost();

})
</script>

 <?php }; ?>

 </div> 


 </div>
 </div>
