<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>ООО "Наутилус-Х". Автошины и диски. Оптом и в розницу. Бесплатная доставка по Москве. Организация доставки в регионы.</title>
<meta name="description" content="" /><meta name="keywords" content="" />
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251" />
<style type="text/css">
  #tblm{border:2px solid #000;border-collapse: collapse;font:14px Arial}
  #tblm td{border:1px solid #000;padding:2px 5px}
  #tblm .hd td{text-align:center;font-weight:bold}
</style>
</head><body>
<?php
  require ("connect.php");
  $res=mysql_query("select post_id,tb3_nm,tb4_nm,p_width,p_height,tab6,tb7_nm,tb8_nm,tb9_nm,tb10_nm,price,cnt,all_name,supplier from totala left join tab3a on tab3_id=tb3_id left join tab4a on tab4_id=tb4_id
  left join tab7a on tab7_id=tb7_id left join tab8a on tab8_id=tb8_id left join tab9a on tab9_id=tb9_id
  left join tab10a on tab10_id=tb10_id where cnt>0 and tab4_id is not null and price>100 order by tab6,concat(p_width,'/',p_height),tb4_nm");
  $str.="<table id=\"tblm\"><tr class=\"hd\"><td>№</td><td>id</td><td>Наименование</td><td>Бренд</td><td>Модель</td><td>Размер</td><td>Индексы</td><td>Шип</td><td>Сезонность</td><td>Цена</td><td>Кол</td><td>Поставщик</td></tr>";
  $row=1;
  while($r_s=mysql_fetch_object($res))
  {
    $price=ceil($r_s->price+($r_s->price/100)*7);
    $str.="<tr><td>{$row}</td><td>".$r_s->post_id."</td><td>".$r_s->tb3_nm." ".$r_s->tb4_nm." ".$r_s->p_width."/".$r_s->p_height." ".$r_s->tab6." ".$r_s->tb7_nm." ".$r_s->tb8_nm." ".$r_s->tb9_nm."</td><td>".$r_s->tb3_nm."</td><td>".$r_s->tb4_nm."</td><td>".$r_s->p_width."/".$r_s->p_height." ".$r_s->tab6."</td><td>".$r_s->tb7_nm." ".$r_s->tb8_nm."</td><td>".$r_s->tb9_nm."</td><td>".$r_s->tb10_nm."</td><td>".$price."</td><td>".$r_s->cnt."</td><td>".$r_s->supplier."</td></tr>";
    $row++;
  }
  $str.="</table>";
  echo $str;
?>
</body></html>