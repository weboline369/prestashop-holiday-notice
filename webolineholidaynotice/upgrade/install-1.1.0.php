<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param WebolineHolidayNotice $module
 */
function upgrade_module_1_1_0($module): bool
{
    // Niveau 1 : enregistre les hooks necessaires apres mise a jour vers 1.1.0.
    // Niveau 2 : le test isRegisteredInHook evite d'echouer si un hook etait deja present.
    foreach (['displayNavFullWidth', 'displayBanner', 'displayTop', 'displayFooter', 'displayHeader'] as $hookName) {
        if (method_exists($module, 'isRegisteredInHook') && $module->isRegisteredInHook($hookName)) {
            continue;
        }

        if (!$module->registerHook($hookName)) {
            return false;
        }
    }

    return true;
}
