<?php

defined('TYPO3') or die();

// A translated image keeps the crop of the default language,
// unless the editors crop it anew
$GLOBALS['TCA']['sys_file_reference']['columns']['crop']['config']['behaviour']
  ['allowLanguageSynchronization'] = true;
