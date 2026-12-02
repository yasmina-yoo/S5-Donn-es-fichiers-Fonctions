PERSONNE
-----------------
id_personne (PK)
nom
prenom
description
photo


COMPETENCE
-----------------
id_competence (PK)
nom_competence


PERSONNE_COMPETENCE
-----------------
id_personne (PK, FK)
id_competence (PK, FK)


CATEGORIE
-----------------
id_categorie (PK)
nom_categorie


PROJET
-----------------
id_projet (PK)
nom
description
disponible
id_categorie (FK)