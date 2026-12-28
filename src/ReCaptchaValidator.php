<?php
namespace FormGuide\Handlx;

class ReCaptchaValidator
{
	private $enabled;
	private $secret;
	public function __construct()
	{
		$this->enabled=false;
	}
	
	public function isEnabled()
	{
		return $this->enabled;	
	}

	public function enable($enable)
	{
		$this->enabled = $enable;
	}

	public function initSecretKey($key)
	{
		$this->secret = $key;
	}

	public function validate()
	{
		if (!isset($_POST['g-recaptcha-response']) || !is_string($_POST['g-recaptcha-response']) || trim($_POST['g-recaptcha-response']) === '' || empty($this->secret)) {
			return false;
		}

		$requestData = array(
			'secret' => $this->secret,
			'response' => trim($_POST['g-recaptcha-response'])
		);
		if (isset($_SERVER['REMOTE_ADDR']) && filter_var($_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP)) {
			$requestData['remoteip'] = $_SERVER['REMOTE_ADDR'];
		}

		$context = stream_context_create(array(
			'http' => array(
				'method' => 'POST',
				'header' => "Content-Type: application/x-www-form-urlencoded\r\nAccept: application/json\r\n",
				'content' => http_build_query($requestData, '', '&', PHP_QUERY_RFC3986),
				'timeout' => 10,
				'ignore_errors' => true
			)
		));

		$respRaw = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
		if ($respRaw === false) {
			return false;
		}

		$response = json_decode($respRaw, true);
		return is_array($response) && !empty($response['success']);
	}
}