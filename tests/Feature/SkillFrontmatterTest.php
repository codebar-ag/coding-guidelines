<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Yaml\Yaml;

dataset('skill headers', function (): array {
    $root = dirname(__DIR__, 2);
    $dataset = [];

    foreach ((new Finder)->files()->in($root.'/resources/boost/skills')->name('SKILL.md')->sortByName() as $file) {
        $relativePath = str_replace($root.'/', '', $file->getPathname());
        $dataset[$relativePath] = [$relativePath];
    }

    return $dataset;
});

it('has a valid YAML header', function (string $relativePath): void {
    $markdown = (string) file_get_contents(dirname(__DIR__, 2).'/'.$relativePath);

    expect(preg_match('/\A---\R(.*?)\R---(?:\R|\z)/s', $markdown, $matches))->toBe(1);

    $header = Yaml::parse($matches[1]);

    expect($header)->toBeArray()
        ->and($header['name'] ?? null)->toBeString()->not->toBeEmpty()
        ->and($header['description'] ?? null)->toBeString()->not->toBeEmpty();
})->with('skill headers')->group('skills');
