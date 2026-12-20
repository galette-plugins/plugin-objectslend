---
title: Documentation
description: Prêt et location d'objets
---

Ce plugin permet aux adhérents d'emprunter, de réserver et de rendre les objets
de l'association, et au personnel de les gérer :

* un catalogue d'objets, avec photos, à filtrer par catégorie et par
  disponibilité,
* une page par objet, avec ses caractéristiques, un calendrier de disponibilité
  et son historique,
* l'emprunt pour quelques jours, ou la réservation pour plus tard, avec un prix
  et une caution facultatifs,
* des demandes que le personnel accepte ou refuse, si vous souhaitez valider les
  emprunts,
* des courriels aux emprunteurs, avec rappels avant le retour et relances en cas
  de retard,
* les emprunts en retard, des statistiques et des exports CSV pour le personnel,
* des fiches d'objets à imprimer, avec un QR code vers la page de l'objet.

> **Note** — Cette page décrit ObjectsLend 3.0, pour Galette 1.4.
> 
> Vous venez d'une version plus ancienne ? Lisez d'abord [Passer à la
> 3.0](#upgrading-to-30).

## Installation

Tout d'abord, téléchargez le plugin :

* [Obtenir le dernier plugin ObjectsLend
  !](https://github.com/galette-plugins/plugin-objectslend/releases/latest)
* [Obtenir la nightly du plugin ObjectsLend
  !](https://galette.eu/download/plugins/galette-plugin-objectslend-dev.tar.bz2)

Extrayez l'archive téléchargée dans le dossier `plugins` de Galette. Par
exemple, sous linux (en remplaçant `{url}` et `{version}` par les valeurs
adéquates) :

```bash
$ cd /var/www/html/galette/plugins
$ wget {url}
$ tar xjvf galette-plugin-objectslend-{version}.tar.bz2
```

## Initialisation de la base de données

Pour fonctionner, ce plugin requiert des tables dans la base de données.
Référez-vous [à l'interface de gestion des plugins de
Galette](https://doc.galette.eu/en/master/plugins/index.html#plugins-managment).

Et c'est terminé, le plugin ObjectsLend est installé :)

## Premiers pas

Une fois le plugin installé, un groupe `Prêt d'objets` s'ajoute au menu de
Galette. Ses réglages sont dans le menu `Configuration`, sous
`Réglages des plugins`.

1. Réglez les [préférences](#preferences) : qui peut emprunter, et comment.
2. Créez les catégories, depuis `Catégories d'objets` dans les réglages du
   plugin.
3. Ajoutez les objets, depuis `Liste des objets`.

Pour découvrir le plugin, vous pouvez aussi charger des données d'exemple : tant
qu'il n'y a aucun objet, un bouton en bas des préférences ajoute des catégories,
des lieux de rangement et des objets, ainsi que des emprunts attribués à des
adhérents existants.

> **Attention**
> 
> Ne chargez pas les données d'exemple sur une instance réellement utilisée :
> les emprunts apparaîtraient dans l'historique de vos adhérents.

## Objets

### Catégories

Les objets sont regroupés en catégories. Une catégorie peut avoir une image, et
un nombre de **jours d'emprunt** qui sert à proposer la date de retour. Sans ce
nombre, deux jours sont proposés.

![Le formulaire d'une catégorie](images/3.0/category_edit.png)

### Ajouter un objet

Seul le nom est obligatoire. Les champs laissés vides n'apparaissent ni dans les
listes ni sur les pages.

![Le formulaire d'un objet](images/3.0/object_edit.png)

* **Prix** est la valeur de l'objet. Les adhérents ne la voient pas.
* **Prix location** est ce que paie l'emprunteur, soit une seule fois, soit pour
  chaque jour avec **Prix par jour de location**. Le premier et le dernier jour
  comptent tous les deux : du 16 au 18, trois jours sont payés.
* **Caution** est affichée avant l'emprunt, et le personnel est invité à la
  rendre au retour de l'objet. Elle n'est jamais enregistrée comme contribution.
* **Dimensions** est un texte libre : indiquez aussi l'unité.
* **Lieu de rangement** indique où se trouve l'objet. Les lieux se créent depuis
  `Lieux de rangement`, dans le menu du plugin ; ils ne servent que si vous
  rangez les objets à plusieurs endroits.
* **En maintenance** : l'objet ne peut pas être emprunté pour l'instant
  (réparation, nettoyage, pièce manquante...), mais il peut être réservé pour
  plus tard.
* **Actif** : décochez cette case quand l'objet est retiré (vendu, donné,
  détruit...). Il ne peut plus être emprunté, et son historique est conservé.

En plus de sa photo principale, un objet peut avoir jusqu'à 8 autres photos,
affichées sur sa page.

Les montants utilisent la devise définie dans les préférences de Galette.

### Liste des objets

Les adhérents voient un catalogue de cartes, avec sur chacune un bouton pour
emprunter, réserver ou rendre l'objet.

![Le catalogue, tel que le voit un adhérent](images/3.0/catalogue.png)

Le personnel voit un tableau, plus détaillé. Chacun peut passer de l'un à
l'autre avec les boutons au-dessus de la liste.

![Le tableau, tel que le voit le personnel](images/3.0/list.png)

### Page d'un objet

Cliquez sur le nom d'un objet pour ouvrir sa page : caractéristiques, photos et
calendrier des jours où il est pris. Le personnel y trouve aussi son historique,
et ses chiffres des douze derniers mois.

![La page d'un objet, telle que la voit le personnel](images/3.0/object.png)

### Fiche d'un objet

Une fiche PDF de l'objet peut être imprimée, depuis le tableau ou depuis la page
de l'objet. Son QR code mène à la page de l'objet : collez la fiche sur l'objet,
puis scannez-la pour l'emprunter ou le rendre.

![Une fiche imprimée, avec son QR code](images/3.0/card.png)

## Emprunts

### Emprunter ou réserver

Choisissez le premier jour et le jour du retour, au clavier ou sur le
calendrier. Les jours déjà pris ne peuvent pas être choisis. Le montant à payer
se met à jour quand vous changez les dates.

![L'emprunt d'un objet](images/3.0/borrow.png)

* Si le premier jour est aujourd'hui, l'objet est emprunté immédiatement.
* S'il est plus tard, l'objet est **réservé**. C'est possible même s'il est
  emprunté ou en maintenance à ce moment-là.

Une réservation se retire à partir de son premier jour, avec le bouton
**Emprunter maintenant** ; c'est aussi à ce moment qu'elle est payée. Une
réservation que personne ne retire cesse de bloquer l'objet après son dernier
jour.

Le personnel choisit l'adhérent à qui il prête l'objet, et peut modifier le
montant.

### Mes emprunts

Les adhérents retrouvent sur une seule page les objets qu'ils ont, leurs
réservations et les objets qu'ils ont rendus, depuis leur tableau de bord ou le
menu du plugin. Ils peuvent y rendre un objet et annuler une réservation.

![Les emprunts d'un adhérent](images/3.0/borrowings.png)

Le personnel ouvre la même page pour n'importe quel adhérent avec **Objets
empruntés**, sur la fiche de l'adhérent.

### Demandes

Si le personnel doit accepter les emprunts, les adhérents envoient une demande
au lieu d'emprunter. Les jours demandés sont bloqués jusqu'à la réponse du
personnel, qui se fait depuis `Demandes à accepter` dans le menu du plugin :

![Les demandes en attente de réponse](images/3.0/requests.png)

* une demande acceptée devient une réservation, que l'adhérent retire à partir
  de son premier jour,
* une demande refusée libère les jours. Le motif, s'il y en a un, est envoyé à
  l'adhérent.

### Emprunts en retard

Un objet est en retard à partir du lendemain de son retour prévu. Le personnel
voit le nombre d'objets en retard dans le menu du plugin, avec leur liste.
Depuis la page d'un objet, il peut envoyer une relance à l'emprunteur, si les
courriels sont activés.

## Courriels {#emails}

Les emprunteurs reçoivent un courriel :

* quand ils empruntent ou réservent un objet,
* quand le personnel accepte ou refuse leur demande,
* la veille du retour prévu,
* le lendemain si l'objet n'est pas rendu, puis une fois par semaine.

Les textes se modifient depuis `Contenu des courriels`, dans le menu
`Configuration`. Les courriels doivent être activés dans Galette, et les
adhérents doivent avoir une adresse de courriel.

Les rappels et les relances sont envoyés par une commande, à lancer **une fois
par jour** depuis le dossier de Galette. Par exemple, avec une tâche cron tous
les jours à 8 h :

```
0 8 * * * cd /var/www/html/galette && php bin/console objectslend:reminders
```

> **Note**
> 
> Comme les courriels contiennent un lien vers l'objet, l'adresse de votre
> instance doit être définie dans la configuration avancée de Galette. Sinon, la
> commande s'arrête avec une erreur.

## Statistiques et exports

`Statistiques des prêts` montre les emprunts au fil du temps, les objets les
plus empruntés, ceux que personne n'a empruntés, les retards, ainsi que les
objets et leur valeur par catégorie.

![Les statistiques](images/3.0/statistics.png)

* **Emprunts** : le bouton de la page de statistiques exporte en CSV ceux de la
  période choisie.
* **Objets** : sélectionnez-les dans le tableau, puis choisissez de les exporter
  en CSV ou d'imprimer la liste.

## Préférences {#preferences}

Les préférences sont dans le menu `Configuration`, sous `Réglages des plugins`,
puis `Prêt d'objets`.

![Les préférences du plugin](images/3.0/preferences.png)

* **Les adhérents peuvent emprunter** : si cette option est désactivée, seul le
  personnel prête les objets et les récupère.
* **Le personnel accepte les demandes** : les adhérents demandent un objet, le
  personnel accepte ou refuse.
* **Envoyer des courriels aux emprunteurs** : voir [Courriels](#emails).
* **Conditions générales** : les adhérents doivent les accepter à chaque
  emprunt. Laissez vide pour ne rien demander.
* **Générer une contribution** : quand un objet payant est emprunté, le montant
  est enregistré comme contribution de l'adhérent, avec le type et le texte de
  votre choix. Ce doit être un type de don, et non de cotisation.
* **Taille maximale de l'image** : laissez 0 pour suivre les préférences de
  Galette.

## Permissions

Le plugin ajoute quatre permissions à celles de Galette :

| Permission                                                          | Donnée par défaut aux |
| ------------------------------------------------------------------- | --------------------- |
| Créer, modifier et imprimer les objets                              | membres du bureau     |
| Prêter des objets aux adhérents, les rendre et voir leur historique | membres du bureau     |
| Gérer les catégories d'objets et les lieux de rangement             | membres du bureau     |
| Supprimer les objets, les catégories et les lieux de rangement      | administrateurs       |

Sur cette page, « le personnel » désigne toute personne qui a la permission
correspondante. Les préférences sont réservées aux administrateurs.

## Pour les développeurs

D'autres plugins peuvent réagir quand un objet est demandé, réservé, emprunté ou
rendu. Voir [les évènements dans le
README](https://github.com/galette-plugins/plugin-objectslend#events) (en
anglais).

## Passer à la 3.0 {#upgrading-to-30}

Les objets, les emprunts et les photos sont conservés, mais certaines données
sont converties, et d'autres supprimées.

> **Attention**
> 
> **Sauvegardez votre base de données avant la mise à jour** : sans cette
> sauvegarde, vous ne pourrez pas revenir à la version précédente.

### Avant la mise à jour

* Mettez Galette à jour en 1.4.
* Vérifiez que Galette peut écrire dans son dossier de photos : celles qui
  n'étaient que dans la base de données y sont écrites pendant la mise à jour.
  En cas d'échec, elles restent dans la base et vous pouvez relancer la mise à
  jour.

### Les statuts disparaissent

Les statuts mélangeaient lieux de rangement, types d'emprunt et réparations. Ils
sont convertis :

| Avant                                             | Après                                                                                        |
| ------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| Plusieurs statuts « en stock » utilisés           | Des lieux de rangement ; chaque objet est placé dans le dernier où il se trouvait            |
| Un seul statut « en stock » utilisé               | Rien : il n'y a pas de lieu à choisir                                                        |
| Objet sorti, chez un adhérent                     | Toujours emprunté par cet adhérent                                                           |
| Objet sorti, sans adhérent (réparation, perte...) | Objet en maintenance                                                                         |
| Durée d'emprunt d'un statut                       | Jours d'emprunt de la catégorie, si ses objets ont toujours été empruntés pour la même durée |
| Statuts jamais utilisés                           | Supprimés                                                                                    |

### Ce qui est supprimé

* Les lignes d'historique sans adhérent : elles notaient des mouvements de
  stock, pas des emprunts.
* Les préférences d'affichage : les listes et les pages montrent les champs
  remplis.
* La taille des miniatures, désormais fixe.
* Les conditions générales écrites dans le plugin : les adhérents n'ont rien à
  accepter tant que vous n'avez pas saisi les vôtres dans les préférences.

### Prix par jour

Un prix par jour n'était compté qu'une fois, quelle que soit la durée. Il l'est
désormais **pour chaque jour** : vérifiez le prix de vos objets.

### Après la mise à jour

1. Vérifiez les objets en maintenance : rendez-les de nouveau disponibles, ou
   inactifs.
2. Vérifiez les lieux de rangement et les jours d'emprunt des catégories.
3. Écrivez vos conditions générales, si vous en avez besoin.
4. Vérifiez qui a les nouvelles [permissions](#permissions).
5. Les courriels aux emprunteurs sont activés : vérifiez leurs textes et ajoutez
   la [commande quotidienne](#emails), ou désactivez-les dans les préférences.
