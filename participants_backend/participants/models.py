from django.db import models
from django.utils import timezone


class Participant(models.Model):
    prenom = models.CharField(max_length=100, null=True, blank=True)
    nom = models.CharField(max_length=100)
    email = models.EmailField(unique=True)
    mot_de_passe = models.CharField(max_length=128)  # stocker le hash
    created_at = models.DateTimeField(default=timezone.now)

    def __str__(self):
        return f"{self.prenom or ''} {self.nom} <{self.email}>"


