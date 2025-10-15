<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Cifrario di Vigenère</title>
</head>
<body>
    <p>Seleziona cifrario</p>
    <a href="cifrarioCesare.php">Cifrario di Cesare</a><br>
    <a href="cifrarioVigenere.php">Cifrario di Vigenère</a><br>
    <a href="cifrarioROT13.php">Cifrario ROT13</a><br>
    <hr>

    <h2>Cifrario di Vigenère</h2>

    <form action="cifrarioVigenere.php" method="post">
        <label>Chiave (solo lettere):</label><br>
        <input type="text" id="key" name="key" required><br><br>

        <label for="inputText">Testo da cifrare o decifrare:</label><br>
        <textarea id="inputText" name="inputText" rows="4" cols="50"></textarea><br><br>

        <input type="submit" name="action" value="Cifra">
        <input type="submit" name="action" value="Decifra">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $inputText = strtoupper($_POST["inputText"] ?? '');
        $key = strtoupper($_POST["key"] ?? '');
        $action = $_POST["action"] ?? '';
        $risultato = '';

        if (!ctype_alpha($key)) {
            echo "<p style='color:red;'>Errore: la chiave deve contenere solo lettere A-Z.</p>";
            exit;
        }

        $keyLength = strlen($key);
        $j = 0; 

        for ($i = 0; $i < strlen($inputText); $i++) {
            $char = $inputText[$i];

            if (ctype_alpha($char)) {
                $offset = ord('A');
                $keyChar = $key[$j % $keyLength];
                $keyShift = ord($keyChar) - $offset;

                if ($action === "Decifra") {
                    $shifted = (ord($char) - $offset - $keyShift + 26) % 26;
                } else { // Cifra
                    $shifted = (ord($char) - $offset + $keyShift) % 26;
                }

                $risultato .= chr($shifted + $offset);
                $j++; // avanza nella chiave solo se la lettera è alfabetica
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
