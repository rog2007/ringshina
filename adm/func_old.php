<?php
  $preg[1]='#(а/шины)\s(.*)\s(\d+)/*(\d*)(R\d+)(\w*)\s(\d*|\d+\/\d+)(\w*)\s(\w*)\s([\w\+-]*)\s*(DD-|OD-)*(шип|Шип)*\s*(MS)*(.*)#i'; // зима+лето ВОЧ
  $preg[2]='#(Колеса)\s(.*)\s(\d+)X\'{0,}(\d+\.*\d*)\s(\d+)/(\d+\.*\d*|\d+\.*\d*\/\d+\.*\d*)\sET\s*-*(\d+\.*\d*)\sD(\d+\.*\d*)*(.*)#i'; // диски ВОЧ
  $preg[3]='#(\d+)([/х](\d+\,*\d*))?([Rх](\d+\,*\d*))#i'; // размеры шины Юнипол
  $preg[4]='#(\d+)x(\d+([\,\.]\d*)?)((x|\/)((\d+)x)?(\d+([\,\.]\d*)?))?#i'; // размеры дисков Юнипол
// функция обработки данных, одинаковая для каждого прайса
function WorkThisPower($postid,$seas)
{
  if($seas)
  {
    $ress=mysql_query("select tb10_id from tab10 where tb10_nm='".$seas."'");
    if($rs=mysql_fetch_object($ress)) $seas_id=$rs->tb10_id;
  }
  $strres="<h2>Перенос данных в рабочую таблицу</h2><ul class=\"process\">";
  if($postid!=2)
  {
    mysql_query("update total_suppl left join total on total_id=id_tov set cnt_sup=0 where  id_sup=".$postid.($seas_id?" and tab10_id=".$seas_id:""));
    $strres.= "<li>Обнуление количества у поставщиков ".mysql_affected_rows()." строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=".$postid." and power.id=id_tov_sup set cnt_sup=power.cnt,prs_sup=power.price where power.id is not null");
    $strres.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков по коду поставщика (".mysql_affected_rows().") строк;</li></ul>";
    mysql_query("delete power from power left join total_suppl on id_sup=".$postid." and power.id=id_tov_sup where id_sup is not null");
    $strres.= "<li>Удалил (".mysql_affected_rows().") строк;</li>";
  }
  mysql_query("delete from power where price is null or price<100");
  $strres.="<li>Удалил позиции с нулевой ценой  ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power left join tab3 ON tb3_nm = brand set t3=tb3_id where tb3_nm is not null");
  $strres.="<li>Обновил бренды  ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power left join synonims on trim(lcase(power.brand))=trim(lcase(snm)) LEFT JOIN tab3 ON tb3_id = t4_id and synonims.tp=3 set brand=tb3_nm where tb3_id is not null and t3=0");
  $strres.="<li>Замена синонимов у брендов ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power left join tab3 ON tb3_nm = brand set t3=tb3_id where tb3_nm is not null");
  $strres.="<li>Обновил бренды  ".mysql_affected_rows()." строк;</li>";
  // обработка моделей
  mysql_query("update power set model1=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))");
  $strres.="<li>Обновил model1 (".mysql_affected_rows().") строк;</li>";
  mysql_query("update power LEFT JOIN tab4 ON tb4_nm1=model1 set t4=tb4_id WHERE tb4_nm IS NOT NULL");
  $strres.="<li>Обновил модели (".mysql_affected_rows().") строк;</li>";
  mysql_query("update `power` left join synonims on power.model1 like concat('% ',snm) or power.model1 like concat(snm,' %') or power.model1 like concat('% ',snm,' %') set model1=REPLACE(model1,synonims.snm,synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
  $strres.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power LEFT JOIN tab4 ON tab4.tb4_nm1=power.model1 set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
  $strres.="<li>Обновил модели после замены синонимов 2 < ".mysql_affected_rows()." > строк;</li>";
  mysql_query("update `power` left join synonims on power.model1 like concat('% ',snm) or power.model1 like concat(snm,' %') or power.model1 like concat('% ',snm,' %') set model1=REPLACE(model1,synonims.snm,synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
  $strres.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power LEFT JOIN tab4 ON tab4.tb4_nm1=power.model1 set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
  $strres.= "<li>Обновил модели после замены синонимов 2 < ".mysql_affected_rows()." > строк;</li>";
  mysql_query("update power left join synonims on power.model1=snm LEFT JOIN tab4 ON tb4_id = t4_id and synonims.tp=1 set model1=tb4_nm1 where tb4_id is not null and t4=0");
  $strres.= "<li>Замена синонимов 1- ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power LEFT JOIN tab4 ON tab4.tb4_nm1=power.model1 set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
  $strres.= "<li>Обновил модели после замены синонимов 1 < ".mysql_affected_rows()." > строк;</li>";
  mysql_query("update power LEFT JOIN tab4 ON tab4.tb4_nm1=concat('conti',power.model1) set t4=tb4_id WHERE tb4_nm IS NOT NULL AND brand='Continental' and t4=0");
  $strres.= "<li>Обновил модели Continental ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power LEFT JOIN tab4 ON tab4.tb4_nm1=concat('iceguard',power.model1) set t4=tb4_id WHERE tb4_nm IS NOT NULL AND brand='Yokohama' and model like 'ig%' and t4=0");
  $strres.= "<li>Обновил модели Yokohama ".mysql_affected_rows()." строк;</li>";
// обработка профилей
  mysql_query("update power left join tab5 ON tb5_nm = prof set t5=tb5_id where tb5_nm is not null");
  $strres.= "<li>Обновил профили  ".mysql_affected_rows()." строк;</li>";
// обработка диаметров
  mysql_query("update power left join tab6 ON tb6_nm = diam set t6=tb6_id where tb6_nm is not null");
  $strres.= "<li>Обновил диаметры ".mysql_affected_rows()." строк;</li>";
// обработка индекса грузоподъемности
  mysql_query("update power left join tab7 on power.gruz=tab7.tb7_nm set t7=tab7.tb7_id;");
  $strres.= "<li>Обновил индексы грузоподъемности  ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power left join tab7 on power.gruz1=tab7.tb7_nm set t71=tab7.tb7_id where tb7_id is not null;");
  $strres.= "<li>Обновил индексы грузоподъемности  ".mysql_affected_rows()." строк;</li>";
// обработка индекса скорости
  mysql_query("update power left join tab8 on power.speed=tab8.tb8_nm set t8=tb8_id;");
  $strres.= "<li>Обновил индексы скорости ".mysql_affected_rows()." строк;</li>";
  mysql_query("update power left join tab8 on power.speed1=tab8.tb8_nm set t81=tb8_id;");
  $strres.="<li>Обновил индексы скорости ".mysql_affected_rows()." строк;</li>";
// обработка шипованность
  mysql_query("update power set t9=3 where ship='шип'");
  $strres.= "<li>Обновил шипованность ".mysql_affected_rows()." строк;</li>";
// обработка сезонность
  mysql_query("update power left join tab10 on TRIM(LCASE(seas))=LCASE(tb10_nm) set t10=tb10_id;");
  $strres.= "<li>Обновил сезонность ".mysql_affected_rows()." строк;</li>";
// обработка tid
  mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
  AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8 AND total.rof = power.run AND total.omolog = power.om
  set tid=total_id WHERE total_id IS NOT NULL;");
  $strres.= "<li>Обновил tid по параметрам ".mysql_affected_rows()." строк;</li>";
// вставка новых позиций в total
  mysql_query("insert into total (tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab71_id,tab8_id,tab81_id,tab9_id,tab10_id,rof,omolog,xl,gr,zr,dc,ms,ob)
  (select t1,t2,t3,t4,t5,t6,t7,t71,t8,t81,t9,t10,run,om,xl,gr,zr,diam_c,ms,obod from power WHERE tid=0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0)");
  $strres.= "<li>Вставили новый записи в справочник шин ".mysql_affected_rows()." строк;</li>";
  mysql_query("update total left join (SELECT total_id as tid,tb3_nm as t3nm, tb4_nm as t4nm, IF(gr>0,' Green','') as green, IF(omolog>'',concat(' ',omolog),'') as om, tb5_nm as t5nm, zr, tb6_nm as t6_nm, dc, ifnull(t7.tb7_nm,'') AS mn7, ifnull(t8.tb8_nm,'') AS mn8, ifnull(t71.tb7_nm,'') AS dop7,ifnull(t81.tb8_nm,'') AS dop8,concat(ifnull(t71.tb7_nm,''),ifnull(t81.tb8_nm,'')) as ind, IF(xl=1,' XL','') as xxl,IF(rof=1,concat(' ',ifnull(run_flat.var,'run flat')),'') as run, IF(ms=1,' M+S','') as mms, IF(ob>'',concat(' ',ob),'') as oob
  FROM total LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id LEFT JOIN tab5 ON tab5_id = tb5_id LEFT JOIN tab6 ON tab6_id = tb6_id
  LEFT JOIN tab7 AS t7 ON tab7_id = t7.tb7_id LEFT JOIN tab7 AS t71 ON tab71_id = t71.tb7_id LEFT JOIN tab8 AS t8 ON tab8_id = t8.tb8_id LEFT JOIN tab8 AS t81 ON tab81_id = t81.tb8_id
  LEFT JOIN tab9 ON tab9_id = tb9_id left join run_flat on run_flat.br=tab3_id WHERE all_name IS NULL) as tb1 on total_id=tb1.tid set all_name = concat(t3nm,' ',t4nm,green,om,' ',t5nm,' ',tb1.zr,t6_nm,tb1.dc,' ',mn7,mn8,xxl,run,mms,oob)
  where total.all_name is null");
  $strres.= "<li>Обновил all_name ".mysql_affected_rows()." строк;</li>";
// обработка tid
  mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
  AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8 AND total.rof = power.run AND total.omolog = power.om
  set tid=total_id WHERE total_id IS NOT NULL and tid=0;");
  $strres.= "<li>Обновлили tid у вставленных записей ".mysql_affected_rows()." строк;</li>";
// вставка новых позиций в таблицу поставщиков
  mysql_query("INSERT INTO total_suppl(id_tov,id_sup,cnt_sup,prs_sup,id_tov_sup)(select tid,".$postid.",power.cnt,power.price,power.id from power left join total_suppl on id_sup=".$postid." and tid=id_tov where tid>0 and total_suppl.id_tov is null)");
  $strres.= "<li>Добавили записи в таблицу с ценами и количеством поставщиков".mysql_affected_rows()." строк;</li>";
// обновление позиции поставщиков
  if($postid==2)
  {
    mysql_query("update total_suppl left join power on id_sup=".$postid." and tid=id_tov set prs_sup=power.price where tid>0 and power.id is not null");
    $strres.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков".mysql_affected_rows()." строк;</li></ul>";
  }
  else
  {
    mysql_query("update total_suppl left join power on id_sup=".$postid." and tid=id_tov set cnt_sup=power.cnt,prs_sup=power.price where tid>0 and power.id is not null");
    $strres.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков".mysql_affected_rows()." строк;</li></ul>";
  }
  $strres.=UpdateSp(1);
  $strres.="<a href=\"/obrabotka.html\">Обработка не отработанных позиций</a>";
  //$strres.= "<h2>Работа с необработанными данными</h2>";
//  $res=mysql_query("select distinct(brand) as brnd from power where t3=0");
//  if(mysql_num_rows($res)>0)
//  {
//    $res1=mysql_query("select tb3_id,tb3_nm from tab3 where tb3_tov_id=1 order by tb3_nm");
//    $strs="<select><option value=\"0\">новая запись</option>";
//    while($rs1=mysql_fetch_object($res1))
//      $strs.="<option value=\"".$rs1->tb3_id."\">".$rs1->tb3_nm."</option>";
//    $strs.="</select>";
//    $strres.= "<div class=\"doptbl\"><table class=\"brand\"><tr><td>id</td><td>Бренд</td><td>Синоним</td><td>Обработать</td></tr>";
//    while($rs=mysql_fetch_object($res))
//      $strres.= "<tr><td>0</td><td>".$rs->brnd."</td><td>".$strs."</td><td><input type=\"button\" onClick=\"return PostNewItem(this,3)\" value=\"О\"></td></tr>";
//    $strres.= "</table></div>";
//  }
//  $res=mysql_query("select distinct(model) as brnd from power where t4=0");
//  if(mysql_num_rows($res)>0)
//  {
//    $res1=mysql_query("select tb4_id,tb4_nm from tab4 where tb4_tov_id=1 order by tb4_nm");
//    $strs="<select><option value=\"0\">новая запись</option>";
//    while($rs1=mysql_fetch_object($res1))
//      $strs.="<option value=\"".$rs1->tb4_id."\">".$rs1->tb4_nm."</option>";
//    $strs.="</select>";
//    $strres.= "<div class=\"doptbl\"><table class=\"brand\"><tr><td>id</td><td>Модель</td><td>Синоним</td><td>Обработать</td></tr>";
//    while($rs=mysql_fetch_object($res))
//      $strres.= "<tr><td class=\"id\">0</td><td class=\"syn\">".$rs->brnd."</td><td class=\"name\">".$strs."</td><td class=\"but\"><input type=\"button\" onClick=\"return PostNewItem(this,4)\" value=\"О\"></td></tr>";
//    $strres.= "</table></div>";
//  }
//  $res=mysql_query("select * from power where tid=0");
//  $strres.= "<table class=\"tovar\"><tr><td>id</td><td>brand</td><td>t3</td><td>model</td><td>t4</td><td>prof</td><td>t5</td><td>diam</td><td>t6</td><td>gruz</td><td>t7</td><td>speed</td><td>t8</td><td>Название</td></tr>";
//  while($rs=mysql_fetch_object($res))
//    $strres.= "<tr><td class=\"id\">".$rs->id."</td><td class=\"brand\">".$rs->brand."</td><td class=\"t3\">".$rs->t3."</td><td class=\"model\">".$rs->model."</td>
//    <td class=\"t4\">".$rs->t4."</td><td class=\"prof\">".$rs->prof."</td><td class=\"t5\">".$rs->t5."</td><td class=\"diam\">".$rs->diam."</td>
//    <td class=\"t6\">".$rs->t6."</td><td class=\"gruz\">".$rs->gruz."</td><td class=\"t7\">".$rs->t7."</td><td class=\"speed\">".$rs->speed."</td>
//    <td class=\"t8\">".$rs->t8."</td><td class=\"name\">".$rs->price_name."</td></tr>";
//  $strres.= "</table>";

  return $strres;
}
  // удаление лишних пробелов
function DelProb($s)
{
  while(strpos($s,"  ")!==false)
   $s = str_replace("  "," ",$s);
  return $s;
}
function DelProbAll($s)
{
  while(strpos($s," ")!==false)
   $s = str_replace(" ","",$s);
  return $s;
}
function ReinForced(&$s)
{
  $rf=0;
  $rein[0]="rf";
  $rein[1]="reinforced";
  $rein[2]="renf";
  $rein[3]="extra load";
  $rein[4]="xl";
  $rein[5]="reinf";
  for($i=0;$i<6;$i++)
  {
    if(stripos($s," ".$rein[$i]." ")!==false)
    {
      $rf=1;
      $s=str_ireplace(" ".$rein[$i]." "," ",$s);
      //break;
    }
  }
  return $rf;
}
function RunFlat(&$s)
{
  $rf=0;
  $runf[0]="runonflat";
  $runf[1]="runflat";
  $runf[2]="rft";
  $runf[3]="rof";
  $runf[4]="Run Flat";
  $runf[5]="r-f";
  $runf[6]="run";
  for($i=0;$i<7;$i++)
  {
    if(stripos($s," ".$runf[$i]." ")!==false)
    {
      $rf=1;
      $s=str_ireplace(" ".$runf[$i]." "," ",$s);
      break;
    }
  }
  return $rf;
}
function FindC(&$s)
{
  $cf="";
  if(stripos($s," C ")!==false)
  {
    $cf="C";
    $s=str_ireplace(" C "," ",$s);
  }
  return $cf;
}
function Grnx(&$s)
{
  $green=0;
  if(stripos($s," grnx ")!==false)
  {
    $green=1;
    $s=str_ireplace(" grnx "," ",$s);
  }
  if(stripos($s," eco ")!==false)
  {
    $green=2;
    $s=str_ireplace(" eco "," ",$s);
  }
  return $green;
}
function Ship(&$s)
{
  $sh=0;
  if(stripos($s," шип ")!==false)
  {
    $sh=1;
    $s=str_ireplace(" шип "," ",$s);
  }
  return $sh;
}
function LightTruck(&$s)
{
  $lt=0;
  if(stripos($s," LT ")!==false)
  {
    $lt=1;
    $s=str_ireplace(" LT "," ",$s);
  }
  return $lt;
}
function Recomended(&$s)
{
  $rec='';
  $omol[0]="*";
  $omol[1]="mo";
  $omol[2]="n0";
  $omol[3]="n1";
  $omol[4]="n2";
  $omol[5]="n3";
  $omol[6]="n4";
  $omol[7]="vo";
  $omol[8]="ao";
  $omol[9]="g1";
  $omol[10]="k1";
  $omol[11]="k2";
  $omol[12]="c1";
  $omol[13]="rp";
  $omol[14]="mo1";
  $omol[15]="ro1";
  $omol[16]="dt1";
  $omol[17]="n0";
  $omol[18]="s1";
  $omol[19]="a";
  $omol[20]="j";
  $omol[21]="a1";
  $omol[22]="R-01";
  for($i=0;$i<23;$i++)
  {
    if(stripos($s," ".$omol[$i]." ")!==false)
    {
      $rec=$omol[$i];
      $s=str_ireplace(" ".$omol[$i]." "," ",$s);
      break;
    }
    if(stripos($s,"(".$omol[$i].")")!==false)
    {
      $rec=$omol[$i];
      $s=str_ireplace("(".$omol[$i].")"," ",$s);
      break;
    }
  }
  return $rec;
}
  $tbl="";
  $str_1="";
  $tag="";
  $sql="";
  $fl=0;
  function GetPowerXml($typedata)
  {
    if(mysql_query("delete from power;")) $str="Временная таблица очищена.<br/>";
    $all_rec=0;
    $load_rec=0;
    $error_rec=0;
    $xml=simplexml_load_file('http://shop4shop.pwrs.ru/export_data/price_354501.xml');
    // tires
    foreach ($xml->tires as $tires)
    {
      $all_rec++;
      preg_match_all("#(Z?R)(\d+(\,\d+)?)(C?)#i",iconv('utf-8','windows-1251',$tires->diameter),$dm,PREG_SET_ORDER);
      $model=iconv('utf-8','windows-1251',$tires->model);
      $model=" ".$model." ";
      $model=str_ireplace(" SERIE "," ",$model);
      $model=" ".$model." ";
      $xl=ReinForced($model);
      $model=" ".$model." ";
      $gr=Grnx($model);
      $model=" ".$model." ";
      $model=str_ireplace(" mi "," ",$model);
      $model=" ".$model." ";
      $model=str_ireplace(" go "," ",$model);
      $model=" ".$model." ";
      $model=str_ireplace(" ш "," ",$model);
      $model=" ".$model." ";
      $model=str_ireplace(" tl "," ",$model);
      if(stripos($model,"hakka")==false)
      {
        $model=" ".$model." ";
        $model=str_ireplace(" c "," ",$model);
      }
      $model=" ".$model." ";
      $model=str_ireplace(" dd "," ",$model);
      $model=" ".$model." ";
      $model=str_ireplace(" fr "," ",$model);
      $model=trim($model);
      if(!$tires->width || !$tires->diameter || !$tires->model)
      {
        $error_rec++;
        continue;
      }
      $prof=iconv('utf-8','windows-1251',$tires->width).(iconv('utf-8','windows-1251',$tires->height)?"/".iconv('utf-8','windows-1251',$tires->height):"");
      $sql="insert into power (id,p_w,p_h,zr,diam,diam_c,gruz,speed,price_name,model,xl,om,run,gr,brand,seas,ship,price,t1,prof) values (";
      $sql.="'".iconv('utf-8','windows-1251',$tires->cae)."','".iconv('utf-8','windows-1251',$tires->width)."','".iconv('utf-8','windows-1251',$tires->height)."',";
      $sql.="'".$dm[0][1]."','R".$dm[0][2]."','".$dm[0][4]."',";
      $sql.="'".iconv('utf-8','windows-1251',$tires->load_index)."','".iconv('utf-8','windows-1251',$tires->speed_index)."','".iconv('utf-8','windows-1251',$tires->model)."',";
      $sql.="'".$model."',".$xl.",'',0,".$gr.",";
      $sql.="'".iconv('utf-8','windows-1251',$tires->brand)."','".iconv('utf-8','windows-1251',$tires->is_summer)."','".iconv('utf-8','windows-1251',$tires->is_studded)."',".iconv('utf-8','windows-1251',$tires->price_wholesale).",1,'".$prof."');";
      if (mysql_query($sql))  $load_rec++;
      else $error_rec++;
    }
    //return $str;

    //return $str;
    $str.="<ul class=\"process\"><li>Всего записей - {$all_rec};</li><li>Загружено записей - {$load_rec};</li><li>Ошибок - {$error_rec};</li>";
     mysql_query("delete power from power LEFT JOIN total_suppl ON power.id = id_tov_sup WHERE id_tov IS NOT NULL;");
    $str.= "<li>Удалил записи, которые уже есть в справочнике (".mysql_affected_rows().") строк;</li>";
    mysql_query("delete from `power` WHERE brand like '% Мото%'");
    $str.="<li>Удалены мотошины ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join omolog on concat(' ',power.model,' ') like concat('% ',omolog.var,' %') set power.om=omolog.om, model=REPLACE(LOWER(model),LOWER(concat(omolog.var)),'') WHERE omolog.var is not null");
    $str.="<li>Шин с омологациями ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set om='*',model=REPLACE(model,'*',' ') WHERE model like '%*%'");
    $str.="<li>Шин с омологациями (*)".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join run_flat on concat(power.model,' ') like concat('% ',run_flat.var,' %') set power.run=1, model=REPLACE(LOWER(model),LOWER(concat(' ',run_flat.var)),'') WHERE run_flat.var is not null");
    $str.="<li>Шин Run Flat ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' ml',''),info=concat(info,' ml') WHERE concat(power.model,' ') like '% ml %'");
    $str.="<li>Удаление ML (не определено) ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' fi/iv',''),info=concat(info,' fi/iv') WHERE concat(power.model,' ') like '% fi/iv %'");
    $str.="<li>Удаление FI/IV (не определено) ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' lrc',''),info=concat(info,' lrc') WHERE concat(power.model,' ') like '% lrc %'");
    $str.="<li>Удаление lrc ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' lrd',''),info=concat(info,' lrd') WHERE concat(power.model,' ') like '% lrd %'");
    $str.="<li>Удаление lrd ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' lre',''),info=concat(info,' lre') WHERE concat(power.model,' ') like '% lre %'");
    $str.="<li>Удаление lre ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' rwl',''),info=concat(info,' rwl') WHERE concat(power.model,' ') like '% rwl %'");
    $str.="<li>Удаление rwl ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' owl',''),info=concat(info,' owl') WHERE concat(power.model,' ') like '% owl %'");
    $str.="<li>Удаление owl ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' studded',''),ship='шип' WHERE concat(power.model,' ') like '% STUDDED '");
    $str.="<li>Удаление studded ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' stud',''),ship='шип' WHERE concat(power.model,' ') like '% STUD '");
    $str.="<li>Удаление stud ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' sd',''),ship='шип' WHERE concat(power.model,' ') like '% sd '");
    $str.="<li>Удаление sd ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),'.',' ') WHERE model like '%.%'");
    $str.="<li>Убрало точки".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set ms=1,model=REPLACE(lcase(model),' ms',' ') WHERE model like '% MS%'");
    $str.="<li>MS ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set ms=1,model=REPLACE(lcase(model),' m+s',' ') WHERE model like '% M+S%'");
    $str.="<li>Еще MS ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=REPLACE(model,'CORDIANT',''),brand='CORDIANT' where model like '%CORDIANT%' and brand='яшз'");
    $str.="<li>Изменение Cordiant ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=REPLACE(UCASE(model),UCASE(brand),'') where concat(' ',model,' ') LIKE concat('% ',brand,' %')");
    $str.="<li>Удаление названия бренда из названия модели ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=REPLACE(UCASE(model),'ш','') where ship='шип' and  model like '%ш%'");
    $str.="<li>Удалил букву <ш> ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join mfs on concat(power.model,' ') like concat('% ',mfs.name,' %') set power.obod=mfs.name, model=REPLACE(LOWER(model),LOWER(concat(' ',mfs.name)),'') WHERE mfs.name is not null");
    $str.="<li>Шины с защитой обода ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=trim(REPLACE(model,'GO','')) where brand='BFGoodrich' and  model like '%GO'");
    $str.="<li>Убрал GO  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=trim(REPLACE(model,' 1','')) where brand='Dunlop' and  model like '% 1%'");
    $str.="<li>Убрал 1 у данлопа  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=trim(REPLACE(model,'  ',' ')) where model like '%  %'");
    $str.="<li>Убрал линшие пробелы  ".mysql_affected_rows()." строк;</li></ul>";
    //пернос данных
   // return $str;
    $str.=WorkThisPower(2,$typedata);
    return $str;
 }
 function GetPowerXmlCnt()
  {
    $all_rec=0;
    $load_rec=0;
    $error_rec=0;
    $xml=simplexml_load_file('http://shop4shop.pwrs.ru/export_data/rest.xml');
    // tires
    mysql_query("update total_suppl set cnt_sup=0 where id_sup=2");
    $stral="<ul><li>Обнулил наличие Пауэра ".mysql_affected_rows()." строк;</li>";
    foreach ($xml->tires as $tires)
    {
      $all_rec++;
      $id=iconv('utf-8','windows-1251',$tires->cae);
      $cnt=trim(str_ireplace("более ","",iconv('utf-8','windows-1251',$tires->rest_wholesale)));
      if($cnt>0)
      {
        //echo  "update total_suppl set cnt_sup=".$cnt." where id_sup=2 and id_tov_sup='".$id."'";
        mysql_query("update total_suppl set cnt_sup=".$cnt." where id_sup=2 and id_tov_sup='".$id."'");
       $load_rec++;
      }
      else
        $error_rec++;
    }
    $stral.="<li>Всего записей - {$all_rec};</li><li>Загружено записей - {$load_rec};</li><li>Ошибок - {$error_rec};</li></ul>";
    return $stral;
 }
 function GetUnipol()
  {
    if(mysql_query("delete from power;")) echo "Временная таблица очищена.<br/>";
    global $preg;
    global $myFile;
   // global $delimiter;
    $all_rec_t=0;
    $load_rec_t=0;
    $error_rec_t=0;
    $all_rec_d=0;
    $load_rec_d=0;
    $error_rec_d=0;
    $str="<table id=\"result\">";
    $str.="<tr><td>Код</td><td>Название</td><td>Производитель</td><td>Модель</td><td>Сезонность</td><td>Профиль-ш</td><td>Профиль-в</td><td>Диаметр</td><td>Индекс-г</td><td>Индекс-с</td><td>ZR</td><td>шип</td>
        <td>Extra load</td><td>C</td><td>RunFlat</td><td>Side</td><td>LightTrack</td><td>Green</td><td>Омологация</td><td>Товар</td></tr>";
    while($data = fgetcsv($myFile, 1024,';'))
    {
      if($data[0]=="ШИНЫ")
      {
        $ffl=3;
        echo "<tr><td colspan=\"20\">Шины</td></tr>";
      }
      if($data[0]=="ДИСКИ")
      {
        $ffl=4;
        echo "<tr><td colspan=\"20\">Диски</td></tr>";
      }
      if ($data[1]=='' || $data[1]=='Тип' || $data[1]=='Погрузчики'  || $data[1]=='Грузовые' || $data[1]=='Сельскохозяйственные') continue;;
      if ($data[0]=="NORDMAN") $data[0]="NOKIAN";
      if ($data[0]=="CORDIANT")
      {
        if(strpos($data[7],"МАТАДОР-ОМСКШИНА")) $data[0]="МАТАДОР-ОМСКШИНА";
        if(strpos($data[7],"ЯШЗ")) $data[0]="ЯШЗ";
      }
      if($ffl==3)
      {
        $data[5]=trim(DelProb($data[5]));
        preg_match_all($preg[$ffl],$data[5],$rasmer,PREG_SET_ORDER);
        $ss=str_replace(" С "," C ",$data[9]);
        $ss=" ".$ss." ";
        $gr=Grnx($ss);
        $ss=trim(DelProb($ss));
        preg_match_all("#".$data[5]."(\s?(C|LT)\s)?(\s?\(?((\d+)?(/(\d+))?)?(\w{0,2})?(\(?(\d+)?(\w{0,2})?\)?\)?)?\s+)?(.*)".$data[0]."(.*)?#i",$ss,$return,PREG_SET_ORDER);
        $new=" ".$return[0][13]." ";
        $new=str_ireplace(" fr "," ",$new);
        $return[0][13]=trim(DelProb($new));
        $new=" ".$return[0][12]." ";
        $xl=ReinForced($new);
        $new=" ".$new." ";
        $om=Recomended($new);
        $new=" ".$new." ";
        $rof=RunFlat($new);
        $new=" ".$new." ";
        $sh=Ship($new);
        $model=trim(DelProb($new));
        preg_match_all('#(\d*)\s*(\d*)#i',$data[12],$ret,PREG_SET_ORDER);
        if($data[13]=="Да")
          $ret1[0][1]=21;
        else
          preg_match_all('#(\d+)#i',$data[13],$ret1,PREG_SET_ORDER);
        if($ret1[0][1])
        {
          $all_rec_t++;
          if($rasmer[0][1]!="" && $rasmer[0][5]!="" && $model!="")
          {
            $load_rec_t++;
            $sql="insert into power (id,price_name,brand,model,tp,seas,p_w,p_h,diam,gruz,speed,zr,ship,xl,diam_c,run,side,lt,gr,om,tov,cnt,m01,m02,m03,m04,m05,m06,m07,m08,m09,m10,m11,m12) values ('".
            "unip".($load_rec_t+$all_rec_d)."','".$data[7]."','".$data[0]."','".$model."','".$data[1]."','".$data[3]."','".$rasmer[0][1]."','".$rasmer[0][3]."','".$rasmer[0][5]."',
            '".trim($return[0][5].($return[0][7]?"/".$return[0][7]:""))."','".trim($return[0][8]." ".$return[0][11])."','".($return[0][8]=="ZR"?"ZR":"R")."','".$sh."','".$xl."','".($return[0][2]=="C"?"C":"")."','".$rof."','','".($return[0][2]=="LT"?"LT":"")."',0,'".$om."','шины',".$ret1[0][1];
            for($i=1;$i<13;$i++) $sql.=",".$ret[0][1].$ret[0][2];
            $sql.=")";
            mysql_query($sql);
            //echo $ss;
          }
          else
          {
            $error_rec_t++;
            $str.="<tr><td>"."unip".($load_rec_t+$all_rec_d)."</td><td>".$data[7]."</td><td>".$data[0]."</td><td>".$model."</td><td>".$data[3]."</td><td>".$rasmer[0][1]."</td>
            <td>".$rasmer[0][3]."</td><td>".$rasmer[0][5]."</td><td>".trim($return[0][5].($return[0][7]?"/".$return[0][7]:""))." ".trim($return[0][8]." ".$return[0][11])."</td><td>".($return[0][8]=="ZR"?"ZR":"R")."</td><td>{$sh}</td><td>".$xl."</td>
            <td>".($return[0][2]=="C"?"C":"")."</td><td>".$rof."</td><td>-</td><td>".($return[0][2]=="LT"?"LT":"")."</td><td>0</td><td>-</td><td>шины</td></tr>";
          }
        }
      }
      else
      {
        $ss=str_replace("К&К","K&K",$data[7]);
        if($data[0]=="ОРИГИНАЛ ДИЗАЙН") $ss=substr($ss,0,strpos($ss,"ОРИГИНАЛ")-1).$data[0];
        preg_match_all($preg[$ffl],$data[6],$rtrn,PREG_SET_ORDER);
        preg_match_all("#".trim($data[5])."[xх](\d+([\,\.]\d*)?)\s+".$data[6]."(\s+ET\s?(\d+([\,\.]\d*)?))?(\s+d(\d+([\,.]\d*)?))?(.*)\s".$data[0]."(.*)?#i",$ss,$return,PREG_SET_ORDER);
        preg_match_all('#(\d*)\s*(\d*)#i',$data[10],$ret,PREG_SET_ORDER);
        preg_match_all('#(\d+)#i',$data[11],$ret1,PREG_SET_ORDER);
        if($ret1[0][1])
        {
          $all_rec_d++;
          if($return[0][1]!="" && $return[0][9]!="")
          {
            $load_rec_d++;
            $sql="insert into power (id,price_name,brand,model,tp,seas,p_w,p_h,diam,gruz,speed,zr,ship,xl,diam_c,run,side,lt,gr,om,tov,cnt,m01,m02,m03,m04,m05,m06,m07,m08,m09,m10,m11,m12) values ('".
            "unip".($load_rec_t+$all_rec_d)."','".$data[7]."','".$data[0]."','".$return[0][9]."','".$data[1]."','','".$return[0][1]."','','".$data[5]."',
            '".trim($rtrn[0][1]." ".$rtrn[0][7])."','".$return[0][7]."','','','','".trim($return[0][4])."','','','',0,'','диски',".$ret1[0][1];
            for($i=1;$i<13;$i++) $sql.=",".$ret[0][1].$ret[0][2];
            $sql.=")";
            mysql_query($sql);
          }
          else
          {
            $error_rec_d++;
            $str.="<tr><td>"."unip".($load_rec_t+$all_rec_d)."</td><td>".$data[7]."</td><td>".$data[0]."</td><td>".$return[0][9]."</td><td>".$data[1]."</td><td>-</td><td>".$return[0][1]."</td>
            <td>-</td><td>".$data[5]."</td><td>".trim($rtrn[0][1]." ".$rtrn[0][7])." ".$return[0][7]."</td><td>-</td><td>-</td><td>-</td>
            <td>".trim($return[0][4])."</td><td>-</td><td>-</td><td>-</td><td>0</td><td>-</td><td>диски</td></tr>";
          }
        }
      }
    }
    fclose($myFile);
    $str.="</table>";
    echo "<ul><li>Всего записей - ".$all_rec_t."(tyres)+".$all_rec_d."(disks)=".($all_rec_t+$all_rec_d).";</li>
    <li>Загружено записей - ".$load_rec_t."(tyres)+".$load_rec_d."(disks)=".($load_rec_t+$load_rec_d)."</li>
    <li>Ошибок - ".$error_rec_t."(tyres)+".$error_rec_d."(disks)=".($error_rec_t+$error_rec_d)."</li></ul>";
    if($error_rec_t+$error_rec_d) echo $str;
      mysql_query("update power left join tab2a on tp=tb2_nm1 set t2=tb2_id");
      mysql_query("update power left join tab3a on brand=tb3_nm set t3=tb3_id");
      mysql_query("update power left join tab7a on gruz=tb7_nm set t7=tb7_id");
      mysql_query("update power left join tab8a on speed=tb8_nm set t8=tb8_id");
      mysql_query("update power set t9=3 where ship=1");

      mysql_query("update power left join tab10a on seas=tb10_nm set t10=tb10_id");
      mysql_query("update `power` set model=trim(replace(LOWER(model),' fr','')) WHERE LOWER(model) like '% fr'");
      mysql_query("update `power` set model=trim(replace(LOWER(model),' lrc','')) WHERE LOWER(model) like '% lrc'");
      mysql_query("update `power` set model=trim(replace(LOWER(model),' lre','')) WHERE LOWER(model) like '% lre'");
      mysql_query("update `power` set model=trim(replace(LOWER(model),'4х4','4x4')) WHERE LOWER(model) like '%4х4%'");
      mysql_query("update `power` set model=trim(replace(LOWER(model),' owl','')) WHERE LOWER(model) like '% owl'");
      mysql_query("update `power` set model=replace(LOWER(model),'kelly ','') WHERE LOWER(model) like 'kelly %'");
      mysql_query("update `power` set model=replace(LOWER(model),'*',''),om='*' WHERE LOWER(model) like '%*'");
      mysql_query("update `power` set model=replace(LOWER(model),'*',''),om='*' WHERE LOWER(model) like '%*'");
      mysql_query("update `power` set model=replace(LOWER(model),' g1','') WHERE LOWER(model) like '% g1' and brand='Michelin'");
      mysql_query("update `power` set model=replace(LOWER(model),' no',''),om='N0' WHERE LOWER(model) like '% no'");
      mysql_query("update `power` set model=replace(LOWER(model),' tl','') WHERE LOWER(model) like '% tl'");
      mysql_query("update power left join tab4a on trim(replace(replace(replace(LOWER(tab4a.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ','')) set power.t4=tab4a.tb4_id where tab4a.tb4_id is not null and (power.t4 is null or power.t4=0);");
      mysql_query("update power left join tab4a on trim(replace(replace(replace(LOWER(tab4a.tb4_nm1),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ','')) set power.t4=tab4a.tb4_id where tab4a.tb4_id is not null and (power.t4 is null or power.t4=0);");
      mysql_query("update power left join tab4a on trim(replace(replace(replace(LOWER(tab4a.tb4_nm2),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ','')) set power.t4=tab4a.tb4_id where tab4a.tb4_id is not null and (power.t4 is null or power.t4=0);");
      mysql_query("update power left join tab4a on trim(replace(replace(replace(LOWER(tab4a.tb4_nm3),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ','')) set power.t4=tab4a.tb4_id where tab4a.tb4_id is not null and (power.t4 is null or power.t4=0);");
      mysql_query("insert into totala(tab2_id,tab3_id,tab4_id,p_width,p_height,tab6,tab7_id,tab8_id,tab9_id,tab10_id,zr,run,price,cnt,dc,gr,om,supplier) (select t2,t3,t4,p_w,p_h,diam,t7,t8,t9,t10,zr,run,price,cnt,diam_c,gr,om,2 from power where t2<>0 and t3<>0 and t4<>0 and p_w<>'' and diam<>'' and price<>0 and cnt<>0)");
      return;
  }
  function GetMVOTyreSum($typedata)
  {
    if(mysql_query("delete from power;"))
    $str="Временная таблица очищена.<br/>";
    global $preg;
    global $myFile;
    $all_rec_t=0;
    while($data = fgetcsv($myFile, 1024,';'))
    {
      if($data[7]==0) continue;
      $id=$data[1];
      $brand=$data[2];
      $diam=$data[4];
      preg_match_all("#((\d{3})(\/(\d{2}))?)".$diam."#i",$data[3],$razmer,PREG_SET_ORDER);
      $prof=$razmer[0][1];
      $profw=$razmer[0][2];
      $profh=$razmer[0][4];
      preg_match_all("#".$prof.$diam."(C)?(\s(\d{2,3}(\/(\d{2,3}))?)(\w{1,2}))?(\s\((\d{2,3}(\/(\d{2,3}))?)(\w{1,2})\))?(\sTL)?(\sXL)?(\sFR)?(\sML)?(.*)#i",trim(DelProb($data[6])),$mod,PREG_SET_ORDER);
      $xl=0;
      if($mod[0][13]) $xl=1;
      $info="";
      if($mod[0][14]) $info.=$mod[0][15];
      if($mod[0][15]) $info.=$mod[0][16];
      $model=trim(DelProb($mod[0][16]));
      $name=$data[6];
      $cnt=$data[7];
      $price=$data[8];
      $all_rec_t++;
      $sql="insert into power (id,p_w,p_h,zr,diam,diam_c,gruz,speed,price_name,model,xl,brand,seas,ship,price,t1,prof,gruz1,speed1,cnt) values (";
      $sql.="'".iconv('utf-8','windows-1251',$id)."','".iconv('utf-8','windows-1251',$profw)."','".iconv('utf-8','windows-1251',$profh)."',";
      $sql.="'R','R".substr($diam,1)."','".$mod[0][1]."','".iconv('utf-8','windows-1251',$mod[0][3])."','".iconv('utf-8','windows-1251',$mod[0][6])."','".iconv('utf-8','windows-1251',$data[6])."',";
      $sql.="'".$model."',".$xl.",'".iconv('utf-8','windows-1251',$brand)."','зима','',".iconv('utf-8','windows-1251',$price).",1,'".$prof."','".iconv('utf-8','windows-1251',$mod[0][8])."','".iconv('utf-8','windows-1251',$mod[0][11])."',".(int)$data[7].");";
      mysql_query($sql);
    }
    fclose($myFile);
    //return;
    // блок обработки данных, уникальный для каждого прайса
    $str.="<ul class=\"process\"><li>Всего записей - ".$all_rec_t.";</li>";

    mysql_query("delete power from power LEFT JOIN total_suppl ON power.id = id_tov_sup WHERE id_tov IS NOT NULL;");
    $str.= "<li>Удалил записи, которые уже есть в справочнике (".mysql_affected_rows().") строк;</li>";

    mysql_query("update `power` set model=REPLACE(LOWER(model),' #','') WHERE power.model like '% #'");
    $str.= "<li>Удаление # ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' dd',''),ship='шип' WHERE concat(power.model,' ') like '% dd '");
    $str.= "<li>Определение шипованности ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' sd',''),ship='шип' WHERE concat(power.model,' ') like '% sd '");
    $str.= "<li>Удаление sd ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join omolog on concat(power.model,' ') like concat('% ',omolog.var,' %') set power.om=omolog.om, model=REPLACE(LOWER(model),LOWER(concat(' ',omolog.var)),'') WHERE omolog.var is not null");
    $str.= "<li>Шин с омологациями ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),'*',' ') WHERE power.model like '%*%'");
    $str.= "<li>Заменил * на пробел ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join run_flat on concat(power.model,' ') like concat('% ',run_flat.var,' %') set power.run=1, model=REPLACE(LOWER(model),LOWER(concat(' ',run_flat.var)),'') WHERE run_flat.var is not null");
    $str.= "<li>Шин Run Flat ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=trim(REPLACE(model,'  ',' ')) where model like '%  %'");
    $str.= "<li>Убрал линшие проелы  ".mysql_affected_rows()." строк;</li></ul>";
    $str.=WorkThisPower(1,$typedata);
    mysql_query("update total   power set model=trim(REPLACE(model,'  ',' ')) where model like '%  %'");
    $str.= "<li>Убрал линшие проелы  ".mysql_affected_rows()." строк;</li></ul>";
    return $str;
  }
  function GetMVODiscs($typedata)
  {
    if(mysql_query("delete from power;"))
    $str="Временная таблица очищена.<br/>";
    global $preg;
    global $myFile;
    $all_rec_t=0;
    while($data = fgetcsv($myFile, 1024,';'))
    {
      if($typedata=="devino")
      {

        preg_match_all("#(\d+)#i",DelProb($data[20]),$cntt,PREG_SET_ORDER);
        $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
        preg_match_all("#(\d*)#i",DelProbAll($data[14]),$prss,PREG_SET_ORDER);
        $price=($prss[0][1]>0?$prss[0][1]:0);
        if($cnt==0 || $price==0) continue;
        $id=$data[3];
        $brand=$data[4];
        $diam=$data[9];
        $model=$data[5];
        $vil=$data[8];
        $stup=$data[11];
        preg_match_all("#(.*)x".$diam."#i",DelProbAll($data[6]),$shrr,PREG_SET_ORDER);
        $shir=$shrr[0][1];
        preg_match_all("#(.*)/(.*)#i",DelProbAll($data[7]),$pcd,PREG_SET_ORDER);
        $otv=$pcd[0][1];
        $dcko=$pcd[0][2];
        $color=$data[10];
      }
      if($typedata=="rial")
      {
        preg_match_all("#(\d+)#i",DelProb($data[15]),$cntt,PREG_SET_ORDER);
        $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
        preg_match_all("#(\d*)#i",DelProbAll($data[12]),$prss,PREG_SET_ORDER);
        $price=($prss[0][1]>0?$prss[0][1]:0);
        if($cnt==0 || $price==0) continue;
        $id=$data[1];
        $brand=$data[3];
        $diam=$data[6];
        $model=$data[4];
        $vil=$data[8];
        $stup=$data[9];
        $shir=$data[5];
        preg_match_all("#(.*)\*(.*)#i",DelProbAll($data[7]),$pcd,PREG_SET_ORDER);
        $otv=$pcd[0][1];
        $dcko=$pcd[0][2];
        $color=$data[10];
      }
      $all_rec_t++;
      $sql="insert into power (id,diam,gruz,speed,price_name,model,brand,seas,ship,price,t1,prof,cnt,p_w,tp) values (";
      $sql.="'".$id."','".$diam."','".$otv."','".$dcko."','','".$model."','".$brand."','Литой','".$vil."',".$price.",2,'".$shir."',".$cnt.",'".$stup."','".$color."');";
      mysql_query($sql);
    }
    fclose($myFile);
    $str.="<ul class=\"process\"><li>Всего записей - ".$all_rec_t.";</li>";
    mysql_query("update power left join tab3 ON tb3_nm = brand and tb3_tov_id=t1 set t3=tb3_id where tb3_nm is not null");
    $str.= "<li>Обновил бренды  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set prof=replace(prof,'.',',')");
    $str.= "<li>Заменил . на , в ширине  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab5 ON tb5_nm = replace(prof,',0','') and tb5_tov_id=t1 set t5=tb5_id where tb5_nm is not null");
    $str.= "<li>Обновил ширину диска  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab6 ON tb6_nm = diam and tb6_tov_id=t1 set t6=tb6_id where tb6_nm is not null");
    $str.= "<li>Обновил диаметры ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab7 on power.gruz=tab7.tb7_nm and tb7_tov_id=t1 set t7=tab7.tb7_id;");
    $str.= "<li>Обновил количество отверстий  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set speed=replace(speed,'.',',')");
    $str.= "<li>Заменил . на , в сверловке  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab8 on power.speed=tab8.tb8_nm and tb8_tov_id=t1 set t8=tb8_id;");
    $str.= "<li>Обновил сверловку ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set ship=replace(ship,'.',',')");
    $str.= "<li>Заменил . на , в вылете ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab9 on power.ship=tab9.tb9_nm and tb9_tov_id=t1 set t9=tb9_id;");
    $str.= "<li>Обновил вылет ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab10 on TRIM(LCASE(seas))=LCASE(tb10_nm) and tb10_tov_id=t1 set t10=tb10_id;");
    $str.= "<li>Обновил тип ".mysql_affected_rows()." строк;</li>";
    if($typedata=="devino")
    {
      mysql_query("update power set tp=replace(tp,'ё','е');");
      $str.= "<li>Обновил ё ".mysql_affected_rows()." строк;</li>";
      mysql_query("update power set tp=replace(tp,'(В)','(B)');");
      $str.= "<li>Обновил (В) ".mysql_affected_rows()." строк;</li>";
      mysql_query("update power left join tab2 on TRIM(LCASE(tp)) like concat('%',LCASE(translit)) set t2=tb2_id;");
      $str.= "<li>Обновил цвет ".mysql_affected_rows()." строк;</li>";
    }
    if($typedata=="rial")
    {
      mysql_query("update power set tp=replace(tp,'graphi','graphite') where tp='graphi';");
      $str.= "<li>Обновил graphi ".mysql_affected_rows()." строк;</li>";
      mysql_query("update power set tp=replace(tp,'graphit','graphite') where tp='graphit';");
      $str.= "<li>Обновил graphit ".mysql_affected_rows()." строк;</li>";
      mysql_query("update power set tp=replace(tp,'graphit-','graphite-');");
      $str.= "<li>Обновил graphit- ".mysql_affected_rows()." строк;</li>";
      mysql_query("update power set tp=replace(tp,'silber','silver');");
      $str.= "<li>Обновил silber ".mysql_affected_rows()." строк;</li>";
     mysql_query("update power left join tab2 on TRIM(LCASE(tp))=LCASE(tb2_nm) and brid=t3 set t2=tb2_id;");
      $str.= "<li>Обновил цвет ".mysql_affected_rows()." строк;</li>";
    }
    mysql_query("update power set p_w=replace(p_w,'.',',')");
    $str.= "<li>Заменил . на , в ступице ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab12 on TRIM(LCASE(p_w))=LCASE(tb12_nm) and tb12_tov_id=t1 set t71=tb12_id;");
    $str.= "<li>Обновил ступицу ".mysql_affected_rows()." строк;</li>";
    // обработка моделей
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ','')) set t4=tb4_id WHERE tb4_nm IS NOT NULL");
    $str.="<li>Обновил модели < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $str.="<li>Обновил модели с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update `power` left join synonims on power.model like concat('% ',snm) or power.model like concat(snm,' %') or power.model like concat('% ',snm,' %') set model=REPLACE(LOWER(model),LOWER(synonims.snm),synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
    $str.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))
    set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
    $str.="<li>Обновил модели после замены синонимов 2 < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $str.="<li>Обновил модели после замены синонимов 2 с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update `power` left join synonims on power.model like concat('% ',snm) or power.model like concat(snm,' %') or power.model like concat('% ',snm,' %') set model=REPLACE(LOWER(model),LOWER(synonims.snm),synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
    $str.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join synonims on power.model like concat('% ',snm) or power.model like concat(snm,' %') or power.model like concat('% ',snm,' %') set model=REPLACE(LOWER(model),LOWER(synonims.snm),synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
    $str.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))
    set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
    $str.= "<li>Обновил модели после замены синонимов 2 < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $str.= "<li>Обновил модели после замены синонимов 2 с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power left join synonims on trim(lcase(power.model))=trim(lcase(snm)) LEFT JOIN tab4 ON tb4_id = t4_id and synonims.tp=1 set model=tb4_nm where tb4_id is not null and t4=0");
    $str.= "<li>Замена синонимов 1- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))
    set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
    $str.= "<li>Обновил модели после замены синонимов 1 < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $str.= "<li>Обновил модели после замены синонимов 1 с удалением < ".mysql_affected_rows()." > строк;</li>";
//обработка tid
    mysql_query("update power LEFT JOIN total_suppl ON power.id = id_tov_sup set tid=id_tov WHERE id_tov IS NOT NULL;");
    $str.= "<li>Обновил tid по id поставщика ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8  AND total.tab9_id = power.t9 AND total.tab12_id = power.t71
     AND total.tab2_id = power.t2 set tid=total_id WHERE total_id IS NOT NULL;");
    $str.= "<li>Обновил tid по параметрам ".mysql_affected_rows()." строк;</li>";
// вставка новых позиций в total
    mysql_query("insert into total (tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab8_id,tab9_id,tab10_id,tab12_id)
    (select t1,t2,t3,t4,t5,t6,t7,t8,t9,t10,t71 from power WHERE tid=0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0)");
    $str.= "<li>Вставили новый записи в справочник ".mysql_affected_rows()." строк;</li>";
    mysql_query("update total LEFT JOIN(SELECT total_id AS tid, ifnull( concat( ' ', tab2.translit ) , '' ) t2mn, tb3_nm AS t3nm, tb4_nm AS t4nm, tb5_nm AS t5nm, tb6_nm AS t6_nm, t7.tb7_nm AS mn7, t8.tb8_nm AS mn8, ifnull( concat( ' ET', tb9_nm ) , '' ) AS mn9, ifnull( concat( ' D', tb12_nm ) , '' ) AS mn12
    FROM total LEFT JOIN tab2 ON tab2_id = tb2_id LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id LEFT JOIN tab5 ON tab5_id = tb5_id
    LEFT JOIN tab6 ON tab6_id = tb6_id LEFT JOIN tab7 AS t7 ON tab7_id = t7.tb7_id LEFT JOIN tab8 AS t8 ON tab8_id = t8.tb8_id LEFT JOIN tab9 ON tab9_id = tb9_id
    LEFT JOIN tab12 ON tab12_id = tb12_id WHERE all_name IS NULL) AS tb1 ON total_id = tb1.tid set all_name=concat( t3nm, ' ', t4nm, ' ', t5nm, 'x', t6_nm, ' ', mn7, '/', mn8, mn9, mn12, t2mn )
    WHERE total.all_name IS NULL AND tab1_id =2");
    $str.= "<li>Обновил all_name ".mysql_affected_rows()." строк;</li>";
// обработка tid
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8  AND total.tab9_id = power.t9 AND total.tab12_id = power.t71
     AND total.tab2_id = power.t2 set tid=total_id WHERE total_id IS NOT NULL;");
    $str.= "<li>Обновлили tid у вставленных записей ".mysql_affected_rows()." строк;</li>";
    $res=mysql_query("select t3 from power group by t3");
    $sql="";
    while($brb=mysql_fetch_object($res))
      $sql.=" and tab3_id=".$brb->t3;
    mysql_query("update total_suppl left join total on total_id=id_tov set cnt_sup=0 where  id_sup=1".$sql);
    $str.= "<li>Обнуление количества у поставщиков ".mysql_affected_rows()." строк;</li>";
// вставка новых позиций в таблицу поставщиков
    mysql_query("INSERT INTO total_suppl(id_tov,id_sup,cnt_sup,prs_sup,id_tov_sup)(select tid,1,power.cnt,power.price,power.id from power left join total_suppl on id_sup=1 and tid=id_tov where tid>0 and total_suppl.id_tov is null)");
    $str.= "<li>Добавили записи в таблицу с ценами и количеством поставщиков".mysql_affected_rows()." строк;</li>";
// обновление позиции поставщиков
    mysql_query("update total_suppl left join power on id_sup=1 and tid=id_tov set cnt_sup=power.cnt,prs_sup=power.price where tid>0 and power.id is not null");
    $str.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков".mysql_affected_rows()." строк;</li></ul>";
    $str.="<a href=\"/obrabotka.html\">Обработка не отработанных позиций</a>";
    return $str;
  }
  function GetKolRad1()
  {
    if(mysql_query("delete from power;"))
    $str="<ul class=\"process\"><li>Временная таблица очищена.</li>>";
    global $myFile;
    $all_rec=0;
    $brand="";
    while($data = fgetcsv($myFile, 1024,';'))
    {
      if(strpos($data[1],"Вставка")!==false) continue;
      if(strpos($data[1],"Наклейка")!==false) continue;
      if(strpos($data[1],"Комп.")!==false) continue;
      if(strpos($data[1],"комп.")!==false) continue;
      if(strpos($data[1],"Крючок")!==false) continue;
      if(strpos($data[1],"гайка")!==false) continue;
      if(stripos($data[1],"колеса")!==false)
      {
        if(strpos($data[1],"Alutec"))
        {
          if($brand!="Alutec" && $brand!="")
          {

          }
          $brand="Alutec";
          $regstr="#Alutec\s(.*)\s(\d+([\.\,]\d)?)x(\d{1,2})\s(\d)\/\s?(\d{2,3}([\.\,]\d)?)\sET((-)?\d{1,2}([\.\,]\d{1,2})?)\sD(\d{1,3}([\.\,]\d{1,2})?)\s?(.*)?#i";
        }
        if(strpos($data[1],"Antera")) $brand="Antera";
        if(strpos($data[1],"ATS")) $brand="ATS";
        if(strpos($data[1],"Borbet")) $brand="Borbet";
        if(strpos($data[1],"MAK")) $brand="MAK";
        if(strpos($data[1],"OZ")) $brand="OZ";
        continue;
      }
      preg_match_all("#(\d+)#i",DelProb($data[3]),$cntt,PREG_SET_ORDER);
      $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
      if($cnt==0 && $typedata==1)
      {
        preg_match_all("#(\d+)#i",DelProb($data[4]),$cntt,PREG_SET_ORDER);
        $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
      }
      $data[2]=str_ireplace("'","",$data[2]);
      preg_match_all("#(\d*)#i",DelProbAll($data[2]),$prss,PREG_SET_ORDER);
      $price=($prss[0][1]>0?$prss[0][1]:0);
      if($cnt==0 || $price==0)  //$str.="<li>Всего записей <b>".$brand."</b> - ".$all_rec_t.";</li>";
      {
/*        if($typedata==1)
          preg_match_all("#Колеса:\s+Литые\s+(.*)\s+\((Германия|Италия)\)#i",$data[1],$br,PREG_SET_ORDER);
        if($typedata==2)
          preg_match_all("#Колеса:\s+Литые?\s+(.*)#i",$data[1],$br,PREG_SET_ORDER);
        if($br[0][1])
        {
          $brand=$br[0][1];
          $type="Литой";
          $fl=1;
          if($brand=="КиК")
            $regstr="#".$brand."\s(.*)(\s\((.*)\))\s(\d+(,\d)?)x(\d{1,2})\s(\d)\/\s?(\d{2,3}([\.\,]\d)?)\sET((-)?\d{1,2}(\,\d{1,2})?)\sD(\d{1,3}(\,\d{1,2})?)\s(.*)\s[аА]рт.(.*)?#i";
          if($brand=="СКАД")
            $regstr="#".$brand."\s(.*)\s(\d+(,\d)?)x(\d{1,2})\s(\d)\/\s?(\d{2,3}([\.\,]\d)?)\sET((-)?\d{1,2}(\,\d{1,2})?)\sD(\d{1,3}(\,\d{1,2})?)\s(.*)\s[аА]рт.(.*)?#i";
          if($brand=="Евродиск")
            $regstr="#".$brand."\s+(\d+(,\d)?)Jx(\d{1,2})CH\s(\d)\/\s?(\d{2,3}([\.\,]\d)?)\sET((-)?\d{1,2}(\,\d{1,2})?)\sD(\d{1,3}(\,\d{1,2})?)\s?\((.*)\)#i";
          continue;
        }*/
        continue;
      }
      //$allnm=str_ireplace('.',',',$data[1]);
      //$allnm=str_ireplace(', ',' ',$allnm);
      preg_match_all($regstr,$data[1],$posit,PREG_SET_ORDER);
      if($posit[0][2])
      {
        $id=$data[0];
        $model=$posit[0][1];
        $shir=$posit[0][2];
        $diam=$posit[0][4];
        $otv=$posit[0][5];
        $dcko=$posit[0][6];
        $vil=$posit[0][8];
        $stup=$posit[0][11];
        $info=$posit[0][13];
        $info=trim($info);
      }
        /*if(!$posit[0][2])
        {
          preg_match_all("#".$brand."\s(.*)\s(\d+(,\d)?)x(\d{1,2})\s(\d)\/\s?(\d{2,3}([\.\,]\d)?)\sD-?(\d{1,3}(,\d{1,2})?)\sET((-)?\d{1,2}(\,\d{1,2})?)\s?(.*)?#i",$allnm,$posit,PREG_SET_ORDER);
          $id=$data[0];
          $model=$posit[0][1];
          $shir=$posit[0][2];
          $diam=$posit[0][4];
          $otv=$posit[0][5];
          $dcko=$posit[0][6];
          $vil=$posit[0][10];
          $stup=$posit[0][8];
          $info=$posit[0][13];
          $info=trim($info);
        }*/
      /*if($typedata==2)
      {
        preg_match_all("#".$brand."\s(.*)(\s\((.*)\))\s(\d+(,\d)?)x(\d{1,2})\s(\d)\/\s?(\d{2,3}([\.\,]\d)?)\sET((-)?\d{1,2}(\,\d{1,2})?)\sD(\d{1,3}(\,\d{1,2})?)\s(.*)\s[аА]рт.(.*)?#i",$allnm,$posit,PREG_SET_ORDER);
        if($posit[0][2])
        {
          $id=$data[0];
          $model=$posit[0][1];
          $shir=$posit[0][4];
          $diam=$posit[0][6];
          $otv=$posit[0][7];
          $dcko=$posit[0][8];
          $vil=$posit[0][10];
          $stup=$posit[0][13];
          $color=$posit[0][15];
        }
      }*/
      $all_rec_t++;
      //if($typedata==1)
      //{
        $sql="insert into power (id,diam,gruz,speed,price_name,model,brand,seas,ship,price,t1,prof,cnt,p_w,info) values (";
        $sql.="'".$id."','".$diam."','".$otv."','".$dcko."','".$data[1]."','".$model."','".$brand."','".$type."','".$vil."',".$price.",2,'".$shir."',".$cnt.",'".$stup."','".$info."');";
      /*}
      if($typedata==2)
      {
        $sql="insert into power (id,diam,gruz,speed,price_name,model,brand,seas,ship,price,t1,prof,cnt,p_w,tp) values (";
        $sql.="'".$id."','".$diam."','".$otv."','".$dcko."','".$data[1]."','".$model."','".$brand."','".$type."','".$vil."',".$price.",2,'".$shir."',".$cnt.",'".$stup."','".$color."');";
      }*/
      mysql_query($sql);
    }
    fclose($myFile);
  //  return;

    return $str;
  }
  function PowerKolRad($per,$brid,$post,$brnm)
  {
// первоначальная обработка данных
    mysql_query("update total_suppl left join total on total_id=id_tov set cnt_sup=0 where id_sup=".$post." and tab3_id=".$brid);
    $strr.= "<li>Обнуление количества у поставщиков ".$brnm." (".mysql_affected_rows().") строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=".$post." and power.id=id_tov_sup set cnt_sup=power.cnt,prs_sup=power.price where power.id is not null");
    $strr.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков по коду поставщика (".mysql_affected_rows().") строк;</li></ul>";
    mysql_query("delete power from power left join total_suppl on id_sup=".$post." and power.id=id_tov_sup where id_sup is not null");
    $strr.= "<li>Удалил (".mysql_affected_rows().") строк;</li>";
    mysql_query("update power left join tab3 ON tb3_nm = brand and tb3_tov_id=t1 set t3=tb3_id where tb3_nm is not null");
    $strr.= "<li>Обновил бренды (".mysql_affected_rows().") строк;</li>";
    if($brid==50)
    {
      mysql_query("update power set tp=replace(tp,' п/ш','')");
      $strr.= "<li>Обновил цвета  'п/ш'  (".mysql_affected_rows().") строк;</li>";
      mysql_query("update power set tp=replace(tp,'4R ','')");
      $strr.= "<li>Обновил цвета  '4R' (".mysql_affected_rows().") строк;</li>";
      mysql_query("update power set tp=replace(tp,' С570','')");
      $strr.= "<li>Обновил цвета  'c570'  ".mysql_affected_rows()." строк;</li>";
      mysql_query("update power set tp=replace(tp,' C570','')");
      $strr.= "<li>Обновил цвета  'c570'  ".mysql_affected_rows()." строк;</li>";
    }
    mysql_query("update power left join tab2 ON tab2.translit=concat('(',tp,')') and t3=brid set t2=tb2_id where tb2_id is not null");
    $strr.= "<li>Обновил цвета  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set prof=replace(prof,'.',',')");
    $strr.= "<li>Заменил . на , в ширине  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab5 ON tb5_nm = replace(prof,',0','') and tb5_tov_id=t1 set t5=tb5_id where tb5_nm is not null");
    $strr.= "<li>Обновил ширину диска  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab6 ON tb6_nm = diam and tb6_tov_id=t1 set t6=tb6_id where tb6_nm is not null");
    $strr.= "<li>Обновил диаметры ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab7 on power.gruz=tab7.tb7_nm and tb7_tov_id=t1 set t7=tab7.tb7_id;");
    $strr.= "<li>Обновил количество отверстий  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set speed=replace(speed,'.',',')");
    $strr.= "<li>Заменил . на , в сверловке  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab8 on power.speed=tab8.tb8_nm and tb8_tov_id=t1 set t8=tb8_id;");
    $strr.= "<li>Обновил сверловку ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set ship=replace(ship,'.',',')");
    $strr.= "<li>Заменил . на , в вылете ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab9 on power.ship=tab9.tb9_nm and tb9_tov_id=t1 set t9=tb9_id;");
    $strr.= "<li>Обновил вылет ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab10 on TRIM(LCASE(seas))=LCASE(tb10_nm) and tb10_tov_id=t1 set t10=tb10_id;");
    $strr.= "<li>Обновил тип ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set p_w=replace(p_w,'.',',')");
    $strr.= "<li>Заменил . на , в ступице ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab12 on TRIM(LCASE(p_w))=LCASE(tb12_nm) and tb12_tov_id=t1 set t71=tb12_id;");
    $strr.= "<li>Обновил ступицу ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ','')) set t4=tb4_id WHERE tb4_nm IS NOT NULL");
    $strr.="<li>Обновил модели < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $strr.="<li>Обновил модели с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update `power` left join synonims on power.model like concat('% ',snm) or power.model like concat(snm,' %') or power.model like concat('% ',snm,' %') set model=REPLACE(LOWER(model),LOWER(synonims.snm),synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
    $strr.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))
    set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
    $strr.="<li>Обновил модели после замены синонимов 2 < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $strr.="<li>Обновил модели после замены синонимов 2 с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update `power` left join synonims on power.model like concat('% ',snm) or power.model like concat(snm,' %') or power.model like concat('% ',snm,' %') set model=REPLACE(LOWER(model),LOWER(synonims.snm),synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
    $strr.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join synonims on power.model like concat('% ',snm) or power.model like concat(snm,' %') or power.model like concat('% ',snm,' %') set model=REPLACE(LOWER(model),LOWER(synonims.snm),synonims.nm) WHERE synonims.nm is not null and synonims.tp=2 and t4=0");
    $strr.="<li>Замена синонимов 2- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))
    set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
    $strr.= "<li>Обновил модели после замены синонимов 2 < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $strr.= "<li>Обновил модели после замены синонимов 2 с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power left join synonims on trim(lcase(power.model))=trim(lcase(snm)) LEFT JOIN tab4 ON tb4_id = t4_id and synonims.tp=1 set model=tb4_nm where tb4_id is not null and t4=0");
    $strr.= "<li>Замена синонимов 1- ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON trim(replace(replace(replace(LOWER(tab4.tb4_nm),'.',''),'-',''),' ',''))=trim(replace(replace(replace(LOWER(power.model),'.',''),'-',''),' ',''))
    set t4=tb4_id WHERE tb4_nm IS NOT NULL and t4=0");
    $strr.= "<li>Обновил модели после замены синонимов 1 < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN (tab4 LEFT JOIN del_wrd ON tb4_nm LIKE concat( '%', del_wrd.nm, '%' )) ON trim( replace( replace( replace( replace( LOWER( tab4.tb4_nm ) , IFNULL( del_wrd.nm, '' ) , '' ) , '.', '' ) , '-', '' ) , ' ', '' ) ) = trim( replace( replace( replace( LOWER( power.model ) , '.', '' ) , '-', '' ) , ' ', '' ) )
    set t4=tb4_id WHERE tb4_nm IS NOT NULL AND del_wrd.nm IS NOT NULL and t4=0");
    $strr.= "<li>Обновил модели после замены синонимов 1 с удалением < ".mysql_affected_rows()." > строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8  AND total.tab9_id = power.t9 AND total.tab12_id = power.t71
    AND total.tab2_id = power.t2 set tid=total_id WHERE total_id IS NOT NULL and tid=0;");
    $strr.= "<li>Обновил tid по параметрам (".mysql_affected_rows().") строк;</li>";
    mysql_query("insert into total (tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab8_id,tab9_id,tab10_id,tab12_id)
    (select t1,t2,t3,t4,t5,t6,t7,t8,t9,t10,t71 from power WHERE tid=0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0 and t9>0 and t10>0 and t71>0 and t2>0)");
    $strr.= "<li>Вставили новый записи в справочник ".mysql_affected_rows()." строк;</li>";
    mysql_query("update total LEFT JOIN(SELECT total_id AS tid, ifnull( concat( ' ', tab2.translit ) , '' ) t2mn, tb3_nm AS t3nm, tb4_nm AS t4nm, tb5_nm AS t5nm, tb6_nm AS t6_nm, t7.tb7_nm AS mn7, t8.tb8_nm AS mn8, ifnull( concat( ' ET', tb9_nm ) , '' ) AS mn9, ifnull( concat( ' D', tb12_nm ) , '' ) AS mn12
    FROM total LEFT JOIN tab2 ON tab2_id = tb2_id LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id LEFT JOIN tab5 ON tab5_id = tb5_id
    LEFT JOIN tab6 ON tab6_id = tb6_id LEFT JOIN tab7 AS t7 ON tab7_id = t7.tb7_id LEFT JOIN tab8 AS t8 ON tab8_id = t8.tb8_id LEFT JOIN tab9 ON tab9_id = tb9_id
    LEFT JOIN tab12 ON tab12_id = tb12_id WHERE all_name IS NULL) AS tb1 ON total_id = tb1.tid set all_name=concat( t3nm, ' ', t4nm, ' ', t5nm, 'x', t6_nm, ' ', mn7, '/', mn8, mn9, mn12, t2mn )
    WHERE total.all_name IS NULL AND tab3_id =".$brid);
    $strr.= "<li>Обновил all_name (".mysql_affected_rows().") строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8  AND total.tab9_id = power.t9 AND total.tab12_id = power.t71
     AND total.tab2_id = power.t2 set tid=total_id WHERE total_id IS NOT NULL;");
    $strr.= "<li>Обновлили tid у вставленных записей (".mysql_affected_rows().") строк;</li>";
    mysql_query("INSERT INTO total_suppl(id_tov,id_sup,cnt_sup,prs_sup,id_tov_sup)(select tid,".$post.",sum(power.cnt),power.price-((power.price/100)*".$per."),power.id from power left join total_suppl on id_sup=".$post." and tid=id_tov where tid>0 and total_suppl.id_tov is null group by tid)");
    $strr.= "<li>Добавили записи в таблицу с ценами и количеством поставщиков (".mysql_affected_rows().") строк;</li>";
    mysql_query("update total_suppl left join (select tid,price,sum(cnt) as cn from power group by tid) as tb1 on id_sup=".$post." and tid=id_tov set cnt_sup=cnt_sup+tb1.cn,prs_sup=tb1.price-((tb1.price/100)*".$per.") where tid>0 and tb1.tid is not null");
    $strr.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков (".mysql_affected_rows().") строк;</li></ul>";
    $strr.="<a href=\"/obrabotka.html\">Обработка не отработанных позиций</a>";
    return $strr;
  }
  function GetLigaTyre($typedata)
  {
    if(mysql_query("delete from power;"))
    $str="Временная таблица очищена.<br/>";
    global $preg;
    global $myFile;
    $all_rec_t=0;
    while($data = fgetcsv($myFile, 1024,';'))
    {
      if($typedata=="зима")
        if($data[10]==0 || $data[10]=="" || $data[0]=="") continue;
      if($typedata=="лето")
        if($data[8]==0 || $data[8]=="" || $data[0]=="") continue;
      $id=($data[2]?$data[2]:$data[0]);
      $brand=$data[1];
      preg_match_all("#((\d{3})(\/(\d{2}))?)\s?R\s?(\d{2})\s?(C)?#i",$data[4],$razmer,PREG_SET_ORDER);
      $prof=$razmer[0][1];
      $profw=$razmer[0][2];
      $profh=$razmer[0][4];
      $diam=$razmer[0][5];
      $diam_c=$razmer[0][6];
      $ms=0;
      $prname=$data[3];
      if(stripos(" ".$data[3]." "," ms ")!==false)
      {
        $ms=1;
        $data[3]=str_ireplace(" ms"," "," ".$data[3]." ");
      }
      if(stripos(" ".$data[3]." "," tl ")!==false)
        $data[3]=str_ireplace(" tl"," "," ".$data[3]." ");
      $sh="";
      if(stripos(" ".$data[3]." "," C-STUD ")!==false)
      {
        $sh="шип";
        $data[3]=str_ireplace(" C-STUD"," "," ".$data[3]." ");
      }
      if(stripos(" ".$data[3]." "," TLS-STUD ")!==false)
      {
        $sh=1;
        $data[3]=str_ireplace(" TLS-STUD"," "," ".$data[3]." ");
      }

      $data[3]=" ".$data[3]." ";
      $xl=ReinForced($data[3]);
      $data[3]=trim($data[3]);
      preg_match_all("#".$prof."\s?R\s?".$diam."".($diam_c?"\s?".$diam_c."\d{0,2}":"")."(\s(\d{2,3}(\/(\d{2,3}))?)(\w{1,2}))?(\s\((\d{2,3}(\/(\d{2,3}))?)(\w{1,2})\))?\s?(.*)#i",trim(DelProb($data[3])),$mod,PREG_SET_ORDER);
      if($mod[0][2] && $mod[0][5])
      {
        $gruz=$mod[0][2];
        $speed=$mod[0][5];
        $gruz1=$mod[0][7];
        $speed1=$mod[0][10];
        $model=trim(DelProb($mod[0][11]));
      }
      else
      {
        preg_match_all("#".$prof."\s?R\s?".$diam."".($diam_c?"\s?".$diam_c:"")."\s?(.*)\s((\d{2,3}(\/(\d{2,3}))?)(\w{1,2}))?(\s\((\d{2,3}(\/(\d{2,3}))?)(\w{1,2})\))?\s(.*)#i",trim(DelProb($data[3]))." ",$mod,PREG_SET_ORDER);
        $gruz=$mod[0][3];
        $speed=$mod[0][6];
        $model=trim(DelProb($mod[0][1]));
      }
      if($typedata=="зима")
      {
        $price=str_ireplace(" ","",$data[8]);
        $cnt=$data[10];
      }
      if($typedata=="лето")
      {
        $price=str_ireplace(" ","",$data[7]);
        $cnt=$data[8];
      }
      $model=" ".$model." ";
      $gr=Grnx($model);
      $model=trim($model);
      $all_rec_t++;
      $sql="insert into power (id,p_w,p_h,zr,diam,diam_c,gruz,speed,price_name,model,xl,brand,seas,ship,price,t1,prof,gr,cnt,ms) values (";
      $sql.="'".iconv('utf-8','windows-1251',$id)."','".iconv('utf-8','windows-1251',$profw)."','".iconv('utf-8','windows-1251',$profh)."',";
      $sql.="'R','R".$diam."','".$diam_c."','".iconv('utf-8','windows-1251',$gruz)."','".iconv('utf-8','windows-1251',$speed)."','".iconv('utf-8','windows-1251',$prname)."',";
      $sql.="'".$model."',".$xl.",'".iconv('utf-8','windows-1251',$brand)."','".$typedata."','$sh',".iconv('utf-8','windows-1251',$price).",1,'".$prof."',$gr,$cnt,$ms);";
      mysql_query($sql);
    }
    fclose($myFile);
    $str.="<ul><li>Всего записей - ".$all_rec_t.";</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),'tl ','') WHERE power.model like 'tl%'");
    $str.="<li>Удаление tl ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join omolog on concat(' ',power.model,' ') like concat('% ',omolog.var,' %') set power.om=omolog.om, model=REPLACE(LOWER(model),LOWER(concat(omolog.var)),'') WHERE omolog.var is not null");
    $str.="<li>Шин с омологациями ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),'*',' ') WHERE power.model like '%*%'");
    $str.= "<li>Заменил * на пробел ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' mi','') WHERE power.model like '% mi'");
    $str.="<li>Удаление mi ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),'fr ',''),info=concat(info,' fr') WHERE concat(' ',power.model,' ') like '% fr %'");
    $str.="<li>Удаление fr ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' go','') WHERE power.model like '% go'");
    $str.="<li>Удаление go ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' tg','') WHERE power.model like '% tg'");
    $str.="<li>Удаление tg ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' am','') WHERE power.model like '% am'");
    $str.="<li>Удаление am ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),'nokian','') WHERE power.model like '%nokian%'");
    $str.="<li>Удаление Nokian ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' dd',''),ship='шип' WHERE concat(power.model,' ') like '% dd '");
    $str.="<li>Определение шипованности ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' studed',''),ship='шип' WHERE concat(power.model,' ') like '% studed '");
    $str.="<li>Определение шипованности ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),' sd',''),ship='шип' WHERE concat(power.model,' ') like '% sd '");
    $str.="<li>Удаление sd ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set model=REPLACE(LOWER(model),concat(' (',lower(id),')'),'') WHERE concat(power.model,' ') like concat('%(',id,')%')");
    $str.="<li>Удаление id ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join run_flat on concat(power.model,' ') like concat('% ',run_flat.var,' %') set power.run=1, model=REPLACE(LOWER(model),LOWER(concat(' ',run_flat.var)),'') WHERE run_flat.var is not null");
    $str.="<li>Шин Run Flat ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=trim(REPLACE(model,'  ',' ')) where model like '%  %'");
    $str.="<li>Убрал линшие прбелы  ".mysql_affected_rows()." строк;</li></ul>";
    $str.=WorkThisPower(4,$typedata);
    return $str;
  }
  function GetEffort($typedata)
  {
    if(mysql_query("delete from power;"))
    $str="Временная таблица очищена.<br/>";
    global $preg;
    global $myFile;
    $all_rec_t=0;
    while($data = fgetcsv($myFile, 1024,';'))
    {
      $all_rec_t++;
      $sql="insert into power (id,p_w,p_h,zr,diam,diam_c,gruz,speed,price_name,model,xl,brand,seas,ship,price,t1,prof,gr,cnt,ms) values (";
      $sql.="'".iconv('utf-8','windows-1251',$data[0])."','','',";
      $sql.="'R','".$data[7]."','','".$data[8]."','".$data[9]."','".$data[1]."',";
      $sql.="'".$data[5]."',0,'".$data[4]."','".$data[11]."','".$data[10]."',".$data[13].",1,'".$data[6]."',0,".$data[12].",0);";
      mysql_query($sql);
    }
    fclose($myFile);
    $str.="<ul><li>Всего записей - ".$all_rec_t.";</li>";
    mysql_query("update `power` left join omolog on concat(' ',power.model,' ') like concat('% ',omolog.var,' %') set power.om=omolog.om, model=REPLACE(LOWER(model),LOWER(concat(omolog.var)),'') WHERE omolog.var is not null");
    $str.="<li>Шин с омологациями ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join run_flat on concat(power.model,' ') like concat('% ',run_flat.var,' %') set power.run=1, model=REPLACE(LOWER(model),LOWER(concat(' ',run_flat.var)),'') WHERE run_flat.var is not null");
    $str.="<li>Шин Run Flat ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=trim(REPLACE(model,'  ',' ')) where model like '%  %'");
    $str.="<li>Убрал линшие прбелы  ".mysql_affected_rows()." строк;</li></ul>";
    $str.=WorkThisPower(5,0);
    return $str;
  }
  function GetKolRadReplay()
  {
    if(mysql_query("delete from power;"))
    $str="<ul class=\"process\"><li>Временная таблица очищена.</li>";
    global $myFile;
    $all_rec=0;
    $brand="";
    $price=0;
    while($data = fgetcsv($myFile, 1024,';'))
    {
      if(stripos($data[1],"Вставка")!==false) continue;
      if(stripos($data[1],"Наклейка")!==false) continue;
      if(stripos($data[1],"Комп.")!==false) continue;
      if(stripos($data[1],"комп.")!==false) continue;
      if(stripos($data[1],"Крючок")!==false) continue;
      if(stripos($data[1],"гайка")!==false) continue;
      preg_match_all("#(\d+)#i",DelProb($data[3]),$cntt,PREG_SET_ORDER);
      $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
      $data[2]=str_ireplace("'","",$data[2]);
      preg_match_all("#(\d*)'?(\d*)#i",DelProbAll($data[2]),$prss,PREG_SET_ORDER);
      $price=($prss[0][1]>0?$prss[0][1].$prss[0][2]:$price);
      if($cnt==0 || $price==0) continue;
      preg_match_all("#rt\s(.*)\s(\d+([\.\,]\d)?)x(\d{1,2})\s(\d)\/\s?(\d{2,3}([\.\,]\d)?(\/\d{1,3})?)\s(\d{1,3}([\.\,]\d{1,2})?)\s[EЕ][TТ]\s?((-)?\d{1,2}([\.\,]\d{1,2})?)\s((\w*)\s?(\d*))\s(.*)?#i",trim(DelProb($data[1])),$posit,PREG_SET_ORDER);
      $id=$data[0];
      $brand="Replica";
      $model=DelProbAll($posit[0][14]);
      $shir=$posit[0][2];
      $diam=$posit[0][4];
      $otv=$posit[0][5];
      $dcko=$posit[0][6];
      $vil=$posit[0][11];
      $stup=$posit[0][9];
      $color=$posit[0][17];
      $all_rec_t++;
      $sql="insert into power (id,diam,gruz,speed,price_name,model,brand,seas,ship,price,t1,prof,cnt,p_w,tp) values (";
      $sql.="'".$id."','".$diam."','".$otv."','".$dcko."','".$data[1]."','".$model."','".$brand."','Литой','".$vil."',".$price.",2,'".$shir."',".$cnt.",'".$stup."','".$color."');";
//      echo $sql;
     mysql_query($sql);
    }
    fclose($myFile);
    $str.="<li>Всего записей - ".$all_rec_t.";</li>";
    $str.=PowerKolRad(5,50,7,$brand);
    return $str;
  }
  function GetVoyFRDes()
  {
    if(mysql_query("delete from power;"))
    $str="<ul class=\"process\"><li>Временная таблица очищена.</li>";
    global $myFile;
    $all_rec=0;
    $brand="";
    $price=0;
    while($data = fgetcsv($myFile, 1024,';'))
    {
      preg_match_all("#(\d+)#i",DelProb($data[12]),$cntt,PREG_SET_ORDER);
      $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
      $data[13]=str_ireplace("'","",$data[13]);
      preg_match_all("#(\d*)'?(\d*)#i",DelProbAll($data[13]),$prss,PREG_SET_ORDER);
      $price=($prss[0][1]>0?$prss[0][1].$prss[0][2]:$price);
      if($cnt==0 || $price==0) continue;
      $id=$data[2];
      $brand=$data[1];
      $model=DelProbAll($data[4]);
      $shir=DelProb($data[6]);
      $diam=DelProb($data[7]);
      preg_match_all("#(\d)\/\s?(\d{2,3}([\.\,]\d)?(\/\d{1,3}([\.\,]\d)?)?)#i",trim(DelProbAll($data[8])),$posit,PREG_SET_ORDER);
      $otv=$posit[0][1];
      $dcko=$posit[0][2];
      $vil=$data[9];
      $stup=$data[10];
      $color=$data[11];
      $all_rec_t++;
      $sql="insert into power (id,diam,gruz,speed,price_name,model,brand,seas,ship,price,t1,prof,cnt,p_w,tp,info) values (";
      $sql.="'".$id."','".$diam."','".$otv."','".$dcko."','','".$model."','".$brand."','Литой','".$vil."',".$price.",2,'".$shir."',".$cnt.",'".$stup."','".$color."','".$data[3]."');";
//      echo $sql;
     mysql_query($sql);
    }
    fclose($myFile);
    $str.="<li>Всего записей - ".$all_rec_t.";</li>";
    $str.=PowerKolRad(1,117,8,$brand);
    return $str;
  }
  function UpdateSp($tv)
  {
    $strr="<h2>Обработка флагов в справочниках</h2><ul>";
    mysql_query("update tab3 set wrk3=0");
    $str.="<li>Обнулил wrk3 в tab3 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab3 left join total on total.tab3_id=tb3_id and total.tab1_id=tb3_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set wrk3=1 where id_tov is not null;");
    $str.="<li>wrk=1 обновил tab3 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab4 set wrk4=0");
    $str.="<li>Обнулил wrk4 в tab4 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab4 left join total on total.tab4_id=tb4_id and total.tab1_id=tb4_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set wrk4=1 where id_tov is not null;");
    $str.="<li>wrk=1 обновил tab4 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab5 set tb5_vis=0");
    $str.="<li>Обнулил tb5_vis в tab5 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab5 left join total on total.tab5_id=tb5_id and total.tab1_id=tb5_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set tb5_vis=1 where id_tov is not null;");
    $str.="<li>tb5_vis=1 обновил tab5 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab6 set tb6_vis=0");
    $str.="<li>Обнулил tb6_vis в tab6 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab6 left join total on total.tab6_id=tb6_id and total.tab1_id=tb6_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set tb6_vis=1 where id_tov is not null;");
    $str.="<li>wrk=1 обновил tab4 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab7 set tb7_vis=0");
    $str.="<li>Обнулил tb7_vis в tab7 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab7 left join total on total.tab7_id=tb7_id and total.tab1_id=tb7_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set tb7_vis=1 where id_tov is not null;");
    $str.="<li>wrk=1 обновил tab7 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab8 set tb8_vis=0");
    $str.="<li>Обнулил tb8_vis в tab8 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab8 left join total on total.tab8_id=tb8_id and total.tab1_id=tb8_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set tb8_vis=1 where id_tov is not null;");
    $str.="<li>wrk=1 обновил tab8 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab10 set tb10_vis=0");
    $str.="<li>Обнулил tb10_vis в tab10 (".mysql_affected_rows().") строк;</li>";
    mysql_query("update tab10 left join total on total.tab10_id=tb10_id and total.tab1_id=tb10_tov_id left join (select id_tov from total_suppl where cnt_sup>0 group by id_tov) as tbl1 on total_id=tbl1.id_tov set tb10_vis=1 where id_tov is not null;");
    $str.="<li>wrk=1 обновил tab10 (".mysql_affected_rows().") строк;</li></ul>";
  }
   /*
   обновление дополнительных параметров шин
   update total left join total_suppl on total_id=id_tov left join power on power.id=id_tov_sup
set tab9_id=t9,tab10_id=t10,total.xl=power.xl,total.gr=power.gr,total.zr=power.zr,total.dc=power.diam_c,
total.ms=power.ms,total.ob=power.obod,tab71_id=t71,tab81_id=t81
where id_sup=1 and power.t1 is not null




   insert into total (tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab8_id,tab9_id,
tab10_id,rof,omolog,xl,gr,zr,dc,ms,ob)
(select t1,t2,t3,t4,t5,t6,t7,t8,t9,t10,run,om,xl,gr,zr,diam_c,ms,obod
from power WHERE tid=0 and t3>0 and t4>0 and t5>0 and t6>0)

   INSERT INTO tab4(tb4_nm,tb4_tov_id)(SELECT DISTINCT(model),t1 FROM power LEFT JOIN tab4 ON tb4_nm = model WHERE tb4_nm IS NULL);

   SELECT *
FROM power
LEFT JOIN total ON total.tab3_id = power.t3
AND total.tab4_id = power.t4
AND total.tab5_id = power.t5
AND total.tab6_id = power.t6
AND total.tab7_id = power.t7
AND total.tab8_id = power.t8
AND total.rof = power.run
AND total.omolog = power.om
WHERE total_id IS NOT NULL
AND total_id =17995

INSERT INTO total_suppl( id_tov, id_sup, cnt_sup, prs_sup, id_tov_sup )
SELECT total_id, 4, power.cnt, power.price, power.id
FROM power
LEFT JOIN total ON total.tab3_id = power.t3
AND total.tab4_id = power.t4
AND total.tab5_id = power.t5
AND total.tab6_id = power.t6
AND total.tab7_id = power.t7
AND total.tab8_id = power.t8
AND total.rof = power.run
AND total.omolog = power.om
WHERE total_id IS NOT NULL

SELECT *
FROM total
LEFT JOIN (

SELECT total.tab3_id, total.tab4_id, total.tab5_id, total.tab6_id, total.tab7_id, total.tab8_id, total.rof, total.omolog, count( * ) AS cn
FROM total
GROUP BY total.tab3_id, total.tab4_id, total.tab5_id, total.tab6_id, total.tab7_id, total.tab8_id, total.rof, total.omolog
HAVING count( * ) >1
) AS tb1 ON total.tab3_id = tb1.tab3_id
AND total.tab4_id = tb1.tab4_id
AND total.tab5_id = tb1.tab5_id
AND total.tab6_id = tb1.tab6_id
AND total.tab7_id = tb1.tab7_id
AND total.tab8_id = tb1.tab8_id
AND total.rof = tb1.rof
AND total.omolog = tb1.omolog
WHERE cn IS NOT NULL

delete total from total left join
(select max(total.total_id) as tid,total.tab3_id,total.tab4_id,total.tab5_id,total.tab6_id,total.tab7_id,total.tab8_id, total.rof,total.omolog from total left join
(SELECT total.tab3_id,total.tab4_id,total.tab5_id,total.tab6_id,total.tab7_id,total.tab8_id, total.rof,total.omolog,count(*) as cn
FROM total group by total.tab3_id,total.tab4_id,total.tab5_id,total.tab6_id,total.tab7_id,total.tab8_id, total.rof,total.omolog having count(*)>1) as tb1 on total.tab3_id=tb1.tab3_id and total.tab4_id=tb1.tab4_id and total.tab5_id=tb1.tab5_id and total.tab6_id=tb1.tab6_id and total.tab7_id=tb1.tab7_id and total.tab8_id=tb1.tab8_id and  total.rof=tb1.rof and total.omolog=tb1.omolog
where cn is not null
group by total.tab3_id,total.tab4_id,total.tab5_id,total.tab6_id,total.tab7_id,total.tab8_id, total.rof,total.omolog) as tbl2 on tbl2.tid=total.total_id
where tbl2.tid is not null


insert into imgs (idmodel,idcolor,imgname)
SELECT tb4_id,tab2_id,concat( lcase( tb3_nm ) , '_', replace( replace( trim( lcase( tb4_nm ) ) , 'dv - ', '' ) , 'emr - ', 'emr_' ) , '_', replace( replace( trim( lcase( tab2.translit ) ) , '(', '' ) , ')', '' ) , '.jpg' )
FROM tab4
LEFT JOIN total ON tab4_id = tb4_id
LEFT JOIN tab3 ON tab3_id = tb3_id
LEFT JOIN tab2 ON tab2_id = tb2_id
WHERE tab3_id =110 OR tab3_id =111 group by tb4_id,tab2_id,tb3_nm,tb4_nm,tab2.translit*/
?>