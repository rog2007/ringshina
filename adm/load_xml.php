<?php
  function array_stripslashes($arr)
  {
    if (!is_array($arr)) return $arr;
    foreach($arr as $F_key=>$F_val)
    if($F_key!="snm") $arr[$F_key]=stripslashes($arr[$F_key]);
    return $arr;
  }
  function sql2arr($sql)
  {
    if (($res=mysql_query($sql))===FALSE) return FALSE;
    if (@mysql_num_rows($res)<0) $result=FALSE;
    else for($i=1;$result[$i]=array_stripslashes(mysql_fetch_array($res,MYSQL_ASSOC));$i++);
    @mysql_free_result($res);
    if (isset($i) and isset($result[$i]))    unset ($result[$i]);
    return $result;
  }
  function sql2arr2($sql)
  {
    if (($res=mysql_query($sql))===FALSE) return FALSE;
    if (@mysql_num_rows($res)<0) $result=FALSE;
    else
    {
      $i=0;
      while($rs=mysql_fetch_object($res))
      {
        $result[$i]=$rs->id;
        $i++;
      }
    }
    @mysql_free_result($res);
    if (isset($i) and isset($result[$i]))    unset ($result[$i]);
    return $result;
  }
  function find_brand($str) // поиск производителя диска
  {
    global $allmarks;
    //$allmarks=sql2arr("SELECT tb3_nm,alt FROM `tab3`");
    if (isset($allmarks[1]))
    {
      $marks=Array();
      foreach ($allmarks as $mark)
      {
        if (stristr($str,$mark["tb3_nm"]))
        {
          array_push($marks,$mark["tb3_nm"]);
          continue;
        }
        // продумать поиск альтернативных названий
          if (!empty($mark["alt"]))
          {  $altn=explode("[|]",$mark["alt"]);
             if (isset($altn[0]))
             {  foreach($altn as $alt)
                {  $alt=trim($alt);
                   if (stristr($str,$alt))
                   {  array_push($marks,$mark["tb3_nm"]);
                      //break;
                   }
                }
             }
          }
      }
      if (isset($marks[0]))
      {
        $val="";
        foreach ($marks as $mark)
          if (strlen($val)<strlen($mark))
            $val=$mark;
      }
    }
    return $val;
  }

  function find_model($name,$brid)
  {
    $sql="SELECT tb4_nm,tb4_nm1,alern,snm FROM `tab4` left join synonims on synonims.t4_id=tb4_id and tp=6 WHERE brand_id=".$brid;
    $res=sql2arr($sql);
    $models= Array();
    if ($name)
    {
      foreach ($res as $it)
      {
        if (stristr($name,$it["tb4_nm"]." "))
        {
          array_push($models,$it["tb4_nm"]);
          continue;
        }
        if ($it["snm"] && preg_match_all("#(".$it["snm"].")#i",$name,$razmer,PREG_SET_ORDER))
        {
          array_push($models,$it["tb4_nm"]);
          continue;
        }
        if (!empty($it["alern"]))
        {
          $altn=explode("[|]",$it["alern"]);
          if (isset($altn[0]))
          {
            foreach($altn as $alt)
            {
              $alt=trim($alt);
              if (stristr($name,$alt." "))
              {
                array_push($models,$it["tb4_nm"]);
                break;
              }
            }
          }
        }
      }
     // если есть модели - выбираем самое длинное из подходящих
      if (isset($models[0]))
      {
        $val="";
        foreach ($models as $mod)
        {
          if (strlen($val)<=strlen($mod))
          {
            if ($mod=='Селена') continue;
            $val=$mod;
          }
        }
        $ret=$val;
      }
    }
    return $ret;
  }
  $allmarks=sql2arr("SELECT tb3_nm,alt FROM `tab3`");
  $vilet=sql2arr("SELECT tb9_nm,tb9_id FROM `tab9` where tb9_tov_id=2");
  $stup=sql2arr("SELECT tb12_nm,tb12_id FROM `tab12` where tb12_tov_id=2");
  function p_wheels($str,$br)
  {
    global $vilet,$stup,$id;
    $str=str_replace("_"," ",$str);
    $str=str_replace("х","x",$str);
    $str=str_replace(" ЕТ"," ET",$str);
    $str=str_replace(" ET "," ET",$str);
    $str=str_replace("d-","d",$str);
    $str=str_replace("dXL","d79",$str);
    $str=str_replace("dST","d87",$str);
    $str=str_replace("dL","d75",$str);
    $str=str_replace("dS","d68",$str);
    $ar="";
    $str=str_replace("/ ","/",$str);
    $str=str_replace("ступица ","d",$str);
    // определение диаметра и ширины
    preg_match_all("#\s((\d{1,2}([\,\.][50])?)[\sJ]?(x\s?(\d{2}))\s)#i",$str,$prof,PREG_SET_ORDER);
    $ar["WIDTH"]=str_replace(".",",",(float)str_replace(",",".",$prof[0][2]));
    $ar["DIAMETER"]=$prof[0][5];
    $str=str_replace($prof[0][1],"",$str);
    // определение сверловки
    preg_match_all("#\s(([3-8])\s?([x\/]\s?((\d{2,3})([\,\.]\d)?))\s)#i",$str,$pcd,PREG_SET_ORDER);
    $ar["STUD"]=$pcd[0][2];
    $ar["PCD"]=str_replace(".",",",(float)str_replace(",",".",$pcd[0][4]));
    $str=str_replace($pcd[0][1],"",$str);
    // определение вылета
    preg_match_all("#((ЕТ|ET)\s?(\-?\d{1,3}))#i",$str,$et,PREG_SET_ORDER);
    $ar["ET"]=$et[0][3];
    $str=str_replace($et[0][1],"",$str);
    /*ступица*/
    preg_match_all("#(d\s?(\-?\d{1,3}([\,\.]\d{1,3})?))#i",$str,$stup,PREG_SET_ORDER);
    $ar["CB"]=str_replace(".",",",(float)str_replace(",",".",$stup[0][2]));
    $str=str_replace($stup[0][1],"",$str);
    // цвет
    $str=str_replace("("," ",$str);
    $str=str_replace(")"," ",$str);
    $colorAll=sql2arr("SELECT tb2_nm,tb2_sn as snm FROM `tab2` where brid=".$br);
    $colors=Array();
    if (isset($colorAll[1]))
    {
      foreach ($colorAll as $color)
      {
        if(stristr($str,$color["tb2_nm"]))
        {
          array_push($colors,$color["tb2_nm"]);
          continue;
        }
        if (!empty($color["snm"]))
        {
          if(preg_match_all("#".$color["snm"]."#i",$str,$razmer,PREG_SET_ORDER))
            array_push($colors,$color["tb2_nm"]);
        }
      }
    }
    if (isset($colors[0]))
    {
      $val="";
      foreach ($colors as $color)
      {
        if (strlen($val)<strlen($color)) $val=$color;
      }
      $ar["COLOR"]=$val;
    }
    return $ar;
}



  if(isset($_POST["kolrad_xml"]))
  {
    $post=7;
    if(mysql_query("delete from power;")) $str.="<ul class=\"ul-res\"><li>Временная таблица очищена.</li></ul>";
    $sql1="SELECT trim(id_tov_sup) as id FROM total_suppl WHERE id_sup=7 and id_tov_sup<>''";
    $idsuppl=sql2arr2($sql1);
    $xml=simplexml_load_file('http://www.kolrad.ru/ost/Ostatki_kr.xml');
    $all_rows=0;
    $all_id=0;
    $all_noid=0;
    $sql_id="insert into power(id,price_name,cnt,price,seas) values ";
    $sql_noid="insert into power(id,t1,brand,t3,t4,model,prof,diam,gruz,speed,ship,p_w,tp,price_name,cnt,price,seas) values ";
    foreach ($xml->product as $tires)
    {
      $id=str_ireplace('"','',$tires->code);
      $name=str_ireplace('"','',iconv('utf-8','windows-1251',$tires->name));
      if(stristr($name,"Акс.")) continue;
      if(stristr($name,"Комп.")) continue;
      if(stristr($name,"комп.")) continue;
      if(stristr($name,"Вставка")) continue;
      if(stristr($name,"Наклейка")) continue;
      if(stristr($name,"Крючок")) continue;
      if(stristr($name,"гайка")) continue;
      if(stristr($name,"Bimecc")) continue;
      if(stristr($name,"кольцо")) continue;
      $all_rows++;
      $name1=$name;
      while (strstr($name1,"  ")) {$name1=str_replace("  "," ",$name1);}
      preg_match_all("#(\d+)#i",$tires->rest,$cntt,PREG_SET_ORDER);
      $cnt=($cntt[0][1]>0?$cntt[0][1]:0);
      preg_match_all("#(\d*)#i",str_ireplace('"','',str_ireplace("'","",$tires->price)),$prss,PREG_SET_ORDER);
      $price=($prss[0][1]>0?$prss[0][1]:0);
      if($cnt==0 || $price==0) continue;
      if(!in_array($id,$idsuppl))
      {
        $brand="";
        $brand=find_brand($name1);
        $brand_id=0;
        $tov=0;
        if($brand!="")
        {
          $res3=mysql_query("select tb3_id,tb3_tov_id from tab3 where tb3_nm='".$brand."'");
          $rs3=mysql_fetch_object($res3);
          $brand_id=$rs3->tb3_id;
          $tov=$rs3->tb3_tov_id;
        }
        //if($tov==0) continue;
        if($brand_id==50) $price=$price-(($price/100)*30);
        $model="";
        $model_id=0;
        if($brand_id) $model=find_model($name1,$brand_id);
        if($model!="")
        {
          $res4=mysql_query("select tb4_id from tab4 where tb4_nm='".$model."'");
          $rs4=mysql_fetch_object($res4);
          $model_id=$rs4->tb4_id;
        }
        $ars=p_wheels($name1,$brand_id);
        if($all_noid>0) $sql_noid.=",";
        $sql_noid.="('".$id."',".($tov?$tov:"0").",'".$brand."',".$brand_id.",".$model_id.",'".str_ireplace("'","\'",$model)."','".$ars["WIDTH"]."','".$ars["DIAMETER"]."','".$ars["STUD"]."',
        '".trim($ars["PCD"])."','".trim($ars["ET"])."','".trim($ars["CB"])."','".trim($ars["COLOR"])."','".str_ireplace("'","\'",$name)."',".$cnt.",".$price.",'".str_ireplace('"','',$tires->code)."')";
        $all_noid++;
      }
      else
      {
        if($all_id>0) $sql_id.=",";
        $sql_id.="('".$id."','".str_ireplace("'","\'",$name)."',".$cnt.",".$price.",'".str_ireplace('"','',$tires->code)."')";
        $all_id++;
      }

    }
    $str.="<ul class=\"ul-res\">";
    $str.="<li>Всего записей: <b>".$all_rows."</b></li>";
    mysql_query($sql_id);
    $str.="<li>Найдены id-ки: <b>".$all_id."</b> (".mysql_affected_rows().")</li>";
    mysql_query($sql_noid);
    $str.="<li>Не найдены id-ки: <b>".$all_noid."</b> (".mysql_affected_rows().")</li>";
    mysql_query("update total_suppl set cnt_sup=0 where id_sup=".$post);
    $str.= "<li>Обнуление количества [Колесный ряд] (".mysql_affected_rows().") строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=".$post." and power.id=id_tov_sup left join total on total_id=id_tov set cnt_sup=power.cnt,prs_sup=if(tab3_id=50,power.price*0.7,power.price) where power.id is not null");
    $str.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков по коду поставщика [Колесный ряд] (".mysql_affected_rows().") строк;</li></ul>";
    mysql_query("delete power from power left join total_suppl on id_sup=".$post." and power.id=id_tov_sup where id_sup is not null");
    $str.= "<li>Удалил отработанные позиции [Колесный ряд] (".mysql_affected_rows().") строк;</li></ul>";
  }
  elseif($arg[0]==7)
  {
    $post=7;
    $str.="<ul class=\"ul-res\">";
    mysql_query("update power left join tab2 ON brid=t3 AND tp=tb2_nm set t2=tb2_id WHERE tp <> ''");
    $str.= "<li>Обновил цвета [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    //mysql_query("update power left join orcolor on t3=orbid and t4=ormid set t2=orcid where orbid is not null and tp='' and t4>0");
    //$str.= "<li>Обновил цвета оригинал [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab4 on t4=tb4_id set t10=t4ses where t4ses is not null and t4>0");
    $str.= "<li>Обновил тип диска [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab5 ON tb5_nm = replace(prof,',0','') and tb5_tov_id=t1 set t5=tb5_id where tb5_nm is not null");
    $str.= "<li>Обновил ширину диска [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab6 ON tb6_nm = diam and tb6_tov_id=t1 set t6=tb6_id where tb6_nm is not null");
    $str.= "<li>Обновил диаметры [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab7 on power.gruz=tab7.tb7_nm and tb7_tov_id=t1 set t7=tab7.tb7_id;");
    $str.= "<li>Обновил количество отверстий [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab8 on power.speed=tab8.tb8_nm and tb8_tov_id=t1 set t8=tb8_id;");
    $str.= "<li>Обновил сверловку [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab9 on power.ship=tab9.tb9_nm and tb9_tov_id=t1 set t9=tb9_id;");
    $str.= "<li>Обновил вылет [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power left join tab12 on TRIM(LCASE(p_w))=LCASE(tb12_nm) and tb12_tov_id=t1 set t71=tb12_id;");
    $str.= "<li>Обновил ступицу [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8  AND total.tab9_id = power.t9 AND total.tab12_id = power.t71
    AND total.tab2_id = power.t2 set tid=total_id WHERE total_id IS NOT NULL and tid=0 and t2>0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0 and t9>0 and t71>0;");
    $str.= "<li>Обновил tid по параметрам [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=".$post." and tid=id_tov set id_tov_sup=power.id where tid>0 and power.tid is not null and id_tov_sup<>power.id");// and id_tov_sup=''
    $str.= "<li>Обновлили id поставщиков в таблице данных по товару и поставщику [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    //return $str;
    mysql_query("insert into total (tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab8_id,tab9_id,tab10_id,tab12_id)
    (select t1,t2,t3,t4,t5,t6,t7,t8,t9,t10,t71 from power WHERE tid=0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0 and t9>0 and t10>0 and t71>0 and t2>0 group by t1,t2,t3,t4,t5,t6,t7,t8,t9,t10,t71)");
    $str.= "<li>Вставили новый записи в справочник [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update total LEFT JOIN(SELECT total_id AS tid, ifnull( concat( ' ', tab2.translit ) , '' ) t2mn, tb3_nm AS t3nm, tb4_nm AS t4nm, tb5_nm AS t5nm, tb6_nm AS t6_nm, t7.tb7_nm AS mn7, t8.tb8_nm AS mn8, ifnull( concat( ' ET', tb9_nm ) , '' ) AS mn9, ifnull( concat( ' D', tb12_nm ) , '' ) AS mn12
    FROM total LEFT JOIN tab2 ON tab2_id = tb2_id LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id LEFT JOIN tab5 ON tab5_id = tb5_id
    LEFT JOIN tab6 ON tab6_id = tb6_id LEFT JOIN tab7 AS t7 ON tab7_id = t7.tb7_id LEFT JOIN tab8 AS t8 ON tab8_id = t8.tb8_id LEFT JOIN tab9 ON tab9_id = tb9_id
    LEFT JOIN tab12 ON tab12_id = tb12_id WHERE all_name IS NULL) AS tb1 ON total_id = tb1.tid set all_name=concat( t3nm, ' ', t4nm, ' ', t5nm, 'x', t6_nm, ' ', mn7, '/', mn8, mn9, mn12, t2mn )
    WHERE total.all_name IS NULL");
    $str.= "<li>Обновил all_name [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8  AND total.tab9_id = power.t9 AND total.tab12_id = power.t71
    AND total.tab2_id = power.t2 set tid=total_id WHERE total_id IS NOT NULL and t2>0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0 and t9>0 and t71>0;");
    $str.= "<li>Обновлили tid у вставленных записей [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("INSERT INTO total_suppl(id_tov,id_sup,cnt_sup,prs_sup,id_tov_sup)(select tid,".$post.",sum(power.cnt),power.price,power.id from power left join total_suppl on id_sup=".$post." and tid=id_tov where tid>0 and total_suppl.id_tov is null group by tid)");
    $str.= "<li>Добавили записи в таблицу с ценами и количеством поставщиков [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=".$post." and tid=id_tov set cnt_sup=power.cnt,prs_sup=power.price where tid>0 and power.tid is not null");
    $str.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков [Колесный ряд] <b>(".mysql_affected_rows().")</b> строк;</li>";
    $str.="</ul>";
  }
?>