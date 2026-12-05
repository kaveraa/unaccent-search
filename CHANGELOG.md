# Changelog

**FR** Toutes les évolutions notables du paquet sont listées ici. Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet respecte le [versionnage sémantique](https://semver.org/lang/fr/).

**EN** All important changes of the package are listed here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [semantic versioning](https://semver.org/).

## [Unreleased]

## [2.1.0] - 2026-12-05

### Fixed

- **FR** Un terme saisi en Unicode décomposé (NFD, fréquent depuis macOS et iOS) trouve maintenant les valeurs accentuées. Avec `ext-intl`, le texte est recomposé (NFC). Sans elle, les marques combinantes sont retirées.
  **EN** A term typed in decomposed Unicode (NFD, common from macOS and iOS) now finds accented values. With `ext-intl`, the text is composed again (NFC). Without it, the combining marks are removed.
- **FR** PostgreSQL : les majuscules accentuées sont aussi remplacées, car `LOWER()` ne les change pas sous la locale `C`.
  **EN** PostgreSQL: accented upper case letters are also replaced, because `LOWER()` does not change them under the `C` locale.
- **FR** Laravel + SQLite : la fonction `unaccent_search()` est enregistrée à chaque nouvelle connexion (`DB::reconnect()`, `purge`, reconnexion d'un worker).
  **EN** Laravel + SQLite: the `unaccent_search()` function is registered on each new connection (`DB::reconnect()`, `purge`, worker reconnection).
- **FR** Un mode inconnu lève une `ValueError` même quand le terme est vide.
  **EN** An unknown mode throws a `ValueError` even when the term is empty.

### Changed

- **FR** `Normalizer::extend()` refuse une valeur qui contient une clé de la table, ou une clé qui en contient une autre : PHP et SQL donnaient sinon des résultats différents.
  **EN** `Normalizer::extend()` refuses a value that contains a key of the table, or a key that contains another key: PHP and SQL gave different results otherwise.
- **FR** Les messages d'exception sont en anglais.
  **EN** Exception messages are in English.

### Maintenance

- **FR** `composer.json` déclare les conflits avec Laravel < 12 et Doctrine ORM < 3.3, ajoute `homepage` et `support`, et suggère `ext-intl`.
  **EN** `composer.json` declares conflicts with Laravel < 12 and Doctrine ORM < 3.3, adds `homepage` and `support`, and suggests `ext-intl`.
- **FR** CI : jeton en lecture seule, MariaDB testée avec les dépendances minimales, PostgreSQL testé sous la locale `C`.
  **EN** CI: read-only token, MariaDB tested with the lowest dependencies, PostgreSQL tested under the `C` locale.

## [2.0.4] - 2026-10-08

### Documentation

- **FR** L'URL de la bannière du README pointe sur un commit précis, plus sur la branche `main`, pour que les sites qui affichent le README montrent toujours la bannière en cours. Le guide de contribution explique la marche à suivre quand la bannière change.
  **EN** The README banner URL now points to a fixed commit instead of the `main` branch, so sites that show the README always display the current banner. The contributing guide explains what to do when the banner changes.

### Maintenance

- **FR** Tests lancés sur PHP 8.5 et PHPUnit 13 accepté en développement. Aucun changement dans le code.
  **EN** Tests run on PHP 8.5 and PHPUnit 13 allowed for development. No code change.
- **FR** Les commentaires du code sont réécrits en anglais simple. Aucun changement dans le code.
  **EN** Code comments are rewritten in simple English. No code change.

## [2.0.3] - 2026-09-29

### Maintenance

- **FR** Configuration Dependabot ajoutée et actions de la CI mises à jour (`actions/checkout` v7, `ramsey/composer-install` v4). Aucun changement dans le code.
  **EN** Dependabot configuration added and CI actions updated (`actions/checkout` v7, `ramsey/composer-install` v4). No code change.

## [2.0.2] - 2026-09-29

### Documentation

- **FR** La description du paquet dans `composer.json` est maintenant en anglais.
  **EN** The package description in `composer.json` is now in English.

## [2.0.1] - 2026-09-29

### Documentation

- **FR** Le README affiché par défaut est maintenant en anglais (`README.md`), le français est dans `README.fr.md`.
  **EN** The default README is now in English (`README.md`), the French version is in `README.fr.md`.

## [2.0.0] - 2026-09-25

### Modifié / Changed (incompatible / breaking)

- **FR** `Mode::resolve()` n'accepte plus que les valeurs de l'enum : `contains`, `starts_with`, `ends_with`, `exact`. Les alias courts sont supprimés : pour migrer, utilisez la valeur complète ou l'enum `Mode`.
  **EN** `Mode::resolve()` now only accepts the enum values: `contains`, `starts_with`, `ends_with`, `exact`. The short aliases are removed: to migrate, use the full value or the `Mode` enum.
- **FR** Laravel 11 n'est plus supporté : toutes ses versions ont une faille de sécurité connue et Composer ne les installe plus. Laravel 12 et 13 sont supportés.
  **EN** Laravel 11 is not supported any more: all its versions have a known security problem and Composer does not install them any more. Laravel 12 and 13 are supported.

### Ajouté / Added

- **FR** Guide de contribution (`CONTRIBUTING.md`) et modèle de Pull Request. Exemple de formulaire de recherche avec `Rule::enum(Mode::class)` dans les README.
  **EN** Contribution guide (`CONTRIBUTING.md`) and pull request template. Search form example with `Rule::enum(Mode::class)` in the README files.

## [1.0.2] - 2026-09-25

### Documentation

- **FR** Bannière en haut des README, badges téléchargements et version de PHP, badge de licence lu depuis GitHub.
  **EN** Banner at the top of the README files, downloads and PHP version badges, license badge read from GitHub.

## [1.0.1] - 2026-09-25

### Corrigé / Fixed

- **FR** SQLite : la recherche échouait avec "parser stack overflow" sur SQLite avant 3.46 (trop de `REPLACE()` imbriqués). Sous SQLite, la normalisation passe maintenant par une fonction PHP `unaccent_search()`, enregistrée automatiquement (Laravel, Doctrine, middleware `SqliteMiddleware` ajouté par le bundle Symfony). Les majuscules hors table (`Č`, `Ł`) sont aussi gérées.
  **EN** SQLite: the search failed with "parser stack overflow" on SQLite before 3.46 (too many nested `REPLACE()`). With SQLite, the normalization now uses a PHP function `unaccent_search()`, registered automatically (Laravel, Doctrine, `SqliteMiddleware` added by the Symfony bundle). Upper case letters that are not in the table (`Č`, `Ł`) also work now.

### Ajouté / Added

- **FR** `SqliteFunction::register()` pour une connexion SQLite utilisée à la main, et `Doctrine\SqliteMiddleware` pour Doctrine sans Symfony.
  **EN** `SqliteFunction::register()` for a SQLite connection used directly, and `Doctrine\SqliteMiddleware` for Doctrine without Symfony.

## [1.0.0] - 2026-09-25

### Ajouté / Added

- **FR** `Normalizer` : normalisation d'un texte (minuscules, sans accents ni ligatures) et construction de motifs LIKE échappés.
  **EN** `Normalizer`: normalizes a text (lower case, no accents, no ligatures) and builds escaped LIKE patterns.
- **FR** `SqlExpression` : expression SQL équivalente pour MySQL, MariaDB, PostgreSQL et SQLite, sans extension de base de données.
  **EN** `SqlExpression`: the same normalization in SQL for MySQL, MariaDB, PostgreSQL and SQLite, with no database extension.
- **FR** `Mode` : recherche *contient*, *commence par*, *se termine par* ou *égal*, avec des alias courts (retirés en 2.0.0).
  **EN** `Mode`: *contains*, *starts with*, *ends with* or *equal* search, with short aliases (removed in 2.0.0).
- **FR** Laravel : macros `whereLikeUnaccent`, `orWhereLikeUnaccent`, `whereNotLikeUnaccent`, `orWhereNotLikeUnaccent`, `whereAnyLikeUnaccent` et `orWhereAnyLikeUnaccent` sur le Query Builder et Eloquent, avec les colonnes JSON et les expressions brutes.
  **EN** Laravel: new methods `whereLikeUnaccent`, `orWhereLikeUnaccent`, `whereNotLikeUnaccent`, `orWhereNotLikeUnaccent`, `whereAnyLikeUnaccent` and `orWhereAnyLikeUnaccent` on the Query Builder and Eloquent, with JSON columns and raw expressions.
- **FR** Doctrine : fonction DQL `UNACCENT()` et helper `UnaccentQuery`.
  **EN** Doctrine: DQL function `UNACCENT()` and `UnaccentQuery` class.
- **FR** Symfony : `UnaccentSearchBundle`, qui enregistre la fonction DQL automatiquement, y compris avec plusieurs entity managers.
  **EN** Symfony: `UnaccentSearchBundle` adds the DQL function automatically, also with several entity managers.
- **FR** Table de remplacement extensible via la configuration Laravel, la configuration Symfony ou `Normalizer::extend()`.
  **EN** You can add characters to the replacement table with the Laravel configuration, the Symfony configuration or `Normalizer::extend()`.

[2.1.0]: https://github.com/kaveraa/unaccent-search/compare/v2.0.4...v2.1.0
[2.0.4]: https://github.com/kaveraa/unaccent-search/compare/v2.0.3...v2.0.4
[2.0.3]: https://github.com/kaveraa/unaccent-search/compare/v2.0.2...v2.0.3
[2.0.2]: https://github.com/kaveraa/unaccent-search/compare/v2.0.1...v2.0.2
[2.0.1]: https://github.com/kaveraa/unaccent-search/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/kaveraa/unaccent-search/compare/v1.0.2...v2.0.0
[1.0.2]: https://github.com/kaveraa/unaccent-search/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/kaveraa/unaccent-search/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/kaveraa/unaccent-search/releases/tag/v1.0.0
