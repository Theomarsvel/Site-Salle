# Structure MVC PHP

Squelette MVC sans dépendance externe, prévu pour PHP 8.

## Structure

```text
app/
  Controllers/     Contrôleurs
  Core/            Routage et rendu des vues
  Views/           Vues, layouts et partials (header/footer)
  bootstrap.php    Chargement automatique des classes
public/
  index.php        Point d'entrée HTTP
  .htaccess        Réécriture des URL (Apache)
routes/
  web.php          Déclaration des routes
```

## Lancer en local

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Puis ouvrir <http://localhost:8000>.

Pour ajouter une page, créez un contrôleur dans `app/Controllers`, une vue dans
`app/Views`, puis déclarez sa route dans `routes/web.php`.
