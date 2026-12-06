<?php

/**
 * Fail if any auto-generated or explicit MySQL index/unique/FK name would exceed 64 chars.
 *
 * Usage: php scripts/check-mysql-identifier-lengths.php
 */

declare(strict_types=1);

$migrationsDir = dirname(__DIR__).'/database/migrations';
$limit = 64;
$failures = [];
$renamed = [];

$files = glob($migrationsDir.'/*.php') ?: [];
sort($files);

foreach ($files as $file) {
    $src = file_get_contents($file);
    if ($src === false) {
        continue;
    }
    $basename = basename($file);

    // ->index([...], 'name'?) / ->unique([...], 'name'?)
    if (preg_match_all(
        '/->(index|unique)\(\s*(\[[^\]]*\]|\'[^\']+\'|"[^"]+")\s*(?:,\s*(\'[^\']+\'|"[^"]+"))?\s*\)/s',
        $src,
        $matches,
        PREG_SET_ORDER | PREG_OFFSET_CAPTURE
    )) {
        foreach ($matches as $match) {
            $type = $match[1][0];
            $colsRaw = $match[2][0];
            $explicit = isset($match[3]) ? trim($match[3][0], "'\"") : null;
            $pos = $match[0][1];
            $table = resolveTable($src, $pos);
            $cols = parseColumns($colsRaw);
            $name = $explicit ?? ($table.'_'.implode('_', $cols).'_'.($type === 'unique' ? 'unique' : 'index'));
            $len = strlen($name);
            $entry = [
                'file' => $basename,
                'table' => $table,
                'type' => $type,
                'name' => $name,
                'len' => $len,
                'explicit' => $explicit !== null,
            ];
            if ($len > $limit) {
                $failures[] = $entry;
            }
            if ($explicit !== null) {
                $renamed[] = $entry;
            }
        }
    }

    // foreignId(...)->constrained(..., ..., 'name'?)
    if (preg_match_all(
        '/\$table->foreignId\(\s*[\'"]([^\'"]+)[\'"]\s*\)\s*((?:->[\w]+\([^;]*){0,8})/s',
        $src,
        $matches,
        PREG_SET_ORDER | PREG_OFFSET_CAPTURE
    )) {
        foreach ($matches as $match) {
            $col = $match[1][0];
            $chain = $match[2][0];
            $pos = $match[0][1];
            $table = resolveTable($src, $pos);
            $explicit = null;
            if (preg_match('/constrained\(\s*[^)]*?,\s*[^)]*?,\s*[\'"]([^\'"]+)[\'"]/', $chain, $cm)) {
                $explicit = $cm[1];
            }
            $name = $explicit ?? ($table.'_'.$col.'_foreign');
            $len = strlen($name);
            $entry = [
                'file' => $basename,
                'table' => $table,
                'type' => 'foreign',
                'name' => $name,
                'len' => $len,
                'explicit' => $explicit !== null,
            ];
            if ($len > $limit) {
                $failures[] = $entry;
            }
        }
    }
}

if ($failures !== []) {
    fwrite(STDERR, "MySQL identifier length check FAILED (limit {$limit}):\n");
    foreach ($failures as $f) {
        fwrite(STDERR, sprintf(
            "  [%d] %s :: %s (%s)\n",
            $f['len'],
            $f['file'],
            $f['name'],
            $f['type']
        ));
    }
    exit(1);
}

echo "OK: all migration index/unique/FK names are <= {$limit} characters.\n";
echo 'Checked '.count($files)." migration files.\n";
exit(0);

/**
 * @return list<string>
 */
function parseColumns(string $raw): array
{
    $raw = trim($raw);
    if (str_starts_with($raw, '[')) {
        $inner = substr($raw, 1, -1);

        return array_values(array_filter(array_map(
            static fn (string $c): string => trim($c, " \t\n\r'\""),
            explode(',', $inner)
        )));
    }

    return [trim($raw, "'\"")];
}

function resolveTable(string $src, int $pos): string
{
    $before = substr($src, 0, $pos);
    if (! preg_match_all("/Schema::(?:create|table)\(\s*['\"]([^'\"]+)['\"]/", $before, $tables)) {
        return '?';
    }

    return $tables[1][array_key_last($tables[1])] ?? '?';
}
