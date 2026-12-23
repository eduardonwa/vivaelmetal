import { Picker } from 'emoji-picker-element';
import spanish from 'emoji-picker-element/i18n/es.js';
import englishData from 'emoji-picker-element-data/en/emojibase/data.json?url';
import spanishData from 'emoji-picker-element-data/es/cldr-native/data.json?url';

export function createEmojiPicker(locale) {
    const isSpanish = locale === 'es';

    const picker = new Picker({
        locale: isSpanish ? 'es' : 'en',
        dataSource: isSpanish ? spanishData : englishData,
        ...(isSpanish ? { i18n: spanish } : {}),
    });

    picker.classList.add('dark');

    return picker;
}
