<?php

use MyVendor\MyExtension\Evaluation\HashtagEvaluation;

defined('TYPO3') or die();

// Register the class to be available in 'eval' of TCA
$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['tce']['formevals']
  [HashtagEvaluation::class] = '';
