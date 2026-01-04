<?php

/*
 * LMS version 1.11-git
 *
 *  (C) Copyright 2001-2025 LMS Developers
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

/* Plugin: LMSBalanceOnDay
 * Module: balanceonday.php
 *
 * Generowanie raportów sald klientów na wybrany dzień
 */

$layout['pagetitle'] = trans('Balance On Day');

if (function_exists('setlocale')) {
    setlocale(LC_TIME, 'pl_PL.UTF-8', 'pl_PL', 'polish');
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

if ($action == 'generate') {
    $balancedate = $_POST['balancedate'];
    $balance_filter = isset($_POST['balance_filter']) ? $_POST['balance_filter'] : 'nonzero';

    $errors = array();

    if (empty($balancedate)) {
        $errors[] = trans('Date is required');
    }

    if (empty($errors)) {
        list($year, $month, $day) = explode('/', $balancedate);
        $timestamp = mktime(23, 59, 59, $month, $day, $year);

        $customers = $DB->GetAll('SELECT id, ' . $DB->Concat('COALESCE(lastname, name)', "' '", 'COALESCE(name, lastname)') . ' AS customername,
            address, city, zip, ten
            FROM customeraddressview
            WHERE deleted = 0
            ORDER BY lastname, name');

        $balances = array();
        $total_balance = 0;
        $positive_count = 0;
        $negative_count = 0;
        $zero_count = 0;

        foreach ($customers as $customer) {
            $balance = $LMS->GetCustomerBalance($customer['id'], $timestamp);
            $add_customer = false;

            if ($balance > 0) {
                $positive_count++;
                if ($balance_filter == 'all' || $balance_filter == 'nonzero' || $balance_filter == 'positive') {
                    $add_customer = true;
                }
            } elseif ($balance < 0) {
                $negative_count++;
                if ($balance_filter == 'all' || $balance_filter == 'nonzero' || $balance_filter == 'negative') {
                    $add_customer = true;
                }
            } else {
                $zero_count++;
                if ($balance_filter == 'all' || $balance_filter == 'zero') {
                    $add_customer = true;
                }
            }

            if ($add_customer) {
                $customer['balance'] = $balance;
                $balances[] = $customer;
                $total_balance += $balance;
            }
        }

        $SMARTY->assign('balances', $balances);
        $SMARTY->assign('balancedate', $balancedate);
        $SMARTY->assign('balancedate_formatted', date('Y-m-d', $timestamp));
        $SMARTY->assign('timestamp', $timestamp);
        $SMARTY->assign('total_balance', $total_balance);
        $SMARTY->assign('positive_count', $positive_count);
        $SMARTY->assign('negative_count', $negative_count);
        $SMARTY->assign('zero_count', $zero_count);
        $SMARTY->assign('total_count', count($balances));
        $SMARTY->assign('balance_filter', $balance_filter);
    } else {
        $SMARTY->assign('error', $errors);
    }

    $SMARTY->assign('balancedate', $balancedate);
} elseif ($action == 'export') {
    $balancedate = $_POST['balancedate'];
    $balance_filter = isset($_POST['balance_filter']) ? $_POST['balance_filter'] : 'nonzero';

    if (!empty($balancedate)) {
        list($year, $month, $day) = explode('/', $balancedate);
        $timestamp = mktime(23, 59, 59, $month, $day, $year);

        $customers = $DB->GetAll('SELECT id, ' . $DB->Concat('COALESCE(lastname, name)', "' '", 'COALESCE(name, lastname)') . ' AS customername,
            address, city, zip, ten
            FROM customeraddressview
            WHERE deleted = 0
            ORDER BY lastname, name');

        $balances = array();
        $total_balance = 0;
        $positive_count = 0;
        $negative_count = 0;
        $zero_count = 0;

        foreach ($customers as $customer) {
            $balance = $LMS->GetCustomerBalance($customer['id'], $timestamp);
            $add_customer = false;

            if ($balance > 0) {
                $positive_count++;
                if ($balance_filter == 'all' || $balance_filter == 'nonzero' || $balance_filter == 'positive') {
                    $add_customer = true;
                }
            } elseif ($balance < 0) {
                $negative_count++;
                if ($balance_filter == 'all' || $balance_filter == 'nonzero' || $balance_filter == 'negative') {
                    $add_customer = true;
                }
            } else {
                $zero_count++;
                if ($balance_filter == 'all' || $balance_filter == 'zero') {
                    $add_customer = true;
                }
            }

            if ($add_customer) {
                $customer['balance'] = $balance;
                $balances[] = $customer;
                $total_balance += $balance;
            }
        }

        $SMARTY->assign('balances', $balances);
        $SMARTY->assign('balancedate_formatted', date('Y-m-d', $timestamp));
        $SMARTY->assign('total_balance', $total_balance);
        $SMARTY->assign('positive_count', $positive_count);
        $SMARTY->assign('negative_count', $negative_count);
        $SMARTY->assign('zero_count', $zero_count);
        $SMARTY->assign('total_count', count($balances));

        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: inline; filename="balances_' . date('Y-m-d', $timestamp) . '.html"');

        $SMARTY->display('file:' . PLUGINS_DIR . '/LMSBalanceOnDay/templates/balanceonday_export.html');
        die();
    }
} else {
    $balancedate = date('Y/m/d');
    $SMARTY->assign('balancedate', $balancedate);
}

$SMARTY->display('file:' . PLUGINS_DIR . '/LMSBalanceOnDay/templates/balanceonday.html');
