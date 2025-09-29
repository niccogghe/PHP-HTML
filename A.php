<?php
// Determina il metodo di invio
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET") {
    $n = isset($_GET["n"]) ? intval($_GET["n"]) : 0;
} else {
    $n = isset($_POST["n"]) ? intval($_POST["n"]) : 0;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Forma generata</title>
    <style>
        body {
            font-family: monospace;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <h1>Forma generata</h1>

    <?php if ($n > 0): ?>
        <p>Hai inserito N = <?php echo $n; ?>. Ecco la forma:</p>
        <pre>
<?php
for ($i = 1; $i <= $n; $i++) {
    echo str_repeat("# ", $i) . "\n";
}
?>
        </pre>
    <?php else: ?>
        <p>Valore non valido. Torna indietro e inserisci un numero maggiore di 0.</p>
    <?php endif; ?>

    <p><a href="forma.html">Torna alla pagina iniziale</a></p>
</body>
</html>
