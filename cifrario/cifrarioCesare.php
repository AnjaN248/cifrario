<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Cifrario di Cesare</title>
</head>
<body>
    <p>Seleziona cifrario</p>
    <a href="cifrarioCesare.php">Cifrario di Cesare</a><br>
    <a href="cifrarioVigenere.php">Cifrario di Vigenere</a><br>
    <a href="cifrarioROT13.php">Cifrario ROT13</a><br>
    <hr>

    <h2>Cifrario di Cesare</h2>

    <form action="cifrarioCesare.php" method="post">
        <label>Chiave (1–25):</label><br>
        <input type="number" id="key" name="key" min="1" max="25" required><br><br>

        <label>Testo da cifrare o decifrare:</label><br>
        <textarea id="inputText" name="inputText" rows="4" cols="50" required></textarea><br><br>

        <input type="submit" name="action" value="Cifra">
        <input type="submit" name="action" value="Decifra">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $inputText = strtoupper($_POST["inputText"] ?? '');
        $key = intval($_POST["key"] ?? 0);
        $action = $_POST["action"] ?? '';
        $risultato = '';

        if ($action === "Decifra") {
            $key = 26 - $key;
        }

        for ($i = 0; $i < strlen($inputText); $i++) {
            $char = $inputText[$i];

            if (ctype_alpha($char)) { 
                $offset = ord('A');
                $risultato .= chr((ord($char) - $offset + $key) % 26 + $offset);
            } else {
                $risultato .= $char; 
            }
        }

        echo "<h3>Risultato:</h3>";
        echo "<textarea rows='4' cols='50'>" . htmlspecialchars($risultato) . "</textarea>";
    }
    ?>
</body>
</html>
