<?php

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function is_trainer() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'trainer';
}

function is_member() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'member';
}