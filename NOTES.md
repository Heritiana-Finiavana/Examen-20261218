# Notes du binôme

**Binôme :** Sandih Finaritra RANDRIANARIJAONA(A) et Heritiana Finiavana RAMANAMAHEFA
**Groupe / classe :** A / S5 Prom 18

## Répartition du travail


| Niveau | Personne A                            | Personne B                                          |
| -------- | --------------------------------------- | ----------------------------------------------------- |
| 1      | Validation de la Demande (R1, R3, R4) | Verification de la disponibilite d'un bungalow (R2) |
| 2      | Tarification sur les saisons (R5)     |                                                     |
| 3      |                                       |                                                     |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)


| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
| ----- | ---------- | ------------ | ----------------- | ------------------- |
| 1   |          |            |                 |                   |

## Table de décision de l'annulation


| Jours avant l'arrivée | Hors haute saison | Haute saison |
| ------------------------ | ------------------- | -------------- |
|                        |                   |              |

## Réponses aux questions

**Question 2 (à noter dans `NOTES.md`).** Pourquoi la disponibilité doit-elle accepter une arrivée le jour d'un départ ? Donnez un exemple de la vie réelle.

La disponibilité doit accepter qu'une nouvelle arrivée ait lieu le même jour qu'un départ parce qu'un séjour se compte en nuits(entre la date d'arrivée et la date de départ), et non en journées entières : le jour du départ correspond à la libération du bungalow, tandis que la nuit suivante appartient au client suivant

**Question 3.** Dans l'exemple C, la remise de fidélité est écartée. Dans l'exemple E, elle n'existe pas du tout. Expliquez la différence entre « non cumulable » (R10) et « non applicable » (R9).

**Non applicable (R9 - exemple E) :** la remise de fidélité n'est pas accordée des le depart parce qu'une condition d'éligibilité n'est pas remplie(ici, le séjour inclut au moins une nuit en haute saison). Même si le client n'avait aucune autre remise, son taux de fidélité serait de 0 (pourcentageFidelite retourne 0)

**Non cumulable (R10 - exemple C) :** les deux remises existent et sont toutes les deux valides (longue durée de 10% pour 7 nuits et fidélité de **8 %** pour faly@exemple.mg), mais la règle interdit de les additionner (pas de 18 %). On les compare et on ne retient que la plus avantageuse (ici  **10 %** , la fidélité est donc simplement écartée au profit de la longue durée)

**Question 4.** Dans l'exemple F, la taxe est de 28 000 Ar pour 14 nuits. Pourquoi ?

D'après la règle  **R11** , la taxe de séjour est de  2 000 Ar par adulte et par nuit , mais elle ne s'applique qu'aux 7 premières nuits

**Question 7.** Entre « vérifier la disponibilité » et « insérer », deux clients peuvent se croiser. Dessinez la séquence d'événements qui produit une double réservation, puis expliquez en quoi `BEGIN IMMEDIATE` l'empêche.

 Séquence de double réservation (sans verrou)

1. Client A vérifie la disponibilité et voit le créneau **libre**.
2. Client B vérifie la disponibilité avant l'`INSERT` de A et voit aussi le créneau **libre**.
3. Client A insère sa réservation (`CONFIRMEE`) et valide (`COMMIT`).
4. Client B insère à son tour et valide (`COMMIT`) → **double réservation**.

 Comment `BEGIN IMMEDIATE` l'empêche

* SQLite acquiert le verrou d'écriture **dès le début de la transaction** (et non au moment de l'`INSERT`), avec `PRAGMA busy_timeout` pour gérer l'attente.
* Tant que la première transaction n'est pas terminée (`COMMIT` ou `ROLLBACK`), la connexion concurrente est bloquée ou rejetée (`database is locked`).
* Une fois le `COMMIT` effectué, la vérification suivante voit la réservation déjà enregistrée, fait un `ROLLBACK` et **refuse** la seconde réservation.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
