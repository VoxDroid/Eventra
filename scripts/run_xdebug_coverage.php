#!/usr/bin/env php
<?php

declare(strict_types=1);

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

require __DIR__.'/../vendor/autoload.php';

use SebastianBergmann\CodeCoverage\CodeCoverage;
use SebastianBergmann\CodeCoverage\Report\PHP as PhpReport;

$phpBin = $argv[1] ?? PHP_BINARY;
$outputCov = $argv[2] ?? '/tmp/eventra_coverage.cov';
$workers = max(1, (int) ($argv[3] ?? 2));

// Discover all *Test.php files under tests/Unit and tests/Feature (matching phpunit.xml)
$testFiles = [];
$sequentialFiles = [];
$maintenanceTests = [
    'tests/Feature/Admin/SettingsTest.php',
    'tests/Feature/Coverage/SettingsPageTest.php',
    'tests/Feature/Coverage/Complete100CoverageTest.php',
];

foreach (['tests/Unit', 'tests/Feature'] as $suiteDir) {
    $fullDir = __DIR__.'/../'.$suiteDir;
    if (!is_dir($fullDir)) {
        continue;
    }
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($fullDir));
    foreach ($rii as $file) {
        if ($file->isFile() && str_ends_with($file->getFilename(), 'Test.php')) {
            $rel = str_replace(__DIR__.'/../', '', $file->getPathname());
            if (in_array($rel, $maintenanceTests, true)) {
                $sequentialFiles[] = $rel;
            } else {
                $testFiles[] = $rel;
            }
        }
    }
}
sort($testFiles);
sort($sequentialFiles);

$shards = array_chunk($testFiles, 1);
$tmpDir = sys_get_temp_dir().'/eventra_cov_shards_'.getmypid();
if (!is_dir($tmpDir) && !mkdir($tmpDir, 0700, true) && !is_dir($tmpDir)) {
    fwrite(STDERR, "Failed to create temp directory: {$tmpDir}\n");
    exit(1);
}

register_shutdown_function(static function () use ($tmpDir): void {
    if (!is_dir($tmpDir)) {
        return;
    }
    $items = scandir($tmpDir);
    if ($items !== false) {
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $tmpDir.'/'.$item;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
    rmdir($tmpDir);
});

echo sprintf(
    "Running %d test files in %d parallel shards (%d workers) + %d sequential maintenance shard(s)...\n",
    count($testFiles) + count($sequentialFiles),
    count($shards),
    $workers,
    empty($sequentialFiles) ? 0 : 1,
);
$start = microtime(true);

$runBatch = function (array $batchShards, int $maxWorkers, int $offset) use ($phpBin, $tmpDir, $start): array {
    $queue = [];
    foreach ($batchShards as $i => $files) {
        $idx = $offset + $i;
        $covFile = sprintf('%s/shard_%03d.cov', $tmpDir, $idx);
        $escapedFiles = implode(' ', array_map('escapeshellarg', $files));
        $cmd = sprintf(
            '%s -d opcache.enable_cli=1 ./vendor/bin/pest %s --coverage-php=%s --path-coverage',
            escapeshellarg($phpBin),
            $escapedFiles,
            escapeshellarg($covFile),
        );
        $queue[] = ['idx' => $idx, 'cmd' => $cmd, 'cov' => $covFile, 'files' => $files];
    }

    $running = [];
    $failed = [];
    $covFiles = [];

    while (!empty($queue) || !empty($running)) {
        while (count($running) < $maxWorkers && !empty($queue)) {
            $job = array_shift($queue);
            $proc = proc_open($job['cmd'], [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, __DIR__.'/..');
            fclose($pipes[0]);
            stream_set_blocking($pipes[1], false);
            stream_set_blocking($pipes[2], false);
            $running[$job['idx']] = ['proc' => $proc, 'pipes' => $pipes, 'job' => $job, 'out' => '', 'err' => ''];
        }

        foreach ($running as $idx => &$entry) {
            $entry['out'] .= stream_get_contents($entry['pipes'][1]);
            $entry['err'] .= stream_get_contents($entry['pipes'][2]);
            $status = proc_get_status($entry['proc']);
            if (!$status['running']) {
                $entry['out'] .= stream_get_contents($entry['pipes'][1]);
                $entry['err'] .= stream_get_contents($entry['pipes'][2]);
                fclose($entry['pipes'][1]);
                fclose($entry['pipes'][2]);
                $exitCode = proc_close($entry['proc']);
                if ($exitCode !== 0) {
                    $failed[] = ['idx' => $idx, 'files' => $entry['job']['files'], 'out' => $entry['out'], 'err' => $entry['err']];
                    fwrite(STDERR, sprintf("[FAIL] Shard %03d (%s)\n", $idx, implode(', ', $entry['job']['files'])));
                } else {
                    $covFiles[] = $entry['job']['cov'];
                    $label = implode(', ', array_map('basename', $entry['job']['files']));
                    echo sprintf("[OK %d/%d] %s (%.1fs)\n", count($covFiles), count($batchShards), $label, microtime(true) - $start);
                }
                unset($running[$idx]);
            }
        }
        unset($entry);
        usleep(50000);
    }

    return [$covFiles, $failed];
};

[$covFiles1, $failed1] = $runBatch($shards, $workers, 0);
[$covFiles2, $failed2] = empty($sequentialFiles) ? [[], []] : $runBatch([$sequentialFiles], 1, count($shards));

$failed = array_merge($failed1, $failed2);
$covFiles = array_merge($covFiles1, $covFiles2);

if (!empty($failed)) {
    foreach ($failed as $f) {
        fwrite(STDERR, "\n--- SHARD {$f['idx']} FAILED ---\n{$f['out']}\n{$f['err']}\n");
    }
    exit(1);
}

echo sprintf("All %d shards passed in %.1fs. Merging coverage...\n", count($covFiles), microtime(true) - $start);

/** @var CodeCoverage|null $merged */
$merged = null;
foreach ($covFiles as $covFile) {
    $cov = include $covFile;
    if (!$cov instanceof CodeCoverage) {
        fwrite(STDERR, "Invalid coverage shard payload: {$covFile}\n");
        exit(1);
    }
    if ($merged === null) {
        $merged = $cov;
    } else {
        $merged->merge($cov);
    }
    if (is_file($covFile)) {
        unlink($covFile);
    }
}

if ($merged === null) {
    fwrite(STDERR, "No coverage files merged.\n");
    exit(1);
}

(new PhpReport)->process($merged, $outputCov);
echo sprintf("Merged coverage written to %s in %.1fs total.\n", $outputCov, microtime(true) - $start);
