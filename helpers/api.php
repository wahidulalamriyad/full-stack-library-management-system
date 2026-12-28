<?php
/* =====================================================================
   api.php  -  Functions shared by the files in the api/ folder (Week 12 + 13)
   ---------------------------------------------------------------------
   An API file prints JSON only, never HTML. The status code says what
   happened, and an error is always {"error": "..."}.
   ===================================================================== */

// Prints any value as JSON and stops
function sendJson($data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}

function sendError(string $message, int $status): void
{
    sendJson(["error" => $message], $status);
}

// Stops with 405 when the request uses another method than the allowed one
function allowOnly(string $method): void
{
    if ($_SERVER["REQUEST_METHOD"] !== $method) {
        header("Allow: " . $method);
        sendError("Method not allowed", 405);
    }
}

// Authentication for our own pages: the session cookie comes with every fetch().
//   401 = we do not know who you are     403 = we know, and the answer is no
function requireApiRole(array $roles): void
{
    if (currentUser() === null) {
        sendError("Please log in", 401);
    }
    if (!in_array($_SESSION["role"], $roles, true)) {
        sendError("Not allowed for your role", 403);
    }
}

// Authentication for other programs: they send "Authorization: Bearer <key>".
// Some Apache setups do not pass this header to $_SERVER, so we also ask getallheaders().
function requireToken(): void
{
    $header = $_SERVER["HTTP_AUTHORIZATION"] ?? getallheaders()["Authorization"] ?? "";
    if (!hash_equals("Bearer " . API_KEY, $header)) {
        sendError("A valid API key is required", 401);
    }
}

// The JSON text in the request body as a PHP array ([] when it is not valid JSON)
function readJsonBody(): array
{
    $data = json_decode(file_get_contents("php://input"), true);
    return is_array($data) ? $data : [];
}

// One cleaned text value from that array ("" when it is missing or not a simple value)
function jsonValue(array $data, string $name): string
{
    $value = $data[$name] ?? "";
    return is_scalar($value) ? test_input((string) $value) : "";
}
