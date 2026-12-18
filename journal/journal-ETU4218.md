# Journal de bord individuel

**Nom et prénom :** RAMANAMAHEFA Heritiana Finiavana
**Numéro étudiant :** ETU4218
**Binôme avec :** RANDRIANARIJAONA Sandih Finaritra (ETU4174)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal


| N° | Date et heure           | Niveau | Tâche réalisée                                 | Hash du commit | Jeu d'essai vérifié                                                                                                                                                                                                                                                                    | Remarque                                |
| ----- | ------------------------- | -------- | --------------------------------------------------- | ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------------- |
| 0   | _(exemple)_ 18/12 10h50 | 1      | Contrôle de capacité (R3)                       | `a1b2c3d`      | Vanille 2/5 : refus                                                                                                                                                                                                                                                                      | Oubli de l'arrondi supérieur, corrigé |
| 1   | 18/12 12h15             | 1      | Verification disponibilité d'un bungalow         | e313735        | Ylang 14→16/01/27 : refus<br />Ylang 16→18/01/27 : accepté<br />Vanille 02→04/03/27 : refus                                                                                                                                                                                          |                                         |
| 2   | 18/12 12h34             | 1      | Correction index.php                              | 04a8bc9        |                                                                                                                                                                                                                                                                                          |                                         |
| 3   | 18/12 13h23             | 2      | Ajout systeme de reduction longue durée          | b057bd3        | php -r 'require "vendor/autoload.php"; use Bungalows\Tarification; var_dump(Tarification::pourcentageLongueDuree(6), Tarification::pourcentageLongueDuree(7), Tarification::pourcentageLongueDuree(14));'int(0)int(10) int(15)                                                           |                                         |
| 4   | 18/12 13h40             | 2      | Ajout systeme de remise de fidelite               | 35678fb        |                                                                                                                                                                                                                                                                                          |                                         |
| 5   | 18/12 13h42             | 2      | Correction de 35678fb                            | 12d5b98        |                                                                                                                                                                                                                                                                                          |                                         |
| 6   | 18/12 13h50             | 2      | Ajout regle de gestion(remise non cumulable)      | f713799        | php -r 'require "vendor/autoload.php"; use Bungalows\Tarification; var_dump(Tarification::calculerRemise(1332000, 7, 0, false), Tarification::calculerRemise(936000, 5, 2, false), Tarification::calculerRemise(1350000, 5, 6, true));'                                                  |                                         |
| 7   | 18/12 14h12             | 2      | Ajout systeme de taxe de sejour                   | a778bed        | php -r 'require "vendor/autoload.php"; use Bungalows\Tarification; var_dump(Tarification::calculerTaxe(14, 2), Tarification::calculerTaxe(5, 3));'                                                                                                                                       |                                         |
| 8   | 18/12 14h29             | 2      | Ajout systeme d'acompte                           | e3875e9        | php -r 'require "vendor/autoload.php"; use Bungalows\Tarification; var_dump(Tarification::calculerAcompte(612000, "2027-02-04", "2026-12-18"), Tarification::calculerAcompte(1000000, "2026-12-25", "2026-12-18"), Tarification::calculerAcompte(1000000, "2026-12-24", "2026-12-18"));' |                                         |
| 9   | 18/12 15h41             | 3      | Ajout systeme de transaction pour les reservation | 5228380        |                                                                                                                                                                                                                                                                                          |                                         |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.


| Niveau | Hash relu                         | Remarque faite à l'autre | Suite donnée (hash) |
| -------- | ----------------------------------- | --------------------------- | ---------------------- |
| 1      | cd68b05<br />1d5d9c8<br />2f592ca |                           |                      |
| 2      | 843029a<br />af3915c<br />14e2e70 |                           |                      |
| 3      | dee56e6<br />0dd0e01              |                           |                      |

## Étiquettes de fin de niveau posées par moi


| Niveau | Étiquette Git | Hash     |
| -------- | ---------------- | ---------- |
| 1      | `niveau-1`     | f059356  |
| 2      | `niveau-2`     | 7154e5d  |
| 3      | `niveau-3`     | 528befd  |
