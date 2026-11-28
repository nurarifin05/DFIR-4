<?php
$p=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if(strpos($p,'/upload/')===0){http_response_code(403);exit('Forbidden');}
if(in_array($p,['/robots.txt','/sitemap.xml','/favicon.ico','/assets/css/style.css','/assets/js/main.js','/assets/images/logo.png','/assets/images/banner.jpg','/assets/images/tambang.jpg'],true)) return false;
require __DIR__.'/index.php';
