<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

declare(strict_types=1);

namespace local_uckk\local;

/**
 * Public preview of a packaged EncyK catalogue export.
 *
 * @package    local_uckk
 * @copyright  2026 Univers-Cité King Klown
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class encyk_grandes_oeuvres {
    /** Supported producer contract. */
    private const SCHEMA = 'koa.mediatheque.grandes-oeuvres/1';

    /** Number of works shown on the UCKK catalogue landing page. */
    private const PREVIEW_SIZE = 6;

    /**
     * Read a public snapshot and prepare the catalogue preview.
     *
     * @param string $path Local packaged snapshot path.
     * @param mixed $catalogueurl Optional configured independent catalogue URL.
     * @return array Preview template context, empty when unavailable.
     */
    public static function load(string $path, mixed $catalogueurl = null): array {
        if (!is_file($path)) {
            return [];
        }
        // An optional snapshot may be unreadable or be replaced during a request.
        $json = @file_get_contents($path);
        if ($json === false) {
            return [];
        }
        $snapshot = json_decode($json, true);
        $records = $snapshot['works'] ?? null;
        if (($snapshot['schema'] ?? null) !== self::SCHEMA || !is_array($records) || !array_is_list($records)) {
            return [];
        }

        $catalogueurl = self::catalogue_url($catalogueurl);
        $works = [];
        $seen = [];
        foreach ($records as $record) {
            $id = $record['id'] ?? null;
            if (!is_string($id) || !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $id) || isset($seen[$id])) {
                return [];
            }
            $seen[$id] = true;
            $title = self::text($record['title'] ?? null);
            $authors = $record['authors'] ?? null;
            $summary = $record['summary'] ?? null;
            $editions = $record['editions'] ?? null;
            if ($title === '' || !is_string($summary) || !is_array($authors) || !array_is_list($authors)
                    || !is_array($editions) || !array_is_list($editions) || count($authors) === 0) {
                return [];
            }

            $authornames = [];
            foreach ($authors as $author) {
                $name = self::text($author['name'] ?? null);
                if ($name === '') {
                    return [];
                }
                $authornames[] = $name;
            }

            $links = [];
            foreach ($editions as $edition) {
                $access = $edition['access'] ?? null;
                $url = self::web_url($edition['url'] ?? null);
                if (!$url || !in_array($access, ['open', 'preview', 'catalog'], true) || isset($links[$url])) {
                    continue;
                }
                $links[$url] = [
                    'url' => $url,
                    'title' => self::text($edition['title'] ?? null),
                    'provider' => self::text($edition['provider'] ?? null),
                    'label' => get_string('mediatheque_encyk_access_' . $access, 'local_uckk'),
                ];
            }

            if (count($works) < self::PREVIEW_SIZE && ($links || $catalogueurl !== '')) {
                $works[] = [
                    'title' => $title,
                    'authors' => implode(', ', $authornames),
                    'summary' => trim($summary),
                    'workurl' => $catalogueurl === '' ? '' : $catalogueurl . '#work-' . $id,
                    'links' => array_values($links),
                ];
            }
        }

        return $works ? ['works' => $works, 'catalogueurl' => $catalogueurl] : [];
    }

    /**
     * Accept a public web URL only.
     *
     * @param mixed $value Candidate URL.
     * @return string Validated URL or an empty string.
     */
    private static function web_url(mixed $value): string {
        $url = self::text($value);
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return '';
        }
        $parts = parse_url($url);
        if (!in_array(strtolower($parts['scheme'] ?? ''), ['https', 'http'], true)
                || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return '';
        }
        return $url;
    }

    /**
     * Validate the catalogue entry point before attaching work anchors.
     *
     * @param mixed $value Configured URL.
     * @return string Validated catalogue URL or an empty string.
     */
    private static function catalogue_url(mixed $value): string {
        $url = self::web_url($value);
        $parts = parse_url($url);
        $path = $parts['path'] ?? '';
        if (isset($parts['fragment']) || (!str_ends_with($path, '/') && !str_ends_with($path, '/index.html'))) {
            return '';
        }
        return $url;
    }

    /**
     * Get a trimmed text field from decoded JSON.
     *
     * @param mixed $value Candidate text.
     * @return string Trimmed text or an empty string.
     */
    private static function text(mixed $value): string {
        return is_string($value) ? trim($value) : '';
    }
}
