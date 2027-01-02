<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTCAcolumns('tx_myextension_talk', [
  'speaker_name' => [
    'label' => 'my_extension.db:talk.speaker_name',
    'config' => [
      'type' => 'input',
      // The field "name" of the record that is selected in the field "speaker"
      'placeholder' => '__row|speaker|name',
      'nullable' => true,
      'default' => null,
      'mode' => 'useOrOverridePlaceholder',
    ],
  ],
]);
ExtensionManagementUtility::addToAllTCAtypes(
  'tx_myextension_talk',
  'speaker_name',
  '',
  'after:speaker',
);
