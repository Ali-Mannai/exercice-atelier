# participants_backend

API Django pour la gestion des participants (partie Python du projet "Plateforme de gestion d'ateliers").

## Contexte
Ce service gère les participants et communique avec l'API Laravel (ateliers/formateurs/inscriptions).

## Prérequis
- Python 3.11+ (3.13 tested here)
- MySQL or MariaDB (recommendé) OR PostgreSQL
- pip
- (optionnel) virtualenv

## Configuration de la base de données
Le projet préfère MySQL/MariaDB par défaut (conformément au cahier des charges). Configurez les variables d'environnement :

- DB_ENGINE (ex: `django.db.backends.mysql` ou `django.db.backends.postgresql_psycopg2`)
- DB_NAME
- DB_USER
- DB_PASSWORD
- DB_HOST
- DB_PORT

Exemple (Windows PowerShell):

```powershell
$env:DB_NAME = "atelier_backend"
$env:DB_USER = "root"
$env:DB_PASSWORD = ""
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3306"
```

Si vous ne pouvez pas utiliser une base MySQL locale, vous pouvez activer un fallback SQLite strictement pour le développement en définissant :

```powershell
$env:USE_SQLITE_FOR_DEV = "1"
```

Cela est déconseillé pour la livraison finale car le cahier des charges requiert MySQL/Postgres.

## Installation
```bash
# depuis participants_backend
python -m venv .venv
source .venv/Scripts/activate   # Windows PowerShell: .\.venv\Scripts\Activate.ps1
pip install -r requirements.txt  # (s'il existe) ou pip install django djangorestframework requests mysqlclient
```

## Migration
```bash
python manage.py makemigrations
python manage.py migrate
```

## Lancer le serveur
```bash
python manage.py runserver 127.0.0.1:8001
```

## Endpoint ateliers
- `GET /api/participants/ateliers/` : Récupère les ateliers depuis l'API Laravel (configurée dans `participants/services.py` via LARAVEL_API_BASE).

## Remarques
- Assurez-vous que l'API Laravel (atelier-backend) tourne sur le port configuré (par défaut `http://127.0.0.1:8000`).
- Si l'API Laravel ne répond pas ou renvoie du contenu non JSON, le endpoint renverra un objet JSON d'erreur avec status 502.

## Tests
Un jeu de tests unitaires de base est présent (ou peut être ajouté) pour vérifier la robustesse des appels externes.

## Aide
Si vous préférez, je peux :
- Ajouter un mock d'API pour le développement
- Ajouter un fichier `requirements.txt`
- Écrire des tests automatisés pour l'endpoint `ateliers_disponibles`
