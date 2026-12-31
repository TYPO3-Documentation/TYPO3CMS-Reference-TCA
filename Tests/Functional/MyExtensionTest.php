<?php

declare(strict_types=1);

namespace T3docs\ReferenceTca\Tests\Functional;

use Doctrine\DBAL\Types\IntegerType;
use Doctrine\DBAL\Types\StringType;
use MyVendor\MyExtension\Backend\FeedbackCountFormatter;
use MyVendor\MyExtension\Frontend\TicketUriBuilder;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Form\FormDataProvider\TcaSelectTreeItems;
use TYPO3\CMS\Backend\Form\NodeFactory;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Configuration\Tca\TcaFactory;
use TYPO3\CMS\Core\Configuration\Tca\TcaMigration;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\LinkHandling\LinkFactoryInterface;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Schema\TcaSchemaFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Checks that the example extension in Documentation/CodeSnippets/my_extension
 * and the site package in Documentation/CodeSnippets/my_sitepackage install
 * and that their TCA needs no migration, so the examples shown in the manual
 * are valid for the current TYPO3 version.
 */
final class MyExtensionTest extends FunctionalTestCase
{
    private const EXTENSION_PATH = __DIR__ . '/../../Documentation/CodeSnippets/my_extension/';

    protected array $testExtensionsToLoad = [
        'myvendor/my-extension',
        'myvendor/my-sitepackage',
    ];

    #[Test]
    public function databaseTablesAreCreatedFromTca(): void
    {
        $connectionPool = $this->get(ConnectionPool::class);
        foreach ($this->getTableNames() as $tableName) {
            $schemaManager = $connectionPool->getConnectionForTable($tableName)->createSchemaManager();
            self::assertTrue($schemaManager->tablesExist([$tableName]), $tableName . ' was not created');
            $columnNames = array_keys($schemaManager->listTableColumns($tableName));
            foreach (array_keys($GLOBALS['TCA'][$tableName]['columns']) as $fieldName) {
                if (in_array($GLOBALS['TCA'][$tableName]['columns'][$fieldName]['config']['type'], ['none', 'user'], true)) {
                    continue;
                }
                self::assertContains(strtolower($fieldName), array_map(strtolower(...), $columnNames), $tableName . '.' . $fieldName . ' has no column');
            }
        }
    }

    #[Test]
    public function tcaNeedsNoMigration(): void
    {
        $tca = $this->get(TcaFactory::class)->createNotMigrated();
        $messages = $this->get(TcaMigration::class)->migrate($tca)->getMessages();
        self::assertSame([], $messages);
    }

    #[Test]
    public function sitePackageOverridesTheExtension(): void
    {
        $suggestOptions = $GLOBALS['TCA']['tx_myextension_conference']['columns']['related_content']['config']['suggestOptions'];
        // The site package sets single keys, so the option of the extension stays
        self::assertTrue($suggestOptions['default']['searchWholePhrase']);
        // The option of the site package
        self::assertSame('6,7', $suggestOptions['default']['pidList']);
        // The site package also changes a table of the Core
        self::assertSame('', $GLOBALS['TCA']['tt_content']['columns']['header']['l10n_mode']);
        // The site package changes the ctrl section of a table of the extension
        self::assertTrue($GLOBALS['TCA']['tx_myextension_hotel']['ctrl']['security']['ignoreWebMountRestriction']);
        // The site package disables an aspect ratio of the extension and keeps the others
        $desktopRatios = $GLOBALS['TCA']['tx_myextension_conference']['columns']['impressions']['config']['overrideChildTca']['columns']['crop']['config']['cropVariants']['desktop']['allowedAspectRatios'];
        self::assertTrue($desktopRatios['NaN']['disabled']);
        self::assertSame(16 / 9, $desktopRatios['16:9']['value']);
        // The item of the site package follows the item it is placed after
        $audienceItems = $GLOBALS['TCA']['tx_myextension_talk']['columns']['audience']['config']['items'];
        $values = array_column($audienceItems, 'value');
        self::assertSame('agencies', $values[array_search('decision_makers', $values, true) + 1]);
        self::assertSame('business', $audienceItems[array_search('agencies', $values, true)]['group']);
        $languageService = $this->get(LanguageServiceFactory::class)->create('default');
        self::assertSame('Agencies', $languageService->sL('LLL:my_sitepackage.db:talk.audience.agencies'));
        // The site package renames a content element of the extension in the wizard
        $creationOptions = $GLOBALS['TCA']['tt_content']['types']['myextension_conferenceteaser']['creationOptions'];
        self::assertSame('Event teaser', $languageService->sL('LLL:' . $creationOptions['title']));
    }

    #[Test]
    public function feedbackCountIsShownAsText(): void
    {
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->create('default');
        $formatter = new FeedbackCountFormatter();
        self::assertSame('1 attendee', $formatter->format(['value' => 1]));
        self::assertSame('12 attendees', $formatter->format(['value' => '12']));
    }

    #[Test]
    public function workshopsShowTheFeedbackPaletteWithALabelOfTheirOwn(): void
    {
        $types = $GLOBALS['TCA']['tx_myextension_talk']['types'];
        self::assertStringContainsString('--palette--;;feedback', $types['talk']['showitem']);
        self::assertStringContainsString('--palette--;;feedback', $types['keynote']['showitem']);
        self::assertStringContainsString('--palette--;my_extension.db:talk.feedback.workshop;feedback', $types['workshop']['showitem']);
        self::assertStringNotContainsString('--palette--;;feedback', $types['workshop']['showitem']);
    }

    #[Test]
    public function overrideChangesTheDefaultOfTheAutoCreatedColumn(): void
    {
        $column = $GLOBALS['TCA']['tx_myextension_conference']['columns']['hidden'];
        self::assertSame(1, $column['config']['default']);
        // The manual shows the column as the Core creates it, before the override
        require __DIR__ . '/../../Documentation/Ctrl/_CodeSnippets/_AutoCreatedColumns/_autoCreateConference.php';
        $column['config']['default'] = 0;
        self::assertSame($column, $GLOBALS['TCA']['tx_myextension_conference']['columns']['hidden']);
    }

    #[Test]
    public function partnershipTypesHaveNoCreationLinkOfTheirOwn(): void
    {
        foreach ($GLOBALS['TCA']['tx_myextension_partnership']['types'] as $type => $configuration) {
            self::assertFalse($configuration['creationOptions']['enableDirectRecordTypeCreation'], 'type ' . $type);
        }
    }

    #[Test]
    public function pageWizardShowsTheStepOfTheSitePackageAfterTheStepOfTheCore(): void
    {
        $schema = $this->get(TcaSchemaFactory::class)->get('pages')->getSubSchema((string)PageRepository::DOKTYPE_DEFAULT);
        self::assertSame(['setup', 'summary'], array_keys($schema->getWizardSteps()));
        $languageService = $this->get(LanguageServiceFactory::class)->create('default');
        self::assertSame('Summary', $languageService->sL('LLL:my_sitepackage.db:pages.wizard_step.summary'));
    }

    #[Test]
    public function ticketLinkBecomesAUrl(): void
    {
        $request = (new ServerRequest('https://example.org/'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE);
        $ticketUriBuilder = new TicketUriBuilder($this->get(LinkFactoryInterface::class));
        $conference = ['ticket_link' => 'https://tickets.example.org/developer-days-2027'];
        self::assertSame('https://tickets.example.org/developer-days-2027', $ticketUriBuilder->getUri($conference, $request));
        self::assertSame('', $ticketUriBuilder->getUri(['ticket_link' => ''], $request));
        self::assertSame('', $ticketUriBuilder->getUri(['ticket_link' => 't3://page?uid=4711'], $request));
    }

    #[Test]
    public function badgeNameLoadsItsJavaScriptModule(): void
    {
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->create('default');
        $GLOBALS['BE_USER'] = new BackendUserAuthentication();
        $GLOBALS['BE_USER']->user = ['uid' => 1, 'admin' => 1];
        $result = $this->get(NodeFactory::class)->create([
            'renderType' => 'badgeName',
            'tableName' => 'fe_users',
            'fieldName' => 'tx_myextension_badge_name',
            'databaseRow' => ['uid' => 1, 'name' => 'Chris Miller'],
            'parameterArray' => [
                'itemFormElName' => 'data[fe_users][1][tx_myextension_badge_name]',
                'itemFormElValue' => '',
                'fieldConf' => $GLOBALS['TCA']['fe_users']['columns']['tx_myextension_badge_name'],
            ],
        ])->render();
        self::assertStringContainsString('placeholder="Chris Miller"', $result['html']);
        self::assertCount(1, $result['javaScriptModules']);
        $module = $result['javaScriptModules'][0]->getName();
        $imports = (require GeneralUtility::getFileAbsFileName('EXT:my_extension/Configuration/JavaScriptModules.php'))['imports'];
        self::assertFileExists(GeneralUtility::getFileAbsFileName(strtr($module, $imports)));
    }

    #[Test]
    public function commentHoldsOneReply(): void
    {
        $config = $GLOBALS['TCA']['tx_myextension_comment']['columns']['reply']['config'];
        // The Core limits a relationship to one record to one item
        self::assertSame('oneToOne', $config['relationship']);
        self::assertSame(1, $config['maxitems']);
    }

    #[Test]
    public function subtitlesAreALanguageFieldBesidesTheLanguageOfTheRecord(): void
    {
        $schema = $this->get(TcaSchemaFactory::class)->get('tx_myextension_talk');
        self::assertSame('language', $schema->getField('subtitles')->getType());
        // The language of the record stays the field of the Core
        self::assertSame('sys_language_uid', $GLOBALS['TCA']['tx_myextension_talk']['ctrl']['languageField']);
        $columns = $this->get(ConnectionPool::class)->getConnectionForTable('tx_myextension_talk')
            ->createSchemaManager()->listTableColumns('tx_myextension_talk');
        self::assertInstanceOf(IntegerType::class, $columns['subtitles']->getType());
    }

    #[Test]
    public function onlyTheReplyOffersPreparedAnswers(): void
    {
        $columns = $GLOBALS['TCA']['tx_myextension_comment']['columns'];
        self::assertArrayNotHasKey('valuePicker', $columns['content']['config']);
        $items = $columns['reply']['config']['overrideChildTca']['columns']['content']['config']['valuePicker']['items'];
        self::assertSame('Thank you for your feedback.', $items[0]['value']);
    }

    #[Test]
    public function impressionsOfferSynchronizedCroppingForDesktopAndTablet(): void
    {
        $cropVariants = $GLOBALS['TCA']['tx_myextension_conference']['columns']['impressions']['config']['overrideChildTca']['columns']['crop']['config']['cropVariants'];
        // The image editor compares the crop variants without their title,
        // also after the site package disabled an aspect ratio
        unset($cropVariants['desktop']['title'], $cropVariants['tablet']['title']);
        self::assertSame($cropVariants['desktop'], $cropVariants['tablet']);
        self::assertTrue($cropVariants['mobile']['excludeFromSync']);
    }

    #[Test]
    public function timezonesAreATreeWithTheRegionsAsTopLevelNodes(): void
    {
        $columns = $this->get(ConnectionPool::class)->getConnectionForTable('tx_myextension_location')
            ->createSchemaManager()->listTableColumns('tx_myextension_location');
        self::assertInstanceOf(StringType::class, $columns['timezone']->getType());
        $result = $this->compileTree('tx_myextension_location', 'timezone', 'Europe/Zurich');
        // The tree provider keeps the stored value
        self::assertSame(['Europe/Zurich'], $result['databaseRow']['timezone']);
        $items = array_column($result['processedTca']['columns']['timezone']['config']['items'], null, 'identifier');
        self::assertSame(0, $items['Europe']['depth']);
        self::assertFalse($items['Europe']['selectable']);
        self::assertSame(1, $items['Europe/Zurich']['depth']);
        self::assertTrue($items['Europe/Zurich']['selectable']);
        self::assertTrue($items['Europe/Zurich']['checked']);
    }

    #[Test]
    public function boothsAreInAHallAndNotInTheWholeVenue(): void
    {
        $connection = $this->get(ConnectionPool::class)->getConnectionForTable('tx_myextension_location');
        $connection->insert('tx_myextension_location', ['uid' => 1, 'pid' => 0, 'name' => 'Venue']);
        $connection->insert('tx_myextension_location', ['uid' => 2, 'pid' => 0, 'name' => 'Hall', 'parent' => 1]);
        $result = $this->compileTree('tx_myextension_sponsor', 'booth_hall', '2');
        $items = array_column($result['processedTca']['columns']['booth_hall']['config']['items'], null, 'identifier');
        self::assertFalse($items['1']['selectable']);
        self::assertTrue($items['2']['selectable']);
        self::assertTrue($items['2']['checked']);
    }

    private function compileTree(string $table, string $field, string $value): array
    {
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->create('default');
        $backendUser = new BackendUserAuthentication();
        $backendUser->user = ['uid' => 1, 'admin' => 1];
        $backendUser->workspace = 0;
        $GLOBALS['BE_USER'] = $backendUser;
        $column = $GLOBALS['TCA'][$table]['columns'][$field];
        unset($column['config']['treeConfig']['startingPoints']);
        return $this->get(TcaSelectTreeItems::class)->addData([
            'tableName' => $table,
            'command' => 'edit',
            'effectivePid' => 0,
            'databaseRow' => ['uid' => 1, 'pid' => 0, $field => $value],
            'processedTca' => ['ctrl' => $GLOBALS['TCA'][$table]['ctrl'], 'columns' => [$field => $column]],
            'tcaSchemata' => $this->get(TcaSchemaFactory::class)->all(),
            'pageTsConfig' => [],
            'site' => null,
            'rootline' => [],
            'selectTreeCompileItems' => true,
        ]);
    }

    #[Test]
    public function allLabelsAreTranslated(): void
    {
        $languageService = $this->get(LanguageServiceFactory::class)->create('default');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::EXTENSION_PATH . 'Configuration'));
        foreach ($files as $file) {
            if (!in_array($file->getExtension(), ['php', 'xml'], true)) {
                continue;
            }
            preg_match_all('/my_extension\.db:[A-Za-z0-9_.]+/', (string)file_get_contents($file->getPathname()), $matches);
            foreach (array_unique($matches[0]) as $label) {
                // With the LLL: prefix, sL() returns an empty string for a missing label
                self::assertNotSame('', $languageService->sL('LLL:' . $label), $label . ' in ' . $file->getFilename() . ' has no translation');
            }
        }
    }

    /**
     * @return list<string>
     */
    private function getTableNames(): array
    {
        $tableNames = [];
        foreach (glob(self::EXTENSION_PATH . 'Configuration/TCA/*.php') as $file) {
            $tableNames[] = basename($file, '.php');
        }
        return $tableNames;
    }
}
