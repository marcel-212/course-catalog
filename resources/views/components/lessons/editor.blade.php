
@props([
    'name' => 'content',
    'value' => '',
    'placeholder' => 'Wpisz treść lekcji...',
])

<div
    x-data
    x-init="
        $nextTick(() => {
            const source = $refs.source;

            const quill = new Quill($refs.editor, {
                theme: 'snow',
                placeholder: @js($placeholder),
                
                modules: {
                    'table-better': {
                        language: 'pl_PL',
                        menus: ['column', 'row', 'merge', 'table', 'cell', 'wrap', 'copy', 'delete'],
                        toolbarTable: true
                    },

                    keyboard: {
                        bindings: window.QuillTableBetter.keyboardBindings
                    },
                    toolbar: {
                        container: [
                            [{ header: [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ list: 'ordered' }, { list: 'bullet' }],
                            ['blockquote', 'code-block'],
                            ['link', 'image', 'video', 'table-better'],
                            ['clean']
                        ],

                        handlers: {
                            image: function () {
                                const url = prompt('Podaj adres URL obrazka:');

                                if (!url) return;

                                try {
                                    const parsed = new URL(url);

                                    if (!['http:', 'https:'].includes(parsed.protocol)) {
                                        throw new Error();
                                    }

                                    const range = this.quill.getSelection(true);

                                    this.quill.insertEmbed(
                                        range.index,
                                        'image',
                                        parsed.href,
                                        'user'
                                    );

                                    this.quill.setSelection(range.index + 1);
                                } catch {
                                    alert('Podany adres URL jest nieprawidłowy.');
                                }
                            },

                            video: function () {
                                const url = prompt('Podaj link do filmu YouTube lub Vimeo:');

                                if (!url) return;

                                let embedUrl;

                                try {
                                    const parsed = new URL(url);
                                    const host = parsed.hostname.replace(/^www\./, '');

                                    if (host === 'youtube.com' || host === 'm.youtube.com') {
                                        const id = parsed.searchParams.get('v')
                                            || parsed.pathname.match(/\/(?:embed|shorts)\/([^/?]+)/)?.[1];

                                        if (id) {
                                            embedUrl = 'https://www.youtube.com/embed/' + id;
                                        }
                                    } else if (host === 'youtu.be') {
                                        const id = parsed.pathname.split('/').filter(Boolean)[0];

                                        if (id) {
                                            embedUrl = 'https://www.youtube.com/embed/' + id;
                                        }
                                    } else if (host === 'vimeo.com' || host === 'player.vimeo.com') {
                                        const id = parsed.pathname.match(/\/(?:video\/)?(\d+)/)?.[1];

                                        if (id) {
                                            embedUrl = 'https://player.vimeo.com/video/' + id;
                                        }
                                    }
                                } catch {
                                    embedUrl = null;
                                }

                                if (!embedUrl) {
                                    alert('Podaj prawidłowy link do YouTube lub Vimeo.');
                                    return;
                                }

                                const range = this.quill.getSelection(true);

                                this.quill.insertEmbed(
                                    range.index,
                                    'video',
                                    embedUrl,
                                    'user'
                                );

                                this.quill.setSelection(range.index + 1);
                            }
                        }
                    }
                }
            });

            if (source.value) {
                const delta = quill.clipboard.convert({
                    html: source.value
                });

                const [range] = quill.selection.getRange();

                quill.updateContents(delta, Quill.sources.USER);

                quill.setSelection(
                    delta.length() - (range?.length || 0),
                    Quill.sources.SILENT
                );

                quill.scrollSelectionIntoView();
            }
            quill.on('text-change', function () {
                source.value = quill.root.innerHTML;
            });

            const form = $el.closest('form');

            form.addEventListener('submit', function () {
                const tableModule = quill.getModule('table-better');

                tableModule.deleteTableTemporary();

                source.value = quill.getSemanticHTML();
            });
        });
    "
>
    <div
        x-ref="editor"
        class="bg-white rounded-b-lg"
    ></div>

    <textarea
        x-ref="source"
        name="{{ $name }}"
        class="hidden"
    >{{ $value }}</textarea>
</div>

<style>
    .ql-editor {
        min-height: 300px;
        font-size: 15px;
        line-height: 1.7;
    }

    .ql-editor img {
        max-width: 100%;
        height: auto;
    }

    .ql-editor iframe {
        max-width: 100%;
    }

    .ql-container.ql-snow {
        border-radius: 0 0 8px 8px;
    }

    .ql-toolbar.ql-snow {
        border-radius: 8px 8px 0 0;
        background: #f9fafb;
    }
</style>
