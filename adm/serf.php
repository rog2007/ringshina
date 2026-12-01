<?php
  $file = file_get_contents("http://www.am-shina.ru");
  preg_match_all("#<a(.*)>(.*)</a>#iU",$file,$dm,PREG_SET_ORDER);
 // echo $dm[0][1];
 // echo $dm[1][1];
  echo $dm[2][2];
  /*$i=0;
  $j=0;
  while($dm[$j][$i])
  {
    while($dm[$j][$i])
    {
      echo "dm[$j][$i]=".$dm[$j][$i]." ; ";
      $i++
      if($j>100 || $i>100) break;
    }
    echo "<br/>";
    if($j>100 || $i>100) break;
    $j++;
    $i=0;
  }     */
  //echo $file;
?>