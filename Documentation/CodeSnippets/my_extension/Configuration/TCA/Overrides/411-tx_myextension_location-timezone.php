<?php

use MyVendor\MyExtension\Backend\ItemTree\TimezoneTreeProvider;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTCAcolumns('tx_myextension_location', [
  'timezone' => [
    'label' => 'my_extension.db:location.timezone',
    'config' => [
      'type' => 'select',
      'renderType' => 'selectTree',
      'treeProvider' => TimezoneTreeProvider::class,
      'size' => 10,
      'maxitems' => 1,
      'treeConfig' => [
        'appearance' => [
          'showHeader' => true,
        ],
      ],
    ],
  ],
]);
ExtensionManagementUtility::addToAllTCAtypes(
  'tx_myextension_location',
  'timezone',
  '',
  'after:country',
);
