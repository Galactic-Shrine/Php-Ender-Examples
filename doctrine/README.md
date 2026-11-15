# Démonstration Doctrine

Après `composer install` dans Php-Ender-Examples, exécuter depuis ce dossier :

```powershell
php ../vendor/bin/doctrine-migrations migrations:sync-metadata-storage
php ../vendor/bin/doctrine-migrations migrations:status
php ../vendor/bin/doctrine-migrations migrations:migrate --dry-run --no-interaction
php ../vendor/bin/doctrine-migrations migrations:migrate --no-interaction
php demo.php
```

Le fichier cli-config.php raccorde DBAL, ORM et Migrations. La base SQLite est exclusivement dans doctrine/var/demo.sqlite. Le script demo.php crée une note, la recharge via l'ORM puis supprime cette note de démonstration. Les commandes de migration sont distinctes du démarrage de l'application.

Retour arrière de cette base de démonstration uniquement :

```powershell
php ../vendor/bin/doctrine-migrations migrations:migrate 0 --no-interaction
```

La simulation n'exécute pas les requêtes mises en file par addSql ; la commande native peut initialiser sa table de suivi. Une migration PHP reste du code de confiance : ne pas y mettre d'effets de bord directs en pensant que dry-run les neutralisera.
