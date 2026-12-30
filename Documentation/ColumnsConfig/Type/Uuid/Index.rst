..  include:: /Includes.rst.txt

..  _columns-uuid:

====
Uuid
====

The main purpose of the TCA type `uuid` is to simplify the TCA
configuration when working with fields containing a `UUID`_.

TYPO3 creates the
`database column <https://docs.typo3.org/permalink/t3tca:database-columns>`_
automatically. Its type depends on the property
`required <https://docs.typo3.org/permalink/t3tca:confval-uuid-required>`_:

*   If the field is required, which is the default, PostgreSQL uses its native
    type :sql:`UUID`. Other databases use :sql:`CHAR(36)`.
*   If the field is optional, all databases use :sql:`VARCHAR(36)`. An optional
    field can contain an empty string, which the native type rejects.

..  versionchanged:: 14.3.15
    :changelog: important-111104-1797330000

    Before, optional fields had the same column type as required fields. The
    database analyzer suggests changing the columns of optional fields. The
    stored values are kept. If an extension defines the column in its
    :file:`ext_tables.sql`, the column does not change.

..  versionchanged:: 14.0
    :changelog: breaking-103141-1733501374

    Before, all fields used :sql:`VARCHAR(36)`.

..  _UUID: https://en.wikipedia.org/wiki/Universally_unique_identifier

..  contents:: Table of contents:
    :local:
    :depth: 1

..  _columns-uuid-example:

Example
=======

Each speaker has an identifier that does not depend on the database:

..  figure:: /Images/Conference/UuidSpeaker.png
    :alt: The identifier of a speaker
    :class: with-shadow

    The identifier of a speaker

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/335-tx_myextension_speaker-identifier.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/335-tx_myextension_speaker-identifier.php
    :emphasize-lines: 11-13

..  _columns-uuid-properties:

Properties of the TCA column type `uuid`
========================================

..  confval-menu::
    :name: uuid
    :display: table
    :type:
    :Scope:

    ..  include:: _Properties/_*.rst.txt
        :show-buttons:
