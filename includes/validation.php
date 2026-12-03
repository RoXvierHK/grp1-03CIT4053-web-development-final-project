<?php
/**
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Build responsive, interconnected static pages with HTML, CSS, and Bootstrap.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-03
*/

/**
 * Purpose: Validate username format and length.
 * Input: string $username
 * Output: string (empty string if valid, otherwise an error message)
 */
function validate_username(string $username): string
{
    $username = trim($username);
    if ($username === '') {
        return 'Username is required.';
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
        return 'Username must be 3-20 characters (letters, numbers, underscore only).';
    }
    return '';
}

/**
 * Purpose: Validate password format and length.
 * Input: string $password, string $confirmPassword
 * Output: string (empty string if valid, otherwise an error message)
 */
function validate_password(string $password, string $confirmPassword): string
{
    if ($password === '') {
    return 'Password is required.';
}
    if (preg_match('/\s/', $password)) {
    return 'Password cannot contain spaces.';
}

    if (strlen($password) < 8 || strlen($password) > 20) {
        return 'Password must be between 8 and 20 characters.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must contain at least one digit.';
    }
    if ($password !== $confirmPassword) { return 'Passwords do not match.'; }
    return '';
} 
/**
 * Purpose: Validate that an email is a valid Gmail address.
 * Input: string $email
 * Output: string (empty string if valid, otherwise an error message)
 */
function validate_gmail(string $email): string
{
        $email = strtolower(trim($email));
    if ($email === '') {
        return 'Email is required.';
    }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }
    if (!str_ends_with($email, '@gmail.com')) {
        return 'Please use a valid @gmail.com address.';
    }
        return '';
}