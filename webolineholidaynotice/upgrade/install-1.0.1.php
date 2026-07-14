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
