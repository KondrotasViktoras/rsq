<?php
// Patikriname, ar forma buvo išsiųsta naudojant POST metodą
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Paimame ir išvalome įvestus duomenis, apsisaugojant nuo kenkėjiško kodo
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // Patikriname, ar nėra tuščių laukų (nors HTML ir turi 'required', papildoma apsauga praverčia)
    if ( empty($name) OR empty($message) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?status=error#kontaktai");
        exit;
    }

    // ČIA ĮRAŠYKITE SAVO EL. PAŠTĄ, į kurį norite gauti užklausas
    $recipient = "kristina@rsq.lt";

    // Laiško tema
    $subject = "Nauja užklausa iš rsq.lt nuo: $name";

    // Laiško turinys
    $email_content = "Vardas: $name\n";
    $email_content .= "El. paštas: $email\n\n";
    $email_content .= "Žinutė:\n$message\n";

    // El. pašto antraštės
    $email_headers = "From: $name <$email>";

    // Siunčiame laišką ir nukreipiame vartotoją atgal į svetainę
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        header("Location: index.html?status=success#kontaktai");
    } else {
        header("Location: index.html?status=error#kontaktai");
    }
} else {
    // Jei vartotojas bando pasiekti šį failą tiesiogiai, numetame atgal
    header("Location: index.html");
}
?>