<?php
$sql="";
$tov_nm="";
$h1="";
if ($_GET["tov"])
{
  $tov_nm=IdByName($_GET["tov"],"tab1","tb1_nm","tb1_id");
  $sql.=" and tab1_id=".$_GET["tov"];
  $h1=$tov_nm;
}
$ftip_nm="";
if ($_GET["ftip"])
{
  $ftip_nm=IdByName($_GET["ftip"],"tab2","tb2_nm","tb2_id");
  $sql.=" and tab2_id=".$_GET["ftip"];
  $h1.=" ".$ftip_nm;
}
$ffirm_nm="";
if ($_GET["ffirm"])
{
  $ffirm_nm=IdByName($_GET["ffirm"],"tab3","tb3_nm","tb3_id");
  $sql.=" and tab3_id=".$_GET["ffirm"];
  $h1.=" ".$ffirm_nm;
}
$tmodel_nm="";
if ($_GET["tmodel"])
{
  $tmodel_nm=IdByName($_GET["tmodel"],"tab4","tb4_nm","tb4_id");
  $sql.=" and tab4_id=".$_GET["tmodel"];
  $h1.=" ".$tmodel_nm;
}
$fprofil_nm=0;
if ($_GET["fprofil"])
{
  $fprofil_nm=IdByName($_GET["fprofil"],"tab5","tb5_nm","tb5_id");
  $sql.=" and tab5_id=".$_GET["fprofil"];
  $h1.=" ".$fprofil_nm;
}
$fradius_id=0;
if ($_GET["fradius"])
{
  $fradius_nm=IdByName($_GET["fradius"],"tab6","tb6_nm","tb6_id");
  $sql.=" and tab6_id=".$_GET["fradius"];
  $h1.=" ".$fradius_nm;
}
$gruz_nm=0;
if ($_GET["gruz"])
{
  $gruz_nm=IdByName($_GET["gruz"],"tab7","tb7_nm","tb7_id");
  $sql.=" and tab7_id=".$_GET["gruz"];
  $h1.=" ".$gruz_nm;
}
$speed_id=0;
if ($_GET["speed"])
{
  $fradius_nm=IdByName($_GET["speed"],"tab8","tb8_nm","tb8_id");
  $sql.=" and tab8_id=".$_GET["speed"];
  $h1.=" ".$speed_nm;
}
$ship_id=0;
if ($_GET["ship"])
{
  $ship_nm=IdByName($_GET["ship"],"tab9","tb9_nm","tb9_id");
  $sql.=" and tab9_id=".$_GET["ship"];
  $h1.=" ".$ship_nm;
}
$fseason_id=0;
if ($_GET["fseason"])
{
  $fseason_nm=IdByName($_GET["fseason"],"tab10","tb10_nm","tb10_id");
  $sql.=" and tab10_id=".$_GET["fseason"];
  $h1.=" ".$fseason_nm;
}
if ($_GET["find"]) $sql.=" and all_name like '%".urldecode($_GET["find"])."%'";
$str.="<div id=\"f_pod\"><div class=\"left\"></div><form method=\"get\" name=\"ftyre\" action=\"/manager/\"><table>
<tr><td><div>Тип товара</div><select name=\"tov\"><option value=\"1\"".($_GET["tov"]==1?" selected=\"selected\"":"").">шины</option><option value=\"2\"".($_GET["tov"]==2?" selected=\"selected\"":"").">диски</option></select></td>
<td><div>Тип авто</div><select name=\"ftip\">";
$resT=mysql_query("select tb2_id,tb2_nm from tab2 order by tb2_sort");
$str.="<option value=\"0\"".(!$_GET["ftip"]?" selected=\"selected\"":"").">все</option>";
while($rtp=mysql_fetch_object($resT))
  $str.="<option value=\"".$rtp->tb2_id."\"".($_GET["ftip"]==$rtp->tb2_id?" selected=\"selected\"":"").">".$rtp->tb2_nm."</option>";
$str.="</select></td><td><div>Производитель</div><select name=\"ffirm\">";
$resT=mysql_query("select * from tab3 where tb3_tov_id=1 order by tb3_nm");
$str.="<option value=\"0\"".(!$_GET["ffirm"]?" selected=\"selected\"":"").">все</option>";
while($rfr=mysql_fetch_object($resT))
  $str.="<option value=\"".$rfr->tb3_id."\"".($_GET["ffirm"]==$rfr->tb3_id?" selected=\"selected\"":"").">".$rfr->tb3_nm."</option>";
$str.="</select></td><td><div>Модель</div><select name=\"tmodel\">";
$resT=mysql_query("select * from tab4 where tb4_tov_id=1 order by tb4_nm");
$str.="<option value=\"0\"".(!$_GET["tmodel"]?" selected=\"selected\"":"").">все</option>";
while($rfr=mysql_fetch_object($resT))
  $str.="<option value=\"".$rfr->tb4_id."\"".($_GET["tmodel"]==$rfr->tb4_id?" selected=\"selected\"":"").">".$rfr->tb4_nm."</option>";
$str.="</select></td></tr><tr><td><div>Профиль</div><select name=\"fprofil\">";
$resT=mysql_query("select tb5_id, tb5_nm from tab5 where tb5_tov_id=1 order by tb5_nm");
$str.="<option value=\"0\"".(!$_GET["fprofil"]?" selected=\"selected\"":"").">все</option>";
while($rpr=mysql_fetch_object($resT))
  $str.="<option value=\"".$rpr->tb5_id."\"".($_GET["fprofil"]==$rpr->tb5_id?" selected=\"selected\"":"").">".$rpr->tb5_nm."</option>";
$str.="</select></td><td><div>Диаметр</div><select name=\"fradius\">";
$resT=mysql_query("select tb6_id, tb6_nm from tab6 where tb6_tov_id=1 order by tb6_nm");;
$str.="<option value=\"0\"".(!$_GET["fradius"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb6_id."\"".($_GET["fradius"]==$rdm->tb6_id?" selected=\"selected\"":"").">".$rdm->tb6_nm."</option>";
$str.="</td><td><div>Грузоподъемность</div><select name=\"gruz\">";
$resT=mysql_query("select tb7_id, tb7_nm from tab7 where tb7_tov_id=1 order by tb7_nm");;
$str.="<option value=\"0\"".(!$_GET["gruz"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb7_id."\"".($_GET["gruz"]==$rdm->tb7_id?" selected=\"selected\"":"").">".$rdm->tb7_nm."</option>";
$str.="</td><td><div>Скорость</div><select name=\"speed\">";
$resT=mysql_query("select tb8_id, tb8_nm from tab8 where tb8_tov_id=1 order by tb8_nm");;
$str.="<option value=\"0\"".(!$_GET["speed"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb8_id."\"".($_GET["speed"]==$rdm->tb8_id?" selected=\"selected\"":"").">".$rdm->tb8_nm."</option>";
$str.="</td></tr><tr><td><div>Шипованность</div><select name=\"ship\">";
$resT=mysql_query("select tb9_id, tb9_nm from tab9 where tb9_tov_id=1 order by tb9_nm");;
$str.="<option value=\"0\"".(!$_GET["ship"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb9_id."\"".($_GET["ship"]==$rdm->tb9_id?" selected=\"selected\"":"").">".$rdm->tb9_nm."</option>";
$str.="</td><td><div>Сезонность</div><select name=\"fseason\">";
$resT=mysql_query("select tb10_id, tb10_nm from tab10 where tb10_tov_id=1 order by tb10_nm");
$str.="<option value=\"0\"".(!$_GET["fseason"]?" selected=\"selected\"":"").">все</option>";
while($rseas=mysql_fetch_object($resT))
  $str.="<option value=\"".$rseas->tb10_id."\"".($_GET["fseason"]==$rseas->tb10_id?" selected=\"selected\"":"").">".$rseas->tb10_nm."</option>";
$str.="</select></td><td colspan=\"2\" class=\"poisk\"><div>Поиск по названию</div><input type=\"text\" value=\"\" name=\"find\" /></td></tr>
<tr><td></td><td></td><td></td><td class=\"button\"><input type=\"submit\" name=\"pst\" value=\"Фильтровать\"/></td></tr></table></form></div>
<h1>".$h1."</h1><div id=\"nomens\"><table><tr class=\"head\"><td class=\"idtov\">ID</td><td class=\"name\">Наименование</td><td class=\"count\">Количество</td><td class=\"price\">Закупка</td><td class=\"price\">Закупка+20%</td><td class=\"price\">Закупка+7%</td><td class=\"suppl\">Поставщик</td></tr>";
//echo "SELECT total_id,all_name,total.cnt as sklcnt,total.price as sklpr,cnt_sup,prs_sup,suppl.name as snm FROM `total` LEFT JOIN total_suppl ON total_id = id_tov LEFT JOIN suppl ON id_sup = suppl.id WHERE total.cnt >0 OR cnt_sup >0".$sql." order by all_name";
$result=mysql_query("SELECT total_id,all_name,total.cnt as sklcnt,total.price as sklpr,cnt_sup,prs_sup,suppl.name as snm FROM `total` LEFT JOIN total_suppl ON total_id = id_tov LEFT JOIN suppl ON id_sup = suppl.id WHERE (total.cnt >0 OR cnt_sup >0)".$sql." order by all_name");
$nomid=0;
while($nom=mysql_fetch_object($result))
{
  if($nomid!=$nom->total_id)
  {
    $str.="<tr class=\"skld\"><td>".$nom->total_id."</td><td>".$nom->all_name."</td><td>".$nom->sklcnt."</td><td></td><td>".(int)$nom->sklpr."</td><td></td><td>Склад</td></tr>";
    $nomid=$nom->total_id;
  }
  if($nom->cnt_sup)
  $str.="<tr><td></td><td>".$nom->all_name."</td><td>".$nom->cnt_sup."</td><td>".(int)$nom->prs_sup."</td><td>".(int)($nom->prs_sup*1.2)."</td><td>".(int)($nom->prs_sup*1.07)."</td><td>".$nom->snm."</td></tr>";
}
$str.="</table></div>";
?>