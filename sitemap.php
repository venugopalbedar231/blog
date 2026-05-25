<?php 
require_once('./config/config.php');
$pages = mysqli_query($conn, 'SELECT url FROM posts');
header("Content-Type: application/xml; charset=utf-8");
echo '<!--?xml version="1.0" encoding="UTF-8"?-->'.PHP_EOL; 
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemalocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . PHP_EOL;
 echo '<url>' . PHP_EOL;
 echo '<loc>http://venugopal.rf.gd/</loc>' . PHP_EOL;
 echo '<changefreq>daily</changefreq>' . PHP_EOL;
 echo '</url>' . PHP_EOL;
 echo '<url>' . PHP_EOL;
 echo '<loc>http://venugopal.rf.gd/blog/</loc>' . PHP_EOL;
 echo '<changefreq>daily</changefreq>' . PHP_EOL;
 echo '</url>' . PHP_EOL;
while($row = mysqli_fetch_assoc($pages)){
 echo '<url>' . PHP_EOL;
 echo '<loc>http://venugopal.rf.gd/'.$row["url"] .'</loc>' . PHP_EOL;
 echo '<changefreq>daily</changefreq>' . PHP_EOL;
 echo '</url>' . PHP_EOL;
}
echo '</urlset>' . PHP_EOL;