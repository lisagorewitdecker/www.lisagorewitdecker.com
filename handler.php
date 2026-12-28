<?php
use FormGuide\Handlx\FormHandler;

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo json_encode([
		'result' => 'method_not_allowed',
		'errors' => ['request' => 'Only POST requests are supported.']
	]);
	exit;
}

$secretKey = getenv('RECAPTCHA_SECRET_KEY');
if ($secretKey === false || trim($secretKey) === '') {
	$localConfigPath = __DIR__ . '/config.local.php';
	if (is_file($localConfigPath)) {
		$localConfig = require $localConfigPath;
		if (is_array($localConfig) && isset($localConfig['recaptcha_secret_key']) && is_string($localConfig['recaptcha_secret_key'])) {
			$secretKey = $localConfig['recaptcha_secret_key'];
		}
	}
}

if (!is_string($secretKey) || trim($secretKey) === '') {
	http_response_code(500);
	echo json_encode([
		'result' => 'error_configuration',
		'errors' => ['server' => 'The contact form is temporarily unavailable.']
	]);
	exit;
}

require_once __DIR__ . '/vendor/autoload.php';

$pp = new FormHandler();
$validator = $pp->getValidator();
$validator->fields(['Name', 'Email'])->areRequired()->maxLength(50);
$validator->field('Email')->isEmail();
$validator->field('Message')->maxLength(6000);

$pp->requireReCaptcha();
$pp->getReCaptcha()->initSecretKey(trim($secretKey));
$pp->sendEmailTo('lgorewit@gmail.com');

echo $pp->process($_POST);