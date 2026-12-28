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

function guard($condition,$why){ if(!$condition) throw new RuntimeException('CHECK '.$why); }
function inspectArticle($slug,$expected=null){
 $url='https://arsdeveloper.co.uk/blog/'.$slug;
 $c=curl_init($url);
 curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>18,CURLOPT_USERAGENT=>'ARS editorial QA',CURLOPT_HTTPHEADER=>['Cache-Control: no-cache'],CURLOPT_HEADER=>true]);
 $raw=curl_exec($c);
 guard($raw!==false && curl_getinfo($c,CURLINFO_HTTP_CODE)==200,'HTTP '.$slug);
 $size=curl_getinfo($c,CURLINFO_HEADER_SIZE);
 $html=substr($raw,$size);
 preg_match('/^X-Robots-Tag:\s*(.+)$/mi',substr($raw,0,$size),$header);
 $d=new DOMDocument();
 @$d->loadHTML('<?xml encoding="utf-8" ?>'.$html,LIBXML_NONET);
 $x=new DOMXPath($d);
 $val=function($q)use($x){return trim($x->evaluate('string('.$q.')'));};
 $canonical=$val('//link[@rel="canonical"]/@href');
 $robots=$val('//meta[@name="robots"]/@content');
 guard($canonical===$url && stripos($robots,'noindex')===false && $x->query('//h1')->length===1,'SEO '.$slug);
 if($expected){
  guard($val('//h1')===$expected['title'],'heading '.$slug);
  guard($val('//meta[@name="description"]/@content')===$expected['meta_description'],'description '.$slug);
  $article=$val('//div[@class="blog-details__article"]');
  guard(strpos($article,'Explore PackSlip for packing and dispatch')!==false,'body '.$slug);
  guard(!preg_match('/34 free modules|all 34 modules|free with no order limits|PackSlip can send automated|hundreds of orders from a CSV/i',$html),'stale copy '.$slug);
 }
 return [$canonical,$robots,trim($header[1]??''),$x->query('//form')->length,$x->query('//a[contains(@href,"wa.me")]')->length];
}
function backupFile($path,$data){
 $json=json_encode($data,JSON_THROW_ON_ERROR);
 guard(file_put_contents($path,$json,LOCK_EX)===strlen($json)&&file_get_contents($path)===$json,'backup');
}
function applyData($rows,$hash,$changes){
 return DB::transaction(function()use($rows,$hash,$changes){
   $current=$rows(true);
   guard(hash_equals($hash,fingerprint($current)),'concurrent edit');
   foreach($changes as $slug=>$fields){
    guard(isset($current[$slug])&&count($fields)===11,'scope');
    guard(DB::table('blog_posts')->where('slug',$slug)->where('id',$current[$slug]['id'])->update($fields)===1,'write');
   }
   $updated=$rows();
   foreach($changes as $slug=>$fields)foreach($fields as $key=>$value)guard($updated[$slug][$key]===$value,'readback '.$key);
   return fingerprint($updated);
 });
}
$backup=$home.'/seo-fix-backups/20261229-packslip-four-v1';
$expectedHash='0c2eb73028065c8ae56f731fa99c0789059d23a869e79e764a535fb2f9639e72';
$changes=json_decode(<<<'DATA'
{
  "best-free-shopify-apps-small-stores-2026": {
    "title": "Best Free Shopify Apps for Small Stores in 2026",
    "meta_title": "Best Free Shopify Apps for Small Stores in 2026",
    "og_title": "Best Free Shopify Apps for Small Stores in 2026",
    "twitter_title": "Best Free Shopify Apps for Small Stores in 2026",
    "meta_description": "Compare free Shopify tools for packing, reviews and email. Check plan limits, customer data and theme performance before choosing an app.",
    "og_description": "Compare free Shopify tools for packing, reviews and email. Check plan limits, customer data and theme performance before choosing an app.",
    "twitter_description": "Compare free Shopify tools for packing, reviews and email. Check plan limits, customer data and theme performance before choosing an app.",
    "excerpt": "Compare free Shopify tools for packing, reviews and email. Check plan limits, customer data and theme performance before choosing an app.",
    "featured_image_alt": "Illustration of a Shopify app selection screen",
    "content": "<p>Start with one order that took longer than it should have. If the delay was finding stock, test a pick list. If the buyer could not find a tracking number, inspect the shipping email. Installing a reviews widget will solve neither problem.</p>\n<h2>Fulfilment &amp; Shipping</h2>\n<p>For occasional orders, try printing a packing slip in Shopify first. If two people pick from the same shelf, compare a combined SKU list with your individual slips. <a href=\"https://packslip.arsdeveloper.co.uk/\">PackSlip</a> is our app. Its Free Core covers branded packing slips, invoices, exports and SKU pick lists. The <a href=\"https://apps.shopify.com/packslip-dev\">Shopify App Store listing</a> separates these from optional AI Pro assistance.</p>\n<h2>Reviews &amp; Social Proof</h2>\n<p>For a reviews app, check whether a buyer can attach a photo, whether the merchant can reply and whether reviews export with product identifiers. Ask for a sample export before committing. A CSV containing only product titles can be difficult to match after a catalogue rename.</p>\n<h2>Email &amp; Abandoned Cart</h2>\n<p>Check existing Shopify automations before adding a second sender. In a test store, abandon one checkout using an address you control. Inspect the sender, timing and unsubscribe link. If two messages arrive for one event, trace both rules before enabling either in production.</p>\n<h2>Trust &amp; Conversion</h2>\n<p>Open a product page on a narrow screen. Can a customer read the delivery estimate, change the variant and reach the buy button without closing a pop-up? Check again after enabling each widget.</p>\n<h2>How to Choose</h2>\n<p><strong>Example decision sheet, December 2026.</strong> Suppose a shop sends 80 orders a month. A hypothetical plan offering 50 monthly messages would fall 30 short even at one message per order.</p>\n<ul><li><strong>Packing:</strong> compare Shopify printing and Free Core against the same two sample orders. Check quantities and SKU variants.</li><li><strong>Reviews:</strong> compare free collection with the price of exporting photos and historical reviews.</li><li><strong>Messaging:</strong> count sends per order and check what happens at the limit. Include provider fees.</li></ul>\n<h2>What \"free\" costs on a Shopify store</h2>\n<p>Free apps are rarely free of consequence. Most add a script to every page, some add a widget that shifts the layout as it loads, and a few inject a backlink or badge you did not agree to display. On a store with a slim margin, the real price is the speed of the product page.</p>\n<p>Install one at a time and measure. Record the product page's largest contentful paint before and after, and keep the app only if the feature is worth the number it added. Four or five apps installed in one sitting cannot be untangled afterwards.</p>\n<h2>Uninstalling does not always remove the app</h2>\n<p>Apps that edited your theme often leave their code behind when removed, because the uninstall reverses the app's own settings rather than the theme changes it made. Stores accumulate these: snippets, script tags and leftover divs from apps that have not been used in years.</p>\n<p>After uninstalling, search the theme for the app's name and check for orphaned script tags. Duplicate a theme before doing it, so a mistake is a revert rather than an incident on a live store.</p>\n<h2>Frequently Asked Questions</h2>\n<h3>Are free Shopify apps actually good?</h3>\n<p>A free plan can work when its limits, support and export options fit your shop. Check what happens when the trial ends before importing live data.</p>\n<h3>What is the best free fulfilment app?</h3>\n<p>For basic documents, start with Shopify printing. If your team needs consolidated picking, use our <a href=\"/blog/how-to-print-packing-slips-shopify-free-app\">packing slip guide</a> to compare the output before choosing.</p>\n<p><a href=\"https://packslip.arsdeveloper.co.uk/\">Explore PackSlip for packing and dispatch</a></p>"
  },
  "shopify-bulk-order-fulfillment-free-app": {
    "title": "Shopify Bulk Order Fulfilment: Check Batches Before Dispatch",
    "meta_title": "Shopify Bulk Order Fulfilment: Check Batches Before Dispatch",
    "og_title": "Shopify Bulk Order Fulfilment: Check Batches Before Dispatch",
    "twitter_title": "Shopify Bulk Order Fulfilment: Check Batches Before Dispatch",
    "meta_description": "Prepare Shopify orders in batches, spot duplicate tracking numbers and hold exceptions before confirming fulfilment or notifying customers.",
    "og_description": "Prepare Shopify orders in batches, spot duplicate tracking numbers and hold exceptions before confirming fulfilment or notifying customers.",
    "twitter_description": "Prepare Shopify orders in batches, spot duplicate tracking numbers and hold exceptions before confirming fulfilment or notifying customers.",
    "excerpt": "Prepare Shopify orders in batches, spot duplicate tracking numbers and hold exceptions before confirming fulfilment or notifying customers.",
    "featured_image_alt": "Illustration of orders selected for batch processing",
    "content": "<p>A courier spreadsheet with three rows can describe two parcels, or one parcel twice. Count the physical parcels and check the order lines before making any bulk change. The shipping confirmation may go to a buyer as soon as you confirm fulfilment.</p>\n<h2>Choose the right Shopify bulk action</h2>\n<p>Use <a href=\"https://help.shopify.com/en/manual/fulfillment/fulfilling-orders/bulk-fulfillment\">Shopify’s bulk fulfilment instructions</a> for orders you fulfil yourself. Check the location and selected items. If a third party ships the order, confirm who updates Shopify before you make a second update.</p>\n<h2>How to prepare a batch with PackSlip</h2>\n<p>Our <a href=\"https://packslip.arsdeveloper.co.uk/\">PackSlip</a> Free Core provides packing documents, order exports and SKU pick lists. Follow the <a href=\"/blog/how-to-print-packing-slips-shopify-free-app\">packing slip guide</a> to check a batch against physical stock. An exported file alone does not import courier references or send shipping updates.</p>\n<ol><li><strong>Example order 101:</strong> one blue mug, one packed parcel, reference 00127. Match the label to the order.</li><li><strong>Example order 102:</strong> two mugs ordered, one available. Hold it until you agree a split shipment or obtain stock.</li><li><strong>Example order 103:</strong> a separate parcel repeats 00127. Check the original label and correct the duplicate before dispatch.</li></ol>\n<p>In this fictional batch only 101 is a candidate for confirmation, once you verify its label independently. Keep the two exceptions on the worklist. After confirmation, reopen the order and compare its fulfilled quantity with the parcel contents.</p>\n<h2>Who Benefits Most</h2>\n<p>Teams handing work from a picker to a dispatcher can record the order number, location, packed quantity and exception owner. For a single shipment, opening the individual order may be quicker.</p>\n<h2>What Does It Cost?</h2>\n<p>The <a href=\"https://apps.shopify.com/packslip-dev\">Shopify App Store listing</a> describes Free Core and optional AI Pro. Check the costs of shipping labels, courier integration and any CSV importer separately.</p>\n<h2>Where bulk fulfilment actually breaks</h2>\n<p>Fulfilling hundreds of orders at once runs into Shopify's API rate limits, and a tool that does not handle them politely will fail part-way through — leaving some orders fulfilled, some not, and no clear record of which. The recovery is worse than doing it by hand.</p>\n<p>Ask how the tool handles a partial failure. Retrying with increasing delays and a report of exactly what succeeded is the difference between a bulk action you can trust on a busy day and one you only use when there is time to check it afterwards.</p>\n<h2>Tracking numbers are where the errors hide</h2>\n<p>Bulk fulfilment usually means importing a spreadsheet from the courier, and spreadsheets are where tracking numbers get mangled: leading zeros stripped, long numbers turned into scientific notation, order references matched to the wrong row. The customer receives a confirmation with somebody else's tracking number.</p>\n<p>Import the file as text, match on order name rather than row order, and have the tool show you a preview before it sends anything. One wrong column on a hundred orders is a hundred support conversations.</p>\n<h2>Frequently Asked Questions</h2>\n<h3>Can I bulk-upload tracking numbers from a CSV?</h3>\n<p>Check the importer used by your courier or store. Test one valid line and one duplicate first. A packing export does not establish CSV upload support.</p>\n<h3>Are customers notified automatically?</h3>\n<p>Review the notification option in your fulfilment flow and any carrier automations. Verify one test shipment before a bulk run.</p>\n<h3>Is there an order limit?</h3>\n<p>Limits vary by operation and provider. Confirm the current batch size in your chosen tool before selecting orders.</p>\n<h3>Does it work on all Shopify plans?</h3>\n<p>Check your Shopify permissions, fulfilment location and third-party integration requirements for the action you need.</p>\n<p><a href=\"https://packslip.arsdeveloper.co.uk/\">Explore PackSlip for packing and dispatch</a></p>"
  },
  "shopify-order-notifications-reduce-wismo-tickets": {
    "title": "Shopify Order Notifications: How to Reduce WISMO Tickets",
    "meta_title": "Shopify Order Notifications: How to Reduce WISMO Tickets",
    "og_title": "Shopify Order Notifications: How to Reduce WISMO Tickets",
    "twitter_title": "Shopify Order Notifications: How to Reduce WISMO Tickets",
    "meta_description": "Map Shopify order updates to real dispatch events, avoid duplicate notifications and measure where-is-my-order enquiries per 100 shipments.",
    "og_description": "Map Shopify order updates to real dispatch events, avoid duplicate notifications and measure where-is-my-order enquiries per 100 shipments.",
    "twitter_description": "Map Shopify order updates to real dispatch events, avoid duplicate notifications and measure where-is-my-order enquiries per 100 shipments.",
    "excerpt": "Map Shopify order updates to real dispatch events, avoid duplicate notifications and measure where-is-my-order enquiries per 100 shipments.",
    "featured_image_alt": "Illustration of a customer reading an order update",
    "content": "<p>WISMO means “Where is my order?” A useful answer tells the buyer what has actually happened, who has the parcel and when they should expect the next update. A label created at 09:00 is weak evidence that a carrier collected the parcel at 16:00.</p>\n<h2>Why Customers Ask \"Where Is My Order?\"</h2>\n<p>Compare the order confirmation, shipping confirmation and carrier page for one test order. Write down the dates shown in all three places. A promise of next-day delivery can conflict with a two-day picking window even when each system is operating correctly.</p>\n<h2>Three changes to test before adding a sender</h2>\n<ol><li><strong>Order placed:</strong> use Shopify’s order confirmation to state the expected preparation window. Give pre-orders their own wording.</li><li><strong>Parcel packed:</strong> check the order and address internally. Our <a href=\"https://packslip.arsdeveloper.co.uk/\">PackSlip</a> helps staff prepare documents and review dispatch details. Only describe a handover when someone can verify it.</li><li><strong>Carrier scan:</strong> choose one responsible sender for each event. Compare the carrier notification with your Shopify template so customers receive one clear update.</li></ol>\n<h2>How to check your Shopify settings</h2>\n<p>Start with <a href=\"https://help.shopify.com/en/manual/fulfillment/setup/notifications/customer-notifications\">Shopify’s customer notification settings</a>. Preview the message, confirm its reply address and open the status link on a phone. For WhatsApp, check the separate messaging provider, permissions, opt-in records and applicable charges first.</p>\n<h2>Measure support demand fairly</h2>\n<p>Example only: six distinct delivery enquiries for 120 shipments equals five per 100. Compare similar dispatch periods and count one conversation per issue. Separate delays caused by the carrier from questions caused by unclear wording.</p>\n<h2>The gap that creates the ticket</h2>\n<p>For a parcel packed on Friday after collection, try this example: “Your parcel is packed. Our next collection is Monday. We will email the tracking link after dispatch.” Use that wording only if the timetable and sender are correct.</p>\n<h2>Make the shipping email carry its own tracking</h2>\n<p>Include a carrier name, a tracking reference and a support route. Check that the link still works in a plain-text email. If the first scan is pending, explain when the buyer should contact you.</p>\n<p>Notification templates are Liquid, so they can branch: a different message for a split shipment, for a pre-order, or for an item you know is slower. Those three branches cover most of the remaining tickets, and they are a one-off edit rather than a subscription.</p>\n<h2>Frequently Asked Questions</h2>\n<h3>What does WISMO mean?</h3>\n<p>WISMO stands for “Where is my order?” Count genuine order-status questions separately from returns, missing items and address changes.</p>\n<h3>Can I send WhatsApp order updates on Shopify?</h3>\n<p>Use a supported messaging integration with the required permission and an appropriate template. Check the actual sender and cost. The <a href=\"https://apps.shopify.com/packslip-dev\">Shopify App Store listing</a> describes our packing tools and optional AI services.</p>\n<p><a href=\"https://packslip.arsdeveloper.co.uk/\">Explore PackSlip for packing and dispatch</a></p>"
  },
  "free-shopify-order-tracking-app-branded": {
    "title": "Free Shopify Order Tracking: When to Add a Branded Page",
    "meta_title": "Free Shopify Order Tracking: When to Add a Branded Page",
    "og_title": "Free Shopify Order Tracking: When to Add a Branded Page",
    "twitter_title": "Free Shopify Order Tracking: When to Add a Branded Page",
    "meta_description": "Compare Shopify’s order status page with a branded tracking app. Test carrier links, split deliveries, privacy and free-plan limits.",
    "og_description": "Compare Shopify’s order status page with a branded tracking app. Test carrier links, split deliveries, privacy and free-plan limits.",
    "twitter_description": "Compare Shopify’s order status page with a branded tracking app. Test carrier links, split deliveries, privacy and free-plan limits.",
    "excerpt": "Compare Shopify’s order status page with a branded tracking app. Test carrier links, split deliveries, privacy and free-plan limits.",
    "featured_image_alt": "Illustration of shipment tracking on a phone and desktop",
    "content": "<p>Before installing a free tracking app, follow a buyer’s shipping email from a phone. Can they identify the parcel, read the last carrier update and contact the store when a delivery is late? Record the first missing answer.</p>\n<h2>Why a Branded Tracking Page Matters</h2>\n<p>Your store can explain cut-off times, local collection and split deliveries in language a carrier cannot. Keep a direct route to the carrier when it has fresher information. Avoid letting an upsell cover the delivery status.</p>\n<h2>Where packing ends and tracking begins</h2>\n<p>Our <a href=\"https://packslip.arsdeveloper.co.uk/\">PackSlip</a> Free Core supports documents, picking and dispatch checks. For the customer-facing journey, start with the <a href=\"https://help.shopify.com/en/manual/fulfillment/setup/order-status-page\">Shopify order status page</a>. The tracking information a customer sees depends on the fulfilment data and carrier support.</p>\n<h2>How to Set It Up</h2>\n<ol><li>Use a test order and check its shipping details against the fulfilment record. Keep customer data out of screenshots.</li><li>Open the order status link through the intended customer flow. Confirm that private order details require the expected verification.</li><li>Test two parcels. In a fictional example, parcel A has arrived and parcel B awaits collection. A page showing the entire order as delivered fails this check.</li><li>Repeat with an unsupported carrier. A working carrier link and a clear support route are useful fallbacks.</li></ol>\n<h2>What Does It Cost?</h2>\n<p>Compare your existing Shopify plan with the tracking provider’s monthly shipment allowance, custom domain charges and messaging fees. Check the <a href=\"https://apps.shopify.com/packslip-dev\">Shopify App Store listing</a> for PackSlip’s own scope before comparing subscriptions.</p>\n<h2>Why a branded tracking page pays for itself</h2>\n<p>Check whether the page earns its fee. For example, a £15 monthly tool that saves five minutes per resolved enquiry would need to prevent ten such enquiries to cover its fee at £18 per staff hour. Measure actual time saved and include setup costs before deciding.</p>\n<h2>What to check before choosing one</h2>\n<p>Carrier coverage is the first question, and for UK stores that means Royal Mail, Evri, DPD, Yodel and DHL rather than a long list weighted towards other markets. An app that cannot read your main carrier's updates gives you a branded page with nothing on it.</p>\n<p>Review the requested app permissions, data retention and deletion process. A customer should never need to post an order number and address in a public comment to get help.</p>\n<h2>Frequently Asked Questions</h2>\n<h3>Is the tracking page on my own domain?</h3>\n<p>Check the final URL opened by a test buyer. A logo on a hosted page does not establish custom-domain support.</p>\n<h3>Does it send WhatsApp notifications?</h3>\n<p>Verify the tracking provider’s messaging integration, opt-in requirements and fees separately.</p>\n<h3>Will it work with my theme?</h3>\n<p>Preview the tracking entry point on a duplicate theme and test the actual status page on mobile before publishing.</p>\n<h3>Is there really no cost?</h3>\n<p>A free tier may limit shipments, carriers or custom branding. Confirm the terms for your expected monthly volume.</p>\n<p><a href=\"https://packslip.arsdeveloper.co.uk/\">Explore PackSlip for packing and dispatch</a></p>"
  }
}
DATA
,true,512,JSON_THROW_ON_ERROR);
$afterHash=null;
try{
 guard(array_keys($changes)===$slugs,'allowlist');
 $before=$rows();
 guard(fingerprint($before)===$expectedHash,'source changed');
 guard(!file_exists($backup)&&mkdir($backup,0700,true),'private backup path');
 backupFile($backup.'/original.json',$before);
 $original=[];
 foreach($changes as $k=>&$fields){
  $control[$k]=inspectArticle($k);
  $fields['updated_at']=now()->format('Y-m-d H:i:s');
  $original[$k]=array_intersect_key($before[$k],$fields);
  guard(count($original[$k])===11,'fields');
 }
 unset($fields);
 backupFile($backup.'/restore-fields.json',$original);
 $afterHash=applyData($rows,$expectedHash,$changes);
 backupFile($backup.'/applied.json',['hash'=>$afterHash]);
 foreach($changes as $k=>$expected){
  guard(inspectArticle($k,$expected)===$control[$k],'robots or controls '.$k);
 }
 backupFile($backup.'/verified.json',$control);
 echo "VERIFIED 4 article bodies, headings, descriptions, response codes, canonicals, robots and control counts\n";
}catch(Throwable $e){
 echo 'STOP '.(strpos($e->getMessage(),'CHECK ')===0?$e->getMessage():get_class($e)).PHP_EOL;
 if($afterHash){
  try{applyData($rows,$afterHash,$original);echo "ROLLBACK complete\n";}
  catch(Throwable $failure){echo "ROLLBACK requires verification\n";}
 }
 exit(1);
}
