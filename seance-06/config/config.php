<?php
if (!defined('DB_FILE')) {
    define(
        'DB_FILE',
        getenv('DB_FILE') ?: __DIR__ . '/../../seance-05/data/pret.sqlite'
    );
}

const RACINE = "/";
const NOM_APPLICATION = "Prêt de matériel";