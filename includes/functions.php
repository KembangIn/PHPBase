<?php
session_start();

function redirect($url)
{
    header("Location: $url");
    exit();
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isMahasiswa()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'mahasiswa';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect('auth/login.php');
    }
}

function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        die("Akses ditolak. Halaman ini hanya untuk admin.");
    }
}

function requireMahasiswa()
{
    requireLogin();
    if (!isMahasiswa()) {
        die("Akses ditolak. Halaman ini hanya untuk mahasiswa.");
    }
}
