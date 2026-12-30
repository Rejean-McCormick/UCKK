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

namespace local_uckk;

use local_uckk\local\encyk_grandes_oeuvres;

/**
 * Regression tests for the public EncyK preview snapshot.
 *
 * @package    local_uckk
 * @copyright  2026 Univers-Cité King Klown
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_uckk\local\encyk_grandes_oeuvres
 */
final class encyk_grandes_oeuvres_test extends \basic_testcase {
    /** Verify capped order, work anchors and permitted access links. */
    public function test_load_valid_public_preview(): void {
        $path = make_request_directory() . '/works.json';
        $works = [];
        for ($number = 1; $number <= 7; $number++) {
            $works[] = [
                'id' => 'work-' . $number,
                'wikidata_qid' => 'Q123397',
                'title' => 'Œuvre ' . $number,
                'authors' => [['name' => 'Platon', 'human_mesh_qid' => 'Q859']],
                'themes' => ['Justice'],
                'summary' => 'Résumé de l’œuvre.',
                'editions' => [
                    [
                        'title' => 'Source non approuvée',
                        'language' => 'fr',
                        'provider' => 'Fournisseur',
                        'url' => 'javascript:alert(1)',
                        'access' => 'open',
                    ],
                    [
                        'title' => 'Édition publique',
                        'language' => 'fr',
                        'provider' => 'Bibliothèque',
                        'url' => 'https://example.org/editions/' . $number,
                        'access' => 'catalog',
                    ],
                ],
            ];
        }
        file_put_contents($path, json_encode(['schema' => 'koa.mediatheque.grandes-oeuvres/1', 'works' => $works]));

        $catalogueurl = 'https://example.org/encyk/index.html';
        $preview = encyk_grandes_oeuvres::load($path, $catalogueurl);
        $this->assertSame($catalogueurl, $preview['catalogueurl']);
        $this->assertCount(6, $preview['works']);
        $this->assertSame('Œuvre 6', $preview['works'][5]['title']);
        $work = $preview['works'][0];
        $this->assertSame('Platon', $work['authors']);
        $this->assertSame($catalogueurl . '#work-work-1', $work['workurl']);
        $this->assertCount(1, $work['links']);
        $this->assertSame('https://example.org/editions/1', $work['links'][0]['url']);
        $this->assertSame(get_string('mediatheque_encyk_access_catalog', 'local_uckk'), $work['links'][0]['label']);

        $withoutcatalogue = encyk_grandes_oeuvres::load($path, 'https://example.org/encyk/index.html#invalid');
        $this->assertSame('', $withoutcatalogue['catalogueurl']);
        $this->assertSame('', $withoutcatalogue['works'][0]['workurl']);
        $this->assertSame($work['links'], $withoutcatalogue['works'][0]['links']);
    }

    /** Verify that the optional preview disappears when unavailable or malformed. */
    public function test_load_invalid_or_missing_snapshot(): void {
        $path = make_request_directory() . '/broken-works.json';
        $this->assertSame([], encyk_grandes_oeuvres::load($path));

        file_put_contents($path, '{"schema":');
        $this->assertSame([], encyk_grandes_oeuvres::load($path));

        file_put_contents($path, '{"schema":"koa.mediatheque.grandes-oeuvres/2","works":[]}');
        $this->assertSame([], encyk_grandes_oeuvres::load($path));
    }
}
