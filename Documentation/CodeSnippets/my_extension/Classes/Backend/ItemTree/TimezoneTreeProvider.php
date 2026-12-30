<?php

declare(strict_types=1);

namespace MyVendor\MyExtension\Backend\ItemTree;

use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeContext;
use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeNode;
use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeNodes;
use TYPO3\CMS\Core\DataHandling\ItemTree\ItemTreeProviderInterface;

/**
 * Offers the time zones of PHP as a tree with the regions as top-level nodes
 */
final readonly class TimezoneTreeProvider implements ItemTreeProviderInterface
{
  public function getNodes(ItemTreeContext $context): ItemTreeNodes
  {
    $nodes = [];
    foreach (\DateTimeZone::listIdentifiers() as $identifier) {
      [$region, $city] = array_pad(explode('/', $identifier, 2), 2, '');
      if ($city === '') {
        continue;
      }
      $nodes[$region] ??= new ItemTreeNode(
        identifier: $region,
        label: $region,
        selectable: false,
      );
      $nodes[] = new ItemTreeNode(
        identifier: $identifier,
        parentIdentifier: $region,
        label: str_replace('_', ' ', $city),
      );
    }
    return ItemTreeNodes::fromIterable($nodes);
  }
}
