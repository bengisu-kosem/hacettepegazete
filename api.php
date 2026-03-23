<?php
header('Content-Type: application/json; charset=utf-8');
$url = "https://gazete.hacettepe.edu.tr/";
$html = file_get_contents($url);
preg_match_all('/<article class="item">(.*?)<\/article>/s', $html, $matches);

$cikti = [];
foreach ($matches[1] as $haber) {
    preg_match('/<h3 class="title"><a href="(.*?)".*?>(.*?)<\/a><\/h3>/', $haber, $detay);
    $cikti[] = [
        "dc:title" => strip_tags($detay[2] ?? ""),
        "dc:identifier" => $detay[1] ?? "",
        "dc:publisher" => "Gazete Hacettepe",
        "dc:language" => "tr"
    ];
}
echo json_encode($cikti, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>