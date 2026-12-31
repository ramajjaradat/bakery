<?php
// This file is included at the top of every page
session_start();
date_default_timezone_set("Asia/Amman");
require __DIR__ . "/db.php";

// Make text safe before printing it in HTML
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

function money($number)
{
    return number_format((float) $number, 2) . " JOD";
}

// Read a text value sent by a form
function post($key)
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : "";
}

function redirect($page)
{
    header("Location: $page");
    exit;
}

// Run a query with parameters (protects from SQL injection)
function query($sql, $params = [])
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement;
}

// Hidden token so other websites cannot send our forms
function token_field()
{
    if (empty($_SESSION["token"])) {
        $_SESSION["token"] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="token" value="' . $_SESSION["token"] . '">';
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_SESSION["token"]) || post("token") !== $_SESSION["token"]) {
        die("Invalid request. Go back, refresh the page and try again.");
    }
}

function current_user()
{
    return isset($_SESSION["user"]) ? $_SESSION["user"] : null;
}

// $root is "" for store pages and "../" for admin pages
function require_login($root = "")
{
    if (!current_user()) {
        redirect($root . "login.php");
    }
}

function require_admin()
{
    require_login("../");
    if (current_user()["role"] !== "admin") {
        redirect("../index.php");
    }
}
