<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to https://devdocs.prestashop.com/ for more information.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param Module $module
 *
 * @return bool
 */
function upgrade_module_3_0_3($module)
{
    $directory = dirname(__DIR__);
    $files = @scandir($directory);
    if ($files === false) {
        PrestaShopLogger::addLog('ps_emailsubscription: unable to scan the module directory for legacy CSV exports.', 3);

        return false;
    }

    $success = true;

    foreach ($files as $file) {
        // An empty suffix is also possible when PS_NEWSLETTER_RAND is missing.
        if (!preg_match('/\Acustomers_export_[0-9]*\.csv\z/', $file)) {
            continue;
        }

        $path = $directory . DIRECTORY_SEPARATOR . $file;
        if (is_link($path) || !is_file($path)) {
            continue;
        }

        if (!@unlink($path)) {
            PrestaShopLogger::addLog('ps_emailsubscription: unable to remove a legacy CSV export.', 3);
            $success = false;
        }
    }

    return $success;
}
