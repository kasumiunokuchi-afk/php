<?php
$name = htmlspecialchars($_POST['my_name'], ENT_QUOTES);
$shouhin = htmlspecialchars($_POST['shouhin'], ENT_QUOTES);
$num = htmlspecialchars($_POST['num'], ENT_QUOTES);

print '私の名前は' . $name . "<br />";
print 'ご希望の商品は' . $shouhin . "<br />";
print 'ご注文数は' . $num . "<br />";

