# Ender — exemples exécutables

Ce projet regroupe uniquement les exemples d'utilisation. Il dispose de ses propres dépendances Composer et ne charge aucune fixture de tests.

```powershell
composer install
php console.php hello Ender
php plugins.php
php rate-limiter.php
php worker.php
php -S 127.0.0.1:8080 -t webapp/public
```

Ouvrir ensuite http://127.0.0.1:8080/. Les packages locaux sont résolus dans les dossiers frères `Php-Ender-…`. Les exemples SQLite et sessions écrivent dans `var/` de ce projet.
