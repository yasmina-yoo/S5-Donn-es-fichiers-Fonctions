<?php
function get_evenements()
{
    $fichier = __DIR__ . '/data/evenements.json';

    if (!file_exists($fichier)) {
        return [];
    }
    $contenu_json = file_get_contents($fichier);

    $evenements = json_decode($contenu_json, true);

    return is_array($evenements) ? $evenements : [];
}
