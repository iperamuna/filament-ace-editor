<?php

namespace Iperamuna\FilamentAceEditor;

use Closure;
use Filament\Forms\Components\Field;

class AceEditor extends Field
{
    protected string $view = 'filament-ace-editor::ace-editor';

    protected string|Closure $mode = 'sh';

    protected string|Closure $theme = 'monokai';

    protected string|Closure $height = '300px';

    protected int|Closure $minLines = 15;

    protected int|Closure $maxLines = 50;

    protected bool|Closure $isToggleable = true;

    protected bool|Closure $defaultReadOnly = true;

    protected array $options = [];

    protected array $extensions = [];

    public static function detectModeFromFilename(?string $filename, string $default = 'sh'): string
    {
        $filename = strtolower(trim((string) $filename));

        if ($filename === '') {
            return $default;
        }

        $basename = basename($filename);

        if ($basename === 'dockerfile' || str_starts_with($basename, 'dockerfile.')) {
            return 'dockerfile';
        }

        if ($basename === 'makefile') {
            return 'makefile';
        }

        if (str_contains($basename, 'nginx') && str_ends_with($basename, '.conf')) {
            return 'nginx';
        }

        if (str_ends_with($basename, '.blade.php')) {
            return 'php';
        }

        $extension = pathinfo($basename, PATHINFO_EXTENSION);

        return match ($extension) {
            'sh', 'bash', 'zsh', 'env' => 'sh',
            'php', 'phtml' => 'php',
            'js', 'mjs', 'cjs' => 'javascript',
            'ts', 'tsx' => 'typescript',
            'json' => 'json',
            'yml', 'yaml' => 'yaml',
            'md', 'markdown' => 'markdown',
            'sql' => 'sql',
            'py' => 'python',
            'html', 'htm' => 'html',
            'css', 'scss', 'less' => $extension === 'scss' ? 'scss' : ($extension === 'less' ? 'less' : 'css'),
            'xml', 'svg' => 'xml',
            'ini', 'conf', 'cnf', 'toml', 'service' => 'ini',
            'rb' => 'ruby',
            'go' => 'golang',
            'rs' => 'rust',
            default => $default,
        };
    }

    public function mode(string|Closure $mode): static
    {
        $this->mode = $mode;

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

    public function height(string|Closure $height): static
    {
        $this->height = $height;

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

    public function toggleable(bool|Closure $condition = true): static
    {
        $this->isToggleable = $condition;

        return $this;
    }

    public function defaultReadOnly(bool|Closure $condition = true): static
    {
        $this->defaultReadOnly = $condition;

        return $this;
    }

    public function options(array $options): static
    {
        $this->options = array_merge($this->options, $options);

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

    public function getHeight(): string
    {
        return (string) $this->evaluate($this->height);
    }

    public function getMinLines(): int
    {
        return (int) $this->evaluate($this->minLines);
    }

    public function getMaxLines(): int
    {
        return (int) $this->evaluate($this->maxLines);
    }

    public function getIsToggleable(): bool
    {
        return (bool) $this->evaluate($this->isToggleable);
    }

    public function isDefaultReadOnly(): bool
    {
        return (bool) $this->evaluate($this->defaultReadOnly);
    }

    public function getExtensions(): array
    {
        return array_unique($this->extensions);
    }

    public function getOptions(): array
    {
        return $this->options;
    }
}
