<?php
include("./helper/curl.php");
include("./helper/createXml.php");

$env    = parse_ini_file('.env');
$api    = $env['api'];
$sign   = $_GET['sign'] ?? '';
$url    = $api . "?sign=$sign";
$method = "GET";
$curl   = curl($url, $method);
$data   = json_decode($curl, true);

$signName  = htmlspecialchars($data['data']['sign'] ?? '');
$date      = htmlspecialchars($data['data']['date'] ?? '');
$period    = htmlspecialchars($data['data']['period'] ?? '');
$horoscope = htmlspecialchars($data['data']['horoscope'] ?? '');

$xmlContent = generateXml($signName, $date, $period, $horoscope);

$dir = __DIR__ . "/xml";
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$filename = __DIR__ . "/xml/{$signName}.xml";
file_put_contents($filename, $xmlContent);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Horóscopo - <?php echo htmlspecialchars($data['data']['sign']); ?></title>
<link rel="stylesheet" href="./css/show_zodiac_sign.css">
</head>
<body>
    <main class="container">
        <section class="card">
            <header class="card-header">
                <h2><?= $signName ?></h2>
            </header>
            <div class="card-date">
                <span class="date">
                    <?php echo htmlspecialchars($data['data']['date']); ?>
                    (<?= $period ?>)
                </span>
            </div>
            <div class="card-content">
                <p>
                    <?= $horoscope; ?>
                </p>
            </div>
            <footer class="card-footer">
                <a class="btn-back" href="http://localhost:8080/">← Voltar</a>
            </footer>
        </section>
    </main>
</body>
</html>