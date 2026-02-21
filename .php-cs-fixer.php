<?php

$finder = PhpCsFixer\Finder::create()
  ->in(__DIR__)
  ->name('*.php')
  ->ignoreDotFiles(true)
  ->ignoreVCS(true);

return (new PhpCsFixer\Config())
  ->setRiskyAllowed(false)
  ->setRules([
    '@PER-CS' => true,               // ほどほど標準
    'array_syntax' => ['syntax' => 'short'],
    'binary_operator_spaces' => ['default' => 'single_space'],
    'single_quote' => true,
    'no_unused_imports' => true,

    // ✅ 事故りやすい/差分増えやすいのは切る（必要なら）
    'heredoc_indentation' => false,
    'phpdoc_to_comment' => false,
  ])
  ->setFinder($finder)
  ->setUsingCache(true);
