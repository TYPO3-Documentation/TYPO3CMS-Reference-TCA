// Takes the screenshots of the TCA Reference from a running TYPO3 backend
// with the example extension and the records of create-records.php.
//
// Usage: node screenshots.mjs [name ...]
// Without names, all screenshots are taken.

import { readFileSync } from 'node:fs';
import { chromium } from 'playwright';

const baseUrl = process.env.TYPO3_BASE_URL ?? 'http://localhost:8080';
const target = process.env.SCREENSHOT_TARGET ?? '../../Documentation/Images/Conference';
const username = process.env.TYPO3_USERNAME ?? 'admin';
const password = process.env.TYPO3_PASSWORD ?? 'Screenshots-2026!';

const editUrl = (table, uid) => `${baseUrl}/typo3/record/edit?edit[${table}][${uid}]=edit`;
// Space around an element, so its border does not touch the edge
const margin = 12;
// The innermost form group with the field name, which debug mode shows
const field = (name) => `.form-group:has(code:text-is("[${name}]"))`;
// The palette that contains the field with this name
const palette = (name) => `fieldset.form-section:has(code:text-is("[${name}]"))`;

// Opens the value picker of a field, which shows its choices in a list
const openValuePicker = async (frame, name) => {
  const input = frame.locator(`${field(name)} typo3-backend-combobox input`).last();
  // Near the bottom of the window, the list would open upwards
  await input.evaluate((element) => element.scrollIntoView({ block: 'center' }));
  await input.focus();
  await frame.page().keyboard.press('ArrowDown');
};
const valuePickerList = (name) => `${field(name)} typo3-backend-combobox [role="listbox"]`;

// The uids of the records that create-records.php created
const {
  storageFolder, contentElement, conference, conferenceTranslation, talk, workshop,
  speaker, speakerTranslation, location, hall, backendLayout, hotel, comment, plugin, feUser, callForPapers, teaser,
} =
  JSON.parse(readFileSync('../../var/screenshot-records.json', 'utf8'));

const screenshots = {
  CtrlRecordList: {
    // Wide enough for all columns next to the page tree
    width: 1600,
    url: `${baseUrl}/typo3/module/content/records?id=${storageFolder}&table=tx_myextension_conference`,
    prepare: async (frame) => {
      await frame.getByRole('button', { name: 'English' }).click();
      await frame.getByText('Deutsch', { exact: true }).click();
      await frame.waitForLoadState('networkidle');
    },
    element: '.recordlist',
  },
  CtrlTypeContentElement: {
    url: editUrl('tt_content', contentElement),
    element: field('CType'),
  },
  CtrlTypeWorkshop: {
    url: editUrl('tx_myextension_talk', workshop),
    from: 'h1',
    to: field('talk_type'),
  },
  CtrlTypeChangeModal: {
    url: editUrl('tx_myextension_talk', talk),
    prepare: async (frame) => {
      await frame.selectOption(`select[name="data[tx_myextension_talk][${talk}][talk_type]"]`, 'workshop');
    },
    modal: true,
  },
  CtrlEnableColumns: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Access',
    from: field('hidden'),
    to: field('endtime'),
  },
  CtrlDescriptionColumn: {
    url: editUrl('tx_myextension_conference', conference),
    from: 'h1',
    // The record information, without the tabs, which change with the fields
    to: '.callout-notice >> nth=0',
  },
  CtrlLanguageField: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Language',
    element: field('sys_language_uid'),
  },
  CtrlTransOrigPointerField: {
    url: editUrl('tx_myextension_conference', conferenceTranslation),
    element: field('title'),
  },
  CtrlSeliconField: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('location'),
  },
  ColumnsBasicField: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('title'),
  },
  ColumnsOnChange: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('event_format'),
  },
  ColumnsOnChangeModal: {
    url: editUrl('tx_myextension_conference', conference),
    prepare: async (frame) => {
      await frame.selectOption(`select[name="data[tx_myextension_conference][${conference}][event_format]"]`, 'online');
    },
    modal: true,
  },
  ColumnsInlineComments: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('comments'),
  },
  ColumnsPrefixLangTitle: {
    url: editUrl('tx_myextension_conference', conferenceTranslation),
    tab: 'Details',
    element: field('description'),
  },
  ColumnsDefaultAsReadonly: {
    url: editUrl('tx_myextension_conference', conferenceTranslation),
    element: field('event_format'),
  },
  ColumnsTranslatedSelect: {
    url: editUrl('tx_myextension_speaker', speakerTranslation),
    element: field('salutation'),
  },
  InputPlaceholder: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('short_title'),
  },
  InputPlaceholderRelatedRecord: {
    url: editUrl('tx_myextension_talk', talk),
    from: field('speaker'),
    to: field('speaker_name'),
  },
  InputValuePicker: {
    url: editUrl('tx_myextension_talk', talk),
    prepare: (frame) => openValuePicker(frame, 'room'),
    from: field('room'),
    to: valuePickerList('room'),
  },
  TextAbstract: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('abstract'),
  },
  TextRichtext: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('description'),
  },
  TextCodeEditor: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('embed_code'),
  },
  TextTable: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('prices'),
  },
  TextFixedFont: {
    url: editUrl('tx_myextension_talk', workshop),
    element: field('requirements'),
  },
  TextMax: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('short_bio'),
  },
  TextRichtextMinimal: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('bio'),
  },
  TextBackendLayoutWizard: {
    url: editUrl('backend_layout', backendLayout),
    element: field('config'),
  },
  NumberValuePicker: {
    url: editUrl('tx_myextension_location', location),
    prepare: (frame) => openValuePicker(frame, 'capacity'),
    from: field('capacity'),
    to: valuePickerList('capacity'),
  },
  DatetimeDate: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('conference_date'),
  },
  DatetimeTime: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('doors_open'),
  },
  ColorField: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('color'),
  },
  ColorOpacity: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('overlay_color'),
  },
  EmailContact: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('contact_email'),
  },
  EmailValuePicker: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    prepare: (frame) => openValuePicker(frame, 'contact_email'),
    from: field('contact_email'),
    to: valuePickerList('contact_email'),
  },
  LinkTickets: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('ticket_link'),
  },
  LinkValuePicker: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('website'),
  },
  PasswordGenerator: {
    url: editUrl('tx_myextension_conference', conference),
    prepare: async (frame) => {
      await frame.locator(`${field('livestream_password')} [id^="t3js-formengine-fieldcontrol-"]`).click();
      const input = frame.locator(`${field('livestream_password')} input[type="text"].form-control`);
      // A fixed value instead of the random one keeps the screenshot stable
      await input.fill('k7#Qm2!vTz9pLw4R');
    },
    element: field('livestream_password'),
  },
  PasswordAfterSaving: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('livestream_password'),
  },
  PasswordSecretToken: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('ticketing_secret'),
  },
  PasswordCopyToClipboard: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    prepare: async (frame) => {
      await frame.locator(`${field('ticketing_secret')} [id^="t3js-formengine-fieldcontrol-"]`).click();
      await frame.locator(`${field('ticketing_secret')} typo3-copy-to-clipboard`).waitFor();
      // A fixed value instead of the random one keeps the screenshot stable,
      // the field cannot be edited, so fill() does not work
      await frame.locator(`${field('ticketing_secret')} input[type="text"].form-control`).evaluate((input) => {
        input.value = '9b2e4f7a1c6d3e8f0a5b2c7d4e1f6a3b8c5d0e7f';
      });
      // The generator removes the clear button of a field that cannot be
      // edited, but the button is sometimes added only after that
      await frame.locator(`${field('ticketing_secret')} button.close`).evaluateAll((buttons) => {
        buttons.forEach((button) => button.remove());
      });
    },
    element: field('ticketing_secret'),
  },
  CheckSingle: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('recording_allowed'),
  },
  CheckColumns: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('amenities'),
  },
  CheckInline: {
    url: editUrl('tx_myextension_location', location),
    element: field('open_days'),
  },
  CheckIcons: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('checklist'),
  },
  CheckMaximumRecordsChecked: {
    url: editUrl('tx_myextension_location', location),
    element: field('main_venue'),
  },
  CheckToggle: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('published'),
  },
  CheckLabeledToggle: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('registration_open'),
  },
  CheckLabeledToggleInverted: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('comments_closed'),
  },
  CheckItemsProcessors: {
    url: editUrl('tx_myextension_talk', workshop),
    element: field('days'),
  },
  RadioLevel: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('level'),
  },
  RadioItemsProcessors: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('spoken_language'),
  },
  LanguageSubtitles: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('subtitles'),
  },
  SelectSingleTimezone: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('timezone'),
  },
  SelectSingleSalutation: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('salutation'),
  },
  SelectSingleFileFolder: {
    url: editUrl('tx_myextension_location', location),
    element: field('marker'),
  },
  SelectSingleBox: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('audience'),
  },
  SelectCheckBox: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('topics'),
  },
  SelectMultipleSideBySide: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('equipment'),
  },
  SelectMultipleSideBySideFieldControl: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Program',
    element: field('speakers'),
  },
  SelectTree: {
    url: editUrl('tx_myextension_location', hall),
    element: field('parent'),
  },
  GroupSpeaker: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('speaker'),
  },
  GroupRelatedTalks: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('related_talks'),
  },
  GroupMainSponsor: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('main_sponsor'),
  },
  GroupRelatedContent: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('related_content'),
  },
  FolderMaterials: {
    url: editUrl('tx_myextension_talk', workshop),
    element: field('materials'),
  },
  CategoryTopic: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('topic'),
  },
  InlineTalks: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Program',
    element: field('talks'),
  },
  InlinePartners: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Program',
    element: field('partners'),
  },
  CtrlTypeForeign: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Program',
    prepare: async (frame) => {
      for (const partner of ['Editors Day 2027', 'TYPO3 Online Days 2027']) {
        await frame.locator(field('partners')).getByText(partner).first().click();
        await frame.waitForLoadState('networkidle');
      }
    },
    element: field('partners'),
  },
  InlineRegistrations: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Registrations',
    element: field('registrations'),
  },
  InlineRegistrationCombination: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Registrations',
    prepare: async (frame) => {
      await frame.locator(field('registrations')).getByText('chris, Regular').click();
      await frame.waitForLoadState('networkidle');
    },
    element: field('registrations'),
  },
  InlineWaitingList: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Registrations',
    element: field('waiting_list'),
  },
  InlineHotels: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('hotels'),
  },
  InlineHotelConferences: {
    url: editUrl('tx_myextension_hotel', hotel),
    element: field('conferences'),
  },
  InlineContentElements: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    element: field('content_elements'),
  },
  SlugConference: {
    url: editUrl('tx_myextension_conference', conference),
    element: field('slug'),
  },
  SlugTalk: {
    url: editUrl('tx_myextension_talk', workshop),
    element: field('slug'),
  },
  UuidSpeaker: {
    url: editUrl('tx_myextension_speaker', speaker),
    tab: 'Integration',
    element: field('identifier'),
  },
  JsonSocialLinks: {
    url: editUrl('tx_myextension_speaker', speaker),
    tab: 'Integration',
    element: field('social_links'),
  },
  CoordinateHotel: {
    url: editUrl('tx_myextension_hotel', hotel),
    element: field('position'),
  },
  CountrySpeaker: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('country'),
  },
  CountryLocation: {
    url: editUrl('tx_myextension_location', location),
    element: field('country'),
  },
  NoneComment: {
    url: editUrl('tx_myextension_comment', comment),
    element: field('crdate'),
  },
  InlineRelationship: {
    url: editUrl('tx_myextension_comment', comment),
    element: field('reply'),
  },
  TextValuePicker: {
    url: editUrl('tx_myextension_comment', comment),
    prepare: async (frame) => {
      // The header of the reply, not the label of the field
      await frame.locator(field('reply')).getByText('The organizers (2027-05-12)').click();
      await frame.locator(`${field('reply')} ${field('content')}`).waitFor();
      await frame.waitForLoadState('networkidle');
    },
    // The content field of the reply, after the one of the comment
    element: field('content'),
  },
  UserBadgeName: {
    url: editUrl('fe_users', feUser),
    tab: 'Personal Data',
    element: field('tx_myextension_badge_name'),
  },
  FlexPlugin: {
    url: editUrl('tt_content', plugin),
    tab: 'Plugin',
    element: field('pi_flexform'),
  },
  FlexSheetHighlights: {
    url: editUrl('tt_content', plugin),
    tab: 'Plugin',
    prepare: (frame) => frame.getByRole('tab', { name: 'Highlights', exact: true }).click(),
    element: field('pi_flexform'),
  },
  ImageManipulationButton: {
    url: editUrl('tx_myextension_speaker', speaker),
    prepare: async (frame) => {
      await frame.locator(field('photo')).getByText('ada.png').first().click();
      await frame.waitForLoadState('networkidle');
      // The file reference opens with an animation
      await frame.locator(`${field('crop')} img`).first().waitFor();
      await frame.page().waitForTimeout(1000);
    },
    element: field('crop'),
  },
  ImageManipulationEditor: {
    url: editUrl('tx_myextension_speaker', speaker),
    prepare: async (frame) => {
      await frame.locator(field('photo')).getByText('ada.png').first().click();
      await frame.waitForLoadState('networkidle');
      await frame.locator(field('crop')).getByRole('button', { name: 'Open Editor' }).click();
      await frame.page().waitForTimeout(1500);
    },
    modal: true,
  },
  ImageManipulationSync: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Details',
    prepare: async (frame) => {
      await frame.locator(field('impressions')).getByText('tomasz-anusiewicz-g2f1raDTczU-unsplash.webp').first().click();
      await frame.waitForLoadState('networkidle');
      await frame.locator(field('crop')).getByRole('button', { name: 'Open Editor' }).click();
      await frame.page().waitForTimeout(1500);
    },
    modal: true,
  },
  FieldInformationEmail: {
    url: editUrl('tx_myextension_speaker', speaker),
    element: field('email'),
  },
  ItemsProcFuncTrack: {
    url: editUrl('tx_myextension_talk', talk),
    element: field('track'),
  },
  FieldWizardLocalizationState: {
    url: editUrl('tx_myextension_conference', conferenceTranslation),
    tab: 'Details',
    element: field('contact_email'),
  },
  PaletteLocation: {
    url: editUrl('tx_myextension_location', location),
    from: palette('street'),
    to: palette('latitude'),
  },
  PaletteDescription: {
    url: editUrl('tx_myextension_location', location),
    element: palette('latitude'),
  },
  TypesShowitemTabs: {
    url: editUrl('tx_myextension_conference', conference),
    // Only the tab bar of the form, not the fields of a tab, which change
    // whenever an example adds a field
    element: '.nav-tabs >> nth=0',
  },
  TypesContentBasic: {
    url: editUrl('tt_content', callForPapers),
    from: 'h1',
    to: field('bodytext'),
  },
  TypesContentExtended: {
    url: editUrl('tt_content', teaser),
    from: 'h1',
    to: field('tx_myextension_teaser_conference'),
  },
  TypesPreviewRenderer: {
    url: `${baseUrl}/typo3/module/web/layout?id=1`,
    element: `#element-tt_content-${teaser} .t3-page-ce-element`,
  },
  CtrlMinimalRecordList: {
    url: `${baseUrl}/typo3/module/content/records?id=${storageFolder}&table=tx_myextension_sponsor`,
    element: '.recordlist',
  },
  FieldWizardReferences: {
    url: editUrl('tx_myextension_conference', conference),
    from: 'h1',
    to: 'p:has-text("Records that refer to this record")',
  },
  FieldWizardDefaultLanguageDifferences: {
    url: editUrl('tx_myextension_conference', conferenceTranslation),
    tab: 'Program',
    element: field('tracks'),
  },
  CountrySize: {
    url: editUrl('tt_content', plugin),
    tab: 'Plugin',
    // The backend remembers the last sheet, which can be Highlights
    prepare: (frame) => frame.locator(field('pi_flexform')).getByRole('tab', { name: 'General', exact: true }).click(),
    element: field('settings.country'),
  },
  CategoryConference: {
    url: editUrl('tx_myextension_conference', conference),
    tab: 'Categories',
    element: field('categories'),
  },
};

// Tall, so that most forms fit without scrolling
const viewportHeight = 2000;

const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1280, height: viewportHeight } });
await page.goto(`${baseUrl}/typo3/`);
await page.fill('#t3-username', username);
await page.fill('#t3-password', password);
await page.click('#t3-login-submit');
await page.waitForURL(/\/typo3\/(main|module)/);

const names = process.argv.length > 2 ? process.argv.slice(2) : Object.keys(screenshots);
for (const name of names) {
  const screenshot = screenshots[name];
  if (screenshot === undefined) {
    throw new Error(`Unknown screenshot "${name}"`);
  }
  // A modal is centered in the window, which would be far down in a tall one
  await page.setViewportSize({ width: screenshot.width ?? 1280, height: screenshot.modal ? 1000 : viewportHeight });
  await page.goto(screenshot.url);
  await page.waitForLoadState('networkidle');
  const frame = page.frame({ name: 'list_frame' });
  await frame.waitForLoadState('networkidle');
  // The backend remembers the last tab of a form, so every form opens a
  // tab of its own: General, unless the screenshot names another one
  const tab = frame.getByRole('tab', { name: screenshot.tab ?? 'General', exact: true });
  if (await tab.count() > 0) {
    await tab.click();
  }
  if (screenshot.prepare) {
    await screenshot.prepare(frame);
    await page.waitForTimeout(500);
  }
  // A hovered tab or button would look selected
  await page.mouse.move(0, 0);
  await page.waitForTimeout(300);
  const path = `${target}/${name}.png`;
  if (screenshot.modal) {
    await page.locator('typo3-backend-modal dialog[open]').waitFor();
    await page.waitForTimeout(500);
    // Only the dialog, without margin: the form behind it changes with
    // every new field
    await page.locator('typo3-backend-modal dialog[open]').screenshot({ path });
  } else {
    // Only the visible part of the page can be cut out. The window is tall
    // enough for most forms; an area further down is scrolled into view.
    const end = await frame.locator(screenshot.to ?? screenshot.element).last().boundingBox();
    if (end.y + end.height + margin > viewportHeight) {
      await frame.locator(screenshot.to ?? screenshot.element).last()
        .evaluate((element) => element.scrollIntoView({ block: 'center' }));
      await page.waitForTimeout(300);
    }
    // Bounding boxes are relative to the page, also for elements in the frame
    const from = await frame.locator(screenshot.from ?? screenshot.element).last().boundingBox();
    const to = await frame.locator(screenshot.to ?? screenshot.element).last().boundingBox();
    const left = Math.max(Math.min(from.x, to.x) - margin, 0);
    const top = Math.max(from.y - margin, 0);
    await page.screenshot({
      path,
      clip: {
        x: left,
        y: top,
        width: Math.max(from.x + from.width, to.x + to.width) + margin - left,
        height: to.y + to.height + margin - top,
      },
    });
  }
  console.log(`${name}.png`);
}
await browser.close();
