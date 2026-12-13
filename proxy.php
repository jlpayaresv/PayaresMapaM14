<?php
header("Content-Type: text/xml; charset=utf-8");

$geoserver_url = "https://geoserver.idesinde.com:8443/geoserver/ows?service=WFS&version=1.1.0&request=GetCapabilities";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $geoserver_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);

// Evita el error de certificado SSL en puertos personalizados (8443)
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$xml = curl_exec($ch);
$error = curl_error($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($xml === false || $http_code !== 200) {
    http_response_code(500);
    echo "<error>Error cURL ($http_code): " . htmlspecialchars($error) . "</error>";
} else {
    echo $xml;
}
?>

