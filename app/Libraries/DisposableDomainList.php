<?php
declare(strict_types=1);

namespace App\Libraries;

use function in_array;

class DisposableDomainList
{
    /**
     * The list of URLs to fetch disposable domain lists from.
     *
     * @var array
     */
    protected $urls = [
        'https://gist.githubusercontent.com/saaiful/dd2b4b34a02171d7f9f0b979afe48f65/raw/2ad5590be72b69a51326b3e9d229f615e866f2e5/blocklist.txt',
        'https://raw.githubusercontent.com/disposable/disposable-email-domains/master/domains.txt',
        'https://raw.githubusercontent.com/7c/fakefilter/refs/heads/main/txt/data.txt',
    ];

    protected $excludedDomains = [
        // 'test.com',
    ];

    public function fetchAndMergeDomains(): array
    {
        $targetFilePath = storage_path('app/disposable_domains.txt');

        $mergedDomains = [];

        $urls = $this->urls;

        $excludedDomains = $this->excludedDomains;

        foreach ($urls as $url) {
            // Validate URL
            if (! filter_var($url, FILTER_VALIDATE_URL)) {
                // Skip invalid URLs
                continue;
            }

            // Fetch content using curl_get_file_contents
            $content = curl_get_file_contents($url);

            if ($content === false) {
                // Skip if content could not be fetched
                continue;
            }

            // Split content into lines, remove lines starting with '#', and merge into the array
            $domains = array_filter(array_map('trim', explode("\n", $content)), function ($line) {
                return $line !== '' && strpos($line, '#') !== 0;
            });

            $mergedDomains = array_merge($mergedDomains, $domains);
        }

        // Remove duplicate domains
        $mergedDomains = array_unique($mergedDomains);

        // If $excludedDomains is provided, filter the merged domains to exclude these Domains
        if (! empty($excludedDomains)) {
            $mergedDomains = array_filter($mergedDomains, function ($domain) use ($excludedDomains) {
                return ! in_array($domain, $excludedDomains, true);
            });
        }

        $mergedDomains = array_map('trim', $mergedDomains);

        // Write the merged list to the specified file
        file_put_contents($targetFilePath, implode("\n", $mergedDomains));

        return $mergedDomains;
    }

    public function getBlacklistedDomains(): array
    {
        $filePath = storage_path('app/disposable_domains.txt');

        if (! file_exists($filePath)) {
            return $this->fetchAndMergeDomains();
        }

        $content = file_get_contents($filePath);
        $domains = array_filter(array_map('trim', explode("\n", $content)), function ($line) {
            /**
             * Checks if the given line is not empty and does not start with a '#' character.
             * This is typically used to filter out empty lines and comment lines (which start with '#')
             * from a list, such as when processing configuration or data files.
             *
             * @param  string  $line  The line to check.
             * @return bool True if the line is not empty and not a comment; otherwise, false.
             */
            return $line !== '' && strpos($line, '#') !== 0;
        });

        return $domains;
    }
}
