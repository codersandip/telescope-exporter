<?php

namespace Codersandip\TelescopeExporter\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Laravel\Telescope\Storage\EntryModel;
use Codersandip\TelescopeExporter\Services\CurlGeneratorService;
use Codersandip\TelescopeExporter\Services\PostmanGeneratorService;

class TelescopeExportController extends Controller
{
    public function index(): View
    {
        return view('telescope-exporter::export', [
            'uuid' => null,
            'type' => null,
            'curl' => null,
            'postman' => null,
            'postmanJson' => null,
            'sourceUrl' => null,
        ]);
    }

    public function resolve(Request $request): RedirectResponse
    {
        $request->validate([
            'telescope_url' => ['required', 'string', 'max:2048'],
        ]);

        $sourceUrl = $request->input('telescope_url');
        $uuid = $this->extractUuid($sourceUrl);

        if ($uuid === null) {
            return back()
                ->withErrors(['telescope_url' => 'Enter a valid Telescope request URL that contains a request UUID.'])
                ->withInput();
        }

        return redirect()->route('telescope.export', [
            'uuid' => $uuid,
            'source_url' => $sourceUrl,
        ]);
    }

    public function show(
        Request $request,
        string $uuid,
        CurlGeneratorService $curlGenerator,
        PostmanGeneratorService $postmanGenerator
    ): View {
        $export = $this->buildExport($request, $uuid, $curlGenerator, $postmanGenerator);

        return view('telescope-exporter::export', array_merge($export, [
            'postmanJson' => $this->encodePostman($export['postman']),
            'sourceUrl' => $request->query('source_url'),
        ]));
    }

    public function json(
        Request $request,
        string $uuid,
        CurlGeneratorService $curlGenerator,
        PostmanGeneratorService $postmanGenerator
    ): JsonResponse {
        return response()->json($this->buildExport($request, $uuid, $curlGenerator, $postmanGenerator));
    }

    public function downloadCurl(
        Request $request,
        string $uuid,
        CurlGeneratorService $curlGenerator,
        PostmanGeneratorService $postmanGenerator
    ): Response {
        $export = $this->buildExport($request, $uuid, $curlGenerator, $postmanGenerator);

        return response($export['curl'], 200, [
            'Content-Type' => 'text/x-shellscript; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="telescope-request-'.$this->filenameUuid($uuid).'.sh"',
        ]);
    }

    public function downloadPostman(
        Request $request,
        string $uuid,
        CurlGeneratorService $curlGenerator,
        PostmanGeneratorService $postmanGenerator
    ): Response {
        $export = $this->buildExport($request, $uuid, $curlGenerator, $postmanGenerator);

        return response($this->encodePostman($export['postman']), 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="telescope-request-'.$this->filenameUuid($uuid).'.postman_collection.json"',
        ]);
    }

    private function buildExport(
        Request $request,
        string $uuid,
        CurlGeneratorService $curlGenerator,
        PostmanGeneratorService $postmanGenerator
    ): array {
        $entry = EntryModel::where('uuid', $uuid)
            ->where('type', 'request')
            ->firstOrFail();

        $content = (array) $entry->content;
        $content = $this->withAbsoluteUrl($content, $request);

        return [
            'uuid' => $entry->uuid,
            'type' => $entry->type,
            'curl' => $curlGenerator->generate($content),
            'postman' => $postmanGenerator->generate($content, $entry->uuid),
        ];
    }

    private function encodePostman(array $postman): string
    {
        return json_encode($postman, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}';
    }

    private function filenameUuid(string $uuid): string
    {
        return preg_replace('/[^A-Za-z0-9._-]/', '-', $uuid) ?: 'request';
    }

    private function extractUuid(string $url): ?string
    {
        if (preg_match('/[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[1-5][0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12}/', $url, $matches)) {
            return $matches[0];
        }

        return null;
    }

    private function withAbsoluteUrl(array $content, Request $request): array
    {
        $url = (string) ($content['uri'] ?? $content['url'] ?? '');

        if ($url === '' || $this->isAbsoluteUrl($url)) {
            return $content;
        }

        $absoluteUrl = rtrim($this->baseUrl($request), '/').'/'.ltrim($url, '/');

        $content['uri'] = $absoluteUrl;
        $content['url'] = $absoluteUrl;

        return $content;
    }

    private function isAbsoluteUrl(string $url): bool
    {
        return preg_match('/^https?:\/\//i', $url) === 1;
    }

    private function baseUrl(Request $request): string
    {
        $sourceUrl = (string) $request->query('source_url', '');
        $parts = parse_url($sourceUrl);

        if (is_array($parts) && ! empty($parts['scheme']) && ! empty($parts['host'])) {
            $baseUrl = $parts['scheme'].'://'.$parts['host'];

            if (! empty($parts['port'])) {
                $baseUrl .= ':'.$parts['port'];
            }

            return $baseUrl;
        }

        return rtrim(config('app.url') ?: $request->getSchemeAndHttpHost(), '/');
    }
}
