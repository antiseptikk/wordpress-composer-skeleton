![wordpress-composer-skeleton](https://i.imgur.com/7RgYXQY.jpg)

# [WPress composer-skeleton](https://github.com/antiseptikk/wordpress-composer-skeleton)

[![Packagist](https://img.shields.io/packagist/v/agencearcange/wordpress-composer-skeleton.svg)](https://packagist.org/packages/agencearcange/wordpress-composer-skeleton)

Simple, light and powerful WordPress skeleton for a WordPress site managed by composer. 

Tested with :

- Wordpress 6.9.* => 7.2.*
- PHP 8.3 => 8.6

Specifications :

- Public folder : `public`
- WordPress directory : `public/wp/`
- Custom content directory : `public/content/`
- Env file : `.env`
- Settings : `config/`
- Autoload your must-use plugins with [bedrock-autoloader](https://github.com/roots/bedrock/blob/master/web/app/mu-plugins/bedrock-autoloader.php)

## Installation

Use composer to create new project.

```
composer create-project agencearcange/wordpress-composer-skeleton
```

### Commit your `composer.lock`

This skeleton does not ship a `composer.lock`, so every new project starts with the latest compatible versions.
Commit the one generated in your own project, so that every environment installs the same versions.

## Usage

- Update environment variables in the `.env` file. `composer create-project` generates the salts for you, otherwise [generate them here](https://roots.io/salts.html)
- Use `docker-compose up -d` or other mysql database.
- Start your local server 

```
$ cd wordpress-composer-skeleton
$ php -S localhost:8000 -t public

// or 

$ cd wordpress-composer-skeleton
$ symfony serve --no-tls
```

**Adding theme**

Add your theme into `public/content/themes`

**Adding plugin**

Add any required plugins, from their [wpackagist](http://wpackagist.org/) packages or by adding your custom plugins into `public/content/plugins`

```
composer require wpackagist-plugin/contact-form-7
```

## Use twig

If you want to install [timber/timber](https://github.com/timber/timber) library, you can just install it with composer :

```
composer require timber/timber
```

See [the starter theme](https://github.com/timber/starter-theme) to try it.


## Production

Optimize composer install

```
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
```

Edit the `.env` to set `WP_ENV`

```
WP_ENV='production'
```

If your site is behind a reverse proxy or a load balancer, set its IPs or CIDR ranges, so that no other client can set `X-Forwarded-Proto`:

```
TRUSTED_PROXIES='10.0.0.0/8'
```

The `.htaccess` denies PHP execution in `public/content/uploads`. With nginx, add this before your PHP location:

```
location ~* ^/content/uploads/.*\.(?:php\d*|phtml|phar)(?:/|$) {
    deny all;
}
```

Scheduled tasks run on page visits by default. To use a system cron instead, set `DISABLE_WP_CRON='true'` in the `.env` and add a crontab entry:

```
*/5 * * * * php /path/to/project/public/wp/wp-cron.php > /dev/null 2>&1
```

Send to your prod server via FTP or with your favorite deployment tool  :rocket:

## Contribution

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License

[MIT](https://choosealicense.com/licenses/mit/)


