# Contact Form Block Plugin for Kirby

This plugin implements a contact form block using Martin Zurowietz' [
`kirby-uniform`](https://github.com/mzur/kirby-uniform) plugin for Kirby.
The block can be easly added to your blueprints and is fully configurable.

It comes with a captcha (an image to type, or [ALTCHA](https://github.com/wdebusschere/kirby-altcha), which the browser solves by itself) and a spam word guard to prevent spam submissions.
It also has the uniform honeypot and honeytime guards enabled by default.

The panel block allows adjustments of the labels of the form.

[![Screenshot](screenshot.jpg)](https://github.com/tearoom1/uniform-contact-block)

***

## Features

* Works out of the box with minimal setup
* Comes with an optional basic theme
* Choose from 3 layout styles
* Optional labels and placeholders
* Works with and without JS
* Multiple guards already included and mostly ready to go

## Requirements

| Kirby | Plugin version | Branch |
|---|---|---|
| 6 | 3.5.0 or newer | `main` |
| 4 and 5 | 3.x | `main` |

- The PHP version your Kirby release requires
- [Kirby Uniform](https://github.com/mzur/kirby-uniform) 5.6 or newer

## Getting started

Use one of the following methods to install & use `tearoom1/uniform-contact-block`:

### Composer

```text
composer require tearoom1/uniform-contact-block
```

### Git submodule

If you know your way around Git, you can download this plugin as
a [submodule](https://github.com/blog/2104-working-with-submodules):

```text
git submodule add https://github.com/tearoom1/uniform-contact-block.git site/plugins/uniform-contact-block
```

### Clone or download

1. Clone or download this repository from github: https://github.com/tearoom1/uniform-contact-block.git
2. Unzip / Move the folder to `site/plugins`.

> If you install the plugin without composer, you have to manually install the dependencies (see below)

## Dependencies

- [Kirby](https://getkirby.com)
- [Kirby Uniform](https://github.com/mzur/kirby-uniform)
- [Uniform Simple Captcha](https://codeberg.org/refbw/uniform-simple-captcha) for the image captcha (default)
- [Kirby ALTCHA](https://github.com/wdebusschere/kirby-altcha) for `'captcha' => 'altcha'`: `composer require akibeo/kirby-altcha`, plus a secret of at least 32 characters in `'akibeo.altcha' => ['secret' => '…']`
- [Uniform Spam Words](https://github.com/tearoom1/uniform-spam-words)

> Note: Check the corresponding documentation for further information and required configuration.
> Specifically the uniform.honeytime guard from kirby-uniform is used and needs configuration in your `config.php`

## Languages

The plugin works with single- and multi-language sites. On multi-language sites the form posts to
`/<language>/uniform-contact`, only configured languages are accepted. The confirmation email uses the template
`success_response_<language>` and falls back to English for languages without their own template.

## Usage

Use the block by adding it to you blueprints fieldsets if they are defined:

```yaml
fieldsets:
  - uniform-contact
```

Add the javascript to all pages that use this block.
E.g. before the closing body tag in the `footer.php`

```php
<?php snippet('uniform-contact/js'); ?>
```

And in the `<head>` if you want to use the default css:

```php
<?php snippet('uniform-contact/css'); ?>
```

> Note: By default, the snippets always load the assets. See below for more details.

### Configuration

You may change certain options from your `config.php` globally:

```php
return [
    'tearoom1.uniform-contact-block' => [
        'enabled' => true, // default true
        'alwaysIncludeAssets' => true, // default true
        'fromEmail' => 'mail@example.org',
        'toEmail' => 'mail@example.org',
        'fromName' => 'My Name',
        'formBrowserValidate' => 'validate',
        'formNameRequired' => true,
        'formEmailRequired' => true,
        'formMessageRequired' => true,
        'formNamePattern' => '(?=.*\S).{2,}',
        'formEmailPattern' => '[^\s@]+@[^\s@]+\.[^\s@]+',
        'emailEscapeHtml' => false,
        'confirmationEmail' => true,
        'theme' => 'basic', // default no theme, use 'basic' for a default theme
        'captcha' => 'image', // 'image' (default), 'altcha' or false
    ],
    'uniform.honeytime' => [
        'key' => 'base64:your-key-here',
    ],

];
```

### Options

| Option                | Default                    | Description                                                             |
|-----------------------|----------------------------|-------------------------------------------------------------------------|
| `enabled`             | `true`                     | Enable the plugin                                                       |
| `alwaysIncludeAssets` | `true`                     | Always include the assets, even if the block is not present on the page |
| `fromEmail`           |                            | From email address for the contact form                                 |
| `toEmail`             |                            | To email address for the contact form                                   |
| `fromName`            |                            | From name for the contact form                                          |
| `formBrowserValidate` | `validate`                 | Browser validate the form, either `validate` or `novalidate`            |
| `formNameRequired`    | `true`                     | Require the name field                                                  |
| `formEmailRequired`   | `true`                     | Require the email field                                                 |
| `formMessageRequired` | `true`                     | Require the message field                                               |
| `formNamePattern`     | `(?=.*\S).{3,}`            | Pattern for the name field                                              |
| `formEmailPattern`    | `[^\s@]+@[^\s@]+\.[^\s@]+` | Pattern for the email field                                             |
| `emailEscapeHtml`     | `false`                    | Escape submitted form values before passing them to Uniform email bodies/templates |
| `confirmationEmail`   | `true`                     | Send a confirmation email to the submitter. Disable it to prevent the form from being used to send emails to arbitrary addresses. The name in the confirmation is cleaned (no links, email addresses or markup, at most 50 characters); the mail to you keeps the name as entered |
| `theme`               |                            | Set to 'basic' for some basic styling                                   |
| `captcha`             | `'image'`                  | `'image'`: a picture with characters to type (Uniform Simple Captcha). `'altcha'`: the visitor's browser solves a proof-of-work task, nothing to type, needs JavaScript and the plugin [akibeo/kirby-altcha](https://github.com/wdebusschere/kirby-altcha) with its `secret` (on single-language sites also `akibeo.altcha.language` for the widget's language). `false`: no captcha, only honeypot, honeytime and spam words. If the chosen captcha's package (or the ALTCHA secret) is missing, every message is refused with an error, so the form never runs unprotected |

The option `alwaysIncludeAssets` determines whether the `uniform-contact/js` and `uniform-contact/css` snippets are
always printing the assets or only if the block is present on the page.
Determining the presence of the block is a little expensive logic and may
want to be avoided, depending on the setup.

For the honeytime encryption key: You can generate one with the command `head -c 32 /dev/urandom | base64` and then
append a base64: prefix.
See also https://kirby-uniform.readthedocs.io/en/latest/guards/honeytime/

### Email escaping

The default email templates in this plugin are plain-text templates. For that reason, `emailEscapeHtml` defaults to
`false`: submitted values arrive as readable plain text instead of HTML entities like `&lt;` and `&amp;`.

If you replace the email templates with HTML templates or render submitted values as HTML, set
`emailEscapeHtml` to `true` and escape any custom template output explicitly.

And optional additional configuration for the included plugins. For example:

```php
    'simple-captcha' => [ // https://codeberg.org/refbw/uniform-simple-captcha
        'distort' => false,
        'interpolate' => false,
        'applyEffects' => false,
        'applyNoise' => false,
        'applyPostEffects' => false,
        'applyScatterEffect' => false,
        'textColor' => '#57a514',
        'bgColor' => '#fff',
        'width' => 200,
        'height' => 50,
    ],
    'tearoom1.uniform-spam-words' => [
        'spamThreshold' => 8,
        'spamWords' => [
            10 => ['my important spam word'],
        ],
    ]
```

## Styling

In case you are using the default stylesheet, you can adjust the styling.
It uses the following css variables that can be overwritten in your own stylesheet.

```css
--cf-color-success
--cf-color-warning
--cf-color-error
--cf-color-accent
--cf-color-background
--cf-color-spinner
--cf-border-radius
--cf-gap
--cf-padding
```

Also see the [css](/assets/css/uniform-contact.css) file for the default styling.

You can use the 'basic' theme for a basic styling if you do not have your own form styling.

## Support

Uniform Contact Block is free and MIT licensed, and it stays that way. If it saves you time, you can help keep it maintained. Paying is voluntary and any amount is welcome.

Agencies and companies that need an invoice can get a Supporter License. You choose the price and whether it covers one project or your whole company. Stripe handles the sale as merchant of record, so you get a proper invoice with VAT. The license adds no features and no priority support.

[Support this plugin](https://www.tearoom.one/en/kirby-plugins/support)

## License

This plugin is licensed under the [MIT License](LICENSE)

## Credits

- Developed by Mathis Koblin

## Screenshots

Screenshots use sample content at 1408 × 902 pixels. Panel views are cropped to the content area. The main image uses the light theme.

| View | Light | Dark |
| --- | --- | --- |
| Overview | [Light](screenshot.jpg) | [Dark](screenshot-dark.jpg) |
| Panel block settings | [Light](docs/screenshots/panel-block.jpg) | [Dark](docs/screenshots/panel-block-dark.jpg) |

The contact form previews use the neutral T-Room styling.
