<?php

declare(strict_types=1);

namespace T3docs\ReferenceTca\Tests\Functional;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Form\FormDataCompiler;
use TYPO3\CMS\Backend\Form\FormDataGroup\TcaDatabaseRecord;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Checks the placeholders that take their text from another field
 */
final class PlaceholderTest extends FunctionalTestCase
{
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
        $connectionPool->getConnectionForTable('tx_myextension_conference')
            ->insert('tx_myextension_conference', ['uid' => 1, 'pid' => 1, 'title' => 'Developer Days']);
        $connectionPool->getConnectionForTable('tx_myextension_speaker')
            ->insert('tx_myextension_speaker', ['uid' => 7, 'pid' => 1, 'name' => 'Ada Example', 'identifier' => '01999b10-6c00-7d2a-9a3e-2f1b8c4d5e6f']);
        $connectionPool->getConnectionForTable('tx_myextension_talk')
            ->insert('tx_myextension_talk', ['uid' => 1, 'pid' => 1, 'title' => 'TCA', 'talk_type' => 'talk', 'speaker' => 7]);
        $backendUser = $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($backendUser);
    }

    #[Test]
    public function shortTitleShowsTheTitleOfTheSameRecord(): void
    {
        self::assertSame('Developer Days', $this->getPlaceholder('tx_myextension_conference', 'short_title'));
    }

    #[Test]
    public function speakerNameShowsTheNameOfTheSelectedSpeaker(): void
    {
        self::assertSame('Ada Example', $this->getPlaceholder('tx_myextension_talk', 'speaker_name'));
    }

    #[Test]
    public function placeholderIsNotStored(): void
    {
        // The form sends "0" if the checkbox above the field is not selected
        $this->saveSpeakerName('Ignored', '0');
        self::assertNull($this->getStoredSpeakerName());
    }

    #[Test]
    public function ownValueIsStored(): void
    {
        $this->saveSpeakerName('Ada and friends', '1');
        self::assertSame('Ada and friends', $this->getStoredSpeakerName());
        $this->saveSpeakerName('', '1');
        self::assertSame('', $this->getStoredSpeakerName());
    }

    private function getPlaceholder(string $table, string $field): string
    {
        $request = (new ServerRequest('https://example.org/typo3/'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE);
        $request = $request->withAttribute('normalizedParams', NormalizedParams::createFromRequest($request));
        $GLOBALS['TYPO3_REQUEST'] = $request;
        $formData = $this->get(FormDataCompiler::class)->compile([
            'request' => $request,
            'tableName' => $table,
            'vanillaUid' => 1,
            'command' => 'edit',
        ], $this->get(TcaDatabaseRecord::class));
        return $formData['processedTca']['columns'][$field]['config']['placeholder'];
    }

    private function saveSpeakerName(string $value, string $active): void
    {
        $dataMap = ['tx_myextension_talk' => [1 => ['speaker_name' => $value]]];
        $control = ['active' => ['tx_myextension_talk' => [1 => ['speaker_name' => $active]]]];
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->setControl($control);
        $dataHandler->start($dataMap, []);
        $dataHandler->process_datamap();
        self::assertSame([], $dataHandler->errorLog);
    }

    private function getStoredSpeakerName(): ?string
    {
        return $this->get(ConnectionPool::class)->getConnectionForTable('tx_myextension_talk')
            ->select(['speaker_name'], 'tx_myextension_talk', ['uid' => 1])->fetchOne();
    }
}
