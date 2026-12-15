@php
    $mode = $getMode();
    $theme = $getTheme();
@endphp

<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div style="border-radius: 0.5rem; overflow: hidden; border: 1px solid #d1d5db;" x-data="{
            state: @js((string) $getState()),
            editor: null,
            init() {
                if (window.ace) {
                    this.loadEditor();
                    return;
                }

                let script = document.getElementById('ace-script-loader');

                if (!script) {
                    script = document.createElement('script');
                    script.id = 'ace-script-loader';
                    script.src = @js(config('filament-ace-editor.base_url') . '/' . config('filament-ace-editor.file'));
                    script.addEventListener('load', () => {
                        script.dataset.loaded = 'true';
                    });
                    document.head.appendChild(script);
                }

                if (script.dataset.loaded === 'true' && window.ace) {
                    this.loadEditor();
                } else {
                    script.addEventListener('load', () => {
                        this.loadEditor();
                    }, { once: true });
                }
            },
            loadEditor() {
                if (!this.$refs.aceEditor || this.editor) {
                    return;
                }

                this.editor = ace.edit(this.$refs.aceEditor, {
                    maxLines: {{ $getMaxLines() }},
                    minLines: {{ $getMinLines() }},
                    autoScrollEditorIntoView: true,
                    readOnly: true,
                    highlightActiveLine: false,
                    highlightGutterLine: false,
                    ...@js(config('filament-ace-editor.editor_options')),
                    ...@js($getOptions())
                });

                this.editor.setTheme('ace/theme/' + @js($theme));
                this.editor.session.setMode('ace/mode/' + @js($mode));

                let enabledExtensions = @js(array_values(array_unique(array_merge(config('filament-ace-editor.enabled_extensions'), $getExtensions()))));

                if (window.ace) {
                    ace.config.set('basePath', @js(config('filament-ace-editor.base_url')));
                    enabledExtensions.forEach(ext => {
                        ace.config.loadModule('ace/ext/' + ext);
                    });
                }

                if (this.state) {
                    this.editor.setValue(this.state, -1);
                }
            },
            destroy() {
                if (this.editor) {
                    this.editor.destroy();
                    this.editor = null;
                }
            }
        }" wire:ignore {{ $getExtraAttributeBag() }}>
        <div x-ref="aceEditor" style="width: 100%;"></div>
    </div>
</x-dynamic-component>
