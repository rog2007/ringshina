<?php
  $tov=IdByName($arg[0],"tab1","tb1_id","translit");
  $str="<textarea style=\"width:100%;height:500px\">";
  if($tov==1)
  {
    $str.="delete from Tab2_load where TovId=".$tov.";\n";
    $res=mysql_query("select tb2_id,tb2_nm from tab2 where wr2=1 and brid=0");
    while($tp=mysql_fetch_object($res))
      $str.="INSERT INTO Tab2_load ([ID],Name,TovId) VALUES (".$tp->tb2_id.",'".$tp->tb2_nm."',1);\n";
  }
  $str.="delete from Tab3_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb3_id,tb3_nm from tab3 where wrk3=1 and tb3_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab3_load ([ID],Name,TovId) VALUES (".$tp->tb3_id.",'".$tp->tb3_nm."',".$tov.");\n";
  $str.="delete from Tab4_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb4_id,tb4_nm from tab4 where wrk4=1 and tb4_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab4_load ([ID],Name,TovId,pic) VALUES (".$tp->tb4_id.",'".$tp->tb4_nm."',".$tov.",'');\n";
  $str.="delete from Tab5_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb5_id,tb5_nm from tab5 where tb5_vis=1 and tb5_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab5_load ([ID],Name,TovId) VALUES (".$tp->tb5_id.",'".$tp->tb5_nm."',".$tov.");\n";
  $str.="delete from Tab6_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb6_id,tb6_nm from tab6 where tb6_vis=1 and tb6_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab6_load ([ID],Name,TovId) VALUES (".$tp->tb6_id.",'".$tp->tb6_nm."',".$tov.");\n";
  $str.="delete from Tab7_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb7_id,tb7_nm,tb7_gruz from tab7 where tb7_vis=1 and tb7_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab7_load ([ID],Name,TovId,TonnageP) VALUES (".$tp->tb7_id.",'".$tp->tb7_nm."',".$tov.",'".$tp->tb7_gruz."');\n";
  $str.="delete from Tab8_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb8_id,tb8_nm,tb8_speed from tab8 where tb8_vis=1 and tb8_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab8_load ([ID],Name,TovId,SpeedP) VALUES (".$tp->tb8_id.",'".$tp->tb8_nm."',".$tov.",'".$tp->tb7_speed."');\n";
  $str.="delete from Tab9_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb9_id,tb9_nm from tab9 where tb9_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab9_load ([ID],Name,TovId) VALUES (".$tp->tb9_id.",'".$tp->tb9_nm."',".$tov.");\n";
  $str.="delete from Tab10_load where TovId=".$tov.";\n";
  $res=mysql_query("select tb10_id,tb10_nm from tab10 where tb10_tov_id=".$tov);
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Tab10_load ([ID],Name,TovId) VALUES (".$tp->tb10_id.",'".$tp->tb10_nm."',".$tov.");\n";
  $str.="delete from Total_load where Tab1ID=".$tov.";\n";
  $res=mysql_query("SELECT total_id, all_name,tab1_id,tab2_id,tab3_id,tab4_id,tab5_id,tab6_id,tab7_id,tab8_id,tab9_id,tab10_id,
  id_sup, cnt_sup as sklcnt, if(id_sup=5,round(prsb_sup*1.1),round(prs_sup*1.12)) as sklpr FROM total_suppl
LEFT JOIN(SELECT `id_tov`,min(`prs_sup`+if(`id_sup`=5,0,100000)) AS mps FROM `total_suppl`
WHERE cnt_sup >0 AND prs_sup >0 GROUP BY id_tov ) AS tb1 ON total_suppl.id_tov = tb1.id_tov AND mps = ( `prs_sup` + if( `id_sup` =5, 0, 100000 ) )
LEFT JOIN total ON total_id = total_suppl.id_tov WHERE tb1.id_tov IS NOT NULL and tab1_id=".$tov." order by all_name");
  while($tp=mysql_fetch_object($res))
    $str.="INSERT INTO Total_load (TotalID,AllName,Tab1ID,Tab2ID,Tab3ID,Tab4ID,Tab5ID,Tab6ID,Tab7ID,Tab8ID,Tab9ID,Tab10ID,Tab11ID,Tab12ID,OnWare,Price) VALUES (".$tp->total_id.",'".$tp->all_name."',".$tov.",".$tp->tab2_id.",".$tp->tab3_id.",".$tp->tab4_id.",".$tp->tab5_id.",".$tp->tab6_id.",".$tp->tab7_id.",".$tp->tab8_id.",".$tp->tab9_id.",".$tp->tab10_id.",1,0,".$tp->sklcnt.",".$tp->sklpr.");\n";
  $str.="</textarea>";
?>