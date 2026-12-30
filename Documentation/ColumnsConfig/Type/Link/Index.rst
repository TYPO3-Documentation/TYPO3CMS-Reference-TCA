..  include:: /Includes.rst.txt

..  _columns-input-rendertype-inputlink:
..  _columns-link:

====
Link
====

..  versionadded:: 13.0
    When using the `link` type, TYPO3 takes care of
    :ref:`generating the according database field <t3coreapi:auto-generated-db-structure>`.
    A developer does not need to define this field in an extension's
    :file:`ext_tables.sql` file.

The TCA type `link` should be used to input values representing typolinks.

The :ref:`according database field <t3coreapi:auto-generated-db-structure>`
is generated automatically.

..  contents:: Table of contents:
    :local:
    :depth: 1

..  _columns-link-example:

Example: A basic link field
===========================

..  figure:: /Images/Conference/LinkTickets.png
    :alt: The link to the tickets of a conference
    :class: with-shadow

    The link to the tickets of a conference

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/118-tx_myextension_conference-ticket_link.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/118-tx_myextension_conference-ticket_link.php
    :emphasize-lines: 18

..  _columns-link-properties:

Properties of the TCA column type `link`
========================================

..  confval-menu::
    :name: link
    :display: table
    :type:
    :Scope:

    ..  include:: _Properties/_*.rst.txt
        :show-buttons:

..  note::

    The softref definition :php:`softref=typolink` is automatically applied
    to all TCA type `link` columns.

..  _columns-link-create-url:

Create an URL
=============

To create a URL from such a link field in a Fluid template, use the
:html:`<f:link.typolink>` or :html:`<f:uri.typolink>` view helper.

In PHP code, inject
:php-short:`\TYPO3\CMS\Core\LinkHandling\LinkFactoryInterface`. Its method
`createUrl()` needs the value of the field and the current request. It returns
the URL, or an empty string if TYPO3 cannot create the link:

..  literalinclude:: /CodeSnippets/my_extension/Classes/Frontend/TicketUriBuilder.php
    :caption: EXT:my_extension/Classes/Frontend/TicketUriBuilder.php

If you also need other parts of the link, such as the target or the title, call
`createLink()`. It returns a
:php-short:`\TYPO3\CMS\Core\LinkHandling\LinkResultInterface`. If TYPO3 cannot
create the link, it throws an
:php-short:`\TYPO3\CMS\Core\LinkHandling\Exception\UnableToLinkException`.

..  versionadded:: 15.0
    :changelog: feature-111928-1797514172
