# Catalogue des applications Ender — alpha.17

Chaque application est un projet indépendant. Les treize démonstrations et le squelette Web disposent chacun de leur propre dépôt. Ce catalogue ne possède ni source applicative, ni manifeste Composer, ni vendor commun.

| Projet | Profil | Configuration par défaut |
| --- | --- | --- |
| [Php-Ender-SkeletonWeb](https://github.com/Galactic-Shrine/Php-Ender-SkeletonWeb) | web | JSON |
| [Php-Ender-DemoWeb](https://github.com/Galactic-Shrine/Php-Ender-DemoWeb) | web | JSON |
| [Php-Ender-DemoApi](https://github.com/Galactic-Shrine/Php-Ender-DemoApi) | api | JSON |
| [Php-Ender-DemoMySQL](https://github.com/Galactic-Shrine/Php-Ender-DemoMySQL) | web | MySQL |
| [Php-Ender-DemoSQLite](https://github.com/Galactic-Shrine/Php-Ender-DemoSQLite) | web | SQLite |
| [Php-Ender-DemoConsole](https://github.com/Galactic-Shrine/Php-Ender-DemoConsole) | cli | JSON |
| [Php-Ender-DemoRateLimiter](https://github.com/Galactic-Shrine/Php-Ender-DemoRateLimiter) | cli | JSON |
| [Php-Ender-DemoSecurity](https://github.com/Galactic-Shrine/Php-Ender-DemoSecurity) | cli | JSON |
| [Php-Ender-DemoWorker](https://github.com/Galactic-Shrine/Php-Ender-DemoWorker) | cli | JSON |
| [Php-Ender-DemoSQLiteMessenger](https://github.com/Galactic-Shrine/Php-Ender-DemoSQLiteMessenger) | cli | JSON |
| [Php-Ender-DemoStorageMigration](https://github.com/Galactic-Shrine/Php-Ender-DemoStorageMigration) | cli | JSON |
| [Php-Ender-DemoHttpMiddleware](https://github.com/Galactic-Shrine/Php-Ender-DemoHttpMiddleware) | api | JSON |
| [Php-Ender-DemoHttpSecurity](https://github.com/Galactic-Shrine/Php-Ender-DemoHttpSecurity) | api | JSON |
| [Php-Ender-DemoDotEnv](https://github.com/Galactic-Shrine/Php-Ender-DemoDotEnv) | cli | JSON |

La colonne indique où sont conservés les paramètres, modules, services, commandes et routes de l'application. Le stockage métier dépend du scénario : notes Doctrine pour les deux applications SQL, file de messages SQLite pour DemoSQLiteMessenger, etc. Le choix JSON par défaut de la configuration ne limite pas ces usages.

Les quatre backends MySQL, SQLite, JSON et YAML sont pris en charge. Les backends SQL nécessitent ender/doctrine-dbal et le pilote PDO correspondant ; YAML nécessite ext-yaml. Voir APPLICATIONS.md (`Php-Ender-Documentation/APPLICATIONS.md`) pour initialiser ou transférer une configuration.

Les démonstrations conservent le modèle d’installation dans `resources/configuration.initial.json`. Aucune application ne charge des fichiers PHP de configuration au démarrage. Les anciennes configurations sont conservées dans Php-Ender-Workspace/var/alpha15-config-retired ; les anciens exemples restent archivés dans var/alpha14-examples.

Adresses de développement lorsque les serveurs sont démarrés : [Web FR/EN](http://127.0.0.1:8080/), [MySQL](http://127.0.0.1:8081/) et [SQLite](http://127.0.0.1:8082/). Les commandes de démarrage figurent dans les guides techniques des démonstrations.

Rapport de validation alpha.17 (`Php-Ender-Documentation/VALIDATION-ALPHA17.md`)
