<?php

declare(strict_types=1);

// Dit script draait in de container, niet op je eigen computer
echo 'PHP '.PHP_VERSION.' op '.PHP_OS_FAMILY."\n";
echo 'Gebruiker id: '.posix_geteuid()."\n";
