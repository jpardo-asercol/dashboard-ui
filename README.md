# This is my package dashboard-ui

[![Latest Version on Packagist](https://img.shields.io/packagist/v/jpardo-asercol/dashboard-ui.svg?style=flat-square)](https://packagist.org/packages/jpardo-asercol/dashboard-ui)
[![GitHub Tests Action Status](https://github.com/spatie/package-dashboard-ui-laravel/actions/workflows/run-tests.yml/badge.svg)](https://github.com/jpardo-asercol/dashboard-ui/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://github.com/spatie/package-dashboard-ui-laravel/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/jpardo-asercol/dashboard-ui/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/jpardo-asercol/dashboard-ui.svg?style=flat-square)](https://packagist.org/packages/jpardo-asercol/dashboard-ui)

This is where your description should go. Limit it to a paragraph or two. Consider adding a small example.

## Support us

[<img src="https://github-ads.s3.eu-central-1.amazonaws.com/dashboard-ui.jpg?t=1" width="419px" />](https://spatie.be/github-ad-click/dashboard-ui)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require jpardo-asercol/dashboard-ui
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="dashboard-ui-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="dashboard-ui-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="dashboard-ui-views"
```

## Usage

```php
$dashboardUi = new John Pardo\DashboardUi();
echo $dashboardUi->echoPhrase('Hello, John Pardo!');
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [John Pardo](https://github.com/jpardo-asercol)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
