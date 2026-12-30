<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTCAcolumns('tx_myextension_sponsor', [
  'contribution' => [
    'label' => 'my_extension.db:sponsor.contribution',
    'config' => [
      'type' => 'number',
      // An amount in euros and cents
      'scale' => 2,
      'range' => [
        'lower' => 0,
      ],
    ],
  ],
]);
ExtensionManagementUtility::addToAllTCAtypes(
  'tx_myextension_sponsor',
  'contribution',
  '',
  'after:tier',
);
