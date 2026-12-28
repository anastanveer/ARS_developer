<?php
ini_set('display_errors','0');
umask(0077);
$home=getenv('HOME');
chdir($home.'/arsdeveloper_app') or exit(1);
require 'vendor/autoload.php';
$app=require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
$slugs=json_decode('["best-free-shopify-apps-small-stores-2026","shopify-bulk-order-fulfillment-free-app","shopify-order-notifications-reduce-wismo-tickets","free-shopify-order-tracking-app-branded"]',true);
$rows=function($lock=false)use($slugs){
 $q=DB::table('blog_posts')->whereIn('slug',$slugs)->orderBy('slug');
 if($lock)$q->lockForUpdate();
 $result=[];
 foreach($q->get() as $row){
  if(!$row->is_published)throw new Exception('not published');
  $result[$row->slug]=(array)$row;
 }
 if(count($result)!==4)throw new Exception('missing');
 return $result;
};
function fingerprint($rows){return hash('sha256',json_encode($rows,JSON_THROW_ON_ERROR));}

try {
 $data=$rows();
 echo 'SOURCE_HASH '.fingerprint($data).PHP_EOL;
 foreach($data as $v){
 echo 'POST '.substr($v['slug'],0,16).' '.strlen($v['content']).' '.substr_count($v['content'],'<img').' '.substr_count($v['content'],'<a ').' '.substr_count($v['content'],'<h2').PHP_EOL;
 }
} catch(Throwable $e) {echo 'Read check failed '.get_class($e).PHP_EOL;exit(1);}
