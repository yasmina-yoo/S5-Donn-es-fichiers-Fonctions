# Découpage du Sprint S5 en sous-tâches

## 1. Mission globale

Créer une page PHP modulaire qui charge une liste d’articles stockée dans un tableau et l’affiche proprement dans la page d’accueil.

## 2. Les 4 sous-tâches

### Étape 1 : Déclarer le tableau d’articles en PHP
- **Fichier cible :** `data/articles.php`
- **Condition de validation :** Le fichier contient un tableau `$articles` avec 3 entrées valides.

### Étape 2 : Écrire la fonction de formatage d’un article
- **Fichier cible :** `includes/functions.php`
- **Condition de validation :** La fonction prend un article en paramètre et renvoie du HTML propre.

### Étape 3 : Inclure les données et boucler dans la page
- **Fichier cible :** `index.php`
- **Condition de validation :** La boucle `foreach` parcourt le tableau sans erreur de syntaxe.

### Étape 4 : Recette visuelle et test dans le navigateur
- **Fichier cible :** Navigateur Web
- **Condition de validation :** Les 3 articles apparaissent à l’écran avec leur titre et résumé.

## 3. Vérification finale

La quatrième étape est consacrée à la vérification et à la recette visuelle dans le navigateur. Elle permet de confirmer que les 3 articles s'affichent correctement, avec leurs titres et résumés, sans erreur PHP.