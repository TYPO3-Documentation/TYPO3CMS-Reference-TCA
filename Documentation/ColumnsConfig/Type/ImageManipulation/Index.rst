..  include:: /Includes.rst.txt
..  _columns-imagemanipulation:
..  _columns-imagemanipulation-introduction:

==================
Image manipulation
==================

..  versionadded:: 13.0
    When using the `imageManipulation` type, TYPO3 takes care of
    :ref:`generating the according database field <t3coreapi:auto-generated-db-structure>`.
    A developer does not need to define this field in an extension's
    :file:`ext_tables.sql` file.

The type "imageManipulation" generates a button showing an image cropper in the backend for image files.
It is typically only used in FAL relations. The crop information is stored as an JSON array into the field.

The :ref:`according database field <t3coreapi:auto-generated-db-structure>`
is generated automatically.

..  contents:: Table of contents:
    :local:
    :depth: 2

..  _columns-imagemanipulation-examples:

Example: A basic image manipulation field
=========================================

The file references of the core have a field of type `imageManipulation`.
Every image in a field of type `file <https://docs.typo3.org/permalink/t3tca:columns-file>`_ shows it, for
example the photo of a speaker:

..  figure:: /Images/Conference/ImageManipulationButton.png
    :alt: The button that opens the image editor for the photo of a speaker
    :class: with-shadow

    The button that opens the image editor for the photo of a speaker

..  code-block:: php
    :caption: EXT:core/Configuration/TCA/sys_file_reference.php (excerpt)

    'crop' => [
        'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_tca.xlf:sys_file_reference.crop',
        'config' => [
            'type' => 'imageManipulation',
        ],
    ],

..  _columns-imagemanipulation-properties:

Properties of the TCA column type `imageManipulation`
=====================================================

..  confval-menu::
    :name: imageManipulation
    :display: table
    :type:
    :Scope:

    ..  include:: _Properties/_*.rst.txt
        :show-buttons:

..  _columns-imagemanipulation-crop-variant:

Image manipulation: Crop variants
=================================

If no :confval:`imageManipulation-cropVariants` are configured, the following
default configuration is used:

..  code-block:: php
    :caption: Default crop variants from EXT:core/Classes/Imaging/ImageManipulation/CropVariantsNormalizer.php

    'cropVariants' => [
      'default' => [
        'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.crop_variant.default',
        'allowedAspectRatios' => [
          '16:9' => [
            'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.ratio.16_9',
            'value' => 16 / 9,
          ],
          '3:2' => [
            'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.ratio.3_2',
            'value' => 3 / 2,
          ],
          '4:3' => [
            'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.ratio.4_3',
            'value' => 4 / 3,
          ],
          '1:1' => [
            'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.ratio.1_1',
            'value' => 1.0,
          ],
          'NaN' => [
            'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.ratio.free',
            'value' => 0.0,
          ],
        ],
        'excludeFromSync' => false,
        'selectedRatio' => 'NaN',
        'cropArea' => [
          'x' => 0.0,
          'y' => 0.0,
          'width' => 1.0,
          'height' => 1.0,
        ],
      ],
    ],

..  _columns-imagemanipulation-crop-variants-multiple:

Define multiple crop variants
-----------------------------

It is possible to define multiple crop variants. The array key is used as identifier for the ratio and the label
is specified with the "title" and the actual (floating point) ratio with the "value" key. The value **must** be of
PHP type float, not only a string.

The impressions of a conference can be cropped for the desktop, for
tablets, and for mobile devices:

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/155-tx_myextension_conference-media.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/155-tx_myextension_conference-media.php
    :emphasize-lines: 26-27, 40, 53

..  _columns-imagemanipulation-crop-variants-exclude-from-sync:

Exclude a crop variant from synchronized cropping
-------------------------------------------------

..  versionadded:: 14.2
    :changelog: feature-105742-1755084132

If all crop variants have the same configuration apart from their title,
the image editor shows the checkbox
:guilabel:`Apply changes to all crop variants`. While an editor keeps it
checked, each change of the crop applies to all of these crop variants.

Set `excludeFromSync` to `true` to leave a crop variant out. The image
editor then compares only the other crop variants. While the checkbox is
checked, the image editor disables the excluded crop variant. Editors crop
it on its own, with the checkbox unchecked.

The desktop and tablet variants of the impressions have the same aspect
ratios. The mobile variant has an aspect ratio of its own, and
`excludeFromSync` leaves it out:

..  figure:: /Images/Conference/ImageManipulationSync.png
    :alt: The image editor of a photo of two pilgrims with the unchecked checkbox "Apply changes to all crop variants" above the crop variants "Desktop" with the aspect ratio 16:9, "Tablet", and "Mobile"
    :class: with-shadow

    The image editor offers to crop the desktop and tablet variants together

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/155-tx_myextension_conference-media.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/155-tx_myextension_conference-media.php
    :emphasize-lines: 27, 40, 55-57

..  _columns-imagemanipulation-crop-variants-initial:

Define initial crop area
------------------------

It is also possible to define an initial crop area. If no initial crop area is defined, the default selected
crop area will cover the complete image. Crop areas are defined relatively with floating point numbers. The x and y
coordinates and width and height must be specified for that. The below example has an initial crop area in the size
the previous image cropper provided by default.

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/155-tx_myextension_conference-media.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/155-tx_myextension_conference-media.php
    :emphasize-lines: 64-70

When an editor adds an image to a record, the backend form stores the initial
crop area in the file reference. The form fits the area to the selected aspect
ratio of the crop variant and centers it.

Code can also
`create file references <https://docs.typo3.org/permalink/t3coreapi:fal-using-fal-examples-file-folder-create-reference>`_
without the backend form. To store the same crop area, use the value that
:php-short:`\TYPO3\CMS\Core\Imaging\ImageManipulation\FileReferenceCropResolver->createInitialCropValue()`
returns. The method ignores crop variants from page TSconfig.

..  versionadded:: 15.0
    :changelog: feature-108598-1796810413

    TYPO3 provides the service
    :php-short:`\TYPO3\CMS\Core\Imaging\ImageManipulation\FileReferenceCropResolver`.

..  _columns-imagemanipulation-crop-variants-focusarea:

Add a focus area
----------------

Users can also select a focus area, when configured. The focus area is always **inside** the crop area and marks the
area in the image which must be visible for the image to transport its meaning. The selected area is persisted to
the database but will have no effect on image processing. The data points are however made available as data
attribute when using the `<f:image />` view helper.

The below example adds a focus area to the photo of a speaker, which is
initially one third of the size of the image and centered.

..  figure:: /Images/Conference/ImageManipulationEditor.png
    :alt: The image editor with the square crop and the focus area of the photo of a speaker
    :class: with-shadow

    The image editor with the square crop and the focus area of the photo of a speaker

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/320-tx_myextension_speaker-photo.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/320-tx_myextension_speaker-photo.php
    :emphasize-lines: 28-34

..  _columns-imagemanipulation-crop-variants-coverareas:

Define cover areas
------------------

Very often images are used in a context, where they are overlaid with other DOM elements, like a headline. To give
editors a hint which area of the image is affected, when selecting a crop area, it is possible to define multiple
so called cover areas. These areas are shown inside the crop area. The focus area cannot intersect with any of
the cover areas.

The name of a location is shown on top of the lower part of its image:

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/401-tx_myextension_location-image.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/401-tx_myextension_location-image.php
    :emphasize-lines: 16-23

The above configuration examples override the crop variants for one field of
type `file` with `overrideChildTca <https://docs.typo3.org/permalink/t3tca:confval-inline-overridechildtca>`_.

..  _columns-imagemanipulation-crop-variants-content-element:

Configuration per content element
---------------------------------

It is however also possible to provide a configuration per content element, e.g. for tt_content images:

..  literalinclude:: /CodeSnippets/my_sitepackage/Configuration/TCA/Overrides/tt_content.php
    :caption: EXT:my_sitepackage/Configuration/TCA/Overrides/tt_content.php (excerpt)
    :lines: 1-4,15-31

..  _columns-imagemanipulation-crop-variants-specific-content-element:

Define a cropping configuration for a specific content element
--------------------------------------------------------------

It is also possible to set the cropping configuration only for a specific content element type:

..  literalinclude:: /CodeSnippets/my_sitepackage/Configuration/TCA/Overrides/tt_content.php
    :caption: EXT:my_sitepackage/Configuration/TCA/Overrides/tt_content.php (excerpt)
    :lines: 1-4,33-51

..  _columns-imagemanipulation-crop-variants-disable:

Disable a crop variant
----------------------

Please note, that while the array for ``overrideChildTca`` is merged with the child TCA, the crop variants replace those
defined in the child TCA (most likely sys_file_reference), as long as the default configuration is in use.
If however the crop variants have already been overriden in the child TCA, the crop variants are merged.

Because you cannot remove crop variants easily, it is possible to disable them for certain field types by setting the
array key for a crop variant ``disabled`` to the value ``true``

..  _columns-imagemanipulation-crop-variants-allowedaspectratios:

Disable an aspect ratio
-----------------------

Not only cropVariants but also aspect ratios can be disabled by adding a ``disabled`` key to the array.

..  literalinclude:: /CodeSnippets/my_sitepackage/Configuration/TCA/Overrides/tx_myextension_conference.php
    :caption: EXT:my_sitepackage/Configuration/TCA/Overrides/tx_myextension_conference.php (excerpt)
    :lines: 1-4,10-17

..  _columns-imagemanipulation-crop-variants-viewhelper:

Crop variants in ViewHelpers
----------------------------

To render crop variants, the variants can be specified as argument to the image ViewHelpers:

..  code-block:: html

    <f:image image="{data.image}" cropVariant="mobile" width="800" />
