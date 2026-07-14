<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param WebolineHolidayNotice $module
 */
function upgrade_module_1_2_0($module): bool
{
    // Niveau 1 : aucune migration de configuration n'est necessaire pour afficher la periode.
    // Niveau 2 : les dates existent deja en base, le template les affiche simplement.
    return true;
}
