# Journal d'usage de l'IA individuel

**Nom et prénom :** RANDRIANARIJAONA Sandih Finaritra
**Numéro étudiant :** ETU4174
**Binôme avec :** RAMANAMAHEFA Heritiana Finiavana (ETU4218)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N°  | Heure             | Outil et modèle       | Demande (résumé en une phrase)                                                                                | Réponse : gardée, modifiée ou rejetée | Vos modifications                                                            | Vérification faite (jeu d'essai, relecture)                                 | Hash du commit |
| --- | ----------------- | --------------------- | ------------------------------------------------------------------------------------------------------------- | ------------------------------------- | ---------------------------------------------------------------------------- | --------------------------------------------------------------------------- | -------------- |
| 0   | _(exemple)_ 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes                                                                   | Modifiée                              | `<=` remplacé par `<` après le tableau à la main                             | Tableau de l'énoncé : 4 cas sur 4                                           | `a1b2c3d`      |
| 1   | 13h32             | Gemini, Hydrogen      | Ligne de commande pour tester la tarification des saisons                                                     |                                       |                                                                              |                                                                             |                |
| 2   | 13h34             | Gemini, Hydrogen      | Ligne de commande pour tester la majoration des week-ends et le prix d'une nuit                               |                                       |                                                                              |                                                                             |                |
| 3   | 13h44             | Gemini, Hydrogen      | Ligne de commande pour tester la validation des sejours minimales                                             |                                       |                                                                              |                                                                             |                |
| 4   | 15h06             | Gemini, Hydrogen      | Implémentation et commande de test pour le calcul de pénalité d'annulation (R13)                              | Gardée                                | Aucune                                                                       | Test `php -r` sur Rakoto (J-14, J-7, J-5) : 3 cas sur 3                     |                |
| 5   | 15h17             | Gemini, Hydrogen      | Ajout des seuils doublés en haute saison (R14), de la route `POST /annuler/@id` et correction de l'erreur PDO | Modifiée                              | Correction du placeholder `:annule_le` → `:annulee_le` dans `Annulation.php` | Test `php -r` sur Vanille haute saison (J-28, J-13, J-4, J-3) : 4 cas sur 4 |                |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
