# Journal des modifications

Toutes les modifications notables de l'extension Sentry sont consignées ici.

Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet adhère au [versionnage sémantique](https://semver.org/lang/fr/).

## [1.1] - 2026-12-25

### Modifié

- La page de réglages demande la permission de gérer les extensions (`admin.manage_extensions`).

### Corrigé

- La page de réglages indique qu'un DSN est enregistré, sans l'afficher. Un champ laissé vide garde ce DSN, un nouveau le remplace. Après un envoi refusé, le DSN est à saisir de nouveau.
