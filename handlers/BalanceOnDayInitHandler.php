<?php

/*
 *  LMS version 1.11-git
 *
 *  Copyright (C) 2001-2025 LMS Developers
 *
 *  Please, see the doc/AUTHORS for more information about authors!
 *
 *  This program is free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License Version 2 as
 *  published by the Free Software Foundation.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program; if not, write to the Free Software
 *  Foundation, Inc., 59 Temple Place - Suite 330, Boston, MA 02111-1307,
 *  USA.
 *
 *  $Id$
 */

/**
 * BalanceOnDayInitHandler
 *
 * Handler inicjalizacji pluginu LMSBalanceOnDay
 *
 * @author PRO-Admin Puchala Krzysztof
 */
class BalanceOnDayInitHandler
{
    /**
     * Dodaje katalog modules pluginu do ścieżki wyszukiwania modułów
     *
     * @param array $hook_data Hook data
     * @return array Hook data
     */
    public function modulesDirInit(array $hook_data = array())
    {
        $plugin_modules = PLUGINS_DIR . DIRECTORY_SEPARATOR .
            LMSBalanceOnDay::PLUGIN_DIRECTORY_NAME . DIRECTORY_SEPARATOR . 'modules';
        array_unshift($hook_data, $plugin_modules);
        return $hook_data;
    }

    /**
     * Dodaje katalog templates pluginu do Smarty
     *
     * @param Smarty $hook_data Hook data
     * @return \Smarty Hook data
     */
    public function smartyInit(Smarty $hook_data)
    {
        $template_dirs = $hook_data->getTemplateDir();
        $plugin_templates = PLUGINS_DIR . DIRECTORY_SEPARATOR .
            LMSBalanceOnDay::PLUGIN_DIRECTORY_NAME . DIRECTORY_SEPARATOR . 'templates';
        array_unshift($template_dirs, $plugin_templates);
        $hook_data->setTemplateDir($template_dirs);
        return $hook_data;
    }

    /**
     * Dodaje pozycję menu
     *
     * @param array $hook_data Hook data
     * @return array Hook data
     */
    public function menuInit(array $hook_data = array())
    {
        $menu_balance_on_day = array(
            'balanceonday' => array(
                'name' => trans('Balance On Day'),
                'css' => 'lms-ui-icon-calendar',
                'link' => '?m=balanceonday',
                'tip' => trans('Generate customer balance report for a selected date'),
                'prio' => 55,
            ),
        );

        if (isset($hook_data['finances']['submenu'])) {
            $hook_data['finances']['submenu'] = array_merge(
                $hook_data['finances']['submenu'],
                $menu_balance_on_day
            );
        }

        return $hook_data;
    }

    /**
     * Dodaje uprawnienia dostępu
     */
    public function accessTableInit()
    {
        $access = AccessRights::getInstance();

        if (DBVERSION >= '2020060900') {
            $permission = new Permission(
                'balance_on_day',
                trans('Access to balance on day reports'),
                '^balanceonday.*$',
                null,
                array(
                    'balanceonday' => Permission::MENU_ALL
                )
            );
        } else {
            $permission = new Permission(
                'balance_on_day',
                trans('Access to balance on day reports'),
                '^balanceonday.*$'
            );
        }

        $access->insertPermission($permission, AccessRights::FIRST_FORBIDDEN_PERMISSION);
    }
}
