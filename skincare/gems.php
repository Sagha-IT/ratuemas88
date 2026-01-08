<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("about"));
$muateigo2x=@explode("||",muateigo("privacy"));
$muateigo2x2=@explode("||",muateigo("terms"));
?>

<div class="content">

<div class="highlight">


<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2>Games</h2> </div> </div>
<div class="row">
<script type="text/javascript">
    function gamesischange(game="pac") {
    if (game=="mario")
        {jQuery("#gamescenters").attr("src","<?php echo $lokasiweb; ?>gemes/miya/index.html");}
    else if (game=="tetris")
        {jQuery("#gamescenters").attr("src","<?php echo $lokasiweb; ?>gemes/tetris.html");}
    else
        {jQuery("#gamescenters").attr("src","<?php echo $lokasiweb; ?>gemes/");}
    jQuery("#gamescenters").focus();
    }
    function switchingmodes() {
    if (jQuery("header").css("display")=="none") {
        jQuery("footer").show();
        jQuery("header").show();
        jQuery("#gantimodelayar").html("Full");
    }
    else
    {
        jQuery("footer").hide();
        jQuery("header").hide();
        jQuery("#gantimodelayar").html("Normal");
    }
    }
</script>

<iframe id="gamescenters" src="<?php echo $lokasiweb; ?>gemes/" frameborder="0" style="border:0;width:100%;height: 88vh !important;" allowfullscreen></iframe>
<div style="position:absolute !important;margin-top: 0px !important;width: 96% !important;text-align: center !important;">
<span class="caleveact" style="cursor:pointer;padding:3px 6px !important;" onclick="gamesischange();">PACMAN</span> <span class="caleve" style="cursor:pointer;padding:3px 6px !important;" onclick="gamesischange('tetris');">TETRIS</span> <span class="calact" style="cursor:pointer;padding:3px 6px !important;" onclick="gamesischange('mario');">Mario</span> <span class="calactdanger" style="cursor:pointer;padding:3px 6px !important;" onclick="switchingmodes();" id="gantimodelayar">Full Screen</span>
</div>
</div> </div> <!-- CONTAINER -->

 <!-- CONTAINER -->
 <!-- CONTAINER: Pendaftaran -->

<div style="width:100%;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
