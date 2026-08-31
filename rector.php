<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Symfony\Set\SymfonySetList;
use Rector\Doctrine\Set\DoctrineSetList;

return RectorConfig::configure()
    // 1. Zdefiniuj ścieżki, które Rector ma analizować
    ->withPaths([
        __DIR__ . '/config',
        __DIR__ . '/public',
        __DIR__ . '/src',
    ])
    // 2. Pomiń plik PHPStan oraz katalogi cache w analizie
    ->withSkip([
        __DIR__ . '/src/Kernel.php',
    ])
    // 3. Włącz zestawy reguł dla PHP, Symfony i Doctrine
    ->withSets([
        // Dostosuj kod do wersji PHP zainstalowanej na Twoim Ubuntu (np. PHP_82 lub PHP_83)
        LevelSetList::UP_TO_PHP_85, 
        
        // Reguły specyficzne dla kodu Symfony oraz atrybutów Doctrine
        //SymfonySetList::SYMFONY_71,
        SymfonySetList::SYMFONY_CODE_QUALITY,
        //DoctrineSetList::DOCTRINE_CODE_QUALITY,
    ])
    // 4. Włącz ogólne podnoszenie jakości kodu (martwy kod, typowanie)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true
    );
