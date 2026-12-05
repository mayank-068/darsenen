<?php
declare(strict_types=1);

namespace Darsenne;

final class View
{
    private string $templatesDir;
    private string $publicDir;
    private array $shared = [];

    public function __construct(string $templatesDir, string $publicDir, array $shared = [])
    {
        $this->templatesDir = rtrim($templatesDir, '/\\');
        $this->publicDir = rtrim($publicDir, '/\\');
        $this->shared = $shared;
    }

    public function share(string $key, mixed $value): void
    {
        $this->shared[$key] = $value;
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function render(string $template, array $data = [], ?string $layout = 'layout'): string
    {
        $content = $this->renderFile($this->templatesDir . '/' . ltrim($template, '/') . '.php', $data);
        if ($layout === null || $layout === '') {
            return $content;
        }

        return $this->renderFile(
            $this->templatesDir . '/' . ltrim($layout, '/') . '.php',
            array_merge($data, ['content' => $content])
        );
    }

    public function partial(string $partial, array $data = []): string
    {
        return $this->renderFile(
            $this->templatesDir . '/partials/' . ltrim($partial, '/') . '.php',
            $data
        );
    }

    public function asset(string $relativePath): string
    {
        $clean = '/' . ltrim($relativePath, '/');
        $fullPath = $this->publicDir . str_replace('/', DIRECTORY_SEPARATOR, $clean);
        if (is_file($fullPath)) {
            $mtime = filemtime($fullPath);
            if ($mtime !== false) {
                return $clean . '?v=' . $mtime;
            }
        }
        return $clean;
    }

    public function picture(
        string $slug,
        string $alt,
        string $class = '',
        string $sizes = '(max-width: 900px) 100vw, 560px',
        bool $eager = false
    ): string {
        $webp640 = $this->asset("assets/images/{$slug}-640.webp");
        $webp1280 = $this->asset("assets/images/{$slug}-1280.webp");
        $jpg640 = $this->asset("assets/images/{$slug}-640.jpg");
        $jpg1280 = $this->asset("assets/images/{$slug}-1280.jpg");

        $loading = $eager ? 'eager' : 'lazy';
        $fetchPriority = $eager ? ' fetchpriority="high"' : '';
        $classAttr = $class !== '' ? ' class="' . self::e($class) . '"' : '';

        return sprintf(
            '<picture%s>'
            . '<source type="image/webp" srcset="%s 640w, %s 1280w" sizes="%s">'
            . '<img src="%s" srcset="%s 640w, %s 1280w" sizes="%s" alt="%s" width="1280" height="800" loading="%s" decoding="async"%s>'
            . '</picture>',
            $classAttr,
            self::e($webp640),
            self::e($webp1280),
            self::e($sizes),
            self::e($jpg1280),
            self::e($jpg640),
            self::e($jpg1280),
            self::e($sizes),
            self::e($alt),
            $loading,
            $fetchPriority
        );
    }

    private function renderFile(string $file, array $data): string
    {
        if (!is_file($file)) {
            throw new \RuntimeException('Template not found: ' . basename($file));
        }

        $vars = array_merge($this->shared, $data, ['view' => $this]);
        extract($vars, EXTR_SKIP);

        ob_start();
        try {
            include $file;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }
}
