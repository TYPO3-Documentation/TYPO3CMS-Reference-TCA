..  include:: /Includes.rst.txt

..  _columns-user:

====================
Custom inputs (user)
====================

..  contents:: Table of contents:
    :local:
    :depth: 1

..  _columns-user-introduction:

Introduction
============

There are three columns config types that do similar things, but still have subtle differences between them.
These are the :ref:`none type <columns-none>`, the :ref:`passthrough type <columns-passthrough>` and the
:ref:`user type <columns-user>`.

Characteristics of `user`:

*   A value sent to the DataHandler is just kept as is and put into the database field. Default FormEngine
    however never sends values.
*   Unlike `none`, the type `user` must have a database field.
*   FormEngine only renders a dummy element for type `user` fields by default. It should be combined with a
    custom `renderType`.
*   Type `user` field values are rendered as-is at other places in the backend. They for instance can be selected
    to be displayed in the :guilabel:`Content > Records` module "single table view".
*   Field updates by the DataHandler get logged and the history/undo function will work with such values.

The `user` field can be useful, if:

*   A special rendering and evaluation is needed for a value when editing records via FormEngine.

..  note::
    In previous versions of TYPO3 core, `type='user'` had a property `userFunc` to call an own class
    method of some extension. This has been substituted with a custom element using a `renderType`.
    See example below.


..  _columns-user-examples:

Examples
========

A frontend user can have a name of their own for the badge of a conference.
The field shows a preview of the badge.

The example registers an own node element, a TCA field using it and a class
implementing a rendering. See :ref:`FormEngine docs
<t3coreapi:FormEngine-Rendering-NodeFactory>` for more details on this.

..  rst-class:: bignums

1.  Verify Extension Compatibility with Dependency Injection (DI)

    ..  versionchanged:: 13.0

        Form Elements are now instantiated using
        `Dependency injection <https://docs.typo3.org/permalink/t3coreapi:dependency-injection>`_.
        Therefore, ensure your TYPO3 extension includes a properly
        configured :file:`Configuration/Services.yaml` file.

    Make sure your extension contains a :file:`Configuration/Services.yaml` file with
    the minimal configuration. For the minimal content, see the section about
    `Services.yaml declaring service defaults <https://docs.typo3.org/permalink/t3coreapi:dependency-injection-in-extensions>`_
    in the TYPO3 documentation.

2.  Register the new renderType node element

    Add to :file:`ext_localconf.php`:

    ..  literalinclude:: /CodeSnippets/my_extension/ext_localconf.php
        :caption: EXT:my_extension/ext_localconf.php
        :emphasize-lines: 32-38


3.  Use the renderType in a TCA field definition

    Add the field to the TCA definition, here in an override of the table
    `fe_users`:

    ..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/650-fe_users-tx_myextension_badge_name.php
        :caption: EXT:my_extension/Configuration/TCA/Overrides/650-fe_users-tx_myextension_badge_name.php
        :emphasize-lines: 13-18

4.  Define the database column

    TYPO3 does not create the column of a field of type `user`. Define it
    in the :file:`ext_tables.sql` file:

    ..  literalinclude:: /CodeSnippets/my_extension/ext_tables.sql
        :caption: EXT:my_extension/ext_tables.sql
        :language: sql
        :emphasize-lines: 9-11

5.  Implement the FormElement class

    The `renderType` can be implemented by extending the class
    :php-short:`\TYPO3\CMS\Backend\Form\Element\AbstractFormElement` and
    overriding the function :php:`render()`:

    ..  literalinclude:: /CodeSnippets/my_extension/Classes/Form/Element/BadgeNameElement.php
        :caption: EXT:my_extension/Classes/Form/Element/BadgeNameElement.php

    The label of a custom field does not get rendered automatically
    but must be rendered with :php:`$this->renderLabel($fieldId)` or
    :php:`$this->wrapWithFieldsetAndLegend()`.

    ..  attention::
        The returned data in :php:`$resultArray['html']` will be output in the
        TYPO3 Backend as it is passed. Therefore don't trust user input in
        order to prevent :ref:`cross-site scripting (XSS)
        <t3coreapi:security-xss>`.

    The array :php:`$this->data` consists of the following parts:

    *   The row of the currently edited record in
        :php:`$this->data['databaseRow']`
    *   The configuration from the TCA in
        :php:`$this->data['parameterArray']['fieldConf']['config']`
    *   The name of the input field in
        :php:`$this->data['parameterArray']['itemFormElName']`
    *   The current value of the field in
        :php:`$this->data['parameterArray']['itemFormElValue']`

    In order for the field to work, it is vital, that the corresponding
    HTML input field has a unique :html:`id` attribute, fills the
    attributes :html:`name` and :html:`data-formengine-input-name` with the
    correct name, as provided in the `itemFormElName`.

    ..  note::
        The returned data in :php:`$resultArray['html']` must be valid HTML.
        Invalid HTML (e.g. not closed elements) may result in unexpected
        behaviour in TYPO3 (e.g. new inline elements not saved).

6.  Add JavaScript to the field

    The preview of the badge changes while the editor types. For this, the
    :php:`render()` method above adds a JavaScript module to
    :php:`$resultArray['javaScriptModules']`. TYPO3 loads the module together
    with the field and calls its `initialize()` method:

    ..  literalinclude:: /CodeSnippets/my_extension/Resources/Public/JavaScript/badge-name-element.js
        :caption: EXT:my_extension/Resources/Public/JavaScript/badge-name-element.js

    Make the module available in :file:`Configuration/JavaScriptModules.php`:

    ..  literalinclude:: /CodeSnippets/my_extension/Configuration/JavaScriptModules.php
        :caption: EXT:my_extension/Configuration/JavaScriptModules.php

    ..  versionchanged:: 14.0
        Backend forms load the import maps of all extensions. If your extension
        also supports TYPO3 v13, add the tag `backend.form` to
        :file:`Configuration/JavaScriptModules.php`. See
        `Add JavaScript modules to import map in backend form <https://docs.typo3.org/permalink/t3coreapi:backend-javascript-es6-add-javascript-modules@13.4>`_.

The field would then look like this in the backend:

..  figure:: /Images/Conference/UserBadgeName.png
    :alt: The name on the badge of a frontend user, with a preview of the badge
    :class: with-shadow

    The name on the badge of a frontend user, with a preview of the badge

..  _columns-user-properties-notablewrapping:
..  _columns-user-properties-parameters:
..  _columns-user-properties-userfunc:
..  _columns-user-properties:

Properties of the TCA column type `user`
========================================

..  _columns-user-properties-rendertype:

..  confval:: renderType
    :name: user-renderType
    :TCA path: $GLOBALS['TCA'][$table]['columns'][$field]['config']['renderType']
    :type: integer
    :Scope: Display

    The default renderType simply displays a dummy entry, indicating that a
    custom renderType should be added. Additional render types can be defined
    based on the requirements of the user type field. These render types
    determine how the field is displayed and interacted with in the TYPO3
    backend, allowing for specialized rendering and user interaction. Custom
    render types provide a tailored experience for editing records
    via the FormEngine.
