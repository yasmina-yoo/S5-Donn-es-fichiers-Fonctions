# Rédiger des messages de commit professionnels et sécurisés

### 1. Vérifier l'état du projet
```bash
git status
```
Affiche les fichiers modifiés.

### 2. Examiner les modifications
```bash
git diff
```
Affiche les lignes ajoutées et supprimées.

### 3. Préparer le fichier
```bash
git add article.php
```
Prépare le fichier pour le commit.

### 4. Vérifier les modifications préparées
```bash
git diff --cached
```
Permet de vérifier le contenu avant le commit.

### 5. Créer un commit
```bash
git commit -m "feat: ajout du formulaire de contact"
```
Enregistre les modifications avec un message clair.

### 6. Envoyer vers GitHub
```bash
git push
```
Synchronise les commits avec GitHub.