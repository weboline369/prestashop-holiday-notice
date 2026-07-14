<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param WebolineHolidayNotice $module
 */
function upgrade_module_1_1_1($module): bool
{
    // Niveau 1 : aucune migration de donnees n'est necessaire en 1.1.1.
    // Niveau 2 : le fichier existe pour que PrestaShop trace proprement la montee de version.
    return true;
}
