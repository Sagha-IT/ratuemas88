<?php
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited

?>
<?php if (@$gerdeweedysaghakey1=="")
{ ?> <script>
jQuery(document).ready(function() {
window.location.href='<?php echo $lokasiweb; ?>?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
})
</script>
  <?php };
  ?>

<div class="overlay home medium-size"> <div class="bg bg-services" data-stellar-background-ratio="0.5"></div>
<div class="container vmiddle"> <div class="row text-center"> <h1 class="judulberanimasiwhite"><?php echo $resident[7]; ?></h1> </div> </div> </div> <!-- /.home -->

<section class="elementor-section elementor-top-section elementor-element elementor-element-baa22c3 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="baa22c3" data-element_type="section">
<div class="elementor-container elementor-column-gap-wider">
<div style="width: 100% !important;" class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-8d406a2" data-id="8d406a2" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-1ef7bc0 the7-e-tabs-nav-justify-fullwidth the7-e-tabs-view-horizontal icon-align-left elementor-widget elementor-widget-the7-tabs" data-id="1ef7bc0" data-element_type="widget" data-settings="{&quot;accordion_breakpoint&quot;:&quot;tablet&quot;}" data-widget_type="the7-tabs.default">
	<input type="text" id="forfocusbox" style="opacity: 0;position: absolute;z-index: -1;">
	    <script type="text/javascript">
        function lakukandaftar() { 
var formData = new FormData(jQuery("#formdaftarindaftar")[0]);
    formData.append("upload_file", true);
jQuery('form input[type="submit"]').hide();
jQuery('form input[type="reset"]').hide();
jQuery('form input[type="button"]').hide();
jQuery.ajax({
            url: "<?php echo $lokasiweb; ?>?docommand=ookuriroo&formname=inputandataprodukmarketplace",
            type: 'POST',
            async: true,
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            enctype: 'multipart/form-data',
            success: function(hasilnya){
            alert(hasilnya);
            wallverseion();
            return false;
            },
        });

return false;
}

    </script>
<script type="text/javascript">
function reportcnn(data='',mapverse='') {
	jQuery("#forfocusbox").focus();
	if (data=="")
	{wallverseion();}
jQuery("#lamborghinielemento").html("<img src='<?php $lokasiweb; ?>../loadingbarberblue.gif'/>");
jQuery("#lamborghinielemento").load("<?php $lokasiweb ?>?docommand=loadlokasikurir&dataindexer="+data+"&mapverse="+mapverse);
jQuery("#forfocusbox").blur();jQuery("#forfocusbox").blur();
}

function wallverseion(data='') {
	jQuery("#forfocusbox").focus();
jQuery("#lamborghinielemento").html("<img src='<?php $lokasiweb; ?>../loadingbarberblue.gif'/>");
jQuery("#lamborghinielemento").load("<?php $lokasiweb ?>?docommand=listkurirer");
jQuery("#forfocusbox").blur();
}
jQuery(document).ready(function(){
	wallverseion();
})
</script>
<div id="lamborghinielemento" class="elementor-widget-container" style="width: 98vw !important;padding:45px 20px !important;min-height:100px;<?php echo $overvalue1; ?>">


</div>
</section>