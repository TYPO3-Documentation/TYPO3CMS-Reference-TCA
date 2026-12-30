<?php

use MyVendor\MyExtension\Backend\ItemTree\LeafNodesTreeProcessor;

defined('TYPO3') or die();

// A booth is in a hall, not in the whole venue
$GLOBALS['TCA']['tx_myextension_sponsor']['columns']['booth_hall']['config']['treeProcessors'] = [
  100 => [
    'class' => LeafNodesTreeProcessor::class,
  ],
];
