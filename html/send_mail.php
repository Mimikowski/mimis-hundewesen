<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// -------------------------------------------------------------
// HIER DEINE E-MAIL-ADRESSE EINTRAGEN:
// -------------------------------------------------------------
$empfaenger = "mimis.hundewesen@gmail.com";
$betreff    = "Neue Trainingsanfrage über die Website";

// 1. Spam-Schutz (Honeypot)
if (!empty($_POST["website"])) {
    exit("Vielen Dank!");
}

// 2. Datenschutz-Prüfung
if (!isset($_POST["datenschutz"])) {
    die("Fehler: Bitte akzeptiere die Datenschutzerklärung.");
}

// 3. Daten bereinigen
function clean($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

$vorname    = clean($_POST["vorname"] ?? "");
$nachname   = clean($_POST["nachname"] ?? "");
$email      = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
$telefon    = clean($_POST["telefon"] ?? "");
$plz        = clean($_POST["plz"] ?? "");
$ort        = clean($_POST["ort"] ?? "");
$hund_name  = clean($_POST["hund_name"] ?? "");
$hund_alter = clean($_POST["hund_alter"] ?? "");
$hund_rasse = clean($_POST["hund_rasse"] ?? "");
$nachricht  = clean($_POST["nachricht"] ?? "Keine Nachricht");

if (empty($vorname) || empty($nachname) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Fehler: Bitte gib einen gültigen Namen und eine korrekte E-Mail-Adresse an.");
}

// 4. E-Mail-Text formatieren
$text  = "Neue Trainingsanfrage:\n\n";
$text .= "Halter:   {$vorname} {$nachname}\n";
$text .= "E-Mail:   {$email}\n";
$text .= "Telefon:  {$telefon}\n";
$text .= "Ort:      {$plz} {$ort}\n\n";
$text .= "Hund:     {$hund_name} ({$hund_alter}, {$hund_rasse})\n";
$text .= "Nachricht:\n{$nachricht}\n";

// 5. Absenden
$headers   = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-type: text/plain; charset=UTF-8";
$headers[] = "From: Hundeschule Website <noreply@" . $_SERVER['SERVER_NAME'] . ">";
$headers[] = "Reply-To: {$email}";

$erfolg = mail($empfaenger, $betreff, $text, implode("\r\n", $headers));
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Anfrage erhalten</title>
  <style>
    body { font-family: sans-serif; background: #f4f8ff; display: flex; justify-content: center; align-items: center; min-height: 80vh; margin: 0; }
    .card { background: #fff; padding: 40px; border-radius: 8px; text-align: center; max-width: 500px; box-shadow: 0 4px 16px rgba(43,76,126,0.1); border: 1px solid #cbd5e1; }
    h1 { color: #2b4c7e; margin-bottom: 12px; }
    p { color: #5e6d82; line-height: 1.5; }
    a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #2b4c7e; color: #fff; text-decoration: none; border-radius: 6px; }
  </style>
</head>
<body>
  <div class="card">
    <?php if ($erfolg): ?>
      <h1>Vielen Dank, <?php echo $vorname; ?>!</h1>
      <p>Deine Anfrage für <strong><?php echo $hund_name; ?></strong> ist erfolgreich bei mir eingegangen. Ich melde mich in Kürze bei dir.</p>
    <?php else: ?>
      <h1>Fehler beim Senden</h1>
      <p>Leider gab es ein technisches Problem. Bitte kontaktiere mich direkt per Telefon oder E-Mail.</p>
    <?php endif; ?>
    <a href="javascript:history.back()">Zurück zur Website</a>
  </div>
</body>
</html>