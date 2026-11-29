$rawBody = $this->request->getBody();
$data = $this->request->getPost();

if (empty($data) && !empty($rawBody)) {
    parse_str($rawBody, $data);
}

$identifier = trim((string) ($data['username'] ?? ''));
$password   = (string) ($data['password'] ?? '');

if ($identifier === '' || $password === '') {
    return $this->response
        ->setStatusCode(400)
        ->setJSON([
            'status' => false,
            'debug' => [
                'post_data_received' => !empty($data),
                'username_received' => isset($data['username']),
                'password_received' => isset($data['password']),
                'content_type' => $this->request->getHeaderLine('Content-Type'),
            ],
            'message' => 'Username/email dan password wajib diisi.'
        ]);
}