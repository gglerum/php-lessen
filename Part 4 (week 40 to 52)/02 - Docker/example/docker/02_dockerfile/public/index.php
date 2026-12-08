<?php

declare(strict_types=1);

// gethostname() geeft binnen Docker het id van de container
echo '<h1>Hallo uit een container</h1>';
echo '<p>PHP '.PHP_VERSION.' in container '.gethostname().'</p>';
