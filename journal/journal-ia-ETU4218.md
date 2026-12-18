# Journal d'usage de l'IA individuel

**Nom et prénom :** RAMANAMAHEFA Heritiana Finiavana
**Numéro étudiant :** ETU4218
**Binôme avec :** ETU4174

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal


| N° | Heure             | Outil et modèle       | Demande (résumé en une phrase)                                                                                      | Réponse : gardée, modifiée ou rejetée | Vos modifications                                                                                                                                                                              | Vérification faite (jeu d'essai, relecture)                                              | Hash du commit |
| ----- | ------------------- | ------------------------ | ----------------------------------------------------------------------------------------------------------------------- | ------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------- | ---------------- |
| 0   | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes                                                                          | Modifiée                                 | `<=` remplacé par `<` après le tableau à la main                                                                                                                                            | Tableau de l'énoncé : 4 cas sur 4                                                       | `a1b2c3d`      |
| 1   | 18/12 ~14h40      | Gemini                 | Vérification de la règle R9 sur le comptage des séjours terminés (`compterSejoursTermines`)                       | Gardée                                   | Contrôle du filtrage par statut confirmé et date de départ antérieure ou égale à `jour`                                                                                                  | Relecture de `Tarification.php` et test sur réservation `CONFIRMEE` / `ANNULEE` / future |                |
| 2   | 18/12 ~15h15      | Gemini                 | Structuration modulaire de la réservation (R15) avec `BEGIN IMMEDIATE`, `COMMIT`/`ROLLBACK` et `PRAGMA busy_timeout` | Modifiée                                 | Découpage en fonctions (`verifierDemandeReservation`, `calculerMontantsReservation`, `insererReservationConfirmee`, `reserverAvecVerrou`) et ajout des imports `use PDO;` et `use Throwable;` | `php -l public/index.php` et test `POST /reserver` en CLI + vérification ligne SQLite    |                |
| 3   | 18/12 ~15h30      | Gemini                 | Diagnostic d'une erreur `HTTP 500` (`InvalidArgumentException: Invalid callback specified.`) sur `POST /reserver`     | Gardée                                   | Ajout de `traiterReservation()`, `construireLignesDevis()` et `construireDetailNuits()` avant `Flight::route('POST /reserver', ...)`                                                           | Relecture dans VS Code + exécution `POST /reserver` (`Réservation #14 enregistrée.`)   |                |
| 4   | 18/12 ~15h40      | Gemini                 | Explication de la course de concurrence sans verrou et du rôle de `BEGIN IMMEDIATE` (Question 7 de `NOTES.md`)       | Modifiée                                 | Synthèse concise de la séquence concurrente et du verrouillage dès le début de transaction dans `NOTES.md`                                                                                 | Relecture de `NOTES.md` et cohérence avec `reserverAvecVerrou()`                         |                |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : l'IA a supposé à plusieurs reprises que `traiterReservation()` et ses helpers étaient déjà présents dans `public/index.php`, ce que j'ai repéré via `grep` et les alertes Intelephense dans VSCode
2. Une chose comprise grâce à elle : comment `BEGIN IMMEDIATE` acquiert le verrou d'écriture dès l'ouverture de la transaction (au lieu d'attendre l'`INSERT`) afin d'éviter qu'un second client ne lise un créneau libre avant validation
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R9 (fidélité client), qui ne compte que les séjours déjà terminés à la date du jour (depart <= jour) avec un statut valide (CONFIRMEE, en excluant ANNULEE et les séjours futurs)

## Déclaration

- [X]  Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ]  Je peux expliquer l'ensemble du code livré.
