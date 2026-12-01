<?php
if($grtp==1) if($group!=1 && $group!=2) {Header("Location: /error/dostup/"); exit;}
$sql="";
$tov_nm="";
$h1="";
$tov=IdByName($arg[0],"tab1","tb1_id","translit");
$tov_nm=IdByName($tov,"tab1","tb1_nm","tb1_id");
$sql.=" and tab1_id=".$tov;
$h1=$tov_nm;
$ftip_nm="";
if(isset($arg[13])) $_POST["pg"]=$arg[13];
if(!$_POST["pg"]) $_POST["pg"]=1;
if(isset($arg[1])) $_POST["ftip"]=$arg[1];
if ($_POST["ftip"])
{
  $ftip_nm=IdByName($_POST["ftip"],"tab2","tb2_nm","tb2_id");
  $sql.=" and tab2_id=".$_POST["ftip"];
  $h1.=" ".$ftip_nm;
}
$ffirm_nm="";
if(isset($arg[2])) $_POST["ffirm"]=$arg[2];
if ($_POST["ffirm"])
{
  $ffirm_nm=IdByName($_POST["ffirm"],"tab3","tb3_nm","tb3_id");
  $sql.=" and tab3_id=".$_POST["ffirm"];
  $h1.=" ".$ffirm_nm;
}
$tmodel_nm="";
if(isset($arg[3])) $_POST["tmodel"]=$arg[3];
if ($_POST["tmodel"])
{
  $tmodel_nm=IdByName($_POST["tmodel"],"tab4","tb4_nm","tb4_id");
  $sql.=" and tab4_id=".$_POST["tmodel"];
  $h1.=" ".$tmodel_nm;
}
$fprofil_nm=0;
if(isset($arg[4])) $_POST["fprofil"]=$arg[4];
if ($_POST["fprofil"])
{
  $fprofil_nm=IdByName($_POST["fprofil"],"tab5","tb5_nm","tb5_id");
  $sql.=" and tab5_id=".$_POST["fprofil"];
  $h1.=" ".$fprofil_nm;
}
$fradius_id=0;
if(isset($arg[5])) $_POST["fradius"]=$arg[5];
if ($_POST["fradius"])
{
  $fradius_nm=IdByName($_POST["fradius"],"tab6","tb6_nm","tb6_id");
  $sql.=" and tab6_id=".$_POST["fradius"];
  $h1.=" ".$fradius_nm;
}
$gruz_nm=0;
if(isset($arg[6])) $_POST["gruz"]=$arg[6];
if ($_POST["gruz"])
{
  $gruz_nm=IdByName($_POST["gruz"],"tab7","tb7_nm","tb7_id");
  $sql.=" and tab7_id=".$_POST["gruz"];
  $h1.=" ".$gruz_nm;
}
$speed_id=0;
if(isset($arg[7])) $_POST["speed"]=$arg[7];
if ($_POST["speed"])
{
  $fradius_nm=IdByName($_POST["speed"],"tab8","tb8_nm","tb8_id");
  $sql.=" and tab8_id=".$_POST["speed"];
  $h1.=" ".$speed_nm;
}
$ship_id=0;
if(isset($arg[8])) $_POST["ship"]=$arg[8];
if ($_POST["ship"])
{
  $ship_nm=IdByName($_POST["ship"],"tab9","tb9_nm","tb9_id");
  $sql.=" and tab9_id=".$_POST["ship"];
  $h1.=" ".$ship_nm;
}
$fseason_id=0;
if(isset($arg[9])) $_POST["fseason"]=$arg[9];
if ($_POST["fseason"])
{
  $fseason_nm=IdByName($_POST["fseason"],"tab10","tb10_nm","tb10_id");
  $sql.=" and tab10_id=".$_POST["fseason"];
  $h1.=" ".$fseason_nm;
}
if(isset($arg[10])) $_POST["find"]=$arg[10];
if($_POST["find"]=="0") $_POST["find"]="";
if ($_POST["find"]) $sql.=" and all_name like '%".urldecode($_POST["find"])."%'";
$stup_id=0;
if(isset($arg[11])) $_POST["stup"]=$arg[11];
if ($_POST["stup"])
{
  $stup_nm=IdByName($_POST["stup"],"tab12","tb12_nm","tb12_id");
  $sql.=" and tab12_id=".$_POST["stup"];
  $h1.=" ".$stup_nm;
}
$suppl_id=0;
if(isset($arg[12])) $_POST["suppl"]=$arg[12];
if ($_POST["suppl"])
{
  $suppl_nm=IdByName($_POST["suppl"],"suppl","name","id");
  $sql.=" and id_sup=".$_POST["suppl"];
  $h1.=" ".$suppl_nm;
}
if(isset($_POST["prs"]))
{
  $sqlprs="update total_suppl left join total on total_id=id_tov set ";
  $fl=0;
  foreach($_POST as $K=>$V)
  {
    if($V==0) continue;
    preg_match_all("#(gr)(\d{1,2})#i",$K,$dm,PREG_SET_ORDER);
    if($dm[0][0])
    {
      $sqlprs.=($fl?",":"")."price".$dm[0][2]."=".$V;
      if($fl==0) $fl++;
    }
  }
  $sqlprs.=" where cnt_sup >0 AND prs_sup >0".$sql;
  mysql_query($sqlprs);             //<select name=\"tov\"><option value=\"1\"".($_POST["tov"]==1?" selected=\"selected\"":"").">шины</option><option value=\"2\"".($_POST["tov"]==2?" selected=\"selected\"":"").">диски</option></select>
}
$str.="<div id=\"f_pod\"><form method=\"post\" name=\"ftyre\" action=\"/pricelist/".$arg[0]."/\"><div class=\"flt\"><table>
<tr><td><div>Тип товара</div><a href=\"/pricelist/shini/\" class=\"tov\"".($tov==1?" style=\"color:#CC0033\"":"").">Шины</a><a href=\"/pricelist/diski/\" class=\"tov\"".($tov==2?" style=\"color:#CC0033\"":"").">Диски</a></td>
<td><div>".($tov==1?"Тип авто":"Цвет")."</div><select name=\"ftip\">";
$resT=mysql_query("select tb2_id,tb2_nm from tab2 where tb2_tov_id=".$tov." and wr2=1 order by tb2_sort");
$str.="<option value=\"0\"".(!$_POST["ftip"]?" selected=\"selected\"":"").">все</option>";
while($rtp=mysql_fetch_object($resT))
  $str.="<option value=\"".$rtp->tb2_id."\"".($_POST["ftip"]==$rtp->tb2_id?" selected=\"selected\"":"").">".$rtp->tb2_nm."</option>";
$str.="</select></td><td><div>Производитель</div><select name=\"ffirm\">";
$resT=mysql_query("select * from tab3 where tb3_tov_id=".$tov." and wrk3=1 order by tb3_nm");
$str.="<option value=\"0\"".(!$_POST["ffirm"]?" selected=\"selected\"":"").">все</option>";
while($rfr=mysql_fetch_object($resT))
  $str.="<option value=\"".$rfr->tb3_id."\"".($_POST["ffirm"]==$rfr->tb3_id?" selected=\"selected\"":"").">".$rfr->tb3_nm."</option>";
$str.="</select></td><td><div>Модель</div><select name=\"tmodel\">";
$resT=mysql_query("select * from tab4 where tb4_tov_id=".$tov." and wrk4=1 order by tb4_nm");
$str.="<option value=\"0\"".(!$_POST["tmodel"]?" selected=\"selected\"":"").">все</option>";
while($rfr=mysql_fetch_object($resT))
  $str.="<option value=\"".$rfr->tb4_id."\"".($_POST["tmodel"]==$rfr->tb4_id?" selected=\"selected\"":"").">".$rfr->tb4_nm."</option>";
$str.="</select></td></tr><tr><td><div>".($tov==1?"Профиль":"Ширина")."</div><select name=\"fprofil\">";
$resT=mysql_query("select tb5_id, tb5_nm from tab5 where tb5_tov_id=".$tov." and tb5_vis=1 order by tb5_nm".($tov==2?"*1":""));
$str.="<option value=\"0\"".(!$_POST["fprofil"]?" selected=\"selected\"":"").">все</option>";
while($rpr=mysql_fetch_object($resT))
  $str.="<option value=\"".$rpr->tb5_id."\"".($_POST["fprofil"]==$rpr->tb5_id?" selected=\"selected\"":"").">".$rpr->tb5_nm."</option>";
$str.="</select></td><td><div>Диаметр</div><select name=\"fradius\">";
$resT=mysql_query("select tb6_id, tb6_nm from tab6 where tb6_tov_id=".$tov." and tb6_vis=1 order by tb6_nm");;
$str.="<option value=\"0\"".(!$_POST["fradius"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb6_id."\"".($_POST["fradius"]==$rdm->tb6_id?" selected=\"selected\"":"").">".$rdm->tb6_nm."</option>";
$str.="</td><td><div>".($tov==1?"Грузоподъемность":"Кол-во отверстий")."</div><select name=\"gruz\">";
$resT=mysql_query("select tb7_id, tb7_nm from tab7 where tb7_tov_id=".$tov." and tb7_vis=1 order by tb7_nm");;
$str.="<option value=\"0\"".(!$_POST["gruz"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb7_id."\"".($_POST["gruz"]==$rdm->tb7_id?" selected=\"selected\"":"").">".$rdm->tb7_nm."</option>";
$str.="</td><td><div>".($tov==1?"Скорость":"Сверловка")."</div><select name=\"speed\">";
$resT=mysql_query("select tb8_id, tb8_nm from tab8 where tb8_tov_id=".$tov." and tb8_vis=1 order by tb8_nm".($tov==2?"*1":""));;
$str.="<option value=\"0\"".(!$_POST["speed"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb8_id."\"".($_POST["speed"]==$rdm->tb8_id?" selected=\"selected\"":"").">".$rdm->tb8_nm."</option>";
$str.="</td></tr><tr><td><div>".($tov==1?"Шипованность":"Вылет")."</div><select name=\"ship\">";
$resT=mysql_query("select tb9_id, tb9_nm from tab9 where tb9_tov_id=".$tov." order by tb9_nm".($tov==2?"*1":""));;
$str.="<option value=\"0\"".(!$_POST["ship"]?" selected=\"selected\"":"").">все</option>";
while($rdm=mysql_fetch_object($resT))
  $str.="<option value=\"".$rdm->tb9_id."\"".($_POST["ship"]==$rdm->tb9_id?" selected=\"selected\"":"").">".$rdm->tb9_nm."</option>";
$str.="</td><td><div>".($tov==1?"Сезонность":"Тип диска")."</div><select name=\"fseason\">";
$resT=mysql_query("select tb10_id, tb10_nm from tab10 where tb10_tov_id=".$tov." and tb10_vis=1 order by tb10_nm");
$str.="<option value=\"0\"".(!$_POST["fseason"]?" selected=\"selected\"":"").">все</option>";
while($rseas=mysql_fetch_object($resT))
  $str.="<option value=\"".$rseas->tb10_id."\"".($_POST["fseason"]==$rseas->tb10_id?" selected=\"selected\"":"").">".$rseas->tb10_nm."</option>";
$str.="</select></td><td colspan=\"2\" class=\"poisk\"><div>Поиск по названию</div><input type=\"text\" value=\"".$_POST["find"]."\" name=\"find\" /></td></tr>
<tr><td>";
if($tov==2)
{
  $str.="<div>Ступица</div><select name=\"stup\">";
  $resT=mysql_query("select tb12_id, tb12_nm from tab12 where tb12_tov_id=".$tov." order by tb12_nm".($tov==2?"*1":""));
  $str.="<option value=\"0\"".(!$_POST["stup"]?" selected=\"selected\"":"").">все</option>";
  while($rseas=mysql_fetch_object($resT))
    $str.="<option value=\"".$rseas->tb12_id."\"".($_POST["stup"]==$rseas->tb12_id?" selected=\"selected\"":"").">".$rseas->tb12_nm."</option>";
  $str.="</select>";
}
$str.="</td><td><div>Склад</div><select name=\"suppl\">";
$resT=mysql_query("select id, name from suppl order by prior");
$str.="<option value=\"0\"".(!$_POST["suppl"]?" selected=\"selected\"":"").">все</option>";
while($rseas=mysql_fetch_object($resT))
  $str.="<option value=\"".$rseas->id."\"".($_POST["suppl"]==$rseas->id?" selected=\"selected\"":"").">".$rseas->name."</option>";
$str.="</select></td><td></td><td class=\"button\"><input type=\"submit\" name=\"pst\" value=\"Фильтровать\"/></td></tr></table></div>
<div class=\"chpr\"><table>";
$sql1="";
$hd1="";
$i=0;
$resT=mysql_query("select id,name from groups where tp=2 order by name");
while($rsg=mysql_fetch_object($resT))
{
  $id[$i]=$rsg->id;
  $sql1.=",price".$rsg->id;
  $hd1.="<td class=\"kaprice\">".$rsg->name."</td><td class=\"per\">%</td>";
  $str.="<tr><td class=\"ka\">".$rsg->name.", %</td><td class=\"kai\"><input type=\"text\" name=\"gr".$rsg->id."\" value=\"0\" /></td></tr>";
  $i++;
}
$str.="<tr><td colspan=\"2\"><input type=\"submit\" name=\"prs\" value=\"Пересчитать\"/></td></tr></table></div></form></div>
<h1>".$h1."</h1><div id=\"nomens\"><table>";
$result=mysql_query("SELECT count(*) as cn FROM total_suppl left join total on total_id=id_tov WHERE cnt_sup >0 AND prs_sup >0".$sql);
$allcn=0;
if($rs=mysql_fetch_object($result)) $allcn=ceil($rs->cn/100);
if($allcn>1)
{
  $str.="<tr class=\"pages\"><td colspan=\"8\"><span>Страницы:</span>";
  for($i=1;$i<=$allcn;$i++)
    $str.=($i!=$_POST["pg"]?"<a href=\"/pricelist/".$arg[0]."/".$_POST["ftip"]."/".$_POST["ffirm"]."/".$_POST["tmodel"].
    "/".$_POST["fprofil"]."/".$_POST["fradius"]."/".$_POST["gruz"]."/".$_POST["speed"]."/".$_POST["ship"]."/".$_POST["fseason"].
    "/".($_POST["find"]?$_POST["find"]:"0")."/".($_POST["stup"]?$_POST["stup"]:"0")."/".($_POST["suppl"]?$_POST["suppl"]:"0")."/".$i."/\">".$i."</a>":"<span>".$i."</span>");

  $str.="</td></tr>";
}
$str.="<tr class=\"head\"><td class=\"idtov\">ID</td><td class=\"name\">Наименование</td><td class=\"count\">Кол-во</td><td class=\"price\">Закупка</td><td class=\"count\">Склад</td>".$hd1."</tr>";
$sql="SELECT total_id,all_name,cnt_sup as sklcnt,priceb as sklpr,suppl.name as snm".$sql1." from total_suppl left join total on id_tov=total_id left join suppl on suppl.id=id_sup where cnt_sup >0 AND prs_sup >0".$sql." order by all_name limit ".(($_POST["pg"]-1)*100).",100";
$result=mysql_query($sql);
while($nom=mysql_fetch_array($result))
{
    $str.="<tr class=\"skld\"><td>".$nom[0]."</td><td class=\"nm\">".$nom[1]."</td><td>".$nom[2]."</td><td>".$nom[3]."</td><td>".$nom[4]."</td>";
    for($i=0;$i<count($id);$i++)
      $str.="<td>".round($nom[3]*(1+$nom[$i+5]/100))."</td><td>".$nom[$i+5]."</td>";
    $str.="</tr>";
}
if($allcn>1)
{
  $str.="<tr class=\"pages\"><td colspan=\"8\"><span>Страницы:</span>";
  for($i=1;$i<=$allcn;$i++)
    $str.=($i!=$_POST["pg"]?"<a href=\"/pricelist/".$arg[0]."/".$_POST["ftip"]."/".$_POST["ffirm"]."/".$_POST["tmodel"].
    "/".$_POST["fprofil"]."/".$_POST["fradius"]."/".$_POST["gruz"]."/".$_POST["speed"]."/".$_POST["ship"]."/".$_POST["fseason"].
    "/".($_POST["find"]?$_POST["find"]:"0")."/".($_POST["stup"]?$_POST["stup"]:"0")."/".($_POST["suppl"]?$_POST["suppl"]:"0")."/".$i."/\">".$i."</a>":"<span>".$i."</span>");

  $str.="</td></tr>";
}
$str.="</table></div>";
?>