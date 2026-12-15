<?php

namespace Iperamuna\FilamentAceEditor;

use Closure;
use Filament\Infolists\Components\Entry;

class AceEditorEntry extends Entry
{
    protected string $view = 'filament-ace-editor::ace-editor-entry';

    protected string|Closure $mode = 'sh';

    protected string|Closure $theme = 'monokai';

    protected int|Closure $minLines = 15;

    protected int|Closure $maxLines = 50;

    protected array $options = [];

    protected array $extensions = [];

    public function mode(string|Closure $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function options(array $options): static
    {
        $this->options = array_merge($this->options, $options);

        return $this;
    }

    public function extensions(array $extensions): static
    {
        $this->extensions = $extensions;

        return $this;
    }

    public function addExtension(string $extension): static
    {
        if (! in_array($extension, $this->extensions)) {
            $this->extensions[] = $extension;
        }

        return $this;
    }

    public function theme(string|Closure $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    public function minLines(int|Closure $lines): static
    {
        $this->minLines = $lines;

        return $this;
    }

    public function maxLines(int|Closure $lines): static
    {
        $this->maxLines = $lines;

        return $this;
    }

    public function getMode(): string
    {
        return (string) $this->evaluate($this->mode);
    }

    public function getTheme(): string
    {
        return (string) $this->evaluate($this->theme);
    }

    public function getMinLines(): int
    {
        return (int) $this->evaluate($this->minLines);
    }

    public function getMaxLines(): int
    {
        return (int) $this->evaluate($this->maxLines);
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getExtensions(): array
    {
        return array_unique($this->extensions);
    }
}
