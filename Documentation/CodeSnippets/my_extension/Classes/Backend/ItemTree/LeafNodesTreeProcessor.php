<?php

declare(strict_types=1);

namespace MyVendor\MyExtension\Backend\ItemTree;

use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeContext;
use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeNode;
use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeNodes;
use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeProcessorInterface;

/**
 * Allows editors to select only nodes without child nodes
 */
final readonly class LeafNodesTreeProcessor implements ItemTreeProcessorInterface
{
  public function processNodes(
    ItemTreeNodes $nodes,
    ItemTreeContext $context,
    array $parameters,
  ): ItemTreeNodes {
    $childrenByParent = $nodes->childrenByParent();
    return $nodes->map(
      static fn(ItemTreeNode $node): ItemTreeNode => new ItemTreeNode(
        identifier: $node->identifier,
        parentIdentifier: $node->parentIdentifier,
        label: $node->label,
        icon: $node->icon,
        overlayIcon: $node->overlayIcon,
        selectable: $node->selectable && !isset($childrenByParent[$node->identifier]),
      ),
    );
  }
}
