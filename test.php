<?php
$subject="youssi_f@gmail.com";
$regex = '/^[a-zA-Z0-9_.]+@[a-zA-Z]{3,10}+\.[a-zA-Z]{3,5}$/';
$subject=preg_match($regex, $subject);
echo $subject?'true':'false';