<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTCAcolumns('tx_myextension_hotel', [
  'position' => [
    'label' => 'my_extension.db:hotel.position',
    'config' => [
      'type' => 'coordinate',
      // About one meter, which is enough to find the entrance
      'scale' => 5,
    ],
  ],
]);
ExtensionManagementUtility::addToAllTCAtypes(
  'tx_myextension_hotel',
  'position',
  '',
  'after:city',
);
