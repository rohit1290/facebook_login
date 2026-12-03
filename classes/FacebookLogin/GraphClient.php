<?php

namespace FacebookLogin;

use GuzzleHttp\Client;

/**
 * Minimal Facebook Graph API client (Guzzle is already an Elgg dependency).
 * - every parameter is URL-encoded by Guzzle
 * - the code exchange is a POST so the app secret never ends up in a URL
 * - hard timeouts, JSON/HTTP errors are handled
 */
class GraphClient {

	const MAX_IMAGE_BYTES = 5242880; // 5 MB

	protected Client $http;

	protected string $version;

	protected string $app_id;

	protected string $app_secret;

	public function __construct() {
		$this->version = Service::graphVersion();
		$this->app_id = (string) Service::setting('app_id');
		$this->app_secret = (string) Service::setting('app_secret');
		$this->http = new Client([
			'timeout' => 10,
			'connect_timeout' => 5,
			'http_errors' => false,
			'allow_redirects' => false,
		]);
	}

	public function authorizeUrl(string $state): string {
		return "https://www.facebook.com/{$this->version}/dialog/oauth?" . http_build_query([
			'client_id' => $this->app_id,
			'redirect_uri' => Service::redirectUri(),
			'state' => $state,
			'scope' => 'email,public_profile',
			'response_type' => 'code',
		]);
	}

	/**
	 * @return string|null access token
	 */
	public function exchangeCode(string $code): ?string {
		$data = $this->request('POST', 'oauth/access_token', [
			'client_id' => $this->app_id,
			'client_secret' => $this->app_secret,
			'redirect_uri' => Service::redirectUri(),
			'code' => $code,
		]);

		return !empty($data['access_token']) && is_string($data['access_token']) ? $data['access_token'] : null;
	}

	public function profile(string $token): ?array {
		return $this->request('GET', 'me', [
			'fields' => 'id,name,email',
			'access_token' => $token,
			'appsecret_proof' => $this->proof($token),
		]);
	}

	/**
	 * @return string|null URL of the profile picture, null if none or only the default silhouette
	 */
	public function pictureUrl(string $token): ?string {
		$data = $this->request('GET', 'me/picture', [
			'type' => 'large',
			'redirect' => 'false',
			'access_token' => $token,
			'appsecret_proof' => $this->proof($token),
		]);

		if (empty($data['data']['url']) || !empty($data['data']['is_silhouette'])) {
			return null;
		}

		return (string) $data['data']['url'];
	}

	/**
	 * Remove the app's permissions on Facebook's side (best effort).
	 * Uses an app access token, so no user token has to be stored.
	 */
	public function deauthorize(string $fbid): void {
		$this->request('DELETE', rawurlencode($fbid) . '/permissions', [
			'access_token' => "{$this->app_id}|{$this->app_secret}",
		]);
	}

	/**
	 * Download an image to a temp file after validating host, size and content.
	 *
	 * @return string|null path of the temp file (caller must unlink it)
	 */
	public function downloadImage(string $url): ?string {
		$parts = parse_url($url);
		$host = strtolower($parts['host'] ?? '');
		if (($parts['scheme'] ?? '') !== 'https' || !preg_match('/(^|\.)(fbcdn\.net|fbsbx\.com|facebook\.com)$/', $host)) {
			elgg_log(elgg_echo('facebook_login:log:picture_host'), \Psr\Log\LogLevel::NOTICE);
			return null;
		}

		$tmp = tempnam(sys_get_temp_dir(), 'fbpic');
		if ($tmp === false) {
			return null;
		}

		try {
			$response = $this->http->request('GET', $url, [
				'sink' => $tmp,
				'on_headers' => function (\Psr\Http\Message\ResponseInterface $r) {
					if ((int) $r->getHeaderLine('Content-Length') > self::MAX_IMAGE_BYTES) {
						throw new \RuntimeException(elgg_echo('facebook_login:log:picture_size'));
					}
				},
			]);
		} catch (\Throwable $e) {
			@unlink($tmp);
			return null;
		}

		if ($response->getStatusCode() !== 200
			|| filesize($tmp) > self::MAX_IMAGE_BYTES
			|| @getimagesize($tmp) === false) {
			@unlink($tmp);
			return null;
		}

		return $tmp;
	}

	protected function proof(string $token): string {
		return hash_hmac('sha256', $token, $this->app_secret);
	}

	protected function request(string $method, string $path, array $params): ?array {
		$options = ['headers' => ['Accept' => 'application/json']];
		$options[$method === 'POST' ? 'form_params' : 'query'] = $params;

		try {
			$response = $this->http->request($method, "https://graph.facebook.com/{$this->version}/{$path}", $options);
		} catch (\Throwable $e) {
			elgg_log(elgg_echo('facebook_login:log:request', [$method, get_class($e)]), \Psr\Log\LogLevel::NOTICE);
			return null;
		}

		$data = json_decode((string) $response->getBody(), true);
		if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300 || !is_array($data) || isset($data['error'])) {
			// only log the error message from Facebook, never tokens or profile data
			// Log the numeric error code instead because the message may include request data.
			$code = (int) ($data['error']['code'] ?? 0);
			elgg_log(elgg_echo('facebook_login:log:graph', [$response->getStatusCode(), $code]), \Psr\Log\LogLevel::NOTICE);
			return null;
		}

		return $data;
	}
}
