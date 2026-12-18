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

| N°  | Date et heure | Niveau | Tâche réalisée                                                  | Hash du commit | Jeu d'essai vérifié                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Remarque |
| --- | ------------- | ------ | --------------------------------------------------------------- | -------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------- |
| 1   | 18/12 11:49   | 1      | Contrôle de date (R1)                                           | `2f592ca`      | Date arrivee 16/18 (refus), Date arrivee 19/12 et date depart 18/12 (refus)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |          |
| 2   | 18/12 11:57   | 1      | Contrôle de capacité (R3)                                       | `1d5d9c8`      | Sur le bungalow Ylang 2 places, nombre adulte = 1 et enfants = 3 (refus), nombre adultes = 2 et enfant = 1 (refus)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |          |
| 3   | 18/12 12:05   | 1      | Contrôle de nombre de nuit et presence au moins une adulte (R4) | `cd68b05`      | Nombre d'adulte = 0 (refus), Date arrivee 18/12/2026 et date depart 21/01/2026 (refus)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |          |
| 4   | 18/12 13:21   | 2      | Tarification sur les saisons (R5)                               | `843029a`      | ligne de commande `php -r 'require "vendor/autoload.php"; foreach (["2027-01-05","2027-01-06","2027-04-30","2027-05-01","2027-07-14","2027-07-15","2027-09-15","2027-09-16","2027-11-30","2027-12-01","2027-12-14","2027-12-15"] as $d) echo "$d => ".Bungalows\Tarification::saison($d)." (".Bungalows\Tarification::coefficientSaison($d)."%)\n";'` Resulat : 2027-01-05 => haute (150%),2027-01-06 => basse (100%) 2027-01-06 => basse (100%),2027-04-30 => basse (100%),2027-05-01 => moyenne (120%),2027-07-14 => moyenne (120%),2027-07-15 => haute (150%),2027-09-15 => haute (150%),2027-09-16 => moyenne (120%),2027-11-30 => moyenne (120%),2027-12-01 => basse (100%),2027-12-14 => basse (100%),2027-12-15 => haute (150%) |          |
| 5   | 18/12 13:36   | 2      | Majoration des week-ends et le prix d'une nuit (R6)             |                | ligne de commande `php -r 'require "vendor/autoload.php";use Bungalows\Tarification;$base = 180000;$tests = ["2027-02-04" => 180000, // jeudi, basse saison"2027-02-05" => 216000, // vendredi, basse saison"2027-07-16" => 324000, // vendredi, haute saison];foreach ($tests as $date => $attendu) {$prix = Tarification::prixNuit($base, $date);$ok = $prix === $attendu ? "OK" : "ERREUR (attendu $attendu)";echo "$date => $prix Ar [$ok]\n";}'` Resulat : 2027-02-04 => 180000 Ar [OK], 2027-02-05 => 216000 Ar [OK],2027-07-16 => 324000 Ar [OK]                                                                                                                                                                                |          |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `e313735` |                          |                     |
| 2      |           |                          |                     |
| 3      |           |                          |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
| ------ | ------------- | ---- |
| 1      | `niveau-1`    |      |
| 2      | `niveau-2`    |      |
| 3      | `niveau-3`    |      |
