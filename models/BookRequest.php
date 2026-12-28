<?php
/* =====================================================================
   BookRequest.php  -  Model for the "book_requests" table
   ---------------------------------------------------------------------
   Students write requests, librarians answer them. A request can be
   changed or cancelled only while its status is "Pending".
   ===================================================================== */

const REQUEST_TYPES = ["Purchase", "Reserve"];
const PRIORITIES = ["Low", "Normal", "Urgent"];
const REQUEST_STATUSES = ["Pending", "Approved", "Rejected"];
const MAX_PENDING_REQUESTS = 3;

// SEARCH the requests of one student
function searchRequests(int $userId, string $keyword, string $status): array
{
    $conn = getConnection();
    $like = likePattern($keyword);
    $sql = "SELECT request_id, title, author, request_type, priority, reason, status, reply, requested_on
            FROM book_requests
            WHERE user_id = ?
              AND (title LIKE ? OR author LIKE ? OR CONCAT('R-', request_id) LIKE ?)
              AND (? = '' OR status = ?)
            ORDER BY request_id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssss", $userId, $like, $like, $like, $status, $status);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// The requests of all students, for the librarian. The oldest pending ones come first.
function getAllRequests(string $status): array
{
    $conn = getConnection();
    $sql = "SELECT r.request_id, r.title, r.author, r.request_type, r.priority, r.reason,
                   r.status, r.reply, r.requested_on, u.full_name, s.student_id
            FROM book_requests r
            JOIN students s ON s.user_id = r.user_id
            JOIN users u    ON u.user_id = r.user_id
            WHERE (? = '' OR r.status = ?)
            ORDER BY r.status = 'Pending' DESC, r.requested_on, r.request_id";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $status, $status);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function findRequest(int $requestId): ?array
{
    $conn = getConnection();
    $sql = "SELECT request_id, user_id, title, author, request_type, priority, reason, status, reply, requested_on
            FROM book_requests WHERE request_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $requestId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function countRequests(int $userId, string $status = ""): int
{
    $conn = getConnection();
    $sql = "SELECT COUNT(*) AS total FROM book_requests WHERE user_id = ? AND (? = '' OR status = ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $userId, $status, $status);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
}

// Does this student already have another pending request for the same title?
function hasPendingRequest(int $userId, string $title, int $exceptRequestId): bool
{
    $conn = getConnection();
    $sql = "SELECT request_id FROM book_requests
            WHERE user_id = ? AND title = ? AND status = 'Pending' AND request_id <> ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isi", $userId, $title, $exceptRequestId);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

// $requestId is 0 for a new request
function validateRequest(array $request, int $userId, int $requestId = 0): array
{
    $errors = [];

    if (!isLengthBetween($request["title"], 2, 150)) {
        $errors["title"] = "Title must be 2 to 150 characters.";
    } elseif (hasPendingRequest($userId, $request["title"], $requestId)) {
        $errors["title"] = "You already have a pending request for this book.";
    }

    if (!isLengthBetween($request["author"], 3, 100)) {
        $errors["author"] = "Author must be 3 to 100 characters.";
    }

    if (!in_array($request["request_type"], REQUEST_TYPES, true)) {
        $errors["request_type"] = "Choose Purchase or Reserve.";
    }

    if (!in_array($request["priority"], PRIORITIES, true)) {
        $errors["priority"] = "Please choose a priority.";
    }

    if (!isLengthBetween($request["reason"], 10, 200)) {
        $errors["reason"] = "Please write 10 to 200 characters.";
    }

    // Only a NEW request counts towards the limit
    if ($requestId === 0 && countRequests($userId, "Pending") >= MAX_PENDING_REQUESTS) {
        $errors["limit"] = "You can have at most " . MAX_PENDING_REQUESTS .
                           " pending requests. Cancel one first.";
    }

    return $errors;
}

function addRequest(int $userId, array $request): int
{
    $conn = getConnection();
    $sql = "INSERT INTO book_requests (user_id, title, author, request_type, priority, reason, requested_on)
            VALUES (?, ?, ?, ?, ?, ?, CURDATE())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssss", $userId, $request["title"], $request["author"],
        $request["request_type"], $request["priority"], $request["reason"]);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

function updateRequest(int $requestId, array $request): void
{
    $conn = getConnection();
    $sql = "UPDATE book_requests
            SET title = ?, author = ?, request_type = ?, priority = ?, reason = ?
            WHERE request_id = ? AND status = 'Pending'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi", $request["title"], $request["author"],
        $request["request_type"], $request["priority"], $request["reason"], $requestId);
    mysqli_stmt_execute($stmt);
}

function deleteRequest(int $requestId): void
{
    $conn = getConnection();
    $sql = "DELETE FROM book_requests WHERE request_id = ? AND status = 'Pending'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $requestId);
    mysqli_stmt_execute($stmt);
}

// The librarian approves or rejects. Returns false when somebody else was faster.
function answerRequest(int $requestId, string $status, string $reply): bool
{
    $conn = getConnection();
    $sql = "UPDATE book_requests SET status = ?, reply = ? WHERE request_id = ? AND status = 'Pending'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $reply, $requestId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) === 1;
}
