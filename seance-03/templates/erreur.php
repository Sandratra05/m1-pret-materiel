<?php

function erreur(int $code, string $message) : string {
    echo "Error " . $code . "<br/>" . $message;
}