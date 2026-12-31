import DocumentService from '@typo3/core/document-service.js';

/**
 * Shows the name in the preview of the badge while the editor types
 */
export class BadgeNameElement {
  static async initialize(fieldId) {
    await DocumentService.ready();
    const input = document.getElementById(fieldId);
    const preview = document.querySelector(`output[for="${fieldId}"]`);
    input.addEventListener('input', () => {
      // The placeholder is the name of the frontend user
      preview.textContent = input.value || input.placeholder;
    });
  }
}
