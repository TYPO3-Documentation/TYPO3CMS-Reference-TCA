..  include:: /Includes.rst.txt
..  _columns-select-rendertype-selecttree:

==========
selectTree
==========

The `selectTree` render type is used to display hierarchical data in a
tree structure.

The :ref:`according database field <t3coreapi:auto-generated-db-structure>`
is generated automatically.

A field with the `selectTree` render type allows you to represent data in
a hierarchical manner, similar to a tree. It is typically used when working
with database tables that have a hierarchical structure.

If the nodes of the tree are records, the properties
:ref:`treeConfig <columns-select-properties-treeconfig>` and
:ref:`foreign_table <columns-select-properties-foreign-table>` are mandatory.
You can also use :ref:`items <columns-select-properties-items>` or
:ref:`itemsProcFunc <tca-property-itemsprocfunc>` to add values. These
properties are not sufficient on their own.

If the nodes are not records, use a
`tree provider <https://docs.typo3.org/permalink/t3tca:tca-property-item-trees-provider>`_.
It needs neither `treeConfig` nor `foreign_table`.

The title of the table is the top-level node of a tree of records. If you set
one record in :confval:`startingPoints <select-treeConfig-startingPoints>`, this
record is the top-level node.

Regarding joining several tables, the `selectTree` render type can handle multiple
tables through the configuration options.

..  contents:: Table of contents:
    :local:
    :depth: 1

..  _tca-example-select-tree-1:

Example: A happy little tree!
=============================

..  figure:: /Images/Conference/SelectTree.png
    :alt: The location a hall is part of
    :class: with-shadow

    The location a hall is part of

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/403-tx_myextension_location-parent.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/403-tx_myextension_location-parent.php


..  _columns-select-selecttree-properties:

Properties of the TCA column type `select` with renderType `selectTree`
=======================================================================

..  confval-menu::
    :name: selectTree
    :display: table
    :type:
    :Scope:

    ..  include:: _Properties/_*.rst.txt
        :show-buttons:
