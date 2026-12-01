<?php
  require ("func.php");
  if($arg[0]==2)
  {
    mysql_query("update `power` left join omolog on concat(' ',power.model,' ') like concat('% ',omolog.var,' %') set power.om=omolog.om, model=REPLACE(LOWER(model),LOWER(concat(omolog.var)),''), model1=REPLACE(LOWER(model1),LOWER(omolog.var),'') WHERE omolog.var is not null");
    $str.="<ul><li>Шин с омологациями ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set om='*',model=REPLACE(model,'*',' '),model1=REPLACE(model1,'*',' ') WHERE model like '%*%'");
    $str.="<li>Шин с омологациями (*)".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join run_flat on concat(power.model,' ') like concat('% ',run_flat.var,' %') set power.run=1, model=REPLACE(LOWER(model),LOWER(concat(' ',run_flat.var)),'') WHERE run_flat.var is not null");
    $str.="<li>Шин Run Flat ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set ms=1,model=REPLACE(lcase(model),' ms',' '),model1=REPLACE(lcase(model1),'ms',' ') WHERE model like '% MS%'");
    $str.="<li>MS ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` set ms=1,model=REPLACE(lcase(model),' m+s',' '),model1=REPLACE(lcase(model1),'m+s',' ') WHERE model like '% M+S%'");
    $str.="<li>Еще MS ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=REPLACE(model,'CORDIANT',''),model1=REPLACE(model1,'cordiant',''),brand='CORDIANT' where model like '%CORDIANT%'");
    $str.="<li>Изменение Cordiant ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power set model=REPLACE(LCASE(model),LCASE(brand),''), model1=REPLACE(LCASE(model1),LCASE(trim(brand)),'') where concat(' ',model,' ') LIKE concat('% ',brand,' %')");
    $str.="<li>Удаление названия бренда из названия модели ".mysql_affected_rows()." строк;</li>";
    mysql_query("update `power` left join mfs on concat(power.model,' ') like concat('% ',mfs.name,' %') set power.obod=mfs.name, model=REPLACE(LOWER(model),LOWER(concat(' ',mfs.name)),''), model1=REPLACE(LOWER(model1),LOWER(mfs.name),'') WHERE mfs.name is not null");
    $str.="<li>Шины с защитой обода ".mysql_affected_rows()." строк;</li>";
    mysql_query("delete from power where price1<100 and price<100");
    $str.="<li>Удалил позиции с нулевой ценой  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab3 ON tb3_nm = brand set t3=tb3_id where tb3_nm is not null");
    $str.="<li>Обновил бренды  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join synonims on trim(lcase(power.brand))=trim(lcase(snm)) LEFT JOIN tab3 ON tb3_id = t4_id and synonims.tp=3 set brand=tb3_nm where tb3_id is not null and t3=0");
    $str.="<li>Замена синонимов у брендов ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab3 ON tb3_nm = brand set t3=tb3_id where tb3_nm is not null");
    $str.="<li>Обновил бренды  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON tb4_nm1=model1 set t4=tb4_id WHERE tb4_nm IS NOT NULL");
    $str.="<li>Обновил модели (".mysql_affected_rows().") строк;</li>";
    mysql_query("update power LEFT JOIN synonims ON model1 REGEXP snm and synonims.tp=6 set t4=t4_id WHERE t4_id IS NOT NULL");
    $str.="<li>Обновил модели новое (".mysql_affected_rows().") строк;</li>";
    mysql_query("update power LEFT JOIN tab4 ON tb4_id=t4 set t10=t4ses,t9=t4sh WHERE tb4_nm IS NOT NULL");
    $str.="<li>Обновил шипованность+сезонность (".mysql_affected_rows().") строк;</li>";
    //mysql_query("update power set prof=replace(prof,'х','x')");
    //$str.= "<li>Обновил профили x=x ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab5 ON tb5_nm = prof set t5=tb5_id where tb5_nm is not null");
    $str.= "<li>Обновил профили  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab6 ON tb6_nm = diam set t6=tb6_id where tb6_nm is not null");
    $str.= "<li>Обновил диаметры ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab7 on power.gruz=tab7.tb7_nm set t7=tab7.tb7_id;");
    $str.= "<li>Обновил индексы грузоподъемности  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab7 on power.gruz1=tab7.tb7_nm set t71=tab7.tb7_id where tb7_id is not null;");
    $str.= "<li>Обновил индексы грузоподъемности  ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab8 on power.speed=tab8.tb8_nm set t8=tb8_id;");
    $str.= "<li>Обновил индексы скорости ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power left join tab8 on power.speed1=tab8.tb8_nm set t81=tb8_id;");
    $str.="<li>Обновил индексы скорости ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8 AND total.rof = power.run AND total.omolog = power.om
    set tid=total_id where t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0 and tid=0 and total_id IS NOT NULL");
    $str.= "<li>Обновил tid по параметрам ".mysql_affected_rows()." строк;</li>";
    mysql_query("insert into total (tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab71_id,tab8_id,tab81_id,tab9_id,tab10_id,rof,omolog,xl,gr,zr,dc,ms,ob)
    (select t1,t2,t3,t4,t5,t6,t7,t71,t8,t81,t9,t10,run,om,xl,gr,zr,diam_c,ms,obod from power WHERE tid=0 and t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0)");
    $str.= "<li>Вставили новый записи в справочник шин ".mysql_affected_rows()." строк;</li>";
    mysql_query("update total left join (SELECT total_id as tid,tb3_nm as t3nm, tb4_nm as t4nm, IF(gr>0,' Green','') as green, IF(omolog>'',concat(' ',omolog),'') as om, tb5_nm as t5nm, zr, tb6_nm as t6_nm, dc, ifnull(t7.tb7_nm,'') AS mn7, ifnull(t8.tb8_nm,'') AS mn8, ifnull(t71.tb7_nm,'') AS dop7,ifnull(t81.tb8_nm,'') AS dop8,concat(ifnull(t71.tb7_nm,''),ifnull(t81.tb8_nm,'')) as ind, IF(xl=1,' XL','') as xxl,IF(rof=1,concat(' ',ifnull(run_flat.var,'run flat')),'') as run, IF(ms=1,' M+S','') as mms, IF(ob>'',concat(' ',ob),'') as oob
    FROM total LEFT JOIN tab3 ON tab3_id = tb3_id LEFT JOIN tab4 ON tab4_id = tb4_id LEFT JOIN tab5 ON tab5_id = tb5_id LEFT JOIN tab6 ON tab6_id = tb6_id
    LEFT JOIN tab7 AS t7 ON tab7_id = t7.tb7_id LEFT JOIN tab7 AS t71 ON tab71_id = t71.tb7_id LEFT JOIN tab8 AS t8 ON tab8_id = t8.tb8_id LEFT JOIN tab8 AS t81 ON tab81_id = t81.tb8_id
    LEFT JOIN tab9 ON tab9_id = tb9_id left join run_flat on run_flat.br=tab3_id WHERE all_name IS NULL) as tb1 on total_id=tb1.tid set all_name = concat(t3nm,' ',t4nm,green,om,' ',t5nm,' ',tb1.zr,t6_nm,tb1.dc,' ',mn7,mn8,xxl,run,mms,oob)
    where total.all_name is null");
    $str.= "<li>Обновил all_name ".mysql_affected_rows()." строк;</li>";
    mysql_query("update power LEFT JOIN total ON total.tab3_id = power.t3 AND total.tab4_id = power.t4 AND total.tab5_id = power.t5
    AND total.tab6_id = power.t6 AND total.tab7_id = power.t7 AND total.tab8_id = power.t8 AND total.rof = power.run AND total.omolog = power.om
    set tid=total_id WHERE t3>0 and t4>0 and t5>0 and t6>0 and t7>0 and t8>0 and tid=0 and total_id IS NOT NULL");
    $str.= "<li>Обновлили tid у вставленных записей ".mysql_affected_rows()." строк;</li>";
    mysql_query("INSERT INTO total_suppl(id_tov,id_sup,cnt_sup,prs_sup,prsb_sup,id_tov_sup)(select tid,2,power.cnt,power.price,power.priceb,power.id from power left join total_suppl on id_sup=2 and tid=id_tov where tid>0 and total_suppl.id_tov is null)");
    $str.= "<li>Добавили записи в таблицу с ценами и количеством поставщиков Пауэр опт".mysql_affected_rows()." строк;</li>";
    mysql_query("INSERT INTO total_suppl(id_tov,id_sup,cnt_sup,prs_sup,prsb_sup,id_tov_sup)(select tid,6,power.cnt1,power.price1,power.priceb,power.id from power left join total_suppl on id_sup=6 and tid=id_tov where tid>0 and total_suppl.id_tov is null)");
    $str.= "<li>Добавили записи в таблицу с ценами и количеством поставщиков Пауэр роз".mysql_affected_rows()." строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=2 and tid=id_tov set cnt_sup=power.cnt,prs_sup=power.price where tid>0 and power.id is not null");
    $str.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков Пауэр опт ".mysql_affected_rows()." строк;</li>";
    mysql_query("update total_suppl left join power on id_sup=6 and tid=id_tov set cnt_sup=power.cnt1,prs_sup=power.price1 where tid>0 and power.id is not null");
    $str.= "<li>Обновлили вспомогательную таблицу с ценами и количеством поставщиков Пауэр роз ".mysql_affected_rows()." строк;</li></ul>";
    $str.="<a href=\"/obrabotka.html\">Обработка не отработанных позиций</a>";
    //echo $str;
  }
?>