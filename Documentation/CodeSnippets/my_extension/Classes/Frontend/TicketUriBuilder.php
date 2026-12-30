<?php

declare(strict_types=1);

namespace MyVendor\MyExtension\Frontend;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\LinkHandling\LinkFactoryInterface;

/**
 * Creates the URL of the ticket link of a conference: a page of the site or
 * the shop of a ticket provider
 */
final readonly class TicketUriBuilder
{
  public function __construct(
    private LinkFactoryInterface $linkFactory,
  ) {}

  /**
   * @param array<string, mixed> $conference
   */
  public function getUri(array $conference, ServerRequestInterface $request): string
  {
    return $this->linkFactory->createUrl(
      ['parameter' => (string)($conference['ticket_link'] ?? '')],
      $request,
    );
  }
}
