<?php

declare(strict_types=1);

/**
 * m4p_jsonld
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * The description of the organization keeps one value per language: the stored value becomes the value of every language.
 */
function upgrade_module_2_2_0($module): bool
{
    $names = ['"M4P_JSONLD_ORG_DESCRIPTION"'];

    $db = Db::getInstance();
    $rows = $db->executeS(
        'SELECT c.`id_configuration`, c.`value` FROM `' . _DB_PREFIX_ . 'configuration` c'
        . ' WHERE c.`name` IN (' . implode(',', $names) . ')'
        . ' AND NOT EXISTS (SELECT 1 FROM `' . _DB_PREFIX_ . 'configuration_lang` cl WHERE cl.`id_configuration` = c.`id_configuration`)'
    );

    foreach ($rows ?: [] as $row) {
        foreach (Language::getIDs(false) as $idLang) {
            $db->insert('configuration_lang', [
                'id_configuration' => (int) $row['id_configuration'],
                'id_lang' => (int) $idLang,
                'value' => pSQL((string) $row['value'], true),
                'date_upd' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    return true;
}
