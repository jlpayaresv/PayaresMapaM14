<?php
header("Content-Type: text/xml; charset=utf-8");

// URL del GetCapabilities de tu GeoServer
$geoserver_url = "https://geoserver.idesinde.com:8443/geoserver/ows?service=WFS&version=1.1.0&request=GetCapabilities";

// Obtener el XML desde el servidor (sin pasar por el navegador)
$xml = file_get_contents($geoserver_url);

if ($xml === FALSE) {
    http_response_code(500);
    echo "<error>No se pudo conectar con GeoServer</error>";
} else {
    echo $xml;
}
?>
