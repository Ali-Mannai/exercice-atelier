from django.shortcuts import render
from rest_framework.response import Response
from .models import Participant
from .serializers import ParticipantSerializer
from rest_framework import viewsets
from rest_framework.decorators import api_view
from .services import get_ateliers
from django.http import JsonResponse
import requests


class ParticipantViewSet(viewsets.ModelViewSet):
    queryset = Participant.objects.all()
    serializer_class = ParticipantSerializer


@api_view(['GET'])
def ateliers_disponibles(request):
    """Récupère la liste des ateliers depuis l'API Laravel et renvoie du JSON.

    Utilise `get_ateliers` défini dans `services.py`. Si l'API distante est indisponible,
    renvoie une réponse contenant une clé 'error' et un status 502 (Bad Gateway).
    """
    try:
        ateliers = get_ateliers()
        # Si get_ateliers retourne un dictionnaire d'erreur, utiliser Response avec status 502
        if isinstance(ateliers, dict) and ateliers.get('error'):
            return Response(ateliers, status=502)
        return Response(ateliers)
    except requests.RequestException as e:
        return Response({'error': str(e)}, status=502)