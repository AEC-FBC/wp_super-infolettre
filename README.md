# Évaluation : Travail pratique 2

> Remise : 14 décembre\
> Pondération : 50 %

Pour ce deuxième travail pratique, vous devez créer une extension
WordPress nommée _Super Infolettre_ qui permet de gérer les inscriptions
à une infolettre. Vous trouverez les exigences ci-dessous.

## Exigences

### Activation

À l'activation, l'extension doit :

- créer une table dans la base de données pour stocker le nom, le
  courriel et la date d'inscription de chaque personne inscrite ; et
- créer trois options et leur attribuer des valeurs par défaut : le
  titre du formulaire, la couleur de fond et la couleur du texte.

### Affichage

L'extension doit afficher un formulaire d'inscription dans le pied de
page du site. Ce formulaire doit :

- utiliser le titre, la couleur de fond et la couleur du texte définis
  dans les options de l'extension ;
- contenir un champ pour le nom, un champ pour le courriel et un bouton
  de soumission ; et
- effectuer une validation de base du nom et du courriel, sécuriser les
  données et enregistrer l'inscription dans la base de données.

### Administration

L'extension doit ajouter un panneau à l'interface d'administration
WordPress. Ce panneau doit permettre de :

- modifier le titre du formulaire, la couleur de fond et la couleur du
  texte ; et
- consulter les inscriptions.

### Désinstallation

À la désinstallation, l'extension doit supprimer la table des
inscriptions et les options associées à l'extension.

## Remise

> [!IMPORTANT]
> Soumettre du code ou de la documentation que vous n'avez pas vous-même
> rédigés constitue du plagiat. Vous devez être capable d'expliquer
> chaque ligne de votre travail sans aide.

Votre dépôt doit être remis dans Léa.

## Critères d'évaluation

- Conception [6]
  - les consignes sont respectées
  - les interfaces de programmation de WordPress sont utilisés
    correctement
  - les données sont sécurisées
  - le balisage est sémantique

- Lisibilité [2]
  - le code est formaté de manière cohérente
  - les valeurs importantes et celles qui se répètent sont nommées
  - les noms évoquent ce que représente leur valeur
  - les variables sont déclarées près de l'endroit où elles sont
    utilisées
  - le code est bien organisé

- Gestion de versions [2]
  - chaque _commit_ regroupe des changements connexes
  - les messages expliquent brièvement la raison des changements
  - l'historique du dépôt est propre
