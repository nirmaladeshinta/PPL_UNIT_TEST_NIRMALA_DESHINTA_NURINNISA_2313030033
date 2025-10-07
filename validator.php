<?php
// File: validator.php

function validateName($name) {
    //cek apakah nama kosong
    if (empty($name)) {
        throw new
InvalidArgumentException("Nama tidak boleh kosong");
    }

    //cek apakah hanya mengandung huruf dan spasi
    if (!preg_match("/^[a-zA-Z\s]+$/",$name)) {
        throw new
    InvalidArgumentException("Nama harus berupa huruf saja");
    }
    return true;
}
