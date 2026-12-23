<?php
return [
    ['GET',  '#^/$#',                       'action_accueil'],
    ['GET',  '#^/equipements$#',            'action_liste'],
    ['GET',  '#^/equipements/(\d+)$#',      'action_detail'],
    ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
    ['GET',  '#^/prets/(\d+)/retour$#',     'action_retour_formulaire'],
    ['POST', '#^/prets/(\d+)/retour$#',     'action_retour'],
];