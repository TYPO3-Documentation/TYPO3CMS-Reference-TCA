:navigation-title: treeProvider and treeProcessors

..  include:: /Includes.rst.txt
..  _tca-property-item-trees:

==========================================================
treeProvider and treeProcessors: Build and change the tree
==========================================================

..  versionadded:: 15.0
    :changelog: feature-111708-1795606735

Two options change the tree of a field. They work for the type `category` and
for the type `select` with the render type `selectTree`:

`treeProvider`
    A class that creates the nodes of the tree. Use it if the nodes do not come
    from a database table, for example if they come from a remote service.

`treeProcessors`
    Classes that change the nodes of the tree. Use them to remove nodes, to
    change labels, or to prevent the selection of a node.

You can use both options in the same field.

..  _tca-property-item-trees-provider:

Create a tree with a tree provider
==================================

In the following example, editors select the time zone of a location. The
regions are the top-level nodes of the tree:

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/411-tx_myextension_location-timezone.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/411-tx_myextension_location-timezone.php
    :emphasize-lines: 14

The class implements the
:php-short:`\TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeProviderInterface`:

..  literalinclude:: /CodeSnippets/my_extension/Classes/Backend/ItemTree/TimezoneTreeProvider.php
    :caption: EXT:my_extension/Classes/Backend/ItemTree/TimezoneTreeProvider.php

Each :php-short:`\TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeNode` has the
following properties:

`identifier`
    The value that TYPO3 saves if an editor selects the node.

`parentIdentifier`
    The `identifier` of the parent node. If it is empty, the node is a
    top-level node.

`label`
    The text of the node.

`icon`, `overlayIcon`
    The identifiers of the icons.

`selectable`
    Whether editors can select the node. The default is :php:`true`.

..  _tca-property-item-trees-processors:

Change a tree with tree processors
==================================

In the following example, a processor changes the tree of the booth halls.
Editors can only select nodes that have no child nodes:

..  literalinclude:: /CodeSnippets/my_extension/Configuration/TCA/Overrides/716-tx_myextension_sponsor-booth_hall_tree.php
    :caption: EXT:my_extension/Configuration/TCA/Overrides/716-tx_myextension_sponsor-booth_hall_tree.php
    :emphasize-lines: 8-12

TYPO3 calls the processors in the order of their array keys. Each entry has the
following keys:

`class`
    The class name of the processor.

`parameters`
    An optional array. The processor receives it as its third argument.

The class implements the
:php-short:`\TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeProcessorInterface`:

..  literalinclude:: /CodeSnippets/my_extension/Classes/Backend/ItemTree/LeafNodesTreeProcessor.php
    :caption: EXT:my_extension/Classes/Backend/ItemTree/LeafNodesTreeProcessor.php

The class :php-short:`\TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeNodes`
offers methods to change the tree. Each of the following methods returns a new
object:

`filter()`
    Removes nodes. The child nodes of a removed node are removed, too.

`map()`
    Replaces each node with a changed node.

`withRoots()`
    Keeps only the given nodes and all nodes below them. The given nodes become
    top-level nodes.

If the field has no `treeProvider`, the processors receive the nodes of the
`foreign_table`. In this case, `treeConfig` must contain `parentField` or
`childrenField`.

..  _tca-property-item-trees-context:

Information about the field and the record
==========================================

Providers and processors receive an
:php-short:`\TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeContext`. It contains,
for example:

`table`, `field`, `fieldConfiguration`
    The table, the name of the field, and its TCA configuration.

`row`
    The record that the editor edits.

`selectedValues`
    The values that are selected in the field.

`availableRows`
    The records of the `foreign_table`. The array keys are the `uid` values.

`site`
    The site of the record.

Providers and processors are services, so they can use
`dependency injection <https://docs.typo3.org/permalink/t3coreapi:dependencyinjection>`_.
TYPO3 uses the same object for all fields and records. Do not store data of a
field or a record in its properties.

..  _tca-property-item-trees-tree-config:

Options in treeConfig
=====================

TYPO3 applies the starting points and the options in `appearance` after the
provider and the processors. If there are several starting points, each of them
is a top-level node.

TYPO3 ignores `treeConfig.dataProvider` if the field has a tree provider or tree
processors. It also does not dispatch the
`ModifyTreeDataEvent <https://docs.typo3.org/permalink/t3coreapi:modifytreedataevent>`_
for these fields. Use a tree processor instead of an event listener.
