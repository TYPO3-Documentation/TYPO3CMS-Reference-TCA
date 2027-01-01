<?php

declare(strict_types=1);

namespace T3docs\ReferenceTca\Tests\Functional;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Form\FormDataCompiler;
use TYPO3\CMS\Backend\Form\FormDataGroup\TcaDatabaseRecord;
use TYPO3\CMS\Backend\Form\NodeFactory;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Page\JavaScriptModuleInstruction;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Checks the class and the JavaScript module that the hashtag of a conference
 * names in 'eval'. The JavaScript itself does not run in these tests.
 */
final class HashtagEvaluationTest extends FunctionalTestCase
{
    private const TABLE = 'tx_myextension_conference';
    private const MODULE = '@myvendor/my-extension/hashtag-evaluation.js';

    protected array $testExtensionsToLoad = [
        'myvendor/my-extension',
        'myvendor/my-sitepackage',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $connectionPool = $this->get(ConnectionPool::class);
        $connectionPool->getConnectionForTable('be_users')
            ->insert('be_users', ['uid' => 1, 'pid' => 0, 'username' => 'admin', 'admin' => 1]);
        $connectionPool->getConnectionForTable('pages')
            ->insert('pages', ['uid' => 1, 'pid' => 0, 'title' => 'Conferences', 'doktype' => 254]);
        $connectionPool->getConnectionForTable(self::TABLE)
            ->insert(self::TABLE, ['uid' => 1, 'pid' => 1, 'title' => 'Developer Days']);
        $backendUser = $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($backendUser);
    }

    #[Test]
    public function leadingHashIsRemovedOnSaving(): void
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start([self::TABLE => [1 => ['hashtag' => '#T3DD27']]], []);
        $dataHandler->process_datamap();
        self::assertSame([], $dataHandler->errorLog);
        $hashtag = $this->get(ConnectionPool::class)->getConnectionForTable(self::TABLE)
            ->select(['hashtag'], self::TABLE, ['uid' => 1])->fetchOne();
        self::assertSame('t3dd27', $hashtag);
    }

    #[Test]
    public function formLoadsTheJavaScriptModuleOfTheField(): void
    {
        $instructions = array_values(array_filter(
            $this->renderHashtagField()['javaScriptModules'],
            static fn(JavaScriptModuleInstruction $instruction): bool => $instruction->getName() === self::MODULE,
        ));
        self::assertCount(1, $instructions);
        self::assertSame('FormEngineEvaluation', $instructions[0]->getExportName());
        self::assertSame('registerCustomEvaluation', $instructions[0]->getItems()[0]['method']);
    }

    #[Test]
    public function javaScriptModuleIsAvailableUnderItsName(): void
    {
        $configuration = require GeneralUtility::getFileAbsFileName('EXT:my_extension/Configuration/JavaScriptModules.php');
        $file = GeneralUtility::getFileAbsFileName(strtr(self::MODULE, $configuration['imports']));
        self::assertFileExists($file);
        // The export and the method that the form calls
        $code = (string)file_get_contents($file);
        self::assertStringContainsString('export class FormEngineEvaluation', $code);
        self::assertStringContainsString('static registerCustomEvaluation(', $code);
    }

    private function renderHashtagField(): array
    {
        $request = (new ServerRequest('https://example.org/typo3/'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE);
        $request = $request->withAttribute('normalizedParams', NormalizedParams::createFromRequest($request));
        $GLOBALS['TYPO3_REQUEST'] = $request;
        $formData = $this->get(FormDataCompiler::class)->compile([
            'request' => $request,
            'tableName' => self::TABLE,
            'vanillaUid' => 1,
            'command' => 'edit',
        ], $this->get(TcaDatabaseRecord::class));
        $formData['fieldListToRender'] = 'hashtag';
        $formData['renderType'] = 'listOfFieldsContainer';
        return $this->get(NodeFactory::class)->create($formData)->render();
    }
}
