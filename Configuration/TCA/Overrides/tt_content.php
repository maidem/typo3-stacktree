<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

$ctype = ExtensionUtility::registerPlugin('Stacktree', 'Tree', 'LLL:EXT:maidem_stacktree/Resources/Private/Language/locallang_db.xlf:plugin.title', 'module-stacktree', 'plugins');
// the record folder is picked via the plugin's "Starting point"
ExtensionManagementUtility::addToAllTCAtypes('tt_content', 'pages', $ctype, 'after:header');
