<?php
include("../connect.php");
include("../const.php");
set_time_limit (600);
$aRepl1=array('&','"',"'",">","<");
$aRepl2=array('&amp;','&quot;',"&apos;","&gt;","&lt;");
mysql_query("SET SQL_BIG_SELECTS=1");
$header="<?xml version=\"1.0\" encoding=\"windows-1251\"?>\n
<!DOCTYPE yml_catalog SYSTEM \"shops.dtd\">\n";
$cat_start="<yml_catalog date=\"".date('Y-m-d H:i')."\">\n";
$shop_start="<shop>\n
<name>buy-tyres</name>
<company>Интернет магазин buy-tyres.ru</company>
<url>http://www.buy-tyres.ru/</url>
<currencies>
<currency  id=\"RUR\" rate=\"1\"/>
</currencies>\n";
$body="<categories><category id=\"1\">Шины</category>\n<category id=\"2\">Колесные диски</category>\n</categories>";
$offers="<deliveryIncluded/><offers>\n";
$res = mysql_query("SELECT total_id,total.url as turl, price,profh.name as hnm,profw.name as wnm, tb3_nm, tb4_nm,imgname as pid,  tb6_nm, tb7_nm, tb8_nm,tab9_id,tab10_id, all_name
FROM total LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id
LEFT JOIN profh ON h_id = profh.id LEFT JOIN profw ON w_id = profw.id
LEFT JOIN tab6 ON tab6_id = tb6_id LEFT JOIN tab7 ON tab7_id = tb7_id LEFT JOIN tab8 ON tab8_id = tb8_id
LEFT JOIN imgs ON tab4_id = idmodel AND idcolor=0 WHERE tab1_id =1 AND wrk=1 ORDER BY all_name");
while($rres=mysql_fetch_object($res))
{
  if(!$rres->turl)
    continue;
  $razmer=substr($rres->all_name,strlen($rres->tb3_nm)+1);
  $offers.="<offer id=\"".$rres->total_id."\" available=\"true\" type=\"vendor.model\">\n";
  $offers.="\t<url>http://www.buy-tyres.ru/card/".$rres->turl.".html</url>\n";
  $offers.="\t<price>".$rres->price."</price>\n";
  $offers.="\t<currencyId>RUR</currencyId>\n";
  $offers.="\t<categoryId>1</categoryId>\n";
  $pic="";
  if($rres->pid)
    if (file_exists($_SERVER["DOCUMENT_ROOT"]."/images/tovar/tyres/".$rres->pid))
      $pic="http://www.buy-tyres.ru/images/tovar/tyres/".str_replace($aRepl1,$aRepl2,$rres->pid);
  $offers.="\t<picture>".$pic."</picture>\n";
  $offers.="<delivery>true</delivery>";
  $offers.="<local_delivery_cost>500</local_delivery_cost>";
  $offers.="<typePrefix>Шина</typePrefix>";
  $offers.="<vendor>".$rres->tb3_nm."</vendor>";
  $offers.="<model>".str_replace($aRepl1,$aRepl2,$razmer)."</model>";
  $offers.="<sales_notes>Продажа шин только комплектами по 4 штуки.</sales_notes>";
  $offers.="<manufacturer_warranty>true</manufacturer_warranty>";
  $offers.="<param name=\"Сезонность\">".$tyre_s[$rres->tab10_id][1]."</param>";
  //preg_match_all('#(\d+)/(\d*)#si',$rres->tb5_nm,$ret,PREG_SET_ORDER);
  $offers.="<param name=\"Ширина профиля\" unit=\"мм\">".$rres->wnm."</param><param name=\"Высота профиля\" unit=\"%\">".$rres->hnm."</param>";
  preg_match_all('#R(\d+)#si',$rres->tb6_nm,$ret1,PREG_SET_ORDER);
  $offers.="<param name=\"Диаметр\">".$ret1[0][1]."</param><param name=\"Шипы\">".($rres->tab9_id==3?"есть":"нет")."</param></offer>\n";
}
$res = mysql_query("SELECT total_id,total.url as turl, price, tb2_nm, tb3_nm, tb4_nm,imgname as pid, tb5_nm, tb6_nm, tb7_nm, tb8_nm,tb9_nm,tab10_id, all_name
FROM total LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id LEFT JOIN tab5 ON tab5_id = tb5_id
LEFT JOIN tab6 ON tab6_id = tb6_id LEFT JOIN tab7 ON tab7_id = tb7_id LEFT JOIN tab8 ON tab8_id = tb8_id LEFT JOIN tab9 ON tab9_id = tb9_id
LEFT JOIN imgs ON tab4_id = idmodel AND idcolor=tab2_id LEFT JOIN tab2 ON tab2_id = tb2_id  WHERE tab1_id =2 AND wrk=1 ORDER BY all_name");
while($rres=mysql_fetch_object($res))
{
  if(!$rres->turl)
    continue;
  $razmer=substr($rres->all_name,strlen($rres->tb3_nm)+1);
  $offers.="<offer id=\"".$rres->total_id."\" available=\"true\" type=\"vendor.model\">\n";
  $offers.="\t<url>http://www.buy-tyres.ru/card/".$rres->turl.".html</url>\n";
  $offers.="\t<price>".$rres->price."</price>\n";
  $offers.="\t<currencyId>RUR</currencyId>\n";
  $offers.="\t<categoryId>2</categoryId>\n";
  $pic="";
  if($rres->pid)
    if (file_exists($_SERVER["DOCUMENT_ROOT"]."/images/tovar/discs/".$rres->pid))
      $pic="http://www.buy-tyres.ru/images/tovar/discs/".str_replace($aRepl1,$aRepl2,$rres->pid);
  $offers.="\t<picture>".$pic."</picture>\n";
  $offers.="<delivery>true</delivery>";
  $offers.="<local_delivery_cost>500</local_delivery_cost>";
  $offers.="<typePrefix>Диск</typePrefix>";
  $offers.="<vendor>".$rres->tb3_nm."</vendor>";
  $offers.="<model>".str_replace($aRepl1,$aRepl2,$razmer)."</model>";
  $offers.="<sales_notes>Продажа дисков только комплектами по 4 штуки.</sales_notes>";
  $offers.="<manufacturer_warranty>true</manufacturer_warranty>";
  $offers.="<param name=\"Тип\">".$tyre_s[$rres->tab10_id][1]."</param><param name=\"Ширина обода\">".$rres->tb5_nm."</param>
  <param name=\"Диаметр обода\">".$rres->tb6_nm."</param><param name=\"Количество крепежных отверстий\">".$rres->tb7_nm."</param>
  <param name=\"Диаметр расположения отверстий\" unit=\"мм\">".$rres->tb8_nm."</param><param name=\"Вылет (ET)\" unit=\"мм\">".$rres->tb9_nm."</param>
  <param name=\"Цвет\" unit=\"\">".$rres->tb2_nm."</param></offer>\n";
}
  $offers .= "</offers>";
  $cat_end="\n</shop>\n</yml_catalog>";
  $str=$header.$cat_start.$shop_start.$body.$str.$offers.$cat_end;
  header('Content-Type: text/xml; charset=windows-1251');
  echo $str;
  exit;
?>
