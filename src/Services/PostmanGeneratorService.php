<?php

namespace Codersandip\TelescopeExporter\Services;

use Illuminate\Support\Str;

class PostmanGeneratorService
{
    public function generate(array $content, ?string $uuid = null): array
    {
        $url = (string) ($content['uri'] ?? $content['url'] ?? '');
        $method = strtoupper($content['method'] ?? 'GET');

        return [
            'info' => [
                '_postman_id' => $uuid ?: (string) Str::uuid(),
                'name' => 'Telescope Export '.($uuid ?: now()->format('Y-m-d H:i:s')),
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'item' => [
                [
                    'name' => $this->itemName($method, $url),
                    'request' => array_filter([
                        'method' => $method,
                        'header' => $this->headers($content),
                        'url' => $this->url($url),
                        'body' => $this->body($content),
                    ], static function ($value) {
                        return $value !== null;
                    }),
                ],
            ],
        ];
    }

    private function itemName(string $method, string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: $url;

        return trim($method.' '.$path);
    }

    private function headers(array $content): array
    {
        $ignoredHeaders = config('telescope-exporter.ignored_headers', ['host']);
        $ignoredHeaders = array_map('strtolower', $ignoredHeaders);

        return collect($content['headers'] ?? [])
            ->reject(function ($value, $name) use ($ignoredHeaders) {
                return in_array(strtolower((string) $name), $ignoredHeaders, true);
            })
            ->map(function ($value, $name) {
                return [
                    'key' => (string) $name,
                    'value' => is_array($value) ? implode(', ', array_map('strval', $value)) : (string) $value,
                ];
            })
            ->values()
            ->all();
    }

    private function url(string $url)
    {
        $parts = parse_url($url);

        if ($parts === false || empty($parts['host'])) {
            return $url;
        }

        $path = trim($parts['path'] ?? '', '/');

        return array_filter([
            'raw' => $url,
            'protocol' => $parts['scheme'] ?? null,
            'host' => explode('.', $parts['host']),
            'port' => isset($parts['port']) ? (string) $parts['port'] : null,
            'path' => $path === '' ? [] : explode('/', $path),
            'query' => $this->query($parts['query'] ?? ''),
        ], static function ($value) {
            return $value !== null;
        });
    }

    private function query(string $query): array
    {
        if ($query === '') {
            return [];
        }

        parse_str($query, $parameters);

        return collect($parameters)
            ->map(function ($value, $key) {
                return [
                    'key' => (string) $key,
                    'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_SLASHES) : (string) $value,
                ];
            })
            ->values()
            ->all();
    }

    private function body(array $content): ?array
    {
        if (! array_key_exists('payload', $content) || $content['payload'] === null || $content['payload'] === []) {
            return null;
        }

        return [
            'mode' => 'raw',
            'raw' => is_string($content['payload'])
                ? $content['payload']
                : (json_encode($content['payload'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''),
            'options' => [
                'raw' => [
                    'language' => 'json',
                ],
            ],
        ];
    }
}
