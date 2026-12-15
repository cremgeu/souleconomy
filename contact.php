<?php
declare(strict_types=1);
require __DIR__ . '/inc/functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /#kontakt', true, 303);
    exit;
}

$back = (string)($_POST['back'] ?? '/');
if (!isset(pages()[$back])) {
    $back = '/';
}
$go = static function (string $q) use ($back): never {
    header('Location: ' . $back . '?' . $q . '#kontakt', true, 303);
    exit;
};

// Ochrana proti spamu: honeypot, podpis formuláře, min. 3 s a max. 2 h na vyplnění
$t = (string)($_POST['t'] ?? '');
$ts = (int)($_POST['ts'] ?? 0);
$sig = (string)($_POST['sig'] ?? '');
$expected = form_sig($t, $ts);
$age = time() - $ts;
if (($_POST['web'] ?? '') !== '' || !hash_equals($expected, $sig) || $age < 3 || $age > 7200) {
    $go('odeslano=1'); // robotům tváříme úspěch
}

$clean = static fn(string $k, int $max = 200): string =>
    trim(mb_substr(str_replace(["\r", "\0"], '', (string)($_POST[$k] ?? '')), 0, $max));

$name = $clean('name');
$company = $clean('company');
$email = $clean('email');
$phone = $clean('phone', 40);
$interest = $clean('interest', 80);
$message = $clean('message', 5000);

if ($name === '' || $email === '' || $message === '') {
    $go('chyba=pole');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $go('chyba=email');
}
if (($_POST['gdpr'] ?? '') !== '1') {
    $go('chyba=gdpr');
}

$oneLine = static fn(string $s): string => preg_replace('/[\r\n]+/', ' ', $s);
$body = "Nová poptávka z webu souleconomy.cz\n\n"
      . "Jméno: {$oneLine($name)}\nFirma: {$oneLine($company)}\nE-mail: {$email}\nTelefon: {$oneLine($phone)}\n"
      . "Zájem: {$oneLine($interest)}\nStránka: {$back}\n\nZpráva:\n{$message}\n";

$headers = [
    'From: =?UTF-8?B?' . base64_encode('Web Soul Economy') . '?= <' . cfg('mail_from') . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];
$subject = '=?UTF-8?B?' . base64_encode(cfg('mail_subject') . ' – ' . $oneLine($name)) . '?=';

$ok = mail(cfg('mail_to'), $subject, $body, implode("\r\n", $headers), '-f' . cfg('mail_from'));
$go($ok ? 'odeslano=1' : 'chyba=odesl');
