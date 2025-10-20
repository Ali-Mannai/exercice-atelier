import requests

LARAVEL_API_BASE = "http://127.0.0.1:8000/api"

def get_ateliers():
    """Récupère la liste des ateliers depuis Laravel"""
    try:
        response = requests.get(f"{LARAVEL_API_BASE}/ateliers", timeout=5)
    except requests.RequestException as e:
        return {"error": f"Erreur de connexion à l'API Laravel: {e}"}

    # Pas de contenu
    if not response.content:
        return {"error": "Réponse vide depuis l'API Laravel"}

    # Vérifier que la réponse contient du JSON
    content_type = response.headers.get('Content-Type', '')
    if 'application/json' not in content_type:
        # essayer de parser quand même, mais protéger les erreurs
        try:
            return response.json()
        except ValueError:
            return {"error": "API Laravel a renvoyé du contenu non-JSON"}

    try:
        return response.json()
    except ValueError:
        return {"error": "Impossible de décoder le JSON renvoyé par l'API Laravel"}

def inscrire_participant(participant_id, atelier_id):
    """Envoie une inscription à l’API Laravel"""
    data = {
        "participant_id": participant_id,
        "atelier_id": atelier_id,
    }
    response = requests.post(f"{LARAVEL_API_BASE}/inscriptions", json=data)
    return response.json()
