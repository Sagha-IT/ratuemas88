<?php
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);

$loadnamanya="";
 ?>
<?php if (@$gerdeweedysaghakey1!=mengacakstring("jengayusiratuemas88",5)) 
{ ?> <script>
jQuery(document).ready(function() {
window.location.href='<?php echo $lokasiweb; ?>?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
})
</script>
   <?php };
  ?>

<div class="overlay home medium-size"> <div class="bg bg-services" data-stellar-background-ratio="0.5"></div>
<div class="container vmiddle"> <div class="row text-center"> <h1 class="judulberanimasiwhite">Setting</h1> </div> </div> </div> <!-- /.home -->

<section class="elementor-section elementor-top-section elementor-element elementor-element-baa22c3 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="baa22c3" data-element_type="section">
<div class="elementor-container elementor-column-gap-wider">
<div style="width: 100% !important;" class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-8d406a2" data-id="8d406a2" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-1ef7bc0 the7-e-tabs-nav-justify-fullwidth the7-e-tabs-view-horizontal icon-align-left elementor-widget elementor-widget-the7-tabs" data-id="1ef7bc0" data-element_type="widget" data-settings="{&quot;accordion_breakpoint&quot;:&quot;tablet&quot;}" data-widget_type="the7-tabs.default">
<div class="elementor-widget-container" style="width: 98vw !important;padding:45px 20px !important;min-height:100px;">

<script>
jQuery(document).ready(function(){    
  jQuery('#datatablesdon<?php echo @$versezshow; ?>').dataTable({
    "oLanguage": {
       "sLengthMenu": "<?php echo $muateigo1[17]; ?> _MENU_ <?php echo $muateigo1[18]; ?>",
       "sSearch": "<?php echo $muateigo1[22]; ?>: ", 
       "sZeroRecords": "<?php echo $muateigo1[(count($muateigo1)-7)]; ?>",
       "sInfo": "<?php echo $muateigo1[19]; ?> _START_ <?php echo $muateigo1[20]; ?> _END_ <?php echo $muateigo1[21]; ?> _TOTAL_ <?php echo $muateigo1[(count($muateigo1)-27)]; ?>",
       "sInfoEmpty": "<?php echo $muateigo1[19]; ?> 0 <?php echo $muateigo1[20]; ?> 0 <?php echo $muateigo1[21]; ?> 0 <?php echo $muateigo1[(count($muateigo1)-27)]; ?>",
       "sInfoFiltered": "(<?php echo $muateigo1[23]; ?> <?php echo $muateigo1[24]; ?> _MAX_ <?php echo $muateigo1[25]; ?> <?php echo $muateigo1[(count($muateigo1)-27)]; ?>)",
       "oPaginate": {
        "sFirst": "<<",
        "sLast": ">>", 
        "sPrevious": "<", 
        "sNext": ">"
       }
    },
  "sPaginationType":"full_numbers"
  });
});
</script>
<script>
var togetsevan="";
function resettosubmit(settingid="") {
if (settingid=="")
   {return false;}
togetsevan=getdetectforinvalidsymb3(jQuery("#isian"+settingid).val());
jQuery("#isian"+settingid).val(togetsevan);
if (parseFloat(togetsevan)<1)
{togetsevan="0x";}

jQuery("#temlinkx").load("<?php echo $lokasiweb; ?>?docommand=dosavesetan&savefor="+settingid+"&isinya="+togetsevan);
if (settingid=="valswitch")
{window.location.href='<?php echo $lokasiweb; ?>setan/?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';}
}
</script>

<div id="temlinkx" style="display:none !important"></div>
<div style="width: 98%;overflow: auto;">
<table cellpadding="0" cellspacing="0" class="tabel" id="datatablesdon<?php echo @$versezshow; ?>">
    <thead>
      <tr>
        <th width="30%">Nama Setting</th>
        <th width="30%">Isi Setting</th>
        <th width="7%"><?php echo $muateigo1[(count($muateigo1)-11)]; ?></th>
      </tr>
    </thead>
    <tbody>
<?php
$querysqlpbb="select * from datasetting ;";
$hasilpbb = queryuniverse($querysqlpbb);
        $jmlpbb=queryuniverse($querysqlpbb,"num");
        if (($hasilpbb)&&($jmlpbb))
        { while($data2pbb=mysqli_fetch_array($hasilpbb))
          { 
?>
      <tr>
        <td width="30%"><?php echo @$data2pbb["isisetting"]; ?></td>
        <td width="30%">
   <?php if (@$data2pbb["setfor"]!="valswitch") { ?>      
         <input type="text" title="<?php echo @$data2pbb["deskip"]; ?>" placeholder="<?php echo @$data2pbb["deskip"]; ?>" value="<?php echo @$data2pbb["nilainye"]; ?>" id="isian<?php echo @$data2pbb["setfor"]; ?>" />
<?php } else { ?>
<select class="deweedycustom validate[required]"  id="isian<?php echo @$data2pbb["setfor"]; ?>">
        <option value="testnet">Testnet</option>
    <option value="mainz" <?php echo @(@$data2pbb["nilainye"]==="mainz"?"selected":""); ?>>Mainnet</option>
</select>
 <?php }; ?>
      </td>
        <td width="7%"><i class='fas fa-save' style='cursor:pointer;' onclick="resettosubmit('<?php echo $data2pbb["setfor"]; ?>');"></i></td>
      </tr>
<?php }; }; ?>
    </tbody>
 </table>

</div>
</div>


</div>
</div>
</div>
</section>