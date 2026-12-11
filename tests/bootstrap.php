<?php

declare(strict_types=1);

/**
 * This file is part of the Mailer for AbraFlexi package
 *
 * https://github.com/VitexSoftware/abraflexi-mailer
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

include_once file_exists('../vendor/autoload.php') ? '../vendor/autoload.php' : 'vendor/autoload.php';

echo __DIR__;

if (file_exists(__DIR__.'/../.env')) {
    (new \Ease\Shared())->loadConfig(__DIR__.'/../.env', true);
}

// Without an initialized text domain PHP 8.6 refuses bind_textdomain_codeset()
// with an empty domain name.
\Ease\Locale::singleton('cs_CZ', __DIR__.'/../i18n', 'abraflexi-mailer');
