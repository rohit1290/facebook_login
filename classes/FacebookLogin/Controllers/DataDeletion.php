<?php

namespace FacebookLogin\Controllers;

use FacebookLogin\Service;

/**
 * Facebook "Data Deletion Request Callback" (required for live apps).
 * Facebook POSTs a signed_request; we verify it and unlink the account.
 * The Elgg account itself is not deleted.
 */
class DataDeletion {

	public function __invoke(\Elgg\Request $request) {
		$signed_request = $request->getParam('signed_request', '', false);
		$data = $request->getMethod() === 'POST' && is_string($signed_request) ? $this->parse($signed_request) : null;
		if (!is_string($data['user_id'] ?? null) || !ctype_digit($data['user_id'])) {
			$this->json(['error' => 'invalid_request'], ELGG_HTTP_BAD_REQUEST);
		}

		$user = Service::findUserByFbid((string) $data['user_id']);
		if ($user instanceof \ElggUser && !Service::unlink($user)) {
			$this->json(['error' => 'deletion_failed'], ELGG_HTTP_INTERNAL_SERVER_ERROR);
		}

		$this->json([
			'url' => elgg_get_site_url(),
			'confirmation_code' => bin2hex(random_bytes(8)),
		]);
	}

	protected function parse(string $signed_request): ?array {
		$secret = (string) Service::setting('app_secret');
		if ($secret === '' || substr_count($signed_request, '.') !== 1) {
			return null;
		}

		[$encoded_sig, $payload] = explode('.', $signed_request, 2);
		$sig = base64_decode(strtr($encoded_sig, '-_', '+/'), true);
		$expected = hash_hmac('sha256', $payload, $secret, true);
		if ($sig === false || !hash_equals($expected, $sig)) {
			return null;
		}

		$data = json_decode((string) base64_decode(strtr($payload, '-_', '+/'), true), true);

		return is_array($data) && ($data['algorithm'] ?? '') === 'HMAC-SHA256' ? $data : null;
	}

	/**
	 * Facebook expects a bare JSON body, so bypass the page rendering.
	 */
	protected function json(array $data, int $status = ELGG_HTTP_OK): never {
		http_response_code($status);
		header('Content-Type: application/json');
		echo json_encode($data);
		exit;
	}
}
