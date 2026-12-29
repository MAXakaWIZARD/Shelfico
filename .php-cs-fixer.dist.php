<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude('var')
    ->notPath([
        'config',
        'tests/_support/_generated',
    ])
    ->append([__FILE__]);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS' => true,

        'declare_strict_types' => true,

        'no_unused_imports' => true,
        'ordered_imports' => ['sort_algorithm' => 'alpha'],

        'modifier_keywords' => [
            'elements' => ['const', 'method'],
        ],

        'no_whitespace_in_blank_line' => false,
        'no_trailing_whitespace' => false,
    ])
    ->setFinder($finder);
