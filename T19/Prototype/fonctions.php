<?php

/**
 * Récupère la liste des projets depuis un fichier JSON.
 * @return array Retourne un tableau contenant les projets,
 */
function get_projets(){

    $fichier = __DIR__ . '/data/projets.json';

    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);

    $projets = json_decode($contenu_json, true);

    return is_array($projets) ? $projets : [];
}