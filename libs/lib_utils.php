<?php

include('./libs/lib_bdd.php');

function est_en_cours(string $date_debut, string $date_fin){
    $TS_date_debut = strtotime($date_debut);
    $TS_date_fin = strtotime($date_fin);
    $TS_date_auj = strtotime(date("Y-m-d H:i:s"));

    $response = false;

    if($TS_date_debut < $TS_date_auj && $TS_date_fin > $TS_date_auj){
        $response = true;
    }
    return $response;
}


