<?php

namespace TearoomOne\UniformContactBlock;

class UniformContactUtils
{
    /**
     * The chosen captcha: 'image', 'altcha' or null when off
     */
    public static function captcha(): ?string
    {
        $captcha = option('tearoom1.uniform-contact-block.captcha', 'image');

        return $captcha === false || $captcha === null || $captcha === '' ? null : (string)$captcha;
    }

    /**
     * What is wrong with the captcha setup, so a form never runs unprotected
     */
    public static function captchaProblem(): ?string
    {
        return match (self::captcha()) {
            null, 'image' => null,
            'altcha' => self::altchaProblem(),
            default => 'captcha must be "image", "altcha" or false, not "' . self::captcha() . '"',
        };
    }

    /**
     * akibeo/kirby-altcha must be installed and have a secret of 32 characters or more
     */
    protected static function altchaProblem(): ?string
    {
        if (class_exists(\Akibeo\Altcha\Altcha::class) === false) {
            return 'captcha "altcha" needs the plugin akibeo/kirby-altcha: composer require akibeo/kirby-altcha';
        }

        $secret = \Akibeo\Altcha\Altcha::instance()->option('secret', '');

        return strlen(trim(is_string($secret) ? $secret : '')) < 32
            ? 'captcha "altcha" needs a secret of at least 32 characters in the option akibeo.altcha.secret'
            : null;
    }

    static function printAsset($page, $assetType): void
    {
        if (!option('tearoom1.uniform-contact-block.enabled', true)) {
            return;
        }
        if (option('tearoom1.uniform-contact-block.alwaysIncludeAssets', true)) {
            self::printAssetString($assetType);
            return;
        }
        // otherwise check if there is a uniform contact block present on the page
        $fieldsToCheck = array_keys(array_filter($page->blueprint()->fields(),
            fn($item) => in_array($item['type'], ['blocks', 'layout'])));
        foreach ($fieldsToCheck as $fieldName) {
            if ($page->{$fieldName}()->toBlocks()->hasType('uniform-contact')) {
                self::printAssetString($assetType);
                break;
            }
        }
    }

    /**
     * @param $assetType
     * @return void
     */
    private static function printAssetString($assetType): void
    {
        if ($assetType === 'css') {
            echo css(['media/plugins/tearoom1/uniform-contact-block/css/uniform-contact.css']);
        } elseif ($assetType === 'js') {
            echo js(['media/plugins/tearoom1/uniform-contact-block/js/uniform-contact.js']);
        }
    }
}
