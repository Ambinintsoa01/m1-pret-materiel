# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU003303 |
| **Système** (Windows, macOS, Linux et version) | Windows |
| **Méthode d'installation** | Déjà installé |
| **Durée de l'installation** | - |


## Résultats des tests


**Test 1, `php -v` :**


> PS C:\Users\PC> php -v
PHP 8.2.12 (cli) (built: Oct 24 2023 21:15:15) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.2.12, Copyright (c) Zend Technologies


**Test 2, extensions :**


> PS C:\Users\PC> php -m | Select-String -Pattern "pdo_sqlite|sqlite3|mbstring"

mbstring
pdo_sqlite
sqlite3


**Test 3, `php test.php` :**


> PS D:\Github\m1-pret-materiel\test-php> php .\test.php
PHP 8.2.12 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) : OUI


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :
