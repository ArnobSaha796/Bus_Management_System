<?php
/**
 * PHP Server-Side Form Validation Helpers (CSC 3215 Web Technologies)
 * Simple, easy-to-read validation rules used across all Controllers and APIs.
 */

function normalize_phone(?string $phone): string
{
    $digits = preg_replace('/\D+/', '', (string)$phone);
    if (str_starts_with($digits, '880') && strlen($digits) === 13) {
        $digits = substr($digits, 2);
    }
    return $digits;
}

function validate_required(?string $value): bool
{
    return trim((string)$value) !== '';
}

function validate_min_length(?string $value, int $min): bool
{
    return mb_strlen(trim((string)$value)) >= $min;
}

function validate_aiub_student_id(?string $studentId): bool
{
    return (bool)preg_match('/^\d{2}-\d{5}-\d$/', trim((string)$studentId));
}

function validate_email_format(?string $email): bool
{
    return filter_var(trim((string)$email), FILTER_VALIDATE_EMAIL) !== false;
}

function validate_student_email(?string $email): bool
{
    $clean = trim((string)$email);
    return validate_email_format($clean) && (bool)preg_match('/@student\.aiub\.edu$/i', $clean);
}

function validate_admin_email(?string $email): bool
{
    $clean = trim((string)$email);
    return validate_email_format($clean) && (bool)preg_match('/@aiub\.edu$/i', $clean);
}

function validate_bd_phone(?string $phone): bool
{
    return (bool)preg_match('/^01[3-9]\d{8}$/', normalize_phone($phone));
}

function validate_int_range($value, int $min, int $max): bool
{
    if (!is_numeric($value)) {
        return false;
    }
    $num = (int)$value;
    return $num >= $min && $num <= $max;
}

function validate_date(?string $date): bool
{
    $clean = trim((string)$date);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean)) {
        return false;
    }
    [$y, $m, $d] = array_map('intval', explode('-', $clean));
    return checkdate($m, $d, $y);
}

function validate_seat_number(?string $seat): bool
{
    return (bool)preg_match('/^[A-Za-z]-?\d{1,2}$/', trim((string)$seat));
}

function validate_pin(?string $pin): bool
{
    return (bool)preg_match('/^\d{4}$/', trim((string)$pin));
}

function validate_allowed(string $value, array $allowed): bool
{
    return in_array($value, $allowed, true);
}
