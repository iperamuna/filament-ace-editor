@php
    $statePath = $getStatePath();
    $mode = $getMode();
    $theme = $getTheme();
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <span class="hidden"
        x-data
        x-effect="$dispatch('filament-ace-mode', { id: @js($statePath), mode: @js($mode) })"></span>

    <div style="min-height: {{ $getHeight() }}; border-radius: 0.5rem; overflow: hidden; border: 1px solid #d1d5db; position: relative;"
        x-data="{
            state: $wire.$entangle(@js($statePath)),
            editor: null,
            currentMode: @js($mode),
            isReadOnly: {{ $isDefaultReadOnly() ? 'true' : 'false' }},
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
                    readOnly: this.isReadOnly,
                    ...@js(config('filament-ace-editor.editor_options')),
                    ...@js($getOptions())
                });

                this.editor.setTheme('ace/theme/' + @js($theme));
                this.editor.session.setMode('ace/mode/' + this.currentMode);

                let enabledExtensions = @js(array_values(array_unique(array_merge(config('filament-ace-editor.enabled_extensions'), $getExtensions()))));

                if (window.ace) {
                    ace.config.set('basePath', @js(config('filament-ace-editor.base_url')));
                    enabledExtensions.forEach(ext => {
                        ace.config.loadModule('ace/ext/' + ext);
                    });
                }

                if (this.state !== null && this.state !== undefined) {
                    this.editor.setValue(String(this.state), -1);
                }

                this.editor.on('change', () => {
                    const value = this.editor.getValue();
                    if ((this.state ?? '') !== value) {
                        this.state = value;
                    }
                });

                this.$watch('state', (value) => {
                    const nextValue = value ?? '';
                    if (this.editor && this.editor.getValue() !== nextValue) {
                        this.editor.setValue(nextValue, -1);
                    }
                });

                this.$watch('isReadOnly', (value) => {
                    if (this.editor) {
                        this.editor.setReadOnly(value);
                        if (!value) {
                            this.editor.focus();
                        }
                    }
                });
            },
            destroy() {
                if (this.editor) {
                    this.editor.destroy();
                    this.editor = null;
                }
            },
            toggleEdit() {
                this.isReadOnly = !this.isReadOnly;
            }
        }"
        x-on:filament-ace-mode.window="if ($event.detail.id === @js($statePath) && $event.detail.mode !== currentMode) { currentMode = $event.detail.mode; if (editor) { editor.session.setMode('ace/mode/' + currentMode); } }"
        wire:ignore
        {{ $getExtraAttributeBag() }}>

        @if($getIsToggleable())
            <button type="button" x-on:click="toggleEdit()" x-text="isReadOnly ? @js(__('Edit')) : @js(__('Done'))"
                class="absolute top-2 right-6 z-50 px-4 py-1.5 text-[10px] font-bold tracking-wider text-white uppercase bg-indigo-600 hover:bg-indigo-700 rounded shadow-md transition-all duration-200"
                style="pointer-events: auto;">
            </button>
        @endif

        <div x-ref="aceEditor" style="width: 100%;"></div>
    </div>
</x-dynamic-component>
