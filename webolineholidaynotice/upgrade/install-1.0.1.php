<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param WebolineHolidayNotice $module
 */
function upgrade_module_1_0_1($module): bool
{
    // Niveau 1 : upgrade historique qui ajoute les hooks de repli de la version 1.0.1.
    // Niveau 2 : conserve pour les boutiques qui monteraient depuis la version initiale.
    foreach (['displayNavFullWidth', 'displayBanner', 'displayTop', 'displayHeader'] as $hookName) {
        if (method_exists($module, 'isRegisteredInHook') && $module->isRegisteredInHook($hookName)) {
            continue;
        }

        if (!$module->registerHook($hookName)) {
            return false;
        }
    }

    return true;
}
