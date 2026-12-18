<?php
    function isValidLogin($login){
        if (preg_match('/^[a-zA-Z0-9_]{3,16}$/', $login)) {
            return true;
        }
        return false;
    }

    function isValidPassword($password){
        if (strlen($password) >= 6) {
            return true;
        }
        return false;
    }

