<?php

require __DIR__."/inc/all.inc.php";

$test=gen_names_overview();

render('index.view',['test'=>$test]);