# Démonstration Doctrine + GsId

Depuis le projet **Php-Ender-Examples** :

    composer install
    php doctrine-gsid/demo.php

La démonstration crée explicitement un schéma dans une base SQLite **en mémoire**, génère un GsId, persiste une entité, vide l'EntityManager puis recharge l'entité par sa clé GsId. Elle vérifie aussi le stockage canonique via un paramètre DBAL typé et affiche l'identifiant ainsi que le titre. La base disparaît à la fin du processus.

Les fichiers entities/Note.php et demo.php constituent un exemple complet. Pour une application persistante, créer le schéma via les migrations et choisir sa propre connexion.
