

from django.urls import path, include
from rest_framework import routers
from .views import ParticipantViewSet, ateliers_disponibles

router = routers.DefaultRouter()
router.register(r'participants', ParticipantViewSet)


urlpatterns = [
    path('', include(router.urls)),
    path('ateliers/', ateliers_disponibles, name='ateliers-disponibles'),
]