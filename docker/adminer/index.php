<?php

function adminer_object()
{
    class AdminerSigo extends Adminer
    {
        function credentials()
        {
            $user = getenv('POSTGRES_USER') ?: 'postgres';
            $password = getenv('POSTGRES_PASSWORD') ?: 'postgres';

            return array('postgres', $user, $password);
        }

        function login($login, $password)
        {
            return true;
        }

        function database()
        {
            return getenv('POSTGRES_DB') ?: 'sigo';
        }

        function loginForm()
        {
            $user = h(getenv('POSTGRES_USER') ?: 'postgres');
            $db = h(getenv('POSTGRES_DB') ?: 'sigo');
            echo "<input type='hidden' name='auth[driver]' value='pgsql'>\n";
            echo "<input type='hidden' name='auth[server]' value='postgres'>\n";
            echo "<input type='hidden' name='auth[username]' value='$user'>\n";
            echo "<input type='hidden' name='auth[db]' value='$db'>\n";
            echo '<script' . nonce() . '>document.forms[0].submit()</script>';
        }
    }

    return new AdminerSigo;
}

include './adminer.php';
