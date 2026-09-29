<?php

namespace Codersandip\TelescopeExporter\Services;

class CurlGeneratorService
{
    public function generate(array $content): string
    {
        $method = strtoupper($content['method'] ?? 'GET');
        $url = (string) ($content['uri'] ?? $content['url'] ?? '');

        $curl = "curl --request {$method} \\\n  --url ".$this->shellQuote($url);

        foreach ($this->headers($content) as $name => $value) {
            $curl .= " \\\n  --header ".$this->shellQuote($name.': '.$value);
        }

        if ($this->hasPayload($content)) {
            $curl .= " \\\n  --data-raw ".$this->shellQuote($this->payload($content));
        }

        return $curl;
    }

    private function headers(array $content): array
    {
        $headers = [];
        $ignoredHeaders = config('telescope-exporter.ignored_headers', ['host']);
        $ignoredHeaders = array_map('strtolower', $ignoredHeaders);

        foreach (($content['headers'] ?? []) as $name => $value) {
            if (in_array(strtolower((string) $name), $ignoredHeaders, true)) {
                continue;
            }

            $headers[$name] = is_array($value) ? implode(', ', array_map('strval', $value)) : (string) $value;
        }

        return $headers;
    }

    private function hasPayload(array $content): bool
    {
        return array_key_exists('payload', $content) && $content['payload'] !== null && $content['payload'] !== [];
    }

    private function payload(array $content): string
    {
        if (is_string($content['payload'])) {
            return $content['payload'];
        }

        return json_encode($content['payload'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
    }

    private function shellQuote(string $value): string
    {
        return "'".str_replace("'", "'\\''", $value)."'";
    }
}
