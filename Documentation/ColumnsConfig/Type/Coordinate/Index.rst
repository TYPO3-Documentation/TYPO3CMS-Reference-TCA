:navigation-title: Coordinate

..  include:: /Includes.rst.txt
..  _columns-coordinate:

===================
Coordinate TCA type
===================

..  versionadded:: 15.0
    :changelog: feature-111177-1752019200

The TCA type `coordinate` stores a geographic position in a single field. The
backend form shows one input field for the latitude and one for the longitude.

The latitude must be between `-90` and `90`, the longitude between `-180` and
`180`. The :php-short:`\TYPO3\CMS\Core\DataHandling\DataHandler` does not save
an invalid value. The field then keeps its stored value.

..  contents:: Table of contents:
    :local:
    :depth: 1

..  _columns-coordinate-example:

Example: The position of a hotel
================================

..  figure:: /Images/Conference/CoordinateHotel.png
    :alt: The input fields for the latitude and longitude of a hotel
    :class: with-shadow

    The position of a hotel

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/965-tx_myextension_hotel-position.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/965-tx_myextension_hotel-position.php
    :emphasize-lines: 11-13

..  _columns-coordinate-storage:

Coordinates are stored as JSON in the database
==============================================

TYPO3 creates the
`database column <https://docs.typo3.org/permalink/t3tca:database-columns>`_
automatically. The column contains JSON with the keys `lat` and `lng`:

..  code-block:: json

    {"lat": 47.56317, "lng": 7.60083}

If the field is empty, the column contains :sql:`NULL`.

In a FlexForm, the value is the same JSON as a string. If the field is empty,
the value is an empty string.

..  _columns-coordinate-object:

Coordinates are returned as an object in PHP
============================================

The Record API and Extbase return the value as a
:php-short:`\TYPO3\CMS\Core\Coordinate\Coordinate` object. If the field is
empty, they return :php:`null`.

..  _columns-coordinate-properties:

Properties of the TCA column type `coordinate`
==============================================

..  confval-menu::
    :name: coordinate
    :display: table
    :type:
    :Scope:

    ..  include:: _Properties/_*.rst.txt
        :show-buttons:
