<?php
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);

$loadnamanya="";
 ?>
<?php if ((@$gerdeweedysaghakey1!=mengacakstring("jengayusiratuemas88",5))&&(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")!="admin")) 
{ ?> <script>
jQuery(document).ready(function() {
window.location.href='<?php echo $lokasiweb; ?>?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
})
</script>
   <?php };
  ?>

<div class="overlay home medium-size"> <div class="bg bg-services" data-stellar-background-ratio="0.5"></div>
<div class="container vmiddle"> <div class="row text-center"> <h1 class="judulberanimasiwhite"><?php echo $muateigo1[5]; ?></h1> </div> </div> </div> <!-- /.home -->

<section class="elementor-section elementor-top-section elementor-element elementor-element-baa22c3 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="baa22c3" data-element_type="section">
<div class="elementor-container elementor-column-gap-wider">
<div style="width: 100% !important;" class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-8d406a2" data-id="8d406a2" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-1ef7bc0 the7-e-tabs-nav-justify-fullwidth the7-e-tabs-view-horizontal icon-align-left elementor-widget elementor-widget-the7-tabs" data-id="1ef7bc0" data-element_type="widget" data-settings="{&quot;accordion_breakpoint&quot;:&quot;tablet&quot;}" data-widget_type="the7-tabs.default">
<div class="elementor-widget-container" style="width: 98vw !important;padding:45px 20px !important;min-height:100px;<?php echo $overvalue1; ?>">

<style>
.table-stripped th:first-child, .table-stripped td:first-child {width:18px !important;text-align: center;}
.table-stripped th:last-child, .table-stripped td:last-child {width:38px !important;text-align: center;}
.kotaknodata {margin:9px 0;border:1px solid #cacaca;border-left:0;border-right:0;padding:9px 0;}
</style>
<script>
function ubahartikel(dataid="",metoda="")
{ if (metoda=="")
{return false;}
if (dataid=="")
{if ((metoda=="tambah")||(metoda=="reload"))
{
if (metoda=="reload")
{ jQuery("#kotakdataartikel").html("Muat Ulang");
	jQuery("#kotakdataartikel").load('./?docommand=muatulangartikelnya');
jQuery("#kotakeditorartikel").hide();jQuery("#kotakdataartikel").show("slow");jQuery("#kotakeditorartikel").html("");
}
else
{jQuery("#kotakdataartikel").load('./?docommand=buatformartikel&lakukanubah=tambah'); jQuery("#kotakdataartikel").hide(); jQuery("#kotakdataartikel").show("slow");}
}; }
else
{ if (metoda=="edit")
{jQuery("#kotakdataartikel").load('./?docommand=buatformartikel&lakukanubah=edit&datatodo='+dataid); jQuery("#kotakdataartikel").hide(); jQuery("#kotakdataartikel").show("slow");}
else
 if (metoda=="delete")
{ var tanyadulu=confirm("Anda yakin ingin menghapus data Artikel "+jQuery("#kolomjenis"+dataid).html()+"\n\ndengan judul : "+jQuery("#kolomjudul"+dataid).html()+"\n\nyang dibuat pada waktu: "+jQuery("#kolomwaktu"+dataid).html());
if (tanyadulu)
{             jQuery.get('./?docommand=hapusartz&datatodo='+dataid, function(data){

            if (data=="")
           	{alert("Proses Gagal, silahkan di ulangi");return false;}
           data=data.split("|-|");
            if (data[0]=="erroronsave") //pesan error saat login
            {alert(data[1]);return false;}
           alert(data[1]);
ubahartikel('','reload');
       });
}

}

}; }
</script>
   <?php
$funadmin="";
$tomboltambah=" <input type='button' class='btn caleveact' value='".$muateigo1[(count($muateigo1)-10)]."' onclick=\"ubahartikel('','tambah');\";/> ";
$kotaktombolatas="<div class='row' style='margin:0 0 13px 0;'>".$tomboltambah." <input type='button' class='btn calact' value='".$muateigo1[(count($muateigo1)-9)]."' onclick=\"ubahartikel('','reload');\";/></div>";
$querysql="select * from tbl_berita order by dibuatsaat desc";
$hasil = queryuniverse($querysql); $iloop=0;
$jml=queryuniverse($querysql,"num");
if (($hasil)&&($jml))
{$funadmin=$kotaktombolatas."<div class='table-responsive' id='kotakdataartikel'><table class='table table-stripped table-bordered table-hover'><tr><th>".$muateigo1[(count($muateigo1)-14)]."</th><th>".$muateigo1[(count($muateigo1)-15)]."</th><th style='width:38px !important;text-align: center;'>".$muateigo1[(count($muateigo1)-13)]."</th><th style='width:38px !important;text-align: center;'>".$muateigo1[(count($muateigo1)-12)]."</th><th>".$muateigo1[(count($muateigo1)-11)]."</th></tr>";
 while($tampilkanperkolomdata=mysqli_fetch_array($hasil))
    {$iloop=$iloop+1;
        $funadmin.="<tr><td>".$iloop."</td><td id='kolomjudul".$tampilkanperkolomdata["id_berita"]."'>".$tampilkanperkolomdata["judul_berita"]."</td><td id='kolomjenis".$tampilkanperkolomdata["id_berita"]."'>".($tampilkanperkolomdata["jenis"]==="berita"?"Berita":"Pengumuman")."</td><td id='kolomwaktu".$tampilkanperkolomdata["id_berita"]."'>".date("d F Y - H:i:s",strtotime($tampilkanperkolomdata["dibuatsaat"]))."</td><td><span class='fa fa-edit'".' onclick="ubahartikel('."'".$tampilkanperkolomdata["id_berita"]."','edit'".')"'."/></span> <span class='fa fa-trash'".' onclick="ubahartikel('."'".$tampilkanperkolomdata["id_berita"]."','delete'".')"'."/></span></td></tr>";} 
$funadmin.="</table></div>";
}
if ($funadmin=="")
	{echo $kotaktombolatas."<div class='table-responsive' id='kotakdataartikel'>Tidak ada data berita atau pengumuman&nbsp;&nbsp;".$tomboltambah."</div>";}
else
	{echo $funadmin;}
echo "<div id='kotakeditorartikel' style='display:none;'></div>";

?>

</div>
</div>


</div>
</div>
</div>
</section>