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
use SebastianBergmann\CodeCoverage\Node\File;

$covFile = $argv[1] ?? '/tmp/eventra_coverage.cov';
if (!is_file($covFile)) {
    fwrite(STDERR, "Coverage file not found: {$covFile}\n");
    exit(1);
}

$coverage = include $covFile;
if (!$coverage instanceof CodeCoverage) {
    fwrite(STDERR, "Invalid coverage payload in: {$covFile}\n");
    exit(1);
}

$report = $coverage->getReport();

$execLines = $report->numberOfExecutableLines();
$hitLines = $report->numberOfExecutedLines();
$execBranches = $report->numberOfExecutableBranches();
$hitBranches = $report->numberOfExecutedBranches();
$execPaths = $report->numberOfExecutablePaths();
$hitPaths = $report->numberOfExecutedPaths();
$totalFunctions = $report->numberOfFunctionsAndMethods();
$testedFunctions = $report->numberOfTestedFunctionsAndMethods();
$totalClasses = $report->numberOfClassesAndTraits();
$testedClasses = $report->numberOfTestedClassesAndTraits();

// Regions = unique Xdebug CFG basic-block opcode ranges across app/
$totalRegions = 0;
$hitRegions = 0;
$uncoveredRegions = [];
$fnCov = $coverage->getData()->functionCoverage();
foreach ($fnCov as $file => $functions) {
    foreach ($functions as $fnName => $fnData) {
        $unhit = 0;
        foreach ($fnData->branches as $branch) {
            $totalRegions++;
            if (!empty($branch->hit)) {
                $hitRegions++;
            } else {
                $unhit++;
            }
        }
        if ($unhit > 0) {
            $uncoveredRegions[] = sprintf('  - %s :: %s (%d unhit regions)', basename((string) $file), $fnName, $unhit);
        }
    }
}

$pct = static fn (int $hit, int $total): float => $total === 0 ? 0.0 : ($hit / $total) * 100.0;

echo "Eventra Coverage Summary (app/):\n";
echo sprintf("  Lines:     %d / %d (%.2f%%)\n", $hitLines, $execLines, $pct($hitLines, $execLines));
echo sprintf("  Branches:  %d / %d (%.2f%%)\n", $hitBranches, $execBranches, $pct($hitBranches, $execBranches));
echo sprintf("  Paths:     %d / %d (%.2f%%)\n", $hitPaths, $execPaths, $pct($hitPaths, $execPaths));
echo sprintf("  Regions:   %d / %d (%.2f%%)\n", $hitRegions, $totalRegions, $pct($hitRegions, $totalRegions));
echo sprintf("  Functions: %d / %d (%.2f%%)\n", $testedFunctions, $totalFunctions, $pct($testedFunctions, $totalFunctions));
echo sprintf("  Classes:   %d / %d (%.2f%%)\n", $testedClasses, $totalClasses, $pct($testedClasses, $totalClasses));

$uncovered = [];
$coveredFiles = [];
$appRoot = realpath(__DIR__.'/../app');
foreach ($report as $item) {
    if (!$item instanceof File) {
        continue;
    }
    $path = realpath($item->pathAsString());
    if ($path !== false) {
        $coveredFiles[$path] = true;
    }
    if (
        $item->numberOfExecutedLines() !== $item->numberOfExecutableLines() ||
        $item->numberOfExecutedBranches() !== $item->numberOfExecutableBranches() ||
        $item->numberOfTestedFunctionsAndMethods() !== $item->numberOfFunctionsAndMethods() ||
        $item->numberOfTestedClassesAndTraits() !== $item->numberOfClassesAndTraits()
    ) {
        $uncovered[] = sprintf(
            '  - %s | L:%d/%d B:%d/%d P:%d/%d F:%d/%d C:%d/%d',
            $item->id(),
            $item->numberOfExecutedLines(),
            $item->numberOfExecutableLines(),
            $item->numberOfExecutedBranches(),
            $item->numberOfExecutableBranches(),
            $item->numberOfExecutedPaths(),
            $item->numberOfExecutablePaths(),
            $item->numberOfTestedFunctionsAndMethods(),
            $item->numberOfFunctionsAndMethods(),
            $item->numberOfTestedClassesAndTraits(),
            $item->numberOfClassesAndTraits(),
        );
    }
}

$missingFiles = [];
if ($appRoot !== false) {
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($appRoot));
    foreach ($rii as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $real = realpath($file->getPathname());
            if ($real !== false && !isset($coveredFiles[$real])) {
                $missingFiles[] = str_replace($appRoot.'/', 'app/', $real);
            }
        }
    }
    sort($missingFiles);
}

if (!empty($uncovered)) {
    echo "\nUncovered files:\n".implode("\n", $uncovered)."\n";
}

if (!empty($uncoveredRegions)) {
    echo "\nUncovered regions:\n".implode("\n", $uncoveredRegions)."\n";
}

if (!empty($missingFiles)) {
    echo "\nMissing app/ files from coverage report:\n".implode("\n", array_map(static fn (string $f): string => "  - {$f}", $missingFiles))."\n";
}

if (
    $execLines === 0 ||
    $execBranches === 0 ||
    $execPaths === 0 ||
    $totalRegions === 0 ||
    $totalFunctions === 0 ||
    $totalClasses === 0 ||
    !empty($missingFiles) ||
    $hitLines !== $execLines ||
    $hitBranches !== $execBranches ||
    $hitRegions !== $totalRegions ||
    $testedFunctions !== $totalFunctions ||
    $testedClasses !== $totalClasses
) {
    fwrite(STDERR, "\nFAIL: Coverage must be 100.00% across Lines, Branches, Regions, Functions, and Classes.\n");
    exit(1);
}

echo "\nPASS: 100.00% Line, Branch, Region, Function, and Class coverage verified!\n";
