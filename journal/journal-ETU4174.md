# Journal de bord individuel

**Nom et prénom :** RANDRIANARIJAONA Sandih Finaritra
**Numéro étudiant :** ETU4174
**Binôme avec :** RAMANAMAHEFA Heritiana Finiavana (ETU4218)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure                 | Niveau | Tâche réalisée            | Hash du commit | Jeu d'essai vérifié                                                                                                | Remarque                              |
| --- | ----------------------------- | ------ | ------------------------- | -------------- | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------- |
| 0   | _(exemple)_ 18/12 10h50       | 1      | Contrôle de capacité (R3) | `a1b2c3d`      | Vanille 2/5 : refus                                                                                                | Oubli de l'arrondi supérieur, corrigé |
| 1   | _(Validation R1)_ 18/12 11:49 | 1      | Contrôle de date (R1)     | `2f592ca`      | Date arrivee 16/18 (refus), Date arrivee 19/12 et date depart 18/12 (refus)                                        |                                       |
| 2   | _(Validation R3)_ 18/12 11:57 | 1      | Contrôle de capacité (R3) |                | Sur le bungalow Ylang 2 places, nombre adulte = 1 et enfants = 3 (refus), nombre adultes = 2 et enfant = 1 (refus) |                                       |
| 3   |                               |        |                           |                |                                                                                                                    |                                       |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      |           |                          |                     |
| 2      |           |                          |                     |
| 3      |           |                          |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
| ------ | ------------- | ---- |
| 1      | `niveau-1`    |      |
| 2      | `niveau-2`    |      |
| 3      | `niveau-3`    |      |
