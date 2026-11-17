# Catalogue des applications Ender — alpha.16

Chaque application est un projet indépendant. Les quatorze démonstrations sont sous D:/『Aide』 Demo ; le squelette reste dans D:/Php-Ender-SkeletonWeb. Ce catalogue ne possède ni source applicative, ni manifeste Composer, ni vendor commun.

| Projet | Profil | Configuration par défaut |
| --- | --- | --- |
| [Php-Ender-SkeletonWeb](<../Php-Ender-SkeletonWeb/README.md>) | web | JSON |
| [Php-Ender-DemoWeb](<../『Aide』 Demo/Php-Ender-DemoWeb/README.md>) | web | JSON |
| [Php-Ender-DemoApi](<../『Aide』 Demo/Php-Ender-DemoApi/README.md>) | api | JSON |
| [Php-Ender-DemoMySQL](<../『Aide』 Demo/Php-Ender-DemoMySQL/README.md>) | web | MySQL |
| [Php-Ender-DemoSQLite](<../『Aide』 Demo/Php-Ender-DemoSQLite/README.md>) | web | SQLite |
| [Php-Ender-DemoConsole](<../『Aide』 Demo/Php-Ender-DemoConsole/README.md>) | cli | JSON |
| [Php-Ender-DemoPlugins](<../『Aide』 Demo/Php-Ender-DemoPlugins/README.md>) | cli | JSON |
| [Php-Ender-DemoRateLimiter](<../『Aide』 Demo/Php-Ender-DemoRateLimiter/README.md>) | cli | JSON |
| [Php-Ender-DemoSecurity](<../『Aide』 Demo/Php-Ender-DemoSecurity/README.md>) | cli | JSON |
| [Php-Ender-DemoWorker](<../『Aide』 Demo/Php-Ender-DemoWorker/README.md>) | cli | JSON |
| [Php-Ender-DemoSQLiteMessenger](<../『Aide』 Demo/Php-Ender-DemoSQLiteMessenger/README.md>) | cli | JSON |
| [Php-Ender-DemoStorageMigration](<../『Aide』 Demo/Php-Ender-DemoStorageMigration/README.md>) | cli | JSON |
| [Php-Ender-DemoHttpMiddleware](<../『Aide』 Demo/Php-Ender-DemoHttpMiddleware/README.md>) | api | JSON |
| [Php-Ender-DemoHttpSecurity](<../『Aide』 Demo/Php-Ender-DemoHttpSecurity/README.md>) | api | JSON |
| [Php-Ender-DemoDotEnv](<../『Aide』 Demo/Php-Ender-DemoDotEnv/README.md>) | cli | JSON |

La colonne indique où sont conservés les paramètres, modules, services, commandes et routes de l'application. Le stockage métier dépend du scénario : notes Doctrine pour les deux applications SQL, file de messages SQLite pour DemoSQLiteMessenger, etc. Le choix JSON par défaut de la configuration ne limite pas ces usages.

Les quatre backends MySQL, SQLite, JSON et YAML sont pris en charge. Les backends SQL nécessitent ender/doctrine-dbal et le pilote PDO correspondant ; YAML nécessite ext-yaml. Voir [APPLICATIONS.md](../Php-Ender-Documentation/APPLICATIONS.md) pour initialiser ou transférer une configuration.

Le modèle resources/configuration.initial.json sert uniquement à l'installation explicite. Aucune application ne charge des fichiers PHP de configuration au démarrage. Les anciennes configurations sont conservées dans Php-Ender-Workspace/var/alpha15-config-retired ; les anciens exemples restent archivés dans var/alpha14-examples.

Démonstrations locales lorsque leurs serveurs sont démarrés : [Web FR/EN](http://127.0.0.1:8080/), [MySQL](http://127.0.0.1:8081/) et [SQLite](http://127.0.0.1:8082/). Chaque README contient ses commandes de démarrage.

[Rapport de validation alpha.16](../Php-Ender-Documentation/VALIDATION-ALPHA16.md)
