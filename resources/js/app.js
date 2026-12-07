
import Quill from 'quill';
import QuillTableBetter from 'quill-table-better';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.Quill = Quill;
window.QuillTableBetter = QuillTableBetter;

Quill.register({
    'modules/table-better': QuillTableBetter
}, true);

Alpine.start();

console.log('QuillTableBetter:', QuillTableBetter);
console.log('Keyboard bindings:', QuillTableBetter.keyboardBindings);